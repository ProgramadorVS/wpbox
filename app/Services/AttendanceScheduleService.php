<?php

namespace App\Services;

use App\Models\AgentHorario;
use App\Models\Company;
use App\Models\Doctor;
use App\Models\DoctorHorario;
use App\Models\User;
use Illuminate\Support\Collection;

class AttendanceScheduleService
{
    public const DIAS_ORDEN = [
        1 => 'Lunes',
        2 => 'Martes',
        3 => 'Miércoles',
        4 => 'Jueves',
        5 => 'Viernes',
        6 => 'Sábado',
        0 => 'Domingo',
    ];

    /**
     * Verifica si un usuario pertenece a la compañía (como owner o como colaborador/doctor).
     */
    public function userBelongsToCompany(Company $company, User $user): bool
    {
        if ((int) $user->company_id === (int) $company->id) {
            return true;
        }

        return $company->user_id !== null && (int) $company->user_id === (int) $user->id;
    }

    /**
     * Obtiene todos los usuarios de la compañía habilitados para checar asistencia
     * (incluye al owner si tiene requiere_asistencia = 1, agentes y doctores vinculados).
     */
    public function getChecadorEmployees(Company $company, ?int $filterUserId = null): Collection
    {
        return User::where(function ($q) use ($company) {
            $q->where('company_id', $company->id);
            if ($company->user_id) {
                $q->orWhere('id', $company->user_id);
            }
        })
            ->where('requiere_asistencia', 1)
            ->when($filterUserId, fn ($q) => $q->where('id', $filterUserId))
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'numero_empleado',
                'checador_pin',
                'can_login',
                'requiere_aprobacion_permisos',
            ]);
    }

    /**
     * Obtiene el doctor vinculado a un usuario dentro de una compañía (sin scopes de sesión).
     */
    public function getLinkedDoctor(int $companyId, int $userId): ?Doctor
    {
        return Doctor::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('user_id', $userId)
            ->first();
    }

    /**
     * Mapa [user_id => Doctor] para un conjunto de usuarios de la compañía.
     */
    public function getLinkedDoctorsMap(int $companyId, array $userIds): Collection
    {
        if (empty($userIds)) {
            return collect();
        }

        return Doctor::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->whereIn('user_id', $userIds)
            ->get()
            ->keyBy('user_id');
    }

    /**
     * Indica si el usuario toma su horario del módulo de Doctores.
     */
    public function usesDoctorSchedule(int $companyId, int $userId): bool
    {
        $doctor = $this->getLinkedDoctor($companyId, $userId);

        return $doctor !== null && (bool) $doctor->usa_horario_doctor;
    }

    /**
     * Horarios activos de un usuario para un día específico de la semana (0=Dom..6=Sab),
     * ordenados por turno.
     */
    public function getDaySchedulesForUser(int $companyId, int $userId, int $dayOfWeek): Collection
    {
        $doctor = $this->getLinkedDoctor($companyId, $userId);

        if ($doctor && $doctor->usa_horario_doctor) {
            return DoctorHorario::where('doctor_id', $doctor->id)
                ->where('dia_semana', $dayOfWeek)
                ->where('activo', 1)
                ->orderBy('turno')
                ->orderBy('hora_inicio')
                ->get()
                ->values();
        }

        return AgentHorario::where('company_id', $companyId)
            ->where('user_id', $userId)
            ->where('dia_semana', $dayOfWeek)
            ->where('activo', 1)
            ->orderBy('turno')
            ->get()
            ->values();
    }

    /**
     * Horarios activos de un conjunto de usuarios agrupados como:
     * [user_id => [dia_semana => Collection<horario>]]
     * Cada objeto contiene: dia_semana, turno, hora_inicio, hora_fin, activo.
     */
    public function getSchedulesByUserAndDay(int $companyId, array $userIds): Collection
    {
        $userIds = array_values(array_unique(array_map('intval', $userIds)));
        if (empty($userIds)) {
            return collect();
        }

        $linkedDoctors = $this->getLinkedDoctorsMap($companyId, $userIds);

        $doctorIdByUserId = [];
        $agentUserIds = [];

        foreach ($userIds as $uid) {
            /** @var Doctor|null $doc */
            $doc = $linkedDoctors->get($uid);
            if ($doc && $doc->usa_horario_doctor) {
                $doctorIdByUserId[$uid] = (int) $doc->id;
            } else {
                $agentUserIds[] = $uid;
            }
        }

        $result = collect();

        if (! empty($doctorIdByUserId)) {
            $docHorarios = DoctorHorario::whereIn('doctor_id', array_values($doctorIdByUserId))
                ->where('activo', 1)
                ->orderBy('dia_semana')
                ->orderBy('turno')
                ->orderBy('hora_inicio')
                ->get()
                ->groupBy('doctor_id');

            foreach ($doctorIdByUserId as $uid => $docId) {
                $rows = $docHorarios->get($docId, collect());
                $result->put($uid, $rows->groupBy('dia_semana'));
            }
        }

        if (! empty($agentUserIds)) {
            $agentHorarios = AgentHorario::where('company_id', $companyId)
                ->whereIn('user_id', $agentUserIds)
                ->where('activo', 1)
                ->orderBy('dia_semana')
                ->orderBy('turno')
                ->get()
                ->groupBy('user_id');

            foreach ($agentUserIds as $uid) {
                $rows = $agentHorarios->get($uid, collect());
                $result->put($uid, $rows->groupBy('dia_semana'));
            }
        }

        return $result;
    }

    /**
     * Construye el mapa semanal listo para la UI del Kiosco.
     */
    public function buildKioscoSchedulesMap(int $companyId, array $employeeIds, int $todayDayOfWeek): array
    {
        if (empty($employeeIds)) {
            return [];
        }

        $grouped = $this->getSchedulesByUserAndDay($companyId, $employeeIds);
        $map = [];

        foreach ($employeeIds as $uid) {
            $userDays = $grouped->get((int) $uid, collect());
            $week = [];
            $todayTurnos = [];

            foreach (self::DIAS_ORDEN as $diaNum => $diaNombre) {
                $dayRows = $userDays->get($diaNum, collect());
                $turnos = $dayRows->map(fn ($h) => [
                    'turno' => (int) $h->turno,
                    'inicio' => substr((string) $h->hora_inicio, 0, 5),
                    'fin' => substr((string) $h->hora_fin, 0, 5),
                ])->values()->all();

                if ($diaNum === $todayDayOfWeek) {
                    $todayTurnos = $turnos;
                }

                $week[] = [
                    'dia' => $diaNum,
                    'nombre' => $diaNombre,
                    'is_today' => $diaNum === $todayDayOfWeek,
                    'turnos' => $turnos,
                ];
            }

            $map[(string) $uid] = [
                'today_name' => self::DIAS_ORDEN[$todayDayOfWeek] ?? '',
                'today' => $todayTurnos,
                'week' => $week,
            ];
        }

        return $map;
    }

    /**
     * Cuenta los turnos activos configurados para un usuario (ya sea desde doctor_horarios o agent_horarios).
     */
    public function countActiveShiftsForUser(int $companyId, int $userId): int
    {
        $doctor = $this->getLinkedDoctor($companyId, $userId);

        if ($doctor && $doctor->usa_horario_doctor) {
            return DoctorHorario::where('doctor_id', $doctor->id)
                ->where('activo', 1)
                ->count();
        }

        return AgentHorario::where('company_id', $companyId)
            ->where('user_id', $userId)
            ->where('activo', 1)
            ->count();
    }
}