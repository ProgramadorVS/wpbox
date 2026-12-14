<?php

namespace Modules\Agents\Http\Controllers;

use App\Exports\AttendanceReportExport;
use App\Http\Controllers\Controller;
use App\Models\AttendanceException;
use App\Models\AttendanceLog;
use App\Models\Company;
use App\Models\User;
use App\Services\AttendanceScheduleService;
use App\Services\DoctorBlockService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Excel as ExcelFormat;
use Maatwebsite\Excel\Facades\Excel;

class AttendanceController extends Controller
{
    public function __construct(
        private AttendanceScheduleService $scheduleService,
        private DoctorBlockService $blockService
    ) {
    }

    private function resolveCompany(): ?Company
    {
        if (method_exists($this, 'getCompany')) {
            $company = $this->getCompany();
            if ($company instanceof Company) {
                return $company;
            }
        }

        return auth()->user()?->company;
    }

    private function isOwnerOrAdmin(): bool
    {
        $user = auth()->user();

        return (bool) ($user && ($user->hasRole('owner') || $user->hasRole('admin')));
    }

    private function authorizeChecador(bool $ownerOnly = false): Company
    {
        $user = auth()->user();
        $company = $this->resolveCompany();

        if (! $user || ! $company || ! $company->hasChecadorEnabled()) {
            abort(403, 'El módulo de Reloj Checador no está habilitado para esta compañía.');
        }

        if ($ownerOnly && ! $this->isOwnerOrAdmin()) {
            abort(403, 'Solo el administrador de la compañía puede acceder a esta sección.');
        }

        if (! $ownerOnly && ! $user->hasAgentMenuAccess('checador')) {
            abort(403, 'No tienes permiso para acceder al Reloj Checador.');
        }

        return $company;
    }

    private function authorizePermisos(): Company
    {
        $user = auth()->user();
        $company = $this->resolveCompany();

        if (! $user || ! $company || ! $company->hasChecadorEnabled()) {
            abort(403, 'El módulo de Reloj Checador no está habilitado para esta compañía.');
        }

        if ($this->isOwnerOrAdmin()) {
            return $company;
        }

        if (! $user->hasAgentMenuAccess('permisos')) {
            abort(403, 'No tienes permiso para acceder al módulo de Permisos y Vacaciones.');
        }

        return $company;
    }

    private function companyNow(Company $company): Carbon
    {
        $tz = trim((string) $company->getConfig('time_zone', config('app.timezone', 'America/Mexico_City')));
        try {
            return Carbon::now($tz ?: config('app.timezone'));
        } catch (\Throwable $e) {
            return Carbon::now(config('app.timezone'));
        }
    }

    private function formatMinutes(int $minutes): string
    {
        if ($minutes <= 0) {
            return '0h 00m';
        }
        $h = intdiv($minutes, 60);
        $m = $minutes % 60;

        return sprintf('%dh %02dm', $h, $m);
    }

    private function countPendingRequests(Company $company, User $employee): int
    {
        return AttendanceException::where('company_id', $company->id)
            ->where('user_id', $employee->id)
            ->where('estatus', 'pendiente')
            ->count();
    }

    private function matchException($exceptions, int $userId, string $dateStr, ?int $turnoNum): ?AttendanceException
    {
        $matchesTurno = function (AttendanceException $ex) use ($turnoNum): bool {
            if ($ex->turno === null || $turnoNum === null) {
                return true;
            }

            return (int) $ex->turno === $turnoNum;
        };

        if ($turnoNum !== null) {
            $empExact = $exceptions->first(function (AttendanceException $ex) use ($userId, $dateStr, $turnoNum) {
                return (int) $ex->user_id === $userId
                    && $ex->fecha_inicio->toDateString() <= $dateStr
                    && $ex->fecha_fin->toDateString() >= $dateStr
                    && $ex->turno !== null
                    && (int) $ex->turno === $turnoNum;
            });

            if ($empExact) {
                return $empExact;
            }
        }

        $empAny = $exceptions->first(function (AttendanceException $ex) use ($userId, $dateStr, $matchesTurno) {
            return (int) $ex->user_id === $userId
                && $ex->fecha_inicio->toDateString() <= $dateStr
                && $ex->fecha_fin->toDateString() >= $dateStr
                && $matchesTurno($ex);
        });

        if ($empAny) {
            return $empAny;
        }

        return $exceptions->first(function (AttendanceException $ex) use ($dateStr, $matchesTurno) {
            return $ex->user_id === null
                && $ex->fecha_inicio->toDateString() <= $dateStr
                && $ex->fecha_fin->toDateString() >= $dateStr
                && $matchesTurno($ex);
        });
    }

    private function buildEmployeeRequestsList(Company $company, User $employee): array
    {
        $items = AttendanceException::with('autorizadoPor:id,name')
            ->where('company_id', $company->id)
            ->where('user_id', $employee->id)
            ->orderByRaw("FIELD(estatus, 'pendiente', 'autorizada', 'rechazada')")
            ->orderByDesc('fecha_inicio')
            ->limit(50)
            ->get();

        return $items->map(function (AttendanceException $ex) {
            $sameDay = $ex->fecha_inicio->toDateString() === $ex->fecha_fin->toDateString();

            return [
                'id' => $ex->id,
                'tipo' => $ex->tipo,
                'tipo_label' => AttendanceException::TIPOS[$ex->tipo] ?? ucfirst($ex->tipo),
                'turno' => $ex->turno,
                'turno_label' => $ex->turno_label,
                'estatus' => $ex->estatus,
                'estatus_label' => AttendanceException::ESTATUS[$ex->estatus] ?? ucfirst($ex->estatus),
                'periodo' => $sameDay
                    ? $ex->fecha_inicio->format('d/m/Y')
                    : $ex->fecha_inicio->format('d/m/Y').' a '.$ex->fecha_fin->format('d/m/Y'),
                'motivo' => $ex->motivo ?: '-',
                'comentario_owner' => $ex->comentario_owner,
                'autorizado_at' => $ex->autorizado_at ? $ex->autorizado_at->format('d/m/Y H:i') : null,
                'autorizado_por' => $ex->autorizadoPor?->name,
                'can_cancel' => $ex->estatus === 'pendiente',
            ];
        })->values()->all();
    }

