@php
    $currentLogo = !empty($company->logo)
        ? $company->logom
        : env('LOGO_URL' . $company->id, config('settings.logo'));

    $syncExternalRaw = $company->getConfig('sync_external_contacts', 'false');
    $isSyncExternal = in_array($syncExternalRaw, [true, 1, '1', 'true', 'on'], true);

    $currentGiro = $company->getConfig('company_giro', null);
    if (empty($currentGiro)) {
        $respSing = strtoupper((string) $company->getConfig('label_responsable_name_singular', 'DOCTOR'));
        $currentGiro = str_contains($respSing, 'RESPONSABLE') ? 'negocios' : 'medico';
    }
    $selectedGiro = old('company_giro', $currentGiro);
@endphp

<form id="company-form" method="post" action="{{ route('admin.companies.update', $company) }}" autocomplete="off" enctype="multipart/form-data">
    @csrf
    @method('put')
    <input type="hidden" id="rid" value="{{ $company->id }}"/>

    <div class="row">
        <!-- Columna Izquierda: Datos Generales + Persona de Contacto -->
        <div class="col-12 col-lg-7 mb-4 mb-lg-0">
            <div class="co-section-title">
                <i class="bi bi-info-circle"></i> Información General
            </div>

            <div class="form-group mb-3">
                <label class="co-label" for="name">Nombre de la Compañía *</label>
                <input
                    type="text"
                    name="name"
                    id="name"
                    class="form-control co-input"
                    value="{{ old('name', $company->name) }}"
                    placeholder="Ej. ALEVER"
                    required
                >
            </div>

            <div class="form-group mb-3">
                <label class="co-label" for="description">Descripción / Título en Login</label>
                <input
                    type="text"
                    name="description"
                    id="description"
                    class="form-control co-input"
                    value="{{ old('description', $company->description) }}"
                    placeholder="Ej. Centro Integral de Asma y Alergia"
                >
            </div>

            <div class="form-group mb-3">
                <label class="co-label" for="company_giro">Giro de la Compañía (Etiquetas del Sistema)</label>
                <select name="company_giro" id="company_giro" class="form-control co-input">
                    <option value="medico" {{ $selectedGiro === 'medico' ? 'selected' : '' }}>
                        Clínica / Médico (Doctores y Pacientes)
                    </option>
                    <option value="negocios" {{ $selectedGiro === 'negocios' ? 'selected' : '' }}>
                        Negocios / Servicios (Responsables y Clientes)
                    </option>
                </select>
                <small class="text-muted">Ajusta automáticamente el menú lateral, calendario, gráficas y catálogos según el giro.</small>
            </div>

            @if(auth()->user()->hasRole('admin'))
                <div class="form-group mb-3">
                    <label class="co-label" for="subdomain">Subdominio (para logo en Login)</label>
                    <input
                        type="text"
                        name="subdomain"
                        id="subdomain"
                        class="form-control co-input"
                        value="{{ old('subdomain', $company->subdomain) }}"
                        placeholder="Ej. uvm o alever"
                    >
                    <small class="text-muted">Al entrar por <strong>subdominio.tudominio.mx</strong>, el login cargará automáticamente el logo y título de esta empresa.</small>
                </div>
            @endif

            <div class="row">
                <div class="col-12 col-sm-6 form-group mb-3">
                    <label class="co-label" for="phone">Teléfono de la Empresa</label>
                    <input
                        type="text"
                        name="phone"
                        id="phone"
                        class="form-control co-input"
                        value="{{ old('phone', $company->phone) }}"
                        placeholder="Ej. 2299350051"
                    >
                </div>
                <div class="col-12 col-sm-6 form-group mb-3">
                    <label class="co-label" for="email">Correo Electrónico de la Empresa</label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="form-control co-input"
                        value="{{ old('email', $company->email) }}"
                        placeholder="empresa@dominio.com"
                    >
                </div>
            </div>

            <div class="form-group mb-3">
                <label class="co-label" for="address">Dirección</label>
                <input
                    type="text"
                    name="address"
                    id="address"
                    class="form-control co-input"
                    value="{{ old('address', $company->address) }}"
                    placeholder="Dirección de la empresa"
                >
            </div>

            <div class="co-section-title mt-4">
                <i class="bi bi-person-lines-fill"></i> Persona de Contacto de la Empresa
            </div>

            <div class="form-group mb-3">
                <label class="co-label" for="contact_name">Nombre de Contacto</label>
                <input
                    type="text"
                    name="contact_name"
                    id="contact_name"
                    class="form-control co-input"
                    value="{{ old('contact_name', $company->getConfig('contact_name', '')) }}"
                    placeholder="Ej. Lic. María López"
                >
            </div>

            <div class="row">
                <div class="col-12 col-sm-6 form-group mb-3">
                    <label class="co-label" for="contact_email">Correo Electrónico</label>
                    <input
                        type="email"
                        name="contact_email"
                        id="contact_email"
                        class="form-control co-input"
                        value="{{ old('contact_email', $company->getConfig('contact_email', '')) }}"
                        placeholder="contacto@empresa.com"
                    >
                </div>
                <div class="col-12 col-sm-6 form-group mb-3">
                    <label class="co-label" for="contact_phone">Teléfono Celular</label>
                    <input
                        type="text"
                        name="contact_phone"
                        id="contact_phone"
                        class="form-control co-input"
                        value="{{ old('contact_phone', $company->getConfig('contact_phone', '')) }}"
                        placeholder="Ej. 2291234567"
                    >
                </div>
            </div>
        </div>

        <!-- Columna Derecha: Logo + Parámetros Técnicos (Solo Admin) -->
        <div class="col-12 col-lg-5">
            <div class="co-section-title">
                <i class="bi bi-image"></i> Logo de la Compañía
            </div>

            <div class="co-logo-box" id="editLogoPreviewBox">
                @if(!empty($currentLogo))
                    <img src="{{ $currentLogo }}" alt="Logo actual">
                @else
                    <span class="text-muted small">Sin logo cargado</span>
                @endif
            </div>

            <div class="form-group mb-3">
                <label class="co-label" for="company_logo">Cambiar Logo (Sidebar y Login)</label>
                <input
                    type="file"
                    name="company_logo"
                    id="company_logo"
                    class="form-control co-input"
                    accept="image/*"
                    style="padding-top: 6px !important;"
                >
                <small class="text-muted d-block mt-1">Formato PNG o JPG recomendado. Se refleja automáticamente en el menú lateral y en el login por subdominio.</small>
            </div>

            @if(auth()->user()->hasRole('admin'))
                <div class="co-section-title mt-4">
                    <i class="bi bi-shield-lock"></i> Parámetros Técnicos (Solo Admin)
                </div>

                <div class="form-group mb-0 d-flex align-items-center justify-content-between p-3" style="background: #fffbeb; border-radius: 10px; border: 1px solid #fde68a;">
                    <div class="pr-3">
                        <strong style="font-size: 0.85rem; color: #92400e;">
                            <i class="bi bi-database-lock mr-1"></i>Sincroniza Contactos (SQL Server)
                        </strong>
                        <div class="small text-muted">Si está activo, los agentes (staff) solo pueden editar o eliminar contactos de <strong>PRIMERA VEZ</strong>.</div>
                    </div>
                    <label class="custom-toggle mb-0">
                        <input type="checkbox" name="sync_external_contacts" value="1" {{ $isSyncExternal ? 'checked' : '' }}>
                        <span class="custom-toggle-slider rounded-circle"></span>
                    </label>
                </div>
            @endif
        </div>
    </div>

    <div class="d-flex justify-content-end mt-4">
        <button type="submit" class="btn btn-success" style="background-color: #00a884; border-color: #00a884; border-radius: 10px; font-weight: 700; padding: 10px 24px;">
            <i class="bi bi-check-lg mr-1"></i> Guardar Cambios
        </button>
    </div>
</form>