<?php

namespace App\Livewire\Appointments;

use App\Models\DoctorServicio;
use App\Models\Doctor;
use Livewire\Component;
use Livewire\WithPagination;

class DoctorServicios extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $doctor_id = null;
    public $nombre_servicio = '';
    public $precio = '';
    public $activo = 1;

    public $editMode = false;
    public $servicioIdBeingEdited = null;

    protected $rules = [
        'doctor_id' => 'required',
        'nombre_servicio' => 'required|string|max:150',
        'precio' => 'required|numeric|min:0',
    ];

    public function boot(): void
    {
        if (auth()->check() && ! auth()->user()->hasAgentMenuAccess('citas')) {
            abort(403);
        }
    }

    public function mount()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        $this->doctor_id = Doctor::first()->id ?? null;
    }

    public function store()
    {
        $this->validate();

        DoctorServicio::create([
            'doctor_id' => $this->doctor_id,
            'nombre_servicio' => trim($this->nombre_servicio),
            'tipo_cita' => 1,
            'precio' => $this->precio,
            'activo' => 1,
        ]);

        $this->reset(['nombre_servicio', 'precio']);
        $this->dispatch('notify', type: 'success', message: 'Servicio agregado correctamente.');
    }

    public function edit($id)
    {
        $servicio = DoctorServicio::withoutGlobalScopes()->findOrFail($id);
        $this->servicioIdBeingEdited = $id;
        $this->doctor_id = $servicio->doctor_id;
        $this->nombre_servicio = $servicio->nombre_servicio;
        $this->precio = $servicio->precio;
        $this->activo = $servicio->activo;
        $this->editMode = true;
    }

    public function update()
    {
        $this->validate();

        $servicio = DoctorServicio::withoutGlobalScopes()->findOrFail($this->servicioIdBeingEdited);
        $servicio->update([
            'doctor_id' => $this->doctor_id,
            'nombre_servicio' => trim($this->nombre_servicio),
            'precio' => $this->precio,
        ]);

        $this->cancelEdit();
        $this->dispatch('notify', type: 'success', message: 'Servicio actualizado correctamente.');
    }

    public function cancelEdit()
    {
        $this->reset(['nombre_servicio', 'precio', 'servicioIdBeingEdited', 'editMode']);
        $this->resetValidation();
        $this->doctor_id = Doctor::first()->id ?? null;
    }

    public function toggleActivo($id)
    {
        $servicio = DoctorServicio::withoutGlobalScopes()->findOrFail($id);
        $servicio->activo = $servicio->activo ? 0 : 1;
        $servicio->save();

        $this->dispatch('notify', type: 'success', message: 'Disponibilidad actualizada.');
    }

    public function delete($id)
    {
        DoctorServicio::withoutGlobalScopes()->findOrFail($id)->delete();
        $this->dispatch('notify', type: 'success', message: 'Servicio eliminado.');
    }

    public function render()
    {
        $query = DoctorServicio::with('doctor');

        // Si estamos editando, mostramos el servicio sin filtrar estrictamente por el select superior si cambió
        if ($this->doctor_id && !$this->editMode) {
            $query->where('doctor_id', $this->doctor_id);
        }

        return view('livewire.appointments.doctor-servicios', [
            'servicios' => $query->orderBy('id', 'desc')->paginate(10),
            'doctors' => Doctor::orderBy('name')->get()
        ]);
    }
}