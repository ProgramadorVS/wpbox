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

    /* Barra de selección rápida + Acordeón de módulos (solo cuando ambos están activos) */
    .wp-module-switcher-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 10px 14px;
        margin-bottom: 18px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    }
    .wp-module-switcher-label {
        font-size: 0.78rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #475569;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .wp-accordion-card {
        background: transparent;
        margin-bottom: 18px;
    }
    .wp-accordion-header {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-left: 4px solid #00a884;
        border-radius: 14px;
        padding: 13px 18px;
        cursor: pointer;
        text-align: left;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        transition: all 0.16s ease;
        margin-bottom: 14px;
    }
    .wp-accordion-header:hover {
        border-color: #cbd5e1;
        background: #f8fafc;
    }
    .wp-accordion-header.is-collapsed {
        margin-bottom: 0;
    }
    .wp-accordion-title-wrap {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }
    .wp-accordion-icon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }
    .wp-accordion-title {
        font-size: 0.94rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
    }
    .wp-accordion-meta {
        font-size: 0.75rem;
        color: #64748b;
        font-weight: 600;
    }
    .wp-accordion-action {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.75rem;
        font-weight: 700;
        color: #475569;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 999px;
        padding: 4px 11px;
        flex-shrink: 0;
    }
    .wp-accordion-chevron {
        font-size: 0.85rem;
        color: #475569;
        transition: transform 0.2s ease;
        flex-shrink: 0;
    }
    .wp-accordion-header.is-collapsed .wp-accordion-chevron {
        transform: rotate(-90deg);
    }
    .wp-accordion-body.is-collapsed {
        display: none;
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

    /* Botón Play/Pausa de auto-actualización de campañas */
    .wp-live-controls {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }
    .wp-live-btn {
        height: 32px;
        border-radius: 9px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 0 11px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        transition: all 0.15s ease;
        white-space: nowrap;
    }
    .wp-live-btn:hover {
        border-color: #00a884;
        color: #00a884;
    }
    .wp-live-btn.is-playing {
        background: #ecfdf5;
        border-color: #10b981;
        color: #047857;
        box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.12);
    }
    .wp-live-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #94a3b8;
        flex-shrink: 0;
    }
    .wp-live-btn.is-playing .wp-live-dot {
        background: #10b981;
        animation: wpLivePulse 1.6s infinite;
    }
    @keyframes wpLivePulse {
        0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.65); }
        70% { box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
        100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
    }
    .wp-live-time {
        font-size: 0.71rem;
        color: #64748b;
        font-weight: 600;
        white-space: nowrap;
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

    /* Tablas compactas (Agenda de Hoy / Últimas Campañas) */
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

    /* Barra de selección de campañas anteriores para reporte múltiple */
    .wp-older-camp-bar {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 11px;
        padding: 10px 12px;
        margin-bottom: 14px;
    }
    .wp-older-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #0f172a;
        border-radius: 999px;
        padding: 3px 10px;
        font-size: 0.74rem;
        font-weight: 700;
    }
    .wp-older-chip button {
        border: none;
        background: transparent;
        color: #ef4444;
        padding: 0;
        line-height: 1;
        cursor: pointer;
        font-size: 0.85rem;
    }

    .wp-resp-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        color: #166534;
        border-radius: 999px;
        padding: 2px 8px;
        font-size: 0.7rem;
        font-weight: 700;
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
    $showCitas = (bool) ($wpbox['show_citas'] ?? false);
    $showCampaigns = (bool) ($wpbox['show_campaigns'] ?? false);
    $bothActive = $showCitas && $showCampaigns;

    $canAccessCitasMenu = (bool) ($wpbox['can_access_citas_menu'] ?? false);
    $canAccessCampaignsMenu = (bool) ($wpbox['can_access_campaigns_menu'] ?? false);
    $canAccessContacts = (bool) ($wpbox['can_access_contacts'] ?? true);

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

    $campStats = $wpbox['campaigns_stats'] ?? [];
    $campTrend = (int) ($campStats['campaigns_trend'] ?? 0);
    $msgsTrend = (int) ($campStats['msgs_trend'] ?? 0);
    $campaignTypes = $wpbox['campaign_types'] ?? [];
    $initialCampaignChart = $wpbox['initial_campaign_chart'] ?? [];
    $recentCampaigns = $wpbox['recent_campaigns'] ?? [];
    $olderCampaigns = $wpbox['older_campaigns'] ?? [];

    $currentMonth = $wpbox['current_month'] ?? date('Y-m');
    $currentYear = (int) ($wpbox['current_year'] ?? date('Y'));
    $hasCampaignShowRoute = \Illuminate\Support\Facades\Route::has('campaigns.show');
    $recentCampIds = collect($recentCampaigns)->pluck('id')->filter()->values()->all();
    $recentCampaignResponses = !empty($recentCampIds)
        ? \Illuminate\Support\Facades\DB::table('messages')
            ->select('campaign_id', 'respuesta', \Illuminate\Support\Facades\DB::raw('COUNT(*) as total'))
            ->whereIn('campaign_id', $recentCampIds)
            ->whereNotNull('respuesta')
            ->where('respuesta', '!=', '')
            ->groupBy('campaign_id', 'respuesta')
            ->orderByDesc('total')
            ->get()
            ->groupBy('campaign_id')
            ->map(fn ($rows) => $rows->map(fn ($r) => [
                'respuesta' => $r->respuesta,
                'total' => (int) $r->total,
            ])->values()->all())
            ->toArray()
        : [];
@endphp

<!-- Barra Superior: Accesos Rápidos + Estado del Bot -->
<div class="wp-top-bar">
    <div class="wp-quick-actions">
        @if($canAccessCitasMenu)
            <a href="{{ route('calendario.index') }}" class="wp-quick-btn primary">
                <i class="bi bi-calendar3"></i> Calendario
            </a>
        @endif
        @if($canAccessCampaignsMenu)
            <a href="{{ route('campaigns.index') }}" class="wp-quick-btn {{ !$canAccessCitasMenu ? 'primary' : '' }}">
                <i class="bi bi-megaphone {{ $canAccessCitasMenu ? 'text-primary' : '' }}"></i> Campañas
            </a>
        @endif
        @if($canOpenChat)
            <a href="{{ route('chat.index') }}" class="wp-quick-btn {{ (!$canAccessCitasMenu && !$canAccessCampaignsMenu) ? 'primary' : '' }}">
                <i class="bi bi-whatsapp {{ ($canAccessCitasMenu || $canAccessCampaignsMenu) ? 'text-success' : '' }}"></i> Ir al Chat
                @if($unreadChats > 0)
                    <span class="badge {{ ($canAccessCitasMenu || $canAccessCampaignsMenu) ? 'badge-success' : 'badge-light text-dark' }} badge-pill ml-1">{{ $unreadChats }}</span>
                @endif
            </a>
        @endif
        @if($canAccessContacts)
            <a href="{{ route('contacts.create') }}" class="wp-quick-btn">
                <i class="bi bi-person-plus text-primary"></i> Nuevo Contacto
            </a>
        @endif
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

