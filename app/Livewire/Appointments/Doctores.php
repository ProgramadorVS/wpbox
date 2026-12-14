<?php

namespace App\Livewire\Appointments;

use App\Models\AgentHorario;
use App\Models\Doctor;
use App\Models\DoctorHorario;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;

class Doctores extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    // Campos del modal de Doctor
    public $name = '';
    public $siglas = '';
    public $duracion_cita = 20;
    public $maneja_vacunas = 1;
    public $activo = 1;

    // Campos de Reloj Checador (solo Owner — booleanos estrictos para Livewire 3)
    public $user_id = '';
    public bool $requiere_asistencia = false;
    public bool $usa_horario_doctor = true;
    public bool $requiere_aprobacion_permisos = false;
    public $checador_pin = '';
    public $numero_empleado = '';
    public bool $hasExistingPin = false;

    // Filtros
    public $search = '';
    public $filtro_activo = '';

    // Estado Modal Doctor
    public $showModal = false;
    public $editMode = false;
    public $doctorIdBeingEdited = null;

    // Estado Modal Horarios (citas | checador)
    public $showScheduleModal = false;
    public $scheduleMode = 'citas';
    public $scheduleDoctorId = null;
    public $scheduleDoctorName = '';
    public $scheduleHasSavedData = false;
    public $scheduleManejaVacunas = false;
    public $horariosForm = [];
    public $scheduleError = '';

    public $companyLabels = [];
    public $isMedico = true;
    public $isOwner = false;
    public $checadorEnabled = false;

    public function boot(): void
    {
        if (auth()->check() && ! auth()->user()->hasAgentMenuAccess('citas')) {
            abort(403);
        }
    }

    public function mount()
    {
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        $company = $user->company ?? null;
        $singRaw = (string) ($company?->getConfig('label_responsable_name_singular', 'Doctor') ?: 'Doctor');
        $plurRaw = (string) ($company?->getConfig('label_responsable_name_plural', 'Doctores') ?: 'Doctores');

        $this->isMedico = $company ? ($company->getGiroKey() === 'medico') : true;
        $this->isOwner = $user->hasRole('owner');
        $this->checadorEnabled = $company ? $company->hasChecadorEnabled() : false;

        $this->companyLabels = [
            'singular' => mb_convert_case(mb_strtolower(trim($singRaw), 'UTF-8'), MB_CASE_TITLE, 'UTF-8'),
            'plural' => mb_convert_case(mb_strtolower(trim($plurRaw), 'UTF-8'), MB_CASE_TITLE, 'UTF-8'),
        ];
    }

    public function getCanManageProperty(): bool
    {
        if (! auth()->check()) {
            return false;
        }

        $user = auth()->user();

        if ($user->hasRole('owner')) {
            return true;
        }

        return $user->hasRole('staff') && $user->hasAgentMenuAccess('citas');
    }

    private function ensureCanManage(): void
    {
        if (! $this->canManage) {
            abort(403, 'No tienes permisos para modificar este catálogo.');
        }
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFiltroActivo(): void
    {
        $this->resetPage();
    }

    public function updatedUserId($value): void
    {
        if (! $this->isOwner || ! $this->checadorEnabled) {
            return;
        }

        $uid = (int) $value;
        if ($uid <= 0) {
            $this->hasExistingPin = false;
            return;
        }

        $company = auth()->user()->company;
        if (! $company) {
            return;
        }

        $selectedUser = User::where('id', $uid)
            ->where(function ($q) use ($company) {
                $q->where('company_id', $company->id);
                if ($company->user_id) {
                    $q->orWhere('id', $company->user_id);
                }
            })
            ->first();

        if ($selectedUser) {
            $this->requiere_asistencia = (bool) $selectedUser->requiere_asistencia;
            $this->numero_empleado = $selectedUser->numero_empleado ?? '';
            $this->hasExistingPin = ! empty($selectedUser->checador_pin);
            $this->requiere_aprobacion_permisos = (bool) $selectedUser->requiresPermissionApproval();
        }
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'filtro_activo']);
        $this->resetPage();
    }

    protected function rules(): array
    {
        $rules = [
            'name' => 'required|string|max:255',
            'siglas' => 'nullable|string|max:10',
            'duracion_cita' => 'required|integer|in:'.implode(',', Doctor::DURACIONES_PERMITIDAS),
        ];

        if ($this->isOwner && $this->checadorEnabled) {
            $rules['user_id'] = 'nullable|integer';
            $rules['requiere_asistencia'] = 'nullable|boolean';
            $rules['usa_horario_doctor'] = 'nullable|boolean';
            $rules['requiere_aprobacion_permisos'] = 'nullable|boolean';
            $rules['numero_empleado'] = 'nullable|string|max:50';
            $rules['checador_pin'] = 'nullable|digits_between:4,6';
        }

        return $rules;
    }

    protected function messages(): array
    {
        return [
            'name.required' => 'El nombre es obligatorio.',
            'name.max' => 'El nombre no puede exceder 255 caracteres.',
            'siglas.max' => 'Las siglas no pueden exceder 10 caracteres.',
            'duracion_cita.required' => 'Selecciona la duración de la cita.',
            'duracion_cita.in' => 'La duración seleccionada no es válida.',
            'checador_pin.digits_between' => 'El PIN debe tener entre 4 y 6 dígitos numéricos.',
        ];
    }

    private function resetChecadorFields(): void
    {
        $this->user_id = '';
        $this->requiere_asistencia = false;
        $this->usa_horario_doctor = true;
        $this->requiere_aprobacion_permisos = false;
        $this->checador_pin = '';
        $this->numero_empleado = '';
        $this->hasExistingPin = false;
    }

    // ==========================
    // MODAL ALTA / EDICIÓN DOCTOR
    // ==========================

    public function openCreateModal(): void
    {
        $this->ensureCanManage();
        $this->reset(['name', 'siglas', 'doctorIdBeingEdited', 'editMode']);
        $this->duracion_cita = 20;
        $this->maneja_vacunas = $this->isMedico ? 1 : 0;
        $this->activo = 1;
        $this->resetChecadorFields();
        $this->resetValidation();
        $this->showModal = true;
    }

    public function edit($id): void
    {
        $this->ensureCanManage();

        $doctor = Doctor::with('user')->findOrFail($id);
        $this->doctorIdBeingEdited = $doctor->id;
        $this->name = $doctor->name;
        $this->siglas = $doctor->siglas ?? '';
        $this->duracion_cita = $doctor->getDuracionMinutos();
        $this->maneja_vacunas = $doctor->maneja_vacunas ? 1 : 0;
        $this->activo = $doctor->activo ? 1 : 0;

        $this->resetChecadorFields();
        if ($this->isOwner && $this->checadorEnabled) {
            $this->usa_horario_doctor = (bool) $doctor->usa_horario_doctor;
            if ($doctor->user) {
                $this->user_id = $doctor->user->can_login ? (string) $doctor->user->id : '';
                $this->requiere_asistencia = (bool) $doctor->user->requiere_asistencia;
                $this->requiere_aprobacion_permisos = (bool) $doctor->user->requiere_aprobacion_permisos;
                $this->numero_empleado = $doctor->user->numero_empleado ?? '';
                $this->hasExistingPin = ! empty($doctor->user->checador_pin);
            }
        }

        $this->editMode = true;
        $this->resetValidation();
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->reset(['name', 'siglas', 'doctorIdBeingEdited', 'editMode']);
        $this->duracion_cita = 20;
        $this->maneja_vacunas = $this->isMedico ? 1 : 0;
        $this->activo = 1;
        $this->resetChecadorFields();
        $this->resetValidation();
    }

    public function save(): void
    {
        if ($this->editMode) {
            $this->update();
        } else {
            $this->store();
        }
    }

    private function disableOrphanChecadorUser(?User $previousUser, ?int $newUserId = null): void
    {
        if (! $previousUser) {
            return;
        }

        if ($newUserId !== null && (int) $previousUser->id === $newUserId) {
            return;
        }

        // Si el usuario anterior era sombra (can_login = 0) u owner (no editable en Agentes),
        // apagamos requiere_asistencia para que no quede huérfano en el Kiosco.
        if (! $previousUser->can_login || $previousUser->hasRole('owner')) {
            $previousUser->requiere_asistencia = false;
            $previousUser->save();
        }
    }

    private function syncDoctorChecadorLink(Doctor $doctor): void
    {
        if (! $this->isOwner || ! $this->checadorEnabled) {
            return;
        }

        $company = auth()->user()->company;
        if (! $company) {
            return;
        }

        $companyId = (int) $company->id;
        $selectedUserId = (int) ($this->user_id ?: 0);
        $reqAsist = (bool) $this->requiere_asistencia;
        $usaHorarioDoc = (bool) $this->usa_horario_doctor;
        $reqAprob = (bool) $this->requiere_aprobacion_permisos;
        $pinClean = trim((string) $this->checador_pin);
        $numEmpClean = trim((string) $this->numero_empleado);

        $currentLinkedUser = $doctor->user_id ? User::find($doctor->user_id) : null;

        // Caso 1: Se seleccionó un usuario web existente (owner o staff)
        if ($selectedUserId > 0) {
            $targetUser = User::where('id', $selectedUserId)
                ->where(function ($q) use ($company) {
                    $q->where('company_id', $company->id);
                    if ($company->user_id) {
                        $q->orWhere('id', $company->user_id);
                    }
                })
                ->first();

            if (! $targetUser) {
                return;
            }

            $alreadyUsed = Doctor::withoutGlobalScopes()
                ->where('company_id', $companyId)
                ->where('user_id', $targetUser->id)
                ->where('id', '!=', $doctor->id)
                ->exists();

            if ($alreadyUsed) {
                $this->addError('user_id', 'Este usuario ya está vinculado a otro responsable.');
                return;
            }

            $this->disableOrphanChecadorUser($currentLinkedUser, (int) $targetUser->id);

            $targetUser->requiere_asistencia = $reqAsist;
            $targetUser->requiere_aprobacion_permisos = $targetUser->hasRole('owner') ? false : $reqAprob;
            $targetUser->numero_empleado = $numEmpClean !== '' ? $numEmpClean : null;
            if ($pinClean !== '') {
                $targetUser->checador_pin = Hash::make($pinClean);
            }
            $targetUser->save();

            $doctor->user_id = $targetUser->id;
            $doctor->usa_horario_doctor = $usaHorarioDoc;
            $doctor->save();

            return;
        }

        // Caso 2: Sin usuario web seleccionado, pero SÍ requiere checar -> usar o crear usuario sombra (can_login = 0)
        if ($reqAsist) {
            if ($currentLinkedUser && ! $currentLinkedUser->can_login) {
                $currentLinkedUser->name = $doctor->name;
                $currentLinkedUser->requiere_asistencia = true;
                $currentLinkedUser->requiere_aprobacion_permisos = $reqAprob;
                $currentLinkedUser->numero_empleado = $numEmpClean !== '' ? $numEmpClean : null;
                if ($pinClean !== '') {
                    $currentLinkedUser->checador_pin = Hash::make($pinClean);
                }
                $currentLinkedUser->save();

                $doctor->usa_horario_doctor = $usaHorarioDoc;
                $doctor->save();
                return;
            }

            // Si antes estaba vinculado al owner, apagarle asistencia antes de pasar a usuario sombra
            $this->disableOrphanChecadorUser($currentLinkedUser, null);

            $shadowEmail = 'doctor_'.$doctor->id.'_c'.$companyId.'@checador.local';
            $shadowUser = User::where('email', $shadowEmail)->first();

            if (! $shadowUser) {
                $shadowUser = User::create([
                    'name' => $doctor->name,
                    'email' => $shadowEmail,
                    'password' => Hash::make(Str::random(32)),
                    'company_id' => $companyId,
                    'can_login' => false,
                    'requiere_asistencia' => true,
                    'requiere_aprobacion_permisos' => $reqAprob,
                    'numero_empleado' => $numEmpClean !== '' ? $numEmpClean : null,
                    'checador_pin' => $pinClean !== '' ? Hash::make($pinClean) : null,
                ]);
            } else {
                $shadowUser->name = $doctor->name;
                $shadowUser->can_login = false;
                $shadowUser->requiere_asistencia = true;
                $shadowUser->requiere_aprobacion_permisos = $reqAprob;
                $shadowUser->numero_empleado = $numEmpClean !== '' ? $numEmpClean : null;
                if ($pinClean !== '') {
                    $shadowUser->checador_pin = Hash::make($pinClean);
                }
                $shadowUser->save();
            }

            $doctor->user_id = $shadowUser->id;
            $doctor->usa_horario_doctor = $usaHorarioDoc;
            $doctor->save();

            return;
        }

        // Caso 3: Sin usuario web y NO requiere checar
        if ($currentLinkedUser) {
            $this->disableOrphanChecadorUser($currentLinkedUser, null);
            if ($currentLinkedUser->can_login) {
                $doctor->user_id = null;
            }
        }
        $doctor->usa_horario_doctor = $usaHorarioDoc;
        $doctor->save();
    }

    public function store(): void
    {
        $this->ensureCanManage();
        $this->validate();

        $siglasClean = trim((string) $this->siglas);

        $doctor = Doctor::create([
            'name' => mb_strtoupper(trim($this->name), 'UTF-8'),
            'siglas' => $siglasClean !== '' ? mb_strtoupper($siglasClean, 'UTF-8') : null,
            'duracion_cita' => (int) $this->duracion_cita,
            'maneja_vacunas' => $this->isMedico ? ($this->maneja_vacunas ? 1 : 0) : 0,
            'activo' => $this->activo ? 1 : 0,
        ]);

        $this->syncDoctorChecadorLink($doctor);

        if ($this->getErrorBag()->isNotEmpty()) {
            return;
        }

        $this->closeModal();
        $this->dispatch('notify', type: 'success', message: 'Registro agregado correctamente.');
    }

    public function update(): void
    {
        $this->ensureCanManage();
        $this->validate();

        $doctor = Doctor::findOrFail($this->doctorIdBeingEdited);
        $siglasClean = trim((string) $this->siglas);

        $doctor->update([
            'name' => mb_strtoupper(trim($this->name), 'UTF-8'),
            'siglas' => $siglasClean !== '' ? mb_strtoupper($siglasClean, 'UTF-8') : null,
            'duracion_cita' => (int) $this->duracion_cita,
            'maneja_vacunas' => $this->isMedico ? ($this->maneja_vacunas ? 1 : 0) : 0,
            'activo' => $this->activo ? 1 : 0,
        ]);

        $this->syncDoctorChecadorLink($doctor);

        if ($this->getErrorBag()->isNotEmpty()) {
            return;
        }

        $this->closeModal();
        $this->dispatch('notify', type: 'success', message: 'Registro actualizado correctamente.');
    }

    public function toggleActivo($id): void
    {
        $this->ensureCanManage();

        $doctor = Doctor::findOrFail($id);
        $doctor->activo = $doctor->activo ? 0 : 1;
        $doctor->save();

        $msg = $doctor->activo ? 'Activado correctamente.' : 'Desactivado correctamente.';
        $this->dispatch('notify', type: 'success', message: $msg);
    }

    public function delete($id): void
    {
        $this->ensureCanManage();

        $doctor = Doctor::findOrFail($id);

        $tieneCitas = DB::table('citas')->where('doctor_id', $doctor->id)->exists();
        $tieneServicios = DB::table('doctor_servicios')->where('doctor_id', $doctor->id)->exists();
        $tieneBloqueos = DB::table('dias_sin_citas')->where('doctor_id', $doctor->id)->exists();
        $tieneAsistencias = $doctor->user_id
            ? (
                DB::table('attendance_logs')->where('user_id', $doctor->user_id)->exists() ||
                DB::table('attendance_exceptions')->where('user_id', $doctor->user_id)->exists()
            )
            : false;

        if ($tieneCitas || $tieneServicios || $tieneBloqueos || $tieneAsistencias) {
            $this->dispatch(
                'notify',
                type: 'error',
                message: 'No se puede eliminar porque tiene historial (citas, servicios, bloqueos o asistencias). Cámbialo a INACTIVO.'
            );
            return;
        }

        DoctorHorario::where('doctor_id', $doctor->id)->delete();
        $doctor->delete();
        $this->dispatch('notify', type: 'success', message: 'Registro eliminado correctamente.');
    }

    // ==========================
    // MODAL HORARIOS DE ATENCIÓN (CITAS)
    // ==========================

    public function openScheduleModal($id): void
    {
        $this->ensureCanManage();

        $doctor = Doctor::with('horarios')->findOrFail($id);
        $this->scheduleMode = 'citas';
        $this->scheduleDoctorId = $doctor->id;
        $this->scheduleDoctorName = $doctor->name;
        $this->scheduleManejaVacunas = $this->isMedico && (bool) $doctor->maneja_vacunas;
        $this->scheduleError = '';

        $existentes = $doctor->horarios->groupBy('dia_semana');
        $this->scheduleHasSavedData = $doctor->horarios->isNotEmpty() || is_array($doctor->dias_vacunas);
        $diasVacunasActuales = $this->scheduleManejaVacunas ? $doctor->getDiasVacunas() : [];

        $form = [];
        foreach (DoctorHorario::DIAS_SEMANA as $diaNum => $diaNombre) {
            $turnos = $existentes->get($diaNum, collect())->values();

            if ($this->scheduleHasSavedData) {
                $t1 = $turnos->firstWhere('turno', 1) ?? $turnos->get(0);
                $t2 = $turnos->firstWhere('turno', 2) ?? $turnos->get(1);

                $form[$diaNum] = [
                    'nombre' => $diaNombre,
                    'activo' => $t1 ? (bool) $t1->activo : false,
                    't1_inicio' => $t1 ? substr((string) $t1->hora_inicio, 0, 5) : '10:00',
                    't1_fin' => $t1 ? substr((string) $t1->hora_fin, 0, 5) : '14:00',
                    'tiene_t2' => $t2 !== null,
                    't2_inicio' => $t2 ? substr((string) $t2->hora_inicio, 0, 5) : '17:00',
                    't2_fin' => $t2 ? substr((string) $t2->hora_fin, 0, 5) : '20:00',
                    'vacunas' => $this->scheduleManejaVacunas && in_array($diaNum, $diasVacunasActuales, true),
                ];
            } else {
                $esSemana = in_array($diaNum, [1, 2, 3, 4, 5], true);
                $esSabado = $diaNum === 6;

                $form[$diaNum] = [
                    'nombre' => $diaNombre,
                    'activo' => $esSemana || $esSabado,
                    't1_inicio' => $esSabado ? '10:00' : '11:00',
                    't1_fin' => '14:00',
                    'tiene_t2' => $esSemana,
                    't2_inicio' => '17:00',
                    't2_fin' => '20:00',
                    'vacunas' => $this->scheduleManejaVacunas && ($esSemana || $esSabado),
                ];
            }
        }

        $this->horariosForm = $form;
        $this->showScheduleModal = true;
    }

    // ==========================
    // MODAL HORARIO INDEPENDIENTE DE RELOJ CHECADOR (SOLO OWNER)
    // ==========================

    public function openChecadorScheduleModal($id): void
    {
        if (! $this->isOwner || ! $this->checadorEnabled) {
            abort(403, 'Solo el administrador puede editar el horario laboral del Reloj Checador.');
        }

        $doctor = Doctor::with('user')->findOrFail($id);
        if (! $doctor->user_id) {
            $this->dispatch('notify', type: 'error', message: 'Primero activa "Requiere checar asistencia" y guarda el registro.');
            return;
        }

        $company = auth()->user()->company;
        $companyId = (int) ($company?->id ?? $doctor->company_id);

        $this->scheduleMode = 'checador';
        $this->scheduleDoctorId = $doctor->id;
        $this->scheduleDoctorName = $doctor->name;
        $this->scheduleManejaVacunas = false;
        $this->scheduleError = '';

        $existentes = AgentHorario::where('company_id', $companyId)
            ->where('user_id', $doctor->user_id)
            ->where('activo', 1)
            ->orderBy('dia_semana')
            ->orderBy('turno')
            ->get()
            ->groupBy('dia_semana');

        $this->scheduleHasSavedData = $existentes->isNotEmpty();

        $form = [];
        foreach (DoctorHorario::DIAS_SEMANA as $diaNum => $diaNombre) {
            $turnos = $existentes->get($diaNum, collect())->values();

            if ($this->scheduleHasSavedData) {
                $t1 = $turnos->firstWhere('turno', 1) ?? $turnos->get(0);
                $t2 = $turnos->firstWhere('turno', 2) ?? $turnos->get(1);

                $form[$diaNum] = [
                    'nombre' => $diaNombre,
                    'activo' => (bool) $t1,
                    't1_inicio' => $t1 ? substr((string) $t1->hora_inicio, 0, 5) : '09:00',
                    't1_fin' => $t1 ? substr((string) $t1->hora_fin, 0, 5) : '14:00',
                    'tiene_t2' => $t2 !== null,
                    't2_inicio' => $t2 ? substr((string) $t2->hora_inicio, 0, 5) : '16:00',
                    't2_fin' => $t2 ? substr((string) $t2->hora_fin, 0, 5) : '19:00',
                    'vacunas' => false,
                ];
            } else {
                $esSemana = in_array($diaNum, [1, 2, 3, 4, 5], true);
                $form[$diaNum] = [
                    'nombre' => $diaNombre,
                    'activo' => $esSemana,
                    't1_inicio' => '09:00',
                    't1_fin' => '14:00',
                    'tiene_t2' => $esSemana,
                    't2_inicio' => '16:00',
                    't2_fin' => '19:00',
                    'vacunas' => false,
                ];
            }
        }

        $this->horariosForm = $form;
        $this->showScheduleModal = true;
    }

    public function copyMondayToWeekdays(): void
    {
        if (! isset($this->horariosForm[1])) {
            return;
        }

        $lunes = $this->horariosForm[1];
        foreach ([2, 3, 4, 5] as $dia) {
            $this->horariosForm[$dia]['activo'] = $lunes['activo'];
            $this->horariosForm[$dia]['t1_inicio'] = $lunes['t1_inicio'];
            $this->horariosForm[$dia]['t1_fin'] = $lunes['t1_fin'];
            $this->horariosForm[$dia]['tiene_t2'] = $lunes['tiene_t2'];
            $this->horariosForm[$dia]['t2_inicio'] = $lunes['t2_inicio'];
            $this->horariosForm[$dia]['t2_fin'] = $lunes['t2_fin'];
            $this->horariosForm[$dia]['vacunas'] = $lunes['vacunas'] ?? false;
        }
    }

    public function closeScheduleModal(): void
    {
        $this->showScheduleModal = false;
        $this->scheduleMode = 'citas';
        $this->reset([
            'scheduleDoctorId',
            'scheduleDoctorName',
            'horariosForm',
            'scheduleError',
            'scheduleHasSavedData',
            'scheduleManejaVacunas',
        ]);
    }

    public function saveSchedule(): void
    {
        $this->ensureCanManage();
        $this->scheduleError = '';

        if ($this->scheduleMode === 'checador') {
            if (! $this->isOwner || ! $this->checadorEnabled) {
                abort(403);
            }
            $this->saveChecadorSchedule();
            return;
        }

        $doctor = Doctor::findOrFail($this->scheduleDoctorId);
        $rowsToInsert = [];
        $diasVacunas = [];
        $now = now();

        foreach (DoctorHorario::DIAS_SEMANA as $diaNum => $diaNombre) {
            $row = $this->horariosForm[$diaNum] ?? null;
            if (! $row) {
                continue;
            }

            if ($this->scheduleManejaVacunas && ! empty($row['vacunas'])) {
                $diasVacunas[] = (int) $diaNum;
            }

            if (empty($row['activo'])) {
                continue;
            }

            $t1Ini = substr(trim((string) ($row['t1_inicio'] ?? '')), 0, 5);
            $t1Fin = substr(trim((string) ($row['t1_fin'] ?? '')), 0, 5);

            if ($t1Ini === '' || $t1Fin === '' || $t1Ini >= $t1Fin) {
                $this->scheduleError = "En {$diaNombre}, la hora fin del Turno 1 debe ser mayor a la hora inicio.";
                return;
            }

            $rowsToInsert[] = [
                'doctor_id' => $doctor->id,
                'dia_semana' => $diaNum,
                'turno' => 1,
                'hora_inicio' => $t1Ini.':00',
                'hora_fin' => $t1Fin.':00',
                'activo' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            if (! empty($row['tiene_t2'])) {
                $t2Ini = substr(trim((string) ($row['t2_inicio'] ?? '')), 0, 5);
                $t2Fin = substr(trim((string) ($row['t2_fin'] ?? '')), 0, 5);

                if ($t2Ini === '' || $t2Fin === '' || $t2Ini >= $t2Fin) {
                    $this->scheduleError = "En {$diaNombre}, la hora fin del Turno 2 debe ser mayor a la hora inicio.";
                    return;
                }

                if ($t2Ini < $t1Fin) {
                    $this->scheduleError = "En {$diaNombre}, el Turno 2 no puede comenzar antes de que termine el Turno 1 ({$t1Fin}).";
                    return;
                }

                $rowsToInsert[] = [
                    'doctor_id' => $doctor->id,
                    'dia_semana' => $diaNum,
                    'turno' => 2,
                    'hora_inicio' => $t2Ini.':00',
                    'hora_fin' => $t2Fin.':00',
                    'activo' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        DB::transaction(function () use ($doctor, $rowsToInsert, $diasVacunas) {
            DoctorHorario::where('doctor_id', $doctor->id)->delete();
            if (! empty($rowsToInsert)) {
                DoctorHorario::insert($rowsToInsert);
            }
            if ($this->scheduleManejaVacunas) {
                $doctor->dias_vacunas = $diasVacunas;
                $doctor->save();
            }
        });

        $this->closeScheduleModal();
        $this->dispatch('notify', type: 'success', message: 'Horarios de atención guardados correctamente.');
    }

    private function saveChecadorSchedule(): void
    {
        $doctor = Doctor::findOrFail($this->scheduleDoctorId);
        if (! $doctor->user_id) {
            $this->scheduleError = 'Este registro no tiene un usuario vinculado para el Reloj Checador.';
            return;
        }

        $company = auth()->user()->company;
        $companyId = (int) ($company?->id ?? $doctor->company_id);
        $rowsToInsert = [];
        $now = now();

        foreach (DoctorHorario::DIAS_SEMANA as $diaNum => $diaNombre) {
            $row = $this->horariosForm[$diaNum] ?? null;
            if (! $row || empty($row['activo'])) {
                continue;
            }

            $t1Ini = substr(trim((string) ($row['t1_inicio'] ?? '')), 0, 5);
            $t1Fin = substr(trim((string) ($row['t1_fin'] ?? '')), 0, 5);

            if ($t1Ini === '' || $t1Fin === '' || $t1Ini >= $t1Fin) {
                $this->scheduleError = "En {$diaNombre}, la hora fin del Turno 1 debe ser mayor a la hora inicio.";
                return;
            }

            $rowsToInsert[] = [
                'company_id' => $companyId,
                'user_id' => (int) $doctor->user_id,
                'dia_semana' => $diaNum,
                'turno' => 1,
                'hora_inicio' => $t1Ini.':00',
                'hora_fin' => $t1Fin.':00',
                'activo' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            if (! empty($row['tiene_t2'])) {
                $t2Ini = substr(trim((string) ($row['t2_inicio'] ?? '')), 0, 5);
                $t2Fin = substr(trim((string) ($row['t2_fin'] ?? '')), 0, 5);

                if ($t2Ini === '' || $t2Fin === '' || $t2Ini >= $t2Fin) {
                    $this->scheduleError = "En {$diaNombre}, la hora fin del Turno 2 debe ser mayor a la hora inicio.";
                    return;
                }

                if ($t2Ini < $t1Fin) {
                    $this->scheduleError = "En {$diaNombre}, el Turno 2 no puede comenzar antes de que termine el Turno 1 ({$t1Fin}).";
                    return;
                }

                $rowsToInsert[] = [
                    'company_id' => $companyId,
                    'user_id' => (int) $doctor->user_id,
                    'dia_semana' => $diaNum,
                    'turno' => 2,
                    'hora_inicio' => $t2Ini.':00',
                    'hora_fin' => $t2Fin.':00',
                    'activo' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        DB::transaction(function () use ($companyId, $doctor, $rowsToInsert) {
            AgentHorario::where('company_id', $companyId)
                ->where('user_id', (int) $doctor->user_id)
                ->delete();

            if (! empty($rowsToInsert)) {
                AgentHorario::insert($rowsToInsert);
            }
        });

        $this->closeScheduleModal();
        $this->dispatch('notify', type: 'success', message: 'Horario laboral de Reloj Checador guardado correctamente.');
    }

    public function render()
    {
        $query = Doctor::query()
            ->with('user:id,name,email,requiere_asistencia,can_login,checador_pin')
            ->withCount([
                'horarios as horarios_activos_count' => fn ($q) => $q->where('activo', 1),
            ]);

        if (trim($this->search) !== '') {
            $term = '%'.trim($this->search).'%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                    ->orWhere('siglas', 'like', $term);
            });
        }

        if ($this->filtro_activo !== '' && in_array((string) $this->filtro_activo, ['0', '1'], true)) {
            $query->where('activo', (int) $this->filtro_activo);
        }

        $totalCount = Doctor::count();
        $activosCount = Doctor::where('activo', 1)->count();
        $inactivosCount = $totalCount - $activosCount;

        $linkableUsers = collect();
        if ($this->isOwner && $this->checadorEnabled) {
            $company = auth()->user()->company;
            if ($company) {
                $takenUserIds = Doctor::withoutGlobalScopes()
                    ->where('company_id', $company->id)
                    ->whereNotNull('user_id')
                    ->when($this->doctorIdBeingEdited, fn ($q) => $q->where('id', '!=', $this->doctorIdBeingEdited))
                    ->pluck('user_id')
                    ->all();

                $linkableUsers = User::where(function ($q) use ($company) {
                    $q->where('company_id', $company->id);
                    if ($company->user_id) {
                        $q->orWhere('id', $company->user_id);
                    }
                })
                    ->where('can_login', 1)
                    ->when(! empty($takenUserIds), fn ($q) => $q->whereNotIn('id', $takenUserIds))
                    ->orderBy('name')
                    ->get(['id', 'name', 'email']);
            }
        }

        return view('livewire.appointments.doctores', [
            'doctores' => $query->orderBy('activo', 'desc')->orderBy('name', 'asc')->paginate(config('settings.paginate', 20)),
            'canManage' => $this->canManage,
            'totalCount' => $totalCount,
            'activosCount' => $activosCount,
            'inactivosCount' => $inactivosCount,
            'duracionesPermitidas' => Doctor::DURACIONES_PERMITIDAS,
            'diasOrden' => array_keys(DoctorHorario::DIAS_SEMANA),
            'linkableUsers' => $linkableUsers,
        ]);
    }
}