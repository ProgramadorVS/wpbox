@extends('general.index', $setup)

@section('head')
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    :root {
        --ap-primary: #00a884;
        --ap-primary-dark: #008f6f;
        --ap-slate: #0f172a;
        --ap-border: #e2e8f0;
    }

    .card-body {
        flex: 1 1 auto;
        padding: 1.1rem;
    }

    /* En PC, los acordeones son transparentes y conservan el layout original */
    @media (min-width: 768px) {
        .ap-kpi-acc {
            border: none;
            border-radius: 0;
            background: transparent;
            overflow: visible;
            margin-bottom: 14px;
        }
        .ap-kpi-acc > .mapp-acc-trigger {
            display: none !important;
        }
        .ap-kpi-acc > .mapp-acc-panel {
            display: block !important;
            padding: 0 !important;
            border-top: none !important;
            background: transparent !important;
        }

        .ap-filters-acc-col,
        .ap-filters-acc,
        .ap-filters-acc > .mapp-acc-panel,
        .ap-filters-acc-row {
            display: contents !important;
        }
        .ap-filters-acc > .mapp-acc-trigger {
            display: none !important;
        }

        .ap-wa-acc {
            border: 1px solid var(--ap-border);
            border-radius: 12px;
            background: #ffffff;
        }
        .ap-wa-acc > .mapp-acc-trigger {
            display: none !important;
        }
        .ap-wa-acc > .mapp-acc-panel {
            display: block !important;
            padding: 14px 16px !important;
            border-top: none !important;
        }
    }

    /* Chips resumen superiores */
    .ap-kpi-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 14px;
    }

    .ap-kpi-chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.78rem;
        font-weight: 700;
        border: 1px solid var(--ap-border);
        background: #ffffff;
        color: #334155;
    }

    .ap-kpi-chip.total { background: #f8fafc; border-color: #cbd5e1; color: #0f172a; }
    .ap-kpi-chip.agendada { background: #eff6ff; border-color: #bfdbfe; color: #1e3a8a; }
    .ap-kpi-chip.confirmada { background: #ecfdf5; border-color: #a7f3d0; color: #065f46; }
    .ap-kpi-chip.cancelada { background: #fef2f2; border-color: #fecaca; color: #991b1b; }

    /* Tarjeta de filtros */
    .ap-filter-card {
        background: #f8fafc;
        border: 1px solid var(--ap-border);
        border-radius: 14px;
        padding: 14px 16px;
        margin-bottom: 16px;
    }

    .ap-filter-label {
        display: block;
        font-size: 0.7rem;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 4px;
    }

    .ap-input,
    .ap-select {
        width: 100%;
        height: 40px;
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        background-color: #ffffff !important;
        color: #0f172a !important;
        font-size: 0.84rem !important;
        font-weight: 600 !important;
        padding: 6px 12px !important;
        transition: border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .ap-select {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%2364748b' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 0.7rem center;
        background-size: 13px 10px;
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        padding-right: 2rem !important;
    }

    .ap-input:focus,
    .ap-select:focus {
        border-color: var(--ap-primary) !important;
        box-shadow: 0 0 0 3px rgba(0, 168, 132, 0.15) !important;
        outline: none;
    }

    .ap-search-wrap {
        position: relative;
        width: 100%;
    }

    .ap-search-wrap .ap-input {
        padding-left: 34px !important;
    }

    .ap-search-icon {
        position: absolute;
        left: 11px;
        top: 50%;
        transform: translateY(-50%);
        color: #64748b;
        font-size: 0.92rem;
        pointer-events: none;
    }

    .ap-btn-clear {
        height: 40px;
        width: 100%;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        font-size: 0.82rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .ap-btn-clear:hover {
        background: #f1f5f9;
        color: #0f172a;
        border-color: #94a3b8;
    }

    /* Tabla moderna PC */
    .ap-table-wrap {
        border: 1px solid var(--ap-border);
        border-radius: 14px;
        overflow: hidden;
        background: #ffffff;
    }

    .ap-table {
        width: 100%;
        margin-bottom: 0;
        border-collapse: collapse;
    }

    .ap-table thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 12px 13px;
        border-bottom: 1px solid var(--ap-border);
        white-space: nowrap;
    }

    .ap-table tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: background-color 0.15s ease;
    }

    .ap-table tbody tr:last-child {
        border-bottom: none;
    }

    .ap-table tbody tr:hover {
        background-color: #f8fafc;
    }

    .ap-table tbody td {
        padding: 11px 13px;
        vertical-align: middle;
        font-size: 0.85rem;
        color: #1e293b;
    }

    .ap-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: linear-gradient(135deg, #00a884 0%, #10b981 100%);
        color: #ffffff;
        font-weight: 700;
        font-size: 0.76rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .ap-name-link {
        font-weight: 700;
        color: #0f172a;
        text-decoration: none !important;
        cursor: pointer;
        display: block;
        line-height: 1.25;
    }

    .ap-name-link:hover {
        color: var(--ap-primary);
    }

    .ap-sub-meta {
        font-size: 0.74rem;
        color: #64748b;
        margin-top: 2px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
    }

    .ap-note-snippet {
        font-size: 0.73rem;
        color: #475569;
        background: #f8fafc;
        border-left: 2.5px solid #cbd5e1;
        padding: 2px 7px;
        border-radius: 0 5px 5px 0;
        margin-top: 4px;
        max-width: 280px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Badges pastel consistentes con el Calendario */
    .ap-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 9px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 700;
        border: 1px solid transparent;
        white-space: nowrap;
    }

    .ap-badge.tipo-1 { background: #eff6ff; border-color: #bfdbfe; color: #1e3a8a; }
    .ap-badge.tipo-2 { background: #f5f3ff; border-color: #ddd6fe; color: #4c1d95; }
    .ap-badge.tipo-3 { background: #fdf4ff; border-color: #f5d0fe; color: #701a75; }
    .ap-badge.tipo-4 { background: #f0fdfa; border-color: #99f6e4; color: #115e59; }

    .ap-badge.st-agendada { background: #eff6ff; border-color: #bfdbfe; color: #1e3a8a; }
    .ap-badge.st-primera { background: #fefce8; border-color: #fde047; color: #854d0e; }
    .ap-badge.st-confirmada { background: #ecfdf5; border-color: #a7f3d0; color: #065f46; }
    .ap-badge.st-cancelada { background: #fef2f2; border-color: #fecaca; color: #991b1b; }

    .ap-badge.asiste-si { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
    .ap-badge.asiste-no { background: #f1f5f9; border-color: #cbd5e1; color: #64748b; }

    .ap-badge.orig-ia { background: #f5f3ff; border-color: #ddd6fe; color: #5b21b6; }
    .ap-badge.orig-web { background: #ecfeff; border-color: #a5f3fc; color: #0e7490; }
    .ap-badge.orig-cons { background: #f1f5f9; border-color: #cbd5e1; color: #334155; }

    .ap-wa-stack {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .ap-wa-row {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 0.72rem;
        color: #64748b;
        white-space: nowrap;
    }

    .whatsapp-green {
        color: #25D366;
    }

    .ap-icon-btn {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #475569;
        cursor: pointer;
        transition: all 0.15s ease;
        padding: 0;
    }

    .ap-icon-btn:hover {
        background: #eff6ff;
        border-color: #bfdbfe;
        color: #2563eb;
        transform: translateY(-1px);
    }

    /* Lista Táctil Móvil estilo App Nativa */
    .ap-mobile-list {
        border: 1px solid var(--ap-border);
        border-radius: 14px;
        overflow: hidden;
        background: #ffffff;
    }

    .ap-mobile-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 11px;
        padding: 12px 12px;
        border-bottom: 1px solid #e2e8f0;
        background: #ffffff;
        cursor: pointer;
        -webkit-tap-highlight-color: rgba(0, 168, 132, 0.12);
    }

    .ap-mobile-item:last-child {
        border-bottom: none;
    }

    .ap-mobile-item:active {
        background: #f1f5f9;
    }

    .ap-mobile-title {
        font-size: 0.88rem;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.25;
        word-break: break-word;
    }

    .ap-mobile-meta {
        font-size: 0.74rem;
        color: #64748b;
        margin-top: 3px;
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        align-items: center;
    }

    .ap-mobile-arrow {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: #f1f5f9;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 0.82rem;
    }

    .ap-pagination-wrap {
        margin-top: 18px;
        display: flex;
        justify-content: flex-end;
    }

    /* Modal / Ficha de Detalle de Cita (PC y Móvil) */
    .ap-detail-overlay {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 1060;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(3px);
        overflow-y: auto;
        padding: 20px;
    }

    .ap-detail-overlay.open {
        display: flex;
        align-items: flex-start;
        justify-content: center;
    }

    .ap-detail-sheet {
        background: #f8fafc;
        width: 100%;
        max-width: 600px;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.3);
        margin: auto 0;
        display: flex;
        flex-direction: column;
        max-height: 92vh;
    }

    .ap-detail-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        color: #ffffff;
        padding: 14px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 3px solid var(--ap-primary);
        flex-shrink: 0;
    }

    .ap-detail-header h4 {
        margin: 0;
        color: #ffffff;
        font-size: 1.02rem;
        font-weight: 700;
    }

    .ap-detail-back-btn {
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.25);
        color: #ffffff;
        border-radius: 8px;
        padding: 5px 12px;
        font-size: 0.82rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .ap-detail-back-btn:hover {
        background: rgba(255, 255, 255, 0.24);
    }

    .ap-detail-body {
        padding: 16px 18px;
        overflow-y: auto;
        flex: 1;
    }

    .ap-info-panel {
        background: #ffffff;
        border: 1px solid var(--ap-border);
        border-radius: 12px;
        padding: 14px 16px;
        margin-bottom: 14px;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
    }

    .ap-field-block {
        padding: 7px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .ap-field-block:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .ap-field-label {
        font-size: 0.74rem;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 2px;
    }

    .ap-field-value {
        font-size: 0.9rem;
        font-weight: 600;
        color: #0f172a;
        word-break: break-word;
    }

    /* =========================================================
       EXPERIENCIA APP NATIVA EN MÓVIL (< 768px) — PC INTACTO
       ========================================================= */
    @media (max-width: 767.98px) {
        /* 1. Acordeón de Resumen + Exportar Excel */
        .ap-kpi-wrap {
            padding: 10px 12px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }
        .ap-kpi-acc {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #ffffff;
            margin-bottom: 0;
        }
        .ap-kpi-acc > .mapp-acc-trigger {
            display: flex;
            padding: 9px 12px;
            font-size: 0.76rem;
            background: #f8fafc;
        }
        .ap-kpi-acc > .mapp-acc-panel {
            padding: 10px;
            background: #ffffff;
        }
        .ap-kpi-mini-dots {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-left: 6px;
            font-size: 0.68rem;
            font-weight: 800;
        }
        .ap-kpi-mini-pill {
            padding: 1px 6px;
            border-radius: 999px;
            line-height: 1.3;
        }
        .ap-kpi-chip {
            flex: 1 1 calc(50% - 8px);
            justify-content: center;
            font-size: 0.73rem;
            padding: 6px 8px;
        }
        .ap-excel-btn {
            width: 100%;
            min-height: 38px;
        }

        /* 2. Buscador rápido + Acordeón de Filtros avanzados */
        .ap-filter-card {
            border: none;
            border-bottom: 1px solid #e2e8f0;
            border-radius: 0;
            padding: 10px 12px;
            margin-bottom: 0;
            background: #f8fafc;
        }
        .ap-filter-card label[for="contact-filter"] {
            display: none !important;
        }
        .ap-filters-acc-col {
            margin-top: 2px;
        }
        .ap-filters-acc {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #ffffff;
        }
        .ap-filters-acc > .mapp-acc-trigger {
            display: flex;
            padding: 9px 12px;
            font-size: 0.75rem;
            background: #ffffff;
        }
        .ap-filters-acc > .mapp-acc-panel {
            padding: 10px 10px 8px 10px;
            background: #ffffff;
        }
        .ap-filter-badge {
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
        .ap-input,
        .ap-select {
            height: 38px;
            font-size: 0.8rem !important;
        }

        /* 3. Lista móvil de borde a borde */
        .ap-mobile-list {
            border: none;
            border-radius: 0;
            border-bottom: 1px solid #e2e8f0;
        }
        .ap-avatar-sm {
            width: 38px;
            height: 38px;
            font-size: 0.78rem;
        }
        .ap-empty-state {
            border: none !important;
            border-radius: 0 !important;
        }
        .ap-pagination-wrap {
            justify-content: center;
            padding: 12px 10px 18px 10px;
            margin-top: 0;
            background: #ffffff;
        }

        /* 4. Ficha detalle pantalla completa nativa + acordeón WhatsApp */
        .ap-detail-overlay {
            padding: 0;
            overflow: hidden;
        }
        .ap-detail-sheet {
            max-width: 100%;
            height: 100%;
            height: 100dvh;
            max-height: 100%;
            max-height: 100dvh;
            border-radius: 0;
        }
        .ap-detail-body {
            min-height: 0;
            padding: 12px;
            -webkit-overflow-scrolling: touch;
        }
        .ap-wa-acc .ap-wa-desktop-title {
            display: none;
        }
        .ap-wa-acc > .mapp-acc-trigger {
            display: flex;
            padding: 11px 14px;
            font-size: 0.78rem;
            background: #f1f5f9;
        }
        .ap-wa-acc > .mapp-acc-panel {
            padding: 10px 14px;
        }
    }
</style>
@endsection

@section('cardbody')
    <livewire:appointments.appointment-list />

    <script>
        document.body.classList.add('mapp-edge');
    </script>
@endsection