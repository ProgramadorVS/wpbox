<div>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .srv-wrap {
            --srv-primary: #00a884;
            --srv-primary-dark: #008f6f;
            --srv-border: #e2e8f0;
        }

        .srv-header-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
        }

        .srv-title {
            font-size: 1.25rem;
            font-weight: 800;
            color: #0f172a;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .srv-title i {
            color: var(--srv-primary);
        }

        .srv-kpi-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 14px;
        }

        .srv-kpi-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 700;
            border: 1px solid var(--srv-border);
            background: #ffffff;
            color: #334155;
        }

        .srv-kpi-chip.active { background: #ecfdf5; border-color: #a7f3d0; color: #065f46; }
        .srv-kpi-chip.inactive { background: #fef2f2; border-color: #fecaca; color: #991b1b; }

        .srv-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 16px;
            border-radius: 10px;
            font-size: 0.84rem;
            font-weight: 700;
            border: 1px solid transparent;
            transition: all 0.18s ease;
            cursor: pointer;
            text-decoration: none !important;
        }

        .srv-btn-primary {
            background: var(--srv-primary);
            color: #ffffff !important;
            box-shadow: 0 2px 8px rgba(0, 168, 132, 0.25);
        }

        .srv-btn-primary:hover {
            background: var(--srv-primary-dark);
            transform: translateY(-1px);
        }

        .srv-btn-soft {
            background: #ffffff;
            color: #334155 !important;
            border-color: #cbd5e1;
        }

        .srv-btn-soft:hover {
            background: #f1f5f9;
            color: #0f172a !important;
        }

        .srv-filter-card {
            background: #f8fafc;
            border: 1px solid var(--srv-border);
            border-radius: 14px;
            padding: 14px 16px;
            margin-bottom: 16px;
        }

        .srv-search-wrap {
            position: relative;
        }

        .srv-search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 0.95rem;
            pointer-events: none;
        }

        .srv-input,
        .srv-select {
            width: 100%;
            height: 42px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            font-size: 0.88rem;
            color: #0f172a;
            padding: 8px 12px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .srv-search-input {
            padding-left: 36px;
        }

        .srv-input:focus,
        .srv-select:focus {
            outline: none;
            border-color: var(--srv-primary);
            box-shadow: 0 0 0 3px rgba(0, 168, 132, 0.15);
        }

        .srv-price-group {
            position: relative;
        }

        .srv-price-prefix {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-weight: 800;
            color: #64748b;
            pointer-events: none;
        }

        .srv-price-input {
            padding-left: 28px;
        }

        .srv-table-wrap {
            border: 1px solid var(--srv-border);
            border-radius: 14px;
            overflow: hidden;
            background: #ffffff;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        }

        .srv-table {
            width: 100%;
            margin-bottom: 0;
            border-collapse: collapse;
        }

        .srv-table thead th {
            background: #f8fafc;
            color: #475569;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 12px 14px;
            border-bottom: 1px solid var(--srv-border);
            white-space: nowrap;
        }

        .srv-table tbody tr {
            border-bottom: 1px solid #f1f5f9;
            transition: background-color 0.15s ease;
        }

        .srv-table tbody tr:last-child {
            border-bottom: none;
        }

        .srv-table tbody tr:hover {
            background-color: #f8fafc;
        }

        .srv-table tbody td {
            padding: 12px 14px;
            vertical-align: middle;
            font-size: 0.88rem;
            color: #1e293b;
        }

        .srv-siglas-chip {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 0.7rem;
            font-weight: 800;
            letter-spacing: 0.04em;
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
            margin-right: 6px;
        }

        .srv-price-tag {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 0.84rem;
            font-weight: 800;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #0f172a;
            white-space: nowrap;
        }

        .srv-status-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 11px;
            border-radius: 20px;
            font-size: 0.74rem;
            font-weight: 700;
            border: 1px solid transparent;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .srv-status-btn.on {
            background: #ecfdf5;
            border-color: #a7f3d0;
            color: #065f46;
        }

        .srv-status-btn.off {
            background: #fef2f2;
            border-color: #fecaca;
            color: #991b1b;
        }

        .srv-status-btn:hover {
            filter: brightness(0.95);
        }

        .srv-icon-btn {
            width: 34px;
            height: 34px;
            border-radius: 9px;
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

        .srv-icon-btn:hover { transform: translateY(-1px); }
        .srv-icon-btn.edit:hover { background: #fefce8; border-color: #fde047; color: #b45309; }
        .srv-icon-btn.del:hover { background: #fef2f2; border-color: #fecaca; color: #dc2626; }

        /* Lista móvil */
        .srv-mobile-list {
            border: 1px solid var(--srv-border);
            border-radius: 14px;
            overflow: hidden;
            background: #ffffff;
        }

        .srv-mobile-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 13px 14px;
            border-bottom: 1px solid #e2e8f0;
        }

        .srv-mobile-item:last-child { border-bottom: none; }

        .srv-mobile-title {
            font-size: 0.9rem;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.25;
        }

        /* Modal estilo Contactos / Doctores */
        .srv-modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 1060;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(3px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .srv-modal-sheet {
            background: #ffffff;
            width: 100%;
            max-width: 520px;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.3);
            animation: srvModalIn 0.18s ease-out;
        }

        @keyframes srvModalIn {
            from { opacity: 0; transform: translateY(-12px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .srv-modal-header {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 3px solid var(--srv-primary);
        }

        .srv-modal-header h4 {
            margin: 0;
            color: #ffffff;
            font-size: 1.02rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .srv-modal-close {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.25);
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .srv-modal-close:hover {
            background: rgba(255, 255, 255, 0.24);
        }

        .srv-modal-body {
            padding: 20px;
            background: #f8fafc;
        }

        .srv-modal-panel {
            background: #ffffff;
            border: 1px solid var(--srv-border);
            border-radius: 12px;
            padding: 16px;
        }

        .srv-label {
            display: block;
            font-size: 0.74rem;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 6px;
        }

        .srv-modal-footer {
            background: #ffffff;
            border-top: 1px solid var(--srv-border);
            padding: 14px 20px;
            display: flex;
            justify-content: flex-end;
            gap: 8px;
        }

        @media (max-width: 767.98px) {
            .srv-header-bar .srv-btn {
                width: 100%;
            }
        }
    </style>

    <div class="srv-wrap">
        <div class="card shadow border-0" style="border-radius: 16px;">
            <div class="card-body p-3 p-md-4">
                <!-- Cabecera y botón principal -->
                <div class="srv-header-bar">
                    <div>
                        <h3 class="srv-title">
                            <i class="bi bi-tags-fill"></i>
                            Catálogo de Servicios y Precios
                        </h3>
                        <small class="text-muted">
                            Administra tarifas y disponibilidad por {{ mb_strtolower($companyLabels['singular'] ?? 'doctor', 'UTF-8') }}.
                        </small>
                    </div>

                    <button type="button" wire:click="openCreateModal" class="srv-btn srv-btn-primary">
                        <i class="bi bi-plus-lg"></i> Nuevo {{ $isNegocios ? 'Servicio' : 'Servicio / Vacuna' }}
                    </button>
                </div>

                <!-- Contadores rápidos -->
                <div class="srv-kpi-row">
                    <span class="srv-kpi-chip">
                        <i class="bi bi-list-ul"></i> Total: {{ $totalCount }}
                    </span>
                    <span class="srv-kpi-chip active">
                        <i class="bi bi-check-circle-fill"></i> Disponibles: {{ $disponiblesCount }}
                    </span>
                    @if($agotadosCount > 0)
                        <span class="srv-kpi-chip inactive">
                            <i class="bi bi-slash-circle-fill"></i> Agotados: {{ $agotadosCount }}
                        </span>
                    @endif
                </div>

                <!-- Barra de filtros estilo Contactos -->
                <div class="srv-filter-card">
                    <div class="row align-items-end">
                        <div class="col-12 {{ count($doctors) > 1 ? 'col-md-4' : 'col-md-6' }} mb-2 mb-md-0">
                            <label class="srv-label">Buscar {{ $companyLabels['item'] ?? 'Servicio' }}</label>
                            <div class="srv-search-wrap">
                                <i class="bi bi-search srv-search-icon"></i>
                                <input type="text"
                                       wire:model.live.debounce.300ms="search"
                                       class="srv-input srv-search-input"
                                       placeholder="{{ $isNegocios ? 'Nombre del servicio...' : 'Consulta, vacuna...' }}">
                            </div>
                        </div>

                        @if(count($doctors) > 1)
                            <div class="col-12 col-md-3 mb-2 mb-md-0">
                                <label class="srv-label">{{ $companyLabels['singular'] ?? 'Doctor' }}</label>
                                <select wire:model.live="filtro_doctor_id" class="srv-select">
                                    <option value="">Todos ({{ $companyLabels['plural'] ?? 'Doctores' }})</option>
                                    @foreach($doctors as $doc)
                                        <option value="{{ $doc->id }}">{{ $doc->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="col-8 {{ count($doctors) > 1 ? 'col-md-3' : 'col-md-4' }} mb-2 mb-md-0">
                            <label class="srv-label">Disponibilidad</label>
                            <select wire:model.live="filtro_activo" class="srv-select">
                                <option value="">Todos los estatus</option>
                                <option value="1">Solo Disponibles</option>
                                <option value="0">Solo Agotados</option>
                            </select>
                        </div>

                        <div class="col-4 col-md-2">
                            <button type="button" wire:click="clearFilters" class="srv-btn srv-btn-soft w-100" style="height: 42px;" title="Limpiar filtros">
                                <i class="bi bi-arrow-counterclockwise"></i>
                                <span class="d-none d-sm-inline">Limpiar</span>
                            </button>
                        </div>
                    </div>
                </div>

                @if($servicios->isEmpty())
                    <div class="text-center py-5 bg-white" style="border: 1px solid #e2e8f0; border-radius: 14px;">
                        <i class="bi bi-tag text-muted" style="font-size: 2.5rem;"></i>
                        <h4 class="mt-2 mb-1">No hay servicios registrados</h4>
                        @if($search !== '' || $filtro_activo !== '' || (count($doctors) > 1 && $filtro_doctor_id !== ''))
                            <button type="button" wire:click="clearFilters" class="srv-btn srv-btn-soft mt-2">
                                <i class="bi bi-arrow-counterclockwise"></i> Restablecer filtros
                            </button>
                        @endif
                    </div>
                @else
                    <!-- VISTA PC -->
                    <div class="d-none d-md-block srv-table-wrap">
                        <div class="table-responsive">
                            <table class="srv-table">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 52px;">#</th>
                                        <th>{{ $companyLabels['item'] ?? 'Servicio / Vacuna' }}</th>
                                        <th>Precio</th>
                                        <th class="text-center">Disponibilidad</th>
                                        <th class="text-right" style="width: 120px;">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($servicios as $key => $servicio)
                                        @php
                                            $docSiglas = $servicio->doctor?->siglas ?: ($servicio->doctor?->name ?? '');
                                        @endphp
                                        <tr>
                                            <td class="text-center text-muted font-weight-bold">{{ $servicios->firstItem() + $key }}</td>
                                            <td>
                                                @if($showDoctorBadge && $docSiglas !== '')
                                                    <span class="srv-siglas-chip" title="{{ $servicio->doctor?->name }}">{{ $docSiglas }}</span>
                                                @endif
                                                <strong class="text-dark">{{ $servicio->nombre_servicio }}</strong>
                                            </td>
                                            <td>
                                                <span class="srv-price-tag">${{ number_format($servicio->precio, 2) }}</span>
                                            </td>
                                            <td class="text-center">
                                                <button wire:click="toggleActivo({{ $servicio->id }})"
                                                        type="button"
                                                        class="srv-status-btn {{ $servicio->activo ? 'on' : 'off' }}"
                                                        title="Clic para cambiar disponibilidad">
                                                    <i class="bi {{ $servicio->activo ? 'bi-check-circle-fill' : 'bi-x-circle-fill' }}"></i>
                                                    {{ $servicio->activo ? 'Disponible' : 'Agotado' }}
                                                </button>
                                            </td>
                                            <td class="text-right" style="white-space: nowrap;">
                                                <button wire:click="edit({{ $servicio->id }})"
                                                        type="button"
                                                        class="srv-icon-btn edit mr-1"
                                                        title="Editar">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <button wire:click="delete({{ $servicio->id }})"
                                                        wire:confirm="¿Seguro que deseas eliminar este servicio?"
                                                        type="button"
                                                        class="srv-icon-btn del"
                                                        title="Eliminar">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- VISTA MÓVIL -->
                    <div class="d-block d-md-none srv-mobile-list">
                        @foreach($servicios as $key => $servicio)
                            @php
                                $docSiglas = $servicio->doctor?->siglas ?: ($servicio->doctor?->name ?? '');
                            @endphp
                            <div class="srv-mobile-item">
                                <div style="min-width: 0; flex: 1;">
                                    <div class="srv-mobile-title">
                                        @if($showDoctorBadge && $docSiglas !== '')
                                            <span class="srv-siglas-chip">{{ $docSiglas }}</span>
                                        @endif
                                        {{ $servicio->nombre_servicio }}
                                    </div>
                                    <div class="d-flex flex-wrap align-items-center mt-2" style="gap: 6px;">
                                        <span class="srv-price-tag">${{ number_format($servicio->precio, 2) }}</span>
                                        <button wire:click="toggleActivo({{ $servicio->id }})"
                                                type="button"
                                                class="srv-status-btn {{ $servicio->activo ? 'on' : 'off' }}">
                                            {{ $servicio->activo ? 'Disponible' : 'Agotado' }}
                                        </button>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center" style="gap: 6px;">
                                    <button wire:click="edit({{ $servicio->id }})" type="button" class="srv-icon-btn edit" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button wire:click="delete({{ $servicio->id }})"
                                            wire:confirm="¿Seguro que deseas eliminar este servicio?"
                                            type="button"
                                            class="srv-icon-btn del"
                                            title="Eliminar">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="d-flex justify-content-center justify-content-md-end mt-4">
                        {{ $servicios->links() }}
                    </div>
                @endif
            </div>
        </div>

        <!-- MODAL CREAR / EDITAR SERVICIO -->
        @if($showModal)
            <div class="srv-modal-overlay" wire:keydown.escape.window="closeModal" wire:click.self="closeModal">
                <div class="srv-modal-sheet">
                    <div class="srv-modal-header">
                        <h4>
                            <i class="bi {{ $editMode ? 'bi-pencil-square' : 'bi-tag-fill' }}"></i>
                            {{ $editMode ? 'Editar ' . ($companyLabels['item'] ?? 'Servicio') : 'Nuevo ' . ($companyLabels['item'] ?? 'Servicio') }}
                        </h4>
                        <button type="button" wire:click="closeModal" class="srv-modal-close" title="Cerrar">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>

                    <form wire:submit.prevent="save">
                        <div class="srv-modal-body">
                            <div class="srv-modal-panel">
                                <div class="form-group mb-3">
                                    <label class="srv-label">{{ $companyLabels['singular'] ?? 'Doctor' }} <span class="text-danger">*</span></label>
                                    <select wire:model="doctor_id" class="srv-select">
                                        @if(count($modalDoctors) > 1)
                                            <option value="">-- Seleccione {{ $companyLabels['singular'] ?? 'Doctor' }} --</option>
                                        @endif
                                        @foreach($modalDoctors as $doc)
                                            <option value="{{ $doc->id }}">{{ $doc->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('doctor_id') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label class="srv-label">Nombre del {{ $companyLabels['item'] ?? 'Servicio' }} <span class="text-danger">*</span></label>
                                    <input type="text"
                                           wire:model="nombre_servicio"
                                           class="srv-input"
                                           placeholder="{{ $isNegocios ? 'Ej. Asesoría, Mantenimiento, Revisión' : 'Ej. Consulta Normal, Vacuna Alergoide' }}"
                                           autofocus>
                                    @error('nombre_servicio') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                                </div>

                                <div class="row">
                                    <div class="col-12 col-sm-6 form-group mb-3 mb-sm-0">
                                        <label class="srv-label">Precio (MXN) <span class="text-danger">*</span></label>
                                        <div class="srv-price-group">
                                            <span class="srv-price-prefix">$</span>
                                            <input type="number"
                                                   step="0.01"
                                                   min="0"
                                                   wire:model="precio"
                                                   class="srv-input srv-price-input"
                                                   placeholder="0.00">
                                        </div>
                                        @error('precio') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-12 col-sm-6 form-group mb-0">
                                        <label class="srv-label">Disponibilidad</label>
                                        <select wire:model="activo" class="srv-select">
                                            <option value="1">Disponible</option>
                                            <option value="0">Agotado / No disponible</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="srv-modal-footer">
                            <button type="button" wire:click="closeModal" class="srv-btn srv-btn-soft">
                                Cancelar
                            </button>
                            <button type="submit" class="srv-btn srv-btn-primary" wire:loading.attr="disabled">
                                <i class="bi bi-check-lg"></i>
                                {{ $editMode ? 'Guardar Cambios' : 'Registrar' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>