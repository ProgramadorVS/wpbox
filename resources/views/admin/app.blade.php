<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <meta name="csrf-token" content="{{ csrf_token() }}">
        
        @yield('title')
        <title>{{ config('app.name', 'Site') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Icons -->
        <link href="{{ asset('vendor/argon') }}/vendor/nucleo/css/nucleo.css" rel="stylesheet">
        <link type="text/css" href="{{ asset('vendor/argon') }}/css/argon.css?v=1.0.0" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('vendor') }}/jasny/css/jasny-bootstrap.min.css">

        @yield('head')

        @include('layouts.rtl')

        <!-- Custom CSS defined by admin -->
        <link type="text/css" href="{{ asset('byadmin') }}/back.css" rel="stylesheet">

        <!-- Select2  -->
        <link type="text/css" href="{{ asset('vendor') }}/select2/select2.min.css" rel="stylesheet">

        <!-- Custom CSS defined by user -->
        <link type="text/css" href="{{ asset('custom') }}/css/custom.css?id={{ config('version.version')}}" rel="stylesheet">

        <!-- Flags -->
        <link type="text/css" href="{{ asset('vendor') }}/flag-icons/css/flag-icons.min.css" rel="stylesheet" />

        <!-- Bootstap VUE -->
        <link type="text/css" href="{{ asset('vendor') }}/vue/bootstrap-vue.css" rel="stylesheet" />

        <style>
            .swal2-small-text .swal2-title {
                font-size: 1rem !important;
            }

            .swal2-small-text .swal2-html-container {
                font-size: 0.9rem !important;
            }

            .swal2-small-text .swal2-confirm,
            .swal2-small-text .swal2-cancel {
                font-size: 0.88rem !important;
                border-radius: 8px !important;
            }

            .swal2-container {
                z-index: 999999 !important;
            }

