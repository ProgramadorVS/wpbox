@php
    $allSeparators = array_merge($adminSeparators ?? [], $ownerSeparators ?? []);
    $firstSnake = $allSeparators[0]['snake'] ?? null;
@endphp

<div class="row">
    <!-- Columna Izquierda: Navegación por Secciones -->
    <div class="col-xl-3 mb-3">
        <div class="co-apps-sidebar">
            <ul class="nav nav-pills flex-column co-apps-nav" id="co-apps-tablist" role="tablist">
                @if (! empty($adminSeparators))
                    <li class="co-apps-group-label">
                        <span><i class="bi bi-shield-lock-fill text-primary mr-1"></i> Solo Administrador</span>
                    </li>
                    @foreach ($adminSeparators as $separator)
                        <li class="nav-item mb-2">
                            <a
                                class="nav-link @if ($separator['snake'] === $firstSnake) active @endif"
                                id="co-app-tab-{{ $separator['snake'] }}"
                                data-toggle="tab"
                                href="#co-app-pane-{{ $separator['snake'] }}"
                                role="tab"
                                aria-controls="co-app-pane-{{ $separator['snake'] }}"
                                aria-selected="{{ $separator['snake'] === $firstSnake ? 'true' : 'false' }}"
                            >
                                <span>{{ $separator['icon'] }}</span>
                                <span>{{ $separator['name'] }}</span>
                            </a>
                        </li>
                    @endforeach
                @endif

                @if (! empty($ownerSeparators))
                    <li class="co-apps-group-label @if (! empty($adminSeparators)) mt-3 pt-2 border-top @endif">
                        <span><i class="bi bi-person-badge text-success mr-1"></i> Configuración Owner</span>
                    </li>
                    @foreach ($ownerSeparators as $separator)
                        <li class="nav-item mb-2">
                            <a
                                class="nav-link @if ($separator['snake'] === $firstSnake) active @endif"
                                id="co-app-tab-{{ $separator['snake'] }}"
                                data-toggle="tab"
                                href="#co-app-pane-{{ $separator['snake'] }}"
                                role="tab"
                                aria-controls="co-app-pane-{{ $separator['snake'] }}"
                                aria-selected="{{ $separator['snake'] === $firstSnake ? 'true' : 'false' }}"
                            >
                                <span>{{ $separator['icon'] }}</span>
                                <span>{{ $separator['name'] }}</span>
                            </a>
                        </li>
                    @endforeach
                @endif
            </ul>
        </div>
    </div>

    <!-- Columna Derecha: Contenido de la Sección Activa -->
    <div class="col-xl-9">
        <form id="company-apps-form" method="post" autocomplete="off" enctype="multipart/form-data" action="{{ route('admin.company.updateApps', $company) }}">
            @csrf
            @method('put')

            <div class="co-apps-panel">
                <div class="tab-content" id="co-apps-tabcontent">
                    @foreach ($allSeparators as $separator)
                        <div
                            class="tab-pane fade @if ($separator['snake'] === $firstSnake) show active @endif"
                            id="co-app-pane-{{ $separator['snake'] }}"
                            role="tabpanel"
                            aria-labelledby="co-app-tab-{{ $separator['snake'] }}"
                        >
                            @if (auth()->user()->hasRole('admin') && empty($separator['admin_only']))
                                <div class="co-owner-notice">
                                    <i class="bi bi-info-circle-fill" style="font-size: 1rem;"></i>
                                    <span>Sección visible y editable también por el <strong>Propietario (Owner)</strong> de la empresa desde su panel de Apps.</span>
                                </div>
                            @endif

                            @include('partials.fields', ['fields' => $separator['fields']])
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn btn-success px-5" style="background-color: #00a884; border-color: #00a884; border-radius: 10px; font-weight: 700;">
                    <i class="bi bi-check2-circle mr-1"></i> Guardar Configuración
                </button>
            </div>
        </form>
    </div>
</div>