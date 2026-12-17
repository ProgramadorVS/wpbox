@extends('layouts.app', ['title' => 'Editar Compañía'])

@section('admin_title')
    {{ $company->name }}
@endsection

@section('head')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    .co-edit-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
        overflow: hidden;
    }

    .co-tabs {
        display: inline-flex;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 12px;
        gap: 4px;
        margin-bottom: 18px;
    }

    .co-tabs .nav-link {
        border-radius: 9px !important;
        font-size: 0.84rem;
        font-weight: 700;
        color: #475569;
        padding: 8px 16px;
        border: none;
        transition: all 0.15s ease;
    }

    .co-tabs .nav-link.active {
        background: #ffffff !important;
        color: #00a884 !important;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
    }

    .co-section-title {
        font-size: 0.78rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #00a884;
        margin-bottom: 14px;
        padding-bottom: 6px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .co-label {
        font-size: 0.75rem;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 5px;
        display: block;
    }

    .co-input {
        height: 42px;
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        font-size: 0.88rem !important;
        font-weight: 600 !important;
        color: #0f172a !important;
        padding: 8px 12px !important;
        background-color: #ffffff !important;
    }

    .co-input:focus {
        border-color: #00a884 !important;
        box-shadow: 0 0 0 3px rgba(0, 168, 132, 0.15) !important;
    }

    .co-logo-box {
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

    .co-logo-box img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }

    /* Estilos modernos para pestaña Configuración / Apps */
    .co-apps-sidebar {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
        padding: 16px;
    }

    .co-apps-group-label {
        font-size: 0.7rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #64748b;
        padding: 4px 10px;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .co-apps-nav .nav-link {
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

    .co-apps-nav .nav-link:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
        color: #0f172a;
        transform: translateY(-1px);
    }

    .co-apps-nav .nav-link.active {
        background: linear-gradient(135deg, #5e72e4, #4f46e5) !important;
        border-color: transparent !important;
        color: #ffffff !important;
        box-shadow: 0 6px 14px rgba(79, 70, 229, 0.25);
    }

    .co-apps-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
        padding: 26px 28px;
    }

    .co-apps-panel h4.display-4 {
        font-size: 1.35rem !important;
        font-weight: 800 !important;
        color: #1e293b !important;
        letter-spacing: -0.01em;
        margin-top: 0 !important;
        margin-bottom: 12px !important;
    }

    .co-apps-panel hr {
        margin-top: 12px;
        margin-bottom: 20px;
        border-top: 1px solid #e2e8f0;
    }

    .co-apps-panel .form-control-label {
        font-size: 0.82rem;
        font-weight: 700;
        color: #334155;
        margin-bottom: 6px;
    }

    .co-apps-panel input.form-control,
    .co-apps-panel select.form-control,
    .co-apps-panel textarea.form-control {
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        font-size: 0.88rem !important;
        color: #0f172a !important;
        background-color: #ffffff !important;
        box-shadow: none !important;
    }

    .co-apps-panel input.form-control:focus,
    .co-apps-panel select.form-control:focus,
    .co-apps-panel textarea.form-control:focus {
        border-color: #5e72e4 !important;
        box-shadow: 0 0 0 3px rgba(94, 114, 228, 0.15) !important;
    }

    .co-owner-notice {
        background: #f0f9ff;
        border: 1px solid #bae6fd;
        color: #0369a1;
        border-radius: 11px;
        padding: 10px 14px;
        font-size: 0.8rem;
        font-weight: 600;
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .co-ajax-toast {
        position: fixed;
        top: 20px;
        right: 22px;
        z-index: 10800;
        min-width: 280px;
        max-width: 420px;
        padding: 12px 16px;
        border-radius: 12px;
        font-size: 0.86rem;
        font-weight: 700;
        color: #ffffff;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.22);
        display: none;
        align-items: center;
        gap: 10px;
    }

    .co-ajax-toast.is-success {
        background: linear-gradient(135deg, #00a884, #059669);
    }

    .co-ajax-toast.is-error {
        background: linear-gradient(135deg, #ef4444, #dc2626);
    }
</style>
@endsection

@section('content')
<div class="header pb-7 pt-5 pt-md-7">
    <div class="container-fluid">
        <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap: 10px;">
            <div>
                <h1 class="mb-0" style="font-size: 1.45rem; font-weight: 800; color: #0f172a;">
                    <i class="bi bi-building-gear mr-2" style="color: #00a884;"></i>{{ $company->name }}
                </h1>
                <small class="text-muted">Administración y configuración de la compañía</small>
            </div>
            <div class="d-flex flex-wrap" style="gap: 8px;">
                @if(auth()->user()->hasRole('admin'))
                    <a href="{{ route('admin.companies.index') }}" class="btn btn-sm btn-outline-secondary" style="border-radius: 10px; font-weight: 700;">
                        <i class="bi bi-arrow-left mr-1"></i> Volver al listado
                    </a>
                @endif
                @if($company->user)
                    <a href="{{ route('admin.companies.loginas', $company) }}" class="btn btn-sm btn-primary text-white" style="border-radius: 10px; font-weight: 700;">
                        <i class="bi bi-box-arrow-in-right mr-1"></i> Entrar como esta empresa
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="container-fluid mt--6 pb-5">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-11">
            @include('partials.flash')

            @if ($errors->any())
                <div class="alert alert-danger" style="border-radius: 12px;">
                    <strong>Revisa los siguientes campos:</strong>
                    <ul class="mb-0 mt-1 pl-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Pestañas limpias (sin Planes) -->
            <ul class="nav nav-pills co-tabs" id="res_menagment" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="tabs-menagment-main" data-toggle="tab" href="#menagment" role="tab" aria-controls="menagment" aria-selected="true">
                        <i class="bi bi-building mr-1"></i> Datos de la Compañía
                    </a>
                </li>
                @if(count($appFields) > 0)
                    <li class="nav-item">
                        <a class="nav-link" id="tabs-menagment-apps" data-toggle="tab" href="#apps" role="tab" aria-controls="apps" aria-selected="false">
                            <i class="bi bi-sliders mr-1"></i> Configuración / Apps
                        </a>
                    </li>
                @endif
            </ul>

            <div class="tab-content" id="tabs">
                <!-- Pestaña 1: Datos de la Compañía -->
                <div class="tab-pane fade show active" id="menagment" role="tabpanel" aria-labelledby="tabs-menagment-main">
                    <div class="co-edit-card">
                        <div class="p-4">
                            @include('companies.partials.info')
                            <hr class="my-4">
                            @include('companies.partials.owner')
                        </div>
                    </div>
                </div>

                <!-- Pestaña 2: Configuración / Apps -->
                @if(count($appFields) > 0)
                    <div class="tab-pane fade" id="apps" role="tabpanel" aria-labelledby="tabs-menagment-apps">
                        @include('companies.partials.apps')
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div id="coAjaxToast" class="co-ajax-toast" role="status" aria-live="polite">
    <i class="bi bi-check-circle-fill" id="coAjaxToastIcon"></i>
    <span id="coAjaxToastMsg"></span>
</div>
@endsection

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var defaultBasePrompt = @json((string) config('ai_receptionist.base_prompt', ''));

    var subInput = document.getElementById('subdomain');
    if (subInput) {
        subInput.addEventListener('input', function () {
            this.value = this.value.toLowerCase().replace(/[^a-z0-9\-]/g, '');
        });
    }

    var logoInput = document.getElementById('company_logo');
    var previewBox = document.getElementById('editLogoPreviewBox');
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

    // 1. Mejorar editor de Prompt Base (altura cómoda + botón de restaurar predeterminado)
    var basePromptTextarea = document.querySelector('#apps textarea[name="custom[gemini_base_prompt]"]');
    if (basePromptTextarea) {
        basePromptTextarea.rows = 16;
        basePromptTextarea.style.fontFamily = 'ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace';
        basePromptTextarea.style.fontSize = '0.8rem';
        basePromptTextarea.style.lineHeight = '1.45';

        var actionsRow = document.createElement('div');
        actionsRow.className = 'd-flex justify-content-end mt-2';

        var restoreBtn = document.createElement('button');
        restoreBtn.type = 'button';
        restoreBtn.className = 'btn btn-sm btn-outline-secondary';
        restoreBtn.style.borderRadius = '8px';
        restoreBtn.style.fontWeight = '700';
        restoreBtn.innerHTML = '<i class="bi bi-arrow-counterclockwise mr-1"></i> Restaurar prompt base predeterminado';
        restoreBtn.addEventListener('click', function () {
            basePromptTextarea.value = defaultBasePrompt;
            showAjaxToast('Prompt base restaurado. Haz clic en Guardar Configuración para aplicar.', true);
        });

        actionsRow.appendChild(restoreBtn);
        basePromptTextarea.parentNode.appendChild(actionsRow);
    }

    var toastTimer = null;
    function showAjaxToast(message, isSuccess) {
        var toast = document.getElementById('coAjaxToast');
        var msgEl = document.getElementById('coAjaxToastMsg');
        var iconEl = document.getElementById('coAjaxToastIcon');
        if (!toast || !msgEl) return;

        toast.classList.remove('is-success', 'is-error');
        toast.classList.add(isSuccess ? 'is-success' : 'is-error');
        if (iconEl) {
            iconEl.className = isSuccess ? 'bi bi-check-circle-fill' : 'bi bi-exclamation-triangle-fill';
        }
        msgEl.textContent = message;
        toast.style.display = 'flex';

        if (toastTimer) clearTimeout(toastTimer);
        toastTimer = setTimeout(function () {
            toast.style.display = 'none';
        }, 3800);
    }

    // 2. Guardado AJAX sin postback en Configuración / Apps (permanece en la misma pestaña y sección)
    var appsForms = document.querySelectorAll('#apps form');
    appsForms.forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            var submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
            var originalHtml = submitBtn ? submitBtn.innerHTML : '';

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm mr-1" role="status" aria-hidden="true"></span> Guardando...';
            }

            var formData = new FormData(form);

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(function (resp) {
                return resp.json().then(function (data) {
                    return { ok: resp.ok, status: resp.status, data: data };
                });
            })
            .then(function (res) {
                if (res.ok && res.data && res.data.status) {
                    var apiKeyInput = form.querySelector('input[name="custom[gemini_api_key]"]');
                    if (apiKeyInput && res.data.has_gemini_key) {
                        apiKeyInput.value = '';
                        apiKeyInput.placeholder = '•••••••••••••••• (Clave configurada — dejar vacío para conservar)';
                    }

                    showAjaxToast(res.data.message || 'Configuración guardada correctamente.', true);
                } else {
                    var errMsg = (res.data && (res.data.message || res.data.error)) || 'No se pudo guardar la configuración.';
                    showAjaxToast(errMsg, false);
                }
            })
            .catch(function (err) {
                console.error('Error guardando configuración:', err);
                showAjaxToast('Error de red al guardar la configuración.', false);
            })
            .finally(function () {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalHtml;
                }
            });
        });
    });
});
</script>
@endsection