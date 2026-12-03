<?php

namespace App\Livewire\Appointments;

use App\Models\Doctor;
use App\Models\DoctorHorario;
use Illuminate\Support\Facades\DB;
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

    // Filtros
    public $search = '';
    public $filtro_activo = '';

    // Estado Modal Doctor
    public $showModal = false;
    public $editMode = false;
    public $doctorIdBeingEdited = null;

    // Estado Modal Horarios
    public $showScheduleModal = false;
    public $scheduleDoctorId = null;
    public $scheduleDoctorName = '';
    public $scheduleHasSavedData = false;
    public $scheduleManejaVacunas = false;
    public $horariosForm = [];
    public $scheduleError = '';

    public $companyLabels = [];
    public $isMedico = true;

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

        $company = auth()->user()->company ?? null;
        $singRaw = (string) ($company?->getConfig('label_responsable_name_singular', 'Doctor') ?: 'Doctor');
        $plurRaw = (string) ($company?->getConfig('label_responsable_name_plural', 'Doctores') ?: 'Doctores');

        $this->isMedico = $company ? ($company->getGiroKey() === 'medico') : true;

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

    public function clearFilters(): void
    {
        $this->reset(['search', 'filtro_activo']);
        $this->resetPage();
    }

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'siglas' => 'nullable|string|max:10',
            'duracion_cita' => 'required|integer|in:' . implode(',', Doctor::DURACIONES_PERMITIDAS),
        ];
    }

    protected function messages(): array
    {
        return [
            'name.required' => 'El nombre es obligatorio.',
            'name.max' => 'El nombre no puede exceder 255 caracteres.',
            'siglas.max' => 'Las siglas no pueden exceder 10 caracteres.',
            'duracion_cita.required' => 'Selecciona la duración de la cita.',
            'duracion_cita.in' => 'La duración seleccionada no es válida.',
        ];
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
        $this->resetValidation();
        $this->showModal = true;
    }

    public function edit($id): void
    {
        $this->ensureCanManage();

        $doctor = Doctor::findOrFail($id);
        $this->doctorIdBeingEdited = $doctor->id;
        $this->name = $doctor->name;
        $this->siglas = $doctor->siglas ?? '';
        $this->duracion_cita = $doctor->getDuracionMinutos();
        $this->maneja_vacunas = $doctor->maneja_vacunas ? 1 : 0;
        $this->activo = $doctor->activo ? 1 : 0;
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

    public function store(): void
    {
        $this->ensureCanManage();
        $this->validate();

        $siglasClean = trim((string) $this->siglas);

        Doctor::create([
            'name' => mb_strtoupper(trim($this->name), 'UTF-8'),
            'siglas' => $siglasClean !== '' ? mb_strtoupper($siglasClean, 'UTF-8') : null,
            'duracion_cita' => (int) $this->duracion_cita,
            'maneja_vacunas' => $this->isMedico ? ($this->maneja_vacunas ? 1 : 0) : 0,
            'activo' => $this->activo ? 1 : 0,
        ]);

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

        if ($tieneCitas || $tieneServicios || $tieneBloqueos) {
            $this->dispatch(
                'notify',
                type: 'error',
                message: 'No se puede eliminar porque tiene historial (citas, servicios o bloqueos). Cámbialo a INACTIVO.'
            );
            return;
        }

        DoctorHorario::where('doctor_id', $doctor->id)->delete();
        $doctor->delete();
        $this->dispatch('notify', type: 'success', message: 'Registro eliminado correctamente.');
    }

    // ==========================
    // MODAL HORARIOS DE ATENCIÓN
    // ==========================

    public function openScheduleModal($id): void
    {
        $this->ensureCanManage();

        $doctor = Doctor::with('horarios')->findOrFail($id);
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
                $t1 = $turnos->get(0);
                $t2 = $turnos->get(1);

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
                'hora_inicio' => $t1Ini . ':00',
                'hora_fin' => $t1Fin . ':00',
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
                    'hora_inicio' => $t2Ini . ':00',
                    'hora_fin' => $t2Fin . ':00',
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

    public function render()
    {
        $query = Doctor::query()->withCount([
            'horarios as horarios_activos_count' => fn ($q) => $q->where('activo', 1),
        ]);

        if (trim($this->search) !== '') {
            $term = '%' . trim($this->search) . '%';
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

        return view('livewire.appointments.doctores', [
            'doctores' => $query->orderBy('activo', 'desc')->orderBy('name', 'asc')->paginate(config('settings.paginate', 20)),
            'canManage' => $this->canManage,
            'totalCount' => $totalCount,
            'activosCount' => $activosCount,
            'inactivosCount' => $inactivosCount,
            'duracionesPermitidas' => Doctor::DURACIONES_PERMITIDAS,
            'diasOrden' => array_keys(DoctorHorario::DIAS_SEMANA),
        ]);
    }
}