<?php

namespace App\Livewire\Appointments;

use App\Models\Appointment;
use App\Models\DiaSinCita;
use App\Models\Doctor;
use App\Traits\AppointmentMessageTrait;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Component;
use Modules\Contacts\Models\Contact;
use Modules\Wpbox\Models\Campaign;

class Create extends Component
{
    use AppointmentMessageTrait;

    public function boot(): void
    {
        if (auth()->check() && ! auth()->user()->hasAgentMenuAccess('citas')) {
            abort(403);
        }
    }

    public $companyLabels = [];
    public $state = [
        'doctor_id' => '',
        'contact_id' => '',
        'fecha' => '',
        'hora' => '',
        'horafin' => '',
        'note' => '',
        'status_id' => 1,
        'tipocita' => 1,
    ];

    public $doctor_id = null;
    public $contactSearch = '';
    public $contactResults = [];
    public $showContactResults = false;
    public $selectedContact = null;
    public $doctorManejaVacunas = true;

    // Aviso inline temporal al inactivar paciente Primera Vez
    public string $inactivateFeedback = '';
    public string $inactivateFeedbackType = 'success';
    public int $inactivateFeedbackKey = 0;

    // Estado del Message Box de empalme
    public $confirmOverlap = false;
    public $overlapDetails = [];

    private function resetOverlapState(): void
    {
        $this->confirmOverlap = false;
        $this->overlapDetails = [];
    }

    public function clearInactivateFeedback(): void
    {
        $this->inactivateFeedback = '';
    }

    private function syncDoctorCapabilities(?int $doctorId = null): void
    {
        $id = $doctorId ?: (int) ($this->state['doctor_id'] ?? 0);
        if ($id > 0) {
            $doctor = Doctor::find($id);
            if ($doctor) {
                $this->doctorManejaVacunas = (bool) $doctor->maneja_vacunas;
                if (! $this->doctorManejaVacunas && (int) ($this->state['tipocita'] ?? 1) > 1) {
                    $this->state['tipocita'] = 1;
                }

                return;
            }
        }

        $company = auth()->user()->company ?? null;
        $this->doctorManejaVacunas = $company ? ($company->getGiroKey() === 'medico') : true;
    }

    private function getDoctorDuracionMinutos(?int $doctorId = null): int
    {
        $id = $doctorId ?: (int) ($this->state['doctor_id'] ?? 0);
        if ($id > 0) {
            $doctor = Doctor::find($id);
            if ($doctor) {
                return $doctor->getDuracionMinutos();
            }
        }

        return 20;
    }

    private function recalcularHoraFin(): void
    {
        if ((int) ($this->state['tipocita'] ?? 1) !== 1) {
            return;
        }

        $hora = trim((string) ($this->state['hora'] ?? ''));
        if ($hora === '') {
            return;
        }

        try {
            $horaInicio = Carbon::createFromFormat('H:i', substr($hora, 0, 5));
            $duracion = $this->getDoctorDuracionMinutos();
            $this->state['horafin'] = $horaInicio->copy()->addMinutes($duracion)->format('H:i');
        } catch (\Throwable $e) {
            // Mantener valor actual si el formato está incompleto
        }
    }

    #[On('setSlotDateTime')]
    public function setSlotDateTime($fecha = null, $hora = null, $tipocita = null, $doctor_id = null)
    {
        $this->state['contact_id'] = '';
        $this->state['note'] = '';
        $this->state['status_id'] = 1;
        $this->contactSearch = '';
        $this->contactResults = [];
        $this->showContactResults = false;
        $this->selectedContact = null;
        $this->inactivateFeedback = '';
        $this->resetOverlapState();
        $this->resetErrorBag();
        $this->clearValidation();

        if ($doctor_id !== null && $doctor_id !== '') {
            $this->state['doctor_id'] = $doctor_id;
        } elseif (empty($this->state['doctor_id'])) {
            $doctoresActivos = Doctor::activos()->orderBy('name')->get();
            $this->state['doctor_id'] = $doctoresActivos->count() === 1 ? $doctoresActivos->first()->id : '';
        }

        $this->state['fecha'] = $fecha ?: '';
        $this->syncDoctorCapabilities();

        if ($tipocita !== null && (int) $tipocita > 1 && $this->doctorManejaVacunas) {
            $this->state['tipocita'] = (int) $tipocita;
            $this->state['hora'] = '23:59';
            $this->state['horafin'] = '23:59';
        } else {
            $this->state['tipocita'] = 1;
            $this->state['hora'] = $hora ?: '';
            $this->state['horafin'] = '';
            $this->recalcularHoraFin();
        }

        $this->dispatch('open-create-modal');
    }

