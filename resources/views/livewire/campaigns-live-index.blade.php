<div>
    <style>
        .camp-filter-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 18px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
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

        .camp-multi-box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 14px 16px;
            margin-top: 14px;
        }

        .camp-multi-grid {
            max-height: 190px;
            overflow-y: auto;
            padding: 8px 10px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
        }

        .camp-item-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #cbd5e1;
            border-radius: 16px;
            padding: 18px;
            margin-bottom: 16px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
            transition: transform 0.16s ease, box-shadow 0.16s ease;
        }

        .camp-item-card:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
        }

        .camp-item-card.is-auto {
            border-left-color: #00a884;
        }

        .camp-item-card.is-paused {
            border-left-color: #94a3b8;
        }

        .camp-btn-green {
            background: linear-gradient(135deg, #00a884 0%, #059669 100%);
            border: 1px solid #00a884;
            color: #ffffff !important;
            border-radius: 9px;
            font-weight: 700;
        }

        .camp-btn-green:hover {
            filter: brightness(0.96);
        }
    </style>

    {{-- Loading modal --}}
    <div wire:loading.flex wire:target="type, toggleCron, filterByName, exportMultiple, borrarErrores, eliminarCampaña, continuarCampaña, continuarCampañaAgrega" class="loading-modal">
        <img src="/archivos/Loading_2.gif" alt="Cargando...">
        <span>Procesando...</span>
    </div>

    {{-- Panel de Filtros + Reporte Múltiple --}}
    <div class="camp-filter-card">
        <div class="row align-items-end">
            <div class="col-12 col-md-4 mb-2 mb-md-0">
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

            <div class="col-12 col-md-5 mb-2 mb-md-0">
                <label class="small font-weight-bold text-muted text-uppercase mb-1 d-block">
                    Buscar por nombre
                </label>
                <form wire:submit.prevent="filterByName" class="d-flex" style="gap: 6px;">
                    <input
                        type="text"
                        wire:model.defer="name"
                        placeholder="Buscar campaña por nombre…"
                        class="form-control camp-input"
                    >
                    <button class="btn btn-primary" type="submit" style="height: 40px; border-radius: 10px; font-weight: 700; padding: 0 14px;">
                        <i class="bi bi-search"></i>
                    </button>
                    @if(strlen($name) > 0)
                        <button type="button"
                                class="btn btn-outline-secondary"
                                style="height: 40px; border-radius: 10px; font-weight: 700; padding: 0 12px;"
                                wire:click="$set('name', '')"
                                title="Limpiar búsqueda">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    @endif
                </form>
            </div>

            <div class="col-12 col-md-3 text-md-right">
                <button class="btn btn-outline-secondary w-100"
                        type="button"
                        data-toggle="collapse"
                        data-target="#campMultiExportCollapse"
                        aria-expanded="false"
                        aria-controls="campMultiExportCollapse"
                        style="height: 40px; border-radius: 10px; font-weight: 700; font-size: 0.82rem;">
                    <i class="bi bi-file-earmark-spreadsheet mr-1 text-success"></i>
                    Reporte Múltiple ({{ count($selectedCampaigns) }})
                </button>
            </div>
        </div>

        {{-- Reporte Múltiple Colapsable --}}
        <div class="collapse mt-2" id="campMultiExportCollapse" wire:ignore.self>
            <div class="camp-multi-box">
                <div class="d-flex flex-wrap align-items-center justify-content-between mb-2" style="gap: 8px;">
                    <div>
                        <h5 class="mb-0 font-weight-bold text-dark">
                            <i class="bi bi-file-earmark-excel text-success mr-1"></i>Reporte Múltiple de Campañas
                        </h5>
                        <small class="text-muted">Selecciona una o varias campañas para exportar en un solo archivo Excel</small>
                    </div>
                    <button type="button"
                            wire:click="exportMultiple"
                            wire:loading.attr="disabled"
                            class="btn btn-sm camp-btn-green"
                            style="padding: 7px 14px;">
                        <i class="bi bi-download mr-1"></i> Descargar Reporte Múltiple ({{ count($selectedCampaigns) }})
                    </button>
                </div>

                @if(! empty($setup['allCampaigns']) && count($setup['allCampaigns']) > 0)
                    <div class="camp-multi-grid">
                        <div class="row">
                            @foreach ($setup['allCampaigns'] as $campOpt)
                                <div class="col-md-4 col-sm-6 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input
                                            type="checkbox"
                                            class="custom-control-input"
                                            id="multi-camp-{{ $campOpt->id }}"
                                            value="{{ $campOpt->id }}"
                                            wire:model.live="selectedCampaigns"
                                        >
                                        <label class="custom-control-label small font-weight-bold text-dark" for="multi-camp-{{ $campOpt->id }}" style="cursor: pointer;">
                                            {{ $campOpt->name }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="text-muted small py-2">No hay campañas disponibles para exportar con el filtro actual.</div>
                @endif
            </div>
        </div>
    </div>

    {{-- Listado de Campañas --}}
    @forelse ($setup['items'] as $item)
        <div class="camp-item-card {{ (int) $item->cron === 1 ? 'is-auto' : 'is-paused' }}">
            <div class="d-flex flex-wrap justify-content-between align-items-center" style="gap: 10px;">
                {{-- Estado automático a la izquierda --}}
                <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                    @if((int) $item->cron === 0)
                        <button
                            wire:click="toggleCron({{ $item->id }})"
                            type="button"
                            class="btn btn-sm btn-outline-danger"
                            style="border-radius: 9px; font-weight: 700;"
                            title="Activa el envío automático de la campaña"
                        >
                            <i class="bi bi-play-circle mr-1"></i> Activar Envío Automático
                        </button>
                    @else
                        <button
                            wire:click="toggleCron({{ $item->id }})"
                            type="button"
                            class="btn btn-sm camp-btn-green"
                            title="Pausa el envío automático de la campaña"
                        >
                            <i class="bi bi-pause-circle mr-1"></i> Envío Automático Activo
                        </button>
                    @endif
                </div>

                {{-- Acciones principales a la derecha --}}
                <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                    @if(! $item->is_bot && ! $item->is_api)
                        <a href="{{ route('campaigns.report', $item->id) }}"
                           class="btn btn-sm btn-outline-success"
                           style="border-radius: 9px; font-weight: 700;"
                           title="Descargar reporte Excel de esta campaña">
                            <i class="bi bi-file-earmark-excel mr-1"></i> Reporte
                        </a>
                    @endif

                    <a href="{{ route('campaigns.show', $item->id) }}"
                       class="btn btn-sm btn-primary"
                       style="border-radius: 9px; font-weight: 700;">
                        <i class="bi bi-eye mr-1"></i> Ver campaña
                    </a>
                </div>
            </div>

            {{-- Métricas de la campaña --}}
            @include('wpbox::campaigns.infoboxes', ['item' => $item, 'responsesByCampaign' => $responsesByCampaign ?? []])

            {{-- Acciones secundarias --}}
            <div class="d-flex flex-wrap align-items-center pt-3 mt-3" style="border-top: 1px solid #f1f5f9; gap: 8px;">
                <button
                    wire:click.prevent="$dispatch('confirm-borrarerrores', { id: {{ $item->id }} })"
                    type="button"
                    class="btn btn-sm {{ (int) $item->con_error > 0 ? 'btn-warning' : 'btn-outline-secondary' }}"
                    style="border-radius: 9px; font-weight: 700;"
                    title="Limpia errores y restablece mensajes fallidos para ser mandados nuevamente"
                    wire:loading.attr="disabled"
                >
                    <i class="bi bi-arrow-counterclockwise mr-1"></i> Borrar errores
                    @if((int) $item->con_error > 0)
                      <span class="ml-1 px-2 py-0.5 rounded-pill"
      style="background-color: #ffffff; color: #0f172a; font-weight: 800; font-size: 0.75rem;">
    {{ (int) $item->con_error }}
</span>
                    @endif
                </button>

                @if((int) $item->is_simple === 0)
                    <button
                        wire:click.prevent="$dispatch('confirm-delete', { id: {{ $item->id }} })"
                        type="button"
                        class="btn btn-sm btn-outline-danger"
                        style="border-radius: 9px; font-weight: 700;"
                        wire:loading.attr="disabled"
                        wire:target="eliminarCampaña"
                    >
                        <i class="bi bi-trash mr-1"></i> Eliminar campaña
                    </button>

                    @if(! auth()->user()->hasRole('staff'))
                        <button type="button"
                                class="btn btn-sm btn-outline-dark"
                                style="border-radius: 9px; font-weight: 700;"
                                title="Mandar mensajes a contactos nuevos del grupo seleccionado"
                                data-toggle="modal"
                                data-target="#continuarModal2-{{ $item->id }}">
                            <i class="bi bi-person-plus mr-1"></i> Mandar a nuevos contactos
                        </button>

                        <button type="button"
                                class="btn btn-sm btn-outline-primary"
                                style="border-radius: 9px; font-weight: 700;"
                                title="Cambiar status de mensajes a Pendiente para enviar nuevamente a quienes no han contestado"
                                data-toggle="modal"
                                data-target="#continuarModal-{{ $item->id }}">
                            <i class="bi bi-arrow-repeat mr-1"></i> Cambia status a Pendiente
                        </button>
                    @endif
                @endif
            </div>
        </div>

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
    @empty
        <div class="camp-item-card text-center py-5">
            <i class="bi bi-megaphone text-muted" style="font-size: 2.4rem;"></i>
            <h4 class="mt-2 mb-1 font-weight-bold text-dark">{{ __('There are no campaigns, send your first one!') }}</h4>
            <img class="mt-2" style="max-height: 170px;" src="{{ asset('uploads/default/wpbox/inbox.png') }}" alt="Sin campañas">
        </div>
    @endforelse

    {{-- Paginación --}}
    @if($setup['items']->hasPages())
        <div class="mt-4 d-flex justify-content-end">
            {{ $setup['items']->links() }}
        </div>
    @endif

    @section('js')
        <script>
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