<!-- Botón para cargar mensajes anteriores si existen más de 40 en el historial -->
<div v-if="hasMoreMessages" class="text-center my-2" v-cloak>
    <button
        type="button"
        @click="loadOlderMessages"
        :disabled="loadingOlderMessages"
        class="btn btn-sm shadow-sm"
        style="background: #ffffff; color: #00a884; border-radius: 18px; font-size: 0.76rem; font-weight: 700; padding: 5px 16px; border: 1px solid #cbd5e1;"
    >
        <span v-if="!loadingOlderMessages">🔼 Cargar mensajes anteriores</span>
        <span v-else>⏳ Cargando historial...</span>
    </button>
</div>

<div
    v-for="(message, indexMessage) in renderedMessages"
    :key="message.id || indexMessage"
    class="row mb-2 mx-0"
    :class="[
        { 'justify-content-start': message.is_message_by_contact == 1 },
        { 'justify-content-end': message.is_message_by_contact == 0 }
    ]"
    v-cloak
>
    <!-- Píldora separadora de fecha estilo WhatsApp -->
    <div class="col-12 text-center my-2" v-if="message._showDate">
        <span class="wa-date-pill">@{{ message._dayLabel }}</span>
    </div>

    <!-- Globo de Mensaje con ancho adaptable en móvil y escritorio -->
    <div
        class="col-auto px-1 wa-bubble-col"
        :class="{ 'is-campaign': message.is_campign_messages == 1 }"
    >
        <div
            class="wa-bubble"
            :class="[
                message.is_message_by_contact == 1 ? 'wa-bubble-in' : 'wa-bubble-out'
            ]"
        >
            <!-- Imagen adjunta -->
            <img
                class="mb-2 rounded img-fluid inChatImage"
                style="cursor: pointer;"
                loading="lazy"
                decoding="async"
                v-if="message.header_image"
                :src="message.header_image"
                @click="openMediaUrl(message.header_image)"
            />

            <!-- Documento adjunto -->
            <a
                v-if="message.header_document"
                :href="message.header_document"
                target="_blank"
                rel="noopener noreferrer"
                class="btn btn-sm btn-light border d-flex align-items-center mb-2 text-left"
                style="border-radius: 8px;"
            >
                📄 <span class="ml-2 font-weight-bold">{{ __('Abrir Documento Adjunto') }}</span>
            </a>

            <!-- Ubicación -->
            <a
                v-if="message.header_location"
                :href="message.header_location"
                target="_blank"
                rel="noopener noreferrer"
                class="btn btn-sm btn-light border d-flex align-items-center mb-2 text-left"
                style="border-radius: 8px;"
            >
                📍 <span class="ml-2 font-weight-bold">{{ __('See location') }}</span>
            </a>

            <!-- Video -->
            <div v-if="message.header_video" class="mb-2">
                <video style="max-width: 100%; max-height: 260px; border-radius: 8px;" controls preload="none">
                    <source :src="message.header_video" type="video/mp4">
                </video>
            </div>

            <!-- Audio -->
            <div v-if="message.header_audio" class="mb-1">
                <audio style="max-width: 100%; width: 240px; height: 38px;" controls preload="none">
                    <source :src="message.header_audio" type="audio/mpeg">
                </audio>
            </div>

            <!-- Encabezado de Plantilla -->
            <h5
                v-if="message.header_text"
                class="mb-1 font-weight-bold"
                style="font-size: 0.92rem; color: #111b21;"
            >
                @{{ message.header_text }}
            </h5>

            <!-- Cuerpo del Mensaje -->
            <div
                v-if="message.value"
                v-html="message._formattedHtml"
                style="color: #111b21; word-break: break-word;"
            ></div>

            <!-- Pie de firma (ej. Soy un bot...) -->
            <div
                v-if="message.footer_text"
                class="mt-1 pt-1"
                style="font-size: 0.73rem; color: #667781; border-top: 1px solid rgba(0,0,0,0.06);"
            >
                @{{ message.footer_text }}
            </div>

            <!-- Botones interactivos de plantilla WhatsApp -->
            <div v-if="message._parsedButtons.length > 0" class="mt-2 pt-1 border-top">
                <a
                    v-for="(button, indexButton) in message._parsedButtons"
                    :key="indexButton"
                    :href="button.type == 'URL' ? button.url : (button.name == 'cta_url' ? button.parameters.url : (button.type == 'reply' ? '#' : ''))"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn btn-sm btn-white btn-block text-center font-weight-bold mb-1"
                    style="color: #00a884; background: rgba(255,255,255,0.85); border-radius: 6px; box-shadow: 0 1px 1px rgba(0,0,0,0.05);"
                >
                    @{{ button.text ? button.text : (button.name == 'cta_url' ? button.parameters.display_text : (button.type == 'reply' ? button.reply.title : '')) }}
                </a>
            </div>

            <!-- Hora y Check Real con SVG de alto contraste -->
            <div class="wa-bubble-meta">
                <span>@{{ message._timeHM }}</span>
                <template v-if="message.is_message_by_contact == 0">
                    <!-- Status 4: Leído (Doble palomita AZUL INTENSO #0066ff) -->
                    <span v-if="message.status == 4" class="d-inline-flex align-items-center" title="Leído por el paciente">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="15" viewBox="0 0 24 24" fill="none" stroke="#0066ff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 6 7 17l-5-5"/>
                            <path d="m22 10-7.5 7.5L13 16"/>
                        </svg>
                    </span>

                    <!-- Status 3: Entregado (Doble palomita GRIS OSCURO) -->
                    <span v-else-if="message.status == 3" class="d-inline-flex align-items-center" title="Entregado al dispositivo">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="15" viewBox="0 0 24 24" fill="none" stroke="#667781" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 6 7 17l-5-5"/>
                            <path d="m22 10-7.5 7.5L13 16"/>
                        </svg>
                    </span>

                    <!-- Status 5 o con error: Falló -->
                    <span v-else-if="message.status == 5 || message.error" style="color: #ef4444; font-size: 0.85rem;" title="Error en entrega">⚠️</span>

                    <!-- Status 0, 1 o 2: Enviado (Una sola palomita GRIS OSCURO) -->
                    <span v-else class="d-inline-flex align-items-center" title="Enviado">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#667781" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 6 9 17l-5-5"/>
                        </svg>
                    </span>
                </template>
            </div>
        </div>

        <!-- Alerta de error si falló el envío en Meta API -->
        <div v-if="message.error" class="alert alert-danger py-1 px-2 mt-1 mb-0 text-xs" role="alert" style="border-radius: 6px;">
            <i class="ni ni-bell-55 mr-1"></i> @{{ message.error }}
        </div>
    </div>
</div>