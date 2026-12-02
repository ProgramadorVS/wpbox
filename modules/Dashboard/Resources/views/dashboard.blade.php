@hasrole('admin')
<div class="row">
    <div class="col-xl-4 col-md-6">
        <div class="card card-stats shadow-sm" style="border-radius: 16px; border: 1px solid #e2e8f0;">
            <div class="card-body">
                <div class="row">
                    <div class="col">
                        <h5 class="card-title text-uppercase text-muted mb-0">Compañías Registradas</h5>
                        <span class="h2 font-weight-bold mb-0">{{ $dashboard['total_companies'] ?? 0 }}</span>
                    </div>
                    <div class="col-auto">
                        <div class="icon icon-shape text-white rounded-circle shadow" style="background: linear-gradient(135deg, #00a884, #059669);">
                            <i class="ni ni-shop"></i>
                        </div>
                    </div>
                </div>
                <p class="mt-3 mb-0 text-sm">
                    <span class="text-success font-weight-bold mr-2">
                        <i class="fa fa-check-circle"></i> {{ $dashboard['active_companies'] ?? 0 }} activas
                    </span>
                    <span class="text-muted text-nowrap">
                        · {{ $dashboard['inactive_companies'] ?? 0 }} inactivas (+{{ $dashboard['companies_this_month'] ?? 0 }} este mes)
                    </span>
                </p>
            </div>
        </div>
    </div>
</div>
@endhasrole

