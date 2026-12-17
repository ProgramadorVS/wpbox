<?php

namespace App\Services\Appointments;

use App\Exceptions\SlotUnavailableException;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Services\DoctorBlockService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Modules\Contacts\Models\Contact;
use Modules\Wpbox\Models\Message;

class AppointmentService
{
    public function __construct(
        private readonly DoctorBlockService $doctorBlockService
    ) {
    }

    /**
     * Registra una cita individual (consulta normal o vacuna) de forma transaccional
     * con bloqueo pesimista por doctor para evitar condiciones de carrera entre IA y recepción.
     *
     * @param  array<string, mixed>  $data
     *
     * @throws SlotUnavailableException
     */
    public function book(array $data, bool $allowOverlap = false): Appointment
    {
        $companyId = (int) ($data['company_id'] ?? 0);
        $doctorId = (int) ($data['doctor_id'] ?? 0);
        $contactId = (int) ($data['contact_id'] ?? 0);
        $tipoCita = (int) ($data['tipocita'] ?? 1);
        $statusId = (int) ($data['status_id'] ?? 1);
        $origenRegistro = (int) ($data['origen_registro'] ?? 0);
        $fecha = Carbon::parse((string) $data['fecha'])->toDateString();
        $note = isset($data['note']) ? trim((string) $data['note']) : null;

        return DB::transaction(function () use (
            $companyId,
            $doctorId,
            $contactId,
            $tipoCita,
            $statusId,
            $origenRegistro,
            $fecha,
            $note,
            $data,
            $allowOverlap
        ) {
            // Mutex transaccional sobre el doctor: serializa escrituras concurrentes de IA y recepción
            $doctor = Doctor::withoutGlobalScopes()
                ->where('company_id', $companyId)
                ->where('id', $doctorId)
                ->lockForUpdate()
                ->first();

            if (! $doctor) {
                throw new SlotUnavailableException(
                    'El doctor seleccionado no pertenece a esta compañía o no existe.',
                    SlotUnavailableException::REASON_INVALID_ENTITY
                );
            }

            $contact = Contact::withoutGlobalScopes()
                ->where('company_id', $companyId)
                ->where('borrado', 0)
                ->find($contactId);

            if (! $contact) {
                throw new SlotUnavailableException(
                    'El paciente seleccionado no es válido o está inactivo.',
                    SlotUnavailableException::REASON_INVALID_ENTITY
                );
            }

            $duracionMinutos = $doctor->getDuracionMinutos();

            if ($tipoCita > 1) {
                $hora = '23:59:00';
                $horaFin = '23:59:00';
            } else {
                [$hora, $horaFin] = $this->resolveNormalTimeRange(
                    (string) ($data['hora'] ?? ''),
                    isset($data['horafin']) ? (string) $data['horafin'] : null,
                    $duracionMinutos
                );
            }

            $this->validateSlotRules(
                companyId: $companyId,
                doctor: $doctor,
                contactId: $contactId,
                fecha: $fecha,
                tipoCita: $tipoCita,
                hora: $hora,
                horaFin: $horaFin,
                duracionMinutos: $duracionMinutos,
                allowOverlap: $allowOverlap,
                excludeAppointmentId: null
            );

            return Appointment::create([
                'company_id' => $companyId,
                'doctor_id' => $doctorId,
                'contact_id' => $contactId,
                'fecha' => $fecha,
                'hora' => $hora,
                'horafin' => $horaFin,
                'tipocita' => $tipoCita,
                'status_id' => $statusId,
                'note' => $note,
                'origen_registro' => $origenRegistro,
                'borrado' => 0,
            ]);
        }, 3);
    }

