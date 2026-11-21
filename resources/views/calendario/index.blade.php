@extends('general.index', $setup)
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet" />

@section('head')
<style>
    :root {
        --cal-primary: #00a884;
        --cal-primary-dark: #008f6f;
        --cal-slate: #0f172a;
        --cal-border: #e2e8f0;
        --cal-bg-soft: #f8fafc;
    }

    /* Barra superior: Selector de Doctor + Leyenda de Colores */
    .cal-top-bar {
        background: #ffffff;
        border: 1px solid var(--cal-border);
        border-radius: 14px;
        padding: 14px 20px;
        margin-bottom: 16px;
        box-shadow: 0 4px 15px rgba(15, 23, 42, 0.04);
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }

    .cal-doctor-box {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 280px;
        flex: 1;
        max-width: 440px;
    }

    .cal-doctor-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background: rgba(0, 168, 132, 0.12);
        color: var(--cal-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        flex-shrink: 0;
    }

    .cal-doctor-select {
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        padding: 8px 14px !important;
        font-weight: 600 !important;
        color: #1e293b !important;
        background-color: #f8fafc !important;
        font-size: 0.9rem !important;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .cal-doctor-select:focus {
        background-color: #ffffff !important;
        border-color: var(--cal-primary) !important;
        box-shadow: 0 0 0 3px rgba(0, 168, 132, 0.15) !important;
        outline: none;
    }

    /* Leyenda de Estatus y Vacunas */
    .cal-legend {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }

    .cal-legend-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 11px;
        border-radius: 20px;
        font-size: 0.73rem;
        font-weight: 700;
        user-select: none;
        border: 1px solid transparent;
    }

    .cal-legend-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        display: inline-block;
        flex-shrink: 0;
    }

    /* Contenedor principal del Calendario */
    .calendar-container {
        background-color: #ffffff;
        padding: 20px;
        border-radius: 16px;
        border: 1px solid var(--cal-border);
        box-shadow: 0 8px 28px rgba(15, 23, 42, 0.05);
    }

    #calendar {
        margin-top: 4px;
        font-family: inherit;
    }

    /* Toolbar de FullCalendar estilo SaaS Moderno */
    .fc .fc-toolbar.fc-header-toolbar {
        margin-bottom: 1.25rem !important;
        gap: 12px;
    }

    .fc .fc-toolbar-title {
        font-size: 1.45rem !important;
        font-weight: 800 !important;
        color: #0f172a !important;
        text-transform: capitalize;
        letter-spacing: -0.02em;
    }

    /* Botones de navegación (< > Hoy) */
    .fc .fc-button-primary {
        background-color: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        color: #334155 !important;
        font-weight: 600 !important;
        font-size: 0.84rem !important;
        padding: 7px 14px !important;
        border-radius: 9px !important;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04) !important;
        transition: all 0.15s ease !important;
        text-transform: capitalize;
    }

    .fc .fc-button-primary:hover {
        background-color: #f1f5f9 !important;
        border-color: #94a3b8 !important;
        color: #0f172a !important;
        transform: translateY(-1px);
    }

    .fc .fc-today-button {
        background-color: #ecfdf5 !important;
        border-color: #6ee7b7 !important;
        color: #047857 !important;
        font-weight: 700 !important;
    }

    .fc .fc-today-button:disabled {
        background-color: #f1f5f9 !important;
        border-color: #e2e8f0 !important;
        color: #94a3b8 !important;
        opacity: 0.7;
    }

    /* Segmented Control para Mes | Semana | Día | Agenda */
    .fc-toolbar-chunk:last-child .fc-button-group {
        background: #f1f5f9;
        padding: 4px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        gap: 3px;
    }

    .fc-toolbar-chunk:last-child .fc-button-group .fc-button {
        border: none !important;
        background: transparent !important;
        color: #64748b !important;
        box-shadow: none !important;
        border-radius: 8px !important;
        padding: 6px 14px !important;
        margin: 0 !important;
    }

    .fc-toolbar-chunk:last-child .fc-button-group .fc-button:hover {
        color: #0f172a !important;
        background: rgba(255, 255, 255, 0.5) !important;
        transform: none;
    }

    .fc-toolbar-chunk:last-child .fc-button-group .fc-button.fc-button-active {
        background: #00a884 !important;
        color: #ffffff !important;
        font-weight: 700 !important;
        box-shadow: 0 2px 6px rgba(0, 168, 132, 0.3) !important;
    }

    /* Cabecera de los días de la semana (LUN, MAR, MIÉ...) */
    .fc-theme-standard th {
        background-color: #f8fafc;
        border-color: #e2e8f0 !important;
        padding: 10px 0 !important;
    }

    .fc .fc-col-header-cell-cushion {
        font-size: 0.76rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #475569 !important;
        text-decoration: none !important;
    }

    /* Cuadrícula de celdas y número de día */
    .fc-theme-standard td,
    .fc-theme-standard .fc-scrollgrid {
        border-color: #e2e8f0 !important;
    }

    .fc .fc-daygrid-day-top {
        flex-direction: row !important;
        justify-content: flex-end;
        padding: 6px 8px 2px 8px;
    }

    .fc .fc-daygrid-day-number {
        font-size: 0.82rem;
        font-weight: 700;
        color: #475569 !important;
        text-decoration: none !important;
        width: 28px;
        height: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: background-color 0.15s;
    }

    .fc .fc-daygrid-day-number:hover {
        background-color: #f1f5f9;
    }

    /* =========================================================
       DÍA ACTUAL (HOY) DESTACADO
       ========================================================= */
    .fc .fc-daygrid-day.fc-day-today {
        background-color: rgba(0, 168, 132, 0.05) !important;
        box-shadow: inset 0 0 0 2px #00a884 !important;
    }

    .fc .fc-timegrid-col.fc-day-today {
        background-color: rgba(0, 168, 132, 0.04) !important;
    }

    .fc .fc-day-today .fc-daygrid-day-number {
        background-color: #00a884 !important;
        color: #ffffff !important;
        font-weight: 800 !important;
        box-shadow: 0 3px 8px rgba(0, 168, 132, 0.45);
        transform: scale(1.06);
    }

    /* =========================================================
       CONTENEDOR EXTERNO TRANSPARENTE PARA PÍLDORA TINTADA
       ========================================================= */
    .fc-daygrid-event,
    .fc-daygrid-dot-event,
    .fc-daygrid-block-event,
    .fc-timegrid-event {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
        margin-bottom: 3px !important;
        cursor: pointer;
    }

    .fc-timegrid-event .fc-event-main {
        padding: 0 !important;
        display: flex !important;
        align-items: stretch !important;
        height: 100%;
        overflow: hidden;
    }

    /* Píldora Tintada con Color Pastel Suave + Borde Izquierdo de Acento */
    .fc-custom-pill {
        display: flex;
        align-items: center;
        width: 100%;
        height: 100%;
        overflow: hidden;
        gap: 5px;
        padding: 3px 7px;
        border-radius: 6px;
        transition: transform 0.15s ease, box-shadow 0.15s ease, filter 0.15s ease;
    }

    .fc-daygrid-event:hover .fc-custom-pill,
    .fc-timegrid-event:hover .fc-custom-pill {
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.13);
        filter: brightness(0.97);
        z-index: 15;
    }

    .fc-custom-dot {
        width: 8px;
        height: 8px;
        min-width: 8px;
        border-radius: 50%;
        display: inline-block;
        box-shadow: 0 0 0 1.5px rgba(255, 255, 255, 0.9);
        flex-shrink: 0;
    }

    .fc-custom-time {
        font-weight: 800;
        font-size: 0.72rem;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .fc-custom-title {
        font-weight: 600;
        font-size: 0.73rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Ajustes de rejilla para vistas Semana y Día (TimeGrid) */
    .fc .fc-timegrid-slot {
        height: 2.35rem !important;
        border-bottom: 1px dashed #e2e8f0 !important;
    }

    .fc .fc-timegrid-axis,
    .fc .fc-timegrid-slot-label {
        width: 92px !important;
        min-width: 92px !important;
        max-width: 92px !important;
        vertical-align: middle !important;
        background-color: #f8fafc;
    }

    .fc .fc-timegrid-slot-label-cushion {
        font-size: 0.76rem !important;
        font-weight: 700 !important;
        color: #64748b !important;
        padding: 0 6px !important;
    }

    /* Etiquetas laterales de Vacunas (14:00 Alergoide, 15:00 Acuosa, 16:00 Oral) */
    .divider {
        background-color: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        text-align: center;
        padding: 2px 5px;
        font-weight: 800 !important;
        font-size: 0.68rem !important;
        letter-spacing: 0.02em;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
        display: inline-block;
        width: 80px;
    }

    .vac-short {
        display: none;
    }

    /* =========================================================
       VISTA AGENDA (ListWeek) - Columnas ajustadas sin espacio muerto
       ========================================================= */
    .fc .fc-list-table {
        table-layout: auto !important;
        width: 100% !important;
    }
    .fc-list-event {
        cursor: pointer;
    }
    .fc-list-event .fc-list-event-time {
        width: 1% !important;
        white-space: nowrap !important;
        color: #1e293b !important;
        font-weight: 600 !important;
        font-size: 0.85rem !important;
        vertical-align: middle !important;
    }
    .fc-list-event .fc-list-event-graphic {
        width: 1% !important;
        white-space: nowrap !important;
        padding-left: 6px !important;
        padding-right: 6px !important;
        vertical-align: middle !important;
    }
    .fc-list-event .fc-list-event-title {
        width: 98% !important;
        color: #1e293b !important;
        font-weight: 600 !important;
        font-size: 0.85rem !important;
        vertical-align: middle !important;
        white-space: normal !important;
        word-break: break-word !important;
    }

    /* Ocultar hora en Vacunas:
       - Mes/Semana/Día: oculta el texto de hora
       - Agenda: oculta el texto nativo de hora de forma permanente y muestra el badge vía CSS ::after */
    .hide-time .fc-event-time,
    .hide-time .fc-custom-time {
        display: none !important;
    }
    tr.fc-list-event.hide-time td.fc-list-event-time {
        font-size: 0 !important;
        line-height: 0 !important;
        color: transparent !important;
    }
    tr.fc-list-event.vac-alergoide td.fc-list-event-time::after,
    tr.fc-list-event.vac-acuosa td.fc-list-event-time::after,
    tr.fc-list-event.vac-oral td.fc-list-event-time::after {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 6px;
        font-size: 0.7rem !important;
        font-weight: 800;
        letter-spacing: 0.02em;
        white-space: nowrap;
        line-height: 1.25 !important;
    }
    tr.fc-list-event.vac-alergoide td.fc-list-event-time::after {
        content: 'ALERGOIDE';
        background-color: #f5f3ff;
        border: 1px solid #ddd6fe;
        color: #4c1d95;
    }
    tr.fc-list-event.vac-acuosa td.fc-list-event-time::after {
        content: 'ACUOSA';
        background-color: #fdf4ff;
        border: 1px solid #f5d0fe;
        color: #701a75;
    }
    tr.fc-list-event.vac-oral td.fc-list-event-time::after {
        content: 'ORAL';
        background-color: #f0fdfa;
        border: 1px solid #99f6e4;
        color: #115e59;
    }

    /* Botón "+X más" que abre el Popover */
    .fc .fc-daygrid-more-link {
        display: block;
        text-align: center;
        background: #f1f5f9;
        color: #0f172a !important;
        border: 1px solid #cbd5e1;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 6px;
        margin: 2px 4px 4px 4px;
        text-decoration: none !important;
        transition: all 0.15s ease;
        white-space: nowrap !important;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .fc .fc-daygrid-more-link:hover {
        background: #00a884;
        color: #ffffff !important;
        border-color: #00a884;
        box-shadow: 0 2px 6px rgba(0, 168, 132, 0.25);
    }

    /* Diseño Moderno del Popover de FullCalendar */
    .fc .fc-popover {
        border: none !important;
        border-radius: 14px !important;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.22), 0 0 0 1px rgba(15, 23, 42, 0.06) !important;
        overflow: hidden;
        z-index: 1040 !important;
        min-width: 290px;
        max-width: 350px;
    }

    .fc .fc-popover-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%) !important;
        color: #ffffff !important;
        padding: 10px 14px !important;
        font-weight: 700 !important;
        font-size: 0.85rem !important;
        text-transform: capitalize;
    }

    .fc .fc-popover-close {
        color: #ffffff !important;
        opacity: 0.85;
        font-size: 1.1rem !important;
    }

    .fc .fc-popover-body {
        padding: 10px 12px !important;
        max-height: 340px;
        overflow-y: auto;
        background: #ffffff;
    }

    .fc .fc-popover-body::-webkit-scrollbar {
        width: 6px;
    }

    .fc .fc-popover-body::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 3px;
    }

    /* Botón flotante de Actualizar moderno */
    .refresh-btn {
        position: fixed;
        bottom: 22px;
        right: 22px;
        z-index: 1000;
        background: linear-gradient(135deg, #00a884 0%, #059669 100%) !important;
        color: white;
        border: none !important;
        border-radius: 50px;
        padding: 10px 18px;
        font-size: 0.85rem;
        font-weight: 700;
        box-shadow: 0 6px 20px rgba(0, 168, 132, 0.35);
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
    }

    .refresh-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 168, 132, 0.45);
    }

    .refreshing i {
        animation: rotate 0.8s linear infinite;
    }

    @keyframes rotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    /* Modales de Crear y Editar Cita */
    .modal {
        display: none;
        position: fixed;
        z-index: 1050;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(3px);
        animation: fadeIn 0.2s ease;
    }

    .modal-content {
        background-color: white;
        margin: 35px auto 0 auto;
        padding: 22px;
        border-radius: 16px;
        width: 92%;
        max-width: 520px;
        box-shadow: 0 20px 45px rgba(15, 23, 42, 0.25);
        animation: slideIn 0.25s ease;
        position: relative;
        max-height: calc(85vh + 60px);
        overflow-y: auto;
        border: none;
    }

    /* Modal 2: Detalles de la Cita */
    .modal2 {
        display: none;
        align-items: center;
        justify-content: center;
        position: fixed;
        z-index: 1055;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(4px);
        overflow: hidden;
    }

    .modal2-content {
        background-color: #ffffff;
        margin: 2% auto;
        padding: 0;
        border: none;
        border-radius: 16px;
        width: 92%;
        max-width: 580px;
        max-height: 94vh;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.25);
        animation: modalSlideIn 0.25s ease-out;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    @keyframes modalSlideIn {
        from { opacity: 0; transform: translateY(-20px) scale(0.97); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .modal2-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        color: white;
        padding: 14px 22px;
        position: relative;
        flex-shrink: 0;
        border-bottom: 3px solid #00a884;
    }

    .modal2-header h2 {
        margin: 0;
        font-size: 1.1rem;
        font-weight: 700;
        color: #ffffff;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .close {
        position: absolute;
        top: 10px;
        right: 16px;
        color: rgba(255, 255, 255, 0.8);
        font-size: 24px;
        font-weight: 400;
        cursor: pointer;
        transition: all 0.2s ease;
        border: none;
        background: rgba(255, 255, 255, 0.08);
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .close:hover {
        background-color: rgba(255, 255, 255, 0.2);
        color: white;
        transform: rotate(90deg);
    }

    .modal2-body {
        padding: 16px 22px;
        overflow-y: auto;
        flex: 1;
        max-height: calc(94vh - 115px);
        background: #f8fafc;
    }

    .info-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 12px 16px;
        margin-bottom: 12px;
        border: 1px solid #e2e8f0;
        border-left: 4px solid #00a884;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
    }

    .info-row {
        display: flex;
        align-items: center;
        margin-bottom: 6px;
        padding: 5px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .info-row:last-child {
        border-bottom: none;
        margin-bottom: 0;
    }

    .info-label {
        font-weight: 600;
        color: #64748b;
        min-width: 120px;
        font-size: 0.81rem;
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .info-value {
        color: #0f172a;
        font-weight: 600;
        font-size: 0.88rem;
        flex: 1;
        line-height: 1.3;
    }

    .status-section {
        background: #ffffff;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
    }

    .status-header {
        background: #f1f5f9;
        padding: 9px 16px;
        border-bottom: 1px solid #e2e8f0;
        font-weight: 700;
        color: #334155;
        font-size: 0.84rem;
    }

    .status-item {
        display: flex;
        align-items: center;
        padding: 8px 16px;
        border-bottom: 1px solid #f1f5f9;
    }

    .status-item:last-child {
        border-bottom: none;
    }

    .status-label {
        font-weight: 600;
        color: #475569;
        min-width: 120px;
        display: flex;
        align-items: center;
        gap: 7px;
        font-size: 0.79rem;
    }

    .modal2-footer {
        background: #ffffff;
        padding: 12px 22px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        gap: 8px;
        justify-content: flex-end;
        flex-shrink: 0;
    }

    .modal2-footer .btn {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 0.8rem;
        font-weight: 600;
        padding: 7px 14px;
        border-radius: 8px;
    }

    /* Colores de iconos */
    .icon-user { color: #0284c7; }
    .icon-phone { color: #00a884; }
    .icon-calendar { color: #f59e0b; }
    .icon-clock { color: #6366f1; }
    .icon-notes { color: #8b5cf6; }
    .whatsapp-green { color: #25d366 !important; }
    .status-indicator { color: #3b82f6; }

    #contact-search {
        color: #000 !important;
    }

    /* Responsivo Móvil */
    @media (max-width: 768px) {
        .cal-top-bar {
            padding: 12px;
        }
        .cal-doctor-box {
            max-width: 100%;
        }
        .calendar-container {
            padding: 8px;
        }
        .fc .fc-toolbar {
            flex-direction: column;
            gap: 10px;
        }
        .fc .fc-toolbar-title {
            font-size: 1.2rem !important;
        }
        .fc .fc-daygrid-more-link {
            font-size: 0.68rem !important;
            padding: 2px 2px !important;
            margin: 2px 1px !important;
            letter-spacing: -0.02em;
        }
        .fc-custom-pill {
            padding: 2px 4px !important;
            gap: 3px !important;
        }
        .fc-custom-dot {
            width: 6px !important;
            height: 6px !important;
            min-width: 6px !important;
        }
        .fc-custom-time,
        .fc-custom-title {
            font-size: 0.65rem !important;
        }
        /* Columna de horas compacta en móvil (2 caracteres para vacunas: AL, AC, OR) */
        .fc .fc-timegrid-axis,
        .fc .fc-timegrid-slot-label {
            width: 46px !important;
            min-width: 46px !important;
            max-width: 46px !important;
        }
        .fc .fc-timegrid-slot-label-cushion {
            font-size: 0.7rem !important;
            padding: 0 3px !important;
        }
        .divider {
            width: 36px !important;
            padding: 2px 2px !important;
            font-size: 0.65rem !important;
        }
        .vac-full {
            display: none !important;
        }
        .vac-short {
            display: inline !important;
        }
        /* Vista Agenda compacta y alineada en móvil */
        .fc .fc-list-day-cushion {
            padding: 6px 8px !important;
            font-size: 0.78rem !important;
        }
        .fc-list-event .fc-list-event-time {
            padding: 6px 6px !important;
            font-size: 0.74rem !important;
        }
        tr.fc-list-event.hide-time td.fc-list-event-time {
            font-size: 0 !important;
            line-height: 0 !important;
            color: transparent !important;
        }
        #calendar tr.fc-list-event.vac-alergoide td.fc-list-event-time::after,
        #calendar tr.fc-list-event.vac-acuosa td.fc-list-event-time::after,
        #calendar tr.fc-list-event.vac-oral td.fc-list-event-time::after {
            padding: 2px 5px !important;
            font-size: 0.65rem !important;
            min-width: 34px;
            text-align: center;
        }
        #calendar tr.fc-list-event.vac-alergoide td.fc-list-event-time::after {
            content: 'AL';
        }
        #calendar tr.fc-list-event.vac-acuosa td.fc-list-event-time::after {
            content: 'AC';
        }
        #calendar tr.fc-list-event.vac-oral td.fc-list-event-time::after {
            content: 'OR';
        }
        .fc-list-event .fc-list-event-graphic {
            padding: 6px 4px !important;
        }
        .fc-list-event .fc-list-event-title {
            padding: 6px 6px !important;
            font-size: 0.8rem !important;
        }
        .info-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 2px;
        }
    }
</style>
@endsection

@section('cardbody')

<!-- Barra Superior Moderna: Selector de Doctor + Leyenda Visual Tintada -->
<div class="cal-top-bar">
    <div class="cal-doctor-box">
        <div class="cal-doctor-icon">
            <i class="bi bi-person-badge"></i>
        </div>
        <div class="w-100">
            <label for="doctor-filter" class="form-label text-xs font-weight-bold text-uppercase text-muted mb-1" style="letter-spacing: 0.04em;">
                {{ $companyLabels['label_responsable_name_singular'] ?? 'DOCTOR' }}
            </label>
            <select id="doctor-filter" class="form-select cal-doctor-select w-100">
                @php
                    if (!empty($doctors)) {
                        foreach ($doctors as $doctor) {
                            echo '<option value="' . e($doctor->id) . '">' . e($doctor->name) . '</option>';
                        }
                    }
                @endphp
            </select>
            @error('doctor_id')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <!-- Leyenda de Colores Pastel + Punto Sólido -->
    <div class="cal-legend">
        <span class="cal-legend-chip" style="background-color: #eff6ff; border-color: #bfdbfe; color: #1e3a8a;">
            <span class="cal-legend-dot" style="background-color: #2563eb;"></span> Agendada
        </span>
        <span class="cal-legend-chip" style="background-color: #ecfdf5; border-color: #a7f3d0; color: #065f46;">
            <span class="cal-legend-dot" style="background-color: #10b981;"></span> Confirmada
        </span>
        <span class="cal-legend-chip" style="background-color: #fefce8; border-color: #fde047; color: #854d0e;">
            <span class="cal-legend-dot" style="background-color: #eab308;"></span> Primera Vez
        </span>
        <span class="cal-legend-chip" style="background-color: #fef2f2; border-color: #fecaca; color: #991b1b;">
            <span class="cal-legend-dot" style="background-color: #ef4444;"></span> Cancelada
        </span>
        <span class="cal-legend-chip" style="background-color: #f5f3ff; border-color: #ddd6fe; color: #4c1d95;">
            <span class="cal-legend-dot" style="background-color: #7c3aed;"></span> Vacuna Alergoide
        </span>
        <span class="cal-legend-chip" style="background-color: #fdf4ff; border-color: #f5d0fe; color: #86198f;">
            <span class="cal-legend-dot" style="background-color: #d946ef;"></span> Vacuna Acuosa
        </span>
        <span class="cal-legend-chip" style="background-color: #f0fdfa; border-color: #99f6e4; color: #115e59;">
            <span class="cal-legend-dot" style="background-color: #14b8a6;"></span> Vacuna Oral
        </span>
    </div>
</div>

<!-- Componente Livewire del Calendario -->
<livewire:calendar />

<!-- Modal para crear cita -->
<div id="createAppointmentModal" class="modal">
    <div class="modal-content">
        <span class="close" id="closeCreateModal" style="color: #334155; background: #f1f5f9;">&times;</span>
        <br>
        <livewire:appointments.create />
    </div>
</div>

<!-- Modal para Editar cita -->
<div id="editarAppointmentModal" class="modal">
    <div class="modal-content">
        <span class="close" id="closeEditarModal" style="color: #334155; background: #f1f5f9;">&times;</span>
        <br>
        <livewire:appointments.update :appointmentId="0" />
    </div>
</div>

@endsection