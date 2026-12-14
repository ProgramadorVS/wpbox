@extends('general.index', $setup)

@section('head')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    :root {
        --ct-primary: #00a884;
        --ct-primary-dark: #008f6f;
        --ct-slate: #0f172a;
        --ct-border: #e2e8f0;
        --ct-soft: #f8fafc;
    }

    /* Barra superior de acciones */
    .ct-actions-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 16px;
    }

    .ct-actions-group {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }

    /* Acordeón de acciones secundarias (PC: transparente en línea) */
    .ct-sec-acc {
        border: none;
        border-radius: 0;
        background: transparent;
        overflow: visible;
    }
    .ct-sec-acc > .mapp-acc-trigger {
        display: none;
    }
    .ct-sec-acc > .mapp-acc-panel {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        padding: 0;
        border-top: none;
        background: transparent;
    }

    .ct-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 10px;
        font-size: 0.82rem;
        font-weight: 600;
        border: 1px solid transparent;
        transition: all 0.18s ease;
        text-decoration: none !important;
        cursor: pointer;
    }

    .ct-btn-primary {
        background: var(--ct-primary);
        color: #ffffff !important;
        box-shadow: 0 2px 6px rgba(0, 168, 132, 0.25);
    }

    .ct-btn-primary:hover {
        background: var(--ct-primary-dark);
        transform: translateY(-1px);
    }

    .ct-btn-soft {
        background: #ffffff;
        color: #334155 !important;
        border-color: #cbd5e1;
    }

    .ct-btn-soft:hover {
        background: #f1f5f9;
        color: #0f172a !important;
    }

    /* Buscador y Filtros siempre visibles en PC */
    .ct-filter-card {
        background: #f8fafc;
        border: 1px solid var(--ct-border);
        border-radius: 14px;
        padding: 14px 16px;
        margin-bottom: 16px;
    }

    /* En PC, el acordeón de filtros se vuelve invisible al grid (.row) */
    @media (min-width: 768px) {
        .ct-filters-acc-col,
        .ct-filters-acc,
        .ct-filters-acc > .mapp-acc-panel,
        .ct-filters-acc-row {
            display: contents !important;
        }
        .ct-filters-acc > .mapp-acc-trigger {
            display: none !important;
        }
    }

    .ct-search-wrap {
        position: relative;
        flex: 1;
        min-width: 200px;
    }

    .ct-search-input {
        width: 100%;
        height: 42px;
        padding: 8px 38px 8px 38px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        font-size: 0.9rem;
        color: #0f172a;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .ct-search-input:focus {
        outline: none;
        border-color: var(--ct-primary);
        box-shadow: 0 0 0 3px rgba(0, 168, 132, 0.15);
    }

    .ct-search-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #64748b;
        font-size: 1rem;
        pointer-events: none;
    }

    .ct-clear-btn {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        width: 24px;
        height: 24px;
        border-radius: 50%;
        border: none;
        background: #e2e8f0;
        color: #475569;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 0.85rem;
        padding: 0;
    }

    .ct-clear-btn:hover {
        background: #cbd5e1;
        color: #0f172a;
    }

    .ct-filter-select {
        height: 42px;
        border-radius: 10px !important;
        border: 1px solid #cbd5e1 !important;
        background-color: #ffffff !important;
        color: #1e293b !important;
        font-size: 0.85rem !important;
        font-weight: 600 !important;
        padding: 0 12px !important;
    }

    /* Barra de acciones masivas */
    .ct-bulk-bar {
        display: none;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        border-radius: 10px;
        padding: 10px 14px;
        margin-bottom: 14px;
    }

    /* Tabla moderna PC */
    .ct-table-wrap {
        border: 1px solid var(--ct-border);
        border-radius: 14px;
        overflow: hidden;
        background: #ffffff;
    }

    .ct-table {
        width: 100%;
        margin-bottom: 0;
        border-collapse: collapse;
    }

    .ct-table thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 12px 14px;
        border-bottom: 1px solid var(--ct-border);
        white-space: nowrap;
    }

    .ct-table tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: background-color 0.15s ease;
    }

    .ct-table tbody tr:last-child {
        border-bottom: none;
    }

    .ct-table tbody tr:hover {
        background-color: #f8fafc;
    }

    /* Fila completa rojo bajito para contactos inactivos */
    .ct-table tbody tr.ct-row-inactive,
    .ct-table tbody tr.ct-row-inactive td {
        background-color: #fef2f2 !important;
        border-bottom-color: #fecaca !important;
    }

    .ct-table tbody tr.ct-row-inactive:hover,
    .ct-table tbody tr.ct-row-inactive:hover td {
        background-color: #fee2e2 !important;
    }

    .ct-table tbody td {
        padding: 11px 14px;
        vertical-align: middle;
        font-size: 0.86rem;
        color: #1e293b;
    }

    .ct-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, #00a884 0%, #10b981 100%);
        color: #ffffff;
        font-weight: 700;
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .ct-avatar.inactive {
        background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
    }

    .ct-name-link {
        font-weight: 700;
        color: #0f172a;
        cursor: pointer;
        text-decoration: none;
        display: block;
        line-height: 1.25;
    }

    .ct-name-link:hover {
        color: var(--ct-primary);
    }

    .ct-exp-badge {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 6px;
        font-size: 0.7rem;
        font-weight: 700;
        background: #f1f5f9;
        color: #475569;
        margin-top: 2px;
        margin-right: 4px;
    }

    .ct-exp-badge.primera-vez {
        background: #fefce8;
        color: #854d0e;
        border: 1px solid #fde047;
    }

    .ct-status-badge {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 6px;
        font-size: 0.68rem;
        font-weight: 700;
        margin-top: 2px;
    }

    .ct-status-badge.inactive {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fca5a5;
    }

    .ct-group-chip {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 20px;
        font-size: 0.72rem;
        font-weight: 700;
        background: #ecfdf5;
        color: #065f46;
        border: 1px solid #a7f3d0;
        text-decoration: none !important;
        margin: 2px 3px 2px 0;
    }

    .ct-group-chip:hover {
        background: #00a884;
        color: #ffffff !important;
        border-color: #00a884;
    }

    .ct-icon-btn {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #475569;
        transition: all 0.15s ease;
        text-decoration: none !important;
        cursor: pointer;
        padding: 0;
    }

    .ct-icon-btn:hover {
        transform: translateY(-1px);
    }

    .ct-icon-btn.view:hover { background: #eff6ff; border-color: #bfdbfe; color: #2563eb; }
    .ct-icon-btn.chat:hover { background: #ecfdf5; border-color: #a7f3d0; color: #059669; }
    .ct-icon-btn.edit:hover { background: #fefce8; border-color: #fde047; color: #b45309; }
    .ct-icon-btn.toggle-off:hover { background: #fff7ed; border-color: #fed7aa; color: #c2410c; }
    .ct-icon-btn.toggle-on:hover { background: #ecfdf5; border-color: #a7f3d0; color: #059669; }
    .ct-icon-btn.del:hover { background: #fef2f2; border-color: #fecaca; color: #dc2626; }

    /* Lista Táctil Móvil estilo App Nativa */
    .ct-mobile-list {
        border: 1px solid var(--ct-border);
        border-radius: 14px;
        overflow: hidden;
        background: #ffffff;
    }

    .ct-mobile-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 11px;
        padding: 12px 12px;
        border-bottom: 1px solid #e2e8f0;
        background: #ffffff;
        cursor: pointer;
        transition: background-color 0.15s ease;
        -webkit-tap-highlight-color: rgba(0, 168, 132, 0.12);
    }

    .ct-mobile-item.inactive {
        background-color: #fef2f2 !important;
        border-bottom-color: #fecaca !important;
    }

    .ct-mobile-item:last-child {
        border-bottom: none;
    }

    .ct-mobile-item:active {
        background: #f1f5f9;
    }

    .ct-mobile-item.inactive:active {
        background-color: #fee2e2 !important;
    }

    .ct-mobile-title {
        font-size: 0.88rem;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.25;
        word-break: break-word;
    }

    .ct-mobile-meta {
        font-size: 0.74rem;
        color: #64748b;
        margin-top: 3px;
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        align-items: center;
    }

    .ct-mobile-arrow {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: #f1f5f9;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 0.82rem;
    }

    /* Modal / Ficha Datos Paciente (PC y Móvil estilo App Nativa) */
    .ct-detail-overlay {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 1050;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(3px);
        overflow-y: auto;
        padding: 20px;
    }

    .ct-detail-overlay.open {
        display: flex;
        align-items: flex-start;
        justify-content: center;
    }

    .ct-detail-sheet {
        background: #f8fafc;
        width: 100%;
        max-width: 680px;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.3);
        margin: auto 0;
        display: flex;
        flex-direction: column;
        max-height: 92vh;
    }

    .ct-detail-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        color: #ffffff;
        padding: 14px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 3px solid var(--ct-primary);
        flex-shrink: 0;
    }

    .ct-detail-header h4 {
        margin: 0;
        color: #ffffff;
        font-size: 1.05rem;
        font-weight: 700;
    }

    .ct-detail-back-btn {
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.25);
        color: #ffffff;
        border-radius: 8px;
        padding: 5px 12px;
        font-size: 0.82rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .ct-detail-back-btn:hover {
        background: rgba(255, 255, 255, 0.24);
    }

    .ct-detail-body {
        padding: 16px 18px;
        overflow-y: auto;
        flex: 1;
    }

    .ct-info-panel {
        background: #ffffff;
        border: 1px solid var(--ct-border);
        border-radius: 12px;
        padding: 14px 16px;
        margin-bottom: 16px;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
    }

    .ct-field-block {
        padding: 8px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .ct-field-block:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .ct-field-label {
        font-size: 0.78rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 3px;
    }

    .ct-field-value {
        font-size: 0.92rem;
        color: #334155;
        word-break: break-word;
    }

    /* Acordeón de Historial de Citas (+ / -) */
    .ct-section-title {
        font-size: 0.98rem;
        font-weight: 800;
        color: #0f172a;
        margin: 4px 0 10px 2px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .ct-accordion-list {
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        overflow: hidden;
        background: #ffffff;
    }

    .ct-acc-item {
        border-bottom: 1px solid #e2e8f0;
    }

    .ct-acc-item:last-child {
        border-bottom: none;
    }

    .ct-acc-header {
        width: 100%;
        background: #f8fafc;
        border: none;
        padding: 12px 14px;
        display: flex;
        align-items: center;
        gap: 10px;
        text-align: left;
        cursor: pointer;
        transition: background-color 0.15s ease;
    }

    .ct-acc-header:hover {
        background: #f1f5f9;
    }

    .ct-acc-toggle-icon {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #94a3b8;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 0.95rem;
        flex-shrink: 0;
        line-height: 1;
    }

    .ct-acc-item.open .ct-acc-header {
        background: #ecfdf5;
    }

    .ct-acc-item.open .ct-acc-toggle-icon {
        background: var(--ct-primary);
    }

    .ct-acc-title {
        font-size: 0.86rem;
        font-weight: 700;
        color: #0f172a;
        flex: 1;
    }

    .ct-acc-body {
        display: none;
        padding: 12px 16px;
        background: #ffffff;
        border-top: 1px solid #e2e8f0;
        font-size: 0.86rem;
    }

    .ct-acc-item.open .ct-acc-body {
        display: block;
    }

    .ct-detail-footer {
        background: #ffffff;
        border-top: 1px solid var(--ct-border);
        padding: 12px 18px;
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        justify-content: flex-end;
        flex-shrink: 0;
    }

    .ct-pagination-wrap {
        margin-top: 18px;
        display: flex;
        justify-content: flex-end;
    }

    .swal2-container {
        z-index: 2000 !important;
    }

    /* =========================================================
       EXPERIENCIA APP NATIVA EN MÓVIL (< 768px) — PC INTACTO
       ========================================================= */
    @media (max-width: 767.98px) {
        .ct-actions-bar {
            padding: 10px 12px;
            margin-bottom: 0;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }
        .ct-actions-group {
            width: 100%;
            flex-direction: column;
            align-items: stretch;
            gap: 8px;
        }
        .ct-btn {
            justify-content: center;
            padding: 9px 12px;
            font-size: 0.8rem;
        }
        .ct-actions-group > .ct-btn-primary {
            width: 100%;
        }

        /* Acordeón de herramientas secundarias en móvil */
        .ct-sec-acc {
            width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #ffffff;
            overflow: hidden;
        }
        .ct-sec-acc > .mapp-acc-trigger {
            display: flex;
            padding: 8px 12px;
            font-size: 0.74rem;
            background: #f8fafc;
        }
        .ct-sec-acc > .mapp-acc-panel {
            display: none;
            padding: 8px;
            border-top: 1px solid #e2e8f0;
            background: #ffffff;
            flex-direction: row;
            flex-wrap: wrap;
            gap: 6px;
        }
        .ct-sec-acc.is-open > .mapp-acc-panel {
            display: flex;
        }
        .ct-sec-acc .ct-btn {
            flex: 1 1 46%;
            padding: 8px 8px;
            font-size: 0.74rem;
        }

        /* Buscador + Acordeón de filtros edge-to-edge */
        .ct-filter-card {
            border: none;
            border-bottom: 1px solid #e2e8f0;
            border-radius: 0;
            padding: 10px 12px;
            margin-bottom: 0;
            background: #f8fafc;
        }
        .ct-filter-card label[for="contacts-search-q"] {
            display: none !important;
        }
        .ct-search-input {
            height: 40px;
            font-size: 0.86rem;
        }
        .ct-filter-select {
            height: 38px;
            font-size: 0.8rem !important;
        }
        .ct-filters-acc-col {
            margin-bottom: 8px;
        }
        .ct-filters-acc {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #ffffff;
        }
        .ct-filters-acc > .mapp-acc-trigger {
            display: flex;
            padding: 8px 12px;
            font-size: 0.74rem;
            background: #ffffff;
        }
        .ct-filters-acc > .mapp-acc-panel {
            padding: 10px 10px 4px 10px;
            background: #ffffff;
        }
        .ct-filter-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            border-radius: 999px;
            background: #00a884;
            color: #ffffff;
            font-size: 0.65rem;
            font-weight: 800;
            margin-left: 6px;
        }

        /* Lista móvil de borde a borde */
        .ct-mobile-list {
            border: none;
            border-radius: 0;
            border-bottom: 1px solid #e2e8f0;
        }
        .ct-avatar-sm {
            width: 38px;
            height: 38px;
            font-size: 0.78rem;
        }

        .ct-pagination-wrap {
            justify-content: center;
            padding: 12px 10px 18px 10px;
            margin-top: 0;
            background: #ffffff;
        }

        /* Ficha detalle pantalla completa nativa */
        .ct-detail-overlay {
            padding: 0;
            overflow: hidden;
        }
        .ct-detail-sheet {
            max-width: 100%;
            height: 100%;
            height: 100dvh;
            max-height: 100%;
            max-height: 100dvh;
            border-radius: 0;
        }
        .ct-detail-body {
            min-height: 0;
            padding: 12px;
            -webkit-overflow-scrolling: touch;
        }
        .ct-detail-footer {
            justify-content: space-between;
            padding: 12px 12px calc(14px + env(safe-area-inset-bottom)) 12px;
            box-shadow: 0 -4px 12px rgba(15, 23, 42, 0.08);
        }
        .ct-detail-footer .ct-btn {
            flex: 1;
            min-height: 42px;
            white-space: nowrap;
        }
    }
</style>
@endsection

@section('cardbody')

@php
    $isOwner = auth()->user()->hasRole('owner');
    $canOpenChat = !auth()->user()->hasRole('client') && auth()->user()->hasAgentMenuAccess('chat');
    $syncExternal = !empty($setup['sync_external_contacts']);
    $agentEnable = ($setup['agent_enable'] ?? 'false') == 'true';
    $estadoActual = $setup['estado_actual'] ?? 'activos';
    $contactLabelSingular = $setup['companyLabels']['contact_singular'] ?? 'Paciente';
    $responsableLabel = $setup['companyLabels']['responsable_singular'] ?? 'Doctor';
    $contactsJsonMap = [];

    $activeExtraFilters = ($estadoActual !== 'activos' ? 1 : 0)
        + (request('group') !== null && request('group') !== '' ? 1 : 0)
        + ($agentEnable && request('user_id') !== null && request('user_id') !== '' ? 1 : 0);
@endphp

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show m-2 m-md-0 mb-md-3" role="alert">
        <i class="bi bi-exclamation-triangle-fill mr-1"></i>
        {{ $errors->first() }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<!-- Modales de Acciones Masivas -->
<div class="modal fade" id="move-to-group-modal" tabindex="-1" role="dialog" aria-labelledby="moveToGroupModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="moveToGroupModalLabel">{{ __('Asignar Grupo') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                @php
                    foreach ($setup['groups'] as $group) {
                        echo '<div class="form-check mb-2">';
                        echo '<input class="form-check-input" type="radio" name="group" id="group-add-' . e($group->id) . '" value="' . e($group->id) . '">';
                        echo '<label class="form-check-label" for="group-add-' . e($group->id) . '">' . e($group->name) . '</label>';
                        echo '</div>';
                    }
                @endphp
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Cerrar') }}</button>
                <button type="button" class="btn btn-green" id="move-to-group-confirm">{{ __('Agregar') }}</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="remove-from-group-modal" tabindex="-1" role="dialog" aria-labelledby="removeFromGroupModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="removeFromGroupModalLabel">{{ __('Eliminar del Grupo') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                @php
                    foreach ($setup['groups'] as $group) {
                        echo '<div class="form-check mb-2">';
                        echo '<input class="form-check-input" type="radio" name="groupremove" id="group-rem-' . e($group->id) . '" value="' . e($group->id) . '">';
                        echo '<label class="form-check-label" for="group-rem-' . e($group->id) . '">' . e($group->name) . '</label>';
                        echo '</div>';
                    }
                @endphp
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Cerrar') }}</button>
                <button type="button" class="btn btn-green" id="remove-from-group-confirm">{{ __('Eliminar') }}</button>
            </div>
        </div>
    </div>
</div>

@if($agentEnable)
<div class="modal fade" id="move-to-agent-modal" tabindex="-1" role="dialog" aria-labelledby="moveToAgentModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="moveToAgentModalLabel">{{ __('Asignar Agente') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                @php
                    foreach ($setup['users'] as $user) {
                        echo '<div class="form-check mb-2">';
                        echo '<input class="form-check-input" type="radio" name="user" id="user-' . e($user->id) . '" value="' . e($user->id) . '">';
                        echo '<label class="form-check-label" for="user-' . e($user->id) . '">' . e($user->name) . '</label>';
                        echo '</div>';
                    }
                @endphp
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Cerrar') }}</button>
                <button type="button" class="btn btn-green" id="move-to-agent-confirm">{{ __('Agregar') }}</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="remove-from-agent-modal" tabindex="-1" role="dialog" aria-labelledby="removeFromAgentModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="removeFromAgentModalLabel">{{ __('Eliminar el Agente') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <p class="mb-0">{{ __('¿Estás seguro que deseas eliminar el agente de los contactos seleccionados?') }}</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Cerrar') }}</button>
                <button type="button" class="btn btn-danger" id="remove-from-agent-confirm">{{ __('Eliminar') }}</button>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Barra de Acciones Principales (PC: en fila | Móvil: Botón principal + Acordeón de herramientas) -->
<div class="ct-actions-bar">
    <div class="ct-actions-group">
        <a href="{{ $setup['contacts_action_link'] }}" class="ct-btn ct-btn-primary">
            <i class="bi bi-person-plus-fill"></i> {{ $setup['contacts_action_name'] }}
        </a>

        <div class="mapp-acc ct-sec-acc">
            <button type="button" class="mapp-acc-trigger" data-mapp-acc-toggle aria-expanded="false">
                <span class="d-inline-flex align-items-center">
                    <i class="bi bi-grid mr-2" style="color: #00a884; font-size: 0.9rem;"></i>
                    <span>Grupos, Campos y Excel</span>
                </span>
                <span class="mapp-acc-chevron">
                    <i class="bi bi-chevron-down"></i>
                </span>
            </button>
            <div class="mapp-acc-panel">
                <a href="{{ $setup['contacts_action_link2'] }}" class="ct-btn ct-btn-soft">
                    <i class="bi bi-collection"></i> {{ $setup['contacts_action_name2'] }}
                </a>
                @if($isOwner)
                    <a href="{{ $setup['contacts_action_link3'] }}" class="ct-btn ct-btn-soft">
                        <i class="bi bi-ui-checks-grid"></i> {{ $setup['contacts_action_name3'] }}
                    </a>
                @endif
                <a href="{{ $setup['contacts_action_link4'] }}" class="ct-btn ct-btn-soft">
                    <i class="bi bi-file-earmark-excel"></i> {{ $setup['contacts_action_name4'] }}
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Barra de Búsqueda y Filtros (PC: 1 fila | Móvil: Buscador + Acordeón de filtros) -->
<form method="GET" action="{{ route('contacts.index') }}" id="contacts-filter-form" class="ct-filter-card">
    <div class="row align-items-end">
        <div class="col-12 col-md-4 mb-2 mb-md-0">
            <label for="contacts-search-q" class="text-xs font-weight-bold text-uppercase text-muted mb-1 d-block">
                Buscar {{ $contactLabelSingular }} (Nombre, Expediente o Teléfono)
            </label>
            <div class="ct-search-wrap">
                <i class="bi bi-search ct-search-icon"></i>
                <input
                    type="text"
                    name="q"
                    id="contacts-search-q"
                    class="ct-search-input"
                    value="{{ request('q') }}"
                    placeholder="Buscar nombre, expediente o teléfono..."
                    autocomplete="off"
                >
                <button type="button" id="clear-search-q" class="ct-clear-btn" title="Limpiar búsqueda" style="{{ request('q') ? '' : 'display:none;' }}">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        </div>

        <div class="col-12 ct-filters-acc-col">
            <div class="mapp-acc ct-filters-acc">
                <button type="button" class="mapp-acc-trigger" data-mapp-acc-toggle aria-expanded="false">
                    <span class="d-inline-flex align-items-center">
                        <i class="bi bi-sliders2 mr-2" style="color: #00a884; font-size: 0.9rem;"></i>
                        <span>Filtros (Estado, Grupos{{ $agentEnable ? ', Agente' : '' }})</span>
                        @if($activeExtraFilters > 0)
                            <span class="ct-filter-badge">{{ $activeExtraFilters }}</span>
                        @endif
                    </span>
                    <span class="mapp-acc-chevron">
                        <i class="bi bi-chevron-down"></i>
                    </span>
                </button>

                <div class="mapp-acc-panel">
                    <div class="row ct-filters-acc-row">
                        <div class="col-6 col-md-2 mb-2 mb-md-0">
                            <label for="filter-estado" class="text-xs font-weight-bold text-uppercase text-muted mb-1 d-block">
                                Estado
                            </label>
                            <select name="estado" id="filter-estado" class="form-control ct-filter-select">
                                <option value="activos" {{ $estadoActual === 'activos' ? 'selected' : '' }}>Activos</option>
                                <option value="inactivos" {{ $estadoActual === 'inactivos' ? 'selected' : '' }}>Inactivos</option>
                                <option value="todos" {{ $estadoActual === 'todos' ? 'selected' : '' }}>Todos</option>
                            </select>
                        </div>

                        <div class="col-6 {{ $agentEnable ? 'col-md-2' : 'col-md-3' }} mb-2 mb-md-0">
                            <label for="filter-group" class="text-xs font-weight-bold text-uppercase text-muted mb-1 d-block">
                                {{ __('Groups') }}
                            </label>
                            <select name="group" id="filter-group" class="form-control ct-filter-select">
                                <option value="">Todos los grupos</option>
                                <option value="none" {{ request('group') === 'none' ? 'selected' : '' }}>[SIN GRUPO]</option>
                                @php
                                    $selectedGroup = (string) request('group', '');
                                    foreach ($setup['filter_groups'] as $grp) {
                                        $sel = ((string) $grp->id === $selectedGroup) ? 'selected' : '';
                                        echo '<option value="' . e($grp->id) . '" ' . $sel . '>' . e($grp->name) . '</option>';
                                    }
                                @endphp
                            </select>
                        </div>

                        @if($agentEnable)
                        <div class="col-12 col-md-2 mb-2 mb-md-0">
                            <label for="filter-agent" class="text-xs font-weight-bold text-uppercase text-muted mb-1 d-block">
                                {{ __('Agente') }}
                            </label>
                            <select name="user_id" id="filter-agent" class="form-control ct-filter-select">
                                <option value="">Todos</option>
                                <option value="none" {{ request('user_id') === 'none' ? 'selected' : '' }}>[SIN AGENTE]</option>
                                @php
                                    $selectedAgent = (string) request('user_id', '');
                                    foreach ($setup['users'] as $usr) {
                                        $sel = ((string) $usr->id === $selectedAgent) ? 'selected' : '';
                                        echo '<option value="' . e($usr->id) . '" ' . $sel . '>' . e($usr->name) . '</option>';
                                    }
                                @endphp
                            </select>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 {{ $agentEnable ? 'col-md-2' : 'col-md-3' }} d-flex" style="gap: 8px;">
            <button type="submit" class="ct-btn ct-btn-primary w-100 justify-content-center" style="height: 40px;">
                <i class="bi bi-search"></i> Buscar
            </button>
            @if($setup['parameters'])
                <a href="{{ route('contacts.index') }}" class="ct-btn ct-btn-soft justify-content-center" style="height: 40px; flex: 0 0 44px; padding: 0;" title="Limpiar filtros">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            @endif
        </div>
    </div>
</form>

<!-- Barra de Acciones Masivas -->
<div class="ct-bulk-bar" id="bulk-action-button">
    <span id="selected-count" class="font-weight-bold text-dark" style="font-size: 0.85rem;"></span>
    <div class="btn-group">
        <button type="button" class="btn btn-sm btn-green dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="ni ni-archive-2"></i> {{ __('Acción Masiva') }}
        </button>
        <div class="dropdown-menu dropdown-menu-right">
            @if($isOwner || !$syncExternal)
                @if($agentEnable)
                    <a class="dropdown-item" href="#" id="move-to-agent">{{ __('Asignar Agente') }}</a>
                    <a class="dropdown-item" href="#" id="remove-from-agent">{{ __('Borrar Agente') }}</a>
                @endif
            @endif
            <a class="dropdown-item" href="#" id="move-to-group">{{ __('Asignar Grupo') }}</a>
            <a class="dropdown-item" href="#" id="remove-from-group">{{ __('Borrar Grupo') }}</a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item text-warning font-weight-bold" href="#" id="inactivate-selected">
                <i class="bi bi-person-slash mr-1"></i> {{ __('Inactivar Selección') }}
            </a>
            @if(!$syncExternal)
                <a class="dropdown-item text-danger" href="#" id="delete-selected">{{ __('Borrar Selección') }}</a>
            @endif
        </div>
    </div>
</div>

@if(isset($setup['items']) && count($setup['items']))

    @php
        $pageOffset = ($setup['items']->currentPage() - 1) * $setup['items']->perPage();
        $rowIndex = 0;

        $statusLabels = [1 => 'Agendada', 2 => 'Confirmada', 3 => 'Cancelada'];
        $tipoCitaLabels = [1 => 'NORMAL', 2 => 'VACUNA ALERGOIDE', 3 => 'VACUNA ACUOSA', 4 => 'VACUNA ORAL'];
        $origenLabels = [0 => 'Consultorio (Recepción)', 1 => 'Paciente (Link Web)', 2 => 'IA Gemini (WhatsApp)'];

        foreach ($setup['items'] as $item) {
            $phone10 = strlen((string) $item->phone) > 3 ? substr((string) $item->phone, 3) : (string) $item->phone;

            $grpNames = [];
            foreach ($item->groups as $g) {
                $grpNames[] = $g->name;
            }

            $customData = [];
            foreach ($item->fields as $cf) {
                $val = $cf->pivot->value ?? '';
                if ($val !== '') {
                    $customData[] = ['name' => $cf->name, 'value' => $val];
                }
            }

            $citasData = [];
            foreach ($item->appointments as $ap) {
                $fechaFmt = $ap->fecha ? \Carbon\Carbon::parse($ap->fecha)->format('d/m/Y') : 'Sin fecha';
                $horaIni = $ap->hora ? substr((string) $ap->hora, 0, 5) : '';
                $horaFin = $ap->horafin ? substr((string) $ap->horafin, 0, 5) : '';
                $tipoId = (int) ($ap->tipocita ?? 1);
                $horaTexto = $tipoId > 1 ? 'Todo el día' : trim($horaIni . ($horaFin ? ' - ' . $horaFin : ''));

                $citasData[] = [
                    'id' => $ap->id,
                    'fecha' => $fechaFmt,
                    'hora' => $horaTexto,
                    'tipo' => $tipoCitaLabels[$tipoId] ?? 'NORMAL',
                    'tipocita' => $tipoId,
                    'status_id' => (int) ($ap->status_id ?? 1),
                    'status' => $statusLabels[(int) ($ap->status_id ?? 1)] ?? 'Agendada',
                    'asiste' => (int) ($ap->asiste ?? 0),
                    'doctor' => $ap->doctor ? $ap->doctor->name : 'Sin asignar',
                    'origen' => $origenLabels[(int) ($ap->origen_registro ?? 0)] ?? 'Consultorio',
                    'note' => $ap->note ?: 'Sin observaciones',
                ];
            }

            $isPrimeraVez = strtoupper(trim((string) $item->expediente)) === 'PRIMERA VEZ' || (int) ($item->esprimeravez ?? 0) === 1;
            $canEditDelete = !$syncExternal || $isPrimeraVez;
            $isInactive = (int) ($item->borrado ?? 0) === 1;

            $contactsJsonMap[$item->id] = [
                'id' => $item->id,
                'name' => $item->name,
                'borrado' => $isInactive ? 1 : 0,
                'expediente' => $item->expediente ?: 'Sin expediente',
                'phone_full' => (string) $item->phone,
                'phone' => $phone10,
                'email' => $item->email ?: 'No registrado',
                'observaciones' => $item->observaciones ?: 'Sin observaciones',
                'created_at' => $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') : 'No disponible',
                'groups' => $grpNames,
                'agent' => $item->user ? $item->user->name : 'Sin asignar',
                'enabled_bot' => (int) ($item->enabled_bot ?? 0),
                'custom_fields' => $customData,
                'appointments' => $citasData,
                'chat_url' => $canOpenChat ? route('chat.index', ['contact_id' => $item->id]) : null,
                'edit_url' => $canEditDelete ? route('contacts.edit', ['contact' => $item->id]) : null,
                'delete_url' => $canEditDelete ? route('contacts.delete', ['contact' => $item->id]) : null,
                'toggle_status_url' => route('contacts.toggleStatus', ['contact' => $item->id]),
            ];
        }
    @endphp

    <!-- VISTA PC: Tabla Moderna -->
    <div class="d-none d-md-block ct-table-wrap">
        <div class="table-responsive">
            <table class="ct-table">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 40px;">
                            <input type="checkbox" id="select-all">
                        </th>
                        <th class="text-center" style="width: 46px;">#</th>
                        <th>{{ $contactLabelSingular }} / Expediente</th>
                        <th>{{ __('Phone') }}</th>
                        <th>{{ __('Groups') }}</th>
                        @if($agentEnable)
                            <th>{{ __('Agente') }}</th>
                        @endif
                        <th class="text-center">Citas</th>
                        <th class="text-right">{{ __('crud.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $rowIndex = 0;
                        foreach ($setup['items'] as $item) {
                            $rowIndex++;
                            $num = $pageOffset + $rowIndex;
                            $phone10 = strlen((string) $item->phone) > 3 ? substr((string) $item->phone, 3) : (string) $item->phone;
                            $parts = preg_split('/\s+/', trim((string) $item->name));
                            $initials = strtoupper(substr($parts[0] ?? 'C', 0, 1) . substr($parts[1] ?? '', 0, 1));
                            $citasCount = count($item->appointments);
                            $isPrimeraVez = strtoupper(trim((string) $item->expediente)) === 'PRIMERA VEZ' || (int) ($item->esprimeravez ?? 0) === 1;
                            $canEditDelete = !$syncExternal || $isPrimeraVez;
                            $isInactive = (int) ($item->borrado ?? 0) === 1;

                            echo '<tr class="' . ($isInactive ? 'ct-row-inactive' : '') . '" style="' . ($isInactive ? 'background-color: #fef2f2;' : '') . '">';
                            echo '<td class="text-center"><input type="checkbox" class="select-item" value="' . e($item->id) . '"></td>';
                            echo '<td class="text-center text-muted font-weight-bold">' . $num . '</td>';

                            echo '<td>';
                            echo '<div class="d-flex align-items-center" style="gap: 10px;">';
                            echo '<span class="ct-avatar ' . ($isInactive ? 'inactive' : '') . '">' . e($initials) . '</span>';
                            echo '<div>';
                            echo '<a href="#" class="ct-name-link js-open-contact-detail" data-contact-id="' . e($item->id) . '">' . e($item->name) . '</a>';
                            if (!empty($item->expediente)) {
                                echo '<span class="ct-exp-badge ' . ($isPrimeraVez ? 'primera-vez' : '') . '">Exp: ' . e($item->expediente) . '</span>';
                            }
                            if ($isInactive) {
                                echo '<span class="ct-status-badge inactive">INACTIVO</span>';
                            }
                            echo '</div>';
                            echo '</div>';
                            echo '</td>';

                            echo '<td class="font-weight-600" style="white-space: nowrap;">' . e($phone10) . '</td>';

                            echo '<td>';
                            if (count($item->groups) > 0) {
                                foreach ($item->groups as $group) {
                                    echo '<a href="' . route('contacts.index', ['group' => $group->id, 'estado' => $estadoActual]) . '" class="ct-group-chip">' . e($group->name) . '</a>';
                                }
                            } else {
                                echo '<span class="text-muted text-xs">Sin grupo</span>';
                            }
                            echo '</td>';

                            if ($agentEnable) {
                                $agentName = $item->user ? $item->user->name : 'Sin asignar';
                                echo '<td><span class="badge badge-info">' . e($agentName) . '</span></td>';
                            }

                            echo '<td class="text-center">';
                            echo '<button type="button" class="btn btn-sm ' . ($citasCount > 0 ? 'btn-outline-success' : 'btn-outline-secondary') . ' js-open-contact-detail" data-contact-id="' . e($item->id) . '" style="border-radius: 20px; padding: 2px 10px; font-size: 0.75rem;">';
                            echo '<i class="bi bi-calendar2-check mr-1"></i>' . $citasCount;
                            echo '</button>';
                            echo '</td>';

                            echo '<td class="text-right" style="white-space: nowrap;">';
                            echo '<button type="button" class="ct-icon-btn view mr-1 js-open-contact-detail" data-contact-id="' . e($item->id) . '" title="Ver ficha e historial"><i class="bi bi-eye"></i></button>';

                            if ($canOpenChat) {
                                echo '<a href="' . route('chat.index', ['contact_id' => $item->id]) . '" class="ct-icon-btn chat mr-1" title="Abrir chat con este contacto"><i class="bi bi-whatsapp"></i></a>';
                            }

                            if ($canEditDelete) {
                                echo '<a href="' . route('contacts.edit', ['contact' => $item->id]) . '" class="ct-icon-btn edit mr-1" title="Editar"><i class="bi bi-pencil"></i></a>';
                            }

                            if ($isInactive) {
                                echo '<a href="#" class="ct-icon-btn toggle-on mr-1 toggle-status-registro" data-id="' . e($item->id) . '" data-borrado="1" data-url="' . route('contacts.toggleStatus', ['contact' => $item->id]) . '" title="Reactivar contacto"><i class="bi bi-person-check"></i></a>';
                            } else {
                                echo '<a href="#" class="ct-icon-btn toggle-off mr-1 toggle-status-registro" data-id="' . e($item->id) . '" data-borrado="0" data-url="' . route('contacts.toggleStatus', ['contact' => $item->id]) . '" title="Inactivar contacto"><i class="bi bi-person-slash"></i></a>';
                            }

                            if ($canEditDelete) {
                                echo '<a href="#" class="ct-icon-btn del eliminar-registro" data-id="' . e($item->id) . '" data-url="' . route('contacts.delete', ['contact' => $item->id]) . '" title="Eliminar"><i class="bi bi-trash"></i></a>';
                            }
                            echo '</td>';
                            echo '</tr>';
                        }
                    @endphp
                </tbody>
            </table>
        </div>
    </div>

    <!-- VISTA MÓVIL: Lista Táctil Edge-to-Edge Estilo App Nativa -->
    <div class="d-block d-md-none ct-mobile-list">
        @php
            $rowIndex = 0;
            foreach ($setup['items'] as $item) {
                $rowIndex++;
                $num = $pageOffset + $rowIndex;
                $phone10 = strlen((string) $item->phone) > 3 ? substr((string) $item->phone, 3) : (string) $item->phone;
                $parts = preg_split('/\s+/', trim((string) $item->name));
                $initials = strtoupper(substr($parts[0] ?? 'C', 0, 1) . substr($parts[1] ?? '', 0, 1));
                $citasCount = count($item->appointments);
                $isInactive = (int) ($item->borrado ?? 0) === 1;

                echo '<div class="ct-mobile-item ' . ($isInactive ? 'inactive' : '') . ' js-open-contact-detail" style="' . ($isInactive ? 'background-color: #fef2f2;' : '') . '" data-contact-id="' . e($item->id) . '">';
                echo '<span class="ct-avatar ct-avatar-sm ' . ($isInactive ? 'inactive' : '') . '">' . e($initials) . '</span>';
                echo '<div style="min-width: 0; flex: 1;">';
                echo '<div class="ct-mobile-title">' . $num . '.- ' . e($item->name);
                if ($isInactive) {
                    echo ' <span class="ct-status-badge inactive">INACTIVO</span>';
                }
                echo '</div>';
                echo '<div class="ct-mobile-meta">';
                if (!empty($item->expediente)) {
                    echo '<span><i class="bi bi-folder2"></i> ' . e($item->expediente) . '</span>';
                }
                echo '<span><i class="bi bi-telephone"></i> ' . e($phone10) . '</span>';
                echo '<span><i class="bi bi-calendar2-check text-success"></i> ' . $citasCount . ' citas</span>';
                echo '</div>';
                echo '</div>';
                echo '<span class="ct-mobile-arrow"><i class="bi bi-chevron-right"></i></span>';
                echo '</div>';
            }
        @endphp
    </div>

    <!-- Paginación -->
    <div class="ct-pagination-wrap">
        {{ $setup['items']->links() }}
    </div>

@else
    <div class="text-center py-5 px-3">
        <i class="bi bi-people text-muted" style="font-size: 2.5rem;"></i>
        <h4 class="mt-2 mb-1">{{ __('crud.no_items', ['items' => $setup['item_names'] ?? 'contactos']) }}</h4>
        @if($setup['parameters'])
            <a href="{{ route('contacts.index') }}" class="ct-btn ct-btn-soft mt-2">
                <i class="bi bi-arrow-counterclockwise"></i> Ver contactos activos
            </a>
        @endif
    </div>
@endif

<!-- FICHA DE DATOS DEL PACIENTE + HISTORIAL DE CITAS (PC y Móvil) -->
<div id="contactDetailOverlay" class="ct-detail-overlay" aria-hidden="true">
    <div class="ct-detail-sheet">
       <div class="ct-detail-header">
            <button type="button" class="ct-detail-back-btn js-close-contact-detail" id="closeContactDetailBtn">
                <i class="bi bi-arrow-left"></i> Atrás
            </button>
            <h4>Datos {{ $contactLabelSingular }}</h4>
            <button type="button" class="ct-detail-back-btn js-close-contact-detail" id="closeContactDetailXBtn" title="Cerrar" style="width: 34px; height: 34px; padding: 0; justify-content: center; border-radius: 50%;">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="ct-detail-body">
            <div class="ct-info-panel">
                <div class="ct-field-block">
                    <div class="ct-field-label">Nombre del {{ $contactLabelSingular }}</div>
                    <div class="ct-field-value font-weight-bold" id="ctDetailName"></div>
                </div>

                <div class="ct-field-block">
                    <div class="ct-field-label">Estado</div>
                    <div class="ct-field-value" id="ctDetailStatus"></div>
                </div>

                <div class="ct-field-block">
                    <div class="ct-field-label">Expediente</div>
                    <div class="ct-field-value" id="ctDetailExpediente"></div>
                </div>

                <div class="ct-field-block">
                    <div class="ct-field-label">Fecha de Registro</div>
                    <div class="ct-field-value" id="ctDetailCreatedAt"></div>
                </div>

                <div class="ct-field-block">
                    <div class="ct-field-label">Teléfono</div>
                    <div class="ct-field-value" id="ctDetailPhone"></div>
                </div>

                <div class="ct-field-block">
                    <div class="ct-field-label">E-Mail</div>
                    <div class="ct-field-value" id="ctDetailEmail"></div>
                </div>

                <div class="ct-field-block">
                    <div class="ct-field-label">Grupos</div>
                    <div class="ct-field-value" id="ctDetailGroups"></div>
                </div>

                @if($agentEnable)
                <div class="ct-field-block">
                    <div class="ct-field-label">Agente</div>
                    <div class="ct-field-value" id="ctDetailAgent"></div>
                </div>
                @endif

                <div class="ct-field-block">
                    <div class="ct-field-label">Observaciones</div>
                    <div class="ct-field-value" id="ctDetailObs"></div>
                </div>

                <div id="ctDetailCustomFields"></div>
            </div>

            <div class="ct-section-title">
                <span>Citas</span>
                <span class="badge badge-success" id="ctDetailCitasCount">0</span>
            </div>
            <div id="ctDetailAppointments"></div>
        </div>

        <div class="ct-detail-footer" id="ctDetailFooterActions"></div>
    </div>
</div>

<script>
    document.body.classList.add('mapp-edge');
    window.contactsDetailData = @json($contactsJsonMap);
    window.contactsResponsableLabel = @json($responsableLabel);
</script>

@endsection

@section('js')
    @include('contacts::contacts.scripts')
@endsection