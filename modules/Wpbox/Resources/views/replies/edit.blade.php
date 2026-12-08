@extends('general.index', $setup)

@section('head')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    :root {
        --rp-primary: #00a884;
        --rp-primary-dark: #008f6f;
        --rp-border: #e2e8f0;
    }

    .rp-section-card {
        background: #ffffff;
        border: 1px solid var(--rp-border);
        border-radius: 14px;
        padding: 18px;
        margin-bottom: 16px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    }

    .rp-section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 14px;
        padding-bottom: 10px;
        border-bottom: 1px solid #f1f5f9;
    }

    .rp-section-title {
        font-size: 0.9rem;
        font-weight: 800;
        color: #0f172a;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin: 0;
    }

    .rp-label {
        font-size: 0.74rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #475569;
        margin-bottom: 6px;
        display: block;
    }

    .rp-input,
    .rp-select,
    .rp-textarea {
        border-radius: 10px !important;
        border: 1px solid #cbd5e1 !important;
        background: #ffffff !important;
        color: #0f172a !important;
        font-size: 0.88rem !important;
        font-weight: 500 !important;
        padding: 9px 12px !important;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .rp-input,
    .rp-select {
        height: 42px !important;
    }

    .rp-input:focus,
    .rp-select:focus,
    .rp-textarea:focus {
        border-color: var(--rp-primary) !important;
        box-shadow: 0 0 0 3px rgba(0, 168, 132, 0.15) !important;
        outline: none;
    }

    .rp-status-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 14px;
        margin-bottom: 14px;
    }

    .rp-var-chip {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .rp-var-chip:hover {
        background: var(--rp-primary);
        border-color: var(--rp-primary);
        color: #ffffff;
    }

    .rp-help-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-left: 3px solid var(--rp-primary);
        border-radius: 10px;
        padding: 9px 12px;
        font-size: 0.78rem;
        color: #334155;
        margin-top: 8px;
    }

    .rp-help-box.is-save {
        background: #faf5ff;
        border-color: #e9d5ff;
        border-left-color: #7c3aed;
        color: #4c1d95;
    }

    .rp-collapse-toggle {
        width: 100%;
        background: transparent;
        border: none;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        cursor: pointer;
        text-align: left;
    }

    /* Vista previa WhatsApp */
    .rp-preview-sticky {
        position: sticky;
        top: 18px;
    }

    .rp-wa-phone {
        background: #efeae2;
        border: 1px solid #cbd5e1;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.08);
    }

    .rp-wa-header {
        background: #075e54;
        color: #ffffff;
        padding: 12px 16px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .rp-wa-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }

    .rp-wa-canvas {
        padding: 16px;
        min-height: 220px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .rp-wa-in {
        align-self: flex-start;
        background: #ffffff;
        color: #0f172a;
        padding: 8px 12px;
        border-radius: 0 12px 12px 12px;
        font-size: 0.82rem;
        max-width: 85%;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.08);
    }

    .rp-wa-out {
        align-self: flex-end;
        background: #d9fdd3;
        color: #0f172a;
        padding: 10px 12px;
        border-radius: 12px 0 12px 12px;
        font-size: 0.84rem;
        max-width: 90%;
        min-width: 180px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        word-break: break-word;
    }

    .rp-wa-bubble-header {
        font-weight: 800;
        font-size: 0.85rem;
        margin-bottom: 4px;
        color: #0f172a;
    }

    .rp-wa-bubble-text {
        white-space: pre-line;
        line-height: 1.4;
    }

    .rp-wa-bubble-footer {
        font-size: 0.72rem;
        color: #475569;
        margin-top: 6px;
    }

    .rp-wa-buttons {
        display: flex;
        flex-direction: column;
        gap: 5px;
        margin-top: 8px;
        padding-top: 8px;
        border-top: 1px solid rgba(15, 23, 42, 0.1);
    }

    .rp-wa-btn-item {
        background: rgba(255, 255, 255, 0.78);
        color: #0284c7;
        font-weight: 700;
        font-size: 0.78rem;
        text-align: center;
        padding: 6px 10px;
        border-radius: 8px;
    }

    .rp-submit-bar {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 8px;
    }

    .rp-btn-save {
        background: linear-gradient(135deg, #00a884 0%, #059669 100%);
        color: #ffffff !important;
        border: none;
        border-radius: 10px;
        padding: 10px 22px;
        font-size: 0.88rem;
        font-weight: 700;
        box-shadow: 0 3px 10px rgba(0, 168, 132, 0.25);
        cursor: pointer;
    }

    .rp-btn-save:hover {
        filter: brightness(0.96);
    }
</style>
@endsection

@section('cardbody')
@php
    $isUpdate = !empty($setup['isupdate']);
    $isBot = !isset($setup['is_bot']) || $setup['is_bot'];
    $currentType = (int) old('type', $reply->type ?? ($isBot ? 2 : 1));
    $isActive = (int) old('active', $reply->active ?? 1) === 1;
    $hasButtons = !empty(old('button1', $reply->button1 ?? ''))
        || !empty(old('button2', $reply->button2 ?? ''))
        || !empty(old('button3', $reply->button3 ?? ''));
    $hasFile = !empty(old('button_name', $reply->button_name ?? ''))
        || !empty(old('button_url', $reply->button_url ?? ''));
@endphp

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill mr-1"></i> {{ $errors->first() }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<form action="{{ $setup['action'] }}" method="POST" enctype="multipart/form-data" id="replyEditorForm">
    @csrf
    @if($isUpdate)
        @method('PUT')
    @endif

    <div class="row">
        <!-- Columna Izquierda: Formulario -->
        <div class="col-lg-7">
            <!-- Tarjeta 1: Configuración Principal -->
            <div class="rp-section-card">
                <div class="rp-section-header">
                    <h5 class="rp-section-title">
                        <i class="bi bi-robot" style="color: #00a884;"></i>
                        Configuración Principal
                    </h5>
                    @if($isUpdate)
                        <span class="badge badge-light border text-muted">ID #{{ $reply->id }}</span>
                    @endif
                </div>

                <!-- Switch de Estatus Activa / Inactiva -->
                <div class="rp-status-box">
                    <div>
                        <div class="font-weight-bold text-dark" style="font-size: 0.85rem;">Estatus de esta respuesta</div>
                        <small class="text-muted">Si la inactivas, el bot la ignorará sin necesidad de eliminarla.</small>
                    </div>
                    <div>
                        <input type="hidden" name="active" value="0">
                        <div class="custom-control custom-switch">
                            <input type="checkbox"
                                   class="custom-control-input"
                                   id="rpActive"
                                   name="active"
                                   value="1"
                                   {{ $isActive ? 'checked' : '' }}>
                            <label class="custom-control-label font-weight-bold {{ $isActive ? 'text-success' : 'text-danger' }}"
                                   for="rpActive"
                                   id="rpActiveLabel"
                                   style="cursor: pointer;">
                                {{ $isActive ? 'Activa' : 'Inactiva' }}
                            </label>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="rpName" class="rp-label">Nombre identificador *</label>
                        <input type="text"
                               name="name"
                               id="rpName"
                               class="form-control rp-input"
                               value="{{ old('name', $reply->name ?? '') }}"
                               placeholder="Ej. Botón Ya me reinscribí"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="rpType" class="rp-label">Tipo de respuesta *</label>
                        @if($isBot)
                            <select name="type" id="rpType" class="form-control rp-select" required>
                                <option value="2" {{ $currentType === 2 ? 'selected' : '' }}>Match Exacto (palabras/frases)</option>
                                <option value="3" {{ $currentType === 3 ? 'selected' : '' }}>Cuando el mensaje contiene...</option>
                                <option value="4" {{ $currentType === 4 ? 'selected' : '' }}>Match Exacto + Guarda Respuesta en campo (Respuesta)</option>
                                <option value="5" {{ $currentType === 5 ? 'selected' : '' }}>Bienvenida (1er mensaje del cliente en el día)</option>
                            </select>
                        @else
                            <input type="hidden" name="type" id="rpType" value="1">
                            <input type="text" class="form-control rp-input" value="Respuesta Rápida (Quick Reply)" disabled>
                        @endif
                    </div>
                </div>

                @if($isBot)
                <div class="mb-3" id="rpTriggerGroup">
                    <label for="rpTrigger" class="rp-label">Trigger (Disparador del bot)</label>
                    <input type="text"
                           name="trigger"
                           id="rpTrigger"
                           class="form-control rp-input"
                           value="{{ old('trigger', $reply->trigger ?? '') }}"
                           placeholder="Ej. Ya me reinscribí">
                    <div class="rp-help-box" id="rpTriggerHelp"></div>
                </div>
                @endif

                <div class="mb-1">
                    <div class="d-flex flex-wrap align-items-center justify-content-between mb-1" style="gap: 6px;">
                        <label for="rpText" class="rp-label mb-0">Texto a contestar *</label>
                        <div class="d-flex align-items-center" style="gap: 5px;">
                            <span class="small text-muted">Insertar:</span>
                            <button type="button" class="rp-var-chip js-insert-var" data-var="@{{name}}"><i class="bi bi-person"></i> Nombre</button>
                            <button type="button" class="rp-var-chip js-insert-var" data-var="@{{phone}}"><i class="bi bi-telephone"></i> Teléfono</button>
                        </div>
                    </div>
                    <textarea name="text"
                              id="rpText"
                              rows="5"
                              class="form-control rp-textarea"
                              placeholder="Escribe el mensaje que se enviará automáticamente al contacto..."
                              required>{{ old('text', $reply->text ?? '') }}</textarea>
                </div>
            </div>

            @if($isBot)
            <!-- Tarjeta 2: Encabezado y Pie de Página -->
            <div class="rp-section-card">
                <div class="rp-section-header">
                    <h5 class="rp-section-title">
                        <i class="bi bi-card-heading text-primary"></i>
                        Encabezado y Pie de Página <small class="text-muted font-weight-normal">(Opcional)</small>
                    </h5>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label for="rpHeader" class="rp-label">Encabezado</label>
                        <input type="text"
                               name="header"
                               id="rpHeader"
                               class="form-control rp-input"
                               maxlength="60"
                               value="{{ old('header', $reply->header ?? '') }}"
                               placeholder="Texto corto superior (opcional)">
                    </div>
                    <div class="col-md-6">
                        <label for="rpFooter" class="rp-label">Pie de página</label>
                        <input type="text"
                               name="footer"
                               id="rpFooter"
                               class="form-control rp-input"
                               maxlength="60"
                               value="{{ old('footer', $reply->footer ?? '') }}"
                               placeholder="Texto gris inferior (opcional)">
                    </div>
                </div>
            </div>

            <!-- Tarjeta 3: Botones Interactivos (Colapsable) -->
            <div class="rp-section-card">
                <button type="button"
                        class="rp-collapse-toggle"
                        data-toggle="collapse"
                        data-target="#rpButtonsCollapse"
                        aria-expanded="{{ $hasButtons ? 'true' : 'false' }}">
                    <span class="rp-section-title">
                        <i class="bi bi-ui-radios text-info"></i>
                        Opción 1: Respuesta con Botones <small class="text-muted font-weight-normal">(Máx. 3 · Opcional)</small>
                    </span>
                    <i class="bi bi-chevron-down text-muted"></i>
                </button>

                <div class="collapse {{ $hasButtons ? 'show' : '' }} mt-3 pt-3" id="rpButtonsCollapse" style="border-top: 1px solid #f1f5f9;">
                    @for($i = 1; $i <= 3; $i++)
                        <div class="row {{ $i < 3 ? 'mb-2' : '' }}">
                            <div class="col-md-6 mb-2 mb-md-0">
                                <label for="rpBtn{{ $i }}" class="rp-label">Botón {{ $i }} (Texto · máx 20 caracteres)</label>
                                <input type="text"
                                       name="button{{ $i }}"
                                       id="rpBtn{{ $i }}"
                                       maxlength="20"
                                       class="form-control rp-input js-preview-trigger"
                                       value="{{ old('button'.$i, $reply->{'button'.$i} ?? '') }}"
                                       placeholder="Texto del botón {{ $i }}">
                            </div>
                            <div class="col-md-6">
                                <label for="rpBtnId{{ $i }}" class="rp-label">Botón {{ $i }} ID</label>
                                <input type="text"
                                       name="button{{ $i }}_id"
                                       id="rpBtnId{{ $i }}"
                                       class="form-control rp-input"
                                       value="{{ old('button'.$i.'_id', $reply->{'button'.$i.'_id'} ?? '') }}"
                                       placeholder="ID interno del botón {{ $i }}">
                            </div>
                        </div>
                    @endfor
                </div>
            </div>

            <!-- Tarjeta 4: Mandar Archivo / Link (Colapsable) -->
            <div class="rp-section-card">
                <button type="button"
                        class="rp-collapse-toggle"
                        data-toggle="collapse"
                        data-target="#rpFileCollapse"
                        aria-expanded="{{ $hasFile ? 'true' : 'false' }}">
                    <span class="rp-section-title">
                        <i class="bi bi-paperclip text-warning"></i>
                        Opción 2: Enviar Archivo / Link <small class="text-muted font-weight-normal">(Opcional)</small>
                    </span>
                    <i class="bi bi-chevron-down text-muted"></i>
                </button>

                <div class="collapse {{ $hasFile ? 'show' : '' }} mt-3 pt-3" id="rpFileCollapse" style="border-top: 1px solid #f1f5f9;">
                    <div class="row">
                        <div class="col-md-5 mb-2 mb-md-0">
                            <label for="rpBtnName" class="rp-label">Nombre / Texto del archivo</label>
                            <input type="text"
                                   name="button_name"
                                   id="rpBtnName"
                                   class="form-control rp-input js-preview-trigger"
                                   value="{{ old('button_name', $reply->button_name ?? '') }}"
                                   placeholder="Ej. Ver reglamento PDF">
                        </div>
                        <div class="col-md-7">
                            <label for="rpBtnUrl" class="rp-label">URL del archivo</label>
                            <input type="text"
                                   name="button_url"
                                   id="rpBtnUrl"
                                   class="form-control rp-input js-preview-trigger"
                                   value="{{ old('button_url', $reply->button_url ?? '') }}"
                                   placeholder="https://...">
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <div class="rp-submit-bar mb-3">
                <a href="{{ $setup['action_link'] }}" class="btn btn-outline-secondary" style="border-radius: 10px; padding: 10px 18px; font-weight: 700;">
                    Cancelar
                </a>
                <button type="submit" class="rp-btn-save">
                    <i class="bi bi-check2-circle mr-1"></i>
                    {{ $isUpdate ? __('Guardar Cambios') : __('Crear Respuesta') }}
                </button>
            </div>
        </div>

        <!-- Columna Derecha: Vista Previa WhatsApp -->
        <div class="col-lg-5">
            <div class="rp-preview-sticky">
                <div class="rp-wa-phone">
                    <div class="rp-wa-header">
                        <span class="rp-wa-avatar"><i class="bi bi-whatsapp"></i></span>
                        <div>
                            <div class="font-weight-bold" style="font-size: 0.9rem; line-height: 1.2;">Vista Previa WhatsApp</div>
                            <div style="font-size: 0.72rem; opacity: 0.85;" id="rpPreviewRuleLabel">Simulación en tiempo real</div>
                        </div>
                    </div>

                    <div class="rp-wa-canvas">
                        <div class="rp-wa-in" id="rpPreviewIncoming" style="display: none;"></div>

                        <div class="rp-wa-out">
                            <div class="rp-wa-bubble-header" id="rpPreviewHeader" style="display: none;"></div>
                            <div class="rp-wa-bubble-text" id="rpPreviewText">Escribe tu respuesta para verla aquí...</div>
                            <div class="rp-wa-bubble-footer" id="rpPreviewFooter" style="display: none;"></div>
                            <div class="rp-wa-buttons" id="rpPreviewButtons" style="display: none;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const activeEl = document.getElementById('rpActive');
    const activeLabelEl = document.getElementById('rpActiveLabel');
    const typeEl = document.getElementById('rpType');
    const triggerGroupEl = document.getElementById('rpTriggerGroup');
    const triggerEl = document.getElementById('rpTrigger');
    const triggerHelpEl = document.getElementById('rpTriggerHelp');
    const textEl = document.getElementById('rpText');
    const headerEl = document.getElementById('rpHeader');
    const footerEl = document.getElementById('rpFooter');

    const prevRuleEl = document.getElementById('rpPreviewRuleLabel');
    const prevInEl = document.getElementById('rpPreviewIncoming');
    const prevHeaderEl = document.getElementById('rpPreviewHeader');
    const prevTextEl = document.getElementById('rpPreviewText');
    const prevFooterEl = document.getElementById('rpPreviewFooter');
    const prevBtnsEl = document.getElementById('rpPreviewButtons');

    activeEl?.addEventListener('change', function () {
        if (!activeLabelEl) return;
        const on = this.checked;
        activeLabelEl.textContent = on ? 'Activa' : 'Inactiva';
        activeLabelEl.classList.toggle('text-success', on);
        activeLabelEl.classList.toggle('text-danger', !on);
    });

    function updateTypeUI() {
        const typeVal = String(typeEl?.value || '1');

        if (triggerGroupEl && triggerHelpEl) {
            triggerHelpEl.classList.remove('is-save');
            if (typeVal === '5') {
                triggerGroupEl.style.display = 'none';
            } else {
                triggerGroupEl.style.display = 'block';
                if (typeVal === '4') {
                    triggerHelpEl.classList.add('is-save');
                    triggerHelpEl.innerHTML = '<strong>Frase exacta literal:</strong> No se divide por comas. Debe escribirse idéntica al texto del botón de tu campaña. Al coincidir, guarda la respuesta en el campo <code>respuesta</code> y marca el mensaje como <strong>Contestado</strong>.';
                } else if (typeVal === '2') {
                    triggerHelpEl.innerHTML = '<strong>Match Exacto:</strong> Puedes separar varias palabras o frases con comas (<code>,</code>). Ej: <em>Gracias, muchas gracias</em>.';
                } else {
                    triggerHelpEl.innerHTML = '<strong>Contiene:</strong> Se activa si el mensaje del contacto incluye alguna de las palabras separadas por comas (<code>,</code>).';
                }
            }
        }

        if (prevRuleEl) {
            const labels = {
                '1': 'Respuesta Rápida (Quick Reply)',
                '2': 'Disparador: Match Exacto',
                '3': 'Disparador: Contiene palabra',
                '4': 'Match Exacto + Guarda Respuesta',
                '5': 'Bienvenida automática del día'
            };
            prevRuleEl.textContent = labels[typeVal] || 'Simulación en tiempo real';
        }
    }

    function updatePreview() {
        const typeVal = String(typeEl?.value || '1');
        const trig = (triggerEl?.value || '').trim();

        if (prevInEl) {
            if (typeVal === '5') {
                prevInEl.textContent = 'Hola (primer mensaje del día)';
                prevInEl.style.display = 'block';
            } else if (trig !== '') {
                const sample = typeVal === '4' ? trig : trig.split(',')[0].trim();
                prevInEl.textContent = sample;
                prevInEl.style.display = sample ? 'block' : 'none';
            } else {
                prevInEl.style.display = 'none';
            }
        }

        const hdr = (headerEl?.value || '').trim();
        if (prevHeaderEl) {
            prevHeaderEl.textContent = hdr;
            prevHeaderEl.style.display = hdr ? 'block' : 'none';
        }

        const txt = (textEl?.value || '').trim();
        if (prevTextEl) {
            prevTextEl.textContent = txt || 'Escribe tu respuesta para verla aquí...';
        }

        const ftr = (footerEl?.value || '').trim();
        if (prevFooterEl) {
            prevFooterEl.textContent = ftr;
            prevFooterEl.style.display = ftr ? 'block' : 'none';
        }

        if (prevBtnsEl) {
            const btns = ['rpBtn1', 'rpBtn2', 'rpBtn3']
                .map(id => (document.getElementById(id)?.value || '').trim())
                .filter(Boolean);

            const fileName = (document.getElementById('rpBtnName')?.value || '').trim();
            const fileUrl = (document.getElementById('rpBtnUrl')?.value || '').trim();

            let html = '';
            btns.forEach(b => {
                html += '<div class="rp-wa-btn-item">' + b.replace(/</g, '&lt;') + '</div>';
            });
            if (fileName || fileUrl) {
                html += '<div class="rp-wa-btn-item"><i class="bi bi-paperclip mr-1"></i>' + (fileName || 'Archivo adjunto').replace(/</g, '&lt;') + '</div>';
            }

            prevBtnsEl.innerHTML = html;
            prevBtnsEl.style.display = html ? 'flex' : 'none';
        }
    }

    document.querySelectorAll('.js-insert-var').forEach(btn => {
        btn.addEventListener('click', function () {
            if (!textEl) return;
            const token = this.dataset.var || '';
            const start = textEl.selectionStart ?? textEl.value.length;
            const end = textEl.selectionEnd ?? textEl.value.length;
            textEl.value = textEl.value.slice(0, start) + token + textEl.value.slice(end);
            textEl.focus();
            textEl.selectionStart = textEl.selectionEnd = start + token.length;
            updatePreview();
        });
    });

    typeEl?.addEventListener('change', function () {
        updateTypeUI();
        updatePreview();
    });

    [triggerEl, textEl, headerEl, footerEl].forEach(el => {
        el?.addEventListener('input', updatePreview);
    });

    document.querySelectorAll('.js-preview-trigger').forEach(el => {
        el.addEventListener('input', updatePreview);
    });

    updateTypeUI();
    updatePreview();
});
</script>
@endsection