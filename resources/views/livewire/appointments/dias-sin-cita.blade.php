<div>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        .dsc-wrap {
            --dsc-primary: #00a884;
            --dsc-danger: #ef4444;
            --dsc-border: #e2e8f0;
        }

        .dsc-card {
            background: #ffffff;
            border: 1px solid var(--dsc-border);
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            overflow: hidden;
            height: 100%;
        }

        .dsc-card-header {
            padding: 16px 20px;
            border-bottom: 1px solid #f1f5f9;
            background: #ffffff;
        }

        .dsc-card-title {
            font-size: 1.05rem;
            font-weight: 800;
            color: #0f172a;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .dsc-card-sub {
            font-size: 0.78rem;
            color: #64748b;
            margin-top: 2px;
        }

        .dsc-label {
            display: block;
            font-size: 0.74rem;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 6px;
        }

        .dsc-input,
        .dsc-select {
            width: 100%;
            height: 42px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 8px 12px;
            font-size: 0.88rem;
            color: #0f172a;
            background: #f8fafc;
            transition: all 0.18s ease;
        }

        .dsc-input:focus,
        .dsc-select:focus {
            background: #ffffff;
            border-color: var(--dsc-primary);
            box-shadow: 0 0 0 3px rgba(0, 168, 132, 0.15);
            outline: none;
        }

        .dsc-cal-box {
            display: flex;
            justify-content: center;
            background: #f8fafc;
            border: 1px solid var(--dsc-border);
            border-radius: 12px;
            padding: 10px;
        }

        .dsc-cal-box .flatpickr-calendar.inline {
            box-shadow: none !important;
            border: none !important;
            background: transparent !important;
            width: 100%;
            max-width: 310px;
        }

        .dsc-cal-box .flatpickr-day.selected,
        .dsc-cal-box .flatpickr-day.selected:hover {
            background: #ef4444 !important;
            border-color: #ef4444 !important;
            color: #ffffff !important;
            font-weight: 700;
        }

        .dsc-switch-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 11px 14px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 10px;
            margin-bottom: 16px;
        }

        .dsc-btn-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: #ffffff !important;
            border: none;
            border-radius: 10px;
            padding: 11px 18px;
            font-size: 0.88rem;
            font-weight: 700;
            width: 100%;
            box-shadow: 0 3px 10px rgba(239, 68, 68, 0.25);
            cursor: pointer;
            transition: all 0.16s ease;
        }

        .dsc-btn-danger:hover {
            filter: brightness(0.95);
            transform: translateY(-1px);
        }

        .dsc-filter-bar {
            background: #f8fafc;
            border-bottom: 1px solid var(--dsc-border);
            padding: 12px 18px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .dsc-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }

        .dsc-table thead th {
            background: #f8fafc;
            color: #475569;
            font-size: 0.71rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 11px 14px;
            border-bottom: 1px solid var(--dsc-border);
            white-space: nowrap;
        }

        .dsc-table tbody td {
            padding: 12px 14px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.84rem;
            color: #1e293b;
            vertical-align: middle;
        }

        .dsc-table tbody tr:last-child td { border-bottom: none; }
        .dsc-table tbody tr:hover { background: #f8fafc; }

        .dsc-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 9px;
            border-radius: 20px;
            font-size: 0.72rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .dsc-chip.full { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
        .dsc-chip.partial { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
        .dsc-chip.vac-no { background: #fef2f2; color: #991b1b; }
        .dsc-chip.vac-si { background: #ecfdf5; color: #065f46; }
        .dsc-chip.rh { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }

        .dsc-del-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid #fecaca;
            background: #ffffff;
            color: #dc2626;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .dsc-del-btn:hover {
            background: #fef2f2;
            transform: translateY(-1px);
        }

        .dsc-mobile-item {
            padding: 13px 16px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
        }

        .dsc-mobile-item:last-child { border-bottom: none; }

        .dsc-conflict-list {
            margin: 8px 0 0 0;
            padding-left: 18px;
            max-height: 190px;
            overflow-y: auto;
            font-size: 0.78rem;
            font-weight: 600;
        }
    </style>

    <div class="dsc-wrap">
        <div class="row">
            <!-- COLUMNA IZQUIERDA: FORMULARIO Y CALENDARIO -->
            <div class="col-xl-5 mb-4">
                <div class="dsc-card">
                    <div class="dsc-card-header">
                        <h3 class="dsc-card-title">
                            <i class="bi bi-calendar-x-fill text-danger"></i>
                            Registrar Días / Horarios Sin Cita
                        </h3>
                        <div class="dsc-card-sub">
                            Bloquea congresos, cirugías o rangos de horas por {{ strtolower($companyLabels['singular'] ?? 'doctor') }}.
                        </div>
                    </div>

                    <div class="p-3 p-md-4">
                        @if (session()->has('message'))
                            <div class="alert alert-success alert-dismissible fade show" style="border-radius: 10px; font-size: 0.84rem;" role="alert">
                                <i class="bi bi-check-circle-fill mr-1"></i> {{ session('message') }}
                                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                            </div>
                        @endif
                        @if (session()->has('error'))
                            <div class="alert alert-danger alert-dismissible fade show" style="border-radius: 10px; font-size: 0.84rem;" role="alert">
                                <div class="font-weight-bold">
                                    <i class="bi bi-exclamation-triangle-fill mr-1"></i> {{ session('error') }}
                                </div>
                                @if (!empty($citasConflicto))
                                    <ul class="dsc-conflict-list">
                                        @foreach (array_slice($citasConflicto, 0, 12) as $c)
                                            <li>{{ $c['resumen'] }}</li>
                                        @endforeach
                                        @if (count($citasConflicto) > 12)
                                            <li>... y {{ count($citasConflicto) - 12 }} cita(s) activa(s) más.</li>
                                        @endif
                                    </ul>
                                @endif
                                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                            </div>
                        @endif

                        <form wire:submit.prevent="guardarDiasSinCita">
                            <!-- 1. Selección de Doctor / Responsable -->
                            <div class="form-group mb-3">
                                <label class="dsc-label">{{ $companyLabels['singular'] ?? 'Doctor' }} <span class="text-danger">*</span></label>
                                <select wire:model.live="doctor_id" class="dsc-select">
                                    @if(count($doctores) > 1)
                                        <option value="">-- Seleccione {{ $companyLabels['singular'] ?? 'Doctor' }} --</option>
                                    @endif
                                    @foreach($doctores as $doc)
                                        <option value="{{ $doc->id }}">{{ $doc->name }}</option>
                                    @endforeach
                                </select>
                                @error('doctor_id') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                            </div>

                            <!-- 2. Calendario Interactivo Multi-Fecha -->
                            <div class="form-group mb-3" wire:ignore>
                                <label class="dsc-label">Selecciona el o los días <span class="text-danger">*</span></label>
                                <input type="text" id="flatpickr-fechas" class="d-none">
                                <div class="dsc-cal-box" id="flatpickr-container"></div>
                                <small class="text-muted d-block mt-1">Puedes seleccionar varios días a la vez (ej. congreso o vacaciones).</small>
                            </div>
                            @error('fechas_seleccionadas') <div class="text-danger small mb-3">{{ $message }}</div> @enderror

                            <!-- 3. Tipo de Bloqueo -->
                            <div class="form-group mb-3">
                                <label class="dsc-label">Horario que se bloqueará</label>
                                <select wire:model.live="tipo_bloqueo" class="dsc-select">
                                    <option value="todo_el_dia">Día Completo (Cerrado todo el día)</option>
                                    <option value="manana">Solo Turno Matutino (Turno 1)</option>
                                    <option value="tarde">Solo Turno Vespertino (Turno 2)</option>
                                    <option value="personalizado">Rango de Horas Específico</option>
                                </select>
                            </div>

                            @if($tipo_bloqueo !== 'todo_el_dia')
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <label class="dsc-label">Desde las</label>
                                        <input type="time" wire:model="hora_inicio" class="dsc-input">
                                        @error('hora_inicio') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-6">
                                        <label class="dsc-label">Hasta las</label>
                                        <input type="time" wire:model="hora_fin" class="dsc-input">
                                        @error('hora_fin') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            @endif

                            <!-- 4. Motivo -->
                            <div class="form-group mb-3">
                                <label class="dsc-label">Motivo</label>
                                <input type="text" wire:model="motivo" class="dsc-input text-uppercase" placeholder="Ej. CONGRESO / CIRUGÍA / JUNTA">
                            </div>

                            <!-- 5. ¿Bloquea Vacunas? (solo si el doctor seleccionado aplica vacunas) -->
                            @if($doctorManejaVacunas)
                                <div class="dsc-switch-box">
                                    <div>
                                        <div class="font-weight-bold text-dark" style="font-size: 0.83rem;">Suspender también Vacunas</div>
                                        <small class="text-muted">Impide agendar vacunas en los días bloqueados</small>
                                    </div>
                                    <div class="custom-control custom-checkbox m-0">
                                        <input type="checkbox" class="custom-control-input" id="chkVacunas" wire:model="bloquea_vacunas">
                                        <label class="custom-control-label" for="chkVacunas"></label>
                                    </div>
                                </div>
                            @endif

                            <button type="submit" class="dsc-btn-danger" wire:loading.attr="disabled">
                                <i class="bi bi-shield-x mr-1"></i> Guardar Día(s) Sin Cita
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- COLUMNA DERECHA: LISTADO DE DÍAS BLOQUEADOS -->
            <div class="col-xl-7 mb-4">
                <div class="dsc-card">
                    <div class="dsc-card-header">
                        <h3 class="dsc-card-title">
                            <i class="bi bi-calendar2-week" style="color: #00a884;"></i>
                            Próximos Días y Horarios Bloqueados
                        </h3>
                        <div class="dsc-card-sub">Fechas no disponibles en agenda ni para el bot de WhatsApp.</div>
                    </div>

                    <div class="dsc-filter-bar">
                        <div style="min-width: 200px; flex: 1; max-width: 280px;">
                            <select wire:model.live="filtro_doctor_id" class="dsc-select" style="height: 36px; font-size: 0.82rem; background: #ffffff;">
                                @if(count($doctores) > 1)
                                    <option value="">Todos ({{ $companyLabels['plural'] ?? 'Doctores' }})</option>
                                @endif
                                @foreach($doctores as $doc)
                                    <option value="{{ $doc->id }}">{{ $doc->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="chkPasados" wire:model.live="mostrar_pasados">
                            <label class="custom-control-label font-weight-bold text-muted" style="font-size: 0.8rem;" for="chkPasados">
                                Mostrar fechas pasadas
                            </label>
                        </div>
                    </div>

                    @if($diasBloqueados->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-calendar-check" style="font-size: 2.4rem; color: #94a3b8;"></i>
                            <p class="mt-2 mb-0 small font-weight-bold">No hay días inhábiles próximos registrados.</p>
                        </div>
                    @else
                        <!-- Tabla PC -->
                        <div class="d-none d-md-block table-responsive">
                            <table class="dsc-table">
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>{{ $companyLabels['singular'] ?? 'Doctor' }}</th>
                                        <th>Horario</th>
                                        @if($mostrarColumnaVacunas)
                                            <th>Vacunas</th>
                                        @endif
                                        <th>Motivo</th>
                                        <th class="text-right">Quitar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($diasBloqueados as $item)
                                        @php
                                            \Carbon\Carbon::setLocale('es');
                                            $fechaObj = \Carbon\Carbon::parse($item->fecha);
                                            $esDesdeAsistencias = ! empty($item->attendance_exception_id);
                                            $itemManejaVacunas = (bool) ($item->doctor?->maneja_vacunas ?? false);
                                        @endphp
                                        <tr>
                                            <td style="white-space: nowrap;">
                                                <span class="font-weight-bold text-dark">
                                                    {{ ucfirst($fechaObj->translatedFormat('D j M Y')) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="font-weight-bold text-dark">
                                                    {{ $item->doctor->siglas ?: ($item->doctor->name ?? 'N/A') }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($item->todo_el_dia)
                                                    <span class="dsc-chip full">Día completo</span>
                                                @else
                                                    <span class="dsc-chip partial">
                                                        <i class="bi bi-clock"></i>
                                                        {{ substr($item->hora_inicio, 0, 5) }} - {{ substr($item->hora_fin, 0, 5) }}
                                                    </span>
                                                @endif
                                            </td>
                                            @if($mostrarColumnaVacunas)
                                                <td>
                                                    @if(! $itemManejaVacunas)
                                                        <span class="small text-muted">No aplica</span>
                                                    @elseif($item->bloquea_vacunas)
                                                        <span class="dsc-chip vac-no">Sin Vacunas</span>
                                                    @else
                                                        <span class="dsc-chip vac-si">Sí Vacunas</span>
                                                    @endif
                                                </td>
                                            @endif
                                            <td>
                                                <span class="small text-muted font-weight-bold">{{ $item->motivo }}</span>
                                            </td>
                                            <td class="text-right" style="white-space: nowrap;">
                                                @if($esDesdeAsistencias)
                                                    <span class="dsc-chip rh" title="Se administra desde Permisos y Vacaciones">
                                                        <i class="bi bi-lock-fill"></i> Desde Asistencias
                                                    </span>
                                                @else
                                                    <button wire:click="eliminar({{ $item->id }})"
                                                            wire:confirm="¿Eliminar este bloqueo? El horario volverá a estar disponible."
                                                            type="button"
                                                            class="dsc-del-btn"
                                                            title="Quitar bloqueo">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Lista Móvil -->
                        <div class="d-block d-md-none">
                            @foreach($diasBloqueados as $item)
                                @php
                                    \Carbon\Carbon::setLocale('es');
                                    $fechaObj = \Carbon\Carbon::parse($item->fecha);
                                    $esDesdeAsistencias = ! empty($item->attendance_exception_id);
                                    $itemManejaVacunas = (bool) ($item->doctor?->maneja_vacunas ?? false);
                                @endphp
                                <div class="dsc-mobile-item">
                                    <div style="min-width: 0; flex: 1;">
                                        <div class="font-weight-bold text-dark" style="font-size: 0.9rem;">
                                            {{ ucfirst($fechaObj->translatedFormat('D j M Y')) }}
                                            · <span class="text-primary">{{ $item->doctor->siglas ?: ($item->doctor->name ?? 'N/A') }}</span>
                                        </div>
                                        <div class="d-flex flex-wrap align-items-center mt-2" style="gap: 6px;">
                                            @if($item->todo_el_dia)
                                                <span class="dsc-chip full">Día completo</span>
                                            @else
                                                <span class="dsc-chip partial">{{ substr($item->hora_inicio, 0, 5) }} - {{ substr($item->hora_fin, 0, 5) }}</span>
                                            @endif
                                            @if($itemManejaVacunas)
                                                @if($item->bloquea_vacunas)
                                                    <span class="dsc-chip vac-no">Sin Vacunas</span>
                                                @else
                                                    <span class="dsc-chip vac-si">Sí Vacunas</span>
                                                @endif
                                            @endif
                                            @if($esDesdeAsistencias)
                                                <span class="dsc-chip rh"><i class="bi bi-lock-fill"></i> Desde Asistencias</span>
                                            @endif
                                        </div>
                                        @if(!empty($item->motivo))
                                            <div class="small text-muted mt-1">{{ $item->motivo }}</div>
                                        @endif
                                    </div>
                                    @if(! $esDesdeAsistencias)
                                        <button wire:click="eliminar({{ $item->id }})"
                                                wire:confirm="¿Eliminar este bloqueo? El horario volverá a estar disponible."
                                                type="button"
                                                class="dsc-del-btn"
                                                title="Quitar bloqueo">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <div class="p-3 d-flex justify-content-center justify-content-md-end border-top">
                            {{ $diasBloqueados->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/es.js"></script>
    <script>
        document.addEventListener('livewire:initialized', () => {
            const container = document.getElementById('flatpickr-container');
            const fp = flatpickr("#flatpickr-fechas", {
                mode: "multiple",
                dateFormat: "Y-m-d",
                minDate: "today",
                locale: "es",
                inline: true,
                appendTo: container || undefined,
                onChange: function(selectedDates, dateStr) {
                    @this.set('fechas_seleccionadas', dateStr);
                }
            });

            Livewire.on('limpiar-calendario', () => {
                fp.clear();
            });
        });
    </script>
</div>