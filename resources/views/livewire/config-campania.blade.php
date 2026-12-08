<div>
    <style>
        :root {
            --mc-primary: #00a884;
            --mc-primary-dark: #008f6f;
            --mc-border: #e2e8f0;
            --mc-soft: #f8fafc;
        }

        .mc-top-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 14px;
        }

        .mc-tabs {
            display: inline-flex;
            background: #f1f5f9;
            padding: 4px;
            border-radius: 12px;
            gap: 4px;
            border: 1px solid var(--mc-border);
        }

        .mc-tab-btn {
            border: none;
            background: transparent;
            color: #475569;
            font-size: 0.82rem;
            font-weight: 700;
            padding: 8px 14px;
            border-radius: 9px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.15s ease;
            white-space: nowrap;
        }

        .mc-tab-btn:hover {
            color: #0f172a;
        }

        .mc-tab-btn.active {
            background: #ffffff;
            color: var(--mc-primary);
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
        }

        .mc-tab-count {
            background: #e2e8f0;
            color: #334155;
            font-size: 0.7rem;
            font-weight: 800;
            padding: 1px 7px;
            border-radius: 999px;
        }

        .mc-tab-btn.active .mc-tab-count {
            background: #ecfdf5;
            color: #047857;
        }

        .mc-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 15px;
            border-radius: 10px;
            font-size: 0.82rem;
            font-weight: 700;
            border: 1px solid transparent;
            text-decoration: none !important;
            cursor: pointer;
            transition: all 0.16s ease;
        }

        .mc-btn-primary {
            background: var(--mc-primary);
            color: #ffffff !important;
            box-shadow: 0 2px 6px rgba(0, 168, 132, 0.25);
        }

        .mc-btn-primary:hover {
            background: var(--mc-primary-dark);
            transform: translateY(-1px);
        }

        .mc-btn-soft {
            background: #ffffff;
            color: #334155 !important;
            border-color: #cbd5e1;
        }

        .mc-btn-soft:hover {
            background: #f1f5f9;
            color: #0f172a !important;
        }

        /* KPIs */
        .mc-kpi-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 16px;
        }

        .mc-kpi-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.76rem;
            font-weight: 700;
            border: 1px solid var(--mc-border);
            background: #ffffff;
            color: #334155;
        }

        .mc-kpi-chip.active { background: #ecfdf5; border-color: #a7f3d0; color: #065f46; }
        .mc-kpi-chip.total { background: #eff6ff; border-color: #bfdbfe; color: #1e40af; }
        .mc-kpi-chip.idle { background: #f8fafc; border-color: #cbd5e1; color: #475569; }

        /* Badges de Categoría de Plantilla (Utilidad / Marketing / Autenticación) */
        .mc-cat-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 9px;
            border-radius: 20px;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            white-space: nowrap;
        }

        .mc-cat-utility { background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; }
        .mc-cat-marketing { background: #f5f3ff; color: #5b21b6; border: 1px solid #ddd6fe; }
        .mc-cat-auth { background: #fff7ed; color: #9a3412; border: 1px solid #fed7aa; }
        .mc-cat-other { background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }

        /* Secciones de Asignación por Evento */
        .mc-group-card {
            background: #ffffff;
            border: 1px solid var(--mc-border);
            border-radius: 14px;
            padding: 18px;
            margin-bottom: 16px;
        }

        .mc-group-title {
            font-size: 0.82rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--mc-primary);
            padding-bottom: 10px;
            margin-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .mc-event-card {
            background: #f8fafc;
            border: 1px solid var(--mc-border);
            border-radius: 12px;
            padding: 14px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        .mc-event-card.is-active {
            background: #ffffff;
            border-color: #a7f3d0;
            border-left: 3px solid var(--mc-primary);
        }

        .mc-event-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 10px;
        }

        .mc-event-name {
            font-size: 0.9rem;
            font-weight: 800;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .mc-event-desc {
            font-size: 0.75rem;
            color: #64748b;
            margin-top: 2px;
        }

        .mc-event-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px;
            margin-top: 9px;
        }

        .mc-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 0.68rem;
            font-weight: 800;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .mc-status-pill.on { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .mc-status-pill.off { background: #f1f5f9; color: #64748b; border: 1px solid #cbd5e1; }

        .mc-select {
            width: 100%;
            height: 40px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0f172a;
            font-size: 0.85rem;
            font-weight: 600;
            padding: 0 12px;
        }

        .mc-select:focus {
            outline: none;
            border-color: var(--mc-primary);
            box-shadow: 0 0 0 3px rgba(0, 168, 132, 0.15);
        }

        /* Buscador Pestaña 2 */
        .mc-filter-card {
            background: #f8fafc;
            border: 1px solid var(--mc-border);
            border-radius: 14px;
            padding: 12px 14px;
            margin-bottom: 14px;
        }

        .mc-search-wrap {
            position: relative;
        }

        .mc-search-input {
            width: 100%;
            height: 40px;
            padding: 8px 14px 8px 36px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            font-size: 0.86rem;
            color: #0f172a;
        }

        .mc-search-input:focus {
            outline: none;
            border-color: var(--mc-primary);
            box-shadow: 0 0 0 3px rgba(0, 168, 132, 0.15);
        }

        .mc-search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            pointer-events: none;
        }

        /* Tabla PC */
        .mc-table-wrap {
            border: 1px solid var(--mc-border);
            border-radius: 14px;
            overflow: hidden;
            background: #ffffff;
        }

        .mc-table {
            width: 100%;
            margin-bottom: 0;
            border-collapse: collapse;
        }

        .mc-table thead th {
            background: #f8fafc;
            color: #475569;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 12px 14px;
            border-bottom: 1px solid var(--mc-border);
            white-space: nowrap;
        }

        .mc-table tbody tr {
            border-bottom: 1px solid #f1f5f9;
            transition: background-color 0.15s ease;
        }

        .mc-table tbody tr:last-child { border-bottom: none; }
        .mc-table tbody tr:hover { background-color: #f8fafc; }

        .mc-table tbody td {
            padding: 11px 14px;
            vertical-align: middle;
            font-size: 0.85rem;
            color: #1e293b;
        }

        .mc-tpl-code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.76rem;
            font-weight: 700;
            color: #334155;
            background: #f1f5f9;
            padding: 2px 8px;
            border-radius: 6px;
            display: inline-block;
        }

        .mc-preview-clamp {
            max-width: 340px;
            font-size: 0.78rem;
            color: #475569;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            line-height: 1.35;
            margin-top: 4px;
        }

        .mc-event-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 9px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 700;
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
            margin: 2px 2px 2px 0;
            white-space: nowrap;
        }

        .mc-icon-btn {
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

        .mc-icon-btn:hover:not(:disabled) { transform: translateY(-1px); }
        .mc-icon-btn.edit:hover { background: #fefce8; border-color: #fde047; color: #b45309; }
        .mc-icon-btn.del:hover:not(:disabled) { background: #fef2f2; border-color: #fecaca; color: #dc2626; }
        .mc-icon-btn:disabled { opacity: 0.4; cursor: not-allowed; background: #f8fafc; }

        /* Acordeones en Móvil */
        .mc-acc-list {
            border: 1px solid var(--mc-border);
            border-radius: 14px;
            overflow: hidden;
            background: #ffffff;
        }

        .mc-acc-item { border-bottom: 1px solid #e2e8f0; }
        .mc-acc-item:last-child { border-bottom: none; }

        .mc-acc-header {
            width: 100%;
            background: #ffffff;
            border: none;
            padding: 13px 14px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            text-align: left;
            cursor: pointer;
        }

        .mc-acc-item.open .mc-acc-header { background: #ecfdf5; }

        .mc-acc-toggle-icon {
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

        .mc-acc-item.open .mc-acc-toggle-icon { background: var(--mc-primary); }

        .mc-acc-body {
            display: none;
            padding: 12px 14px 14px 14px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
        }

        .mc-acc-item.open .mc-acc-body { display: block; }

        .mc-wa-bubble {
            background: #ffffff;
            border: 1px solid #d1fae5;
            border-left: 4px solid var(--mc-primary);
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 0.83rem;
            color: #1e293b;
            white-space: pre-line;
            line-height: 1.45;
        }

        /* Modal Livewire de Edición */
        .mc-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 1060;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(2px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .mc-modal-card {
            background: #ffffff;
            width: 100%;
            max-width: 520px;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.3);
        }

        .mc-modal-header {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 3px solid var(--mc-primary);
        }

        @media (max-width: 767.98px) {
            .mc-tabs { width: 100%; }
            .mc-tab-btn { flex: 1; justify-content: center; padding: 8px 8px; font-size: 0.76rem; }
            .mc-top-bar .mc-btn-primary { width: 100%; justify-content: center; }
        }
    </style>

    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 12px;">
            <i class="bi bi-check-circle-fill mr-1"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 12px;">
            <i class="bi bi-exclamation-triangle-fill mr-1"></i> {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Barra Superior: Pestañas + Botón Crear Mensaje de Cita -->
    <div class="mc-top-bar">
        <div class="mc-tabs" role="tablist">
            <button type="button"
                    wire:click="setTab('asignacion')"
                    class="mc-tab-btn {{ $activeTab === 'asignacion' ? 'active' : '' }}">
                <i class="bi bi-sliders"></i> Asignación por Evento
            </button>
            <button type="button"
                    wire:click="setTab('mensajes')"
                    class="mc-tab-btn {{ $activeTab === 'mensajes' ? 'active' : '' }}">
                <i class="bi bi-chat-left-text"></i> Mensajes Creados
                <span class="mc-tab-count">{{ $totalMessagesCount }}</span>
            </button>
        </div>

        <a href="{{ route('campaigns.create', ['type' => 'simple']) }}" class="mc-btn mc-btn-primary">
            <i class="bi bi-plus-lg"></i> Crear Mensaje de Cita
        </a>
    </div>

    <!-- Chips KPI -->
    <div class="mc-kpi-bar">
        <span class="mc-kpi-chip active">
            <i class="bi bi-check-circle-fill"></i> Eventos activos: {{ $activeEventsCount }} / {{ $totalEventsCount }}
        </span>
        <span class="mc-kpi-chip total">
            <i class="bi bi-chat-left-dots-fill"></i> Mensajes creados: {{ $totalMessagesCount }}
        </span>
        <span class="mc-kpi-chip idle">
            <i class="bi bi-inbox"></i> Sin asignar: {{ $unassignedMessagesCount }}
        </span>
    </div>

    <!-- ========================================================= -->
    <!-- PESTAÑA 1: ASIGNACIÓN POR EVENTO                          -->
    <!-- ========================================================= -->
    @if ($activeTab === 'asignacion')
        <!-- Bloque 1: Citas Normales -->
        <div class="mc-group-card">
            <div class="mc-group-title">
                <i class="bi bi-calendar2-check-fill"></i> Citas (Consulta Normal)
            </div>
            <div class="row">
                @foreach ($normalEvents as $field => $meta)
                    @php
                        $prop = $meta['property'];
                        $currentVal = $this->{$prop};
                        $isActive = !empty($currentVal);
                        $hasError = in_array($field, $errorFields);
                        $selectedInfo = $isActive ? ($messagesById[(int) $currentVal] ?? null) : null;
                    @endphp
                    <div class="col-12 col-md-6 mb-3">
                        <div class="mc-event-card {{ $isActive ? 'is-active' : '' }}">
                            <div class="mc-event-head">
                                <div>
                                    <div class="mc-event-name">
                                        <i class="bi {{ $meta['icon'] }} text-success"></i>
                                        {{ $meta['label'] }}
                                    </div>
                                    <div class="mc-event-desc">{{ $meta['desc'] }}</div>
                                </div>
                                <span class="mc-status-pill {{ $isActive ? 'on' : 'off' }}">
                                    <span style="width:6px;height:6px;border-radius:50%;background:{{ $isActive ? '#10b981' : '#94a3b8' }};"></span>
                                    {{ $isActive ? 'ACTIVO' : 'INACTIVO' }}
                                </span>
                            </div>
                            <div>
                                <select class="mc-select {{ $hasError ? 'is-invalid border-danger' : '' }}"
                                        wire:model.live="{{ $prop }}"
                                        wire:key="ev-{{ $field }}-{{ $currentVal }}">
                                    <option value="">-- Sin asignar --</option>
                                    @foreach ($campaigns as $msg)
                                        @php
                                            $optMeta = $messagesById[(int) $msg->id] ?? null;
                                            $optCat = $optMeta['template_category_label'] ?? '';
                                        @endphp
                                        <option value="{{ $msg->id }}">{{ $msg->name }}{{ $optCat ? ' ['.$optCat.']' : '' }}</option>
                                    @endforeach
                                </select>

                                @if ($selectedInfo)
                                    <div class="mc-event-meta">
                                        <span class="mc-tpl-code">{{ $selectedInfo['template_name'] }}</span>
                                        <span class="mc-cat-badge {{ $selectedInfo['template_category_class'] }}">
                                            <i class="bi {{ $selectedInfo['template_category_icon'] }}"></i>
                                            {{ $selectedInfo['template_category_label'] }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Bloque 2: Citas de Vacuna -->
        <div class="mc-group-card">
            <div class="mc-group-title" style="color: #7c3aed;">
                <i class="bi bi-shield-plus"></i> Citas de Vacuna
            </div>
            <div class="row">
                @foreach ($vacunaEvents as $field => $meta)
                    @php
                        $prop = $meta['property'];
                        $currentVal = $this->{$prop};
                        $isActive = !empty($currentVal);
                        $hasError = in_array($field, $errorFields);
                        $selectedInfo = $isActive ? ($messagesById[(int) $currentVal] ?? null) : null;
                    @endphp
                    <div class="col-12 col-md-6 mb-3">
                        <div class="mc-event-card {{ $isActive ? 'is-active' : '' }}">
                            <div class="mc-event-head">
                                <div>
                                    <div class="mc-event-name">
                                        <i class="bi {{ $meta['icon'] }}" style="color: #7c3aed;"></i>
                                        {{ $meta['label'] }}
                                    </div>
                                    <div class="mc-event-desc">{{ $meta['desc'] }}</div>
                                </div>
                                <span class="mc-status-pill {{ $isActive ? 'on' : 'off' }}">
                                    <span style="width:6px;height:6px;border-radius:50%;background:{{ $isActive ? '#10b981' : '#94a3b8' }};"></span>
                                    {{ $isActive ? 'ACTIVO' : 'INACTIVO' }}
                                </span>
                            </div>
                            <div>
                                <select class="mc-select {{ $hasError ? 'is-invalid border-danger' : '' }}"
                                        wire:model.live="{{ $prop }}"
                                        wire:key="ev-{{ $field }}-{{ $currentVal }}">
                                    <option value="">-- Sin asignar --</option>
                                    @foreach ($campaigns as $msg)
                                        @php
                                            $optMeta = $messagesById[(int) $msg->id] ?? null;
                                            $optCat = $optMeta['template_category_label'] ?? '';
                                        @endphp
                                        <option value="{{ $msg->id }}">{{ $msg->name }}{{ $optCat ? ' ['.$optCat.']' : '' }}</option>
                                    @endforeach
                                </select>

                                @if ($selectedInfo)
                                    <div class="mc-event-meta">
                                        <span class="mc-tpl-code">{{ $selectedInfo['template_name'] }}</span>
                                        <span class="mc-cat-badge {{ $selectedInfo['template_category_class'] }}">
                                            <i class="bi {{ $selectedInfo['template_category_icon'] }}"></i>
                                            {{ $selectedInfo['template_category_label'] }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="d-flex justify-content-end mt-3">
            <button type="button" class="mc-btn mc-btn-primary px-4" wire:click="saveAll" wire:loading.attr="disabled">
                <i class="bi bi-check2-circle"></i>
                <span wire:loading.remove wire:target="saveAll">Guardar Configuración</span>
                <span wire:loading wire:target="saveAll">Guardando...</span>
            </button>
        </div>
    @endif

    <!-- ========================================================= -->
    <!-- PESTAÑA 2: MENSAJES DE CITA CREADOS                       -->
    <!-- ========================================================= -->
    @if ($activeTab === 'mensajes')
        <div class="mc-filter-card">
            <div class="mc-search-wrap">
                <i class="bi bi-search mc-search-icon"></i>
                <input type="text"
                       wire:model.live.debounce.300ms="search"
                       class="mc-search-input"
                       placeholder="Buscar mensaje de cita por nombre, plantilla, categoría (Utilidad/Marketing) o texto...">
            </div>
        </div>

        @if (count($messagesList) > 0)
            <!-- VISTA PC -->
            <div class="d-none d-md-block mc-table-wrap">
                <div class="table-responsive">
                    <table class="mc-table">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 44px;">#</th>
                                <th>Mensaje de Cita</th>
                                <th>Plantilla / Vista Previa</th>
                                <th class="text-center">Tipo Plantilla</th>
                                <th>Asignado a</th>
                                <th class="text-center">Creado</th>
                                <th class="text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($messagesList as $idx => $row)
                                <tr wire:key="mc-pc-{{ $row['id'] }}">
                                    <td class="text-center text-muted font-weight-bold">{{ $idx + 1 }}</td>
                                    <td>
                                        <div class="font-weight-bold text-dark">{{ $row['name'] }}</div>
                                    </td>
                                    <td>
                                        <div>
                                            <span class="mc-tpl-code">{{ $row['template_name'] }}</span>
                                            @if ($row['template_lang'])
                                                <span class="badge badge-light border text-dark ml-1" style="font-size: 0.68rem;">{{ $row['template_lang'] }}</span>
                                            @endif
                                        </div>
                                        @if ($row['body_preview'])
                                            <div class="mc-preview-clamp" title="{{ $row['body_preview'] }}">
                                                {{ $row['body_preview'] }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="mc-cat-badge {{ $row['template_category_class'] }}">
                                            <i class="bi {{ $row['template_category_icon'] }}"></i>
                                            {{ $row['template_category_label'] }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($row['is_assigned'])
                                            @foreach ($row['assigned_labels'] as $lbl)
                                                <span class="mc-event-badge">
                                                    <i class="bi bi-check-circle-fill"></i> {{ $lbl }}
                                                </span>
                                            @endforeach
                                        @else
                                            <span class="text-muted small">Sin asignar</span>
                                        @endif
                                    </td>
                                    <td class="text-center text-muted small" style="white-space: nowrap;">
                                        {{ $row['created_at'] }}
                                    </td>
                                    <td class="text-right" style="white-space: nowrap;">
                                        <button type="button"
                                                class="mc-icon-btn edit mr-1"
                                                wire:click="openEditModal({{ $row['id'] }})"
                                                title="Editar nombre / Ver plantilla">
                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        @if ($row['is_assigned'])
                                            <button type="button"
                                                    class="mc-icon-btn del"
                                                    disabled
                                                    title="No se puede eliminar porque está asignado a: {{ implode(', ', $row['assigned_labels']) }}">
                                                <i class="bi bi-lock-fill"></i>
                                            </button>
                                        @else
                                            <button type="button"
                                                    class="mc-icon-btn del"
                                                    title="Eliminar mensaje de cita"
                                                    onclick="if (confirm('¿Eliminar el mensaje de cita «{{ addslashes($row['name']) }}»?')) { @this.deleteMessage({{ $row['id'] }}) }">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- VISTA MÓVIL: Acordeones -->
            <div class="d-block d-md-none mc-acc-list">
                @foreach ($messagesList as $idx => $row)
                    <div class="mc-acc-item" wire:key="mc-mob-{{ $row['id'] }}">
                        <button type="button" class="mc-acc-header js-toggle-mc-acc" aria-expanded="false">
                            <span class="mc-acc-toggle-icon">+</span>
                            <div style="min-width: 0; flex: 1;">
                                <div class="font-weight-bold text-dark" style="font-size: 0.9rem;">
                                    {{ $idx + 1 }}.- {{ $row['name'] }}
                                </div>
                                <div class="d-flex flex-wrap align-items-center mt-1" style="gap: 5px;">
                                    <span class="mc-cat-badge {{ $row['template_category_class'] }}">
                                        <i class="bi {{ $row['template_category_icon'] }}"></i>
                                        {{ $row['template_category_label'] }}
                                    </span>
                                    @if ($row['is_assigned'])
                                        @foreach ($row['assigned_labels'] as $lbl)
                                            <span class="mc-event-badge">{{ $lbl }}</span>
                                        @endforeach
                                    @else
                                        <span class="badge badge-light border text-muted" style="font-size: 0.68rem;">Sin asignar</span>
                                    @endif
                                </div>
                            </div>
                        </button>

                        <div class="mc-acc-body">
                            <div class="mb-2 d-flex flex-wrap align-items-center" style="gap: 6px;">
                                <span class="mc-tpl-code">{{ $row['template_name'] }}</span>
                                @if ($row['template_lang'])
                                    <span class="badge badge-light border text-dark">{{ $row['template_lang'] }}</span>
                                @endif
                                <span class="text-muted small ml-auto">{{ $row['created_at'] }}</span>
                            </div>

                            @if ($row['body_preview'])
                                <div class="mc-wa-bubble mb-3">{{ $row['body_preview'] }}</div>
                            @endif

                            <div class="d-flex justify-content-end" style="gap: 8px;">
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        style="border-radius: 9px; font-weight: 700;"
                                        wire:click="openEditModal({{ $row['id'] }})">
                                    <i class="bi bi-pencil mr-1"></i> Editar
                                </button>

                                @if ($row['is_assigned'])
                                    <button type="button"
                                            class="btn btn-sm btn-outline-secondary"
                                            style="border-radius: 9px; font-weight: 700;"
                                            disabled
                                            title="Desasígnalo primero en Asignación por Evento">
                                        <i class="bi bi-lock-fill mr-1"></i> En uso
                                    </button>
                                @else
                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger"
                                            style="border-radius: 9px; font-weight: 700;"
                                            onclick="if (confirm('¿Eliminar el mensaje de cita «{{ addslashes($row['name']) }}»?')) { @this.deleteMessage({{ $row['id'] }}) }">
                                        <i class="bi bi-trash mr-1"></i> Eliminar
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-chat-left-text text-muted" style="font-size: 2.4rem;"></i>
                <h5 class="mt-2 mb-1">No se encontraron mensajes de cita</h5>
                <p class="text-muted small mb-3">Crea un mensaje vinculando una plantilla aprobada para poder asignarlo a los eventos de cita.</p>
                <a href="{{ route('campaigns.create', ['type' => 'simple']) }}" class="mc-btn mc-btn-primary">
                    <i class="bi bi-plus-lg"></i> Crear Mensaje de Cita
                </a>
            </div>
        @endif
    @endif

    <!-- Modal de Edición de Nombre + Vista Previa -->
    @if ($showEditModal)
        <div class="mc-modal-backdrop" wire:keydown.escape.window="closeEditModal">
            <div class="mc-modal-card">
                <div class="mc-modal-header">
                    <h5 class="mb-0 text-white font-weight-bold">
                        <i class="bi bi-pencil-square mr-2"></i>Editar Mensaje de Cita
                    </h5>
                    <button type="button" class="btn btn-sm text-white p-0" wire:click="closeEditModal" style="font-size: 1.2rem; line-height: 1;">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <div class="p-4">
                    <div class="form-group mb-3">
                        <label class="text-xs font-weight-bold text-uppercase text-muted d-block mb-1">
                            Nombre del Mensaje de Cita
                        </label>
                        <input type="text"
                               wire:model="editingName"
                               class="form-control"
                               style="border-radius: 10px; height: 42px; font-weight: 600;"
                               placeholder="Ej. Recordatorio Consulta General">
                        @error('editingName')
                            <small class="text-danger font-weight-bold">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="text-xs font-weight-bold text-uppercase text-muted d-block mb-1">
                            Plantilla de WhatsApp vinculada
                        </label>
                        <div class="d-flex flex-wrap align-items-center" style="gap: 6px;">
                            <span class="mc-tpl-code">{{ $editingTemplateLabel }}</span>
                            @if (! empty($editingTemplateCategory['label']))
                                <span class="mc-cat-badge {{ $editingTemplateCategory['class'] ?? 'mc-cat-other' }}">
                                    <i class="bi {{ $editingTemplateCategory['icon'] ?? 'bi-tag' }}"></i>
                                    {{ $editingTemplateCategory['label'] }}
                                </span>
                            @endif
                        </div>
                    </div>

                    @if ($editingBodyPreview)
                        <div class="mb-3">
                            <label class="text-xs font-weight-bold text-uppercase text-muted d-block mb-1">
                                Vista Previa del Mensaje
                            </label>
                            <div class="mc-wa-bubble">{{ $editingBodyPreview }}</div>
                        </div>
                    @endif

                    <small class="text-muted d-block mb-3">
                        Si necesitas cambiar la plantilla o el mapeo de variables, crea un nuevo Mensaje de Cita, asígnalo al evento y elimina el anterior.
                    </small>

                    <div class="d-flex justify-content-end" style="gap: 8px;">
                        <button type="button" class="mc-btn mc-btn-soft" wire:click="closeEditModal">
                            Cancelar
                        </button>
                        <button type="button" class="mc-btn mc-btn-primary" wire:click="updateMessage">
                            <i class="bi bi-check-lg"></i> Guardar Cambios
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
    if (!window.__mcAccordionBound) {
        window.__mcAccordionBound = true;
        document.addEventListener('click', function (e) {
            const btn = e.target.closest('.js-toggle-mc-acc');
            if (!btn) return;
            const item = btn.closest('.mc-acc-item');
            if (!item) return;
            const isOpen = item.classList.toggle('open');
            btn.setAttribute('aria-expanded', String(isOpen));
            const icon = btn.querySelector('.mc-acc-toggle-icon');
            if (icon) icon.textContent = isOpen ? '−' : '+';
        });
    }
</script>