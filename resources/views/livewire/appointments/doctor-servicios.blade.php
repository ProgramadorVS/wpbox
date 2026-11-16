<div>
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="row align-items-center">
                        <div class="col">
                            <h3 class="mb-0 text-primary">
                                <i class="ni ni-tag mr-2"></i>Catálogo de Servicios y Precios por Doctor
                            </h3>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Formulario Responsivo -->
                    <div class="p-3 mb-4 rounded bg-secondary">
                        <h6 class="heading-small text-muted mb-3">
                            {{ $editMode ? 'Editar Servicio / Vacuna' : 'Registrar Nuevo Servicio o Vacuna' }}
                        </h6>

                        <div class="row align-items-end">
                            <!-- Doctor -->
                            <div class="col-12 col-md-4 col-lg-3 mb-3 mb-lg-0">
                                <label class="form-control-label small">Doctor</label>
                                <select wire:model.live="doctor_id" class="form-control form-control-alternative">
                                    <option value="">Seleccione Doctor</option>
                                    @foreach($doctors as $doctor)
                                        <option value="{{ $doctor->id }}">{{ $doctor->name }}</option>
                                    @endforeach
                                </select>
                                @error('doctor_id') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                            </div>

                            <!-- Nombre del Servicio -->
                            <div class="col-12 col-md-8 col-lg-4 mb-3 mb-lg-0">
                                <label class="form-control-label small">Nombre del Servicio / Vacuna</label>
                                <input type="text" wire:model="nombre_servicio" class="form-control form-control-alternative" placeholder="Ej. Consulta Normal, Vacuna Alergoide">
                                @error('nombre_servicio') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                            </div>

                            <!-- Precio -->
                            <div class="col-12 col-sm-6 col-md-5 col-lg-2 mb-3 mb-lg-0">
                                <label class="form-control-label small">Precio (MXN)</label>
                                <div class="input-group input-group-alternative">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">$</span>
                                    </div>
                                    <input type="number" step="0.01" min="0" wire:model="precio" class="form-control" placeholder="0.00">
                                </div>
                                @error('precio') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                            </div>

                            <!-- Botones -->
                            <div class="col-12 col-sm-6 col-md-7 col-lg-3">
                                @if($editMode)
                                    <div class="d-flex gap-2">
                                        <button wire:click="update" type="button" class="btn btn-success flex-fill mr-2">
                                            Actualizar
                                        </button>
                                        <button wire:click="cancelEdit" type="button" class="btn btn-outline-secondary flex-fill">
                                            Cancelar
                                        </button>
                                    </div>
                                @else
                                    <button wire:click="store" type="button" class="btn btn-primary btn-block">
                                        <i class="ni ni-fat-add mr-1"></i> Guardar
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Tabla Responsiva (Sin columna Doctor) -->
                    <div class="table-responsive">
                        <table class="table align-items-center table-flush table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th scope="col" style="width: 50px;">#</th>
                                    <th scope="col">Servicio / Vacuna</th>
                                    <th scope="col">Precio</th>
                                    <th scope="col" class="text-center">Disponibilidad</th>
                                    <th scope="col" class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($servicios as $key => $servicio)
                                    <tr>
                                        <td>{{ $servicios->firstItem() + $key }}</td>
                                        <td><strong>{{ $servicio->nombre_servicio }}</strong></td>
                                        <td><strong>${{ number_format($servicio->precio, 2) }}</strong></td>
                                        <td class="text-center">
                                            <button wire:click="toggleActivo({{ $servicio->id }})" 
                                                    type="button"
                                                    class="btn btn-sm {{ $servicio->activo ? 'btn-success' : 'btn-danger' }}">
                                                {{ $servicio->activo ? 'DISPONIBLE' : 'AGOTADO' }}
                                            </button>
                                        </td>
                                        <td class="text-center">
                                            <button wire:click="edit({{ $servicio->id }})" type="button" class="btn btn-sm btn-outline-primary">
                                                Editar
                                            </button>
                                            <button wire:click="delete({{ $servicio->id }})" 
                                                    wire:confirm="¿Seguro que deseas eliminar este servicio?"
                                                    type="button" 
                                                    class="btn btn-sm btn-outline-danger">
                                                Eliminar
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">
                                            No hay servicios registrados para este doctor.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center mt-4">
                        {{ $servicios->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>