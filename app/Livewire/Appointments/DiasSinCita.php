<?php

namespace App\Livewire\Appointments;

use App\Models\DiaSinCita;
use App\Models\Doctor;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class DiasSinCita extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $doctor_id;
    public $fechas_seleccionadas = '';
    public $tipo_bloqueo = 'todo_el_dia';
    public $hora_inicio = '11:00';
    public $hora_fin = '14:00';
    public $bloquea_vacunas = true;
    public $motivo = '';

    public $filtro_doctor_id = '';
    public $mostrar_pasados = false;
    public $companyLabels = [];

    public function boot(): void
    {
        if (auth()->check() && ! auth()->user()->hasAgentMenuAccess('citas')) {
            abort(403);
        }
    }

    public function mount()
    {
        $company = auth()->user()->company ?? null;
        $singRaw = (string) ($company?->getConfig('label_responsable_name_singular', 'Doctor') ?: 'Doctor');
        $plurRaw = (string) ($company?->getConfig('label_responsable_name_plural', 'Doctores') ?: 'Doctores');

        $this->companyLabels = [
            'singular' => mb_convert_case(mb_strtolower(trim($singRaw), 'UTF-8'), MB_CASE_TITLE, 'UTF-8'),
            'plural' => mb_convert_case(mb_strtolower(trim($plurRaw), 'UTF-8'), MB_CASE_TITLE, 'UTF-8'),
        ];

        $doctoresActivos = Doctor::activos()->orderBy('name')->get();
        if ($doctoresActivos->count() === 1) {
            $this->doctor_id = $doctoresActivos->first()->id;
            $this->filtro_doctor_id = $doctoresActivos->first()->id;
        }
    }

    public function updatedTipoBloqueo($value)
    {
        if ($value === 'manana') {
            $this->hora_inicio = '10:00';
            $this->hora_fin = '14:00';
        } elseif ($value === 'tarde') {
            $this->hora_inicio = '17:00';
            $this->hora_fin = '20:00';
        }
    }

    public function guardarDiasSinCita()
    {
        $this->validate([
            'doctor_id' => 'required|exists:App\Models\Doctor,id',
            'fechas_seleccionadas' => 'required|string',
            'tipo_bloqueo' => 'required|in:todo_el_dia,manana,tarde,personalizado',
            'motivo' => 'nullable|string|max:255',
        ], [
            'doctor_id.required' => 'Selecciona un ' . strtolower($this->companyLabels['singular'] ?? 'doctor') . '.',
            'fechas_seleccionadas.required' => 'Selecciona al menos una fecha en el calendario.',
        ]);

        $esTodoElDia = $this->tipo_bloqueo === 'todo_el_dia';

        if (!$esTodoElDia) {
            $this->validate([
                'hora_inicio' => 'required',
                'hora_fin' => 'required|after:hora_inicio',
            ], [
                'hora_fin.after' => 'La hora fin debe ser mayor a la hora inicio.',
            ]);
        }

        $companyId = session('company_id') ?? (auth()->user()->company_id ?? 6);
        $fechasArray = array_filter(array_map('trim', explode(',', $this->fechas_seleccionadas)));

        if (empty($fechasArray)) {
            session()->flash('error', 'No se detectaron fechas válidas.');
            return;
        }

        $registrados = 0;
        foreach ($fechasArray as $fechaStr) {
            try {
                $fechaCarbon = Carbon::createFromFormat('Y-m-d', $fechaStr)->format('Y-m-d');
            } catch (\Exception $e) {
                continue;
            }

            if ($esTodoElDia) {
                DiaSinCita::updateOrCreate(
                    [
                        'company_id' => $companyId,
                        'doctor_id' => $this->doctor_id,
                        'fecha' => $fechaCarbon,
                        'todo_el_dia' => 1,
                    ],
                    [
                        'hora_inicio' => null,
                        'hora_fin' => null,
                        'bloquea_vacunas' => $this->bloquea_vacunas ? 1 : 0,
                        'motivo' => mb_strtoupper(trim($this->motivo ?: 'DÍA SIN CONSULTA'), 'UTF-8'),
                        'created_by' => auth()->id(),
                    ]
                );
            } else {
                DiaSinCita::create([
                    'company_id' => $companyId,
                    'doctor_id' => $this->doctor_id,
                    'fecha' => $fechaCarbon,
                    'todo_el_dia' => 0,
                    'hora_inicio' => $this->hora_inicio,
                    'hora_fin' => $this->hora_fin,
                    'bloquea_vacunas' => $this->bloquea_vacunas ? 1 : 0,
                    'motivo' => mb_strtoupper(trim($this->motivo ?: 'HORARIO BLOQUEADO'), 'UTF-8'),
                    'created_by' => auth()->id(),
                ]);
            }

            $registrados++;
        }

        $this->fechas_seleccionadas = '';
        $this->motivo = '';
        $this->dispatch('limpiar-calendario');

        session()->flash('message', "Se registraron {$registrados} día(s)/bloqueo(s) sin cita correctamente.");
    }

    public function eliminar($id)
    {
        $registro = DiaSinCita::find($id);
        if ($registro) {
            $registro->delete();
            session()->flash('message', 'Día sin cita eliminado correctamente. El horario vuelve a estar disponible.');
        }
    }

    public function render()
    {
        $companyId = session('company_id') ?? (auth()->user()->company_id ?? 6);
        $doctores = Doctor::activos()->orderBy('name')->get();

        $query = DiaSinCita::with('doctor')
            ->where('company_id', $companyId);

        if (!empty($this->filtro_doctor_id)) {
            $query->where('doctor_id', $this->filtro_doctor_id);
        }

        if (!$this->mostrar_pasados) {
            $query->whereDate('fecha', '>=', now()->toDateString());
        }

        $diasBloqueados = $query->orderBy('fecha', 'asc')
            ->orderBy('hora_inicio', 'asc')
            ->paginate(config('settings.paginate', 20));

        return view('livewire.appointments.dias-sin-cita', [
            'doctores' => $doctores,
            'diasBloqueados' => $diasBloqueados,
        ]);
    }
}