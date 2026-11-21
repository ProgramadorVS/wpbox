<!-- Columna 1: Datos Básicos -->
<div class="col-xl-3 mt-2">
    <div class="tpl-card">
        <div class="tpl-card-header">
            <div class="d-flex align-items-center">
                <span class="tpl-step-badge">1</span>
                <h4 class="mb-0 font-weight-bold text-dark">{{ __('Datos de Plantilla') }}</h4>
            </div>
        </div>
        <div class="card-body p-3">
            <!-- Nombre -->
            <div class="form-group mb-3">
                <label class="text-xs font-weight-bold text-uppercase text-muted mb-1" for="name">{{ __('Nombre (sin espacios)') }}</label>
                <input v-model="template_name" type="text" name="name" id="name" class="form-control tpl-input" placeholder="ej. contacto_seguimiento_cita" required>
                <small class="text-muted text-xs">Solo minúsculas, números y guion bajo (_).</small>
            </div>

            <!-- Categoría -->
            <div class="form-group mb-3">
                <label class="text-xs font-weight-bold text-uppercase text-muted mb-1" for="category">{{ __('Categoría Meta') }}</label>
                <select v-model="category" name="category" id="category" class="form-control tpl-input">
                    <option value="UTILITY">🛠️ {{ __('Utilidad (Transaccional / Citas)') }}</option>
                    <option value="MARKETING">📢 {{ __('Marketing (Promociones)') }}</option>
                </select>
            </div>

            <!-- Interruptor para impedir que Meta la cambie sola a Marketing -->
            <div class="tpl-subbox mb-3">
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="allowCatChange" v-model="allowCategoryChange">
                    <label class="custom-control-label text-xs font-weight-bold text-dark" for="allowCatChange" style="cursor: pointer;">
                        Permitir a Meta cambiar la categoría automáticamente
                    </label>
                </div>
                <small class="d-block text-muted mt-1" style="font-size: 0.72rem; line-height: 1.35;">
                    <strong class="text-success" v-if="!allowCategoryChange">🔒 Bloqueado (Recomendado):</strong>
                    <span v-if="!allowCategoryChange">Se envía <code>allow_category_change: false</code> para obligar a Meta a evaluarla como <strong>@{{ category }}</strong> y evitar que la pase a Marketing silenciosamente.</span>
                    <span v-else class="text-warning">⚠️ Si activas esto, Meta puede reclasificar tu plantilla a Marketing al instante.</span>
                </small>
            </div>

            <!-- Tip de aprobación Utility -->
            <div v-if="category === 'UTILITY'" class="tpl-tip-box mb-3">
                <strong>💡 Regla de Meta para Utilidad:</strong>
                <div class="mt-1">
                    No envíes solo <em>"Hola"</em>. Menciona siempre un <strong>seguimiento de cita, solicitud o atención en el consultorio</strong> para que Meta la apruebe como <strong>UTILITY</strong>.
                </div>
                <button type="button" @click="applySuggestedUtilityText()" class="btn btn-sm btn-primary mt-2 btn-block" style="border-radius: 7px; font-size: 0.73rem;">
                    ✨ Insertar texto de saludo UTILITY aprobado
                </button>
            </div>

            <!-- Idioma -->
            <div class="form-group mb-1">
                <label class="text-xs font-weight-bold text-uppercase text-muted mb-1" for="language">{{ __('Idioma') }}</label>
                <select v-model="language" name="language" id="language" class="form-control tpl-input">
                    @php
                        if (!empty($languages)) {
                            foreach ($languages as $language) {
                                echo '<option value="' . e($language[1]) . '">' . e($language[0]) . '</option>';
                            }
                        }
                    @endphp
                </select>
            </div>
        </div>
    </div>
</div>