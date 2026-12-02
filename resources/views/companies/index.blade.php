@extends('layouts.app', ['title' => __('Companies')])

@section('head')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    .co-kpi-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 14px;
    }

    .co-kpi-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.78rem;
        font-weight: 700;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #334155;
    }

    .co-kpi-chip.total { background: #f8fafc; border-color: #cbd5e1; color: #0f172a; }
    .co-kpi-chip.active { background: #ecfdf5; border-color: #a7f3d0; color: #065f46; }
    .co-kpi-chip.inactive { background: #fef2f2; border-color: #fecaca; color: #991b1b; }

    .co-filter-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 16px;
        margin-bottom: 16px;
    }

    .co-input,
    .co-select {
        height: 40px;
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        background-color: #ffffff !important;
        color: #0f172a !important;
        font-size: 0.85rem !important;
        font-weight: 600 !important;
        padding: 6px 12px !important;
    }

    .co-input:focus,
    .co-select:focus {
        border-color: #00a884 !important;
        box-shadow: 0 0 0 3px rgba(0, 168, 132, 0.15) !important;
    }

    .co-table-wrap {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        background: #ffffff;
    }

    .co-table {
        width: 100%;
        margin-bottom: 0;
        border-collapse: collapse;
    }

    .co-table thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
    }

    .co-table tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: background-color 0.15s ease;
    }

    .co-table tbody tr:hover {
        background-color: #f8fafc;
    }

    .co-table tbody td {
        padding: 12px 14px;
        vertical-align: middle;
        font-size: 0.86rem;
        color: #1e293b;
    }

    .co-logo-thumb {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        object-fit: contain;
        padding: 3px;
        flex-shrink: 0;
    }

    .co-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 0.72rem;
        font-weight: 700;
        border: 1px solid transparent;
        white-space: nowrap;
    }

    .co-badge.st-on { background: #ecfdf5; border-color: #a7f3d0; color: #065f46; }
    .co-badge.st-off { background: #fef2f2; border-color: #fecaca; color: #991b1b; }
    .co-badge.sub { background: #eff6ff; border-color: #bfdbfe; color: #1e3a8a; }
    .co-badge.giro-med { background: #f0fdfa; border-color: #99f6e4; color: #0f766e; }
    .co-badge.giro-neg { background: #eef2ff; border-color: #c7d2fe; color: #4338ca; }

    .co-action-btn {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #475569;
        transition: all 0.15s ease;
        text-decoration: none !important;
        padding: 0;
        cursor: pointer;
    }

    .co-action-btn:hover { transform: translateY(-1px); }
    .co-action-btn.edit:hover { background: #eff6ff; border-color: #bfdbfe; color: #2563eb; }
    .co-action-btn.login:hover { background: #ecfdf5; border-color: #a7f3d0; color: #059669; }
    .co-action-btn.toggle:hover { background: #fefce8; border-color: #fde047; color: #a16207; }
    .co-action-btn.delete:hover { background: #fef2f2; border-color: #fecaca; color: #dc2626; }

    /* Lista móvil */
    .co-mobile-list {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        background: #ffffff;
    }

    .co-mobile-item {
        padding: 14px;
        border-bottom: 1px solid #e2e8f0;
    }

    .co-mobile-item:last-child {
        border-bottom: none;
    }
</style>
@endsection

@section('content')
    @include('companies.partials.modals')

    <div class="header pb-7 pt-5 pt-md-7">
        <div class="container-fluid">
            <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap: 10px;">
                <h1 class="mb-0" style="font-size: 1.45rem; font-weight: 800; color: #0f172a;">
                    <i class="bi bi-buildings mr-2" style="color: #00a884;"></i>{{ __('Companies') }}
                </h1>
                <div class="d-flex flex-wrap" style="gap: 8px;">
                    <a href="{{ route('admin.companies.index') }}?downlodcsv=true" class="btn btn-sm btn-outline-secondary" style="border-radius: 10px; font-weight: 700;">
                        <i class="bi bi-download mr-1"></i> {{ __('Export CSV') }}
                    </a>
                    @if(auth()->user()->hasRole('admin'))
                        <a href="{{ route('admin.companies.create') }}" class="btn btn-sm btn-success" style="background-color: #00a884; border-color: #00a884; border-radius: 10px; font-weight: 700; padding: 7px 14px;">
                            <i class="bi bi-plus-lg mr-1"></i> Nueva Compañía
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid mt--6 pb-5">
        <div class="card shadow-sm" style="border-radius: 16px; border: 1px solid #e2e8f0;">
            <div class="card-body p-3 p-md-4">
                @include('partials.flash')

                <!-- KPIs -->
                <div class="co-kpi-bar">
                    <span class="co-kpi-chip total">
                        <i class="bi bi-buildings"></i> Total: {{ $totalCompanies ?? $companies->total() }}
                    </span>
                    <span class="co-kpi-chip active">
                        <i class="bi bi-check-circle-fill"></i> Activas: {{ $activeCompanies ?? 0 }}
                    </span>
                    <span class="co-kpi-chip inactive">
                        <i class="bi bi-pause-circle-fill"></i> Inactivas: {{ $inactiveCompanies ?? 0 }}
                    </span>
                </div>

                <!-- Filtros -->
                <form method="GET" action="{{ route('admin.companies.index') }}" class="co-filter-card">
                    <div class="row align-items-end">
                        <div class="col-12 col-md-6 mb-2 mb-md-0">
                            <input
                                type="text"
                                name="q"
                                value="{{ request('q') }}"
                                class="form-control co-input"
                                placeholder="Buscar por empresa, subdominio, propietario o correo..."
                            >
                        </div>
                        <div class="col-6 col-md-3 mb-2 mb-md-0">
                            <select name="status" class="form-control co-select">
                                <option value="">Todos los estatus</option>
                                <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Activas</option>
                                <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactivas</option>
                            </select>
                        </div>
                        <div class="col-6 col-md-3 d-flex" style="gap: 6px;">
                            <button type="submit" class="btn btn-sm btn-primary flex-fill" style="height: 40px; border-radius: 10px; font-weight: 700;">
                                <i class="bi bi-search mr-1"></i> Filtrar
                            </button>
                            @if(request()->filled('q') || request()->filled('status'))
                                <a href="{{ route('admin.companies.index') }}" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center justify-content-center" style="height: 40px; border-radius: 10px; font-weight: 700;">
                                    <i class="bi bi-x-lg"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </form>

                @if($companies->isEmpty())
                    <div class="text-center py-5">
                        <i class="bi bi-building-x text-muted" style="font-size: 2.4rem;"></i>
                        <h4 class="mt-2 mb-1">No se encontraron compañías</h4>
                    </div>
                @else
                    <!-- VISTA PC -->
                    <div class="d-none d-md-block co-table-wrap">
                        <div class="table-responsive">
                            <table class="co-table">
                                <thead>
                                    <tr>
                                        <th>Compañía / Subdominio</th>
                                        <th class="text-center">Giro</th>
                                        <th>Propietario / Correo</th>
                                        <th>Fecha de Alta</th>
                                        <th class="text-center">Estatus</th>
                                        <th class="text-right">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($companies as $company)
                                        @php
                                            $logoUrl = !empty($company->logo)
                                                ? $company->logom
                                                : env('LOGO_URL' . $company->id, env('LOGO_URL', '/uploads/settings/logo.jpg'));
                                            $giro = $company->getGiroInfo();
                                        @endphp
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center" style="gap: 12px;">
                                                    <img src="{{ $logoUrl }}" alt="Logo" class="co-logo-thumb">
                                                    <div>
                                                        <a href="{{ route('admin.companies.edit', $company) }}" style="font-weight: 700; color: #0f172a; text-decoration: none;">
                                                            {{ $company->name }}
                                                        </a>
                                                        <div class="mt-1">
                                                            <span class="co-badge sub">
                                                                <i class="bi bi-globe2"></i> {{ $company->subdomain ?: 'sin-subdominio' }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <span class="co-badge {{ $giro['class'] }}" title="{{ $giro['full_label'] }}">
                                                    <i class="bi {{ $giro['icon'] }}"></i> {{ $giro['label'] }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="font-weight-bold text-dark">{{ $company->user ? $company->user->name : __('Deleted') }}</div>
                                                <div class="small text-muted">
                                                    <i class="bi bi-envelope mr-1"></i>{{ $company->user ? $company->user->email : __('Deleted') }}
                                                </div>
                                            </td>
                                            <td class="text-muted small">
                                                {{ $company->created_at ? $company->created_at->format('d/m/Y h:i A') : 'N/A' }}
                                            </td>
                                            <td class="text-center">
                                                @if($company->active == 1)
                                                    <span class="co-badge st-on"><i class="bi bi-check-circle-fill"></i> Activa</span>
                                                @else
                                                    <span class="co-badge st-off"><i class="bi bi-pause-circle-fill"></i> Inactiva</span>
                                                @endif
                                            </td>
                                            <td class="text-right" style="white-space: nowrap;">
                                                <div class="d-inline-flex align-items-center" style="gap: 6px;">
                                                    @if($company->user)
                                                        <a href="{{ route('admin.companies.loginas', $company) }}" class="co-action-btn login" title="Entrar como esta empresa">
                                                            <i class="bi bi-box-arrow-in-right"></i>
                                                        </a>
                                                    @endif
                                                    <a href="{{ route('admin.companies.edit', $company) }}" class="co-action-btn edit" title="Editar empresa">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    @if($company->active == 0)
                                                        <a href="{{ route('admin.company.activate', $company) }}" class="co-action-btn toggle" title="Activar empresa">
                                                            <i class="bi bi-play-fill"></i>
                                                        </a>
                                                    @else
                                                        <form action="{{ route('admin.companies.destroy', $company) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                    class="co-action-btn toggle"
                                                                    title="Desactivar empresa"
                                                                    onclick="return window.sysConfirmLink(event, this, '¿Desactivar esta compañía?', { confirmText: 'Sí, desactivar', confirmColor: '#d97706' })">
                                                                <i class="bi bi-pause-fill"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                    <a href="{{ route('admin.company.remove', $company) }}"
                                                       class="co-action-btn delete"
                                                       title="Eliminar permanentemente"
                                                       onclick="return window.sysConfirmLink(event, this, '¿Seguro que deseas eliminar esta compañía y sus datos? Esta acción no se puede deshacer.', { confirmText: 'Sí, eliminar' })">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- VISTA MÓVIL -->
                    <div class="d-block d-md-none co-mobile-list">
                        @foreach ($companies as $company)
                            @php
                                $logoUrl = !empty($company->logo)
                                    ? $company->logom
                                    : env('LOGO_URL' . $company->id, env('LOGO_URL', '/uploads/settings/logo.jpg'));
                                $giro = $company->getGiroInfo();
                            @endphp
                            <div class="co-mobile-item">
                                <div class="d-flex align-items-center justify-content-between mb-2" style="gap: 10px;">
                                    <div class="d-flex align-items-center" style="gap: 10px; min-width: 0;">
                                        <img src="{{ $logoUrl }}" alt="Logo" class="co-logo-thumb">
                                        <div style="min-width: 0;">
                                            <div class="font-weight-bold text-dark text-truncate">{{ $company->name }}</div>
                                            <div class="small text-muted text-truncate">{{ $company->user ? $company->user->email : __('Deleted') }}</div>
                                        </div>
                                    </div>
                                    @if($company->active == 1)
                                        <span class="co-badge st-on">Activa</span>
                                    @else
                                        <span class="co-badge st-off">Inactiva</span>
                                    @endif
                                </div>
                                <div class="d-flex align-items-center justify-content-between flex-wrap" style="gap: 8px;">
                                    <div class="d-flex flex-wrap" style="gap: 6px;">
                                        <span class="co-badge sub"><i class="bi bi-globe2"></i> {{ $company->subdomain ?: 'sin-subdominio' }}</span>
                                        <span class="co-badge {{ $giro['class'] }}"><i class="bi {{ $giro['icon'] }}"></i> {{ $giro['label'] }}</span>
                                    </div>
                                    <div class="d-flex" style="gap: 6px;">
                                        @if($company->user)
                                            <a href="{{ route('admin.companies.loginas', $company) }}" class="btn btn-sm btn-success" style="border-radius: 8px; font-weight: 700;">Entrar</a>
                                        @endif
                                        <a href="{{ route('admin.companies.edit', $company) }}" class="btn btn-sm btn-outline-primary" style="border-radius: 8px; font-weight: 700;">Editar</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 d-flex justify-content-end">
                        {{ $companies->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection