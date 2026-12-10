<?php

namespace Modules\Wpbox\Http\Controllers;

use Akaunting\Module\Facade as Module;
use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Plans;
use App\Models\Posts;
use App\Services\ConfChanger;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\PersonalAccessToken;
use Modules\Contacts\Models\Contact;
use Modules\Wpbox\Models\CampaignType;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->hasRole(['owner', 'staff', 'client'])) {
            if ($this->getCompany() && ($this->getCompany()->getConfig('whatsapp_webhook_verified', 'no') != 'yes' || $this->getCompany()->getConfig('whatsapp_settings_done', 'no') != 'yes')) {
                return redirect(route('whatsapp.setup'));
            }

            return $this->asCompany();
        }
    }

    public function setupEmbedded()
    {
        $token = PersonalAccessToken::where('tokenable_id', auth()->user()->id)->where('tokenable_type', 'App\Models\User')->first();
        $planText = '';
        if (! $token) {
            $token = auth()->user()->createToken('Whatstapp');
            $parts = explode('|', $token->plainTextToken);
            $planText = $parts[1];
            auth()->user()->setConfig('plain_token', $planText);
        } else {
            $planText = auth()->user()->getConfig('plain_token', '');
        }

        return view('wpbox::setup.setup_admin', ['token' => $planText, 'company' => auth()->user(), 'is_embedded' => true]);
    }

    public function setup()
    {
        if (auth()->user()->hasRole('admin')) {
            return $this->setupEmbedded();
        }
        $token = PersonalAccessToken::where('tokenable_id', auth()->user()->id)->where('tokenable_type', 'App\Models\User')->first();
        $planText = '';
        $company = $this->getCompany();

        if ($company->id == 1 && config('settings.is_demo', false)) {
            return redirect(route('campaigns.index'))->withStatus(__('This view is not allowed for the Demo company. Please create your account, so you can see the WhatsApp Cloud Setup view.'));
        }

        if (! $token) {
            $token = auth()->user()->createToken('Whatstapp');
            $parts = explode('|', $token->plainTextToken);
            $planText = $parts[1];
            $company->setConfig('plain_token', $planText);
        } else {
            $planText = $company->getConfig('plain_token', '');
        }

        return view('wpbox::setup.index', ['token' => $planText, 'company' => $company]);
    }

    public function savesetup(Request $request)
    {
        $company = $this->getCompany();

        $setupDone = true;
        if ($request->has('token') && strlen($request->token) > 10) {
            $company->setConfig('whatsapp_permanent_access_token', $request->token);
        } else {
            $company->setConfig('whatsapp_permanent_access_token', '');
            $setupDone = false;
        }
        if ($request->has('phone') && strlen($request->phone) > 4) {
            $company->setConfig('whatsapp_phone_number_id', $request->phone);
        } else {
            $company->setConfig('whatsapp_phone_number_id', '');
            $setupDone = false;
        }
        if ($request->has('account') && strlen($request->account) > 4) {
            $company->setConfig('whatsapp_business_account_id', $request->account);
        } else {
            $company->setConfig('whatsapp_business_account_id', '');
            $setupDone = false;
        }

        $company->setConfig('whatsapp_settings_done', $setupDone ? 'yes' : 'no');

        return redirect(route('whatsapp.setup'))->withStatus(__('Settings updated'));
    }

    /**
     * Endpoint AJAX para actualizar las gráficas del dashboard (Citas o Campañas) sin recargar la página.
     */
    public function chartData(Request $request)
    {
        $company = $this->getCompany();
        $user = auth()->user();

        if (! $company || ! $user) {
            return response()->json(['status' => false, 'errMsg' => 'Compañía no encontrada'], 403);
        }

        $scope = (string) $request->query('scope', 'citas');
        if (! in_array($scope, ['citas', 'campaigns'], true)) {
            $scope = 'citas';
        }

        $period = (string) $request->query('period', '6m');
        if (! in_array($period, ['7d', 'month', '6m', '12m'], true)) {
            $period = '6m';
        }

        $month = (string) $request->query('month', Carbon::now()->format('Y-m'));
        if (! preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = Carbon::now()->format('Y-m');
        }

        $offset = max(-260, min(52, (int) $request->query('offset', 0)));
        $year = $request->filled('year') ? (int) $request->query('year') : (int) Carbon::now()->year;
        if ($year < 2015 || $year > 2100) {
            $year = (int) Carbon::now()->year;
        }

        if ($scope === 'campaigns') {
            if (! $company->hasCampaignsEnabled()) {
                return response()->json(['status' => false, 'errMsg' => 'Módulo de campañas no habilitado'], 403);
            }

            $campaignTypeId = $request->filled('campaign_type_id') ? (int) $request->query('campaign_type_id') : null;
            $payload = $this->buildCampaignChartPayload($company->id, $period, $month, $campaignTypeId, $offset, $year);

            return response()->json([
                'status' => true,
                'data' => $payload,
            ]);
        }

        if (! $company->hasCitasEnabled()) {
            return response()->json(['status' => false, 'errMsg' => 'Módulo de citas no habilitado'], 403);
        }

        $doctorId = $request->filled('doctor_id') ? (int) $request->query('doctor_id') : null;
        $tipoCita = (string) $request->query('tipocita', '');

        $payload = $this->buildChartPayload($company->id, $period, $month, $doctorId, $tipoCita, $offset, $year);

        return response()->json([
            'status' => true,
            'data' => $payload,
        ]);
    }

    /**
     * Endpoint ligero AJAX para actualizar KPIs, gráficas y tabla de Últimas 10 Campañas en vivo (Play/Pausa).
     */
    public function campaignsLive(Request $request)
    {
        $company = $this->getCompany();
        $user = auth()->user();

        if (! $company || ! $user) {
            return response()->json(['status' => false, 'errMsg' => 'Compañía no encontrada'], 403);
        }

        if (! $company->hasCampaignsEnabled()) {
            return response()->json(['status' => false, 'errMsg' => 'Módulo de campañas no habilitado'], 403);
        }

        $now = Carbon::now();
        $summary = $this->buildCampaignsSummaryData($company->id, $now, false);

        $period = (string) $request->query('period', '6m');
        if (! in_array($period, ['7d', 'month', '6m', '12m'], true)) {
            $period = '6m';
        }

        $month = (string) $request->query('month', $now->format('Y-m'));
        if (! preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = $now->format('Y-m');
        }

        $offset = max(-260, min(52, (int) $request->query('offset', 0)));
        $year = $request->filled('year') ? (int) $request->query('year') : (int) $now->year;
        if ($year < 2015 || $year > 2100) {
            $year = (int) $now->year;
        }

        $campaignTypeId = $request->filled('campaign_type_id') ? (int) $request->query('campaign_type_id') : null;
        $chartPayload = $this->buildCampaignChartPayload($company->id, $period, $month, $campaignTypeId, $offset, $year);

        return response()->json([
            'status' => true,
            'data' => [
                'stats' => $summary['campaigns_stats'],
                'recent_campaigns' => $summary['recent_campaigns'],
                'responses' => $summary['recent_campaign_responses'],
                'chart' => $chartPayload,
                'updated_at' => $now->format('h:i:s A'),
            ],
        ]);
    }

    /**
     * Calcula KPIs de campañas, últimas 10 campañas y conteo de respuestas (compartido entre carga inicial y live).
     */
    private function buildCampaignsSummaryData(int $companyId, Carbon $now, bool $includeOlder = true): array
    {
        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth = $now->copy()->endOfMonth();
        $startOfPrevMonth = $now->copy()->subMonthNoOverflow()->startOfMonth();
        $endOfPrevMonth = $now->copy()->subMonthNoOverflow()->endOfMonth();

        $campaignsBase = DB::table('wa_campaings')
            ->where('company_id', $companyId)
            ->whereNull('contact_id')
            ->where('is_bot', 0)
            ->where('is_api', 0)
            ->where(function ($sub) {
                $sub->whereNull('is_simple')->orWhere('is_simple', '!=', 1);
            });

        $campaignsTotal = (clone $campaignsBase)->count();
        $campaignsMesTotal = (clone $campaignsBase)
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->count();
        $campaignsPrevTotal = (clone $campaignsBase)
            ->whereBetween('created_at', [$startOfPrevMonth, $endOfPrevMonth])
            ->count();
        $campaignsTrend = $campaignsPrevTotal > 0
            ? round((($campaignsMesTotal - $campaignsPrevTotal) / $campaignsPrevTotal) * 100)
            : ($campaignsMesTotal > 0 ? 100 : 0);

        $campaignsActivas = (clone $campaignsBase)
            ->where(function ($sub) {
                $sub->where('cron', 1)->orWhere('sending_to', '>', 0);
            })
            ->count();

        $msgBaseQuery = function (Carbon $from, Carbon $to) use ($companyId) {
            return DB::table('messages as m')
                ->join('wa_campaings as c', 'c.id', '=', 'm.campaign_id')
                ->where('m.company_id', $companyId)
                ->where('m.is_campign_messages', 1)
                ->where('c.company_id', $companyId)
                ->whereNull('c.contact_id')
                ->where('c.is_bot', 0)
                ->where('c.is_api', 0)
                ->where(function ($sub) {
                    $sub->whereNull('c.is_simple')->orWhere('c.is_simple', '!=', 1);
                })
                ->whereBetween(
                    DB::raw('COALESCE(m.mandado_at, m.created_at)'),
                    [$from->format('Y-m-d 00:00:00'), $to->format('Y-m-d 23:59:59')]
                );
        };

        $msgMesRow = $msgBaseQuery($startOfMonth, $endOfMonth)
            ->select(
                DB::raw('SUM(CASE WHEN m.status IN (2, 3) THEN 1 ELSE 0 END) as enviados'),
                DB::raw('SUM(CASE WHEN m.status = 4 THEN 1 ELSE 0 END) as leidos'),
                DB::raw('SUM(CASE WHEN m.status = 6 THEN 1 ELSE 0 END) as contestados'),
                DB::raw('SUM(CASE WHEN m.status = 5 THEN 1 ELSE 0 END) as errores'),
                DB::raw('SUM(CASE WHEN m.status IN (0, 1) THEN 1 ELSE 0 END) as pendientes')
            )
            ->first();

        $msgsMesEnviados = (int) ($msgMesRow->enviados ?? 0);
        $msgsMesLeidos = (int) ($msgMesRow->leidos ?? 0);
        $msgsMesContestados = (int) ($msgMesRow->contestados ?? 0);
        $msgsMesErrores = (int) ($msgMesRow->errores ?? 0);
        $msgsMesPendientes = (int) ($msgMesRow->pendientes ?? 0);
        $msgsMesTotal = $msgsMesEnviados + $msgsMesLeidos + $msgsMesContestados + $msgsMesErrores;

        $msgsPrevTotal = (int) $msgBaseQuery($startOfPrevMonth, $endOfPrevMonth)
            ->whereIn('m.status', [2, 3, 4, 5, 6])
            ->count();

        $msgsTrend = $msgsPrevTotal > 0
            ? round((($msgsMesTotal - $msgsPrevTotal) / $msgsPrevTotal) * 100)
            : ($msgsMesTotal > 0 ? 100 : 0);

        $lecturaPct = $msgsMesTotal > 0 ? round((($msgsMesLeidos + $msgsMesContestados) / $msgsMesTotal) * 100) : 0;
        $respuestaPct = $msgsMesTotal > 0 ? round(($msgsMesContestados / $msgsMesTotal) * 100) : 0;

        $campaignsStats = [
            'campaigns_mes_total' => $campaignsMesTotal,
            'campaigns_total' => $campaignsTotal,
            'campaigns_activas' => $campaignsActivas,
            'campaigns_trend' => $campaignsTrend,
            'msgs_mes_total' => $msgsMesTotal,
            'msgs_mes_enviados' => $msgsMesEnviados,
            'msgs_mes_leidos' => $msgsMesLeidos,
            'msgs_mes_contestados' => $msgsMesContestados,
            'msgs_mes_errores' => $msgsMesErrores,
            'msgs_mes_pendientes' => $msgsMesPendientes,
            'msgs_trend' => $msgsTrend,
            'lectura_pct' => $lecturaPct,
            'respuesta_pct' => $respuestaPct,
        ];

        $campaignsQuery = DB::table('wa_campaings as c')
            ->leftJoin('wa_campaings_tipo as t', 't.id', '=', 'c.idtipocampaña')
            ->select(
                'c.id',
                'c.name',
                'c.created_at',
                'c.send_to',
                'c.sended_to',
                'c.delivered_to',
                'c.read_by',
                'c.contestado_por',
                'c.con_error',
                'c.sending_to',
                'c.cron',
                't.name as type_name'
            )
            ->where('c.company_id', $companyId)
            ->whereNull('c.contact_id')
            ->where('c.is_bot', 0)
            ->where('c.is_api', 0)
            ->where(function ($sub) {
                $sub->whereNull('c.is_simple')->orWhere('c.is_simple', '!=', 1);
            })
            ->orderByDesc('c.created_at')
            ->orderByDesc('c.id');

        if (! $includeOlder) {
            $campaignsQuery->limit(10);
        }

        $allCampaignsRaw = $campaignsQuery->get();

        $mapCampaignRow = function ($c) {
            return [
                'id' => (int) $c->id,
                'name' => trim((string) ($c->name ?: 'Sin nombre')),
                'type_name' => trim((string) ($c->type_name ?: 'General')),
                'created_at' => $c->created_at ? Carbon::parse($c->created_at)->format('d/m/Y h:i A') : '--',
                'created_date' => $c->created_at ? Carbon::parse($c->created_at)->format('d/m/Y') : '--',
                'send_to' => (int) ($c->send_to ?? 0),
                'sended_to' => (int) ($c->sended_to ?? 0),
                'read_by' => (int) ($c->read_by ?? 0),
                'contestado_por' => (int) ($c->contestado_por ?? 0),
                'con_error' => (int) ($c->con_error ?? 0),
                'sending_to' => (int) ($c->sending_to ?? 0),
                'cron' => (int) ($c->cron ?? 0),
            ];
        };

        $recentCampaigns = $allCampaignsRaw->take(10)->map($mapCampaignRow)->values()->all();
        $olderCampaigns = $includeOlder
            ? $allCampaignsRaw->skip(10)->map($mapCampaignRow)->values()->all()
            : [];

        $recentCampIds = collect($recentCampaigns)->pluck('id')->filter()->values()->all();
        $recentCampaignResponses = ! empty($recentCampIds)
            ? DB::table('messages')
                ->select('campaign_id', 'respuesta', DB::raw('COUNT(*) as total'))
                ->whereIn('campaign_id', $recentCampIds)
                ->whereNotNull('respuesta')
                ->where('respuesta', '!=', '')
                ->groupBy('campaign_id', 'respuesta')
                ->orderByDesc('total')
                ->get()
                ->groupBy('campaign_id')
                ->map(fn ($rows) => $rows->map(fn ($r) => [
                    'respuesta' => $r->respuesta,
                    'total' => (int) $r->total,
                ])->values()->all())
                ->toArray()
            : [];

        return [
            'campaigns_stats' => $campaignsStats,
            'recent_campaigns' => $recentCampaigns,
            'older_campaigns' => $olderCampaigns,
            'recent_campaign_responses' => $recentCampaignResponses,
        ];
    }

    private function buildChartPayload(
        int $companyId,
        string $period = '6m',
        ?string $month = null,
        ?int $doctorId = null,
        string $tipoCita = '',
        int $offset = 0,
        ?int $year = null
    ): array {
        $now = Carbon::now();
        $nowDateTime = $now->format('Y-m-d H:i:s');
        $targetYear = $year ?: (int) $now->year;

        $mesesES = [
            1 => 'Ene', 2 => 'Feb', 3 => 'Mar', 4 => 'Abr',
            5 => 'May', 6 => 'Jun', 7 => 'Jul', 8 => 'Ago',
            9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dic',
        ];
        $mesesFullES = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre',
        ];
        $diasES = [
            0 => 'Dom', 1 => 'Lun', 2 => 'Mar', 3 => 'Mié',
            4 => 'Jue', 5 => 'Vie', 6 => 'Sáb',
        ];

        $applyTipoFilter = function ($query) use ($tipoCita) {
            if ($tipoCita === 'vacunas') {
                $query->where('tipocita', '>', 1);
            } elseif (in_array($tipoCita, ['1', '2', '3', '4'], true)) {
                $query->where('tipocita', (int) $tipoCita);
            }

            return $query;
        };

        $applyFilters = function ($query) use ($doctorId, $applyTipoFilter) {
            if ($doctorId) {
                $query->where('doctor_id', $doctorId);
            }

            return $applyTipoFilter($query);
        };

        $labels = [];
        $keys = [];
        $asistio = [];
        $pendiente = [];
        $noAsistio = [];
        $canceladas = [];
        $isDaily = false;
        $canDrillDown = false;
        $title = '';
        $subtitle = '';
        $origenPeriodLabel = '';
        $navLabel = '';

        if ($period === '7d') {
            $isDaily = true;
            $endDate = $now->copy()->addDays($offset * 7)->endOfDay();
            $startDate = $endDate->copy()->subDays(6)->startOfDay();

            if ($startDate->format('Y-m') === $endDate->format('Y-m')) {
                $navLabel = $startDate->format('d').' - '.$endDate->format('d').' '.$mesesES[(int) $endDate->format('n')].' '.$endDate->format('Y');
            } elseif ($startDate->format('Y') === $endDate->format('Y')) {
                $navLabel = $startDate->format('d').' '.$mesesES[(int) $startDate->format('n')].' - '.$endDate->format('d').' '.$mesesES[(int) $endDate->format('n')].' '.$endDate->format('Y');
            } else {
                $navLabel = $startDate->format('d').' '.$mesesES[(int) $startDate->format('n')].' '.$startDate->format('Y').' - '.$endDate->format('d').' '.$mesesES[(int) $endDate->format('n')].' '.$endDate->format('Y');
            }

            $title = $offset === 0 ? 'Citas de los Últimos 7 Días' : 'Citas (Semana: '.$navLabel.')';
            $subtitle = 'Desglose diario de asistencia, pendientes, inasistencias y cancelaciones';
            $origenPeriodLabel = $offset === 0 ? 'Últimos 7 días' : $navLabel;

            $rows = $applyFilters(
                DB::table('citas')
                    ->select(
                        DB::raw("DATE_FORMAT(fecha, '%Y-%m-%d') as ymd"),
                        DB::raw('SUM(CASE WHEN status_id != 3 AND asiste = 1 THEN 1 ELSE 0 END) as asistio'),
                        DB::raw('SUM(CASE WHEN status_id != 3 AND asiste = 0 AND TIMESTAMP(fecha, hora) > ? THEN 1 ELSE 0 END) as pendiente'),
                        DB::raw('SUM(CASE WHEN status_id != 3 AND asiste = 0 AND TIMESTAMP(fecha, hora) <= ? THEN 1 ELSE 0 END) as no_asistio'),
                        DB::raw('SUM(CASE WHEN status_id = 3 THEN 1 ELSE 0 END) as canceladas')
                    )
                    ->addBinding([$nowDateTime, $nowDateTime], 'select')
                    ->where('company_id', $companyId)
                    ->where('borrado', 0)
                    ->whereBetween('fecha', [$startDate->toDateString(), $endDate->toDateString()])
            )
                ->groupBy('ymd')
                ->orderBy('ymd', 'asc')
                ->get()
                ->keyBy('ymd');

            for ($i = 6; $i >= 0; $i--) {
                $d = $endDate->copy()->subDays($i);
                $ymd = $d->format('Y-m-d');
                $labels[] = $diasES[(int) $d->dayOfWeek].' '.$d->format('d');
                $keys[] = $ymd;
                $row = $rows->get($ymd);
                $asistio[] = $row ? (int) $row->asistio : 0;
                $pendiente[] = $row ? (int) $row->pendiente : 0;
                $noAsistio[] = $row ? (int) $row->no_asistio : 0;
                $canceladas[] = $row ? (int) $row->canceladas : 0;
            }
        } elseif ($period === 'month') {
            $isDaily = true;
            try {
                $targetMonth = Carbon::createFromFormat('Y-m', $month ?: $now->format('Y-m'))->startOfMonth();
            } catch (\Throwable $e) {
                $targetMonth = $now->copy()->startOfMonth();
            }

            $startDate = $targetMonth->copy()->startOfMonth();
            $endDate = $targetMonth->copy()->endOfMonth();
            $monthLabel = $mesesFullES[(int) $targetMonth->format('n')].' '.$targetMonth->format('Y');

            $navLabel = $monthLabel;
            $title = 'Citas por Día ('.$monthLabel.')';
            $subtitle = 'Desglose diario de asistencia, pendientes, inasistencias y cancelaciones';
            $origenPeriodLabel = $monthLabel;

            $rows = $applyFilters(
                DB::table('citas')
                    ->select(
                        DB::raw("DATE_FORMAT(fecha, '%Y-%m-%d') as ymd"),
                        DB::raw('SUM(CASE WHEN status_id != 3 AND asiste = 1 THEN 1 ELSE 0 END) as asistio'),
                        DB::raw('SUM(CASE WHEN status_id != 3 AND asiste = 0 AND TIMESTAMP(fecha, hora) > ? THEN 1 ELSE 0 END) as pendiente'),
                        DB::raw('SUM(CASE WHEN status_id != 3 AND asiste = 0 AND TIMESTAMP(fecha, hora) <= ? THEN 1 ELSE 0 END) as no_asistio'),
                        DB::raw('SUM(CASE WHEN status_id = 3 THEN 1 ELSE 0 END) as canceladas')
                    )
                    ->addBinding([$nowDateTime, $nowDateTime], 'select')
                    ->where('company_id', $companyId)
                    ->where('borrado', 0)
                    ->whereBetween('fecha', [$startDate->toDateString(), $endDate->toDateString()])
            )
                ->groupBy('ymd')
                ->orderBy('ymd', 'asc')
                ->get()
                ->keyBy('ymd');

            $daysInMonth = $targetMonth->daysInMonth;
            for ($day = 1; $day <= $daysInMonth; $day++) {
                $d = $targetMonth->copy()->day($day);
                $ymd = $d->format('Y-m-d');
                $labels[] = str_pad((string) $day, 2, '0', STR_PAD_LEFT);
                $keys[] = $ymd;
                $row = $rows->get($ymd);
                $asistio[] = $row ? (int) $row->asistio : 0;
                $pendiente[] = $row ? (int) $row->pendiente : 0;
                $noAsistio[] = $row ? (int) $row->no_asistio : 0;
                $canceladas[] = $row ? (int) $row->canceladas : 0;
            }
        } elseif ($period === '12m') {
            $canDrillDown = true;
            $startDate = Carbon::create($targetYear, 1, 1)->startOfDay();
            $endDate = Carbon::create($targetYear, 12, 31)->endOfDay();

            $navLabel = 'Año '.$targetYear;
            $title = 'Citas por Mes (Año '.$targetYear.')';
            $subtitle = 'Haz clic en cualquier mes para ver su desglose por día';
            $origenPeriodLabel = 'Año '.$targetYear;

            $rows = $applyFilters(
                DB::table('citas')
                    ->select(
                        DB::raw("DATE_FORMAT(fecha, '%Y-%m') as ym"),
                        DB::raw('SUM(CASE WHEN status_id != 3 AND asiste = 1 THEN 1 ELSE 0 END) as asistio'),
                        DB::raw('SUM(CASE WHEN status_id != 3 AND asiste = 0 AND TIMESTAMP(fecha, hora) > ? THEN 1 ELSE 0 END) as pendiente'),
                        DB::raw('SUM(CASE WHEN status_id != 3 AND asiste = 0 AND TIMESTAMP(fecha, hora) <= ? THEN 1 ELSE 0 END) as no_asistio'),
                        DB::raw('SUM(CASE WHEN status_id = 3 THEN 1 ELSE 0 END) as canceladas')
                    )
                    ->addBinding([$nowDateTime, $nowDateTime], 'select')
                    ->where('company_id', $companyId)
                    ->where('borrado', 0)
                    ->whereBetween('fecha', [$startDate->toDateString(), $endDate->toDateString()])
            )
                ->groupBy('ym')
                ->orderBy('ym', 'asc')
                ->get()
                ->keyBy('ym');

            for ($mNum = 1; $mNum <= 12; $mNum++) {
                $ym = sprintf('%04d-%02d', $targetYear, $mNum);
                $labels[] = $mesesES[$mNum];
                $keys[] = $ym;
                $row = $rows->get($ym);
                $asistio[] = $row ? (int) $row->asistio : 0;
                $pendiente[] = $row ? (int) $row->pendiente : 0;
                $noAsistio[] = $row ? (int) $row->no_asistio : 0;
                $canceladas[] = $row ? (int) $row->canceladas : 0;
            }
        } else {
            // 6 meses navegable por bloques de 6 meses
            $canDrillDown = true;
            $endMonth = $now->copy()->startOfMonth()->addMonths($offset * 6);
            $startDate = $endMonth->copy()->subMonths(5)->startOfMonth();
            $endDate = $endMonth->copy()->endOfMonth();

            if ($startDate->format('Y') === $endDate->format('Y')) {
                $navLabel = $mesesES[(int) $startDate->format('n')].' - '.$mesesES[(int) $endDate->format('n')].' '.$endDate->format('Y');
            } else {
                $navLabel = $mesesES[(int) $startDate->format('n')].' '.$startDate->format('Y').' - '.$mesesES[(int) $endDate->format('n')].' '.$endDate->format('Y');
            }

            $title = $offset === 0 ? 'Citas por Mes (Últimos 6 meses)' : 'Citas por Mes ('.$navLabel.')';
            $subtitle = 'Haz clic en cualquier mes para ver su desglose por día';
            $origenPeriodLabel = $offset === 0 ? 'Últimos 6 meses' : $navLabel;

            $rows = $applyFilters(
                DB::table('citas')
                    ->select(
                        DB::raw("DATE_FORMAT(fecha, '%Y-%m') as ym"),
                        DB::raw('SUM(CASE WHEN status_id != 3 AND asiste = 1 THEN 1 ELSE 0 END) as asistio'),
                        DB::raw('SUM(CASE WHEN status_id != 3 AND asiste = 0 AND TIMESTAMP(fecha, hora) > ? THEN 1 ELSE 0 END) as pendiente'),
                        DB::raw('SUM(CASE WHEN status_id != 3 AND asiste = 0 AND TIMESTAMP(fecha, hora) <= ? THEN 1 ELSE 0 END) as no_asistio'),
                        DB::raw('SUM(CASE WHEN status_id = 3 THEN 1 ELSE 0 END) as canceladas')
                    )
                    ->addBinding([$nowDateTime, $nowDateTime], 'select')
                    ->where('company_id', $companyId)
                    ->where('borrado', 0)
                    ->whereBetween('fecha', [$startDate->toDateString(), $endDate->toDateString()])
            )
                ->groupBy('ym')
                ->orderBy('ym', 'asc')
                ->get()
                ->keyBy('ym');

            for ($i = 5; $i >= 0; $i--) {
                $m = $endMonth->copy()->subMonths($i);
                $ym = $m->format('Y-m');
                $labels[] = $mesesES[(int) $m->format('n')].' '.$m->format('Y');
                $keys[] = $ym;
                $row = $rows->get($ym);
                $asistio[] = $row ? (int) $row->asistio : 0;
                $pendiente[] = $row ? (int) $row->pendiente : 0;
                $noAsistio[] = $row ? (int) $row->no_asistio : 0;
                $canceladas[] = $row ? (int) $row->canceladas : 0;
            }
        }

        // Origen de citas sincronizado con el mismo periodo y filtros (Consultorio vs IA Gemini)
        $origenRows = $applyFilters(
            DB::table('citas')
                ->select(
                    DB::raw('COALESCE(origen_registro, 0) as origen'),
                    DB::raw('COUNT(*) as total')
                )
                ->where('company_id', $companyId)
                ->where('borrado', 0)
                ->whereBetween('fecha', [$startDate->toDateString(), $endDate->toDateString()])
                ->whereIn(DB::raw('COALESCE(origen_registro, 0)'), [0, 2])
        )
            ->groupBy('origen')
            ->pluck('total', 'origen')
            ->toArray();

        $origen = [
            'consultorio' => (int) ($origenRows[0] ?? 0),
            'gemini' => (int) ($origenRows[2] ?? 0),
        ];

        // Desglose compacto por siglas de responsable (solo si la compañía tiene más de 1 activo)
        $activeDoctors = Doctor::where('company_id', $companyId)
            ->where('activo', 1)
            ->orderBy('name', 'asc')
            ->get(['id', 'name', 'siglas']);

        $doctorsBreakdown = [];
        $doctorsBreakdownTotal = 0;

        if ($activeDoctors->count() > 1) {
            $doctorCounts = $applyTipoFilter(
                DB::table('citas')
                    ->select('doctor_id', DB::raw('COUNT(*) as total'))
                    ->where('company_id', $companyId)
                    ->where('borrado', 0)
                    ->whereBetween('fecha', [$startDate->toDateString(), $endDate->toDateString()])
            )
                ->groupBy('doctor_id')
                ->pluck('total', 'doctor_id')
                ->toArray();

            $doctorsBreakdownTotal = (int) array_sum($doctorCounts);

            foreach ($activeDoctors as $doc) {
                $siglas = trim((string) ($doc->siglas ?? ''));
                if ($siglas === '') {
                    $parts = preg_split('/\s+/', trim((string) $doc->name));
                    $siglas = strtoupper(substr($parts[0] ?? 'D', 0, 1).substr($parts[1] ?? '', 0, 1));
                }

                $doctorsBreakdown[] = [
                    'id' => (int) $doc->id,
                    'name' => (string) $doc->name,
                    'siglas' => $siglas,
                    'total' => (int) ($doctorCounts[$doc->id] ?? 0),
                ];
            }
        }

        $totalAsistio = array_sum($asistio);
        $totalPendiente = array_sum($pendiente);
        $totalNoAsistio = array_sum($noAsistio);
        $totalCanceladas = array_sum($canceladas);
        $totalTranscurridas = $totalAsistio + $totalNoAsistio;

        return [
            'period' => $period,
            'month' => $month ?: $now->format('Y-m'),
            'offset' => $offset,
            'year' => $targetYear,
            'nav_label' => $navLabel,
            'is_daily' => $isDaily,
            'can_drill_down' => $canDrillDown,
            'title' => $title,
            'subtitle' => $subtitle,
            'origen_period_label' => $origenPeriodLabel,
            'labels' => $labels,
            'keys' => $keys,
            'asistio' => $asistio,
            'pendiente' => $pendiente,
            'no_asistio' => $noAsistio,
            'canceladas' => $canceladas,
            'origen' => $origen,
            'doctors_breakdown' => $doctorsBreakdown,
            'doctors_breakdown_total' => $doctorsBreakdownTotal,
            'summary' => [
                'asistio' => $totalAsistio,
                'pendiente' => $totalPendiente,
                'no_asistio' => $totalNoAsistio,
                'canceladas' => $totalCanceladas,
                'total' => $totalAsistio + $totalPendiente + $totalNoAsistio + $totalCanceladas,
                'asistencia_pct' => $totalTranscurridas > 0 ? round(($totalAsistio / $totalTranscurridas) * 100) : 0,
            ],
        ];
    }

    /**
     * Construye el payload de gráficas de mensajes enviados por campaña (Barras + Dona por estatus).
     */
    private function buildCampaignChartPayload(
        int $companyId,
        string $period = '6m',
        ?string $month = null,
        ?int $campaignTypeId = null,
        int $offset = 0,
        ?int $year = null
    ): array {
        $now = Carbon::now();
        $targetYear = $year ?: (int) $now->year;

        $mesesES = [
            1 => 'Ene', 2 => 'Feb', 3 => 'Mar', 4 => 'Abr',
            5 => 'May', 6 => 'Jun', 7 => 'Jul', 8 => 'Ago',
            9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dic',
        ];
        $mesesFullES = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre',
        ];
        $diasES = [
            0 => 'Dom', 1 => 'Lun', 2 => 'Mar', 3 => 'Mié',
            4 => 'Jue', 5 => 'Vie', 6 => 'Sáb',
        ];

        $baseQuery = function (Carbon $startDate, Carbon $endDate) use ($companyId, $campaignTypeId) {
            $q = DB::table('messages as m')
                ->join('wa_campaings as c', 'c.id', '=', 'm.campaign_id')
                ->where('m.company_id', $companyId)
                ->where('m.is_campign_messages', 1)
                ->where('c.company_id', $companyId)
                ->whereNull('c.contact_id')
                ->where('c.is_bot', 0)
                ->where('c.is_api', 0)
                ->where(function ($sub) {
                    $sub->whereNull('c.is_simple')->orWhere('c.is_simple', '!=', 1);
                })
                ->whereBetween(
                    DB::raw('COALESCE(m.mandado_at, m.created_at)'),
                    [$startDate->format('Y-m-d 00:00:00'), $endDate->format('Y-m-d 23:59:59')]
                );

            if ($campaignTypeId) {
                $q->where('c.idtipocampaña', $campaignTypeId);
            }

            return $q;
        };

        $labels = [];
        $keys = [];
        $enviados = [];
        $leidos = [];
        $contestados = [];
        $errores = [];
        $pendientesTotal = 0;
        $isDaily = false;
        $canDrillDown = false;
        $title = '';
        $subtitle = '';
        $donutPeriodLabel = '';
        $navLabel = '';

        if ($period === '7d') {
            $isDaily = true;
            $endDate = $now->copy()->addDays($offset * 7)->endOfDay();
            $startDate = $endDate->copy()->subDays(6)->startOfDay();

            if ($startDate->format('Y-m') === $endDate->format('Y-m')) {
                $navLabel = $startDate->format('d').' - '.$endDate->format('d').' '.$mesesES[(int) $endDate->format('n')].' '.$endDate->format('Y');
            } elseif ($startDate->format('Y') === $endDate->format('Y')) {
                $navLabel = $startDate->format('d').' '.$mesesES[(int) $startDate->format('n')].' - '.$endDate->format('d').' '.$mesesES[(int) $endDate->format('n')].' '.$endDate->format('Y');
            } else {
                $navLabel = $startDate->format('d').' '.$mesesES[(int) $startDate->format('n')].' '.$startDate->format('Y').' - '.$endDate->format('d').' '.$mesesES[(int) $endDate->format('n')].' '.$endDate->format('Y');
            }

            $title = $offset === 0 ? 'Mensajes de Campaña (Últimos 7 Días)' : 'Mensajes de Campaña ('.$navLabel.')';
            $subtitle = 'Desglose diario de entregados, leídos, contestados y errores';
            $donutPeriodLabel = $offset === 0 ? 'Últimos 7 días' : $navLabel;

            $rows = $baseQuery($startDate, $endDate)
                ->select(
                    DB::raw("DATE_FORMAT(COALESCE(m.mandado_at, m.created_at), '%Y-%m-%d') as ymd"),
                    DB::raw('SUM(CASE WHEN m.status IN (2, 3) THEN 1 ELSE 0 END) as enviados'),
                    DB::raw('SUM(CASE WHEN m.status = 4 THEN 1 ELSE 0 END) as leidos'),
                    DB::raw('SUM(CASE WHEN m.status = 6 THEN 1 ELSE 0 END) as contestados'),
                    DB::raw('SUM(CASE WHEN m.status = 5 THEN 1 ELSE 0 END) as errores'),
                    DB::raw('SUM(CASE WHEN m.status IN (0, 1) THEN 1 ELSE 0 END) as pendientes')
                )
                ->groupBy('ymd')
                ->orderBy('ymd', 'asc')
                ->get()
                ->keyBy('ymd');

            for ($i = 6; $i >= 0; $i--) {
                $d = $endDate->copy()->subDays($i);
                $ymd = $d->format('Y-m-d');
                $labels[] = $diasES[(int) $d->dayOfWeek].' '.$d->format('d');
                $keys[] = $ymd;
                $row = $rows->get($ymd);
                $enviados[] = $row ? (int) $row->enviados : 0;
                $leidos[] = $row ? (int) $row->leidos : 0;
                $contestados[] = $row ? (int) $row->contestados : 0;
                $errores[] = $row ? (int) $row->errores : 0;
                $pendientesTotal += $row ? (int) $row->pendientes : 0;
            }
        } elseif ($period === 'month') {
            $isDaily = true;
            try {
                $targetMonth = Carbon::createFromFormat('Y-m', $month ?: $now->format('Y-m'))->startOfMonth();
            } catch (\Throwable $e) {
                $targetMonth = $now->copy()->startOfMonth();
            }

            $startDate = $targetMonth->copy()->startOfMonth();
            $endDate = $targetMonth->copy()->endOfMonth();
            $monthLabel = $mesesFullES[(int) $targetMonth->format('n')].' '.$targetMonth->format('Y');

            $navLabel = $monthLabel;
            $title = 'Mensajes de Campaña por Día ('.$monthLabel.')';
            $subtitle = 'Desglose diario de entregados, leídos, contestados y errores';
            $donutPeriodLabel = $monthLabel;

            $rows = $baseQuery($startDate, $endDate)
                ->select(
                    DB::raw("DATE_FORMAT(COALESCE(m.mandado_at, m.created_at), '%Y-%m-%d') as ymd"),
                    DB::raw('SUM(CASE WHEN m.status IN (2, 3) THEN 1 ELSE 0 END) as enviados'),
                    DB::raw('SUM(CASE WHEN m.status = 4 THEN 1 ELSE 0 END) as leidos'),
                    DB::raw('SUM(CASE WHEN m.status = 6 THEN 1 ELSE 0 END) as contestados'),
                    DB::raw('SUM(CASE WHEN m.status = 5 THEN 1 ELSE 0 END) as errores'),
                    DB::raw('SUM(CASE WHEN m.status IN (0, 1) THEN 1 ELSE 0 END) as pendientes')
                )
                ->groupBy('ymd')
                ->orderBy('ymd', 'asc')
                ->get()
                ->keyBy('ymd');

            $daysInMonth = $targetMonth->daysInMonth;
            for ($day = 1; $day <= $daysInMonth; $day++) {
                $d = $targetMonth->copy()->day($day);
                $ymd = $d->format('Y-m-d');
                $labels[] = str_pad((string) $day, 2, '0', STR_PAD_LEFT);
                $keys[] = $ymd;
                $row = $rows->get($ymd);
                $enviados[] = $row ? (int) $row->enviados : 0;
                $leidos[] = $row ? (int) $row->leidos : 0;
                $contestados[] = $row ? (int) $row->contestados : 0;
                $errores[] = $row ? (int) $row->errores : 0;
                $pendientesTotal += $row ? (int) $row->pendientes : 0;
            }
        } elseif ($period === '12m') {
            $canDrillDown = true;
            $startDate = Carbon::create($targetYear, 1, 1)->startOfDay();
            $endDate = Carbon::create($targetYear, 12, 31)->endOfDay();

            $navLabel = 'Año '.$targetYear;
            $title = 'Mensajes de Campaña por Mes (Año '.$targetYear.')';
            $subtitle = 'Haz clic en cualquier mes para ver su desglose por día';
            $donutPeriodLabel = 'Año '.$targetYear;

            $rows = $baseQuery($startDate, $endDate)
                ->select(
                    DB::raw("DATE_FORMAT(COALESCE(m.mandado_at, m.created_at), '%Y-%m') as ym"),
                    DB::raw('SUM(CASE WHEN m.status IN (2, 3) THEN 1 ELSE 0 END) as enviados'),
                    DB::raw('SUM(CASE WHEN m.status = 4 THEN 1 ELSE 0 END) as leidos'),
                    DB::raw('SUM(CASE WHEN m.status = 6 THEN 1 ELSE 0 END) as contestados'),
                    DB::raw('SUM(CASE WHEN m.status = 5 THEN 1 ELSE 0 END) as errores'),
                    DB::raw('SUM(CASE WHEN m.status IN (0, 1) THEN 1 ELSE 0 END) as pendientes')
                )
                ->groupBy('ym')
                ->orderBy('ym', 'asc')
                ->get()
                ->keyBy('ym');

            for ($mNum = 1; $mNum <= 12; $mNum++) {
                $ym = sprintf('%04d-%02d', $targetYear, $mNum);
                $labels[] = $mesesES[$mNum];
                $keys[] = $ym;
                $row = $rows->get($ym);
                $enviados[] = $row ? (int) $row->enviados : 0;
                $leidos[] = $row ? (int) $row->leidos : 0;
                $contestados[] = $row ? (int) $row->contestados : 0;
                $errores[] = $row ? (int) $row->errores : 0;
                $pendientesTotal += $row ? (int) $row->pendientes : 0;
            }
        } else {
            $canDrillDown = true;
            $endMonth = $now->copy()->startOfMonth()->addMonths($offset * 6);
            $startDate = $endMonth->copy()->subMonths(5)->startOfMonth();
            $endDate = $endMonth->copy()->endOfMonth();

            if ($startDate->format('Y') === $endDate->format('Y')) {
                $navLabel = $mesesES[(int) $startDate->format('n')].' - '.$mesesES[(int) $endDate->format('n')].' '.$endDate->format('Y');
            } else {
                $navLabel = $mesesES[(int) $startDate->format('n')].' '.$startDate->format('Y').' - '.$mesesES[(int) $endDate->format('n')].' '.$endDate->format('Y');
            }

            $title = $offset === 0 ? 'Mensajes de Campaña (Últimos 6 meses)' : 'Mensajes de Campaña ('.$navLabel.')';
            $subtitle = 'Haz clic en cualquier mes para ver su desglose por día';
            $donutPeriodLabel = $offset === 0 ? 'Últimos 6 meses' : $navLabel;

            $rows = $baseQuery($startDate, $endDate)
                ->select(
                    DB::raw("DATE_FORMAT(COALESCE(m.mandado_at, m.created_at), '%Y-%m') as ym"),
                    DB::raw('SUM(CASE WHEN m.status IN (2, 3) THEN 1 ELSE 0 END) as enviados'),
                    DB::raw('SUM(CASE WHEN m.status = 4 THEN 1 ELSE 0 END) as leidos'),
                    DB::raw('SUM(CASE WHEN m.status = 6 THEN 1 ELSE 0 END) as contestados'),
                    DB::raw('SUM(CASE WHEN m.status = 5 THEN 1 ELSE 0 END) as errores'),
                    DB::raw('SUM(CASE WHEN m.status IN (0, 1) THEN 1 ELSE 0 END) as pendientes')
                )
                ->groupBy('ym')
                ->orderBy('ym', 'asc')
                ->get()
                ->keyBy('ym');

            for ($i = 5; $i >= 0; $i--) {
                $m = $endMonth->copy()->subMonths($i);
                $ym = $m->format('Y-m');
                $labels[] = $mesesES[(int) $m->format('n')].' '.$m->format('Y');
                $keys[] = $ym;
                $row = $rows->get($ym);
                $enviados[] = $row ? (int) $row->enviados : 0;
                $leidos[] = $row ? (int) $row->leidos : 0;
                $contestados[] = $row ? (int) $row->contestados : 0;
                $errores[] = $row ? (int) $row->errores : 0;
                $pendientesTotal += $row ? (int) $row->pendientes : 0;
            }
        }

        $totalEnviados = array_sum($enviados);
        $totalLeidos = array_sum($leidos);
        $totalContestados = array_sum($contestados);
        $totalErrores = array_sum($errores);
        $totalDespachados = $totalEnviados + $totalLeidos + $totalContestados + $totalErrores;

        return [
            'period' => $period,
            'month' => $month ?: $now->format('Y-m'),
            'offset' => $offset,
            'year' => $targetYear,
            'nav_label' => $navLabel,
            'is_daily' => $isDaily,
            'can_drill_down' => $canDrillDown,
            'title' => $title,
            'subtitle' => $subtitle,
            'donut_period_label' => $donutPeriodLabel,
            'labels' => $labels,
            'keys' => $keys,
            'enviados' => $enviados,
            'leidos' => $leidos,
            'contestados' => $contestados,
            'errores' => $errores,
            'summary' => [
                'enviados' => $totalEnviados,
                'leidos' => $totalLeidos,
                'contestados' => $totalContestados,
                'errores' => $totalErrores,
                'pendientes' => $pendientesTotal,
                'total' => $totalDespachados,
                'lectura_pct' => $totalDespachados > 0 ? round((($totalLeidos + $totalContestados) / $totalDespachados) * 100) : 0,
            ],
            'donut' => [
                'enviados' => $totalEnviados,
                'leidos' => $totalLeidos,
                'contestados' => $totalContestados,
                'errores' => $totalErrores,
                'pendientes' => $pendientesTotal,
            ],
        ];
    }

    public function asCompany()
    {
        $company = $this->getCompany();
        $user = auth()->user();

        ConfChanger::switchLanguage($company);
        ConfChanger::switchCurrency($company);

        // Visibilidad de dashboards depende únicamente de los módulos activos de la compañía
        $showCitas = $company->hasCitasEnabled();
        $showCampaigns = $company->hasCampaignsEnabled();

        // Acceso a menús/pantallas operativas depende de los permisos del usuario
        $canAccessCitasMenu = $showCitas && $user->hasAgentMenuAccess('citas');
        $canAccessCampaignsMenu = $showCampaigns && $user->hasAgentMenuAccess('campaigns');
        $canAccessContacts = $user->hasAgentMenuAccess('contacts');

        $now = Carbon::now();
        $today = $now->toDateString();
        $nowDateTime = $now->format('Y-m-d H:i:s');
        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth = $now->copy()->endOfMonth();
        $startOfPrevMonth = $now->copy()->subMonthNoOverflow()->startOfMonth();
        $endOfPrevMonth = $now->copy()->subMonthNoOverflow()->endOfMonth();

        // 1. Modo de Bot Activo + Badge de Chats Pendientes para acceso rápido (alineado 1:1 con el Chat)
        $botModeKey = (string) $company->getConfig('whatsapp_bot_mode', 'auto');
        $botModes = [
            'gemini' => [
                'label' => 'IA Gemini',
                'desc' => 'Agendado y atención inteligente',
                'color' => '#6366f1',
                'bg' => '#eef2ff',
                'icon' => 'bi-stars',
            ],
            'auto' => [
                'label' => 'Respuestas Automáticas',
                'desc' => 'Palabras clave y bienvenida',
                'color' => '#059669',
                'bg' => '#ecfdf5',
                'icon' => 'bi-robot',
            ],
            'flow' => [
                'label' => 'Flowmaker',
                'desc' => 'Flujos conversacionales',
                'color' => '#0284c7',
                'bg' => '#f0f9ff',
                'icon' => 'bi-diagram-3',
            ],
            'none' => [
                'label' => 'Desactivado',
                'desc' => 'Atención humana directa',
                'color' => '#64748b',
                'bg' => '#f1f5f9',
                'icon' => 'bi-pause-circle',
            ],
        ];
        $botInfo = $botModes[$botModeKey] ?? $botModes['auto'];

        $onlyAssigned = $user->hasRole('staff') && $company->getConfig('agent_assigned_only', 'false') != 'false';
        $recentChatsQuery = DB::table('contacts')
            ->select('id', 'phone', 'has_chat', 'is_last_message_by_contact')
            ->where('company_id', $company->id)
            ->whereNull('deleted_at')
            ->whereNotNull('last_reply_at')
            ->orderByDesc('last_reply_at')
            ->limit(250);

        if ($onlyAssigned) {
            $recentChatsQuery->where('user_id', auth()->id());
        }

        $recentChats = $recentChatsQuery->get();
        $seenPhones = [];
        $unreadChatsCount = 0;

        foreach ($recentChats as $chatRow) {
            $normPhone = preg_replace('/\D+/', '', (string) $chatRow->phone);
            $groupKey = $normPhone !== '' ? $normPhone : 'id_'.$chatRow->id;

            if (isset($seenPhones[$groupKey])) {
                continue;
            }
            $seenPhones[$groupKey] = true;

            if ((int) $chatRow->has_chat === 1 && (int) $chatRow->is_last_message_by_contact === 1) {
                $unreadChatsCount++;
            }
        }

        // 2. Contactos / Pacientes + tendencia vs mes anterior
        $contactLabelPlural = $company->getConfig('label_contact_name_plural', 'Pacientes');
        $responsableLabel = $company->getConfig('label_responsable_name_singular', 'Doctor');
        $responsableLabelPlural = $company->getConfig('label_responsable_name_plural', 'Doctores');
        $totalContacts = Contact::count();
        $contactsThisMonth = Contact::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count();
        $contactsPrevMonth = Contact::whereBetween('created_at', [$startOfPrevMonth, $endOfPrevMonth])->count();
        $contactsTrend = $contactsPrevMonth > 0
            ? round((($contactsThisMonth - $contactsPrevMonth) / $contactsPrevMonth) * 100)
            : ($contactsThisMonth > 0 ? 100 : 0);

        // Valores base por defecto (se llenan únicamente si el módulo está activo)
        $citasHoyTotal = 0;
        $citasHoyConfirmadas = 0;
        $citasHoyAsistieron = 0;
        $consultasMesTotal = 0;
        $consultasMesAsistio = 0;
        $consultasMesPendientes = 0;
        $consultasMesNoAsistio = 0;
        $consultasMesCanceladas = 0;
        $consultasTrend = 0;
        $vacunasMesTotal = 0;
        $vacunasMesAsistio = 0;
        $vacunasMesPendientes = 0;
        $vacunasMesNoAsistio = 0;
        $vacunasMesCanceladas = 0;
        $vacunasTrend = 0;
        $doctors = collect();
        $defaultDoctorId = null;
        $initialChart = [];
        $todayAppointments = [];

        if ($showCitas) {
            // 3. Citas de Hoy (excluyendo borradas y canceladas)
            $citasHoyBase = DB::table('citas')
                ->where('company_id', $company->id)
                ->where('borrado', 0)
                ->whereDate('fecha', $today);

            $citasHoyTotal = (clone $citasHoyBase)->where('status_id', '!=', 3)->count();
            $citasHoyConfirmadas = (clone $citasHoyBase)->where('status_id', 2)->count();
            $citasHoyAsistieron = (clone $citasHoyBase)->where('status_id', '!=', 3)->where('asiste', 1)->count();

            // 4. Consultas (tipocita = 1) y Vacunas (tipocita > 1) del Mes Actual + tendencia vs mes anterior
            $mesStatsRows = DB::table('citas')
                ->select(
                    DB::raw('CASE WHEN tipocita = 1 THEN 1 ELSE 2 END as grupo'),
                    DB::raw('COUNT(*) as total'),
                    DB::raw('SUM(CASE WHEN status_id != 3 AND asiste = 1 THEN 1 ELSE 0 END) as asistio'),
                    DB::raw('SUM(CASE WHEN status_id != 3 AND asiste = 0 AND TIMESTAMP(fecha, hora) > ? THEN 1 ELSE 0 END) as pendientes'),
                    DB::raw('SUM(CASE WHEN status_id != 3 AND asiste = 0 AND TIMESTAMP(fecha, hora) <= ? THEN 1 ELSE 0 END) as no_asistio'),
                    DB::raw('SUM(CASE WHEN status_id = 3 THEN 1 ELSE 0 END) as canceladas')
                )
                ->addBinding([$nowDateTime, $nowDateTime], 'select')
                ->where('company_id', $company->id)
                ->where('borrado', 0)
                ->whereBetween('fecha', [$startOfMonth->toDateString(), $endOfMonth->toDateString()])
                ->groupBy(DB::raw('CASE WHEN tipocita = 1 THEN 1 ELSE 2 END'))
                ->get()
                ->keyBy('grupo');

            $prevMesTotals = DB::table('citas')
                ->select(
                    DB::raw('CASE WHEN tipocita = 1 THEN 1 ELSE 2 END as grupo'),
                    DB::raw('COUNT(*) as total')
                )
                ->where('company_id', $company->id)
                ->where('borrado', 0)
                ->whereBetween('fecha', [$startOfPrevMonth->toDateString(), $endOfPrevMonth->toDateString()])
                ->groupBy(DB::raw('CASE WHEN tipocita = 1 THEN 1 ELSE 2 END'))
                ->pluck('total', 'grupo')
                ->toArray();

            $consultasRow = $mesStatsRows->get(1);
            $consultasMesTotal = $consultasRow ? (int) $consultasRow->total : 0;
            $consultasMesAsistio = $consultasRow ? (int) $consultasRow->asistio : 0;
            $consultasMesPendientes = $consultasRow ? (int) $consultasRow->pendientes : 0;
            $consultasMesNoAsistio = $consultasRow ? (int) $consultasRow->no_asistio : 0;
            $consultasMesCanceladas = $consultasRow ? (int) $consultasRow->canceladas : 0;
            $consultasPrevTotal = (int) ($prevMesTotals[1] ?? 0);
            $consultasTrend = $consultasPrevTotal > 0
                ? round((($consultasMesTotal - $consultasPrevTotal) / $consultasPrevTotal) * 100)
                : ($consultasMesTotal > 0 ? 100 : 0);

            $vacunasRow = $mesStatsRows->get(2);
            $vacunasMesTotal = $vacunasRow ? (int) $vacunasRow->total : 0;
            $vacunasMesAsistio = $vacunasRow ? (int) $vacunasRow->asistio : 0;
            $vacunasMesPendientes = $vacunasRow ? (int) $vacunasRow->pendientes : 0;
            $vacunasMesNoAsistio = $vacunasRow ? (int) $vacunasRow->no_asistio : 0;
            $vacunasMesCanceladas = $vacunasRow ? (int) $vacunasRow->canceladas : 0;
            $vacunasPrevTotal = (int) ($prevMesTotals[2] ?? 0);
            $vacunasTrend = $vacunasPrevTotal > 0
                ? round((($vacunasMesTotal - $vacunasPrevTotal) / $vacunasPrevTotal) * 100)
                : ($vacunasMesTotal > 0 ? 100 : 0);

            // 5. Doctores activos para filtro interactivo y mapa completo para agenda de hoy
            $doctors = Doctor::where('company_id', $company->id)
                ->where('activo', 1)
                ->orderBy('name', 'asc')
                ->get(['id', 'name', 'siglas']);

            $doctorsMap = Doctor::where('company_id', $company->id)
                ->pluck('name', 'id')
                ->toArray();

            $defaultDoctorId = $doctors->count() === 1 ? (int) $doctors->first()->id : null;

            // 6. Gráfica Inicial de Citas (Últimos 6 meses + Consulta Normal por defecto)
            $initialChart = $this->buildChartPayload($company->id, '6m', $now->format('Y-m'), $defaultDoctorId, '1', 0, (int) $now->year);

            // 7. Agenda operativa de hoy (máx 15 citas ordenadas por hora)
            $tipoCitaLabels = [
                1 => 'NORMAL',
                2 => 'VACUNA ALERGOIDE',
                3 => 'VACUNA ACUOSA',
                4 => 'VACUNA ORAL',
            ];
            $statusLabels = [
                1 => 'Agendada',
                2 => 'Confirmada',
                3 => 'Cancelada',
            ];

            $todayAppointmentsRaw = DB::table('citas')
                ->leftJoin('contacts', 'contacts.id', '=', 'citas.contact_id')
                ->select(
                    'citas.id',
                    'citas.contact_id',
                    'citas.doctor_id',
                    'citas.hora',
                    'citas.horafin',
                    'citas.tipocita',
                    'citas.status_id',
                    'citas.asiste',
                    'citas.note',
                    'contacts.name as contact_name',
                    'contacts.phone as contact_phone',
                    'contacts.expediente as contact_expediente'
                )
                ->where('citas.company_id', $company->id)
                ->where('citas.borrado', 0)
                ->whereDate('citas.fecha', $today)
                ->orderByRaw('CASE WHEN citas.status_id = 3 THEN 1 ELSE 0 END ASC')
                ->orderBy('citas.hora', 'asc')
                ->limit(15)
                ->get();

            $todayAppointments = $todayAppointmentsRaw->map(function ($ap) use ($doctorsMap, $tipoCitaLabels, $statusLabels) {
                $tipoId = (int) ($ap->tipocita ?? 1);
                $horaIni = $ap->hora ? substr((string) $ap->hora, 0, 5) : '';
                $horaFin = $ap->horafin ? substr((string) $ap->horafin, 0, 5) : '';
                $horaTexto = $tipoId > 1 ? 'Todo el día' : trim($horaIni.($horaFin ? ' - '.$horaFin : ''));

                return [
                    'id' => (int) $ap->id,
                    'contact_id' => $ap->contact_id ? (int) $ap->contact_id : null,
                    'contact_name' => mb_strtoupper(trim((string) ($ap->contact_name ?: 'Sin paciente')), 'UTF-8'),
                    'expediente' => $ap->contact_expediente ?: '',
                    'doctor_name' => $ap->doctor_id && isset($doctorsMap[$ap->doctor_id]) ? $doctorsMap[$ap->doctor_id] : 'Sin asignar',
                    'hora' => $horaTexto ?: '--:--',
                    'tipo_id' => $tipoId,
                    'tipo' => $tipoCitaLabels[$tipoId] ?? 'NORMAL',
                    'status_id' => (int) ($ap->status_id ?? 1),
                    'status' => $statusLabels[(int) ($ap->status_id ?? 1)] ?? 'Agendada',
                    'asiste' => (int) ($ap->asiste ?? 0),
                    'note' => trim((string) ($ap->note ?? '')),
                ];
            })->values()->all();
        }

        // 8. Métricas, Gráficas, Últimas 10 Campañas y Catálogo de Campañas Anteriores
        $campaignsStats = [
            'campaigns_mes_total' => 0,
            'campaigns_total' => 0,
            'campaigns_activas' => 0,
            'campaigns_trend' => 0,
            'msgs_mes_total' => 0,
            'msgs_mes_enviados' => 0,
            'msgs_mes_leidos' => 0,
            'msgs_mes_contestados' => 0,
            'msgs_mes_errores' => 0,
            'msgs_mes_pendientes' => 0,
            'msgs_trend' => 0,
            'lectura_pct' => 0,
            'respuesta_pct' => 0,
        ];
        $campaignTypes = [];
        $initialCampaignChart = [];
        $recentCampaigns = [];
        $olderCampaigns = [];

        if ($showCampaigns) {
            $summary = $this->buildCampaignsSummaryData($company->id, $now, true);
            $campaignsStats = $summary['campaigns_stats'];
            $recentCampaigns = $summary['recent_campaigns'];
            $olderCampaigns = $summary['older_campaigns'];

            $campaignTypes = CampaignType::orderBy('name', 'asc')
                ->get(['id', 'name'])
                ->toArray();

            $initialCampaignChart = $this->buildCampaignChartPayload($company->id, '6m', $now->format('Y-m'), null, 0, (int) $now->year);
        }

        return [
            'show_citas' => $showCitas,
            'show_campaigns' => $showCampaigns,
            'can_access_citas_menu' => $canAccessCitasMenu,
            'can_access_campaigns_menu' => $canAccessCampaignsMenu,
            'can_access_contacts' => $canAccessContacts,
            'bot_mode' => $botInfo,
            'unread_chats' => $unreadChatsCount,
            'contact_label' => $contactLabelPlural,
            'responsable_label' => $responsableLabel,
            'responsable_label_plural' => $responsableLabelPlural,
            'contacts_total' => $totalContacts,
            'contacts_month' => $contactsThisMonth,
            'contacts_trend' => $contactsTrend,
            'citas_hoy_total' => $citasHoyTotal,
            'citas_hoy_confirmadas' => $citasHoyConfirmadas,
            'citas_hoy_asistieron' => $citasHoyAsistieron,
            'consultas_mes_total' => $consultasMesTotal,
            'consultas_mes_asistio' => $consultasMesAsistio,
            'consultas_mes_pendientes' => $consultasMesPendientes,
            'consultas_mes_no_asistio' => $consultasMesNoAsistio,
            'consultas_mes_canceladas' => $consultasMesCanceladas,
            'consultas_trend' => $consultasTrend,
            'vacunas_mes_total' => $vacunasMesTotal,
            'vacunas_mes_asistio' => $vacunasMesAsistio,
            'vacunas_mes_pendientes' => $vacunasMesPendientes,
            'vacunas_mes_no_asistio' => $vacunasMesNoAsistio,
            'vacunas_mes_canceladas' => $vacunasMesCanceladas,
            'vacunas_trend' => $vacunasTrend,
            'doctors' => $doctors->toArray(),
            'default_doctor_id' => $defaultDoctorId,
            'initial_chart' => $initialChart,
            'today_appointments' => $todayAppointments,
            'campaigns_stats' => $campaignsStats,
            'campaign_types' => $campaignTypes,
            'initial_campaign_chart' => $initialCampaignChart,
            'recent_campaigns' => $recentCampaigns,
            'older_campaigns' => $olderCampaigns,
            'current_month' => $now->format('Y-m'),
            'current_year' => (int) $now->year,
        ];
    }

    public function landing()
    {
        $locale = Cookie::get('lang') ? Cookie::get('lang') : config('settings.app_locale');
        if (isset($_GET['lang'])) {
            $locale = $_GET['lang'];
        }

        if ($locale != 'android-chrome-256x256.png') {
            App::setLocale(strtolower($locale));
            session(['applocale_change' => strtolower($locale)]);
        }

        $features = Posts::where('post_type', 'feature')->get();
        $testimonials = Posts::where('post_type', 'testimonial')->get();
        $faqs = Posts::where('post_type', 'faq')->get();
        $mainfeatures = Posts::where('post_type', 'mainfeature')->get();

        $colCounter = [1, 2, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4];
        $plans = config('settings.forceUserToPay', false)
            ? Plans::where('id', '!=', intval(config('settings.free_pricing_id')))->get()
            : Plans::get();

        $data = [
            'col' => count($plans) > 0 ? $colCounter[count($plans) - 1] : 4,
            'plans' => $plans,
            'features' => $features,
            'processes' => $features,
            'mainfeatures' => $mainfeatures,
            'locale' => strtolower($locale),
            'faqs' => $faqs,
            'testimonials' => $testimonials,
            'hasAIBots' => Module::has('flowiseai'),
        ];

        $response = new \Illuminate\Http\Response(view('wpbox::landing.index', $data));
        App::setLocale(strtolower($locale));
        $response->withCookie(cookie('lang', $locale, 120));

        return $response;
    }
}