    private function buildEmployeeWeekSummary(Company $company, User $employee, Carbon $now): array
    {
        $weekStart = $now->copy()->startOfWeek(Carbon::MONDAY)->startOfDay();
        $weekEnd = $now->copy()->endOfWeek(Carbon::SUNDAY)->startOfDay();
        $todayStr = $now->toDateString();
        $nowTimeStr = $now->format('H:i:s');

        $schedulesByDay = $this->scheduleService
            ->getSchedulesByUserAndDay($company->id, [$employee->id])
            ->get($employee->id, collect())
            ->map(fn ($rows) => $rows->keyBy(fn ($h) => (int) $h->turno));

        $logsByDate = AttendanceLog::where('company_id', $company->id)
            ->where('user_id', $employee->id)
            ->whereDate('fecha', '>=', $weekStart->toDateString())
            ->whereDate('fecha', '<=', $weekEnd->toDateString())
            ->orderBy('fecha')
            ->orderBy('turno')
            ->get()
            ->groupBy(fn ($l) => $l->fecha->toDateString())
            ->map(fn ($dayLogs) => $dayLogs->keyBy(fn ($l) => (int) $l->turno));

        $exceptions = AttendanceException::where('company_id', $company->id)
            ->where('estatus', 'autorizada')
            ->whereDate('fecha_inicio', '<=', $weekEnd->toDateString())
            ->whereDate('fecha_fin', '>=', $weekStart->toDateString())
            ->where(function ($q) use ($employee) {
                $q->whereNull('user_id')->orWhere('user_id', $employee->id);
            })
            ->get();

        $clinicalBlocksByDate = $this->blockService
            ->getDoctorBlocksForAttendance($company->id, [$employee->id], $weekStart->toDateString(), $weekEnd->toDateString())
            ->get($employee->id, collect());

        $diasNombre = [
            0 => 'Domingo',
            1 => 'Lunes',
            2 => 'Martes',
            3 => 'Miércoles',
            4 => 'Jueves',
            5 => 'Viernes',
            6 => 'Sábado',
        ];

        $kpis = [
            'asistencias' => 0,
            'retardos' => 0,
            'faltas' => 0,
            'minutos_trabajados' => 0,
        ];

        $days = [];
        $cursor = $weekStart->copy();

        while ($cursor->lessThanOrEqualTo($weekEnd)) {
            $dateStr = $cursor->toDateString();
            $dow = $cursor->dayOfWeek;
            $isToday = $dateStr === $todayStr;
            $isPast = $dateStr < $todayStr;

            $daySchedules = $schedulesByDay->get($dow, collect());
            $dayLogs = $logsByDate->get($dateStr, collect());
            $dayClinicalBlocks = $clinicalBlocksByDate->get($dateStr, collect());

            $turnosData = [];
            $turnosKeys = collect(array_unique(array_merge(
                $daySchedules->keys()->all(),
                $dayLogs->keys()->all()
            )))->sort()->values();

            if ($turnosKeys->isEmpty()) {
                $empException = $this->matchException($exceptions, $employee->id, $dateStr, null);
                if ($empException) {
                    $tipoLabel = AttendanceException::TIPOS[$empException->tipo] ?? ucfirst($empException->tipo);
                    $turnosData[] = [
                        'turno' => $empException->turno,
                        'horario' => null,
                        'entrada' => null,
                        'salida' => null,
                        'retardo_min' => 0,
                        'estatus_label' => $tipoLabel,
                        'color' => 'info',
                    ];
                }
            } else {
                foreach ($turnosKeys as $tNum) {
                    /** @var AttendanceLog|null $log */
                    $log = $dayLogs->get($tNum);
                    $sched = $daySchedules->get($tNum);

                    $horarioStr = $sched
                        ? substr((string) $sched->hora_inicio, 0, 5).' - '.substr((string) $sched->hora_fin, 0, 5)
                        : ($log && $log->hora_entrada_prog && $log->hora_salida_prog
                            ? substr((string) $log->hora_entrada_prog, 0, 5).' - '.substr((string) $log->hora_salida_prog, 0, 5)
                            : 'Extra');

                    if ($log) {
                        $kpis['minutos_trabajados'] += (int) $log->minutos_trabajados;
                        $isReg = (bool) $log->entrada_regularizada || (bool) $log->salida_regularizada;

                        if ($isReg) {
                            $color = 'reg';
                            $label = 'Regularizada';
                            $kpis['asistencias']++;
                        } elseif ($log->entrada_at && ! $log->salida_at && $isPast) {
                            $color = 'err';
                            $label = 'Omisión salida';
                        } elseif ($log->estatus_entrada === 'RETARDO') {
                            $color = 'warn';
                            $label = 'Retardo (+'.(int) $log->minutos_retardo.'m)';
                            $kpis['retardos']++;
                        } else {
                            $color = 'ok';
                            $label = $log->salida_at ? 'A tiempo' : 'En turno';
                            $kpis['asistencias']++;
                        }

                        $turnosData[] = [
                            'turno' => (int) $tNum,
                            'horario' => $horarioStr,
                            'entrada' => $log->entrada_at ? $log->entrada_at->format('H:i') : null,
                            'salida' => $log->salida_at ? $log->salida_at->format('H:i') : ($isToday ? 'En turno' : null),
                            'retardo_min' => (int) $log->minutos_retardo,
                            'estatus_label' => $label,
                            'color' => $color,
                        ];
                    } elseif ($sched) {
                        $turnoException = $this->matchException($exceptions, $employee->id, $dateStr, (int) $tNum);
                        $clinicalBlock = (! $turnoException && $dayClinicalBlocks->isNotEmpty())
                            ? $this->blockService->findClinicalBlockCoveringShift($dayClinicalBlocks, (string) $sched->hora_inicio, (string) $sched->hora_fin)
                            : null;

                        if ($turnoException) {
                            $tipoLabel = AttendanceException::TIPOS[$turnoException->tipo] ?? ucfirst($turnoException->tipo);
                            $turnosData[] = [
                                'turno' => (int) $tNum,
                                'horario' => $horarioStr,
                                'entrada' => null,
                                'salida' => null,
                                'retardo_min' => 0,
                                'estatus_label' => $tipoLabel,
                                'color' => 'info',
                            ];
                        } elseif ($clinicalBlock) {
                            $turnosData[] = [
                                'turno' => (int) $tNum,
                                'horario' => $horarioStr,
                                'entrada' => null,
                                'salida' => null,
                                'retardo_min' => 0,
                                'estatus_label' => 'Día sin cita',
                                'color' => 'info',
                            ];
                        } elseif ($isPast || ($isToday && (string) $sched->hora_fin < $nowTimeStr)) {
                            $kpis['faltas']++;
                            $turnosData[] = [
                                'turno' => (int) $tNum,
                                'horario' => $horarioStr,
                                'entrada' => null,
                                'salida' => null,
                                'retardo_min' => 0,
                                'estatus_label' => 'Falta',
                                'color' => 'err',
                            ];
                        } else {
                            $turnosData[] = [
                                'turno' => (int) $tNum,
                                'horario' => $horarioStr,
                                'entrada' => null,
                                'salida' => null,
                                'retardo_min' => 0,
                                'estatus_label' => $isToday ? 'Próximo' : 'Programado',
                                'color' => 'muted',
                            ];
                        }
                    }
                }
            }

            $days[] = [
                'fecha_fmt' => $cursor->format('d/m'),
                'nombre' => $diasNombre[$dow] ?? '',
                'is_today' => $isToday,
                'is_rest' => empty($turnosData),
                'turnos' => $turnosData,
            ];

            $cursor->addDay();
        }

        return [
            'empleado' => $employee->name,
            'rango' => $weekStart->format('d/m/Y').' al '.$weekEnd->format('d/m/Y'),
            'kpis' => [
                'asistencias' => $kpis['asistencias'],
                'retardos' => $kpis['retardos'],
                'faltas' => $kpis['faltas'],
                'horas_fmt' => $this->formatMinutes($kpis['minutos_trabajados']),
            ],
            'days' => $days,
        ];
    }

    private function resolveDateRange(Request $request, Carbon $now): array
    {
        $defaultStart = $now->day <= 15
            ? $now->copy()->startOfMonth()
            : $now->copy()->startOfMonth()->addDays(15);
        $defaultEnd = $now->copy();

        try {
            $start = $request->filled('fecha_inicio')
                ? Carbon::parse($request->input('fecha_inicio'), $now->timezone)->startOfDay()
                : $defaultStart->startOfDay();
        } catch (\Throwable $e) {
            $start = $defaultStart->startOfDay();
        }

        try {
            $end = $request->filled('fecha_fin')
                ? Carbon::parse($request->input('fecha_fin'), $now->timezone)->startOfDay()
                : $defaultEnd->startOfDay();
        } catch (\Throwable $e) {
            $end = $defaultEnd->startOfDay();
        }

        if ($end->lessThan($start)) {
            $end = $start->copy();
        }

        if ($start->diffInDays($end) > 93) {
            $end = $start->copy()->addDays(93);
        }

        return [$start, $end];
    }

