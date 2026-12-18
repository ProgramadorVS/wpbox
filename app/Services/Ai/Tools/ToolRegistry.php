<?php

namespace App\Services\Ai\Tools;

use App\Exceptions\SlotUnavailableException;
use App\Models\Appointment;
use App\Models\Company;
use App\Services\Ai\ClinicCatalogService;
use App\Services\Ai\HandoffService;
use App\Services\Ai\PatientIdentityService;
use App\Services\Appointments\AppointmentService;
use App\Services\Appointments\AvailabilityService;
use App\Services\Appointments\ReminderSchedulerService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Modules\Wpbox\Models\Contact;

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
                'description' => 'Obtiene información oficial de la clínica: nombre, dirección, ubicación en mapa, teléfono, horario general de la clínica/recepción/vacunas (horario_clinica_y_vacunas), modalidad de pago y políticas.',
            ],
            [
                'name' => 'list_doctors',
                'description' => 'Lista los doctores activos de la clínica con su ID, nombre, duración de consulta, días de vacunas y turnos de consulta del doctor.',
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
                'description' => 'Consulta los pacientes/familiares activos registrados formalmente bajo el número de WhatsApp actual. Úsala antes de agendar o consultar citas.',
            ],
            [
                'name' => 'register_new_patient',
                'description' => 'Registra un paciente nuevo (primera vez) o reactiva un registro inactivo asociado al número actual. Pide siempre nombre completo con apellidos del paciente (si es menor, el del niño/a) y confirmar si ya tenía expediente antes de llamarla.',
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
                'description' => 'Registra una cita nueva en la agenda (consulta normal, vacuna o bloque compartido de 2 hermanos). Úsala SOLO después de que el paciente esté dado de alta y haya confirmado paciente, doctor, fecha y hora.',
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
                            'description' => 'Motivo breve de la consulta indicado por el paciente (obligatorio para consulta normal).',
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
                'get_clinic_info' => $this->handleGetClinicInfo($companyId),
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
                'check_availability' => $this->handleCheckAvailability($companyId, $phone, $args),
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
     * Obtiene la información oficial de la clínica e inyecta el horario único desde gemini_reception_schedule.
     *
     * @return array<string, mixed>
     */
    private function handleGetClinicInfo(int $companyId): array
    {
        $info = $this->catalogService->getClinicInfo($companyId);
        $schedule = $this->getClinicSchedule($companyId);

        if ($schedule !== '') {
            $info['horario_clinica_y_vacunas'] = $schedule;
        }

        return $info;
    }

    /**
     * Lee el horario general de clínica/recepción/vacunas desde la configuración única gemini_reception_schedule.
     */
    private function getClinicSchedule(int $companyId): string
    {
        $company = Company::find($companyId);

        return $company ? trim((string) $company->getConfig('gemini_reception_schedule', '')) : '';
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    private function handleCheckAvailability(int $companyId, string $phone, array $args): array
    {
        $doctorId = (int) ($args['doctor_id'] ?? 0);
        $fechaInicio = trim((string) ($args['fecha_inicio'] ?? ''));
        $fechaFin = trim((string) ($args['fecha_fin'] ?? ''));
        $tipoCita = (int) ($args['tipo_cita'] ?? 1);
        $forSiblings = (bool) ($args['for_siblings'] ?? false);

        // Si el teléfono no tiene ningún paciente con expediente numérico, forzar is_first_time = true desde backend
        $isFirstTime = (bool) ($args['is_first_time'] ?? false)
            || $this->patientIdentityService->isPhoneFirstTimeOnly($companyId, $phone);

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

        $availabilityRule = 'SOLO las horas listadas en slots están disponibles. Cualquier otra hora (aunque el paciente insista) está OCUPADA o NO DISPONIBLE. Nunca digas que no hay cita agendada en una hora ausente de slots ni menciones políticas de primera vez.';
        $clinicSchedule = $tipoCita > 1 ? $this->getClinicSchedule($companyId) : '';
        $vaccineScheduleNote = 'Las vacunas las aplica el personal de enfermería (NO el doctor) dentro del horario general de la clínica. TIENES PROHIBIDO dar los horarios de consulta del doctor para vacunas. Usa EXCLUSIVAMENTE el campo horario_clinica_y_vacunas; si viene vacío, indica que deben confirmarlo con recepción.';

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

            $single['availability_rule'] = $availabilityRule;
            if ($tipoCita > 1) {
                $single['horario_clinica_y_vacunas'] = $clinicSchedule;
                $single['vaccine_schedule_rule'] = $vaccineScheduleNote;
            }

            return $single;
        }

        $range = $this->availabilityService->getAvailableSlotsInRange(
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
        $range['availability_rule'] = $availabilityRule;
        if ($tipoCita > 1) {
            $range['horario_clinica_y_vacunas'] = $clinicSchedule;
            $range['vaccine_schedule_rule'] = $vaccineScheduleNote;
        }

        return $range;
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    private function handleListAppointments(int $companyId, string $phone, array $args): array
    {
        $securityPolicy = 'Por seguridad y privacidad, solo el número de WhatsApp titular registrado puede consultar, reagendar o cancelar citas. NO pidas nombres para buscar citas de otros números; indica amablemente que no hay citas vinculadas a este número y que debe escribir desde el número registrado o comunicarse con recepción.';

        $allowedContactIds = $this->patientIdentityService->getActiveContactIdsByPhone($companyId, $phone);
        if (empty($allowedContactIds)) {
            return [
                'count' => 0,
                'appointments' => [],
                'security_policy' => $securityPolicy,
            ];
        }

        $requestedContactId = isset($args['contact_id']) ? (int) $args['contact_id'] : null;
        if ($requestedContactId !== null) {
            if (! in_array($requestedContactId, $allowedContactIds, true)) {
                return [
                    'ok' => false,
                    'error' => 'No se tiene permiso para consultar citas de ese paciente desde este número.',
                    'security_policy' => $securityPolicy,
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

        $result = [
            'count' => count($formatted),
            'appointments' => $formatted,
        ];

        if (empty($formatted)) {
            $result['security_policy'] = $securityPolicy;
        }

        return $result;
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

        // Candado backend: validar que los contactos a agendar estén dados de alta formalmente (no provisionales NULL)
        $targetIdsToValidate = ! empty($args['sibling_contact_ids']) && is_array($args['sibling_contact_ids'])
            ? array_values(array_unique(array_map('intval', $args['sibling_contact_ids'])))
            : [(int) ($args['contact_id'] ?? 0)];

        foreach ($targetIdsToValidate as $cid) {
            if ($cid > 0 && $this->isContactProvisional($companyId, $cid)) {
                return [
                    'ok' => false,
                    'patient_not_registered' => true,
                    'error' => 'El contacto aún es provisional y no tiene alta oficial de paciente.',
                    'instruction' => 'Antes de agendar, solicita el nombre completo con apellidos del PACIENTE (si es menor, el del niño/a y no el del tutor), confirma si es primera vez y ejecuta register_new_patient.',
                ];
            }
        }

        // Candado backend: impedir agendar el último bloque de un turno a pacientes de primera vez
        if ($tipoCita === 1 && $hora !== '') {
            $hasFirstTimePatient = false;
            foreach ($targetIdsToValidate as $cid) {
                if ($cid > 0 && $this->patientIdentityService->isContactFirstTime($companyId, $cid)) {
                    $hasFirstTimePatient = true;
                    break;
                }
            }

            if ($hasFirstTimePatient && $this->availabilityService->isLastSlotOfShift($companyId, $doctorId, $fecha, $hora)) {
                return [
                    'ok' => false,
                    'slot_unavailable' => true,
                    'error' => 'Ese horario no está disponible.',
                    'instruction' => 'Informa amablemente que ese horario no se encuentra disponible y ofrece únicamente los horarios devueltos por check_availability con is_first_time = true. NO menciones restricciones ni políticas de primera vez.',
                ];
            }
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

        // Candado backend: impedir reagendar al último bloque de un turno a pacientes de primera vez
        if ((int) $existing->tipocita === 1 && ! empty($payload['hora'])) {
            $targetDoctorId = (int) $payload['doctor_id'];
            if (
                $this->patientIdentityService->isContactFirstTime($companyId, (int) $existing->contact_id)
                && $this->availabilityService->isLastSlotOfShift($companyId, $targetDoctorId, $nuevaFecha, (string) $payload['hora'])
            ) {
                return [
                    'ok' => false,
                    'slot_unavailable' => true,
                    'error' => 'Ese horario no está disponible.',
                    'instruction' => 'Informa amablemente que ese horario no se encuentra disponible y consulta alternativas con check_availability. NO menciones políticas de primera vez.',
                ];
            }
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

        if ((int) $existing->status_id === 3) {
            return ['ok' => false, 'error' => 'Esta cita ya se encontraba cancelada.'];
        }

        if (Carbon::parse((string) $existing->fecha)->startOfDay()->lt(Carbon::today())) {
            return ['ok' => false, 'error' => 'No es posible cancelar una cita de una fecha pasada.'];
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
     * Verifica si un contacto sigue siendo provisional (expediente NULL/vacío o sufijo de webhook).
     */
    private function isContactProvisional(int $companyId, int $contactId): bool
    {
        $contact = Contact::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->find($contactId, ['id', 'name', 'expediente']);

        if (! $contact) {
            return true;
        }

        $exp = strtoupper(trim((string) ($contact->expediente ?? '')));
        if ($exp === '' || $exp === 'SIN EXPEDIENTE') {
            return true;
        }

        return (bool) preg_match('/_\d{14}$/', (string) $contact->name);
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