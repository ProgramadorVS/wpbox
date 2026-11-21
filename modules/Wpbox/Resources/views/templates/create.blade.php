@extends('layouts.app', ['title' => __('Crear nueva plantilla')])
@section('head')
<style>
    [v-cloak] { display: none !important; }

    .tpl-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 6px 24px rgba(15, 23, 42, 0.05);
        overflow: hidden;
    }
    .tpl-card-header {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 14px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .tpl-step-badge {
        width: 26px;
        height: 26px;
        border-radius: 8px;
        background: #00a884;
        color: #ffffff;
        font-weight: 800;
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 10px;
    }
    .tpl-input {
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        padding: 9px 13px !important;
        font-size: 0.88rem !important;
        color: #0f172a !important;
        background-color: #f8fafc !important;
        transition: all 0.2s ease;
    }
    .tpl-input:focus {
        background-color: #ffffff !important;
        border-color: #00a884 !important;
        box-shadow: 0 0 0 3px rgba(0, 168, 132, 0.15) !important;
    }
    .tpl-subbox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
    }
    .tpl-tip-box {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-left: 4px solid #2563eb;
        border-radius: 10px;
        padding: 11px 14px;
        font-size: 0.78rem;
        color: #1e3a8a;
        line-height: 1.45;
    }

    /* Simulador de Smartphone WhatsApp */
    .wa-phone-mockup {
        background: #efeae2;
        background-image: radial-gradient(#cbd5e1 0.75px, transparent 0.75px);
        background-size: 16px 16px;
        border-radius: 20px;
        border: 6px solid #1e293b;
        overflow: hidden;
        box-shadow: 0 14px 34px rgba(15, 23, 42, 0.14);
    }
    .wa-phone-header {
        background: #075e54;
        color: #ffffff;
        padding: 10px 14px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .wa-phone-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #00a884;
        color: #ffffff;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
    }
    .wa-phone-screen {
        padding: 18px 14px;
        min-height: 280px;
    }
    .wa-preview-bubble {
        background: #ffffff;
        border-radius: 10px;
        border-top-left-radius: 0;
        padding: 10px 12px 8px 12px;
        box-shadow: 0 1px 2px rgba(11, 20, 26, 0.16);
        position: relative;
        color: #111b21;
        font-size: 0.88rem;
        line-height: 1.42;
        word-break: break-word;
    }
    .wa-preview-btn {
        background: #ffffff;
        border-radius: 8px;
        padding: 8px 10px;
        margin-top: 5px;
        text-align: center;
        color: #00a5f4;
        font-weight: 700;
        font-size: 0.82rem;
        box-shadow: 0 1px 2px rgba(11, 20, 26, 0.12);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }
</style>
@endsection

@section('content')
<div class="header pb-6 pt-4 pt-md-6" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border-bottom: 3px solid #00a884;">
    <div class="container-fluid">
        <div class="header-body">
            <div class="d-flex align-items-center justify-content-between flex-wrap">
                <div>
                    <h1 class="text-white mb-1" style="font-weight: 800; font-size: 1.5rem;">✨ {{ __('Crear Nueva Plantilla de WhatsApp') }}</h1>
                    <p class="text-white-50 text-sm mb-0">Configura y envía tu plantilla directamente a Meta WhatsApp Cloud API.</p>
                </div>
                <a href="{{ route('templates.index') }}" class="btn btn-sm btn-light font-weight-bold mt-2 mt-md-0" style="border-radius: 9px;">
                    ← {{ __('Volver a Plantillas') }}
                </a>
            </div>
        </div>
    </div>
</div>

<form method="POST" action="{{ route('campaigns.store') }}" id="template_creator" enctype="multipart/form-data" v-cloak>
    @csrf
    <div class="container-fluid mt--5 pb-5" id="tempplate_managment">
        <!-- Alerta de error de Meta en vivo -->
        <div v-if="metaError" class="alert alert-danger shadow-sm mb-3" style="border-radius: 12px; border-left: 5px solid #dc2626;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <strong>⚠️ Meta API rechazó la solicitud:</strong>
                    <div class="text-sm mt-1">@{{ metaError }}</div>
                </div>
                <button type="button" class="close" @click="metaError = ''">&times;</button>
            </div>
        </div>

        <div class="row">
            @include('wpbox::templates.partials.basic')
            @include('wpbox::templates.partials.form')
            @include('wpbox::templates.partials.preview')
        </div>
    </div>
</form>
@include('wpbox::templates.scripts')
@endsection