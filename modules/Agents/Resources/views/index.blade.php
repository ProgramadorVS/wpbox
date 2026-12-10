@extends('general.index', $setup)

@section('head')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    .ag-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, #00a884, #10b981);
        color: #fff;
        font-weight: 700;
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .ag-action-btn {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #475569;
        transition: all 0.15s ease;
        text-decoration: none !important;
        cursor: pointer;
    }
    .ag-action-btn:hover { transform: translateY(-1px); }
    .ag-action-btn.sched:hover { background: #f0fdfa; border-color: #99f6e4; color: #0f766e; }
    .ag-action-btn.login:hover { background: #ecfdf5; border-color: #a7f3d0; color: #059669; }
    .ag-action-btn.edit:hover { background: #eff6ff; border-color: #bfdbfe; color: #2563eb; }
    .ag-action-btn.del:hover { background: #fef2f2; border-color: #fecaca; color: #dc2626; }

    /* Modal Horarios Laborales (espejo de Doctores) */
    .ag-sched-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 1060;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(2px);
        overflow-y: auto;
        padding: 20px 12px;
    }
    .ag-sched-dialog {
        background: #ffffff;
        border-radius: 16px;
        max-width: 960px;
        margin: 16px auto;
        overflow: hidden;
        box-shadow: 0 22px 45px rgba(15, 23, 42, 0.25);
    }
    .ag-sched-header {
        background: linear-gradient(135deg, #0f172a 0%, #065f46 100%);
        color: #ffffff;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .ag-sched-close {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, 0.25);
        background: rgba(255, 255, 255, 0.1);
        color: #ffffff;
        font-size: 1.1rem;
        cursor: pointer;
    }
    .ag-sched-row {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 14px;
        margin-bottom: 10px;
        background: #ffffff;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }
    .ag-sched-row.is-off {
        background: #f8fafc;
        opacity: 0.78;
    }
    .ag-sched-day {
        min-width: 104px;
        font-weight: 700;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .ag-sched-times {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        flex: 1;
    }
    .ag-turno-group {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }
    .ag-time-input {
        height: 34px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 3px 6px;
        font-size: 0.8rem;
        font-weight: 600;
        color: #0f172a;
    }
    .ag-turno-tag {
        font-size: 0.68rem;
        font-weight: 800;
        background: #f1f5f9;
        color: #475569;
        padding: 3px 6px;
        border-radius: 6px;
    }

    /* =========================================================
       EXPERIENCIA MÓVIL EDGE-TO-EDGE + ACORDEONES (< 768px)
       ========================================================= */
    @media (max-width: 767.98px) {
        .card > .table-responsive {
            display: none !important;
        }

        /* Ajustar header para que "+ Nuevo Agente" nunca se salga */
        body.mapp-edge .main-content .card > .card-header .row {
            margin-left: 0 !important;
            margin-right: 0 !important;
            align-items: center !important;
            gap: 8px;
        }
        body.mapp-edge .main-content .card > .card-header [class*="col-"] {
            padding-left: 0 !important;
            padding-right: 0 !important;
            flex: 0 1 auto !important;
            max-width: 100% !important;
            width: auto !important;
        }
        body.mapp-edge .main-content .card > .card-header .text-right {
            margin-left: auto !important;
            text-align: right !important;
        }
        body.mapp-edge .main-content .card > .card-header h3 {
            font-size: 0.98rem !important;
            font-weight: 800 !important;
            margin: 0 !important;
        }
        body.mapp-edge .main-content .card > .card-header .btn {
            font-size: 0.74rem !important;
            padding: 6px 10px !important;
            border-radius: 9px !important;
            white-space: nowrap !important;
        }

        .ag-top-bar {
            padding: 8px 12px !important;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .ag-mobile-list {
            background: #ffffff;
        }

        .ag-mobile-acc {
            border: none;
            border-bottom: 1px solid #e2e8f0;
            border-radius: 0;
            background: #ffffff;
        }

        .ag-mobile-acc > .mapp-acc-trigger {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            padding: 12px;
            background: #ffffff;
            text-align: left;
            gap: 10px;
        }

        .ag-mobile-acc.is-open > .mapp-acc-trigger {
            background: #f8fafc;
        }

        .ag-mobile-acc > .mapp-acc-panel {
            padding: 10px 12px 12px 12px;
            background: #f8fafc;
            border-top: 1px dashed #e2e8f0;
        }

        .ag-mobile-title {
            font-size: 0.9rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
            word-break: break-word;
        }

        .ag-mobile-email {
            font-size: 0.75rem;
            color: #64748b;
            word-break: break-all;
            margin-top: 2px;
        }

        .ag-mobile-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
            margin-top: 6px;
        }

        .ag-mobile-badges .badge {
            font-size: 0.64rem;
            padding: 3px 7px;
            font-weight: 700;
        }

        .ag-mobile-actions-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 7px;
        }

        .ag-mobile-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 10px;
            border-radius: 9px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #1e293b !important;
            font-size: 0.78rem;
            font-weight: 700;
            text-decoration: none !important;
            cursor: pointer;
        }

        .ag-mobile-btn.sched { border-color: #99f6e4; color: #0f766e !important; background: #f0fdfa; }
        .ag-mobile-btn.login { border-color: #a7f3d0; color: #059669 !important; background: #ecfdf5; }
        .ag-mobile-btn.edit { border-color: #bfdbfe; color: #2563eb !important; background: #eff6ff; }
        .ag-mobile-btn.del { border-color: #fecaca; color: #dc2626 !important; background: #fef2f2; }

        /* Modal Horarios en móvil como Bottom Sheet */
        .ag-sched-backdrop {
            padding: 0;
        }
        .ag-sched-dialog {
            margin: 0;
            max-width: 100%;
            min-height: 100dvh;
            border-radius: 0;
        }
    }
</style>
@endsection

@section('contenttop')
<div class="d-flex justify-content-end px-3 pt-3 pb-2 ag-top-bar">
    <a href="{{ route('logs.index') }}" class="btn btn-sm btn-outline-primary" style="border-radius: 8px; font-weight: 700;">
        <i class="bi bi-journal-text mr-1"></i> Ver Logs
    </a>
</div>

{{-- Vista Móvil: Lista Edge-to-Edge con Acordeón de Acciones --}}
<div class="d-block d-md-none">
    <div class="ag-mobile-list">
        @foreach ($setup['items'] as $item)
            @php
                $param = [$setup['parameter_name'] => $item->id];
                $parts = preg_split('/\s+/', trim((string) $item->name));
                $initials = strtoupper(substr($parts[0] ?? 'A', 0, 1) . substr($parts[1] ?? '', 0, 1));
                $menus = $item->getAllowedAgentMenus();
            @endphp
            <div class="mapp-acc ag-mobile-acc">
                <button type="button" class="mapp-acc-trigger" data-mapp-acc-toggle aria-expanded="false">
                    <div class="d-flex align-items-start" style="gap: 10px; min-width: 0; flex: 1;">
                        <span class="ag-avatar">{{ $initials }}</span>
                        <div style="min-width: 0; flex: 1;">
                            <div class="ag-mobile-title">{{ $item->name }}</div>
                            <div class="ag-mobile-email">{{ $item->email }}</div>
                            <div class="ag-mobile-badges">
                                @if (empty($menus))
                                    <span class="badge badge-secondary">Solo Dashboard</span>
                                @else
                                    @foreach ($menus as $menuKey)
                                        <span class="badge badge-info">{{ $setup['available_menus'][$menuKey] ?? $menuKey }}</span>
                                    @endforeach
                                @endif

                                @if (!empty($setup['checador_enabled']) && $item->requiere_asistencia)
                                    <span class="badge badge-success">
                                        <i class="bi bi-clock"></i> {{ (int) ($item->horarios_activos_count ?? 0) }} turnos
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <span class="mapp-acc-chevron flex-shrink-0">
                        <i class="bi bi-chevron-down"></i>
                    </span>
                </button>

                <div class="mapp-acc-panel">
                    <div class="ag-mobile-actions-grid">
                        @if (!empty($setup['checador_enabled']))
                            <button type="button"
                                    class="ag-mobile-btn sched js-open-agent-horarios"
                                    data-url-get="{{ route('agent.horarios.get', ['agent' => $item->id]) }}"
                                    data-url-save="{{ route('agent.horarios.save', ['agent' => $item->id]) }}"
                                    data-agent-name="{{ $item->name }}">
                                <i class="bi bi-clock-history"></i> Horarios
                            </button>
                        @endif
                        <a href="{{ route($setup['webroute_path'].'loginas', ['agent' => $item->id]) }}" class="ag-mobile-btn login">
                            <i class="bi bi-box-arrow-in-right"></i> Entrar
                        </a>
                        <a href="{{ route($setup['webroute_path'].'edit', $param) }}" class="ag-mobile-btn edit">
                            <i class="bi bi-pencil"></i> Editar
                        </a>
                        <a href="{{ route($setup['webroute_path'].'delete', $param) }}"
                           class="ag-mobile-btn del"
                           onclick="return window.sysConfirmLink(event, this, '¿Seguro que deseas eliminar este agente?', { confirmText: 'Sí, eliminar' })">
                            <i class="bi bi-trash"></i> Eliminar
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<script>
    document.body.classList.add('mapp-edge');
</script>
@endsection

@section('tbody')
@foreach ($setup['items'] as $item)
    @php
        $param = [$setup['parameter_name'] => $item->id];
        $parts = preg_split('/\s+/', trim((string) $item->name));
        $initials = strtoupper(substr($parts[0] ?? 'A', 0, 1) . substr($parts[1] ?? '', 0, 1));
        $menus = $item->getAllowedAgentMenus();
    @endphp
    <tr>
        <td>
            <div class="d-flex align-items-center" style="gap: 10px;">
                <span class="ag-avatar">{{ $initials }}</span>
                <div>
                    <div class="font-weight-bold text-dark">{{ $item->name }}</div>
                    <div class="d-flex flex-wrap align-items-center" style="gap: 4px;">
                        <span class="badge badge-success" style="font-size: 0.68rem;">Agente (Staff)</span>
                        @if (!empty($setup['checador_enabled']) && $item->requiere_asistencia)
                            <span class="badge badge-light border text-dark" style="font-size: 0.68rem;">
                                <i class="bi bi-clock text-success"></i> {{ (int) ($item->horarios_activos_count ?? 0) }} turnos
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </td>
        <td class="text-muted">{{ $item->email }}</td>
        <td>
            @if (empty($menus))
                <span class="badge badge-secondary">Solo Dashboard</span>
            @else
                @foreach ($menus as $menuKey)
                    <span class="badge badge-info mr-1 mb-1">{{ $setup['available_menus'][$menuKey] ?? $menuKey }}</span>
                @endforeach
            @endif
        </td>
        <td style="white-space: nowrap;">
            <div class="d-inline-flex align-items-center" style="gap: 6px;">
                @if (!empty($setup['checador_enabled']))
                    <button type="button"
                            class="ag-action-btn sched js-open-agent-horarios"
                            title="Configurar horarios laborales"
                            data-url-get="{{ route('agent.horarios.get', ['agent' => $item->id]) }}"
                            data-url-save="{{ route('agent.horarios.save', ['agent' => $item->id]) }}"
                            data-agent-name="{{ $item->name }}">
                        <i class="bi bi-clock-history"></i>
                    </button>
                @endif
                <a href="{{ route($setup['webroute_path'].'loginas', ['agent' => $item->id]) }}" class="ag-action-btn login" title="Entrar como este agente">
                    <i class="bi bi-box-arrow-in-right"></i>
                </a>
                <a href="{{ route($setup['webroute_path'].'edit', $param) }}" class="ag-action-btn edit" title="Editar agente">
                    <i class="bi bi-pencil"></i>
                </a>
                <a href="{{ route($setup['webroute_path'].'delete', $param) }}"
                   class="ag-action-btn del"
                   title="Eliminar agente"
                   onclick="return window.sysConfirmLink(event, this, '¿Seguro que deseas eliminar este agente?', { confirmText: 'Sí, eliminar' })">
                    <i class="bi bi-trash"></i>
                </a>
            </div>
        </td>
    </tr>
@endforeach
@endsection

@if (!empty($setup['checador_enabled']))
@section('js')
<div id="agentHorariosModal" class="ag-sched-backdrop" role="dialog" aria-modal="true">
    <div class="ag-sched-dialog">
        <div class="ag-sched-header">
            <div class="font-weight-bold" style="font-size: 1rem;">
                <i class="bi bi-clock mr-2"></i>
                <span>Horarios Laborales · </span>
                <span id="agSchedAgentName"></span>
            </div>
            <button type="button" class="ag-sched-close" id="agSchedCloseBtn">&times;</button>
        </div>

        <div class="p-3 p-md-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-3" style="gap: 10px;">
                <small class="text-muted">Activa cada día laboral y define 1 o 2 turnos (horario corrido o quebrado).</small>
                <button type="button" class="btn btn-sm btn-outline-primary" id="agSchedCopyMonBtn" style="border-radius: 8px; font-weight: 700;">
                    <i class="bi bi-files mr-1"></i> Copiar Lunes a Lun–Vie
                </button>
            </div>

            <div id="agSchedAlert" class="alert alert-danger d-none py-2 px-3 small"></div>
            <div id="agSchedRows"></div>
        </div>

        <div class="px-4 py-3 d-flex justify-content-end" style="background: #f8fafc; border-top: 1px solid #e2e8f0; gap: 8px;">
            <button type="button" class="btn btn-outline-secondary" id="agSchedCancelBtn" style="border-radius: 9px; font-weight: 700;">Cancelar</button>
            <button type="button" class="btn btn-success" id="agSchedSaveBtn" style="background: #00a884; border-color: #00a884; border-radius: 9px; font-weight: 700;">
                <i class="bi bi-check-lg mr-1"></i> Guardar Horarios
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var modal = document.getElementById('agentHorariosModal');
    var rowsBox = document.getElementById('agSchedRows');
    var nameSpan = document.getElementById('agSchedAgentName');
    var alertBox = document.getElementById('agSchedAlert');
    var saveBtn = document.getElementById('agSchedSaveBtn');
    var copyMonBtn = document.getElementById('agSchedCopyMonBtn');
    var currentSaveUrl = '';
    var currentData = [];

    function closeModal() {
        modal.style.display = 'none';
        alertBox.classList.add('d-none');
    }

    document.getElementById('agSchedCloseBtn').onclick = closeModal;
    document.getElementById('agSchedCancelBtn').onclick = closeModal;
    modal.addEventListener('click', function (e) {
        if (e.target === modal) closeModal();
    });

    function renderRows() {
        rowsBox.innerHTML = '';
        currentData.forEach(function (d, idx) {
            var row = document.createElement('div');
            row.className = 'ag-sched-row' + (d.activo ? '' : ' is-off');
            row.innerHTML =
                '<label class="ag-sched-day mb-0" style="cursor:pointer;">' +
                    '<input type="checkbox" class="js-day-active" data-idx="' + idx + '" ' + (d.activo ? 'checked' : '') + '>' +
                    '<span>' + d.nombre + '</span>' +
                '</label>' +
                (d.activo
                    ? '<div class="ag-sched-times">' +
                        '<div class="ag-turno-group">' +
                            '<span class="ag-turno-tag">T1</span>' +
                            '<input type="time" class="ag-time-input js-t1-ini" data-idx="' + idx + '" value="' + d.t1_inicio + '">' +
                            '<span class="small text-muted">a</span>' +
                            '<input type="time" class="ag-time-input js-t1-fin" data-idx="' + idx + '" value="' + d.t1_fin + '">' +
                        '</div>' +
                        '<label class="mb-0 mx-1 small font-weight-bold text-primary d-inline-flex align-items-center" style="gap:4px;cursor:pointer;white-space:nowrap;">' +
                            '<input type="checkbox" class="js-has-t2" data-idx="' + idx + '" ' + (d.tiene_t2 ? 'checked' : '') + '> + 2do' +
                        '</label>' +
                        (d.tiene_t2
                            ? '<div class="ag-turno-group">' +
                                '<span class="ag-turno-tag">T2</span>' +
                                '<input type="time" class="ag-time-input js-t2-ini" data-idx="' + idx + '" value="' + d.t2_inicio + '">' +
                                '<span class="small text-muted">a</span>' +
                                '<input type="time" class="ag-time-input js-t2-fin" data-idx="' + idx + '" value="' + d.t2_fin + '">' +
                              '</div>'
                            : '') +
                      '</div>'
                    : '<div class="small text-muted">Día de descanso / Sin turno asignado</div>');
            rowsBox.appendChild(row);
        });
    }

    rowsBox.addEventListener('change', function (e) {
        var idx = Number(e.target.getAttribute('data-idx'));
        if (isNaN(idx) || !currentData[idx]) return;

        if (e.target.classList.contains('js-day-active')) {
            currentData[idx].activo = e.target.checked;
            renderRows();
        } else if (e.target.classList.contains('js-has-t2')) {
            currentData[idx].tiene_t2 = e.target.checked;
            renderRows();
        } else if (e.target.classList.contains('js-t1-ini')) {
            currentData[idx].t1_inicio = e.target.value;
        } else if (e.target.classList.contains('js-t1-fin')) {
            currentData[idx].t1_fin = e.target.value;
        } else if (e.target.classList.contains('js-t2-ini')) {
            currentData[idx].t2_inicio = e.target.value;
        } else if (e.target.classList.contains('js-t2-fin')) {
            currentData[idx].t2_fin = e.target.value;
        }
    });

    copyMonBtn.addEventListener('click', function () {
        var lunes = currentData.find(function (x) { return Number(x.dia) === 1; });
        if (!lunes) return;
        currentData.forEach(function (d) {
            if (d.dia >= 2 && d.dia <= 5) {
                d.activo = lunes.activo;
                d.t1_inicio = lunes.t1_inicio;
                d.t1_fin = lunes.t1_fin;
                d.tiene_t2 = lunes.tiene_t2;
                d.t2_inicio = lunes.t2_inicio;
                d.t2_fin = lunes.t2_fin;
            }
        });
        renderRows();
    });

    document.querySelectorAll('.js-open-agent-horarios').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var urlGet = this.getAttribute('data-url-get');
            currentSaveUrl = this.getAttribute('data-url-save');
            nameSpan.textContent = this.getAttribute('data-agent-name') || '';
            alertBox.classList.add('d-none');
            rowsBox.innerHTML = '<div class="text-center py-4 text-muted">Cargando horarios...</div>';
            modal.style.display = 'block';

            fetch(urlGet, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (!res.status) {
                        alertBox.textContent = res.message || 'No se pudieron cargar los horarios.';
                        alertBox.classList.remove('d-none');
                        return;
                    }
                    currentData = res.horarios || [];
                    renderRows();
                })
                .catch(function () {
                    alertBox.textContent = 'Error de red al cargar horarios.';
                    alertBox.classList.remove('d-none');
                });
        });
    });

    saveBtn.addEventListener('click', function () {
        if (!currentSaveUrl) return;
        alertBox.classList.add('d-none');
        saveBtn.disabled = true;

        var csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

        fetch(currentSaveUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrf
            },
            body: JSON.stringify({ horarios: currentData })
        })
        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
        .then(function (res) {
            saveBtn.disabled = false;
            if (!res.ok || !res.data.status) {
                alertBox.textContent = (res.data && res.data.message) ? res.data.message : 'Error al guardar.';
                alertBox.classList.remove('d-none');
                return;
            }
            closeModal();
            window.location.reload();
        })
        .catch(function () {
            saveBtn.disabled = false;
            alertBox.textContent = 'Error de red al guardar horarios.';
            alertBox.classList.remove('d-none');
        });
    });
});
</script>
@endsection
@endif