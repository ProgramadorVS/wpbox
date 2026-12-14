<div>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .doc-wrap {
            --doc-primary: #00a884;
            --doc-primary-dark: #008f6f;
            --doc-border: #e2e8f0;
        }

        .doc-header-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
        }

        .doc-title {
            font-size: 1.25rem;
            font-weight: 800;
            color: #0f172a;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .doc-title i {
            color: var(--doc-primary);
        }

        .doc-kpi-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 14px;
        }

        .doc-kpi-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 700;
            border: 1px solid var(--doc-border);
            background: #ffffff;
            color: #334155;
        }

        .doc-kpi-chip.active { background: #ecfdf5; border-color: #a7f3d0; color: #065f46; }
        .doc-kpi-chip.inactive { background: #fef2f2; border-color: #fecaca; color: #991b1b; }

        .doc-btn {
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

        .doc-btn-primary {
            background: var(--doc-primary);
            color: #ffffff !important;
            box-shadow: 0 2px 8px rgba(0, 168, 132, 0.25);
        }

        .doc-btn-primary:hover {
            background: var(--doc-primary-dark);
            transform: translateY(-1px);
        }

        .doc-btn-soft {
            background: #ffffff;
            color: #334155 !important;
            border-color: #cbd5e1;
        }

        .doc-btn-soft:hover {
            background: #f1f5f9;
            color: #0f172a !important;
        }

        .doc-filter-card {
            background: #f8fafc;
            border: 1px solid var(--doc-border);
            border-radius: 14px;
            padding: 14px 16px;
            margin-bottom: 16px;
        }

        .doc-search-wrap {
            position: relative;
        }

        .doc-search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 0.95rem;
            pointer-events: none;
        }

        .doc-input,
        .doc-select {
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

        .doc-search-input {
            padding-left: 36px;
        }

        .doc-input:focus,
        .doc-select:focus {
            outline: none;
            border-color: var(--doc-primary);
            box-shadow: 0 0 0 3px rgba(0, 168, 132, 0.15);
        }

        .doc-table-wrap {
            border: 1px solid var(--doc-border);
            border-radius: 14px;
            overflow: hidden;
            background: #ffffff;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        }

        .doc-table {
            width: 100%;
            margin-bottom: 0;
            border-collapse: collapse;
        }

        .doc-table thead th {
            background: #f8fafc;
            color: #475569;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 12px 14px;
            border-bottom: 1px solid var(--doc-border);
            white-space: nowrap;
        }

        .doc-table tbody tr {
            border-bottom: 1px solid #f1f5f9;
            transition: background-color 0.15s ease;
        }

        .doc-table tbody tr:last-child {
            border-bottom: none;
        }

        .doc-table tbody tr:hover {
            background-color: #f8fafc;
        }

        .doc-table tbody td {
            padding: 12px 14px;
            vertical-align: middle;
            font-size: 0.88rem;
            color: #1e293b;
        }

        .doc-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, #00a884 0%, #10b981 100%);
            color: #ffffff;
            font-weight: 800;
            font-size: 0.78rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .doc-avatar.inactive {
            background: #cbd5e1;
            color: #475569;
        }

        .doc-siglas-chip {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 8px;
            font-size: 0.74rem;
            font-weight: 800;
            letter-spacing: 0.04em;
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }

        .doc-dur-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 8px;
            font-size: 0.74rem;
            font-weight: 700;
            background: #f8fafc;
            color: #334155;
            border: 1px solid #cbd5e1;
            white-space: nowrap;
        }

        .doc-chk-chip {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 0.68rem;
            font-weight: 700;
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }

        .doc-sched-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.72rem;
            font-weight: 700;
            border: 1px solid transparent;
            cursor: pointer;
            transition: all 0.15s ease;
            white-space: nowrap;
        }

        .doc-sched-chip.ok { background: #ecfdf5; border-color: #a7f3d0; color: #065f46; }
        .doc-sched-chip.empty { background: #fffbeb; border-color: #fde68a; color: #92400e; }
        .doc-sched-chip.chk { background: #eff6ff; border-color: #bfdbfe; color: #1d4ed8; }
        .doc-sched-chip:hover { filter: brightness(0.95); }

        .doc-status-btn {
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

        .doc-status-btn.on { background: #ecfdf5; border-color: #a7f3d0; color: #065f46; }
        .doc-status-btn.off { background: #fef2f2; border-color: #fecaca; color: #991b1b; }
        .doc-status-btn:hover { filter: brightness(0.95); }

        .doc-icon-btn {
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

        .doc-icon-btn:hover { transform: translateY(-1px); }
        .doc-icon-btn.sched:hover { background: #ecfdf5; border-color: #a7f3d0; color: #059669; }
        .doc-icon-btn.chk:hover { background: #eff6ff; border-color: #bfdbfe; color: #1d4ed8; }
        .doc-icon-btn.edit:hover { background: #fefce8; border-color: #fde047; color: #b45309; }
        .doc-icon-btn.del:hover { background: #fef2f2; border-color: #fecaca; color: #dc2626; }

        .doc-mobile-list {
            border: 1px solid var(--doc-border);
            border-radius: 14px;
            overflow: hidden;
            background: #ffffff;
        }

        .doc-mobile-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 13px 14px;
            border-bottom: 1px solid #e2e8f0;
        }

        .doc-mobile-item:last-child { border-bottom: none; }

        .doc-mobile-title {
            font-size: 0.9rem;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.25;
        }

        /* Modales */
        .doc-modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 1060;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(3px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            overflow-y: auto;
        }

        .doc-modal-sheet {
            background: #ffffff;
            width: 100%;
            max-width: 560px;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.3);
            animation: docModalIn 0.18s ease-out;
            margin: auto;
        }

        .doc-modal-sheet.wide {
            max-width: 860px;
        }

        @keyframes docModalIn {
            from { opacity: 0; transform: translateY(-12px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .doc-modal-header {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 3px solid var(--doc-primary);
        }

        .doc-modal-header h4 {
            margin: 0;
            color: #ffffff;
            font-size: 1.02rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .doc-modal-close {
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

        .doc-modal-close:hover {
            background: rgba(255, 255, 255, 0.24);
        }

        .doc-modal-body {
            padding: 18px 20px;
            background: #f8fafc;
            max-height: 76vh;
            overflow-y: auto;
        }

        .doc-modal-panel {
            background: #ffffff;
            border: 1px solid var(--doc-border);
            border-radius: 12px;
            padding: 16px;
        }

        .doc-checador-panel {
            background: #f0fdfa;
            border: 1px solid #99f6e4;
            border-radius: 12px;
            padding: 14px 16px;
            margin-top: 12px;
        }

        .doc-label {
            display: block;
            font-size: 0.74rem;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 6px;
        }

        .doc-modal-footer {
            background: #ffffff;
            border-top: 1px solid var(--doc-border);
            padding: 14px 20px;
            display: flex;
            justify-content: flex-end;
            gap: 8px;
        }

        /* Filas de horario */
        .sched-day-row {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 11px;
            padding: 10px 12px;
            margin-bottom: 8px;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .sched-day-row.off {
            background: #f8fafc;
            opacity: 0.78;
        }

        .sched-day-row.vac-only {
            background: #faf5ff;
            border-color: #ddd6fe;
        }

        .sched-time-input {
            height: 34px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            padding: 4px 8px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #0f172a;
            background: #ffffff;
            width: 126px;
        }

        .sched-time-input:focus {
            outline: none;
            border-color: var(--doc-primary);
            box-shadow: 0 0 0 2px rgba(0, 168, 132, 0.15);
        }

        .sched-vac-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            font-size: 0.76rem;
            font-weight: 700;
            color: #64748b;
            cursor: pointer;
            margin: 0;
            user-select: none;
            white-space: nowrap;
            transition: all 0.15s ease;
        }

        .sched-vac-pill.on {
            background: #f5f3ff;
            border-color: #c4b5fd;
            color: #6d28d9;
        }

        .sched-vac-pill input {
            accent-color: #7c3aed;
            width: 14px;
            height: 14px;
            cursor: pointer;
            margin: 0;
        }

        @media (max-width: 767.98px) {
            .doc-header-bar .doc-btn {
                width: 100%;
            }
            .sched-time-input {
                width: 118px;
            }
        }
    </style>

    <div class="doc-wrap">
        <div class="card shadow border-0" style="border-radius: 16px;">
            <div class="card-body p-3 p-md-4">
                <!-- Cabecera y botón principal -->
                <div class="doc-header-bar">
                    <div>
                        <h3 class="doc-title">
                            <i class="bi bi-person-badge-fill"></i>
                            Catálogo de {{ $companyLabels['plural'] ?? 'Doctores' }}
                        </h3>
                        <small class="text-muted">
                            @if($canManage)
                                Administra los {{ strtolower($companyLabels['plural'] ?? 'doctores') }} activos, duración de citas y horarios de atención.
                            @else
                                Modo consulta.
                            @endif
                        </small>
                    </div>

                    @if($canManage)
                        <button type="button" wire:click="openCreateModal" class="doc-btn doc-btn-primary">
                            <i class="bi bi-plus-lg"></i> Nuevo {{ $companyLabels['singular'] ?? 'Doctor' }}
                        </button>
                    @endif
                </div>

                <!-- Contadores rápidos -->
                <div class="doc-kpi-row">
                    <span class="doc-kpi-chip">
                        <i class="bi bi-people"></i> Total: {{ $totalCount }}
                    </span>
                    <span class="doc-kpi-chip active">
                        <i class="bi bi-check-circle-fill"></i> Activos: {{ $activosCount }}
                    </span>
                    @if($inactivosCount > 0)
                        <span class="doc-kpi-chip inactive">
                            <i class="bi bi-slash-circle-fill"></i> Inactivos: {{ $inactivosCount }}
                        </span>
                    @endif
                </div>

                <!-- Barra de filtros -->
                <div class="doc-filter-card">
                    <div class="row align-items-end">
                        <div class="col-12 col-md-6 mb-2 mb-md-0">
                            <label class="doc-label">Buscar {{ $companyLabels['singular'] ?? 'Doctor' }}</label>
                            <div class="doc-search-wrap">
                                <i class="bi bi-search doc-search-icon"></i>
                                <input type="text"
                                       wire:model.live.debounce.300ms="search"
                                       class="doc-input doc-search-input"
                                       placeholder="Nombre o siglas...">
                            </div>
                        </div>

                        <div class="col-8 col-md-4 mb-2 mb-md-0">
                            <label class="doc-label">Estatus</label>
                            <select wire:model.live="filtro_activo" class="doc-select">
                                <option value="">Todos los estatus</option>
                                <option value="1">Solo Activos</option>
                                <option value="0">Solo Inactivos</option>
                            </select>
                        </div>

                        <div class="col-4 col-md-2">
                            <button type="button" wire:click="clearFilters" class="doc-btn doc-btn-soft w-100" style="height: 42px;" title="Limpiar filtros">
                                <i class="bi bi-arrow-counterclockwise"></i>
                                <span class="d-none d-sm-inline">Limpiar</span>
                            </button>
                        </div>
                    </div>
                </div>

                @if($doctores->isEmpty())
                    <div class="text-center py-5 bg-white" style="border: 1px solid #e2e8f0; border-radius: 14px;">
                        <i class="bi bi-person-x text-muted" style="font-size: 2.5rem;"></i>
                        <h4 class="mt-2 mb-1">No hay registros disponibles</h4>
                        @if($search !== '' || $filtro_activo !== '')
                            <button type="button" wire:click="clearFilters" class="doc-btn doc-btn-soft mt-2">
                                <i class="bi bi-arrow-counterclockwise"></i> Restablecer filtros
                            </button>
                        @endif
                    </div>
                @else
                    <!-- VISTA PC -->
                    <div class="d-none d-md-block doc-table-wrap">
                        <div class="table-responsive">
                            <table class="doc-table">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 48px;">#</th>
                                        <th>{{ $companyLabels['singular'] ?? 'Doctor' }}</th>
                                        <th>Siglas</th>
                                        <th class="text-center">Duración</th>
                                        <th class="text-center">Horarios</th>
                                        <th class="text-center">Estatus</th>
                                        @if($canManage)
                                            <th class="text-right" style="width: 175px;">Acciones</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($doctores as $key => $doc)
                                        @php
                                            $parts = preg_split('/\s+/', trim((string) $doc->name));
                                            $initials = !empty($doc->siglas)
                                                ? strtoupper(substr($doc->siglas, 0, 3))
                                                : strtoupper(substr($parts[0] ?? 'D', 0, 1) . substr($parts[1] ?? '', 0, 1));
                                            $durMin = $doc->getDuracionMinutos();
                                            $turnosCount = (int) ($doc->horarios_activos_count ?? 0);
                                            $checaActivo = $checadorEnabled && $doc->user && $doc->user->requiere_asistencia;
                                            $tieneHorarioChecadorPropio = $isOwner && $checaActivo && ! $doc->usa_horario_doctor;
                                        @endphp
                                        <tr>
                                            <td class="text-center text-muted font-weight-bold">{{ $doctores->firstItem() + $key }}</td>
                                            <td>
                                                <div class="d-flex align-items-center" style="gap: 10px;">
                                                    <span class="doc-avatar {{ $doc->activo ? '' : 'inactive' }}">{{ $initials }}</span>
                                                    <div>
                                                        <div class="font-weight-bold text-dark">{{ $doc->name }}</div>
                                                        <div class="d-flex flex-wrap align-items-center mt-1" style="gap: 6px;">
                                                            @if($isMedico)
                                                                <span class="small text-muted" style="font-size: 0.72rem;">
                                                                    @if($doc->maneja_vacunas)
                                                                        <i class="bi bi-shield-plus text-primary"></i> Con Vacunas
                                                                    @else
                                                                        <i class="bi bi-calendar2-event text-muted"></i> Solo Consultas
                                                                    @endif
                                                                </span>
                                                            @endif
                                                            @if($checaActivo)
                                                                <span class="doc-chk-chip" title="Habilitado en Reloj Checador">
                                                                    <i class="bi bi-fingerprint"></i> Checador
                                                                </span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @if(!empty($doc->siglas))
                                                    <span class="doc-siglas-chip">{{ $doc->siglas }}</span>
                                                @else
                                                    <span class="text-muted small">Sin siglas</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <span class="doc-dur-chip">
                                                    <i class="bi bi-clock text-primary"></i>
                                                    {{ $durMin === 60 ? '1 hora' : $durMin . ' min' }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex flex-column align-items-center" style="gap: 4px;">
                                                    @if($canManage)
                                                        <button type="button"
                                                                wire:click="openScheduleModal({{ $doc->id }})"
                                                                class="doc-sched-chip {{ $turnosCount > 0 ? 'ok' : 'empty' }}"
                                                                title="Configurar días, turnos de citas y vacunas">
                                                            <i class="bi bi-calendar-week"></i>
                                                            {{ $turnosCount > 0 ? $turnosCount . ' turnos' : 'Configurar' }}
                                                        </button>
                                                    @else
                                                        <span class="doc-sched-chip {{ $turnosCount > 0 ? 'ok' : 'empty' }}" style="cursor: default;">
                                                            <i class="bi bi-calendar-week"></i>
                                                            {{ $turnosCount > 0 ? $turnosCount . ' turnos' : 'Sin definir' }}
                                                        </span>
                                                    @endif

                                                    @if($tieneHorarioChecadorPropio)
                                                        <button type="button"
                                                                wire:click="openChecadorScheduleModal({{ $doc->id }})"
                                                                class="doc-sched-chip chk"
                                                                title="Configurar horario laboral independiente para el Reloj Checador">
                                                            <i class="bi bi-fingerprint"></i> Horario Checador
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                @if($canManage)
                                                    <button wire:click="toggleActivo({{ $doc->id }})"
                                                            type="button"
                                                            class="doc-status-btn {{ $doc->activo ? 'on' : 'off' }}"
                                                            title="Clic para cambiar estatus">
                                                        <i class="bi {{ $doc->activo ? 'bi-check-circle-fill' : 'bi-x-circle-fill' }}"></i>
                                                        {{ $doc->activo ? 'Activo' : 'Inactivo' }}
                                                    </button>
                                                @else
                                                    <span class="doc-status-btn {{ $doc->activo ? 'on' : 'off' }}" style="cursor: default;">
                                                        <i class="bi {{ $doc->activo ? 'bi-check-circle-fill' : 'bi-x-circle-fill' }}"></i>
                                                        {{ $doc->activo ? 'Activo' : 'Inactivo' }}
                                                    </span>
                                                @endif
                                            </td>
                                            @if($canManage)
                                                <td class="text-right" style="white-space: nowrap;">
                                                    <button wire:click="openScheduleModal({{ $doc->id }})"
                                                            type="button"
                                                            class="doc-icon-btn sched mr-1"
                                                            title="Horarios de atención (Citas)">
                                                        <i class="bi bi-clock-history"></i>
                                                    </button>
                                                    @if($tieneHorarioChecadorPropio)
                                                        <button wire:click="openChecadorScheduleModal({{ $doc->id }})"
                                                                type="button"
                                                                class="doc-icon-btn chk mr-1"
                                                                title="Horario laboral de Reloj Checador">
                                                            <i class="bi bi-fingerprint"></i>
                                                        </button>
                                                    @endif
                                                    <button wire:click="edit({{ $doc->id }})"
                                                            type="button"
                                                            class="doc-icon-btn edit mr-1"
                                                            title="Editar">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                    <button wire:click="delete({{ $doc->id }})"
                                                            wire:confirm="¿Seguro que deseas eliminar este registro?"
                                                            type="button"
                                                            class="doc-icon-btn del"
                                                            title="Eliminar">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- VISTA MÓVIL -->
                    <div class="d-block d-md-none doc-mobile-list">
                        @foreach($doctores as $key => $doc)
                            @php
                                $durMin = $doc->getDuracionMinutos();
                                $checaActivo = $checadorEnabled && $doc->user && $doc->user->requiere_asistencia;
                                $tieneHorarioChecadorPropio = $isOwner && $checaActivo && ! $doc->usa_horario_doctor;
                            @endphp
                            <div class="doc-mobile-item">
                                <div style="min-width: 0; flex: 1;">
                                    <div class="doc-mobile-title">{{ $doctores->firstItem() + $key }}.- {{ $doc->name }}</div>
                                    <div class="d-flex flex-wrap align-items-center mt-2" style="gap: 6px;">
                                        @if(!empty($doc->siglas))
                                            <span class="doc-siglas-chip">{{ $doc->siglas }}</span>
                                        @endif
                                        <span class="doc-dur-chip">
                                            <i class="bi bi-clock text-primary"></i>
                                            {{ $durMin === 60 ? '1 hora' : $durMin . ' min' }}
                                        </span>
                                        @if($checaActivo)
                                            <span class="doc-chk-chip"><i class="bi bi-fingerprint"></i> Checador</span>
                                        @endif
                                        @if($canManage)
                                            <button wire:click="toggleActivo({{ $doc->id }})"
                                                    type="button"
                                                    class="doc-status-btn {{ $doc->activo ? 'on' : 'off' }}">
                                                {{ $doc->activo ? 'Activo' : 'Inactivo' }}
                                            </button>
                                        @else
                                            <span class="doc-status-btn {{ $doc->activo ? 'on' : 'off' }}">
                                                {{ $doc->activo ? 'Activo' : 'Inactivo' }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                @if($canManage)
                                    <div class="d-flex align-items-center" style="gap: 6px;">
                                        <button wire:click="openScheduleModal({{ $doc->id }})" type="button" class="doc-icon-btn sched" title="Horarios Citas">
                                            <i class="bi bi-clock-history"></i>
                                        </button>
                                        @if($tieneHorarioChecadorPropio)
                                            <button wire:click="openChecadorScheduleModal({{ $doc->id }})" type="button" class="doc-icon-btn chk" title="Horario Checador">
                                                <i class="bi bi-fingerprint"></i>
                                            </button>
                                        @endif
                                        <button wire:click="edit({{ $doc->id }})" type="button" class="doc-icon-btn edit" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button wire:click="delete({{ $doc->id }})"
                                                wire:confirm="¿Seguro que deseas eliminar este registro?"
                                                type="button"
                                                class="doc-icon-btn del"
                                                title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <div class="d-flex justify-content-center justify-content-md-end mt-4">
                        {{ $doctores->links() }}
                    </div>
                @endif
            </div>
        </div>

        <!-- MODAL 1: CREAR / EDITAR DOCTOR -->
        @if($showModal && $canManage)
            <div class="doc-modal-overlay" wire:keydown.escape.window="closeModal" wire:click.self="closeModal">
                <div class="doc-modal-sheet">
                    <div class="doc-modal-header">
                        <h4>
                            <i class="bi {{ $editMode ? 'bi-pencil-square' : 'bi-person-plus-fill' }}"></i>
                            {{ $editMode ? 'Editar ' . ($companyLabels['singular'] ?? 'Doctor') : 'Nuevo ' . ($companyLabels['singular'] ?? 'Doctor') }}
                        </h4>
                        <button type="button" wire:click="closeModal" class="doc-modal-close" title="Cerrar">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>

                    <form wire:submit.prevent="save">
                        <div class="doc-modal-body">
                            <div class="doc-modal-panel">
                                <div class="form-group mb-3">
                                    <label class="doc-label">Nombre Completo <span class="text-danger">*</span></label>
                                    <input type="text"
                                           wire:model="name"
                                           class="doc-input text-uppercase"
                                           placeholder="Ej. DR. SERGIO CARVAJAL ABDALÁ"
                                           autofocus>
                                    @error('name') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                                </div>

                                <div class="row">
                                    <div class="col-12 col-sm-6 form-group mb-3">
                                        <label class="doc-label">Siglas (máx. 10)</label>
                                        <input type="text"
                                               wire:model="siglas"
                                               maxlength="10"
                                               class="doc-input text-uppercase"
                                               placeholder="Ej. SCA">
                                        <small class="text-muted">Para diferenciar en calendario y gráficas.</small>
                                        @error('siglas') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-12 col-sm-6 form-group mb-3">
                                        <label class="doc-label">Duración de Cita <span class="text-danger">*</span></label>
                                        <select wire:model="duracion_cita" class="doc-select">
                                            @foreach($duracionesPermitidas as $min)
                                                <option value="{{ $min }}">
                                                    {{ $min === 60 ? '1 hora (60 min)' : $min . ' minutos' }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted">Ajusta la cuadrícula del calendario.</small>
                                        @error('duracion_cita') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                                    </div>

                                    @if($isMedico)
                                        <div class="col-12 col-sm-6 form-group mb-3 mb-sm-0">
                                            <label class="doc-label">Aplicación de Vacunas</label>
                                            <select wire:model="maneja_vacunas" class="doc-select">
                                                <option value="1">Sí (Habilitar vacunas)</option>
                                                <option value="0">No (Solo consultas)</option>
                                            </select>
                                        </div>
                                    @endif

                                    <div class="col-12 {{ $isMedico ? 'col-sm-6' : '' }} form-group mb-0">
                                        <label class="doc-label">Estatus</label>
                                        <select wire:model="activo" class="doc-select">
                                            <option value="1">Activo (Visible en agenda)</option>
                                            <option value="0">Inactivo (Oculto en agenda)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            {{-- Sección Reloj Checador: estrictamente visible solo para Owner --}}
                            @if($isOwner && $checadorEnabled)
                                <div class="doc-checador-panel">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="font-weight-bold text-dark" style="font-size: 0.84rem;">
                                            <i class="bi bi-fingerprint text-success mr-1"></i> Reloj Checador y Asistencias
                                        </span>
                                        <span class="badge badge-light border text-muted" style="font-size: 0.66rem;">Solo Administrador</span>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="doc-label">Vincular a Usuario del Sistema (opcional)</label>
                                        <select wire:model.live="user_id" class="doc-select">
                                            <option value="">-- Sin usuario web (crear automático si checa) --</option>
                                            @foreach($linkableUsers as $u)
                                                <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted">Si este {{ strtolower($companyLabels['singular'] ?? 'doctor') }} ya tiene cuenta (Dueño o Agente), selecciónala aquí para unificarlo.</small>
                                        @error('user_id') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="custom-control custom-checkbox mb-2">
                                        <input type="checkbox" class="custom-control-input" id="docReqAsist" wire:model.live="requiere_asistencia">
                                        <label class="custom-control-label font-weight-bold text-dark" style="font-size: 0.84rem;" for="docReqAsist">
                                            Requiere checar asistencia en el Kiosco
                                        </label>
                                    </div>

                                    @if($requiere_asistencia)
                                        <div class="row mt-2">
                                            <div class="col-6 form-group mb-2">
                                                <label class="doc-label">PIN Checador (4-6 dígitos)</label>
                                                <input type="password"
                                                       inputmode="numeric"
                                                       maxlength="6"
                                                       wire:model="checador_pin"
                                                       class="doc-input"
                                                       autocomplete="new-password"
                                                       placeholder="{{ $hasExistingPin ? 'Dejar vacío para conservar' : 'Ej. 1234' }}">
                                                @error('checador_pin') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                                            </div>

                                            <div class="col-6 form-group mb-2">
                                                <label class="doc-label">No. Empleado (opcional)</label>
                                                <input type="text"
                                                       maxlength="50"
                                                       wire:model="numero_empleado"
                                                       class="doc-input"
                                                       placeholder="Ej. DOC-01">
                                            </div>
                                        </div>

                                        <div class="custom-control custom-checkbox mt-1">
                                            <input type="checkbox" class="custom-control-input" id="docUsaHor" wire:model.live="usa_horario_doctor">
                                            <label class="custom-control-label small font-weight-bold text-dark" for="docUsaHor">
                                                Usar sus mismos Horarios de Atención (Citas) en el Reloj Checador
                                            </label>
                                        </div>

                                        @if(! $usa_horario_doctor)
                                            <div class="alert alert-info py-2 px-3 small mt-2 mb-1" style="border-radius: 9px;">
                                                <i class="bi bi-info-circle mr-1"></i>
                                                Al guardar, aparecerá el botón <strong>Horario Checador</strong> (<i class="bi bi-fingerprint"></i>) en la tabla para capturar sus horas de entrada y salida independientes de las citas.
                                            </div>
                                        @endif

                                        <div class="custom-control custom-checkbox mt-1">
                                            <input type="checkbox" class="custom-control-input" id="docReqAprob" wire:model="requiere_aprobacion_permisos">
                                            <label class="custom-control-label small text-muted font-weight-bold" for="docReqAprob">
                                                Sus permisos / vacaciones requieren aprobación del administrador
                                            </label>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <div class="doc-modal-footer">
                            <button type="button" wire:click="closeModal" class="doc-btn doc-btn-soft">
                                Cancelar
                            </button>
                            <button type="submit" class="doc-btn doc-btn-primary" wire:loading.attr="disabled">
                                <i class="bi bi-check-lg"></i>
                                {{ $editMode ? 'Guardar Cambios' : 'Registrar' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        <!-- MODAL 2: HORARIOS (CITAS O RELOJ CHECADOR) -->
        @if($showScheduleModal && $canManage)
            <div class="doc-modal-overlay" wire:keydown.escape.window="closeScheduleModal" wire:click.self="closeScheduleModal">
                <div class="doc-modal-sheet wide">
                    <div class="doc-modal-header">
                        <h4>
                            @if($scheduleMode === 'checador')
                                <i class="bi bi-fingerprint"></i>
                                Horario Reloj Checador · {{ $scheduleDoctorName }}
                            @else
                                <i class="bi bi-clock-history"></i>
                                Horarios de Atención (Citas) · {{ $scheduleDoctorName }}
                            @endif
                        </h4>
                        <button type="button" wire:click="closeScheduleModal" class="doc-modal-close" title="Cerrar">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>

                    <form wire:submit.prevent="saveSchedule">
                        <div class="doc-modal-body">
                            @if(!$scheduleHasSavedData)
                                <div class="alert alert-info py-2 px-3 small mb-3" style="border-radius: 10px;">
                                    <i class="bi bi-info-circle mr-1"></i>
                                    Aún no hay horarios guardados. Te precargamos una plantilla sugerida: ajústala y presiona <strong>Guardar Horarios</strong>.
                                </div>
                            @endif

                            @if($scheduleError !== '')
                                <div class="alert alert-danger py-2 px-3 small mb-3" style="border-radius: 10px;">
                                    <i class="bi bi-exclamation-triangle-fill mr-1"></i> {{ $scheduleError }}
                                </div>
                            @endif

                            <div class="d-flex flex-wrap align-items-center justify-content-between mb-3" style="gap: 8px;">
                                <small class="text-muted">
                                    @if($scheduleMode === 'checador')
                                        Define los turnos laborales exclusivos para el <strong>Reloj Checador</strong> (no modifica las horas de consulta).
                                    @else
                                        Activa cada día laboral y define 1 o 2 turnos.
                                        @if($scheduleManejaVacunas)
                                            Puedes habilitar <strong>Vacunas</strong> incluso en días sin consulta.
                                        @endif
                                    @endif
                                </small>
                                <button type="button" wire:click="copyMondayToWeekdays" class="btn btn-sm btn-outline-primary" style="border-radius: 8px; font-weight: 700;">
                                    <i class="bi bi-files mr-1"></i> Copiar Lunes a Lun–Vie
                                </button>
                            </div>

                            @foreach($diasOrden as $diaNum)
                                @php
                                    $dia = $horariosForm[$diaNum] ?? [];
                                    $activoDia = !empty($dia['activo']);
                                    $tieneT2 = !empty($dia['tiene_t2']);
                                    $vacunasDia = $scheduleManejaVacunas && !empty($dia['vacunas']);
                                    $rowClass = $activoDia ? '' : ($vacunasDia ? 'vac-only' : 'off');
                                @endphp
                                <div class="sched-day-row {{ $rowClass }}" wire:key="sched-day-{{ $scheduleMode }}-{{ $diaNum }}">
                                    <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap: 10px;">
                                        <!-- Día + Switch -->
                                        <div class="d-flex align-items-center" style="min-width: 118px; gap: 8px;">
                                            <div class="custom-control custom-checkbox m-0">
                                                <input type="checkbox"
                                                       class="custom-control-input"
                                                       id="sched-act-{{ $diaNum }}"
                                                       wire:model.live="horariosForm.{{ $diaNum }}.activo">
                                                <label class="custom-control-label font-weight-bold text-dark" style="font-size: 0.86rem;" for="sched-act-{{ $diaNum }}">
                                                    {{ $dia['nombre'] ?? '' }}
                                                </label>
                                            </div>
                                        </div>

                                        @if($activoDia)
                                            <!-- Turno 1 y Turno 2 -->
                                            <div class="d-flex flex-wrap align-items-center flex-fill" style="gap: 8px;">
                                                <div class="d-flex align-items-center" style="gap: 4px;">
                                                    <span class="badge badge-light border text-muted">T1</span>
                                                    <input type="time" wire:model="horariosForm.{{ $diaNum }}.t1_inicio" class="sched-time-input">
                                                    <span class="text-muted small">a</span>
                                                    <input type="time" wire:model="horariosForm.{{ $diaNum }}.t1_fin" class="sched-time-input">
                                                </div>

                                                <div class="custom-control custom-checkbox m-0">
                                                    <input type="checkbox"
                                                           class="custom-control-input"
                                                           id="sched-t2-{{ $diaNum }}"
                                                           wire:model.live="horariosForm.{{ $diaNum }}.tiene_t2">
                                                    <label class="custom-control-label small font-weight-bold text-primary" for="sched-t2-{{ $diaNum }}">
                                                        + 2do
                                                    </label>
                                                </div>

                                                @if($tieneT2)
                                                    <div class="d-flex align-items-center" style="gap: 4px;">
                                                        <span class="badge badge-light border text-muted">T2</span>
                                                        <input type="time" wire:model="horariosForm.{{ $diaNum }}.t2_inicio" class="sched-time-input">
                                                        <span class="text-muted small">a</span>
                                                        <input type="time" wire:model="horariosForm.{{ $diaNum }}.t2_fin" class="sched-time-input">
                                                    </div>
                                                @endif
                                            </div>
                                        @else
                                            <div class="flex-fill">
                                                @if($vacunasDia)
                                                    <span class="small font-weight-bold" style="color: #6d28d9;">
                                                        <i class="bi bi-shield-plus mr-1"></i>Solo aplicación de vacunas (Sin consultas)
                                                    </span>
                                                @else
                                                    <span class="small text-muted font-weight-bold">
                                                        {{ $scheduleMode === 'checador' ? 'Día de descanso / Sin turno' : 'Cerrado / Sin atención' }}
                                                    </span>
                                                @endif
                                            </div>
                                        @endif

                                        <!-- Opción independiente de Vacunas (solo modo Citas) -->
                                        @if($scheduleManejaVacunas)
                                            <label class="sched-vac-pill {{ $vacunasDia ? 'on' : '' }}" for="sched-vac-{{ $diaNum }}">
                                                <input type="checkbox"
                                                       id="sched-vac-{{ $diaNum }}"
                                                       wire:model.live="horariosForm.{{ $diaNum }}.vacunas">
                                                <span>Vacunas</span>
                                            </label>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="doc-modal-footer">
                            <button type="button" wire:click="closeScheduleModal" class="doc-btn doc-btn-soft">
                                Cancelar
                            </button>
                            <button type="submit" class="doc-btn doc-btn-primary" wire:loading.attr="disabled">
                                <i class="bi bi-check-lg"></i> Guardar Horarios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>