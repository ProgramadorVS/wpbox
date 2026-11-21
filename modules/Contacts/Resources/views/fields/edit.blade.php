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
        padding: 22px;
        max-width: 680px;
        margin: 0 auto;
        box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
    }

    .ct-edit-card-title {
        font-size: 0.86rem;
        font-weight: 800;
        color: #0f172a;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 18px;
        padding-bottom: 10px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .ct-edit-card-title i {
        color: var(--ct-primary);
        font-size: 1.05rem;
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
    .ct-edit-select {
        width: 100%;
        height: 44px;
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        padding: 9px 14px !important;
        font-size: 0.92rem !important;
        color: #0f172a !important;
        background-color: #f8fafc !important;
        transition: all 0.18s ease;
    }

    .ct-edit-input:focus,
    .ct-edit-select:focus {
        background-color: #ffffff !important;
        border-color: var(--ct-primary) !important;
        box-shadow: 0 0 0 3px rgba(0, 168, 132, 0.15) !important;
        outline: none;
    }

    /* Switch moderno para Mostrar en Reporte */
    .ct-switch-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 13px 15px;
        background: #f8fafc;
        border: 1px solid var(--ct-border);
        border-radius: 10px;
    }

    .ct-switch-title {
        font-size: 0.86rem;
        font-weight: 700;
        color: #1e293b;
        display: block;
        line-height: 1.2;
    }

    .ct-switch-sub {
        font-size: 0.74rem;
        color: #64748b;
    }

    .ct-switch {
        position: relative;
        display: inline-block;
        width: 46px;
        height: 26px;
        flex-shrink: 0;
        margin: 0;
    }

    .ct-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .ct-switch-slider {
        position: absolute;
        cursor: pointer;
        inset: 0;
        background-color: #cbd5e1;
        transition: 0.2s;
        border-radius: 26px;
    }

    .ct-switch-slider:before {
        position: absolute;
        content: "";
        height: 20px;
        width: 20px;
        left: 3px;
        bottom: 3px;
        background-color: #ffffff;
        transition: 0.2s;
        border-radius: 50%;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
    }

    .ct-switch input:checked + .ct-switch-slider {
        background-color: var(--ct-primary);
    }

    .ct-switch input:checked + .ct-switch-slider:before {
        transform: translateX(20px);
    }

    .ct-edit-footer {
        margin-top: 22px;
        padding-top: 16px;
        border-top: 1px solid #f1f5f9;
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

    @media (max-width: 767.98px) {
        .ct-edit-card {
            padding: 16px;
        }
        .ct-edit-footer {
            flex-direction: column-reverse;
        }
        .ct-edit-footer .btn {
            width: 100%;
        }
    }
</style>
@endsection

@section('cardbody')

@php
    $nameVal = old('name', $fields[0]['value'] ?? '');
    $typeVal = old('type', $fields[1]['value'] ?? 'text');
    $typeOptions = $fields[1]['data'] ?? [
        'text' => __('Text'),
        'number' => __('Number'),
        'date' => __('Date'),
        'email' => __('Email'),
    ];
    $reportVal = (string) old('mostrarenreporte', $fields[2]['value'] ?? '0');
    $isUpdate = isset($setup['isupdate']);
@endphp

@if ($errors->any())
    <div class="alert alert-danger" style="border-radius: 12px; max-width: 680px; margin: 0 auto 16px auto;">
        <ul class="mb-0 pl-3">
            @php
                foreach ($errors->all() as $error) {
                    echo '<li>' . e($error) . '</li>';
                }
            @endphp
        </ul>
    </div>
@endif

<div class="ct-edit-card">
    <div class="ct-edit-card-title">
        <i class="bi bi-ui-checks-grid"></i>
        {{ $isUpdate ? 'Editar Campo Personalizado' : 'Nuevo Campo Personalizado' }}
    </div>

    <form action="{{ $setup['action'] }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($isUpdate)
            @method('PUT')
        @endif

        <div class="row">
            <div class="col-12 col-md-7 mb-3">
                <label for="name" class="ct-edit-label">
                    Nombre del Campo <span class="text-danger">*</span>
                </label>
                <input
                    type="text"
                    name="name"
                    id="name"
                    class="ct-edit-input"
                    value="{{ $nameVal }}"
                    placeholder="Ej. Fecha de Nacimiento, Alergias..."
                    required
                    autofocus
                >
            </div>

            <div class="col-12 col-md-5 mb-3">
                <label for="type" class="ct-edit-label">
                    Tipo de Dato <span class="text-danger">*</span>
                </label>
                <select name="type" id="type" class="ct-edit-select" required>
                    @php
                        foreach ($typeOptions as $tKey => $tLabel) {
                            $sel = ((string) $tKey === (string) $typeVal) ? 'selected' : '';
                            echo '<option value="' . e($tKey) . '" ' . $sel . '>' . e($tLabel) . '</option>';
                        }
                    @endphp
                </select>
            </div>

            <div class="col-12 mb-2">
                <div class="ct-switch-row">
                    <div>
                        <span class="ct-switch-title">Mostrar en reporte</span>
                        <span class="ct-switch-sub">Incluir este campo al generar reportes de contactos</span>
                    </div>
                    <input type="hidden" name="mostrarenreporte" value="0">
                    <label class="ct-switch">
                        <input type="checkbox" name="mostrarenreporte" id="mostrarenreporte" value="1" {{ $reportVal === '1' ? 'checked' : '' }}>
                        <span class="ct-switch-slider"></span>
                    </label>
                </div>
            </div>
        </div>

        <div class="ct-edit-footer">
            <a href="{{ route('contacts.fields.index') }}" class="btn btn-outline-secondary ct-btn-cancel">
                <i class="bi bi-arrow-left mr-1"></i> {{ __('Cancelar') }}
            </a>
            <button type="submit" class="btn ct-btn-save">
                <i class="bi {{ $isUpdate ? 'bi-check-lg' : 'bi-plus-lg' }} mr-1"></i>
                {{ $isUpdate ? __('Update') : __('Insert') }}
            </button>
        </div>
    </form>
</div>

@endsection