<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\AttendanceException;
use App\Models\DiaSinCita;
use App\Models\Doctor;
use App\Models\DoctorHorario;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class DoctorBlockService
{
    /**
     * Resuelve todos los bloqueos efectivos (dias_sin_citas + attendance_exceptions autorizadas con afecta_citas=1)
     * para un doctor y fecha específicos.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function getEffectiveBlocksForDoctorDate(int $doctorId, string $fecha, ?int $companyId = null): Collection
    {
        $doctor = Doctor::withoutGlobalScopes()->find($doctorId);
        if (! $doctor) {
            return collect();
        }

        $resolvedCompanyId = $companyId ?: (int) $doctor->company_id;
        $fechaStr = Carbon::parse($fecha)->toDateString();
        $dayOfWeek = Carbon::parse($fechaStr)->dayOfWeek;
        $blocks = collect();

        // 1. Bloqueos directos en dias_sin_citas
        $directos = DiaSinCita::where('company_id', $resolvedCompanyId)
            ->where('doctor_id', $doctorId)
            ->whereDate('fecha', $fechaStr)
            ->get();

        foreach ($directos as $d) {
            $blocks->push([
                'source' => 'dias_sin_citas',
                'id' => (int) $d->id,
                'company_id' => $resolvedCompanyId,
                'doctor_id' => $doctorId,
                'fecha' => $fechaStr,
                'todo_el_dia' => (bool) $d->todo_el_dia,
                'hora_inicio' => $d->hora_inicio ? substr((string) $d->hora_inicio, 0, 5) : null,
                'hora_fin' => $d->hora_fin ? substr((string) $d->hora_fin, 0, 5) : null,
                'bloquea_vacunas' => (bool) $d->bloquea_vacunas,
                'motivo' => $d->motivo ?: 'DÍA SIN CITA',
                'model' => $d,
            ]);
        }

        // 2. Excepciones autorizadas en attendance_exceptions (festivos globales o ausencias del usuario vinculado)
        $exceptions = AttendanceException::where('company_id', $resolvedCompanyId)
            ->where('estatus', 'autorizada')
            ->where('afecta_citas', 1)
            ->whereDate('fecha_inicio', '<=', $fechaStr)
            ->whereDate('fecha_fin', '>=', $fechaStr)
            ->where(function ($q) use ($doctor) {
                $q->whereNull('user_id');
                if ($doctor->user_id) {
                    $q->orWhere('user_id', (int) $doctor->user_id);
                }
            })
            ->get();

        if ($exceptions->isEmpty()) {
            return $blocks;
        }

        $doctorHorariosDia = null;

        foreach ($exceptions as $ex) {
            $tipoLabel = mb_strtoupper(AttendanceException::TIPOS[$ex->tipo] ?? $ex->tipo, 'UTF-8');
            $motivo = $ex->motivo
                ? $tipoLabel.' - '.mb_strtoupper(trim((string) $ex->motivo), 'UTF-8')
                : $tipoLabel;

            if ($ex->turno === null) {
                $blocks->push([
                    'source' => 'attendance_exceptions',
                    'id' => (int) $ex->id,
                    'company_id' => $resolvedCompanyId,
                    'doctor_id' => $doctorId,
                    'fecha' => $fechaStr,
                    'todo_el_dia' => true,
                    'hora_inicio' => null,
                    'hora_fin' => null,
                    'bloquea_vacunas' => (bool) $ex->bloquea_vacunas,
                    'motivo' => $motivo,
                    'model' => null,
                ]);
                continue;
            }

            // Excepción de un solo turno (T1 o T2) -> mapear contra doctor_horarios de ese día
            if ($doctorHorariosDia === null) {
                $doctorHorariosDia = DoctorHorario::where('doctor_id', $doctorId)
                    ->where('dia_semana', $dayOfWeek)
                    ->where('activo', 1)
                    ->get()
                    ->keyBy('turno');
            }

            $shift = $doctorHorariosDia->get((int) $ex->turno);
            if (! $shift) {
                continue;
            }

            $blocks->push([
                'source' => 'attendance_exceptions',
                'id' => (int) $ex->id,
                'company_id' => $resolvedCompanyId,
                'doctor_id' => $doctorId,
                'fecha' => $fechaStr,
                'todo_el_dia' => false,
                'hora_inicio' => substr((string) $shift->hora_inicio, 0, 5),
                'hora_fin' => substr((string) $shift->hora_fin, 0, 5),
                'bloquea_vacunas' => (bool) $ex->bloquea_vacunas,
                'motivo' => $motivo.' (TURNO '.$ex->turno.')',
                'model' => null,
            ]);
        }

        return $blocks;
    }

    /**
     * Convierte un bloque normalizado en una instancia de DiaSinCita (real o sintética)
     * para mantener 100% compatibilidad con el código existente de Citas.
     */
    private function toDiaSinCitaModel(array $block): DiaSinCita
    {
        if (! empty($block['model']) && $block['model'] instanceof DiaSinCita) {
            return $block['model'];
        }

        $synthetic = new DiaSinCita();
        $synthetic->forceFill([
            'id' => $block['id'],
            'company_id' => $block['company_id'],
            'doctor_id' => $block['doctor_id'],
            'fecha' => $block['fecha'],
            'todo_el_dia' => $block['todo_el_dia'],
            'hora_inicio' => $block['hora_inicio'] ? $block['hora_inicio'].':00' : null,
            'hora_fin' => $block['hora_fin'] ? $block['hora_fin'].':00' : null,
            'bloquea_vacunas' => $block['bloquea_vacunas'],
            'motivo' => $block['motivo'],
        ]);

        return $synthetic;
    }

    /**
     * Devuelve el bloqueo de día completo (para consultas o para vacunas).
     */
    public function getFullDayBlockAsModel(
        int $doctorId,
        string $fecha,
        ?int $companyId = null,
        bool $onlyIfBlocksVacunas = false
    ): ?DiaSinCita {
        $blocks = $this->getEffectiveBlocksForDoctorDate($doctorId, $fecha, $companyId);

        $match = $blocks->first(function (array $b) use ($onlyIfBlocksVacunas) {
            if (! $b['todo_el_dia']) {
                return false;
            }
            if ($onlyIfBlocksVacunas && ! $b['bloquea_vacunas']) {
                return false;
            }

            return true;
        });

        return $match ? $this->toDiaSinCitaModel($match) : null;
    }

    /**
     * Verifica si un horario específico cae dentro de un bloqueo total o parcial.
     */
    public function getSlotBlockAsModel(
        int $doctorId,
        string $fecha,
        string $horaSlot,
        ?int $companyId = null,
        ?int $duracionMinutos = null
    ): ?DiaSinCita {
        $blocks = $this->getEffectiveBlocksForDoctorDate($doctorId, $fecha, $companyId);
        if ($blocks->isEmpty()) {
            return null;
        }

        if ($duracionMinutos === null) {
            $duracionDb = Doctor::withoutGlobalScopes()->where('id', $doctorId)->value('duracion_cita');
            $duracionMinutos = $duracionDb ? (int) $duracionDb : 20;
        }

        $duracionMinutos = max(5, $duracionMinutos);
        $slotInicio = Carbon::createFromFormat('H:i', substr(trim($horaSlot), 0, 5));
        $slotFin = $slotInicio->copy()->addMinutes($duracionMinutos);

        foreach ($blocks as $block) {
            if ($block['todo_el_dia']) {
                return $this->toDiaSinCitaModel($block);
            }

            if ($block['hora_inicio'] && $block['hora_fin']) {
                $bIni = Carbon::createFromFormat('H:i', $block['hora_inicio']);
                $bFin = Carbon::createFromFormat('H:i', $block['hora_fin']);

                if ($slotInicio->lt($bFin) && $slotFin->gt($bIni)) {
                    return $this->toDiaSinCitaModel($block);
                }
            }
        }

        return null;
    }

    /**
     * Obtiene bloqueos de fondo para pintar en FullCalendar dentro de un rango [startDate, endDate].
     *
     * @return array<int, array<string, mixed>>
     */
    public function getCalendarBackgroundBlocks(int $companyId, string $startDate, string $endDate, ?int $doctorId = null): array
    {
        $events = [];
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->startOfDay();

        // 1. Festivos globales autorizados (aplica con o sin filtro de doctor)
        $festivos = AttendanceException::where('company_id', $companyId)
            ->whereNull('user_id')
            ->where('estatus', 'autorizada')
            ->where('afecta_citas', 1)
            ->whereDate('fecha_inicio', '<=', $end->toDateString())
            ->whereDate('fecha_fin', '>=', $start->toDateString())
            ->get();

        foreach ($festivos as $f) {
            $fIni = $f->fecha_inicio->copy()->max($start);
            $fFin = $f->fecha_fin->copy()->min($end);
            $label = 'FESTIVO'.($f->motivo ? ': '.$f->motivo : '');

            $events[] = [
                'id' => 'bg-festivo-'.$f->id,
                'title' => $label,
                'start' => $fIni->toDateString(),
                'end' => $fFin->copy()->addDay()->toDateString(),
                'allDay' => true,
                'display' => 'background',
                'backgroundColor' => '#fecaca',
                'extendedProps' => [
                    'is_block' => true,
                    'block_source' => 'festivo',
                    'motivo' => $label,
                ],
            ];
        }

        if (! $doctorId) {
            return $events;
        }

        $doctor = Doctor::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->find($doctorId);

        if (! $doctor) {
            return $events;
        }

        // 2. Bloqueos directos en dias_sin_citas del doctor
        $directos = DiaSinCita::where('company_id', $companyId)
            ->where('doctor_id', $doctor->id)
            ->whereDate('fecha', '>=', $start->toDateString())
            ->whereDate('fecha', '<=', $end->toDateString())
            ->get();

        foreach ($directos as $d) {
            $fechaStr = Carbon::parse($d->fecha)->toDateString();
            $label = $d->motivo ?: 'SIN CITA';

            if ($d->todo_el_dia) {
                $events[] = [
                    'id' => 'bg-dsc-'.$d->id,
                    'title' => $label,
                    'start' => $fechaStr,
                    'end' => Carbon::parse($fechaStr)->addDay()->toDateString(),
                    'allDay' => true,
                    'display' => 'background',
                    'backgroundColor' => '#fde68a',
                    'extendedProps' => [
                        'is_block' => true,
                        'block_source' => 'dias_sin_citas',
                        'motivo' => $label,
                    ],
                ];
            } elseif ($d->hora_inicio && $d->hora_fin) {
                $events[] = [
                    'id' => 'bg-dsc-'.$d->id,
                    'title' => $label,
                    'start' => $fechaStr.'T'.substr((string) $d->hora_inicio, 0, 8),
                    'end' => $fechaStr.'T'.substr((string) $d->hora_fin, 0, 8),
                    'allDay' => false,
                    'display' => 'background',
                    'backgroundColor' => '#fde68a',
                    'extendedProps' => [
                        'is_block' => true,
                        'block_source' => 'dias_sin_citas',
                        'motivo' => $label,
                    ],
                ];
            }
        }

        // 3. Vacaciones / permisos autorizados del usuario vinculado a este doctor
        if ($doctor->user_id) {
            $horariosDoc = DoctorHorario::where('doctor_id', $doctor->id)
                ->where('activo', 1)
                ->get()
                ->groupBy('dia_semana')
                ->map(fn ($items) => $items->keyBy('turno'));

            $docExceptions = AttendanceException::where('company_id', $companyId)
                ->where('user_id', (int) $doctor->user_id)
                ->where('estatus', 'autorizada')
                ->where('afecta_citas', 1)
                ->whereDate('fecha_inicio', '<=', $end->toDateString())
                ->whereDate('fecha_fin', '>=', $start->toDateString())
                ->get();

            foreach ($docExceptions as $ex) {
                $eIni = $ex->fecha_inicio->copy()->max($start);
                $eFin = $ex->fecha_fin->copy()->min($end);
                $label = mb_strtoupper(AttendanceException::TIPOS[$ex->tipo] ?? $ex->tipo, 'UTF-8')
                    .($ex->motivo ? ': '.$ex->motivo : '');

                if ($ex->turno === null) {
                    $events[] = [
                        'id' => 'bg-exc-'.$ex->id,
                        'title' => $label,
                        'start' => $eIni->toDateString(),
                        'end' => $eFin->copy()->addDay()->toDateString(),
                        'allDay' => true,
                        'display' => 'background',
                        'backgroundColor' => '#bfdbfe',
                        'extendedProps' => [
                            'is_block' => true,
                            'block_source' => 'attendance_exceptions',
                            'motivo' => $label,
                        ],
                    ];
                } else {
                    $cur = $eIni->copy();
                    while ($cur->lessThanOrEqualTo($eFin)) {
                        $shift = $horariosDoc->get($cur->dayOfWeek)?->get((int) $ex->turno);
                        if ($shift) {
                            $fStr = $cur->toDateString();
                            $events[] = [
                                'id' => 'bg-exc-'.$ex->id.'-'.$fStr,
                                'title' => $label.' (T'.$ex->turno.')',
                                'start' => $fStr.'T'.substr((string) $shift->hora_inicio, 0, 8),
                                'end' => $fStr.'T'.substr((string) $shift->hora_fin, 0, 8),
                                'allDay' => false,
                                'display' => 'background',
                                'backgroundColor' => '#bfdbfe',
                                'extendedProps' => [
                                    'is_block' => true,
                                    'block_source' => 'attendance_exceptions',
                                    'motivo' => $label.' (T'.$ex->turno.')',
                                ],
                            ];
                        }
                        $cur->addDay();
                    }
                }
            }
        }

        return $events;
    }

    /**
     * Obtiene el listado detallado de citas activas (status_id <> 3) que se traslapan
     * con un bloqueo/excepción, para impedir crearlo o autorizarlo hasta cancelarlas/reagendarlas.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function getAffectedAppointments(
        int $companyId,
        string $fechaInicio,
        string $fechaFin,
        ?int $userId = null,
        ?int $turno = null,
        bool $bloqueaVacunas = true,
        ?int $explicitDoctorId = null,
        ?string $horaInicio = null,
        ?string $horaFin = null
    ): Collection {
        $doctorIds = [];

        if ($explicitDoctorId !== null) {
            $doctorIds = [$explicitDoctorId];
        } elseif ($userId === null) {
            $doctorIds = Doctor::withoutGlobalScopes()
                ->where('company_id', $companyId)
                ->where('activo', 1)
                ->pluck('id')
                ->map(fn ($v) => (int) $v)
                ->all();
        } else {
            $docId = Doctor::withoutGlobalScopes()
                ->where('company_id', $companyId)
                ->where('user_id', $userId)
                ->value('id');

            if ($docId) {
                $doctorIds = [(int) $docId];
            }
        }

        if (empty($doctorIds)) {
            return collect();
        }

        $hasExplicitRange = $horaInicio !== null && $horaFin !== null && trim($horaInicio) !== '' && trim($horaFin) !== '';

        $query = Appointment::withoutGlobalScopes()
            ->with([
                'contact' => fn ($q) => $q->withoutGlobalScopes()->select('id', 'name'),
                'doctor' => fn ($q) => $q->withoutGlobalScopes()->select('id', 'name', 'siglas'),
            ])
            ->where('company_id', $companyId)
            ->where('borrado', 0)
            ->where('status_id', '<>', 3)
            ->whereIn('doctor_id', $doctorIds)
            ->whereDate('fecha', '>=', $fechaInicio)
            ->whereDate('fecha', '<=', $fechaFin)
            ->orderBy('fecha')
            ->orderBy('hora');

        if ($hasExplicitRange || $turno !== null || ! $bloqueaVacunas) {
            $query->where('tipocita', 1);
        }

        $appointments = $query->get(['id', 'doctor_id', 'contact_id', 'fecha', 'hora', 'horafin', 'tipocita', 'status_id']);

        if ($appointments->isEmpty()) {
            return collect();
        }

        if ($hasExplicitRange) {
            $bIni = substr(trim((string) $horaInicio), 0, 5);
            $bFin = substr(trim((string) $horaFin), 0, 5);

            $appointments = $appointments->filter(function ($cita) use ($bIni, $bFin) {
                $cIni = substr((string) $cita->hora, 0, 5);
                $cFin = substr((string) $cita->horafin, 0, 5);

                return $cIni < $bFin && $cFin > $bIni;
            })->values();
        } elseif ($turno !== null) {
            $horarios = DoctorHorario::whereIn('doctor_id', $doctorIds)
                ->where('turno', $turno)
                ->where('activo', 1)
                ->get()
                ->groupBy('doctor_id')
                ->map(fn ($items) => $items->keyBy('dia_semana'));

            $appointments = $appointments->filter(function ($cita) use ($horarios) {
                $dow = Carbon::parse($cita->fecha)->dayOfWeek;
                $shift = $horarios->get((int) $cita->doctor_id)?->get($dow);
                if (! $shift) {
                    return false;
                }

                $cIni = substr((string) $cita->hora, 0, 5);
                $cFin = substr((string) $cita->horafin, 0, 5);
                $sIni = substr((string) $shift->hora_inicio, 0, 5);
                $sFin = substr((string) $shift->hora_fin, 0, 5);

                return $cIni < $sFin && $cFin > $sIni;
            })->values();
        }

        return $appointments->map(function ($cita) {
            $tipoInt = (int) ($cita->tipocita ?? 1);
            $tipoLabel = match ($tipoInt) {
                2 => 'Vacuna Alergoide',
                3 => 'Vacuna Acuosa',
                4 => 'Vacuna Oral',
                default => 'Consulta',
            };
            $horaLabel = $tipoInt === 1
                ? substr((string) $cita->hora, 0, 5)
                : 'Todo el día';
            $fechaFmt = Carbon::parse($cita->fecha)->format('d/m/Y');
            $paciente = $cita->contact?->name ?: 'Sin nombre';
            $doctor = $cita->doctor?->siglas ?: ($cita->doctor?->name ?: 'Doctor #'.$cita->doctor_id);
            $estatus = (int) $cita->status_id === 2 ? 'Confirmada' : 'Agendada';

            return [
                'id' => (int) $cita->id,
                'fecha' => $fechaFmt,
                'hora' => $horaLabel,
                'paciente' => $paciente,
                'doctor' => $doctor,
                'tipo' => $tipoLabel,
                'estatus' => $estatus,
                'resumen' => "{$fechaFmt} · {$horaLabel} · {$paciente} ({$doctor} · {$tipoLabel} · {$estatus})",
            ];
        })->values();
    }

    /**
     * Genera líneas legibles para mostrar el error de citas activas en conflicto.
     *
     * @return array<int, string>
     */
    public function buildConflictErrorLines(Collection $conflicts, string $header, int $maxItems = 10): array
    {
        $total = $conflicts->count();
        $lines = [$header];

        foreach ($conflicts->take($maxItems) as $c) {
            $lines[] = $c['resumen'];
        }

        if ($total > $maxItems) {
            $restantes = $total - $maxItems;
            $lines[] = "... y {$restantes} cita(s) activa(s) más en el periodo seleccionado.";
        }

        return $lines;
    }

    /**
     * Cuenta citas activas ya agendadas que se verían afectadas por un bloqueo/excepción.
     */
    public function countAffectedAppointments(
        int $companyId,
        string $fechaInicio,
        string $fechaFin,
        ?int $userId = null,
        ?int $turno = null,
        bool $bloqueaVacunas = true,
        ?int $explicitDoctorId = null,
        ?string $horaInicio = null,
        ?string $horaFin = null
    ): int {
        return $this->getAffectedAppointments(
            $companyId,
            $fechaInicio,
            $fechaFin,
            $userId,
            $turno,
            $bloqueaVacunas,
            $explicitDoctorId,
            $horaInicio,
            $horaFin
        )->count();
    }

    /**
     * Carga los días sin cita de doctores vinculados a usuarios para evitar marcar falsas faltas en el Monitor/Checador.
     * Devuelve mapa: [user_id => [fecha_Y_m_d => Collection<DiaSinCita>]]
     */
    public function getDoctorBlocksForAttendance(int $companyId, array $userIds, string $startDate, string $endDate): Collection
    {
        if (empty($userIds)) {
            return collect();
        }

        $doctors = Doctor::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->whereIn('user_id', $userIds)
            ->get(['id', 'user_id']);

        if ($doctors->isEmpty()) {
            return collect();
        }

        $userIdByDoctorId = [];
        foreach ($doctors as $doc) {
            $userIdByDoctorId[(int) $doc->id] = (int) $doc->user_id;
        }

        $blocks = DiaSinCita::where('company_id', $companyId)
            ->whereIn('doctor_id', array_keys($userIdByDoctorId))
            ->whereDate('fecha', '>=', $startDate)
            ->whereDate('fecha', '<=', $endDate)
            ->get();

        $result = collect();
        foreach ($blocks as $block) {
            $uid = $userIdByDoctorId[(int) $block->doctor_id] ?? null;
            if (! $uid) {
                continue;
            }
            $dateStr = Carbon::parse($block->fecha)->toDateString();
            if (! $result->has($uid)) {
                $result->put($uid, collect());
            }
            $userMap = $result->get($uid);
            if (! $userMap->has($dateStr)) {
                $userMap->put($dateStr, collect());
            }
            $userMap->get($dateStr)->push($block);
        }

        return $result;
    }

    /**
     * Determina si un conjunto de bloqueos de dias_sin_citas cubre completamente un turno laboral del doctor.
     */
    public function findClinicalBlockCoveringShift(Collection $dayBlocks, string $shiftStart, string $shiftEnd): ?DiaSinCita
    {
        $sIni = substr(trim($shiftStart), 0, 5);
        $sFin = substr(trim($shiftEnd), 0, 5);

        foreach ($dayBlocks as $block) {
            if ($block->todo_el_dia) {
                return $block;
            }
            if ($block->hora_inicio && $block->hora_fin) {
                $bIni = substr((string) $block->hora_inicio, 0, 5);
                $bFin = substr((string) $block->hora_fin, 0, 5);
                if ($bIni <= $sIni && $bFin >= $sFin) {
                    return $block;
                }
            }
        }

        return null;
    }
}