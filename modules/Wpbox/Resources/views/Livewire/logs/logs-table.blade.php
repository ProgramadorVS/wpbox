<div wire:navigate.scroll="false">
    <!-- KPIs -->
    <div class="lg-kpi-bar">
        <span class="lg-kpi-chip total">
            <i class="bi bi-journal-text"></i> Registros: {{ $logs->total() }}
        </span>
        <span class="lg-kpi-chip users">
            <i class="bi bi-people-fill"></i> Usuarios únicos: {{ $uniqueUsers }}
        </span>
        <span class="lg-kpi-chip ips">
            <i class="bi bi-hdd-network-fill"></i> IPs distintas: {{ $uniqueIps }}
        </span>
        @if(!$isAdmin && $currentCompanyName)
            <span class="lg-kpi-chip company">
                <i class="bi bi-building"></i> {{ $currentCompanyName }}
            </span>
        @endif
    </div>

    <!-- Tarjeta de Filtros -->
    <div class="lg-filter-card">
        <div class="row align-items-end">
            @if($isAdmin)
                <div class="col-12 col-md-3 mb-2">
                    <label for="lg_company_id" class="lg-filter-label">Compañía</label>
                    <select id="lg_company_id" wire:model.live="companyId" class="form-control lg-select">
                        <option value="">Todas las compañías</option>
                        @foreach($companies as $comp)
                            <option value="{{ $comp->id }}">{{ $comp->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="col-12 {{ $isAdmin ? 'col-md-3' : 'col-md-4' }} mb-2">
                <label for="lg_user_id" class="lg-filter-label">Usuario</label>
                <select id="lg_user_id" wire:model.live="userId" class="form-control lg-select">
                    <option value="">Todos los usuarios</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 {{ $isAdmin ? 'col-md-3' : 'col-md-4' }} mb-2">
                <label for="lg_activity" class="lg-filter-label">Actividad</label>
                <select id="lg_activity" wire:model.live="activity" class="form-control lg-select">
                    <option value="">Todas las actividades</option>
                    @foreach($activities as $act)
                        <option value="{{ $act }}">{{ $act }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 {{ $isAdmin ? 'col-md-3' : 'col-md-4' }} mb-2">
                <label for="lg_search" class="lg-filter-label">Buscar (Usuario, IP o Actividad)</label>
                <input
                    id="lg_search"
                    type="text"
                    wire:model.live.debounce.350ms="search"
                    class="form-control lg-input"
                    placeholder="Ej. 189.203..., login..."
                >
            </div>

            <div class="col-6 col-md-3 mb-2 mb-md-0">
                <label for="lg_date_from" class="lg-filter-label">Desde</label>
                <input id="lg_date_from" type="date" wire:model.live="dateFrom" class="form-control lg-input">
            </div>

            <div class="col-6 col-md-3 mb-2 mb-md-0">
                <label for="lg_date_to" class="lg-filter-label">Hasta</label>
                <input id="lg_date_to" type="date" wire:model.live="dateTo" class="form-control lg-input">
            </div>

            <div class="col-12 col-md-6 d-flex justify-content-md-end align-items-center" style="gap: 8px;">
                <span wire:loading class="small text-muted font-weight-bold">
                    <i class="bi bi-arrow-repeat mr-1"></i>Actualizando...
                </span>
                @if($hasActiveFilters)
                    <button type="button" wire:click="clearFilters" class="btn btn-sm btn-outline-secondary" style="height: 40px; border-radius: 10px; font-weight: 700; padding: 0 14px;">
                        <i class="bi bi-arrow-counterclockwise mr-1"></i> Limpiar filtros
                    </button>
                @endif
            </div>
        </div>
    </div>

    @if($logs->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-shield-check text-muted" style="font-size: 2.5rem;"></i>
            <h4 class="mt-2 mb-1">No se encontraron registros</h4>
            <p class="text-muted small mb-0">Ajusta los filtros de compañía, usuario o fechas para ver resultados.</p>
        </div>
    @else
        <!-- VISTA PC -->
        <div class="d-none d-md-block lg-table-wrap">
            <div class="table-responsive">
                <table class="lg-table">
                    <thead>
                        <tr>
                            <th>Usuario</th>
                            @if($isAdmin)
                                <th>Compañía</th>
                            @endif
                            <th>Dirección IP</th>
                            <th>Actividad</th>
                            <th class="text-right">Fecha y Hora</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logs as $log)
                            @php
                                $userName = $log->user ? $log->user->name : 'Usuario eliminado';
                                $userEmail = $log->user ? $log->user->email : '';
                                $parts = preg_split('/\s+/', trim($userName));
                                $initials = strtoupper(substr($parts[0] ?? 'U', 0, 1) . substr($parts[1] ?? '', 0, 1));
                                $actLower = strtolower((string) $log->actividad);
                                $actClass = str_contains($actLower, 'login') || str_contains($actLower, 'inicio')
                                    ? 'act-login'
                                    : (str_contains($actLower, 'logout') || str_contains($actLower, 'cerr')
                                        ? 'act-logout'
                                        : 'act-other');
                                $formattedDate = $log->last_activity
                                    ? \Carbon\Carbon::parse($log->last_activity)->format('d/m/Y h:i:s A')
                                    : '-';
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center" style="gap: 10px;">
                                        <span class="lg-avatar">{{ $initials }}</span>
                                        <div>
                                            <div class="font-weight-bold text-dark">{{ $userName }}</div>
                                            @if($userEmail)
                                                <div class="small text-muted">{{ $userEmail }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                @if($isAdmin)
                                    <td>
                                        <span class="lg-badge comp">
                                            <i class="bi bi-building"></i>
                                            {{ $log->user ? ($companyNamesByUserId[$log->user->id] ?? 'Sin compañía') : '-' }}
                                        </span>
                                    </td>
                                @endif
                                <td>
                                    <span class="lg-ip-pill">
                                        <i class="bi bi-geo-alt"></i> {{ $log->ip_address ?: 'N/D' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="lg-badge {{ $actClass }}">
                                        {{ $log->actividad ?: 'Sin especificar' }}
                                    </span>
                                </td>
                                <td class="text-right text-muted font-weight-600" style="white-space: nowrap;">
                                    {{ $formattedDate }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- VISTA MÓVIL -->
        <div class="d-block d-md-none lg-mobile-list">
            @foreach($logs as $log)
                @php
                    $userName = $log->user ? $log->user->name : 'Usuario eliminado';
                    $formattedDate = $log->last_activity
                        ? \Carbon\Carbon::parse($log->last_activity)->format('d/m/Y h:i A')
                        : '-';
                @endphp
                <div class="lg-mobile-item">
                    <div class="d-flex justify-content-between align-items-start mb-1" style="gap: 8px;">
                        <div class="font-weight-bold text-dark">{{ $userName }}</div>
                        <span class="small text-muted" style="white-space: nowrap;">{{ $formattedDate }}</span>
                    </div>
                    <div class="d-flex flex-wrap align-items-center" style="gap: 6px;">
                        <span class="lg-badge act-login">{{ $log->actividad ?: 'Actividad' }}</span>
                        <span class="lg-ip-pill"><i class="bi bi-geo-alt"></i> {{ $log->ip_address ?: 'N/D' }}</span>
                        @if($isAdmin && $log->user)
                            <span class="lg-badge comp">{{ $companyNamesByUserId[$log->user->id] ?? 'Sin compañía' }}</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4 d-flex justify-content-end">
            {{ $logs->links() }}
        </div>
    @endif
</div>