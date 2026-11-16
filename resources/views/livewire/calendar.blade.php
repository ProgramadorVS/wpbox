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
                <i class="bi bi-calendar-check"></i>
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

                <!-- NUEVO: Identificador de Origen (Consultorio vs IA Gemini) -->
                <div class="info-row">
                    <div class="info-label">
                        <i class="bi bi-cpu"></i>
                        Agendada por:
                    </div>
                    <div class="info-value" id="modalOrigenCita"></div>
                </div>

                <!-- NUEVO: Fecha y Hora en que se realizó el registro -->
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
                    <i class="bi bi-activity"></i>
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
            {{-- <button id="deleteAppointmentBtn" class="btn btn-danger">
                <i class="bi bi-trash"></i>
                Eliminar cita
            </button> --}}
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



<!-- Modal para detalles de cita -->


</div>


 @section('js')
   


    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/es.min.js'></script>



        <script>
            var calendar; // Declarar global
            window.diasSinCita = @json($diasSinCita ?? []);

            // Guard: coerce numeric/string payloads for toggle-asiste into object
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

                    initialView: 'dayGridMonth',
                    
                    // AQUI LA LÓGICA: Si el tipo es > 1, agregamos la clase 'hide-time'
                    eventClassNames: function(arg) {
                        if (Number(arg.event.extendedProps.tipocita) > 1) {
                            return [ 'hide-time' ];
                        }
                        return []; // Si es 1, no agregamos nada y se ve normal
                    },

                    eventTimeFormat: {
                        hour: '2-digit',
                        minute: '2-digit',
                        hour12: false
                    },

                    navLinks: true,
                    nowIndicator: true,
                    dayMaxEvents: true,
                    slotMinTime: '10:00:00',
                    slotMaxTime: '20:00:00',
                    slotDuration: '00:20:00',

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
                        // Cambiar a vista día desde vista mes o semana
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

                        // 2. Definimos el color según tu lógica exacta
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
                                badgeColor = '#4cbbb6b8'; // ORAL
                                break;
                            default: 
                                badgeColor = '#fcfc04ff';
                                break;
                        }
                          
                        // 3. Construimos el HTML del Badge
                        var badgeHtml = `<span class="badge rounded-pill" style="background-color: ${badgeColor}; color: #fff; font-size: 0.8em; padding: 8px 12px;">${tipoText}</span>`;
  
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

                        // --- NUEVO: PINTAR ORIGEN DE LA CITA (CONSULTORIO VS IA GEMINI) ---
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

                        // --- NUEVO: PINTAR FECHA Y HORA DE CAPTURA ---
                        document.getElementById('modalCreatedAt').textContent = event.extendedProps.created_at_formatted || 'No disponible';

                        document.getElementById('modalNotes').textContent = event.extendedProps.note || 'Sin notas';
                        document.getElementById('modalStatus').innerHTML =
                            '<span class="' + statusClass + '">' + statusText + '</span>';

                        // Configurar botón ASISTE según payload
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

                            // Click handler para alternar (JS puro -> fetch)
                            asisteBtn.onclick = async function() {
                                var tokenMeta = document.querySelector('meta[name="csrf-token"]');
                                var token = tokenMeta ? tokenMeta.getAttribute('content') : '{{ csrf_token() }}';

                                var previousHtml = asisteBtn.innerHTML;
                                var previousClass = asisteBtn.className;
                                var previousStyle = asisteBtn.getAttribute('style') || '';

                                asisteBtn.disabled = true;
                                var processingClass = 'btn btn-secondary';
                                asisteBtn.className = processingClass;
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

                        // INICIO para mandar el mensaje
                        var modalCita = document.getElementById('modalCita');
                        var today = new Date();
                        today.setHours(0,0,0,0);

                        // Validar si el teléfono es inválido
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
                        // FIN para mandar el mensaje

                        // inicio para recordatorio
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
                        // fin para recordatorio

                        // inicio para Confirmacion
                        var ConfirmacionSpan = document.getElementById('modalConfirmacion');
                        if (statusId != 1 && (whatscita_ok == 7 || whatscita_ok == 0 || whatscita_ok == 8)) {
                            ConfirmacionSpan.innerHTML = '<span class="badge badge-light text-dark">N/A </span>';
                        } else {
                            ConfirmacionSpan.innerHTML = '<span class="' + estadoOk.class + '">' + estadoOk.label + '</span>';
                        }
                        // fin para Confirmacion

                        // inicio para mensaje de cancelacion
                        var CancelacionSpan = document.getElementById('modalCancelacion');
                        if (statusId != 1 && (whatscita_cancela == 7 || whatscita_cancela == 0 || whatscita_cancela == 8)) {
                            CancelacionSpan.innerHTML = '<span class="badge badge-light text-dark">N/A </span>';
                        } else {
                            CancelacionSpan.innerHTML = '<span class="' + estadoCancela.class + '">' + estadoCancela.label + '</span>';
                        }
                        // fin para mensaje de cancelacion

                        Livewire.dispatch('setEditingAppointment', { appointmentId: idCita });
                        var soloEstadoEditable = (statusId === 2 || whatscita_agenda !== 7);
                        Livewire.dispatch('setSoloEstadoEditable', { value: soloEstadoEditable });
                       
                        modal.style.display = "block";

                        // EDITAR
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

                        // CERRAR
                        var cerrarBtn = document.getElementById('cerrarAppointmentBtn');
                        if (cerrarBtn) {
                            cerrarBtn.onclick = function() {                       
                                modal.style.display = "none";
                            };
                        }
                    },

                    slotLabelContent: function (arg) {
                        let hour = arg.date.getHours();

                        switch (hour) {
                            case 14: // Tipo 2
                                return { 
                                    html: '<div class="divider" style="color: #6f42c1; font-weight: bold; font-size: 0.8em;">ALERGOIDE</div>' 
                                };
                            case 15: // Tipo 3
                                return { 
                                    html: '<div class="divider" style="color: #fb00cd; font-weight: bold; font-size: 0.8em;">ACUOSA</div>' 
                                };
                            case 16: // Tipo 4
                                return { 
                                    html: '<div class="divider" style="color: #4cbbb6; font-weight: bold; font-size: 0.9em;">ORAL</div>' 
                                };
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

                // Función auxiliar para verificar si un slot (fecha + hora) está en Días Sin Cita para el doctor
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

                // FUNCIONALIDAD SOLO PARA VISTA DIARIA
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

                        // Oculta el botón si el día del slot es menor a hoy
                        const today = new Date();
                        today.setHours(0,0,0,0);
                        const slotDay = new Date(slotDateTime.getFullYear(), slotDateTime.getMonth(), slotDateTime.getDate());
                        if (slotDay < today) {
                            return; // No crear botón para días pasados
                        }

                        // Si es el día actual, muestra el botón si el slot incluye la hora actual
                        if (slotDay.getTime() === today.getTime()) {
                            const now = new Date();
                            const slotStart = slotDateTime.getHours() * 60 + slotDateTime.getMinutes();
                            const slotEnd = slotStart + 20;
                            const nowTime = now.getHours() * 60 + now.getMinutes();
                            if (nowTime > slotEnd) {
                                return;
                            }
                        }

                        // Formato Fecha YYYY-MM-DD
                        let fYear = slotDateTime.getFullYear();
                        let fMonth = String(slotDateTime.getMonth() + 1).padStart(2, '0');
                        let fDay = String(slotDateTime.getDate()).padStart(2, '0');
                        let fechaStr = `${fYear}-${fMonth}-${fDay}`;

                        // Verificar si el día o la hora están en Días Sin Cita
                        const bloqueo = obtenerBloqueoSlot(fechaStr, hours, minutes, doctorActualId);

                        const addButton = document.createElement('button');
                        addButton.innerHTML = '<i class="bi bi-plus" style="font-size: 10px;"></i>';

                        if (bloqueo) {
                            // DÍA U HORA INHÁBIL: Botón en ROJO y sin link/acción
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
                            // DÍA Y HORA HÁBIL: Botón en VERDE normal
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
                                if (hour === 14) tipoCitaCalc = 2; // Alergoide
                                if (hour === 15) tipoCitaCalc = 3; // Acuosa
                                if (hour === 16) tipoCitaCalc = 4; // Oral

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

                // Agrega el listener SOLO UNA VEZ, después de inicializar el calendario y antes de calendar.render()
                if (doctorFilter) {
                    doctorFilter.addEventListener('change', function() {
                        if (calendar && typeof calendar.refetchEvents === 'function') {
                            calendar.refetchEvents();
                        }
                        if (calendar && calendar.view && calendar.view.type === 'timeGridDay') {
                            addDayViewButtons();
                        }
                        // Actualiza el doctor_id en el componente Livewire de crear cita
                        Livewire.dispatch('setDoctorId', { doctor_id: doctorFilter.value }); // para el livewire crear
                        Livewire.dispatch('setDoctorIdUpdate', { doctor_id: doctorFilter.value }); // para el livewire editar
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

                function toggleAutoRefreshMode() {
                    autoRefreshOnNavigation = !autoRefreshOnNavigation;
                    console.log('Actualización en navegación: ' + (autoRefreshOnNavigation ? 'ACTIVADA' : 'DESACTIVADA'));
                    return autoRefreshOnNavigation;
                }
            });

        // MODAL CREAR

        // Al guardar correctamente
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

        // Actualiza el botón ASISTE cuando el servidor confirme el cambio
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

        // Al dar clic en la X de cerrar
        document.getElementById('closeCreateModal').onclick = function() {
            document.getElementById('createAppointmentModal').style.display = "none";
            Livewire.dispatch('reset-form');
            setTimeout(function() {
                if (calendar && typeof calendar.refetchEvents === 'function') {
                    calendar.refetchEvents();
                }
            }, 500);
        };

        // MODAL EDITAR

        Livewire.on('cita-modificada', () => {
            document.getElementById('editarAppointmentModal').style.display = 'none';
            Livewire.dispatch('reset-form-editar');
            setTimeout(function() {
                calendar.refetchEvents();
            }, 500);
        });
            
        // Al dar clic en la X de cerrar
        document.getElementById('closeEditarModal').onclick = function() {
            document.getElementById('editarAppointmentModal').style.display = "none";
            Livewire.dispatch('reset-form-editar');
        };

        // Al dar clic en cerrar del editar modal
        document.getElementById('closeEditarModal2').onclick = function() {
            document.getElementById('editarAppointmentModal').style.display = "none";
            Livewire.dispatch('reset-form-editar');
        };

        // Al dar clic en cerrar del modal Crear
        document.getElementById('closeEditarModal3').onclick = function() {
            document.getElementById('createAppointmentModal').style.display = "none";
            Livewire.dispatch('reset-form');
        };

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