<?php

namespace App\Livewire\Appointments;

use App\Models\DiaSinCita;
use App\Models\Doctor;
use App\Models\DoctorHorario;
use App\Services\DoctorBlockService;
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
    public bool $doctorManejaVacunas = false;
    public $motivo = '';

    public $filtro_doctor_id = '';
    public $mostrar_pasados = false;
    public $companyLabels = [];
    public array $citasConflicto = [];

    public function boot(): void
    {
        if (auth()->check() && ! auth()->user()->hasAgentMenuAccess('citas')) {
            abort(403);
        }
    }

    private function resolveCompanyId(): int
    {
        $companyId = auth()->user()?->resolveCompanyId();
        if (! $companyId) {
            abort(403, 'No se pudo determinar la compañía activa.');
        }

        return (int) $companyId;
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

        $this->syncDoctorVacunas();
    }

    private function syncDoctorVacunas(): void
    {
        if (empty($this->doctor_id)) {
            $this->doctorManejaVacunas = false;
            $this->bloquea_vacunas = true;

            return;
        }

        $doctor = Doctor::withoutGlobalScopes()
            ->where('company_id', $this->resolveCompanyId())
            ->find((int) $this->doctor_id);

        $this->doctorManejaVacunas = (bool) ($doctor?->maneja_vacunas ?? false);

        if (! $this->doctorManejaVacunas) {
            $this->bloquea_vacunas = true;
        }
    }

    private function syncSuggestedShiftHours(): void
    {
        if (! in_array($this->tipo_bloqueo, ['manana', 'tarde'], true)) {
            return;
        }

        $turnoNum = $this->tipo_bloqueo === 'manana' ? 1 : 2;
        $defaultIni = $turnoNum === 1 ? '10:00' : '17:00';
        $defaultFin = $turnoNum === 1 ? '14:00' : '20:00';

        if (! empty($this->doctor_id)) {
            $shift = DoctorHorario::where('doctor_id', (int) $this->doctor_id)
                ->where('turno', $turnoNum)
                ->where('activo', 1)
                ->orderByRaw('FIELD(dia_semana, 1, 2, 3, 4, 5, 6, 0)')
                ->first();

            if ($shift) {
                $this->hora_inicio = substr((string) $shift->hora_inicio, 0, 5);
                $this->hora_fin = substr((string) $shift->hora_fin, 0, 5);

                return;
            }
        }

        $this->hora_inicio = $defaultIni;
        $this->hora_fin = $defaultFin;
    }

    public function updatedDoctorId($value): void
    {
        $this->citasConflicto = [];
        $this->syncDoctorVacunas();
        $this->syncSuggestedShiftHours();
    }

    public function updatedTipoBloqueo($value): void
    {
        $this->citasConflicto = [];
        $this->syncSuggestedShiftHours();
    }

    public function guardarDiasSinCita()
    {
        $this->citasConflicto = [];

        $this->validate([
            'doctor_id' => 'required|exists:App\Models\Doctor,id',
            'fechas_seleccionadas' => 'required|string',
            'tipo_bloqueo' => 'required|in:todo_el_dia,manana,tarde,personalizado',
            'motivo' => 'nullable|string|max:255',
        ], [
            'doctor_id.required' => 'Selecciona un '.strtolower($this->companyLabels['singular'] ?? 'doctor').'.',
            'fechas_seleccionadas.required' => 'Selecciona al menos una fecha en el calendario.',
        ]);

        $esTodoElDia = $this->tipo_bloqueo === 'todo_el_dia';

        if (! $esTodoElDia) {
            $this->validate([
                'hora_inicio' => 'required',
                'hora_fin' => 'required|after:hora_inicio',
            ], [
                'hora_fin.after' => 'La hora fin debe ser mayor a la hora inicio.',
            ]);
        }

        $companyId = $this->resolveCompanyId();
        $doctorId = (int) $this->doctor_id;

        $doctor = Doctor::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->find($doctorId);

        if (! $doctor) {
            abort(403, 'El responsable seleccionado no pertenece a esta compañía.');
        }

        // Si el doctor no aplica vacunas, internamente siempre queda SIN VACUNAS (bloquea_vacunas = true)
        $this->doctorManejaVacunas = (bool) $doctor->maneja_vacunas;
        $bloqueaVacunasFinal = $this->doctorManejaVacunas ? (bool) $this->bloquea_vacunas : true;
        $this->bloquea_vacunas = $bloqueaVacunasFinal;

        $fechasRaw = array_filter(array_map('trim', explode(',', $this->fechas_seleccionadas)));
        $fechasValidas = [];

        foreach ($fechasRaw as $fechaStr) {
            try {
                $fechasValidas[] = Carbon::createFromFormat('Y-m-d', $fechaStr)->format('Y-m-d');
            } catch (\Exception $e) {
                continue;
            }
        }

        $fechasValidas = array_values(array_unique($fechasValidas));

        if (empty($fechasValidas)) {
            session()->flash('error', 'No se detectaron fechas válidas.');

            return;
        }

        // Validación preventiva: bloquear si existe alguna cita activa (no cancelada) en las fechas/horarios elegidos
        $blockService = app(DoctorBlockService::class);
        $conflictos = collect();
        $horaIni = $esTodoElDia ? null : substr((string) $this->hora_inicio, 0, 5);
        $horaFin = $esTodoElDia ? null : substr((string) $this->hora_fin, 0, 5);

        foreach ($fechasValidas as $fechaCarbon) {
            $encontradas = $blockService->getAffectedAppointments(
                $companyId,
                $fechaCarbon,
                $fechaCarbon,
                null,
                null,
                $bloqueaVacunasFinal,
                $doctorId,
                $horaIni,
                $horaFin
            );

            if ($encontradas->isNotEmpty()) {
                $conflictos = $conflictos->merge($encontradas);
            }
        }

        if ($conflictos->isNotEmpty()) {
            $this->citasConflicto = $conflictos->unique('id')->values()->all();
            $total = count($this->citasConflicto);
            session()->flash(
                'error',
                "No se puede registrar el día/horario sin cita porque hay {$total} ".($total === 1 ? 'cita activa asignada' : 'citas activas asignadas').'. Cancélalas o reagéndalas primero:'
            );

            return;
        }

        $registrados = 0;

        foreach ($fechasValidas as $fechaCarbon) {
            if ($esTodoElDia) {
                DiaSinCita::updateOrCreate(
                    [
                        'company_id' => $companyId,
                        'doctor_id' => $doctorId,
                        'fecha' => $fechaCarbon,
                        'todo_el_dia' => 1,
                        'attendance_exception_id' => null,
                    ],
                    [
                        'hora_inicio' => null,
                        'hora_fin' => null,
                        'bloquea_vacunas' => $bloqueaVacunasFinal ? 1 : 0,
                        'motivo' => mb_strtoupper(trim($this->motivo ?: 'DÍA SIN CONSULTA'), 'UTF-8'),
                        'created_by' => auth()->id(),
                    ]
                );
            } else {
                DiaSinCita::create([
                    'company_id' => $companyId,
                    'doctor_id' => $doctorId,
                    'fecha' => $fechaCarbon,
                    'todo_el_dia' => 0,
                    'hora_inicio' => $this->hora_inicio,
                    'hora_fin' => $this->hora_fin,
                    'bloquea_vacunas' => $bloqueaVacunasFinal ? 1 : 0,
                    'motivo' => mb_strtoupper(trim($this->motivo ?: 'HORARIO BLOQUEADO'), 'UTF-8'),
                    'created_by' => auth()->id(),
                ]);
            }

            $registrados++;
        }

        $this->fechas_seleccionadas = '';
        $this->motivo = '';
        $this->citasConflicto = [];
        $this->dispatch('limpiar-calendario');

        session()->flash('message', "Se registraron {$registrados} día(s)/bloqueo(s) sin cita correctamente.");
    }

    public function eliminar($id)
    {
        $companyId = $this->resolveCompanyId();

        $registro = DiaSinCita::where('company_id', $companyId)->find($id);
        if (! $registro) {
            session()->flash('error', 'No se encontró el bloqueo seleccionado.');

            return;
        }

        if (! empty($registro->attendance_exception_id)) {
            session()->flash('error', 'Este bloqueo proviene de Asistencias (Día Festivo o Permiso). Debe administrarse desde Permisos y Vacaciones.');

            return;
        }

        $registro->delete();
        session()->flash('message', 'Día sin cita eliminado correctamente. El horario vuelve a estar disponible.');
    }

    public function render()
    {
        $companyId = $this->resolveCompanyId();
        $doctores = Doctor::activos()->orderBy('name')->get();

        $query = DiaSinCita::with('doctor')
            ->where('company_id', $companyId);

        if (! empty($this->filtro_doctor_id)) {
            $query->where('doctor_id', $this->filtro_doctor_id);
            $doctorFiltrado = $doctores->firstWhere('id', (int) $this->filtro_doctor_id);
            $mostrarColumnaVacunas = (bool) ($doctorFiltrado?->maneja_vacunas ?? false);
        } else {
            $mostrarColumnaVacunas = $doctores->contains(fn ($doc) => (bool) $doc->maneja_vacunas);
        }

        if (! $this->mostrar_pasados) {
            $query->whereDate('fecha', '>=', now()->toDateString());
        }

        $diasBloqueados = $query->orderBy('fecha', 'asc')
            ->orderBy('hora_inicio', 'asc')
            ->paginate(config('settings.paginate', 20));

        return view('livewire.appointments.dias-sin-cita', [
            'doctores' => $doctores,
            'diasBloqueados' => $diasBloqueados,
            'mostrarColumnaVacunas' => $mostrarColumnaVacunas,
        ]);
    }
}