<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Appointment;
use App\Models\DiaSinCita;
use Illuminate\Support\Facades\Log;

class Calendar extends Component 
{
    public $companyLabels = [];

    public function boot(): void
    {
        if (auth()->check() && ! auth()->user()->hasAgentMenuAccess('citas')) {
            abort(403);
        }
    }

    public function mount()
    {
        // Si no hay sesión activa, redirigimos al login para evitar errores al acceder a auth()->user()
        if (!auth()->check()) {
            redirect()->route('login');
            return;
        }

        $company = auth()->user()->company;
        $this->companyLabels = [
            'label_contact_name_full' => $company?->getConfig('label_contact_name_full', 'NOMBRE DEL PACIENTE'),
            'label_contact_name_singular' => $company?->getConfig('label_contact_name_singular', 'PACIENTE'),
            'label_contact_name_plural' => $company?->getConfig('label_contact_name_plural', 'PACIENTES'),
            'label_responsable_name_full' => $company?->getConfig('label_responsable_name_full', 'NOMBRE DEL DOCTOR'),
            'label_responsable_name_singular' => $company?->getConfig('label_responsable_name_singular', 'DOCTOR'),
            'label_responsable_name_plural' => $company?->getConfig('label_responsable_name_plural', 'DOCTORES'),
        ];
    }

    public function render()
    {
        $companyId = session('company_id') ?? (auth()->user()->company_id ?? 6);

        $diasSinCita = DiaSinCita::where('company_id',$companyId)
            ->whereDate('fecha', '>=', now()->toDateString())
            ->get([
                'id',
                'doctor_id',
                'fecha',
                'todo_el_dia',
                'hora_inicio',
                'hora_fin',
                'bloquea_vacunas',
                'motivo'
            ]);

        return view('livewire.calendar', [
            'diasSinCita' => $diasSinCita,
        ]);
    }
}