    private function buildReportData(
        Company $company,
        Carbon $startDate,
        Carbon $endDate,
        ?int $filterUserId,
        ?string $filterStatus,
        Carbon $now
    ): array {
        $employees = $this->scheduleService->getChecadorEmployees($company, $filterUserId);
        $employeeIds = $employees->pluck('id')->all();

        if (empty($employeeIds)) {
            return [
                'rows' => [],
                'kpis' => [
                    'asistencias' => 0,
                    'retardos' => 0,
                    'faltas' => 0,
                    'omisiones' => 0,
                    'excepciones' => 0,
                    'minutos_trabajados' => 0,
                    'horas_trabajadas_fmt' => '0h 00m',
                    'minutos_retardo' => 0,
                ],
            ];
        }

        $schedulesByUser = $this->scheduleService->getSchedulesByUserAndDay($company->id, $employeeIds);

        $logsByUserDate = AttendanceLog::where('company_id', $company->id)
            ->whereIn('user_id', $employeeIds)
            ->whereDate('fecha', '>=', $startDate->toDateString())
            ->whereDate('fecha', '<=', $endDate->toDateString())
            ->orderBy('fecha')
            ->orderBy('turno')
            ->get()
            ->groupBy('user_id')
            ->map(function ($items) {
                return $items->groupBy(fn ($l) => $l->fecha->toDateString())
                    ->map(fn ($dayLogs) => $dayLogs->keyBy(fn ($l) => (int) $l->turno));
            });

        $exceptions = AttendanceException::where('company_id', $company->id)
            ->where('estatus', 'autorizada')
            ->whereDate('fecha_inicio', '<=', $endDate->toDateString())
            ->whereDate('fecha_fin', '>=', $startDate->toDateString())
            ->where(function ($q) use ($employeeIds) {
                $q->whereNull('user_id')->orWhereIn('user_id', $employeeIds);
            })
            ->get();

        $clinicalBlocksByUser = $this->blockService->getDoctorBlocksForAttendance(
            $company->id,
            $employeeIds,
            $startDate->toDateString(),
            $endDate->toDateString()
        );

        $diasNombre = [0 => 'Dom', 1 => 'Lun', 2 => 'Mar', 3 => 'Mié', 4 => 'Jue', 5 => 'Vie', 6 => 'Sáb'];
        $todayStr = $now->toDateString();
        $nowTimeStr = $now->format('H:i:s');
        $rows = [];

        $cursor = $startDate->copy();
        while ($cursor->lessThanOrEqualTo($endDate)) {
            $dateStr = $cursor->toDateString();
            $fechaFmt = $cursor->format('d/m/Y');
            $dayOfWeek = $cursor->dayOfWeek;
            $diaNombre = $diasNombre[$dayOfWeek] ?? '';

            foreach ($employees as $emp) {
                $daySchedules = $schedulesByUser->get($emp->id)?->get($dayOfWeek, collect())?->keyBy(fn ($h) => (int) $h->turno) ?? collect();
                $dayLogs = $logsByUserDate->get($emp->id)?->get($dateStr, collect()) ?? collect();
                $dayClinicalBlocks = $clinicalBlocksByUser->get($emp->id)?->get($dateStr, collect()) ?? collect();

                if ($dayLogs->isNotEmpty()) {
                    $turnos = collect(array_unique(array_merge(
                        $daySchedules->keys()->all(),
                        $dayLogs->keys()->all()
                    )))->sort()->values();

                    foreach ($turnos as $turnoNum) {
                        /** @var AttendanceLog|null $log */
                        $log = $dayLogs->get($turnoNum);
                        $sched = $daySchedules->get($turnoNum);

                        if ($log) {
                            $progStr = ($log->hora_entrada_prog && $log->hora_salida_prog)
                                ? substr((string) $log->hora_entrada_prog, 0, 5).' - '.substr((string) $log->hora_salida_prog, 0, 5)
                                : ($sched ? substr((string) $sched->hora_inicio, 0, 5).' - '.substr((string) $sched->hora_fin, 0, 5) : null);

                            $isReg = (bool) $log->entrada_regularizada || (bool) $log->salida_regularizada;

                            if ($isReg) {
                                $estatusGeneral = 'REGULARIZADA';
                                $estatusLabel = 'Regularizada';
                            } elseif ($log->entrada_at && ! $log->salida_at && $dateStr < $todayStr) {
                                $estatusGeneral = 'OMISION_SALIDA';
                                $estatusLabel = 'Omisión Salida';
                            } elseif ($log->estatus_entrada === 'RETARDO') {
                                $estatusGeneral = 'RETARDO';
                                $estatusLabel = 'Retardo';
                            } else {
                                $estatusGeneral = 'ASISTENCIA';
                                $estatusLabel = $log->salida_at ? 'Asistencia' : 'En turno';
                            }

                            $motivos = array_filter([
                                $log->entrada_motivo_olvido ? 'Entrada: '.$log->entrada_motivo_olvido : null,
                                $log->salida_motivo_olvido ? 'Salida: '.$log->salida_motivo_olvido : null,
                                $log->notas ?: null,
                            ]);

                            $rows[] = [
                                'log_id' => $log->id,
                                'fecha' => $dateStr,
                                'fecha_fmt' => $fechaFmt,
                                'dia_nombre' => $diaNombre,
                                'user_id' => $emp->id,
                                'empleado' => $emp->name,
                                'numero_empleado' => $emp->numero_empleado,
                                'turno' => (int) $turnoNum,
                                'horario_prog' => $progStr,
                                'entrada' => $log->entrada_at ? $log->entrada_at->format('H:i') : null,
                                'salida' => $log->salida_at ? $log->salida_at->format('H:i') : null,
                                'estatus_general' => $estatusGeneral,
                                'estatus_label' => $estatusLabel,
                                'estatus_entrada' => $log->estatus_entrada,
                                'estatus_salida' => $log->estatus_salida,
                                'minutos_retardo' => (int) $log->minutos_retardo,
                                'minutos_trabajados' => (int) $log->minutos_trabajados,
                                'horas_trabajadas_fmt' => $this->formatMinutes((int) $log->minutos_trabajados),
                                'regularizado' => $isReg,
                                'motivo' => implode(' | ', $motivos),
                                'entrada_ip' => $log->entrada_ip,
                                'salida_ip' => $log->salida_ip,
                            ];
                        } elseif ($sched) {
                            $turnoException = $this->matchException($exceptions, $emp->id, $dateStr, (int) $turnoNum);
                            $clinicalBlock = (! $turnoException && $dayClinicalBlocks->isNotEmpty())
                                ? $this->blockService->findClinicalBlockCoveringShift($dayClinicalBlocks, (string) $sched->hora_inicio, (string) $sched->hora_fin)
                                : null;

                            if ($turnoException) {
                                $tipoKey = strtoupper($turnoException->tipo);
                                $tipoLabel = AttendanceException::TIPOS[$turnoException->tipo] ?? ucfirst($turnoException->tipo);
                                $rows[] = $this->makeNoPunchRow($dateStr, $fechaFmt, $diaNombre, $emp, (int) $turnoNum, $sched, $tipoKey, $tipoLabel, $turnoException->motivo);
                            } elseif ($clinicalBlock) {
                                $rows[] = $this->makeNoPunchRow($dateStr, $fechaFmt, $diaNombre, $emp, (int) $turnoNum, $sched, 'PERMISO', 'Día sin cita', $clinicalBlock->motivo);
                            } elseif ($dateStr < $todayStr || ($dateStr === $todayStr && (string) $sched->hora_fin < $nowTimeStr)) {
                                $rows[] = $this->makeNoPunchRow($dateStr, $fechaFmt, $diaNombre, $emp, (int) $turnoNum, $sched, 'FALTA', 'Falta', null);
                            }
                        }
                    }
                } else {
                    if ($daySchedules->isNotEmpty()) {
                        foreach ($daySchedules as $turnoNum => $sched) {
                            $turnoException = $this->matchException($exceptions, $emp->id, $dateStr, (int) $turnoNum);
                            $clinicalBlock = (! $turnoException && $dayClinicalBlocks->isNotEmpty())
                                ? $this->blockService->findClinicalBlockCoveringShift($dayClinicalBlocks, (string) $sched->hora_inicio, (string) $sched->hora_fin)
                                : null;

                            if ($turnoException) {
                                $tipoKey = strtoupper($turnoException->tipo);
                                $tipoLabel = AttendanceException::TIPOS[$turnoException->tipo] ?? ucfirst($turnoException->tipo);
                                $rows[] = $this->makeNoPunchRow($dateStr, $fechaFmt, $diaNombre, $emp, (int) $turnoNum, $sched, $tipoKey, $tipoLabel, $turnoException->motivo);
                            } elseif ($clinicalBlock) {
                                $rows[] = $this->makeNoPunchRow($dateStr, $fechaFmt, $diaNombre, $emp, (int) $turnoNum, $sched, 'PERMISO', 'Día sin cita', $clinicalBlock->motivo);
                            } elseif ($dateStr < $todayStr || ($dateStr === $todayStr && (string) $sched->hora_fin < $nowTimeStr)) {
                                $rows[] = $this->makeNoPunchRow($dateStr, $fechaFmt, $diaNombre, $emp, (int) $turnoNum, $sched, 'FALTA', 'Falta', null);
                            }
                        }
                    } else {
                        $empException = $this->matchException($exceptions, $emp->id, $dateStr, null);
                        if ($empException && $empException->user_id !== null) {
                            $tipoKey = strtoupper($empException->tipo);
                            $tipoLabel = AttendanceException::TIPOS[$empException->tipo] ?? ucfirst($empException->tipo);
                            $rows[] = $this->makeNoPunchRow($dateStr, $fechaFmt, $diaNombre, $emp, $empException->turno, null, $tipoKey, $tipoLabel, $empException->motivo);
                        }
                    }
                }
            }

            $cursor->addDay();
        }

        usort($rows, function ($a, $b) {
            if ($a['fecha'] !== $b['fecha']) {
                return strcmp($b['fecha'], $a['fecha']);
            }
            if ($a['empleado'] !== $b['empleado']) {
                return strcmp($a['empleado'], $b['empleado']);
            }

            return ((int) ($a['turno'] ?? 0)) <=> ((int) ($b['turno'] ?? 0));
        });

        if ($filterStatus && $filterStatus !== 'TODOS') {
            $rows = array_values(array_filter($rows, function ($r) use ($filterStatus) {
                if ($filterStatus === 'EXCEPCION') {
                    return in_array($r['estatus_general'], ['VACACIONES', 'INCAPACIDAD', 'FESTIVO', 'PERMISO'], true);
                }
                if ($filterStatus === 'OMISIONES') {
                    return in_array($r['estatus_general'], ['OMISION_SALIDA', 'REGULARIZADA'], true);
                }

                return $r['estatus_general'] === $filterStatus;
            }));
        }

        $kpis = [
            'asistencias' => 0,
            'retardos' => 0,
            'faltas' => 0,
            'omisiones' => 0,
            'excepciones' => 0,
            'minutos_trabajados' => 0,
            'minutos_retardo' => 0,
        ];

        foreach ($rows as $r) {
            $kpis['minutos_trabajados'] += (int) $r['minutos_trabajados'];
            $kpis['minutos_retardo'] += (int) $r['minutos_retardo'];

            switch ($r['estatus_general']) {
                case 'ASISTENCIA':
                    $kpis['asistencias']++;
                    break;
                case 'RETARDO':
                    $kpis['retardos']++;
                    break;
                case 'FALTA':
                    $kpis['faltas']++;
                    break;
                case 'OMISION_SALIDA':
                case 'REGULARIZADA':
                    $kpis['omisiones']++;
                    break;
                case 'VACACIONES':
                case 'INCAPACIDAD':
                case 'FESTIVO':
                case 'PERMISO':
                    $kpis['excepciones']++;
                    break;
            }
        }

        $kpis['horas_trabajadas_fmt'] = $this->formatMinutes($kpis['minutos_trabajados']);

        return ['rows' => $rows, 'kpis' => $kpis];
    }