    /**
     * Registra atómicamente dos citas consecutivas de mitad de duración (ej. 10 + 10 min)
     * dentro de un mismo bloque de consulta (ej. 20 min) para dos hermanos.
     *
     * @param  array<int, int>  $contactIds
     * @param  array<int, string>  $notesByContactId
     * @return array<int, Appointment>
     *
     * @throws SlotUnavailableException
     */
    public function bookSiblings(
        int $companyId,
        int $doctorId,
        array $contactIds,
        string $fecha,
        string $horaInicio,
        array $notesByContactId = [],
        int $origenRegistro = 2
    ): array {
        $uniqueContactIds = array_values(array_unique(array_map('intval', $contactIds)));
        if (count($uniqueContactIds) !== 2) {
            throw new SlotUnavailableException(
                'La cita compartida de hermanos requiere exactamente 2 pacientes distintos.',
                SlotUnavailableException::REASON_INVALID_ENTITY
            );
        }

        $fechaStr = Carbon::parse($fecha)->toDateString();

        return DB::transaction(function () use (
            $companyId,
            $doctorId,
            $uniqueContactIds,
            $fechaStr,
            $horaInicio,
            $notesByContactId,
            $origenRegistro
        ) {
            $doctor = Doctor::withoutGlobalScopes()
                ->where('company_id', $companyId)
                ->where('id', $doctorId)
                ->lockForUpdate()
                ->first();

            if (! $doctor || ! $doctor->activo) {
                throw new SlotUnavailableException(
                    'El doctor seleccionado no está activo o no pertenece a esta compañía.',
                    SlotUnavailableException::REASON_INVALID_ENTITY
                );
            }

            $contacts = Contact::withoutGlobalScopes()
                ->where('company_id', $companyId)
                ->where('borrado', 0)
                ->whereIn('id', $uniqueContactIds)
                ->get()
                ->keyBy('id');

            if ($contacts->count() !== 2) {
                throw new SlotUnavailableException(
                    'Uno o ambos pacientes no se encuentran activos en esta compañía.',
                    SlotUnavailableException::REASON_INVALID_ENTITY
                );
            }

            $duracionTotal = $doctor->getDuracionMinutos();
            $halfMinutes = intdiv($duracionTotal, 2);
            if ($halfMinutes < 5) {
                throw new SlotUnavailableException(
                    'La duración configurada del doctor no permite dividir el bloque en dos citas.',
                    SlotUnavailableException::REASON_INVALID_TIME
                );
            }

            [$horaBloqueIni, $horaBloqueFin] = $this->resolveNormalTimeRange($horaInicio, null, $duracionTotal);
            $midCarbon = Carbon::createFromFormat('H:i:s', $horaBloqueIni)->addMinutes($halfMinutes);
            $horaMid = $midCarbon->format('H:i:s');

            // Validar el bloque completo de 20 min sin empalmes
            $this->validateSlotRules(
                companyId: $companyId,
                doctor: $doctor,
                contactId: $uniqueContactIds[0],
                fecha: $fechaStr,
                tipoCita: 1,
                hora: $horaBloqueIni,
                horaFin: $horaBloqueFin,
                duracionMinutos: $duracionTotal,
                allowOverlap: false,
                excludeAppointmentId: null
            );

            $siblingA = $contacts->get($uniqueContactIds[0]);
            $siblingB = $contacts->get($uniqueContactIds[1]);

            $bloqueLabel = substr($horaBloqueIni, 0, 5).'-'.substr($horaBloqueFin, 0, 5);
            $noteA = trim((string) ($notesByContactId[$siblingA->id] ?? ''));
            $noteB = trim((string) ($notesByContactId[$siblingB->id] ?? ''));

            $tagA = "[CITA COMPARTIDA HERMANOS {$bloqueLabel} - 1/2 con {$siblingB->name}]";
            $tagB = "[CITA COMPARTIDA HERMANOS {$bloqueLabel} - 2/2 con {$siblingA->name}]";

            $citaA = Appointment::create([
                'company_id' => $companyId,
                'doctor_id' => $doctorId,
                'contact_id' => $siblingA->id,
                'fecha' => $fechaStr,
                'hora' => $horaBloqueIni,
                'horafin' => $horaMid,
                'tipocita' => 1,
                'status_id' => 1,
                'note' => trim($tagA.($noteA !== '' ? "\n".$noteA : '')),
                'origen_registro' => $origenRegistro,
                'borrado' => 0,
            ]);

            $citaB = Appointment::create([
                'company_id' => $companyId,
                'doctor_id' => $doctorId,
                'contact_id' => $siblingB->id,
                'fecha' => $fechaStr,
                'hora' => $horaMid,
                'horafin' => $horaBloqueFin,
                'tipocita' => 1,
                'status_id' => 1,
                'note' => trim($tagB.($noteB !== '' ? "\n".$noteB : '')),
                'origen_registro' => $origenRegistro,
                'borrado' => 0,
            ]);

            return [$citaA, $citaB];
        }, 3);
    }

