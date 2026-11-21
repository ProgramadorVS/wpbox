<!-- Columna 2: Configuración del Mensaje -->
<div class="col-xl-5 mt-2">
    <div class="tpl-card">
        <div class="tpl-card-header">
            <div class="d-flex align-items-center">
                <span class="tpl-step-badge">2</span>
                <h4 class="mb-0 font-weight-bold text-dark">{{ __('Configuración del Mensaje') }}</h4>
            </div>
        </div>
        <div class="card-body p-3">
            <!-- Encabezado -->
            <div class="form-group mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="text-xs font-weight-bold text-uppercase text-muted mb-0" for="header">{{ __('Tipo de Encabezado') }}</label>
                    <span class="badge badge-light border text-muted">{{ __('Opcional') }}</span>
                </div>
                <select name="header" id="header" class="form-control tpl-input" v-model="headerType">
                    <option value="none">{{ __('Ninguno') }}</option>
                    <option value="text">📝 {{ __('Texto') }}</option>
                    <option value="image">🖼️ {{ __('Imagen') }}</option>
                    <option value="video">🎬 {{ __('Video') }}</option>
                    <option value="pdf">📄 {{ __('Documento PDF') }}</option>
                </select>
            </div>

            <!-- Encabezado de Texto -->
            <div v-if="headerType=='text'" class="tpl-subbox mb-3">
                <label class="text-xs font-weight-bold text-dark" for="header_text">{{ __('Texto del Encabezado') }}</label>
                <div class="input-group">
                    <input v-model="headerText" type="text" name="header_text" id="header_text" class="form-control tpl-input" placeholder="{{ __('Ej. Aviso de Cita Médica') }}">
                    <div class="input-group-append">
                        <button type="button" class="btn btn-outline-primary btn-sm font-weight-bold" @click="addHeaderVariable()">+ @{{ '{' }}{1}@{{ '}' }}</button>
                    </div>
                </div>
                <div class="mt-2" v-if="headervariableAdded">
                    <label class="text-xs font-weight-bold text-muted mb-1">{{ __('Ejemplo para la variable del encabezado:') }}</label>
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text">@{{ '{' }}{1}@{{ '}' }}</span>
                        </div>
                        <input v-model="headerExampleVariable" type="text" class="form-control" placeholder="{{ __('Ej. Juan Pérez') }}">
                    </div>
                </div>
            </div>

            <!-- Encabezado de Imagen -->
            <div v-if="headerType=='image'" class="tpl-subbox mb-3">
                <label class="text-xs font-weight-bold text-dark" for="header_image">{{ __('Subir Imagen de Ejemplo') }}</label>
                <input @change="handleImageUpload" type="file" accept="image/*" name="header_image" id="header_image" class="form-control tpl-input">
                <small v-if="isUploadingMedia" class="text-primary font-weight-bold d-block mt-1">⏳ Subiendo archivo a Meta...</small>
            </div>

            <!-- Encabezado de Video -->
            <div v-if="headerType=='video'" class="tpl-subbox mb-3">
                <label class="text-xs font-weight-bold text-dark" for="header_video">{{ __('Subir Video de Ejemplo') }}</label>
                <input @change="handleVideoUpload" type="file" accept="video/*" name="header_video" id="header_video" class="form-control tpl-input">
                <small v-if="isUploadingMedia" class="text-primary font-weight-bold d-block mt-1">⏳ Subiendo video a Meta...</small>
            </div>

            <!-- Encabezado de PDF (Corregido con @change="handlePdfUpload") -->
            <div v-if="headerType=='pdf'" class="tpl-subbox mb-3">
                <label class="text-xs font-weight-bold text-dark" for="header_pdf">{{ __('Subir PDF de Ejemplo') }}</label>
                <input @change="handlePdfUpload" type="file" accept="application/pdf" name="header_pdf" id="header_pdf" class="form-control tpl-input">
                <small v-if="isUploadingMedia" class="text-primary font-weight-bold d-block mt-1">⏳ Subiendo PDF a Meta...</small>
            </div>

            <hr class="my-3" />

            <!-- Cuerpo del Mensaje -->
            <div class="form-group mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="text-xs font-weight-bold text-uppercase text-muted mb-0" for="body">{{ __('Contenido del Mensaje') }}</label>
                    <span class="badge badge-success">{{ __('Requerido') }}</span>
                </div>
                <textarea rows="5" v-model="bodyText" name="body" id="body" class="form-control tpl-input" placeholder="{{ __('Escribe aquí el cuerpo de la plantilla...') }}"></textarea>

                <div class="d-flex justify-content-between align-items-center flex-wrap mt-2">
                    <small class="text-muted text-xs">Caracteres: <strong>@{{ bodyText.length }}</strong> / 1024</small>
                    <div>
                        <button @click="addBold()" class="btn btn-light border btn-sm mx-1" type="button" title="Negrita">
                            <strong>B</strong>
                        </button>
                        <button @click="addItalic()" class="btn btn-light border btn-sm mx-1" type="button" title="Cursiva">
                            <em>I</em>
                        </button>
                        <button @click="addCode()" class="btn btn-light border btn-sm mx-1" type="button" title="Código">
                            <code>&lt;&gt;</code>
                        </button>
                        <button @click="addVariable()" class="btn btn-outline-primary btn-sm ml-1 font-weight-bold" type="button">
                            + {{ __('Variable') }}
                        </button>
                    </div>
                </div>

                <div class="mt-3 tpl-subbox" v-if="bodyVariables">
                    <label class="text-xs font-weight-bold text-dark mb-1">{{ __('Ejemplos obligatorios para Meta (uno por variable):') }}</label>
                    <div v-for="(v, index) in bodyVariables" :key="index" class="input-group input-group-sm mb-2">
                        <div class="input-group-prepend">
                            <span class="input-group-text font-weight-bold">@{{ v }}</span>
                        </div>
                        <input v-model="bodyExampleVariable[index]" type="text" class="form-control" placeholder="{{ __('Escribe un valor de ejemplo (ej. María, 10:30 AM)') }}">
                    </div>
                </div>
            </div>

            <hr class="my-3" />

            <!-- Pie de página (Footer) -->
            <div class="form-group mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="text-xs font-weight-bold text-uppercase text-muted mb-0" for="footer">{{ __('Pie de Mensaje (Footer)') }}</label>
                    <span class="badge badge-light border text-muted">{{ __('Opcional') }}</span>
                </div>
                <input v-model="footerText" type="text" name="footer" id="footer" class="form-control tpl-input" maxlength="60" placeholder="{{ __('Ej. Centro Integral de Asma y Alergia ALEVER') }}">
            </div>

            <hr class="my-3" />

            <!-- Botones de Respuesta Rápida -->
            <div class="form-group mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <label class="text-xs font-weight-bold text-uppercase text-muted mb-0">{{ __('Botones de Respuesta Rápida') }}</label>
                        <small class="d-block text-muted text-xs">{{ __('Para que el paciente responda con un toque') }}</small>
                    </div>
                    <button @click="addQuickReply()" :disabled="quickReplies.length >= 3" class="btn btn-outline-primary btn-sm font-weight-bold" type="button">
                        + {{ __('Agregar Botón') }}
                    </button>
                </div>

                <div class="tpl-subbox" v-if="quickReplies.length > 0">
                    <div v-for="(v, index) in quickReplies" :key="index" class="d-flex align-items-center mb-2">
                        <input v-model="quickReplies[index]" type="text" maxlength="25" class="form-control tpl-input mr-2" placeholder="{{ __('Texto del botón (máx 25 caracteres)') }}">
                        <button type="button" class="btn btn-outline-danger btn-sm" @click="deleteQuickReply(index)">✕</button>
                    </div>
                </div>
            </div>

            <hr class="my-3" />

            <!-- Botones de Acción (URL, Teléfono, Copiar) -->
            <div class="form-group mb-1">
                <label class="text-xs font-weight-bold text-uppercase text-muted mb-2 d-block">{{ __('Botones de Acción (CTA)') }}</label>
                <div class="d-flex flex-wrap" style="gap: 6px;">
                    <button :disabled="vistiWebsite.length > 1" @click="addVisitWebsite()" class="btn btn-outline-primary btn-sm" type="button">
                        🌐 {{ __('Sitio Web') }}
                    </button>
                    <button v-if="!hasPhone" @click="addCallPhone()" class="btn btn-outline-primary btn-sm" type="button">
                        📞 {{ __('Llamar Teléfono') }}
                    </button>
                    <button v-if="hasPhone" @click="deletePhone()" class="btn btn-outline-danger btn-sm" type="button">
                        ✕ {{ __('Quitar Teléfono') }}
                    </button>
                    <button v-if="!copyOfferCode" @click="addCopyOfferCode()" class="btn btn-outline-primary btn-sm" type="button">
                        📋 {{ __('Copiar Código') }}
                    </button>
                    <button v-if="copyOfferCode" @click="deleteCopyOfferCode()" class="btn btn-outline-danger btn-sm" type="button">
                        ✕ {{ __('Quitar Código') }}
                    </button>
                </div>

                <!-- Sitio Web -->
                <div class="mt-2 tpl-subbox" v-if="vistiWebsite.length > 0">
                    <label class="text-xs font-weight-bold text-dark">{{ __('Enlaces a Sitio Web') }}</label>
                    <div v-for="(v, index) in vistiWebsite" :key="index" class="row g-2 align-items-center mb-2">
                        <div class="col-4 pr-1">
                            <input v-model="vistiWebsite[index]['title']" type="text" class="form-control tpl-input" placeholder="{{ __('Texto botón') }}">
                        </div>
                        <div class="col-7 px-1">
                            <input v-model="vistiWebsite[index]['url']" type="text" class="form-control tpl-input" placeholder="https://...">
                        </div>
                        <div class="col-1 pl-1 text-right">
                            <button type="button" class="btn btn-outline-danger btn-sm" @click="deleteVisitWebsite(index)">✕</button>
                        </div>
                    </div>
                </div>

                <!-- Llamar Teléfono -->
                <div class="mt-2 tpl-subbox" v-if="hasPhone">
                    <label class="text-xs font-weight-bold text-dark">{{ __('Botón de Llamada') }}</label>
                    <input v-model="callPhoneButtonText" type="text" class="form-control tpl-input mb-2" placeholder="{{ __('Nombre del Botón (ej. Llamar a Clínica)') }}">
                    <div class="row">
                        <div class="col-4 pr-1">
                            <input v-model="dialCode" type="text" class="form-control tpl-input" placeholder="+52">
                        </div>
                        <div class="col-8 pl-1">
                            <input v-model="phoneNumber" type="text" class="form-control tpl-input" placeholder="{{ __('Número (10 dígitos)') }}">
                        </div>
                    </div>
                </div>

                <!-- Copiar código -->
                <div class="mt-2 tpl-subbox" v-if="copyOfferCode">
                    <label class="text-xs font-weight-bold text-dark">{{ __('Código de Ejemplo a Copiar') }}</label>
                    <input v-model="offerCode" type="text" class="form-control tpl-input" placeholder="{{ __('Ej. CITA2026') }}">
                </div>
            </div>
        </div>
    </div>
</div>