    private function makeNoPunchRow(
        string $dateStr,
        string $fechaFmt,
        string $diaNombre,
        User $emp,
        ?int $turnoNum,
        $sched,
        string $estatusGeneral,
        string $estatusLabel,
        ?string $motivo
    ): array {
        return [
            'log_id' => null,
            'fecha' => $dateStr,
            'fecha_fmt' => $fechaFmt,
            'dia_nombre' => $diaNombre,
            'user_id' => $emp->id,
            'empleado' => $emp->name,
            'numero_empleado' => $emp->numero_empleado,
            'turno' => $turnoNum,
            'horario_prog' => $sched ? substr((string) $sched->hora_inicio, 0, 5).' - '.substr((string) $sched->hora_fin, 0, 5) : null,
            'entrada' => null,
            'salida' => null,
            'estatus_general' => $estatusGeneral,
            'estatus_label' => $estatusLabel,
            'estatus_entrada' => null,
            'estatus_salida' => null,
            'minutos_retardo' => 0,
            'minutos_trabajados' => 0,
            'horas_trabajadas_fmt' => '0h 00m',
            'regularizado' => false,
            'motivo' => $motivo,
            'entrada_ip' => null,
            'salida_ip' => null,
        ];
    }

    /**
     * Página 1: Monitor de Asistencias (solo Owner/Admin).
     */
    public function index(Request $request)
    {
        $company = $this->authorizeChecador(true);

        if ($request->input('tab') === 'excepciones') {
            return redirect()->route('asistencias.excepciones.index');
        }

        $now = $this->companyNow($company);

        [$startDate, $endDate] = $this->resolveDateRange($request, $now);
        $filterUserId = $request->filled('user_id') ? (int) $request->input('user_id') : null;
        $filterStatus = strtoupper(trim((string) $request->input('estatus', 'TODOS')));

        $report = $this->buildReportData($company, $startDate, $endDate, $filterUserId, $filterStatus, $now);
        $employees = $this->scheduleService->getChecadorEmployees($company);

        $pendingExceptionsCount = AttendanceException::where('company_id', $company->id)
            ->where('estatus', 'pendiente')
            ->count();

        return view('agents::asistencias.index', [
            'company' => $company,
            'rows' => $report['rows'],
            'kpis' => $report['kpis'],
            'employees' => $employees,
            'pendingExceptionsCount' => $pendingExceptionsCount,
            'filters' => [
                'fecha_inicio' => $startDate->toDateString(),
                'fecha_fin' => $endDate->toDateString(),
                'user_id' => $filterUserId,
                'estatus' => $filterStatus,
            ],
        ]);
    }

    /**
     * Página 2: Permisos, Vacaciones, Festivos e Incapacidades (Owner/Admin y Staff con permiso 'permisos').
     */
    public function exceptionsIndex()
    {
        $company = $this->authorizePermisos();
        $isOwner = $this->isOwnerOrAdmin();
        $employees = $this->scheduleService->getChecadorEmployees($company);

        $exceptions = AttendanceException::with(['user:id,name', 'autorizadoPor:id,name'])
            ->where('company_id', $company->id)
            ->orderByRaw("FIELD(estatus, 'pendiente', 'autorizada', 'rechazada')")
            ->orderByDesc('fecha_inicio')
            ->limit(200)
            ->get();

        $pendingExceptionsCount = $exceptions->where('estatus', 'pendiente')->count();

        return view('agents::asistencias.excepciones', [
            'company' => $company,
            'isOwner' => $isOwner,
            'employees' => $employees,
            'exceptions' => $exceptions,
            'pendingExceptionsCount' => $pendingExceptionsCount,
            'tiposExcepcion' => AttendanceException::TIPOS,
            'estatusExcepcion' => AttendanceException::ESTATUS,
            'turnosExcepcion' => AttendanceException::TURNOS,
        ]);
    }

    public function destroyLog(Request $request, int $id): RedirectResponse
    {
        $company = $this->authorizeChecador(true);

        $log = AttendanceLog::where('company_id', $company->id)->findOrFail($id);
        $log->delete();

        $query = array_filter([
            'fecha_inicio' => $request->input('fecha_inicio'),
            'fecha_fin' => $request->input('fecha_fin'),
            'user_id' => $request->input('user_id'),
            'estatus' => $request->input('estatus'),
        ], fn ($v) => $v !== null && $v !== '');

        return redirect()
            ->route('asistencias.index', $query)
            ->withStatus('Registro del reloj checador eliminado correctamente.');
    }

    public function exportExcel(Request $request)
    {
        $company = $this->authorizeChecador(true);
        $now = $this->companyNow($company);

        [$startDate, $endDate] = $this->resolveDateRange($request, $now);
        $filterUserId = $request->filled('user_id') ? (int) $request->input('user_id') : null;
        $filterStatus = strtoupper(trim((string) $request->input('estatus', 'TODOS')));

        $report = $this->buildReportData($company, $startDate, $endDate, $filterUserId, $filterStatus, $now);

        $filename = 'Reporte_Asistencias_'.$startDate->format('Ymd').'_a_'.$endDate->format('Ymd').'.xlsx';

        return Excel::download(new AttendanceReportExport($report['rows']), $filename, ExcelFormat::XLSX);
    }

