<x-guest-layout>
@php
    $host = strtolower(request()->getHost());
    $isIp = filter_var($host, FILTER_VALIDATE_IP) !== false;
    $parts = explode('.', $host);

    // Extraer subdominio solo si existe (ej. uvm.alever.mx -> uvm) y no es www ni IP
    $subdomain = null;
    if (!$isIp && count($parts) >= 3 && $parts[0] !== 'www') {
        $subdomain = $parts[0];
    }

    $company = null;
    if ($subdomain) {
        $company = \App\Models\Company::where('active', 1)
            ->where(function ($q) use ($subdomain, $host) {
                $q->whereRaw('LOWER(subdomain) = ?', [$subdomain])
                  ->orWhereRaw('LOWER(subdomain) = ?', [$host]);
            })
            ->first();
    }

    $defaultLogo = config('settings.logo') ?: env('LOGO_URL', '/uploads/settings/logo.jpg');

    if ($company) {
        $logo = !empty($company->logo)
            ? $company->logom
            : env('LOGO_URL' . $company->id, $defaultLogo);
        $title = !empty($company->description) ? $company->description : $company->name;
        $subtitle = strtoupper($company->name);
    } else {
        $logo = $defaultLogo;
        $title = config('app.name', 'Sistema');
        $subtitle = 'ACCESO AL SISTEMA';
    }

    // Evitar caché del navegador al actualizar el logo
    if (!empty($logo)) {
        $logoPath = parse_url($logo, PHP_URL_PATH) ?: $logo;
        $cleanLogoPath = ltrim(preg_replace('#^/public/#', '/', $logoPath), '/');
        $fullLogoPath = public_path($cleanLogoPath);
        $logoVersion = file_exists($fullLogoPath) ? filemtime($fullLogoPath) : time();
        $logo .= (str_contains($logo, '?') ? '&' : '?') . 'v=' . $logoVersion;
    }
@endphp

<div class="logo-section">
    <img class="navbar-brand-img" src="{{ $logo }}" alt="Logo">
    <h1 class="clinic-name">{{ $title }}</h1>
    <p class="clinic-subtitle">{{ $subtitle }}</p>
</div>

    <x-validation-errors class="mb-4" />

    @if (session('status'))
        <div class="mb-4 font-medium text-sm text-green-600 text-center">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" id="loginform">
        @csrf

        <div class="form-group">
            <label for="email">Usuario</label>
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input id="email" type="text" name="email"
                       class="form-control"
                       placeholder="tu usuario"
                       value="{{ old('email') }}"
                       required autofocus autocomplete="username">
            </div>
        </div>

        <div class="form-group">
            <label for="password">Contraseña</label>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input id="password" type="password" name="password"
                       class="form-control"
                       placeholder="Tu contraseña"
                       required autocomplete="current-password">
            </div>
        </div>

        <div class="form-group" style="display: flex; justify-content: space-between; align-items: center;">
            <div class="remember-me" style="display: flex; align-items: center;">
                <input id="remember_me" type="checkbox" name="remember" style="margin-right: 8px; accent-color: #2e7d32;">
                <label for="remember_me" style="font-size: 14px; color: #555;">Acuérdate de mí</label>
            </div>
        </div>

        <button type="submit" class="btn-login">ACCESO</button>

        <div class="medical-icons">
            <i class="fas fa-stethoscope"></i>
            <i class="fas fa-user-md"></i>
            <i class="fas fa-pills"></i>
        </div>
    </form>
</x-guest-layout>