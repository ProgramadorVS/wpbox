<?php

namespace App\Services\Ai;

use App\Models\Company;
use App\Models\Doctor;
use App\Models\DoctorHorario;
use App\Models\DoctorServicio;

class ClinicCatalogService
{
    public const DIAS_SEMANA_ES = [
        0 => 'Domingo',
        1 => 'Lunes',
        2 => 'Martes',
        3 => 'Miércoles',
        4 => 'Jueves',
        5 => 'Viernes',
        6 => 'Sábado',
    ];

    public const TIPOS_CITA = [
        1 => 'Consulta Normal',
        2 => 'Vacuna Alergoide',
        3 => 'Vacuna Acuosa',
        4 => 'Vacuna Oral',
    ];

    /**
     * Devuelve información institucional, ubicación y políticas administrativas de la clínica.
     *
     * @return array<string, mixed>
     */
    public function getClinicInfo(int $companyId): array
    {
        $company = Company::find($companyId);
        if (! $company) {
            return ['found' => false, 'error' => 'Compañía no encontrada.'];
        }

        $mapsUrl = null;
        if (! empty($company->lat) && ! empty($company->lng)) {
            $mapsUrl = "https://www.google.com/maps?q={$company->lat},{$company->lng}";
        }

        $clinicInfoExtra = trim((string) $company->getConfig('gemini_clinic_info', ''));
        $cancellationPolicy = trim((string) $company->getConfig(
            'gemini_cancellation_policy',
            'Puedes cancelar o reagendar tu cita avisando con anticipación por este mismo medio.'
        ));
        $emergencyProtocol = trim((string) $company->getConfig(
            'gemini_emergency_protocol',
            'Si presentas una emergencia médica (dificultad para respirar, reacción alérgica severa, desmayo o dolor intenso), por favor acude de inmediato al servicio de urgencias más cercano o llama al 911.'
        ));

        return [
            'found' => true,
            'company_id' => (int) $company->id,
            'nombre' => (string) $company->name,
            'descripcion' => (string) ($company->description ?? ''),
            'direccion' => (string) ($company->address ?? ''),
            'telefono' => (string) ($company->phone ?? ''),
            'whatsapp' => (string) ($company->whatsapp_phone ?? ''),
            'email' => (string) ($company->email ?? ''),
            'ubicacion_maps' => $mapsUrl,
            'informacion_adicional' => $clinicInfoExtra,
            'modalidad_pago' => 'Todos los pagos se realizan directamente en el consultorio. No se procesan pagos en línea ni se solicitan datos bancarios o tarjetas.',
            'politica_cancelacion' => $cancellationPolicy,
            'protocolo_emergencia' => $emergencyProtocol,
            'horarios_doctores' => $this->listActiveDoctors($companyId),
        ];
    }

    /**
     * Lista doctores activos de la compañía con su duración de consulta, días de vacunas y turnos semanales.
     *
     * @return array<int, array<string, mixed>>
     */
    public function listActiveDoctors(int $companyId): array
    {
        $doctors = Doctor::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('activo', 1)
            ->orderBy('name')
            ->get();

        if ($doctors->isEmpty()) {
            return [];
        }

        $horariosByDoctor = DoctorHorario::whereIn('doctor_id', $doctors->pluck('id')->all())
            ->where('activo', 1)
            ->orderBy('dia_semana')
            ->orderBy('turno')
            ->orderBy('hora_inicio')
            ->get()
            ->groupBy('doctor_id');

        return $doctors->map(function (Doctor $doctor) use ($horariosByDoctor) {
            $horarios = ($horariosByDoctor->get($doctor->id) ?? collect())->map(function (DoctorHorario $h) {
                return [
                    'dia_numero' => (int) $h->dia_semana,
                    'dia' => self::DIAS_SEMANA_ES[(int) $h->dia_semana] ?? 'Día',
                    'turno' => (int) $h->turno,
                    'hora_inicio' => substr((string) $h->hora_inicio, 0, 5),
                    'hora_fin' => substr((string) $h->hora_fin, 0, 5),
                ];
            })->values()->all();

            $diasVacunasNombres = collect($doctor->getDiasVacunas())
                ->map(fn (int $d) => self::DIAS_SEMANA_ES[$d] ?? null)
                ->filter()
                ->values()
                ->all();

            return [
                'doctor_id' => (int) $doctor->id,
                'nombre' => (string) $doctor->name,
                'siglas' => (string) ($doctor->siglas ?? ''),
                'duracion_cita_minutos' => $doctor->getDuracionMinutos(),
                'maneja_vacunas' => (bool) $doctor->maneja_vacunas,
                'dias_vacunas' => $diasVacunasNombres,
                'horarios' => $horarios,
            ];
        })->values()->all();
    }