    public function cerrarModal(): void
    {
        $this->resetForm();
        $this->dispatch('close-create-modal');
    }

    #[On('eliminar-cita')]
    public function eliminarCita($id = null)
    {
        if ($id) {
            try {
                $cita = Appointment::findOrFail($id);
                $cita->delete();
                $this->dispatch('cita-creada');
                $this->dispatch('notify', type: 'success', message: 'Cita eliminada correctamente.');
            } catch (\Illuminate\Database\QueryException $e) {
                if ($e->getCode() == '23000') {
                    $this->dispatch('cita-creada');
                    $this->dispatch('notify', type: 'error', message: 'No se puede eliminar la cita porque tiene mensajes relacionados.');
                } else {
                    $this->dispatch('cita-creada');
                    $this->dispatch('notify', type: 'error', message: 'Error al eliminar la cita.');
                }
            } catch (\Exception $e) {
                $this->dispatch('cita-creada');
                $this->dispatch('notify', type: 'error', message: 'Error al eliminar la cita.');
            }
        }
    }

    #[On('reset-form')]
    public function resetForm()
    {
        $this->state['contact_id'] = '';
        $this->state['note'] = '';
        $this->state['status_id'] = 1;

        $this->contactSearch = '';
        $this->contactResults = [];
        $this->showContactResults = false;
        $this->selectedContact = null;
        $this->inactivateFeedback = '';
        $this->resetOverlapState();
        $this->resetErrorBag();
        $this->clearValidation();
    }

    public function updatedStateFecha($value)
    {
        $this->resetOverlapState();
    }

    public function updatedStateHora($value)
    {
        $this->resetOverlapState();
        $this->recalcularHoraFin();
    }

    public function updatedStateDoctorId($value)
    {
        $this->resetOverlapState();
        $this->syncDoctorCapabilities((int) $value);
        $this->recalcularHoraFin();
    }

    public function updatedStateTipocita($value)
    {
        $this->resetOverlapState();
        if ((int) $value === 1) {
            if ($this->state['hora'] === '23:59') {
                $this->state['hora'] = '';
                $this->state['horafin'] = '';
            } else {
                $this->recalcularHoraFin();
            }
        } else {
            $this->state['hora'] = '23:59';
            $this->state['horafin'] = '23:59';
        }
    }