@hasrole('admin')
@section('dashboard_content2')
@if (config('settings.admin_companies_enabled', true))
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    .dash-co-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
        overflow: hidden;
    }

    .dash-co-table-wrap {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        background: #ffffff;
    }

    .dash-co-table {
        width: 100%;
        margin-bottom: 0;
        border-collapse: collapse;
    }

    .dash-co-table thead th {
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

    .dash-co-table tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: background-color 0.15s ease;
    }

    .dash-co-table tbody tr:last-child {
        border-bottom: none;
    }

    .dash-co-table tbody tr:hover {
        background-color: #f8fafc;
    }

    .dash-co-table tbody td {
        padding: 12px 14px;
        vertical-align: middle;
        font-size: 0.86rem;
        color: #1e293b;
    }

    .dash-co-logo-thumb {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        object-fit: contain;
        padding: 3px;
        flex-shrink: 0;
    }

    .dash-co-badge {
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

    .dash-co-badge.st-on { background: #ecfdf5; border-color: #a7f3d0; color: #065f46; }
    .dash-co-badge.st-off { background: #fef2f2; border-color: #fecaca; color: #991b1b; }
    .dash-co-badge.sub { background: #eff6ff; border-color: #bfdbfe; color: #1e3a8a; }
    .dash-co-badge.giro-med { background: #f0fdfa; border-color: #99f6e4; color: #0f766e; }
    .dash-co-badge.giro-neg { background: #eef2ff; border-color: #c7d2fe; color: #4338ca; }
    .dash-co-badge.users { background: #fffbeb; border-color: #fde68a; color: #92400e; }
    .dash-co-badge.contacts { background: #f0fdf4; border-color: #bbf7d0; color: #166534; }
    .dash-co-badge.messages { background: #f5f3ff; border-color: #ddd6fe; color: #5b21b6; }

    .dash-co-action-btn {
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

    .dash-co-action-btn:hover { transform: translateY(-1px); }
    .dash-co-action-btn.edit:hover { background: #eff6ff; border-color: #bfdbfe; color: #2563eb; }
    .dash-co-action-btn.login:hover { background: #ecfdf5; border-color: #a7f3d0; color: #059669; }
    .dash-co-action-btn.toggle:hover { background: #fefce8; border-color: #fde047; color: #a16207; }
    .dash-co-action-btn.delete:hover { background: #fef2f2; border-color: #fecaca; color: #dc2626; }

    .dash-co-mobile-list {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        background: #ffffff;
    }

    .dash-co-mobile-item {
        padding: 14px;
        border-bottom: 1px solid #e2e8f0;
    }

    .dash-co-mobile-item:last-child {
        border-bottom: none;
    }
</style>

<div class="row">
    <div class="col-xl-12">
        <div class="dash-co-card">
            <div class="p-3 p-md-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between mb-3" style="gap: 10px;">
                    <div>
                        <h3 class="mb-0" style="font-size: 1.1rem; font-weight: 800; color: #0f172a;">
                            <i class="bi bi-buildings mr-2" style="color: #00a884;"></i>Últimas Compañías
                        </h3>
                        <small class="text-muted">Usuarios, contactos y mensajes por empresa</small>
                    </div>
                    <div class="d-flex flex-wrap" style="gap: 8px;">
                        <a href="{{ route('admin.companies.create') }}"
                           class="btn btn-sm btn-success"
                           style="background-color: #00a884; border-color: #00a884; border-radius: 10px; font-weight: 700; padding: 7px 14px;">
                            <i class="bi bi-plus-lg mr-1"></i> Nueva Compañía
                        </a>
                        <a href="{{ route('admin.companies.index') }}"
                           class="btn btn-sm btn-primary"
                           style="border-radius: 10px; font-weight: 700; padding: 7px 14px;">
                            Ver todo
                        </a>
                    </div>
                </div>

                @if(empty($dashboard['clients']) || count($dashboard['clients']) === 0)
                    <div class="text-center py-4">
                        <i class="bi bi-building-x text-muted" style="font-size: 2rem;"></i>
                        <p class="mt-2 mb-0 text-muted">No hay compañías registradas aún.</p>
                    </div>
                @else
                    <!-- VISTA PC -->
                    <div class="d-none d-md-block dash-co-table-wrap">
                        <div class="table-responsive">
                            <table class="dash-co-table">
                                <thead>
                                    <tr>
                                        <th>Compañía / Subdominio</th>
                                        <th>Propietario / Correo</th>
                                        <th class="text-center">Usuarios</th>
                                        <th class="text-center">Contactos</th>
                                        <th class="text-center">Mensajes</th>
                                        <th>Fecha de Alta</th>
                                        <th class="text-center">Estatus</th>
                                        <th class="text-right">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($dashboard['clients'] as $client)
                                        @if ($client->user)
                                            @php
                                                $logoUrl = !empty($client->logo)
                                                    ? $client->logom
                                                    : env('LOGO_URL' . $client->id, config('settings.logo') ?: env('LOGO_URL', '/uploads/settings/logo.jpg'));
                                                $giro = $client->getGiroInfo();
                                            @endphp
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center" style="gap: 12px;">
                                                        <img src="{{ $logoUrl }}" alt="Logo" class="dash-co-logo-thumb">
                                                        <div>
                                                            <a href="{{ route('admin.companies.edit', $client->id) }}" style="font-weight: 700; color: #0f172a; text-decoration: none;">
                                                                {{ $client->name }}
                                                            </a>
                                                            <div class="mt-1 d-flex flex-wrap align-items-center" style="gap: 5px;">
                                                                <span class="dash-co-badge sub">
                                                                    <i class="bi bi-globe2"></i> {{ $client->subdomain ?: 'sin-subdominio' }}
                                                                </span>
                                                                <span class="dash-co-badge {{ $giro['class'] }}" title="{{ $giro['full_label'] }}">
                                                                    <i class="bi {{ $giro['icon'] }}"></i> {{ $giro['label'] }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="font-weight-bold text-dark">{{ $client->user->name }}</div>
                                                    <div class="small text-muted">
                                                        <i class="bi bi-envelope mr-1"></i>{{ $client->user->email }}
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <span class="dash-co-badge users">
                                                        <i class="bi bi-people-fill"></i> {{ number_format($client->users_count ?? 0) }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="dash-co-badge contacts">
                                                        <i class="bi bi-person-lines-fill"></i> {{ number_format($client->contacts_count ?? 0) }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="dash-co-badge messages">
                                                        <i class="bi bi-chat-dots-fill"></i> {{ number_format($client->messages_count ?? 0) }}
                                                    </span>
                                                </td>
                                                <td class="text-muted small">
                                                    {{ $client->created_at ? $client->created_at->format('d/m/Y h:i A') : 'N/A' }}
                                                </td>
                                                <td class="text-center">
                                                    @if($client->active == 1)
                                                        <span class="dash-co-badge st-on"><i class="bi bi-check-circle-fill"></i> Activa</span>
                                                    @else
                                                        <span class="dash-co-badge st-off"><i class="bi bi-pause-circle-fill"></i> Inactiva</span>
                                                    @endif
                                                </td>
                                                <td class="text-right" style="white-space: nowrap;">
                                                    <div class="d-inline-flex align-items-center" style="gap: 6px;">
                                                        <a href="{{ route('admin.companies.loginas', $client) }}" class="dash-co-action-btn login" title="Entrar como esta empresa">
                                                            <i class="bi bi-box-arrow-in-right"></i>
                                                        </a>
                                                        <a href="{{ route('admin.companies.edit', $client->id) }}" class="dash-co-action-btn edit" title="Editar empresa">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                        @if($client->active == 0)
                                                            <a href="{{ route('admin.company.activate', $client) }}" class="dash-co-action-btn toggle" title="Activar empresa">
                                                                <i class="bi bi-play-fill"></i>
                                                            </a>
                                                        @else
                                                            <form action="{{ route('admin.companies.destroy', $client) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit"
                                                                        class="dash-co-action-btn toggle"
                                                                        title="Desactivar empresa"
                                                                        onclick="return window.sysConfirmLink(event, this, '¿Desactivar esta compañía?', { confirmText: 'Sí, desactivar', confirmColor: '#d97706' })">
                                                                    <i class="bi bi-pause-fill"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                        <a href="{{ route('admin.company.remove', $client) }}"
                                                           class="dash-co-action-btn delete"
                                                           title="Eliminar permanentemente"
                                                           onclick="return window.sysConfirmLink(event, this, '¿Seguro que deseas eliminar esta compañía y sus datos? Esta acción no se puede deshacer.', { confirmText: 'Sí, eliminar' })">
                                                            <i class="bi bi-trash"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- VISTA MÓVIL -->
                    <div class="d-block d-md-none dash-co-mobile-list">
                        @foreach ($dashboard['clients'] as $client)
                            @if ($client->user)
                                @php
                                    $logoUrl = !empty($client->logo)
                                        ? $client->logom
                                        : env('LOGO_URL' . $client->id, config('settings.logo') ?: env('LOGO_URL', '/uploads/settings/logo.jpg'));
                                    $giro = $client->getGiroInfo();
                                @endphp
                                <div class="dash-co-mobile-item">
                                    <div class="d-flex align-items-center justify-content-between mb-2" style="gap: 10px;">
                                        <div class="d-flex align-items-center" style="gap: 10px; min-width: 0;">
                                            <img src="{{ $logoUrl }}" alt="Logo" class="dash-co-logo-thumb">
                                            <div style="min-width: 0;">
                                                <div class="font-weight-bold text-dark text-truncate">{{ $client->name }}</div>
                                                <div class="small text-muted text-truncate">{{ $client->user->email }}</div>
                                            </div>
                                        </div>
                                        @if($client->active == 1)
                                            <span class="dash-co-badge st-on">Activa</span>
                                        @else
                                            <span class="dash-co-badge st-off">Inactiva</span>
                                        @endif
                                    </div>
                                    <div class="d-flex flex-wrap mb-2" style="gap: 6px;">
                                        <span class="dash-co-badge sub"><i class="bi bi-globe2"></i> {{ $client->subdomain ?: 'sin-subdominio' }}</span>
                                        <span class="dash-co-badge {{ $giro['class'] }}"><i class="bi {{ $giro['icon'] }}"></i> {{ $giro['label'] }}</span>
                                        <span class="dash-co-badge users"><i class="bi bi-people-fill"></i> {{ number_format($client->users_count ?? 0) }} usuarios</span>
                                        <span class="dash-co-badge contacts"><i class="bi bi-person-lines-fill"></i> {{ number_format($client->contacts_count ?? 0) }} contactos</span>
                                        <span class="dash-co-badge messages"><i class="bi bi-chat-dots-fill"></i> {{ number_format($client->messages_count ?? 0) }} mensajes</span>
                                    </div>
                                    <div class="d-flex justify-content-end" style="gap: 6px;">
                                        <a href="{{ route('admin.companies.loginas', $client) }}" class="btn btn-sm btn-success" style="border-radius: 8px; font-weight: 700;">Entrar</a>
                                        <a href="{{ route('admin.companies.edit', $client->id) }}" class="btn btn-sm btn-outline-primary" style="border-radius: 8px; font-weight: 700;">Editar</a>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endif
@endsection
@endhasrole