/* Corregir padding derecho de Argon en pestañas verticales */
            .nav-pills.flex-column .nav-item {
                padding-right: 0 !important;
                width: 100%;
            }


            /* para los margenes de los lados del card */
            .main-content .container-fluid {
                padding-right: 20px !important;
                padding-left: 20px !important;
            }
            .navbar-brand-img {
                max-width: 100% !important;
                max-height: 10rem !important;
                transition: all 0.25s ease !important;
            }

            /* para los botones verdes */
            .btn-green {
                background-color: #4caf50 !important;
                border-color: #4caf50 !important;
                color: #ffffff !important;
            }

            .btn-green:hover,
            .btn-green:focus,
            .btn-green:active {
                background-color: #43a047 !important;
                border-color: #388e3c !important;
                color: #ffffff !important;
            }

            /* ====== para el usuario en el topbar ====== */
            .user-profile-box {
                padding: 6px 10px !important;
                background: #e8f5e9 !important;
                border: 1px solid #c8e6c9 !important;
                border-radius: 6px !important;
                display: inline-flex !important;
                width: auto !important;
                gap: 8px !important;
            }

            .avatar-circle {
                width: 34px !important;
                height: 34px !important;
                border-radius: 50% !important;
                background: linear-gradient(135deg, #43a047 0%, #66bb6a 100%) !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                flex-shrink: 0 !important;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12) !important;
            }

            .avatar-initials {
                color: #ffffff !important;
                font-size: 13px !important;
                font-weight: 600 !important;
                text-transform: uppercase !important;
            }

            .user-profile-box .media-body {
                margin-left: 0 !important;
                display: flex !important;
                flex-direction: column !important;
                justify-content: center !important;
            }

            .user-profile-box .media-body .text-sm {
                line-height: 1.2 !important;
                color: #2d3748 !important;
                font-size: 13px !important;
                margin-bottom: 1px !important;
            }

            .user-profile-box .media-body .text-xs {
                font-size: 10px !important;
                color: #4a5568 !important;
                line-height: 1.2 !important;
            }

            /* === INICIO DE OVERRIDES === */
            .card.card-stats {
                background: var(--white) !important;
                border-radius: 15px !important;
                box-shadow: var(--shadow-light, 0 2px 8px rgba(0,0,0,0.1)) !important;
                display: flex !important;
                align-items: center !important;
                justify-content: flex-start !important;
                padding: 15px 10px !important;
                gap: 10px !important;
                transition: all 0.3s ease !important;
                position: relative !important;
                overflow: hidden !important;
                border: none !important;
                flex-direction: row !important;
            }

            .card.card-stats::before {
                content: '' !important;
                position: absolute !important;
                top: 0 !important;
                left: 0 !important;
                width: 4px !important;
                height: 100% !important;
                background: linear-gradient(to bottom, var(--primary-green, #4caf50), var(--light-green, #81c784)) !important;
            }

            .card.card-stats:hover {
                transform: translateY(-5px) !important;
                box-shadow: var(--shadow-medium, 0 4px 12px rgba(0,0,0,0.15)) !important;
            }

            .card.card-stats .icon {
                flex-shrink: 0 !important;
                width: 45px !important;
                height: 45px !important;
                border-radius: 12px !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                font-size: 22px !important;
                background: rgba(76, 175, 80, 0.1) !important;
                color: #4caf50 !important;
                box-shadow: none !important;
                margin-right: 8px !important;
            }

            .card.card-stats .card-body {
                padding: 0 !important;
                flex: 1 !important;
                min-width: 0 !important;
                display: flex !important;
                flex-direction: column !important;
                align-items: stretch !important;
            }

            .card.card-stats .card-body .row {
                display: flex !important;
                align-items: center !important;
                margin: 0 !important;
            }

            .card.card-stats .col {
                padding: 0 !important;
            }

            .card.card-stats .col-auto {
                order: -1 !important;
                padding: 0 !important;
            }

            .card.card-stats .card-title {
                font-size: 12px !important;
                color: var(--gray-dark, #555) !important;
                opacity: 0.8 !important;
                margin-bottom: 5px !important;
                text-align: left !important;
                line-height: 1.2 !important;
                word-break: break-word !important;
            }

            .card.card-stats .h2 {
                font-size: 24px !important;
                font-weight: 700 !important;
                color: var(--gray-dark, #333) !important;
                margin-bottom: 5px !important;
                text-align: center !important;
            }

            .card.card-stats p.text-sm {
                font-size: 11px !important;
                color: var(--gray-dark, #666) !important;
                margin: 8px 0 0 0 !important;
                padding: 0 !important;
                text-align: left !important;
                width: 100% !important;
            }

            .card.card-stats p.text-sm span {
                font-weight: 600 !important;
                padding: 2px 6px !important;
                border-radius: 12px !important;
                display: inline-block !important;
            }

            .card.card-stats p.text-sm .text-success {
                background: rgba(76, 175, 80, 0.1) !important;
                color: #4caf50 !important;
            }

            .card.card-stats p.text-sm .text-danger {
                background: rgba(244, 67, 54, 0.1) !important;
                color: #f44336 !important;
            }

            /* === PARA LOS MENUS === */
            .navbar-nav .nav-link {
                border-radius: 8px !important;
                transition: all 0.25s ease !important;
            }

            /* Flecha indicadora a la derecha para menús maestros con submenús */
            #sidenav-collapse-main .navbar-nav .nav-link[data-toggle="collapse"] {
                display: flex !important;
                align-items: center !important;
                padding-right: 2.2rem !important;
                position: relative !important;
            }

            #sidenav-collapse-main .navbar-nav .nav-link[data-toggle="collapse"]::after {
                content: "" !important;
                position: absolute !important;
                right: 14px !important;
                top: 50% !important;
                width: 7px !important;
                height: 7px !important;
                border-right: 2px solid #94a3b8 !important;
                border-bottom: 2px solid #94a3b8 !important;
                transform: translateY(-50%) rotate(-45deg) !important;
                transition: transform 0.22s ease, border-color 0.22s ease !important;
                background: none !important;
                font-family: inherit !important;
            }

            #sidenav-collapse-main .navbar-nav .nav-link[data-toggle="collapse"]:hover::after,
            #sidenav-collapse-main .navbar-nav .nav-link[data-toggle="collapse"].active::after {
                border-color: #2e7d32 !important;
            }

            #sidenav-collapse-main .navbar-nav .nav-link[data-toggle="collapse"][aria-expanded="true"]::after {
                transform: translateY(-65%) rotate(45deg) !important;
                border-color: #00a884 !important;
            }

            .navbar-nav .nav-link:hover {
                background-color: rgba(76, 175, 80, 0.15) !important;
                color: #4caf50 !important;
            }

            .navbar-nav .nav-link:hover i {
                color: #4caf50 !important;
            }

            .navbar-nav .nav-link.active {
                background-color: rgba(76, 175, 80, 0.22) !important;
                color: #2e7d32 !important;
                font-weight: 600 !important;
            }

            .navbar-nav .nav-link.active i {
                color: #2e7d32 !important;
            }

            /* === MINI-SIDEBAR COLAPSABLE SOLO EN ESCRITORIO (>= 768px) === */
            @media (min-width: 768px) {
                #sidenav-main {
                    transition: width 0.25s ease, max-width 0.25s ease !important;
                }

                .main-content {
                    transition: margin-left 0.25s ease !important;
                }

                /* Botón limpio integrado dentro de la cabecera del sidebar */
                .sidebar-toggle-btn {
                    width: 28px;
                    height: 28px;
                    border-radius: 8px;
                    background: #f1f5f9;
                    border: 1px solid #cbd5e1;
                    color: #475569;
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    cursor: pointer;
                    transition: all 0.2s ease;
                    padding: 0;
                    font-size: 12px;
                }

                .sidebar-toggle-btn:hover {
                    background: #00a884;
                    border-color: #00a884;
                    color: #ffffff;
                }

                /* Estado colapsado */
                body.sidebar-collapsed #sidenav-main,
                html.sidebar-collapsed-init #sidenav-main {
                    width: 74px !important;
                    max-width: 74px !important;
                }

                body.sidebar-collapsed .main-content,
                html.sidebar-collapsed-init .main-content {
                    margin-left: 74px !important;
                }

                body.sidebar-collapsed #sidenav-main .container-fluid,
                html.sidebar-collapsed-init #sidenav-main .container-fluid {
                    padding-left: 8px !important;
                    padding-right: 8px !important;
                }

                /* Centrar el botón de colapso cuando está minimizado */
                body.sidebar-collapsed .sidebar-toggle-wrapper,
                html.sidebar-collapsed-init .sidebar-toggle-wrapper {
                    justify-content: center !important;
                }

                body.sidebar-collapsed #sidebarToggleBtn i,
                html.sidebar-collapsed-init #sidebarToggleBtn i {
                    transform: rotate(180deg);
                }

                /* Logo compacto en modo colapsado */
                body.sidebar-collapsed #sidenav-main .navbar-brand,
                html.sidebar-collapsed-init #sidenav-main .navbar-brand {
                    padding: 8px 0 12px 0 !important;
                    display: flex !important;
                    justify-content: center !important;
                    margin-right: 0 !important;
                }

                body.sidebar-collapsed #sidenav-main .navbar-brand-img,
                html.sidebar-collapsed-init #sidenav-main .navbar-brand-img {
                    max-height: 38px !important;
                    max-width: 50px !important;
                    object-fit: contain;
                }

                /* Asegurar que el contenedor principal del menú siga visible en escritorio */
                body.sidebar-collapsed #sidenav-collapse-main,
                html.sidebar-collapsed-init #sidenav-collapse-main {
                    display: flex !important;
                    flex-direction: column !important;
                }

                /* Ocultar textos y centrar íconos */
                body.sidebar-collapsed #sidenav-collapse-main .navbar-nav .nav-link,
                html.sidebar-collapsed-init #sidenav-collapse-main .navbar-nav .nav-link {
                    font-size: 0 !important;
                    justify-content: center !important;
                    padding: 12px 0 !important;
                    margin: 2px 4px !important;
                }

                body.sidebar-collapsed #sidenav-collapse-main .navbar-nav .nav-link i,
                html.sidebar-collapsed-init #sidenav-collapse-main .navbar-nav .nav-link i {
                    font-size: 1.15rem !important;
                    min-width: auto !important;
                    margin: 0 !important;
                    text-align: center;
                }

                body.sidebar-collapsed #sidenav-collapse-main .navbar-nav .nav-link svg,
                html.sidebar-collapsed-init #sidenav-collapse-main .navbar-nav .nav-link svg {
                    width: 18px !important;
                    height: 18px !important;
                    margin: 0 !important;
                }

                /* Ocultar solo textos <span>, headings y submenús internos (NO el contenedor padre) */
                body.sidebar-collapsed #sidenav-collapse-main .navbar-nav .nav-link span,
                body.sidebar-collapsed #sidenav-collapse-main .navbar-heading,
                body.sidebar-collapsed #sidenav-collapse-main .sidebar-version-date,
                body.sidebar-collapsed #sidenav-collapse-main .collapse,
                html.sidebar-collapsed-init #sidenav-collapse-main .navbar-nav .nav-link span,
                html.sidebar-collapsed-init #sidenav-collapse-main .navbar-heading,
                html.sidebar-collapsed-init #sidenav-collapse-main .sidebar-version-date,
                html.sidebar-collapsed-init #sidenav-collapse-main .collapse {
                    display: none !important;
                }

                /* Ocultar flecha desplegable de grupos en modo mini */
                body.sidebar-collapsed #sidenav-collapse-main .nav-link[data-toggle="collapse"]::after,
                html.sidebar-collapsed-init #sidenav-collapse-main .nav-link[data-toggle="collapse"]::after {
                    display: none !important;
                }
            }

            /* === ENCABEZADO COMPACTO Y FIJO GLOBAL EN MÓVIL (< 768px, PC intacto) === */
            @media (max-width: 767.98px) {
                #sidenav-main {
                    position: fixed !important;
                    top: 0 !important;
                    left: 0 !important;
                    right: 0 !important;
                    width: 100% !important;
                    z-index: 1030 !important;
                    padding-top: 4px !important;
                    padding-bottom: 4px !important;
                    min-height: 48px !important;
                    background-color: #ffffff !important;
                    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08) !important;
                }
                .main-content {
                    padding-top: 48px !important;
                }
                #sidenav-main .container-fluid {
                    padding-left: 10px !important;
                    padding-right: 10px !important;
                    min-height: 40px !important;
                }
                #sidenav-main .navbar-brand {
                    padding-top: 0 !important;
                    padding-bottom: 0 !important;
                    margin: 0 !important;
                }
                #sidenav-main .navbar-brand-img,
                #sidenav-main .navbar-brand img {
                    max-height: 36px !important;
                    height: 36px !important;
                    width: auto !important;
                    object-fit: contain !important;
                }
                #sidenav-main .avatar,
                #sidenav-main .avatar-circle {
                    width: 32px !important;
                    height: 32px !important;
                    font-size: 0.8rem !important;
                }
                #sidenav-main .navbar-toggler {
                    padding: 4px 6px !important;
                }
                #sidenav-main .navbar-collapse {
                    max-height: calc(100dvh - 48px);
                    overflow-y: auto;
                }

                /* =========================================================
                   BASE REUTILIZABLE: MODO APP NATIVA EN MÓVIL (.mapp-*)
                   Activable en cualquier vista agregando clase 'mapp-edge'
                   al body o usando acordeones [data-mapp-acc-toggle]
                   ========================================================= */
               body.mapp-edge {
                    background-color: #ffffff !important;
                    overflow-x: hidden;
                }
                body.mapp-edge .main-content {
                    padding-top: 54px !important;
                }
                body.mapp-edge .main-content .container-fluid,
                body.mapp-edge .main-content .container-fluid[class*="mt--"] {
                    padding-left: 0 !important;
                    padding-right: 0 !important;
                    margin-top: 0 !important;
                }
                body.mapp-edge .main-content .container-fluid > .row {
                    margin-left: 0 !important;
                    margin-right: 0 !important;
                    margin-top: 0 !important;
                }
                body.mapp-edge .main-content .container-fluid > .row > [class*="col-"] {
                    padding-left: 0 !important;
                    padding-right: 0 !important;
                }
                body.mapp-edge .header {
                    padding-top: 0 !important;
                    padding-bottom: 0 !important;
                    margin: 0 !important;
                    min-height: 0 !important;
                }
                body.mapp-edge .main-content .card {
                    border-radius: 0 !important;
                    border-left: none !important;
                    border-right: none !important;
                    box-shadow: none !important;
                    margin-top: 0 !important;
                    margin-bottom: 0 !important;
                }
                body.mapp-edge .main-content .card > .card-header {
                    padding: 10px 12px !important;
                    border-radius: 0 !important;
                    border-bottom: 1px solid #e2e8f0 !important;
                }
                body.mapp-edge .main-content .card > .card-body {
                    padding: 0 !important;
                }
                body.mapp-edge footer,
                body.mapp-edge .footer {
                    display: none !important;
                }

                /* Quitar el espacio gris muerto superior en pantallas sin .mapp-edge (sin afectar Dashboard) */
                body:not(.mapp-edge) .main-content .header:not(:has(.card-stats)) {
                    padding-top: 12px !important;
                    padding-bottom: 0 !important;
                    min-height: 0 !important;
                }
                body:not(.mapp-edge) .main-content .header:not(:has(.card-stats)) ~ .container-fluid[class*="mt--"] {
                    margin-top: 0 !important;
                }
            }

            /* Componente Acordeón Reutilizable estilo App Nativa (.mapp-acc) */
            .mapp-acc {
                border: 1px solid #e2e8f0;
                border-radius: 12px;
                background: #ffffff;
                overflow: hidden;
            }
            .mapp-acc-trigger {
                width: 100%;
                border: none;
                background: #f8fafc;
                color: #1e293b;
                padding: 10px 12px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 8px;
                font-size: 0.78rem;
                font-weight: 700;
                cursor: pointer;
                text-align: left;
                -webkit-tap-highlight-color: transparent;
                transition: background-color 0.15s ease;
            }
            .mapp-acc-trigger:active {
                background: #f1f5f9;
            }
            .mapp-acc-chevron {
                width: 22px;
                height: 22px;
                border-radius: 50%;
                background: #e2e8f0;
                color: #475569;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 0.75rem;
                flex-shrink: 0;
                transition: transform 0.2s ease, background-color 0.2s ease, color 0.2s ease;
            }
            .mapp-acc.is-open > .mapp-acc-trigger .mapp-acc-chevron {
                transform: rotate(180deg);
                background: #00a884;
                color: #ffffff;
            }
            .mapp-acc-panel {
                display: none;
                padding: 10px 12px;
                background: #ffffff;
                border-top: 1px solid #e2e8f0;
            }
            .mapp-acc.is-open > .mapp-acc-panel {
                display: block;
            }

            /* === MAYÚSCULAS GLOBALES EN CALENDARIO, APPOINTMENTS Y CONTACTS === */
            /* 1. Calendario (FullCalendar: días, títulos, eventos, botones y modales) */
            .fc,
            .fc *,
            #eventModal,
            #eventModal *,
            #appointmentModal,
            #appointmentModal * {
                text-transform: uppercase !important;
            }

            /* 2. Appointments (KPIs, filtros, tabla PC, lista móvil y modal detalle) */
            .ap-kpi-bar,
            .ap-kpi-bar *,
            .ap-filter-card,
            .ap-filter-card *,
            .ap-table-wrap,
            .ap-table-wrap *,
            .ap-mobile-list,
            .ap-mobile-list *,
            #apDetailOverlay,
            #apDetailOverlay * {
                text-transform: uppercase !important;
            }

            /* 3. Contacts, Groups y Fields (acciones, filtros, tabla PC, lista móvil, ficha y formularios) */
            .ct-actions-bar,
            .ct-actions-bar *,
            .ct-filter-card,
            .ct-filter-card *,
            .ct-table-wrap,
            .ct-table-wrap *,
            .ct-mobile-list,
            .ct-mobile-list *,
            #contactDetailOverlay,
            #contactDetailOverlay *,
            .ct-edit-card,
            .ct-edit-card * {
                text-transform: uppercase !important;
            }

            /* Excepción: mantener minúsculas en inputs de correo para evitar errores al capturar */
            input[type="email"] {
                text-transform: none !important;
            }
        </style>

        <!-- Evitar parpadeo al recargar si el menú estaba colapsado en escritorio -->
        <script>
            if (window.innerWidth >= 768 && localStorage.getItem('wpbox_sidebar_collapsed') === '1') {
                document.documentElement.classList.add('sidebar-collapsed-init');
            }
        </script>

        @livewireStyles
    </head>
    <body class="{{ $class ?? '' }}">
        @auth()
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
            @include('admin.navbars.sidebar')
        @endauth

        <div class="main-content">
            @include('admin.navbars.navbar')
            @yield('content')
        </div>

        @guest()
        @endguest

        @yield('topjs')

        <script>
            var t="<?php echo 'translations'.App::getLocale() ?>";
            window.translations = {!! Cache::get('translations'.App::getLocale(),"[]") !!};
        </script>
        
        <!-- Navtabs -->
        <script src="{{ asset('vendor') }}/jquery/jquery.min.js" type="text/javascript"></script>
        <script src="{{ asset('vendor/argon') }}/js/popper.min.js" type="text/javascript"></script>
        <script src="{{ asset('vendor/argon') }}/vendor/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>

        <!-- Nouslider -->
        <script src="{{ asset('vendor/argon') }}/vendor/nouislider/distribute/nouislider.min.js" type="text/javascript"></script>

        <!-- Latest compiled and minified JavaScript -->
        <script src="{{ asset('vendor') }}/jasny/css/jasny-bootstrap.min.js"></script>

        <!-- All in one -->
        <script src="{{ asset('custom') }}/js/js.js?id={{ config('version.version')}}"></script>

        <!-- Notify JS -->
        <script src="{{ asset('custom') }}/js/notify.min.js"></script>

        <!-- Argon JS -->
        <script src="{{ asset('vendor/argon') }}/js/argon.js?v=1.0.0"></script>

        <script>
            var ONESIGNAL_APP_ID = "{{ config('settings.onesignal_app_id') }}";
            var USER_ID = '{{ auth()->user()&&auth()->user()?auth()->user()->id:"" }}';
            var PUSHER_APP_KEY = "{{ config('broadcasting.connections.pusher.key') }}";
            var PUSHER_APP_CLUSTER = "{{ config('broadcasting.connections.pusher.options.cluster') }}";
        </script>
        @if (auth()->user()!=null&&auth()->user()->hasRole('staff'))
            <script>
                USER_ID = '{{ auth()->user()->company->user_id }}';
            </script>
        @endif

        <!-- OneSignal -->
        @if(strlen( config('settings.onesignal_app_id'))>4)
            <script src="{{ asset('vendor') }}/OneSignalSDK/OneSignalSDK.js" async=""></script>
            <script src="{{ asset('custom') }}/js/onesignal.js"></script>
        @endif

        @livewireScripts

        <!-- SweetAlert2 + Helpers Globales + Interceptor de wire:confirm -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            // 1. Alerta simple (reemplaza alert() nativo)
            window.sysAlert = function (message, type = 'info', title = '') {
                return Swal.fire({
                    icon: type,
                    title: title || message,
                    text: title ? message : '',
                    showConfirmButton: true,
                    customClass: { popup: 'swal2-small-text' },
                    confirmButtonColor: '#00a884',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false,
                    allowEscapeKey: true
                });
            };

            // 2. Confirmación estándar con Promesa (reemplaza confirm() nativo en JS)
            window.sysConfirm = function (options) {
                const opts = typeof options === 'string' ? { text: options } : (options || {});
                const isDanger = (opts.icon === 'warning' || opts.danger === true);

                return Swal.fire({
                    icon: opts.icon || 'warning',
                    title: opts.title || '¿Estás seguro?',
                    text: opts.text || '',
                    showCancelButton: true,
                    reverseButtons: true,
                    customClass: { popup: 'swal2-small-text' },
                    confirmButtonColor: opts.confirmColor || (isDanger ? '#dc2626' : '#00a884'),
                    cancelButtonColor: '#64748b',
                    confirmButtonText: opts.confirmText || 'Sí, continuar',
                    cancelButtonText: opts.cancelText || 'Cancelar',
                    allowOutsideClick: false
                }).then((result) => !!result.isConfirmed);
            };

            // 3. Helper para enlaces/botones HTML con href o formulario padre
            window.sysConfirmLink = function (event, el, message, options) {
                if (event) {
                    event.preventDefault();
                    event.stopPropagation();
                }

                const opts = Object.assign({
                    title: '¿Estás seguro?',
                    text: message || 'Esta acción no se puede deshacer.',
                    icon: 'warning',
                    confirmText: 'Sí, continuar'
                }, options || {});

                window.sysConfirm(opts).then((confirmed) => {
                    if (!confirmed || !el) return;
                    const href = el.getAttribute('href');
                    if (href && href !== '#' && !href.startsWith('javascript:')) {
                        window.location.href = href;
                        return;
                    }
                    const form = el.closest('form');
                    if (form) {
                        form.submit();
                    }
                });

                return false;
            };

            // 4. Interceptor global para todos los botones con wire:confirm en Livewire 3
            document.addEventListener('click', function (e) {
                const target = e.target.closest('[wire\\:confirm]');
                if (!target) return;

                e.preventDefault();
                e.stopImmediatePropagation();

                const rawMsg = target.getAttribute('wire:confirm') || '¿Estás seguro de realizar esta acción?';
                const parts = rawMsg.split(/\?\s+/);
                const title = parts.length > 1 ? (parts[0] + '?') : '¿Estás seguro?';
                const text = parts.length > 1 ? parts.slice(1).join(' ') : rawMsg;

                window.sysConfirm({
                    title: title,
                    text: text,
                    icon: 'warning',
                    confirmText: 'Sí, eliminar'
                }).then((confirmed) => {
                    if (!confirmed) return;

                    // Ejecutar la acción de Livewire directamente sin re-disparar target.click()
                    const wireClick = target.getAttribute('wire:click') || target.getAttribute('wire:click.prevent');
                    const wireRoot = target.closest('[wire\\:id]');

                    if (wireClick && wireRoot && window.Livewire) {
                        const component = window.Livewire.find(wireRoot.getAttribute('wire:id'));
                        if (component) {
                            const match = wireClick.match(/^([a-zA-Z0-9_]+)\((.*)\)$/);
                            if (match) {
                                const method = match[1];
                                const rawArgs = match[2].trim();
                                const args = rawArgs === ''
                                    ? []
                                    : JSON.parse('[' + rawArgs.replace(/'/g, '"') + ']');
                                component.call(method, ...args);
                            } else {
                                component.call(wireClick);
                            }
                            return;
                        }
                    }

                    // Fallback si no es wire:click directo
                    const prevConfirm = window.confirm;
                    window.confirm = function () { return true; };
                    try {
                        target.click();
                    } finally {
                        window.confirm = prevConfirm;
                    }
                });
            }, true);

            // 5. Listeners de notificaciones Livewire
            Livewire.on('notify', ({ type, message }) => {
                Swal.fire({
                    icon: type,
                    title: message,
                    showConfirmButton: true,
                    customClass: { popup: 'swal2-small-text' },
                    confirmButtonColor: '#00a884',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: (popup) => {
                        const container = popup.closest('.swal2-container');
                        if (container) {
                            container.style.setProperty('z-index', '999999', 'important');
                        }
                    }
                });
            });

            Livewire.on('notify2', ({ type, message }) => {
                Swal.fire({
                    toast: true,
                    position: 'center',
                    icon: type,
                    title: message,
                    showConfirmButton: true,
                    timer: null,
                    didOpen: (popup) => {
                        const container = popup.closest('.swal2-container');
                        if (container) {
                            container.style.setProperty('z-index', '999999', 'important');
                        }
                    }
                });
            });

            // 6. Delegación global para acordeones nativos móviles (.mapp-acc)
            document.addEventListener('click', function (e) {
                const trigger = e.target.closest('[data-mapp-acc-toggle]');
                if (!trigger) return;
                const acc = trigger.closest('.mapp-acc');
                if (!acc) return;
                const isOpen = acc.classList.toggle('is-open');
                trigger.setAttribute('aria-expanded', String(isOpen));
            });
        </script> 

        @stack('js')
        @yield('js')

        <!-- Pusher -->
        @if(strlen(config('broadcasting.connections.pusher.app_id'))>2)
            <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
            @if (config('settings.app_code_name','')=="qrpdf")
                <script src="{{ asset('custom') }}/js/pusher.js"></script>    
            @endif
        @endif

        <!-- Import Select2 -->
        <script src="{{ asset('vendor') }}/select2/select2.min.js"></script>

        <!-- Custom JS defined by admin -->
        <script src="{{ asset('byadmin') }}/back.js"></script>

        <!-- Import Moment -->
        <script type="text/javascript" src="{{ asset('vendor') }}/moment/moment.min.js"></script>
        <script type="text/javascript" src="{{ asset('vendor') }}/moment/momenttz.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/locale/es.min.js"></script> 

        <script src="{{ asset('vendor/argon') }}/js/bootstrap.min.js" type="text/javascript"></script>
        
        <!-- Import Vue -->
        <script src="{{ asset('vendor') }}/vue/vue.js"></script>
        <script src="{{ asset('vendor') }}/vue/bootstrap-vue.min.js"></script> 

        <!-- Import AXIOS -->
        <script src="{{ asset('vendor') }}/axios/axios.min.js"></script>

        <?php 
            echo file_get_contents(base_path('public/byadmin/back.js')) 
        ?>

        <!-- Script limpio de Mini-Sidebar (Solo Escritorio) -->
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var body = document.body;
                var toggleBtn = document.getElementById('sidebarToggleBtn');
                var sidenavMenu = document.getElementById('sidenav-collapse-main');

                // 1. Sincronizar clase inicial del sidebar sin parpadeo
                if (document.documentElement.classList.contains('sidebar-collapsed-init')) {
                    body.classList.add('sidebar-collapsed');
                    document.documentElement.classList.remove('sidebar-collapsed-init');
                }

                // 2. Botón para colapsar/expandir en escritorio
                if (toggleBtn) {
                    toggleBtn.addEventListener('click', function () {
                        var isCollapsed = body.classList.toggle('sidebar-collapsed');
                        localStorage.setItem('wpbox_sidebar_collapsed', isCollapsed ? '1' : '0');

                        setTimeout(function () {
                            window.dispatchEvent(new Event('resize'));
                        }, 280);
                    });
                }

                if (sidenavMenu) {
                    // 3. Tooltips automáticos para cada ícono en modo colapsado
                    var navLinks = sidenavMenu.querySelectorAll('.navbar-nav .nav-link');
                    navLinks.forEach(function (link) {
                        var text = link.textContent ? link.textContent.trim() : '';
                        if (text && !link.getAttribute('title')) {
                            link.setAttribute('title', text);
                        }
                    });

                    // 4. Si el sidebar está minimizado y haces clic en un grupo con submenús, expandirlo
                    var groupToggles = sidenavMenu.querySelectorAll('a[data-toggle="collapse"]');
                    groupToggles.forEach(function (groupLink) {
                        groupLink.addEventListener('click', function () {
                            if (window.innerWidth >= 768 && body.classList.contains('sidebar-collapsed')) {
                                body.classList.remove('sidebar-collapsed');
                                localStorage.setItem('wpbox_sidebar_collapsed', '0');
                                setTimeout(function () {
                                    window.dispatchEvent(new Event('resize'));
                                }, 280);
                            }
                        });
                    });
                }
            });
        </script>
@auth
            @include('partials.ai_handoff_modal')
        @endauth
    </body>
</html>