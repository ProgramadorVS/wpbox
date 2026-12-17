@php
    $companyIsMedico = (auth()->user()->company?->getGiroKey() ?? 'medico') === 'medico';

    $doctorsConfigMap = \App\Models\Doctor::activos()
        ->with(['horarios' => fn ($q) => $q->where('activo', 1)])
        ->get()
        ->mapWithKeys(function ($doc) {
            return [
                $doc->id => [
                    'duracion' => $doc->getDuracionMinutos(),
                    'maneja_vacunas' => (bool) $doc->maneja_vacunas,
                    'dias_vacunas' => $doc->getDiasVacunas(),
                    'horarios' => $doc->horarios->map(fn ($h) => [
                        'dia' => (int) $h->dia_semana,
                        'inicio' => substr((string) $h->hora_inicio, 0, 5),
                        'fin' => substr((string) $h->hora_fin, 0, 5),
                    ])->values()->all(),
                ],
            ];
        });
@endphp

<div>
    <style>
        .fc-custom-siglas {
            display: inline-flex;
            align-items: center;
            padding: 1px 5px;
            border-radius: 4px;
            font-size: 0.64rem;
            font-weight: 800;
            letter-spacing: 0.03em;
            background-color: rgba(15, 23, 42, 0.12);
            color: #0f172a;
            flex-shrink: 0;
            line-height: 1.2;
        }
        .fc-vac-prefix {
            display: inline-flex;
            align-items: center;
            padding: 1px 4px;
            border-radius: 4px;
            font-size: 0.62rem;
            font-weight: 800;
            color: #ffffff;
            flex-shrink: 0;
            line-height: 1.2;
        }
        .fc-ia-badge {
            display: inline-flex;
            align-items: center;
            gap: 2px;
            padding: 1px 5px;
            border-radius: 4px;
            font-size: 0.6rem;
            font-weight: 800;
            letter-spacing: 0.03em;
            background-color: #6f42c1;
            color: #ffffff;
            flex-shrink: 0;
            line-height: 1.2;
        }
        .fc-asiste-dot {
            width: 11px;
            height: 11px;
            min-width: 11px;
            border-radius: 50%;
            display: inline-block;
            box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.95);
            flex-shrink: 0;
            cursor: pointer;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .fc-asiste-dot:hover {
            transform: scale(1.32);
            box-shadow: 0 0 0 2px #ffffff, 0 0 0 4px rgba(15, 23, 42, 0.22);
        }
        .fc-asiste-dot.is-disabled {
            cursor: default;
            opacity: 0.65;
        }
        .fc-asiste-dot.is-disabled:hover {
            transform: none;
            box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.95);
        }
        .fc-list-siglas {
            display: inline-block;
            padding: 1px 6px;
            margin-right: 6px;
            border-radius: 5px;
            font-size: 0.68rem;
            font-weight: 800;
            letter-spacing: 0.03em;
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            vertical-align: middle;
        }
        .fc-list-ia-badge {
            display: inline-block;
            padding: 1px 6px;
            margin-right: 6px;
            border-radius: 5px;
            font-size: 0.66rem;
            font-weight: 800;
            letter-spacing: 0.03em;
            background-color: #6f42c1;
            color: #ffffff;
            vertical-align: middle;
        }
        /* Renglones ligeramente compactos manteniendo proporción exacta de FullCalendar */
        .fc .fc-timegrid-slot {
            height: 1.85em !important;
        }
        /* Horas fuera de turno / comida (businessHours nativo) */
        .fc .fc-non-business {
            background: repeating-linear-gradient(
                -45deg,
                rgba(148, 163, 184, 0.12),
                rgba(148, 163, 184, 0.12) 6px,
                rgba(226, 232, 240, 0.18) 6px,
                rgba(226, 232, 240, 0.18) 12px
            );
        }
        /* Días festivos, excepciones de reloj checador y Días sin Cita (Background Events) */
        .fc .fc-bg-event.fc-blocked-day-bg {
            background: repeating-linear-gradient(
                -45deg,
                rgba(239, 68, 68, 0.11),
                rgba(239, 68, 68, 0.11) 6px,
                rgba(254, 202, 202, 0.24) 6px,
                rgba(254, 202, 202, 0.24) 12px
            ) !important;
            opacity: 1 !important;
        }
        .fc .fc-bg-event.fc-blocked-day-bg .fc-event-title {
            font-size: 0.65rem;
            font-weight: 800;
            color: #b91c1c;
            padding: 3px 6px;
            opacity: 0.85;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        /* Barra compacta de selector de turno (Todo el día / Mañana / Tarde) */
        .cal-shift-bar {
            display: none;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 10px;
            padding-right: 4px;
        }
        .cal-shift-bar.visible {
            display: flex;
        }
        .cal-shift-label {
            font-size: 0.74rem;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .cal-shift-group {
            display: inline-flex;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 3px;
            gap: 3px;
        }
        .cal-shift-btn {
            border: none;
            background: transparent;
            color: #475569;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 5px 9px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.15s ease;
            white-space: nowrap;
        }
        .cal-shift-btn:hover {
            color: #0f172a;
        }
        .cal-shift-btn.active {
            background: #ffffff;
            color: #00a884;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.1);
        }
        /* Estilo limpio de fila Todo el día (Vacunas) */
        .fc .fc-timegrid-axis-cushion {
            font-size: 0.6rem !important;
            font-weight: 800;
            color: #6d28d9;
            text-transform: uppercase;
            white-space: nowrap;
            letter-spacing: -0.02em;
            padding: 2px 4px !important;
            max-width: none !important;
            text-align: center;
        }
        .fc-daygrid-day-frame.has-vac-add-btn {
            padding-top: 28px !important;
        }
        .fc-allday-add-btn {
            position: absolute;
            top: 4px;
            right: 4px;
            z-index: 12;
            font-size: 0.7rem !important;
            font-weight: 700 !important;
            padding: 2px 8px !important;
            border-radius: 999px !important;
            background: #7c3aed !important;
            border-color: #7c3aed !important;
            color: #ffffff !important;
            box-shadow: 0 2px 6px rgba(124, 58, 237, 0.28);
            line-height: 1.25 !important;
        }
        .fc-allday-add-btn:hover {
            background: #6d28d9 !important;
        }
        /* Botones "+" en cada slot horario (izquierda y derecha, fijos sin brinco al pasar el mouse) */
        .day-slot-button {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.18s ease;
            position: absolute;
            top: 50%;
            transform: translateY(-50%) !important;
            z-index: 10;
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            margin: 0 !important;
        }
        .day-slot-button.is-left {
            left: 6px;
            right: auto;
        }
        .day-slot-button.is-right {
            right: 6px;
            left: auto;
        }
        .day-slot-button:hover,
        .day-slot-button:focus,
        .day-slot-button:active {
            transform: translateY(-50%) !important;
            box-shadow: none !important;
        }
        .day-slot-button.is-visible {
            opacity: 1;
            pointer-events: auto;
        }
        .day-slot-button.is-blocked {
            cursor: not-allowed;
        }

        /* Acordeón de Estado/Notificaciones dentro del modal: en PC siempre desplegado */
        .cal-status-acc > .mapp-acc-trigger {
            display: none;
        }
        .cal-status-acc > .mapp-acc-panel {
            display: block;
            padding: 0;
            border-top: none;
        }

        @media (max-width: 767.98px) {
            .fc-custom-siglas,
            .fc-vac-prefix,
            .fc-ia-badge {
                font-size: 0.56rem;
                padding: 1px 3px;
            }
            .fc-asiste-dot {
                width: 9px;
                height: 9px;
                min-width: 9px;
            }
            .fc .fc-timegrid-axis-cushion {
                font-size: 0.54rem !important;
                padding: 2px !important;
            }
            .cal-shift-bar {
                justify-content: center;
                padding: 6px 10px 4px 10px;
                margin-bottom: 0;
                background: #ffffff;
                border-bottom: 1px solid #f1f5f9;
            }
            .cal-shift-label {
                display: none;
            }
            .cal-shift-group {
                width: 100%;
                justify-content: space-between;
            }
            .cal-shift-btn {
                flex: 1;
                text-align: center;
                padding: 5px 6px;
                font-size: 0.69rem;
            }
            .fc-daygrid-day-frame.has-vac-add-btn {
                padding-top: 30px !important;
            }
            .fc-allday-add-btn {
                font-size: 0.66rem !important;
                padding: 2px 8px !important;
            }
            /* En móvil, colapsar Estado y Notificaciones en acordeón limpio */
            .cal-status-acc .status-header {
                display: none;
            }
            .cal-status-acc > .mapp-acc-trigger {
                display: flex;
                background: #f1f5f9;
                padding: 10px 14px;
                font-size: 0.78rem;
                color: #334155;
            }
            .cal-status-acc > .mapp-acc-panel {
                display: none;
                padding: 0;
                border-top: 1px solid #e2e8f0;
            }
            .cal-status-acc.is-open > .mapp-acc-panel {
                display: block;
            }
        }
    </style>

    <!-- Selector rápido de turno (solo visible en Día/Semana cuando hay 2 turnos) -->
    <div id="calendarShiftBar" class="cal-shift-bar">
        <span class="cal-shift-label"><i class="bi bi-clock mr-1"></i>Ver turno:</span>
        <div class="cal-shift-group" id="calendarShiftGroup">
            <button type="button" class="cal-shift-btn active" data-shift="all">Todo el día</button>
            <button type="button" class="cal-shift-btn" data-shift="morning" id="shiftBtnMorning">Mañana</button>
            <button type="button" class="cal-shift-btn" data-shift="afternoon" id="shiftBtnAfternoon">Tarde</button>
        </div>
    </div>

    <div class="calendar-container">
        <div id="calendar"></div>
    </div>

    <!-- Botón flotante para actualizar -->
    <button id="refreshButton" class="refresh-btn" title="Actualizar calendario">
        <i class="fas fa-sync-alt"></i> Actualizar
    </button>

    <!-- Modal para detalles de cita -->
    <div id="appointmentModal" class="modal2">
        <div class="modal2-content">
            <div class="modal2-header">
                <h2 id="modalTitle">
                    <i class="bi bi-calendar2-check" style="color: #00a884;"></i>
                    Detalles de la Cita
                </h2>
                <span class="close">&times;</span>
            </div>

            <div class="modal2-body">
                <!-- Información principal -->
                <div class="info-card">
                    <div class="info-row">
                        <div class="info-label">
                            <i class="bi bi-person-check icon-user"></i>
                            {{ Str::title($companyLabels['label_responsable_name_singular']) }}:
                        </div>
                        <div class="info-value" id="modalDoctor"></div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">
                            <i class="bi bi-person icon-user"></i>
                            {{ Str::title($companyLabels['label_contact_name_singular']) }}:
                        </div>
                        <div class="info-value" id="modalPatient"></div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">
                            <i class="bi bi-telephone icon-phone"></i>
                            Teléfono:
                        </div>
                        <div class="info-value" id="modalPhone"></div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">
                            <i class="bi bi-calendar3 icon-calendar"></i>
                            Fecha:
                        </div>
                        <div class="info-value" id="modalDate"></div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">
                            <i class="bi bi-clock icon-clock"></i>
                            Hora:
                        </div>
                        <div class="info-value" id="modalTime"></div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">
                            <i class="bi bi-prescription2"></i>
                            Tipo de Cita:
                        </div>
                        <div class="info-value" id="modalTipoCitaText"></div>
                    </div>

                    <!-- Identificador de Origen (Consultorio vs IA Gemini) -->
                    <div class="info-row">
                        <div class="info-label">
                            <i class="bi bi-cpu"></i>
                            Agendada por:
                        </div>
                        <div class="info-value" id="modalOrigenCita"></div>
                    </div>

                    <!-- Fecha y Hora en que se realizó el registro -->
                    <div class="info-row">
                        <div class="info-label">
                            <i class="bi bi-calendar-plus"></i>
                            Fecha Captura:
                        </div>
                        <div class="info-value" id="modalCreatedAt"></div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">
                            <i class="bi bi-journal-text icon-notes"></i>
                            Notas:
                        </div>
                        <div class="info-value" id="modalNotes"></div>
                    </div>
                </div>

                <!-- Estado y notificaciones (PC: abierto | Móvil: acordeón nativo) -->
                <div class="status-section mapp-acc cal-status-acc" id="modalStatusAcc">
                    <div class="status-header">
                        <i class="bi bi-activity mr-1"></i>
                        Estado de la Cita y Notificaciones
                    </div>

                    <button type="button" class="mapp-acc-trigger" data-mapp-acc-toggle aria-expanded="false">
                        <span class="d-inline-flex align-items-center">
                            <i class="bi bi-whatsapp whatsapp-green mr-2"></i>
                            <span>Estado y Notificaciones WhatsApp</span>
                        </span>
                        <span class="mapp-acc-chevron">
                            <i class="bi bi-chevron-down"></i>
                        </span>
                    </button>

                    <div class="mapp-acc-panel">
                        <div class="status-item">
                            <div class="status-label">
                                <i class="bi bi-circle-fill status-indicator"></i>
                                Status Cita:
                            </div>
                            <div>
                                <span id="modalStatus"></span>
                            </div>
                        </div>

                        <div class="status-item">
                            <div class="status-label">
                                <i class="bi bi-whatsapp whatsapp-green"></i>
                                Cita:
                            </div>
                            <div>
                                <span id="modalCita"></span>
                            </div>
                        </div>

                        <div class="status-item">
                            <div class="status-label">
                                <i class="bi bi-whatsapp whatsapp-green"></i>
                                Recordatorio:
                            </div>
                            <div>
                                <span id="modalRecordatorio"></span>
                            </div>
                        </div>

                        <div class="status-item">
                            <div class="status-label">
                                <i class="bi bi-whatsapp whatsapp-green"></i>
                                Confirmación:
                            </div>
                            <div>
                                <span id="modalConfirmacion"></span>
                            </div>
                        </div>

                        <div class="status-item">
                            <div class="status-label">
                                <i class="bi bi-whatsapp whatsapp-green"></i>
                                Cancelación:
                            </div>
                            <div>
                                <span id="modalCancelacion"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer con botones -->
            <div class="modal2-footer">
                <div style="flex: 1; text-align: left;">
                    <button id="asisteToggleBtn" class="btn btn-danger">
                        <i class="bi bi-x-circle"></i>
                        ASISTE (NO)
                    </button>
                </div>
                <button id="editarAppointmentBtn" class="btn btn-primary">
                    <i class="bi bi-pencil-square"></i>
                    Editar cita
                </button>
                <button id="cerrarAppointmentBtn" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i>
                    Cerrar
                </button>
            </div>
        </div>
    </div>

</div>

@section('js')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/es.min.js"></script>

<script>
    var calendar;
    window.diasSinCita = @json($diasSinCita ?? []);
    window.companyIsMedico = @json($companyIsMedico);
    window.doctorsConfig = @json($doctorsConfigMap);

    function calcGcd(a, b) {
        a = Math.abs(Math.round(a));
        b = Math.abs(Math.round(b));
        while (b !== 0) {
            var t = b;
            b = a % b;
            a = t;
        }
        return a || 20;
    }

    function minutesToDurationStr(mins) {
        var total = Math.max(5, Number(mins) || 20);
        var hh = String(Math.floor(total / 60)).padStart(2, '0');
        var mm = String(total % 60).padStart(2, '0');
        return hh + ':' + mm + ':00';
    }

    function hhmmToMinutes(str) {
        var parts = String(str || '00:00').substring(0, 5).split(':').map(Number);
        return ((parts[0] || 0) * 60) + (parts[1] || 0);
    }

    function minutesToTimeStr(mins) {
        var clamped = Math.max(0, Math.min(24 * 60, mins));
        var hh = String(Math.floor(clamped / 60)).padStart(2, '0');
        var mm = String(clamped % 60).padStart(2, '0');
        return hh + ':' + mm + ':00';
    }

    function minutesToHHMM(mins) {
        var clamped = Math.max(0, Math.min(24 * 60, mins));
        var hh = String(Math.floor(clamped / 60)).padStart(2, '0');
        var mm = String(clamped % 60).padStart(2, '0');
        return hh + ':' + mm;
    }

    function mergeTimeIntervals(intervals) {
        if (!Array.isArray(intervals) || intervals.length === 0) return [];
        var sorted = intervals
            .map(function (it) { return { inicio: Number(it.inicio), fin: Number(it.fin) }; })
            .filter(function (it) { return it.fin > it.inicio; })
            .sort(function (a, b) { return a.inicio - b.inicio; });

        if (sorted.length === 0) return [];
        var merged = [sorted[0]];
        for (var i = 1; i < sorted.length; i++) {
            var prev = merged[merged.length - 1];
            var cur = sorted[i];
            if (cur.inicio <= prev.fin) {
                prev.fin = Math.max(prev.fin, cur.fin);
            } else {
                merged.push(cur);
            }
        }
        return merged;
    }

    function getSelectedDoctorConfigs(doctorFilterEl) {
        var selectedId = doctorFilterEl ? String(doctorFilterEl.value || '') : '';
        var map = window.doctorsConfig || {};

        if (selectedId && map[selectedId]) {
            return [map[selectedId]];
        }
        return Object.values(map);
    }

    function getActiveSlotMinutes(doctorFilterEl) {
        var configs = getSelectedDoctorConfigs(doctorFilterEl);
        var values = configs
            .map(function (c) { return Number(c.duracion) || 20; })
            .filter(function (v) { return v > 0; });

        if (values.length === 0) return 20;
        if (values.length === 1) return values[0];

        return values.reduce(function (acc, val) {
            return calcGcd(acc, val);
        });
    }

    function getActiveHandlesVaccines(doctorFilterEl) {
        if (!window.companyIsMedico) return false;
        var configs = getSelectedDoctorConfigs(doctorFilterEl);
        if (configs.length === 0) return true;
        return configs.some(function (c) { return !!c.maneja_vacunas; });
    }

    function isDayVaccinesEnabled(dayOfWeek, doctorFilterEl) {
        if (!window.companyIsMedico) return false;
        var configs = getSelectedDoctorConfigs(doctorFilterEl);
        if (configs.length === 0) return false;
        var targetDay = Number(dayOfWeek);
        return configs.some(function (c) {
            if (!c.maneja_vacunas) return false;
            var dias = Array.isArray(c.dias_vacunas)
                ? c.dias_vacunas.map(Number)
                : Object.values(c.dias_vacunas || {}).map(Number);
            return dias.indexOf(targetDay) !== -1;
        });
    }

    function getActiveScheduleMeta(doctorFilterEl) {
        var configs = getSelectedDoctorConfigs(doctorFilterEl);
        var allShifts = [];
        var anyDoctorWithoutSchedule = false;

        configs.forEach(function (c) {
            if (Array.isArray(c.horarios) && c.horarios.length > 0) {
                c.horarios.forEach(function (h) { allShifts.push(h); });
            } else {
                anyDoctorWithoutSchedule = true;
            }
        });

        if (allShifts.length === 0) {
            return {
                hasSchedule: false,
                slotMinTime: '10:00:00',
                slotMaxTime: '20:00:00',
                businessHours: false,
                shiftsByDay: {}
            };
        }

        var minMin = 24 * 60;
        var maxMin = 0;
        var businessHours = [];
        var shiftsByDay = {};

        allShifts.forEach(function (h) {
            var iniM = hhmmToMinutes(h.inicio);
            var finM = hhmmToMinutes(h.fin);
            if (iniM < minMin) minMin = iniM;
            if (finM > maxMin) maxMin = finM;

            businessHours.push({
                daysOfWeek: [Number(h.dia)],
                startTime: h.inicio,
                endTime: h.fin
            });

            var dKey = Number(h.dia);
            if (!shiftsByDay[dKey]) shiftsByDay[dKey] = [];
            shiftsByDay[dKey].push({ inicio: iniM, fin: finM });
        });

        return {
            hasSchedule: !anyDoctorWithoutSchedule,
            slotMinTime: minutesToTimeStr(minMin),
            slotMaxTime: minutesToTimeStr(maxMin),
            businessHours: businessHours,
            shiftsByDay: shiftsByDay
        };
    }

    function buildBlockedBackgroundEvents(doctorFilterEl) {
        if (!Array.isArray(window.diasSinCita) || window.diasSinCita.length === 0) {
            return [];
        }

        var selectedDoctorId = (doctorFilterEl && doctorFilterEl.value && doctorFilterEl.value !== 'all')
            ? Number(doctorFilterEl.value)
            : null;
        var activeDoctorIds = Object.keys(window.doctorsConfig || {}).map(Number);

        var relevant = window.diasSinCita.filter(function (b) {
            if (!b || !b.fecha) return false;
            var docId = b.doctor_id ? Number(b.doctor_id) : null;
            if (selectedDoctorId) {
                return docId === null || docId === selectedDoctorId;
            }
            return true;
        });

        var grouped = {};
        relevant.forEach(function (b) {
            var dateStr = String(b.fecha).substring(0, 10);
            var isFullDay = Boolean(b.todo_el_dia);
            var ini = isFullDay ? '00:00' : String(b.hora_inicio || '00:00').substring(0, 5);
            var fin = isFullDay ? '23:59' : String(b.hora_fin || '23:59').substring(0, 5);
            var key = dateStr + '|' + (isFullDay ? 'FULL' : (ini + '-' + fin));

            if (!grouped[key]) {
                grouped[key] = {
                    dateStr: dateStr,
                    isFullDay: isFullDay,
                    ini: ini,
                    fin: fin,
                    motivo: String(b.motivo || 'DÍA SIN CITA').trim(),
                    hasGlobal: false,
                    doctorIds: {}
                };
            }

            if (!b.doctor_id) {
                grouped[key].hasGlobal = true;
            } else {
                grouped[key].doctorIds[Number(b.doctor_id)] = true;
            }
        });

        var bgEvents = [];
        Object.keys(grouped).forEach(function (key) {
            var item = grouped[key];

            if (!selectedDoctorId && !item.hasGlobal && activeDoctorIds.length > 0) {
                var coversAll = activeDoctorIds.every(function (id) {
                    return !!item.doctorIds[id];
                });
                if (!coversAll) return;
            }

            var ev = {
                id: 'blocked-bg-' + key,
                title: item.motivo,
                display: 'background',
                classNames: ['fc-blocked-day-bg']
            };

            if (item.isFullDay) {
                ev.start = item.dateStr;
                ev.allDay = true;
            } else {
                ev.start = item.dateStr + 'T' + item.ini + ':00';
                ev.end = item.dateStr + 'T' + item.fin + ':00';
                ev.allDay = false;
            }

            bgEvents.push(ev);
        });

        return bgEvents;
    }

    function getEventThemePalette(event) {
        var tipocita = Number(event.extendedProps?.tipocita || 1);
        var statusId = Number(event.extendedProps?.status_id || 1);
        var rawColor = String(event.backgroundColor || event.borderColor || '').toLowerCase();

        if (tipocita === 2) {
            return { bg: '#f5f3ff', border: '#ddd6fe', dot: '#7c3aed', text: '#4c1d95', prefix: 'AL' };
        }
        if (tipocita === 3) {
            return { bg: '#fdf4ff', border: '#f5d0fe', dot: '#d946ef', text: '#701a75', prefix: 'AC' };
        }
        if (tipocita === 4) {
            return { bg: '#f0fdfa', border: '#99f6e4', dot: '#0d9488', text: '#115e59', prefix: 'OR' };
        }

        if (rawColor.includes('f4c93c')) {
            return { bg: '#fefce8', border: '#fde047', dot: '#eab308', text: '#713f12', prefix: '' };
        }

        switch (statusId) {
            case 2:
                return { bg: '#ecfdf5', border: '#a7f3d0', dot: '#10b981', text: '#064e3b', prefix: '' };
            case 3:
                return { bg: '#fef2f2', border: '#fecaca', dot: '#ef4444', text: '#7f1d1d', prefix: '' };
            case 1:
            default:
                return { bg: '#eff6ff', border: '#bfdbfe', dot: '#2563eb', text: '#1e3a8a', prefix: '' };
        }
    }

    /**
     * Resuelve el color e interactividad de la bolita de asistencia (independiente del estatus/fondo):
     * - Cancelada (status_id=3): gris, no interactiva
     * - Asistió (asiste=1): verde (#16a34a)
     * - Pendiente a tiempo (asiste=0, futura/en curso): azul (#2563eb)
     * - Vencida sin asistir (asiste=0, pasada): rojo (#dc2626)
     */
    function getAttendanceDotMeta(event) {
        var statusId = Number(event.extendedProps?.status_id || 1);
        var asiste = Number(event.extendedProps?.asiste || 0);
        var tipocita = Number(event.extendedProps?.tipocita || 1);

        if (statusId === 3) {
            return {
                color: '#94a3b8',
                title: 'Cita cancelada',
                canToggle: false,
                label: 'Cancelada'
            };
        }

        if (asiste === 1) {
            return {
                color: '#16a34a',
                title: 'Asistió — clic para cambiar a No asistió',
                canToggle: true,
                label: 'Asistió'
            };
        }

        var now = new Date();
        var today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
        var start = event.start ? new Date(event.start) : null;
        var isPast = false;

        if (start) {
            if (tipocita > 1) {
                var evDay = new Date(start.getFullYear(), start.getMonth(), start.getDate());
                isPast = evDay < today;
            } else {
                isPast = start.getTime() < now.getTime();
            }
        }

        if (isPast) {
            return {
                color: '#dc2626',
                title: 'No asistió (cita transcurrida) — clic para marcar Asistió',
                canToggle: true,
                label: 'No asistió'
            };
        }

        return {
            color: '#2563eb',
            title: 'Pendiente de asistencia — clic para marcar Asistió',
            canToggle: true,
            label: 'Pendiente'
        };
    }

    /**
     * Actualiza el estado de asistencia en memoria sin recargar el calendario ni perder la posición del scroll.
     */
    function applyAsisteUpdateInPlace(eventId, newAsiste) {
        if (!calendar) return;
        var idStr = String(eventId);
        var fcEvent = calendar.getEventById(idStr);
        if (!fcEvent) return;

        var scrollY = window.scrollY;
        fcEvent.setExtendedProp('asiste', Number(newAsiste));

        var dotMeta = getAttendanceDotMeta(fcEvent);
        document.querySelectorAll('.fc-asiste-dot[data-event-id="' + idStr + '"]').forEach(function (dotEl) {
            dotEl.style.backgroundColor = dotMeta.color;
            dotEl.title = dotMeta.title;
        });

        if (window.scrollY !== scrollY) {
            window.scrollTo({ top: scrollY, behavior: 'instant' });
        }
    }

    function confirmAndToggleAsisteFromDot(event) {
        var statusId = Number(event.extendedProps?.status_id || 1);
        if (statusId === 3) {
            return;
        }

        var idCita = Number(event.id);
        var asisteActual = Number(event.extendedProps?.asiste || 0);
        var paciente = event.extendedProps?.contact_name || event.title || 'el paciente';

        var title = asisteActual === 1
            ? 'Cambiar asistencia a NO ASISTIÓ'
            : 'Confirmar asistencia';
        var text = asisteActual === 1
            ? '¿Deseas cambiar el estatus de ' + paciente + ' de ASISTIÓ a NO ASISTIÓ?'
            : '¿Confirmas que ' + paciente + ' SÍ ASISTIÓ a su cita?';
        var confirmText = asisteActual === 1 ? 'Sí, marcar NO asistió' : 'Sí, marcar ASISTIÓ';

        var runToggle = function () {
            var tokenMeta = document.querySelector('meta[name="csrf-token"]');
            var token = tokenMeta ? tokenMeta.getAttribute('content') : '{{ csrf_token() }}';

            fetch('{{ url("calendario/toggle-asiste") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({ id: idCita })
            })
            .then(function (resp) {
                return resp.json().then(function (data) { return { status: resp.status, body: data }; });
            })
            .then(function (result) {
                if (result.status >= 200 && result.status < 300) {
                    var newAsiste = Number((result.body && result.body.asiste) || 0);
                    applyAsisteUpdateInPlace(idCita, newAsiste);
                } else {
                    var msg = (result.body && result.body.error) || 'Error al actualizar asistencia';
                    if (typeof window.sysAlert === 'function') {
                        window.sysAlert(msg, 'error');
                    }
                }
            })
            .catch(function (err) {
                console.error('Error toggling asiste from dot:', err);
                if (typeof window.sysAlert === 'function') {
                    window.sysAlert('Error de red al intentar actualizar la asistencia', 'error');
                }
            });
        };

        if (typeof window.sysConfirm === 'function') {
            window.sysConfirm({
                title: title,
                text: text,
                icon: 'question',
                confirmText: confirmText
            }).then(function (confirmed) {
                if (confirmed) {
                    runToggle();
                }
            });
        } else if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: title,
                text: text,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: confirmText,
                cancelButtonText: 'Cancelar'
            }).then(function (res) {
                if (res.isConfirmed) {
                    runToggle();
                }
            });
        } else if (confirm(text)) {
            runToggle();
        }
    }

    (function () {
        if (!window.Livewire) return;

        try {
            const originalEmit = Livewire.emit.bind(Livewire);
            Livewire.emit = function(eventName, payload) {
                if (eventName === 'toggle-asiste' && (typeof payload === 'number' || typeof payload === 'string')) {
                    payload = { id: Number(payload) };
                }
                return originalEmit(eventName, payload);
            };

            if (typeof Livewire.dispatch === 'function') {
                const originalDispatch = Livewire.dispatch.bind(Livewire);
                Livewire.dispatch = function(eventName, payload) {
                    if (eventName === 'toggle-asiste' && (typeof payload === 'number' || typeof payload === 'string')) {
                        payload = { id: Number(payload) };
                    }
                    return originalDispatch(eventName, payload);
                };
            }
        } catch (e) {
            console.warn('Livewire guard setup failed:', e);
        }
    })();

    document.addEventListener('DOMContentLoaded', function () {
        var calendarEl = document.getElementById('calendar');
        var modal = document.getElementById('appointmentModal');
        var span = document.getElementsByClassName("close")[0];
        var refreshButton = document.getElementById('refreshButton');
        var doctorFilter = document.getElementById('doctor-filter');
        var shiftBarEl = document.getElementById('calendarShiftBar');
        var shiftGroupEl = document.getElementById('calendarShiftGroup');
        var shiftBtnMorning = document.getElementById('shiftBtnMorning');
        var shiftBtnAfternoon = document.getElementById('shiftBtnAfternoon');

        var autoRefreshOnNavigation = false;
        var activeShiftMode = 'all';
        var lastAppliedMin = null;
        var lastAppliedMax = null;

        var initialSlotMinutes = getActiveSlotMinutes(doctorFilter);
        var initialLabelMinutes = initialSlotMinutes < 10 ? 15 : initialSlotMinutes;
        var initialSchedule = getActiveScheduleMeta(doctorFilter);
        var initialHandlesVaccines = getActiveHandlesVaccines(doctorFilter);

        function getMergedBlocksForCurrentView() {
            var sched = getActiveScheduleMeta(doctorFilter);
            if (!sched.hasSchedule || !calendar || !calendar.view) {
                return { sched: sched, blocks: [] };
            }

            var viewType = calendar.view.type;
            var intervals = [];

            if (viewType === 'timeGridDay') {
                var dayNum = calendar.view.currentStart.getDay();
                intervals = sched.shiftsByDay[dayNum] || [];
            } else if (viewType === 'timeGridWeek') {
                Object.values(sched.shiftsByDay).forEach(function (list) {
                    list.forEach(function (it) { intervals.push(it); });
                });
            }

            return {
                sched: sched,
                blocks: mergeTimeIntervals(intervals)
            };
        }

        function updateShiftBarUI(blocks) {
            if (!shiftBarEl || !calendar || !calendar.view) return;
            var viewType = calendar.view.type;
            var isTimeGrid = (viewType === 'timeGridDay' || viewType === 'timeGridWeek');

            if (!isTimeGrid || blocks.length < 2) {
                activeShiftMode = 'all';
                shiftBarEl.classList.remove('visible');
                return;
            }

            var b1 = blocks[0];
            var b2 = { inicio: blocks[1].inicio, fin: blocks[blocks.length - 1].fin };
            var isCompact = window.innerWidth < 768;

            if (shiftBtnMorning) {
                shiftBtnMorning.textContent = isCompact
                    ? 'Mañana'
                    : 'Mañana (' + minutesToHHMM(b1.inicio) + ' - ' + minutesToHHMM(b1.fin) + ')';
            }
            if (shiftBtnAfternoon) {
                shiftBtnAfternoon.textContent = isCompact
                    ? 'Tarde'
                    : 'Tarde (' + minutesToHHMM(b2.inicio) + ' - ' + minutesToHHMM(b2.fin) + ')';
            }

            shiftBarEl.querySelectorAll('.cal-shift-btn').forEach(function (btn) {
                btn.classList.toggle('active', btn.dataset.shift === activeShiftMode);
            });

            shiftBarEl.classList.add('visible');
        }

        function applyViewTimeRange() {
            if (!calendar || !calendar.view) return;
            var viewType = calendar.view.type;

            if (viewType !== 'timeGridDay' && viewType !== 'timeGridWeek') {
                if (shiftBarEl) shiftBarEl.classList.remove('visible');
                return;
            }

            var info = getMergedBlocksForCurrentView();
            var sched = info.sched;
            var blocks = info.blocks;

            updateShiftBarUI(blocks);

            var targetMin = sched.slotMinTime;
            var targetMax = sched.slotMaxTime;

            if (blocks.length === 1) {
                targetMin = minutesToTimeStr(blocks[0].inicio);
                targetMax = minutesToTimeStr(blocks[0].fin);
            } else if (blocks.length >= 2) {
                var b1 = blocks[0];
                var b2 = { inicio: blocks[1].inicio, fin: blocks[blocks.length - 1].fin };

                if (activeShiftMode === 'morning') {
                    targetMin = minutesToTimeStr(b1.inicio);
                    targetMax = minutesToTimeStr(b1.fin);
                } else if (activeShiftMode === 'afternoon') {
                    targetMin = minutesToTimeStr(b2.inicio);
                    targetMax = minutesToTimeStr(b2.fin);
                } else {
                    targetMin = minutesToTimeStr(b1.inicio);
                    targetMax = minutesToTimeStr(b2.fin);
                }
            }

            if (targetMin !== lastAppliedMin || targetMax !== lastAppliedMax) {
                lastAppliedMin = targetMin;
                lastAppliedMax = targetMax;
                calendar.batchRendering(function () {
                    calendar.setOption('slotMinTime', targetMin);
                    calendar.setOption('slotMaxTime', targetMax);
                });
            }

            if (viewType === 'timeGridDay') {
                setTimeout(addDayViewButtons, 150);
            }
        }

        function applyCalendarDoctorConfig() {
            if (!calendar) return;
            var mins = getActiveSlotMinutes(doctorFilter);
            var labelMins = mins < 10 ? 15 : mins;
            var sched = getActiveScheduleMeta(doctorFilter);
            var handlesVac = getActiveHandlesVaccines(doctorFilter);

            activeShiftMode = 'all';
            lastAppliedMin = null;
            lastAppliedMax = null;

            calendar.batchRendering(function () {
                calendar.setOption('slotDuration', minutesToDurationStr(mins));
                calendar.setOption('slotLabelInterval', minutesToDurationStr(labelMins));
                calendar.setOption('businessHours', sched.businessHours);
                calendar.setOption('allDaySlot', handlesVac);
            });

            applyViewTimeRange();
        }

        if (shiftGroupEl) {
            shiftGroupEl.addEventListener('click', function (e) {
                var btn = e.target.closest('.cal-shift-btn');
                if (!btn) return;
                var nextMode = btn.dataset.shift || 'all';
                if (nextMode === activeShiftMode) return;
                activeShiftMode = nextMode;
                applyViewTimeRange();
                if (calendar && calendar.view && calendar.view.type === 'timeGridDay') {
                    setTimeout(addDayViewButtons, 80);
                }
            });
        }

        calendar = new FullCalendar.Calendar(calendarEl, {
            locale: 'es',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek',
            },

            initialView: window.innerWidth < 768 ? 'timeGridDay' : 'dayGridMonth',

            views: {
                dayGridMonth: {
                    dayMaxEvents: 6
                },
                timeGridWeek: {
                    dayMaxEvents: 3
                },
                timeGridDay: {
                    dayMaxEvents: 4
                },
                listWeek: {
                    displayEventEnd: window.innerWidth >= 768
                }
            },

            eventClassNames: function(arg) {
                if (arg.event.display === 'background') return [];
                var tipocita = Number(arg.event.extendedProps.tipocita || 1);
                if (tipocita === 2) return ['hide-time', 'vac-alergoide'];
                if (tipocita === 3) return ['hide-time', 'vac-acuosa'];
                if (tipocita === 4) return ['hide-time', 'vac-oral'];
                if (tipocita > 1) return ['hide-time'];
                return [];
            },

            eventTimeFormat: {
                hour: '2-digit',
                minute: '2-digit',
                hour12: false
            },

            eventContent: function(arg) {
                if (arg.event.display === 'background') {
                    return;
                }
                if (arg.view.type === 'listWeek') {
                    return;
                }

                var theme = getEventThemePalette(arg.event);
                var dotMeta = getAttendanceDotMeta(arg.event);
                var tipocita = Number(arg.event.extendedProps.tipocita || 1);
                var origenRegistro = Number(arg.event.extendedProps.origen_registro || 0);
                var isVacuna = tipocita > 1;
                var isTimeGrid = (arg.view.type === 'timeGridWeek' || arg.view.type === 'timeGridDay');

                var isAllDoctors = !doctorFilter || !doctorFilter.value;
                var doctorSiglas = arg.event.extendedProps.doctor_siglas || '';
                var safeSiglas = String(doctorSiglas).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
                var siglasHtml = (isAllDoctors && safeSiglas)
                    ? '<span class="fc-custom-siglas">' + safeSiglas + '</span>'
                    : '';

                var vacPrefixHtml = (isVacuna && theme.prefix)
                    ? '<span class="fc-vac-prefix" style="background-color:' + theme.dot + ';">' + theme.prefix + '</span>'
                    : '';

                var iaBadgeHtml = (origenRegistro === 2)
                    ? '<span class="fc-ia-badge" title="Agendada por IA Gemini (WhatsApp)">IA</span>'
                    : '';

                var timeHtml = (!isVacuna && !isTimeGrid && arg.timeText)
                    ? '<span class="fc-custom-time" style="color:' + theme.text + ';">' + arg.timeText + '</span>'
                    : '';

                var statusMap = { 1: 'Agendada', 2: 'Confirmada', 3: 'Cancelada' };
                var statusText = statusMap[Number(arg.event.extendedProps.status_id)] || '';
                var horaTooltip = isVacuna ? 'Todo el día' : (arg.timeText || '');
                var paciente = arg.event.extendedProps.contact_name || arg.event.title;
                var doctorName = arg.event.extendedProps.doctor_name || '';
                var tipoText = arg.event.extendedProps.tipocitaText || 'NORMAL';
                var nota = arg.event.extendedProps.note ? '\nNota: ' + arg.event.extendedProps.note : '';

                var tooltipText = paciente
                    + (doctorName ? '\n{{ Str::title($companyLabels["label_responsable_name_singular"] ?? "Doctor") }}: ' + doctorName : '')
                    + (horaTooltip ? '\nHora: ' + horaTooltip : '')
                    + '\nTipo: ' + tipoText
                    + (statusText ? '\nEstatus: ' + statusText : '')
                    + '\nAsistencia: ' + dotMeta.label
                    + (origenRegistro === 2 ? '\nOrigen: IA Gemini (WhatsApp)' : '')
                    + nota;

                var safeTooltip = String(tooltipText).replace(/"/g, '&quot;');
                var safeDotTitle = String(dotMeta.title).replace(/"/g, '&quot;');
                var dotDisabledClass = dotMeta.canToggle ? '' : ' is-disabled';

                var pillStyle = 'background-color:' + theme.bg + ';' +
                                'border: 1px solid ' + theme.border + ';' +
                                'border-left: 3.5px solid ' + theme.dot + ';';

                return {
                    html: '<div class="fc-custom-pill" title="' + safeTooltip + '" style="' + pillStyle + '">' +
                              '<span class="fc-asiste-dot' + dotDisabledClass + '" data-event-id="' + arg.event.id + '" title="' + safeDotTitle + '" style="background-color:' + dotMeta.color + ';"></span>' +
                              siglasHtml +
                              vacPrefixHtml +
                              iaBadgeHtml +
                              timeHtml +
                              '<span class="fc-custom-title" style="color:' + theme.text + ';">' + arg.event.title + '</span>' +
                          '</div>'
                };
            },

            eventDidMount: function(arg) {
                if (arg.event.display === 'background') {
                    if (arg.event.title) {
                        arg.el.setAttribute('title', arg.event.title);
                    }
                    return;
                }

                if (arg.view.type === 'listWeek') {
                    var dotMeta = getAttendanceDotMeta(arg.event);
                    var graphicCell = arg.el.querySelector('.fc-list-event-graphic');
                    if (graphicCell) {
                        graphicCell.innerHTML = '<span class="fc-asiste-dot' + (dotMeta.canToggle ? '' : ' is-disabled') + '" data-event-id="' + arg.event.id + '" title="' + String(dotMeta.title).replace(/"/g, '&quot;') + '" style="background-color:' + dotMeta.color + ';"></span>';
                    }

                    var titleEl = arg.el.querySelector('.fc-list-event-title a') || arg.el.querySelector('.fc-list-event-title');
                    if (titleEl) {
                        var origenRegistro = Number(arg.event.extendedProps.origen_registro || 0);
                        if (origenRegistro === 2 && !titleEl.querySelector('.fc-list-ia-badge')) {
                            var iaBadge = document.createElement('span');
                            iaBadge.className = 'fc-list-ia-badge';
                            iaBadge.textContent = 'IA';
                            iaBadge.title = 'Agendada por IA Gemini (WhatsApp)';
                            titleEl.insertBefore(iaBadge, titleEl.firstChild);
                        }

                        var isAllDoctors = !doctorFilter || !doctorFilter.value;
                        var doctorSiglas = arg.event.extendedProps.doctor_siglas || '';
                        if (isAllDoctors && doctorSiglas && !titleEl.querySelector('.fc-list-siglas')) {
                            var badge = document.createElement('span');
                            badge.className = 'fc-list-siglas';
                            badge.textContent = doctorSiglas;
                            titleEl.insertBefore(badge, titleEl.firstChild);
                        }
                    }
                }
            },

            navLinks: true,
            nowIndicator: true,
            moreLinkClick: 'popover',
            moreLinkContent: function(args) {
                return window.innerWidth < 768 ? '+' + args.num : '+' + args.num + ' más';
            },
            allDaySlot: initialHandlesVaccines,
            allDayText: 'Vacunas',
            slotMinTime: initialSchedule.slotMinTime,
            slotMaxTime: initialSchedule.slotMaxTime,
            businessHours: initialSchedule.businessHours,
            slotDuration: minutesToDurationStr(initialSlotMinutes),
            slotLabelInterval: minutesToDurationStr(initialLabelMinutes),
            slotLabelFormat: {
                hour: '2-digit',
                minute: '2-digit',
                hour12: false
            },

            height: 'auto',

            events: function(fetchInfo, successCallback, failureCallback) {
                var doctorId = doctorFilter ? doctorFilter.value : '';
                var url = '{{ route("calendario.data") }}'
                    + '?start=' + fetchInfo.startStr
                    + '&end=' + fetchInfo.endStr
                    + '&doctor_id=' + doctorId;

                fetch(url)
                    .then(response => response.json())
                    .then(events => {
                        var blockedBgEvents = buildBlockedBackgroundEvents(doctorFilter);
                        successCallback((Array.isArray(events) ? events : []).concat(blockedBgEvents));
                    })
                    .catch(error => failureCallback(error));
            },

            dateClick: function (info) {
                if (calendar.view.type === 'dayGridMonth' || calendar.view.type === 'timeGridWeek') {
                    calendar.changeView('timeGridDay', info.date);
                }
            },

            eventClick: function (info) {
                if (info.event.display === 'background') {
                    return;
                }

                // Clic directo sobre la bolita de asistencia -> SweetAlert sin abrir modal de detalle
                if (info.jsEvent && info.jsEvent.target && info.jsEvent.target.closest('.fc-asiste-dot')) {
                    info.jsEvent.preventDefault();
                    info.jsEvent.stopPropagation();
                    confirmAndToggleAsisteFromDot(info.event);
                    return;
                }

                var event = info.event;
                var start = event.start;
                var end = event.end;
                var idCita = Number(event.id);
                var tipocita = Number(event.extendedProps.tipocita || 1);
                var whatscita_agenda = Number(event.extendedProps.whatscita_agenda);
                var whatscita_confirma = Number(event.extendedProps.whatscita_confirma);
                var whatscita_cancela = Number(event.extendedProps.whatscita_cancela);
                var whatscita_ok = Number(event.extendedProps.whatscita_ok);
                var scheduledAt = event.extendedProps.scheduledAt;

                var tipoId = tipocita;
                var tipoText = event.extendedProps.tipocitaText;
                var badgeColor = '';

                switch (tipoId) {
                    case 1: badgeColor = '#196cf3d9'; break;
                    case 2: badgeColor = '#8166b3ff'; break;
                    case 3: badgeColor = '#fb00cd70'; break;
                    case 4: badgeColor = '#4cbbb6b8'; break;
                    default: badgeColor = '#fcfc04ff'; break;
                }

                var badgeHtml = `<span class="badge rounded-pill" style="background-color: ${badgeColor}; color: #fff; font-size: 0.8em; padding: 6px 12px;">${tipoText}</span>`;

                const estadoAgenda = getEstadoAgendaJS(whatscita_agenda);
                const estadoConfirma = getEstadoConfirmaJS(whatscita_confirma);
                const estadoCancela = getEstadoAgendaJS(whatscita_cancela);
                const estadoOk = getEstadoConfirmaJS(whatscita_ok);

                var options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
                var dateFormatted = start.toLocaleDateString('es-ES', options);

                let timeFormatted;
                if (tipocita !== 1) {
                    timeFormatted = "TODO EL DÍA";
                } else {
                    timeFormatted = start.toLocaleTimeString('es-ES', {
                        hour: '2-digit',
                        minute: '2-digit'
                    });

                    if (end) {
                        timeFormatted += ' - ' + end.toLocaleTimeString('es-ES', {
                            hour: '2-digit',
                            minute: '2-digit'
                        });
                    }
                }

                var statusText = '';
                var statusClass = '';

                const statusId = Number(event.extendedProps.status_id);
                switch (statusId) {
                    case 1:
                        statusText = 'Agendada';
                        statusClass = 'badge badge-primary';
                        break;
                    case 2:
                        statusText = 'Confirmada';
                        statusClass = 'badge badge-success';
                        break;
                    case 3:
                        statusText = 'Cancelada';
                        statusClass = 'badge badge-danger';
                        break;
                }

                document.getElementById('modalDoctor').textContent = event.extendedProps.doctor_name;
                document.getElementById('modalPatient').textContent = event.extendedProps.contact_name;
                document.getElementById('modalPhone').textContent = String(event.extendedProps.contact_phone || '').substring(3);
                document.getElementById('modalDate').textContent = dateFormatted;
                document.getElementById('modalTime').textContent = timeFormatted;
                document.getElementById('modalTipoCitaText').innerHTML = badgeHtml;

                var origenRegistro = Number(event.extendedProps.origen_registro || 0);
                var origenHtml = '';
                if (origenRegistro === 2) {
                    origenHtml = '<span class="badge rounded-pill" style="background-color: #6f42c1; color: #fff; font-size: 0.8em; padding: 6px 12px;">🤖 IA Gemini (WhatsApp)</span>';
                } else if (origenRegistro === 1) {
                    origenHtml = '<span class="badge rounded-pill" style="background-color: #17a2b8; color: #fff; font-size: 0.8em; padding: 6px 12px;">🌐 Paciente (Link Web)</span>';
                } else {
                    origenHtml = '<span class="badge rounded-pill" style="background-color: #2dce89; color: #fff; font-size: 0.8em; padding: 6px 12px;">🏥 Consultorio (Recepción)</span>';
                }
                document.getElementById('modalOrigenCita').innerHTML = origenHtml;

                document.getElementById('modalCreatedAt').textContent = event.extendedProps.created_at_formatted || 'No disponible';
                document.getElementById('modalNotes').textContent = event.extendedProps.note || 'Sin notas';
                document.getElementById('modalStatus').innerHTML = '<span class="' + statusClass + '">' + statusText + '</span>';

                // Reiniciar acordeón de estado cerrado al abrir cada cita en móvil
                var statusAcc = document.getElementById('modalStatusAcc');
                if (statusAcc) {
                    statusAcc.classList.remove('is-open');
                    var statusTrigger = statusAcc.querySelector('[data-mapp-acc-toggle]');
                    if (statusTrigger) statusTrigger.setAttribute('aria-expanded', 'false');
                }

                var asisteBtn = document.getElementById('asisteToggleBtn');
                if (asisteBtn) {
                    var asisteVal = Number(event.extendedProps.asiste || 0);
                    if (asisteVal === 1) {
                        asisteBtn.className = 'btn btn-success';
                        asisteBtn.innerHTML = '<i class="bi bi-check-circle"></i> ASISTE (SI)';
                    } else {
                        asisteBtn.className = 'btn btn-danger';
                        asisteBtn.innerHTML = '<i class="bi bi-x-circle"></i> ASISTE (NO)';
                    }

                    asisteBtn.onclick = async function() {
                        var tokenMeta = document.querySelector('meta[name="csrf-token"]');
                        var token = tokenMeta ? tokenMeta.getAttribute('content') : '{{ csrf_token() }}';

                        var previousHtml = asisteBtn.innerHTML;
                        var previousClass = asisteBtn.className;
                        var previousStyle = asisteBtn.getAttribute('style') || '';

                        asisteBtn.disabled = true;
                        asisteBtn.className = 'btn btn-secondary';
                        asisteBtn.style.opacity = '1';
                        asisteBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Procesando...';

                        fetch('{{ url("calendario/toggle-asiste") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': token
                            },
                            body: JSON.stringify({ id: idCita })
                        })
                        .then(function(resp) {
                            return resp.json().then(function(data) { return { status: resp.status, body: data }; });
                        })
                        .then(function(result) {
                            var status = result.status;
                            var body = result.body || {};
                            if (status >= 200 && status < 300) {
                                var updatedAsiste = Number(body.asiste || 0);
                                if (updatedAsiste === 1) {
                                    asisteBtn.className = 'btn btn-success';
                                    asisteBtn.innerHTML = '<i class="bi bi-check-circle"></i> ASISTE (SI)';
                                } else {
                                    asisteBtn.className = 'btn btn-danger';
                                    asisteBtn.innerHTML = '<i class="bi bi-x-circle"></i> ASISTE (NO)';
                                }
                                applyAsisteUpdateInPlace(idCita, updatedAsiste);
                                if (previousStyle) asisteBtn.setAttribute('style', previousStyle); else asisteBtn.removeAttribute('style');
                                asisteBtn.disabled = false;
                            } else {
                                var msg = body.error || 'Error al actualizar asistencia';
                                asisteBtn.className = previousClass;
                                if (previousStyle) asisteBtn.setAttribute('style', previousStyle); else asisteBtn.removeAttribute('style');
                                asisteBtn.innerHTML = previousHtml;
                                asisteBtn.disabled = false;
                                window.sysAlert(msg, 'error');
                            }
                        })
                        .catch(function(err) {
                            console.error('Error toggling asiste:', err);
                            asisteBtn.className = previousClass;
                            if (previousStyle) asisteBtn.setAttribute('style', previousStyle); else asisteBtn.removeAttribute('style');
                            asisteBtn.innerHTML = previousHtml;
                            asisteBtn.disabled = false;
                            window.sysAlert('Error de red al intentar actualizar la asistencia', 'error');
                        });
                    };
                }

                var modalCita = document.getElementById('modalCita');
                var today = new Date();
                today.setHours(0, 0, 0, 0);
                var eventDate = new Date(start.getFullYear(), start.getMonth(), start.getDate());
                var isPastEvent = (tipocita > 1)
                    ? (eventDate < today)
                    : (start.getTime() < (new Date()).getTime());

                if (origenRegistro === 2) {
                    modalCita.innerHTML = '<span class="badge rounded-pill" style="background-color: #6f42c1; color: #fff; font-size: 0.78em; padding: 5px 11px;">IA</span>';
                } else if (String(event.extendedProps.contact_phone).trim() === '0000000000') {
                    modalCita.innerHTML = `<span class="badge badge-danger">EL NÚMERO NO ES VÁLIDO</span>`;
                } else {
                    if (whatscita_agenda === 7) {
                        if (isPastEvent) {
                            modalCita.innerHTML = `<span class="badge badge-danger">mensaje no mandado a tiempo</span>`;
                        } else {
                            if (statusId === 3 || statusId === 2) {
                                modalCita.innerHTML = `<span class="${estadoAgenda.class}">${estadoAgenda.label}</span>`;
                            } else {
                                modalCita.innerHTML = `
                                    <button id="btnMandarMensaje" class="btn btn-success btn-sm" title="Mandar mensaje de cita agendada por Whatsapp">
                                        <i class="bi bi-whatsapp"></i>
                                    </button>
                                `;
                                document.getElementById('btnMandarMensaje').onclick = function() {
                                    window.sysConfirm({
                                        title: 'Enviar mensaje de WhatsApp',
                                        text: '¿Seguro que quieres mandar el mensaje de cita agendada por WhatsApp?',
                                        icon: 'question',
                                        confirmText: 'Sí, enviar'
                                    }).then((confirmed) => {
                                        if (confirmed) {
                                            Livewire.dispatch('mandar-whats', { id: idCita });
                                        }
                                    });
                                };
                            }
                        }
                    } else {
                        modalCita.innerHTML = `<span class="${estadoAgenda.class}">${estadoAgenda.label}</span>`;
                    }
                }

                var recordatorioSpan = document.getElementById('modalRecordatorio');
                var fechaTexto = '';

                if (statusId != 1 && (whatscita_confirma == 7 || whatscita_confirma == 0 || whatscita_confirma == 8)) {
                    recordatorioSpan.innerHTML = '<span class="badge badge-light text-dark">N/A </span>';
                } else {
                    if (scheduledAt) {
                        var fechaObj = new Date(scheduledAt);
                        fechaTexto = ' <small>(' + fechaObj.toLocaleString('es-MX', { dateStyle: 'short', timeStyle: 'short' }) + ')</small>';
                    }
                    recordatorioSpan.innerHTML = '<span class="' + estadoConfirma.class + '">' + estadoConfirma.label + '</span>' + fechaTexto;
                }

                var ConfirmacionSpan = document.getElementById('modalConfirmacion');
                if (statusId != 1 && (whatscita_ok == 7 || whatscita_ok == 0 || whatscita_ok == 8)) {
                    ConfirmacionSpan.innerHTML = '<span class="badge badge-light text-dark">N/A </span>';
                } else {
                    ConfirmacionSpan.innerHTML = '<span class="' + estadoOk.class + '">' + estadoOk.label + '</span>';
                }

                var CancelacionSpan = document.getElementById('modalCancelacion');
                if (statusId != 1 && (whatscita_cancela == 7 || whatscita_cancela == 0 || whatscita_cancela == 8)) {
                    CancelacionSpan.innerHTML = '<span class="badge badge-light text-dark">N/A </span>';
                } else {
                    CancelacionSpan.innerHTML = '<span class="' + estadoCancela.class + '">' + estadoCancela.label + '</span>';
                }

                Livewire.dispatch('setEditingAppointment', { appointmentId: idCita });
                var soloEstadoEditable = (statusId === 2 || whatscita_agenda !== 7);
                Livewire.dispatch('setSoloEstadoEditable', { value: soloEstadoEditable });

                modal.style.display = "block";

                var editarBtn = document.getElementById('editarAppointmentBtn');
                if (editarBtn) {
                    var hideEdit = false;

                    if (statusId === 3) {
                        hideEdit = true;
                    }

                    if (eventDate < today) {
                        hideEdit = true;
                    } else if (eventDate.getTime() === today.getTime() && tipocita === 1) {
                        var now = new Date();
                        var citaMinutes = start.getHours() * 60 + start.getMinutes();
                        var nowMinutes = now.getHours() * 60 + now.getMinutes();
                        if (nowMinutes >= citaMinutes) {
                            hideEdit = true;
                        }
                    }

                    if (hideEdit) {
                        editarBtn.style.display = 'none';
                    } else {
                        editarBtn.style.display = '';
                        editarBtn.onclick = function() {
                            modal.style.display = "none";
                            document.getElementById('editarAppointmentModal').style.display = "block";
                        };
                    }
                }

                var cerrarBtn = document.getElementById('cerrarAppointmentBtn');
                if (cerrarBtn) {
                    cerrarBtn.onclick = function() {
                        modal.style.display = "none";
                    };
                }
            },

            viewDidMount: function (info) {
                if (autoRefreshOnNavigation) {
                    calendar.refetchEvents();
                    resetAutoRefreshTimer();
                }

                document.querySelectorAll('.day-slot-button, .fc-allday-add-btn').forEach(btn => btn.remove());
                document.querySelectorAll('.has-vac-add-btn').forEach(el => el.classList.remove('has-vac-add-btn'));
                applyViewTimeRange();

                if (info.view.type === 'timeGridDay') {
                    setTimeout(() => {
                        addDayViewButtons();
                    }, 100);
                }
            },

            datesSet: function (arg) {
                if (autoRefreshOnNavigation) {
                    calendar.refetchEvents();
                    resetAutoRefreshTimer();
                }

                document.querySelectorAll('.day-slot-button, .fc-allday-add-btn').forEach(btn => btn.remove());
                document.querySelectorAll('.has-vac-add-btn').forEach(el => el.classList.remove('has-vac-add-btn'));
                applyViewTimeRange();

                if (calendar.view.type === 'timeGridDay') {
                    setTimeout(() => {
                        addDayViewButtons();
                    }, 100);
                }
            }
        });

        function isSlotWithinSchedule(dayOfWeek, slotStartMin, slotEndMin, schedMeta) {
            if (!schedMeta || !schedMeta.hasSchedule) {
                return true;
            }
            var shifts = schedMeta.shiftsByDay[dayOfWeek] || [];
            if (shifts.length === 0) return false;

            return shifts.some(function (s) {
                return slotStartMin >= s.inicio && slotEndMin <= s.fin;
            });
        }

        function obtenerBloqueoSlot(fechaStr, hours, minutes, doctorIdSeleccionado, duracionMin, esVacuna) {
            if (!Array.isArray(window.diasSinCita) || window.diasSinCita.length === 0) {
                return null;
            }

            const slotStartMin = (hours * 60) + minutes;
            const slotEndMin = slotStartMin + (Number(duracionMin) || 20);

            for (let i = 0; i < window.diasSinCita.length; i++) {
                const b = window.diasSinCita[i];
                const fechaBloqueo = String(b.fecha).substring(0, 10);

                if (fechaBloqueo !== fechaStr) continue;

                if (doctorIdSeleccionado && Number(b.doctor_id) !== Number(doctorIdSeleccionado)) {
                    continue;
                }

                if (esVacuna) {
                    if (Boolean(b.todo_el_dia) && Boolean(b.bloquea_vacunas)) {
                        return b;
                    }
                    continue;
                }

                if (Boolean(b.todo_el_dia)) {
                    return b;
                }

                if (b.hora_inicio && b.hora_fin) {
                    const [bIniH, bIniM] = String(b.hora_inicio).substring(0, 5).split(':').map(Number);
                    const [bFinH, bFinM] = String(b.hora_fin).substring(0, 5).split(':').map(Number);
                    const bStartMin = (bIniH * 60) + bIniM;
                    const bEndMin = (bFinH * 60) + bFinM;

                    if (slotStartMin < bEndMin && slotEndMin > bStartMin) {
                        return b;
                    }
                }
            }

            return null;
        }

        function addDayViewButtons() {
            document.querySelectorAll('.day-slot-button, .fc-allday-add-btn').forEach(btn => btn.remove());
            document.querySelectorAll('.has-vac-add-btn').forEach(el => el.classList.remove('has-vac-add-btn'));

            const view = calendar.view;
            if (view.type !== 'timeGridDay') return;

            const viewDate = calendar.view.currentStart;
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            const viewDay = new Date(viewDate.getFullYear(), viewDate.getMonth(), viewDate.getDate());
            if (viewDay < today) return;

            let fYear = viewDate.getFullYear();
            let fMonth = String(viewDate.getMonth() + 1).padStart(2, '0');
            let fDay = String(viewDate.getDate()).padStart(2, '0');
            let fechaStr = `${fYear}-${fMonth}-${fDay}`;

            const doctorActualId = (doctorFilter && doctorFilter.value && doctorFilter.value !== 'all')
                ? Number(doctorFilter.value)
                : null;
            const slotDurationMin = getActiveSlotMinutes(doctorFilter);
            const schedMeta = getActiveScheduleMeta(doctorFilter);
            const dayOfWeek = viewDate.getDay();

            if (isDayVaccinesEnabled(dayOfWeek, doctorFilter)) {
                const bloqueoVac = obtenerBloqueoSlot(fechaStr, 0, 0, doctorActualId, 0, true);
                const allDayCell = document.querySelector('.fc-timegrid-body .fc-daygrid-day-frame')
                    || document.querySelector('.fc-daygrid-body .fc-daygrid-day-frame');

                if (allDayCell && !bloqueoVac) {
                    const vacBtn = document.createElement('button');
                    vacBtn.type = 'button';
                    vacBtn.className = 'btn btn-sm fc-allday-add-btn';
                    vacBtn.innerHTML = '<i class="bi bi-plus-lg"></i> Vacuna';
                    vacBtn.title = 'Agendar vacuna para este día';
                    vacBtn.onclick = function (e) {
                        e.stopPropagation();
                        e.preventDefault();
                        Livewire.dispatch('setSlotDateTime', {
                            fecha: fechaStr,
                            hora: null,
                            tipocita: 2,
                            doctor_id: doctorActualId
                        });
                    };
                    allDayCell.style.position = 'relative';
                    allDayCell.classList.add('has-vac-add-btn');
                    allDayCell.appendChild(vacBtn);
                }
            }

            const timeSlots = document.querySelectorAll('.fc-timegrid-slot-lane[data-time]');

            const createSlotBtn = (sideClass, bloqueo, hours, minutes) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.innerHTML = '<i class="bi bi-plus" style="font-size: 12px;"></i>';

                if (bloqueo) {
                    btn.className = 'btn btn-danger btn-sm p-0 day-slot-button is-blocked ' + sideClass;
                    btn.title = 'DÍA/HORARIO SIN CITA: ' + (bloqueo.motivo || 'INHÁBIL');
                    btn.onclick = function (e) {
                        e.stopPropagation();
                        e.preventDefault();
                        return false;
                    };
                } else {
                    btn.className = 'btn btn-success btn-sm p-0 day-slot-button ' + sideClass;
                    btn.title = 'Agendar cita ' + String(hours).padStart(2, '0') + ':' + String(minutes).padStart(2, '0');
                    btn.onclick = function (e) {
                        e.stopPropagation();
                        e.preventDefault();

                        let hStart = String(hours).padStart(2, '0');
                        let mStart = String(minutes).padStart(2, '0');
                        let horaStr = `${hStart}:${mStart}`;

                        window.selectedSlotDate = fechaStr;
                        window.selectedSlotTime = horaStr;

                        Livewire.dispatch('setSlotDateTime', {
                            fecha: fechaStr,
                            hora: horaStr,
                            tipocita: 1,
                            doctor_id: doctorActualId
                        });
                    };
                }

                return btn;
            };

            timeSlots.forEach(slot => {
                const timeStr = slot.getAttribute('data-time');
                if (!timeStr) return;

                const [hours, minutes] = timeStr.split(':').map(Number);
                const slotStartMin = (hours * 60) + minutes;
                const slotEndMin = slotStartMin + slotDurationMin;

                if (!isSlotWithinSchedule(dayOfWeek, slotStartMin, slotEndMin, schedMeta)) {
                    return;
                }

                if (viewDay.getTime() === today.getTime()) {
                    const now = new Date();
                    const nowTime = now.getHours() * 60 + now.getMinutes();
                    if (nowTime > slotEndMin) {
                        return;
                    }
                }

                const bloqueo = obtenerBloqueoSlot(fechaStr, hours, minutes, doctorActualId, slotDurationMin, false);
                const leftButton = createSlotBtn('is-left', bloqueo, hours, minutes);
                const rightButton = createSlotBtn('is-right', bloqueo, hours, minutes);

                slot.style.position = 'relative';
                slot.appendChild(leftButton);
                slot.appendChild(rightButton);

                let hideTimeout;

                const showButtons = () => {
                    clearTimeout(hideTimeout);
                    leftButton.classList.add('is-visible');
                    rightButton.classList.add('is-visible');
                };

                const hideButtons = () => {
                    hideTimeout = setTimeout(() => {
                        leftButton.classList.remove('is-visible');
                        rightButton.classList.remove('is-visible');
                    }, 100);
                };

                slot.addEventListener('mouseenter', showButtons);
                slot.addEventListener('mouseleave', hideButtons);
                leftButton.addEventListener('mouseenter', showButtons);
                leftButton.addEventListener('mouseleave', hideButtons);
                rightButton.addEventListener('mouseenter', showButtons);
                rightButton.addEventListener('mouseleave', hideButtons);

                slot.addEventListener('click', function (e) {
                    if (e.target.closest('.day-slot-button')) return;
                    const willShow = !rightButton.classList.contains('is-visible');
                    document.querySelectorAll('.day-slot-button.is-visible').forEach(function (b) {
                        b.classList.remove('is-visible');
                    });
                    if (willShow) {
                        leftButton.classList.add('is-visible');
                        rightButton.classList.add('is-visible');
                    }
                });
            });
        }

        if (doctorFilter) {
            doctorFilter.addEventListener('change', function() {
                applyCalendarDoctorConfig();
                if (calendar && typeof calendar.refetchEvents === 'function') {
                    calendar.refetchEvents();
                }
                if (calendar && calendar.view && calendar.view.type === 'timeGridDay') {
                    setTimeout(addDayViewButtons, 120);
                }
                Livewire.dispatch('setDoctorId', { doctor_id: doctorFilter.value });
                Livewire.dispatch('setDoctorIdUpdate', { doctor_id: doctorFilter.value });
            });
        }

        calendar.render();

        var autoRefreshTimer;

        function refreshCalendar() {
            if (refreshButton) {
                refreshButton.classList.add('refreshing');
            }

            calendar.refetchEvents();

            setTimeout(function () {
                if (refreshButton) {
                    refreshButton.classList.remove('refreshing');
                }
            }, 500);

            resetAutoRefreshTimer();
        }

        function resetAutoRefreshTimer() {
            if (autoRefreshTimer) {
                clearTimeout(autoRefreshTimer);
            }
            autoRefreshTimer = setTimeout(function () {
                refreshCalendar();
            }, 120000);
        }

        if (refreshButton) {
            refreshButton.addEventListener('click', refreshCalendar);
        }

        setTimeout(function () {
            var todayButton = document.querySelector('.fc-today-button');
            if (todayButton) {
                todayButton.addEventListener('click', function () {
                    setTimeout(function () {
                        if (autoRefreshOnNavigation) {
                            calendar.refetchEvents();
                            resetAutoRefreshTimer();
                        }
                    }, 100);
                });
            }
        }, 500);

        resetAutoRefreshTimer();

        if (span) {
            span.onclick = function () {
                modal.style.display = "none";
            };
        }

        window.onclick = function (event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        };
    });

    function closeCreateModalUI(shouldRefetch) {
        const createModal = document.getElementById('createAppointmentModal');
        if (createModal) {
            createModal.style.display = 'none';
            createModal.classList.remove('show', 'active');
        }
        if (shouldRefetch && calendar && typeof calendar.refetchEvents === 'function') {
            setTimeout(function() {
                calendar.refetchEvents();
            }, 300);
        }
    }

    function closeEditarModalUI() {
        const editModal = document.getElementById('editarAppointmentModal');
        if (editModal) {
            editModal.style.display = 'none';
            editModal.classList.remove('show', 'active');
        }
    }

    Livewire.on('open-create-modal', () => {
        const createModal = document.getElementById('createAppointmentModal');
        if (createModal) {
            createModal.style.display = 'block';
        }
    });

    Livewire.on('close-create-modal', () => {
        closeCreateModalUI(false);
    });

    Livewire.on('cita-creada', () => {
        closeCreateModalUI(true);
        const appointmentModal = document.getElementById('appointmentModal');
        if (appointmentModal) {
            appointmentModal.style.display = 'none';
            appointmentModal.classList.remove('show', 'active');
        }
        Livewire.dispatch('reset-form');
    });

    Livewire.on('asiste-toggled', (payload) => {
        var btn = document.getElementById('asisteToggleBtn');
        if (!btn) return;
        var asiste = Number(payload.asiste || 0);
        if (asiste === 1) {
            btn.className = 'btn btn-success';
            btn.innerHTML = '<i class="bi bi-check-circle"></i> ASISTE (SI)';
        } else {
            btn.className = 'btn btn-danger';
            btn.innerHTML = '<i class="bi bi-x-circle"></i> ASISTE (NO)';
        }
    });

    Livewire.on('cita-modificada', () => {
        closeEditarModalUI();
        Livewire.dispatch('reset-form-editar');
        setTimeout(function() {
            if (calendar && typeof calendar.refetchEvents === 'function') {
                calendar.refetchEvents();
            }
        }, 300);
    });

    document.addEventListener('click', function (e) {
        if (e.target.closest('#closeCreateModal') || e.target.closest('#closeEditarModal3')) {
            closeCreateModalUI(false);
            Livewire.dispatch('reset-form');
        }
        if (e.target.closest('#closeEditarModal') || e.target.closest('#closeEditarModal2')) {
            closeEditarModalUI();
            Livewire.dispatch('reset-form-editar');
        }
    });
