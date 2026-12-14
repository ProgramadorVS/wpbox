<?php

namespace App\Livewire\Appointments;

use App\Models\Appointment;
use App\Models\DiaSinCita;
use App\Models\Doctor;
use App\Traits\AppointmentMessageTrait;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Component;
use Modules\Contacts\Models\Contact;
use Modules\Wpbox\Models\Campaign;

class Update extends Component
{
    use AppointmentMessageTrait;

    public function boot(): void
    {
        if (auth()->check() && ! auth()->user()->hasAgentMenuAccess('citas')) {
            abort(403);
        }
    }

    public $companyLabels = [];
    public $state = [];
    public $appointment;
    public $fecha;
    public $hora;
    public $horafin;
    public $status_id;
    public $note;
    public $contact_id;
    public $doctor_id;
    public $tipocita;
    public $appointmentId;
    public $contactSearch = '';
    public $contactResults = [];
    public $selectedContact = null;
    public $showContactResults = false;
    public $soloEstadoEditable = false;
    public $doctorManejaVacunas = true;

    // Estado del Message Box de empalme
    public $confirmOverlap = false;
    public $overlapDetails = [];

    private function resetOverlapState(): void
    {
        $this->confirmOverlap = false;
        $this->overlapDetails = [];
    }

    private function syncDoctorCapabilities(?int $doctorId = null): void
    {
        $id = $doctorId ?: (int) ($this->doctor_id ?? 0);
        if ($id > 0) {
            $doctor = Doctor::find($id);
            if ($doctor) {
                $this->doctorManejaVacunas = (bool) $doctor->maneja_vacunas;

                return;
            }
        }

        $company = auth()->user()->company ?? null;
        $this->doctorManejaVacunas = $company ? ($company->getGiroKey() === 'medico') : true;
    }

    private function getDoctorDuracionMinutos(?int $doctorId = null): int
    {
        $id = $doctorId ?: (int) ($this->doctor_id ?? 0);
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
        if ((int) ($this->tipocita ?? 1) !== 1) {
            return;
        }

        $hora = trim((string) ($this->hora ?? ''));
        if ($hora === '') {
            return;
        }

        try {
            $horaInicio = Carbon::createFromFormat('H:i', substr($hora, 0, 5));
            $duracion = $this->getDoctorDuracionMinutos();
            $this->horafin = $horaInicio->copy()->addMinutes($duracion)->format('H:i');
        } catch (\Throwable $e) {
            // Mantener valor actual si el formato está incompleto
        }
    }

    #[On('setSoloEstadoEditable')]
    public function setSoloEstadoEditable($value)
    {
        $this->soloEstadoEditable = $value;
    }

    #[On('reset-form-editar')]
    public function resetForm()
    {
        $this->appointment = null;
        $this->fecha = '';
        $this->hora = '';
        $this->horafin = '';
        $this->status_id = 1;
        $this->note = '';
        $this->contact_id = '';
        $this->contactSearch = '';
        $this->contactResults = [];
        $this->showContactResults = false;
        $this->selectedContact = null;
        $this->resetOverlapState();
        $this->resetErrorBag();
        $this->clearValidation();
    }

    #[On('setDoctorIdUpdate')]
    public function setDoctorIdUpdate($doctor_id)
    {
        $this->resetOverlapState();
        $this->doctor_id = $doctor_id;
        $this->syncDoctorCapabilities((int) $doctor_id);
        $this->recalcularHoraFin();
    }

    #[On('setEditingAppointment')]
    public function setEditingAppointment($appointmentId)
    {
        try {
            $this->mount($appointmentId);
        } catch (\Exception $e) {
            $this->appointment = null;
            $this->dispatch('notify', type: 'error', message: 'La cita no existe o fue eliminada.');
        }
    }