    public function mount($fecha = null, $hora = null)
    {
        $doctoresActivos = Doctor::activos()->orderBy('name')->get();
        $this->state['doctor_id'] = $doctoresActivos->count() === 1 ? $doctoresActivos->first()->id : '';
        $this->state['tipocita'] = 1;
        $this->syncDoctorCapabilities();

        if ($fecha) {
            $this->state['fecha'] = $fecha;
        }
        if ($hora) {
            $this->state['hora'] = $hora;
            $this->recalcularHoraFin();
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

    #[On('setDoctorId')]
    public function setDoctorId($doctor_id)
    {
        $this->resetOverlapState();
        $this->state['doctor_id'] = $doctor_id;
        $this->syncDoctorCapabilities((int) $doctor_id);
        $this->recalcularHoraFin();
    }

    public function updatedContactSearch($value)
    {
        $this->state['contact_id'] = '';
        $this->selectedContact = null;
        $this->inactivateFeedback = '';

        $term = trim((string) $value);
        if (mb_strlen($term, 'UTF-8') < 2) {
            $this->contactResults = [];
            $this->showContactResults = false;

            return;
        }

        $tokens = preg_split('/\s+/', $term, -1, PREG_SPLIT_NO_EMPTY);

        $query = Contact::query()
            ->where('borrado', 0)
            ->select(['id', 'name', 'phone', 'expediente', 'esprimeravez']);

        $query->where(function ($q) use ($tokens, $term) {
            $q->where(function ($nameQ) use ($tokens) {
                foreach ($tokens as $tok) {
                    $nameQ->where('name', 'like', '%'.$tok.'%');
                }
            })
                ->orWhere('phone', 'like', '%'.$term.'%')
                ->orWhere('expediente', 'like', '%'.$term.'%');
        });

        $this->contactResults = $query
            ->orderBy('name')
            ->limit(25)
            ->get()
            ->toArray();

        $this->showContactResults = true;
    }

    public function selectContact($contactId)
    {
        $contact = Contact::where('borrado', 0)
            ->select(['id', 'name', 'phone', 'expediente', 'esprimeravez'])
            ->find($contactId);

        if (! $contact) {
            return;
        }

        $this->selectedContact = $contact->toArray();
        $this->state['contact_id'] = $contact->id;
        $this->contactSearch = $contact->name;
        $this->contactResults = [];
        $this->showContactResults = false;
        $this->inactivateFeedback = '';
        $this->resetErrorBag(['state.datos', 'contact_id']);

        if ((int) ($contact->esprimeravez ?? 0) === 1 && ! str_contains(strtoupper((string) $this->state['note']), 'PRIMERA VEZ')) {
            $this->state['note'] = trim('PRIMERA VEZ '.$this->state['note']);
        }
    }

    public function inactivarContactoPrimeraVez(int $contactId): void
    {
        $companyId = auth()->user()?->resolveCompanyId();

        $contact = Contact::where('id', $contactId)
            ->where('borrado', 0)
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->first();

        if (! $contact) {
            return;
        }

        $esPrimeraVez = strtoupper(trim((string) $contact->expediente)) === 'PRIMERA VEZ'
            || (int) ($contact->esprimeravez ?? 0) === 1;

        if (! $esPrimeraVez) {
            $this->inactivateFeedbackType = 'danger';
            $this->inactivateFeedback = 'Solo se pueden inactivar desde aquí contactos de PRIMERA VEZ.';
            $this->inactivateFeedbackKey++;

            return;
        }

        $contact->borrado = 1;
        $contact->save();

        $this->contactResults = array_values(array_filter(
            $this->contactResults,
            fn ($item) => (int) ($item['id'] ?? 0) !== $contactId
        ));

        if ((int) ($this->state['contact_id'] ?? 0) === $contactId) {
            $this->clearContact();
        }

        $this->inactivateFeedbackType = 'success';
        $this->inactivateFeedback = 'Paciente inactivado correctamente.';
        $this->inactivateFeedbackKey++;
    }

    public function clearContact()
    {
        $this->state['contact_id'] = '';
        $this->selectedContact = null;
        $this->contactSearch = '';
        $this->contactResults = [];
        $this->showContactResults = false;
    }

    public function cancelarEmpalme(): void
    {
        $this->resetOverlapState();
    }

    public function confirmarEmpalme(): void
    {
        $this->create(true);
    }

    #[On('crear-cita')]
    public function create(bool $forceOverlap = false)
    {
        $this->resetErrorBag();

        $tipoCitaSeleccionada = (int) ($this->state['tipocita'] ?? 1);
        if ($tipoCitaSeleccionada === 1 && ! empty($this->state['hora']) && ! empty($this->state['doctor_id'])) {
            $this->recalcularHoraFin();
        } elseif ($tipoCitaSeleccionada > 1) {
            $this->state['hora'] = '23:59';
            $this->state['horafin'] = '23:59';
        }

        $validator = Validator::make($this->state, [
            'doctor_id' => 'required',
            'contact_id' => [
                'required',
                Rule::exists('contacts', 'id')->where(fn ($q) => $q->where('borrado', 0)),
            ],
            'fecha' => 'required|date',
            'tipocita' => 'required|in:1,2,3,4',
            'hora' => 'required',
            'horafin' => 'required',
            'note' => 'nullable',
        ], [
            'doctor_id.required' => 'El campo '.($this->companyLabels['label_responsable_name_singular'] ?? 'Doctor').' es obligatorio.',
            'contact_id.required' => 'Selecciona un '.strtolower($this->companyLabels['label_contact_name_singular'] ?? 'paciente').' activo de la lista.',
            'contact_id.exists' => 'El contacto seleccionado no es válido o está inactivo.',
            'fecha.required' => 'El campo Fecha es obligatorio.',
            'fecha.date' => 'La fecha debe tener un formato válido.',
            'hora.required' => 'El campo Hora de inicio es obligatorio.',
            'horafin.required' => 'El campo Hora de fin es obligatorio.',
            'tipocita.required' => 'Debe seleccionar un tipo de cita.',
        ]);

        if ($validator->fails()) {
            $this->resetOverlapState();
            foreach ($validator->errors()->all() as $error) {
                $this->addError('state.datos', $error);
            }

            return;
        }

        $companyId = auth()->user()?->resolveCompanyId();
        $doctorId = (int) $this->state['doctor_id'];
        $fechaCita = $this->state['fecha'];
        $doctor = Doctor::find($doctorId);
        $duracionMinutos = $doctor ? $doctor->getDuracionMinutos() : 20;

        // 1. Validar horario / día habilitado del doctor
        if ($doctor) {
            if ($tipoCitaSeleccionada === 1) {
                $validacionTurno = $doctor->validarHorarioCita($fechaCita, $this->state['hora'], $this->state['horafin']);
                if (! $validacionTurno['ok']) {
                    $this->resetOverlapState();
                    $this->addError('state.hora', $validacionTurno['mensaje']);
                    $this->addError('state.datos', $validacionTurno['mensaje']);

                    return;
                }
            } else {
                if (! $doctor->aceptaVacunasEnFecha($fechaCita)) {
                    $this->resetOverlapState();
                    $this->addError('state.datos', 'Este responsable no tiene habilitada la aplicación de vacunas para ese día.');

                    return;
                }
            }
        }

        // 2. Validación de Días / Horarios Sin Cita (unificado con festivos y permisos autorizados)
        if ($tipoCitaSeleccionada > 1) {
            $bloqueoVacuna = DiaSinCita::esVacunaBloqueada($doctorId, $fechaCita, $companyId);

            if ($bloqueoVacuna) {
                $this->resetOverlapState();
                $motivoStr = $bloqueoVacuna->motivo ?: 'DÍA INHÁBIL';
                $this->addError('state.hora', "No se puede agendar vacuna en esta fecha ({$motivoStr}).");
                $this->addError('state.datos', "No se puede agendar vacuna en esta fecha ({$motivoStr}).");

                return;
            }
        } else {
            $bloqueoConsulta = DiaSinCita::estaHoraBloqueada($doctorId, $fechaCita, $this->state['hora'], $companyId, $duracionMinutos);

            if ($bloqueoConsulta) {
                $this->resetOverlapState();
                $motivoStr = $bloqueoConsulta->motivo ?: 'HORARIO INHÁBIL';
                $this->addError('state.hora', "No se puede agendar: Día u horario sin cita ({$motivoStr}).");
                $this->addError('state.datos', "No se puede agendar: Día u horario sin cita ({$motivoStr}).");

                return;
            }
        }

        // 3. Validación de duplicidad / empalme (con confirmación manual para consultas normales)
        if ($tipoCitaSeleccionada > 1) {
            $exists = Appointment::where('doctor_id', $doctorId)
                ->whereDate('fecha', $fechaCita)
                ->where('contact_id', $this->state['contact_id'])
                ->where('tipocita', $tipoCitaSeleccionada)
                ->where('status_id', '<>', 3)
                ->exists();

            if ($exists) {
                $this->addError('state.datos', 'Este paciente ya tiene agendada esa misma vacuna para este día.');

                return;
            }
        } elseif (! $forceOverlap) {
            $horaIniStr = Carbon::createFromFormat('H:i', substr((string) $this->state['hora'], 0, 5))->format('H:i:s');
            $horaFinStr = Carbon::createFromFormat('H:i', substr((string) $this->state['horafin'], 0, 5))->format('H:i:s');

            $overlapping = Appointment::with('contact:id,name')
                ->where('doctor_id', $doctorId)
                ->whereDate('fecha', $fechaCita)
                ->where('tipocita', 1)
                ->where('status_id', '<>', 3)
                ->whereRaw('TIME(hora) < TIME(?) AND TIME(horafin) > TIME(?)', [$horaFinStr, $horaIniStr])
                ->orderBy('hora')
                ->get();

            if ($overlapping->isNotEmpty()) {
                $this->overlapDetails = $overlapping->map(function ($cita) {
                    $statusLabel = match ((int) $cita->status_id) {
                        2 => 'Confirmada',
                        default => 'Agendada',
                    };

                    return [
                        'paciente' => $cita->contact?->name ?? 'Sin nombre',
                        'horario' => substr((string) $cita->hora, 0, 5).' - '.substr((string) $cita->horafin, 0, 5),
                        'status' => $statusLabel,
                    ];
                })->toArray();

                $this->confirmOverlap = true;

                return;
            }
        }

        $this->resetOverlapState();
        Appointment::create($this->state);

        $this->dispatch('cita-creada');

        $this->dispatch('notify',
            type: 'success',
            message: $forceOverlap ? 'Cita empalmada creada exitosamente' : 'Cita creada exitosamente'
        );
    }

    public function render()
    {
        return view('livewire.appointments.create', [
            'doctors' => Doctor::activos()->orderBy('name')->get(),
        ]);
    }

    #[On('mandar-whats')]
    public function mandarWhats($id)
    {
        $tipocita = Appointment::where('id', $id)->value('tipocita');

        try {
            if ($tipocita == 1) {
                if (Campaign::hasCitaAgenda()) {
                    $campaña_id = Campaign::getCitaAgendaIdSafe();
                } else {
                    $this->dispatch('cita-creada');
                    $this->dispatch('notify', type: 'error', message: 'No existe plantilla.- Configure una campaña para mensajes de Aviso de Agenda');

                    return;
                }

                if (Campaign::hasCitaRecuerda()) {
                    $campaña_Recorda_id = Campaign::getCitaRecuerdaIdSafe();
                } else {
                    $this->dispatch('cita-creada');
                    $this->dispatch('notify', type: 'error', message: 'No existe plantilla.- Configure una campaña para mensajes de Recordatorio de Cita');

                    return;
                }
            } else {
                if (Campaign::hasCitaVacuna()) {
                    $campaña_id = Campaign::getCitaAgendaVacunaIdSafe();
                } else {
                    $this->dispatch('cita-creada');
                    $this->dispatch('notify', type: 'error', message: 'No existe plantilla.- Configure una campaña para mensajes de Aviso de Vacuna');

                    return;
                }

                if (Campaign::hasCitaRecuerdaVacuna()) {
                    $campaña_Recorda_id = Campaign::getCitaAgendaVacunaIdSafe();
                } else {
                    $this->dispatch('cita-creada');
                    $this->dispatch('notify', type: 'error', message: 'No existe plantilla.- Configure una campaña para mensajes de Recordatorio de Cita');

                    return;
                }
            }

            $this->AgregarMensaje($id, $campaña_id, 1);
            $this->AgregarMensaje($id, $campaña_Recorda_id, 2);

            $this->dispatch('cita-creada');

            $this->dispatch('notify',
                type: 'success',
                message: 'El mensaje ha sido enviado.'
            );
        } catch (\Exception $e) {
            $this->dispatch('cita-creada');
            $this->dispatch('notify', type: 'error', message: 'Error al enviar el mensaje: '.$e->getMessage());
        }
    }
}