</script>

<script>
    function getEstadoAgendaJS(estado) {
        const estados = {
            0: { label: 'Mandado', class: 'badge badge-warning' },
            1: { label: 'Mandando', class: 'badge badge-warning' },
            2: { label: 'Enviado', class: 'badge badge-dark' },
            3: { label: 'Entregado', class: 'badge badge-info' },
            4: { label: 'Leído', class: 'badge badge-success' },
            5: { label: 'Error', class: 'badge badge-danger' },
            6: { label: 'Contestado', class: 'badge badge-dark' },
            7: { label: 'En Espera', class: 'badge badge-light text-dark' },
            8: { label: 'N/A', class: 'badge badge-light text-dark' }
        };

        return estados[estado] || { label: 'Desconocido', class: 'badge badge-secondary' };
    }

    function getEstadoConfirmaJS(estado) {
        const estados = {
            0: { label: 'En Espera', class: 'badge badge-primary' },
            1: { label: 'Mandando', class: 'badge badge-warning' },
            2: { label: 'Mandado', class: 'badge badge-dark' },
            3: { label: 'Entregado', class: 'badge badge-info' },
            4: { label: 'Leído', class: 'badge badge-info' },
            5: { label: 'Error', class: 'badge badge-danger' },
            6: { label: 'Contestado', class: 'badge badge-success' },
            7: { label: 'Pendiente', class: 'badge badge-light text-dark' },
            8: { label: 'N/A', class: 'badge badge-light text-dark' }
        };

        return estados[estado] || { label: 'Desconocido', class: 'badge badge-secondary' };
    }
</script>
@endsection