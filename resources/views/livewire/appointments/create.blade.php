<div>
    @php
        $tipoActual = (int) ($state['tipocita'] ?? 1);
        $btnLabel = match ($tipoActual) {
            2 => 'CITA VACUNA ALERGOIDE',
            3 => 'CITA VACUNA ACUOSA',
            4 => 'CITA VACUNA ORAL',
            default => 'CITA NORMAL',
        };
    @endphp

    <div class="row justify-content-center">
        <div class="col-12 col-lg-12">
            <form wire:submit.prevent="create">
                <!-- Campo DOCTOR / RESPONSABLE -->
                <div class="row mb-3">
                    <div class="col-12">
                        <label for="create-doctor-id" class="form-label small mb-1">{{ $companyLabels['label_responsable_name_singular'] }}</label>
                        <select
                            wire:model.live="state.doctor_id"
                            id="create-doctor-id"
                            class="form-select border py-2 w-100"
                        >
                            @if(count($doctors) > 1)
                                <option value="">-- Seleccione {{ $companyLabels['label_responsable_name_singular'] }} --</option>
                            @endif
                            @foreach($doctors as $doctor)
                                @php $durMin = $doctor->getDuracionMinutos(); @endphp
                                <option value="{{ $doctor->id }}">
                                    {{ $doctor->name }} ({{ $durMin === 60 ? '1 h' : $durMin . ' min' }})
                                </option>
                            @endforeach
                        </select>
                        @error('state.doctor_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Campos Fecha y Hora -->
                <div class="row mb-3">
                    <div class="col-12">
                        <div class="row">
                            <div class="col-12 col-md-4 mb-2 mb-md-0">
                                <label for="fecha" class="form-label small mb-1">FECHA</label>
                                <input
                                    type="date"
                                    id="fecha"
                                    class="form-control border py-2 w-100"
                                    wire:model.live="state.fecha"
                                >
                                @error('state.fecha')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-4 mb-2 mb-md-0">
                                <label for="hora" class="form-label small mb-1">HORA INICIO</label>
                                <input
                                    type="time"
                                    id="hora"
                                    class="form-control border py-2 w-100 {{ $tipoActual !== 1 ? 'bg-light' : '' }}"
                                    wire:model.live="state.hora"
                                    @if($tipoActual !== 1) disabled @endif
                                >
                                @error('state.hora')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-4 mb-2 mb-md-0">
                                <label for="horafin" class="form-label small mb-1">HORA FIN</label>
                                <input
                                    type="time"
                                    id="horafin"
                                    class="form-control border py-2 w-100 bg-light"
                                    wire:model="state.horafin"
                                    readonly
                                    @if($tipoActual !== 1) disabled @endif
                                >
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Campo Tipo de Cita -->
                @if($doctorManejaVacunas)
                    <div class="row mb-3" wire:key="create-tipocita-wrap">
                        <div class="col-12">
                            <label for="tipocita-select" class="form-label small mb-1">TIPO DE CITA</label>
                            <select
                                wire:model.live="state.tipocita"
                                id="tipocita-select"
                                class="form-select border py-2 w-100"
                            >
                                <option value="1">CITA NORMAL</option>
                                <option value="2">CITA VACUNA ALERGOIDE</option>
                                <option value="3">CITA VACUNA ACUOSA</option>
                                <option value="4">CITA VACUNA ORAL</option>
                            </select>
                            @error('state.tipocita')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                @endif

                <!-- Campo Paciente / Cliente -->
                <div class="row mb-3" wire:key="create-contact-wrap">
                    <div class="col-12">
                        <label for="contact-search" class="form-label small mb-1">
                            {{ $companyLabels['label_contact_name_singular'] }}
                        </label>

                        @if($inactivateFeedback !== '')
                            <div
                                wire:key="inactivate-fb-{{ $inactivateFeedbackKey }}"
                                x-data="{ show: true }"
                                x-init="setTimeout(() => { show = false; $wire.clearInactivateFeedback(); }, 2000)"
                                x-show="show"
                                x-transition.opacity.duration.300ms
                                class="alert {{ $inactivateFeedbackType === 'danger' ? 'alert-danger' : 'alert-success' }} py-1 px-2 small mb-2 d-flex align-items-center"
                                style="border-radius: 8px; font-weight: 600;"
                            >
                                <i class="bi {{ $inactivateFeedbackType === 'danger' ? 'bi-exclamation-triangle-fill' : 'bi-check-circle-fill' }} mr-2"></i>
                                <span>{{ $inactivateFeedback }}</span>
                            </div>
                        @endif

                        @if($selectedContact)
                            <div class="d-flex align-items-center justify-content-between p-2 px-3 rounded"
                                 style="background: #ecfdf5; border: 1px solid #a7f3d0;">
                                <div style="min-width: 0;">
                                    <div class="font-weight-bold text-dark" style="font-size: 0.9rem;">
                                        <i class="bi bi-person-check-fill text-success mr-1"></i>
                                        {{ $selectedContact['name'] }}
                                        @if((int) ($selectedContact['esprimeravez'] ?? 0) === 1)
                                            <span class="badge badge-warning ml-1">Primera vez</span>
                                        @endif
                                    </div>
                                    <div class="small text-muted">
                                        @if(!empty($selectedContact['expediente']))
                                            Exp: {{ $selectedContact['expediente'] }} ·
                                        @endif
                                        Tel: {{ strlen((string) ($selectedContact['phone'] ?? '')) > 3 ? substr((string) $selectedContact['phone'], 3) : ($selectedContact['phone'] ?? 'N/A') }}
                                    </div>
                                </div>
                                <button type="button"
                                        wire:click="clearContact"
                                        class="btn btn-sm btn-outline-danger ml-2 flex-shrink-0"
                                        title="Cambiar">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                        @else
                            <div class="position-relative">
                                <input
                                    type="text"
                                    id="contact-search"
                                    class="form-control border py-2 w-100"
                                    placeholder="Escribe nombre, teléfono o expediente (mín. 2 letras)..."
                                    wire:model.live.debounce.250ms="contactSearch"
                                    autocomplete="off"
                                >

                                <div wire:loading wire:target="contactSearch"
                                     class="small text-muted mt-1">
                                    <span class="spinner-border spinner-border-sm mr-1" role="status"></span>
                                    Buscando coincidencias...
                                </div>

                                @if($showContactResults)
                                    <div class="position-absolute w-100 bg-white shadow-lg rounded mt-1 border"
                                         style="max-height: 220px; overflow-y: auto; z-index: 9999;">
                                        @forelse($contactResults as $contact)
                                            @php
                                                $esPrimeraVezRow = strtoupper(trim((string) ($contact['expediente'] ?? ''))) === 'PRIMERA VEZ'
                                                    || (int) ($contact['esprimeravez'] ?? 0) === 1;
                                            @endphp
                                            <div wire:key="create-contact-{{ $contact['id'] }}"
                                                 class="d-flex align-items-center justify-content-between border-bottom bg-white"
                                                 style="transition: background-color 0.12s;"
                                                 onmouseover="this.style.backgroundColor='#f1f5f9'"
                                                 onmouseout="this.style.backgroundColor='#ffffff'">
                                                <button type="button"
                                                        wire:click="selectContact({{ $contact['id'] }})"
                                                        class="flex-fill text-left px-3 py-2 border-0 bg-transparent"
                                                        style="color: #0f172a; cursor: pointer; min-width: 0;">
                                                    <div class="font-weight-bold" style="font-size: 0.86rem;">
                                                        {{ $contact['name'] }}
                                                        @if($esPrimeraVezRow)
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

                                                @if($esPrimeraVezRow)
                                                    <button type="button"
                                                            wire:click.stop="inactivarContactoPrimeraVez({{ $contact['id'] }})"
                                                            wire:loading.attr="disabled"
                                                            wire:target="inactivarContactoPrimeraVez({{ $contact['id'] }})"
                                                            class="btn btn-sm btn-outline-danger mr-2 flex-shrink-0"
                                                            style="border-radius: 8px; padding: 3px 8px; font-size: 0.72rem; font-weight: 700;"
                                                            title="Inactivar paciente de Primera Vez">
                                                        <span wire:loading.remove wire:target="inactivarContactoPrimeraVez({{ $contact['id'] }})">
                                                            <i class="bi bi-person-slash"></i>
                                                        </span>
                                                        <span wire:loading wire:target="inactivarContactoPrimeraVez({{ $contact['id'] }})">
                                                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                                        </span>
                                                    </button>
                                                @endif
                                            </div>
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

                <!-- Campo Notas -->
                <div class="row mb-3" wire:key="create-note-wrap">
                    <div class="col-12">
                        <label for="note" class="form-label small mb-1">NOTAS</label>
                        <textarea
                            id="note"
                            class="form-control border py-2 w-100"
                            rows="2"
                            wire:model="state.note"
                        ></textarea>
                    </div>
                </div>

                <!-- Contenedor estable para alertas (evita desincronización de morphing con el footer) -->
                <div wire:key="create-alerts-box">
                    @error('state.datos')
                        <div class="alert alert-danger py-2 px-3 small mb-2">{{ $message }}</div>
                    @enderror

                    @if($tipoActual > 1)
                        <div class="alert alert-info py-2 px-3 small mb-2">
                            <i class="bi bi-calendar-check mr-1"></i> Las citas de vacunas se muestran en la sección <strong>Todo el día</strong>.
                        </div>
                    @endif
                </div>

                <!-- Footer con acciones -->
                <div class="card-footer px-0 pb-0 pt-3 bg-transparent border-top mt-2" wire:key="create-footer-actions">
                    <div class="d-flex justify-content-between align-items-center" style="gap: 8px;">
                        <button
                            type="submit"
                            class="btn btn-success flex-fill"
                            title="Crear cita"
                            wire:loading.attr="disabled"
                        >
                            <i class="bi bi-plus"></i>
                            CREAR {{ $btnLabel }}
                        </button>

                        <button
                            type="button"
                            id="closeEditarModal3"
                            wire:click="cerrarModal"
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
        <div wire:key="create-overlap-modal" style="position: fixed; inset: 0; z-index: 10050; background: rgba(15, 23, 42, 0.58); backdrop-filter: blur(2px); display: flex; align-items: center; justify-content: center; padding: 16px;">
            <div style="background: #ffffff; width: 100%; max-width: 440px; border-radius: 16px; overflow: hidden; box-shadow: 0 24px 60px rgba(15, 23, 42, 0.35); border: 1px solid #fde68a;">
                <div style="background: #fffbeb; padding: 16px 20px; border-bottom: 1px solid #fde68a; display: flex; align-items: center; gap: 10px;">
                    <div style="width: 38px; height: 38px; border-radius: 50%; background: #fef3c7; color: #d97706; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0;">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>
                    <div>
                        <h5 class="mb-0" style="font-size: 1rem; font-weight: 800; color: #92400e;">Horario empalmado</h5>
                        <small style="color: #b45309;">Rango solicitado: {{ substr((string) $state['hora'], 0, 5) }} - {{ substr((string) $state['horafin'], 0, 5) }}</small>
                    </div>
                </div>

                <div style="padding: 18px 20px;">
                    <p class="mb-2" style="font-size: 0.88rem; color: #334155;">
                        Ya existe {{ count($overlapDetails) === 1 ? 'una cita agendada' : count($overlapDetails) . ' citas agendadas' }} en este horario:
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
                        ¿Estás seguro de agendar esta cita empalmada?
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
                        <i class="bi bi-check-lg mr-1"></i> Sí, agendar empalmada
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>