    public function storeException(Request $request): RedirectResponse
    {
        $company = $this->authorizePermisos();
        $isOwner = $this->isOwnerOrAdmin();
        $now = $this->companyNow($company);

        $request->validate([
            'tipo' => 'required|in:vacaciones,incapacidad,festivo,permiso',
            'turno' => 'nullable|in:1,2',
            'user_id' => 'nullable|integer',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'motivo' => 'nullable|string|max:255',
            'pin' => 'nullable|digits_between:4,6',
        ], [
            'fecha_fin.after_or_equal' => 'La fecha final debe ser igual o posterior a la fecha inicial.',
            'pin.digits_between' => 'El NIP debe tener entre 4 y 6 dígitos numéricos.',
        ]);

        $tipo = (string) $request->input('tipo');
        $turno = $request->filled('turno') ? (int) $request->input('turno') : null;
        $userId = $request->filled('user_id') ? (int) $request->input('user_id') : null;

        if ($tipo !== 'festivo' && ! $userId) {
            return redirect()
                ->route('asistencias.excepciones.index')
                ->withErrors(['user_id' => 'Selecciona un empleado para registrar '.$tipo.'.'])
                ->withInput($request->except('pin'));
        }

        $finalUserId = ($tipo === 'festivo' && ! $userId) ? null : $userId;

        if ($finalUserId !== null) {
            $targetUser = User::find($finalUserId);
            if (! $targetUser || ! $this->scheduleService->userBelongsToCompany($company, $targetUser)) {
                abort(403, 'Empleado no pertenece a esta compañía.');
            }

            if (! $isOwner) {
                $pin = trim((string) $request->input('pin', ''));
                if ($pin === '') {
                    return redirect()
                        ->route('asistencias.excepciones.index')
                        ->withErrors(['pin' => 'Ingresa el NIP del colaborador seleccionado para confirmar la solicitud.'])
                        ->withInput($request->except('pin'));
                }

                [, $pinError] = $this->validateEmployeeAndPin($company, $finalUserId, $pin);
                if ($pinError) {
                    return redirect()
                        ->route('asistencias.excepciones.index')
                        ->withErrors(['pin' => $pinError])
                        ->withInput($request->except('pin'));
                }
            }
        }

        // Bloquear si aplica a doctor(es) con citas activas (no canceladas) en esas fechas/turnos
        $conflicts = $this->blockService->getAffectedAppointments(
            $company->id,
            (string) $request->input('fecha_inicio'),
            (string) $request->input('fecha_fin'),
            $finalUserId,
            $turno,
            true
        );

        if ($conflicts->isNotEmpty()) {
            $total = $conflicts->count();
            $header = "No se puede registrar porque hay {$total} ".($total === 1 ? 'cita activa asignada' : 'citas activas asignadas').' en esas fechas. Cancélalas o reagéndalas primero:';

            return redirect()
                ->route('asistencias.excepciones.index')
                ->withErrors($this->blockService->buildConflictErrorLines($conflicts, $header))
                ->withInput($request->except('pin'));
        }

        AttendanceException::create([
            'company_id' => $company->id,
            'user_id' => $finalUserId,
            'tipo' => $tipo,
            'turno' => $turno,
            'fecha_inicio' => $request->input('fecha_inicio'),
            'fecha_fin' => $request->input('fecha_fin'),
            'motivo' => trim(strip_tags((string) $request->input('motivo', ''))) ?: null,
            'estatus' => $isOwner ? 'autorizada' : 'pendiente',
            'afecta_citas' => true,
            'bloquea_vacunas' => true,
            'autorizado_por' => $isOwner ? auth()->id() : null,
            'autorizado_at' => $isOwner ? $now : null,
            'created_by_user_id' => auth()->id(),
        ]);

        $msg = $isOwner
            ? 'Excepción registrada y autorizada automáticamente.'
            : 'Solicitud registrada correctamente. Queda pendiente de autorización por el administrador.';

        return redirect()
            ->route('asistencias.excepciones.index')
            ->withStatus($msg);
    }

    public function changeExceptionStatus(Request $request, int $id): RedirectResponse
    {
        $company = $this->authorizeChecador(true);
        $now = $this->companyNow($company);

        $request->validate([
            'estatus' => 'required|in:pendiente,autorizada,rechazada',
            'comentario_owner' => 'nullable|string|max:255',
        ]);

        $exc = AttendanceException::where('company_id', $company->id)->findOrFail($id);
        $newStatus = (string) $request->input('estatus');
        $comentario = trim(strip_tags((string) $request->input('comentario_owner', '')));

        // Antes de autorizar, verificar que no existan citas activas agendadas en ese periodo
        if ($newStatus === 'autorizada' && $exc->afecta_citas) {
            $conflicts = $this->blockService->getAffectedAppointments(
                $company->id,
                $exc->fecha_inicio->toDateString(),
                $exc->fecha_fin->toDateString(),
                $exc->user_id,
                $exc->turno,
                (bool) $exc->bloquea_vacunas
            );

            if ($conflicts->isNotEmpty()) {
                $total = $conflicts->count();
                $header = "No se puede autorizar porque hay {$total} ".($total === 1 ? 'cita activa asignada' : 'citas activas asignadas').' en esas fechas. Cancélalas o reagéndalas primero:';

                return redirect()
                    ->route('asistencias.excepciones.index')
                    ->withErrors($this->blockService->buildConflictErrorLines($conflicts, $header));
            }
        }

        $exc->estatus = $newStatus;
        if ($request->has('comentario_owner')) {
            $exc->comentario_owner = $comentario !== '' ? $comentario : null;
        }

        if ($newStatus === 'pendiente') {
            $exc->autorizado_por = null;
            $exc->autorizado_at = null;
        } else {
            $exc->autorizado_por = auth()->id();
            $exc->autorizado_at = $now;
        }

        $exc->save();

        $label = AttendanceException::ESTATUS[$newStatus] ?? $newStatus;

        return redirect()
            ->route('asistencias.excepciones.index')
            ->withStatus('Solicitud actualizada a: '.$label.'.');
    }

    public function destroyException(int $id): RedirectResponse
    {
        $company = $this->authorizePermisos();
        $isOwner = $this->isOwnerOrAdmin();

        $exc = AttendanceException::where('company_id', $company->id)->findOrFail($id);

        if (! $isOwner && $exc->estatus !== 'pendiente') {
            abort(403, 'Solo puedes eliminar solicitudes que aún están pendientes.');
        }

        $exc->delete();

        return redirect()
            ->route('asistencias.excepciones.index')
            ->withStatus('Excepción eliminada correctamente.');
    }

    public function kiosco()
    {
        $company = $this->authorizeChecador(false);
        $now = $this->companyNow($company);

        $employees = $this->scheduleService->getChecadorEmployees($company);
        $todayLogs = $this->buildTodayFeed($company, $now->toDateString());
        $employeeSchedules = $this->scheduleService->buildKioscoSchedulesMap(
            $company->id,
            $employees->pluck('id')->all(),
            $now->dayOfWeek
        );

        return view('agents::asistencias.kiosco', [
            'company' => $company,
            'employees' => $employees,
            'employeeSchedules' => $employeeSchedules,
            'todayLogs' => $todayLogs,
            'tiposEmpleado' => AttendanceException::TIPOS_EMPLEADO,
            'turnosExcepcion' => AttendanceException::TURNOS,
            'serverToday' => $now->toDateString(),
            'serverNowIso' => $now->toIso8601String(),
            'serverDateFormatted' => $now->locale('es')->translatedFormat('l, d \d\e F \d\e Y'),
            'settings' => $company->getChecadorSettings(),
            'canOpenMonitor' => $this->isOwnerOrAdmin(),
        ]);
    }

    public function kioscoMyWeek(Request $request): JsonResponse
    {
        $company = $this->authorizeChecador(false);
        $now = $this->companyNow($company);

        $request->validate([
            'user_id' => 'required|integer',
            'pin' => 'required|digits_between:4,6',
        ], [
            'user_id.required' => 'Selecciona tu nombre.',
            'pin.required' => 'Ingresa tu PIN de 4 a 6 dígitos.',
            'pin.digits_between' => 'El PIN debe tener entre 4 y 6 dígitos numéricos.',
        ]);

        [$employee, $error] = $this->validateEmployeeAndPin($company, (int) $request->user_id, trim((string) $request->pin));
        if ($error) {
            return response()->json(['status' => false, 'message' => $error], 422);
        }

        return response()->json([
            'status' => true,
            'week_summary' => $this->buildEmployeeWeekSummary($company, $employee, $now),
            'pending_requests_count' => $this->countPendingRequests($company, $employee),
        ]);
    }

