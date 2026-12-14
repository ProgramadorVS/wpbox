@extends('general.index', $setup)

@section('head')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    .agf-section {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px 20px;
        margin-bottom: 18px;
    }

    .agf-section-title {
        font-size: 0.76rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #00a884;
        margin-bottom: 14px;
        padding-bottom: 8px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .agf-label {
        font-size: 0.75rem;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 6px;
        display: block;
    }

    .agf-input {
        height: 42px !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        background: #ffffff !important;
        color: #0f172a !important;
        font-size: 0.88rem !important;
        font-weight: 600 !important;
        padding: 8px 12px !important;
    }

    .agf-input:focus {
        border-color: #00a884 !important;
        box-shadow: 0 0 0 3px rgba(0, 168, 132, 0.15) !important;
    }

    /* Tarjetas seleccionables para Menús Permitidos */
    .agf-menus-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(215px, 1fr));
        gap: 10px;
        align-items: stretch;
    }

    .agf-menu-card {
        position: relative;
        margin: 0;
        cursor: pointer;
        display: flex;
        height: 100%;
    }

    .agf-menu-card input[type="checkbox"] {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .agf-menu-card-body {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        width: 100%;
        height: 100%;
        min-height: 46px;
        padding: 10px 13px;
        border-radius: 11px;
        border: 1.5px solid #e2e8f0;
        background: #ffffff;
        color: #334155;
        font-size: 0.83rem;
        font-weight: 700;
        line-height: 1.2;
        transition: all 0.15s ease;
    }

    .agf-menu-card-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        min-width: 0;
        white-space: nowrap;
    }

    .agf-menu-card-body .agf-check-dot {
        width: 20px;
        height: 20px;
        border-radius: 6px;
        border: 1.5px solid #cbd5e1;
        background: #f8fafc;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: transparent;
        font-size: 0.78rem;
        flex-shrink: 0;
        transition: all 0.15s ease;
    }

    .agf-menu-card input[type="checkbox"]:checked + .agf-menu-card-body {
        border-color: #00a884;
        background: #ecfdf5;
        color: #065f46;
        box-shadow: 0 2px 8px rgba(0, 168, 132, 0.12);
    }

    .agf-menu-card input[type="checkbox"]:checked + .agf-menu-card-body .agf-check-dot {
        background: #00a884;
        border-color: #00a884;
        color: #ffffff;
    }

    .agf-switch-bar {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 14px;
    }

    .agf-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 14px;
        border-top: 1px solid #e2e8f0;
    }

    .agf-btn-save {
        background: linear-gradient(135deg, #00a884 0%, #059669 100%);
        border: 1px solid #00a884;
        color: #ffffff !important;
        border-radius: 10px;
        font-weight: 700;
        padding: 10px 24px;
        font-size: 0.88rem;
    }

    .agf-btn-save:hover {
        filter: brightness(0.96);
    }

    .agf-btn-cancel {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #475569 !important;
        border-radius: 10px;
        font-weight: 700;
        padding: 10px 18px;
        font-size: 0.88rem;
        text-decoration: none !important;
    }

    @media (max-width: 767.98px) {
        body.mapp-edge .main-content .card > .card-header .row {
            margin-left: 0 !important;
            margin-right: 0 !important;
            align-items: center !important;
            gap: 8px;
        }
        body.mapp-edge .main-content .card > .card-header [class*="col-"] {
            padding-left: 0 !important;
            padding-right: 0 !important;
            flex: 0 1 auto !important;
            max-width: 100% !important;
            width: auto !important;
        }
        body.mapp-edge .main-content .card > .card-header .text-right {
            margin-left: auto !important;
        }
        body.mapp-edge .main-content .card > .card-header h3 {
            font-size: 0.96rem !important;
            font-weight: 800 !important;
            margin: 0 !important;
        }
        body.mapp-edge .main-content .card > .card-header .btn {
            font-size: 0.74rem !important;
            padding: 6px 10px !important;
            border-radius: 9px !important;
        }

        .agf-wrap {
            padding: 10px 12px 18px 12px;
        }
        .agf-section {
            padding: 14px 12px;
            border-radius: 12px;
            margin-bottom: 12px;
        }
        .agf-menus-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }
        .agf-menu-card-body {
            padding: 10px;
            font-size: 0.78rem;
        }
        .agf-menu-card-label {
            white-space: normal;
        }
        .agf-footer {
            flex-direction: column-reverse;
            align-items: stretch;
        }
        .agf-btn-save,
        .agf-btn-cancel {
            width: 100%;
            text-align: center;
        }
    }
</style>
@endsection

@section('cardbody')
@php
    $isUpdate = isset($setup['isupdate']);
    $valName = old('name', $agent_item->name ?? ($fields[0]['value'] ?? ''));
    $valEmail = old('email', $agent_item->email ?? ($fields[1]['value'] ?? ''));
    $checkedMenus = $errors->any()
        ? old('allowed_menus', [])
        : old('allowed_menus', $selected_menus ?? []);

    $menuIcons = [
        'contacts' => 'bi-people',
        'chat' => 'bi-chat-dots',
        'citas' => 'bi-calendar-event',
        'campaigns' => 'bi-megaphone',
        'checador' => 'bi-clock-history',
        'permisos' => 'bi-calendar-heart',
    ];
@endphp

