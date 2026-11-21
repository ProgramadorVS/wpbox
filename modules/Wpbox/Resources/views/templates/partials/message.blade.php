<div class="wa-phone-mockup">
    <!-- Barra superior del teléfono -->
    <div class="wa-phone-header">
        <div class="wa-phone-avatar">A</div>
        <div>
            <div style="font-weight: 700; font-size: 0.88rem; line-height: 1.1;">Consultorio ALEVER</div>
            <div style="font-size: 0.7rem; opacity: 0.85;">Cuenta de empresa oficial</div>
        </div>
    </div>

    <!-- Lienzo del chat -->
    <div class="wa-phone-screen">
        <div class="wa-preview-bubble">
            <!-- Imagen -->
            <img v-if="headerType=='image' && headerImage" :src="headerImage" class="img-fluid rounded mb-2" style="max-height: 180px; width: 100%; object-fit: cover;">

            <!-- Video -->
            <video v-if="headerType=='video' && headerVideo.length > 4" width="100%" height="160" controls class="rounded mb-2">
                <source :src="headerVideo" type="video/mp4">
            </video>

            <!-- PDF -->
            <div v-if="headerType=='pdf'" class="p-2 mb-2 rounded d-flex align-items-center" style="background: #f1f5f9; border: 1px solid #cbd5e1;">
                <span style="font-size: 1.4rem;">📄</span>
                <span class="ml-2 font-weight-bold text-xs text-dark">Documento_Adjunto.pdf</span>
            </div>

            <!-- Encabezado Texto -->
            <div v-if="headerType=='text' && headerText" class="font-weight-bold mb-1" style="font-size: 0.92rem; color: #0f172a;">
                @{{ headerReplacedWithExample }}
            </div>

            <!-- Cuerpo del Mensaje -->
            <div style="white-space: pre-line; color: #111b21;">@{{ bodyReplacedWithExample || 'Escribe el contenido del mensaje para previsualizarlo aquí...' }}</div>

            <!-- Footer y Hora -->
            <div class="d-flex justify-content-between align-items-center mt-2 pt-1" style="border-top: 1px solid rgba(0,0,0,0.05);">
                <span class="text-muted" style="font-size: 0.72rem;">@{{ footerText }}</span>
                <span class="text-muted" style="font-size: 0.68rem;">12:00 ✓✓</span>
            </div>
        </div>

        <!-- Botones Quick Reply -->
        <div v-for="(v, index) in quickReplies" :key="'qr-'+index" class="wa-preview-btn">
            ↩️ <span>@{{ quickReplies[index] || 'Botón de respuesta' }}</span>
        </div>

        <!-- Botones URL -->
        <div v-for="(vw, index) in vistiWebsite" :key="'url-'+index" class="wa-preview-btn">
            🔗 <span>@{{ vistiWebsite[index].title || 'Visitar sitio web' }}</span>
        </div>

        <!-- Botón Teléfono -->
        <div v-if="hasPhone" class="wa-preview-btn">
            📞 <span>@{{ callPhoneButtonText || 'Llamar' }}</span>
        </div>

        <!-- Botón Copiar -->
        <div v-if="copyOfferCode" class="wa-preview-btn">
            📋 <span>{{ __('Copiar código') }}</span>
        </div>
    </div>
</div>