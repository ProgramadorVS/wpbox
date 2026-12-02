<div>
    @php
        $tipoActual = (int) ($tipocita ?? 1);
    @endphp

    <div class="row justify-content-center">
        <div class="col-12 col-lg-12">
            <form wire:submit.prevent="update">
                <!-- Campo DOCTOR / RESPONSABLE -->
                <div class="row mb-3 mb-md-4">
                    <div class="col-12">
                        <label for="update-doctor-id" class="form-label small mb-1">{{ $companyLabels['label_responsable_name_singular'] }}</label>
                        <select
                            wire:model.live="doctor_id"
                            id="update-doctor-id"
                            class="form-select border py-2 w-100 @if($soloEstadoEditable) border-danger @endif"
                            @if($soloEstadoEditable) disabled @endif
                        >
                            @if(count($doctors) > 1)
                                <option value="" disabled>Selecciona {{ $companyLabels['label_responsable_name_singular'] }}</option>
                            @endif
                            @foreach($doctors as $doctor)
                                @php $durMin = $doctor->getDuracionMinutos(); @endphp
                                <option value="{{ $doctor->id }}">
                                    {{ $doctor->name }} ({{ $durMin === 60 ? '1 h' : $durMin . ' min' }})
                                </option>
                            @endforeach
                        </select>
                        @error('doctor_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Campo Tipo de Cita -->
                @if($doctorManejaVacunas || $tipoActual > 1)
                    <div class="row mb-3 mb-md-4">
                        <div class="col-12">
                            <label for="update-tipocita-select" class="form-label small mb-1">TIPO DE CITA</label>
                            <select
                                wire:model.live="tipocita"
                                id="update-tipocita-select"
                                class="form-select border py-2 w-100"
                                @if($soloEstadoEditable) disabled @endif
                            >
                                <option value="1">CITA NORMAL</option>
                                <option value="2">CITA VACUNA ALERGOIDE</option>
                                <option value="3">CITA VACUNA ACUOSA</option>
                                <option value="4">CITA VACUNA ORAL</option>
                            </select>
                            @error('tipocita')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                @endif

                <!-- Campo Paciente / Cliente -->
                <div class="row mb-3 mb-md-4">
                    <div class="col-12">
                        <label for="update-contact-search" class="form-label small mb-1">{{ $companyLabels['label_contact_name_singular'] }}</label>

                        @if($selectedContact)
                            <div class="d-flex align-items-center justify-content-between p-2 px-3 rounded"
                                 style="background: #ecfdf5; border: 1px solid #a7f3d0;">
                                <div style="min-width: 0;">
                                    <div class="font-weight-bold text-dark" style="font-size: 0.9rem;">
                                        <i class="bi bi-person-check-fill text-success mr-1"></i>
                                        {{ $selectedContact['name'] }}
                                    </div>
                                    <div class="small text-muted">
                                        @if(!empty($selectedContact['expediente']))
                                            Exp: {{ $selectedContact['expediente'] }} ·
                                        @endif
                                        Tel: {{ strlen((string) ($selectedContact['phone'] ?? '')) > 3 ? substr((string) $selectedContact['phone'], 3) : ($selectedContact['phone'] ?? 'N/A') }}
                                    </div>
                                </div>
                                @if(!$soloEstadoEditable)
                                    <button type="button"
                                            wire:click="clearContact"
                                            class="btn btn-sm btn-outline-danger ml-2 flex-shrink-0"
                                            title="Cambiar">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                @endif
                            </div>
                        @else
                            <div class="position-relative">
                                <input
                                    type="text"
                                    id="update-contact-search"
                                    class="form-control border py-2 w-100 @if($soloEstadoEditable) border-danger @endif"
                                    placeholder="Escribe nombre, teléfono o expediente (mín. 2 letras)..."
                                    wire:model.live.debounce.250ms="contactSearch"
                                    autocomplete="off"
                                    @if($soloEstadoEditable) disabled @endif
                                >

                                <div wire:loading wire:target="contactSearch"
                                     class="small text-muted mt-1">
                                    <span class="spinner-border spinner-border-sm mr-1" role="status"></span>
                                    Buscando coincidencias...
                                </div>

                                @if($showContactResults)
                                    <div class="position-absolute w-100 bg-white shadow-lg rounded mt-1 border"
                                         style="max-height: 240px; overflow-y: auto; z-index: 9999;">
                                        @forelse($contactResults as $contact)
                                            <button type="button"
                                                    wire:key="update-contact-{{ $contact['id'] }}"
                                                    wire:click="selectContact({{ $contact['id'] }})"
                                                    class="w-100 text-left px-3 py-2 border-0 border-bottom bg-white"
                                                    style="color: #0f172a; cursor: pointer; display: block;"
                                                    onmouseover="this.style.backgroundColor='#f1f5f9'"
                                                    onmouseout="this.style.backgroundColor='#ffffff'">
                                                <div class="font-weight-bold" style="font-size: 0.86rem;">
                                                    {{ $contact['name'] }}
                                                    @if((int) ($contact['esprimeravez'] ?? 0) === 1)
                                                        <span class="badge badge-info ml-1">Primera vez</span>
                                                    @endif
                                                </div>
                                                <div class="small text-muted">
                                                    @if(!empty($contact['expediente']))
                                                        Exp: {{ $contact['expediente'] }} ·
                                                    @endif
                                                    Tel: {{ strlen((string) ($contact['phone'] ?? '')) > 3 ? substr((string) $contact['phone'], 3) : ($contact['phone'] ?? 'N/A') }}
                                                </div>
                                            </button>
                                        @empty
                                            <div class="px-3 py-2 text-muted small">
                                                Sin coincidencias para "<strong>{{ $contactSearch }}</strong>".
                                            </div>
                                        @endforelse
                                    </div>
                                @endif
                            </div>
                        @endif

                        @error('contact_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Campos Fecha y Hora -->
                <div class="row mb-3 mb-md-4">
                    <div class="col-12">
                        <div class="row">
                            <div class="col-12 col-md-4 mb-3 mb-md-0">
                                <label for="update-fecha" class="form-label small mb-1">FECHA</label>
                                <input
                                    type="date"
                                    id="update-fecha"
                                    class="form-control border py-2 w-100 @if($soloEstadoEditable) border-danger @endif"
                                    wire:model.live="fecha"
                                    @if($soloEstadoEditable) disabled @endif
                                >
                                @error('fecha')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-4 mb-3 mb-md-0">
                                <label for="update-hora" class="form-label small mb-1">HORA INICIO</label>
                                <input
                                    type="time"
                                    id="update-hora"
                                    class="form-control border py-2 w-100 {{ $tipoActual !== 1 ? 'bg-light' : '' }} @if($soloEstadoEditable) border-danger @endif"
                                    wire:model.live="hora"
                                    @if($tipoActual !== 1 || $soloEstadoEditable) disabled @endif
                                >
                                @error('hora')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-4 mb-3 mb-md-0">
                                <label for="update-horafin" class="form-label small mb-1">HORA FIN</label>
                                <input
                                    type="time"
                                    id="update-horafin"
                                    class="form-control border py-2 w-100 bg-light"
                                    wire:model="horafin"
                                    readonly
                                    @if($tipoActual !== 1 || $soloEstadoEditable) disabled @endif
                                >
                                @error('horafin')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Campo Estado -->
                <div class="row mb-3 mb-md-4">
                    <div class="col-12">
                        <label for="update-status-id" class="form-label small mb-1">ESTADO</label>
                        <select
                            id="update-status-id"
                            class="form-control border py-2 w-100"
                            wire:model="status_id"
                        >
                            <option value="" disabled>Seleccione...</option>
                            <option value="1">AGENDADA</option>
                            <option value="2">CONFIRMADA</option>
                            <option value="3">CANCELADA</option>
                        </select>
                        @error('status_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Campo Notas -->
                <div class="row mb-3 mb-md-4">
                    <div class="col-12">
                        <label for="update-note" class="form-label small mb-1">NOTAS</label>
                        <textarea
                            id="update-note"
                            class="form-control border py-2 w-100"
                            rows="2"
                            wire:model="note"
                        ></textarea>
                        @error('note')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="card-footer">
                    <div class="d-flex justify-content-between" style="gap: 8px;">
                        <button
                            type="submit"
                            class="btn btn-rose btn-sm btn-md@md btn-lg@lg btn-success"
                            title="Actualizar cita"
                            wire:loading.attr="disabled"
                        >
                            <i class="bi bi-pencil-square"></i>
                            ACTUALIZAR CITA
                        </button>
                        <button
                            type="button"
                            id="closeEditarModal2"
                            class="btn btn-secondary"
                        >
                            <i class="bi bi-x-circle"></i>
                            Cerrar
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- MESSAGE BOX DE CONFIRMACIÓN POR EMPALME -->
    @if($confirmOverlap)
        <div style="position: fixed; inset: 0; z-index: 10050; background: rgba(15, 23, 42, 0.58); backdrop-filter: blur(2px); display: flex; align-items: center; justify-content: center; padding: 16px;">
            <div style="background: #ffffff; width: 100%; max-width: 440px; border-radius: 16px; overflow: hidden; box-shadow: 0 24px 60px rgba(15, 23, 42, 0.35); border: 1px solid #fde68a;">
                <div style="background: #fffbeb; padding: 16px 20px; border-bottom: 1px solid #fde68a; display: flex; align-items: center; gap: 10px;">
                    <div style="width: 38px; height: 38px; border-radius: 50%; background: #fef3c7; color: #d97706; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0;">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>
                    <div>
                        <h5 class="mb-0" style="font-size: 1rem; font-weight: 800; color: #92400e;">Horario empalmado</h5>
                        <small style="color: #b45309;">Nuevo horario: {{ substr((string) $hora, 0, 5) }} - {{ substr((string) $horafin, 0, 5) }}</small>
                    </div>
                </div>

                <div style="padding: 18px 20px;">
                    <p class="mb-2" style="font-size: 0.88rem; color: #334155;">
                        Ya existe {{ count($overlapDetails) === 1 ? 'otra cita agendada' : count($overlapDetails) . ' citas agendadas' }} en este horario:
                    </p>

                    <div class="mb-3" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 10px 12px; max-height: 150px; overflow-y: auto;">
                        @foreach($overlapDetails as $ov)
                            <div class="d-flex align-items-center justify-content-between py-1 {{ !$loop->last ? 'border-bottom' : '' }}" style="gap: 8px; font-size: 0.83rem;">
                                <div class="font-weight-bold text-dark text-truncate">
                                    <i class="bi bi-person-fill text-muted mr-1"></i>{{ $ov['paciente'] }}
                                </div>
                                <span class="badge badge-light border text-nowrap">{{ $ov['horario'] }} · {{ $ov['status'] }}</span>
                            </div>
                        @endforeach
                    </div>

                    <p class="mb-0 font-weight-bold" style="font-size: 0.88rem; color: #0f172a;">
                        ¿Estás seguro de mover esta cita empalmada?
                    </p>
                </div>

                <div style="padding: 12px 20px 16px; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 8px;">
                    <button type="button"
                            wire:click="cancelarEmpalme"
                            class="btn btn-sm btn-secondary"
                            style="border-radius: 9px; font-weight: 700; padding: 8px 16px;">
                        Cancelar
                    </button>
                    <button type="button"
                            wire:click="confirmarEmpalme"
                            wire:loading.attr="disabled"
                            class="btn btn-sm btn-warning text-white"
                            style="background-color: #d97706; border-color: #d97706; border-radius: 9px; font-weight: 700; padding: 8px 16px;">
                        <i class="bi bi-check-lg mr-1"></i> Sí, guardar empalmada
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>

@section('js')
<script>
    Livewire.on('confirm', () => {
        Swal.fire({
            title: '¿Estás seguro?',
            text: "Desea actualizar la cita?",
            icon: 'info',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Sí, proceder',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                Livewire.dispatch('modificar-cita');
            }
        });
    });
</script>
@endsection