<!-- ========================================================= -->
<!-- FILA GENERAL DE KPIs                                      -->
<!-- Si ambos módulos están activos: Contactos + Chats Pend.   -->
<!-- Si solo hay 1 módulo: Contactos + los 3 KPIs de ese mód.  -->
<!-- ========================================================= -->
<div class="row">
    <!-- Tarjeta 1: Total de Contactos / Pacientes -->
    <div class="{{ ($bothActive || (!$showCitas && !$showCampaigns)) ? 'col-xl-6 col-md-6' : 'col-xl-3 col-md-6' }} mb-4">
        @if($canAccessContacts)
            <a href="{{ route('contacts.index') }}" style="text-decoration: none;">
        @endif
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
        @if($canAccessContacts)
            </a>
        @endif
    </div>

    @if($bothActive || (!$showCitas && !$showCampaigns))
        <!-- Tarjeta 2 General: Chats Pendientes de Respuesta -->
        <div class="col-xl-6 col-md-6 mb-4">
            @if($canOpenChat)
                <a href="{{ route('chat.index') }}" style="text-decoration: none;">
            @endif
                <div class="wp-kpi-card" style="border-left: 4px solid #3b82f6;">
                    <div class="d-flex align-items-start justify-content-between" style="gap: 10px;">
                        <div>
                            <div class="wp-kpi-label">Chats Pendientes de Respuesta</div>
                            <div class="wp-kpi-value">{{ number_format($unreadChats) }}</div>
                        </div>
                        <div class="wp-kpi-icon" style="background: #eff6ff; color: #2563eb;">
                            <i class="bi bi-chat-dots-fill"></i>
                        </div>
                    </div>
                    <div class="wp-kpi-sub">
                        <span>Conversaciones donde el último mensaje es del cliente</span>
                        @if($canOpenChat)
                            <span class="text-primary font-weight-bold">Abrir chat →</span>
                        @endif
                    </div>
                </div>
            @if($canOpenChat)
                </a>
            @endif
        </div>
    @elseif($showCitas)
        <!-- Solo Citas activo: sus 3 KPIs completan la Fila 1 -->
        <div class="col-xl-3 col-md-6 mb-4">
            @if($canAccessCitasMenu)<a href="{{ route('calendario.index') }}" style="text-decoration: none;">@endif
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
            @if($canAccessCitasMenu)</a>@endif
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            @if($canAccessCitasMenu)<a href="{{ route('appointments.index') }}" style="text-decoration: none;">@endif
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
                        <span class="wp-kpi-stat-item"><span class="wp-kpi-stat-dot" style="background: #10b981;"></span><strong class="text-dark">{{ number_format($wpbox['consultas_mes_asistio'] ?? 0) }}</strong> asist.</span>
                        <span class="wp-kpi-stat-item"><span class="wp-kpi-stat-dot" style="background: #3b82f6;"></span><strong class="text-dark">{{ number_format($wpbox['consultas_mes_pendientes'] ?? 0) }}</strong> pend.</span>
                        <span class="wp-kpi-stat-item"><span class="wp-kpi-stat-dot" style="background: #f59e0b;"></span><strong class="text-dark">{{ number_format($wpbox['consultas_mes_no_asistio'] ?? 0) }}</strong> falta</span>
                        <span class="wp-kpi-stat-item"><span class="wp-kpi-stat-dot" style="background: #ef4444;"></span><strong class="text-dark">{{ number_format($wpbox['consultas_mes_canceladas'] ?? 0) }}</strong> canc.</span>
                    </div>
                </div>
            @if($canAccessCitasMenu)</a>@endif
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            @if($canAccessCitasMenu)<a href="{{ route('appointments.index') }}" style="text-decoration: none;">@endif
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
                        <span class="wp-kpi-stat-item"><span class="wp-kpi-stat-dot" style="background: #10b981;"></span><strong class="text-dark">{{ number_format($wpbox['vacunas_mes_asistio'] ?? 0) }}</strong> asist.</span>
                        <span class="wp-kpi-stat-item"><span class="wp-kpi-stat-dot" style="background: #3b82f6;"></span><strong class="text-dark">{{ number_format($wpbox['vacunas_mes_pendientes'] ?? 0) }}</strong> pend.</span>
                        <span class="wp-kpi-stat-item"><span class="wp-kpi-stat-dot" style="background: #f59e0b;"></span><strong class="text-dark">{{ number_format($wpbox['vacunas_mes_no_asistio'] ?? 0) }}</strong> falta</span>
                        <span class="wp-kpi-stat-item"><span class="wp-kpi-stat-dot" style="background: #ef4444;"></span><strong class="text-dark">{{ number_format($wpbox['vacunas_mes_canceladas'] ?? 0) }}</strong> canc.</span>
                    </div>
                </div>
            @if($canAccessCitasMenu)</a>@endif
        </div>
    @elseif($showCampaigns)
        <!-- Solo Campañas activo: sus 3 KPIs completan la Fila 1 -->
        <div class="col-xl-3 col-md-6 mb-4">
            @if($canAccessCampaignsMenu)<a href="{{ route('campaigns.index') }}" style="text-decoration: none;">@endif
                <div class="wp-kpi-card" style="border-left: 4px solid #3b82f6;">
                    <div class="d-flex align-items-start justify-content-between" style="gap: 10px;">
                        <div>
                            <div class="wp-kpi-label">Campañas del Mes</div>
                            <div class="wp-kpi-value-row">
                                <span class="wp-kpi-value" data-camp-kpi="campaigns_mes_total">{{ number_format($campStats['campaigns_mes_total'] ?? 0) }}</span>
                                <span class="wp-trend-pill {{ $campTrend > 0 ? 'up' : ($campTrend < 0 ? 'down' : 'flat') }}" data-camp-trend="campaigns_trend">
                                    {{ $campTrend > 0 ? '↑' : ($campTrend < 0 ? '↓' : '•') }} {{ abs($campTrend) }}%
                                </span>
                            </div>
                        </div>
                        <div class="wp-kpi-icon" style="background: #eff6ff; color: #2563eb;">
                            <i class="bi bi-megaphone-fill"></i>
                        </div>
                    </div>
                    <div class="wp-kpi-sub">
                        <span>Total histórico: <strong class="text-dark" data-camp-kpi="campaigns_total">{{ number_format($campStats['campaigns_total'] ?? 0) }}</strong></span>
                        <span class="text-primary font-weight-bold"><span data-camp-kpi="campaigns_activas">{{ number_format($campStats['campaigns_activas'] ?? 0) }}</span> activas</span>
                    </div>
                </div>
            @if($canAccessCampaignsMenu)</a>@endif
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            @if($canAccessCampaignsMenu)<a href="{{ route('campaigns.index') }}" style="text-decoration: none;">@endif
                <div class="wp-kpi-card" style="border-left: 4px solid #10b981;">
                    <div class="d-flex align-items-start justify-content-between" style="gap: 10px;">
                        <div>
                            <div class="wp-kpi-label">Mensajes Enviados (Mes)</div>
                            <div class="wp-kpi-value-row">
                                <span class="wp-kpi-value" data-camp-kpi="msgs_mes_total">{{ number_format($campStats['msgs_mes_total'] ?? 0) }}</span>
                                <span class="wp-trend-pill {{ $msgsTrend > 0 ? 'up' : ($msgsTrend < 0 ? 'down' : 'flat') }}" data-camp-trend="msgs_trend">
                                    {{ $msgsTrend > 0 ? '↑' : ($msgsTrend < 0 ? '↓' : '•') }} {{ abs($msgsTrend) }}%
                                </span>
                            </div>
                        </div>
                        <div class="wp-kpi-icon" style="background: #ecfdf5; color: #059669;">
                            <i class="bi bi-send-check-fill"></i>
                        </div>
                    </div>
                    <div class="wp-kpi-mini-stats">
                        <span class="wp-kpi-stat-item"><span class="wp-kpi-stat-dot" style="background: #3b82f6;"></span><strong class="text-dark" data-camp-kpi="msgs_mes_enviados">{{ number_format($campStats['msgs_mes_enviados'] ?? 0) }}</strong> env.</span>
                        <span class="wp-kpi-stat-item"><span class="wp-kpi-stat-dot" style="background: #10b981;"></span><strong class="text-dark" data-camp-kpi="msgs_mes_leidos">{{ number_format($campStats['msgs_mes_leidos'] ?? 0) }}</strong> leídos</span>
                        <span class="wp-kpi-stat-item"><span class="wp-kpi-stat-dot" style="background: #8b5cf6;"></span><strong class="text-dark" data-camp-kpi="msgs_mes_contestados">{{ number_format($campStats['msgs_mes_contestados'] ?? 0) }}</strong> resp.</span>
                        <span class="wp-kpi-stat-item"><span class="wp-kpi-stat-dot" style="background: #ef4444;"></span><strong class="text-dark" data-camp-kpi="msgs_mes_errores">{{ number_format($campStats['msgs_mes_errores'] ?? 0) }}</strong> err.</span>
                    </div>
                </div>
            @if($canAccessCampaignsMenu)</a>@endif
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            @if($canAccessCampaignsMenu)<a href="{{ route('campaigns.index') }}" style="text-decoration: none;">@endif
                <div class="wp-kpi-card" style="border-left: 4px solid #8b5cf6;">
                    <div class="d-flex align-items-start justify-content-between" style="gap: 10px;">
                        <div>
                            <div class="wp-kpi-label">Tasa de Lectura (Mes)</div>
                            <div class="wp-kpi-value"><span data-camp-kpi="lectura_pct">{{ $campStats['lectura_pct'] ?? 0 }}</span>%</div>
                        </div>
                        <div class="wp-kpi-icon" style="background: #f5f3ff; color: #7c3aed;">
                            <i class="bi bi-check2-all"></i>
                        </div>
                    </div>
                    <div class="wp-kpi-sub">
                        <span>Respuesta: <strong class="text-dark"><span data-camp-kpi="respuesta_pct">{{ $campStats['respuesta_pct'] ?? 0 }}</span>%</strong></span>
                        <span class="text-warning font-weight-bold"><span data-camp-kpi="msgs_mes_pendientes">{{ number_format($campStats['msgs_mes_pendientes'] ?? 0) }}</span> en cola</span>
                    </div>
                </div>
            @if($canAccessCampaignsMenu)</a>@endif
        </div>
    @endif
</div>

<!-- ========================================================= -->
<!-- SELECTOR RÁPIDO DE VISTA (solo cuando ambos están activos)-->
<!-- ========================================================= -->
@if($bothActive)
<div class="wp-module-switcher-bar">
    <span class="wp-module-switcher-label">
        <i class="bi bi-layout-text-window-reverse text-primary"></i> Paneles visibles
    </span>
    <div class="wp-segmented" id="wpModuleViewTabs">
        <button type="button" class="wp-seg-btn active" data-view="both">
            <i class="bi bi-grid mr-1"></i> Ambos
        </button>
        <button type="button" class="wp-seg-btn" data-view="citas">
            <i class="bi bi-calendar-check mr-1"></i> Solo Citas
        </button>
        <button type="button" class="wp-seg-btn" data-view="campaigns">
            <i class="bi bi-megaphone mr-1"></i> Solo Campañas
        </button>
    </div>
</div>
@endif

