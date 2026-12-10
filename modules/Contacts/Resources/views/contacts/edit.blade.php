@extends('general.index', $setup)

@section('head')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    :root {
        --ct-primary: #00a884;
        --ct-primary-dark: #008f6f;
        --ct-border: #e2e8f0;
    }

    .ct-edit-card {
        background: #ffffff;
        border: 1px solid var(--ct-border);
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 18px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
    }

    .ct-edit-card-title {
        font-size: 0.85rem;
        font-weight: 800;
        color: #0f172a;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 16px;
        padding-bottom: 10px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .ct-edit-card-title i {
        color: var(--ct-primary);
        font-size: 1rem;
    }

    /* En PC los acordeones son transparentes y siempre visibles */
    .ct-edit-acc {
        border: none;
        border-radius: 0;
        background: transparent;
        overflow: visible;
    }

    .ct-edit-acc > .mapp-acc-trigger {
        display: none;
    }

    .ct-edit-acc > .mapp-acc-panel {
        display: block;
        padding: 0;
        border-top: none;
        background: transparent;
    }

    .ct-edit-label {
        display: block;
        font-size: 0.76rem;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 6px;
    }

    .ct-edit-input,
    .ct-edit-select,
    .ct-edit-textarea {
        width: 100%;
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        padding: 9px 13px !important;
        font-size: 0.9rem !important;
        color: #0f172a !important;
        background-color: #f8fafc !important;
        transition: all 0.18s ease;
    }

    .ct-edit-input,
    .ct-edit-select {
        height: 42px;
    }

    .ct-edit-input:focus,
    .ct-edit-select:focus,
    .ct-edit-textarea:focus {
        background-color: #ffffff !important;
        border-color: var(--ct-primary) !important;
        box-shadow: 0 0 0 3px rgba(0, 168, 132, 0.15) !important;
        outline: none;
    }

    /* Avatar moderno */
    .ct-avatar-uploader {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 8px 0;
    }

    .ct-avatar-preview {
        width: 112px;
        height: 112px;
        border-radius: 50%;
        background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
        border: 3px solid #ffffff;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.1);
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 14px;
        color: var(--ct-primary);
        font-size: 2.6rem;
        font-weight: 700;
    }

    .ct-avatar-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .ct-avatar-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 14px;
        border-radius: 9px;
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        color: #334155;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .ct-avatar-btn:hover {
        background: var(--ct-primary);
        border-color: var(--ct-primary);
        color: #ffffff;
    }

    /* Select2 integrado */
    .select2-container {
        width: 100% !important;
    }

    .select2-container--default .select2-selection--multiple,
    .select2-container--default .select2-selection--single {
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        background-color: #f8fafc !important;
        min-height: 42px !important;
        padding: 4px 8px !important;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background-color: #ecfdf5 !important;
        border: 1px solid #a7f3d0 !important;
        color: #065f46 !important;
        border-radius: 20px !important;
        font-size: 0.78rem !important;
        font-weight: 700 !important;
        padding: 2px 10px !important;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        color: #047857 !important;
        margin-right: 5px !important;
    }

    /* Footer de botones */
    .ct-edit-footer {
        background: #ffffff;
        border: 1px solid var(--ct-border);
        border-radius: 14px;
        padding: 14px 20px;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
    }

    .ct-btn-save {
        background: var(--ct-primary) !important;
        border-color: var(--ct-primary) !important;
        color: #ffffff !important;
        border-radius: 10px !important;
        padding: 10px 22px !important;
        font-weight: 700 !important;
        font-size: 0.88rem !important;
        box-shadow: 0 3px 10px rgba(0, 168, 132, 0.25);
    }

    .ct-btn-save:hover {
        background: var(--ct-primary-dark) !important;
    }

    .ct-btn-cancel {
        border-radius: 10px !important;
        padding: 10px 18px !important;
        font-weight: 600 !important;
        font-size: 0.88rem !important;
    }

    /* =========================================================
       EXPERIENCIA APP NATIVA EN MÓVIL (< 768px) — PC INTACTO
       ========================================================= */
    @media (max-width: 767.98px) {
        .ct-edit-form-row {
            margin-left: 0 !important;
            margin-right: 0 !important;
        }
        .ct-edit-form-row > [class*="col-"] {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        .ct-edit-col-main {
            order: 1;
        }
        .ct-edit-col-avatar {
            order: 2;
        }

        .ct-edit-card {
            border-radius: 0;
            border-left: none;
            border-right: none;
            border-top: none;
            border-bottom: 6px solid #f1f5f9;
            box-shadow: none;
            margin-bottom: 0;
            padding: 14px 12px;
        }

        .ct-edit-card.ct-card-has-acc {
            padding: 0;
        }

        .ct-edit-card.ct-card-has-acc .ct-edit-card-title {
            display: none;
        }

        .ct-edit-acc {
            border: none;
            border-radius: 0;
            background: #ffffff;
        }

        .ct-edit-acc > .mapp-acc-trigger {
            display: flex;
            padding: 13px 12px;
            font-size: 0.8rem;
            background: #ffffff;
            color: #0f172a;
        }

        .ct-edit-acc > .mapp-acc-panel {
            display: none;
            padding: 12px 12px 14px 12px;
            border-top: 1px solid #f1f5f9;
            background: #ffffff;
        }

        .ct-edit-acc.is-open > .mapp-acc-panel {
            display: block;
        }

        .ct-avatar-preview {
            width: 88px;
            height: 88px;
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .ct-edit-footer {
            position: sticky;
            bottom: 0;
            z-index: 20;
            border-radius: 0;
            border-left: none;
            border-right: none;
            border-bottom: none;
            padding: 10px 12px calc(12px + env(safe-area-inset-bottom)) 12px;
            box-shadow: 0 -4px 14px rgba(15, 23, 42, 0.08);
            justify-content: space-between;
            gap: 8px;
        }

        .ct-edit-footer .btn {
            flex: 1;
            min-height: 42px;
            padding: 9px 12px !important;
            font-size: 0.84rem !important;
        }
    }
</style>
@endsection

@section('cardbody')

@php
    $byId = [];
    $customFields = [];
    foreach ($fields as $f) {
        $fid = $f['id'] ?? '';
        if (strpos($fid, 'custom[') === 0) {
            $customFields[] = $f;
        } else {
            $byId[$fid] = $f;
        }
    }

    $avatarVal = $byId['avatar']['value'] ?? '';
    $expedienteVal = old('expediente', $byId['expediente']['value'] ?? '');
    $nameVal = old('name', $byId['name']['value'] ?? '');
    $phoneVal = old('phone', $byId['phone']['value'] ?? '');
    $emailVal = old('email', $byId['email']['value'] ?? '');
    $obsVal = old('observaciones', $byId['observaciones']['value'] ?? '');

    $groupsField = $byId['groups[]'] ?? null;
    $selectedGroups = old('groups', $groupsField['multipleselected'] ?? []);
    if (!is_array($selectedGroups)) {
        $selectedGroups = [];
    }

    $agentField = $byId['user_id'] ?? null;
    $selectedAgent = old('user_id', $agentField['value'] ?? '');

    $parts = preg_split('/\s+/', trim((string) $nameVal));
    $initials = strtoupper(substr($parts[0] ?? 'C', 0, 1) . substr($parts[1] ?? '', 0, 1));
@endphp

@if ($errors->any())
    <div class="alert alert-danger m-2 m-md-0 mb-md-3" style="border-radius: 12px;">
        <ul class="mb-0 pl-3">
            @php
                foreach ($errors->all() as $error) {
                    echo '<li>' . e($error) . '</li>';
                }
            @endphp
        </ul>
    </div>
@endif

<form action="{{ $setup['action'] }}" method="POST" enctype="multipart/form-data">
    @csrf
    @isset($setup['isupdate'])
        @method('PUT')
    @endisset

    <div class="row ct-edit-form-row">
        <!-- Columna Izquierda en PC / Acordeón colapsado al final en Móvil: Avatar -->
        <div class="col-12 col-lg-4 ct-edit-col-avatar">
            <div class="ct-edit-card ct-card-has-acc">
                <div class="mapp-acc ct-edit-acc">
                    <button type="button" class="mapp-acc-trigger" data-mapp-acc-toggle aria-expanded="false">
                        <span class="d-inline-flex align-items-center">
                            <i class="bi bi-person-circle mr-2" style="color: #00a884; font-size: 1rem;"></i>
                            <span>Foto de Perfil (Opcional)</span>
                        </span>
                        <span class="mapp-acc-chevron">
                            <i class="bi bi-chevron-down"></i>
                        </span>
                    </button>

                    <div class="mapp-acc-panel">
                        <div class="ct-edit-card-title">
                            <i class="bi bi-person-circle"></i> Foto de Perfil
                        </div>
                        <div class="ct-avatar-uploader">
                            <div class="ct-avatar-preview" id="ctAvatarPreviewBox">
                                @if(!empty($avatarVal))
                                    <img src="{{ $avatarVal }}" alt="Avatar" id="ctAvatarPreviewImg">
                                @else
                                    <span id="ctAvatarInitials">{{ $initials ?: 'C' }}</span>
                                @endif
                            </div>
                            <label for="avatar" class="ct-avatar-btn mb-1">
                                <i class="bi bi-camera"></i> Cambiar imagen
                            </label>
                            <input type="file" name="avatar" id="avatar" accept="image/*" class="d-none">
                            <small class="text-muted">JPG o PNG (opcional)</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Columna Derecha en PC / Principal arriba en Móvil -->
        <div class="col-12 col-lg-8 ct-edit-col-main">
            <!-- Datos Principales (siempre abierto) -->
            <div class="ct-edit-card">
                <div class="ct-edit-card-title">
                    <i class="bi bi-person-vcard"></i> Datos Principales
                </div>
                <div class="row">
                    <div class="col-12 col-md-4 mb-3">
                        <label for="expediente" class="ct-edit-label">Expediente</label>
                        <input type="text" name="expediente" id="expediente" class="ct-edit-input" value="{{ $expedienteVal }}" placeholder="Ej. 13147 o PRIMERA VEZ">
                    </div>
                    <div class="col-12 col-md-8 mb-3">
                        <label for="name" class="ct-edit-label">Nombre Completo <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="ct-edit-input" value="{{ $nameVal }}" placeholder="Apellidos y nombre(s)" required>
                    </div>
                    <div class="col-12 col-md-6 mb-3 mb-md-0">
                        <label for="phone" class="ct-edit-label">Teléfono (WhatsApp) <span class="text-danger">*</span></label>
                        <input type="tel" name="phone" id="phone" class="ct-edit-input phone-mask" value="{{ $phoneVal }}" placeholder="521XXXXXXXXXX" maxlength="13" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="email" class="ct-edit-label">Correo Electrónico</label>
                        <input type="email" name="email" id="email" class="ct-edit-input" value="{{ $emailVal }}" placeholder="correo@ejemplo.com">
                    </div>
                </div>
            </div>

            <!-- Clasificación y Observaciones (Acordeón abierto por defecto en Móvil) -->
            <div class="ct-edit-card ct-card-has-acc">
                <div class="mapp-acc ct-edit-acc is-open">
                    <button type="button" class="mapp-acc-trigger" data-mapp-acc-toggle aria-expanded="true">
                        <span class="d-inline-flex align-items-center">
                            <i class="bi bi-tags mr-2" style="color: #00a884; font-size: 1rem;"></i>
                            <span>Clasificación y Observaciones</span>
                        </span>
                        <span class="mapp-acc-chevron">
                            <i class="bi bi-chevron-down"></i>
                        </span>
                    </button>

                    <div class="mapp-acc-panel">
                        <div class="ct-edit-card-title">
                            <i class="bi bi-tags"></i> Clasificación y Observaciones
                        </div>
                        <div class="row">
                            @if($groupsField)
                            <div class="col-12 {{ $agentField ? 'col-md-7' : '' }} mb-3">
                                <label for="groups" class="ct-edit-label">Grupos</label>
                                <select name="groups[]" id="groups" class="ct-edit-select select2init" multiple>
                                    @php
                                        $groupsData = $groupsField['data'] ?? [];
                                        foreach ($groupsData as $gId => $gName) {
                                            $sel = in_array($gId, $selectedGroups) ? 'selected' : '';
                                            echo '<option value="' . e($gId) . '" ' . $sel . '>' . e($gName) . '</option>';
                                        }
                                    @endphp
                                </select>
                            </div>
                            @endif

                            @if($agentField)
                            <div class="col-12 col-md-5 mb-3">
                                <label for="user_id" class="ct-edit-label">Agente Asignado</label>
                                <select name="user_id" id="user_id" class="ct-edit-select">
                                    <option value="">Selecciona un agente</option>
                                    @php
                                        $agentData = $agentField['data'] ?? [];
                                        foreach ($agentData as $uId => $uName) {
                                            $sel = ((string) $uId === (string) $selectedAgent) ? 'selected' : '';
                                            echo '<option value="' . e($uId) . '" ' . $sel . '>' . e($uName) . '</option>';
                                        }
                                    @endphp
                                </select>
                            </div>
                            @endif

                            <div class="col-12">
                                <label for="observaciones" class="ct-edit-label">Observaciones</label>
                                <textarea name="observaciones" id="observaciones" rows="3" class="ct-edit-textarea" placeholder="Notas o comentarios relevantes del contacto...">{{ $obsVal }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Campos Adicionales (Acordeón colapsado por defecto en Móvil) -->
            @if(count($customFields) > 0)
            <div class="ct-edit-card ct-card-has-acc">
                <div class="mapp-acc ct-edit-acc">
                    <button type="button" class="mapp-acc-trigger" data-mapp-acc-toggle aria-expanded="false">
                        <span class="d-inline-flex align-items-center">
                            <i class="bi bi-sliders mr-2" style="color: #00a884; font-size: 1rem;"></i>
                            <span>Campos Adicionales ({{ count($customFields) }})</span>
                        </span>
                        <span class="mapp-acc-chevron">
                            <i class="bi bi-chevron-down"></i>
                        </span>
                    </button>

                    <div class="mapp-acc-panel">
                        <div class="ct-edit-card-title">
                            <i class="bi bi-sliders"></i> Campos Adicionales
                        </div>
                        <div class="row">
                            @php
                                foreach ($customFields as $cf) {
                                    $cfId = $cf['id'] ?? '';
                                    $cfType = $cf['type'] ?? 'text';
                                    $cfName = $cf['name'] ?? '';
                                    $cfVal = $cf['value'] ?? '';
                                    echo '<div class="col-12 col-md-6 mb-3">';
                                    echo '<label class="ct-edit-label">' . e($cfName) . '</label>';
                                    echo '<input type="' . e($cfType) . '" name="' . e($cfId) . '" class="ct-edit-input" value="' . e($cfVal) . '" placeholder="' . e($cfName) . '">';
                                    echo '</div>';
                                }
                            @endphp
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <div class="ct-edit-footer">
                <a href="{{ $setup['action_link'] ?? route('contacts.index') }}" class="btn btn-outline-secondary ct-btn-cancel">
                    <i class="bi bi-arrow-left mr-1"></i> {{ __('Cancelar') }}
                </a>
                @if (isset($setup['isupdate']))
                    <button type="submit" class="btn ct-btn-save">
                        <i class="bi bi-check-lg mr-1"></i> {{ __('Update') }}
                    </button>
                @else
                    <button type="submit" class="btn ct-btn-save">
                        <i class="bi bi-plus-lg mr-1"></i> {{ __('Insert') }}
                    </button>
                @endif
            </div>
        </div>
    </div>
</form>

<script>
    document.body.classList.add('mapp-edge');
</script>

@endsection

@section('js')
<!-- Vista previa de Avatar al seleccionar archivo -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    var avatarInput = document.getElementById('avatar');
    var previewBox = document.getElementById('ctAvatarPreviewBox');
    if (avatarInput && previewBox) {
        avatarInput.addEventListener('change', function(e) {
            var file = e.target.files && e.target.files[0];
            if (!file) return;
            var reader = new FileReader();
            reader.onload = function(ev) {
                previewBox.innerHTML = '<img src="' + ev.target.result + '" alt="Avatar">';
            };
            reader.readAsDataURL(file);
        });
    }
});
</script>

<!-- Máscara de teléfono 521 + 10 dígitos -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.phone-mask').forEach(function(phoneInput) {
        if (!phoneInput.value || phoneInput.value === '') {
            phoneInput.value = '521';
        }

        phoneInput.addEventListener('focus', function(e) {
            if (!e.target.value || e.target.value === '') {
                e.target.value = '521';
            }
            e.target.setSelectionRange(3, 3);
        });

        phoneInput.addEventListener('keydown', function(e) {
            if (e.target.selectionStart < 3 && (e.key === 'Backspace' || e.key === 'Delete')) {
                e.preventDefault();
            }
        });

        phoneInput.addEventListener('input', function(e) {
            let value = e.target.value;
            if (!value.startsWith('521')) {
                value = '521' + value.replace(/521/g, '').replace(/\D/g, '');
            } else {
                value = '521' + value.substring(3).replace(/\D/g, '');
            }

            if (value.length > 13) {
                value = value.substring(0, 13);
            }

            e.target.value = value;
        });

        phoneInput.addEventListener('click', function(e) {
            if (e.target.selectionStart < 3) {
                e.target.setSelectionRange(3, 3);
            }
        });
    });
});
</script>

<script type="text/javascript">
setTimeout(() => {
    $('.select2init').select2({
        width: '100%',
        placeholder: 'Selecciona uno o más grupos (opcional)'
    });
}, 400);
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var nameInput = document.getElementById('name') || document.querySelector('input[name="name"]');
    if (!nameInput) return;

    if (nameInput.value) nameInput.value = nameInput.value.toUpperCase();

    function toUpperPreserveCaret(el) {
        try {
            var start = el.selectionStart;
            var end = el.selectionEnd;
            el.value = el.value.toUpperCase();
            var len = el.value.length;
            start = Math.min(start, len);
            end = Math.min(end, len);
            el.setSelectionRange(start, end);
        } catch (e) {
            el.value = el.value.toUpperCase();
        }
    }

    nameInput.addEventListener('input', function(e) {
        toUpperPreserveCaret(e.target);
    });

    nameInput.addEventListener('paste', function() {
        setTimeout(function() {
            toUpperPreserveCaret(nameInput);
        }, 0);
    });

    nameInput.addEventListener('blur', function(e) {
        e.target.value = e.target.value.toUpperCase();
    });
});
</script>
@endsection