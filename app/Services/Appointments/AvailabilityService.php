<?php

namespace App\Services\Appointments;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\DoctorHorario;
use App\Services\DoctorBlockService;
use Carbon\Carbon;

class AvailabilityService
{
    public function __construct(
        private readonly DoctorBlockService $doctorBlockService
    ) {
    }

    /**
     * Calcula la disponibilidad real de un doctor para una fecha concreta.
     *
     * @return array<string, mixed>
     */
    public function getAvailableSlotsForDate(
        int $companyId,
        int $doctorId,
        string $fecha,
        int $tipoCita = 1,
        bool $forSiblings = false,
        ?int $excludeAppointmentId = null,
        bool $isFirstTime = false
    ): array {
        $doctor = Doctor::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('activo', 1)
            ->find($doctorId);

        if (! $doctor) {
            return [
                'available' => false,
                'fecha' => $fecha,
                'doctor_id' => $doctorId,
                'tipo_cita' => $tipoCita,
                'reason' => 'Doctor no encontrado o inactivo en esta clínica.',
                'slots' => [],
            ];
        }

        try {
            $targetDate = Carbon::parse($fecha)->startOfDay();
        } catch (\Throwable $e) {
            return [
                'available' => false,
                'fecha' => $fecha,
                'doctor_id' => $doctorId,
                'tipo_cita' => $tipoCita,
                'reason' => 'Formato de fecha inválido.',
                'slots' => [],
            ];
        }

        $fechaStr = $targetDate->toDateString();
        $today = Carbon::today();

        if ($targetDate->lt($today)) {
            return [
                'available' => false,
                'fecha' => $fechaStr,
                'doctor_id' => $doctorId,
                'doctor_name' => $doctor->name,
                'tipo_cita' => $tipoCita,
                'reason' => 'No es posible agendar en una fecha pasada.',
                'slots' => [],
            ];
        }

        // Caso 1: Vacunas (tipocita 2, 3 o 4 -> sin horario específico, todo el día)
        if ($tipoCita > 1) {
            if (! $doctor->maneja_vacunas) {
                return [
                    'available' => false,
                    'fecha' => $fechaStr,
                    'doctor_id' => $doctorId,
                    'doctor_name' => $doctor->name,
                    'tipo_cita' => $tipoCita,
                    'reason' => 'Este doctor no realiza aplicación de vacunas.',
                    'slots' => [],
                ];
            }

            if (! $doctor->aceptaVacunasEnFecha($fechaStr)) {
                return [
                    'available' => false,
                    'fecha' => $fechaStr,
                    'doctor_id' => $doctorId,
                    'doctor_name' => $doctor->name,
                    'tipo_cita' => $tipoCita,
                    'reason' => 'El doctor no aplica vacunas ese día de la semana.',
                    'slots' => [],
                ];
            }

            $bloqueoVacuna = $this->doctorBlockService->getFullDayBlockAsModel($doctorId, $fechaStr, $companyId, true);
            if ($bloqueoVacuna) {
                return [
                    'available' => false,
                    'fecha' => $fechaStr,
                    'doctor_id' => $doctorId,
                    'doctor_name' => $doctor->name,
                    'tipo_cita' => $tipoCita,
                    'reason' => 'Vacunas bloqueadas en esta fecha ('.($bloqueoVacuna->motivo ?: 'DÍA INHÁBIL').').',
                    'slots' => [],
                ];
            }

            return [
                'available' => true,
                'fecha' => $fechaStr,
                'doctor_id' => $doctorId,
                'doctor_name' => $doctor->name,
                'tipo_cita' => $tipoCita,
                'is_vaccine' => true,
                'reason' => null,
                'slots' => [
                    [
                        'hora' => '23:59',
                        'horafin' => '23:59',
                        'label' => 'Todo el día (en horario de atención de la clínica)',
                    ],
                ],
            ];
        }

        // Caso 2: Consulta normal o bloque compartido de hermanos (tipocita = 1)
        $duracionMinutos = $doctor->getDuracionMinutos();
        $dayOfWeek = $targetDate->dayOfWeek;

        $shifts = DoctorHorario::where('doctor_id', $doctorId)
            ->where('dia_semana', $dayOfWeek)
            ->where('activo', 1)
            ->orderBy('turno')
            ->orderBy('hora_inicio')
            ->get();

        if ($shifts->isEmpty()) {
            return [
                'available' => false,
                'fecha' => $fechaStr,
                'doctor_id' => $doctorId,
                'doctor_name' => $doctor->name,
                'tipo_cita' => 1,
                'duracion_minutos' => $duracionMinutos,
                'reason' => 'El doctor no tiene horario de consulta configurado para ese día.',
                'slots' => [],
            ];
        }

        // Revisar bloqueos efectivos (dias_sin_citas + attendance_exceptions)
        $blocks = $this->doctorBlockService->getEffectiveBlocksForDoctorDate($doctorId, $fechaStr, $companyId);
        $fullDayBlock = $blocks->first(fn (array $b) => (bool) ($b['todo_el_dia'] ?? false));

        if ($fullDayBlock) {
            return [
                'available' => false,
                'fecha' => $fechaStr,
                'doctor_id' => $doctorId,
                'doctor_name' => $doctor->name,
                'tipo_cita' => 1,
                'duracion_minutos' => $duracionMinutos,
                'reason' => 'Día sin citas ('.($fullDayBlock['motivo'] ?: 'DÍA INHÁBIL').').',
                'slots' => [],
            ];
        }

        $partialBlocks = $blocks
            ->filter(fn (array $b) => ! ($b['todo_el_dia'] ?? false) && ! empty($b['hora_inicio']) && ! empty($b['hora_fin']))
            ->map(fn (array $b) => [
                'ini' => substr((string) $b['hora_inicio'], 0, 5),
                'fin' => substr((string) $b['hora_fin'], 0, 5),
            ])
            ->values()
            ->all();

        // Citas activas existentes ese día para este doctor
        $existingAppointments = Appointment::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('doctor_id', $doctorId)
            ->whereDate('fecha', $fechaStr)
            ->where('tipocita', 1)
            ->where('borrado', 0)
            ->where('status_id', '<>', 3)
            ->when($excludeAppointmentId !== null, fn ($q) => $q->where('id', '!=', $excludeAppointmentId))
            ->get(['hora', 'horafin'])
            ->map(fn ($cita) => [
                'ini' => substr((string) $cita->hora, 0, 5),
                'fin' => substr((string) $cita->horafin, 0, 5),
            ])
            ->values()
            ->all();

        $isToday = $targetDate->isSameDay($today);
        $minStartToday = $isToday ? Carbon::now()->addMinutes(5)->format('H:i') : null;
        $freeSlots = [];

        foreach ($shifts as $shift) {
            $cursor = Carbon::createFromFormat('H:i', substr((string) $shift->hora_inicio, 0, 5));
            $shiftEnd = Carbon::createFromFormat('H:i', substr((string) $shift->hora_fin, 0, 5));

            // Último bloque agendable de este turno (restringido para pacientes de primera vez)
            $lastSlotStartOfShift = $shiftEnd->copy()->subMinutes($duracionMinutos)->format('H:i');

            while ($cursor->copy()->addMinutes($duracionMinutos)->lte($shiftEnd)) {
                $slotIni = $cursor->format('H:i');
                $slotFin = $cursor->copy()->addMinutes($duracionMinutos)->format('H:i');

                $cursor->addMinutes($duracionMinutos);

                if ($isFirstTime && $slotIni >= $lastSlotStartOfShift) {
                    continue;
                }

                if ($minStartToday !== null && $slotIni <= $minStartToday) {
                    continue;
                }

                // Verificar contra bloqueos parciales
                $blocked = false;
                foreach ($partialBlocks as $pb) {
                    if ($slotIni < $pb['fin'] && $slotFin > $pb['ini']) {
                        $blocked = true;
                        break;
                    }
                }
                if ($blocked) {
                    continue;
                }

                // Verificar contra citas existentes
                $occupied = false;
                foreach ($existingAppointments as $ap) {
                    if ($slotIni < $ap['fin'] && $slotFin > $ap['ini']) {
                        $occupied = true;
                        break;
                    }
                }
                if ($occupied) {
                    continue;
                }

                $slotData = [
                    'hora' => $slotIni,
                    'horafin' => $slotFin,
                    'turno' => (int) $shift->turno,
                ];

                if ($forSiblings) {
                    $half = intdiv($duracionMinutos, 2);
                    $slotMid = Carbon::createFromFormat('H:i', $slotIni)->addMinutes($half)->format('H:i');
                    $slotData['siblings_split'] = [
                        ['hora' => $slotIni, 'horafin' => $slotMid],
                        ['hora' => $slotMid, 'horafin' => $slotFin],
                    ];
                }

                $freeSlots[] = $slotData;
            }
        }

        return [
            'available' => ! empty($freeSlots),
            'fecha' => $fechaStr,
            'doctor_id' => $doctorId,
            'doctor_name' => $doctor->name,
            'tipo_cita' => 1,
            'for_siblings' => $forSiblings,
            'duracion_minutos' => $duracionMinutos,
            'reason' => empty($freeSlots) ? 'No quedan horarios disponibles para esta fecha.' : null,
            'slots' => $freeSlots,
        ];
    }

