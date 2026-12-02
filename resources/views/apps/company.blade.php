@extends('layouts.app', ['title' => __('Apps')])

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
</style>
@endsection

@section('content')
@php
    $giro = $company->getGiroInfo();
    $currentLogo = !empty($company->logo)
        ? $company->logom
        : env('LOGO_URL' . $company->id, config('settings.logo'));
@endphp

<div class="header pb-6 pt-5 pt-md-7">
    <div class="container-fluid">
        <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap: 10px;">
            <div>
                <h1 class="mb-0" style="font-size: 1.45rem; font-weight: 800; color: #0f172a;">
                    <i class="bi bi-sliders mr-2" style="color: #00a884;"></i>Configuración
                </h1>
                <small class="text-muted">Datos de la empresa y parámetros del sistema</small>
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
                        <a class="nav-link active" id="company_info_tab" data-toggle="tab" href="#company_info" role="tab" aria-controls="company_info" aria-selected="true">
                            <span>🏢</span> Datos de la Empresa
                        </a>
                    </li>
                    @foreach ($separators as $separator)
                        <li class="nav-item pb-2">
                            <a class="nav-link" id="{{ $separator['snake'].'_tab' }}" data-toggle="tab" href="#{{ $separator['snake'] }}" role="tab" aria-controls="{{ $separator['snake'] }}" aria-selected="false">
                                <span>{{ $separator['icon'] }}</span> {{ $separator['name'] }}
                            </a>
                        </li>
                    @endforeach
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

            <form id="restorant-apps-form" method="post" autocomplete="off" enctype="multipart/form-data" action="{{ route('admin.owner.updateApps', $company) }}">
                @csrf
                @method('put')

                <div class="ow-apps-panel">
                    <div class="tab-content" id="myTabContent">
                        <!-- Pestaña 1: Datos de la Empresa -->
                        <div class="tab-pane fade show active" id="company_info" role="tabpanel" aria-labelledby="company_info_tab">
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
                            <i class="bi bi-check-lg mr-1"></i> {{ __('Save') }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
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
});
</script>
@endsection