    public function storeKioscoRequest(Request $request): JsonResponse
    {
        $company = $this->authorizeChecador(false);
        $now = $this->companyNow($company);

        $request->validate([
            'user_id' => 'required|integer',
            'pin' => 'required|digits_between:4,6',
            'tipo' => 'required|in:vacaciones,permiso,incapacidad',
            'turno' => 'nullable|in:1,2',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'motivo' => 'required|string|min:4|max:255',
        ], [
            'user_id.required' => 'Selecciona tu nombre.',
            'pin.required' => 'Ingresa tu PIN de 4 a 6 dígitos.',
            'fecha_fin.after_or_equal' => 'La fecha final debe ser igual o posterior a la inicial.',
            'motivo.required' => 'Escribe el motivo de tu solicitud.',
            'motivo.min' => 'El motivo debe tener al menos 4 caracteres.',
        ]);

        [$employee, $error] = $this->validateEmployeeAndPin($company, (int) $request->user_id, trim((string) $request->pin));
        if ($error) {
            return response()->json(['status' => false, 'message' => $error], 422);
        }

        $fechaIni = (string) $request->input('fecha_inicio');
        $fechaFin = (string) $request->input('fecha_fin');
        $turno = $request->filled('turno') ? (int) $request->input('turno') : null;

        $overlap = AttendanceException::where('company_id', $company->id)
            ->where('user_id', $employee->id)
            ->whereIn('estatus', ['pendiente', 'autorizada'])
            ->whereDate('fecha_inicio', '<=', $fechaFin)
            ->whereDate('fecha_fin', '>=', $fechaIni)
            ->when($turno !== null, function ($q) use ($turno) {
                $q->where(function ($sub) use ($turno) {
                    $sub->whereNull('turno')->orWhere('turno', $turno);
                });
            })
            ->first();

        if ($overlap) {
            $estLabel = AttendanceException::ESTATUS[$overlap->estatus] ?? $overlap->estatus;

            return response()->json([
                'status' => false,
                'message' => 'Ya tienes una solicitud ('.$estLabel.' · '.$overlap->turno_label.') que cubre del '.$overlap->fecha_inicio->format('d/m/Y').' al '.$overlap->fecha_fin->format('d/m/Y').'.',
            ], 422);
        }

        $conflicts = $this->blockService->getAffectedAppointments(
            $company->id,
            $fechaIni,
            $fechaFin,
            $employee->id,
            $turno,
            true
        );

        if ($conflicts->isNotEmpty()) {
            $total = $conflicts->count();
            $detalle = $conflicts->take(5)->pluck('resumen')->implode(' | ');
            $extra = $total > 5 ? ' (+'.($total - 5).' más)' : '';

            return response()->json([
                'status' => false,
                'message' => "No se puede registrar porque tienes {$total} ".($total === 1 ? 'cita activa asignada' : 'citas activas asignadas').". Cancélala(s) o reagéndala(s) primero: {$detalle}{$extra}",
            ], 422);
        }

        $autoApprove = ! $employee->requiresPermissionApproval();

        AttendanceException::create([
            'company_id' => $company->id,
            'user_id' => $employee->id,
            'tipo' => (string) $request->input('tipo'),
            'turno' => $turno,
            'fecha_inicio' => $fechaIni,
            'fecha_fin' => $fechaFin,
            'motivo' => trim(strip_tags((string) $request->input('motivo'))),
            'estatus' => $autoApprove ? 'autorizada' : 'pendiente',
            'afecta_citas' => true,
            'bloquea_vacunas' => true,
            'autorizado_por' => $autoApprove ? $employee->id : null,
            'autorizado_at' => $autoApprove ? $now : null,
            'created_by_user_id' => $employee->id,
        ]);

        $tipoLabel = AttendanceException::TIPOS_EMPLEADO[$request->input('tipo')] ?? $request->input('tipo');
        $turnoTxt = $turno ? ' (Solo Turno '.$turno.')' : ' (Todo el día)';

        if ($autoApprove) {
            return response()->json([
                'status' => true,
                'message' => 'Registro de '.$tipoLabel.$turnoTxt.' aplicado y autorizado automáticamente.',
            ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'Solicitud de '.$tipoLabel.$turnoTxt.' enviada para autorización de tu jefe inmediato.',
        ]);
    }

    public function kioscoMyRequests(Request $request): JsonResponse
    {
        $company = $this->authorizeChecador(false);

        $request->validate([
            'user_id' => 'required|integer',
            'pin' => 'required|digits_between:4,6',
        ], [
            'user_id.required' => 'Selecciona tu nombre.',
            'pin.required' => 'Ingresa tu PIN de 4 a 6 dígitos.',
            'pin.digits_between' => 'El PIN debe tener entre 4 y 6 dígitos numéricos.',
        ]);

        [$employee, $error] = $this->validateEmployeeAndPin($company, (int) $request->user_id, trim((string) $request->pin));
        if ($error) {
            return response()->json(['status' => false, 'message' => $error], 422);
        }

        return response()->json([
            'status' => true,
            'empleado' => $employee->name,
            'items' => $this->buildEmployeeRequestsList($company, $employee),
        ]);
    }

    public function cancelKioscoRequest(Request $request): JsonResponse
    {
        $company = $this->authorizeChecador(false);

        $request->validate([
            'user_id' => 'required|integer',
            'pin' => 'required|digits_between:4,6',
            'exception_id' => 'required|integer',
        ]);

        [$employee, $error] = $this->validateEmployeeAndPin($company, (int) $request->user_id, trim((string) $request->pin));
        if ($error) {
            return response()->json(['status' => false, 'message' => $error], 422);
        }

        $exc = AttendanceException::where('company_id', $company->id)
            ->where('user_id', $employee->id)
            ->where('id', (int) $request->exception_id)
            ->first();

        if (! $exc) {
            return response()->json(['status' => false, 'message' => 'No se encontró la solicitud.'], 404);
        }

        if ($exc->estatus !== 'pendiente') {
            return response()->json(['status' => false, 'message' => 'Solo puedes cancelar solicitudes que aún están pendientes.'], 422);
        }

        $exc->delete();

        return response()->json([
            'status' => true,
            'message' => 'Solicitud cancelada correctamente.',
            'items' => $this->buildEmployeeRequestsList($company, $employee),
        ]);
    }

    public function todayFeed(): JsonResponse
    {
        $company = $this->authorizeChecador(false);
        $now = $this->companyNow($company);

        return response()->json([
            'status' => true,
            'items' => $this->buildTodayFeed($company, $now->toDateString()),
        ]);
    }

    private function buildTodayFeed(Company $company, string $fecha): array
    {
        $logs = AttendanceLog::with('user:id,name,numero_empleado')
            ->where('company_id', $company->id)
            ->whereDate('fecha', $fecha)
            ->orderByDesc('updated_at')
            ->get();

        return $logs->map(function (AttendanceLog $log) {
            return [
                'id' => $log->id,
                'empleado' => $log->user->name ?? 'Empleado #'.$log->user_id,
                'numero_empleado' => $log->user->numero_empleado ?? null,
                'turno' => (int) $log->turno,
                'hora_entrada_prog' => $log->hora_entrada_prog ? substr((string) $log->hora_entrada_prog, 0, 5) : null,
                'hora_salida_prog' => $log->hora_salida_prog ? substr((string) $log->hora_salida_prog, 0, 5) : null,
                'entrada' => $log->entrada_at ? $log->entrada_at->format('H:i') : null,
                'salida' => $log->salida_at ? $log->salida_at->format('H:i') : null,
                'estatus_entrada' => $log->estatus_entrada,
                'estatus_salida' => $log->estatus_salida,
                'minutos_retardo' => (int) $log->minutos_retardo,
                'minutos_trabajados' => (int) $log->minutos_trabajados,
                'entrada_regularizada' => (bool) $log->entrada_regularizada,
                'salida_regularizada' => (bool) $log->salida_regularizada,
            ];
        })->values()->all();
    }

    private function validateEmployeeAndPin(Company $company, int $userId, string $pin): array
    {
        $employee = User::where('id', $userId)
            ->where('requiere_asistencia', 1)
            ->first();

        if (! $employee || ! $this->scheduleService->userBelongsToCompany($company, $employee)) {
            return [null, 'Empleado no válido o no habilitado para checar asistencia.'];
        }

        if (empty($employee->checador_pin)) {
            return [null, 'Este colaborador aún no tiene un NIP/PIN configurado. Pide al administrador asignarlo en Agentes o Doctores.'];
        }

        if (! Hash::check($pin, $employee->checador_pin)) {
            return [null, 'NIP incorrecto para el colaborador seleccionado. Verifica e intenta nuevamente.'];
        }

        return [$employee, null];
    }

    private function findPendingForgottenCheckout(Company $company, User $employee, Carbon $now, array $settings): ?AttendanceLog
    {
        $today = $now->toDateString();

        $pastOpen = AttendanceLog::where('company_id', $company->id)
            ->where('user_id', $employee->id)
            ->whereDate('fecha', '<', $today)
            ->whereNotNull('entrada_at')
            ->whereNull('salida_at')
            ->orderBy('fecha')
            ->orderBy('turno')
            ->first();

        if ($pastOpen) {
            return $pastOpen;
        }

        $todayOpen = AttendanceLog::where('company_id', $company->id)
            ->where('user_id', $employee->id)
            ->whereDate('fecha', $today)
            ->whereNotNull('entrada_at')
            ->whereNull('salida_at')
            ->orderBy('turno')
            ->first();

        if ($todayOpen && $todayOpen->hora_salida_prog) {
            $daySchedules = $this->scheduleService->getDaySchedulesForUser($company->id, $employee->id, $now->dayOfWeek);
            $nextSchedule = $daySchedules->first(fn ($h) => (int) $h->turno > (int) $todayOpen->turno);

            if ($nextSchedule) {
                $t2Start = Carbon::parse($today.' '.$nextSchedule->hora_inicio, $now->timezone);
                $t1End = Carbon::parse($today.' '.$todayOpen->hora_salida_prog, $now->timezone);
                $earlyWindowT2 = $t2Start->copy()->subMinutes($settings['minutos_antes']);

                if ($now->greaterThanOrEqualTo($earlyWindowT2) && $now->greaterThan($t1End->copy()->addMinutes(30))) {
                    return $todayOpen;
                }
            }
        }

        return null;
    }

    public function regularize(Request $request): JsonResponse
    {
        $company = $this->authorizeChecador(false);
        $now = $this->companyNow($company);

        $request->validate([
            'user_id' => 'required|integer',
            'pin' => 'required|digits_between:4,6',
            'log_id' => 'required|integer',
            'hora_salida' => ['required', 'regex:/^\d{2}:\d{2}$/'],
            'motivo' => 'required|string|min:5|max:255',
        ], [
            'motivo.min' => 'Escribe un motivo claro de al menos 5 caracteres.',
        ]);

        [$employee, $error] = $this->validateEmployeeAndPin($company, (int) $request->user_id, trim((string) $request->pin));
        if ($error) {
            return response()->json(['status' => false, 'message' => $error], 422);
        }

        $log = AttendanceLog::where('company_id', $company->id)
            ->where('user_id', $employee->id)
            ->where('id', (int) $request->log_id)
            ->whereNull('salida_at')
            ->first();

        if (! $log) {
            return response()->json(['status' => false, 'message' => 'No se encontró el registro pendiente de regularizar.'], 404);
        }

        $fechaStr = $log->fecha->toDateString();
        $salidaDt = Carbon::parse($fechaStr.' '.$request->hora_salida.':00', $now->timezone);

        if ($log->entrada_at && $salidaDt->lessThan($log->entrada_at)) {
            return response()->json([
                'status' => false,
                'message' => 'La hora de salida ('.$request->hora_salida.') no puede ser menor a la hora de entrada ('.$log->entrada_at->format('H:i').').',
            ], 422);
        }

        $minutosTrabajados = $log->entrada_at ? max(0, $log->entrada_at->diffInMinutes($salidaDt)) : 0;

        $log->salida_at = $salidaDt;
        $log->estatus_salida = 'OMISION_REGULARIZADA';
        $log->minutos_trabajados = $minutosTrabajados;
        $log->salida_regularizada = true;
        $log->salida_motivo_olvido = trim(strip_tags((string) $request->motivo));
        $log->salida_capturada_at = $now;
        $log->salida_ip = $request->ip();
        $log->salida_user_agent = substr((string) $request->userAgent(), 0, 255);
        $log->save();

        return response()->json([
            'status' => true,
            'message' => 'Salida regularizada correctamente ('.$fechaStr.' · Turno '.$log->turno.'). Ahora se procesará tu firma actual.',
            'today_logs' => $this->buildTodayFeed($company, $now->toDateString()),
        ]);
    }

    public function punch(Request $request): JsonResponse
    {
        $company = $this->authorizeChecador(false);
        $now = $this->companyNow($company);
        $today = $now->toDateString();
        $settings = $company->getChecadorSettings();

        $request->validate([
            'user_id' => 'required|integer',
            'pin' => 'required|digits_between:4,6',
            'force' => 'nullable|boolean',
        ], [
            'user_id.required' => 'Selecciona tu nombre antes de ingresar el PIN.',
            'pin.required' => 'Ingresa tu PIN de 4 a 6 dígitos.',
            'pin.digits_between' => 'El PIN debe tener entre 4 y 6 dígitos numéricos.',
        ]);

        [$employee, $error] = $this->validateEmployeeAndPin($company, (int) $request->user_id, trim((string) $request->pin));
        if ($error) {
            return response()->json(['status' => false, 'message' => $error], 422);
        }

        $force = $request->boolean('force', false);
        $pendingRequestsCount = $this->countPendingRequests($company, $employee);

        $forgotten = $this->findPendingForgottenCheckout($company, $employee, $now, $settings);
        if ($forgotten) {
            $suggestedTime = $forgotten->hora_salida_prog
                ? substr((string) $forgotten->hora_salida_prog, 0, 5)
                : $now->format('H:i');

            return response()->json([
                'status' => false,
                'action' => 'need_regularization',
                'message' => 'Tienes una salida pendiente de registrar antes de continuar.',
                'pending' => [
                    'log_id' => $forgotten->id,
                    'fecha' => $forgotten->fecha->format('d/m/Y'),
                    'turno' => (int) $forgotten->turno,
                    'entrada' => $forgotten->entrada_at ? $forgotten->entrada_at->format('H:i') : '--:--',
                    'hora_salida_sugerida' => $suggestedTime,
                ],
            ]);
        }

        $openToday = AttendanceLog::where('company_id', $company->id)
            ->where('user_id', $employee->id)
            ->whereDate('fecha', $today)
            ->whereNotNull('entrada_at')
            ->whereNull('salida_at')
            ->orderBy('turno')
            ->first();

        if ($openToday) {
            $minsSinceEntry = $openToday->entrada_at->diffInMinutes($now);
            if ($minsSinceEntry < $settings['bloqueo_doble_min'] && ! $force) {
                return response()->json([
                    'status' => false,
                    'action' => 'confirm',
                    'confirm_type' => 'double_punch',
                    'title' => 'Ya registraste tu entrada hace poco',
                    'message' => 'Ya firmaste tu Entrada (Turno '.$openToday->turno.') a las '.$openToday->entrada_at->format('H:i').'. ¿Aún así deseas pasar a la siguiente firma (Salida Turno '.$openToday->turno.')?',
                    'confirm_text' => 'Sí, registrar Salida',
                ]);
            }

            $estatusSalida = 'NORMAL';
            if ($openToday->hora_salida_prog) {
                $progOut = Carbon::parse($today.' '.$openToday->hora_salida_prog, $now->timezone);
                if ($now->lessThan($progOut->copy()->subMinutes(5))) {
                    $estatusSalida = 'ANTICIPADA';
                } elseif ($now->greaterThan($progOut->copy()->addMinutes($settings['minutos_despues_salida']))) {
                    $estatusSalida = 'EXTENDIDA';
                }
            }

            $openToday->salida_at = $now;
            $openToday->estatus_salida = $estatusSalida;
            $openToday->minutos_trabajados = max(0, $openToday->entrada_at->diffInMinutes($now));
            $openToday->salida_ip = $request->ip();
            $openToday->salida_user_agent = substr((string) $request->userAgent(), 0, 255);
            $openToday->save();

            return response()->json([
                'status' => true,
                'tipo' => 'SALIDA',
                'turno' => (int) $openToday->turno,
                'empleado' => $employee->name,
                'hora' => $now->format('H:i'),
                'estatus' => $estatusSalida,
                'pending_requests_count' => $pendingRequestsCount,
                'message' => 'Salida registrada · '.$employee->name.' (Turno '.$openToday->turno.' · '.$now->format('H:i').')',
                'today_logs' => $this->buildTodayFeed($company, $today),
                'week_summary' => $this->buildEmployeeWeekSummary($company, $employee, $now),
            ]);
        }

        // Horarios unificados del colaborador (doctor_horarios o agent_horarios)
        $schedules = $this->scheduleService->getDaySchedulesForUser($company->id, $employee->id, $now->dayOfWeek);

        if ($schedules->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'Hoy no tienes horario laboral asignado (día de descanso).',
            ], 422);
        }

