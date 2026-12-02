<ul class="navbar-nav">
    <li class="nav-item">
        <a class="nav-link @if (Route::currentRouteName() == 'dashboard') active @endif"
            href="{{ route('dashboard') }}">
            <i class="ni ni-tv-2 text-primary"></i> Dashboard
        </a>
    </li>

    @if (config('settings.admin_companies_enabled', true))
        <li class="nav-item">
            <a class="nav-link @if (str_starts_with((string) Route::currentRouteName(), 'admin.companies.')) active @endif"
                href="{{ route('admin.companies.index') }}">
                <i class="ni ni-shop text-info"></i> Compañías
            </a>
        </li>
    @endif

    @if (Route::has('logs.index'))
        <li class="nav-item">
            <a class="nav-link @if (str_starts_with((string) Route::currentRouteName(), 'logs.')) active @endif"
                href="{{ route('logs.index') }}">
                <i class="ni ni-bullet-list-67 text-green"></i> Logs de Actividad
            </a>
        </li>
    @endif

    @include('admin.navbars.menus.extra')

    <li class="nav-item">
        <a class="nav-link" target="_blank"
            href="{{ url('/tools/languages') . '/' . strtolower(config('settings.app_locale', 'es')) . '/translations' }}">
            <i class="ni ni-world text-orange"></i> Traducciones
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link @if (Route::currentRouteName() == 'admin.settings.index') active @endif"
            href="{{ route('admin.settings.index') }}">
            <i class="ni ni-settings text-black"></i> Configuración Página
        </a>
    </li>
</ul>