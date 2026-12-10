@extends('layouts.app', ['title' => 'Monitor de Asistencias'])

@section('admin_title')
    Monitor de Asistencias
@endsection

@section('head')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    .att-wrap { max-width: 1320px; margin: 0 auto; }

    .att-banner {
        background: linear-gradient(135deg, #0f172a 0%, #065f46 100%);
        color: #ffffff;
        border-radius: 18px;
        padding: 18px 22px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
        box-shadow: 0 10px 26px rgba(15, 23, 42, 0.14);
    }

    .att-tabs {
        display: inline-flex;
        flex-wrap: wrap;
        gap: 6px;
        background: #f1f5f9;
        padding: 5px;
        border-radius: 12px;
        margin-bottom: 16px;
    }

    .att-tabs .nav-link {
        border-radius: 9px !important;
        font-size: 0.84rem;
        font-weight: 700;
        color: #475569;
        padding: 8px 16px;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .att-tabs .nav-link.active {
        background: #ffffff !important;
        color: #00a884 !important;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
    }

    .att-pending-pill {
        background: #f59e0b;
        color: #ffffff;
        font-size: 0.68rem;
        font-weight: 800;
        padding: 2px 7px;
        border-radius: 999px;
    }

    .att-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 18px 20px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        margin-bottom: 16px;
    }

    .att-kpi-grid {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 10px;
        margin-bottom: 16px;
    }

    .att-kpi-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 12px 14px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    }

    .att-kpi-lbl { font-size: 0.68rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.04em; color: #64748b; }
    .att-kpi-val { font-size: 1.3rem; font-weight: 800; color: #0f172a; margin-top: 2px; line-height: 1.15; }

    .att-label { font-size: 0.72rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.04em; color: #64748b; margin-bottom: 5px; display: block; }

    .att-input, .att-select {
        height: 40px !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        background: #ffffff !important;
        color: #0f172a !important;
        font-size: 0.84rem !important;
        font-weight: 600 !important;
        padding: 6px 10px !important;
    }

    .att-input:focus, .att-select:focus {
        border-color: #00a884 !important;
        box-shadow: 0 0 0 3px rgba(0, 168, 132, 0.15) !important;
    }

    .att-btn-green {
        background: linear-gradient(135deg, #00a884 0%, #059669 100%);
        border: 1px solid #00a884;
        color: #ffffff !important;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.82rem;
        padding: 8px 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        text-decoration: none !important;
    }

    .att-btn-green:hover { filter: brightness(0.96); }

    .att-table-wrap { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; }
    .att-table { width: 100%; margin-bottom: 0; border-collapse: collapse; }
    .att-table thead th {
        background: #f8fafc;
        color: #64748b;
        font-size: 0.69rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 11px 10px;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
    }
    .att-table tbody td {
        padding: 10px;
        font-size: 0.82rem;
        color: #1e293b;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .att-table tbody tr:last-child td { border-bottom: none; }
    .att-table tbody tr.row-reg { background-color: #fefce8; }
    .att-table tbody tr.row-miss { background-color: #fef2f2; }
    .att-table tbody tr.row-exc { background-color: #eff6ff; }
    .att-table tbody tr.row-pending { background-color: #fffbeb; }

    .att-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 8px;
        border-radius: 7px;
        font-size: 0.68rem;
        font-weight: 800;
        text-transform: uppercase;
        white-space: nowrap;
    }
    .att-badge.ok { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
    .att-badge.warn { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
    .att-badge.err { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
    .att-badge.info { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
    .att-badge.reg { background: #fef9c3; color: #854d0e; border: 1px solid #fde047; }
    .att-badge.muted { background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }

    @media (min-width: 768px) {
        .att-filters-acc, .att-exc-form-acc { border: none; background: transparent; }
        .att-filters-acc > .mapp-acc-trigger, .att-exc-form-acc > .mapp-acc-trigger { display: none !important; }
        .att-filters-acc > .mapp-acc-panel, .att-exc-form-acc > .mapp-acc-panel {
            display: block !important; padding: 0 !important; border-top: none !important; background: transparent !important;
        }
    }

    @media (max-width: 1199.98px) {
        .att-kpi-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }

    @media (max-width: 767.98px) {
        .att-banner { border-radius: 0; margin-bottom: 0; padding: 14px 12px; }
        .att-tabs-wrap { padding: 10px 12px 0 12px; background: #ffffff; }
        .att-tabs { width: 100%; margin-bottom: 10px; }
        .att-tabs .nav-item { flex: 1; }
        .att-tabs .nav-link { width: 100%; justify-content: center; font-size: 0.74rem; padding: 8px 6px; text-align: center; }
        .att-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; padding: 0 12px; margin-bottom: 10px; }
        .att-kpi-box { padding: 10px 12px; border-radius: 10px; }
        .att-kpi-val { font-size: 1.12rem; }
        .att-card { border: none; border-bottom: 6px solid #f1f5f9; border-radius: 0; box-shadow: none; padding: 10px 12px; margin-bottom: 0; }
        .att-filters-acc, .att-exc-form-acc { border: 1px solid #e2e8f0; border-radius: 10px; background: #ffffff; }
        .att-filters-acc > .mapp-acc-trigger, .att-exc-form-acc > .mapp-acc-trigger {
            display: flex; align-items: center; justify-content: space-between; width: 100%; padding: 10px 12px; font-size: 0.78rem; background: #f8fafc;
        }
        .att-filters-acc > .mapp-acc-panel, .att-exc-form-acc > .mapp-acc-panel { padding: 12px; background: #ffffff; }
        .att-exc-form-desktop-title { display: none !important; }
        .att-exc-save-btn { width: 100%; height: 42px; }
        .att-mobile-item { padding: 12px; border-bottom: 1px solid #e2e8f0; background: #ffffff; }
        .att-mobile-item.row-reg { background: #fefce8; }
        .att-mobile-item.row-miss { background: #fef2f2; }
        .att-mobile-item.row-exc { background: #eff6ff; }
        .att-exc-mobile-list { background: #ffffff; }
        .att-exc-mobile-acc { border: none; border-bottom: 1px solid #e2e8f0; border-radius: 0; background: #ffffff; }
        .att-exc-mobile-acc.is-pending > .mapp-acc-trigger { background: #fffbeb; }
        .att-exc-mobile-acc > .mapp-acc-trigger {
            display: flex; align-items: center; justify-content: space-between; width: 100%; padding: 12px; background: #ffffff; text-align: left; gap: 10px;
        }
        .att-exc-mobile-acc > .mapp-acc-panel { padding: 10px 12px 12px 12px; background: #f8fafc; border-top: 1px dashed #e2e8f0; }
        .att-exc-mob-actions { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 6px; margin-top: 8px; }
    }
</style>
@endsection

@section('content')
@php
    $exportUrl = route('asistencias.export', array_filter([
        'fecha_inicio' => $filters['fecha_inicio'] ?? null,
        'fecha_fin' => $filters['fecha_fin'] ?? null,
        'user_id' => $filters['user_id'] ?? null,
        'estatus' => ($filters['estatus'] ?? 'TODOS') !== 'TODOS' ? $filters['estatus'] : null,
    ]));

    $badgeMap = function (string $status): string {
        return match ($status) {
            'ASISTENCIA' => 'ok',
            'RETARDO' => 'warn',
            'REGULARIZADA' => 'reg',
            'FALTA', 'OMISION_SALIDA' => 'err',
            default => 'info',
        };
    };

    $excStatusBadge = function (string $estatus): string {
        return match ($estatus) {
            'autorizada' => 'ok',
            'rechazada' => 'err',
            default => 'warn',
        };
    };

    $rowClassMap = function (string $status): string {
        if ($status === 'REGULARIZADA') return 'row-reg';
        if (in_array($status, ['FALTA', 'OMISION_SALIDA'], true)) return 'row-miss';
        if (in_array($status, ['VACACIONES', 'INCAPACIDAD', 'FESTIVO', 'PERMISO'], true)) return 'row-exc';
        return '';
    };
@endphp

<div class="header pb-5 pt-4 pt-md-6">
    <div class="container-fluid att-wrap">
        <div class="att-banner">
            <div>
                <h1 class="mb-0 text-white" style="font-size: 1.35rem; font-weight: 800;">
                    <i class="bi bi-bar-chart-line mr-2" style="color: #6ee7b7;"></i>Monitor de Asistencias
                </h1>
                <small style="color: rgba(255,255,255,0.82);">
                    Control de entradas, salidas, retardos, autorizaciones de permisos y reporte Excel.
                </small>
            </div>
            <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                <a href="{{ route('asistencias.kiosco') }}" class="btn btn-sm btn-light" style="border-radius: 10px; font-weight: 700;">
                    <i class="bi bi-clock-history mr-1 text-success"></i> Ir al Checador
                </a>
                <a href="{{ $exportUrl }}" class="btn btn-sm btn-success" style="background: #00a884; border-color: #00a884; border-radius: 10px; font-weight: 700;">
                    <i class="bi bi-file-earmark-excel mr-1"></i> Exportar Excel
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid mt--4 pb-5 att-wrap">
    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show mx-2 mx-md-0" style="border-radius: 12px; font-weight: 600;">
            <i class="bi bi-check-circle-fill mr-1"></i> {{ session('status') }}
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger mx-2 mx-md-0" style="border-radius: 12px;">
            <ul class="mb-0 pl-3 small font-weight-bold">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Pestañas --}}
    <div class="att-tabs-wrap">
        <ul class="nav nav-pills att-tabs" id="attTabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link {{ $activeTab === 'monitor' ? 'active' : '' }}" id="tab-monitor" data-toggle="tab" href="#pane-monitor" role="tab">
                    <i class="bi bi-table"></i> Asistencias ({{ count($rows) }})
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $activeTab === 'excepciones' ? 'active' : '' }}" id="tab-excepciones" data-toggle="tab" href="#pane-excepciones" role="tab">
                    <i class="bi bi-calendar-heart"></i> Permisos / Vacaciones ({{ $exceptions->count() }})
                    @if ($pendingExceptionsCount > 0)
                        <span class="att-pending-pill">{{ $pendingExceptionsCount }} pend.</span>
                    @endif
                </a>
            </li>
        </ul>
    </div>

    <div class="tab-content">
        {{-- PESTAÑA 1: MONITOR --}}
        <div class="tab-pane fade {{ $activeTab === 'monitor' ? 'show active' : '' }}" id="pane-monitor" role="tabpanel">
            <div class="att-kpi-grid">
                <div class="att-kpi-box">
                    <div class="att-kpi-lbl">Asistencias</div>
                    <div class="att-kpi-val text-success">{{ number_format($kpis['asistencias']) }}</div>
                </div>
                <div class="att-kpi-box">
                    <div class="att-kpi-lbl">Retardos</div>
                    <div class="att-kpi-val" style="color: #d97706;">
                        {{ number_format($kpis['retardos']) }}
                        @if($kpis['minutos_retardo'] > 0)
                            <small class="text-muted" style="font-size: 0.72rem;">({{ $kpis['minutos_retardo'] }}m)</small>
                        @endif
                    </div>
                </div>
                <div class="att-kpi-box">
                    <div class="att-kpi-lbl">Faltas</div>
                    <div class="att-kpi-val text-danger">{{ number_format($kpis['faltas']) }}</div>
                </div>
                <div class="att-kpi-box">
                    <div class="att-kpi-lbl">Omisiones / Reg.</div>
                    <div class="att-kpi-val" style="color: #a16207;">{{ number_format($kpis['omisiones']) }}</div>
                </div>
                <div class="att-kpi-box">
                    <div class="att-kpi-lbl">Excepciones</div>
                    <div class="att-kpi-val text-primary">{{ number_format($kpis['excepciones']) }}</div>
                </div>
                <div class="att-kpi-box">
                    <div class="att-kpi-lbl">Horas Trabajadas</div>
                    <div class="att-kpi-val">{{ $kpis['horas_trabajadas_fmt'] }}</div>
                </div>
            </div>

            <div class="att-card">
                <div class="mapp-acc att-filters-acc">
                    <button type="button" class="mapp-acc-trigger" data-mapp-acc-toggle aria-expanded="false">
                        <span class="d-inline-flex align-items-center font-weight-bold text-dark">
                            <i class="bi bi-funnel mr-2 text-success"></i>
                            Filtros ({{ $filters['fecha_inicio'] }} a {{ $filters['fecha_fin'] }})
                        </span>
                        <span class="mapp-acc-chevron"><i class="bi bi-chevron-down"></i></span>
                    </button>

                    <div class="mapp-acc-panel">
                        <form method="GET" action="{{ route('asistencias.index') }}">
                            <input type="hidden" name="tab" value="monitor">
                            <div class="row align-items-end">
                                <div class="col-6 col-md-2 mb-2 mb-md-0">
                                    <label class="att-label" for="f_inicio">Desde</label>
                                    <input type="date" id="f_inicio" name="fecha_inicio" class="form-control att-input" value="{{ $filters['fecha_inicio'] }}">
                                </div>
                                <div class="col-6 col-md-2 mb-2 mb-md-0">
                                    <label class="att-label" for="f_fin">Hasta</label>
                                    <input type="date" id="f_fin" name="fecha_fin" class="form-control att-input" value="{{ $filters['fecha_fin'] }}">
                                </div>
                                <div class="col-12 col-md-3 mb-2 mb-md-0">
                                    <label class="att-label" for="f_user">Empleado</label>
                                    <select id="f_user" name="user_id" class="form-control att-select">
                                        <option value="">[Todos los empleados]</option>
                                        @foreach ($employees as $emp)
                                            <option value="{{ $emp->id }}" @selected((int) $filters['user_id'] === (int) $emp->id)>
                                                {{ $emp->name }}@if($emp->numero_empleado) ({{ $emp->numero_empleado }})@endif
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12 col-md-2 mb-2 mb-md-0">
                                    <label class="att-label" for="f_estatus">Estatus</label>
                                    <select id="f_estatus" name="estatus" class="form-control att-select">
                                        <option value="TODOS" @selected($filters['estatus'] === 'TODOS')>[Todos]</option>
                                        <option value="ASISTENCIA" @selected($filters['estatus'] === 'ASISTENCIA')>Asistencia</option>
                                        <option value="RETARDO" @selected($filters['estatus'] === 'RETARDO')>Retardo</option>
                                        <option value="FALTA" @selected($filters['estatus'] === 'FALTA')>Falta</option>
                                        <option value="OMISIONES" @selected($filters['estatus'] === 'OMISIONES')>Omisión / Regularizada</option>
                                        <option value="EXCEPCION" @selected($filters['estatus'] === 'EXCEPCION')>Vacaciones / Festivo / Incap.</option>
                                    </select>
                                </div>
                                <div class="col-12 col-md-3 d-flex" style="gap: 6px;">
                                    <button type="submit" class="btn att-btn-green flex-fill" style="height: 40px;">
                                        <i class="bi bi-search"></i> Filtrar
                                    </button>
                                    <a href="{{ $exportUrl }}" class="btn btn-outline-success" style="height: 40px; border-radius: 10px; font-weight: 700; display: inline-flex; align-items: center; padding: 0 12px;" title="Descargar Excel">
                                        <i class="bi bi-file-earmark-excel"></i>
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="d-none d-md-block att-table-wrap">
                <div class="table-responsive">
                    <table class="att-table">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Empleado</th>
                                <th>Turno / Horario</th>
                                <th class="text-center">Entrada</th>
                                <th class="text-center">Salida</th>
                                <th class="text-center">Estatus</th>
                                <th class="text-center">Horas</th>
                                <th>Motivo / Auditoría IP</th>
                                <th class="text-right">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rows as $r)
                                <tr class="{{ $rowClassMap($r['estatus_general']) }}">
                                    <td style="white-space: nowrap;">
                                        <div class="font-weight-bold text-dark">{{ $r['fecha_fmt'] }}</div>
                                        <small class="text-muted">{{ $r['dia_nombre'] }}</small>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold text-dark">{{ $r['empleado'] }}</div>
                                        @if ($r['numero_empleado']) <small class="text-muted">{{ $r['numero_empleado'] }}</small> @endif
                                    </td>
                                    <td style="white-space: nowrap;">
                                        @if ($r['turno']) <span class="badge badge-light border text-dark">T{{ $r['turno'] }}</span> @endif
                                        <span class="small text-muted ml-1">{{ $r['horario_prog'] ?: 'Extra / Excepción' }}</span>
                                    </td>
                                    <td class="text-center font-weight-bold">
                                        {{ $r['entrada'] ?: '-' }}
                                        @if ($r['minutos_retardo'] > 0) <div class="small" style="color: #d97706;">+{{ $r['minutos_retardo'] }}m</div> @endif
                                    </td>
                                    <td class="text-center font-weight-bold">{{ $r['salida'] ?: '-' }}</td>
                                    <td class="text-center"><span class="att-badge {{ $badgeMap($r['estatus_general']) }}">{{ $r['estatus_label'] }}</span></td>
                                    <td class="text-center" style="white-space: nowrap;">{{ $r['horas_trabajadas_fmt'] }}</td>
                                    <td style="max-width: 240px;">
                                        @if ($r['motivo']) <div class="small font-weight-bold text-dark">{{ $r['motivo'] }}</div> @endif
                                        @if ($r['entrada_ip'] || $r['salida_ip'])
                                            <div class="small text-muted" style="font-size: 0.7rem;">
                                                IP: {{ $r['entrada_ip'] ?: '-' }}@if($r['salida_ip'] && $r['salida_ip'] !== $r['entrada_ip']) / {{ $r['salida_ip'] }}@endif
                                            </div>
                                        @endif
                                        @if (! $r['motivo'] && ! $r['entrada_ip'] && ! $r['salida_ip']) <span class="text-muted small">-</span> @endif
                                    </td>
                                    <td class="text-right" style="white-space: nowrap;">
                                        @if (!empty($r['log_id']))
                                            <form method="POST"
                                                  action="{{ route('asistencias.logs.destroy', $r['log_id']) }}"
                                                  class="d-inline js-delete-log-form"
                                                  data-label="{{ $r['empleado'] }} · {{ $r['fecha_fmt'] }} (Turno {{ $r['turno'] }})">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="fecha_inicio" value="{{ $filters['fecha_inicio'] }}">
                                                <input type="hidden" name="fecha_fin" value="{{ $filters['fecha_fin'] }}">
                                                <input type="hidden" name="user_id" value="{{ $filters['user_id'] }}">
                                                <input type="hidden" name="estatus" value="{{ $filters['estatus'] }}">
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar registro" style="border-radius: 8px;">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="9" class="text-center py-5 text-muted">No hay registros de asistencia en el rango y filtros seleccionados.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="d-block d-md-none bg-white">
                @forelse ($rows as $r)
                    <div class="att-mobile-item {{ $rowClassMap($r['estatus_general']) }}">
                        <div class="d-flex align-items-start justify-content-between" style="gap: 8px;">
                            <div style="min-width: 0;">
                                <div class="font-weight-bold text-dark" style="font-size: 0.88rem;">{{ $r['empleado'] }}</div>
                                <div class="small text-muted">
                                    {{ $r['dia_nombre'] }} {{ $r['fecha_fmt'] }}
                                    @if($r['turno']) · T{{ $r['turno'] }} @endif
                                    @if($r['horario_prog']) ({{ $r['horario_prog'] }}) @endif
                                </div>
                            </div>
                            <div class="d-flex align-items-center" style="gap: 6px;">
                                <span class="att-badge {{ $badgeMap($r['estatus_general']) }}">{{ $r['estatus_label'] }}</span>
                                @if (!empty($r['log_id']))
                                    <form method="POST"
                                          action="{{ route('asistencias.logs.destroy', $r['log_id']) }}"
                                          class="d-inline js-delete-log-form"
                                          data-label="{{ $r['empleado'] }} · {{ $r['fecha_fmt'] }} (Turno {{ $r['turno'] }})">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="fecha_inicio" value="{{ $filters['fecha_inicio'] }}">
                                        <input type="hidden" name="fecha_fin" value="{{ $filters['fecha_fin'] }}">
                                        <input type="hidden" name="user_id" value="{{ $filters['user_id'] }}">
                                        <input type="hidden" name="estatus" value="{{ $filters['estatus'] }}">
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2" title="Eliminar registro" style="border-radius: 7px; height: 26px;">
                                            <i class="bi bi-trash" style="font-size: 0.78rem;"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                        <div class="d-flex flex-wrap align-items-center mt-2 small" style="gap: 12px;">
                            <span>Ent: <strong>{{ $r['entrada'] ?: '-' }}</strong>@if($r['minutos_retardo'] > 0) <span style="color:#d97706;">(+{{ $r['minutos_retardo'] }}m)</span>@endif</span>
                            <span>Sal: <strong>{{ $r['salida'] ?: '-' }}</strong></span>
                            <span>Hrs: <strong>{{ $r['horas_trabajadas_fmt'] }}</strong></span>
                        </div>
                        @if ($r['motivo'] || $r['entrada_ip'])
                            <div class="small text-muted mt-1" style="font-size: 0.72rem;">
                                @if ($r['motivo']) <div class="text-dark font-weight-bold">{{ $r['motivo'] }}</div> @endif
                                @if ($r['entrada_ip']) <div>IP: {{ $r['entrada_ip'] }}@if($r['salida_ip'] && $r['salida_ip'] !== $r['entrada_ip']) / {{ $r['salida_ip'] }}@endif</div> @endif
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-5 text-muted small">No hay registros de asistencia en el rango seleccionado.</div>
                @endforelse
            </div>
        </div>

        {{-- PESTAÑA 2: PERMISOS, VACACIONES, FESTIVOS E INCAPACIDADES --}}
        <div class="tab-pane fade {{ $activeTab === 'excepciones' ? 'show active' : '' }}" id="pane-excepciones" role="tabpanel">
            <div class="att-card">
                <div class="mapp-acc att-exc-form-acc {{ $errors->any() ? 'is-open' : '' }}">
                    <button type="button" class="mapp-acc-trigger" data-mapp-acc-toggle aria-expanded="{{ $errors->any() ? 'true' : 'false' }}">
                        <span class="d-inline-flex align-items-center font-weight-bold text-dark">
                            <i class="bi bi-calendar-plus mr-2 text-success"></i>
                            Registrar Vacaciones, Festivo o Incapacidad
                        </span>
                        <span class="mapp-acc-chevron"><i class="bi bi-chevron-down"></i></span>
                    </button>

                    <div class="mapp-acc-panel">
                        <div class="d-flex flex-wrap align-items-center justify-content-between mb-3 att-exc-form-desktop-title">
                            <h5 class="font-weight-bold text-dark mb-0">
                                <i class="bi bi-calendar-plus text-success mr-1"></i> Registrar Excepción Directa
                            </h5>
                            <span class="badge badge-success">Se guarda autorizada en automático</span>
                        </div>

                        <form method="POST" action="{{ route('asistencias.excepciones.store') }}">
                            @csrf
                            <div class="row align-items-end">
                                <div class="col-6 col-md-2 mb-2">
                                    <label class="att-label" for="exc_tipo">Tipo *</label>
                                    <select name="tipo" id="exc_tipo" class="form-control att-select" required>
                                        @foreach ($tiposExcepcion as $key => $label)
                                            <option value="{{ $key }}" @selected(old('tipo') === $key)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-6 col-md-2 mb-2">
                                    <label class="att-label" for="exc_turno">Turno *</label>
                                    <select name="turno" id="exc_turno" class="form-control att-select">
                                        <option value="">Todo el día</option>
                                        @foreach ($turnosExcepcion as $tKey => $tLbl)
                                            <option value="{{ $tKey }}" @selected((string) old('turno') === (string) $tKey)>{{ $tLbl }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-12 col-md-3 mb-2">
                                    <label class="att-label" for="exc_user">Empleado <span id="excUserHint" class="text-muted"></span></label>
                                    <select name="user_id" id="exc_user" class="form-control att-select">
                                        <option value="">-- Selecciona un empleado --</option>
                                        @foreach ($employees as $emp)
                                            <option value="{{ $emp->id }}" @selected((int) old('user_id') === (int) $emp->id)>{{ $emp->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-6 col-md-2 mb-2">
                                    <label class="att-label" for="exc_inicio">Fecha inicio *</label>
                                    <input type="date" name="fecha_inicio" id="exc_inicio" class="form-control att-input" value="{{ old('fecha_inicio', now()->toDateString()) }}" required>
                                </div>

                                <div class="col-6 col-md-3 mb-2">
                                    <label class="att-label" for="exc_fin">Fecha fin *</label>
                                    <input type="date" name="fecha_fin" id="exc_fin" class="form-control att-input" value="{{ old('fecha_fin', now()->toDateString()) }}" required>
                                </div>

                                <div class="col-12 col-md-9 mb-2 mb-md-0">
                                    <label class="att-label" for="exc_motivo">Motivo / Nota</label>
                                    <input type="text" name="motivo" id="exc_motivo" class="form-control att-input" maxlength="255" value="{{ old('motivo') }}" placeholder="Ej. Día feriado oficial / Permiso por cita médica">
                                </div>

                                <div class="col-12 col-md-3">
                                    <button type="submit" class="btn att-btn-green att-exc-save-btn w-100" style="height: 40px;">
                                        <i class="bi bi-plus-circle"></i> Guardar Excepción
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Tabla PC de Excepciones --}}
            <div class="d-none d-md-block att-table-wrap">
                <div class="table-responsive">
                    <table class="att-table">
                        <thead>
                            <tr>
                                <th>Tipo / Turno</th>
                                <th>Aplica a</th>
                                <th>Periodo</th>
                                <th>Estatus / Autorización</th>
                                <th>Motivo y Comentario</th>
                                <th class="text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($exceptions as $ex)
                                <tr class="{{ $ex->estatus === 'pendiente' ? 'row-pending' : '' }}">
                                    <td>
                                        <div class="d-flex flex-column align-items-start" style="gap: 4px;">
                                            <span class="att-badge info">{{ $tiposExcepcion[$ex->tipo] ?? ucfirst($ex->tipo) }}</span>
                                            <span class="att-badge muted" style="font-size: 0.62rem;">{{ $ex->turno_label }}</span>
                                        </div>
                                    </td>
                                    <td class="font-weight-bold text-dark">{{ $ex->user ? $ex->user->name : 'Todos los colaboradores' }}</td>
                                    <td style="white-space: nowrap;">
                                        {{ $ex->fecha_inicio->format('d/m/Y') }}
                                        @if ($ex->fecha_fin->toDateString() !== $ex->fecha_inicio->toDateString())
                                            a {{ $ex->fecha_fin->format('d/m/Y') }}
                                        @endif
                                    </td>
                                    <td>
                                        <span class="att-badge {{ $excStatusBadge($ex->estatus) }}">
                                            {{ $estatusExcepcion[$ex->estatus] ?? ucfirst($ex->estatus) }}
                                        </span>
                                        @if ($ex->autorizado_at)
                                            <div class="small text-muted mt-1" style="font-size: 0.7rem;">
                                                {{ $ex->autorizado_at->format('d/m/Y H:i') }}
                                                @if ($ex->autorizadoPor) · {{ $ex->autorizadoPor->name }} @endif
                                            </div>
                                        @endif
                                    </td>
                                    <td style="max-width: 260px;">
                                        <div class="small text-dark">{{ $ex->motivo ?: '-' }}</div>
                                        @if ($ex->comentario_owner)
                                            <div class="small text-muted mt-1" style="font-size: 0.72rem;">
                                                <strong>Obs. Jefe:</strong> {{ $ex->comentario_owner }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-right" style="white-space: nowrap;">
                                        <div class="d-inline-flex align-items-center" style="gap: 5px;">
                                            @if ($ex->estatus !== 'autorizada')
                                                <button type="button"
                                                        class="btn btn-sm btn-success js-quick-status"
                                                        title="Autorizar"
                                                        style="border-radius: 8px; background: #00a884; border-color: #00a884;"
                                                        data-url="{{ route('asistencias.excepciones.estatus', $ex->id) }}"
                                                        data-status="autorizada"
                                                        data-label="{{ $ex->user ? $ex->user->name : 'Todos los colaboradores' }} ({{ $ex->turno_label }})"
                                                        data-comment="{{ $ex->comentario_owner ?? '' }}">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            @endif
                                            @if ($ex->estatus !== 'rechazada')
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-warning js-quick-status"
                                                        title="Rechazar"
                                                        style="border-radius: 8px;"
                                                        data-url="{{ route('asistencias.excepciones.estatus', $ex->id) }}"
                                                        data-status="rechazada"
                                                        data-label="{{ $ex->user ? $ex->user->name : 'Todos los colaboradores' }} ({{ $ex->turno_label }})"
                                                        data-comment="{{ $ex->comentario_owner ?? '' }}">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            @endif
                                            <form method="POST"
                                                  action="{{ route('asistencias.excepciones.destroy', $ex->id) }}"
                                                  class="d-inline js-delete-exception-form"
                                                  data-label="{{ ($tiposExcepcion[$ex->tipo] ?? ucfirst($ex->tipo)) }} ({{ $ex->turno_label }}) · {{ $ex->user ? $ex->user->name : 'Todos los colaboradores' }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar" style="border-radius: 8px;">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center py-4 text-muted">No hay solicitudes ni excepciones registradas.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Lista Móvil de Excepciones con Acordeón --}}
            <div class="d-block d-md-none att-exc-mobile-list">
                @forelse ($exceptions as $ex)
                    <div class="mapp-acc att-exc-mobile-acc {{ $ex->estatus === 'pendiente' ? 'is-pending' : '' }}">
                        <button type="button" class="mapp-acc-trigger" data-mapp-acc-toggle aria-expanded="false">
                            <div style="min-width: 0; flex: 1;">
                                <div class="d-flex flex-wrap align-items-center" style="gap: 5px;">
                                    <span class="att-badge info">{{ $tiposExcepcion[$ex->tipo] ?? ucfirst($ex->tipo) }}</span>
                                    <span class="att-badge muted">{{ $ex->turno_label }}</span>
                                    <span class="att-badge {{ $excStatusBadge($ex->estatus) }}">{{ $estatusExcepcion[$ex->estatus] ?? ucfirst($ex->estatus) }}</span>
                                </div>
                                <div class="font-weight-bold text-dark mt-1" style="font-size: 0.86rem;">
                                    {{ $ex->user ? $ex->user->name : 'Todos los colaboradores' }}
                                </div>
                                <div class="small text-muted">
                                    <i class="bi bi-calendar3 mr-1"></i>
                                    {{ $ex->fecha_inicio->format('d/m/Y') }}
                                    @if ($ex->fecha_fin->toDateString() !== $ex->fecha_inicio->toDateString()) a {{ $ex->fecha_fin->format('d/m/Y') }} @endif
                                </div>
                            </div>
                            <span class="mapp-acc-chevron flex-shrink-0"><i class="bi bi-chevron-down"></i></span>
                        </button>

                        <div class="mapp-acc-panel">
                            <div class="small text-dark"><strong>Motivo:</strong> {{ $ex->motivo ?: 'Sin motivo' }}</div>
                            @if ($ex->comentario_owner)
                                <div class="small text-muted mt-1"><strong>Obs. Jefe:</strong> {{ $ex->comentario_owner }}</div>
                            @endif
                            @if ($ex->autorizado_at)
                                <div class="small text-muted mt-1" style="font-size: 0.72rem;">
                                    Resuelto: {{ $ex->autorizado_at->format('d/m/Y H:i') }}
                                    @if ($ex->autorizadoPor) · {{ $ex->autorizadoPor->name }} @endif
                                </div>
                            @endif

                            <div class="att-exc-mob-actions">
                                @if ($ex->estatus !== 'autorizada')
                                    <button type="button"
                                            class="btn btn-sm btn-success js-quick-status"
                                            style="border-radius: 9px; background: #00a884; border-color: #00a884; font-weight: 700;"
                                            data-url="{{ route('asistencias.excepciones.estatus', $ex->id) }}"
                                            data-status="autorizada"
                                            data-label="{{ $ex->user ? $ex->user->name : 'Todos los colaboradores' }} ({{ $ex->turno_label }})"
                                            data-comment="{{ $ex->comentario_owner ?? '' }}">
                                        <i class="bi bi-check-lg mr-1"></i> Autorizar
                                    </button>
                                @endif
                                @if ($ex->estatus !== 'rechazada')
                                    <button type="button"
                                            class="btn btn-sm btn-outline-warning js-quick-status"
                                            style="border-radius: 9px; font-weight: 700;"
                                            data-url="{{ route('asistencias.excepciones.estatus', $ex->id) }}"
                                            data-status="rechazada"
                                            data-label="{{ $ex->user ? $ex->user->name : 'Todos los colaboradores' }} ({{ $ex->turno_label }})"
                                            data-comment="{{ $ex->comentario_owner ?? '' }}">
                                        <i class="bi bi-x-lg mr-1"></i> Rechazar
                                    </button>
                                @endif
                                <form method="POST"
                                      action="{{ route('asistencias.excepciones.destroy', $ex->id) }}"
                                      class="js-delete-exception-form"
                                      data-label="{{ ($tiposExcepcion[$ex->tipo] ?? ucfirst($ex->tipo)) }} ({{ $ex->turno_label }}) · {{ $ex->user ? $ex->user->name : 'Todos los colaboradores' }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger w-100" style="border-radius: 9px; font-weight: 700;">
                                        <i class="bi bi-trash mr-1"></i> Eliminar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted small">No hay solicitudes ni excepciones registradas.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Formulario oculto para Autorizar / Rechazar rápido --}}
<form id="quickStatusForm" method="POST" style="display:none;">
    @csrf
    <input type="hidden" name="estatus" id="qsEstatus">
    <input type="hidden" name="comentario_owner" id="qsComentario">
</form>
@endsection

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.body.classList.add('mapp-edge');

    var tipoSel = document.getElementById('exc_tipo');
    var userSel = document.getElementById('exc_user');
    var hintEl = document.getElementById('excUserHint');

    function syncExceptionUserReq() {
        if (!tipoSel || !userSel) return;
        var isFestivo = tipoSel.value === 'festivo';
        userSel.required = !isFestivo;

        if (userSel.options.length > 0) {
            userSel.options[0].text = isFestivo
                ? '-- Todos los colaboradores --'
                : '-- Selecciona un empleado --';
        }

        if (hintEl) {
            hintEl.textContent = isFestivo ? '(opcional: todos los colaboradores)' : '*';
        }
    }

    if (tipoSel) {
        tipoSel.addEventListener('change', syncExceptionUserReq);
        syncExceptionUserReq();
    }

    // Autorizar / Rechazar rápido con comentario vía SweetAlert2
    var qsForm = document.getElementById('quickStatusForm');
    document.querySelectorAll('.js-quick-status').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var url = this.getAttribute('data-url');
            var status = this.getAttribute('data-status');
            var label = this.getAttribute('data-label') || '';
            var prevComment = this.getAttribute('data-comment') || '';
            var isApprove = status === 'autorizada';

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: isApprove ? '¿Autorizar solicitud?' : '¿Rechazar solicitud?',
                    text: label,
                    icon: isApprove ? 'question' : 'warning',
                    input: 'text',
                    inputLabel: 'Comentario (opcional)',
                    inputValue: prevComment,
                    inputPlaceholder: isApprove ? 'Ej. Autorizado' : 'Ej. Motivo del rechazo',
                    showCancelButton: true,
                    confirmButtonColor: isApprove ? '#00a884' : '#d97706',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: isApprove ? 'Sí, autorizar' : 'Sí, rechazar',
                    cancelButtonText: 'Cancelar'
                }).then(function (result) {
                    if (result.isConfirmed) {
                        qsForm.action = url;
                        document.getElementById('qsEstatus').value = status;
                        document.getElementById('qsComentario').value = result.value || '';
                        qsForm.submit();
                    }
                });
            } else if (window.confirm((isApprove ? '¿Autorizar' : '¿Rechazar') + ' solicitud de ' + label + '?')) {
                qsForm.action = url;
                document.getElementById('qsEstatus').value = status;
                document.getElementById('qsComentario').value = '';
                qsForm.submit();
            }
        });
    });

    // Eliminar registro del reloj checador con SweetAlert2
    document.querySelectorAll('.js-delete-log-form').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var label = form.getAttribute('data-label') || 'este registro';

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: '¿Eliminar registro del checador?',
                    text: 'Se eliminará permanentemente: ' + label,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then(function (result) {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            } else if (window.confirm('¿Seguro que deseas eliminar ' + label + '?')) {
                form.submit();
            }
        });
    });

    // Eliminar excepción con SweetAlert2
    document.querySelectorAll('.js-delete-exception-form').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var label = form.getAttribute('data-label') || 'esta excepción';

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: '¿Eliminar excepción?',
                    text: 'Se eliminará: ' + label,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then(function (result) {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            } else if (window.confirm('¿Seguro que deseas eliminar ' + label + '?')) {
                form.submit();
            }
        });
    });
});
</script>
@endsection