        $existingTurnos = AttendanceLog::where('company_id', $company->id)
            ->where('user_id', $employee->id)
            ->whereDate('fecha', $today)
            ->pluck('turno')
            ->map(fn ($v) => (int) $v)
            ->all();

        $pendingSchedules = $schedules->filter(
            fn ($h) => ! in_array((int) $h->turno, $existingTurnos, true)
        )->values();

        if ($pendingSchedules->isEmpty()) {
            $totalTurnos = $schedules->count();

            return response()->json([
                'status' => false,
                'message' => 'Ya completaste todos tus turnos programados de hoy ('.$totalTurnos.' '.($totalTurnos === 1 ? 'turno' : 'turnos').').',
            ], 422);
        }

        $activeSchedules = $pendingSchedules->filter(function ($h) use ($today, $now) {
            $turnoEnd = Carbon::parse($today.' '.$h->hora_fin, $now->timezone);

            return $now->lessThan($turnoEnd);
        })->values();

        if ($activeSchedules->isEmpty()) {
            $lastEnd = substr((string) $pendingSchedules->last()->hora_fin, 0, 5);

            return response()->json([
                'status' => false,
                'message' => 'Tus turnos programados de hoy ya finalizaron (el último terminó a las '.$lastEnd.').',
            ], 422);
        }

