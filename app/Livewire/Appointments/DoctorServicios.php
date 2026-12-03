<?php

namespace App\Livewire\Appointments;

use App\Models\Doctor;
use App\Models\DoctorServicio;
use Livewire\Component;
use Livewire\WithPagination;

class DoctorServicios extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    // Campos del formulario (Modal)
    public $doctor_id = '';
    public $nombre_servicio = '';
    public $precio = '';
    public $activo = 1;

    // Filtros del listado
    public $search = '';
    public $filtro_doctor_id = '';
    public $filtro_activo = '';

    // Estado del modal
    public $showModal = false;
    public $editMode = false;
    public $servicioIdBeingEdited = null;
    public $companyLabels = [];
    public $isNegocios = false;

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
        $giro = (string) ($company?->getConfig('company_giro', '') ?: '');

        $this->isNegocios = ($giro === 'negocios') || str_contains(mb_strtoupper($singRaw, 'UTF-8'), 'RESPONSABLE');

        $this->companyLabels = [
            'singular' => mb_convert_case(mb_strtolower(trim($singRaw), 'UTF-8'), MB_CASE_TITLE, 'UTF-8'),
            'plural' => mb_convert_case(mb_strtolower(trim($plurRaw), 'UTF-8'), MB_CASE_TITLE, 'UTF-8'),
            'item' => $this->isNegocios ? 'Servicio' : 'Servicio / Vacuna',
        ];

        $doctoresActivos = Doctor::activos()->orderBy('name')->get();
        if ($doctoresActivos->count() === 1) {
            $unicoId = $doctoresActivos->first()->id;
            $this->doctor_id = $unicoId;
            $this->filtro_doctor_id = $unicoId;
        }
    }

    protected function rules(): array
    {
        return [
            'doctor_id' => 'required',
            'nombre_servicio' => 'required|string|max:150',
            'precio' => 'required|numeric|min:0',
        ];
    }

    protected function messages(): array
    {
        return [
            'doctor_id.required' => 'Selecciona un ' . mb_strtolower($this->companyLabels['singular'] ?? 'doctor', 'UTF-8') . '.',
            'nombre_servicio.required' => 'El nombre del servicio es obligatorio.',
            'nombre_servicio.max' => 'El nombre no puede exceder 150 caracteres.',
            'precio.required' => 'El precio es obligatorio.',
            'precio.numeric' => 'El precio debe ser un número válido.',
            'precio.min' => 'El precio no puede ser negativo.',
        ];
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFiltroDoctorId(): void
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

        $doctoresActivos = Doctor::activos()->orderBy('name')->get();
        $this->filtro_doctor_id = $doctoresActivos->count() === 1 ? $doctoresActivos->first()->id : '';

        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->reset(['nombre_servicio', 'precio', 'servicioIdBeingEdited', 'editMode']);
        $this->activo = 1;

        $doctoresActivos = Doctor::activos()->orderBy('name')->get();
        if ($doctoresActivos->count() === 1) {
            $this->doctor_id = $doctoresActivos->first()->id;
        } elseif (! empty($this->filtro_doctor_id)) {
            $this->doctor_id = $this->filtro_doctor_id;
        } else {
            $this->doctor_id = '';
        }

        $this->resetValidation();
        $this->showModal = true;
    }

    public function edit($id): void
    {
        $servicio = DoctorServicio::withoutGlobalScopes()->findOrFail($id);
        $this->servicioIdBeingEdited = $servicio->id;
        $this->doctor_id = $servicio->doctor_id;
        $this->nombre_servicio = $servicio->nombre_servicio;
        $this->precio = $servicio->precio;
        $this->activo = $servicio->activo ? 1 : 0;
        $this->editMode = true;
        $this->resetValidation();
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->reset(['nombre_servicio', 'precio', 'servicioIdBeingEdited', 'editMode']);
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
        $this->validate();

        DoctorServicio::create([
            'doctor_id' => $this->doctor_id,
            'nombre_servicio' => trim($this->nombre_servicio),
            'tipo_cita' => 1,
            'precio' => $this->precio,
            'activo' => $this->activo ? 1 : 0,
        ]);

        $this->closeModal();
        $this->dispatch('notify', type: 'success', message: 'Servicio agregado correctamente.');
    }

    public function update(): void
    {
        $this->validate();

        $servicio = DoctorServicio::withoutGlobalScopes()->findOrFail($this->servicioIdBeingEdited);
        $servicio->update([
            'doctor_id' => $this->doctor_id,
            'nombre_servicio' => trim($this->nombre_servicio),
            'precio' => $this->precio,
            'activo' => $this->activo ? 1 : 0,
        ]);

        $this->closeModal();
        $this->dispatch('notify', type: 'success', message: 'Servicio actualizado correctamente.');
    }

    public function toggleActivo($id): void
    {
        $servicio = DoctorServicio::withoutGlobalScopes()->findOrFail($id);
        $servicio->activo = $servicio->activo ? 0 : 1;
        $servicio->save();

        $this->dispatch('notify', type: 'success', message: 'Disponibilidad actualizada.');
    }

    public function delete($id): void
    {
        DoctorServicio::withoutGlobalScopes()->findOrFail($id)->delete();
        $this->dispatch('notify', type: 'success', message: 'Servicio eliminado.');
    }

    public function render()
    {
        $doctoresActivos = Doctor::activos()->orderBy('name')->get();

        $baseQuery = DoctorServicio::with('doctor');

        if (! empty($this->filtro_doctor_id)) {
            $baseQuery->where('doctor_id', $this->filtro_doctor_id);
        }

        $totalCount = (clone $baseQuery)->count();
        $disponiblesCount = (clone $baseQuery)->where('activo', 1)->count();
        $agotadosCount = $totalCount - $disponiblesCount;

        $query = clone $baseQuery;

        if (trim($this->search) !== '') {
            $query->where('nombre_servicio', 'like', '%' . trim($this->search) . '%');
        }

        if ($this->filtro_activo !== '' && in_array((string) $this->filtro_activo, ['0', '1'], true)) {
            $query->where('activo', (int) $this->filtro_activo);
        }

        // En el modal de edición incluir al doctor actual aunque haya sido desactivado
        $modalDoctors = $this->editMode && $this->doctor_id
            ? Doctor::where(function ($q) {
                $q->where('activo', 1)->orWhere('id', $this->doctor_id);
            })->orderBy('name')->get()
            : $doctoresActivos;

        return view('livewire.appointments.doctor-servicios', [
            'servicios' => $query->orderBy('activo', 'desc')->orderBy('id', 'desc')->paginate(config('settings.paginate', 20)),
            'doctors' => $doctoresActivos,
            'modalDoctors' => $modalDoctors,
            'showDoctorBadge' => $doctoresActivos->count() > 1 && empty($this->filtro_doctor_id),
            'totalCount' => $totalCount,
            'disponiblesCount' => $disponiblesCount,
            'agotadosCount' => $agotadosCount,
        ]);
    }
}