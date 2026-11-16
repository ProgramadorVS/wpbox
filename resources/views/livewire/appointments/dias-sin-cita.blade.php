<div>
    <!-- Cargar Flatpickr para el selector de calendario múltiple -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <div class="row">
        <!-- COLUMNA IZQUIERDA: FORMULARIO Y CALENDARIO -->
        <div class="col-xl-5 mb-4">
            <div class="card shadow">
                <div class="card-header bg-white border-0">
                    <h3 class="mb-0 text-danger">🚫 Registrar Días / Horarios Sin Cita</h3>
                    <small class="text-muted">Bloquea días festivos, vacaciones o congresos por Doctor.</small>
                </div>
                <div class="card-body">
                    @if (session()->has('message'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('message') }}
                            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                        </div>
                    @endif
                    @if (session()->has('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                        </div>
                    @endif

                    <form wire:submit.prevent="guardarDiasSinCita">
                        <!-- 1. Selección de Doctor -->
                        <div class="form-group">
                            <label class="form-control-label">Doctor <span class="text-danger">*</span></label>
                            <select wire:model="doctor_id" class="form-control">
                                <option value="">-- Seleccione Doctor --</option>
                                @foreach($doctores as $doc)
                                    <option value="{{ $doc->id }}">{{ $doc->name }}</option>
                                @endforeach
                            </select>
                            @error('doctor_id') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <!-- 2. Calendario Interactivo Multi-Fecha -->
                        <div class="form-group" wire:ignore>
                            <label class="form-control-label">Selecciona el o los días en el calendario <span class="text-danger">*</span></label>
                            <input type="text" id="flatpickr-fechas" class="form-control bg-white" placeholder="Haz clic en los días a bloquear...">
                            <small class="form-text text-muted">Puedes hacer clic en varios días (ej. jueves, viernes y sábado de un congreso).</small>
                        </div>
                        @error('fechas_seleccionadas') <div class="text-danger small mb-3">{{ $message }}</div> @enderror

                        <!-- 3. Tipo de Bloqueo (Día completo o Turno) -->
                        <div class="form-group">
                            <label class="form-control-label">Horario que se bloqueará</label>
                            <select wire:model.live="tipo_bloqueo" class="form-control">
                                <option value="todo_el_dia">Día Completo (Cerrado todo el día)</option>
                                <option value="manana">Solo Turno Matutino (10:00 a 14:00)</option>
                                <option value="tarde">Solo Turno Vespertino (17:00 a 20:00)</option>
                                <option value="personalizado">Rango de Horas Específico</option>
                            </select>
                        </div>

                        @if($tipo_bloqueo !== 'todo_el_dia')
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="form-control-label">Desde las:</label>
                                        <input type="time" wire:model="hora_inicio" class="form-control">
                                        @error('hora_inicio') <span class="text-danger small">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="form-control-label">Hasta las:</label>
                                        <input type="time" wire:model="hora_fin" class="form-control">
                                        @error('hora_fin') <span class="text-danger small">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- 4. Motivo -->
                        <div class="form-group">
                            <label class="form-control-label">Motivo (Festivo, Congreso, Vacaciones)</label>
                            <input type="text" wire:model="motivo" class="form-control" placeholder="Ej. DÍA FESTIVO / CONGRESO MÉDICO">
                        </div>

                        <!-- 5. ¿Bloquea Vacunas? -->
                        <div class="custom-control custom-checkbox mb-4">
                            <input type="checkbox" class="custom-control-input" id="chkVacunas" wire:model="bloquea_vacunas">
                            <label class="custom-control-label" for="chkVacunas">
                                <strong>Suspender también aplicación de Vacunas</strong> en este día/horario
                            </label>
                        </div>

                        <button type="submit" class="btn btn-danger btn-block">
                            Guardar Día(s) Sin Cita
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- COLUMNA DERECHA: LISTADO DE DÍAS BLOQUEADOS -->
        <div class="col-xl-7">
            <div class="card shadow">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center flex-wrap">
                    <h3 class="mb-0">📅 Próximos Días y Horarios Bloqueados</h3>
                    <div class="d-flex align-items-center mt-2 mt-md-0">
                        <select wire:model.live="filtro_doctor_id" class="form-control form-control-sm mr-2" style="width: 180px;">
                            <option value="">Todos los Doctores</option>
                            @foreach($doctores as $doc)
                                <option value="{{ $doc->id }}">{{ $doc->name }}</option>
                            @endforeach
                        </select>
                        <div class="custom-control custom-checkbox ml-2">
                            <input type="checkbox" class="custom-control-input" id="chkPasados" wire:model.live="mostrar_pasados">
                            <label class="custom-control-label small" for="chkPasados">Ver pasados</label>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th>Fecha</th>
                                <th>Doctor</th>
                                <th>Horario Bloqueado</th>
                                <th>Vacunas</th>
                                <th>Motivo</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($diasBloqueados as $item)
                                @php
                                    \Carbon\Carbon::setLocale('es');
                                    $fechaObj = \Carbon\Carbon::parse($item->fecha);
                                @endphp
                                <tr>
                                    <td>
                                        <span class="font-weight-bold text-dark">
                                            {{ ucfirst($fechaObj->translatedFormat('D j M Y')) }}
                                        </span>
                                    </td>
                                    <td>{{ $item->doctor->name ?? 'N/A' }}</td>
                                    <td>
                                        @if($item->todo_el_dia)
                                            <span class="badge badge-danger">DÍA COMPLETO</span>
                                        @else
                                            <span class="badge badge-warning">
                                                {{ substr($item->hora_inicio, 0, 5) }} a {{ substr($item->hora_fin, 0, 5) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->bloquea_vacunas)
                                            <span class="text-danger small font-weight-bold">🚫 Sin Vacunas</span>
                                        @else
                                            <span class="text-success small font-weight-bold">✅ Sí hay Vacunas</span>
                                        @endif
                                    </td>
                                    <td>{{ $item->motivo }}</td>
                                    <td>
                                        <button wire:click="eliminar({{ $item->id }})"
                                                onclick="return confirm('¿Eliminar este bloqueo? El horario volverá a estar disponible.')"
                                                class="btn btn-sm btn-outline-danger">
                                            Quitar
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        No hay días inhábiles próximos registrados.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="card-footer py-3">
                    {{ $diasBloqueados->links() }}
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/es.js"></script>
    <script>
        document.addEventListener('livewire:initialized', () => {
            const fp = flatpickr("#flatpickr-fechas", {
                mode: "multiple",
                dateFormat: "Y-m-d",
                minDate: "today",
                locale: "es",
                inline: true,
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