@extends('general.index', $setup)

@section('head')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    :root {
        --tpl-primary: #00a884;
        --tpl-primary-dark: #008f6f;
        --tpl-slate: #0f172a;
        --tpl-border: #e2e8f0;
        --tpl-soft: #f8fafc;
    }

    /* Barra superior de acciones */
    .tpl-actions-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 14px;
    }

    .tpl-actions-group {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .tpl-btn {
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

    .tpl-btn-primary {
        background: var(--tpl-primary);
        color: #ffffff !important;
        box-shadow: 0 2px 6px rgba(0, 168, 132, 0.25);
    }

    .tpl-btn-primary:hover {
        background: var(--tpl-primary-dark);
        transform: translateY(-1px);
    }

    .tpl-btn-soft {
        background: #ffffff;
        color: #334155 !important;
        border-color: #cbd5e1;
    }

    .tpl-btn-soft:hover {
        background: #f1f5f9;
        color: #0f172a !important;
    }

    /* Chips KPI */
    .tpl-kpi-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 14px;
    }

    .tpl-kpi-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.76rem;
        font-weight: 700;
        border: 1px solid var(--tpl-border);
        background: #ffffff;
        color: #334155;
        text-decoration: none !important;
        transition: all 0.15s ease;
    }

    .tpl-kpi-chip:hover {
        transform: translateY(-1px);
    }

    .tpl-kpi-chip.total { background: #f8fafc; border-color: #cbd5e1; color: #0f172a; }
    .tpl-kpi-chip.approved { background: #ecfdf5; border-color: #a7f3d0; color: #065f46; }
    .tpl-kpi-chip.pending { background: #fefce8; border-color: #fde047; color: #854d0e; }
    .tpl-kpi-chip.rejected { background: #fef2f2; border-color: #fecaca; color: #991b1b; }

    /* Buscador y Filtros */
    .tpl-filter-card {
        background: #f8fafc;
        border: 1px solid var(--tpl-border);
        border-radius: 14px;
        padding: 14px 16px;
        margin-bottom: 16px;
    }

    .tpl-search-wrap {
        position: relative;
        flex: 1;
    }

    .tpl-search-input {
        width: 100%;
        height: 42px;
        padding: 8px 36px 8px 36px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        font-size: 0.88rem;
        color: #0f172a;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .tpl-search-input:focus {
        outline: none;
        border-color: var(--tpl-primary);
        box-shadow: 0 0 0 3px rgba(0, 168, 132, 0.15);
    }

    .tpl-search-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #64748b;
        font-size: 0.95rem;
        pointer-events: none;
    }

    .tpl-clear-btn {
        position: absolute;
        right: 9px;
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
        padding: 0;
    }

    .tpl-clear-btn:hover {
        background: #cbd5e1;
        color: #0f172a;
    }

    .tpl-filter-select {
        height: 42px;
        border-radius: 10px !important;
        border: 1px solid #cbd5e1 !important;
        background-color: #ffffff !important;
        color: #1e293b !important;
        font-size: 0.84rem !important;
        font-weight: 600 !important;
        padding: 0 12px !important;
    }

    /* Tabla moderna PC */
    .tpl-table-wrap {
        border: 1px solid var(--tpl-border);
        border-radius: 14px;
        overflow: hidden;
        background: #ffffff;
    }

    .tpl-table {
        width: 100%;
        margin-bottom: 0;
        border-collapse: collapse;
    }

    .tpl-table thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 12px 14px;
        border-bottom: 1px solid var(--tpl-border);
        white-space: nowrap;
    }

    .tpl-table tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: background-color 0.15s ease;
    }

    .tpl-table tbody tr:last-child {
        border-bottom: none;
    }

    .tpl-table tbody tr:hover {
        background-color: #f8fafc;
    }

    .tpl-table tbody td {
        padding: 11px 14px;
        vertical-align: middle;
        font-size: 0.85rem;
        color: #1e293b;
    }

    .tpl-name-cell {
        font-weight: 700;
        color: #0f172a;
        font-size: 0.86rem;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        word-break: break-word;
    }

    .tpl-preview-box {
        max-width: 360px;
        font-size: 0.79rem;
        color: #475569;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-left: 3px solid var(--tpl-primary);
        border-radius: 8px;
        padding: 7px 10px;
        cursor: pointer;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }

    .tpl-preview-box:hover {
        background: #ecfdf5;
        border-color: #a7f3d0;
    }

    .tpl-preview-clamp {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        line-height: 1.35;
    }

    .tpl-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.02em;
        white-space: nowrap;
    }

    .tpl-status-approved { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
    .tpl-status-pending { background: #fefce8; color: #854d0e; border: 1px solid #fde047; }
    .tpl-status-rejected { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

    .tpl-cat-utility { background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; }
    .tpl-cat-marketing { background: #f5f3ff; color: #5b21b6; border: 1px solid #ddd6fe; }
    .tpl-cat-auth { background: #fff7ed; color: #9a3412; border: 1px solid #fed7aa; }

    .tpl-contact-flag {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 2px 8px;
        border-radius: 6px;
        font-size: 0.68rem;
        font-weight: 700;
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #6ee7b7;
        margin-top: 4px;
    }

    .tpl-icon-btn {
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
        cursor: pointer;
        padding: 0;
    }

    .tpl-icon-btn:hover { transform: translateY(-1px); }
    .tpl-icon-btn.view:hover { background: #eff6ff; border-color: #bfdbfe; color: #2563eb; }
    .tpl-icon-btn.del:hover { background: #fef2f2; border-color: #fecaca; color: #dc2626; }

    /* Acordeones en Móvil */
    .tpl-acc-list {
        border: 1px solid var(--tpl-border);
        border-radius: 14px;
        overflow: hidden;
        background: #ffffff;
    }

    .tpl-acc-item {
        border-bottom: 1px solid #e2e8f0;
    }

    .tpl-acc-item:last-child {
        border-bottom: none;
    }

    .tpl-acc-header {
        width: 100%;
        background: #ffffff;
        border: none;
        padding: 13px 14px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        text-align: left;
        cursor: pointer;
        transition: background-color 0.15s ease;
        -webkit-tap-highlight-color: rgba(0, 168, 132, 0.12);
    }

    .tpl-acc-item.open .tpl-acc-header {
        background: #ecfdf5;
    }

    .tpl-acc-toggle-icon {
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
        margin-top: 1px;
        line-height: 1;
    }

    .tpl-acc-item.open .tpl-acc-toggle-icon {
        background: var(--tpl-primary);
    }

    .tpl-acc-body {
        display: none;
        padding: 12px 14px 14px 14px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
    }

    .tpl-acc-item.open .tpl-acc-body {
        display: block;
    }

    /* Burbuja estilo WhatsApp (Móvil y Modal PC) */
    .tpl-wa-bubble {
        background: #ffffff;
        border: 1px solid #d1fae5;
        border-left: 4px solid var(--tpl-primary);
        border-radius: 10px;
        padding: 12px 14px;
        font-size: 0.86rem;
        color: #111b21;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
    }

    .tpl-wa-header {
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 6px;
        font-size: 0.88rem;
    }

    .tpl-wa-body {
        white-space: pre-line;
        line-height: 1.45;
        color: #1e293b;
        word-break: break-word;
    }

    .tpl-wa-footer {
        font-size: 0.74rem;
        color: #64748b;
        margin-top: 8px;
    }

    .tpl-wa-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 10px;
        padding-top: 8px;
        border-top: 1px dashed #e2e8f0;
    }

    .tpl-wa-btn-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 0.74rem;
        font-weight: 700;
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }

    /* Modal Vista Previa PC */
    .tpl-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 1050;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(3px);
        padding: 20px;
        overflow-y: auto;
    }

    .tpl-modal-overlay.open {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .tpl-modal-sheet {
        background: #f8fafc;
        width: 100%;
        max-width: 560px;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.3);
    }

    .tpl-modal-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        color: #ffffff;
        padding: 14px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 3px solid var(--tpl-primary);
    }

    .tpl-modal-close {
        background: rgba(255, 255, 255, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.25);
        color: #ffffff;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .tpl-modal-close:hover {
        background: rgba(255, 255, 255, 0.25);
    }

    @media (max-width: 767.98px) {
        .tpl-filter-card {
            padding: 12px;
        }
        .tpl-btn {
            flex: 1;
            justify-content: center;
            padding: 9px 10px;
            font-size: 0.79rem;
        }
    }
</style>
@endsection

@section('cardbody')
@php
    $kpis = $setup['kpis'] ?? ['total' => 0, 'approved' => 0, 'pending' => 0, 'rejected' => 0];
    $contactTemplateId = (string) ($setup['contact_template_id'] ?? '');
    $templatesPreviewMap = [];
    $pageOffset = isset($setup['items']) ? (($setup['items']->currentPage() - 1) * $setup['items']->perPage()) : 0;

    $parseTemplateComponents = function ($rawComponents) {
        $headerType = '';
        $headerText = '';
        $bodyText = '';
        $footerText = '';
        $buttons = [];

        $comps = is_string($rawComponents) ? json_decode($rawComponents, true) : $rawComponents;
        if (is_array($comps)) {
            foreach ($comps as $c) {
                $type = strtoupper((string) ($c['type'] ?? ''));
                if ($type === 'HEADER') {
                    $headerType = strtoupper((string) ($c['format'] ?? 'TEXT'));
                    $headerText = trim((string) ($c['text'] ?? ''));
                } elseif ($type === 'BODY') {
                    $bodyText = trim((string) ($c['text'] ?? ''));
                } elseif ($type === 'FOOTER') {
                    $footerText = trim((string) ($c['text'] ?? ''));
                } elseif ($type === 'BUTTONS' && ! empty($c['buttons']) && is_array($c['buttons'])) {
                    foreach ($c['buttons'] as $btn) {
                        $buttons[] = [
                            'type' => strtoupper((string) ($btn['type'] ?? 'QUICK_REPLY')),
                            'text' => trim((string) ($btn['text'] ?? '')),
                        ];
                    }
                }
            }
        }

        return [
            'header_type' => $headerType,
            'header_text' => $headerText,
            'body' => $bodyText,
            'footer' => $footerText,
            'buttons' => $buttons,
        ];
    };
@endphp

<!-- Barra de Acciones Principales -->
<div class="tpl-actions-bar">
    <div class="tpl-actions-group">
        <a href="{{ $setup['tpl_create_link'] }}" class="tpl-btn tpl-btn-primary">
            <i class="bi bi-plus-lg"></i> {{ $setup['tpl_create_name'] }}
        </a>
        <a href="{{ $setup['tpl_sync_link'] }}" class="tpl-btn tpl-btn-soft">
            <i class="bi bi-arrow-repeat"></i> {{ $setup['tpl_sync_name'] }}
        </a>
        <a href="{{ $setup['tpl_meta_link'] }}" target="_blank" rel="noopener noreferrer" class="tpl-btn tpl-btn-soft">
            <i class="bi bi-box-arrow-up-right"></i> {{ $setup['tpl_meta_name'] }}
        </a>
    </div>
</div>

<!-- Chips KPI clicables -->
<div class="tpl-kpi-bar">
    <a href="{{ route('templates.index') }}" class="tpl-kpi-chip total">
        <i class="bi bi-chat-square-text"></i> Total: {{ number_format($kpis['total']) }}
    </a>
    <a href="{{ route('templates.index', ['status' => 'APPROVED']) }}" class="tpl-kpi-chip approved">
        <i class="bi bi-check-circle-fill"></i> Aprobadas: {{ number_format($kpis['approved']) }}
    </a>
    <a href="{{ route('templates.index', ['status' => 'PENDING']) }}" class="tpl-kpi-chip pending">
        <i class="bi bi-hourglass-split"></i> Pendientes: {{ number_format($kpis['pending']) }}
    </a>
    <a href="{{ route('templates.index', ['status' => 'REJECTED']) }}" class="tpl-kpi-chip rejected">
        <i class="bi bi-x-circle-fill"></i> Rechazadas: {{ number_format($kpis['rejected']) }}
    </a>
</div>

<!-- Barra de Búsqueda y Filtros -->
<form method="GET" action="{{ route('templates.index') }}" id="templates-filter-form" class="tpl-filter-card">
    <div class="row align-items-end">
        <div class="col-12 col-md-5 mb-2 mb-md-0">
            <label for="tpl-search-name" class="text-xs font-weight-bold text-uppercase text-muted mb-1 d-block">
                Buscar plantilla (nombre o texto)
            </label>
            <div class="tpl-search-wrap">
                <i class="bi bi-search tpl-search-icon"></i>
                <input
                    type="text"
                    name="name"
                    id="tpl-search-name"
                    class="tpl-search-input"
                    value="{{ request('name') }}"
                    placeholder="Ej. confirmacion, recordatorio, aviso..."
                    autocomplete="off"
                >
                <button type="button" id="tpl-clear-search" class="tpl-clear-btn" title="Limpiar búsqueda" style="{{ request('name') ? '' : 'display:none;' }}">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        </div>

        <div class="col-6 col-md-2 mb-2 mb-md-0">
            <label for="tpl-filter-status" class="text-xs font-weight-bold text-uppercase text-muted mb-1 d-block">
                Estado
            </label>
            <select name="status" id="tpl-filter-status" class="form-control tpl-filter-select">
                <option value="">Todos</option>
                <option value="APPROVED" {{ request('status') === 'APPROVED' ? 'selected' : '' }}>Aprobada</option>
                <option value="PENDING" {{ request('status') === 'PENDING' ? 'selected' : '' }}>Pendiente</option>
                <option value="REJECTED" {{ request('status') === 'REJECTED' ? 'selected' : '' }}>Rechazada</option>
            </select>
        </div>

        <div class="col-6 col-md-3 mb-2 mb-md-0">
            <label for="tpl-filter-category" class="text-xs font-weight-bold text-uppercase text-muted mb-1 d-block">
                Categoría
            </label>
            <select name="category" id="tpl-filter-category" class="form-control tpl-filter-select">
                <option value="">Todas las categorías</option>
                <option value="UTILITY" {{ request('category') === 'UTILITY' ? 'selected' : '' }}>Utilidad</option>
                <option value="MARKETING" {{ request('category') === 'MARKETING' ? 'selected' : '' }}>Marketing</option>
                <option value="AUTHENTICATION" {{ request('category') === 'AUTHENTICATION' ? 'selected' : '' }}>Autenticación</option>
            </select>
        </div>

        <div class="col-12 col-md-2 d-flex" style="gap: 8px;">
            <button type="submit" class="tpl-btn tpl-btn-primary w-100 justify-content-center" style="height: 42px;">
                <i class="bi bi-search"></i> Filtrar
            </button>
            @if($setup['parameters'])
                <a href="{{ route('templates.index') }}" class="tpl-btn tpl-btn-soft justify-content-center" style="height: 42px;" title="Limpiar filtros">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            @endif
        </div>
    </div>
</form>

@if(isset($setup['items']) && count($setup['items']))
    @php
        $parsedRows = [];
        foreach ($setup['items'] as $idx => $item) {
            $parsed = $parseTemplateComponents($item->components);
            $isContactTpl = ((int) ($item->plantilla_contacto ?? 0) === 1) || ($contactTemplateId !== '' && (string) $item->id === $contactTemplateId);

            $statusUpper = strtoupper((string) $item->status);
            if ($statusUpper === 'APPROVED') {
                $statusLabel = 'APROBADA';
                $statusClass = 'tpl-status-approved';
                $statusDot = '#10b981';
            } elseif ($statusUpper === 'REJECTED') {
                $statusLabel = 'RECHAZADA';
                $statusClass = 'tpl-status-rejected';
                $statusDot = '#ef4444';
            } else {
                $statusLabel = __($item->status ?: 'PENDIENTE');
                $statusClass = 'tpl-status-pending';
                $statusDot = '#eab308';
            }

            $catUpper = strtoupper((string) $item->category);
            if ($catUpper === 'UTILITY') {
                $catLabel = 'UTILIDAD';
                $catClass = 'tpl-cat-utility';
                $catIcon = 'bi-tools';
            } elseif ($catUpper === 'AUTHENTICATION') {
                $catLabel = 'AUTENTICACIÓN';
                $catClass = 'tpl-cat-auth';
                $catIcon = 'bi-shield-lock';
            } else {
                $catLabel = $catUpper === 'MARKETING' ? 'MARKETING' : __($item->category ?: 'OTRA');
                $catClass = 'tpl-cat-marketing';
                $catIcon = 'bi-megaphone';
            }

            $parsedRows[] = [
                'num' => $pageOffset + $idx + 1,
                'item' => $item,
                'parsed' => $parsed,
                'is_contact' => $isContactTpl,
                'status_label' => $statusLabel,
                'status_class' => $statusClass,
                'status_dot' => $statusDot,
                'cat_label' => $catLabel,
                'cat_class' => $catClass,
                'cat_icon' => $catIcon,
            ];

            $templatesPreviewMap[$item->id] = [
                'id' => $item->id,
                'name' => $item->name,
                'language' => $item->language,
                'status_label' => $statusLabel,
                'status_class' => $statusClass,
                'cat_label' => $catLabel,
                'cat_class' => $catClass,
                'is_contact' => $isContactTpl,
                'header_type' => $parsed['header_type'],
                'header_text' => $parsed['header_text'],
                'body' => $parsed['body'],
                'footer' => $parsed['footer'],
                'buttons' => $parsed['buttons'],
            ];
        }
    @endphp

    <!-- VISTA PC: Tabla Moderna Adaptable -->
    <div class="d-none d-md-block tpl-table-wrap">
        <div class="table-responsive">
            <table class="tpl-table">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 44px;">#</th>
                        <th>Nombre de Plantilla</th>
                        <th>Vista Previa del Mensaje</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center">Categoría</th>
                        <th class="text-center">Idioma</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($parsedRows as $row)
                        @php
                            $item = $row['item'];
                            $parsed = $row['parsed'];
                        @endphp
                        <tr>
                            <td class="text-center text-muted font-weight-bold">{{ $row['num'] }}</td>
                            <td>
                                <div class="tpl-name-cell">{{ $item->name }}</div>
                                @if($row['is_contact'])
                                    <span class="tpl-contact-flag" title="Configurada para el botón 👋 del Chat">
                                        👋 Primera conversación
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="tpl-preview-box js-open-tpl-preview" data-tpl-id="{{ $item->id }}" title="Clic para ver mensaje completo">
                                    @if($parsed['header_type'] && $parsed['header_type'] !== 'TEXT')
                                        <span class="badge badge-light border text-dark mb-1" style="font-size: 0.66rem;">
                                            <i class="bi bi-paperclip mr-1"></i>{{ $parsed['header_type'] }}
                                        </span>
                                    @endif
                                    <div class="tpl-preview-clamp">
                                        {{ $parsed['body'] ?: 'Sin texto de cuerpo' }}
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="tpl-badge {{ $row['status_class'] }}">
                                    <span style="width:7px;height:7px;border-radius:50%;background:{{ $row['status_dot'] }};"></span>
                                    {{ $row['status_label'] }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="tpl-badge {{ $row['cat_class'] }}">
                                    <i class="bi {{ $row['cat_icon'] }}"></i> {{ $row['cat_label'] }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-light border text-dark px-2 py-1">{{ $item->language }}</span>
                            </td>
                            <td class="text-right" style="white-space: nowrap;">
                                <button type="button"
                                        class="tpl-icon-btn view mr-1 js-open-tpl-preview"
                                        data-tpl-id="{{ $item->id }}"
                                        title="Ver vista previa completa">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <form action="{{ route('templates.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="tpl-icon-btn del"
                                            title="Eliminar plantilla en Meta"
                                            onclick="return window.sysConfirmLink(event, this, '{{ __('¿Estás seguro de que deseas eliminar esta plantilla en Meta?') }}', { confirmText: 'Sí, eliminar' })">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- VISTA MÓVIL: Acordeones Desplegables -->
    <div class="d-block d-md-none tpl-acc-list">
        @foreach($parsedRows as $row)
            @php
                $item = $row['item'];
                $parsed = $row['parsed'];
            @endphp
            <div class="tpl-acc-item">
                <button type="button" class="tpl-acc-header js-toggle-tpl-acc" aria-expanded="false">
                    <span class="tpl-acc-toggle-icon">+</span>
                    <div style="min-width: 0; flex: 1;">
                        <div class="tpl-name-cell">{{ $row['num'] }}.- {{ $item->name }}</div>
                        <div class="d-flex flex-wrap align-items-center mt-1" style="gap: 5px;">
                            <span class="tpl-badge {{ $row['status_class'] }}" style="padding: 2px 8px; font-size: 0.66rem;">
                                <span style="width:6px;height:6px;border-radius:50%;background:{{ $row['status_dot'] }};"></span>
                                {{ $row['status_label'] }}
                            </span>
                            <span class="tpl-badge {{ $row['cat_class'] }}" style="padding: 2px 8px; font-size: 0.66rem;">
                                <i class="bi {{ $row['cat_icon'] }}"></i> {{ $row['cat_label'] }}
                            </span>
                            <span class="badge badge-light border text-dark" style="font-size: 0.66rem;">{{ $item->language }}</span>
                        </div>
                        @if($row['is_contact'])
                            <div>
                                <span class="tpl-contact-flag">👋 Primera conversación</span>
                            </div>
                        @endif
                    </div>
                </button>

                <div class="tpl-acc-body">
                    <div class="tpl-wa-bubble">
                        @if($parsed['header_type'] === 'TEXT' && $parsed['header_text'] !== '')
                            <div class="tpl-wa-header">{{ $parsed['header_text'] }}</div>
                        @elseif($parsed['header_type'] && $parsed['header_type'] !== 'TEXT')
                            <div class="mb-2">
                                <span class="badge badge-light border text-dark">
                                    <i class="bi bi-paperclip mr-1"></i>Encabezado: {{ $parsed['header_type'] }}
                                </span>
                            </div>
                        @endif

                        <div class="tpl-wa-body">{{ $parsed['body'] ?: 'Sin texto de cuerpo' }}</div>

                        @if($parsed['footer'] !== '')
                            <div class="tpl-wa-footer">{{ $parsed['footer'] }}</div>
                        @endif

                        @if(!empty($parsed['buttons']))
                            <div class="tpl-wa-buttons">
                                @foreach($parsed['buttons'] as $btn)
                                    <span class="tpl-wa-btn-pill">
                                        <i class="bi bi-reply-fill"></i> {{ $btn['text'] ?: $btn['type'] }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="d-flex justify-content-end mt-3">
                        <form action="{{ route('templates.destroy', $item->id) }}" method="POST" class="m-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="btn btn-sm btn-outline-danger"
                                    style="border-radius: 9px; font-weight: 700;"
                                    onclick="return window.sysConfirmLink(event, this, '{{ __('¿Estás seguro de que deseas eliminar esta plantilla en Meta?') }}', { confirmText: 'Sí, eliminar' })">
                                <i class="bi bi-trash mr-1"></i> Eliminar en Meta
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Paginación -->
    <div class="mt-4 d-flex justify-content-end">
        {{ $setup['items']->links() }}
    </div>
@else
    <div class="text-center py-5">
        <i class="bi bi-chat-square-text text-muted" style="font-size: 2.5rem;"></i>
        <h4 class="mt-2 mb-1">No se encontraron plantillas</h4>
        <p class="text-muted small mb-3">Puedes sincronizar tus plantillas desde Meta o crear una nueva.</p>
        @if($setup['parameters'])
            <a href="{{ route('templates.index') }}" class="tpl-btn tpl-btn-soft">
                <i class="bi bi-arrow-counterclockwise"></i> Ver todas las plantillas
            </a>
        @else
            <a href="{{ $setup['tpl_sync_link'] }}" class="tpl-btn tpl-btn-primary">
                <i class="bi bi-arrow-repeat"></i> {{ $setup['tpl_sync_name'] }}
            </a>
        @endif
    </div>
@endif

<!-- Modal Vista Previa Completa (PC) -->
<div id="tplPreviewOverlay" class="tpl-modal-overlay" aria-hidden="true">
    <div class="tpl-modal-sheet">
        <div class="tpl-modal-header">
            <div style="min-width: 0;">
                <h5 class="mb-0 text-white font-weight-bold text-truncate" id="tplModalName" style="font-family: monospace;"></h5>
                <small class="text-light" id="tplModalLang" style="opacity: 0.8;"></small>
            </div>
            <button type="button" class="tpl-modal-close" id="tplModalCloseBtn" title="Cerrar">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div class="p-3 p-md-4">
            <div class="d-flex flex-wrap align-items-center mb-3" style="gap: 6px;" id="tplModalBadges"></div>
            <div class="tpl-wa-bubble" id="tplModalBubble"></div>
        </div>
    </div>
</div>

<script>
    window.wpboxTemplatesPreview = @json($templatesPreviewMap);

    document.addEventListener('DOMContentLoaded', function () {
        // Buscador: limpiar texto
        const searchInput = document.getElementById('tpl-search-name');
        const clearBtn = document.getElementById('tpl-clear-search');
        const filterForm = document.getElementById('templates-filter-form');

        if (searchInput && clearBtn) {
            searchInput.addEventListener('input', function () {
                clearBtn.style.display = this.value.trim() ? 'flex' : 'none';
            });
            clearBtn.addEventListener('click', function () {
                searchInput.value = '';
                clearBtn.style.display = 'none';
                filterForm?.submit();
            });
        }

        // Auto-submit en selects de filtro
        document.getElementById('tpl-filter-status')?.addEventListener('change', () => filterForm?.submit());
        document.getElementById('tpl-filter-category')?.addEventListener('change', () => filterForm?.submit());

        // Acordeones en móvil
        document.querySelectorAll('.js-toggle-tpl-acc').forEach(btn => {
            btn.addEventListener('click', function () {
                const item = this.closest('.tpl-acc-item');
                if (!item) return;
                const isOpen = item.classList.toggle('open');
                this.setAttribute('aria-expanded', String(isOpen));
                const icon = this.querySelector('.tpl-acc-toggle-icon');
                if (icon) icon.textContent = isOpen ? '−' : '+';
            });
        });

        // Modal de vista previa en PC
        const overlay = document.getElementById('tplPreviewOverlay');
        const closeBtn = document.getElementById('tplModalCloseBtn');
        const modalName = document.getElementById('tplModalName');
        const modalLang = document.getElementById('tplModalLang');
        const modalBadges = document.getElementById('tplModalBadges');
        const modalBubble = document.getElementById('tplModalBubble');

        function escapeHtml(text) {
            return String(text ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function openPreview(tplId) {
            const data = (window.wpboxTemplatesPreview || {})[tplId];
            if (!data || !overlay) return;

            if (modalName) modalName.textContent = data.name || '';
            if (modalLang) modalLang.textContent = 'Idioma: ' + (data.language || '');

            if (modalBadges) {
                let badgesHtml = '<span class="tpl-badge ' + escapeHtml(data.status_class) + '">' + escapeHtml(data.status_label) + '</span>' +
                    '<span class="tpl-badge ' + escapeHtml(data.cat_class) + '">' + escapeHtml(data.cat_label) + '</span>';
                if (data.is_contact) {
                    badgesHtml += '<span class="tpl-contact-flag mt-0">👋 Primera conversación</span>';
                }
                modalBadges.innerHTML = badgesHtml;
            }

            if (modalBubble) {
                let html = '';
                if (data.header_type === 'TEXT' && data.header_text) {
                    html += '<div class="tpl-wa-header">' + escapeHtml(data.header_text) + '</div>';
                } else if (data.header_type && data.header_type !== 'TEXT') {
                    html += '<div class="mb-2"><span class="badge badge-light border text-dark"><i class="bi bi-paperclip mr-1"></i>Encabezado: ' + escapeHtml(data.header_type) + '</span></div>';
                }

                html += '<div class="tpl-wa-body">' + escapeHtml(data.body || 'Sin texto de cuerpo') + '</div>';

                if (data.footer) {
                    html += '<div class="tpl-wa-footer">' + escapeHtml(data.footer) + '</div>';
                }

                if (Array.isArray(data.buttons) && data.buttons.length > 0) {
                    html += '<div class="tpl-wa-buttons">' +
                        data.buttons.map(b => '<span class="tpl-wa-btn-pill"><i class="bi bi-reply-fill"></i> ' + escapeHtml(b.text || b.type) + '</span>').join('') +
                        '</div>';
                }
                modalBubble.innerHTML = html;
            }

            overlay.classList.add('open');
            overlay.setAttribute('aria-hidden', 'false');
        }

        function closePreview() {
            if (!overlay) return;
            overlay.classList.remove('open');
            overlay.setAttribute('aria-hidden', 'true');
        }

        document.querySelectorAll('.js-open-tpl-preview').forEach(el => {
            el.addEventListener('click', function () {
                openPreview(this.dataset.tplId);
            });
        });

        closeBtn?.addEventListener('click', closePreview);
        overlay?.addEventListener('click', function (e) {
            if (e.target === overlay) closePreview();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closePreview();
        });
    });
</script>
@endsection