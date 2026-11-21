@extends('general.index', $setup)

@section('head')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    :root {
        --ct-primary: #00a884;
        --ct-primary-dark: #008f6f;
        --ct-border: #e2e8f0;
    }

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
        gap: 8px;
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

    /* Buscador y Filtros siempre visibles */
    .ct-filter-card {
        background: #f8fafc;
        border: 1px solid var(--ct-border);
        border-radius: 14px;
        padding: 14px 16px;
        margin-bottom: 16px;
    }

    .ct-search-wrap {
        position: relative;
        width: 100%;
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

    .ct-table tbody td {
        padding: 12px 14px;
        vertical-align: middle;
        font-size: 0.88rem;
        color: #1e293b;
    }

    .fld-icon-circle {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: #ecfdf5;
        color: var(--ct-primary);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.95rem;
        flex-shrink: 0;
    }

    .fld-type-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 0.72rem;
        font-weight: 700;
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }

    .fld-report-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 0.72rem;
        font-weight: 700;
    }

    .fld-report-badge.si {
        background: #ecfdf5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }

    .fld-report-badge.no {
        background: #f1f5f9;
        color: #64748b;
        border: 1px solid #cbd5e1;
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

    .ct-icon-btn:hover { transform: translateY(-1px); }
    .ct-icon-btn.edit:hover { background: #fefce8; border-color: #fde047; color: #b45309; }
    .ct-icon-btn.del:hover { background: #fef2f2; border-color: #fecaca; color: #dc2626; }

    /* Lista Táctil Móvil */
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
        gap: 10px;
        padding: 13px 14px;
        border-bottom: 1px solid #e2e8f0;
        background: #ffffff;
    }

    .ct-mobile-item:last-child {
        border-bottom: none;
    }

    .ct-mobile-title {
        font-size: 0.92rem;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.3;
        word-break: break-word;
    }

    .ct-mobile-meta {
        font-size: 0.76rem;
        color: #64748b;
        margin-top: 4px;
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        align-items: center;
    }

    .ct-mobile-actions {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-shrink: 0;
    }

    @media (max-width: 767.98px) {
        .ct-filter-card {
            padding: 12px;
        }
        .ct-actions-bar .ct-btn {
            flex: 1;
            justify-content: center;
            padding: 9px 10px;
            font-size: 0.8rem;
        }
    }
</style>
@endsection

@section('cardbody')

<!-- Barra de Acciones Principales -->
<div class="ct-actions-bar">
    <div class="ct-actions-group">
        <a href="{{ $setup['fields_action_link'] }}" class="ct-btn ct-btn-primary">
            <i class="bi bi-plus-circle-fill"></i> {{ $setup['fields_action_name'] }}
        </a>
        <a href="{{ $setup['contacts_back_link'] }}" class="ct-btn ct-btn-soft">
            <i class="bi bi-arrow-left"></i> {{ __('Contacts') }}
        </a>
    </div>
</div>

<!-- Barra de Búsqueda y Filtros (Siempre visible en PC y Móvil) -->
<form method="GET" action="{{ route('contacts.fields.index') }}" class="ct-filter-card">
    <div class="row align-items-end">
        <div class="col-12 col-md-5 mb-2 mb-md-0">
            <label for="fields-search-q" class="text-xs font-weight-bold text-uppercase text-muted mb-1 d-block">
                Buscar Campo
            </label>
            <div class="ct-search-wrap">
                <i class="bi bi-search ct-search-icon"></i>
                <input
                    type="text"
                    name="q"
                    id="fields-search-q"
                    class="ct-search-input"
                    value="{{ request('q', request('name')) }}"
                    placeholder="Nombre del campo..."
                    autocomplete="off"
                >
                <button type="button" id="clear-fields-search" class="ct-clear-btn" title="Limpiar búsqueda" style="{{ request('q', request('name')) ? '' : 'display:none;' }}">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        </div>

        <div class="col-6 col-md-2 mb-2 mb-md-0">
            <label for="filter-type" class="text-xs font-weight-bold text-uppercase text-muted mb-1 d-block">
                Tipo
            </label>
            <select name="type" id="filter-type" class="form-control ct-filter-select">
                <option value="">Todos</option>
                <option value="text" {{ request('type') === 'text' ? 'selected' : '' }}>{{ __('Text') }}</option>
                <option value="number" {{ request('type') === 'number' ? 'selected' : '' }}>{{ __('Number') }}</option>
                <option value="date" {{ request('type') === 'date' ? 'selected' : '' }}>{{ __('Date') }}</option>
                <option value="email" {{ request('type') === 'email' ? 'selected' : '' }}>{{ __('Email') }}</option>
            </select>
        </div>

        <div class="col-6 col-md-2 mb-2 mb-md-0">
            <label for="filter-reporte" class="text-xs font-weight-bold text-uppercase text-muted mb-1 d-block">
                En Reporte
            </label>
            <select name="mostrarenreporte" id="filter-reporte" class="form-control ct-filter-select">
                <option value="">Todos</option>
                <option value="1" {{ request('mostrarenreporte') === '1' ? 'selected' : '' }}>SI</option>
                <option value="0" {{ request('mostrarenreporte') === '0' ? 'selected' : '' }}>NO</option>
            </select>
        </div>

        <div class="col-12 col-md-3 d-flex" style="gap: 8px;">
            <button type="submit" class="ct-btn ct-btn-primary w-100 justify-content-center" style="height: 42px;">
                <i class="bi bi-search"></i> Buscar
            </button>
            @if($setup['parameters'])
                <a href="{{ route('contacts.fields.index') }}" class="ct-btn ct-btn-soft justify-content-center" style="height: 42px;" title="Limpiar filtros">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            @endif
        </div>
    </div>
</form>

@if(isset($setup['items']) && count($setup['items']))

    @php
        $pageOffset = ($setup['items']->currentPage() - 1) * $setup['items']->perPage();
        $typeLabels = [
            'text' => ['label' => __('Text'), 'icon' => 'bi-fonts'],
            'number' => ['label' => __('Number'), 'icon' => 'bi-123'],
            'date' => ['label' => __('Date'), 'icon' => 'bi-calendar-event'],
            'email' => ['label' => __('Email'), 'icon' => 'bi-envelope'],
        ];
    @endphp

    <!-- VISTA PC: Tabla Moderna -->
    <div class="d-none d-md-block ct-table-wrap">
        <div class="table-responsive">
            <table class="ct-table">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 50px;">#</th>
                        <th>{{ __('Name') }}</th>
                        <th class="text-center">Tipo</th>
                        <th class="text-center">Mostrar en Reporte</th>
                        <th class="text-right">{{ __('crud.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $rowIndex = 0;
                        foreach ($setup['items'] as $item) {
                            $rowIndex++;
                            $num = $pageOffset + $rowIndex;
                            $typeKey = (string) ($item->type ?? 'text');
                            $typeInfo = $typeLabels[$typeKey] ?? ['label' => strtoupper($typeKey), 'icon' => 'bi-ui-checks'];
                            $showReport = ((int) ($item->mostrarenreporte ?? 0)) === 1;

                            echo '<tr>';
                            echo '<td class="text-center text-muted font-weight-bold">' . $num . '</td>';

                            echo '<td>';
                            echo '<div class="d-flex align-items-center" style="gap: 10px;">';
                            echo '<span class="fld-icon-circle"><i class="bi ' . e($typeInfo['icon']) . '"></i></span>';
                            echo '<span class="font-weight-bold text-dark">' . e($item->name) . '</span>';
                            echo '</div>';
                            echo '</td>';

                            echo '<td class="text-center">';
                            echo '<span class="fld-type-badge"><i class="bi ' . e($typeInfo['icon']) . '"></i> ' . e($typeInfo['label']) . '</span>';
                            echo '</td>';

                            echo '<td class="text-center">';
                            if ($showReport) {
                                echo '<span class="fld-report-badge si"><i class="bi bi-check-circle-fill"></i> SI</span>';
                            } else {
                                echo '<span class="fld-report-badge no"><i class="bi bi-dash-circle"></i> NO</span>';
                            }
                            echo '</td>';

                            echo '<td class="text-right" style="white-space: nowrap;">';
                            echo '<a href="' . route('contacts.fields.edit', ['field' => $item->id]) . '" class="ct-icon-btn edit mr-1" title="Editar"><i class="bi bi-pencil"></i></a>';
                            echo '<a href="#" class="ct-icon-btn del eliminar-registro" data-id="' . e($item->id) . '" data-url="' . route('contacts.fields.delete', ['field' => $item->id]) . '" title="Eliminar"><i class="bi bi-trash"></i></a>';
                            echo '</td>';
                            echo '</tr>';
                        }
                    @endphp
                </tbody>
            </table>
        </div>
    </div>

    <!-- VISTA MÓVIL: Lista Táctil Estilo App Nativa -->
    <div class="d-block d-md-none ct-mobile-list">
        @php
            $rowIndex = 0;
            foreach ($setup['items'] as $item) {
                $rowIndex++;
                $num = $pageOffset + $rowIndex;
                $typeKey = (string) ($item->type ?? 'text');
                $typeInfo = $typeLabels[$typeKey] ?? ['label' => strtoupper($typeKey), 'icon' => 'bi-ui-checks'];
                $showReport = ((int) ($item->mostrarenreporte ?? 0)) === 1;

                echo '<div class="ct-mobile-item">';
                echo '<div style="min-width: 0; flex: 1;">';
                echo '<div class="ct-mobile-title">' . $num . '.- ' . e($item->name) . '</div>';
                echo '<div class="ct-mobile-meta">';
                echo '<span class="fld-type-badge" style="padding: 2px 8px; font-size: 0.68rem;"><i class="bi ' . e($typeInfo['icon']) . '"></i> ' . e($typeInfo['label']) . '</span>';
                if ($showReport) {
                    echo '<span class="fld-report-badge si" style="padding: 2px 8px; font-size: 0.68rem;">Reporte: SI</span>';
                } else {
                    echo '<span class="fld-report-badge no" style="padding: 2px 8px; font-size: 0.68rem;">Reporte: NO</span>';
                }
                echo '</div>';
                echo '</div>';

                echo '<div class="ct-mobile-actions">';
                echo '<a href="' . route('contacts.fields.edit', ['field' => $item->id]) . '" class="ct-icon-btn edit" title="Editar"><i class="bi bi-pencil"></i></a>';
                echo '<a href="#" class="ct-icon-btn del eliminar-registro" data-id="' . e($item->id) . '" data-url="' . route('contacts.fields.delete', ['field' => $item->id]) . '" title="Eliminar"><i class="bi bi-trash"></i></a>';
                echo '</div>';
                echo '</div>';
            }
        @endphp
    </div>

    <!-- Paginación -->
    <div class="mt-4 d-flex justify-content-end">
        {{ $setup['items']->links() }}
    </div>

@else
    <div class="text-center py-5">
        <i class="bi bi-ui-checks-grid text-muted" style="font-size: 2.5rem;"></i>
        <h4 class="mt-2 mb-1">{{ __('crud.no_items', ['items' => $setup['item_names'] ?? 'campos']) }}</h4>
        @if($setup['parameters'])
            <a href="{{ route('contacts.fields.index') }}" class="ct-btn ct-btn-soft mt-2">
                <i class="bi bi-arrow-counterclockwise"></i> Ver todos los campos
            </a>
        @endif
    </div>
@endif

@endsection

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var searchInput = document.getElementById('fields-search-q');
    var clearBtn = document.getElementById('clear-fields-search');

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

    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.eliminar-registro');
        if (!btn) return;
        e.preventDefault();

        var url = btn.dataset.url;
        Swal.fire({
            title: '¿Estás seguro?',
            text: 'Esta acción eliminará el campo personalizado.',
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
});
</script>
@endsection