<!-- Columna 3: Vista Previa en Vivo -->
<div class="col-xl-4 mt-2">
    <div class="tpl-card">
        <div class="tpl-card-header">
            <div class="d-flex align-items-center">
                <span class="tpl-step-badge">3</span>
                <h4 class="mb-0 font-weight-bold text-dark">{{ __('Vista Previa WhatsApp') }}</h4>
            </div>
            <span class="badge badge-pill" :class="category === 'UTILITY' ? 'badge-info' : 'badge-warning'">
                @{{ category }}
            </span>
        </div>
        <div class="card-body p-3">
            @include('wpbox::templates.partials.message')

            <div class="mt-4">
                @if ($isDemo)
                    <button type="button" style="opacity:0.8; border-radius: 10px;" @click="showDisabledInDemo()" class="btn btn-primary btn-block py-2 font-weight-bold">
                        {{ __('Guardar Plantilla') }}
                    </button>
                @else
                    <button
                        @click="submitTemplate()"
                        :disabled="isSending || isUploadingMedia"
                        type="button"
                        class="btn btn-block py-2 font-weight-bold text-white shadow-sm"
                        style="background: linear-gradient(135deg, #00a884 0%, #059669 100%); border: none; border-radius: 10px; font-size: 0.95rem;"
                    >
                        <span v-if="!isSending">🚀 {{ __('Enviar y Guardar Plantilla en Meta') }}</span>
                        <span v-else>⏳ {{ __('Enviando a Meta API...') }}</span>
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>