        $nextSchedule = $activeSchedules->first();
        if ($activeSchedules->count() > 1) {
            $firstSched = $activeSchedules[0];
            $secondSched = $activeSchedules[1];

            $firstStart = Carbon::parse($today.' '.$firstSched->hora_inicio, $now->timezone);
            $firstEnd = Carbon::parse($today.' '.$firstSched->hora_fin, $now->timezone);
            $firstMid = $firstStart->copy()->addMinutes((int) floor($firstStart->diffInMinutes($firstEnd) / 2));

            $secondStart = Carbon::parse($today.' '.$secondSched->hora_inicio, $now->timezone);
            $secondEarlyWindow = $secondStart->copy()->subMinutes($settings['minutos_antes']);

            if ($now->greaterThanOrEqualTo($secondEarlyWindow) && $now->greaterThan($firstMid)) {
                $nextSchedule = $secondSched;
            }
        }

        $lastClosedToday = AttendanceLog::where('company_id', $company->id)
            ->where('user_id', $employee->id)
            ->whereDate('fecha', $today)
            ->whereNotNull('salida_at')
            ->orderByDesc('turno')
            ->first();

        if ($lastClosedToday && $lastClosedToday->salida_at->diffInMinutes($now) < $settings['bloqueo_doble_min'] && ! $force) {
            return response()->json([
                'status' => false,
                'action' => 'confirm',
                'confirm_type' => 'double_punch',
                'title' => 'Ya registraste tu salida hace poco',
                'message' => 'Ya firmaste tu Salida (Turno '.$lastClosedToday->turno.') a las '.$lastClosedToday->salida_at->format('H:i').'. ¿Aún así deseas iniciar tu Turno '.$nextSchedule->turno.'?',
                'confirm_text' => 'Sí, iniciar Turno '.$nextSchedule->turno,
            ]);
        }

        $exceptionToday = AttendanceException::where('company_id', $company->id)
            ->where('estatus', 'autorizada')
            ->whereDate('fecha_inicio', '<=', $today)
            ->whereDate('fecha_fin', '>=', $today)
            ->where(function ($q) use ($employee) {
                $q->whereNull('user_id')->orWhere('user_id', $employee->id);
            })
            ->where(function ($q) use ($nextSchedule) {
                $q->whereNull('turno')->orWhere('turno', (int) $nextSchedule->turno);
            })
            ->first();

        if ($exceptionToday && ! $force) {
            $tipoLabel = AttendanceException::TIPOS[$exceptionToday->tipo] ?? ucfirst($exceptionToday->tipo);
            $alcance = $exceptionToday->turno ? ' (Turno '.$exceptionToday->turno.')' : '';

            return response()->json([
                'status' => false,
                'action' => 'confirm',
                'confirm_type' => 'exception_day',
                'title' => 'Día con '.$tipoLabel.$alcance,
                'message' => 'Hoy tienes registrado: '.$tipoLabel.$alcance.($exceptionToday->motivo ? ' ('.$exceptionToday->motivo.')' : '').'. ¿Aún así deseas registrar asistencia?',
                'confirm_text' => 'Sí, registrar Entrada',
            ]);
        }

        $progIn = Carbon::parse($today.' '.$nextSchedule->hora_inicio, $now->timezone);
        $earliestAllowed = $progIn->copy()->subMinutes($settings['minutos_antes']);

        if ($now->lessThan($earliestAllowed) && ! $force) {
            return response()->json([
                'status' => false,
                'action' => 'confirm',
                'confirm_type' => 'early_entry',
                'title' => 'Entrada anticipada',
                'message' => 'Tu Turno '.$nextSchedule->turno.' inicia a las '.$progIn->format('H:i').' (el margen permitido es '.$settings['minutos_antes'].' min antes). ¿Deseas registrar Entrada Anticipada?',
                'confirm_text' => 'Sí, registrar Entrada',
            ]);
        }

        $lateLimit = $progIn->copy()->addMinutes($settings['tolerancia_retardo']);
        $estatusEntrada = 'A_TIEMPO';
        $minutosRetardo = 0;

        if ($now->lessThan($earliestAllowed)) {
            $estatusEntrada = 'ANTICIPADA';
        } elseif ($now->greaterThan($lateLimit)) {
            $estatusEntrada = 'RETARDO';
            $minutosRetardo = $progIn->diffInMinutes($now);
        }

        $log = AttendanceLog::create([
            'company_id' => $company->id,
            'user_id' => $employee->id,
            'fecha' => $today,
            'turno' => (int) $nextSchedule->turno,
            'hora_entrada_prog' => $nextSchedule->hora_inicio,
            'hora_salida_prog' => $nextSchedule->hora_fin,
            'entrada_at' => $now,
            'estatus_entrada' => $estatusEntrada,
            'estatus_salida' => 'PENDIENTE',
            'minutos_retardo' => $minutosRetardo,
            'entrada_ip' => $request->ip(),
            'entrada_user_agent' => substr((string) $request->userAgent(), 0, 255),
            'registered_by_user_id' => auth()->id(),
        ]);

        $extraMsg = $estatusEntrada === 'RETARDO' ? ' · RETARDO ('.$minutosRetardo.' min)' : ' · '.$estatusEntrada;

        return response()->json([
            'status' => true,
            'tipo' => 'ENTRADA',
            'turno' => (int) $log->turno,
            'empleado' => $employee->name,
            'hora' => $now->format('H:i'),
            'estatus' => $estatusEntrada,
            'pending_requests_count' => $pendingRequestsCount,
            'message' => 'Entrada registrada · '.$employee->name.' (Turno '.$log->turno.' · '.$now->format('H:i').$extraMsg.')',
            'today_logs' => $this->buildTodayFeed($company, $today),
            'week_summary' => $this->buildEmployeeWeekSummary($company, $employee, $now),
        ]);
    }
}