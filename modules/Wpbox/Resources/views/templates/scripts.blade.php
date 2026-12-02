<script>
    "use strict";
    var templateManager = null;

    window.onload = function () {
        Vue.config.devtools = true;

        templateManager = new Vue({
            el: '#template_creator',
            data: {
                template_name: "",
                category: "UTILITY",
                allowCategoryChange: false,
                language: "es_MX",
                headerType: "none",
                headerHandle: "",
                headerImage: "",
                headerVideo: "",
                headerPdf: "",
                headerText: "",
                headerExampleVariable: "",
                bodyText: "",
                bodyExampleVariable: [],
                footerText: "",
                quickReplies: [],
                vistiWebsite: [],
                hasPhone: false,
                dialCode: "",
                phoneNumber: "",
                callPhoneButtonText: "",
                copyOfferCode: false,
                offerCode: "",
                isSending: false,
                isUploadingMedia: false,
                metaError: ""
            },
            watch: {
                template_name: function (newVal) {
                    this.template_name = newVal
                        .replace(/\s/g, '_')
                        .replace(/-/g, '_')
                        .toLowerCase()
                        .replace(/[^a-z0-9_]/g, '');
                }
            },
            methods: {
                applySuggestedUtilityText: function () {
                    if (!this.template_name) {
                        this.template_name = "aviso_seguimiento_cita";
                    }
                    this.bodyText = "Hola, le contactamos del consultorio médico respecto al seguimiento de su cita y atención médica. Por favor responda a este mensaje para brindarle la información correspondiente.";
                    this.footerText = "Consultorio Médico ALEVER";
                },
                addHeaderVariable: function () {
                    if (!this.headervariableAdded) {
                        this.headerText += ' \{\{1\}\}';
                    }
                },
                addBold: function () {
                    this.bodyText += '*TEXTO*';
                },
                addItalic: function () {
                    this.bodyText += '_TEXTO_';
                },
                addCode: function () {
                    this.bodyText += '```TEXTO```';
                },
                addVariable: function () {
                    let nextVariable = this.bodyText.match(/\{\{[0-9]+\}\}/g);
                    if (nextVariable) {
                        nextVariable = parseInt(nextVariable.pop().replace(/\{|\}/g, '')) + 1;
                    } else {
                        nextVariable = 1;
                    }
                    this.bodyText += '\{\{' + nextVariable + '\}\}';
                },
                addQuickReply: function () {
                    if (this.quickReplies.length < 3) {
                        this.quickReplies.push("");
                    }
                },
                deleteQuickReply: function (index) {
                    this.quickReplies.splice(index, 1);
                },
                addVisitWebsite: function () {
                    if (this.vistiWebsite.length >= 2) {
                        return;
                    }
                    this.vistiWebsite.push({ title: "", url: "" });
                },
                deleteVisitWebsite: function (index) {
                    this.vistiWebsite.splice(index, 1);
                },
                addCallPhone: function () {
                    this.hasPhone = true;
                },
                deletePhone: function () {
                    this.hasPhone = false;
                },
                addCopyOfferCode: function () {
                    this.copyOfferCode = true;
                },
                deleteCopyOfferCode: function () {
                    this.copyOfferCode = false;
                },
                handleImageUpload: function (event) {
                    if (!event.target.files[0]) return;
                    this.isUploadingMedia = true;
                    const formData = new FormData();
                    formData.append('imageupload', event.target.files[0]);
                    axios.post('/templates/upload-image', formData, {
                        headers: { 'Content-Type': 'multipart/form-data' }
                    }).then(response => {
                        if (response.data.status == 'success') {
                            this.headerImage = response.data.url;
                            this.headerHandle = response.data.handle;
                        } else {
                            this.metaError = response.data.response || 'Error al subir la imagen a Meta.';
                        }
                    }).catch(() => {
                        this.metaError = 'Error de red al subir la imagen.';
                    }).finally(() => {
                        this.isUploadingMedia = false;
                    });
                },
                handleVideoUpload: function (event) {
                    if (!event.target.files[0]) return;
                    this.isUploadingMedia = true;
                    const formData = new FormData();
                    formData.append('videoupload', event.target.files[0]);
                    axios.post('/templates/upload-video', formData, {
                        headers: { 'Content-Type': 'multipart/form-data' }
                    }).then(response => {
                        if (response.data.status == 'success') {
                            this.headerVideo = response.data.url;
                            this.headerHandle = response.data.handle;
                        } else {
                            this.metaError = response.data.response || 'Error al subir el video a Meta.';
                        }
                    }).catch(() => {
                        this.metaError = 'Error de red al subir el video.';
                    }).finally(() => {
                        this.isUploadingMedia = false;
                    });
                },
                handlePdfUpload: function (event) {
                    if (!event.target.files[0]) return;
                    this.isUploadingMedia = true;
                    const formData = new FormData();
                    formData.append('pdfupload', event.target.files[0]);
                    axios.post('/templates/upload-pdf', formData, {
                        headers: { 'Content-Type': 'multipart/form-data' }
                    }).then(response => {
                        if (response.data.status == 'success') {
                            this.headerPdf = response.data.url;
                            this.headerHandle = response.data.handle;
                        } else {
                            this.metaError = response.data.response || 'Error al subir el PDF a Meta.';
                        }
                    }).catch(() => {
                        this.metaError = 'Error de red al subir el PDF.';
                    }).finally(() => {
                        this.isUploadingMedia = false;
                    });
                },
                showDisabledInDemo: function () {
                    window.sysAlert('Esta función está deshabilitada en modo demo.', 'warning');
                },
                submitTemplate: function () {
                    this.metaError = "";

                    if (!this.template_name || !this.bodyText.trim()) {
                        this.metaError = "Por favor ingresa el nombre de la plantilla y el contenido del mensaje.";
                        return;
                    }

                    if (!this.isSending) {
                        this.isSending = true;
                        var metaTemplate = {
                            "name": this.template_name,
                            "category": this.category,
                            "language": this.language,
                            "allow_category_change": Boolean(this.allowCategoryChange)
                        };

                        var components = [];

                        var bodyComponent = {
                            "type": "BODY",
                            "text": this.bodyText
                        };
                        components.push(bodyComponent);

                        if (this.bodyVariables) {
                            bodyComponent.example = {
                                "body_text": [this.bodyExampleVariable]
                            };
                        }

                        if (this.headerType == 'text') {
                            var headerComponent = {
                                "type": "HEADER",
                                "format": "TEXT",
                                "text": this.headerText
                            };
                            if (this.headerExampleVariable) {
                                headerComponent.example = {
                                    "header_text": [this.headerExampleVariable]
                                };
                            }
                            components.push(headerComponent);
                        } else if (this.headerType == 'image') {
                            components.push({
                                "type": "HEADER",
                                "format": "IMAGE",
                                "example": { "header_handle": [this.headerHandle] }
                            });
                        } else if (this.headerType == 'video') {
                            components.push({
                                "type": "HEADER",
                                "format": "VIDEO",
                                "example": { "header_handle": [this.headerHandle] }
                            });
                        } else if (this.headerType == 'pdf') {
                            components.push({
                                "type": "HEADER",
                                "format": "DOCUMENT",
                                "example": { "header_handle": [this.headerHandle] }
                            });
                        }

                        if (this.footerText.length > 0) {
                            components.push({
                                "type": "FOOTER",
                                "text": this.footerText
                            });
                        }

                        var buttonsComponent = {
                            "type": "BUTTONS",
                            "buttons": []
                        };

                        if (this.quickReplies.length > 0) {
                            this.quickReplies.forEach(function (reply) {
                                if (reply && reply.trim()) {
                                    buttonsComponent.buttons.push({
                                        "type": "QUICK_REPLY",
                                        "text": reply.trim()
                                    });
                                }
                            });
                        }

                        if (this.vistiWebsite.length > 0) {
                            this.vistiWebsite.forEach(function (website) {
                                if (website.title && website.url) {
                                    buttonsComponent.buttons.push({
                                        "type": "URL",
                                        "text": website.title,
                                        "url": website.url
                                    });
                                }
                            });
                        }

                        if (this.hasPhone) {
                            buttonsComponent.buttons.push({
                                "type": "PHONE_NUMBER",
                                "text": this.callPhoneButtonText,
                                "phone_number": this.dialCode + this.phoneNumber
                            });
                        }

                        if (this.copyOfferCode) {
                            buttonsComponent.buttons.push({
                                "type": "COPY_CODE",
                                "example": this.offerCode
                            });
                        }

                        if (buttonsComponent.buttons.length > 0) {
                            components.push(buttonsComponent);
                        }

                        metaTemplate.components = components;

                        var self = this;
                        axios.post('/templates/submit', metaTemplate)
                            .then(function (response) {
                                if (response.data.status == "success") {
                                    window.location.href = '/templates?ok=1&refresh=yes';
                                } else {
                                    self.isSending = false;
                                    var fbErr = response.data?.response?.content?.error;
                                    self.metaError = fbErr
                                        ? (fbErr.error_user_title ? fbErr.error_user_title + ': ' : '') + (fbErr.error_user_msg || fbErr.message)
                                        : 'Meta rechazó la plantilla. Verifica que el texto cumpla con la categoría seleccionada.';
                                }
                            })
                            .catch(function (error) {
                                self.isSending = false;
                                self.metaError = error.response?.data?.message || 'Error de conexión al enviar la plantilla.';
                            });
                    }
                }
            },
            computed: {
                headervariableAdded: function () {
                    return this.headerText.indexOf('\{\{1\}\}') > -1 && this.headerType == 'text';
                },
                bodyVariables: function () {
                    return this.bodyText.match(/\{\{[0-9]+\}\}/g);
                },
                bodyReplacedWithExample: function () {
                    let bodyText = this.bodyText;
                    if (this.bodyExampleVariable) {
                        this.bodyExampleVariable.forEach(function (example, index) {
                            if (example) {
                                bodyText = bodyText.replace('\{\{' + (index + 1) + '\}\}', example);
                            }
                        });
                    }
                    return bodyText;
                },
                headerReplacedWithExample: function () {
                    let headerText = this.headerText;
                    if (this.headerExampleVariable) {
                        headerText = headerText.replace('\{\{1\}\}', this.headerExampleVariable);
                    }
                    return headerText;
                }
            }
        });
    };
</script>