    public function mount($appointmentId)
    {
        $this->resetOverlapState();

        $company = auth()->user()->company;
        $this->companyLabels = [
            'label_contact_name_full' => $company?->getConfig('label_contact_name_full', 'NOMBRE DEL PACIENTE'),
            'label_contact_name_singular' => $company?->getConfig('label_contact_name_singular', 'PACIENTE'),
            'label_contact_name_plural' => $company?->getConfig('label_contact_name_plural', 'PACIENTES'),
            'label_responsable_name_full' => $company?->getConfig('label_responsable_name_full', 'NOMBRE DEL DOCTOR'),
            'label_responsable_name_singular' => $company?->getConfig('label_responsable_name_singular', 'DOCTOR'),
            'label_responsable_name_plural' => $company?->getConfig('label_responsable_name_plural', 'DOCTORES'),
        ];

        $this->appointmentId = $appointmentId;
        $appointment = Appointment::find($appointmentId);
        if (! $appointment) {
            $this->appointment = null;
            $this->fecha = null;
            $this->hora = null;
            $this->horafin = null;
            $this->status_id = null;
            $this->note = null;
            $this->contact_id = null;
            $this->contactSearch = '';
            $this->selectedContact = null;

            return;
        }

        $this->appointment = $appointment;
        $this->fecha = $appointment->fecha;
        $this->hora = $appointment->hora ? substr((string) $appointment->hora, 0, 5) : '';
        $this->horafin = $appointment->horafin ? substr((string) $appointment->horafin, 0, 5) : '';
        $this->status_id = $appointment->status_id;
        $this->note = $appointment->note;
        $this->contact_id = $appointment->contact_id;
        $this->doctor_id = $appointment->doctor_id;
        $this->tipocita = $appointment->tipocita;
        $this->syncDoctorCapabilities((int) $this->doctor_id);

        $contact = Contact::withTrashed()
            ->select(['id', 'name', 'phone', 'expediente', 'esprimeravez', 'borrado'])
            ->find($appointment->contact_id);
        $this->selectedContact = $contact ? $contact->toArray() : null;
        $this->contactSearch = $contact ? $contact->name : '';
        $this->contactResults = [];
        $this->showContactResults = false;
    }

    public function updatedFecha($value)
    {
        $this->resetOverlapState();
    }

    public function updatedDoctorId($value)
    {
        $this->resetOverlapState();
        $this->syncDoctorCapabilities((int) $value);
        $this->recalcularHoraFin();
    }

    public function updatedHora($value)
    {
        $this->resetOverlapState();
        $this->recalcularHoraFin();
    }

    public function updatedTipocita($value)
    {
        $this->resetOverlapState();
        if ((int) $value === 1) {
            $this->recalcularHoraFin();
        } else {
            $this->hora = '23:59';
            $this->horafin = '23:59';
        }
    }

    public function updatedContactSearch($value)
    {
        $this->contact_id = '';
        $this->selectedContact = null;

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

        $this->contact_id = $contact->id;
        $this->selectedContact = $contact->toArray();
        $this->state['contact_id'] = $contact->id;
        $this->contactSearch = $contact->name;
        $this->contactResults = [];
        $this->showContactResults = false;

        if ((int) ($contact->esprimeravez ?? 0) === 1 && empty($this->note)) {
            $this->note = 'PRIMERA VEZ ';
        }
    }

    public function clearContact()
    {
        $this->contact_id = '';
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
        $this->update(true);
    }