    /**
     * Modifica o reagenda una cita existente dentro de una transacción.
     * Si el nuevo horario falla, la cita original se conserva intacta.
     *
     * @param  array<string, mixed>  $data
     *
     * @throws SlotUnavailableException
     */
    public function reschedule(
        int $companyId,
        int $appointmentId,
        array $data,
        bool $allowOverlap = false
    ): Appointment {
        return DB::transaction(function () use ($companyId, $appointmentId, $data, $allowOverlap) {
            $appointment = Appointment::withoutGlobalScopes()
                ->where('company_id', $companyId)
                ->where('borrado', 0)
                ->find($appointmentId);

            if (! $appointment) {
                throw new SlotUnavailableException(
                    'La cita solicitada no existe o fue eliminada.',
                    SlotUnavailableException::REASON_INVALID_ENTITY
                );
            }

            $newDoctorId = (int) ($data['doctor_id'] ?? $appointment->doctor_id);
            $oldDoctorId = (int) $appointment->doctor_id;

            // Bloquear doctores involucrados en orden ascendente de ID para evitar deadlocks
            $doctorIdsToLock = array_values(array_unique(array_filter([$oldDoctorId, $newDoctorId])));
            sort($doctorIdsToLock);

            $lockedDoctors = Doctor::withoutGlobalScopes()
                ->where('company_id', $companyId)
                ->whereIn('id', $doctorIdsToLock)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $doctor = $lockedDoctors->get($newDoctorId);
            if (! $doctor) {
                throw new SlotUnavailableException(
                    'El doctor seleccionado no pertenece a esta compañía.',
                    SlotUnavailableException::REASON_INVALID_ENTITY
                );
            }

            $newContactId = (int) ($data['contact_id'] ?? $appointment->contact_id);
            $newFecha = Carbon::parse((string) ($data['fecha'] ?? $appointment->fecha))->toDateString();
            $newTipoCita = (int) ($data['tipocita'] ?? $appointment->tipocita);
            $newStatusId = (int) ($data['status_id'] ?? $appointment->status_id);
            $newNote = array_key_exists('note', $data) ? $data['note'] : $appointment->note;
            $duracionMinutos = $doctor->getDuracionMinutos();

            if ($newTipoCita > 1) {
                $newHora = '23:59:00';
                $newHoraFin = '23:59:00';
            } else {
                $rawHora = (string) ($data['hora'] ?? substr((string) $appointment->hora, 0, 5));
                $rawHoraFin = array_key_exists('horafin', $data) && ! empty($data['horafin'])
                    ? (string) $data['horafin']
                    : null;
                [$newHora, $newHoraFin] = $this->resolveNormalTimeRange($rawHora, $rawHoraFin, $duracionMinutos);
            }

            // Validar disponibilidad solo si la cita permanece activa (status_id != 3)
            if ($newStatusId !== 3) {
                $cambioFechaODoctor = (
                    $newFecha !== Carbon::parse((string) $appointment->fecha)->toDateString() ||
                    $newDoctorId !== $oldDoctorId ||
                    $newTipoCita !== (int) $appointment->tipocita
                );

                $cambioHorario = (
                    $cambioFechaODoctor ||
                    substr($newHora, 0, 5) !== substr((string) $appointment->hora, 0, 5) ||
                    substr($newHoraFin, 0, 5) !== substr((string) $appointment->horafin, 0, 5)
                );

                if ($cambioHorario) {
                    $this->validateSlotRules(
                        companyId: $companyId,
                        doctor: $doctor,
                        contactId: $newContactId,
                        fecha: $newFecha,
                        tipoCita: $newTipoCita,
                        hora: $newHora,
                        horaFin: $newHoraFin,
                        duracionMinutos: $duracionMinutos,
                        allowOverlap: $allowOverlap,
                        excludeAppointmentId: (int) $appointment->id
                    );
                }
            }

            $appointment->update([
                'doctor_id' => $newDoctorId,
                'contact_id' => $newContactId,
                'fecha' => $newFecha,
                'hora' => $newHora,
                'horafin' => $newHoraFin,
                'tipocita' => $newTipoCita,
                'status_id' => $newStatusId,
                'note' => $newNote,
            ]);

            return $appointment->fresh();
        }, 3);
    }

