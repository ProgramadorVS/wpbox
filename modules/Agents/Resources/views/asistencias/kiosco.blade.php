@extends('layouts.app', ['title' => 'Reloj Checador'])

@section('admin_title')
    Reloj Checador
@endsection

@section('head')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    .chk-wrap { max-width: 1120px; margin: 0 auto; }

    .chk-clock-banner {
        background: linear-gradient(135deg, #0f172a 0%, #065f46 100%);
        color: #ffffff;
        border-radius: 18px;
        padding: 20px 24px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 18px;
        box-shadow: 0 10px 26px rgba(15, 23, 42, 0.14);
    }

    .chk-clock-time {
        font-size: 2.5rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        line-height: 1;
        font-variant-numeric: tabular-nums;
    }

    .chk-clock-date {
        font-size: 0.88rem;
        color: rgba(255, 255, 255, 0.82);
        text-transform: capitalize;
        margin-top: 4px;
    }

    .chk-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        height: 100%;
    }

    .chk-label {
        font-size: 0.74rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
        margin-bottom: 8px;
        display: block;
    }

    .chk-select {
        height: 46px !important;
        border: 1.5px solid #cbd5e1 !important;
        border-radius: 12px !important;
        font-size: 0.95rem !important;
        font-weight: 700 !important;
        color: #0f172a !important;
        background: #ffffff !important;
    }

    .chk-select:focus {
        border-color: #00a884 !important;
        box-shadow: 0 0 0 3px rgba(0, 168, 132, 0.16) !important;
    }

    .chk-sched-box {
        display: none;
        background: #f0fdfa;
        border: 1px solid #99f6e4;
        border-radius: 12px;
        padding: 10px 12px;
        margin-bottom: 14px;
    }

    .chk-sched-box.is-off { background: #f8fafc; border-color: #e2e8f0; }

    .chk-sched-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        padding: 3px 8px;
        font-size: 0.76rem;
        font-weight: 700;
        color: #0f172a;
    }

    .chk-week-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 9px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        margin-bottom: 7px;
        background: #ffffff;
    }
    .chk-week-row.is-today { background: #ecfdf5; border-color: #6ee7b7; }
    .chk-week-row.is-off { background: #f8fafc; color: #64748b; }

    .chk-pin-display {
        height: 54px;
        border: 1.5px solid #cbd5e1;
        border-radius: 12px;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        letter-spacing: 0.45em;
        font-weight: 800;
        color: #0f172a;
        padding-left: 0.45em;
        margin-bottom: 14px;
        user-select: none;
    }

    .chk-keypad { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 9px; }

    .chk-key {
        height: 54px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #0f172a;
        font-size: 1.2rem;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.12s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .chk-key:hover { background: #f1f5f9; border-color: #cbd5e1; }
    .chk-key:active { transform: scale(0.97); }
    .chk-key.util { background: #f8fafc; color: #475569; font-size: 0.95rem; }

    .chk-submit-btn {
        margin-top: 14px;
        width: 100%;
        height: 50px;
        border-radius: 12px;
        border: none;
        background: linear-gradient(135deg, #00a884 0%, #059669 100%);
        color: #ffffff;
        font-size: 0.96rem;
        font-weight: 800;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .chk-submit-btn:disabled { opacity: 0.6; cursor: not-allowed; }

    .chk-feedback {
        border-radius: 12px;
        padding: 12px 14px;
        font-size: 0.86rem;
        font-weight: 700;
        margin-bottom: 12px;
        display: none;
    }
    .chk-feedback.ok { display: block; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; }
    .chk-feedback.err { display: block; background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }

    .chk-pending-banner {
        display: none;
        border-radius: 12px;
        padding: 12px 14px;
        font-size: 0.84rem;
        font-weight: 700;
        margin-bottom: 12px;
        background: #fffbeb;
        border: 1px solid #fcd34d;
        color: #92400e;
        position: relative;
        padding-right: 34px;
    }
    .chk-pending-banner .chk-pending-close {
        position: absolute;
        top: 8px;
        right: 10px;
        border: none;
        background: transparent;
        color: #92400e;
        font-size: 1.1rem;
        font-weight: 800;
        cursor: pointer;
        line-height: 1;
    }

    .chk-feed-item {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 12px;
        margin-bottom: 8px;
        background: #f8fafc;
    }
    .chk-feed-name { font-weight: 800; color: #0f172a; font-size: 0.86rem; }

    .chk-badge {
        display: inline-flex;
        align-items: center;
        padding: 2px 7px;
        border-radius: 6px;
        font-size: 0.65rem;
        font-weight: 800;
        text-transform: uppercase;
        white-space: nowrap;
    }
    .chk-badge.ok { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
    .chk-badge.warn { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
    .chk-badge.info { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
    .chk-badge.reg { background: #fef9c3; color: #854d0e; border: 1px solid #fde047; }
    .chk-badge.err { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
    .chk-badge.muted { background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; }

    .chk-modal-bg {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 1070;
        background: rgba(15, 23, 42, 0.58);
        backdrop-filter: blur(2px);
        padding: 16px 12px;
        overflow-y: auto;
    }

    .chk-modal-box {
        background: #ffffff;
        border-radius: 16px;
        max-width: 520px;
        margin: 24px auto;
        overflow: hidden;
        box-shadow: 0 22px 48px rgba(15, 23, 42, 0.28);
    }

    .chk-modal-box.wide { max-width: 1060px; }

    .chk-modal-head {
        padding: 14px 18px;
        border-bottom: 1px solid #e2e8f0;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .chk-myreq-list { max-height: 340px; overflow-y: auto; margin-top: 12px; }
    .chk-myreq-card { border: 1px solid #e2e8f0; border-radius: 11px; padding: 10px 12px; margin-bottom: 8px; background: #f8fafc; }
    .chk-myreq-card.is-pending { background: #fffbeb; border-color: #fde68a; }

    /* Resumen Semanal Horizontal */
    .chk-ws-kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 8px;
        margin-bottom: 12px;
    }
    .chk-ws-kpi {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 8px 10px;
        text-align: center;
        background: #f8fafc;
    }
    .chk-ws-kpi-lbl { font-size: 0.64rem; font-weight: 800; text-transform: uppercase; color: #64748b; }
    .chk-ws-kpi-val { font-size: 1.05rem; font-weight: 800; color: #0f172a; }

    .chk-ws-table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #ffffff;
    }

    .chk-ws-table {
        width: 100%;
        min-width: 820px;
        border-collapse: separate;
        border-spacing: 0;
        table-layout: fixed;
    }

    .chk-ws-table thead th {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        border-right: 1px solid #e2e8f0;
        padding: 9px 6px;
        text-align: center;
        vertical-align: middle;
        font-size: 0.74rem;
        font-weight: 800;
        color: #0f172a;
    }
    .chk-ws-table thead th:last-child { border-right: none; }
    .chk-ws-table thead th.col-turno { width: 68px; color: #64748b; text-transform: uppercase; font-size: 0.66rem; }
    .chk-ws-table thead th.is-today {
        background: #ecfdf5;
        color: #065f46;
        border-bottom: 2px solid #10b981;
    }

    .chk-ws-table tbody td {
        border-bottom: 1px solid #e2e8f0;
        border-right: 1px solid #e2e8f0;
        padding: 7px 6px;
        vertical-align: middle;
        text-align: center;
        font-size: 0.74rem;
    }
    .chk-ws-table tbody tr:last-child td { border-bottom: none; }
    .chk-ws-table tbody td:last-child { border-right: none; }

    .chk-ws-table tbody td.col-turno {
        background: #f8fafc;
        font-weight: 800;
        color: #334155;
        font-size: 0.76rem;
    }

    .chk-ws-table tbody td.is-today-col {
        box-shadow: inset 0 0 0 1.5px rgba(16, 185, 129, 0.35);
    }

    .chk-ws-cell {
        border-radius: 8px;
        padding: 7px 5px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 3px;
        min-height: 76px;
        border-top: 3px solid #cbd5e1;
        background: #f8fafc;
    }
    .chk-ws-cell.color-ok { background: #ecfdf5; border-top-color: #10b981; }
    .chk-ws-cell.color-warn { background: #fffbeb; border-top-color: #f59e0b; }
    .chk-ws-cell.color-reg { background: #fefce8; border-top-color: #eab308; }
    .chk-ws-cell.color-err { background: #fef2f2; border-top-color: #ef4444; }
    .chk-ws-cell.color-info { background: #eff6ff; border-top-color: #3b82f6; }
    .chk-ws-cell.color-muted { background: #f8fafc; border-top-color: #94a3b8; }
    .chk-ws-cell.color-rest { background: #f8fafc; border-top-color: #e2e8f0; min-height: 54px; }

    .chk-ws-prog { font-size: 0.67rem; font-weight: 700; color: #64748b; line-height: 1.15; }
    .chk-ws-real { font-size: 0.74rem; font-weight: 800; color: #0f172a; line-height: 1.25; font-variant-numeric: tabular-nums; }

    .chk-ws-legend {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin-top: 10px;
        font-size: 0.7rem;
        font-weight: 700;
        color: #475569;
    }
    .chk-ws-dot {
        display: inline-block;
        width: 9px;
        height: 9px;
        border-radius: 3px;
        margin-right: 4px;
        vertical-align: middle;
    }

    .chk-ws-progress-wrap { height: 4px; background: #e2e8f0; width: 100%; overflow: hidden; }
    .chk-ws-progress-bar { height: 100%; background: #00a884; width: 100%; transition: width 0.1s linear; }

    @media (max-width: 767.98px) {
        .chk-clock-banner { border-radius: 0; margin-bottom: 0; padding: 16px 14px; }
        .chk-clock-time { font-size: 2rem; }
        .chk-card { border: none; border-bottom: 6px solid #f1f5f9; border-radius: 0; box-shadow: none; padding: 14px 12px; }
        .chk-ws-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
</style>
@endsection

@section('content')
<div class="header pb-5 pt-4 pt-md-6">
    <div class="container-fluid chk-wrap">
        <div class="chk-clock-banner">
            <div>
                <div class="small text-uppercase font-weight-bold" style="color: #6ee7b7; letter-spacing: 0.06em;">
                    <i class="bi bi-clock-history mr-1"></i> Reloj Checador Digital
                </div>
                <div id="chkServerClock" class="chk-clock-time">--:--:--</div>
                <div class="chk-clock-date">{{ $serverDateFormatted }}</div>
            </div>

            <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                @if ($employees->isNotEmpty())
                    <button type="button" id="chkOpenMyWeekBtn" class="btn btn-sm btn-info font-weight-bold" style="border-radius: 10px;">
                        <i class="bi bi-calendar2-week mr-1"></i> Mi Semana
                    </button>
                    <button type="button" id="chkOpenReqBtn" class="btn btn-sm btn-warning font-weight-bold" style="border-radius: 10px;">
                        <i class="bi bi-calendar-plus mr-1"></i> Solicitar Permiso / Vacaciones
                    </button>
                    <button type="button" id="chkOpenMyReqBtn" class="btn btn-sm btn-outline-light font-weight-bold" style="border-radius: 10px;">
                        <i class="bi bi-card-checklist mr-1"></i> Mis Permisos
                    </button>
                @endif
                @if ($canOpenMonitor)
                    <a href="{{ route('asistencias.index') }}" class="btn btn-sm btn-light" style="border-radius: 10px; font-weight: 700;">
                        <i class="bi bi-bar-chart-line mr-1 text-success"></i> Monitor y Reportes
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="container-fluid mt--4 pb-5 chk-wrap">
    @if (session('status'))
        <div class="alert alert-info alert-dismissible fade show" style="border-radius: 12px; font-weight: 600;">
            {{ session('status') }}
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    @endif

    <div class="row">
        {{-- Panel izquierdo: Selección de empleado + Horario + PIN --}}
        <div class="col-12 col-lg-5 mb-3 mb-lg-0">
            <div class="chk-card">
                <div id="chkFeedback" class="chk-feedback"></div>
                <div id="chkPendingBanner" class="chk-pending-banner">
                    <span id="chkPendingText"></span>
                    <button type="button" class="chk-pending-close" id="chkPendingClose">&times;</button>
                </div>

                @if ($employees->isEmpty())
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-person-exclamation" style="font-size: 2rem;"></i>
                        <div class="mt-2 font-weight-bold text-dark">No hay empleados habilitados</div>
                        <small>Activa "Requiere checar asistencia" y asigna un PIN en el módulo de Agentes.</small>
                    </div>
                @else
                    <div class="mb-3">
                        <label class="chk-label" for="chkEmployeeSelect">1. Selecciona tu nombre</label>
                        <select id="chkEmployeeSelect" class="form-control chk-select">
                            <option value="">-- Selecciona un empleado --</option>
                            @foreach ($employees as $emp)
                                <option value="{{ $emp->id }}" data-name="{{ $emp->name }}">
                                    {{ $emp->name }}@if($emp->numero_empleado) ({{ $emp->numero_empleado }})@endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Horario del colaborador seleccionado --}}
                    <div id="chkEmpScheduleBox" class="chk-sched-box">
                        <div class="d-flex align-items-center justify-content-between mb-1" style="gap: 8px;">
                            <span id="chkEmpSchedTitle" class="small font-weight-bold text-dark"></span>
                            <button type="button" id="chkOpenWeekSchedBtn" class="btn btn-sm btn-link p-0 font-weight-bold" style="font-size: 0.74rem; color: #0f766e;">
                                <i class="bi bi-calendar-week mr-1"></i>Ver semana
                            </button>
                        </div>
                        <div id="chkEmpSchedTurnos" class="d-flex flex-wrap" style="gap: 6px;"></div>
                    </div>

                    <label class="chk-label">2. Ingresa tu PIN (4 a 6 dígitos)</label>
                    <div id="chkPinDisplay" class="chk-pin-display">••••</div>

                    <div class="chk-keypad">
                        @foreach ([1,2,3,4,5,6,7,8,9] as $n)
                            <button type="button" class="chk-key js-pin-digit" data-digit="{{ $n }}">{{ $n }}</button>
                        @endforeach
                        <button type="button" class="chk-key util" id="chkPinClear">Limpiar</button>
                        <button type="button" class="chk-key js-pin-digit" data-digit="0">0</button>
                        <button type="button" class="chk-key util" id="chkPinBack"><i class="bi bi-backspace"></i></button>
                    </div>

                    <button type="button" id="chkSubmitBtn" class="chk-submit-btn">
                        <i class="bi bi-fingerprint" style="font-size: 1.2rem;"></i>
                        <span>Registrar Firma</span>
                    </button>

                    <div class="small text-muted text-center mt-2">
                        Tolerancia retardo: <strong>{{ $settings['tolerancia_retardo'] }} min</strong> · Margen previo: <strong>{{ $settings['minutos_antes'] }} min</strong>
                    </div>
                @endif
            </div>
        </div>

        {{-- Panel derecho: Registros de hoy --}}
        <div class="col-12 col-lg-7">
            <div class="chk-card">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <h5 class="mb-0 font-weight-bold text-dark">
                            <i class="bi bi-list-check text-success mr-1"></i> Registros de Hoy
                        </h5>
                        <small class="text-muted">Actualización automática en cada firma</small>
                    </div>
                    <button type="button" id="chkRefreshFeed" class="btn btn-sm btn-outline-secondary" style="border-radius: 9px; font-weight: 700;">
                        <i class="bi bi-arrow-clockwise"></i>
                    </button>
                </div>

                <div id="chkTodayFeed"></div>
            </div>
        </div>
    </div>
</div>

{{-- Modal 1: Confirmación --}}
<div id="chkConfirmModal" class="chk-modal-bg" role="dialog" aria-modal="true">
    <div class="chk-modal-box">
        <div class="chk-modal-head">
            <span id="chkConfirmTitle"><i class="bi bi-exclamation-triangle text-warning mr-1"></i> Confirmar registro</span>
            <button type="button" class="close" id="chkConfirmClose">&times;</button>
        </div>
        <div class="p-3 p-md-4">
            <p id="chkConfirmMessage" class="mb-0 font-weight-bold text-dark"></p>
        </div>
        <div class="px-4 py-3 d-flex justify-content-end" style="background: #f8fafc; border-top: 1px solid #e2e8f0; gap: 8px;">
            <button type="button" class="btn btn-outline-secondary" id="chkConfirmCancel" style="border-radius: 9px; font-weight: 700;">Cancelar</button>
            <button type="button" class="btn btn-success" id="chkConfirmAccept" style="background: #00a884; border-color: #00a884; border-radius: 9px; font-weight: 700;">Confirmar</button>
        </div>
    </div>
</div>

{{-- Modal 2: Autoservicio de Regularización de Olvido --}}
<div id="chkRegModal" class="chk-modal-bg" role="dialog" aria-modal="true">
    <div class="chk-modal-box">
        <div class="chk-modal-head" style="background: #fffbeb;">
            <span><i class="bi bi-clock-history text-warning mr-1"></i> Salida pendiente de registrar</span>
            <button type="button" class="close" id="chkRegClose">&times;</button>
        </div>
        <div class="p-3 p-md-4">
            <div class="alert alert-warning small mb-3" id="chkRegSummary"></div>
            <div id="chkRegError" class="alert alert-danger small d-none"></div>

            <input type="hidden" id="chkRegLogId">

            <div class="form-group">
                <label class="chk-label" for="chkRegHora">Hora real de salida *</label>
                <input type="time" id="chkRegHora" class="form-control" style="height: 42px; border-radius: 10px; font-weight: 700;">
            </div>

            <div class="form-group mb-0">
                <label class="chk-label" for="chkRegMotivo">Motivo de la omisión *</label>
                <textarea id="chkRegMotivo" rows="3" class="form-control" style="border-radius: 10px;" maxlength="255" placeholder="Ej. Olvidé registrar mi salida al terminar turno..."></textarea>
            </div>
        </div>
        <div class="px-4 py-3 d-flex justify-content-end" style="background: #f8fafc; border-top: 1px solid #e2e8f0; gap: 8px;">
            <button type="button" class="btn btn-outline-secondary" id="chkRegCancel" style="border-radius: 9px; font-weight: 700;">Cancelar</button>
            <button type="button" class="btn btn-warning font-weight-bold" id="chkRegSaveBtn" style="border-radius: 9px;">
                <i class="bi bi-check-lg mr-1"></i> Regularizar y continuar
            </button>
        </div>
    </div>
</div>

{{-- Modal 3: Solicitud de Permiso / Vacaciones / Incapacidad por PIN --}}
<div id="chkReqModal" class="chk-modal-bg" role="dialog" aria-modal="true">
    <div class="chk-modal-box">
        <div class="chk-modal-head" style="background: #ecfdf5;">
            <span><i class="bi bi-calendar-plus text-success mr-1"></i> Solicitar Permiso o Vacaciones</span>
            <button type="button" class="close" id="chkReqClose">&times;</button>
        </div>
        <div class="p-3 p-md-4">
            <div id="chkReqError" class="alert alert-danger small d-none"></div>

            <div class="row">
                <div class="col-7">
                    <div class="form-group">
                        <label class="chk-label" for="chkReqUser">Colaborador *</label>
                        <select id="chkReqUser" class="form-control" style="height: 42px; border-radius: 10px; font-weight: 700;">
                            <option value="">-- Selecciona tu nombre --</option>
                            @foreach ($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-5">
                    <div class="form-group">
                        <label class="chk-label" for="chkReqPin">Tu PIN *</label>
                        <input type="password" inputmode="numeric" maxlength="6" id="chkReqPin" class="form-control" style="height: 42px; border-radius: 10px; font-weight: 700;" autocomplete="new-password" placeholder="4-6 dígitos">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-6">
                    <div class="form-group">
                        <label class="chk-label" for="chkReqTipo">Tipo *</label>
                        <select id="chkReqTipo" class="form-control" style="height: 42px; border-radius: 10px; font-weight: 700;">
                            @foreach ($tiposEmpleado as $k => $lbl)
                                <option value="{{ $k }}">{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-group">
                        <label class="chk-label" for="chkReqTurno">Turno *</label>
                        <select id="chkReqTurno" class="form-control" style="height: 42px; border-radius: 10px; font-weight: 700;">
                            <option value="">Todo el día</option>
                            @foreach ($turnosExcepcion as $tKey => $tLbl)
                                <option value="{{ $tKey }}">{{ $tLbl }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-6">
                    <div class="form-group">
                        <label class="chk-label" for="chkReqIni">Fecha inicio *</label>
                        <input type="date" id="chkReqIni" class="form-control" style="height: 42px; border-radius: 10px; font-weight: 700;" value="{{ $serverToday }}">
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-group">
                        <label class="chk-label" for="chkReqFin">Fecha fin *</label>
                        <input type="date" id="chkReqFin" class="form-control" style="height: 42px; border-radius: 10px; font-weight: 700;" value="{{ $serverToday }}">
                    </div>
                </div>
            </div>

            <div class="form-group mb-0">
                <label class="chk-label" for="chkReqMotivo">Motivo / Observaciones *</label>
                <textarea id="chkReqMotivo" rows="3" class="form-control" style="border-radius: 10px;" maxlength="255" placeholder="Ej. Vacaciones anuales / Cita médica / Permiso personal..."></textarea>
            </div>
        </div>
        <div class="px-4 py-3 d-flex justify-content-end" style="background: #f8fafc; border-top: 1px solid #e2e8f0; gap: 8px;">
            <button type="button" class="btn btn-outline-secondary" id="chkReqCancel" style="border-radius: 9px; font-weight: 700;">Cancelar</button>
            <button type="button" class="btn btn-success font-weight-bold" id="chkReqSaveBtn" style="background: #00a884; border-color: #00a884; border-radius: 9px;">
                <i class="bi bi-send mr-1"></i> Enviar Solicitud
            </button>
        </div>
    </div>
</div>

{{-- Modal 4: Consulta de "Mis Permisos" con PIN --}}
<div id="chkMyReqModal" class="chk-modal-bg" role="dialog" aria-modal="true">
    <div class="chk-modal-box">
        <div class="chk-modal-head" style="background: #f8fafc;">
            <span><i class="bi bi-card-checklist text-primary mr-1"></i> Mis Permisos y Solicitudes</span>
            <button type="button" class="close" id="chkMyReqClose">&times;</button>
        </div>
        <div class="p-3 p-md-4">
            <div id="chkMyReqError" class="alert alert-danger small d-none"></div>
            <div id="chkMyReqOk" class="alert alert-success small d-none"></div>

            <div class="row align-items-end">
                <div class="col-7">
                    <label class="chk-label" for="chkMyReqUser">Colaborador *</label>
                    <select id="chkMyReqUser" class="form-control" style="height: 42px; border-radius: 10px; font-weight: 700;">
                        <option value="">-- Selecciona tu nombre --</option>
                        @foreach ($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-5">
                    <label class="chk-label" for="chkMyReqPin">Tu PIN *</label>
                    <input type="password" inputmode="numeric" maxlength="6" id="chkMyReqPin" class="form-control" style="height: 42px; border-radius: 10px; font-weight: 700;" autocomplete="new-password" placeholder="4-6 dígitos">
                </div>
            </div>

            <button type="button" id="chkMyReqFetchBtn" class="btn btn-primary btn-block mt-3 font-weight-bold" style="border-radius: 10px; height: 42px;">
                <i class="bi bi-search mr-1"></i> Consultar mis solicitudes
            </button>

            <div id="chkMyReqList" class="chk-myreq-list"></div>
        </div>
        <div class="px-4 py-3 d-flex justify-content-end" style="background: #f8fafc; border-top: 1px solid #e2e8f0;">
            <button type="button" class="btn btn-outline-secondary" id="chkMyReqCancel" style="border-radius: 9px; font-weight: 700;">Cerrar</button>
        </div>
    </div>
</div>

{{-- Modal 5: Horario Semanal del Colaborador (Solo lectura) --}}
<div id="chkWeekSchedModal" class="chk-modal-bg" role="dialog" aria-modal="true">
    <div class="chk-modal-box">
        <div class="chk-modal-head" style="background: linear-gradient(135deg, #0f172a 0%, #065f46 100%); color: #ffffff;">
            <span><i class="bi bi-calendar-week mr-1"></i> Horario Semanal · <span id="chkWeekSchedName"></span></span>
            <button type="button" class="close text-white" id="chkWeekSchedClose">&times;</button>
        </div>
        <div class="p-3 p-md-4">
            <div id="chkWeekSchedBody"></div>
        </div>
        <div class="px-4 py-3 d-flex justify-content-end" style="background: #f8fafc; border-top: 1px solid #e2e8f0;">
            <button type="button" class="btn btn-outline-secondary" id="chkWeekSchedCancel" style="border-radius: 9px; font-weight: 700;">Cerrar</button>
        </div>
    </div>
</div>

{{-- Modal 6: Resumen Semanal Horizontal (Auto al firmar 4s + Botón "Mi Semana") --}}
<div id="chkWeekSummaryModal" class="chk-modal-bg" role="dialog" aria-modal="true">
    <div class="chk-modal-box wide">
        <div class="chk-modal-head" style="background: linear-gradient(135deg, #0f172a 0%, #065f46 100%); color: #ffffff;">
            <div>
                <div style="font-size: 1rem;">
                    <i class="bi bi-calendar2-week mr-1" style="color: #6ee7b7;"></i>
                    <span id="chkWsTitle">Mi Semana de Asistencias</span>
                </div>
                <div id="chkWsSubtitle" class="small" style="color: rgba(255,255,255,0.8); font-weight: 600;"></div>
            </div>
            <button type="button" class="close text-white" id="chkWsClose">&times;</button>
        </div>

        <div id="chkWsProgressWrap" class="chk-ws-progress-wrap" style="display:none;">
            <div id="chkWsProgressBar" class="chk-ws-progress-bar"></div>
        </div>

        <div class="p-3 p-md-4">
            <div id="chkWsAuthBox" class="mb-3" style="display:none; max-width: 520px; margin: 0 auto 14px auto;">
                <div id="chkWsError" class="alert alert-danger small d-none"></div>
                <div class="row align-items-end">
                    <div class="col-7">
                        <label class="chk-label" for="chkWsUser">Colaborador *</label>
                        <select id="chkWsUser" class="form-control" style="height: 42px; border-radius: 10px; font-weight: 700;">
                            <option value="">-- Selecciona tu nombre --</option>
                            @foreach ($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-5">
                        <label class="chk-label" for="chkWsPin">Tu PIN *</label>
                        <input type="password" inputmode="numeric" maxlength="6" id="chkWsPin" class="form-control" style="height: 42px; border-radius: 10px; font-weight: 700;" autocomplete="new-password" placeholder="4-6 dígitos">
                    </div>
                </div>
                <button type="button" id="chkWsFetchBtn" class="btn btn-primary btn-block mt-2 font-weight-bold" style="border-radius: 10px; height: 40px;">
                    <i class="bi bi-search mr-1"></i> Ver mi semana
                </button>
            </div>

            <div id="chkWsPunchAlert" class="alert alert-success small font-weight-bold mb-2 d-none" style="border-radius: 10px;"></div>
            <div id="chkWsPendingAlert" class="alert alert-warning small font-weight-bold mb-2 d-none" style="border-radius: 10px;"></div>

            <div id="chkWsContent"></div>
        </div>

        <div class="px-4 py-3 d-flex flex-wrap align-items-center justify-content-between" style="background: #f8fafc; border-top: 1px solid #e2e8f0; gap: 8px;">
            <span id="chkWsCountdownText" class="small font-weight-bold text-muted"></span>
            <div class="d-flex align-items-center" style="gap: 8px;">
                <button type="button" id="chkWsPauseBtn" class="btn btn-sm btn-outline-primary font-weight-bold d-none" style="border-radius: 9px;">
                    <i class="bi bi-pause-circle mr-1"></i> Ver con calma
                </button>
                <button type="button" id="chkWsCancel" class="btn btn-sm btn-outline-secondary font-weight-bold" style="border-radius: 9px;">
                    Cerrar
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.body.classList.add('mapp-edge');

    var serverInitMs = new Date(@json($serverNowIso)).getTime();
    var clientInitMs = Date.now();
    var clockEl = document.getElementById('chkServerClock');
    var employeeSchedules = @json($employeeSchedules ?? []);

    function updateClock() {
        var now = new Date(serverInitMs + (Date.now() - clientInitMs));
        var hh = String(now.getHours()).padStart(2, '0');
        var mm = String(now.getMinutes()).padStart(2, '0');
        var ss = String(now.getSeconds()).padStart(2, '0');
        if (clockEl) clockEl.textContent = hh + ':' + mm + ':' + ss;
    }
    updateClock();
    setInterval(updateClock, 1000);

    var pinValue = '';
    var feedbackTimer = null;
    var pendingTimer = null;
    var wsAutoCloseTimer = null;
    var wsProgressInterval = null;

    var pinDisplay = document.getElementById('chkPinDisplay');
    var empSelect = document.getElementById('chkEmployeeSelect');
    var submitBtn = document.getElementById('chkSubmitBtn');
    var feedbackBox = document.getElementById('chkFeedback');
    var pendingBanner = document.getElementById('chkPendingBanner');
    var pendingText = document.getElementById('chkPendingText');
    var feedBox = document.getElementById('chkTodayFeed');
    var schedBox = document.getElementById('chkEmpScheduleBox');
    var schedTitle = document.getElementById('chkEmpSchedTitle');
    var schedTurnos = document.getElementById('chkEmpSchedTurnos');
    var csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

    var confirmModal = document.getElementById('chkConfirmModal');
    var regModal = document.getElementById('chkRegModal');
    var reqModal = document.getElementById('chkReqModal');
    var myReqModal = document.getElementById('chkMyReqModal');
    var weekSchedModal = document.getElementById('chkWeekSchedModal');
    var weekSummaryModal = document.getElementById('chkWeekSummaryModal');

    function escHtml(str) {
        return String(str || '').replace(/[&<>"']/g, function (m) {
            return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[m];
        });
    }

    function renderSelectedEmployeeSchedule() {
        if (!schedBox || !empSelect) return;
        var uid = empSelect.value;
        var data = uid ? employeeSchedules[String(uid)] : null;
        if (!data) {
            schedBox.style.display = 'none';
            return;
        }

        schedBox.style.display = 'block';
        schedTitle.innerHTML = '<i class="bi bi-clock text-success mr-1"></i>Horario hoy (' + escHtml(data.today_name) + ')';

        if (!data.today || data.today.length === 0) {
            schedBox.classList.add('is-off');
            schedTurnos.innerHTML = '<span class="small text-muted">Día de descanso / Sin turno asignado</span>';
        } else {
            schedBox.classList.remove('is-off');
            var html = '';
            data.today.forEach(function (t) {
                html += '<span class="chk-sched-pill"><span class="text-success">T' + t.turno + '</span> ' + escHtml(t.inicio) + ' - ' + escHtml(t.fin) + '</span>';
            });
            schedTurnos.innerHTML = html;
        }
    }

    function openWeekScheduleModal() {
        if (!empSelect || !empSelect.value) return;
        var uid = String(empSelect.value);
        var data = employeeSchedules[uid];
        if (!data) return;

        var opt = empSelect.options[empSelect.selectedIndex];
        var empName = opt ? (opt.getAttribute('data-name') || opt.text) : '';
        document.getElementById('chkWeekSchedName').textContent = empName;

        var html = '';
        (data.week || []).forEach(function (d) {
            var hasTurnos = d.turnos && d.turnos.length > 0;
            var cls = 'chk-week-row' + (d.is_today ? ' is-today' : '') + (!hasTurnos ? ' is-off' : '');
            var rightHtml = '';
            if (!hasTurnos) {
                rightHtml = '<span class="small text-muted">Descanso</span>';
            } else {
                rightHtml = '<div class="d-flex flex-wrap justify-content-end" style="gap:5px;">';
                d.turnos.forEach(function (t) {
                    rightHtml += '<span class="chk-sched-pill"><span class="text-success">T' + t.turno + '</span> ' + escHtml(t.inicio) + ' - ' + escHtml(t.fin) + '</span>';
                });
                rightHtml += '</div>';
            }

            html +=
                '<div class="' + cls + '">' +
                    '<div class="font-weight-bold small">' +
                        escHtml(d.nombre) +
                        (d.is_today ? ' <span class="badge badge-success ml-1" style="font-size:0.62rem;">HOY</span>' : '') +
                    '</div>' +
                    rightHtml +
                '</div>';
        });

        document.getElementById('chkWeekSchedBody').innerHTML = html;
        weekSchedModal.style.display = 'block';
    }

    var openWeekBtn = document.getElementById('chkOpenWeekSchedBtn');
    if (openWeekBtn) openWeekBtn.addEventListener('click', openWeekScheduleModal);

    function closeWeekSched() { weekSchedModal.style.display = 'none'; }
    document.getElementById('chkWeekSchedClose').onclick = closeWeekSched;
    document.getElementById('chkWeekSchedCancel').onclick = closeWeekSched;
    weekSchedModal.addEventListener('click', function (e) { if (e.target === weekSchedModal) closeWeekSched(); });

    // MODAL 6: RESUMEN SEMANAL HORIZONTAL
    var wsTitleEl = document.getElementById('chkWsTitle');
    var wsSubtitleEl = document.getElementById('chkWsSubtitle');
    var wsAuthBox = document.getElementById('chkWsAuthBox');
    var wsErrorEl = document.getElementById('chkWsError');
    var wsUserEl = document.getElementById('chkWsUser');
    var wsPinEl = document.getElementById('chkWsPin');
    var wsPunchAlert = document.getElementById('chkWsPunchAlert');
    var wsPendingAlert = document.getElementById('chkWsPendingAlert');
    var wsContentEl = document.getElementById('chkWsContent');
    var wsProgressWrap = document.getElementById('chkWsProgressWrap');
    var wsProgressBar = document.getElementById('chkWsProgressBar');
    var wsCountdownText = document.getElementById('chkWsCountdownText');
    var wsPauseBtn = document.getElementById('chkWsPauseBtn');

    function stopWsTimer(isPausedByUser) {
        if (wsAutoCloseTimer) { clearTimeout(wsAutoCloseTimer); wsAutoCloseTimer = null; }
        if (wsProgressInterval) { clearInterval(wsProgressInterval); wsProgressInterval = null; }
        wsProgressWrap.style.display = 'none';
        wsPauseBtn.classList.add('d-none');
        wsCountdownText.textContent = isPausedByUser ? 'Modo lectura (cierra cuando gustes)' : '';
    }

    function closeWeekSummary() {
        stopWsTimer(false);
        weekSummaryModal.style.display = 'none';
        wsPinEl.value = '';
        wsErrorEl.classList.add('d-none');
    }

    document.getElementById('chkWsClose').onclick = closeWeekSummary;
    document.getElementById('chkWsCancel').onclick = closeWeekSummary;
    wsPauseBtn.onclick = function () { stopWsTimer(true); };
    weekSummaryModal.addEventListener('click', function (e) { if (e.target === weekSummaryModal) closeWeekSummary(); });

    function renderWeekSummaryHtml(summary) {
        if (!summary) {
            wsContentEl.innerHTML = '';
            return;
        }
        wsTitleEl.textContent = 'Semana de ' + (summary.empleado || '');
        wsSubtitleEl.textContent = 'Del ' + (summary.rango || '');

        var k = summary.kpis || { asistencias: 0, retardos: 0, faltas: 0, horas_fmt: '0h 00m' };
        var days = summary.days || [];

        var turnoSet = {};
        days.forEach(function (d) {
            (d.turnos || []).forEach(function (t) {
                if (t.turno) turnoSet[Number(t.turno)] = true;
            });
        });
        var turnoRows = Object.keys(turnoSet).map(Number).sort(function (a, b) { return a - b; });
        if (turnoRows.length === 0) turnoRows = [1];

        var html =
            '<div class="chk-ws-kpi-grid">' +
                '<div class="chk-ws-kpi"><div class="chk-ws-kpi-lbl">Asistencias</div><div class="chk-ws-kpi-val text-success">' + k.asistencias + '</div></div>' +
                '<div class="chk-ws-kpi"><div class="chk-ws-kpi-lbl">Retardos</div><div class="chk-ws-kpi-val" style="color:#d97706;">' + k.retardos + '</div></div>' +
                '<div class="chk-ws-kpi"><div class="chk-ws-kpi-lbl">Faltas</div><div class="chk-ws-kpi-val text-danger">' + k.faltas + '</div></div>' +
                '<div class="chk-ws-kpi"><div class="chk-ws-kpi-lbl">Horas Sem.</div><div class="chk-ws-kpi-val">' + escHtml(k.horas_fmt) + '</div></div>' +
            '</div>';

        html += '<div class="chk-ws-table-wrap"><table class="chk-ws-table"><thead><tr><th class="col-turno">Turno</th>';

        days.forEach(function (d) {
            var shortName = (d.nombre || '').slice(0, 3);
            html +=
                '<th class="' + (d.is_today ? 'is-today' : '') + '">' +
                    '<div>' + escHtml(shortName) + ' ' + escHtml(d.fecha_fmt) + '</div>' +
                    (d.is_today ? '<span class="badge badge-success mt-1" style="font-size:0.58rem;">HOY</span>' : '') +
                '</th>';
        });

        html += '</tr></thead><tbody>';

        turnoRows.forEach(function (tNum, rowIdx) {
            html += '<tr><td class="col-turno">Turno ' + tNum + '</td>';

            days.forEach(function (d) {
                var tdCls = d.is_today ? 'is-today-col' : '';
                var found = (d.turnos || []).find(function (t) { return Number(t.turno) === tNum; });

                if (!found && rowIdx === 0) {
                    found = (d.turnos || []).find(function (t) { return t.turno === null; });
                }

                if (found) {
                    var colorCls = 'color-' + (found.color || 'muted');
                    var badgeCls = found.color || 'muted';
                    var progHtml = found.horario ? '<div class="chk-ws-prog">' + escHtml(found.horario) + '</div>' : '';
                    var realHtml = '';
                    if (found.entrada || found.salida) {
                        realHtml =
                            '<div class="chk-ws-real">' +
                                escHtml(found.entrada || '--:--') + ' - ' + escHtml(found.salida || '--:--') +
                            '</div>';
                    }

                    html +=
                        '<td class="' + tdCls + '">' +
                            '<div class="chk-ws-cell ' + colorCls + '">' +
                                progHtml +
                                realHtml +
                                '<span class="chk-badge ' + badgeCls + '">' + escHtml(found.estatus_label) + '</span>' +
                            '</div>' +
                        '</td>';
                } else {
                    var emptyTxt = d.is_rest ? (rowIdx === 0 ? 'Descanso' : '—') : '—';
                    html +=
                        '<td class="' + tdCls + '">' +
                            '<div class="chk-ws-cell color-rest">' +
                                '<span class="small text-muted font-weight-bold">' + emptyTxt + '</span>' +
                            '</div>' +
                        '</td>';
                }
            });

            html += '</tr>';
        });

        html += '</tbody></table></div>';

        html +=
            '<div class="chk-ws-legend">' +
                '<span><span class="chk-ws-dot" style="background:#10b981;"></span>A tiempo / En turno</span>' +
                '<span><span class="chk-ws-dot" style="background:#f59e0b;"></span>Retardo</span>' +
                '<span><span class="chk-ws-dot" style="background:#eab308;"></span>Regularizada</span>' +
                '<span><span class="chk-ws-dot" style="background:#ef4444;"></span>Falta / Omisión</span>' +
                '<span><span class="chk-ws-dot" style="background:#3b82f6;"></span>Vacaciones / Permiso / Festivo</span>' +
            '</div>';

        wsContentEl.innerHTML = html;
    }

    function openWeekSummaryAfterPunch(summary, punchMessage, pendingCount) {
        stopWsTimer(false);
        wsAuthBox.style.display = 'none';
        wsErrorEl.classList.add('d-none');

        if (punchMessage) {
            wsPunchAlert.innerHTML = '<i class="bi bi-check-circle-fill mr-1"></i>' + escHtml(punchMessage);
            wsPunchAlert.classList.remove('d-none');
        } else {
            wsPunchAlert.classList.add('d-none');
        }

        if (pendingCount && pendingCount > 0) {
            var plural = pendingCount === 1 ? 'solicitud pendiente' : 'solicitudes pendientes';
            wsPendingAlert.innerHTML = '<i class="bi bi-bell-fill mr-1"></i> Tienes ' + pendingCount + ' ' + plural + ' de autorización. Recuerda avisarle a tu jefe inmediato.';
            wsPendingAlert.classList.remove('d-none');
        } else {
            wsPendingAlert.classList.add('d-none');
        }

        renderWeekSummaryHtml(summary);
        weekSummaryModal.style.display = 'block';

        var totalMs = 4000;
        var startTs = Date.now();
        wsProgressWrap.style.display = 'block';
        wsProgressBar.style.width = '100%';
        wsPauseBtn.classList.remove('d-none');
        wsCountdownText.textContent = 'Se cerrará en 4s...';

        wsProgressInterval = setInterval(function () {
            var elapsed = Date.now() - startTs;
            var remaining = Math.max(0, totalMs - elapsed);
            var pct = Math.max(0, (remaining / totalMs) * 100);
            wsProgressBar.style.width = pct + '%';
            wsCountdownText.textContent = 'Se cerrará en ' + Math.ceil(remaining / 1000) + 's...';
        }, 100);

        wsAutoCloseTimer = setTimeout(function () {
            closeWeekSummary();
        }, totalMs);
    }

    var openMyWeekBtn = document.getElementById('chkOpenMyWeekBtn');
    if (openMyWeekBtn) {
        openMyWeekBtn.addEventListener('click', function () {
            stopWsTimer(false);
            wsTitleEl.textContent = 'Mi Semana de Asistencias';
            wsSubtitleEl.textContent = 'Consulta tus turnos, horarios y estatus de esta semana';
            wsAuthBox.style.display = 'block';
            wsErrorEl.classList.add('d-none');
            wsPunchAlert.classList.add('d-none');
            wsPendingAlert.classList.add('d-none');
            wsPinEl.value = '';
            wsContentEl.innerHTML = '<div class="text-center py-3 text-muted small">Selecciona tu nombre, ingresa tu PIN y presiona Ver mi semana.</div>';
            if (empSelect && empSelect.value) {
                wsUserEl.value = empSelect.value;
            }
            weekSummaryModal.style.display = 'block';
        });
    }

    document.getElementById('chkWsFetchBtn').addEventListener('click', function () {
        var userId = wsUserEl.value;
        var pin = (wsPinEl.value || '').trim();
        wsErrorEl.classList.add('d-none');

        if (!userId || pin.length < 4) {
            wsErrorEl.textContent = 'Selecciona tu nombre e ingresa tu PIN (4 a 6 dígitos).';
            wsErrorEl.classList.remove('d-none');
            return;
        }

        var btn = this;
        btn.disabled = true;

        fetch('{{ route("asistencias.checador.mi_semana") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify({ user_id: Number(userId), pin: pin })
        })
        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
        .then(function (res) {
            btn.disabled = false;
            if (!res.ok || !res.data.status) {
                wsErrorEl.textContent = (res.data && res.data.message) ? res.data.message : 'No se pudo consultar tu semana.';
                wsErrorEl.classList.remove('d-none');
                return;
            }
            wsAuthBox.style.display = 'none';
            if (res.data.pending_requests_count && res.data.pending_requests_count > 0) {
                var c = res.data.pending_requests_count;
                wsPendingAlert.innerHTML = '<i class="bi bi-bell-fill mr-1"></i> Tienes ' + c + ' ' + (c === 1 ? 'solicitud pendiente' : 'solicitudes pendientes') + ' de autorización.';
                wsPendingAlert.classList.remove('d-none');
            }
            renderWeekSummaryHtml(res.data.week_summary);
        })
        .catch(function () {
            btn.disabled = false;
            wsErrorEl.textContent = 'Error de red al consultar tu semana.';
            wsErrorEl.classList.remove('d-none');
        });
    });

    function renderPin() {
        if (!pinDisplay) return;
        pinDisplay.textContent = pinValue.length ? '•'.repeat(pinValue.length) : '••••';
        pinDisplay.style.color = pinValue.length ? '#0f172a' : '#cbd5e1';
    }
    renderPin();

    function clearFeedback() {
        if (feedbackTimer) { clearTimeout(feedbackTimer); feedbackTimer = null; }
        if (!feedbackBox) return;
        feedbackBox.className = 'chk-feedback';
        feedbackBox.innerHTML = '';
    }

    function clearPendingBanner() {
        if (pendingTimer) { clearTimeout(pendingTimer); pendingTimer = null; }
        if (pendingBanner) pendingBanner.style.display = 'none';
    }

    function showPendingBanner(count) {
        clearPendingBanner();
        if (!pendingBanner || !pendingText || count <= 0) return;
        var plural = count === 1 ? 'solicitud pendiente' : 'solicitudes pendientes';
        pendingText.innerHTML = '<i class="bi bi-bell-fill mr-1"></i> Tienes <strong>' + count + ' ' + plural + '</strong> de autorización. Recuerda avisarle a tu jefe inmediato.';
        pendingBanner.style.display = 'block';
        pendingTimer = setTimeout(clearPendingBanner, 7000);
    }

    var pendingCloseBtn = document.getElementById('chkPendingClose');
    if (pendingCloseBtn) pendingCloseBtn.onclick = clearPendingBanner;

    function showFeedback(type, msg, autoHideMs) {
        clearFeedback();
        if (!feedbackBox) return;
        feedbackBox.className = 'chk-feedback ' + (type === 'ok' ? 'ok' : 'err');
        feedbackBox.innerHTML = (type === 'ok' ? '<i class="bi bi-check-circle-fill mr-1"></i>' : '<i class="bi bi-exclamation-circle-fill mr-1"></i>') + escHtml(msg);

        if (autoHideMs && autoHideMs > 0) {
            feedbackTimer = setTimeout(clearFeedback, autoHideMs);
        }
    }

    function badgeClass(status) {
        if (status === 'A_TIEMPO' || status === 'NORMAL' || status === 'autorizada') return 'ok';
        if (status === 'RETARDO' || status === 'ANTICIPADA' || status === 'EXTENDIDA' || status === 'pendiente') return 'warn';
        if (status === 'OMISION_REGULARIZADA' || status === 'rechazada') return 'err';
        return 'info';
    }

    function renderFeed(items) {
        if (!feedBox) return;
        if (!Array.isArray(items) || items.length === 0) {
            feedBox.innerHTML = '<div class="text-center py-4 text-muted small">Aún no hay registros de asistencia hoy.</div>';
            return;
        }
        var html = '';
        items.forEach(function (it) {
            html +=
                '<div class="chk-feed-item">' +
                    '<div class="d-flex flex-wrap align-items-center justify-content-between" style="gap:6px;">' +
                        '<div class="chk-feed-name">' + escHtml(it.empleado) + ' <span class="text-muted font-weight-normal">· Turno ' + it.turno + '</span></div>' +
                        '<span class="chk-badge ' + badgeClass(it.estatus_entrada) + '">' + escHtml(it.estatus_entrada.replace('_', ' ')) + (it.minutos_retardo > 0 ? ' (+' + it.minutos_retardo + 'm)' : '') + '</span>' +
                    '</div>' +
                    '<div class="d-flex flex-wrap align-items-center mt-2 small text-muted" style="gap:12px;">' +
                        '<span><i class="bi bi-box-arrow-in-right text-success mr-1"></i>Entrada: <strong class="text-dark">' + escHtml(it.entrada || '--:--') + '</strong></span>' +
                        '<span><i class="bi bi-box-arrow-right text-primary mr-1"></i>Salida: <strong class="text-dark">' + escHtml(it.salida || 'En turno') + '</strong></span>' +
                        (it.salida_regularizada ? '<span class="chk-badge reg">Salida regularizada</span>' : '') +
                    '</div>' +
                '</div>';
        });
        feedBox.innerHTML = html;
    }

    renderFeed(@json($todayLogs));

    if (empSelect) {
        empSelect.addEventListener('change', function () {
            clearFeedback();
            clearPendingBanner();
            renderSelectedEmployeeSchedule();
        });
    }

    document.querySelectorAll('.js-pin-digit').forEach(function (btn) {
        btn.addEventListener('click', function () {
            clearFeedback();
            if (pinValue.length >= 6) return;
            pinValue += this.getAttribute('data-digit');
            renderPin();
        });
    });

    var clearBtn = document.getElementById('chkPinClear');
    if (clearBtn) clearBtn.addEventListener('click', function () { clearFeedback(); pinValue = ''; renderPin(); });

    var backBtn = document.getElementById('chkPinBack');
    if (backBtn) backBtn.addEventListener('click', function () { clearFeedback(); pinValue = pinValue.slice(0, -1); renderPin(); });

    document.addEventListener('keydown', function (e) {
        if (
            regModal.style.display === 'block' ||
            confirmModal.style.display === 'block' ||
            reqModal.style.display === 'block' ||
            myReqModal.style.display === 'block' ||
            weekSchedModal.style.display === 'block' ||
            weekSummaryModal.style.display === 'block'
        ) return;
        if (e.target && (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA')) return;

        if (e.key >= '0' && e.key <= '9' && pinValue.length < 6) {
            clearFeedback();
            pinValue += e.key;
            renderPin();
        } else if (e.key === 'Backspace') {
            clearFeedback();
            pinValue = pinValue.slice(0, -1);
            renderPin();
        } else if (e.key === 'Enter' && pinValue.length >= 4) {
            e.preventDefault();
            sendPunch(false);
        }
    });

    function sendPunch(force) {
        clearFeedback();

        if (!empSelect || !empSelect.value) {
            showFeedback('err', 'Selecciona tu nombre primero.');
            return;
        }
        if (pinValue.length < 4) {
            showFeedback('err', 'Ingresa tu PIN de 4 a 6 dígitos.');
            return;
        }

        if (submitBtn) submitBtn.disabled = true;

        fetch('{{ route("asistencias.checador.punch") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify({ user_id: Number(empSelect.value), pin: pinValue, force: !!force })
        })
        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
        .then(function (res) {
            if (submitBtn) submitBtn.disabled = false;
            var d = res.data || {};

            if (d.status) {
                showFeedback('ok', d.message || 'Firma registrada correctamente.', 3000);
                if (d.pending_requests_count && d.pending_requests_count > 0) {
                    showPendingBanner(d.pending_requests_count);
                }
                renderFeed(d.today_logs || []);
                pinValue = '';
                renderPin();
                if (empSelect) {
                    empSelect.value = '';
                    renderSelectedEmployeeSchedule();
                }
                if (d.week_summary) {
                    openWeekSummaryAfterPunch(d.week_summary, d.message, d.pending_requests_count || 0);
                }
                return;
            }

            if (d.action === 'confirm') {
                clearFeedback();
                document.getElementById('chkConfirmTitle').textContent = d.title || 'Confirmar registro';
                document.getElementById('chkConfirmMessage').textContent = d.message || '¿Deseas continuar?';
                document.getElementById('chkConfirmAccept').textContent = d.confirm_text || 'Sí, continuar';
                confirmModal.style.display = 'block';
                return;
            }

            if (d.action === 'need_regularization' && d.pending) {
                clearFeedback();
                document.getElementById('chkRegLogId').value = d.pending.log_id;
                document.getElementById('chkRegHora').value = d.pending.hora_salida_sugerida || '';
                document.getElementById('chkRegMotivo').value = '';
                document.getElementById('chkRegError').classList.add('d-none');
                document.getElementById('chkRegSummary').innerHTML =
                    'No registraste tu salida del <strong>' + escHtml(d.pending.fecha) + '</strong> (Turno ' + d.pending.turno + ', Entrada ' + escHtml(d.pending.entrada) + '). Captura tu hora real de salida y el motivo para liberar ese turno.';
                regModal.style.display = 'block';
                return;
            }

            showFeedback('err', d.message || 'No se pudo registrar la firma.');
            pinValue = '';
            renderPin();
        })
        .catch(function () {
            if (submitBtn) submitBtn.disabled = false;
            showFeedback('err', 'Error de red al conectar con el servidor.');
        });
    }

    if (submitBtn) submitBtn.addEventListener('click', function () { sendPunch(false); });

    // Modal Confirmación
    function closeConfirm() { confirmModal.style.display = 'none'; }
    document.getElementById('chkConfirmClose').onclick = closeConfirm;
    document.getElementById('chkConfirmCancel').onclick = closeConfirm;
    document.getElementById('chkConfirmAccept').onclick = function () { closeConfirm(); sendPunch(true); };

    // Modal Regularización
    function closeReg() { regModal.style.display = 'none'; }
    document.getElementById('chkRegClose').onclick = closeReg;
    document.getElementById('chkRegCancel').onclick = closeReg;

    document.getElementById('chkRegSaveBtn').onclick = function () {
        var logId = Number(document.getElementById('chkRegLogId').value);
        var hora = document.getElementById('chkRegHora').value;
        var motivo = (document.getElementById('chkRegMotivo').value || '').trim();
        var errEl = document.getElementById('chkRegError');
        errEl.classList.add('d-none');

        if (!hora || motivo.length < 5) {
            errEl.textContent = 'Captura la hora de salida y un motivo de al menos 5 caracteres.';
            errEl.classList.remove('d-none');
            return;
        }

        var btn = this;
        btn.disabled = true;

        fetch('{{ route("asistencias.checador.regularize") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify({ user_id: Number(empSelect.value), pin: pinValue, log_id: logId, hora_salida: hora, motivo: motivo })
        })
        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
        .then(function (res) {
            btn.disabled = false;
            if (!res.ok || !res.data.status) {
                errEl.textContent = (res.data && res.data.message) ? res.data.message : 'No se pudo regularizar.';
                errEl.classList.remove('d-none');
                return;
            }
            closeReg();
            renderFeed(res.data.today_logs || []);
            sendPunch(false);
        })
        .catch(function () {
            btn.disabled = false;
            errEl.textContent = 'Error de red al guardar la regularización.';
            errEl.classList.remove('d-none');
        });
    };

    // Modal Solicitud de Permiso / Vacaciones (con selector de Turno)
    function closeReq() { reqModal.style.display = 'none'; }
    var openReqBtn = document.getElementById('chkOpenReqBtn');
    if (openReqBtn) {
        openReqBtn.addEventListener('click', function () {
            document.getElementById('chkReqError').classList.add('d-none');
            document.getElementById('chkReqPin').value = '';
            document.getElementById('chkReqMotivo').value = '';
            document.getElementById('chkReqTurno').value = '';
            if (empSelect && empSelect.value) {
                document.getElementById('chkReqUser').value = empSelect.value;
            }
            reqModal.style.display = 'block';
        });
    }
    document.getElementById('chkReqClose').onclick = closeReq;
    document.getElementById('chkReqCancel').onclick = closeReq;

    document.getElementById('chkReqSaveBtn').onclick = function () {
        var userId = document.getElementById('chkReqUser').value;
        var tipo = document.getElementById('chkReqTipo').value;
        var turno = document.getElementById('chkReqTurno').value;
        var pin = (document.getElementById('chkReqPin').value || '').trim();
        var ini = document.getElementById('chkReqIni').value;
        var fin = document.getElementById('chkReqFin').value;
        var motivo = (document.getElementById('chkReqMotivo').value || '').trim();
        var errEl = document.getElementById('chkReqError');
        errEl.classList.add('d-none');

        if (!userId || pin.length < 4 || !ini || !fin || motivo.length < 4) {
            errEl.textContent = 'Completa colaborador, PIN (4-6 dígitos), fechas y un motivo claro.';
            errEl.classList.remove('d-none');
            return;
        }

        var btn = this;
        btn.disabled = true;

        fetch('{{ route("asistencias.checador.solicitud") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify({
                user_id: Number(userId),
                pin: pin,
                tipo: tipo,
                turno: turno ? Number(turno) : null,
                fecha_inicio: ini,
                fecha_fin: fin,
                motivo: motivo
            })
        })
        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
        .then(function (res) {
            btn.disabled = false;
            if (!res.ok || !res.data.status) {
                errEl.textContent = (res.data && res.data.message) ? res.data.message : 'No se pudo enviar la solicitud.';
                errEl.classList.remove('d-none');
                return;
            }
            closeReq();
            showFeedback('ok', res.data.message || 'Solicitud enviada para autorización.', 5000);
        })
        .catch(function () {
            btn.disabled = false;
            errEl.textContent = 'Error de red al enviar la solicitud.';
            errEl.classList.remove('d-none');
        });
    };

    // Modal "Mis Permisos"
    var myReqListEl = document.getElementById('chkMyReqList');
    var myReqErrEl = document.getElementById('chkMyReqError');
    var myReqOkEl = document.getElementById('chkMyReqOk');
    var myReqUserEl = document.getElementById('chkMyReqUser');
    var myReqPinEl = document.getElementById('chkMyReqPin');

    function closeMyReq() {
        myReqModal.style.display = 'none';
        myReqPinEl.value = '';
        myReqListEl.innerHTML = '';
        myReqErrEl.classList.add('d-none');
        myReqOkEl.classList.add('d-none');
    }

    var openMyReqBtn = document.getElementById('chkOpenMyReqBtn');
    if (openMyReqBtn) {
        openMyReqBtn.addEventListener('click', function () {
            myReqErrEl.classList.add('d-none');
            myReqOkEl.classList.add('d-none');
            myReqPinEl.value = '';
            myReqListEl.innerHTML = '<div class="text-center py-3 text-muted small">Selecciona tu nombre, ingresa tu PIN y presiona Consultar.</div>';
            if (empSelect && empSelect.value) {
                myReqUserEl.value = empSelect.value;
            }
            myReqModal.style.display = 'block';
        });
    }
    document.getElementById('chkMyReqClose').onclick = closeMyReq;
    document.getElementById('chkMyReqCancel').onclick = closeMyReq;

    function renderMyRequests(items) {
        if (!Array.isArray(items) || items.length === 0) {
            myReqListEl.innerHTML = '<div class="text-center py-4 text-muted small">No tienes permisos ni vacaciones registradas.</div>';
            return;
        }
        var html = '';
        items.forEach(function (it) {
            html +=
                '<div class="chk-myreq-card ' + (it.estatus === 'pendiente' ? 'is-pending' : '') + '">' +
                    '<div class="d-flex flex-wrap align-items-center justify-content-between" style="gap:6px;">' +
                        '<div class="d-flex flex-wrap align-items-center" style="gap:5px;">' +
                            '<span class="chk-badge info">' + escHtml(it.tipo_label) + '</span>' +
                            '<span class="chk-badge muted">' + escHtml(it.turno_label || 'Todo el día') + '</span>' +
                            '<strong class="small text-dark">' + escHtml(it.periodo) + '</strong>' +
                        '</div>' +
                        '<span class="chk-badge ' + badgeClass(it.estatus) + '">' + escHtml(it.estatus_label) + '</span>' +
                    '</div>' +
                    '<div class="small text-dark mt-2"><strong>Motivo:</strong> ' + escHtml(it.motivo) + '</div>' +
                    (it.comentario_owner ? '<div class="small text-muted mt-1"><strong>Obs. Jefe:</strong> ' + escHtml(it.comentario_owner) + '</div>' : '') +
                    (it.autorizado_at ? '<div class="small text-muted mt-1" style="font-size:0.72rem;">Resuelto: ' + escHtml(it.autorizado_at) + (it.autorizado_por ? ' · ' + escHtml(it.autorizado_por) : '') + '</div>' : '') +
                    (it.can_cancel
                        ? '<div class="mt-2 text-right"><button type="button" class="btn btn-sm btn-outline-danger js-cancel-my-req" data-id="' + it.id + '" style="border-radius:8px;font-size:0.74rem;font-weight:700;"><i class="bi bi-trash mr-1"></i>Cancelar solicitud</button></div>'
                        : '') +
                '</div>';
        });
        myReqListEl.innerHTML = html;
    }

    document.getElementById('chkMyReqFetchBtn').addEventListener('click', function () {
        var userId = myReqUserEl.value;
        var pin = (myReqPinEl.value || '').trim();
        myReqErrEl.classList.add('d-none');
        myReqOkEl.classList.add('d-none');

        if (!userId || pin.length < 4) {
            myReqErrEl.textContent = 'Selecciona tu nombre e ingresa tu PIN (4 a 6 dígitos).';
            myReqErrEl.classList.remove('d-none');
            return;
        }

        var btn = this;
        btn.disabled = true;

        fetch('{{ route("asistencias.checador.mis_solicitudes") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify({ user_id: Number(userId), pin: pin })
        })
        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
        .then(function (res) {
            btn.disabled = false;
            if (!res.ok || !res.data.status) {
                myReqErrEl.textContent = (res.data && res.data.message) ? res.data.message : 'No se pudieron consultar tus solicitudes.';
                myReqErrEl.classList.remove('d-none');
                return;
            }
            renderMyRequests(res.data.items || []);
        })
        .catch(function () {
            btn.disabled = false;
            myReqErrEl.textContent = 'Error de red al consultar tus solicitudes.';
            myReqErrEl.classList.remove('d-none');
        });
    });

    myReqListEl.addEventListener('click', function (e) {
        var btn = e.target.closest('.js-cancel-my-req');
        if (!btn) return;

        var excId = Number(btn.getAttribute('data-id'));
        var userId = myReqUserEl.value;
        var pin = (myReqPinEl.value || '').trim();

        var executeCancel = function () {
            myReqErrEl.classList.add('d-none');
            myReqOkEl.classList.add('d-none');
            btn.disabled = true;

            fetch('{{ route("asistencias.checador.cancelar_solicitud") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({ user_id: Number(userId), pin: pin, exception_id: excId })
            })
            .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
            .then(function (res) {
                if (!res.ok || !res.data.status) {
                    btn.disabled = false;
                    myReqErrEl.textContent = (res.data && res.data.message) ? res.data.message : 'No se pudo cancelar.';
                    myReqErrEl.classList.remove('d-none');
                    return;
                }
                myReqOkEl.textContent = res.data.message || 'Solicitud cancelada.';
                myReqOkEl.classList.remove('d-none');
                renderMyRequests(res.data.items || []);
            })
            .catch(function () {
                btn.disabled = false;
                myReqErrEl.textContent = 'Error de red al cancelar la solicitud.';
                myReqErrEl.classList.remove('d-none');
            });
        };

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: '¿Cancelar solicitud?',
                text: 'Esta solicitud pendiente será eliminada.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Sí, cancelar',
                cancelButtonText: 'Volver'
            }).then(function (r) { if (r.isConfirmed) executeCancel(); });
        } else if (window.confirm('¿Seguro que deseas cancelar esta solicitud pendiente?')) {
            executeCancel();
        }
    });

    var refreshBtn = document.getElementById('chkRefreshFeed');
    if (refreshBtn) {
        refreshBtn.addEventListener('click', function () {
            fetch('{{ route("asistencias.checador.hoy") }}', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(function (r) { return r.json(); })
                .then(function (d) { if (d.status) renderFeed(d.items || []); });
        });
    }
});
</script>
@endsection