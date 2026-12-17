<?php

namespace App\Services\Ai\Tools;

use App\Exceptions\SlotUnavailableException;
use App\Models\Appointment;
use App\Services\Ai\ClinicCatalogService;
use App\Services\Ai\HandoffService;
use App\Services\Ai\PatientIdentityService;
use App\Services\Appointments\AppointmentService;
use App\Services\Appointments\AvailabilityService;
use App\Services\Appointments\ReminderSchedulerService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ToolRegistry
{
    public function __construct(
        private readonly ClinicCatalogService $catalogService,
        private readonly PatientIdentityService $patientIdentityService,
        private readonly AvailabilityService $availabilityService,
        private readonly AppointmentService $appointmentService,
        private readonly ReminderSchedulerService $reminderSchedulerService,
        private readonly HandoffService $handoffService
    ) {
    }

    /**
     * Declaraciones de herramientas en formato oficial de Gemini Function Calling.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getDeclarations(): array
    {
        return [
            [
                'name' => 'get_clinic_info',
                'description' => 'Obtiene información oficial de la clínica: nombre, dirección, ubicación en mapa, teléfono, horarios generales de la clínica, modalidad de pago y políticas.',
            ],
            [
                'name' => 'list_doctors',
                'description' => 'Lista los doctores activos de la clínica con su ID, nombre, duración de consulta, días de vacunas y turnos de atención.',
            ],
            [
                'name' => 'list_doctor_services',
                'description' => 'Consulta el catálogo dinámico de servicios, vacunas y precios activos (activo=1). Siempre úsala antes de informar costos o disponibilidad de un servicio.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'doctor_id' => [
                            'type' => 'INTEGER',
                            'description' => 'ID del doctor (opcional; si se omite devuelve servicios activos de todos los doctores activos).',
                        ],
                        'tipo_cita' => [
                            'type' => 'INTEGER',
                            'description' => 'Filtro opcional de tipo: 1=Consulta Normal, 2=Vacuna Alergoide, 3=Vacuna Acuosa, 4=Vacuna Oral.',
                        ],
                    ],
                ],
            ],
            [
                'name' => 'identify_patients_by_phone',
                'description' => 'Consulta los pacientes/familiares activos registrados bajo el número de WhatsApp actual. Úsala antes de agendar o consultar citas.',
            ],
            [
                'name' => 'register_new_patient',
                'description' => 'Registra un paciente nuevo (primera vez) o reactiva un registro inactivo asociado al número actual. Pide siempre nombre completo, apellidos y confirmar si ya tenía expediente antes de llamarla.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'full_name' => [
                            'type' => 'STRING',
                            'description' => 'Nombre completo con apellidos del paciente.',
                        ],
                        'has_existing_record' => [
                            'type' => 'BOOLEAN',
                            'description' => 'true si el paciente afirma que ya tenía expediente previo en la clínica; false si es primera vez.',
                        ],
                        'tutor_name' => [
                            'type' => 'STRING',
                            'description' => 'Nombre del padre, madre o tutor si el paciente es menor de edad (opcional).',
                        ],
                    ],
                    'required' => ['full_name', 'has_existing_record'],
                ],
            ],
            [
                'name' => 'check_availability',
                'description' => 'Consulta espacios reales disponibles en la agenda de un doctor considerando turnos, festivos, días sin citas, bloqueos de vacunas y citas existentes.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'doctor_id' => [
                            'type' => 'INTEGER',
                            'description' => 'ID del doctor activo.',
                        ],
                        'fecha_inicio' => [
                            'type' => 'STRING',
                            'description' => 'Fecha inicial a consultar en formato YYYY-MM-DD.',
                        ],
                        'fecha_fin' => [
                            'type' => 'STRING',
                            'description' => 'Fecha final opcional en formato YYYY-MM-DD (si se omite consulta hasta 7 días a partir de fecha_inicio).',
                        ],
                        'tipo_cita' => [
                            'type' => 'INTEGER',
                            'description' => '1=Consulta Normal, 2=Vacuna Alergoide, 3=Vacuna Acuosa, 4=Vacuna Oral. Por defecto 1.',
                        ],
                        'for_siblings' => [
                            'type' => 'BOOLEAN',
                            'description' => 'true si se busca espacio compartido para dos hermanos.',
                        ],
                        'is_first_time' => [
                            'type' => 'BOOLEAN',
                            'description' => 'true si el paciente es nuevo o de primera vez en la clínica; false si ya es paciente subsecuente/registrado.',
                        ],
                    ],
                    'required' => ['doctor_id', 'fecha_inicio'],
                ],
            ],
            [
                'name' => 'list_patient_appointments',
                'description' => 'Lista las citas activas (agendadas o confirmadas) de un paciente o de los pacientes confirmados de este número de WhatsApp.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'contact_id' => [
                            'type' => 'INTEGER',
                            'description' => 'ID del paciente específico (opcional; si se omite lista las citas activas de todos los pacientes de este número).',
                        ],
                    ],
                ],
            ],
            [
                'name' => 'create_appointment',
                'description' => 'Registra una cita nueva en la agenda (consulta normal, vacuna o bloque compartido de 2 hermanos). Úsala SOLO después de que el paciente haya confirmado paciente, doctor, fecha y hora.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'doctor_id' => [
                            'type' => 'INTEGER',
                            'description' => 'ID del doctor.',
                        ],
                        'contact_id' => [
                            'type' => 'INTEGER',
                            'description' => 'ID del paciente (para cita individual).',
                        ],
                        'sibling_contact_ids' => [
                            'type' => 'ARRAY',
                            'items' => ['type' => 'INTEGER'],
                            'description' => 'Array con exactamente 2 contact_id cuando se agenda cita compartida de dos hermanos en un bloque.',
                        ],
                        'fecha' => [
                            'type' => 'STRING',
                            'description' => 'Fecha de la cita en formato YYYY-MM-DD.',
                        ],
                        'hora' => [
                            'type' => 'STRING',
                            'description' => 'Hora de inicio en formato HH:MM (24 horas) para consulta normal o hermanos. No requerida para vacunas.',
                        ],
                        'tipo_cita' => [
                            'type' => 'INTEGER',
                            'description' => '1=Consulta Normal, 2=Vacuna Alergoide, 3=Vacuna Acuosa, 4=Vacuna Oral.',
                        ],
                        'vaccine_description' => [
                            'type' => 'STRING',
                            'description' => 'Texto opcional con el tipo de vacuna mencionado por el paciente (inyectada o desconocida se clasifica automáticamente como 2=Alergoide).',
                        ],
                        'motivo_consulta' => [
                            'type' => 'STRING',
                            'description' => 'Motivo breve de la consulta indicado por el paciente (solo para consulta normal).',
                        ],
                        'sibling_second_notes' => [
                            'type' => 'STRING',
                            'description' => 'Notas opcionales del segundo hermano cuando se usa sibling_contact_ids.',
                        ],
                    ],
                    'required' => ['doctor_id', 'fecha', 'tipo_cita'],
                ],
            ],
            [
                'name' => 'reschedule_appointment',
                'description' => 'Reagenda una cita existente a una nueva fecha/hora (incluyendo solicitudes de retraso) de forma transaccional conservando la cita original si el nuevo horario no está disponible. Úsala SOLO tras confirmación del paciente.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'appointment_id' => [
                            'type' => 'INTEGER',
                            'description' => 'ID de la cita a reagendar.',
                        ],
                        'nueva_fecha' => [
                            'type' => 'STRING',
                            'description' => 'Nueva fecha en formato YYYY-MM-DD.',
                        ],
                        'nueva_hora' => [
                            'type' => 'STRING',
                            'description' => 'Nueva hora en formato HH:MM (24h) para consultas normales.',
                        ],
                        'nuevo_doctor_id' => [
                            'type' => 'INTEGER',
                            'description' => 'ID del doctor si también cambia de doctor (opcional).',
                        ],
                        'motivo_cambio' => [
                            'type' => 'STRING',
                            'description' => 'Motivo breve del reagendamiento o retraso (opcional).',
                        ],
                    ],
                    'required' => ['appointment_id', 'nueva_fecha'],
                ],
            ],
            [
                'name' => 'cancel_appointment',
                'description' => 'Cancela una cita activa existente SOLO después de que el paciente confirmó explícitamente que desea cancelarla.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'appointment_id' => [
                            'type' => 'INTEGER',
                            'description' => 'ID de la cita a cancelar.',
                        ],
                        'motivo_cancelacion' => [
                            'type' => 'STRING',
                            'description' => 'Motivo indicado por el paciente (opcional).',
                        ],
                    ],
                    'required' => ['appointment_id'],
                ],
            ],
            [
                'name' => 'transfer_to_human',
                'description' => 'ÚLTIMO RECURSO: notifica a la recepcionista en horario laboral para temas administrativos que el bot no puede resolver. NUNCA la uses en emergencias médicas (deriva siempre al 911/urgencias) ni en dudas clínicas.',
                'parameters' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'reason' => [
                            'type' => 'STRING',
                            'description' => 'Motivo administrativo concreto de la transferencia.',
                        ],
                        'summary' => [
                            'type' => 'STRING',
                            'description' => 'Resumen breve de lo conversado para ayudar a recepción.',
                        ],
                    ],
                    'required' => ['reason'],
                ],
            ],
        ];
    }

    /**
     * Ejecuta una herramienta solicitada por Gemini dentro del aislamiento estricto del tenant.
     *
     * @param  array<string, mixed>  $args
     * @param  array{company_id: int, phone: string, contact_id: int}  $executionContext
     * @return array<string, mixed>
     */
    public function execute(string $toolName, array $args, array $executionContext): array
    {
        $companyId = (int) $executionContext['company_id'];
        $phone = (string) $executionContext['phone'];
        $currentContactId = (int) $executionContext['contact_id'];

        try {
            return match ($toolName) {
                'get_clinic_info' => $this->catalogService->getClinicInfo($companyId),
                'list_doctors' => [
                    'doctors' => $this->catalogService->listActiveDoctors($companyId),
                ],
                'list_doctor_services' => [
                    'services' => $this->catalogService->listDoctorServices(
                        $companyId,
                        isset($args['doctor_id']) ? (int) $args['doctor_id'] : null,
                        isset($args['tipo_cita']) ? (int) $args['tipo_cita'] : null
                    ),
                    'modalidad_pago' => 'Todos los pagos se realizan directamente en el consultorio. No se procesan pagos en línea.',
                ],
                'identify_patients_by_phone' => $this->patientIdentityService->identifyByPhone($companyId, $phone),
                'register_new_patient' => $this->patientIdentityService->registerOrReactivate(
                    $companyId,
                    $phone,
                    (string) ($args['full_name'] ?? ''),
                    (bool) ($args['has_existing_record'] ?? false),
                    isset($args['tutor_name']) ? (string) $args['tutor_name'] : null
                ),
                'check_availability' => $this->handleCheckAvailability($companyId, $args),
                'list_patient_appointments' => $this->handleListAppointments($companyId, $phone, $args),
                'create_appointment' => $this->handleCreateAppointment($companyId, $phone, $args),
                'reschedule_appointment' => $this->handleRescheduleAppointment($companyId, $phone, $args),
                'cancel_appointment' => $this->handleCancelAppointment($companyId, $phone, $args),
                'transfer_to_human' => $this->handleTransferToHuman($companyId, $currentContactId, $args),
                default => [
                    'ok' => false,
                    'error' => "Herramienta desconocida: {$toolName}",
                ],
            };
        } catch (SlotUnavailableException $e) {
            return [
                'ok' => false,
                'slot_unavailable' => true,
                'reason_code' => $e->getReasonCode(),
                'error' => $e->getMessage(),
                'instruction' => 'Informa amablemente al paciente que ese horario ya no está disponible y consulta nuevas opciones con check_availability.',
            ];
        } catch (\Throwable $e) {
            Log::error('[GEMINI][TOOL] Error ejecutando herramienta', [
                'company_id' => $companyId,
                'tool' => $toolName,
                'error' => $e->getMessage(),
            ]);

            return [
                'ok' => false,
                'error' => 'Ocurrió un error interno al consultar el sistema. Intenta nuevamente en un momento.',
            ];
        }
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    private function handleCheckAvailability(int $companyId, array $args): array
    {
        $doctorId = (int) ($args['doctor_id'] ?? 0);
        $fechaInicio = trim((string) ($args['fecha_inicio'] ?? ''));
        $fechaFin = trim((string) ($args['fecha_fin'] ?? ''));
        $tipoCita = (int) ($args['tipo_cita'] ?? 1);
        $forSiblings = (bool) ($args['for_siblings'] ?? false);
        $isFirstTime = (bool) ($args['is_first_time'] ?? false);

        if ($doctorId <= 0 || $fechaInicio === '') {
            return ['ok' => false, 'error' => 'Se requiere doctor_id y fecha_inicio (YYYY-MM-DD).'];
        }

        if (! $this->catalogService->hasActiveServiceForTipoCita($companyId, $doctorId, $tipoCita)) {
            return [
                'ok' => false,
                'available' => false,
                'error' => 'El servicio o vacuna solicitado no está activo o disponible con este doctor.',
            ];
        }

        if ($fechaFin === '' || $fechaFin === $fechaInicio) {
            $single = $this->availabilityService->getAvailableSlotsForDate(
                $companyId,
                $doctorId,
                $fechaInicio,
                $tipoCita,
                $forSiblings,
                null,
                $isFirstTime
            );

            if (! $single['available']) {
                $nextStart = Carbon::parse($fechaInicio)->addDay()->toDateString();
                $nextEnd = Carbon::parse($fechaInicio)->addDays(10)->toDateString();
                $single['alternatives'] = $this->availabilityService->getAvailableSlotsInRange(
                    $companyId,
                    $doctorId,
                    $nextStart,
                    $nextEnd,
                    $tipoCita,
                    $forSiblings,
                    4,
                    null,
                    $isFirstTime
                );
            }

            return $single;
        }

        return $this->availabilityService->getAvailableSlotsInRange(
            $companyId,
            $doctorId,
            $fechaInicio,
            $fechaFin,
            $tipoCita,
            $forSiblings,
            7,
            null,
            $isFirstTime
        );
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    private function handleListAppointments(int $companyId, string $phone, array $args): array
    {
        $allowedContactIds = $this->patientIdentityService->getActiveContactIdsByPhone($companyId, $phone);
        if (empty($allowedContactIds)) {
            return ['appointments' => [], 'count' => 0];
        }

        $requestedContactId = isset($args['contact_id']) ? (int) $args['contact_id'] : null;
        if ($requestedContactId !== null) {
            if (! in_array($requestedContactId, $allowedContactIds, true)) {
                return [
                    'ok' => false,
                    'error' => 'No se tiene permiso para consultar citas de ese paciente desde este número.',
                ];
            }
            $targetIds = [$requestedContactId];
        } else {
            $targetIds = $allowedContactIds;
        }

        $appointments = $this->appointmentService->listActiveForContacts($companyId, $targetIds, true);

        $formatted = $appointments->map(function (Appointment $cita) {
            $tipo = (int) ($cita->tipocita ?? 1);

            return [
                'appointment_id' => (int) $cita->id,
                'contact_id' => (int) $cita->contact_id,
                'paciente' => (string) ($cita->contact?->name ?? ''),
                'doctor_id' => (int) $cita->doctor_id,
                'doctor' => (string) ($cita->doctor?->name ?? ''),
                'fecha' => (string) $cita->fecha,
                'hora' => $tipo > 1 ? 'Todo el día' : substr((string) $cita->hora, 0, 5),
                'horafin' => $tipo > 1 ? 'Todo el día' : substr((string) $cita->horafin, 0, 5),
                'tipo_cita' => $tipo,
                'tipo_cita_nombre' => ClinicCatalogService::TIPOS_CITA[$tipo] ?? 'Consulta',
                'estatus' => (int) $cita->status_id === 2 ? 'Confirmada' : 'Agendada',
            ];
        })->values()->all();

        return [
            'count' => count($formatted),
            'appointments' => $formatted,
        ];
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    private function handleCreateAppointment(int $companyId, string $phone, array $args): array
    {
        $doctorId = (int) ($args['doctor_id'] ?? 0);
        $fecha = trim((string) ($args['fecha'] ?? ''));
        $hora = trim((string) ($args['hora'] ?? ''));
        $tipoCita = (int) ($args['tipo_cita'] ?? 1);

        if ($tipoCita > 1 || ! empty($args['vaccine_description'])) {
            if (! in_array($tipoCita, [2, 3, 4], true)) {
                $resolved = $this->catalogService->resolveVaccineType($args['vaccine_description'] ?? null);
                $tipoCita = $resolved['tipo_cita'];
            }
        }

        if (! $this->catalogService->hasActiveServiceForTipoCita($companyId, $doctorId, $tipoCita)) {
            return [
                'ok' => false,
                'error' => 'El servicio o vacuna solicitado no está activo o disponible con este doctor.',
            ];
        }

if ($tipoCita === 1 && trim((string) ($args['motivo_consulta'] ?? '')) === '') {
            return [
                'ok' => false,
                'missing_reason' => true,
                'error' => 'Falta el motivo breve de la consulta.',
                'instruction' => 'Pregunta amablemente y de forma breve únicamente el motivo de la consulta (sin hacer más preguntas médicas) antes de registrar la cita.',
            ];
        }

        $structuredNote = $this->buildAdministrativeNote($args);

        $siblingIds = isset($args['sibling_contact_ids']) && is_array($args['sibling_contact_ids'])
            ? array_values(array_unique(array_map('intval', $args['sibling_contact_ids'])))
            : [];

        if (count($siblingIds) === 2) {
            if ($tipoCita !== 1) {
                return [
                    'ok' => false,
                    'error' => 'La cita compartida de hermanos aplica únicamente para consulta normal (tipo_cita = 1).',
                ];
            }

            foreach ($siblingIds as $sid) {
                if (! $this->patientIdentityService->belongsToPhone($companyId, $sid, $phone)) {
                    return [
                        'ok' => false,
                        'error' => 'Uno de los pacientes indicados no pertenece a este número telefónico.',
                    ];
                }
            }

            $notesMap = [
                $siblingIds[0] => $structuredNote,
                $siblingIds[1] => trim((string) ($args['sibling_second_notes'] ?? '')) ?: $structuredNote,
            ];

            [$citaA, $citaB] = $this->appointmentService->bookSiblings(
                companyId: $companyId,
                doctorId: $doctorId,
                contactIds: $siblingIds,
                fecha: $fecha,
                horaInicio: $hora,
                notesByContactId: $notesMap,
                origenRegistro: 2
            );

            $remA = $this->reminderSchedulerService->scheduleReminder($companyId, (int) $citaA->id);
            $remB = $this->reminderSchedulerService->scheduleReminder($companyId, (int) $citaB->id);

            return [
                'ok' => true,
                'siblings_booking' => true,
                'appointments' => [
                    [
                        'appointment_id' => (int) $citaA->id,
                        'contact_id' => (int) $citaA->contact_id,
                        'fecha' => (string) $citaA->fecha,
                        'hora' => substr((string) $citaA->hora, 0, 5),
                        'horafin' => substr((string) $citaA->horafin, 0, 5),
                        'reminder_scheduled' => $remA['scheduled'],
                    ],
                    [
                        'appointment_id' => (int) $citaB->id,
                        'contact_id' => (int) $citaB->contact_id,
                        'fecha' => (string) $citaB->fecha,
                        'hora' => substr((string) $citaB->hora, 0, 5),
                        'horafin' => substr((string) $citaB->horafin, 0, 5),
                        'reminder_scheduled' => $remB['scheduled'],
                    ],
                ],
                'modalidad_pago' => 'El pago se realiza directamente en el consultorio.',
            ];
        }

        $contactId = (int) ($args['contact_id'] ?? 0);
        if ($contactId <= 0 || ! $this->patientIdentityService->belongsToPhone($companyId, $contactId, $phone)) {
            return [
                'ok' => false,
                'error' => 'Debes identificar primero un paciente válido perteneciente a este número antes de agendar.',
            ];
        }

        $cita = $this->appointmentService->book([
            'company_id' => $companyId,
            'doctor_id' => $doctorId,
            'contact_id' => $contactId,
            'fecha' => $fecha,
            'hora' => $tipoCita > 1 ? '23:59' : $hora,
            'tipocita' => $tipoCita,
            'status_id' => 1,
            'note' => $structuredNote,
            'origen_registro' => 2,
        ], false);

        $reminder = $this->reminderSchedulerService->scheduleReminder($companyId, (int) $cita->id);

        return [
            'ok' => true,
            'appointment_id' => (int) $cita->id,
            'contact_id' => (int) $cita->contact_id,
            'doctor_id' => (int) $cita->doctor_id,
            'fecha' => (string) $cita->fecha,
            'hora' => $tipoCita > 1 ? 'Todo el día' : substr((string) $cita->hora, 0, 5),
            'horafin' => $tipoCita > 1 ? 'Todo el día' : substr((string) $cita->horafin, 0, 5),
            'tipo_cita' => $tipoCita,
            'tipo_cita_nombre' => ClinicCatalogService::TIPOS_CITA[$tipoCita] ?? 'Consulta',
            'reminder_scheduled' => $reminder['scheduled'],
            'reminder_scheduled_at' => $reminder['scheduled_at'],
            'modalidad_pago' => $tipoCita > 1
                ? 'La cita de aplicación de vacuna no tiene costo (ya cubierta previamente).'
                : 'El pago se realiza directamente en el consultorio.',
        ];
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    private function handleRescheduleAppointment(int $companyId, string $phone, array $args): array
    {
        $appointmentId = (int) ($args['appointment_id'] ?? 0);
        $nuevaFecha = trim((string) ($args['nueva_fecha'] ?? ''));
        $nuevaHora = isset($args['nueva_hora']) ? trim((string) $args['nueva_hora']) : null;
        $nuevoDoctorId = isset($args['nuevo_doctor_id']) ? (int) $args['nuevo_doctor_id'] : null;
        $motivoCambio = isset($args['motivo_cambio']) ? trim((string) $args['motivo_cambio']) : null;

        $existing = Appointment::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('borrado', 0)
            ->find($appointmentId);

        if (! $existing) {
            return ['ok' => false, 'error' => 'No se encontró la cita solicitada.'];
        }

        if (! $this->patientIdentityService->belongsToPhone($companyId, (int) $existing->contact_id, $phone)) {
            return ['ok' => false, 'error' => 'Esta cita no pertenece a ningún paciente registrado en este número.'];
        }

        if ((int) $existing->status_id === 3) {
            return ['ok' => false, 'error' => 'La cita ya se encuentra cancelada; se debe agendar una nueva cita.'];
        }

        $note = (string) ($existing->note ?? '');
        if ($motivoCambio !== null && $motivoCambio !== '') {
            $tag = '[REAGENDADA VÍA IA] '.$motivoCambio;
            $note = trim($note !== '' ? $note."\n".$tag : $tag);
        }

        $payload = [
            'fecha' => $nuevaFecha,
            'doctor_id' => $nuevoDoctorId ?: (int) $existing->doctor_id,
            'contact_id' => (int) $existing->contact_id,
            'tipocita' => (int) $existing->tipocita,
            'status_id' => 1,
            'note' => $note,
        ];

        if ((int) $existing->tipocita === 1) {
            $payload['hora'] = $nuevaHora ?: substr((string) $existing->hora, 0, 5);
        }

        $updated = $this->appointmentService->reschedule($companyId, $appointmentId, $payload, false);
        $reminder = $this->reminderSchedulerService->scheduleReminder($companyId, (int) $updated->id);

        return [
            'ok' => true,
            'appointment_id' => (int) $updated->id,
            'fecha' => (string) $updated->fecha,
            'hora' => (int) $updated->tipocita > 1 ? 'Todo el día' : substr((string) $updated->hora, 0, 5),
            'horafin' => (int) $updated->tipocita > 1 ? 'Todo el día' : substr((string) $updated->horafin, 0, 5),
            'reminder_scheduled' => $reminder['scheduled'],
        ];
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    private function handleCancelAppointment(int $companyId, string $phone, array $args): array
    {
        $appointmentId = (int) ($args['appointment_id'] ?? 0);
        $motivo = isset($args['motivo_cancelacion']) ? trim((string) $args['motivo_cancelacion']) : null;

        $existing = Appointment::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('borrado', 0)
            ->find($appointmentId);

        if (! $existing) {
            return ['ok' => false, 'error' => 'No se encontró la cita solicitada.'];
        }

        if (! $this->patientIdentityService->belongsToPhone($companyId, (int) $existing->contact_id, $phone)) {
            return ['ok' => false, 'error' => 'Esta cita no pertenece a ningún paciente registrado en este número.'];
        }

        $cancelled = $this->appointmentService->cancel($companyId, $appointmentId, true, $motivo);

        return [
            'ok' => true,
            'appointment_id' => (int) $cancelled->id,
            'status' => 'CANCELADA',
            'fecha' => (string) $cancelled->fecha,
            'hora' => (int) $cancelled->tipocita > 1 ? 'Todo el día' : substr((string) $cancelled->hora, 0, 5),
        ];
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    private function handleTransferToHuman(int $companyId, int $contactId, array $args): array
    {
        $reason = trim((string) ($args['reason'] ?? 'Solicitud del paciente'));
        $summary = isset($args['summary']) ? trim((string) $args['summary']) : null;

        $result = $this->handoffService->transferToHuman($companyId, $contactId, $reason, $summary);
        $transferred = (bool) ($result['transferred'] ?? false);

        return array_merge($result, [
            'ok' => $transferred,
            'handoff_triggered' => $transferred,
        ]);
    }

    /**
     * @param  array<string, mixed>  $args
     */
    private function buildAdministrativeNote(array $args): string
    {
        $lines = [];

        if (! empty($args['motivo_consulta'])) {
            $lines[] = 'Motivo: '.trim((string) $args['motivo_consulta']);
        }

        return implode("\n", $lines);
    }
}