    /**
     * Cancela una cita existente (status_id = 3) y desactiva mensajes pendientes de agenda/recordatorio.
     *
     * @throws SlotUnavailableException
     */
    public function cancel(
        int $companyId,
        int $appointmentId,
        bool $byUser = true,
        ?string $cancelReason = null
    ): Appointment {
        return DB::transaction(function () use ($companyId, $appointmentId, $byUser, $cancelReason) {
            $appointment = Appointment::withoutGlobalScopes()
                ->where('company_id', $companyId)
                ->where('borrado', 0)
                ->lockForUpdate()
                ->find($appointmentId);

            if (! $appointment) {
                throw new SlotUnavailableException(
                    'La cita no existe o ya fue eliminada.',
                    SlotUnavailableException::REASON_INVALID_ENTITY
                );
            }

            if ((int) $appointment->status_id === 3) {
                return $appointment;
            }

            $updatedNote = (string) ($appointment->note ?? '');
            if ($cancelReason !== null && trim($cancelReason) !== '') {
                $prefix = '[CANCELADA POR PACIENTE VÍA IA] '.trim($cancelReason);
                $updatedNote = trim($updatedNote !== '' ? $updatedNote."\n".$prefix : $prefix);
            }

            $appointment->update([
                'status_id' => 3,
                'porusuario' => $byUser ? 1 : 0,
                'porusuariofecha' => now(),
                'note' => $updatedNote !== '' ? $updatedNote : $appointment->note,
            ]);

            // Cancelar mensajes programados pendientes de agenda o recordatorio (status 0 o 7 -> 8)
            Message::withoutGlobalScopes()
                ->where('company_id', $companyId)
                ->where('cita_id', $appointment->id)
                ->where(function ($q) {
                    $q->where('es_cita_agenda', 1)
                        ->orWhere('es_cita_confirma', 1);
                })
                ->whereIn('status', [0, 7])
                ->update(['status' => 8]);

            return $appointment->fresh();
        }, 3);
    }

    /**
     * Lista citas activas (agendadas o confirmadas) de uno o varios contactos dentro de la compañía.
     *
     * @param  array<int, int>  $contactIds
     */
    public function listActiveForContacts(int $companyId, array $contactIds, bool $onlyFromToday = true): Collection
    {
        $ids = array_values(array_unique(array_map('intval', $contactIds)));
        if (empty($ids)) {
            return collect();
        }

        return Appointment::withoutGlobalScopes()
            ->with([
                'doctor' => fn ($q) => $q->withoutGlobalScopes()->select('id', 'name', 'siglas'),
                'contact' => fn ($q) => $q->withoutGlobalScopes()->select('id', 'name', 'phone', 'expediente'),
            ])
            ->where('company_id', $companyId)
            ->whereIn('contact_id', $ids)
            ->where('borrado', 0)
            ->whereIn('status_id', [1, 2])
            ->when($onlyFromToday, fn ($q) => $q->whereDate('fecha', '>=', Carbon::today()->toDateString()))
            ->orderBy('fecha')
            ->orderBy('hora')
            ->get();
    }

    /**
     * Normaliza hora de inicio y fin a formato HH:MM:SS.
     *
     * @return array{0: string, 1: string}
     *
     * @throws SlotUnavailableException
     */
    private function resolveNormalTimeRange(string $hora, ?string $horaFin, int $duracionMinutos): array
    {
        $cleanHora = substr(trim($hora), 0, 5);
        try {
            $ini = Carbon::createFromFormat('H:i', $cleanHora);
        } catch (\Throwable $e) {
            throw new SlotUnavailableException(
                'El formato de hora de inicio no es válido (esperado HH:MM).',
                SlotUnavailableException::REASON_INVALID_TIME
            );
        }

        if ($horaFin !== null && trim($horaFin) !== '') {
            try {
                $fin = Carbon::createFromFormat('H:i', substr(trim($horaFin), 0, 5));
            } catch (\Throwable $e) {
                $fin = $ini->copy()->addMinutes($duracionMinutos);
            }
        } else {
            $fin = $ini->copy()->addMinutes($duracionMinutos);
        }

        if ($fin->lte($ini)) {
            $fin = $ini->copy()->addMinutes($duracionMinutos);
        }

        return [$ini->format('H:i:s'), $fin->format('H:i:s')];
    }

