@hasrole(['owner','staff','client'])
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    .wp-top-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-top: 14px;
        margin-bottom: 20px;
    }
    .wp-quick-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }
    .wp-quick-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 16px;
        border-radius: 11px;
        font-size: 0.84rem;
        font-weight: 700;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #1e293b !important;
        text-decoration: none !important;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        transition: all 0.16s ease;
    }
    .wp-quick-btn:hover {
        transform: translateY(-1px);
        border-color: #00a884;
        color: #00a884 !important;
        box-shadow: 0 6px 14px rgba(15, 23, 42, 0.07);
    }
    .wp-quick-btn.primary {
        background: linear-gradient(135deg, #00a884 0%, #059669 100%);
        border-color: #00a884;
        color: #ffffff !important;
    }
    .wp-quick-btn.primary:hover {
        filter: brightness(0.96);
        color: #ffffff !important;
    }

    /* Cápsula discreta de estado del Bot */
    .wp-bot-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 14px;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 700;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        text-decoration: none !important;
        transition: all 0.16s ease;
    }
    a.wp-bot-pill:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 14px rgba(15, 23, 42, 0.07);
    }
    .wp-bot-pill-icon {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        flex-shrink: 0;
    }

    .wp-kpi-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 18px 20px;
        height: 100%;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }
    .wp-kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.07);
    }
    .wp-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }
    .wp-kpi-label {
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
        margin-bottom: 4px;
    }
    .wp-kpi-value-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }
    .wp-kpi-value {
        font-size: 1.65rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.15;
    }
    .wp-kpi-sub {
        font-size: 0.78rem;
        color: #64748b;
        margin-top: 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 6px;
    }
    .wp-kpi-mini-stats {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 4px 10px;
        margin-top: 12px;
        font-size: 0.74rem;
        color: #64748b;
    }
    .wp-kpi-stat-item {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        white-space: nowrap;
    }
    .wp-kpi-stat-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .wp-trend-pill {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        padding: 2px 8px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 700;
        white-space: nowrap;
    }
    .wp-trend-pill.up { background: #ecfdf5; color: #047857; }
    .wp-trend-pill.down { background: #fef2f2; color: #b91c1c; }
    .wp-trend-pill.flat { background: #f1f5f9; color: #475569; }

    .wp-chart-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        height: 100%;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        display: flex;
        flex-direction: column;
    }
    .wp-chart-title {
        font-size: 1rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 2px;
    }
    .wp-chart-sub {
        font-size: 0.77rem;
        color: #64748b;
    }

    /* Controles interactivos de la gráfica */
    .wp-segmented {
        display: inline-flex;
        background: #f1f5f9;
        border-radius: 10px;
        padding: 3px;
        gap: 2px;
        border: 1px solid #e2e8f0;
    }
    .wp-seg-btn {
        border: none;
        background: transparent;
        color: #475569;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 5px 11px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.15s ease;
        white-space: nowrap;
    }
    .wp-seg-btn:hover {
        color: #0f172a;
    }
    .wp-seg-btn.active {
        background: #ffffff;
        color: #00a884;
        box-shadow: 0 1px 4px rgba(15, 23, 42, 0.1);
    }

    .wp-month-nav {
        display: inline-flex;
        align-items: center;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        overflow: hidden;
        height: 32px;
    }
    .wp-month-nav button {
        border: none;
        background: transparent;
        color: #334155;
        width: 28px;
        height: 100%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    .wp-month-nav button:hover {
        background: #e2e8f0;
        color: #0f172a;
    }
    .wp-month-nav span {
        font-size: 0.75rem;
        font-weight: 700;
        color: #0f172a;
        padding: 0 10px;
        min-width: 122px;
        text-align: center;
        white-space: nowrap;
        cursor: pointer;
        user-select: none;
    }
    .wp-month-nav span:hover {
        color: #00a884;
    }

    .wp-mini-select {
        height: 32px;
        border-radius: 9px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #1e293b;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0 10px;
        cursor: pointer;
    }
    .wp-mini-select:focus {
        outline: none;
        border-color: #00a884;
    }

    .wp-stack-btn {
        height: 32px;
        border-radius: 9px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #475569;
        font-size: 0.74rem;
        font-weight: 700;
        padding: 0 10px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .wp-stack-btn.active {
        background: #ecfdf5;
        border-color: #6ee7b7;
        color: #047857;
    }

    .wp-summary-pill {
        height: 32px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 0 10px;
        border-radius: 9px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        font-size: 0.73rem;
        font-weight: 700;
        color: #334155;
        white-space: nowrap;
    }

    /* Fila compacta de chips por siglas de responsable */
    .wp-doc-chips-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
        margin-bottom: 12px;
    }
    .wp-doc-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        color: #334155;
        cursor: pointer;
        transition: all 0.15s ease;
        white-space: nowrap;
    }
    .wp-doc-chip:hover {
        border-color: #00a884;
        color: #00a884;
        background: #ffffff;
    }
    .wp-doc-chip.active {
        background: #ecfdf5;
        border-color: #00a884;
        color: #047857;
        box-shadow: 0 1px 4px rgba(0, 168, 132, 0.16);
    }
    .wp-doc-chip-count {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 999px;
        padding: 0 6px;
        font-size: 0.68rem;
        font-weight: 800;
        color: #0f172a;
    }
    .wp-doc-chip.active .wp-doc-chip-count {
        background: #00a884;
        border-color: #00a884;
        color: #ffffff;
    }

    /* Mini-tarjetas interactivas de totales debajo de la gráfica de barras */
    .wp-bar-summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 8px;
        margin-top: 14px;
    }
    .wp-bar-stat-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 8px 11px;
        border-radius: 10px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-left-width: 3px;
        cursor: pointer;
        user-select: none;
        transition: all 0.15s ease;
        text-align: left;
    }
    .wp-bar-stat-card:hover {
        background: #ffffff;
        box-shadow: 0 3px 10px rgba(15, 23, 42, 0.06);
        transform: translateY(-1px);
    }
    .wp-bar-stat-card.is-hidden {
        opacity: 0.42;
        background: #f1f5f9;
    }
    .wp-bar-stat-card.is-hidden .wp-bar-stat-label,
    .wp-bar-stat-card.is-hidden .wp-bar-stat-val {
        text-decoration: line-through;
    }
    .wp-bar-stat-label {
        font-size: 0.71rem;
        font-weight: 700;
        color: #475569;
        line-height: 1.15;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .wp-bar-stat-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        flex-shrink: 0;
    }
    .wp-bar-stat-val {
        font-size: 0.96rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.1;
        margin-top: 2px;
    }
    .wp-bar-stat-pct {
        font-size: 0.72rem;
        font-weight: 700;
        color: #64748b;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 2px 7px;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .wp-chart-loader {
        position: absolute;
        inset: 0;
        background: rgba(255, 255, 255, 0.72);
        backdrop-filter: blur(1.5px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 5;
        border-radius: 12px;
    }
    .wp-chart-loader.visible {
        display: flex;
    }

    /* Leyenda moderna de Dona */
    .wp-origen-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-top: 14px;
    }
    .wp-origen-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.8rem;
        padding: 6px 10px;
        border-radius: 9px;
        background: #f8fafc;
        border: 1px solid #f1f5f9;
    }
    .wp-origen-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 8px;
        flex-shrink: 0;
    }

    /* Agenda de hoy */
    .wp-today-table {
        width: 100%;
        border-collapse: collapse;
    }
    .wp-today-table thead th {
        background: #f8fafc;
        color: #64748b;
        font-size: 0.7rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 10px 12px;
        border-bottom: 1px solid #e2e8f0;
    }
    .wp-today-table tbody td {
        padding: 10px 12px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.83rem;
        color: #1e293b;
        vertical-align: middle;
    }
    .wp-today-table tbody tr:last-child td {
        border-bottom: none;
    }
    .wp-today-table tbody tr:hover {
        background: #f8fafc;
    }
    .wp-today-hour {
        font-weight: 800;
        color: #0f172a;
        background: #f1f5f9;
        padding: 3px 9px;
        border-radius: 8px;
        font-size: 0.76rem;
        white-space: nowrap;
        display: inline-block;
    }

    @media (max-width: 767.98px) {
        .wp-kpi-card {
            padding: 14px 16px;
        }
        .wp-kpi-value {
            font-size: 1.4rem;
        }
        .wp-chart-card {
            padding: 14px;
        }
        .wp-segmented {
            width: 100%;
            justify-content: space-between;
        }
        .wp-seg-btn {
            flex: 1;
            text-align: center;
            padding: 5px 6px;
            font-size: 0.71rem;
        }
        .wp-bar-summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
</style>

@php
    $botMode = $wpbox['bot_mode'] ?? [
        'label' => 'Respuestas Automáticas',
        'desc' => '',
        'color' => '#059669',
        'bg' => '#ecfdf5',
        'icon' => 'bi-robot',
    ];
    $isOwner = auth()->user()->hasRole('owner');
    $canOpenChat = !auth()->user()->hasRole('client') && auth()->user()->hasAgentMenuAccess('chat');
    $unreadChats = (int) ($wpbox['unread_chats'] ?? 0);
    $contactsTrend = (int) ($wpbox['contacts_trend'] ?? 0);
    $consultasTrend = (int) ($wpbox['consultas_trend'] ?? 0);
    $vacunasTrend = (int) ($wpbox['vacunas_trend'] ?? 0);
    $doctors = $wpbox['doctors'] ?? [];
    $defaultDoctorId = $wpbox['default_doctor_id'] ?? null;
    $responsableLabel = $wpbox['responsable_label'] ?? 'Doctor';
    $responsableLabelPlural = $wpbox['responsable_label_plural'] ?? 'Doctores';
    $initialChart = $wpbox['initial_chart'] ?? [];
    $todayAppointments = $wpbox['today_appointments'] ?? [];
    $currentMonth = $wpbox['current_month'] ?? date('Y-m');
    $currentYear = (int) ($wpbox['current_year'] ?? date('Y'));
@endphp

<!-- Barra Superior: Accesos Rápidos + Estado del Bot -->
<div class="wp-top-bar">
    <div class="wp-quick-actions">
        <a href="{{ route('calendario.index') }}" class="wp-quick-btn primary">
            <i class="bi bi-calendar3"></i> Calendario
        </a>
        @if($canOpenChat)
            <a href="{{ route('chat.index') }}" class="wp-quick-btn">
                <i class="bi bi-whatsapp text-success"></i> Ir al Chat
                @if($unreadChats > 0)
                    <span class="badge badge-success badge-pill ml-1">{{ $unreadChats }}</span>
                @endif
            </a>
        @endif
        <a href="{{ route('contacts.create') }}" class="wp-quick-btn">
            <i class="bi bi-person-plus text-primary"></i> Nuevo Contacto
        </a>
    </div>

    @if($isOwner)
        <a href="{{ route('admin.apps.company') }}" class="wp-bot-pill" style="border-color: {{ $botMode['color'] }}33; color: {{ $botMode['color'] }};" title="Cambiar configuración del bot">
            <span class="wp-bot-pill-icon" style="background: {{ $botMode['bg'] }}; color: {{ $botMode['color'] }};">
                <i class="bi {{ $botMode['icon'] }}"></i>
            </span>
            <span class="text-muted" style="font-size: 0.74rem; font-weight: 600;">Bot:</span>
            <span>{{ $botMode['label'] }}</span>
            <i class="bi bi-sliders text-muted ml-1" style="font-size: 0.75rem;"></i>
        </a>
    @else
        <span class="wp-bot-pill" style="border-color: {{ $botMode['color'] }}33; color: {{ $botMode['color'] }};">
            <span class="wp-bot-pill-icon" style="background: {{ $botMode['bg'] }}; color: {{ $botMode['color'] }};">
                <i class="bi {{ $botMode['icon'] }}"></i>
            </span>
            <span class="text-muted" style="font-size: 0.74rem; font-weight: 600;">Bot:</span>
            <span>{{ $botMode['label'] }}</span>
        </span>
    @endif
</div>

<!-- Fila 1: 4 Tarjetas KPI -->
<div class="row">
    <!-- 1. Total de Pacientes / Contactos -->
    <div class="col-xl-3 col-md-6 mb-4">
        <a href="{{ route('contacts.index') }}" style="text-decoration: none;">
            <div class="wp-kpi-card" style="border-left: 4px solid #00a884;">
                <div class="d-flex align-items-start justify-content-between" style="gap: 10px;">
                    <div>
                        <div class="wp-kpi-label">{{ $wpbox['contact_label'] ?? 'Pacientes' }}</div>
                        <div class="wp-kpi-value">{{ number_format($wpbox['contacts_total'] ?? 0) }}</div>
                    </div>
                    <div class="wp-kpi-icon" style="background: #ecfdf5; color: #00a884;">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
                <div class="wp-kpi-sub">
                    <span>
                        <span class="badge badge-success mr-1">+{{ number_format($wpbox['contacts_month'] ?? 0) }}</span>
                        este mes
                    </span>
                    <span class="wp-trend-pill {{ $contactsTrend > 0 ? 'up' : ($contactsTrend < 0 ? 'down' : 'flat') }}">
                        {{ $contactsTrend > 0 ? '↑' : ($contactsTrend < 0 ? '↓' : '•') }} {{ abs($contactsTrend) }}% vs mes ant.
                    </span>
                </div>
            </div>
        </a>
    </div>

    <!-- 2. Citas de Hoy -->
    <div class="col-xl-3 col-md-6 mb-4">
        <a href="{{ route('calendario.index') }}" style="text-decoration: none;">
            <div class="wp-kpi-card" style="border-left: 4px solid #3b82f6;">
                <div class="d-flex align-items-start justify-content-between" style="gap: 10px;">
                    <div>
                        <div class="wp-kpi-label">Citas de Hoy</div>
                        <div class="wp-kpi-value">{{ number_format($wpbox['citas_hoy_total'] ?? 0) }}</div>
                    </div>
                    <div class="wp-kpi-icon" style="background: #eff6ff; color: #2563eb;">
                        <i class="bi bi-calendar-check-fill"></i>
                    </div>
                </div>
                <div class="wp-kpi-sub">
                    <span>
                        <span class="badge badge-info mr-1">{{ number_format($wpbox['citas_hoy_confirmadas'] ?? 0) }}</span>
                        confirmadas
                    </span>
                    <span class="text-success font-weight-bold">
                        {{ number_format($wpbox['citas_hoy_asistieron'] ?? 0) }} asistieron
                    </span>
                </div>
            </div>
        </a>
    </div>

    <!-- 3. Consultas del Mes (tipocita = 1) -->
    <div class="col-xl-3 col-md-6 mb-4">
        <a href="{{ route('appointments.index') }}" style="text-decoration: none;">
            <div class="wp-kpi-card" style="border-left: 4px solid #f59e0b;">
                <div class="d-flex align-items-start justify-content-between" style="gap: 10px;">
                    <div>
                        <div class="wp-kpi-label">Consultas del Mes</div>
                        <div class="wp-kpi-value-row">
                            <span class="wp-kpi-value">{{ number_format($wpbox['consultas_mes_total'] ?? 0) }}</span>
                            <span class="wp-trend-pill {{ $consultasTrend > 0 ? 'up' : ($consultasTrend < 0 ? 'down' : 'flat') }}">
                                {{ $consultasTrend > 0 ? '↑' : ($consultasTrend < 0 ? '↓' : '•') }} {{ abs($consultasTrend) }}%
                            </span>
                        </div>
                    </div>
                    <div class="wp-kpi-icon" style="background: #fffbeb; color: #d97706;">
                        <i class="bi bi-clipboard2-pulse-fill"></i>
                    </div>
                </div>
                <div class="wp-kpi-mini-stats">
                    <span class="wp-kpi-stat-item" title="Asistió">
                        <span class="wp-kpi-stat-dot" style="background: #10b981;"></span>
                        <strong class="text-dark">{{ number_format($wpbox['consultas_mes_asistio'] ?? 0) }}</strong> asist.
                    </span>
                    <span class="wp-kpi-stat-item" title="Pendiente">
                        <span class="wp-kpi-stat-dot" style="background: #3b82f6;"></span>
                        <strong class="text-dark">{{ number_format($wpbox['consultas_mes_pendientes'] ?? 0) }}</strong> pend.
                    </span>
                    <span class="wp-kpi-stat-item" title="No asistió">
                        <span class="wp-kpi-stat-dot" style="background: #f59e0b;"></span>
                        <strong class="text-dark">{{ number_format($wpbox['consultas_mes_no_asistio'] ?? 0) }}</strong> falta
                    </span>
                    <span class="wp-kpi-stat-item" title="Canceladas">
                        <span class="wp-kpi-stat-dot" style="background: #ef4444;"></span>
                        <strong class="text-dark">{{ number_format($wpbox['consultas_mes_canceladas'] ?? 0) }}</strong> canc.
                    </span>
                </div>
            </div>
        </a>
    </div>

    <!-- 4. Vacunas del Mes (tipocita > 1) -->
    <div class="col-xl-3 col-md-6 mb-4">
        <a href="{{ route('appointments.index') }}" style="text-decoration: none;">
            <div class="wp-kpi-card" style="border-left: 4px solid #8b5cf6;">
                <div class="d-flex align-items-start justify-content-between" style="gap: 10px;">
                    <div>
                        <div class="wp-kpi-label">Vacunas del Mes</div>
                        <div class="wp-kpi-value-row">
                            <span class="wp-kpi-value">{{ number_format($wpbox['vacunas_mes_total'] ?? 0) }}</span>
                            <span class="wp-trend-pill {{ $vacunasTrend > 0 ? 'up' : ($vacunasTrend < 0 ? 'down' : 'flat') }}">
                                {{ $vacunasTrend > 0 ? '↑' : ($vacunasTrend < 0 ? '↓' : '•') }} {{ abs($vacunasTrend) }}%
                            </span>
                        </div>
                    </div>
                    <div class="wp-kpi-icon" style="background: #f5f3ff; color: #7c3aed;">
                        <i class="bi bi-shield-plus"></i>
                    </div>
                </div>
                <div class="wp-kpi-mini-stats">
                    <span class="wp-kpi-stat-item" title="Asistió">
                        <span class="wp-kpi-stat-dot" style="background: #10b981;"></span>
                        <strong class="text-dark">{{ number_format($wpbox['vacunas_mes_asistio'] ?? 0) }}</strong> asist.
                    </span>
                    <span class="wp-kpi-stat-item" title="Pendiente">
                        <span class="wp-kpi-stat-dot" style="background: #3b82f6;"></span>
                        <strong class="text-dark">{{ number_format($wpbox['vacunas_mes_pendientes'] ?? 0) }}</strong> pend.
                    </span>
                    <span class="wp-kpi-stat-item" title="No asistió">
                        <span class="wp-kpi-stat-dot" style="background: #f59e0b;"></span>
                        <strong class="text-dark">{{ number_format($wpbox['vacunas_mes_no_asistio'] ?? 0) }}</strong> falta
                    </span>
                    <span class="wp-kpi-stat-item" title="Canceladas">
                        <span class="wp-kpi-stat-dot" style="background: #ef4444;"></span>
                        <strong class="text-dark">{{ number_format($wpbox['vacunas_mes_canceladas'] ?? 0) }}</strong> canc.
                    </span>
                </div>
            </div>
        </a>
    </div>
</div>

<!-- Fila 2: Gráficas Interactivas -->
<div class="row">
    <!-- Gráfica de Barras Interactiva -->
    <div class="col-xl-8 mb-4">
        <div class="wp-chart-card">
            <div class="d-flex flex-wrap align-items-start justify-content-between mb-3" style="gap: 10px;">
                <div>
                    <div class="wp-chart-title">
                        <i class="bi bi-bar-chart-line mr-2" style="color: #00a884;"></i>
                        <span id="dashBarTitle">{{ $initialChart['title'] ?? 'Citas por Mes (Últimos 6 meses)' }}</span>
                    </div>
                    <div class="wp-chart-sub" id="dashBarSubtitle">
                        {{ $initialChart['subtitle'] ?? 'Haz clic en cualquier mes para ver su desglose por día' }}
                    </div>
                </div>

                <!-- Control segmentado de periodos -->
                <div class="wp-segmented" id="dashPeriodTabs">
                    <button type="button" class="wp-seg-btn" data-period="7d">7 días</button>
                    <button type="button" class="wp-seg-btn" data-period="month">Por día</button>
                    <button type="button" class="wp-seg-btn active" data-period="6m">6 meses</button>
                    <button type="button" class="wp-seg-btn" data-period="12m">12 meses</button>
                </div>
            </div>

            <!-- Barra de filtros secundarios (Navegador de rango + Doctor + Tipo + Total + Apilado) -->
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-2" style="gap: 8px;">
                <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                    <div class="wp-month-nav" id="dashRangeNav">
                        <button type="button" id="dashPrevRange" title="Periodo anterior"><i class="bi bi-chevron-left"></i></button>
                        <span id="dashRangeLabel" title="Clic para volver al periodo actual">{{ $initialChart['nav_label'] ?? '--' }}</span>
                        <button type="button" id="dashNextRange" title="Periodo siguiente"><i class="bi bi-chevron-right"></i></button>
                    </div>

                    <select id="dashFilterDoctor" class="wp-mini-select">
                        @if(count($doctors) > 1)
                            <option value="">Todos ({{ $responsableLabelPlural }})</option>
                        @endif
                        @foreach($doctors as $doc)
                            <option value="{{ $doc['id'] ?? $doc->id }}" @if(count($doctors) === 1) selected @endif>{{ $doc['name'] ?? $doc->name }}</option>
                        @endforeach
                    </select>

                    <select id="dashFilterTipo" class="wp-mini-select">
                        <option value="">Todos los tipos</option>
                        <option value="1" selected>Consulta Normal</option>
                        <option value="vacunas">Todas las Vacunas</option>
                        <option value="2">Vacuna Alergoide</option>
                        <option value="3">Vacuna Acuosa</option>
                        <option value="4">Vacuna Oral</option>
                    </select>
                </div>

                <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                    <span class="wp-summary-pill" id="dashBarSummaryPill">Total: 0</span>
                    <button type="button" id="dashToggleStacked" class="wp-stack-btn" title="Alternar vista apilada o agrupada">
                        <i class="bi bi-layers"></i> <span id="dashStackLabel">Agrupadas</span>
                    </button>
                </div>
            </div>

            <!-- Fila compacta de chips con siglas por responsable (visible solo si hay más de 1 activo) -->
            <div class="wp-doc-chips-row" id="dashDoctorChips" style="display: none;"></div>

            <div style="position: relative; height: 255px;">
                <div class="wp-chart-loader" id="dashBarLoader">
                    <div class="spinner-border text-success spinner-border-sm mr-2" role="status"></div>
                    <span class="small font-weight-bold text-muted">Actualizando gráfica...</span>
                </div>
                <canvas id="citasPorMesChart"></canvas>
            </div>

            <!-- Totales interactivos de la gráfica de barras (clic para mostrar/ocultar serie) -->
            <div class="wp-bar-summary-grid" id="dashBarSummaryCards"></div>
        </div>
    </div>

    <!-- Gráfica de Dona Sincronizada: Origen de Citas -->
    <div class="col-xl-4 mb-4">
        <div class="wp-chart-card">
            <div class="wp-chart-title">
                <i class="bi bi-pie-chart mr-2" style="color: #2563eb;"></i>Origen de Citas
            </div>
            <div class="wp-chart-sub mb-3">
                Distribución por canal · <strong id="dashOrigenPeriodLabel">{{ $initialChart['origen_period_label'] ?? 'Últimos 6 meses' }}</strong>
            </div>

            <div style="position: relative; height: 215px;">
                <div class="wp-chart-loader" id="dashOrigenLoader">
                    <div class="spinner-border text-primary spinner-border-sm" role="status"></div>
                </div>
                <canvas id="origenCitasChart"></canvas>
                <div id="dashOrigenEmpty" class="flex-column align-items-center justify-content-center text-muted" style="display: none; position: absolute; inset: 0;">
                    <i class="bi bi-calendar-x" style="font-size: 2rem;"></i>
                    <p class="mt-2 mb-0 small">Sin citas en este periodo.</p>
                </div>
            </div>

            <div class="wp-origen-list" id="dashOrigenLegend"></div>
        </div>
    </div>
</div>

<!-- Fila 3: Agenda Operativa de Hoy -->
<div class="row">
    <div class="col-12 mb-4">
        <div class="wp-chart-card">
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-3" style="gap: 10px;">
                <div>
                    <div class="wp-chart-title">
                        <i class="bi bi-clock-history mr-2" style="color: #3b82f6;"></i>Agenda de Hoy
                    </div>
                    <div class="wp-chart-sub">Seguimiento rápido de pacientes citados el día de hoy</div>
                </div>
                <a href="{{ route('appointments.index') }}" class="wp-quick-btn" style="padding: 6px 12px; font-size: 0.78rem;">
                    Ver todas las citas <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            @if(count($todayAppointments) === 0)
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-calendar2-check" style="font-size: 2rem; color: #94a3b8;"></i>
                    <p class="mt-2 mb-0 small">No hay citas registradas para hoy.</p>
                </div>
            @else
                <!-- Tabla PC -->
                <div class="d-none d-md-block table-responsive">
                    <table class="wp-today-table">
                        <thead>
                            <tr>
                                <th>Hora</th>
                                <th>Paciente</th>
                                <th>{{ $responsableLabel }}</th>
                                <th>Tipo</th>
                                <th class="text-center">Estatus</th>
                                <th class="text-right">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($todayAppointments as $ap)
                                @php
                                    $stClass = $ap['status_id'] === 2 ? 'badge-success' : ($ap['status_id'] === 3 ? 'badge-danger' : 'badge-primary');
                                @endphp
                                <tr>
                                    <td><span class="wp-today-hour">{{ $ap['hora'] }}</span></td>
                                    <td>
                                        <div class="font-weight-bold text-dark">{{ $ap['contact_name'] }}</div>
                                        @if(!empty($ap['expediente']))
                                            <small class="text-muted">Exp: {{ $ap['expediente'] }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $ap['doctor_name'] }}</td>
                                    <td><span class="badge badge-light border text-dark">{{ $ap['tipo'] }}</span></td>
                                    <td class="text-center">
                                        <span class="badge {{ $stClass }}">{{ $ap['status'] }}</span>
                                        @if($ap['asiste'] === 1)
                                            <span class="badge badge-success ml-1">Asistió</span>
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        @if($canOpenChat && !empty($ap['contact_id']))
                                            <a href="{{ route('chat.index', ['contact_id' => $ap['contact_id']]) }}" class="btn btn-sm btn-outline-success" style="border-radius: 8px; font-weight: 700; font-size: 0.74rem;">
                                                <i class="bi bi-whatsapp mr-1"></i>Chat
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Lista Móvil -->
                <div class="d-block d-md-none">
                    @foreach($todayAppointments as $ap)
                        @php
                            $stClass = $ap['status_id'] === 2 ? 'badge-success' : ($ap['status_id'] === 3 ? 'badge-danger' : 'badge-primary');
                        @endphp
                        <div class="py-2" style="border-bottom: 1px solid #f1f5f9;">
                            <div class="d-flex align-items-center justify-content-between" style="gap: 8px;">
                                <span class="wp-today-hour">{{ $ap['hora'] }}</span>
                                <div>
                                    <span class="badge {{ $stClass }}">{{ $ap['status'] }}</span>
                                    @if($ap['asiste'] === 1)
                                        <span class="badge badge-success">Asistió</span>
                                    @endif
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mt-2" style="gap: 8px;">
                                <div style="min-width: 0;">
                                    <div class="font-weight-bold text-dark text-truncate" style="font-size: 0.85rem;">{{ $ap['contact_name'] }}</div>
                                    <div class="text-muted" style="font-size: 0.74rem;">{{ $ap['tipo'] }} · {{ $ap['doctor_name'] }}</div>
                                </div>
                                @if($canOpenChat && !empty($ap['contact_id']))
                                    <a href="{{ route('chat.index', ['contact_id' => $ap['contact_id']]) }}" class="btn btn-sm btn-outline-success flex-shrink-0" style="border-radius: 8px; padding: 4px 10px;">
                                        <i class="bi bi-whatsapp"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const initialData = @json($initialChart);
    const chartEndpoint = @json(route('wpbox.dashboard.chart_data'));
    const currentMonth = @json($currentMonth);
    const currentYear = @json($currentYear);

    const state = {
        period: initialData.period || '6m',
        month: initialData.month || currentMonth,
        year: Number(initialData.year || currentYear),
        offset7d: 0,
        offset6m: 0,
        doctorId: @json($defaultDoctorId ? (string) $defaultDoctorId : ''),
        tipoCita: '1',
        stacked: false,
        keys: initialData.keys || [],
        canDrillDown: !!initialData.can_drill_down
    };

    const barTitleEl = document.getElementById('dashBarTitle');
    const barSubtitleEl = document.getElementById('dashBarSubtitle');
    const barSummaryPillEl = document.getElementById('dashBarSummaryPill');
    const barSummaryCardsEl = document.getElementById('dashBarSummaryCards');
    const doctorChipsEl = document.getElementById('dashDoctorChips');
    const rangeLabelEl = document.getElementById('dashRangeLabel');
    const barLoaderEl = document.getElementById('dashBarLoader');
    const origenLoaderEl = document.getElementById('dashOrigenLoader');
    const origenPeriodLabelEl = document.getElementById('dashOrigenPeriodLabel');
    const origenEmptyEl = document.getElementById('dashOrigenEmpty');
    const origenLegendEl = document.getElementById('dashOrigenLegend');
    const stackBtnEl = document.getElementById('dashToggleStacked');
    const stackLabelEl = document.getElementById('dashStackLabel');
    const doctorSelectEl = document.getElementById('dashFilterDoctor');
    const tipoSelectEl = document.getElementById('dashFilterTipo');
    const tabButtons = document.querySelectorAll('#dashPeriodTabs .wp-seg-btn');

    function escapeHtml(text) {
        return String(text ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function shiftMonth(ym, delta) {
        const parts = String(ym || '').split('-');
        const d = new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1 + delta, 1);
        const y = d.getFullYear();
        const m = String(d.getMonth() + 1).padStart(2, '0');
        return y + '-' + m;
    }

    function updateStackButtonUI() {
        if (!stackBtnEl) return;
        stackBtnEl.classList.toggle('active', state.stacked);
        if (stackLabelEl) {
            stackLabelEl.textContent = state.stacked ? 'Apiladas' : 'Agrupadas';
        }
    }

    function updateTabsUI() {
        tabButtons.forEach(btn => {
            btn.classList.toggle('active', btn.dataset.period === state.period);
        });
        updateStackButtonUI();
    }

    // Plugin inline para texto central en la dona
    const centerTextPlugin = {
        id: 'dashCenterText',
        afterDraw(chart) {
            const total = chart.config.options.plugins.dashCenterText?.total ?? 0;
            if (total <= 0) return;
            const { ctx, chartArea: { left, right, top, bottom } } = chart;
            const cx = (left + right) / 2;
            const cy = (top + bottom) / 2;

            ctx.save();
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillStyle = '#0f172a';
            ctx.font = '800 24px Figtree, system-ui, sans-serif';
            ctx.fillText(total.toLocaleString('es-MX'), cx, cy - 8);

            ctx.fillStyle = '#64748b';
            ctx.font = '700 11px Figtree, system-ui, sans-serif';
            ctx.fillText('CITAS', cx, cy + 12);
            ctx.restore();
        }
    };

    // Inicializar Gráfica de Barras
    let barChart = null;
    const barCtx = document.getElementById('citasPorMesChart');
    if (barCtx) {
        barChart = new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: [],
                datasets: [
                    { label: 'Asistió', data: [], backgroundColor: '#10b981', borderRadius: 5, maxBarThickness: 26 },
                    { label: 'Pendiente', data: [], backgroundColor: '#3b82f6', borderRadius: 5, maxBarThickness: 26 },
                    { label: 'No asistió', data: [], backgroundColor: '#f59e0b', borderRadius: 5, maxBarThickness: 26 },
                    { label: 'Canceladas', data: [], backgroundColor: '#ef4444', borderRadius: 5, maxBarThickness: 26 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                onHover(event, elements) {
                    event.native.target.style.cursor = (state.canDrillDown && elements.length > 0) ? 'pointer' : 'default';
                },
                onClick(event, elements) {
                    if (!state.canDrillDown || !elements.length) return;
                    const idx = elements[0].index;
                    const clickedMonth = state.keys[idx];
                    if (clickedMonth && /^\d{4}-\d{2}$/.test(clickedMonth)) {
                        state.period = 'month';
                        state.month = clickedMonth;
                        fetchChartData();
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        padding: 10,
                        cornerRadius: 10,
                        callbacks: {
                            footer(items) {
                                const total = items.reduce((acc, it) => acc + (it.parsed.y || 0), 0);
                                const asistio = items.find(i => i.datasetIndex === 0)?.parsed?.y || 0;
                                const noAsistio = items.find(i => i.datasetIndex === 2)?.parsed?.y || 0;
                                const transcurridas = asistio + noAsistio;
                                const pct = transcurridas > 0 ? Math.round((asistio / transcurridas) * 100) : 0;
                                let text = 'Total: ' + total;
                                if (transcurridas > 0) {
                                    text += ' · Asistencia: ' + pct + '%';
                                }
                                return text;
                            }
                        }
                    }
                },
                scales: {
                    x: { stacked: false, grid: { display: false }, ticks: { font: { size: 11 } } },
                    y: { stacked: false, beginAtZero: true, ticks: { precision: 0, font: { size: 11 } } }
                }
            }
        });
    }

    // Inicializar Gráfica de Dona (Consultorio verde vs IA Gemini azul)
    let donutChart = null;
    const donutCtx = document.getElementById('origenCitasChart');
    if (donutCtx) {
        donutChart = new Chart(donutCtx, {
            type: 'doughnut',
            data: {
                labels: ['Consultorio (Recepción)', 'IA Gemini (WhatsApp)'],
                datasets: [{
                    data: [0, 0],
                    backgroundColor: ['#10b981', '#2563eb'],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: { display: false },
                    dashCenterText: { total: 0 }
                }
            },
            plugins: [centerTextPlugin]
        });
    }

    function renderDoctorChips(payload) {
        if (!doctorChipsEl) return;
        const list = Array.isArray(payload.doctors_breakdown) ? payload.doctors_breakdown : [];
        if (list.length <= 1) {
            doctorChipsEl.style.display = 'none';
            doctorChipsEl.innerHTML = '';
            return;
        }

        const totalAll = Number(payload.doctors_breakdown_total || 0);
        const isAllActive = !state.doctorId;

        let html = '<button type="button" class="wp-doc-chip' + (isAllActive ? ' active' : '') + '" data-doctor-id="" title="Ver todos">' +
            '<span>Todos</span>' +
            '<span class="wp-doc-chip-count">' + totalAll.toLocaleString('es-MX') + '</span>' +
        '</button>';

        list.forEach(d => {
            const isActive = String(state.doctorId) === String(d.id);
            html += '<button type="button" class="wp-doc-chip' + (isActive ? ' active' : '') + '" data-doctor-id="' + d.id + '" title="' + escapeHtml(d.name) + '">' +
                '<span>' + escapeHtml(d.siglas) + '</span>' +
                '<span class="wp-doc-chip-count">' + Number(d.total || 0).toLocaleString('es-MX') + '</span>' +
            '</button>';
        });

        doctorChipsEl.innerHTML = html;
        doctorChipsEl.style.display = 'flex';
    }

    function renderBarSummary(payload) {
        const summary = payload.summary || {
            asistio: (payload.asistio || []).reduce((a, b) => a + Number(b || 0), 0),
            pendiente: (payload.pendiente || []).reduce((a, b) => a + Number(b || 0), 0),
            no_asistio: (payload.no_asistio || []).reduce((a, b) => a + Number(b || 0), 0),
            canceladas: (payload.canceladas || []).reduce((a, b) => a + Number(b || 0), 0)
        };

        const asistio = Number(summary.asistio || 0);
        const pendiente = Number(summary.pendiente || 0);
        const noAsistio = Number(summary.no_asistio || 0);
        const canceladas = Number(summary.canceladas || 0);
        const total = Number(summary.total ?? (asistio + pendiente + noAsistio + canceladas));

        if (barSummaryPillEl) {
            barSummaryPillEl.innerHTML =
                '<span>Total: <strong class="text-dark">' + total.toLocaleString('es-MX') + '</strong></span>';
        }

        if (!barSummaryCardsEl) return;

        const cards = [
            { idx: 0, label: 'Asistió', value: asistio, color: '#10b981' },
            { idx: 1, label: 'Pendiente', value: pendiente, color: '#3b82f6' },
            { idx: 2, label: 'No asistió', value: noAsistio, color: '#f59e0b' },
            { idx: 3, label: 'Canceladas', value: canceladas, color: '#ef4444' }
        ];

        barSummaryCardsEl.innerHTML = cards.map(c => {
            const pct = total > 0 ? Math.round((c.value / total) * 100) : 0;
            const hiddenClass = (barChart && !barChart.isDatasetVisible(c.idx)) ? ' is-hidden' : '';
            return '<button type="button" class="wp-bar-stat-card' + hiddenClass + '" data-dataset-idx="' + c.idx + '" style="border-left-color: ' + c.color + ';" title="Clic para mostrar u ocultar en la gráfica">' +
                '<div style="min-width: 0;">' +
                    '<div class="wp-bar-stat-label">' +
                        '<span class="wp-bar-stat-dot" style="background:' + c.color + ';"></span>' +
                        '<span class="text-truncate">' + c.label + '</span>' +
                    '</div>' +
                    '<div class="wp-bar-stat-val">' + c.value.toLocaleString('es-MX') + '</div>' +
                '</div>' +
                '<span class="wp-bar-stat-pct">' + pct + '%</span>' +
            '</button>';
        }).join('');
    }

    function renderOrigenLegend(origen) {
        if (!origenLegendEl) return;
        const items = [
            { label: 'Consultorio (Recepción)', value: Number(origen.consultorio || 0), color: '#10b981' },
            { label: 'IA Gemini (WhatsApp)', value: Number(origen.gemini || 0), color: '#2563eb' }
        ];
        const total = items.reduce((a, b) => a + b.value, 0);

        origenLegendEl.innerHTML = items.map(it => {
            const pct = total > 0 ? Math.round((it.value / total) * 100) : 0;
            return '<div class="wp-origen-row">' +
                '<div class="d-flex align-items-center" style="min-width: 0;">' +
                    '<span class="wp-origen-dot" style="background:' + it.color + ';"></span>' +
                    '<span class="text-truncate font-weight-bold text-dark">' + it.label + '</span>' +
                '</div>' +
                '<div class="text-nowrap ml-2">' +
                    '<strong class="text-dark">' + it.value.toLocaleString('es-MX') + '</strong>' +
                    '<span class="text-muted ml-1">(' + pct + '%)</span>' +
                '</div>' +
            '</div>';
        }).join('');
    }

    function applyChartData(payload) {
        state.keys = payload.keys || [];
        state.canDrillDown = !!payload.can_drill_down;
        if (payload.month) state.month = payload.month;
        if (payload.year) state.year = Number(payload.year);

        if (barTitleEl) barTitleEl.textContent = payload.title || '';
        if (barSubtitleEl) barSubtitleEl.textContent = payload.subtitle || '';
        if (origenPeriodLabelEl) origenPeriodLabelEl.textContent = payload.origen_period_label || '';
        if (rangeLabelEl && payload.nav_label) rangeLabelEl.textContent = payload.nav_label;

        if (barChart) {
            barChart.data.labels = payload.labels || [];
            barChart.data.datasets[0].data = payload.asistio || [];
            barChart.data.datasets[1].data = payload.pendiente || [];
            barChart.data.datasets[2].data = payload.no_asistio || [];
            barChart.data.datasets[3].data = payload.canceladas || [];
            barChart.options.scales.x.stacked = state.stacked;
            barChart.options.scales.y.stacked = state.stacked;
            barChart.update();
        }

        renderDoctorChips(payload);
        renderBarSummary(payload);

        const origen = payload.origen || { consultorio: 0, gemini: 0 };
        const totalOrigen = Number(origen.consultorio || 0) + Number(origen.gemini || 0);

        if (donutChart) {
            donutChart.data.datasets[0].data = [
                Number(origen.consultorio || 0),
                Number(origen.gemini || 0)
            ];
            donutChart.options.plugins.dashCenterText.total = totalOrigen;
            donutChart.update();
        }

        if (donutCtx && origenEmptyEl) {
            donutCtx.style.opacity = totalOrigen > 0 ? '1' : '0';
            origenEmptyEl.style.display = totalOrigen > 0 ? 'none' : 'flex';
        }

        renderOrigenLegend(origen);
        updateTabsUI();
    }

    let loaderTimer = null;
    function setLoading(isLoading) {
        clearTimeout(loaderTimer);
        if (isLoading) {
            loaderTimer = setTimeout(() => {
                if (barLoaderEl) barLoaderEl.classList.add('visible');
                if (origenLoaderEl) origenLoaderEl.classList.add('visible');
            }, 140);
        } else {
            if (barLoaderEl) barLoaderEl.classList.remove('visible');
            if (origenLoaderEl) origenLoaderEl.classList.remove('visible');
        }
    }

    function fetchChartData() {
        updateTabsUI();
        setLoading(true);

        const activeOffset = state.period === '7d'
            ? state.offset7d
            : (state.period === '6m' ? state.offset6m : 0);

        const params = new URLSearchParams({
            period: state.period,
            month: state.month,
            year: String(state.year),
            offset: String(activeOffset)
        });
        if (state.doctorId) params.append('doctor_id', state.doctorId);
        if (state.tipoCita) params.append('tipocita', state.tipoCita);

        fetch(chartEndpoint + '?' + params.toString(), {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
            .then(res => res.json())
            .then(json => {
                if (json && json.status && json.data) {
                    applyChartData(json.data);
                }
            })
            .catch(err => console.error('Error cargando gráfica:', err))
            .finally(() => setLoading(false));
    }

    function stepRange(delta) {
        if (state.period === '7d') {
            state.offset7d += delta;
        } else if (state.period === 'month') {
            state.month = shiftMonth(state.month, delta);
        } else if (state.period === '6m') {
            state.offset6m += delta;
        } else if (state.period === '12m') {
            state.year += delta;
        }
        fetchChartData();
    }

    // Eventos UI
    if (doctorChipsEl) {
        doctorChipsEl.addEventListener('click', function (e) {
            const chip = e.target.closest('.wp-doc-chip');
            if (!chip) return;
            const clickedId = String(chip.dataset.doctorId || '');
            state.doctorId = (clickedId !== '' && state.doctorId === clickedId) ? '' : clickedId;
            if (doctorSelectEl) {
                doctorSelectEl.value = state.doctorId;
            }
            fetchChartData();
        });
    }

    if (barSummaryCardsEl) {
        barSummaryCardsEl.addEventListener('click', function (e) {
            const card = e.target.closest('.wp-bar-stat-card');
            if (!card || !barChart) return;
            const idx = parseInt(card.dataset.datasetIdx, 10);
            if (isNaN(idx)) return;
            const nextVisible = !barChart.isDatasetVisible(idx);
            barChart.setDatasetVisibility(idx, nextVisible);
            card.classList.toggle('is-hidden', !nextVisible);
            barChart.update();
        });
    }

    tabButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            const nextPeriod = this.dataset.period;
            if (nextPeriod === state.period) return;
            state.period = nextPeriod;
            fetchChartData();
        });
    });

    const prevRangeBtn = document.getElementById('dashPrevRange');
    const nextRangeBtn = document.getElementById('dashNextRange');
    if (prevRangeBtn) {
        prevRangeBtn.addEventListener('click', function () {
            stepRange(-1);
        });
    }
    if (nextRangeBtn) {
        nextRangeBtn.addEventListener('click', function () {
            stepRange(1);
        });
    }
    if (rangeLabelEl) {
        rangeLabelEl.addEventListener('click', function () {
            let changed = false;
            if (state.period === '7d' && state.offset7d !== 0) {
                state.offset7d = 0;
                changed = true;
            } else if (state.period === 'month' && state.month !== currentMonth) {
                state.month = currentMonth;
                changed = true;
            } else if (state.period === '6m' && state.offset6m !== 0) {
                state.offset6m = 0;
                changed = true;
            } else if (state.period === '12m' && state.year !== currentYear) {
                state.year = currentYear;
                changed = true;
            }
            if (changed) fetchChartData();
        });
    }

    if (doctorSelectEl) {
        doctorSelectEl.addEventListener('change', function () {
            state.doctorId = this.value;
            fetchChartData();
        });
    }

    if (tipoSelectEl) {
        tipoSelectEl.addEventListener('change', function () {
            state.tipoCita = this.value;
            fetchChartData();
        });
    }

    if (stackBtnEl) {
        stackBtnEl.addEventListener('click', function () {
            state.stacked = !state.stacked;
            updateStackButtonUI();
            if (barChart) {
                barChart.options.scales.x.stacked = state.stacked;
                barChart.options.scales.y.stacked = state.stacked;
                barChart.update();
            }
        });
    }

    // Render inicial sin petición AJAX extra
    applyChartData(initialData);
});
</script>
@endhasrole