<div>
    <style>
        .camp-filter-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 14px 16px;
            margin-bottom: 16px;
        }

        .camp-input,
        .camp-select {
            height: 40px;
            border: 1px solid #cbd5e1 !important;
            border-radius: 10px !important;
            background-color: #ffffff !important;
            color: #0f172a !important;
            font-size: 0.85rem !important;
            font-weight: 600 !important;
            padding: 6px 12px !important;
        }

        .camp-input:focus,
        .camp-select:focus {
            border-color: #00a884 !important;
            box-shadow: 0 0 0 3px rgba(0, 168, 132, 0.15) !important;
        }

        .camp-btn-green {
            background: linear-gradient(135deg, #00a884 0%, #059669 100%);
            border: 1px solid #00a884;
            color: #ffffff !important;
            border-radius: 10px;
            font-weight: 700;
        }

        .camp-btn-green:hover {
            filter: brightness(0.96);
        }

        /* Tabla PC estilo Dashboard (Últimas 10 Campañas) */
        .camp-table-wrap {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: visible;
        }

        .camp-table {
            width: 100%;
            margin-bottom: 0;
            border-collapse: collapse;
        }

        .camp-table thead th {
            background: #f8fafc;
            color: #64748b;
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 12px 12px;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        .camp-table tbody tr {
            border-bottom: 1px solid #f1f5f9;
            transition: background-color 0.15s ease;
        }

        .camp-table tbody tr:last-child {
            border-bottom: none;
        }

        .camp-table tbody tr:hover {
            background-color: #f8fafc;
        }

        .camp-table tbody td {
            padding: 12px 12px;
            vertical-align: middle;
            font-size: 0.84rem;
            color: #1e293b;
        }

        .camp-name-main {
            font-weight: 800;
            color: #0f172a;
            font-size: 0.88rem;
            line-height: 1.25;
            word-break: break-word;
        }

        .camp-type-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 0.67rem;
            font-weight: 800;
            text-transform: uppercase;
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
        }

        .camp-status-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 7px;
            border-radius: 6px;
            font-size: 0.66rem;
            font-weight: 800;
            text-transform: uppercase;
        }

        .camp-status-badge.active {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }

        .camp-status-badge.paused {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .camp-resp-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #ecfdf5;
            border: 1px solid #bbf7d0;
            color: #166534;
            border-radius: 20px;
            padding: 2px 9px;
            font-size: 0.7rem;
            font-weight: 700;
            margin: 3px 4px 0 0;
        }

        /* Píldoras numéricas de métricas */
        .camp-stat-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            padding: 3px 9px;
            border-radius: 8px;
            font-size: 0.76rem;
            font-weight: 800;
        }

        .camp-stat-pill.sent { background: #eff6ff; color: #2563eb; }
        .camp-stat-pill.read { background: #ecfdf5; color: #059669; }
        .camp-stat-pill.reply { background: #ecfeff; color: #0284c7; }
        .camp-stat-pill.err { background: #fef2f2; color: #dc2626; }

        .camp-row-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 11px;
            border-radius: 8px;
            font-size: 0.76rem;
            font-weight: 700;
            text-decoration: none !important;
            border: 1px solid transparent;
            transition: all 0.15s ease;
            white-space: nowrap;
        }

        .camp-row-btn.report {
            background: #ffffff;
            border-color: #86efac;
            color: #059669 !important;
        }

        .camp-row-btn.report:hover {
            background: #ecfdf5;
        }

        .camp-row-btn.view {
            background: #ffffff;
            border-color: #c7d2fe;
            color: #4f46e5 !important;
        }

        .camp-row-btn.view:hover {
            background: #eef2ff;
        }

        .camp-row-btn.more {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #334155 !important;
            padding: 5px 9px;
        }

        .camp-row-btn.more:hover {
            background: #e2e8f0;
        }

        /* Tooltip legible sobre el menú desplegable */
        .tooltip.camp-menu-tooltip .tooltip-inner {
            max-width: 270px;
            padding: 8px 11px;
            font-size: 0.76rem;
            line-height: 1.35;
            text-align: left;
            background-color: #0f172a;
            color: #f8fafc;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.25);
        }

        .tooltip.camp-menu-tooltip.bs-tooltip-left .arrow::before {
            border-left-color: #0f172a;
        }

        .camp-pagination-wrap {
            margin-top: 18px;
            display: flex;
            justify-content: flex-end;
        }

        /* =========================================================
           VISTA MÓVIL EDGE-TO-EDGE (< 768px) — PC INTACTO
           ========================================================= */
        @media (min-width: 768px) {
            .camp-filters-acc-col,
            .camp-filters-acc,
            .camp-filters-acc > .mapp-acc-panel,
            .camp-filters-acc-row {
                display: contents !important;
            }
            .camp-filters-acc > .mapp-acc-trigger {
                display: none !important;
            }
        }

        @media (max-width: 767.98px) {
            .camp-filter-card {
                border: none;
                border-bottom: 1px solid #e2e8f0;
                border-radius: 0;
                padding: 10px 12px;
                margin-bottom: 0;
                background: #f8fafc;
            }
            .camp-filter-card .camp-search-label {
                display: none !important;
            }
            .camp-filters-acc-col {
                margin-top: 8px;
            }
            .camp-filters-acc {
                border: 1px solid #e2e8f0;
                border-radius: 10px;
                background: #ffffff;
            }
            .camp-filters-acc > .mapp-acc-trigger {
                display: flex;
                padding: 9px 12px;
                font-size: 0.75rem;
                background: #ffffff;
            }
            .camp-filters-acc > .mapp-acc-panel {
                padding: 10px;
                background: #ffffff;
            }
            .camp-filter-badge {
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

            /* Lista móvil edge-to-edge sin sub-tarjetas */
            .camp-mobile-list {
                background: #ffffff;
            }
            .camp-mobile-item {
                padding: 12px;
                border-bottom: 6px solid #f1f5f9;
                border-left: 4px solid #00a884;
                background: #ffffff;
            }
            .camp-mobile-item.is-paused {
                border-left-color: #ef4444;
            }
            .camp-mobile-metrics {
                display: grid;
                grid-template-columns: repeat(5, minmax(0, 1fr));
                gap: 5px;
                margin-top: 10px;
            }
            .camp-mobile-metric-cell {
                background: #f8fafc;
                border: 1px solid #e2e8f0;
                border-radius: 8px;
                padding: 5px 4px;
                text-align: center;
            }
            .camp-mobile-metric-cell .lbl {
                display: block;
                font-size: 0.58rem;
                font-weight: 700;
                color: #64748b;
                text-transform: uppercase;
            }
            .camp-mobile-metric-cell .val {
                display: block;
                font-size: 0.8rem;
                font-weight: 800;
                margin-top: 1px;
            }
            .camp-mobile-actions-row {
                display: flex;
                gap: 6px;
                margin-top: 10px;
            }
            .camp-mobile-actions-row .camp-row-btn {
                flex: 1;
                justify-content: center;
                padding: 7px 8px;
            }
            .camp-mobile-acc {
                margin-top: 8px;
                border: 1px solid #e2e8f0;
                border-radius: 10px;
                background: #ffffff;
            }
            .camp-mobile-acc > .mapp-acc-trigger {
                display: flex;
                padding: 8px 10px;
                font-size: 0.73rem;
                background: #f8fafc;
            }
            .camp-mobile-acc > .mapp-acc-panel {
                padding: 10px;
                background: #ffffff;
            }
            .camp-mobile-sec-grid {
                display: grid;
                grid-template-columns: 1fr;
                gap: 6px;
            }
            .camp-mobile-sec-grid .btn {
                width: 100%;
                font-size: 0.76rem;
                padding: 8px 10px;
                white-space: normal;
            }

            .camp-pagination-wrap {
                justify-content: center;
                padding: 12px 10px 18px 10px;
                margin-top: 0;
                background: #ffffff;
            }
        }
    </style>

    @php
        $activeCampFilters = (!empty($type) ? 1 : 0) + (count($selectedCampaigns ?? []) > 0 ? 1 : 0);

        $tipPausar = 'Detiene temporalmente el envío automático de los mensajes pendientes de esta campaña hasta que la reanudes.';
        $tipReanudar = 'Reactiva la campaña para que la cola vuelva a enviar sus mensajes pendientes.';
        $tipBorrarErrores = 'Restablece a pendiente los mensajes con error para volver a intentar su envío y limpia el contador de fallos.';
        $tipNuevosContactos = 'Permite elegir un grupo y enviar esta campaña únicamente a los contactos nuevos que aún no la han recibido.';
        $tipStatusPendiente = 'Reinicia a pendiente a todos los destinatarios que aún no han contestado para volver a enviarles la campaña.';
        $tipEliminar = 'Elimina permanentemente la campaña y su registro del sistema.';
    @endphp

    {{-- Loading modal --}}
    <div wire:loading.flex wire:target="type, toggleActive, toggleCron, filterByName, exportMultiple, borrarErrores, eliminarCampaña, continuarCampaña, continuarCampañaAgrega" class="loading-modal">
        <img src="/archivos/Loading_2.gif" alt="Cargando...">
        <span>Procesando...</span>
    </div>

    {{-- Panel de Filtros + Botón Descargar Reporte Múltiple --}}
    <div class="camp-filter-card">
        <div class="row align-items-end">
            {{-- Buscador siempre visible --}}
            <div class="col-12 col-md-5 mb-0 order-1 order-md-2">
                <label class="small font-weight-bold text-muted text-uppercase mb-1 d-block camp-search-label">
                    Buscar por nombre
                </label>
                <form wire:submit.prevent="filterByName" class="d-flex" style="gap: 6px;">
                    <input
                        type="text"
                        wire:model.defer="name"
                        placeholder="Buscar campaña por nombre…"
                        class="form-control camp-input"
                    >
                    <button class="btn btn-primary flex-shrink-0" type="submit" style="height: 40px; border-radius: 10px; font-weight: 700; padding: 0 14px;">
                        <i class="bi bi-search"></i>
                    </button>
                    @if(strlen($name) > 0)
                        <button type="button"
                                class="btn btn-outline-secondary flex-shrink-0"
                                style="height: 40px; border-radius: 10px; font-weight: 700; padding: 0 12px;"
                                wire:click="$set('name', '')"
                                title="Limpiar búsqueda">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    @endif
                </form>
            </div>

            {{-- Tipo + Reporte Múltiple (En PC en la misma fila | En Móvil en Acordeón) --}}
            <div class="col-12 camp-filters-acc-col order-2">
                <div class="mapp-acc camp-filters-acc" wire:ignore.self>
                    <button type="button" class="mapp-acc-trigger" data-mapp-acc-toggle aria-expanded="false">
                        <span class="d-inline-flex align-items-center">
                            <i class="bi bi-sliders2 mr-2" style="color: #00a884; font-size: 0.9rem;"></i>
                            <span>Tipo de campaña y Reporte Múltiple</span>
                            @if($activeCampFilters > 0)
                                <span class="camp-filter-badge">{{ $activeCampFilters }}</span>
                            @endif
                        </span>
                        <span class="mapp-acc-chevron">
                            <i class="bi bi-chevron-down"></i>
                        </span>
                    </button>

                    <div class="mapp-acc-panel">
                        <div class="row camp-filters-acc-row">
                            <div class="col-12 col-md-4 mb-2 mb-md-0 order-md-1">
                                <label class="small font-weight-bold text-muted text-uppercase mb-1 d-block">
                                    Tipo de campaña
                                </label>
                                <select wire:model.live="type" class="form-control camp-select">
                                    <option value="">[Todos los tipos]</option>
                                    @foreach($campaignTypes as $id => $nombre)
                                        <option value="{{ $id }}">{{ $nombre }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12 col-md-3 text-md-right order-md-3">
                                <button type="button"
                                        wire:click="exportMultiple"
                                        wire:loading.attr="disabled"
                                        class="btn camp-btn-green w-100"
                                        style="height: 40px; font-size: 0.8rem; white-space: nowrap;"
                                        {{ count($selectedCampaigns) === 0 ? 'disabled' : '' }}>
                                    <i class="bi bi-file-earmark-excel mr-1"></i>
                                    Reporte Múltiple ({{ count($selectedCampaigns) }})
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(count($setup['items']) === 0)
        <div class="text-center py-5 bg-white" style="border: 1px solid #e2e8f0; border-radius: 14px;">
            <i class="bi bi-megaphone text-muted" style="font-size: 2.4rem;"></i>
            <h4 class="mt-2 mb-1 font-weight-bold text-dark">{{ __('There are no campaigns, send your first one!') }}</h4>
            <img class="mt-2" style="max-height: 170px;" src="{{ asset('uploads/default/wpbox/inbox.png') }}" alt="Sin campañas">
        </div>
    @else
        {{-- VISTA PC: Tabla ágil estilo Dashboard (Últimas 10 Campañas) --}}
        <div class="d-none d-md-block camp-table-wrap">
            <div class="table-responsive" style="overflow: visible;">
                <table class="camp-table">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 40px;"></th>
                            <th>Campaña</th>
                            <th>Fecha</th>
                            <th class="text-center">Destinatarios</th>
                            <th class="text-center">Enviados</th>
                            <th class="text-center">Leídos</th>
                            <th class="text-center">Contestados</th>
                            <th class="text-center">Errores</th>
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($setup['items'] as $item)
                            @php
                                $sendTo = max(0, (int) ($item->send_to ?? 0));
                                $sendedTo = max(0, (int) ($item->sended_to ?? 0));
                                $readBy = max(0, (int) ($item->read_by ?? 0));
                                $contestadoPor = max(0, (int) ($item->contestado_por ?? 0));
                                $conError = max(0, (int) ($item->con_error ?? 0));
                                $isActive = (bool) ($item->is_active ?? true);
                                $fechaRaw = $item->timestamp_for_delivery ?: $item->created_at;
                                $fechaFmt = $fechaRaw ? \Carbon\Carbon::parse($fechaRaw)->format('d/m/Y h:i A') : 'N/A';

                                $respList = isset($responsesByCampaign[$item->id])
                                    ? collect($responsesByCampaign[$item->id])
                                    : collect();
                            @endphp
                            <tr>
                                <td class="text-center">
                                    <input type="checkbox"
                                           value="{{ $item->id }}"
                                           wire:model.live="selectedCampaigns"
                                           style="cursor: pointer; width: 15px; height: 15px;">
                                </td>
                                <td>
                                    <div class="camp-name-main">{{ $item->name }}</div>
                                    <div class="d-flex flex-wrap align-items-center mt-1" style="gap: 5px;">
                                        <span class="camp-type-badge">{{ $item->type->name ?? 'Sin tipo' }}</span>
                                        <span class="camp-status-badge {{ $isActive ? 'active' : 'paused' }}">
                                            <i class="bi {{ $isActive ? 'bi-check-circle-fill' : 'bi-pause-circle-fill' }}"></i>
                                            {{ $isActive ? 'Activa' : 'Pausada' }}
                                        </span>
                                    </div>
                                    @if($respList->isNotEmpty())
                                        <div class="mt-1">
                                            @foreach($respList as $resp)
                                                <span class="camp-resp-pill">
                                                    <span>{{ $resp['respuesta'] }}</span>
                                                    <strong>{{ number_format($resp['total']) }}</strong>
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                                <td class="text-muted" style="white-space: nowrap; font-size: 0.78rem;">
                                    {{ $fechaFmt }}
                                </td>
                                <td class="text-center font-weight-bold text-dark">
                                    {{ number_format($sendTo) }}
                                </td>
                                <td class="text-center">
                                    <span class="camp-stat-pill sent">{{ number_format($sendedTo) }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="camp-stat-pill read">{{ number_format($readBy) }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="camp-stat-pill reply">{{ number_format($contestadoPor) }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="camp-stat-pill err">{{ number_format($conError) }}</span>
                                </td>
                                <td class="text-right" style="white-space: nowrap;">
                                    <div class="d-inline-flex align-items-center" style="gap: 6px;">
                                        @if(! $item->is_bot && ! $item->is_api)
                                            <a href="{{ route('campaigns.report', $item->id) }}"
                                               class="camp-row-btn report"
                                               title="Descargar reporte Excel">
                                                <i class="bi bi-file-earmark-excel"></i> Reporte
                                            </a>
                                        @endif

                                        <a href="{{ route('campaigns.show', $item->id) }}"
                                           class="camp-row-btn view"
                                           title="Ver campaña">
                                            <i class="bi bi-eye"></i> Ver
                                        </a>

                                        <div class="dropdown d-inline-block">
                                            <button class="camp-row-btn more dropdown-toggle"
                                                    type="button"
                                                    data-toggle="dropdown"
                                                    aria-haspopup="true"
                                                    aria-expanded="false"
                                                    title="Más acciones">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right shadow-sm" style="border-radius: 10px; font-size: 0.82rem;">
                                                <button type="button"
                                                        class="dropdown-item js-camp-tip"
                                                        wire:click="toggleActive({{ $item->id }})"
                                                        title="{{ $isActive ? $tipPausar : $tipReanudar }}">
                                                    @if($isActive)
                                                        <i class="bi bi-pause-circle text-warning mr-2"></i> Pausar campaña
                                                    @else
                                                        <i class="bi bi-play-circle text-success mr-2"></i> Reanudar campaña
                                                    @endif
                                                </button>

                                                <button type="button"
                                                        class="dropdown-item js-camp-tip"
                                                        wire:click.prevent="$dispatch('confirm-borrarerrores', { id: {{ $item->id }} })"
                                                        title="{{ $tipBorrarErrores }}">
                                                    <i class="bi bi-arrow-counterclockwise text-warning mr-2"></i>
                                                    Borrar errores @if($conError > 0) ({{ $conError }}) @endif
                                                </button>

                                                @if((int) $item->is_simple === 0)
                                                    @if(! auth()->user()->hasRole('staff'))
                                                        <button type="button"
                                                                class="dropdown-item js-camp-tip"
                                                                data-toggle="modal"
                                                                data-target="#continuarModal2-{{ $item->id }}"
                                                                title="{{ $tipNuevosContactos }}">
                                                            <i class="bi bi-person-plus text-dark mr-2"></i> Mandar a nuevos contactos
                                                        </button>

                                                        <button type="button"
                                                                class="dropdown-item js-camp-tip"
                                                                data-toggle="modal"
                                                                data-target="#continuarModal-{{ $item->id }}"
                                                                title="{{ $tipStatusPendiente }}">
                                                            <i class="bi bi-arrow-repeat text-primary mr-2"></i> Cambia status a Pendiente
                                                        </button>
                                                    @endif

                                                    <div class="dropdown-divider"></div>
                                                    <button type="button"
                                                            class="dropdown-item text-danger js-camp-tip"
                                                            wire:click.prevent="$dispatch('confirm-delete', { id: {{ $item->id }} })"
                                                            title="{{ $tipEliminar }}">
                                                        <i class="bi bi-trash mr-2"></i> Eliminar campaña
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- VISTA MÓVIL: Lista Edge-to-Edge compacta sin sub-tarjetas --}}
        <div class="d-block d-md-none camp-mobile-list">
            @foreach ($setup['items'] as $item)
                @php
                    $sendTo = max(0, (int) ($item->send_to ?? 0));
                    $sendedTo = max(0, (int) ($item->sended_to ?? 0));
                    $readBy = max(0, (int) ($item->read_by ?? 0));
                    $contestadoPor = max(0, (int) ($item->contestado_por ?? 0));
                    $conError = max(0, (int) ($item->con_error ?? 0));
                    $isActive = (bool) ($item->is_active ?? true);
                    $fechaRaw = $item->timestamp_for_delivery ?: $item->created_at;
                    $fechaFmt = $fechaRaw ? \Carbon\Carbon::parse($fechaRaw)->format('d/m/Y h:i A') : 'N/A';

                    $respList = isset($responsesByCampaign[$item->id])
                        ? collect($responsesByCampaign[$item->id])
                        : collect();
                @endphp
                <div class="camp-mobile-item {{ $isActive ? '' : 'is-paused' }}">
                    <div class="d-flex align-items-start justify-content-between" style="gap: 8px;">
                        <div class="d-flex align-items-start" style="gap: 8px; min-width: 0;">
                            <input type="checkbox"
                                   value="{{ $item->id }}"
                                   wire:model.live="selectedCampaigns"
                                   class="mt-1 flex-shrink-0"
                                   style="width: 16px; height: 16px;">
                            <div style="min-width: 0;">
                                <div class="camp-name-main">{{ $item->name }}</div>
                                <div class="d-flex flex-wrap align-items-center mt-1" style="gap: 5px;">
                                    <span class="camp-type-badge">{{ $item->type->name ?? 'Sin tipo' }}</span>
                                    <span class="camp-status-badge {{ $isActive ? 'active' : 'paused' }}">
                                        {{ $isActive ? 'Activa' : 'Pausada' }}
                                    </span>
                                    <span class="text-muted" style="font-size: 0.7rem;">{{ $fechaFmt }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Métricas compactas en 1 fila --}}
                    <div class="camp-mobile-metrics">
                        <div class="camp-mobile-metric-cell">
                            <span class="lbl">Dest.</span>
                            <span class="val text-dark">{{ number_format($sendTo) }}</span>
                        </div>
                        <div class="camp-mobile-metric-cell">
                            <span class="lbl">Env.</span>
                            <span class="val" style="color: #2563eb;">{{ number_format($sendedTo) }}</span>
                        </div>
                        <div class="camp-mobile-metric-cell">
                            <span class="lbl">Leíd.</span>
                            <span class="val" style="color: #059669;">{{ number_format($readBy) }}</span>
                        </div>
                        <div class="camp-mobile-metric-cell">
                            <span class="lbl">Resp.</span>
                            <span class="val" style="color: #0284c7;">{{ number_format($contestadoPor) }}</span>
                        </div>
                        <div class="camp-mobile-metric-cell">
                            <span class="lbl">Err.</span>
                            <span class="val" style="color: #dc2626;">{{ number_format($conError) }}</span>
                        </div>
                    </div>

                    {{-- Botones principales --}}
                    <div class="camp-mobile-actions-row">
                        @if(! $item->is_bot && ! $item->is_api)
                            <a href="{{ route('campaigns.report', $item->id) }}" class="camp-row-btn report">
                                <i class="bi bi-file-earmark-excel"></i> Reporte
                            </a>
                        @endif
                        <a href="{{ route('campaigns.show', $item->id) }}" class="camp-row-btn view">
                            <i class="bi bi-eye"></i> Ver campaña
                        </a>
                    </div>

                    {{-- Acordeón de Respuestas y Acciones Secundarias --}}
                    <div class="mapp-acc camp-mobile-acc" wire:ignore.self>
                        <button type="button" class="mapp-acc-trigger" data-mapp-acc-toggle aria-expanded="false">
                            <span class="d-inline-flex align-items-center">
                                <i class="bi bi-gear mr-2" style="color: #00a884;"></i>
                                <span>Respuestas y Más acciones</span>
                                @if($conError > 0)
                                    <span class="camp-filter-badge" style="background: #f59e0b;">{{ $conError }} err</span>
                                @endif
                            </span>
                            <span class="mapp-acc-chevron">
                                <i class="bi bi-chevron-down"></i>
                            </span>
                        </button>

                        <div class="mapp-acc-panel">
                            @if($respList->isNotEmpty())
                                <div class="mb-2 pb-2" style="border-bottom: 1px solid #f1f5f9;">
                                    <div class="small font-weight-bold text-muted mb-1">Respuestas registradas:</div>
                                    @foreach($respList as $resp)
                                        <span class="camp-resp-pill">
                                            <span>{{ $resp['respuesta'] }}</span>
                                            <strong>{{ number_format($resp['total']) }}</strong>
                                        </span>
                                    @endforeach
                                </div>
                            @endif

                            <div class="camp-mobile-sec-grid">
                                <button wire:click="toggleActive({{ $item->id }})"
                                        type="button"
                                        class="btn btn-sm {{ $isActive ? 'btn-outline-warning' : 'camp-btn-green' }}"
                                        title="{{ $isActive ? $tipPausar : $tipReanudar }}">
                                    <i class="bi {{ $isActive ? 'bi-pause-circle' : 'bi-play-circle' }} mr-1"></i>
                                    {{ $isActive ? 'Pausar campaña' : 'Reanudar campaña' }}
                                </button>

                                <button wire:click.prevent="$dispatch('confirm-borrarerrores', { id: {{ $item->id }} })"
                                        type="button"
                                        class="btn btn-sm {{ $conError > 0 ? 'btn-warning' : 'btn-outline-secondary' }}"
                                        title="{{ $tipBorrarErrores }}">
                                    <i class="bi bi-arrow-counterclockwise mr-1"></i>
                                    Borrar errores @if($conError > 0) ({{ $conError }}) @endif
                                </button>

                                @if((int) $item->is_simple === 0)
                                    @if(! auth()->user()->hasRole('staff'))
                                        <button type="button"
                                                class="btn btn-sm btn-outline-dark"
                                                data-toggle="modal"
                                                data-target="#continuarModal2-{{ $item->id }}"
                                                title="{{ $tipNuevosContactos }}">
                                            <i class="bi bi-person-plus mr-1"></i> Mandar a nuevos contactos
                                        </button>

                                        <button type="button"
                                                class="btn btn-sm btn-outline-primary"
                                                data-toggle="modal"
                                                data-target="#continuarModal-{{ $item->id }}"
                                                title="{{ $tipStatusPendiente }}">
                                            <i class="bi bi-arrow-repeat mr-1"></i> Cambia status a Pendiente
                                        </button>
                                    @endif

                                    <button wire:click.prevent="$dispatch('confirm-delete', { id: {{ $item->id }} })"
                                            type="button"
                                            class="btn btn-sm btn-outline-danger"
                                            title="{{ $tipEliminar }}">
                                        <i class="bi bi-trash mr-1"></i> Eliminar campaña
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Modales de acciones por campaña --}}
        @foreach ($setup['items'] as $item)
            @if(! auth()->user()->hasRole('staff') && (int) $item->is_simple === 0)
                <!-- Modal 1: Cambiar status a Pendiente -->
                <div class="modal fade" id="continuarModal-{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="continuarModalLabel-{{ $item->id }}" aria-hidden="true" wire:ignore.self>
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content" style="border-radius: 16px; border: 1px solid #e2e8f0;">
                            <div class="modal-header" style="border-bottom: 1px solid #e2e8f0;">
                                <h5 class="modal-title font-weight-bold text-dark" id="continuarModalLabel-{{ $item->id }}">
                                    Campaña: {{ $item->name }}
                                </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <p class="font-weight-bold text-dark mb-0">
                                    SOLO PARA CAMPAÑAS QUE REQUIERAN RESPUESTA. Cambiar el status a Pendiente a todos los que no han contestado, para posterior ejecutar Enviar Mensajes Pendientes.
                                </p>
                            </div>
                            <div class="modal-footer" style="border-top: 1px solid #e2e8f0;">
                                <button
                                    wire:click="continuarCampaña({{ $item->id }})"
                                    type="button"
                                    class="btn camp-btn-green"
                                    data-dismiss="modal"
                                >
                                    Cambia Status a Pendiente
                                </button>
                                <button type="button" class="btn btn-secondary" style="border-radius: 9px; font-weight: 700;" data-dismiss="modal">Cerrar</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal 2: Mandar a nuevos contactos -->
                <div class="modal fade" id="continuarModal2-{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="continuarModal2Label-{{ $item->id }}" aria-hidden="true" wire:ignore.self>
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content" style="border-radius: 16px; border: 1px solid #e2e8f0;">
                            <div class="modal-header" style="border-bottom: 1px solid #e2e8f0;">
                                <h5 class="modal-title font-weight-bold text-dark" id="continuarModal2Label-{{ $item->id }}">
                                    Campaña: {{ $item->name }}
                                </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <p class="font-weight-bold text-dark mb-3">
                                    Mandar mensajes a los contactos a los que no se han mandado (nuevos); después deberás presionar Enviar Mensajes Pendientes.
                                </p>
                                <div id="grupoSelectContainer-{{ $item->id }}">
                                    <select wire:model="grupo_id" name="group_id" class="form-control camp-select" required>
                                        <option value="">Selecciona un grupo</option>
                                        @foreach($groups as $group)
                                            <option value="{{ $group->id }}">
                                                {{ $group->name }} ({{ $group->contacts_count }} contactos)
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer" style="border-top: 1px solid #e2e8f0;">
                                <button
                                    wire:click="continuarCampañaAgrega({{ $item->id }})"
                                    type="button"
                                    class="btn camp-btn-green"
                                    data-dismiss="modal"
                                >
                                    Mandar a nuevos contactos
                                </button>
                                <button type="button" class="btn btn-secondary" style="border-radius: 9px; font-weight: 700;" data-dismiss="modal">Cerrar</button>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    @endif

    {{-- Paginación --}}
    @if($setup['items']->hasPages())
        <div class="camp-pagination-wrap">
            {{ $setup['items']->links() }}
        </div>
    @endif

    @section('js')
        <script>
            (function () {
                if (!window.__campMenuTipsBound) {
                    window.__campMenuTipsBound = true;

                    document.addEventListener('mouseover', function (e) {
                        var el = e.target.closest('.js-camp-tip');
                        if (!el || !window.jQuery || !jQuery.fn || !jQuery.fn.tooltip) return;

                        var $el = jQuery(el);
                        if (!$el.data('bs.tooltip')) {
                            $el.tooltip({
                                container: 'body',
                                placement: 'left',
                                trigger: 'hover',
                                template: '<div class="tooltip camp-menu-tooltip" role="tooltip"><div class="arrow"></div><div class="tooltip-inner"></div></div>'
                            });
                            $el.tooltip('show');
                        }
                    });

                    document.addEventListener('click', function (e) {
                        if (!window.jQuery || !jQuery.fn || !jQuery.fn.tooltip) return;
                        jQuery('.js-camp-tip').tooltip('hide');
                        jQuery('.tooltip.camp-menu-tooltip').remove();
                    });
                }
            })();

            Livewire.on('confirm-delete', ({ id }) => {
                Swal.fire({
                    title: '¿Estás seguro?',
                    text: "Esta acción eliminará la campaña.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Livewire.dispatch('eliminar-campaña', { id });
                    }
                });
            });

            Livewire.on('confirm-borrarerrores', ({ id }) => {
                Swal.fire({
                    title: '¿Estás seguro?',
                    text: "Esta acción eliminará los errores.",
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonColor: '#00a884',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Sí, proceder',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Livewire.dispatch('eliminar-errores', { id });
                    }
                });
            });
        </script>
    @endsection
</div>