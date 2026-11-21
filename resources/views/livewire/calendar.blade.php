<div>

    <div class="calendar-container">
        <div id="calendar"></div>
    </div>

    <!-- Botón flotante para actualizar -->
    <button id="refreshButton" class="refresh-btn">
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

                <!-- Estado y notificaciones -->
                <div class="status-section">
                    <div class="status-header">
                        <i class="bi bi-activity mr-1"></i>
                        Estado de la Cita y Notificaciones
                    </div>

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

    // Función que devuelve la paleta Pastel + Acento según el estatus y tipo de cita
    function getEventThemePalette(event) {
        var tipocita = Number(event.extendedProps?.tipocita || 1);
        var statusId = Number(event.extendedProps?.status_id || 1);
        var rawColor = String(event.backgroundColor || event.borderColor || '').toLowerCase();

        // 1. Vacunas (Tipos 2, 3, 4)
        if (tipocita === 2) {
            return { bg: '#f5f3ff', border: '#ddd6fe', dot: '#7c3aed', text: '#4c1d95' }; // Alergoide (Lavanda suave)
        }
        if (tipocita === 3) {
            return { bg: '#fdf4ff', border: '#f5d0fe', dot: '#d946ef', text: '#701a75' }; // Acuosa (Rosa pastel)
        }
        if (tipocita === 4) {
            return { bg: '#f0fdfa', border: '#99f6e4', dot: '#0d9488', text: '#115e59' }; // Oral (Turquesa suave)
        }

        // 2. Cita Normal (tipocita == 1): revisar si es Primera Vez por su color amarillo (#f4c93cff)
        if (rawColor.includes('f4c93c')) {
            return { bg: '#fefce8', border: '#fde047', dot: '#eab308', text: '#713f12' }; // Primera Vez (Ámbar crema)
        }

        // 3. Estatus de Cita Normal
        switch (statusId) {
            case 2: // Confirmada (Verde)
                return { bg: '#ecfdf5', border: '#a7f3d0', dot: '#10b981', text: '#064e3b' };
            case 3: // Cancelada (Rojo)
                return { bg: '#fef2f2', border: '#fecaca', dot: '#ef4444', text: '#7f1d1d' };
            case 1: // Agendada (Azul)
            default:
                return { bg: '#eff6ff', border: '#bfdbfe', dot: '#2563eb', text: '#1e3a8a' };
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

        var autoRefreshOnNavigation = false;

        calendar = new FullCalendar.Calendar(calendarEl, {
            locale: 'es',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek',
            },

            initialView: window.innerWidth < 768 ? 'timeGridDay' : 'dayGridMonth',

views: {
                listWeek: {
                    displayEventEnd: window.innerWidth >= 768
                }
            },

            // Clases para ocultar la hora y mostrar el badge de vacuna por CSS puro
            eventClassNames: function(arg) {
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

            // Renderizar Mes (con hora), Semana y Día (sin hora dentro de la píldora) con tooltip completo
            eventContent: function(arg) {
                if (arg.view.type === 'listWeek') {
                    return; // En la vista Agenda mantener la estructura de tabla nativa
                }

                var theme = getEventThemePalette(arg.event);
                var tipocita = Number(arg.event.extendedProps.tipocita || 1);
                var isVacuna = tipocita > 1;
                var isTimeGrid = (arg.view.type === 'timeGridWeek' || arg.view.type === 'timeGridDay');

                // Solo mostrar la hora en la vista Mes (y si no es vacuna)
                var timeHtml = (!isVacuna && !isTimeGrid && arg.timeText)
                    ? '<span class="fc-custom-time" style="color:' + theme.text + ';">' + arg.timeText + '</span>'
                    : '';

                // Armar texto completo para el tooltip
                var statusMap = { 1: 'Agendada', 2: 'Confirmada', 3: 'Cancelada' };
                var statusText = statusMap[Number(arg.event.extendedProps.status_id)] || '';
                var horaTooltip = isVacuna ? 'Todo el día' : (arg.timeText || '');
                var paciente = arg.event.extendedProps.contact_name || arg.event.title;
                var tipoText = arg.event.extendedProps.tipocitaText || 'NORMAL';
                var nota = arg.event.extendedProps.note ? '\nNota: ' + arg.event.extendedProps.note : '';

                var tooltipText = paciente
                    + (horaTooltip ? '\nHora: ' + horaTooltip : '')
                    + '\nTipo: ' + tipoText
                    + (statusText ? '\nEstatus: ' + statusText : '')
                    + nota;

                var safeTooltip = String(tooltipText).replace(/"/g, '&quot;');

                var pillStyle = 'background-color:' + theme.bg + ';' +
                                'border: 1px solid ' + theme.border + ';' +
                                'border-left: 3.5px solid ' + theme.dot + ';';

                return {
                    html: '<div class="fc-custom-pill" title="' + safeTooltip + '" style="' + pillStyle + '">' +
                              '<span class="fc-custom-dot" style="background-color:' + theme.dot + ';"></span>' +
                              timeHtml +
                              '<span class="fc-custom-title" style="color:' + theme.text + ';">' + arg.event.title + '</span>' +
                          '</div>'
                };
            },

            // En vista Agenda (listWeek): solo aplicar el color del puntito (el badge lo maneja CSS ::after)
            eventDidMount: function(arg) {
                if (arg.view.type === 'listWeek') {
                    var theme = getEventThemePalette(arg.event);
                    var dotEl = arg.el.querySelector('.fc-list-event-dot');
                    if (dotEl) {
                        dotEl.style.borderColor = theme.dot;
                    }
                }
            },

            navLinks: true,
            nowIndicator: true,
            dayMaxEvents: 6,
            moreLinkClick: 'popover',
            moreLinkContent: function(args) {
                return window.innerWidth < 768 ? '+' + args.num : '+' + args.num + ' citas más';
            },
            allDaySlot: false,
            slotMinTime: '10:00:00',
            slotMaxTime: '20:00:00',
            slotDuration: '00:20:00',
            slotLabelInterval: '00:20:00',
            slotLabelFormat: {
                hour: '2-digit',
                minute: '2-digit',
                hour12: false
            },

            height: window.innerWidth < 768 ? 884.444 : 'auto',
            windowResize: function(view) {
                if (window.innerWidth < 768) {
                    calendar.setOption('height', 884.444);
                } else {
                    calendar.setOption('height', 'auto');
                }
            },

            events: function(fetchInfo, successCallback, failureCallback) {
                var doctorId = doctorFilter.value;
                var url = '{{ route("calendario.data") }}'
                    + '?start=' + fetchInfo.startStr
                    + '&end=' + fetchInfo.endStr
                    + '&doctor_id=' + doctorId;

                fetch(url)
                    .then(response => response.json())
                    .then(events => successCallback(events))
                    .catch(error => failureCallback(error));
            },

            dateClick: function (info) {
                if (calendar.view.type === 'dayGridMonth' || calendar.view.type === 'timeGridWeek') {
                    calendar.changeView('timeGridDay', info.date);
                }
            },

            eventClick: function (info) {
                var event = info.event;
                var start = event.start;
                var end = event.end;
                var idCita = Number(event.id);
                var tipocita = Number(event.extendedProps.tipocita);
                var whatscita_agenda = Number(event.extendedProps.whatscita_agenda);
                var whatscita_confirma = Number(event.extendedProps.whatscita_confirma);
                var whatscita_cancela = Number(event.extendedProps.whatscita_cancela);
                var whatscita_ok = Number(event.extendedProps.whatscita_ok);
                var scheduledAt = event.extendedProps.scheduledAt;

                var tipoId = Number(event.extendedProps.tipocita);
                var tipoText = event.extendedProps.tipocitaText;
                var badgeColor = '';

                switch (tipoId) {
                    case 1:
                        badgeColor = '#196cf3d9';
                        break;
                    case 2:
                        badgeColor = '#8166b3ff';
                        break;
                    case 3:
                        badgeColor = '#fb00cd70';
                        break;
                    case 4:
                        badgeColor = '#4cbbb6b8';
                        break;
                    default:
                        badgeColor = '#fcfc04ff';
                        break;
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
                    timeFormatted = "TODO EL DIA";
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
                document.getElementById('modalPhone').textContent = event.extendedProps.contact_phone.substring(3);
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
                                var asisteVal = Number(body.asiste || 0);
                                if (asisteVal === 1) {
                                    asisteBtn.className = 'btn btn-success';
                                    asisteBtn.innerHTML = '<i class="bi bi-check-circle"></i> ASISTE (SI)';
                                } else {
                                    asisteBtn.className = 'btn btn-danger';
                                    asisteBtn.innerHTML = '<i class="bi bi-x-circle"></i> ASISTE (NO)';
                                }
                                if (calendar && typeof calendar.refetchEvents === 'function') calendar.refetchEvents();
                                if (previousStyle) asisteBtn.setAttribute('style', previousStyle); else asisteBtn.removeAttribute('style');
                                asisteBtn.disabled = false;
                            } else {
                                var msg = body.error || 'Error al actualizar asistencia';
                                asisteBtn.className = previousClass;
                                if (previousStyle) asisteBtn.setAttribute('style', previousStyle); else asisteBtn.removeAttribute('style');
                                asisteBtn.innerHTML = previousHtml;
                                asisteBtn.disabled = false;
                                alert(msg);
                            }
                        })
                        .catch(function(err) {
                            console.error('Error toggling asiste:', err);
                            asisteBtn.className = previousClass;
                            if (previousStyle) asisteBtn.setAttribute('style', previousStyle); else asisteBtn.removeAttribute('style');
                            asisteBtn.innerHTML = previousHtml;
                            asisteBtn.disabled = false;
                            alert('Error de red al intentar actualizar la asistencia');
                        });
                    };
                }

                var modalCita = document.getElementById('modalCita');
                var today = new Date();
                today.setHours(0,0,0,0);

                if (String(event.extendedProps.contact_phone).trim() === '0000000000') {
                    modalCita.innerHTML = `<span class="badge badge-danger">EL NÚMERO NO ES VÁLIDO</span>`;
                } else {
                    if (whatscita_agenda === 7) {
                        var now = new Date();
                        if (start.getTime() < now.getTime()) {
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
                                    if (confirm('¿Seguro que quieres mandar el mensaje de WhatsApp?')) {
                                        Livewire.dispatch('mandar-whats', { id: idCita });
                                    }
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
                    var today = new Date();
                    today.setHours(0,0,0,0);
                    var eventDate = new Date(start.getFullYear(), start.getMonth(), start.getDate());
                    var hideEdit = false;

                    if (statusId === 3) {
                        hideEdit = true;
                    }

                    if (eventDate < today) {
                        hideEdit = true;
                    } else if (eventDate.getTime() === today.getTime()) {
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

            slotLabelContent: function (arg) {
                let hour = arg.date.getHours();
                let minute = arg.date.getMinutes();

                if (hour === 14 || hour === 15 || hour === 16) {
                    if (minute !== 0) {
                        return { html: '' };
                    }
                    if (hour === 14) {
                        return {
                            html: '<div class="divider" title="ALERGOIDE" style="color: #6f42c1; font-weight: bold;"><span class="vac-full">ALERGOIDE</span><span class="vac-short">AL</span></div>'
                        };
                    }
                    if (hour === 15) {
                        return {
                            html: '<div class="divider" title="ACUOSA" style="color: #fb00cd; font-weight: bold;"><span class="vac-full">ACUOSA</span><span class="vac-short">AC</span></div>'
                        };
                    }
                    if (hour === 16) {
                        return {
                            html: '<div class="divider" title="ORAL" style="color: #0d9488; font-weight: bold;"><span class="vac-full">ORAL</span><span class="vac-short">OR</span></div>'
                        };
                    }
                }

                return {
                    html: arg.text
                };
            },

            viewDidMount: function (info) {
                if (autoRefreshOnNavigation) {
                    calendar.refetchEvents();
                    resetAutoRefreshTimer();
                }

                document.querySelectorAll('.day-slot-button').forEach(btn => btn.remove());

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

                document.querySelectorAll('.day-slot-button').forEach(btn => btn.remove());

                if (calendar.view.type === 'timeGridDay') {
                    setTimeout(() => {
                        addDayViewButtons();
                    }, 100);
                }
            }
        });

        function obtenerBloqueoSlot(fechaStr, hours, minutes, doctorIdSeleccionado) {
            if (!Array.isArray(window.diasSinCita) || window.diasSinCita.length === 0) {
                return null;
            }

            const esSlotVacuna = (hours === 14 || hours === 15 || hours === 16);
            const slotStartMin = (hours * 60) + minutes;
            const slotEndMin = slotStartMin + 20;

            for (let i = 0; i < window.diasSinCita.length; i++) {
                const b = window.diasSinCita[i];
                const fechaBloqueo = String(b.fecha).substring(0, 10);

                if (fechaBloqueo !== fechaStr) continue;

                if (doctorIdSeleccionado && Number(b.doctor_id) !== Number(doctorIdSeleccionado)) {
                    continue;
                }

                if (esSlotVacuna && !Boolean(b.bloquea_vacunas)) {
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
            document.querySelectorAll('.day-slot-button').forEach(btn => btn.remove());

            const view = calendar.view;
            if (view.type !== 'timeGridDay') return;

            const timeSlots = document.querySelectorAll('.fc-timegrid-slot[data-time]');
            const doctorActualId = (doctorFilter && doctorFilter.value && doctorFilter.value !== 'all')
                ? Number(doctorFilter.value)
                : null;

            timeSlots.forEach(slot => {
                const timeStr = slot.getAttribute('data-time');
                if (!timeStr) return;

                const [hours, minutes] = timeStr.split(':').map(Number);
                const viewDate = calendar.view.currentStart;
                const slotDateTime = new Date(
                    viewDate.getFullYear(),
                    viewDate.getMonth(),
                    viewDate.getDate(),
                    hours,
                    minutes,
                    0,
                    0
                );

                const today = new Date();
                today.setHours(0,0,0,0);
                const slotDay = new Date(slotDateTime.getFullYear(), slotDateTime.getMonth(), slotDateTime.getDate());
                if (slotDay < today) {
                    return;
                }

                if (slotDay.getTime() === today.getTime()) {
                    const now = new Date();
                    const slotStart = slotDateTime.getHours() * 60 + slotDateTime.getMinutes();
                    const slotEnd = slotStart + 20;
                    const nowTime = now.getHours() * 60 + now.getMinutes();
                    if (nowTime > slotEnd) {
                        return;
                    }
                }

                let fYear = slotDateTime.getFullYear();
                let fMonth = String(slotDateTime.getMonth() + 1).padStart(2, '0');
                let fDay = String(slotDateTime.getDate()).padStart(2, '0');
                let fechaStr = `${fYear}-${fMonth}-${fDay}`;

                const bloqueo = obtenerBloqueoSlot(fechaStr, hours, minutes, doctorActualId);

                const addButton = document.createElement('button');
                addButton.innerHTML = '<i class="bi bi-plus" style="font-size: 10px;"></i>';

                if (bloqueo) {
                    addButton.className = 'btn btn-danger btn-sm p-0 day-slot-button';
                    addButton.title = 'DÍA/HORARIO SIN CITA: ' + (bloqueo.motivo || 'INHÁBIL');
                    addButton.style.cssText = `
                        width: 22px;
                        height: 22px;
                        border-radius: 50%;
                        opacity: 0;
                        transition: opacity 0.2s ease;
                        position: absolute;
                        top: 2px;
                        right: 2px;
                        z-index: 10;
                        cursor: not-allowed;
                    `;
                    addButton.onclick = function (e) {
                        e.stopPropagation();
                        e.preventDefault();
                        return false;
                    };
                } else {
                    addButton.className = 'btn btn-success btn-sm p-0 day-slot-button';
                    addButton.style.cssText = `
                        width: 22px;
                        height: 22px;
                        border-radius: 50%;
                        opacity: 0;
                        transition: opacity 0.2s ease;
                        position: absolute;
                        top: 2px;
                        right: 2px;
                        z-index: 10;
                    `;

                    addButton.onclick = function (e) {
                        e.stopPropagation();
                        e.preventDefault();

                        let hStart = String(slotDateTime.getHours()).padStart(2, '0');
                        let mStart = String(slotDateTime.getMinutes()).padStart(2, '0');
                        let horaStr = `${hStart}:${mStart}`;

                        let endTimeObj = new Date(slotDateTime.getTime() + 20 * 60000);
                        let hEnd = String(endTimeObj.getHours()).padStart(2, '0');
                        let mEnd = String(endTimeObj.getMinutes()).padStart(2, '0');
                        let horaFinStr = `${hEnd}:${mEnd}`;

                        let hour = slotDateTime.getHours();
                        let tipoCitaCalc = 1;
                        if (hour === 14) tipoCitaCalc = 2;
                        if (hour === 15) tipoCitaCalc = 3;
                        if (hour === 16) tipoCitaCalc = 4;

                        let inputFecha = document.getElementById('fecha');
                        let inputHora = document.getElementById('hora');
                        let inputHoraFin = document.getElementById('horafin');
                        let selectTipo = document.getElementById('tipocita-select');

                        if (inputFecha) inputFecha.value = fechaStr;
                        if (inputHora) inputHora.value = horaStr;
                        if (inputHoraFin) inputHoraFin.value = horaFinStr;

                        if (selectTipo) {
                            selectTipo.value = tipoCitaCalc;
                            selectTipo.dispatchEvent(new Event('change'));
                            selectTipo.dispatchEvent(new Event('input'));
                        }

                        if (inputFecha) inputFecha.dispatchEvent(new Event('input'));

                        window.selectedSlotDate = fechaStr;
                        window.selectedSlotTime = horaStr;

                        document.getElementById('createAppointmentModal').style.display = "block";

                        Livewire.dispatch('setSlotDateTime', {
                            fecha: fechaStr,
                            hora: horaStr
                        });
                    };
                }

                slot.style.position = 'relative';
                slot.appendChild(addButton);

                let hideTimeout;

                const showButton = () => {
                    clearTimeout(hideTimeout);
                    addButton.style.opacity = '1';
                };

                const hideButton = () => {
                    hideTimeout = setTimeout(() => {
                        addButton.style.opacity = '0';
                    }, 100);
                };

                slot.addEventListener('mouseenter', showButton);
                slot.addEventListener('mouseleave', hideButton);
                addButton.addEventListener('mouseenter', showButton);
                addButton.addEventListener('mouseleave', hideButton);
            });
        }

        if (doctorFilter) {
            doctorFilter.addEventListener('change', function() {
                if (calendar && typeof calendar.refetchEvents === 'function') {
                    calendar.refetchEvents();
                }
                if (calendar && calendar.view && calendar.view.type === 'timeGridDay') {
                    addDayViewButtons();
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

    Livewire.on('cita-creada', () => {
        const createModal = document.getElementById('createAppointmentModal');
        if (createModal) {
            createModal.style.display = 'none';
            createModal.classList.remove('show', 'active');
        }
        const appointmentModal = document.getElementById('appointmentModal');
        if (appointmentModal) {
            appointmentModal.style.display = 'none';
            appointmentModal.classList.remove('show', 'active');
        }
        Livewire.dispatch('reset-form');
        setTimeout(function() {
            calendar.refetchEvents();
        }, 500);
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

    document.getElementById('closeCreateModal').onclick = function() {
        document.getElementById('createAppointmentModal').style.display = "none";
        Livewire.dispatch('reset-form');
        setTimeout(function() {
            if (calendar && typeof calendar.refetchEvents === 'function') {
                calendar.refetchEvents();
            }
        }, 500);
    };

    Livewire.on('cita-modificada', () => {
        document.getElementById('editarAppointmentModal').style.display = 'none';
        Livewire.dispatch('reset-form-editar');
        setTimeout(function() {
            calendar.refetchEvents();
        }, 500);
    });

    document.getElementById('closeEditarModal').onclick = function() {
        document.getElementById('editarAppointmentModal').style.display = "none";
        Livewire.dispatch('reset-form-editar');
    };

    if (document.getElementById('closeEditarModal2')) {
        document.getElementById('closeEditarModal2').onclick = function() {
            document.getElementById('editarAppointmentModal').style.display = "none";
            Livewire.dispatch('reset-form-editar');
        };
    }

    if (document.getElementById('closeEditarModal3')) {
        document.getElementById('closeEditarModal3').onclick = function() {
            document.getElementById('createAppointmentModal').style.display = "none";
            Livewire.dispatch('reset-form');
        };
    }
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