<!-- ========================================================= -->
<!-- SECCIÓN 1: MÓDULO DE CITAS                                -->
<!-- ========================================================= -->
@if($showCitas)
@if($bothActive)
<div class="wp-accordion-card" id="wpAccCardCitas">
    <button type="button" class="wp-accordion-header" id="wpAccToggleCitas" aria-expanded="true" style="border-left-color: #3b82f6;">
        <div class="wp-accordion-title-wrap">
            <span class="wp-accordion-icon" style="background: #eff6ff; color: #2563eb;">
                <i class="bi bi-calendar-check-fill"></i>
            </span>
            <div>
                <div class="wp-accordion-title">Dashboard de Citas</div>
                <div class="wp-accordion-meta">
                    Hoy: {{ number_format($wpbox['citas_hoy_total'] ?? 0) }} · Consultas del mes: {{ number_format($wpbox['consultas_mes_total'] ?? 0) }} · Vacunas: {{ number_format($wpbox['vacunas_mes_total'] ?? 0) }}
                </div>
            </div>
        </div>
        <span class="wp-accordion-action">
            <span id="wpAccLabelCitas">Ocultar</span>
            <i class="bi bi-chevron-down wp-accordion-chevron"></i>
        </span>
    </button>
    <div class="wp-accordion-body" id="wpAccBodyCitas">
        <!-- 3 KPIs de Citas dentro del acordeón -->
        <div class="row">
            <div class="col-xl-4 col-md-6 mb-4">
                @if($canAccessCitasMenu)<a href="{{ route('calendario.index') }}" style="text-decoration: none;">@endif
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
                @if($canAccessCitasMenu)</a>@endif
            </div>

            <div class="col-xl-4 col-md-6 mb-4">
                @if($canAccessCitasMenu)<a href="{{ route('appointments.index') }}" style="text-decoration: none;">@endif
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
                            <span class="wp-kpi-stat-item"><span class="wp-kpi-stat-dot" style="background: #10b981;"></span><strong class="text-dark">{{ number_format($wpbox['consultas_mes_asistio'] ?? 0) }}</strong> asist.</span>
                            <span class="wp-kpi-stat-item"><span class="wp-kpi-stat-dot" style="background: #3b82f6;"></span><strong class="text-dark">{{ number_format($wpbox['consultas_mes_pendientes'] ?? 0) }}</strong> pend.</span>
                            <span class="wp-kpi-stat-item"><span class="wp-kpi-stat-dot" style="background: #f59e0b;"></span><strong class="text-dark">{{ number_format($wpbox['consultas_mes_no_asistio'] ?? 0) }}</strong> falta</span>
                            <span class="wp-kpi-stat-item"><span class="wp-kpi-stat-dot" style="background: #ef4444;"></span><strong class="text-dark">{{ number_format($wpbox['consultas_mes_canceladas'] ?? 0) }}</strong> canc.</span>
                        </div>
                    </div>
                @if($canAccessCitasMenu)</a>@endif
            </div>

            <div class="col-xl-4 col-md-12 mb-4">
                @if($canAccessCitasMenu)<a href="{{ route('appointments.index') }}" style="text-decoration: none;">@endif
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
                            <span class="wp-kpi-stat-item"><span class="wp-kpi-stat-dot" style="background: #10b981;"></span><strong class="text-dark">{{ number_format($wpbox['vacunas_mes_asistio'] ?? 0) }}</strong> asist.</span>
                            <span class="wp-kpi-stat-item"><span class="wp-kpi-stat-dot" style="background: #3b82f6;"></span><strong class="text-dark">{{ number_format($wpbox['vacunas_mes_pendientes'] ?? 0) }}</strong> pend.</span>
                            <span class="wp-kpi-stat-item"><span class="wp-kpi-stat-dot" style="background: #f59e0b;"></span><strong class="text-dark">{{ number_format($wpbox['vacunas_mes_no_asistio'] ?? 0) }}</strong> falta</span>
                            <span class="wp-kpi-stat-item"><span class="wp-kpi-stat-dot" style="background: #ef4444;"></span><strong class="text-dark">{{ number_format($wpbox['vacunas_mes_canceladas'] ?? 0) }}</strong> canc.</span>
                        </div>
                    </div>
                @if($canAccessCitasMenu)</a>@endif
            </div>
        </div>
@endif

<!-- Gráficas Interactivas de Citas -->
<div class="row">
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

                <div class="wp-segmented" id="dashPeriodTabs">
                    <button type="button" class="wp-seg-btn" data-period="7d">7 días</button>
                    <button type="button" class="wp-seg-btn" data-period="month">Por día</button>
                    <button type="button" class="wp-seg-btn active" data-period="6m">6 meses</button>
                    <button type="button" class="wp-seg-btn" data-period="12m">12 meses</button>
                </div>
            </div>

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

            <div class="wp-doc-chips-row" id="dashDoctorChips" style="display: none;"></div>

            <div style="position: relative; height: 255px;">
                <div class="wp-chart-loader" id="dashBarLoader">
                    <div class="spinner-border text-success spinner-border-sm mr-2" role="status"></div>
                    <span class="small font-weight-bold text-muted">Actualizando gráfica...</span>
                </div>
                <canvas id="citasPorMesChart"></canvas>
            </div>

            <div class="wp-bar-summary-grid" id="dashBarSummaryCards"></div>
        </div>
    </div>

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

<!-- Agenda Operativa de Hoy -->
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
                @if($canAccessCitasMenu)
                    <a href="{{ route('appointments.index') }}" class="wp-quick-btn" style="padding: 6px 12px; font-size: 0.78rem;">
                        Ver todas las citas <i class="bi bi-arrow-right"></i>
                    </a>
                @endif
            </div>

            @if(count($todayAppointments) === 0)
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-calendar2-check" style="font-size: 2rem; color: #94a3b8;"></i>
                    <p class="mt-2 mb-0 small">No hay citas registradas para hoy.</p>
                </div>
            @else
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

@if($bothActive)
    </div>
</div>
@endif
@endif

<!-- ========================================================= -->
<!-- SECCIÓN 2: MÓDULO DE CAMPAÑAS                             -->
<!-- ========================================================= -->
@if($showCampaigns)
@if($bothActive)
<div class="wp-accordion-card" id="wpAccCardCampaigns">
    <button type="button" class="wp-accordion-header" id="wpAccToggleCampaigns" aria-expanded="true" style="border-left-color: #8b5cf6;">
        <div class="wp-accordion-title-wrap">
            <span class="wp-accordion-icon" style="background: #f5f3ff; color: #7c3aed;">
                <i class="bi bi-megaphone-fill"></i>
            </span>
            <div>
                <div class="wp-accordion-title">Dashboard de Campañas</div>
                <div class="wp-accordion-meta">
                    Campañas del mes: <span data-camp-kpi="campaigns_mes_total">{{ number_format($campStats['campaigns_mes_total'] ?? 0) }}</span> · Mensajes enviados: <span data-camp-kpi="msgs_mes_total">{{ number_format($campStats['msgs_mes_total'] ?? 0) }}</span> · Lectura: <span data-camp-kpi="lectura_pct">{{ $campStats['lectura_pct'] ?? 0 }}</span>%
                </div>
            </div>
        </div>
        <span class="wp-accordion-action">
            <span id="wpAccLabelCampaigns">Ocultar</span>
            <i class="bi bi-chevron-down wp-accordion-chevron"></i>
        </span>
    </button>
    <div class="wp-accordion-body" id="wpAccBodyCampaigns">
        <!-- 3 KPIs de Campañas dentro del acordeón -->
        <div class="row">
            <div class="col-xl-4 col-md-6 mb-4">
                @if($canAccessCampaignsMenu)<a href="{{ route('campaigns.index') }}" style="text-decoration: none;">@endif
                    <div class="wp-kpi-card" style="border-left: 4px solid #3b82f6;">
                        <div class="d-flex align-items-start justify-content-between" style="gap: 10px;">
                            <div>
                                <div class="wp-kpi-label">Campañas del Mes</div>
                                <div class="wp-kpi-value-row">
                                    <span class="wp-kpi-value" data-camp-kpi="campaigns_mes_total">{{ number_format($campStats['campaigns_mes_total'] ?? 0) }}</span>
                                    <span class="wp-trend-pill {{ $campTrend > 0 ? 'up' : ($campTrend < 0 ? 'down' : 'flat') }}" data-camp-trend="campaigns_trend">
                                        {{ $campTrend > 0 ? '↑' : ($campTrend < 0 ? '↓' : '•') }} {{ abs($campTrend) }}%
                                    </span>
                                </div>
                            </div>
                            <div class="wp-kpi-icon" style="background: #eff6ff; color: #2563eb;">
                                <i class="bi bi-megaphone-fill"></i>
                            </div>
                        </div>
                        <div class="wp-kpi-sub">
                            <span>Total histórico: <strong class="text-dark" data-camp-kpi="campaigns_total">{{ number_format($campStats['campaigns_total'] ?? 0) }}</strong></span>
                            <span class="text-primary font-weight-bold"><span data-camp-kpi="campaigns_activas">{{ number_format($campStats['campaigns_activas'] ?? 0) }}</span> activas</span>
                        </div>
                    </div>
                @if($canAccessCampaignsMenu)</a>@endif
            </div>

            <div class="col-xl-4 col-md-6 mb-4">
                @if($canAccessCampaignsMenu)<a href="{{ route('campaigns.index') }}" style="text-decoration: none;">@endif
                    <div class="wp-kpi-card" style="border-left: 4px solid #10b981;">
                        <div class="d-flex align-items-start justify-content-between" style="gap: 10px;">
                            <div>
                                <div class="wp-kpi-label">Mensajes Enviados (Mes)</div>
                                <div class="wp-kpi-value-row">
                                    <span class="wp-kpi-value" data-camp-kpi="msgs_mes_total">{{ number_format($campStats['msgs_mes_total'] ?? 0) }}</span>
                                    <span class="wp-trend-pill {{ $msgsTrend > 0 ? 'up' : ($msgsTrend < 0 ? 'down' : 'flat') }}" data-camp-trend="msgs_trend">
                                        {{ $msgsTrend > 0 ? '↑' : ($msgsTrend < 0 ? '↓' : '•') }} {{ abs($msgsTrend) }}%
                                    </span>
                                </div>
                            </div>
                            <div class="wp-kpi-icon" style="background: #ecfdf5; color: #059669;">
                                <i class="bi bi-send-check-fill"></i>
                            </div>
                        </div>
                        <div class="wp-kpi-mini-stats">
                            <span class="wp-kpi-stat-item"><span class="wp-kpi-stat-dot" style="background: #3b82f6;"></span><strong class="text-dark" data-camp-kpi="msgs_mes_enviados">{{ number_format($campStats['msgs_mes_enviados'] ?? 0) }}</strong> env.</span>
                            <span class="wp-kpi-stat-item"><span class="wp-kpi-stat-dot" style="background: #10b981;"></span><strong class="text-dark" data-camp-kpi="msgs_mes_leidos">{{ number_format($campStats['msgs_mes_leidos'] ?? 0) }}</strong> leídos</span>
                            <span class="wp-kpi-stat-item"><span class="wp-kpi-stat-dot" style="background: #8b5cf6;"></span><strong class="text-dark" data-camp-kpi="msgs_mes_contestados">{{ number_format($campStats['msgs_mes_contestados'] ?? 0) }}</strong> resp.</span>
                            <span class="wp-kpi-stat-item"><span class="wp-kpi-stat-dot" style="background: #ef4444;"></span><strong class="text-dark" data-camp-kpi="msgs_mes_errores">{{ number_format($campStats['msgs_mes_errores'] ?? 0) }}</strong> err.</span>
                        </div>
                    </div>
                @if($canAccessCampaignsMenu)</a>@endif
            </div>

            <div class="col-xl-4 col-md-12 mb-4">
                @if($canAccessCampaignsMenu)<a href="{{ route('campaigns.index') }}" style="text-decoration: none;">@endif
                    <div class="wp-kpi-card" style="border-left: 4px solid #8b5cf6;">
                        <div class="d-flex align-items-start justify-content-between" style="gap: 10px;">
                            <div>
                                <div class="wp-kpi-label">Tasa de Lectura (Mes)</div>
                                <div class="wp-kpi-value"><span data-camp-kpi="lectura_pct">{{ $campStats['lectura_pct'] ?? 0 }}</span>%</div>
                            </div>
                            <div class="wp-kpi-icon" style="background: #f5f3ff; color: #7c3aed;">
                                <i class="bi bi-check2-all"></i>
                            </div>
                        </div>
                        <div class="wp-kpi-sub">
                            <span>Respuesta: <strong class="text-dark"><span data-camp-kpi="respuesta_pct">{{ $campStats['respuesta_pct'] ?? 0 }}</span>%</strong></span>
                            <span class="text-warning font-weight-bold"><span data-camp-kpi="msgs_mes_pendientes">{{ number_format($campStats['msgs_mes_pendientes'] ?? 0) }}</span> en cola</span>
                        </div>
                    </div>
                @if($canAccessCampaignsMenu)</a>@endif
            </div>
        </div>