    /**
     * Consulta disponibilidad en un rango de fechas (máximo 30 días) devolviendo días con espacios.
     *
     * @return array<string, mixed>
     */
    public function getAvailableSlotsInRange(
        int $companyId,
        int $doctorId,
        string $startDate,
        string $endDate,
        int $tipoCita = 1,
        bool $forSiblings = false,
        int $maxDaysWithSlots = 7,
        ?int $excludeAppointmentId = null,
        bool $isFirstTime = false
    ): array {
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->startOfDay();
        $today = Carbon::today();

        if ($start->lt($today)) {
            $start = $today->copy();
        }
        if ($end->lt($start)) {
            $end = $start->copy();
        }
        if ($start->diffInDays($end) > 30) {
            $end = $start->copy()->addDays(30);
        }

        $daysAvailable = [];
        $daysUnavailable = [];
        $cursor = $start->copy();

        while ($cursor->lte($end) && count($daysAvailable) < $maxDaysWithSlots) {
            $result = $this->getAvailableSlotsForDate(
                $companyId,
                $doctorId,
                $cursor->toDateString(),
                $tipoCita,
                $forSiblings,
                $excludeAppointmentId,
                $isFirstTime
            );

            if ($result['available']) {
                $daysAvailable[] = $result;
            } else {
                $daysUnavailable[] = [
                    'fecha' => $cursor->toDateString(),
                    'reason' => $result['reason'],
                ];
            }

            $cursor->addDay();
        }

        return [
            'doctor_id' => $doctorId,
            'tipo_cita' => $tipoCita,
            'for_siblings' => $forSiblings,
            'from' => $start->toDateString(),
            'to' => $end->toDateString(),
            'has_availability' => ! empty($daysAvailable),
            'days_available' => $daysAvailable,
            'days_unavailable' => $daysUnavailable,
        ];
    }