<div class="agf-wrap">
    <form action="{{ $setup['action'] }}" method="POST" enctype="multipart/form-data" autocomplete="off">
        @csrf
        @if ($isUpdate)
            @method('PUT')
        @endif

        {{-- Sección 1: Datos de Acceso --}}
        <div class="agf-section">
            <div class="agf-section-title">
                <i class="bi bi-person-badge"></i> Datos del Agente y Acceso
            </div>

            <div class="row">
                <div class="col-12 col-md-4 mb-3 mb-md-0">
                    <label class="agf-label" for="name">Nombre completo *</label>
                    <input
                        type="text"
                        name="name"
                        id="name"
                        class="form-control agf-input @error('name') is-invalid @enderror"
                        value="{{ $valName }}"
                        placeholder="Ej. Anahí López"
                        required
                    >
                    @error('name')
                        <span class="invalid-feedback d-block"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="col-12 col-md-4 mb-3 mb-md-0">
                    <label class="agf-label" for="email">Usuario / Correo *</label>
                    <input
                        type="text"
                        name="email"
                        id="email"
                        class="form-control agf-input @error('email') is-invalid @enderror"
                        value="{{ $valEmail }}"
                        placeholder="usuario o correo@empresa.com"
                        required
                    >
                    @error('email')
                        <span class="invalid-feedback d-block"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="col-12 col-md-4">
                    <label class="agf-label" for="password">
                        {{ $isUpdate ? 'Nueva Contraseña (opcional)' : 'Contraseña *' }}
                    </label>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control agf-input @error('password') is-invalid @enderror"
                        autocomplete="new-password"
                        placeholder="{{ $isUpdate ? 'Dejar vacío para no cambiar' : 'Mínimo 6 caracteres' }}"
                        {{ $isUpdate ? '' : 'required' }}
                    >
                    @error('password')
                        <span class="invalid-feedback d-block"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Sección 2: Menús Permitidos --}}
        <div class="agf-section">
            <div class="agf-section-title">
                <i class="bi bi-grid-1x2"></i> Menús Permitidos
            </div>

            <div class="agf-menus-grid">
                @foreach ($available_menus as $menuKey => $menuLabel)
                    <label class="agf-menu-card" for="menu_{{ $menuKey }}">
                        <input
                            type="checkbox"
                            name="allowed_menus[]"
                            id="menu_{{ $menuKey }}"
                            value="{{ $menuKey }}"
                            @checked(in_array($menuKey, $checkedMenus, true))
                        >
                        <div class="agf-menu-card-body">
                            <span class="agf-menu-card-label">
                                <i class="bi {{ $menuIcons[$menuKey] ?? 'bi-app' }} flex-shrink-0"></i>
                                <span>{{ $menuLabel }}</span>
                            </span>
                            <span class="agf-check-dot">
                                <i class="bi bi-check-lg"></i>
                            </span>
                        </div>
                    </label>
                @endforeach
            </div>

            @error('allowed_menus')
                <span class="invalid-feedback d-block mt-2"><strong>{{ $message }}</strong></span>
            @enderror
            @error('allowed_menus.*')
                <span class="invalid-feedback d-block mt-2"><strong>{{ $message }}</strong></span>
            @enderror
        </div>

        {{-- Sección 3: Reloj Checador (solo si el módulo está activo) --}}
        @if (!empty($checador_enabled))
            @php
                $reqAsist = old('requiere_asistencia', $agent_item->requiere_asistencia ?? false);
                $numEmp = old('numero_empleado', $agent_item->numero_empleado ?? '');
                $hasPin = !empty($agent_item?->checador_pin);
            @endphp

            <div class="agf-section">
                <div class="agf-section-title">
                    <i class="bi bi-clock-history"></i> Reloj Checador y Asistencia
                </div>

                <div class="agf-switch-bar">
                    <div>
                        <strong class="text-dark d-block" style="font-size: 0.86rem;">Requiere checar asistencia</strong>
                        <small class="text-muted">Actívalo para que este empleado aparezca en el Checador y en reportes de asistencia.</small>
                    </div>
                    <label class="custom-toggle mb-0 flex-shrink-0">
                        <input type="hidden" name="requiere_asistencia" value="0">
                        <input type="checkbox" name="requiere_asistencia" id="requiere_asistencia" value="1" @checked((bool) $reqAsist)>
                        <span class="custom-toggle-slider rounded-circle"></span>
                    </label>
                </div>

                <div class="row">
                    <div class="col-12 col-md-6 mb-3 mb-md-0">
                        <label class="agf-label" for="numero_empleado">Número de Empleado (opcional)</label>
                        <input
                            type="text"
                            name="numero_empleado"
                            id="numero_empleado"
                            class="form-control agf-input @error('numero_empleado') is-invalid @enderror"
                            value="{{ $numEmp }}"
                            maxlength="50"
                            placeholder="Ej. EMP-001"
                        >
                        @error('numero_empleado')
                            <span class="invalid-feedback d-block"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="agf-label" for="checador_pin">
                            PIN de Checador (4 a 6 dígitos)
                            @if ($hasPin)
                                <span class="badge badge-success ml-1">PIN configurado</span>
                            @endif
                        </label>
                        <input
                            type="password"
                            inputmode="numeric"
                            pattern="[0-9]{4,6}"
                            maxlength="6"
                            name="checador_pin"
                            id="checador_pin"
                            class="form-control agf-input @error('checador_pin') is-invalid @enderror"
                            autocomplete="new-password"
                            placeholder="{{ $hasPin ? 'Dejar vacío para conservar el actual' : 'Ej. 1234' }}"
                        >
                        @error('checador_pin')
                            <span class="invalid-feedback d-block"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>
                </div>
            </div>
        @endif

        <div class="agf-footer">
            <a href="{{ $setup['action_link'] }}" class="agf-btn-cancel">Cancelar</a>
            <button type="submit" class="btn agf-btn-save">
                <i class="bi bi-check-lg mr-1"></i> {{ $isUpdate ? __('Actualizar Agente') : __('Guardar Agente') }}
            </button>
        </div>
    </form>
</div>

<script>
    document.body.classList.add('mapp-edge');
</script>
@endsection