@endif

<!-- Gráficas Interactivas de Campañas -->
<div class="row">
    <div class="col-xl-8 mb-4">
        <div class="wp-chart-card">
            <div class="d-flex flex-wrap align-items-start justify-content-between mb-3" style="gap: 10px;">
                <div>
                    <div class="wp-chart-title">
                        <i class="bi bi-bar-chart-steps mr-2" style="color: #2563eb;"></i>
                        <span id="campBarTitle">{{ $initialCampaignChart['title'] ?? 'Mensajes de Campaña (Últimos 6 meses)' }}</span>
                    </div>
                    <div class="wp-chart-sub" id="campBarSubtitle">
                        {{ $initialCampaignChart['subtitle'] ?? 'Haz clic en cualquier mes para ver su desglose por día' }}
                    </div>
                </div>

                <div class="wp-segmented" id="campPeriodTabs">
                    <button type="button" class="wp-seg-btn" data-period="7d">7 días</button>
                    <button type="button" class="wp-seg-btn" data-period="month">Por día</button>
                    <button type="button" class="wp-seg-btn active" data-period="6m">6 meses</button>
                    <button type="button" class="wp-seg-btn" data-period="12m">12 meses</button>
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center justify-content-between mb-2" style="gap: 8px;">
                <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                    <div class="wp-month-nav" id="campRangeNav">
                        <button type="button" id="campPrevRange" title="Periodo anterior"><i class="bi bi-chevron-left"></i></button>
                        <span id="campRangeLabel" title="Clic para volver al periodo actual">{{ $initialCampaignChart['nav_label'] ?? '--' }}</span>
                        <button type="button" id="campNextRange" title="Periodo siguiente"><i class="bi bi-chevron-right"></i></button>
                    </div>

                    <select id="campFilterType" class="wp-mini-select">
                        <option value="">Todos los tipos de campaña</option>
                        @foreach($campaignTypes as $ctype)
                            <option value="{{ $ctype['id'] }}">{{ $ctype['name'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                    <span class="wp-summary-pill" id="campBarSummaryPill">Total: 0</span>
                    <button type="button" id="campToggleStacked" class="wp-stack-btn" title="Alternar vista apilada o agrupada">
                        <i class="bi bi-layers"></i> <span id="campStackLabel">Agrupadas</span>
                    </button>
                </div>
            </div>

            <div style="position: relative; height: 255px;">
                <div class="wp-chart-loader" id="campBarLoader">
                    <div class="spinner-border text-primary spinner-border-sm mr-2" role="status"></div>
                    <span class="small font-weight-bold text-muted">Actualizando gráfica...</span>
                </div>
                <canvas id="campMensajesChart"></canvas>
            </div>

            <div class="wp-bar-summary-grid" id="campBarSummaryCards"></div>
        </div>
    </div>

    <div class="col-xl-4 mb-4">
        <div class="wp-chart-card">
            <div class="wp-chart-title">
                <i class="bi bi-pie-chart-fill mr-2" style="color: #8b5cf6;"></i>Estatus de Mensajes
            </div>
            <div class="wp-chart-sub mb-3">
                Distribución de envíos · <strong id="campDonutPeriodLabel">{{ $initialCampaignChart['donut_period_label'] ?? 'Últimos 6 meses' }}</strong>
            </div>

            <div style="position: relative; height: 215px;">
                <div class="wp-chart-loader" id="campDonutLoader">
                    <div class="spinner-border text-primary spinner-border-sm" role="status"></div>
                </div>
                <canvas id="campEstatusDonutChart"></canvas>
                <div id="campDonutEmpty" class="flex-column align-items-center justify-content-center text-muted" style="display: none; position: absolute; inset: 0;">
                    <i class="bi bi-send-x" style="font-size: 2rem;"></i>
                    <p class="mt-2 mb-0 small">Sin mensajes en este periodo.</p>
                </div>
            </div>

            <div class="wp-origen-list" id="campDonutLegend"></div>
        </div>
    </div>
</div>

<!-- Tabla Compacta: Últimas 10 Campañas + Reportes Individual y Múltiple -->
<div class="row">
    <div class="col-12 mb-4">
        <div class="wp-chart-card">
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-3" style="gap: 10px;">
                <div>
                    <div class="wp-chart-title">
                        <i class="bi bi-list-check mr-2" style="color: #00a884;"></i>Últimas 10 Campañas
                    </div>
                    <div class="wp-chart-sub">Descarga reportes individuales o selecciona varias campañas para exportar en un solo Excel</div>
                </div>

                <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                    <div class="wp-live-controls">
                        <button type="button"
                                id="dashCampLiveToggle"
                                class="wp-live-btn"
                                title="Activar o pausar actualización automática cada 20 segundos (se pausa sola a los 30 min)">
                            <span class="wp-live-dot"></span>
                            <i class="bi bi-play-fill" id="dashCampLiveIcon"></i>
                            <span id="dashCampLiveLabel">Auto-actualizar</span>
                        </button>
                        <button type="button"
                                id="dashCampRefreshNow"
                                class="wp-live-btn"
                                style="padding: 0 9px;"
                                title="Actualizar totales ahora">
                            <i class="bi bi-arrow-clockwise" id="dashCampRefreshIcon"></i>
                        </button>
                        <span id="dashCampLiveUpdated" class="wp-live-time" style="display: none;"></span>
                    </div>

                    @if(count($recentCampaigns) > 0 || count($olderCampaigns) > 0)
                        <form id="dashMultiReportForm" method="GET" action="{{ route('campaigns.reportMulti') }}" class="m-0">
                            <div id="dashMultiHiddenInputs"></div>
                            <button type="submit" id="dashMultiReportBtn" class="btn btn-sm btn-success" style="background-color: #00a884; border-color: #00a884; border-radius: 9px; font-weight: 700; padding: 6px 13px;">
                                <i class="bi bi-file-earmark-excel mr-1"></i> Descargar Reporte Múltiple (<span id="dashSelectedCampCount">0</span>)
                            </button>
                        </form>
                    @endif

                    @if($canAccessCampaignsMenu)
                        <a href="{{ route('campaigns.index') }}" class="wp-quick-btn" style="padding: 6px 12px; font-size: 0.78rem;">
                            Ver todas las campañas <i class="bi bi-arrow-right"></i>
                        </a>
                    @endif
                </div>
            </div>

            @if(count($olderCampaigns) > 0)
                <div class="wp-older-camp-bar">
                    <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                        <span class="small font-weight-bold text-dark">
                            <i class="bi bi-clock-history text-primary mr-1"></i>Incluir campañas anteriores:
                        </span>
                        <select id="dashOlderCampSelect" class="wp-mini-select" style="max-width: 340px;">
                            <option value="">Selecciona una campaña anterior...</option>
                            @foreach($olderCampaigns as $oldCamp)
                                <option value="{{ $oldCamp['id'] }}" data-name="{{ $oldCamp['name'] }} ({{ $oldCamp['created_date'] }})">
                                    {{ $oldCamp['name'] }} · {{ $oldCamp['type_name'] }} ({{ $oldCamp['created_date'] }})
                                </option>
                            @endforeach
                        </select>
                        <button type="button" id="dashAddOlderCampBtn" class="btn btn-sm btn-outline-primary" style="height: 32px; border-radius: 9px; font-weight: 700; font-size: 0.75rem;">
                            <i class="bi bi-plus-lg mr-1"></i>Agregar al reporte
                        </button>
                    </div>
                    <div id="dashOlderCampChips" class="d-flex flex-wrap mt-2" style="gap: 6px; display: none;"></div>
                </div>
            @endif

            @if(count($recentCampaigns) === 0)
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-megaphone" style="font-size: 2rem; color: #94a3b8;"></i>
                    <p class="mt-2 mb-0 small">No hay campañas registradas aún.</p>
                </div>
            @else
                <!-- Tabla PC -->
                <div class="d-none d-md-block table-responsive">
                    <table class="wp-today-table">
                        <thead>
                            <tr>
                                <th style="width: 36px;" class="text-center">
                                    <input type="checkbox" id="dashSelectAllRecentCamps" title="Seleccionar o deseleccionar todas las visibles">
                                </th>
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
                            @foreach($recentCampaigns as $camp)
                                <tr data-camp-row-id="{{ $camp['id'] }}">
                                    <td class="text-center">
                                        <input type="checkbox" class="dash-camp-checkbox" value="{{ $camp['id'] }}">
                                    </td>
                                    <td>
                                        <div class="font-weight-bold text-dark">{{ $camp['name'] }}</div>
                                        <div class="d-flex align-items-center flex-wrap mt-1" style="gap: 5px;">
                                            <span class="badge badge-light border text-dark">{{ $camp['type_name'] }}</span>
                                            @if($camp['cron'] === 1)
                                                <span class="badge badge-info">Auto</span>
                                            @endif
                                            <span class="badge badge-warning" data-camp-field="sending_to_badge" style="{{ $camp['sending_to'] > 0 ? '' : 'display: none;' }}">
                                                {{ number_format($camp['sending_to']) }} en cola
                                            </span>
                                        </div>
                                        @php
                                            $campRespList = $recentCampaignResponses[$camp['id']] ?? [];
                                        @endphp
                                        <div class="d-flex align-items-center flex-wrap mt-2" data-camp-field="responses" style="gap: 4px; {{ !empty($campRespList) ? '' : 'display: none;' }}">
                                            @foreach($campRespList as $respItem)
                                                <span class="wp-resp-pill">
                                                    <span>{{ $respItem['respuesta'] }}</span>
                                                    <strong>{{ number_format($respItem['total']) }}</strong>
                                                </span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="text-muted small" style="white-space: nowrap;">{{ $camp['created_at'] }}</td>
                                    <td class="text-center font-weight-bold" data-camp-field="send_to">{{ number_format($camp['send_to']) }}</td>
                                    <td class="text-center"><span class="badge badge-primary" data-camp-field="sended_to">{{ number_format($camp['sended_to']) }}</span></td>
                                    <td class="text-center"><span class="badge badge-success" data-camp-field="read_by">{{ number_format($camp['read_by']) }}</span></td>
                                    <td class="text-center"><span class="badge badge-info" data-camp-field="contestado_por">{{ number_format($camp['contestado_por']) }}</span></td>
                                    <td class="text-center" data-camp-field="con_error_cell">
                                        @if($camp['con_error'] > 0)
                                            <span class="badge badge-danger">{{ number_format($camp['con_error']) }}</span>
                                        @else
                                            <span class="text-muted">0</span>
                                        @endif
                                    </td>
                                    <td class="text-right" style="white-space: nowrap;">
                                        <a href="{{ route('campaigns.report', $camp['id']) }}"
                                           class="btn btn-sm btn-outline-success"
                                           style="border-radius: 8px; font-weight: 700; font-size: 0.74rem;"
                                           title="Descargar reporte Excel de esta campaña">
                                            <i class="bi bi-file-earmark-excel mr-1"></i>Reporte
                                        </a>
                                        @if($hasCampaignShowRoute)
                                            <a href="{{ route('campaigns.show', ['campaign' => $camp['id'], 'from' => 'dashboard']) }}"
                                               class="btn btn-sm btn-outline-primary ml-1"
                                               style="border-radius: 8px; font-weight: 700; font-size: 0.74rem;">
                                                <i class="bi bi-eye mr-1"></i>Ver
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
                    @foreach($recentCampaigns as $camp)
                        <div class="py-2" style="border-bottom: 1px solid #f1f5f9;" data-camp-row-id="{{ $camp['id'] }}">
                            <div class="d-flex align-items-start justify-content-between" style="gap: 8px;">
                                <div class="d-flex align-items-start" style="gap: 8px; min-width: 0;">
                                    <input type="checkbox" class="dash-camp-checkbox mt-1" value="{{ $camp['id'] }}">
                                    <div style="min-width: 0;">
                                        <div class="font-weight-bold text-dark text-truncate" style="font-size: 0.85rem;">{{ $camp['name'] }}</div>
                                        <div class="text-muted" style="font-size: 0.73rem;">{{ $camp['type_name'] }} · {{ $camp['created_at'] }}</div>
                                    </div>
                                </div>
                                <div class="d-flex flex-shrink-0" style="gap: 5px;">
                                    <a href="{{ route('campaigns.report', $camp['id']) }}"
                                       class="btn btn-sm btn-outline-success"
                                       style="border-radius: 8px; padding: 3px 8px; font-size: 0.72rem; font-weight: 700;"
                                       title="Descargar reporte Excel">
                                        <i class="bi bi-file-earmark-excel"></i>
                                    </a>
                                    @if($hasCampaignShowRoute)
                                        <a href="{{ route('campaigns.show', ['campaign' => $camp['id'], 'from' => 'dashboard']) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           style="border-radius: 8px; padding: 3px 9px; font-size: 0.72rem; font-weight: 700;">
                                            Ver
                                        </a>
                                    @endif
                                </div>
                            </div>
                            <div class="d-flex flex-wrap mt-2" style="gap: 5px;">
                                <span class="badge badge-light border text-dark">Dest: <span data-camp-field="send_to">{{ number_format($camp['send_to']) }}</span></span>
                                <span class="badge badge-primary">Env: <span data-camp-field="sended_to">{{ number_format($camp['sended_to']) }}</span></span>
                                <span class="badge badge-success">Leídos: <span data-camp-field="read_by">{{ number_format($camp['read_by']) }}</span></span>
                                <span class="badge badge-info">Resp: <span data-camp-field="contestado_por">{{ number_format($camp['contestado_por']) }}</span></span>
                                <span class="badge badge-danger" data-camp-field="con_error_mobile" style="{{ $camp['con_error'] > 0 ? '' : 'display: none;' }}">
                                    Err: {{ number_format($camp['con_error']) }}
                                </span>
                                <span class="badge badge-warning" data-camp-field="sending_to_badge" style="{{ $camp['sending_to'] > 0 ? '' : 'display: none;' }}">
                                    {{ number_format($camp['sending_to']) }} en cola
                                </span>
                            </div>
                            @php
                                $campRespList = $recentCampaignResponses[$camp['id']] ?? [];
                            @endphp
                            <div class="d-flex flex-wrap mt-2" data-camp-field="responses" style="gap: 4px; {{ !empty($campRespList) ? '' : 'display: none;' }}">
                                @foreach($campRespList as $respItem)
                                    <span class="wp-resp-pill">
                                        <span>{{ $respItem['respuesta'] }}</span>
                                        <strong>{{ number_format($respItem['total']) }}</strong>
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

@if($bothActive)
    </div>
</div>
@endif
@endif

@if($showCitas || $showCampaigns)
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const chartEndpoint = @json(route('wpbox.dashboard.chart_data'));
    const campaignsLiveEndpoint = @json(route('wpbox.dashboard.campaigns_live'));
    const currentMonth = @json($currentMonth);
    const currentYear = @json($currentYear);
    const chartInstances = { citas: [], campaigns: [] };
    let campaignChartsBridge = null;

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

    function createCenterTextPlugin(subtitleText) {
        return {
            id: 'dashCenterText_' + subtitleText,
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
                ctx.fillText(subtitleText, cx, cy + 12);
                ctx.restore();
            }
        };
    }

    function resizeGroupCharts(group) {
        requestAnimationFrame(() => {
            (chartInstances[group] || []).forEach(ch => {
                if (ch && typeof ch.resize === 'function') {
                    ch.resize();
                }
            });
        });
    }

    @if($showCitas)
    // =========================================================
    // GRÁFICAS DE CITAS
    // =========================================================
    (function initCitasCharts() {
        const initialData = @json($initialChart);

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
            chartInstances.citas.push(barChart);
        }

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
                plugins: [createCenterTextPlugin('CITAS')]
            });
            chartInstances.citas.push(donutChart);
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
                barSummaryPillEl.innerHTML = '<span>Total: <strong class="text-dark">' + total.toLocaleString('es-MX') + '</strong></span>';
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
                scope: 'citas',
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
                .catch(err => console.error('Error cargando gráfica de citas:', err))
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

        if (doctorChipsEl) {
            doctorChipsEl.addEventListener('click', function (e) {
                const chip = e.target.closest('.wp-doc-chip');
                if (!chip) return;
                const clickedId = String(chip.dataset.doctorId || '');
                state.doctorId = (clickedId !== '' && state.doctorId === clickedId) ? '' : clickedId;
                if (doctorSelectEl) doctorSelectEl.value = state.doctorId;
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

        document.getElementById('dashPrevRange')?.addEventListener('click', () => stepRange(-1));
        document.getElementById('dashNextRange')?.addEventListener('click', () => stepRange(1));
        rangeLabelEl?.addEventListener('click', function () {
            let changed = false;
            if (state.period === '7d' && state.offset7d !== 0) { state.offset7d = 0; changed = true; }
            else if (state.period === 'month' && state.month !== currentMonth) { state.month = currentMonth; changed = true; }
            else if (state.period === '6m' && state.offset6m !== 0) { state.offset6m = 0; changed = true; }
            else if (state.period === '12m' && state.year !== currentYear) { state.year = currentYear; changed = true; }
            if (changed) fetchChartData();
        });

        doctorSelectEl?.addEventListener('change', function () {
            state.doctorId = this.value;
            fetchChartData();
        });

        tipoSelectEl?.addEventListener('change', function () {
            state.tipoCita = this.value;
            fetchChartData();
        });

        stackBtnEl?.addEventListener('click', function () {
            state.stacked = !state.stacked;
            updateStackButtonUI();
            if (barChart) {
                barChart.options.scales.x.stacked = state.stacked;
                barChart.options.scales.y.stacked = state.stacked;
                barChart.update();
            }
        });

        applyChartData(initialData);
    })();
    @endif

    @if($showCampaigns)
    // =========================================================
    // GRÁFICAS DE CAMPAÑAS
    // =========================================================
    (function initCampaignCharts() {
        const initialData = @json($initialCampaignChart);

        const state = {
            period: initialData.period || '6m',
            month: initialData.month || currentMonth,
            year: Number(initialData.year || currentYear),
            offset7d: 0,
            offset6m: 0,
            campaignTypeId: '',
            stacked: false,
            keys: initialData.keys || [],
            canDrillDown: !!initialData.can_drill_down
        };

        const barTitleEl = document.getElementById('campBarTitle');
        const barSubtitleEl = document.getElementById('campBarSubtitle');
        const barSummaryPillEl = document.getElementById('campBarSummaryPill');
        const barSummaryCardsEl = document.getElementById('campBarSummaryCards');
        const rangeLabelEl = document.getElementById('campRangeLabel');
        const barLoaderEl = document.getElementById('campBarLoader');
        const donutLoaderEl = document.getElementById('campDonutLoader');
        const donutPeriodLabelEl = document.getElementById('campDonutPeriodLabel');
        const donutEmptyEl = document.getElementById('campDonutEmpty');
        const donutLegendEl = document.getElementById('campDonutLegend');
        const stackBtnEl = document.getElementById('campToggleStacked');
        const stackLabelEl = document.getElementById('campStackLabel');
        const typeSelectEl = document.getElementById('campFilterType');
        const tabButtons = document.querySelectorAll('#campPeriodTabs .wp-seg-btn');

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

        let barChart = null;
        const barCtx = document.getElementById('campMensajesChart');
        if (barCtx) {
            barChart = new Chart(barCtx, {
                type: 'bar',
                data: {
                    labels: [],
                    datasets: [
                        { label: 'Enviados / Entregados', data: [], backgroundColor: '#3b82f6', borderRadius: 5, maxBarThickness: 26 },
                        { label: 'Leídos', data: [], backgroundColor: '#10b981', borderRadius: 5, maxBarThickness: 26 },
                        { label: 'Contestados', data: [], backgroundColor: '#8b5cf6', borderRadius: 5, maxBarThickness: 26 },
                        { label: 'Con error', data: [], backgroundColor: '#ef4444', borderRadius: 5, maxBarThickness: 26 }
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
                                    const leidos = items.find(i => i.datasetIndex === 1)?.parsed?.y || 0;
                                    const contestados = items.find(i => i.datasetIndex === 2)?.parsed?.y || 0;
                                    const pct = total > 0 ? Math.round(((leidos + contestados) / total) * 100) : 0;
                                    let text = 'Total: ' + total.toLocaleString('es-MX');
                                    if (total > 0) {
                                        text += ' · Lectura: ' + pct + '%';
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
            chartInstances.campaigns.push(barChart);
        }

        let donutChart = null;
        const donutCtx = document.getElementById('campEstatusDonutChart');
        if (donutCtx) {
            donutChart = new Chart(donutCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Enviados / Entregados', 'Leídos', 'Contestados', 'Con error', 'En cola'],
                    datasets: [{
                        data: [0, 0, 0, 0, 0],
                        backgroundColor: ['#3b82f6', '#10b981', '#8b5cf6', '#ef4444', '#f59e0b'],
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
                plugins: [createCenterTextPlugin('MENSAJES')]
            });
            chartInstances.campaigns.push(donutChart);
        }

        function renderBarSummary(payload) {
            const summary = payload.summary || {};
            const enviados = Number(summary.enviados || 0);
            const leidos = Number(summary.leidos || 0);
            const contestados = Number(summary.contestados || 0);
            const errores = Number(summary.errores || 0);
            const total = Number(summary.total ?? (enviados + leidos + contestados + errores));

            if (barSummaryPillEl) {
                barSummaryPillEl.innerHTML = '<span>Total: <strong class="text-dark">' + total.toLocaleString('es-MX') + '</strong></span>';
            }

            if (!barSummaryCardsEl) return;

            const cards = [
                { idx: 0, label: 'Enviados', value: enviados, color: '#3b82f6' },
                { idx: 1, label: 'Leídos', value: leidos, color: '#10b981' },
                { idx: 2, label: 'Contestados', value: contestados, color: '#8b5cf6' },
                { idx: 3, label: 'Con error', value: errores, color: '#ef4444' }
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

        function renderDonutLegend(donut) {
            if (!donutLegendEl) return;
            const items = [
                { label: 'Enviados / Entregados', value: Number(donut.enviados || 0), color: '#3b82f6' },
                { label: 'Leídos', value: Number(donut.leidos || 0), color: '#10b981' },
                { label: 'Contestados', value: Number(donut.contestados || 0), color: '#8b5cf6' },
                { label: 'Con error', value: Number(donut.errores || 0), color: '#ef4444' },
                { label: 'En cola / Pendientes', value: Number(donut.pendientes || 0), color: '#f59e0b' }
            ];
            const total = items.reduce((a, b) => a + b.value, 0);

            donutLegendEl.innerHTML = items.map(it => {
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
            if (donutPeriodLabelEl) donutPeriodLabelEl.textContent = payload.donut_period_label || '';
            if (rangeLabelEl && payload.nav_label) rangeLabelEl.textContent = payload.nav_label;

            if (barChart) {
                barChart.data.labels = payload.labels || [];
                barChart.data.datasets[0].data = payload.enviados || [];
                barChart.data.datasets[1].data = payload.leidos || [];
                barChart.data.datasets[2].data = payload.contestados || [];
                barChart.data.datasets[3].data = payload.errores || [];
                barChart.options.scales.x.stacked = state.stacked;
                barChart.options.scales.y.stacked = state.stacked;
                barChart.update();
            }

            renderBarSummary(payload);

            const donut = payload.donut || { enviados: 0, leidos: 0, contestados: 0, errores: 0, pendientes: 0 };
            const totalDonut = Number(donut.enviados || 0)
                + Number(donut.leidos || 0)
                + Number(donut.contestados || 0)
                + Number(donut.errores || 0)
                + Number(donut.pendientes || 0);

            if (donutChart) {
                donutChart.data.datasets[0].data = [
                    Number(donut.enviados || 0),
                    Number(donut.leidos || 0),
                    Number(donut.contestados || 0),
                    Number(donut.errores || 0),
                    Number(donut.pendientes || 0)
                ];
                donutChart.options.plugins.dashCenterText.total = totalDonut;
                donutChart.update();
            }

            if (donutCtx && donutEmptyEl) {
                donutCtx.style.opacity = totalDonut > 0 ? '1' : '0';
                donutEmptyEl.style.display = totalDonut > 0 ? 'none' : 'flex';
            }

            renderDonutLegend(donut);
            updateTabsUI();
        }

        let loaderTimer = null;
        function setLoading(isLoading) {
            clearTimeout(loaderTimer);
            if (isLoading) {
                loaderTimer = setTimeout(() => {
                    if (barLoaderEl) barLoaderEl.classList.add('visible');
                    if (donutLoaderEl) donutLoaderEl.classList.add('visible');
                }, 140);
            } else {
                if (barLoaderEl) barLoaderEl.classList.remove('visible');
                if (donutLoaderEl) donutLoaderEl.classList.remove('visible');
            }
        }

        function fetchChartData() {
            updateTabsUI();
            setLoading(true);

            const activeOffset = state.period === '7d'
                ? state.offset7d
                : (state.period === '6m' ? state.offset6m : 0);

            const params = new URLSearchParams({
                scope: 'campaigns',
                period: state.period,
                month: state.month,
                year: String(state.year),
                offset: String(activeOffset)
            });
            if (state.campaignTypeId) params.append('campaign_type_id', state.campaignTypeId);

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
                .catch(err => console.error('Error cargando gráfica de campañas:', err))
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

        document.getElementById('campPrevRange')?.addEventListener('click', () => stepRange(-1));
        document.getElementById('campNextRange')?.addEventListener('click', () => stepRange(1));
        rangeLabelEl?.addEventListener('click', function () {
            let changed = false;
            if (state.period === '7d' && state.offset7d !== 0) { state.offset7d = 0; changed = true; }
            else if (state.period === 'month' && state.month !== currentMonth) { state.month = currentMonth; changed = true; }
            else if (state.period === '6m' && state.offset6m !== 0) { state.offset6m = 0; changed = true; }
            else if (state.period === '12m' && state.year !== currentYear) { state.year = currentYear; changed = true; }
            if (changed) fetchChartData();
        });

        typeSelectEl?.addEventListener('change', function () {
            state.campaignTypeId = this.value;
            fetchChartData();
        });

        stackBtnEl?.addEventListener('click', function () {
            state.stacked = !state.stacked;
            updateStackButtonUI();
            if (barChart) {
                barChart.options.scales.x.stacked = state.stacked;
                barChart.options.scales.y.stacked = state.stacked;
                barChart.update();
            }
        });

        campaignChartsBridge = {
            getParams() {
                const activeOffset = state.period === '7d'
                    ? state.offset7d
                    : (state.period === '6m' ? state.offset6m : 0);

                const params = new URLSearchParams({
                    period: state.period,
                    month: state.month,
                    year: String(state.year),
                    offset: String(activeOffset)
                });
                if (state.campaignTypeId) {
                    params.append('campaign_type_id', state.campaignTypeId);
                }
                return params;
            },
            applyData(payload) {
                applyChartData(payload);
            }
        };

        applyChartData(initialData);
    })();

    // =========================================================
    // AUTO-ACTUALIZACIÓN EN VIVO DE CAMPAÑAS (PLAY / PAUSA)
    // =========================================================
    (function initCampaignsLiveRefresh() {
        const toggleBtn = document.getElementById('dashCampLiveToggle');
        const toggleIcon = document.getElementById('dashCampLiveIcon');
        const toggleLabel = document.getElementById('dashCampLiveLabel');
        const refreshNowBtn = document.getElementById('dashCampRefreshNow');
        const refreshNowIcon = document.getElementById('dashCampRefreshIcon');
        const updatedEl = document.getElementById('dashCampLiveUpdated');

        if (!toggleBtn || !campaignsLiveEndpoint) return;

        const INTERVAL_MS = 20000;        // 20 segundos
        const MAX_DURATION_MS = 1800000;  // 30 minutos de seguridad

        let isPlaying = false;
        let isFetching = false;
        let timerId = null;
        let startedAt = 0;

        function fmtNum(val) {
            return Number(val || 0).toLocaleString('es-MX');
        }

        function updateTrendPill(el, val) {
            const n = Number(val || 0);
            el.classList.remove('up', 'down', 'flat');
            if (n > 0) {
                el.classList.add('up');
                el.textContent = '↑ ' + Math.abs(n) + '%';
            } else if (n < 0) {
                el.classList.add('down');
                el.textContent = '↓ ' + Math.abs(n) + '%';
            } else {
                el.classList.add('flat');
                el.textContent = '• 0%';
            }
        }

        function applyLivePayload(payload) {
            const stats = payload.stats || {};

            // 1. Actualizar KPIs y cabecera de acordeón
            document.querySelectorAll('[data-camp-kpi]').forEach(el => {
                const key = el.dataset.campKpi;
                if (key && Object.prototype.hasOwnProperty.call(stats, key)) {
                    const isPct = key === 'lectura_pct' || key === 'respuesta_pct';
                    el.textContent = isPct ? String(stats[key] ?? 0) : fmtNum(stats[key]);
                }
            });

            document.querySelectorAll('[data-camp-trend]').forEach(el => {
                const key = el.dataset.campTrend;
                if (key && Object.prototype.hasOwnProperty.call(stats, key)) {
                    updateTrendPill(el, stats[key]);
                }
            });

            // 2. Actualizar filas existentes de Últimas 10 Campañas (PC y Móvil) sin tocar checkboxes
            const list = Array.isArray(payload.recent_campaigns) ? payload.recent_campaigns : [];
            const responsesMap = payload.responses || {};

            list.forEach(camp => {
                const rowEls = document.querySelectorAll('[data-camp-row-id="' + camp.id + '"]');
                if (!rowEls.length) return;

                const respItems = Array.isArray(responsesMap[camp.id]) ? responsesMap[camp.id] : [];
                const respHtml = respItems.map(r =>
                    '<span class="wp-resp-pill"><span>' + escapeHtml(r.respuesta) + '</span><strong>' + fmtNum(r.total) + '</strong></span>'
                ).join('');

                rowEls.forEach(rowEl => {
                    const sendToEl = rowEl.querySelector('[data-camp-field="send_to"]');
                    if (sendToEl) sendToEl.textContent = fmtNum(camp.send_to);

                    const sendedEl = rowEl.querySelector('[data-camp-field="sended_to"]');
                    if (sendedEl) sendedEl.textContent = fmtNum(camp.sended_to);

                    const readEl = rowEl.querySelector('[data-camp-field="read_by"]');
                    if (readEl) readEl.textContent = fmtNum(camp.read_by);

                    const respCountEl = rowEl.querySelector('[data-camp-field="contestado_por"]');
                    if (respCountEl) respCountEl.textContent = fmtNum(camp.contestado_por);

                    const errCell = rowEl.querySelector('[data-camp-field="con_error_cell"]');
                    if (errCell) {
                        errCell.innerHTML = Number(camp.con_error || 0) > 0
                            ? '<span class="badge badge-danger">' + fmtNum(camp.con_error) + '</span>'
                            : '<span class="text-muted">0</span>';
                    }

                    const errMob = rowEl.querySelector('[data-camp-field="con_error_mobile"]');
                    if (errMob) {
                        if (Number(camp.con_error || 0) > 0) {
                            errMob.textContent = 'Err: ' + fmtNum(camp.con_error);
                            errMob.style.display = '';
                        } else {
                            errMob.style.display = 'none';
                        }
                    }

                    const queueBadge = rowEl.querySelector('[data-camp-field="sending_to_badge"]');
                    if (queueBadge) {
                        if (Number(camp.sending_to || 0) > 0) {
                            queueBadge.textContent = fmtNum(camp.sending_to) + ' en cola';
                            queueBadge.style.display = '';
                        } else {
                            queueBadge.style.display = 'none';
                        }
                    }

                    const respWrap = rowEl.querySelector('[data-camp-field="responses"]');
                    if (respWrap) {
                        respWrap.innerHTML = respHtml;
                        respWrap.style.display = respItems.length > 0 ? '' : 'none';
                    }
                });
            });

            // 3. Actualizar gráficas de barras y dona respetando los filtros activos
            if (payload.chart && campaignChartsBridge && typeof campaignChartsBridge.applyData === 'function') {
                campaignChartsBridge.applyData(payload.chart);
            }

            if (updatedEl && payload.updated_at) {
                updatedEl.textContent = 'Act: ' + payload.updated_at;
                updatedEl.style.display = 'inline';
            }
        }

        function setToggleUI() {
            toggleBtn.classList.toggle('is-playing', isPlaying);
            if (toggleIcon) {
                toggleIcon.className = isPlaying ? 'bi bi-pause-fill' : 'bi bi-play-fill';
            }
            if (toggleLabel) {
                toggleLabel.textContent = isPlaying ? 'En vivo (20s)' : 'Auto-actualizar';
            }
        }

        function stopLive(reasonText) {
            isPlaying = false;
            if (timerId) {
                clearInterval(timerId);
                timerId = null;
            }
            setToggleUI();
            if (reasonText && updatedEl) {
                updatedEl.textContent = reasonText;
                updatedEl.style.display = 'inline';
            }
        }

        function fetchLiveNow() {
            if (isFetching) return;
            isFetching = true;

            if (refreshNowBtn) refreshNowBtn.disabled = true;
            if (refreshNowIcon) refreshNowIcon.style.opacity = '0.5';

            const queryStr = (campaignChartsBridge && typeof campaignChartsBridge.getParams === 'function')
                ? ('?' + campaignChartsBridge.getParams().toString())
                : '';

            fetch(campaignsLiveEndpoint + queryStr, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
                .then(res => {
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    return res.json();
                })
                .then(json => {
                    if (json && json.status && json.data) {
                        applyLivePayload(json.data);
                    }
                })
                .catch(err => console.error('Error actualizando campañas en vivo:', err))
                .finally(() => {
                    isFetching = false;
                    if (refreshNowBtn) refreshNowBtn.disabled = false;
                    if (refreshNowIcon) refreshNowIcon.style.opacity = '1';
                });
        }

        function startLive() {
            isPlaying = true;
            startedAt = Date.now();
            setToggleUI();
            fetchLiveNow();

            if (timerId) clearInterval(timerId);
            timerId = setInterval(() => {
                if (!isPlaying) return;
                if (document.hidden) return;
                if ((Date.now() - startedAt) >= MAX_DURATION_MS) {
                    stopLive('Pausado (30 min)');
                    return;
                }
                fetchLiveNow();
            }, INTERVAL_MS);
        }

        toggleBtn.addEventListener('click', function () {
            if (isPlaying) {
                stopLive();
            } else {
                startLive();
            }
        });

        refreshNowBtn?.addEventListener('click', function () {
            fetchLiveNow();
        });

        document.addEventListener('visibilitychange', function () {
            if (!document.hidden && isPlaying) {
                if ((Date.now() - startedAt) >= MAX_DURATION_MS) {
                    stopLive('Pausado (30 min)');
                } else {
                    fetchLiveNow();
                }
            }
        });
    })();

    // =========================================================
    // REPORTE MÚLTIPLE DE CAMPAÑAS (ÚLTIMAS 10 + DESPLEGABLE ANTERIORES)
    // =========================================================
    (function initMultiCampaignReport() {
        const form = document.getElementById('dashMultiReportForm');
        const hiddenContainer = document.getElementById('dashMultiHiddenInputs');
        const countEl = document.getElementById('dashSelectedCampCount');
        const selectAllCheckbox = document.getElementById('dashSelectAllRecentCamps');
        const rowCheckboxes = document.querySelectorAll('.dash-camp-checkbox');
        const olderSelect = document.getElementById('dashOlderCampSelect');
        const addOlderBtn = document.getElementById('dashAddOlderCampBtn');
        const olderChipsContainer = document.getElementById('dashOlderCampChips');

        if (!form || !hiddenContainer) return;

        const selectedOlder = new Map();

        function getSelectedIds() {
            const ids = new Set();
            rowCheckboxes.forEach(cb => {
                if (cb.checked) {
                    ids.add(String(cb.value));
                }
            });
            selectedOlder.forEach((_, id) => ids.add(String(id)));
            return Array.from(ids);
        }

        function renderOlderChips() {
            if (!olderChipsContainer) return;
            if (selectedOlder.size === 0) {
                olderChipsContainer.style.display = 'none';
                olderChipsContainer.innerHTML = '';
                return;
            }

            let html = '';
            selectedOlder.forEach((label, id) => {
                html += '<span class="wp-older-chip">' +
                    '<span>' + escapeHtml(label) + '</span>' +
                    '<button type="button" data-remove-older="' + escapeHtml(id) + '" title="Quitar campaña">&times;</button>' +
                '</span>';
            });
            olderChipsContainer.innerHTML = html;
            olderChipsContainer.style.display = 'flex';
        }

        function syncSelectionUI() {
            const ids = getSelectedIds();
            if (countEl) {
                countEl.textContent = String(ids.length);
            }

            if (selectAllCheckbox) {
                const uniqueRecentIds = new Set();
                const checkedRecentIds = new Set();
                rowCheckboxes.forEach(cb => {
                    uniqueRecentIds.add(String(cb.value));
                    if (cb.checked) checkedRecentIds.add(String(cb.value));
                });
                selectAllCheckbox.checked = uniqueRecentIds.size > 0 && checkedRecentIds.size === uniqueRecentIds.size;
                selectAllCheckbox.indeterminate = checkedRecentIds.size > 0 && checkedRecentIds.size < uniqueRecentIds.size;
            }
        }

        rowCheckboxes.forEach(cb => {
            cb.addEventListener('change', function () {
                const val = String(this.value);
                const checked = this.checked;
                // Mantener sincronizados los checkboxes de vista PC y móvil
                rowCheckboxes.forEach(other => {
                    if (String(other.value) === val) {
                        other.checked = checked;
                    }
                });
                syncSelectionUI();
            });
        });

        selectAllCheckbox?.addEventListener('change', function () {
            const checked = this.checked;
            rowCheckboxes.forEach(cb => {
                cb.checked = checked;
            });
            syncSelectionUI();
        });

        addOlderBtn?.addEventListener('click', function () {
            if (!olderSelect || !olderSelect.value) return;
            const id = String(olderSelect.value);
            const opt = olderSelect.options[olderSelect.selectedIndex];
            const label = opt ? (opt.dataset.name || opt.textContent.trim()) : ('Campaña #' + id);

            selectedOlder.set(id, label);
            olderSelect.value = '';
            renderOlderChips();
            syncSelectionUI();
        });

        olderChipsContainer?.addEventListener('click', function (e) {
            const btn = e.target.closest('[data-remove-older]');
            if (!btn) return;
            const id = String(btn.dataset.removeOlder);
            selectedOlder.delete(id);
            renderOlderChips();
            syncSelectionUI();
        });

        form.addEventListener('submit', function (e) {
            const ids = getSelectedIds();
            if (ids.length === 0) {
                e.preventDefault();
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Sin campañas seleccionadas',
                        text: 'Selecciona al menos una campaña de la tabla o del desplegable de campañas anteriores.'
                    });
                } else {
                    alert('Selecciona al menos una campaña para descargar el reporte múltiple.');
                }
                return;
            }

            hiddenContainer.innerHTML = '';
            ids.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'campaigns[]';
                input.value = id;
                hiddenContainer.appendChild(input);
            });
        });

        syncSelectionUI();
    })();
    @endif

    @if($bothActive)
    // =========================================================
    // CONTROL DE ACORDEONES + SELECTOR RÁPIDO (SOLO SI AMBOS ESTÁN ACTIVOS)
    // =========================================================
    (function initModuleAccordions() {
        const storageKey = 'wpbox_dash_panel_state_v2';
        const toggleCitas = document.getElementById('wpAccToggleCitas');
        const bodyCitas = document.getElementById('wpAccBodyCitas');
        const labelCitas = document.getElementById('wpAccLabelCitas');

        const toggleCamp = document.getElementById('wpAccToggleCampaigns');
        const bodyCamp = document.getElementById('wpAccBodyCampaigns');
        const labelCamp = document.getElementById('wpAccLabelCampaigns');

        const viewButtons = document.querySelectorAll('#wpModuleViewTabs .wp-seg-btn');

        const panelState = { citas: true, campaigns: true };

        try {
            const saved = JSON.parse(localStorage.getItem(storageKey) || 'null');
            if (saved && typeof saved.citas === 'boolean' && typeof saved.campaigns === 'boolean') {
                panelState.citas = saved.citas;
                panelState.campaigns = saved.campaigns;
            }
        } catch (e) {}

        function saveState() {
            try {
                localStorage.setItem(storageKey, JSON.stringify(panelState));
            } catch (e) {}
        }

        function syncUI() {
            if (toggleCitas && bodyCitas) {
                toggleCitas.classList.toggle('is-collapsed', !panelState.citas);
                bodyCitas.classList.toggle('is-collapsed', !panelState.citas);
                toggleCitas.setAttribute('aria-expanded', String(panelState.citas));
                if (labelCitas) labelCitas.textContent = panelState.citas ? 'Ocultar' : 'Mostrar';
            }
            if (toggleCamp && bodyCamp) {
                toggleCamp.classList.toggle('is-collapsed', !panelState.campaigns);
                bodyCamp.classList.toggle('is-collapsed', !panelState.campaigns);
                toggleCamp.setAttribute('aria-expanded', String(panelState.campaigns));
                if (labelCamp) labelCamp.textContent = panelState.campaigns ? 'Ocultar' : 'Mostrar';
            }

            let activeView = '';
            if (panelState.citas && panelState.campaigns) activeView = 'both';
            else if (panelState.citas && !panelState.campaigns) activeView = 'citas';
            else if (!panelState.citas && panelState.campaigns) activeView = 'campaigns';

            viewButtons.forEach(btn => {
                btn.classList.toggle('active', btn.dataset.view === activeView);
            });

            if (panelState.citas) resizeGroupCharts('citas');
            if (panelState.campaigns) resizeGroupCharts('campaigns');
        }

        toggleCitas?.addEventListener('click', function () {
            panelState.citas = !panelState.citas;
            saveState();
            syncUI();
        });

        toggleCamp?.addEventListener('click', function () {
            panelState.campaigns = !panelState.campaigns;
            saveState();
            syncUI();
        });

        viewButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                const view = this.dataset.view;
                if (view === 'both') {
                    panelState.citas = true;
                    panelState.campaigns = true;
                } else if (view === 'citas') {
                    panelState.citas = true;
                    panelState.campaigns = false;
                } else if (view === 'campaigns') {
                    panelState.citas = false;
                    panelState.campaigns = true;
                }
                saveState();
                syncUI();
            });
        });

        syncUI();
    })();
    @endif
});
</script>
@endif
@endhasrole