    /**
     * Consulta dinámicamente servicios, vacunas y precios activos (activo = 1) en doctor_servicios.
     *
     * @return array<int, array<string, mixed>>
     */
    public function listDoctorServices(int $companyId, ?int $doctorId = null, ?int $tipoCita = null): array
    {
        $activeDoctorIds = Doctor::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('activo', 1)
            ->when($doctorId !== null, fn ($q) => $q->where('id', $doctorId))
            ->pluck('name', 'id');

        if ($activeDoctorIds->isEmpty()) {
            return [];
        }

        $services = DoctorServicio::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('activo', 1)
            ->whereIn('doctor_id', $activeDoctorIds->keys()->all())
            ->when($tipoCita !== null, fn ($q) => $q->where('tipo_cita', $tipoCita))
            ->orderBy('doctor_id')
            ->orderBy('tipo_cita')
            ->orderBy('nombre_servicio')
            ->get();

        return $services->map(function (DoctorServicio $s) use ($activeDoctorIds) {
            $tipo = (int) $s->tipo_cita;

            return [
                'servicio_id' => (int) $s->id,
                'doctor_id' => (int) $s->doctor_id,
                'doctor_nombre' => (string) ($activeDoctorIds->get($s->doctor_id) ?? ''),
                'nombre_servicio' => (string) $s->nombre_servicio,
                'tipo_cita' => $tipo,
                'tipo_cita_nombre' => self::TIPOS_CITA[$tipo] ?? 'Servicio',
                'precio' => (float) $s->precio,
                'precio_formateado' => '$'.number_format((float) $s->precio, 2).' MXN',
                'modalidad_pago' => 'Pago directo en consultorio',
            ];
        })->values()->all();
    }

    /**
     * Valida que un doctor tenga activo el servicio para el tipo de cita solicitado.
     */
    public function hasActiveServiceForTipoCita(int $companyId, int $doctorId, int $tipoCita): bool
    {
        $hasAnyConfigured = DoctorServicio::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('doctor_id', $doctorId)
            ->exists();

        // Si el doctor tiene catálogo configurado, exigir que ese tipo_cita esté activo = 1
        if ($hasAnyConfigured) {
            return DoctorServicio::withoutGlobalScopes()
                ->where('company_id', $companyId)
                ->where('doctor_id', $doctorId)
                ->where('tipo_cita', $tipoCita)
                ->where('activo', 1)
                ->exists();
        }

        // Si el doctor aún no tiene filas en doctor_servicios, validar contra flags del doctor
        $doctor = Doctor::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('activo', 1)
            ->find($doctorId);

        if (! $doctor) {
            return false;
        }

        return $tipoCita === 1 ? true : (bool) $doctor->maneja_vacunas;
    }

    /**
     * Resuelve el tipo de vacuna según la regla operativa del proyecto:
     * inyectada o desconocida -> tipo 2 (Alergoide).
     *
     * @return array{tipo_cita: int, nombre: string, regla_aplicada: string}
     */
    public function resolveVaccineType(?string $description): array
    {
        $text = mb_strtolower(trim((string) $description), 'UTF-8');

        if ($text !== '' && (str_contains($text, 'oral') || str_contains($text, 'tomada') || str_contains($text, 'gota') || str_contains($text, 'sublingual'))) {
            return [
                'tipo_cita' => 4,
                'nombre' => self::TIPOS_CITA[4],
                'regla_aplicada' => 'identificada_oral',
            ];
        }

        if ($text !== '' && str_contains($text, 'acuosa')) {
            return [
                'tipo_cita' => 3,
                'nombre' => self::TIPOS_CITA[3],
                'regla_aplicada' => 'identificada_acuosa',
            ];
        }

        if ($text !== '' && str_contains($text, 'alergoide')) {
            return [
                'tipo_cita' => 2,
                'nombre' => self::TIPOS_CITA[2],
                'regla_aplicada' => 'identificada_alergoide',
            ];
        }

        // Regla de negocio: inyectada o desconocida -> tipo 2 (Alergoide)
        return [
            'tipo_cita' => 2,
            'nombre' => self::TIPOS_CITA[2],
            'regla_aplicada' => 'default_inyectada_o_desconocida',
        ];
    }
}