    #[On('modificar-cita')]
    public function update(bool $forceOverlap = false)
    {
        if (! $this->appointment) {
            return;
        }

        if ((int) $this->tipocita === 1 && ! empty($this->hora) && ! empty($this->doctor_id)) {
            $this->recalcularHoraFin();
        } elseif ((int) $this->tipocita > 1) {
            $this->hora = '23:59';
            $this->horafin = '23:59';
        }

        $currentContactId = (int) $this->appointment->contact_id;

        $validatedData = $this->validate([
            'fecha' => 'required|date',
            'hora' => 'required',
            'horafin' => 'nullable',
            'status_id' => 'required|in:1,2,3',
            'tipocita' => 'required|integer',
            'note' => 'nullable',
            'contact_id' => [
                'required',
                Rule::exists('contacts', 'id')->where(function ($q) use ($currentContactId) {
                    $q->where('borrado', 0);
                    if ($currentContactId > 0) {
                        $q->orWhere('id', $currentContactId);
                    }
                }),
            ],
            'doctor_id' => 'required|exists:doctores,id',
        ]);

        // Validar horario, bloqueos y empalme solo si la cita sigue activa
        if ((int) $this->status_id !== 3) {
            $companyId = auth()->user()?->resolveCompanyId();
            $doctorId = (int) $this->doctor_id;
            $doctor = Doctor::find($doctorId);
            $duracionMinutos = $doctor ? $doctor->getDuracionMinutos() : 20;

            $cambioFechaODoctor = (
                $this->fecha !== $this->appointment->fecha ||
                $doctorId !== (int) $this->appointment->doctor_id
            );

            $cambioHorario = (
                $cambioFechaODoctor ||
                substr((string) $this->hora, 0, 5) !== substr((string) $this->appointment->hora, 0, 5)
            );

            if ((int) $this->tipocita > 1) {
                if ($cambioFechaODoctor && $doctor) {
                    if (! $doctor->aceptaVacunasEnFecha($this->fecha)) {
                        $this->resetOverlapState();
                        $this->addError('fecha', 'Este responsable no tiene habilitada la aplicación de vacunas para ese día.');

                        return;
                    }

                    $bloqueoVacuna = DiaSinCita::esVacunaBloqueada($doctorId, $this->fecha, $companyId);
                    if ($bloqueoVacuna) {
                        $this->resetOverlapState();
                        $motivoStr = $bloqueoVacuna->motivo ?: 'DÍA INHÁBIL';
                        $this->addError('fecha', "No se puede reagendar vacuna en esta fecha ({$motivoStr}).");

                        return;
                    }
                }
            } else {
                if ($cambioHorario && $doctor) {
                    $validacionTurno = $doctor->validarHorarioCita($this->fecha, $this->hora, $this->horafin);
                    if (! $validacionTurno['ok']) {
                        $this->resetOverlapState();
                        $this->addError('hora', $validacionTurno['mensaje']);

                        return;
                    }

                    $bloqueoConsulta = DiaSinCita::estaHoraBloqueada($doctorId, $this->fecha, $this->hora, $companyId, $duracionMinutos);
                    if ($bloqueoConsulta) {
                        $this->resetOverlapState();
                        $motivoStr = $bloqueoConsulta->motivo ?: 'HORARIO INHÁBIL';
                        $this->addError('hora', "No se puede reagendar: Día u horario sin cita ({$motivoStr}).");

                        return;
                    }
                }

                if (! $forceOverlap && $cambioHorario) {
                    $horaIniStr = Carbon::createFromFormat('H:i', substr((string) $this->hora, 0, 5))->format('H:i:s');
                    $horaFinStr = Carbon::createFromFormat('H:i', substr((string) $this->horafin, 0, 5))->format('H:i:s');

                    $overlapping = Appointment::with('contact:id,name')
                        ->where('doctor_id', $doctorId)
                        ->whereDate('fecha', $this->fecha)
                        ->where('tipocita', 1)
                        ->where('status_id', '<>', 3)
                        ->where('id', '!=', $this->appointment->id)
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
            }
        }

        $statusAnterior = $this->appointment->status_id;

        $this->resetOverlapState();
        $this->appointment->update($validatedData);

        if ($statusAnterior != $this->status_id) {
            $this->procesarCambioStatus($this->status_id);
        }

        $this->resetForm();
        $this->dispatch('close-modal-editar');
        $this->dispatch('cita-modificada');

        $this->dispatch('notify',
            type: 'success',
            message: $forceOverlap ? 'Cita actualizada (empalmada) exitosamente' : 'Cita modificada éxitosamente'
        );
    }

    private function procesarCambioStatus($statusNuevo)
    {
        if ($statusNuevo == 3) {
            $this->mandarWhatsCancela($this->appointmentId);
        }

        $this->actualizarMensajesAgenda($statusNuevo);
        $this->actualizarMensajesConfirmacion($statusNuevo);
    }

    private function actualizarMensajesAgenda($statusNuevo)
    {
        $messages = \Modules\Wpbox\Models\Message::where('cita_id', $this->appointment->id)
            ->where('es_cita_agenda', 1);

        if ($messages->exists()) {
            if ($statusNuevo == 3) {
                $messages->whereIn('status', [0, 7])->update(['status' => 8]);
            } elseif ($statusNuevo == 1) {
                $messages->whereIn('status', [7, 8])->update(['status' => 0]);
            } elseif ($statusNuevo == 2) {
                $messages->whereIn('status', [0, 7])->update(['status' => 8]);
            }
        } else {
            if ($statusNuevo == 3) {
                if (in_array($this->appointment->whatscita_agenda, [0, 7])) {
                    $this->appointment->update(['whatscita_agenda' => 8]);
                }
            } elseif ($statusNuevo == 1) {
                if (in_array($this->appointment->whatscita_agenda, [8, 7])) {
                    $this->appointment->update(['whatscita_agenda' => 7]);
                }
            } elseif ($statusNuevo == 2) {
                if (in_array($this->appointment->whatscita_agenda, [0, 7])) {
                    $this->appointment->update(['whatscita_agenda' => 8]);
                }
            }
        }
    }

    private function actualizarMensajesConfirmacion($statusNuevo)
    {
        $messages = \Modules\Wpbox\Models\Message::where('cita_id', $this->appointment->id)
            ->where('es_cita_confirma', 1);

        if ($messages->exists()) {
            if ($statusNuevo == 3) {
                $messages->whereIn('status', [0, 7])->update(['status' => 8]);
            } elseif ($statusNuevo == 1) {
                $messages->whereIn('status', [7, 8])->update(['status' => 0]);
            } elseif ($statusNuevo == 2) {
                $messages->whereIn('status', [0, 7])->update(['status' => 8]);
            }
        } else {
            if ($statusNuevo == 3) {
                if (in_array($this->appointment->whatscita_confirma, [0, 7])) {
                    $this->appointment->update(['whatscita_confirma' => 8]);
                }
            } elseif ($statusNuevo == 1) {
                if (in_array($this->appointment->whatscita_confirma, [8, 7])) {
                    $this->appointment->update(['whatscita_confirma' => 7]);
                }
            } elseif ($statusNuevo == 2) {
                if (in_array($this->appointment->whatscita_confirma, [0, 7])) {
                    $this->appointment->update(['whatscita_confirma' => 8]);
                }
            }
        }
    }

    public function render()
    {
        return view('livewire.appointments.update', [
            'appointment' => $this->appointment,
            'doctors' => Doctor::where(function ($q) {
                $q->where('activo', 1);
                if ($this->doctor_id) {
                    $q->orWhere('id', $this->doctor_id);
                }
            })->orderBy('name')->get(),
        ]);
    }

    public function mandarWhatsCancela($id)
    {
        try {
            $tipocita = Appointment::where('id', $id)->value('tipocita');

            $campaña_id = null;
            $mensajeError = '';

            if ($tipocita == 1) {
                if (Campaign::hasCitaCancela()) {
                    $campaña_id = Campaign::getCitaCancelaIdSafe();
                } else {
                    $mensajeError = 'No existe plantilla.- Configure una campaña para mensajes de CANCELACIÓN de Agenda (Normal)';
                }
            } else {
                if (Campaign::hasCitaCancelaVacuna()) {
                    $campaña_id = Campaign::getCitaCancelaVacunaIdSafe();
                } else {
                    $mensajeError = 'No existe plantilla.- Configure una campaña para mensajes de CANCELACIÓN de Vacuna';
                }
            }

            if ($campaña_id) {
                $this->AgregarMensaje($id, $campaña_id, 3);
            } else {
                $this->dispatch('cita-creada');
                $this->dispatch('notify', type: 'error', message: $mensajeError);

                return;
            }
        } catch (\Exception $e) {
            $this->dispatch('cita-creada');
            $this->dispatch('notify', type: 'error', message: 'Error al enviar el mensaje de CANCELACIÓN: '.$e->getMessage());
        }
    }
}