<!-- Top navbar -->
<nav class="navbar navbar-top navbar-expand-md" id="navbar-main">
    <div class="container-fluid">

        <!-- Brand -->
        <a class="h4 mb-0 text-uppercase d-none d-lg-inline-block">@yield('admin_title')</a>

        <!-- Form -->
        <form method="GET" class="navbar-search navbar-search-dark form-inline mr-3 d-none d-md-flex ml-lg-auto">
        </form>

        <!-- User -->
        <ul class="navbar-nav align-items-center d-none d-md-flex">
            @if (auth()->user()->hasRole('owner'))
                @php $urlToVendor = auth()->user()->companies()->get()->first()?->getLinkAttribute(); @endphp
            @endif
            @if (auth()->user()->hasRole('staff') || auth()->user()->hasRole('client'))
                @php $urlToVendor = auth()->user()->company?->getLinkAttribute(); @endphp
            @endif
            @if (config('settings.show_company_page', true) && !empty($urlToVendor))
                <a href="{{ $urlToVendor }}" target="_blank" class="nav-link" role="button">
                    <i class="ni ni-shop"></i>
                    <span class="nav-link-inner--text bold">{{ __(config('settings.vendor_entity_name')) }}</span>
                </a>
            @endif

            <li class="nav-item dropdown">
                <a class="nav-link pr-0" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <div class="media align-items-center">
                        <div class="avatar-circle">
                            <span class="avatar-initials">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}{{ strtoupper(substr(explode(' ', auth()->user()->name)[1] ?? '', 0, 1)) }}
                            </span>
                        </div>
                        <div class="media-body ml-2 d-none d-lg-block">
                            <span class="mb-0 text-sm font-weight-bold d-block">{{ ucwords(strtolower(auth()->user()->name)) }}</span>
                        </div>
                    </div>
                </a>

                <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-right">
                    <div class="dropdown-header noti-title">
                        <h6 class="text-overflow m-0">{{ __('Bienvenido') }}</h6>
                    </div>

                    @if (auth()->user()->hasRole(['owner', 'staff', 'client']))
                        <a href="{{ route('profile.show') }}" class="dropdown-item">
                            <i class="ni ni-single-02"></i>
                            <span>{{ __('Mi Perfil') }}</span>
                        </a>
                    @endif

                    @if (config('settings.app_code_name', '') == 'wpbox' && auth()->user()->hasRole('owner'))
                        <a href="{{ route('whatsapp.setup') }}" class="dropdown-item">
                            <i class="ni ni-support-16"></i>
                            <span>{{ __('Whatsapp Cloud API Setup') }}</span>
                        </a>
                    @endif

                    <div class="dropdown-divider"></div>
                    <a href="{{ route('logout') }}" class="dropdown-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="ni ni-user-run"></i>
                        <span>{{ __('Salir') }}</span>
                    </a>
                </div>
            </li>
        </ul>
    </div>
</nav>