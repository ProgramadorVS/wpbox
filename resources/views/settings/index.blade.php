@extends('layouts.app', ['title' => 'Configuración del Sistema'])

@section('admin_title')
    Configuración del Sistema
@endsection

@section('head')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    .st-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
        overflow: hidden;
    }

    .st-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        background: #f1f5f9;
        padding: 5px;
        border-radius: 12px;
        margin-bottom: 20px;
    }

    .st-tabs .nav-link {
        border-radius: 9px !important;
        font-size: 0.84rem;
        font-weight: 700;
        color: #475569;
        padding: 9px 16px;
        border: none;
        transition: all 0.15s ease;
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .st-tabs .nav-link.active {
        background: #ffffff !important;
        color: #00a884 !important;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
    }

    .st-section-title {
        font-size: 0.78rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #00a884;
        margin: 8px 0 16px 0;
        padding-bottom: 6px;
        border-bottom: 1px solid #f1f5f9;
    }

    .st-label {
        font-size: 0.76rem;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 6px;
        display: block;
    }

    .st-input,
    .st-select {
        height: 42px;
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        font-size: 0.88rem !important;
        font-weight: 600 !important;
        color: #0f172a !important;
        padding: 8px 12px !important;
        background-color: #ffffff !important;
    }

    .st-input:focus,
    .st-select:focus {
        border-color: #00a884 !important;
        box-shadow: 0 0 0 3px rgba(0, 168, 132, 0.15) !important;
    }

    .st-switch-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .st-cron-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 14px;
        margin-top: 10px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .st-cron-item {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        padding: 8px 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .st-cron-meta {
        font-size: 0.72rem;
        font-weight: 800;
        color: #334155;
        margin-bottom: 3px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .st-cron-sched {
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
        border-radius: 5px;
        padding: 1px 6px;
        font-family: monospace;
        font-size: 0.72rem;
    }

    .st-cron-code {
        display: block;
        font-size: 0.78rem;
        color: #be123c;
        background: transparent;
        padding: 0;
        word-break: break-all;
    }

    .st-cron-copy {
        flex-shrink: 0;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        color: #334155;
        border-radius: 7px;
        padding: 4px 9px;
        font-size: 0.74rem;
        font-weight: 700;
        cursor: pointer;
    }

    .st-cron-copy:hover {
        background: #ecfdf5;
        border-color: #00a884;
        color: #047857;
    }

    .st-img-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
        height: 100%;
    }

    .st-img-preview {
        width: 100%;
        height: 140px;
        border: 1px dashed #cbd5e1;
        border-radius: 12px;
        background: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        padding: 10px;
        margin-bottom: 12px;
    }

    .st-img-preview img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }
</style>
@endsection

@section('content')
<div class="header pb-7 pt-5 pt-md-7">
    <div class="container-fluid">
        <div class="d-flex align-items-center justify-content-between flex-wrap" style="gap: 10px;">
            <div>
                <h1 class="mb-0" style="font-size: 1.45rem; font-weight: 800; color: #0f172a;">
                    <i class="bi bi-sliders mr-2" style="color: #00a884;"></i>Configuración de Página
                </h1>
                <small class="text-muted">Parámetros generales del sistema, notificaciones, correo e identidad del administrador.</small>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid mt--6 pb-5">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-11">
            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 12px; font-weight: 600;">
                    <i class="bi bi-check-circle-fill mr-1"></i> {{ session('status') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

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

            <div class="st-card">
                <div class="p-3 p-md-4">
                    <form id="settings" method="post" action="{{ route('admin.settings.update', 1) }}" autocomplete="off" enctype="multipart/form-data">
                        @csrf
                        @method('put')
                        <input type="hidden" name="active_tab" id="activeTabInput" value="{{ $activeTab }}">

                        <!-- Pestañas -->
                        <ul class="nav nav-pills st-tabs" id="settingsTabs" role="tablist">
                            @foreach ($envConfigs as $groupConfig)
                                <li class="nav-item">
                                    <a class="nav-link {{ $activeTab === $groupConfig['slug'] ? 'active' : '' }}"
                                       id="tab-{{ $groupConfig['slug'] }}"
                                       data-toggle="tab"
                                       data-tab-slug="{{ $groupConfig['slug'] }}"
                                       href="#pane-{{ $groupConfig['slug'] }}"
                                       role="tab"
                                       aria-selected="{{ $activeTab === $groupConfig['slug'] ? 'true' : 'false' }}">
                                        <i class="{{ $groupConfig['icon'] }}"></i>
                                        <span>{{ $groupConfig['name'] }}</span>
                                    </a>
                                </li>
                            @endforeach

                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab === 'images' ? 'active' : '' }}"
                                   id="tab-images"
                                   data-toggle="tab"
                                   data-tab-slug="images"
                                   href="#pane-images"
                                   role="tab"
                                   aria-selected="{{ $activeTab === 'images' ? 'true' : 'false' }}">
                                    <i class="bi bi-image"></i>
                                    <span>Imágenes</span>
                                </a>
                            </li>
                        </ul>

                        <!-- Contenido de Pestañas -->
                        <div class="tab-content" id="settingsTabContent">
                            @foreach ($envConfigs as $groupConfig)
                                <div class="tab-pane fade {{ $activeTab === $groupConfig['slug'] ? 'show active' : '' }}"
                                     id="pane-{{ $groupConfig['slug'] }}"
                                     role="tabpanel"
                                     aria-labelledby="tab-{{ $groupConfig['slug'] }}">

                                    <div class="row">
                                        @foreach ($groupConfig['fields'] as $field)
                                            @if (!empty($field['separator']))
                                                <div class="col-12">
                                                    <div class="st-section-title">{{ $field['separator'] }}</div>
                                                </div>
                                            @endif

                                            @if ($field['ftype'] === 'bool')
                                                @php
                                                    $isChecked = in_array(strtolower((string) $field['value']), ['true', '1', 'on', 'yes'], true);
                                                @endphp
                                                <div class="col-12 col-md-6 mb-3">
                                                    <div class="st-switch-box">
                                                        <div>
                                                            <strong style="font-size: 0.86rem; color: #0f172a;">{{ $field['name'] }}</strong>
                                                            @if (!empty($field['additionalInfo']))
                                                                <div class="small text-muted">{{ $field['additionalInfo'] }}</div>
                                                            @endif
                                                        </div>
                                                        <label class="custom-toggle mb-0">
                                                            <input type="hidden" name="{{ $field['id'] }}" value="false">
                                                            <input type="checkbox" name="{{ $field['id'] }}" value="true" {{ $isChecked ? 'checked' : '' }}>
                                                            <span class="custom-toggle-slider rounded-circle"></span>
                                                        </label>
                                                    </div>
                                                </div>
                                            @elseif ($field['ftype'] === 'select')
                                                @php
                                                    $isCampaignCronField = in_array(strtolower((string) ($field['key'] ?? '')), ['campaign_send_mode', 'env_campaign_send_mode'], true)
                                                        || str_contains((string) ($field['additionalInfo'] ?? ''), 'ejecutar-cola');
                                                @endphp
                                                <div class="col-12 {{ $isCampaignCronField ? '' : 'col-md-6' }} mb-3">
                                                    <label class="st-label" for="field_{{ $field['key'] }}">{{ $field['name'] }}</label>
                                                    <select name="{{ $field['id'] }}" id="field_{{ $field['key'] }}" class="form-control st-select">
                                                        @foreach ($field['data'] as $optVal => $optLabel)
                                                            <option value="{{ $optVal }}" {{ (string) $field['value'] === (string) $optVal ? 'selected' : '' }}>
                                                                {{ $optLabel }}
                                                            </option>
                                                        @endforeach
                                                    </select>

                                                    @if ($isCampaignCronField)
                                                        <div class="st-cron-box">
                                                            <div class="st-cron-item">
                                                                <div style="min-width: 0;">
                                                                    <div class="st-cron-meta">
                                                                        <span class="st-cron-sched">*/5 * * * *</span>
                                                                        <span>Cron HTTP (Encolar campañas y mensajes)</span>
                                                                    </div>
                                                                    <code class="st-cron-code">curl -s https://movil.alever.mx/ejecutar-cola</code>
                                                                </div>
                                                                <button type="button" class="st-cron-copy js-copy-cron" data-cmd="curl -s https://movil.alever.mx/ejecutar-cola" title="Copiar comando">
                                                                    <i class="bi bi-clipboard"></i>
                                                                </button>
                                                            </div>

                                                            <div class="st-cron-item">
                                                                <div style="min-width: 0;">
                                                                    <div class="st-cron-meta">
                                                                        <span class="st-cron-sched">*/5 * * * *</span>
                                                                        <span>Cron CLI (Procesar cola de WhatsApp)</span>
                                                                    </div>
                                                                    <code class="st-cron-code">/usr/local/bin/php /home/alevermx/public_html/wp/wp/artisan wpbox:process-queue --max-jobs=40 --max-time=50 &gt;/dev/null 2&gt;&amp;1</code>
                                                                </div>
                                                                <button type="button" class="st-cron-copy js-copy-cron" data-cmd="/usr/local/bin/php /home/alevermx/public_html/wp/wp/artisan wpbox:process-queue --max-jobs=40 --max-time=50 >/dev/null 2>&1" title="Copiar comando">
                                                                    <i class="bi bi-clipboard"></i>
                                                                </button>
                                                            </div>

                                                            <div class="st-cron-item">
                                                                <div style="min-width: 0;">
                                                                    <div class="st-cron-meta">
                                                                        <span class="st-cron-sched">0 * * * *</span>
                                                                        <span>Cron Recordatorios de Citas</span>
                                                                    </div>
                                                                    <code class="st-cron-code">curl -s "https://movil.alever.mx/webhook/wpbox/sendschuduledmessagesconfirm" &gt; /dev/null 2&gt;&amp;1</code>
                                                                </div>
                                                                <button type="button" class="st-cron-copy js-copy-cron" data-cmd='curl -s "https://movil.alever.mx/webhook/wpbox/sendschuduledmessagesconfirm" > /dev/null 2>&1' title="Copiar comando">
                                                                    <i class="bi bi-clipboard"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    @elseif (!empty($field['additionalInfo']))
                                                        <small class="text-muted">{{ $field['additionalInfo'] }}</small>
                                                    @endif
                                                </div>
                                            @else
                                                <div class="col-12 col-md-6 mb-3">
                                                    <label class="st-label" for="field_{{ $field['key'] }}">{{ $field['name'] }}</label>
                                                    <input type="{{ $field['type'] }}"
                                                           name="{{ $field['id'] }}"
                                                           id="field_{{ $field['key'] }}"
                                                           class="form-control st-input"
                                                           value="{{ $field['value'] }}"
                                                           placeholder="{{ $field['placeholder'] }}">
                                                    @if (!empty($field['additionalInfo']))
                                                        <small class="text-muted">{{ $field['additionalInfo'] }}</small>
                                                    @endif
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach

                            <!-- Pestaña Imágenes -->
                            <div class="tab-pane fade {{ $activeTab === 'images' ? 'show active' : '' }}"
                                 id="pane-images"
                                 role="tabpanel"
                                 aria-labelledby="tab-images">

                                <div class="st-section-title">Identidad del Sistema / Administrador</div>
                                <p class="text-muted small mb-4">
                                    Estas imágenes se usan en el panel del Administrador y en el Login cuando se accede sin subdominio de empresa. El logo de cada empresa se administra en <strong>Compañías</strong>.
                                </p>

                                <div class="row">
                                    <div class="col-12 col-md-6 mb-3">
                                        <div class="st-img-card">
                                            <label class="st-label" for="site_logo">Logo Principal del Sistema</label>
                                            <div class="st-img-preview" id="siteLogoPreview">
                                                @if (!empty($siteLogoUrl))
                                                    <img src="{{ $siteLogoUrl }}" alt="Logo del sistema">
                                                @else
                                                    <span class="text-muted small">Sin imagen cargada</span>
                                                @endif
                                            </div>
                                            <input type="file" name="site_logo" id="site_logo" class="form-control st-input" accept="image/*" style="padding-top: 6px !important;">
                                            <small class="text-muted d-block mt-2">Formato PNG o JPG recomendado. Se actualiza al instante al guardar.</small>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6 mb-3">
                                        <div class="st-img-card">
                                            <label class="st-label" for="favicons">Favicon (Ícono de Pestaña)</label>
                                            <div class="st-img-preview" id="faviconPreview">
                                                @if (!empty($faviconUrl))
                                                    <img src="{{ $faviconUrl }}" alt="Favicon" style="max-width: 96px; max-height: 96px;">
                                                @else
                                                    <span class="text-muted small">Sin favicon</span>
                                                @endif
                                            </div>
                                            <input type="file" name="favicons" id="favicons" class="form-control st-input" accept="image/*" style="padding-top: 6px !important;">
                                            <small class="text-muted d-block mt-2">Imagen cuadrada recomendada (256 × 256 px o 512 × 512 px).</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-success" style="background-color: #00a884; border-color: #00a884; border-radius: 10px; font-weight: 700; padding: 10px 26px;">
                                <i class="bi bi-check-lg mr-1"></i> Guardar Configuración
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Recordar la pestaña activa al guardar
    var activeTabInput = document.getElementById('activeTabInput');
    document.querySelectorAll('#settingsTabs a[data-tab-slug]').forEach(function (tabEl) {
        tabEl.addEventListener('click', function () {
            if (activeTabInput) {
                activeTabInput.value = this.getAttribute('data-tab-slug');
            }
        });
    });

    // Vista previa instantánea al seleccionar imagen
    function bindPreview(inputId, previewId) {
        var input = document.getElementById(inputId);
        var box = document.getElementById(previewId);
        if (!input || !box) return;
        input.addEventListener('change', function (e) {
            var file = e.target.files && e.target.files[0];
            if (!file) return;
            var reader = new FileReader();
            reader.onload = function (ev) {
                box.innerHTML = '<img src="' + ev.target.result + '" alt="Vista previa">';
            };
            reader.readAsDataURL(file);
        });
    }

    bindPreview('site_logo', 'siteLogoPreview');
    bindPreview('favicons', 'faviconPreview');

    // Copiar comando cron al portapapeles
    document.querySelectorAll('.js-copy-cron').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var cmd = this.getAttribute('data-cmd') || '';
            if (!cmd) return;
            var self = this;
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(cmd).then(function () {
                    self.innerHTML = '<i class="bi bi-check-lg text-success"></i>';
                    setTimeout(function () {
                        self.innerHTML = '<i class="bi bi-clipboard"></i>';
                    }, 1500);
                });
            }
        });
    });
});
</script>
@endsection