    /**
     * Ejecuta todas las validaciones de negocio de agenda dentro de la transacción activa.
     *
     * @throws SlotUnavailableException
     */
    private function validateSlotRules(
        int $companyId,
        Doctor $doctor,
        int $contactId,
        string $fecha,
        int $tipoCita,
        string $hora,
        string $horaFin,
        int $duracionMinutos,
        bool $allowOverlap,
        ?int $excludeAppointmentId
    ): void {
        if ($tipoCita > 1) {
            if (! $doctor->aceptaVacunasEnFecha($fecha)) {
                throw new SlotUnavailableException(
                    'Este responsable no tiene habilitada la aplicación de vacunas para ese día.',
                    SlotUnavailableException::REASON_VACCINE_NOT_ALLOWED
                );
            }

            $bloqueoVacuna = $this->doctorBlockService->getFullDayBlockAsModel($doctor->id, $fecha, $companyId, true);
            if ($bloqueoVacuna) {
                $motivoStr = $bloqueoVacuna->motivo ?: 'DÍA INHÁBIL';
                throw new SlotUnavailableException(
                    "No se puede agendar vacuna en esta fecha ({$motivoStr}).",
                    SlotUnavailableException::REASON_BLOCKED_DAY
                );
            }

            $exists = Appointment::withoutGlobalScopes()
                ->where('company_id', $companyId)
                ->where('doctor_id', $doctor->id)
                ->whereDate('fecha', $fecha)
                ->where('contact_id', $contactId)
                ->where('tipocita', $tipoCita)
                ->where('borrado', 0)
                ->where('status_id', '<>', 3)
                ->when($excludeAppointmentId !== null, fn ($q) => $q->where('id', '!=', $excludeAppointmentId))
                ->exists();

            if ($exists) {
                throw new SlotUnavailableException(
                    'Este paciente ya tiene agendada esa misma vacuna para este día.',
                    SlotUnavailableException::REASON_DUPLICATE_VACCINE
                );
            }

            return;
        }

        // Consulta normal (tipocita = 1)
        $horaShort = substr($hora, 0, 5);
        $horaFinShort = substr($horaFin, 0, 5);

        $validacionTurno = $doctor->validarHorarioCita($fecha, $horaShort, $horaFinShort);
        if (! $validacionTurno['ok']) {
            throw new SlotUnavailableException(
                (string) $validacionTurno['mensaje'],
                SlotUnavailableException::REASON_OUTSIDE_SCHEDULE
            );
        }

        $bloqueoConsulta = $this->doctorBlockService->getSlotBlockAsModel(
            $doctor->id,
            $fecha,
            $horaShort,
            $companyId,
            $duracionMinutos
        );

        if ($bloqueoConsulta) {
            $motivoStr = $bloqueoConsulta->motivo ?: 'HORARIO INHÁBIL';
            throw new SlotUnavailableException(
                "No se puede agendar: Día u horario sin cita ({$motivoStr}).",
                $bloqueoConsulta->todo_el_dia
                    ? SlotUnavailableException::REASON_BLOCKED_DAY
                    : SlotUnavailableException::REASON_BLOCKED_SLOT
            );
        }

        if (! $allowOverlap) {
            $overlapping = Appointment::withoutGlobalScopes()
                ->with(['contact' => fn ($q) => $q->withoutGlobalScopes()->select('id', 'name')])
                ->where('company_id', $companyId)
                ->where('doctor_id', $doctor->id)
                ->whereDate('fecha', $fecha)
                ->where('tipocita', 1)
                ->where('borrado', 0)
                ->where('status_id', '<>', 3)
                ->when($excludeAppointmentId !== null, fn ($q) => $q->where('id', '!=', $excludeAppointmentId))
                ->whereRaw('TIME(hora) < TIME(?) AND TIME(horafin) > TIME(?)', [$horaFin, $hora])
                ->orderBy('hora')
                ->get();

            if ($overlapping->isNotEmpty()) {
                $details = $overlapping->map(function ($cita) {
                    $statusLabel = match ((int) $cita->status_id) {
                        2 => 'Confirmada',
                        default => 'Agendada',
                    };

                    return [
                        'paciente' => $cita->contact?->name ?? 'Sin nombre',
                        'horario' => substr((string) $cita->hora, 0, 5).' - '.substr((string) $cita->horafin, 0, 5),
                        'status' => $statusLabel,
                    ];
                })->values()->all();

                throw new SlotUnavailableException(
                    'El horario seleccionado ya fue ocupado por otra cita.',
                    SlotUnavailableException::REASON_OVERLAP,
                    $details
                );
            }
        }
    }
}