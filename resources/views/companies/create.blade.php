@extends('layouts.app', ['title' => 'Nueva Compañía'])

@section('head')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    .co-form-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
        overflow: hidden;
    }

    .co-form-header {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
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
    }

    .co-input {
        height: 42px;
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        font-size: 0.88rem !important;
        font-weight: 600 !important;
        color: #0f172a !important;
        padding: 8px 12px !important;
    }

    .co-input:focus {
        border-color: #00a884 !important;
        box-shadow: 0 0 0 3px rgba(0, 168, 132, 0.15) !important;
    }

    .co-logo-preview {
        width: 140px;
        height: 90px;
        border: 1px dashed #cbd5e1;
        border-radius: 10px;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        margin-top: 8px;
    }

    .co-logo-preview img {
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
            <h1 class="mb-0" style="font-size: 1.45rem; font-weight: 800; color: #0f172a;">
                <i class="bi bi-building-add mr-2" style="color: #00a884;"></i>Nueva Compañía
            </h1>
            <a href="{{ route('admin.companies.index') }}" class="btn btn-sm btn-outline-secondary" style="border-radius: 10px; font-weight: 700;">
                <i class="bi bi-arrow-left mr-1"></i> Volver al listado
            </a>
        </div>
    </div>
</div>

<div class="container-fluid mt--6 pb-5">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">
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

            <div class="co-form-card">
                <div class="co-form-header">
                    <div>
                        <h3 class="mb-0" style="font-size: 1.02rem; font-weight: 800; color: #0f172a;">Alta de Empresa y Propietario</h3>
                        <small class="text-muted">Crea la compañía, su subdominio de acceso, logo, contacto y usuario dueño (Owner).</small>
                    </div>
                </div>

                <div class="p-4">
                    <form method="POST" action="{{ route('admin.companies.store') }}" enctype="multipart/form-data" autocomplete="off">
                        @csrf

                        <div class="row">
                            <!-- Columna Izquierda: Datos de la Empresa -->
                            <div class="col-12 col-lg-6 mb-4 mb-lg-0">
                                <div class="co-section-title">
                                    <i class="bi bi-building"></i> Datos de la Compañía
                                </div>

                                <div class="form-group mb-3">
                                    <label class="co-label" for="name">Nombre de la Compañía *</label>
                                    <input type="text" name="name" id="name" class="form-control co-input" value="{{ old('name') }}" placeholder="Ej. ALEVER" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label class="co-label" for="subdomain">Subdominio (para logo en Login) *</label>
                                    <input type="text" name="subdomain" id="subdomain" class="form-control co-input" value="{{ old('subdomain') }}" placeholder="Ej. uvm o alever (sin espacios)" required>
                                    <small class="text-muted">Si entran por <strong>subdominio.tudominio.mx</strong>, el login cargará el logo y título de esta empresa.</small>
                                </div>

                                <div class="form-group mb-3">
                                    <label class="co-label" for="description">Descripción / Título en Login</label>
                                    <input type="text" name="description" id="description" class="form-control co-input" value="{{ old('description') }}" placeholder="Ej. Centro Integral de Asma y Alergia">
                                </div>

                                <div class="row">
                                    <div class="col-12 col-sm-6 form-group mb-3">
                                        <label class="co-label" for="phone">Teléfono de la Empresa</label>
                                        <input type="text" name="phone" id="phone" class="form-control co-input" value="{{ old('phone') }}" placeholder="Ej. 2299350051">
                                    </div>
                                    <div class="col-12 col-sm-6 form-group mb-3">
                                        <label class="co-label" for="address">Dirección</label>
                                        <input type="text" name="address" id="address" class="form-control co-input" value="{{ old('address') }}" placeholder="Dirección de la empresa">
                                    </div>
                                </div>

                                <div class="form-group mb-3">
                                    <label class="co-label" for="company_logo">Logo de la Compañía (Sidebar y Login)</label>
                                    <input type="file" name="company_logo" id="company_logo" class="form-control co-input" accept="image/*" style="padding-top: 6px !important;">
                                    <div class="co-logo-preview" id="logoPreviewBox">
                                        <span class="text-muted small">Sin imagen</span>
                                    </div>
                                </div>

                                <div class="form-group mb-3 d-flex align-items-center justify-content-between p-3" style="background: #f8fafc; border-radius: 10px; border: 1px solid #e2e8f0;">
                                    <div class="pr-3">
                                        <strong style="font-size: 0.85rem; color: #0f172a;">Compañía Activa</strong>
                                        <div class="small text-muted">Permite iniciar sesión inmediatamente.</div>
                                    </div>
                                    <label class="custom-toggle mb-0">
                                        <input type="checkbox" name="active" value="1" {{ old('active', 1) ? 'checked' : '' }}>
                                        <span class="custom-toggle-slider rounded-circle"></span>
                                    </label>
                                </div>

                                <div class="form-group mb-0 d-flex align-items-center justify-content-between p-3" style="background: #fffbeb; border-radius: 10px; border: 1px solid #fde68a;">
                                    <div class="pr-3">
                                        <strong style="font-size: 0.85rem; color: #92400e;">
                                            <i class="bi bi-database-lock mr-1"></i>Sincroniza Contactos (SQL Server)
                                        </strong>
                                        <div class="small text-muted">Si se activa, los agentes (staff) solo podrán editar o eliminar contactos de <strong>PRIMERA VEZ</strong>.</div>
                                    </div>
                                    <label class="custom-toggle mb-0">
                                        <input type="checkbox" name="sync_external_contacts" value="1" {{ old('sync_external_contacts') ? 'checked' : '' }}>
                                        <span class="custom-toggle-slider rounded-circle"></span>
                                    </label>
                                </div>
                            </div>

                            <!-- Columna Derecha: Persona de Contacto + Usuario Propietario -->
                            <div class="col-12 col-lg-6">
                                <div class="co-section-title">
                                    <i class="bi bi-person-lines-fill"></i> Persona de Contacto de la Empresa
                                </div>

                                <div class="form-group mb-3">
                                    <label class="co-label" for="contact_name">Nombre de Contacto</label>
                                    <input type="text" name="contact_name" id="contact_name" class="form-control co-input" value="{{ old('contact_name') }}" placeholder="Ej. Lic. María López">
                                </div>

                                <div class="row">
                                    <div class="col-12 col-sm-6 form-group mb-3">
                                        <label class="co-label" for="contact_email">Correo Electrónico</label>
                                        <input type="email" name="contact_email" id="contact_email" class="form-control co-input" value="{{ old('contact_email') }}" placeholder="contacto@empresa.com">
                                    </div>
                                    <div class="col-12 col-sm-6 form-group mb-3">
                                        <label class="co-label" for="contact_phone">Teléfono Celular</label>
                                        <input type="text" name="contact_phone" id="contact_phone" class="form-control co-input" value="{{ old('contact_phone') }}" placeholder="Ej. 2291234567">
                                    </div>
                                </div>

                                <div class="co-section-title mt-4">
                                    <i class="bi bi-person-badge"></i> Usuario Propietario (Acceso al Sistema)
                                </div>

                                <div class="form-group mb-3">
                                    <label class="co-label" for="owner_name">Nombre del Propietario *</label>
                                    <input type="text" name="owner_name" id="owner_name" class="form-control co-input" value="{{ old('owner_name') }}" placeholder="Ej. Dr. Juan Pérez" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label class="co-label" for="owner_email">Correo de Acceso *</label>
                                    <input type="email" name="owner_email" id="owner_email" class="form-control co-input" value="{{ old('owner_email') }}" placeholder="correo@empresa.com" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label class="co-label" for="owner_password">Contraseña Inicial *</label>
                                    <input type="text" name="owner_password" id="owner_password" class="form-control co-input" value="{{ old('owner_password') }}" placeholder="Mínimo 6 caracteres" required>
                                    <small class="text-muted">Se guarda encriptada; puedes compartirla con el cliente para su primer ingreso.</small>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-end" style="gap: 10px;">
                            <a href="{{ route('admin.companies.index') }}" class="btn btn-outline-secondary" style="border-radius: 10px; font-weight: 700;">
                                Cancelar
                            </a>
                            <button type="submit" class="btn btn-success" style="background-color: #00a884; border-color: #00a884; border-radius: 10px; font-weight: 700; padding: 10px 22px;">
                                <i class="bi bi-check-lg mr-1"></i> Guardar Compañía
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
    var nameInput = document.getElementById('name');
    var subInput = document.getElementById('subdomain');
    var subManuallyEdited = subInput && subInput.value.trim() !== '';

    if (subInput) {
        subInput.addEventListener('input', function () {
            subManuallyEdited = true;
            this.value = this.value.toLowerCase().replace(/[^a-z0-9\-]/g, '');
        });
    }

    if (nameInput && subInput) {
        nameInput.addEventListener('input', function () {
            if (!subManuallyEdited) {
                subInput.value = this.value.toLowerCase().replace(/[^a-z0-9]/g, '');
            }
        });
    }

    var logoInput = document.getElementById('company_logo');
    var previewBox = document.getElementById('logoPreviewBox');
    if (logoInput && previewBox) {
        logoInput.addEventListener('change', function (e) {
            var file = e.target.files && e.target.files[0];
            if (!file) return;
            var reader = new FileReader();
            reader.onload = function (ev) {
                previewBox.innerHTML = '<img src="' + ev.target.result + '" alt="Preview">';
            };
            reader.readAsDataURL(file);
        });
    }
});
</script>
@endsection