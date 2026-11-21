<?php

namespace Modules\Wpbox\Http\Controllers;

use Akaunting\Module\Facade as Module;
use App\Http\Controllers\Controller;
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

    public function asCompany()
    {
        $company = $this->getCompany();

        ConfChanger::switchLanguage($company);
        ConfChanger::switchCurrency($company);

        $now = Carbon::now();
        $today = $now->toDateString();
        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth = $now->copy()->endOfMonth();

        // 1. Modo de Bot Activo
        $botModeKey = (string) $company->getConfig('whatsapp_bot_mode', 'auto');
        $botModes = [
            'gemini' => [
                'label' => 'IA Gemini',
                'desc' => 'Agendado, reagendado y cancelación automática',
                'color' => '#6366f1',
                'bg' => '#eef2ff',
                'icon' => 'bi-stars',
            ],
            'auto' => [
                'label' => 'Respuestas Automáticas',
                'desc' => 'Palabras clave y mensaje de bienvenida',
                'color' => '#059669',
                'bg' => '#ecfdf5',
                'icon' => 'bi-robot',
            ],
            'flow' => [
                'label' => 'Flowmaker',
                'desc' => 'Flujos conversacionales activos',
                'color' => '#0284c7',
                'bg' => '#f0f9ff',
                'icon' => 'bi-diagram-3',
            ],
            'none' => [
                'label' => 'Desactivado',
                'desc' => 'Solo recepción para atención humana',
                'color' => '#64748b',
                'bg' => '#f1f5f9',
                'icon' => 'bi-pause-circle',
            ],
        ];
        $botInfo = $botModes[$botModeKey] ?? $botModes['auto'];

        // 2. Contactos / Pacientes
        $contactLabelPlural = $company->getConfig('label_contact_name_plural', 'Pacientes');
        $totalContacts = Contact::count();
        $contactsThisMonth = Contact::where('created_at', '>=', $startOfMonth)->count();

        // 3. Citas de Hoy (excluyendo borradas y canceladas)
        $citasHoyBase = DB::table('citas')
            ->where('company_id', $company->id)
            ->where('borrado', 0)
            ->whereDate('fecha', $today);

        $citasHoyTotal = (clone $citasHoyBase)->where('status_id', '!=', 3)->count();
        $citasHoyConfirmadas = (clone $citasHoyBase)->where('status_id', 2)->count();

        // 4. Citas del Mes Actual
        $citasMesBase = DB::table('citas')
            ->where('company_id', $company->id)
            ->where('borrado', 0)
            ->whereBetween('fecha', [$startOfMonth->toDateString(), $endOfMonth->toDateString()]);

        $citasMesActivas = (clone $citasMesBase)->where('status_id', '!=', 3)->count();
        $citasMesAsistio = (clone $citasMesBase)->where('status_id', '!=', 3)->where('asiste', 1)->count();
        $citasMesCanceladas = (clone $citasMesBase)->where('status_id', 3)->count();
        $porcentajeAsistencia = $citasMesActivas > 0 ? round(($citasMesAsistio / $citasMesActivas) * 100) : 0;

        // 5. Gráfica de Barras: Citas por Mes (últimos 6 meses)
        $mesesES = [
            1 => 'Ene', 2 => 'Feb', 3 => 'Mar', 4 => 'Abr',
            5 => 'May', 6 => 'Jun', 7 => 'Jul', 8 => 'Ago',
            9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dic',
        ];

        $start6Months = $now->copy()->subMonths(5)->startOfMonth();
        $monthlyRows = DB::table('citas')
            ->select(
                DB::raw("DATE_FORMAT(fecha, '%Y-%m') as ym"),
                DB::raw('SUM(CASE WHEN status_id != 3 AND asiste = 1 THEN 1 ELSE 0 END) as asistio'),
                DB::raw('SUM(CASE WHEN status_id != 3 AND asiste = 0 THEN 1 ELSE 0 END) as no_asistio'),
                DB::raw('SUM(CASE WHEN status_id = 3 THEN 1 ELSE 0 END) as canceladas')
            )
            ->where('company_id', $company->id)
            ->where('borrado', 0)
            ->where('fecha', '>=', $start6Months->toDateString())
            ->groupBy('ym')
            ->orderBy('ym', 'asc')
            ->get()
            ->keyBy('ym');

        $chartLabels = [];
        $chartAsistio = [];
        $chartNoAsistio = [];
        $chartCanceladas = [];

        for ($i = 5; $i >= 0; $i--) {
            $m = $now->copy()->subMonths($i);
            $ym = $m->format('Y-m');
            $chartLabels[] = $mesesES[(int) $m->format('n')].' '.$m->format('Y');
            $row = $monthlyRows->get($ym);
            $chartAsistio[] = $row ? (int) $row->asistio : 0;
            $chartNoAsistio[] = $row ? (int) $row->no_asistio : 0;
            $chartCanceladas[] = $row ? (int) $row->canceladas : 0;
        }

        // 6. Gráfica de Dona: Origen de Citas del Mes (Consultorio vs IA Gemini)
        $origenRows = DB::table('citas')
            ->select('origen_registro', DB::raw('COUNT(*) as total'))
            ->where('company_id', $company->id)
            ->where('borrado', 0)
            ->whereBetween('fecha', [$startOfMonth->toDateString(), $endOfMonth->toDateString()])
            ->whereIn('origen_registro', [0, 2])
            ->groupBy('origen_registro')
            ->pluck('total', 'origen_registro')
            ->toArray();

        $origenData = [
            'consultorio' => (int) ($origenRows[0] ?? 0),
            'gemini' => (int) ($origenRows[2] ?? 0),
        ];

        return [
            'bot_mode' => $botInfo,
            'contact_label' => $contactLabelPlural,
            'contacts_total' => $totalContacts,
            'contacts_month' => $contactsThisMonth,
            'citas_hoy_total' => $citasHoyTotal,
            'citas_hoy_confirmadas' => $citasHoyConfirmadas,
            'citas_mes_activas' => $citasMesActivas,
            'citas_mes_asistio' => $citasMesAsistio,
            'citas_mes_canceladas' => $citasMesCanceladas,
            'porcentaje_asistencia' => $porcentajeAsistencia,
            'chart_monthly' => [
                'labels' => $chartLabels,
                'asistio' => $chartAsistio,
                'no_asistio' => $chartNoAsistio,
                'canceladas' => $chartCanceladas,
            ],
            'chart_origen' => $origenData,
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