@extends('layouts.app', ['title' => __('Configuración')])

@section('head')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    .ow-apps-sidebar {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
        padding: 16px;
    }
.ow-apps-nav .nav-item {
        padding-right: 0 !important;
        width: 100%;
    }


    .ow-apps-nav .nav-link {
        border-radius: 11px !important;
        font-size: 0.84rem;
        font-weight: 700;
        color: #334155;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        padding: 11px 14px;
        text-align: left;
        transition: all 0.15s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
    }

    .ow-apps-nav .nav-link:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
        color: #0f172a;
        transform: translateY(-1px);
    }

    .ow-apps-nav .nav-link.active {
        background: linear-gradient(135deg, #00a884, #059669) !important;
        border-color: transparent !important;
        color: #ffffff !important;
        box-shadow: 0 6px 14px rgba(0, 168, 132, 0.25);
    }

    .ow-apps-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
        padding: 24px 26px;
    }

    .ow-section-title {
        font-size: 0.8rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #00a884;
        margin-bottom: 14px;
        padding-bottom: 8px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .ow-label {
        font-size: 0.74rem;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 6px;
        display: block;
    }

    .ow-readonly-box {
        min-height: 42px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #f8fafc;
        color: #334155;
        font-size: 0.88rem;
        font-weight: 600;
        padding: 9px 13px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .ow-input {
        height: 42px;
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        font-size: 0.88rem !important;
        font-weight: 600 !important;
        color: #0f172a !important;
        padding: 8px 13px !important;
        background-color: #ffffff !important;
    }

    .ow-input:focus {
        border-color: #00a884 !important;
        box-shadow: 0 0 0 3px rgba(0, 168, 132, 0.15) !important;
    }

    .ow-logo-box {
        width: 100%;
        max-width: 240px;
        height: 120px;
        border: 1px dashed #cbd5e1;
        border-radius: 12px;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        padding: 8px;
        margin-bottom: 10px;
    }

    .ow-logo-box img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }

    .ow-giro-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.76rem;
        font-weight: 700;
        border: 1px solid transparent;
    }

    .ow-giro-badge.giro-med { background: #f0fdfa; border-color: #99f6e4; color: #0f766e; }
    .ow-giro-badge.giro-neg { background: #eef2ff; border-color: #c7d2fe; color: #4338ca; }

    .ow-apps-panel .form-control-label {
        font-size: 0.82rem;
        font-weight: 700;
        color: #334155;
        margin-bottom: 6px;
    }

    .ow-apps-panel input.form-control,
    .ow-apps-panel select.form-control,
    .ow-apps-panel textarea.form-control {
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        font-size: 0.88rem !important;
        color: #0f172a !important;
        background-color: #ffffff !important;
        box-shadow: none !important;
    }

    .ow-apps-panel input.form-control:focus,
    .ow-apps-panel select.form-control:focus,
    .ow-apps-panel textarea.form-control:focus {
        border-color: #00a884 !important;
        box-shadow: 0 0 0 3px rgba(0, 168, 132, 0.15) !important;
    }

    /* === ESTILOS REDISEÑO WEB WIDGET WHATSAPP === */
    .ww-color-box {
        display: flex;
        align-items: center;
        gap: 10px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 5px 10px;
        background: #ffffff;
        height: 42px;
    }

    .ww-color-picker {
        width: 34px;
        height: 28px;
        border: none;
        background: transparent;
        padding: 0;
        cursor: pointer;
    }

    .ww-color-hex {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 0.82rem;
        font-weight: 700;
        color: #334155;
        text-transform: uppercase;
    }

    .ww-preview-stage {
        background: linear-gradient(145deg, #f1f5f9 0%, #e2e8f0 100%);
        border: 1px solid #cbd5e1;
        border-radius: 16px;
        padding: 20px 16px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 14px;
    }

    .ww-preview-card {
        width: 100%;
        max-width: 310px;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 14px 30px rgba(15, 23, 42, 0.16);
        background: #efeae2;
    }

    .ww-preview-header {
        padding: 14px 16px;
        display: flex;
        align-items: center;
        gap: 11px;
        color: #ffffff;
        transition: background-color 0.2s ease;
    }

    .ww-preview-avatar {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.92);
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        flex-shrink: 0;
        font-weight: 800;
        color: #0f172a;
    }

    .ww-preview-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .ww-preview-online-dot {
        width: 11px;
        height: 11px;
        border-radius: 50%;
        background: #22c55e;
        border: 2px solid #ffffff;
        position: absolute;
        bottom: 0;
        right: 0;
    }

    .ww-preview-body {
        padding: 16px 14px;
        min-height: 92px;
        background-image: radial-gradient(rgba(15, 23, 42, 0.05) 1px, transparent 1px);
        background-size: 14px 14px;
    }

    .ww-preview-bubble {
        background: #ffffff;
        color: #1e293b;
        border-radius: 0 14px 14px 14px;
        padding: 10px 13px;
        font-size: 0.83rem;
        line-height: 1.4;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.1);
        max-width: 90%;
        word-break: break-word;
    }

    .ww-preview-time {
        font-size: 0.66rem;
        color: #94a3b8;
        text-align: right;
        margin-top: 4px;
    }

    .ww-preview-footer {
        background: #ffffff;
        padding: 12px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .ww-preview-cta {
        width: 100%;
        border: none;
        border-radius: 999px;
        padding: 9px 14px;
        color: #ffffff;
        font-size: 0.82rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.15);
    }

    .ww-preview-input-wrap {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .ww-preview-fake-input {
        flex: 1;
        height: 36px;
        border: 1px solid #cbd5e1;
        border-radius: 999px;
        padding: 0 12px;
        font-size: 0.78rem;
        color: #94a3b8;
        display: flex;
        align-items: center;
        background: #f8fafc;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    .ww-preview-send-btn {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .ww-preview-fab {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.22);
        align-self: flex-end;
    }

    .ww-code-box {
        background: #0f172a;
        color: #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 0.76rem;
        line-height: 1.55;
        word-break: break-all;
        border: 1px solid #1e293b;
    }
</style>
@endsection

@section('content')
@php
    $giro = $company->getGiroInfo();
    $currentLogo = !empty($company->logo)
        ? $company->logom
        : env('LOGO_URL' . $company->id, config('settings.logo'));

    $isWidgetTabActive = ($activeTab ?? 'company_info') === 'web_widget'
        || old('_from_web_widget') === '1';

    $wLogo = $widget['logo'] ?? '';
    $wPhone = old('phone_number', $widget['phone_number'] ?? '');
    $wHeader = old('header_text', $widget['header_text'] ?? $company->name);
    $wSubtext = old('header_subtext', $widget['header_subtext'] ?? 'En línea · Respuesta rápida');
    $wText = old('widget_text', $widget['widget_text'] ?? "Hola 👋\n¿En qué podemos ayudarte hoy?");
    $wBtnText = old('button_text', $widget['button_text'] ?? 'Chatear por WhatsApp');
    $wType = (string) old('widget_type', $widget['widget_type'] ?? '1');
    $wPlaceholder = old('input_field_placeholder', $widget['input_field_placeholder'] ?? 'Escribe tu mensaje...');
    $wBtnColor = old('button_color', $widget['button_color'] ?? '#14c656');
    $wHeaderColor = old('header_color', $widget['header_color'] ?? '#006654');
    $wUrl = $widget['url'] ?? null;
@endphp

<div class="header pb-6 pt-5 pt-md-7">
    <div class="container-fluid">
        <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap: 10px;">
            <div>
                <h1 class="mb-0" style="font-size: 1.45rem; font-weight: 800; color: #0f172a;">
                    <i class="bi bi-sliders mr-2" style="color: #00a884;"></i>Configuración
                </h1>
                <small class="text-muted">Datos de la empresa, parámetros del sistema y Widget Web de WhatsApp</small>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid mt--5 pb-5">
    <div class="row">
        <!-- Menú lateral de pestañas -->
        <div class="col-xl-3 mb-4">
            <div class="ow-apps-sidebar">
                <ul class="nav nav-pills flex-column ow-apps-nav" id="tabs-icons-text" role="tablist">
                    <li class="nav-item pb-2">
                        <a class="nav-link js-config-tab {{ !$isWidgetTabActive ? 'active' : '' }}"
                           id="company_info_tab"
                           data-toggle="tab"
                           href="#company_info"
                           role="tab"
                           aria-controls="company_info"
                           aria-selected="{{ !$isWidgetTabActive ? 'true' : 'false' }}">
                            <span>🏢</span> Datos de la Empresa
                        </a>
                    </li>
                    @foreach ($separators as $separator)
                        <li class="nav-item pb-2">
                            <a class="nav-link js-config-tab"
                               id="{{ $separator['snake'].'_tab' }}"
                               data-toggle="tab"
                               href="#{{ $separator['snake'] }}"
                               role="tab"
                               aria-controls="{{ $separator['snake'] }}"
                               aria-selected="false">
                                <span>{{ $separator['icon'] }}</span> {{ $separator['name'] }}
                            </a>
                        </li>
                    @endforeach
                    <li class="nav-item pb-0">
                        <a class="nav-link {{ $isWidgetTabActive ? 'active' : '' }}"
                           id="web_widget_tab"
                           href="#web_widget"
                           role="tab"
                           aria-controls="web_widget"
                           aria-selected="{{ $isWidgetTabActive ? 'true' : 'false' }}">
                            <span>🌐</span> Widget Web WhatsApp
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Contenido de pestañas -->
        <div class="col-xl-9">
            @include('partials.flash')

            @if ($errors->any())
                <div class="alert alert-danger" style="border-radius: 12px;">
                    <ul class="mb-0 pl-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Formulario principal de Configuración de Empresa y Apps -->
            <form id="restorant-apps-form"
                  method="post"
                  autocomplete="off"
                  enctype="multipart/form-data"
                  action="{{ route('admin.owner.updateApps', $company) }}"
                  style="{{ $isWidgetTabActive ? 'display: none;' : '' }}">
                @csrf
                @method('put')

                <div class="ow-apps-panel">
                    <div class="tab-content" id="myTabContent">
                        <!-- Pestaña 1: Datos de la Empresa -->
                        <div class="tab-pane fade {{ !$isWidgetTabActive ? 'show active' : '' }}" id="company_info" role="tabpanel" aria-labelledby="company_info_tab">
                            <div class="row">
                                <div class="col-12 col-lg-8 mb-4 mb-lg-0">
                                    <div class="ow-section-title">
                                        <i class="bi bi-building"></i> Información de la Empresa
                                    </div>

                                    <div class="row">
                                        <div class="col-12 col-md-6 form-group mb-3">
                                            <label class="ow-label">Nombre de la Compañía</label>
                                            <div class="ow-readonly-box">
                                                <span>{{ $company->name }}</span>
                                                <i class="bi bi-lock-fill text-muted" title="Solo lectura"></i>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6 form-group mb-3">
                                            <label class="ow-label">Giro de la Empresa</label>
                                            <div class="ow-readonly-box">
                                                <span class="ow-giro-badge {{ $giro['class'] }}">
                                                    <i class="bi {{ $giro['icon'] }}"></i> {{ $giro['full_label'] }}
                                                </span>
                                                <i class="bi bi-lock-fill text-muted" title="Solo lectura"></i>
                                            </div>
                                        </div>

                                        <div class="col-12 form-group mb-3">
                                            <label class="ow-label">Descripción / Título en Login</label>
                                            <div class="ow-readonly-box">
                                                <span>{{ $company->description ?: 'Sin descripción registrada' }}</span>
                                                <i class="bi bi-lock-fill text-muted" title="Solo lectura"></i>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="ow-section-title mt-3">
                                        <i class="bi bi-geo-alt"></i> Contacto y Ubicación (Editable)
                                    </div>

                                    <div class="row">
                                        <div class="col-12 col-md-6 form-group mb-3">
                                            <label class="ow-label" for="company_phone">Teléfono de la Empresa</label>
                                            <input
                                                type="text"
                                                name="company_phone"
                                                id="company_phone"
                                                class="form-control ow-input"
                                                value="{{ old('company_phone', $company->phone) }}"
                                                placeholder="Ej. 2299350051"
                                            >
                                        </div>

                                        <div class="col-12 col-md-6 form-group mb-3">
                                            <label class="ow-label" for="company_email">Correo Electrónico de la Empresa</label>
                                            <input
                                                type="email"
                                                name="company_email"
                                                id="company_email"
                                                class="form-control ow-input"
                                                value="{{ old('company_email', $company->email) }}"
                                                placeholder="empresa@dominio.com"
                                            >
                                        </div>

                                        <div class="col-12 form-group mb-0">
                                            <label class="ow-label" for="company_address">Dirección</label>
                                            <input
                                                type="text"
                                                name="company_address"
                                                id="company_address"
                                                class="form-control ow-input"
                                                value="{{ old('company_address', $company->address) }}"
                                                placeholder="Dirección de la empresa"
                                            >
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-4">
                                    <div class="ow-section-title">
                                        <i class="bi bi-image"></i> Logo de la Compañía
                                    </div>

                                    <div class="ow-logo-box" id="ownerLogoPreviewBox">
                                        @if(!empty($currentLogo))
                                            <img src="{{ $currentLogo }}" alt="Logo actual">
                                        @else
                                            <span class="text-muted small">Sin logo cargado</span>
                                        @endif
                                    </div>

                                    <div class="form-group mb-0">
                                        <label class="ow-label" for="company_logo">Cambiar Logo (Sidebar y Login)</label>
                                        <input
                                            type="file"
                                            name="company_logo"
                                            id="company_logo"
                                            class="form-control ow-input"
                                            accept="image/*"
                                            style="padding-top: 6px !important;"
                                        >
                                        <small class="text-muted d-block mt-1">Formato PNG o JPG recomendado. Se refleja automáticamente en el menú lateral y en el login por subdominio.</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pestañas dinámicas de configuración / apps -->
                        @foreach ($separators as $separator)
                            <div class="tab-pane fade" id="{{ $separator['snake'] }}" role="tabpanel" aria-labelledby="{{ $separator['snake'].'_tab' }}">
                                @include('partials.fields', ['fields' => $separator['fields']])
                            </div>
                        @endforeach
                    </div>

                    <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-success" style="background-color: #00a884; border-color: #00a884; border-radius: 10px; font-weight: 700; padding: 10px 24px;">
                            <i class="bi bi-check-lg mr-1"></i> Guardar Cambios
                        </button>
                    </div>
                </div>
            </form>

            <!-- Panel Independiente: Widget Web de WhatsApp (sin anidar formularios) -->
            <div id="web_widget_section" style="{{ $isWidgetTabActive ? '' : 'display: none;' }}">
                <div class="ow-apps-panel">
                    <div class="row">
                        <!-- Columna izquierda: Configuración del Widget -->
                        <div class="col-12 col-lg-7 mb-4 mb-lg-0">
                            <form action="{{ route('embedwhatsapp.store') }}" method="POST" enctype="multipart/form-data" autocomplete="off">
                                @csrf
                                <input type="hidden" name="_from_web_widget" value="1">

                                <div class="ow-section-title">
                                    <i class="bi bi-whatsapp"></i> Configuración del Widget Web de WhatsApp
                                </div>

                                <div class="row">
                                    <div class="col-12 col-md-6 form-group mb-3">
                                        <label class="ow-label" for="ww_phone_number">Número de WhatsApp *</label>
                                        <input
                                            type="text"
                                            name="phone_number"
                                            id="ww_phone_number"
                                            class="form-control ow-input"
                                            value="{{ $wPhone }}"
                                            placeholder="Ej. 5212291234567"
                                            required
                                        >
                                        <small class="text-muted">Incluye código de país sin signos (ej. 521...).</small>
                                    </div>

                                    <div class="col-12 col-md-6 form-group mb-3">
                                        <label class="ow-label" for="ww_widget_type">Tipo de Widget *</label>
                                        <select name="widget_type" id="ww_widget_type" class="form-control ow-input" required>
                                            <option value="1" @selected($wType === '1')>Botón directo para iniciar chat</option>
                                            <option value="2" @selected($wType === '2')>Caja de texto para escribir mensaje</option>
                                        </select>
                                    </div>

                                    <div class="col-12 col-md-6 form-group mb-3">
                                        <label class="ow-label" for="ww_header_text">Nombre / Título de Cabecera *</label>
                                        <input
                                            type="text"
                                            name="header_text"
                                            id="ww_header_text"
                                            class="form-control ow-input"
                                            value="{{ $wHeader }}"
                                            placeholder="Ej. Atención a Pacientes"
                                            required
                                        >
                                    </div>

                                    <div class="col-12 col-md-6 form-group mb-3">
                                        <label class="ow-label" for="ww_header_subtext">Subtítulo / Estado *</label>
                                        <input
                                            type="text"
                                            name="header_subtext"
                                            id="ww_header_subtext"
                                            class="form-control ow-input"
                                            value="{{ $wSubtext }}"
                                            placeholder="Ej. En línea · Respuesta rápida"
                                            required
                                        >
                                    </div>

                                    <div class="col-12 form-group mb-3">
                                        <label class="ow-label" for="ww_widget_text">Mensaje de Bienvenida *</label>
                                        <textarea
                                            name="widget_text"
                                            id="ww_widget_text"
                                            class="form-control"
                                            rows="3"
                                            placeholder="Hola 👋 ¿En qué podemos ayudarte?"
                                            required
                                        >{{ $wText }}</textarea>
                                    </div>

                                    <div class="col-12 col-md-6 form-group mb-3" id="ww_button_text_wrap">
                                        <label class="ow-label" for="ww_button_text">Texto del Botón *</label>
                                        <input
                                            type="text"
                                            name="button_text"
                                            id="ww_button_text"
                                            class="form-control ow-input"
                                            value="{{ $wBtnText }}"
                                            placeholder="Ej. Chatear por WhatsApp"
                                            required
                                        >
                                    </div>

                                    <div class="col-12 col-md-6 form-group mb-3" id="ww_placeholder_wrap">
                                        <label class="ow-label" for="ww_placeholder">Texto sugerido en caja de mensaje</label>
                                        <input
                                            type="text"
                                            name="input_field_placeholder"
                                            id="ww_placeholder"
                                            class="form-control ow-input"
                                            value="{{ $wPlaceholder }}"
                                            placeholder="Ej. Escribe tu mensaje..."
                                        >
                                    </div>

                                    <div class="col-6 form-group mb-3">
                                        <label class="ow-label" for="ww_header_color">Color de Cabecera</label>
                                        <div class="ww-color-box">
                                            <input type="color" name="header_color" id="ww_header_color" class="ww-color-picker" value="{{ $wHeaderColor }}">
                                            <span class="ww-color-hex" id="ww_header_color_hex">{{ $wHeaderColor }}</span>
                                        </div>
                                    </div>

                                    <div class="col-6 form-group mb-3">
                                        <label class="ow-label" for="ww_button_color">Color del Botón</label>
                                        <div class="ww-color-box">
                                            <input type="color" name="button_color" id="ww_button_color" class="ww-color-picker" value="{{ $wBtnColor }}">
                                            <span class="ww-color-hex" id="ww_button_color_hex">{{ $wBtnColor }}</span>
                                        </div>
                                    </div>

                                    <div class="col-12 form-group mb-3">
                                        <label class="ow-label" for="ww_logo">Logo / Avatar del Widget (opcional)</label>
                                        <input
                                            type="file"
                                            name="logo"
                                            id="ww_logo"
                                            class="form-control ow-input"
                                            accept="image/*"
                                            style="padding-top: 6px !important;"
                                        >
                                        <small class="text-muted">Imagen cuadrada recomendada (PNG o JPG).</small>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end pt-3 border-top">
                                    <button type="submit" class="btn btn-success" style="background-color: #00a884; border-color: #00a884; border-radius: 10px; font-weight: 700; padding: 10px 24px;">
                                        <i class="bi bi-check-lg mr-1"></i> Guardar Widget
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Columna derecha: Vista Previa en Vivo + Código para Incrustar -->
                        <div class="col-12 col-lg-5">
                            <div class="ow-section-title">
                                <i class="bi bi-eye"></i> Vista Previa en Vivo
                            </div>

                            <div class="ww-preview-stage mb-4">
                                <div class="ww-preview-card">
                                    <div class="ww-preview-header" id="wwPrevHeader" style="background-color: {{ $wHeaderColor }};">
                                        <div class="ww-preview-avatar" id="wwPrevAvatar">
                                            @if (!empty($wLogo))
                                                <img src="{{ $wLogo }}" alt="Avatar">
                                            @else
                                                <span>{{ mb_strtoupper(mb_substr((string) $wHeader, 0, 1)) }}</span>
                                            @endif
                                            <span class="ww-preview-online-dot"></span>
                                        </div>
                                        <div style="min-width: 0;">
                                            <div class="font-weight-bold text-truncate" id="wwPrevTitle" style="font-size: 0.92rem; line-height: 1.25;">{{ $wHeader }}</div>
                                            <div class="text-truncate" id="wwPrevSubtext" style="font-size: 0.72rem; opacity: 0.88;">{{ $wSubtext }}</div>
                                        </div>
                                    </div>

                                    <div class="ww-preview-body">
                                        <div class="ww-preview-bubble">
                                            <div id="wwPrevMessage">{!! nl2br(e($wText)) !!}</div>
                                            <div class="ww-preview-time">12:00</div>
                                        </div>
                                    </div>

                                    <div class="ww-preview-footer">
                                        <div id="wwPrevFooterBtn" style="{{ $wType === '2' ? 'display: none;' : '' }}">
                                            <div class="ww-preview-cta" id="wwPrevCta" style="background-color: {{ $wBtnColor }};">
                                                <i class="bi bi-whatsapp"></i>
                                                <span id="wwPrevBtnText">{{ $wBtnText }}</span>
                                            </div>
                                        </div>
                                        <div id="wwPrevFooterInput" style="{{ $wType === '2' ? '' : 'display: none;' }}">
                                            <div class="ww-preview-input-wrap">
                                                <div class="ww-preview-fake-input" id="wwPrevPlaceholder">{{ $wPlaceholder }}</div>
                                                <span class="ww-preview-send-btn" id="wwPrevSendBtn" style="background-color: {{ $wBtnColor }};">
                                                    <i class="bi bi-send-fill" style="font-size: 0.82rem;"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="ww-preview-fab" id="wwPrevFab" style="background-color: {{ $wBtnColor }};" title="Botón flotante">
                                    <i class="bi bi-whatsapp"></i>
                                </div>
                            </div>

                            <div class="ow-section-title">
                                <i class="bi bi-code-slash"></i> Código para tu Sitio Web
                            </div>

                            @if (!empty($wUrl))
                                @php
                                    $embedCode = '<script src="'.$wUrl.'"></script>'."\n".'<div id="embed-whatsapp-chat"></div>';
                                @endphp
                                <p class="small text-muted mb-2">
                                    Copia y pega este fragmento justo antes de la etiqueta <code>&lt;/body&gt;</code> de tu página web:
                                </p>
                                <div class="ww-code-box mb-2" id="wwCodeDisplay">{{ $embedCode }}</div>
                                <textarea id="wwEmbedCodeRaw" class="d-none" readonly>{{ $embedCode }}</textarea>
                                <button type="button" id="wwCopyCodeBtn" class="btn btn-sm btn-primary w-100" style="border-radius: 10px; font-weight: 700; padding: 9px 14px;">
                                    <i class="bi bi-clipboard mr-1"></i> Copiar código HTML
                                </button>
                            @else
                                <div class="alert alert-light border text-muted small mb-0" style="border-radius: 12px;">
                                    <i class="bi bi-info-circle mr-1 text-primary"></i>
                                    Guarda primero la configuración del widget para generar tu código HTML incrustable.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Vista previa de Logo de la Compañía
    var logoInput = document.getElementById('company_logo');
    var previewBox = document.getElementById('ownerLogoPreviewBox');
    if (logoInput && previewBox) {
        logoInput.addEventListener('change', function (e) {
            var file = e.target.files && e.target.files[0];
            if (!file) return;
            var reader = new FileReader();
            reader.onload = function (ev) {
                previewBox.innerHTML = '<img src="' + ev.target.result + '" alt="Vista previa">';
            };
            reader.readAsDataURL(file);
        });
    }

    // 2. Navegación limpia entre pestañas estándar y la pestaña independiente Web Widget
    var mainForm = document.getElementById('restorant-apps-form');
    var widgetSection = document.getElementById('web_widget_section');
    var widgetTabLink = document.getElementById('web_widget_tab');
    var standardTabs = document.querySelectorAll('.js-config-tab');

    if (widgetTabLink && mainForm && widgetSection) {
        widgetTabLink.addEventListener('click', function (e) {
            e.preventDefault();
            standardTabs.forEach(function (t) {
                t.classList.remove('active');
                t.setAttribute('aria-selected', 'false');
            });
            widgetTabLink.classList.add('active');
            widgetTabLink.setAttribute('aria-selected', 'true');
            mainForm.style.display = 'none';
            widgetSection.style.display = '';
        });

        standardTabs.forEach(function (tabLink) {
            tabLink.addEventListener('click', function () {
                widgetTabLink.classList.remove('active');
                widgetTabLink.setAttribute('aria-selected', 'false');
                widgetSection.style.display = 'none';
                mainForm.style.display = '';
            });
        });
    }

    // 3. Guardado AJAX sin recargar ni perder la pestaña activa
    if (mainForm) {
        mainForm.addEventListener('submit', function (e) {
            e.preventDefault();

            var submitBtn = mainForm.querySelector('button[type="submit"]');
            var originalHtml = submitBtn ? submitBtn.innerHTML : '';
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm mr-1" role="status" aria-hidden="true"></span> Guardando...';
            }

            var formData = new FormData(mainForm);

            fetch(mainForm.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            })
            .then(function (response) {
                var contentType = response.headers.get('content-type') || '';
                if (contentType.indexOf('application/json') !== -1) {
                    return response.json().then(function (data) {
                        return { ok: response.ok, status: response.status, data: data };
                    });
                }
                return { ok: response.ok, status: response.status, data: null };
            })
            .then(function (res) {
                if (!res.ok) {
                    var errMsg = 'No se pudieron guardar los cambios.';
                    if (res.data && res.data.errors) {
                        errMsg = Object.values(res.data.errors).flat().join('\n');
                    } else if (res.data && res.data.message) {
                        errMsg = res.data.message;
                    }
                    throw new Error(errMsg);
                }

                // Limpiar input file del logo si se subió uno nuevo (la vista previa se conserva)
                if (logoInput && logoInput.value) {
                    logoInput.value = '';
                }

                var okMsg = (res.data && res.data.message) ? res.data.message : 'Configuración guardada correctamente.';
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: okMsg,
                        showConfirmButton: false,
                        timer: 2500,
                        timerProgressBar: true
                    });
                }
            })
            .catch(function (err) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error al guardar',
                        text: err.message || 'Ocurrió un error al guardar la configuración.',
                        confirmButtonColor: '#00a884'
                    });
                }
            })
            .finally(function () {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalHtml;
                }
            });
        });
    }

    // 4. Vista Previa en Vivo del Widget Web de WhatsApp
    var wwHeaderInput = document.getElementById('ww_header_text');
    var wwSubtextInput = document.getElementById('ww_header_subtext');
    var wwTextInput = document.getElementById('ww_widget_text');
    var wwBtnTextInput = document.getElementById('ww_button_text');
    var wwTypeSelect = document.getElementById('ww_widget_type');
    var wwPlaceholderInput = document.getElementById('ww_placeholder');
    var wwHeaderColor = document.getElementById('ww_header_color');
    var wwBtnColor = document.getElementById('ww_button_color');
    var wwLogoInput = document.getElementById('ww_logo');

    function escapeHtml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function syncWidgetPreview() {
        var titleEl = document.getElementById('wwPrevTitle');
        var subEl = document.getElementById('wwPrevSubtext');
        var msgEl = document.getElementById('wwPrevMessage');
        var btnTextEl = document.getElementById('wwPrevBtnText');
        var phEl = document.getElementById('wwPrevPlaceholder');
        var headerBox = document.getElementById('wwPrevHeader');
        var ctaEl = document.getElementById('wwPrevCta');
        var sendBtn = document.getElementById('wwPrevSendBtn');
        var fabEl = document.getElementById('wwPrevFab');
        var footerBtn = document.getElementById('wwPrevFooterBtn');
        var footerInput = document.getElementById('wwPrevFooterInput');
        var phWrap = document.getElementById('ww_placeholder_wrap');

        if (titleEl && wwHeaderInput) titleEl.textContent = wwHeaderInput.value || 'Tu Empresa';
        if (subEl && wwSubtextInput) subEl.textContent = wwSubtextInput.value || 'En línea';
        if (msgEl && wwTextInput) msgEl.innerHTML = escapeHtml(wwTextInput.value || '').replace(/\n/g, '<br>');
        if (btnTextEl && wwBtnTextInput) btnTextEl.textContent = wwBtnTextInput.value || 'Chatear por WhatsApp';
        if (phEl && wwPlaceholderInput) phEl.textContent = wwPlaceholderInput.value || 'Escribe tu mensaje...';

        if (wwHeaderColor && headerBox) {
            headerBox.style.backgroundColor = wwHeaderColor.value;
            var hHex = document.getElementById('ww_header_color_hex');
            if (hHex) hHex.textContent = wwHeaderColor.value;
        }
        if (wwBtnColor) {
            if (ctaEl) ctaEl.style.backgroundColor = wwBtnColor.value;
            if (sendBtn) sendBtn.style.backgroundColor = wwBtnColor.value;
            if (fabEl) fabEl.style.backgroundColor = wwBtnColor.value;
            var bHex = document.getElementById('ww_button_color_hex');
            if (bHex) bHex.textContent = wwBtnColor.value;
        }
        if (wwTypeSelect) {
            var isInputMode = wwTypeSelect.value === '2';
            if (footerBtn) footerBtn.style.display = isInputMode ? 'none' : '';
            if (footerInput) footerInput.style.display = isInputMode ? '' : 'none';
            if (phWrap) phWrap.style.opacity = isInputMode ? '1' : '0.6';
        }
    }

    [wwHeaderInput, wwSubtextInput, wwTextInput, wwBtnTextInput, wwPlaceholderInput, wwHeaderColor, wwBtnColor].forEach(function (el) {
        if (el) el.addEventListener('input', syncWidgetPreview);
    });
    if (wwTypeSelect) {
        wwTypeSelect.addEventListener('change', syncWidgetPreview);
    }
    syncWidgetPreview();

    if (wwLogoInput) {
        wwLogoInput.addEventListener('change', function (e) {
            var file = e.target.files && e.target.files[0];
            if (!file) return;
            var reader = new FileReader();
            reader.onload = function (ev) {
                var avatar = document.getElementById('wwPrevAvatar');
                if (avatar) {
                    avatar.innerHTML = '<img src="' + ev.target.result + '" alt="Avatar"><span class="ww-preview-online-dot"></span>';
                }
            };
            reader.readAsDataURL(file);
        });
    }

    // 5. Copiar código HTML al portapapeles
    var copyBtn = document.getElementById('wwCopyCodeBtn');
    var rawCode = document.getElementById('wwEmbedCodeRaw');
    if (copyBtn && rawCode) {
        copyBtn.addEventListener('click', function () {
            var text = rawCode.value;
            var onCopied = function () {
                var original = copyBtn.innerHTML;
                copyBtn.classList.remove('btn-primary');
                copyBtn.classList.add('btn-success');
                copyBtn.innerHTML = '<i class="bi bi-check-lg mr-1"></i> ¡Código copiado!';
                setTimeout(function () {
                    copyBtn.classList.remove('btn-success');
                    copyBtn.classList.add('btn-primary');
                    copyBtn.innerHTML = original;
                }, 1800);
            };

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(onCopied);
            } else {
                var tmp = document.createElement('textarea');
                tmp.value = text;
                document.body.appendChild(tmp);
                tmp.select();
                document.execCommand('copy');
                document.body.removeChild(tmp);
                onCopied();
            }
        });
    }
});
</script>
@endsection