@php
    $activeExtraFilters = (!empty($doctor_id) ? 1 : 0)
        + (!empty($status_id) ? 1 : 0)
        + (is_numeric($asiste) ? 1 : 0)
        + (!empty($tipocita) ? 1 : 0)
        + (is_numeric($origen_registro) ? 1 : 0);
@endphp

<div>
    <!-- Resumen de Contadores + Botón Exportar Excel (PC: directo | Móvil: Acordeón) -->
    <div class="ap-kpi-wrap">
        <div class="mapp-acc ap-kpi-acc" wire:ignore.self>
            <button type="button" class="mapp-acc-trigger" data-mapp-acc-toggle aria-expanded="false">
                <span class="d-inline-flex align-items-center flex-wrap">
                    <i class="bi bi-bar-chart-fill mr-2" style="color: #00a884; font-size: 0.9rem;"></i>
                    <span>Resumen: {{ $appointmentCount }} citas</span>
                    <span class="ap-kpi-mini-dots">
                        <span class="ap-kpi-mini-pill" style="background: #eff6ff; color: #1e3a8a;">{{ $appointmentScheduledCount }}</span>
                        <span class="ap-kpi-mini-pill" style="background: #ecfdf5; color: #065f46;">{{ $appointmentConfirmCount }}</span>
                        <span class="ap-kpi-mini-pill" style="background: #fef2f2; color: #991b1b;">{{ $appointmentCanceledCount }}</span>
                    </span>
                </span>
                <span class="mapp-acc-chevron">
                    <i class="bi bi-chevron-down"></i>
                </span>
            </button>

            <div class="mapp-acc-panel">
                <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap: 10px;">
                    <div class="ap-kpi-bar mb-0">
                        <span class="ap-kpi-chip total">
                            <i class="bi bi-calendar2-week"></i> Total: {{ $appointmentCount }}
                        </span>
                        <span class="ap-kpi-chip agendada">
                            <i class="bi bi-clock"></i> Agendadas: {{ $appointmentScheduledCount }}
                        </span>
                        <span class="ap-kpi-chip confirmada">
                            <i class="bi bi-check-circle-fill"></i> Confirmadas: {{ $appointmentConfirmCount }}
                        </span>
                        <span class="ap-kpi-chip cancelada">
                            <i class="bi bi-x-circle-fill"></i> Canceladas: {{ $appointmentCanceledCount }}
                        </span>
                    </div>

                    <button
                        type="button"
                        wire:click="exportExcel"
                        wire:loading.attr="disabled"
                        wire:target="exportExcel"
                        class="btn btn-sm d-inline-flex align-items-center justify-content-center ap-excel-btn"
                        style="background-color: #1d6f42; color: #ffffff; border-radius: 10px; padding: 8px 14px; font-weight: 700; font-size: 0.82rem; gap: 6px; box-shadow: 0 2px 6px rgba(29, 111, 66, 0.22);"
                        {{ $appointmentCount === 0 ? 'disabled' : '' }}
                    >
                        <i class="bi bi-file-earmark-excel-fill" wire:loading.remove wire:target="exportExcel"></i>
                        <span wire:loading.remove wire:target="exportExcel">Exportar Excel</span>
                        <span wire:loading wire:target="exportExcel">Generando...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tarjeta de Filtros (PC: 2 filas abiertas | Móvil: Buscador + Acordeón de Filtros) -->
    <div class="ap-filter-card">
        <div class="row">
            <!-- Búsqueda por Paciente (siempre visible) -->
            <div class="col-12 col-md-4 mb-2">
                <label for="contact-filter" class="ap-filter-label">
                    {{ $companyLabels['label_contact_name_full'] }}
                </label>
                <div class="ap-search-wrap">
                    <i class="bi bi-search ap-search-icon"></i>
                    <input
                        type="text"
                        wire:model.live.debounce.500ms="contact_name"
                        id="contact-filter"
                        class="ap-input"
                        placeholder="Buscar nombre del paciente..."
                        autocomplete="off"
                    >
                </div>
            </div>

            <!-- Filtros avanzados en Acordeón para Móvil (display: contents en PC) -->
            <div class="col-12 ap-filters-acc-col">
                <div class="mapp-acc ap-filters-acc" wire:ignore.self>
                    <button type="button" class="mapp-acc-trigger" data-mapp-acc-toggle aria-expanded="false">
                        <span class="d-inline-flex align-items-center">
                            <i class="bi bi-sliders2 mr-2" style="color: #00a884; font-size: 0.9rem;"></i>
                            <span>Filtros (Fechas, {{ Str::title($companyLabels['label_responsable_name_singular'] ?? 'Doctor') }}, Estatus...)</span>
                            @if($activeExtraFilters > 0)
                                <span class="ap-filter-badge">{{ $activeExtraFilters }}</span>
                            @endif
                        </span>
                        <span class="mapp-acc-chevron">
                            <i class="bi bi-chevron-down"></i>
                        </span>
                    </button>

                    <div class="mapp-acc-panel">
                        <div class="row ap-filters-acc-row">
                            <!-- Fecha Inicio -->
                            <div class="col-6 col-md-2 mb-2">
                                <label for="date-filter" class="ap-filter-label">Fecha Inicio</label>
                                <input type="date" wire:model.live="fecha" id="date-filter" class="ap-input">
                            </div>

                            <!-- Fecha Fin -->
                            <div class="col-6 col-md-2 mb-2">
                                <label for="date-filter-fin" class="ap-filter-label">Fecha Fin</label>
                                <input type="date" wire:model.live="fecha_fin" id="date-filter-fin" class="ap-input">
                            </div>

                            <!-- Doctor -->
                            <div class="col-12 col-md-4 mb-2">
                                <label for="doctor-filter" class="ap-filter-label">{{ $companyLabels['label_responsable_name_singular'] ?? 'Doctor' }}</label>
                                <select wire:model.live="doctor_id" id="doctor-filter" class="ap-select">
                                    @if(count($doctors) > 1)
                                        <option value="">TODOS LOS {{ $companyLabels['label_responsable_name_plural'] ?? 'DOCTORES' }}</option>
                                    @endif
                                    @foreach($doctors as $doctor)
                                        <option value="{{ $doctor->id }}">{{ $doctor->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Estado -->
                            <div class="col-6 col-md-3 mb-2 mb-md-0">
                                <label for="status-filter" class="ap-filter-label">Estatus</label>
                                <select wire:model.live="status_id" id="status-filter" class="ap-select">
                                    <option value="">Todos</option>
                                    <option value="1">Agendadas ({{ $appointmentScheduledCount }})</option>
                                    <option value="2">Confirmadas ({{ $appointmentConfirmCount }})</option>
                                    <option value="3">Canceladas ({{ $appointmentCanceledCount }})</option>
                                </select>
                            </div>

                            <!-- Asistencia -->
                            <div class="col-6 col-md-2 mb-2 mb-md-0">
                                <label for="asiste-filter" class="ap-filter-label">Asistencia</label>
                                <select wire:model.live="asiste" id="asiste-filter" class="ap-select">
                                    <option value="">Todos</option>
                                    <option value="1">Asistió</option>
                                    <option value="0">No Asistió</option>
                                </select>
                            </div>

                            <!-- Tipo de Cita -->
                            <div class="col-6 col-md-2 mb-2 mb-md-0">
                                <label for="tipocita-filter" class="ap-filter-label">Tipo de Cita</label>
                                <select wire:model.live="tipocita" id="tipocita-filter" class="ap-select">
                                    <option value="">Todos</option>
                                    <option value="1">Cita</option>
                                    <option value="2">Alergoide</option>
                                    <option value="3">Acuosa</option>
                                    <option value="4">Oral</option>
                                </select>
                            </div>

                            <!-- Origen -->
                            <div class="col-6 col-md-3 mb-2 mb-md-0">
                                <label for="origen-filter" class="ap-filter-label">Agendada Por</label>
                                <select wire:model.live="origen_registro" id="origen-filter" class="ap-select">
                                    <option value="">Todos</option>
                                    <option value="0">🏥 Consultorio</option>
                                    <option value="2">🤖 IA Gemini</option>
                                    <option value="1">🌐 Link Web</option>
                                </select>
                            </div>

                            <!-- Botón Limpiar -->
                            <div class="col-12 col-md-2 d-flex align-items-end">
                                <button type="button" wire:click="clearFilters" class="ap-btn-clear">
                                    <i class="bi bi-arrow-counterclockwise"></i> Limpiar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Listado de Citas -->
    @if($appointments->isEmpty())
        <div class="text-center py-5 px-3 bg-white ap-empty-state" style="border: 1px solid #e2e8f0; border-radius: 14px;">
            <i class="bi bi-calendar-x text-muted" style="font-size: 2.4rem;"></i>
            <h4 class="mt-2 mb-1">No hay citas disponibles con los filtros actuales</h4>
            <button type="button" wire:click="clearFilters" class="btn btn-sm btn-outline-secondary mt-2">
                <i class="bi bi-arrow-counterclockwise mr-1"></i> Restablecer filtros
            </button>
        </div>
    @else
        @php
            $pageOffset = ($appointments->currentPage() - 1) * $appointments->perPage();
            $rowsPrepared = [];

            foreach ($appointments as $idx => $appointment) {
                $num = $pageOffset + $idx + 1;
                $tipoId = (int) ($appointment->tipocita ?? 1);
                $tipoLabel = $this->getTipoCitaLabel($tipoId);
                $fechaFmt = $appointment->fecha ? \Carbon\Carbon::parse($appointment->fecha)->format('d/m/Y') : 'N/A';
                $horaFmt = $tipoId > 1
                    ? 'Todo el día'
                    : ($appointment->hora ? \Carbon\Carbon::parse($appointment->hora)->format('h:i A') : 'N/A');

                $contactName = $appointment->contact?->name ?? 'N/A';
                $expediente = $appointment->contact?->expediente ?? '';
                $isPrimeraVez = strtoupper(trim((string) $expediente)) === 'PRIMERA VEZ';
                $phone10 = $appointment->contact?->phone
                    ? (strlen((string) $appointment->contact->phone) > 3 ? substr((string) $appointment->contact->phone, 3) : (string) $appointment->contact->phone)
                    : 'N/A';

                $parts = preg_split('/\s+/', trim((string) $contactName));
                $initials = strtoupper(substr($parts[0] ?? 'P', 0, 1) . substr($parts[1] ?? '', 0, 1));

                $doctorSiglas = $appointment->doctor?->siglas ?: ($appointment->doctor?->name ?? 'N/A');
                $doctorFull = $appointment->doctor?->name ?? 'Sin asignar';

                $statusId = (int) ($appointment->status_id ?? 1);
                if ($statusId === 2) {
                    $statusLabel = 'Confirmada';
                    $statusClass = 'st-confirmada';
                } elseif ($statusId === 3) {
                    $statusLabel = 'Cancelada';
                    $statusClass = 'st-cancelada';
                } else {
                    $statusLabel = 'Agendada';
                    $statusClass = $isPrimeraVez ? 'st-primera' : 'st-agendada';
                }

                $asisteSi = ((string) $appointment->asiste) === '1';

                $origenId = (int) ($appointment->origen_registro ?? 0);
                if ($origenId === 2) {
                    $origenLabel = '🤖 IA Gemini';
                    $origenClass = 'orig-ia';
                } elseif ($origenId === 1) {
                    $origenLabel = '🌐 Link Web';
                    $origenClass = 'orig-web';
                } else {
                    $origenLabel = '🏥 Consultorio';
                    $origenClass = 'orig-cons';
                }

                $capturaFmt = $appointment->created_at
                    ? \Carbon\Carbon::parse($appointment->created_at)->format('d/m/Y h:i A')
                    : 'N/A';

                $waAgenda = $this->getEstadoAgenda($appointment->whatscita_agenda);
                $waConfirma = $this->getEstadoConfirma($appointment->whatscita_confirma);
                $noteFull = trim((string) ($appointment->note ?? ''));

                $detailPayload = [
                    'paciente' => $contactName,
                    'expediente' => $expediente ?: 'Sin expediente',
                    'telefono' => $phone10,
                    'doctor' => $doctorFull,
                    'fecha' => $fechaFmt,
                    'hora' => $horaFmt,
                    'tipo' => $tipoLabel,
                    'tipo_id' => $tipoId,
                    'status' => $statusLabel,
                    'status_class' => $statusClass,
                    'asiste' => $asisteSi ? 'SI' : 'NO',
                    'origen' => $origenLabel,
                    'captura' => $capturaFmt,
                    'wa_agenda' => $waAgenda['label'],
                    'wa_agenda_class' => $waAgenda['class'],
                    'wa_confirma' => $waConfirma['label'],
                    'wa_confirma_class' => $waConfirma['class'],
                    'notas' => $noteFull !== '' ? $noteFull : 'Sin notas',
                ];

                $rowsPrepared[] = [
                    'num' => $num,
                    'tipo_id' => $tipoId,
                    'tipo_label' => $tipoLabel,
                    'fecha' => $fechaFmt,
                    'hora' => $horaFmt,
                    'paciente' => $contactName,
                    'initials' => $initials,
                    'expediente' => $expediente,
                    'is_primera_vez' => $isPrimeraVez,
                    'telefono' => $phone10,
                    'doctor_siglas' => $doctorSiglas,
                    'status_label' => $statusLabel,
                    'status_class' => $statusClass,
                    'asiste_si' => $asisteSi,
                    'origen_label' => $origenLabel,
                    'origen_class' => $origenClass,
                    'captura' => $capturaFmt,
                    'wa_agenda' => $waAgenda,
                    'wa_confirma' => $waConfirma,
                    'note_full' => $noteFull,
                    'json' => json_encode($detailPayload, JSON_UNESCAPED_UNICODE),
                ];
            }
        @endphp

        <!-- VISTA PC: Tabla Moderna Compacta -->
        <div class="d-none d-md-block ap-table-wrap">
            <div class="table-responsive">
                <table class="ap-table">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 44px;">#</th>
                            <th>Doctor / Origen</th>
                            <th>Fecha / Hora / Tipo</th>
                            <th>{{ $companyLabels['label_contact_name_singular'] }}</th>
                            <th>Estatus / Asistencia</th>
                            <th>WhatsApp <i class="bi bi-whatsapp whatsapp-green"></i></th>
                            <th class="text-right" style="width: 54px;">Ver</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            foreach ($rowsPrepared as $r) {
                                $isNoteRedundant = $r['is_primera_vez'] && strtoupper($r['note_full']) === 'PRIMERA VEZ';

                                echo '<tr>';
                                echo '<td class="text-center text-muted font-weight-bold">' . $r['num'] . '</td>';

                                echo '<td>';
                                echo '<div class="d-flex align-items-center flex-wrap" style="gap: 6px;">';
                                echo '<span class="font-weight-bold text-dark">' . e($r['doctor_siglas']) . '</span>';
                                echo '<span class="ap-badge ' . e($r['origen_class']) . '">' . e($r['origen_label']) . '</span>';
                                echo '</div>';
                                echo '<div class="ap-sub-meta"><i class="bi bi-calendar-plus"></i> ' . e($r['captura']) . '</div>';
                                echo '</td>';

                                echo '<td style="white-space: nowrap;">';
                                echo '<div class="font-weight-bold text-dark">' . e($r['fecha']) . '</div>';
                                echo '<div class="ap-sub-meta">';
                                echo '<span><i class="bi bi-clock"></i> ' . e($r['hora']) . '</span>';
                                echo '<span class="ap-badge tipo-' . $r['tipo_id'] . '">' . e($r['tipo_label']) . '</span>';
                                echo '</div>';
                                echo '</td>';

                                echo '<td>';
                                echo '<div class="d-flex align-items-start" style="gap: 10px;">';
                                echo '<span class="ap-avatar mt-1">' . e($r['initials']) . '</span>';
                                echo '<div style="min-width: 0;">';
                                echo '<a href="#" class="ap-name-link js-open-ap-detail" data-appointment="' . e($r['json']) . '">' . e($r['paciente']) . '</a>';
                                echo '<div class="ap-sub-meta">';
                                echo '<span><i class="bi bi-telephone"></i> ' . e($r['telefono']) . '</span>';
                                if ($r['is_primera_vez']) {
                                    echo '<span class="ap-badge st-primera">PRIMERA VEZ</span>';
                                }
                                echo '</div>';
                                if ($r['note_full'] !== '' && !$isNoteRedundant) {
                                    echo '<div class="ap-note-snippet" title="' . e($r['note_full']) . '">' . e(\Illuminate\Support\Str::limit($r['note_full'], 55, '...')) . '</div>';
                                }
                                echo '</div>';
                                echo '</div>';
                                echo '</td>';

                                echo '<td style="white-space: nowrap;">';
                                echo '<div class="mb-1"><span class="ap-badge ' . e($r['status_class']) . '">' . e($r['status_label']) . '</span></div>';
                                if ($r['asiste_si']) {
                                    echo '<div><span class="ap-badge asiste-si"><i class="bi bi-check-lg"></i> Asistió: SI</span></div>';
                                } else {
                                    echo '<div><span class="ap-badge asiste-no"><i class="bi bi-dash"></i> Asistió: NO</span></div>';
                                }
                                echo '</td>';

                                echo '<td>';
                                echo '<div class="ap-wa-stack">';
                                echo '<div class="ap-wa-row"><span>Cita:</span> <span class="badge ' . e($r['wa_agenda']['class']) . ' rounded-pill px-2 py-1">' . e($r['wa_agenda']['label']) . '</span></div>';
                                echo '<div class="ap-wa-row"><span>Rec:</span> <span class="badge ' . e($r['wa_confirma']['class']) . ' rounded-pill px-2 py-1">' . e($r['wa_confirma']['label']) . '</span></div>';
                                echo '</div>';
                                echo '</td>';

                                echo '<td class="text-right">';
                                echo '<button type="button" class="ap-icon-btn js-open-ap-detail" data-appointment="' . e($r['json']) . '" title="Ver detalle completo"><i class="bi bi-eye"></i></button>';
                                echo '</td>';

                                echo '</tr>';
                            }
                        @endphp
                    </tbody>
                </table>
            </div>
        </div>

        <!-- VISTA MÓVIL: Lista Táctil Edge-to-Edge Estilo App Nativa -->
        <div class="d-block d-md-none ap-mobile-list">
            @php
                foreach ($rowsPrepared as $r) {
                    echo '<div class="ap-mobile-item js-open-ap-detail" data-appointment="' . e($r['json']) . '">';
                    echo '<span class="ap-avatar ap-avatar-sm">' . e($r['initials']) . '</span>';
                    echo '<div style="min-width: 0; flex: 1;">';
                    echo '<div class="ap-mobile-title">' . $r['num'] . '.- ' . e($r['paciente']) . '</div>';
                    echo '<div class="ap-mobile-meta">';
                    echo '<span><i class="bi bi-person-badge"></i> ' . e($r['doctor_siglas']) . '</span>';
                    echo '<span><i class="bi bi-calendar3"></i> ' . e($r['fecha']) . ' · ' . e($r['hora']) . '</span>';
                    echo '</div>';
                    echo '<div class="ap-mobile-meta">';
                    echo '<span class="ap-badge tipo-' . $r['tipo_id'] . '">' . e($r['tipo_label']) . '</span>';
                    echo '<span class="ap-badge ' . e($r['status_class']) . '">' . e($r['status_label']) . '</span>';
                    if ($r['asiste_si']) {
                        echo '<span class="ap-badge asiste-si">Asistió</span>';
                    }
                    echo '</div>';
                    echo '</div>';
                    echo '<span class="ap-mobile-arrow"><i class="bi bi-chevron-right"></i></span>';
                    echo '</div>';
                }
            @endphp
        </div>

        <!-- Paginación Livewire -->
        <div class="ap-pagination-wrap">
            {{ $appointments->links('vendor.pagination.bootstrap-livewire') }}
        </div>
    @endif

    <!-- Modal / Ficha de Detalle de la Cita (PC y Móvil) -->
    <div id="apDetailOverlay" class="ap-detail-overlay" wire:ignore aria-hidden="true">
        <div class="ap-detail-sheet">
            <div class="ap-detail-header">
                <button type="button" class="ap-detail-back-btn js-close-ap-detail">
                    <i class="bi bi-arrow-left"></i> Atrás
                </button>
                <h4>Detalle de la Cita</h4>
                <button type="button" class="ap-detail-back-btn js-close-ap-detail" title="Cerrar" style="width: 34px; height: 34px; padding: 0; justify-content: center; border-radius: 50%;">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="ap-detail-body">
                <div class="ap-info-panel">
                    <div class="ap-field-block">
                        <div class="ap-field-label">Paciente</div>
                        <div class="ap-field-value" id="apDetPaciente"></div>
                    </div>
                    <div class="ap-field-block">
                        <div class="ap-field-label">Expediente / Teléfono</div>
                        <div class="ap-field-value" id="apDetExpTel"></div>
                    </div>
                    <div class="ap-field-block">
                        <div class="ap-field-label">Doctor</div>
                        <div class="ap-field-value" id="apDetDoctor"></div>
                    </div>
                    <div class="ap-field-block">
                        <div class="ap-field-label">Fecha y Hora</div>
                        <div class="ap-field-value" id="apDetFechaHora"></div>
                    </div>
                    <div class="ap-field-block">
                        <div class="ap-field-label">Tipo de Cita / Estatus / Asistencia</div>
                        <div class="ap-field-value d-flex flex-wrap align-items-center" style="gap: 6px;" id="apDetBadges"></div>
                    </div>
                    <div class="ap-field-block">
                        <div class="ap-field-label">Agendada Por / Fecha Captura</div>
                        <div class="ap-field-value" id="apDetOrigenCaptura"></div>
                    </div>
                    <div class="ap-field-block">
                        <div class="ap-field-label">Notas</div>
                        <div class="ap-field-value" id="apDetNotas"></div>
                    </div>
                </div>

                <!-- Notificaciones WhatsApp (PC: abierto | Móvil: Acordeón) -->
                <div class="mapp-acc ap-wa-acc" id="apDetWaAcc">
                    <button type="button" class="mapp-acc-trigger" data-mapp-acc-toggle aria-expanded="false">
                        <span class="d-inline-flex align-items-center">
                            <i class="bi bi-whatsapp whatsapp-green mr-2"></i>
                            <span>Notificaciones WhatsApp</span>
                        </span>
                        <span class="mapp-acc-chevron">
                            <i class="bi bi-chevron-down"></i>
                        </span>
                    </button>

                    <div class="mapp-acc-panel">
                        <div class="ap-field-label mb-2 ap-wa-desktop-title">
                            <i class="bi bi-whatsapp whatsapp-green mr-1"></i> Notificaciones WhatsApp
                        </div>
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <span class="text-sm font-weight-bold text-muted">Mensaje de Cita</span>
                            <span id="apDetWaAgenda"></span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-2">
                            <span class="text-sm font-weight-bold text-muted">Recordatorio</span>
                            <span id="apDetWaConfirma"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@section('js')
<script>
(function () {
    if (window.__apDetailBound) return;
    window.__apDetailBound = true;

    function escapeHtml(text) {
        return String(text === null || text === undefined ? '' : text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function closeApDetail() {
        var overlay = document.getElementById('apDetailOverlay');
        if (overlay) {
            overlay.classList.remove('open');
            overlay.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }
    }

    document.addEventListener('click', function (e) {
        var closeBtn = e.target.closest('.js-close-ap-detail');
        if (closeBtn) {
            e.preventDefault();
            closeApDetail();
            return;
        }

        var overlay = document.getElementById('apDetailOverlay');
        if (overlay && e.target === overlay) {
            closeApDetail();
            return;
        }

        var trigger = e.target.closest('.js-open-ap-detail');
        if (!trigger) return;
        e.preventDefault();

        try {
            var data = JSON.parse(trigger.getAttribute('data-appointment') || '{}');
            document.getElementById('apDetPaciente').textContent = data.paciente || 'N/A';
            document.getElementById('apDetExpTel').textContent = (data.expediente || 'Sin expediente') + ' · Tel: ' + (data.telefono || 'N/A');
            document.getElementById('apDetDoctor').textContent = data.doctor || 'Sin asignar';
            document.getElementById('apDetFechaHora').textContent = (data.fecha || '') + ' · ' + (data.hora || '');

            var asisteCls = data.asiste === 'SI' ? 'asiste-si' : 'asiste-no';
            var tipoCls = 'tipo-' + (data.tipo_id || 1);
            document.getElementById('apDetBadges').innerHTML =
                '<span class="ap-badge ' + escapeHtml(tipoCls) + '">' + escapeHtml(data.tipo || 'CITA') + '</span>' +
                '<span class="ap-badge ' + escapeHtml(data.status_class || 'st-agendada') + '">' + escapeHtml(data.status || '') + '</span>' +
                '<span class="ap-badge ' + asisteCls + '">Asistió: ' + escapeHtml(data.asiste || 'NO') + '</span>';

            document.getElementById('apDetOrigenCaptura').textContent = (data.origen || '') + ' · ' + (data.captura || 'N/A');
            document.getElementById('apDetNotas').textContent = data.notas || 'Sin notas';

            document.getElementById('apDetWaAgenda').innerHTML =
                '<span class="badge ' + escapeHtml(data.wa_agenda_class || 'badge-secondary') + ' rounded-pill px-3 py-1">' + escapeHtml(data.wa_agenda || 'N/A') + '</span>';
            document.getElementById('apDetWaConfirma').innerHTML =
                '<span class="badge ' + escapeHtml(data.wa_confirma_class || 'badge-secondary') + ' rounded-pill px-3 py-1">' + escapeHtml(data.wa_confirma || 'N/A') + '</span>';

            var waAcc = document.getElementById('apDetWaAcc');
            if (waAcc) {
                waAcc.classList.remove('is-open');
                var waTrigger = waAcc.querySelector('[data-mapp-acc-toggle]');
                if (waTrigger) waTrigger.setAttribute('aria-expanded', 'false');
            }

            if (overlay) {
                overlay.classList.add('open');
                overlay.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            }
        } catch (err) {
            console.error('Error abriendo detalle de cita:', err);
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeApDetail();
        }
    });
})();
</script>
@endsection