@extends('general.index', $setup)

@section('head')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    :root {
        --rp-primary: #00a884;
        --rp-primary-dark: #008f6f;
        --rp-border: #e2e8f0;
    }

    .rp-actions-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 16px;
    }

    .rp-actions-group {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .rp-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 10px;
        font-size: 0.82rem;
        font-weight: 700;
        border: 1px solid transparent;
        transition: all 0.16s ease;
        text-decoration: none !important;
        cursor: pointer;
    }

    .rp-btn-primary {
        background: var(--rp-primary);
        color: #ffffff !important;
        box-shadow: 0 2px 6px rgba(0, 168, 132, 0.25);
    }

    .rp-btn-primary:hover {
        background: var(--rp-primary-dark);
        transform: translateY(-1px);
    }

    .rp-btn-soft {
        background: #ffffff;
        color: #334155 !important;
        border-color: #cbd5e1;
    }

    .rp-btn-soft:hover {
        background: #f1f5f9;
        color: #0f172a !important;
    }

    .rp-filter-card {
        background: #f8fafc;
        border: 1px solid var(--rp-border);
        border-radius: 14px;
        padding: 14px 16px;
        margin-bottom: 16px;
    }

    .rp-search-wrap {
        position: relative;
        width: 100%;
    }

    .rp-search-input {
        width: 100%;
        height: 40px;
        padding: 8px 36px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        font-size: 0.86rem;
        color: #0f172a;
    }

    .rp-search-input:focus {
        outline: none;
        border-color: var(--rp-primary);
        box-shadow: 0 0 0 3px rgba(0, 168, 132, 0.15);
    }

    .rp-search-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #64748b;
        pointer-events: none;
    }

    .rp-clear-btn {
        position: absolute;
        right: 9px;
        top: 50%;
        transform: translateY(-50%);
        width: 22px;
        height: 22px;
        border-radius: 50%;
        border: none;
        background: #e2e8f0;
        color: #475569;
        display: none;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        padding: 0;
    }

    .rp-select {
        height: 40px;
        border-radius: 10px !important;
        border: 1px solid #cbd5e1 !important;
        background: #ffffff !important;
        color: #0f172a !important;
        font-size: 0.84rem !important;
        font-weight: 600 !important;
    }

    .rp-table-wrap {
        border: 1px solid var(--rp-border);
        border-radius: 14px;
        overflow: hidden;
        background: #ffffff;
    }

    .rp-table {
        width: 100%;
        margin-bottom: 0;
        border-collapse: collapse;
    }

    .rp-table thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 0.71rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 12px 14px;
        border-bottom: 1px solid var(--rp-border);
        white-space: nowrap;
    }

    .rp-table tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: background-color 0.15s ease;
    }

    .rp-table tbody tr:last-child {
        border-bottom: none;
    }

    .rp-table tbody tr:hover {
        background: #f8fafc;
    }

    .rp-table tbody tr.is-inactive,
    .rp-mobile-card.is-inactive {
        background: #fff5f5;
    }

    .rp-table tbody tr.is-inactive .rp-name,
    .rp-mobile-card.is-inactive .rp-name {
        color: #64748b;
    }

    .rp-table tbody td {
        padding: 12px 14px;
        vertical-align: middle;
        font-size: 0.85rem;
        color: #1e293b;
    }

    .rp-name {
        font-weight: 700;
        color: #0f172a;
        line-height: 1.25;
    }

    .rp-preview-text {
        font-size: 0.76rem;
        color: #64748b;
        margin-top: 3px;
        max-width: 320px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .rp-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        border: 1px solid transparent;
        white-space: nowrap;
    }

    .rp-badge.b-exact { background: #ecfdf5; border-color: #a7f3d0; color: #065f46; }
    .rp-badge.b-save { background: #f5f3ff; border-color: #ddd6fe; color: #5b21b6; }
    .rp-badge.b-contains { background: #eff6ff; border-color: #bfdbfe; color: #1e40af; }
    .rp-badge.b-welcome { background: #fffbeb; border-color: #fde68a; color: #92400e; }
    .rp-badge.b-template { background: #f0fdfa; border-color: #99f6e4; color: #0f766e; }
    .rp-badge.b-qr { background: #f1f5f9; border-color: #cbd5e1; color: #334155; }
    .rp-badge.st-on { background: #ecfdf5; border-color: #a7f3d0; color: #065f46; }
    .rp-badge.st-off { background: #fef2f2; border-color: #fecaca; color: #991b1b; }

    .rp-trigger-chip {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 7px;
        font-size: 0.73rem;
        font-weight: 700;
        background: #f1f5f9;
        color: #0f172a;
        border: 1px solid #e2e8f0;
        margin: 2px 3px 2px 0;
    }

    .rp-trigger-chip.exact-save {
        background: #faf5ff;
        border-color: #e9d5ff;
        color: #581c87;
    }

    .rp-icon-btn {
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

    .rp-icon-btn:hover { transform: translateY(-1px); }
    .rp-icon-btn.edit:hover { background: #fefce8; border-color: #fde047; color: #b45309; }
    .rp-icon-btn.del:hover { background: #fef2f2; border-color: #fecaca; color: #dc2626; }
    .rp-icon-btn.info:hover { background: #eff6ff; border-color: #bfdbfe; color: #2563eb; }
    .rp-icon-btn.ok:hover { background: #ecfdf5; border-color: #a7f3d0; color: #059669; }
    .rp-icon-btn.warn:hover { background: #fffbeb; border-color: #fde68a; color: #b45309; }

    .rp-mobile-list {
        border: 1px solid var(--rp-border);
        border-radius: 14px;
        overflow: hidden;
        background: #ffffff;
    }

    .rp-mobile-card {
        padding: 14px;
        border-bottom: 1px solid #e2e8f0;
    }

    .rp-mobile-card:last-child {
        border-bottom: none;
    }

    @media (max-width: 767.98px) {
        .rp-btn {
            flex: 1;
            justify-content: center;
        }
    }
</style>
@endsection

@section('cardbody')
@php
    $isQuickReplies = !empty($setup['is_quick_replies']);
@endphp

<!-- Barra Superior de Acciones -->
<div class="rp-actions-bar">
    <div class="rp-actions-group">
        <a href="{{ $setup['reply_action_link'] }}" class="rp-btn rp-btn-primary">
            <i class="bi bi-plus-circle-fill"></i> {{ $setup['reply_action_name'] }}
        </a>
        @if(!empty($setup['reply_action_link2']))
            <a href="{{ $setup['reply_action_link2'] }}" class="rp-btn rp-btn-soft">
                <i class="bi bi-file-earmark-text"></i> {{ $setup['reply_action_name2'] }}
            </a>
        @endif
    </div>
    <span class="small text-muted font-weight-bold" id="rpVisibleCounter">
        {{ $setup['subtitle'] ?? '' }}
    </span>
</div>

<!-- Barra de Búsqueda y Filtros Instantáneos -->
<div class="rp-filter-card">
    <div class="row align-items-end">
        <div class="col-12 {{ $isQuickReplies ? 'col-md-8' : 'col-md-5' }} mb-2 mb-md-0">
            <label for="rpSearchInput" class="text-xs font-weight-bold text-uppercase text-muted mb-1 d-block">
                Buscar por nombre, trigger o texto de respuesta
            </label>
            <div class="rp-search-wrap">
                <i class="bi bi-search rp-search-icon"></i>
                <input type="text"
                       id="rpSearchInput"
                       class="rp-search-input"
                       placeholder="Ej. Reinscripción, Gracias, Bienvenida..."
                       autocomplete="off">
                <button type="button" id="rpClearSearch" class="rp-clear-btn" title="Limpiar">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        </div>

        @if(!$isQuickReplies)
        <div class="col-12 col-md-4 mb-2 mb-md-0">
            <label for="rpTypeFilter" class="text-xs font-weight-bold text-uppercase text-muted mb-1 d-block">
                Filtrar por tipo
            </label>
            <select id="rpTypeFilter" class="form-control rp-select">
                <option value="">Todos los tipos</option>
                <option value="4">Match Exacto + Guarda Respuesta</option>
                <option value="2">Match Exacto</option>
                <option value="3">Contiene palabra/frase</option>
                <option value="5">Bienvenida</option>
                <option value="template">Bot con Plantilla</option>
            </select>
        </div>
        @endif

        <div class="col-12 {{ $isQuickReplies ? 'col-md-4' : 'col-md-3' }}">
            <label for="rpStatusFilter" class="text-xs font-weight-bold text-uppercase text-muted mb-1 d-block">
                Estatus
            </label>
            <select id="rpStatusFilter" class="form-control rp-select">
                <option value="">Todas</option>
                <option value="1">Solo activas</option>
                <option value="0">Solo inactivas</option>
            </select>
        </div>
    </div>
</div>

@if(isset($setup['items']) && count($setup['items']))
    <!-- VISTA PC -->
    <div class="d-none d-md-block rp-table-wrap">
        <div class="table-responsive">
            <table class="rp-table">
                <thead>
                    <tr>
                        <th>Nombre / Mensaje</th>
                        <th>Trigger (Disparador)</th>
                        <th>Tipo</th>
                        <th class="text-center">Estatus</th>
                        <th class="text-center">Usos</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($setup['items'] as $item)
                        @php
                            $isTemplateBot = isset($item->template_id);
                            $isActive = $isTemplateBot
                                ? (bool) ($item->is_bot_active ?? false)
                                : ((int) ($item->active ?? 1) === 1);
                            $filterType = $isTemplateBot ? 'template' : (string) ($item->type ?? 2);

                            if ($isTemplateBot) {
                                $typeLabel = (int) $item->bot_type === 2 ? 'Plantilla: Match Exacto' : 'Plantilla: Contiene';
                                $typeClass = 'b-template';
                                $typeIcon = 'bi-file-earmark-richtext';
                            } else {
                                switch ((int) $item->type) {
                                    case 1:
                                        $typeLabel = 'Respuesta Rápida';
                                        $typeClass = 'b-qr';
                                        $typeIcon = 'bi-lightning-charge';
                                        break;
                                    case 2:
                                        $typeLabel = 'Match Exacto';
                                        $typeClass = 'b-exact';
                                        $typeIcon = 'bi-bullseye';
                                        break;
                                    case 4:
                                        $typeLabel = 'Match Exacto + Guarda Respuesta';
                                        $typeClass = 'b-save';
                                        $typeIcon = 'bi-database-check';
                                        break;
                                    case 5:
                                        $typeLabel = 'Bienvenida (1er msg día)';
                                        $typeClass = 'b-welcome';
                                        $typeIcon = 'bi-hand-thumbs-up';
                                        break;
                                    default:
                                        $typeLabel = 'Contiene texto';
                                        $typeClass = 'b-contains';
                                        $typeIcon = 'bi-search';
                                        break;
                                }
                            }

                            $rawTrigger = trim((string) ($item->trigger ?? ''));
                            $triggerList = [];
                            if ($rawTrigger !== '') {
                                if (!$isTemplateBot && (int) $item->type === 4) {
                                    $triggerList = [$rawTrigger];
                                } else {
                                    $triggerList = array_values(array_filter(array_map('trim', explode(',', $rawTrigger))));
                                }
                            }
                        @endphp

                        <tr class="rp-item-row {{ $isActive ? '' : 'is-inactive' }}"
                            data-type="{{ $filterType }}"
                            data-status="{{ $isActive ? '1' : '0' }}">
                            <td>
                                <div class="rp-name">{{ $item->name }}</div>
                                @if(!$isTemplateBot && !empty($item->text))
                                    <div class="rp-preview-text" title="{{ $item->text }}">{{ $item->text }}</div>
                                @endif
                            </td>

                            <td>
                                @if(!$isTemplateBot && (int) $item->type === 5)
                                    <span class="text-muted small"><i class="bi bi-sun mr-1"></i>Automático al 1er mensaje</span>
                                @elseif(!empty($triggerList))
                                    @foreach($triggerList as $trg)
                                        <span class="rp-trigger-chip {{ (!$isTemplateBot && (int) $item->type === 4) ? 'exact-save' : '' }}">{{ $trg }}</span>
                                    @endforeach
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>

                            <td>
                                <span class="rp-badge {{ $typeClass }}">
                                    <i class="bi {{ $typeIcon }}"></i> {{ $typeLabel }}
                                </span>
                            </td>

                            <td class="text-center">
                                @if($isActive)
                                    <span class="rp-badge st-on"><i class="bi bi-check-circle-fill"></i> Activa</span>
                                @else
                                    <span class="rp-badge st-off"><i class="bi bi-pause-circle-fill"></i> Inactiva</span>
                                @endif
                            </td>

                            <td class="text-center font-weight-bold text-dark">
                                {{ number_format((int) ($item->used ?? 0)) }}
                            </td>

                            <td class="text-right" style="white-space: nowrap;">
                                @if($isTemplateBot)
                                    <a href="{{ route('campaigns.show', $item->id) }}" class="rp-icon-btn info mr-1" title="Ver analíticas">
                                        <i class="bi bi-bar-chart"></i>
                                    </a>
                                    @if($isActive)
                                        <a href="{{ route('campaigns.deactivatebot', $item->id) }}" class="rp-icon-btn warn mr-1" title="Inactivar bot">
                                            <i class="bi bi-pause-fill"></i>
                                        </a>
                                    @else
                                        <a href="{{ route('campaigns.activatebot', $item->id) }}" class="rp-icon-btn ok mr-1" title="Activar bot">
                                            <i class="bi bi-play-fill"></i>
                                        </a>
                                    @endif
                                    <a href="#"
                                       class="rp-icon-btn del eliminar-registro"
                                       data-url="{{ route('campaigns.delete', $item->id) }}"
                                       title="Eliminar bot de plantilla">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                @else
                                    <a href="{{ route('replies.toggle', ['reply' => $item->id]) }}"
                                       class="rp-icon-btn {{ $isActive ? 'warn' : 'ok' }} mr-1"
                                       title="{{ $isActive ? 'Inactivar respuesta' : 'Activar respuesta' }}">
                                        <i class="bi {{ $isActive ? 'bi-pause-fill' : 'bi-play-fill' }}"></i>
                                    </a>
                                    <a href="{{ route('replies.edit', ['reply' => $item->id]) }}" class="rp-icon-btn edit mr-1" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="#"
                                       class="rp-icon-btn del eliminar-registro"
                                       data-id="{{ $item->id }}"
                                       data-url="{{ route('replies.delete', ['reply' => $item->id]) }}"
                                       title="Eliminar">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- VISTA MÓVIL -->
    <div class="d-block d-md-none rp-mobile-list">
        @foreach ($setup['items'] as $item)
            @php
                $isTemplateBot = isset($item->template_id);
                $isActive = $isTemplateBot
                    ? (bool) ($item->is_bot_active ?? false)
                    : ((int) ($item->active ?? 1) === 1);
                $filterType = $isTemplateBot ? 'template' : (string) ($item->type ?? 2);

                if ($isTemplateBot) {
                    $typeLabel = (int) $item->bot_type === 2 ? 'Plantilla: Match Exacto' : 'Plantilla: Contiene';
                    $typeClass = 'b-template';
                } else {
                    $typeLabel = match ((int) $item->type) {
                        1 => 'Respuesta Rápida',
                        2 => 'Match Exacto',
                        4 => 'Match Exacto + Guarda Respuesta',
                        5 => 'Bienvenida',
                        default => 'Contiene texto',
                    };
                    $typeClass = match ((int) $item->type) {
                        1 => 'b-qr',
                        2 => 'b-exact',
                        4 => 'b-save',
                        5 => 'b-welcome',
                        default => 'b-contains',
                    };
                }
            @endphp

            <div class="rp-mobile-card rp-item-row {{ $isActive ? '' : 'is-inactive' }}"
                 data-type="{{ $filterType }}"
                 data-status="{{ $isActive ? '1' : '0' }}">
                <div class="d-flex align-items-start justify-content-between" style="gap: 8px;">
                    <div style="min-width: 0;">
                        <div class="rp-name">{{ $item->name }}</div>
                        <div class="mt-1 d-flex flex-wrap" style="gap: 5px;">
                            <span class="rp-badge {{ $typeClass }}">{{ $typeLabel }}</span>
                            @if($isActive)
                                <span class="rp-badge st-on">Activa</span>
                            @else
                                <span class="rp-badge st-off">Inactiva</span>
                            @endif
                        </div>
                    </div>
                    <span class="badge badge-light border text-dark flex-shrink-0">{{ number_format((int) ($item->used ?? 0)) }} usos</span>
                </div>

                @if(!empty($item->trigger))
                    <div class="mt-2">
                        <span class="small text-muted font-weight-bold">Trigger:</span>
                        <span class="rp-trigger-chip {{ (!$isTemplateBot && (int) $item->type === 4) ? 'exact-save' : '' }}">{{ $item->trigger }}</span>
                    </div>
                @endif

                @if(!$isTemplateBot && !empty($item->text))
                    <div class="small text-muted mt-1">{{ \Illuminate\Support\Str::limit($item->text, 110) }}</div>
                @endif

                <div class="d-flex justify-content-end flex-wrap mt-2" style="gap: 6px;">
                    @if($isTemplateBot)
                        <a href="{{ route('campaigns.show', $item->id) }}" class="btn btn-sm btn-outline-info" style="border-radius: 8px; font-weight: 700;">Analíticas</a>
                        @if($isActive)
                            <a href="{{ route('campaigns.deactivatebot', $item->id) }}" class="btn btn-sm btn-outline-warning" style="border-radius: 8px; font-weight: 700;">Inactivar</a>
                        @else
                            <a href="{{ route('campaigns.activatebot', $item->id) }}" class="btn btn-sm btn-outline-success" style="border-radius: 8px; font-weight: 700;">Activar</a>
                        @endif
                        <a href="#" class="btn btn-sm btn-outline-danger eliminar-registro" data-url="{{ route('campaigns.delete', $item->id) }}" style="border-radius: 8px; font-weight: 700;">Eliminar</a>
                    @else
                        <a href="{{ route('replies.toggle', ['reply' => $item->id]) }}"
                           class="btn btn-sm {{ $isActive ? 'btn-outline-warning' : 'btn-outline-success' }}"
                           style="border-radius: 8px; font-weight: 700;">
                            {{ $isActive ? 'Inactivar' : 'Activar' }}
                        </a>
                        <a href="{{ route('replies.edit', ['reply' => $item->id]) }}" class="btn btn-sm btn-outline-primary" style="border-radius: 8px; font-weight: 700;">Editar</a>
                        <a href="#" class="btn btn-sm btn-outline-danger eliminar-registro" data-url="{{ route('replies.delete', ['reply' => $item->id]) }}" style="border-radius: 8px; font-weight: 700;">Eliminar</a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <div id="rpEmptySearch" class="text-center py-5 text-muted" style="display: none;">
        <i class="bi bi-search" style="font-size: 2rem;"></i>
        <p class="mt-2 mb-0 small">No hay respuestas que coincidan con tu búsqueda.</p>
    </div>

    @if($isQuickReplies && method_exists($setup['items'], 'links'))
        <div class="mt-4 d-flex justify-content-end">
            {{ $setup['items']->links() }}
        </div>
    @endif
@else
    <div class="text-center py-5">
        <i class="bi bi-robot text-muted" style="font-size: 2.5rem;"></i>
        <h4 class="mt-2 mb-1">Aún no hay respuestas registradas</h4>
        <a href="{{ $setup['reply_action_link'] }}" class="rp-btn rp-btn-primary mt-2">
            <i class="bi bi-plus-circle-fill"></i> {{ $setup['reply_action_name'] }}
        </a>
    </div>
@endif
@endsection

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchEl = document.getElementById('rpSearchInput');
    const clearBtn = document.getElementById('rpClearSearch');
    const typeEl = document.getElementById('rpTypeFilter');
    const statusEl = document.getElementById('rpStatusFilter');
    const rows = document.querySelectorAll('.rp-item-row');
    const emptyEl = document.getElementById('rpEmptySearch');

    function applyFilter() {
        const q = (searchEl?.value || '').trim().toLowerCase();
        const t = typeEl?.value || '';
        const st = statusEl?.value ?? '';
        let visible = 0;

        if (clearBtn) {
            clearBtn.style.display = q.length > 0 ? 'flex' : 'none';
        }

        rows.forEach(row => {
            const text = (row.textContent || '').toLowerCase();
            const rowType = String(row.dataset.type || '');
            const rowStatus = String(row.dataset.status || '');
            const ok = (!q || text.includes(q))
                && (!t || rowType === t)
                && (st === '' || rowStatus === st);
            row.style.display = ok ? '' : 'none';
            if (ok) visible++;
        });

        if (emptyEl) {
            emptyEl.style.display = (rows.length > 0 && visible === 0) ? 'block' : 'none';
        }
    }

    searchEl?.addEventListener('input', applyFilter);
    typeEl?.addEventListener('change', applyFilter);
    statusEl?.addEventListener('change', applyFilter);
    clearBtn?.addEventListener('click', function () {
        if (searchEl) {
            searchEl.value = '';
            searchEl.focus();
            applyFilter();
        }
    });

    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.eliminar-registro');
        if (!btn) return;
        e.preventDefault();

        const url = btn.dataset.url;
        if (!url) return;

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: '¿Eliminar respuesta?',
                text: 'Esta acción no se puede deshacer.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then(result => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        } else if (confirm('¿Seguro que deseas eliminar esta respuesta?')) {
            window.location.href = url;
        }
    });
});
</script>
@endsection