    /**
     * Determina si una hora (HH:MM) corresponde al último bloque agendable de algún turno del doctor en esa fecha.
     */
    public function isLastSlotOfShift(int $companyId, int $doctorId, string $fecha, string $hora): bool
    {
        $doctor = Doctor::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('activo', 1)
            ->find($doctorId);

        if (! $doctor) {
            return false;
        }

        try {
            $targetDate = Carbon::parse($fecha)->startOfDay();
            $horaNorm = Carbon::createFromFormat('H:i', substr(trim($hora), 0, 5))->format('H:i');
        } catch (\Throwable $e) {
            return false;
        }

        $duracionMinutos = $doctor->getDuracionMinutos();
        $shifts = DoctorHorario::where('doctor_id', $doctorId)
            ->where('dia_semana', $targetDate->dayOfWeek)
            ->where('activo', 1)
            ->get();

        foreach ($shifts as $shift) {
            $shiftStart = substr((string) $shift->hora_inicio, 0, 5);
            $shiftEnd = Carbon::createFromFormat('H:i', substr((string) $shift->hora_fin, 0, 5));
            $lastSlotStart = $shiftEnd->copy()->subMinutes($duracionMinutos)->format('H:i');

            if ($horaNorm >= $shiftStart && $horaNorm < $shiftEnd->format('H:i') && $horaNorm >= $lastSlotStart) {
                return true;
            }
        }

        return false;
    }
}