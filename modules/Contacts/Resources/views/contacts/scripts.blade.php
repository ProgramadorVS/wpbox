<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Botón limpiar búsqueda rápida (X)
    var searchInput = document.getElementById('contacts-search-q');
    var clearBtn = document.getElementById('clear-search-q');

    if (searchInput && clearBtn) {
        searchInput.addEventListener('input', function () {
            clearBtn.style.display = this.value.length > 0 ? 'flex' : 'none';
        });

        clearBtn.addEventListener('click', function () {
            searchInput.value = '';
            clearBtn.style.display = 'none';
            searchInput.focus();
        });
    }

    // 2. Confirmación SweetAlert para eliminar registro
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.eliminar-registro');
        if (!btn) return;
        e.preventDefault();

        var url = btn.dataset.url;
        Swal.fire({
            title: '¿Estás seguro?',
            text: 'Esta acción eliminará el registro.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then(function (result) {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    });

    // 3. Ficha Datos Paciente + Acordeón de Historial de Citas
    var overlay = document.getElementById('contactDetailOverlay');

    function escapeHtml(text) {
        return String(text === null || text === undefined ? '' : text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function closeContactDetail() {
        if (overlay) {
            overlay.classList.remove('open');
            overlay.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }
    }

    function openContactDetail(contactId) {
        var map = window.contactsDetailData || {};
        var data = map[contactId];
        if (!data || !overlay) return;

        document.getElementById('ctDetailName').textContent = data.name;
        document.getElementById('ctDetailExpediente').textContent = data.expediente;
        document.getElementById('ctDetailCreatedAt').textContent = data.created_at;
        document.getElementById('ctDetailPhone').textContent = data.phone ? data.phone : 'No registrado';
        document.getElementById('ctDetailEmail').textContent = data.email;

        var groupsEl = document.getElementById('ctDetailGroups');
        if (data.groups && data.groups.length > 0) {
            groupsEl.innerHTML = data.groups.map(function (g) {
                return '<span class="ct-group-chip">' + escapeHtml(g) + '</span>';
            }).join('');
        } else {
            groupsEl.textContent = 'Sin grupo';
        }

        var agentEl = document.getElementById('ctDetailAgent');
        if (agentEl) {
            agentEl.textContent = data.agent;
        }

        document.getElementById('ctDetailObs').textContent = data.observaciones;

        // Campos personalizados
        var customContainer = document.getElementById('ctDetailCustomFields');
        if (data.custom_fields && data.custom_fields.length > 0) {
            customContainer.innerHTML = data.custom_fields.map(function (cf) {
                return '<div class="ct-field-block">' +
                    '<div class="ct-field-label">' + escapeHtml(cf.name) + '</div>' +
                    '<div class="ct-field-value">' + escapeHtml(cf.value) + '</div>' +
                '</div>';
            }).join('');
        } else {
            customContainer.innerHTML = '';
        }

        // Historial de Citas en Acordeón (+ / -)
        var citas = data.appointments || [];
        document.getElementById('ctDetailCitasCount').textContent = citas.length;
        var citasContainer = document.getElementById('ctDetailAppointments');

        if (citas.length === 0) {
            citasContainer.innerHTML =
                '<div class="ct-info-panel text-center text-muted py-4 mb-0">' +
                    '<i class="bi bi-calendar-x d-block mb-1" style="font-size: 1.5rem;"></i>' +
                    'No hay citas registradas para este contacto.' +
                '</div>';
        } else {
            var html = '<div class="ct-accordion-list">';
            citas.forEach(function (cita, idx) {
                var statusBadge = 'badge-primary';
                if (cita.status_id === 2) statusBadge = 'badge-success';
                if (cita.status_id === 3) statusBadge = 'badge-danger';

                var asisteBadge = cita.asiste === 1
                    ? '<span class="badge badge-success">ASISTIÓ (SÍ)</span>'
                    : '<span class="badge badge-secondary">NO REGISTRADA / NO</span>';

                html +=
                    '<div class="ct-acc-item' + (idx === 0 ? ' open' : '') + '">' +
                        '<button type="button" class="ct-acc-header js-toggle-acc">' +
                            '<span class="ct-acc-toggle-icon">' + (idx === 0 ? '−' : '+') + '</span>' +
                            '<span class="ct-acc-title">Consulta: ' + escapeHtml(cita.fecha) + ' - ' + escapeHtml(cita.tipo) + '</span>' +
                            '<span class="badge ' + statusBadge + '">' + escapeHtml(cita.status) + '</span>' +
                        '</button>' +
                        '<div class="ct-acc-body">' +
                            '<div class="ct-field-block">' +
                                '<div class="ct-field-label">Fecha y Hora</div>' +
                                '<div class="ct-field-value">' + escapeHtml(cita.fecha) + ' · ' + escapeHtml(cita.hora) + '</div>' +
                            '</div>' +
                            '<div class="ct-field-block">' +
                                '<div class="ct-field-label">Doctor</div>' +
                                '<div class="ct-field-value">' + escapeHtml(cita.doctor) + '</div>' +
                            '</div>' +
                            '<div class="ct-field-block">' +
                                '<div class="ct-field-label">Estatus y Asistencia</div>' +
                                '<div class="ct-field-value">' +
                                    '<span class="badge ' + statusBadge + ' mr-1">' + escapeHtml(cita.status) + '</span> ' +
                                    asisteBadge +
                                '</div>' +
                            '</div>' +
                            '<div class="ct-field-block">' +
                                '<div class="ct-field-label">Origen de Registro</div>' +
                                '<div class="ct-field-value">' + escapeHtml(cita.origen) + '</div>' +
                            '</div>' +
                            '<div class="ct-field-block">' +
                                '<div class="ct-field-label">Notas / Motivo</div>' +
                                '<div class="ct-field-value">' + escapeHtml(cita.note) + '</div>' +
                            '</div>' +
                        '</div>' +
                    '</div>';
            });
            html += '</div>';
            citasContainer.innerHTML = html;
        }

      // Botones de acción en el footer de la ficha
        var footerEl = document.getElementById('ctDetailFooterActions');
        var footerHtml = '';
        if (data.chat_url) {
            footerHtml += '<a href="' + escapeHtml(data.chat_url) + '" class="ct-btn ct-btn-primary"><i class="bi bi-whatsapp"></i> WhatsApp</a>';
        }
        if (data.edit_url) {
            footerHtml += '<a href="' + escapeHtml(data.edit_url) + '" class="ct-btn ct-btn-soft"><i class="bi bi-pencil"></i> Editar</a>';
        }
        if (data.delete_url) {
            footerHtml += '<a href="#" class="ct-btn ct-btn-soft text-danger eliminar-registro" style="border-color: #fecaca;" data-id="' + escapeHtml(data.id) + '" data-url="' + escapeHtml(data.delete_url) + '"><i class="bi bi-trash"></i> Eliminar</a>';
        }
        footerEl.innerHTML = footerHtml;
        footerEl.style.display = footerHtml ? 'flex' : 'none';

        overlay.classList.add('open');
        overlay.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    document.addEventListener('click', function (e) {
        var closeTrigger = e.target.closest('.js-close-contact-detail');
        if (closeTrigger) {
            e.preventDefault();
            closeContactDetail();
            return;
        }

        var trigger = e.target.closest('.js-open-contact-detail');
        if (trigger) {
            e.preventDefault();
            openContactDetail(trigger.dataset.contactId);
            return;
        }

        var accHeader = e.target.closest('.js-toggle-acc');
        if (accHeader) {
            var item = accHeader.closest('.ct-acc-item');
            if (item) {
                var isOpen = item.classList.toggle('open');
                var icon = accHeader.querySelector('.ct-acc-toggle-icon');
                if (icon) icon.textContent = isOpen ? '−' : '+';
            }
        }
    });

    if (overlay) {
        overlay.addEventListener('click', function (e) {
            if (e.target === overlay) {
                closeContactDetail();
            }
        });
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeContactDetail();
        }
    });
});
</script>

<script type="text/javascript">
$(document).ready(function() {
    function getSelectedIds() {
        return $('.select-item:checked').map(function() {
            return $(this).val();
        }).get();
    }

    function updateSelectedCount() {
        var count = $('.select-item:checked').length;
        $('#selected-count').text(count + (count === 1 ? ' contacto seleccionado' : ' contactos seleccionados'));
        if (count > 0) {
            $('#bulk-action-button').css('display', 'flex');
        } else {
            $('#bulk-action-button').hide();
        }
    }

    $('#select-all').change(function() {
        $('.select-item').prop('checked', $(this).is(':checked'));
        updateSelectedCount();
    });

    $('.select-item').change(function() {
        updateSelectedCount();
    });

    $('#move-to-group').click(function(e) {
        e.preventDefault();
        $('#move-to-group-modal').modal('show');
    });

    $('#move-to-group-confirm').click(function() {
        var selectedIds = getSelectedIds();
        var selectedGroupId = $('input[name="group"]:checked').val();
        if (!selectedGroupId) return;

        $.ajax({
            url: '/contacts/contacts/assigntogroup/' + selectedIds.join(',') + '?group_id=' + selectedGroupId,
            type: 'GET',
            success: function(result) {
                $('#move-to-group-modal').modal('hide');
                js.notify(result.message, 'success');
                setTimeout(function() { location.reload(); }, 1500);
            },
            error: function(xhr, status, error) {
                js.notify(error, 'error');
            }
        });
    });

    $('#move-to-agent').click(function(e) {
        e.preventDefault();
        $('#move-to-agent-modal').modal('show');
    });

    $('#move-to-agent-confirm').click(function() {
        var selectedIds = getSelectedIds();
        var selectedUserId = $('input[name="user"]:checked').val();
        if (!selectedUserId) return;

        $.ajax({
            url: '/contacts/contacts/assigntoagent/' + selectedIds.join(',') + '?user_id=' + selectedUserId,
            type: 'GET',
            success: function(result) {
                $('#move-to-agent-modal').modal('hide');
                js.notify(result.message, 'success');
                setTimeout(function() { location.reload(); }, 1500);
            },
            error: function(xhr, status, error) {
                js.notify(error, 'error');
            }
        });
    });

    $('#remove-from-agent').click(function(e) {
        e.preventDefault();
        $('#remove-from-agent-modal').modal('show');
    });

    $('#remove-from-agent-confirm').click(function() {
        var selectedIds = getSelectedIds();

        $.ajax({
            url: '/contacts/contacts/removeagent/' + selectedIds.join(','),
            type: 'GET',
            success: function(result) {
                $('#remove-from-agent-modal').modal('hide');
                js.notify(result.message, 'success');
                setTimeout(function() { location.reload(); }, 1500);
            },
            error: function(xhr, status, error) {
                js.notify(error, 'error');
            }
        });
    });

    $('#remove-from-group').click(function(e) {
        e.preventDefault();
        $('#remove-from-group-modal').modal('show');
    });

    $('#remove-from-group-confirm').click(function() {
        var selectedIds = getSelectedIds();
        var selectedGroupId = $('input[name="groupremove"]:checked').val();
        if (!selectedGroupId) return;

        $.ajax({
            url: '/contacts/contacts/removefromgroup/' + selectedIds.join(',') + '?group_id=' + selectedGroupId,
            type: 'GET',
            success: function(result) {
                $('#remove-from-group-modal').modal('hide');
                js.notify(result.message, 'success');
                setTimeout(function() { location.reload(); }, 1500);
            },
            error: function(xhr, status, error) {
                js.notify(error, 'error');
            }
        });
    });

    $('#delete-selected').click(function(e) {
        e.preventDefault();
        var selectedIds = getSelectedIds();

        Swal.fire({
            title: '¿Eliminar contactos seleccionados?',
            text: 'Se eliminarán ' + selectedIds.length + ' registros.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then(function(result) {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/contacts/contacts/bulkremove/' + selectedIds.join(','),
                    type: 'GET',
                    success: function(res) {
                        js.notify(res.message, 'success');
                        setTimeout(function() { location.reload(); }, 1500);
                    },
                    error: function(xhr, status, error) {
                        js.notify(error, 'error');
                    }
                });
            }
        });
    });
});
</script>