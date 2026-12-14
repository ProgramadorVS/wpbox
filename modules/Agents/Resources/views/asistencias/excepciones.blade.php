@extends('layouts.app', ['title' => 'Permisos y Vacaciones'])

@section('admin_title')
    Permisos y Vacaciones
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

    .att-pending-pill {
        background: #f59e0b;
        color: #ffffff;
        font-size: 0.72rem;
        font-weight: 800;
        padding: 3px 9px;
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
    .att-badge.muted { background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }

    .att-pin-highlight {
        background: #fefce8 !important;
        border-color: #f59e0b !important;
    }

    @media (min-width: 768px) {
        .att-exc-form-acc { border: none; background: transparent; }
        .att-exc-form-acc > .mapp-acc-trigger { display: none !important; }
        .att-exc-form-acc > .mapp-acc-panel {
            display: block !important; padding: 0 !important; border-top: none !important; background: transparent !important;
        }
    }

    @media (max-width: 767.98px) {
        .att-banner { border-radius: 0; margin-bottom: 10px; padding: 14px 12px; }
        .att-card { border: none; border-bottom: 6px solid #f1f5f9; border-radius: 0; box-shadow: none; padding: 10px 12px; margin-bottom: 0; }
        .att-exc-form-acc { border: 1px solid #e2e8f0; border-radius: 10px; background: #ffffff; }
        .att-exc-form-acc > .mapp-acc-trigger {
            display: flex; align-items: center; justify-content: space-between; width: 100%; padding: 10px 12px; font-size: 0.78rem; background: #f8fafc;
        }
        .att-exc-form-acc > .mapp-acc-panel { padding: 12px; background: #ffffff; }
        .att-exc-form-desktop-title { display: none !important; }
        .att-exc-save-btn { width: 100%; height: 42px; }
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
    $excStatusBadge = function (string $estatus): string {
        return match ($estatus) {
            'autorizada' => 'ok',
            'rechazada' => 'err',
            default => 'warn',
        };
    };
@endphp

<div class="header pb-5 pt-4 pt-md-6">
    <div class="container-fluid att-wrap">
        <div class="att-banner">
            <div>
                <h1 class="mb-0 text-white" style="font-size: 1.35rem; font-weight: 800;">
                    <i class="bi bi-calendar-heart mr-2" style="color: #6ee7b7;"></i>Permisos y Vacaciones
                    @if ($pendingExceptionsCount > 0)
                        <span class="att-pending-pill ml-2">{{ $pendingExceptionsCount }} pendientes</span>
                    @endif
                </h1>
                <small style="color: rgba(255,255,255,0.82);">
                    @if ($isOwner)
                        Captura, autoriza o rechaza solicitudes de vacaciones, permisos, incapacidades y días festivos.
                    @else
                        Captura solicitudes de permisos, vacaciones, incapacidades o días festivos y consulta su estatus de autorización.
                    @endif
                </small>
            </div>
            <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                @if ($isOwner)
                    <a href="{{ route('asistencias.index') }}" class="btn btn-sm btn-light" style="border-radius: 10px; font-weight: 700;">
                        <i class="bi bi-bar-chart-line mr-1 text-primary"></i> Monitor Asistencias
                    </a>
                @endif
                <a href="{{ route('asistencias.kiosco') }}" class="btn btn-sm btn-light" style="border-radius: 10px; font-weight: 700;">
                    <i class="bi bi-clock-history mr-1 text-success"></i> Ir al Checador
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

    <div class="att-card">
        <div class="mapp-acc att-exc-form-acc {{ $errors->any() ? 'is-open' : '' }}">
            <button type="button" class="mapp-acc-trigger" data-mapp-acc-toggle aria-expanded="{{ $errors->any() ? 'true' : 'false' }}">
                <span class="d-inline-flex align-items-center font-weight-bold text-dark">
                    <i class="bi bi-calendar-plus mr-2 text-success"></i>
                    Registrar Vacaciones, Permiso, Festivo o Incapacidad
                </span>
                <span class="mapp-acc-chevron"><i class="bi bi-chevron-down"></i></span>
            </button>

            <div class="mapp-acc-panel">
                <div class="d-flex flex-wrap align-items-center justify-content-between mb-3 att-exc-form-desktop-title">
                    <h5 class="font-weight-bold text-dark mb-0">
                        <i class="bi bi-calendar-plus text-success mr-1"></i>
                        {{ $isOwner ? 'Registrar Excepción Directa' : 'Capturar Nueva Solicitud' }}
                    </h5>
                    @if ($isOwner)
                        <span class="badge badge-success">Se guarda autorizada en automático</span>
                    @else
                        <span class="badge badge-warning">Se envía como pendiente de autorización</span>
                    @endif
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

                        @if (! $isOwner)
                            <div class="col-12 col-md-3 mb-2 mb-md-0" id="excPinWrap">
                                <label class="att-label" for="exc_pin">
                                    <i class="bi bi-shield-lock-fill text-warning mr-1"></i> NIP Colaborador *
                                </label>
                                <input type="password"
                                       inputmode="numeric"
                                       maxlength="6"
                                       name="pin"
                                       id="exc_pin"
                                       class="form-control att-input att-pin-highlight"
                                       autocomplete="new-password"
                                       placeholder="NIP de 4-6 dígitos">
                            </div>

                            <div class="col-12 col-md-6 mb-2 mb-md-0" id="excMotivoWrap">
                                <label class="att-label" for="exc_motivo">Motivo / Nota</label>
                                <input type="text" name="motivo" id="exc_motivo" class="form-control att-input" maxlength="255" value="{{ old('motivo') }}" placeholder="Ej. Día feriado oficial / Permiso por cita médica">
                            </div>
                        @else
                            <div class="col-12 col-md-9 mb-2 mb-md-0">
                                <label class="att-label" for="exc_motivo">Motivo / Nota</label>
                                <input type="text" name="motivo" id="exc_motivo" class="form-control att-input" maxlength="255" value="{{ old('motivo') }}" placeholder="Ej. Día feriado oficial / Permiso por cita médica">
                            </div>
                        @endif

                        <div class="col-12 col-md-3">
                            <button type="submit" class="btn att-btn-green att-exc-save-btn w-100" style="height: 40px;">
                                <i class="bi bi-plus-circle"></i> {{ $isOwner ? 'Guardar Excepción' : 'Enviar Solicitud' }}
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
                        @php
                            $canDeleteRow = $isOwner || $ex->estatus === 'pendiente';
                        @endphp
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
                                    @if ($isOwner)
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
                                    @endif

                                    @if ($canDeleteRow)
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
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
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
            @php
                $canDeleteRow = $isOwner || $ex->estatus === 'pendiente';
            @endphp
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

                    @if ($isOwner || $canDeleteRow)
                        <div class="att-exc-mob-actions">
                            @if ($isOwner)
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
                            @endif

                            @if ($canDeleteRow)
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
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="text-center py-4 text-muted small">No hay solicitudes ni excepciones registradas.</div>
        @endforelse
    </div>
</div>

@if ($isOwner)
    {{-- Formulario oculto para Autorizar / Rechazar rápido (solo Owner) --}}
    <form id="quickStatusForm" method="POST" style="display:none;">
        @csrf
        <input type="hidden" name="estatus" id="qsEstatus">
        <input type="hidden" name="comentario_owner" id="qsComentario">
    </form>
@endif
@endsection

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.body.classList.add('mapp-edge');

    var tipoSel = document.getElementById('exc_tipo');
    var userSel = document.getElementById('exc_user');
    var hintEl = document.getElementById('excUserHint');
    var pinWrap = document.getElementById('excPinWrap');
    var pinInput = document.getElementById('exc_pin');
    var motivoWrap = document.getElementById('excMotivoWrap');

    function syncExceptionFormFields() {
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

        // Para agentes (staff): exigir NIP cuando hay colaborador específico; ocultarlo en festivo masivo
        if (pinWrap && pinInput) {
            var isFestivoMasivo = isFestivo && userSel.value === '';
            pinWrap.style.display = isFestivoMasivo ? 'none' : '';
            pinInput.required = !isFestivoMasivo;
            if (isFestivoMasivo) {
                pinInput.value = '';
            }

            if (motivoWrap) {
                motivoWrap.classList.toggle('col-md-9', isFestivoMasivo);
                motivoWrap.classList.toggle('col-md-6', !isFestivoMasivo);
            }
        }
    }

    if (tipoSel) {
        tipoSel.addEventListener('change', syncExceptionFormFields);
    }
    if (userSel) {
        userSel.addEventListener('change', syncExceptionFormFields);
    }
    syncExceptionFormFields();

    // Autorizar / Rechazar rápido con comentario vía SweetAlert2 (solo Owner)
    var qsForm = document.getElementById('quickStatusForm');
    if (qsForm) {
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
    }

    // Eliminar excepción con SweetAlert2
    document.querySelectorAll('.js-delete-exception-form').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var label = form.getAttribute('data-label') || 'esta excepción';

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: '¿Eliminar solicitud?',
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