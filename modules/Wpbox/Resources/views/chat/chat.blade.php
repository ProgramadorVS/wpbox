<div class="d-flex flex-column flex-grow-1 overflow-hidden" style="height: calc(100% - 62px);" v-cloak>
    <!-- Cabecera compacta moderna tipo WhatsApp Web + Controles Clínicos -->
    <div class="wa-chat-header" id="theChatHeader">
        <!-- Nivel 1: Datos globales del hilo (Teléfono, Bot y Agente) -->
        <div class="d-flex flex-wrap justify-content-between align-items-center">
            <div class="d-flex align-items-center mb-2 mb-lg-0">
                <button
                    @click="showConversations"
                    v-if="mobileChat"
                    class="btn btn-sm btn-light mr-2 p-1"
                    title="Volver a conversaciones"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="#00a884" style="width: 22px; height: 22px;" viewBox="0 0 24 24">
                        <path fill-rule="evenodd" d="M9.53 2.47a.75.75 0 010 1.06L4.81 8.25H15a6.75 6.75 0 010 13.5h-3a.75.75 0 010-1.5h3a5.25 5.25 0 100-10.5H4.81l4.72 4.72a.75.75 0 11-1.06 1.06l-6-6a.75.75 0 010-1.06l6-6a.75.75 0 011.06 0z" clip-rule="evenodd" />
                    </svg>
                </button>

                <div class="position-relative mr-3">
                    <div
                        v-if="activeChat && (activeChat.display_name || activeChat.name) && (!activeChat.avatar)"
                        class="avatar avatar-content rounded-circle d-flex align-items-center justify-content-center text-white font-weight-bold"
                        :style="activeChat.is_inactive_only
                            ? 'width: 42px; height: 42px; background: #dc2626; font-size: 1rem;'
                            : 'width: 42px; height: 42px; background: #00a884; font-size: 1rem;'"
                    >
                        @{{ (activeChat.display_name || activeChat.name)[0] }}
                    </div>
                    <img
                        v-if="activeChat && activeChat.avatar"
                        alt=""
                        :src="activeChat.avatar"
                        class="avatar rounded-circle"
                        style="width: 42px; height: 42px; object-fit: cover;"
                    />
                </div>

                <div>
                    <div class="d-flex align-items-center flex-wrap">
                        <h5 class="mb-0 mr-2 font-weight-bold" style="color: #111b21; font-size: 0.98rem;">
                            @{{ activeChat.display_name || activeChat.name }}
                        </h5>
                        <span
                            v-if="activeChat && activeChat.is_inactive_only"
                            class="badge badge-danger mr-2"
                            style="font-size: 0.66rem; font-weight: 800; letter-spacing: 0.03em;"
                            title="Este contacto está marcado como inactivo"
                        >
                            INACTIVO
                        </span>
                        <span class="badge badge-pill mr-2" style="font-size: 0.68rem;" :class="(getReplyNotification(activeChat)).class">
                            @{{ (getReplyNotification(activeChat)).text }}
                        </span>
                    </div>

                    <div class="d-flex align-items-center flex-wrap mt-1" style="gap: 8px;">
                        <span class="text-xs font-weight-bold" style="color: #54656f;">📱 @{{ activeChat.phone }}</span>

                        <!-- Campos personalizados compactos -->
                        <template v-if="activeContact && activeContact.fields">
                            <span
                                v-for="field in activeContact.fields"
                                :key="field.id"
                                v-if="field.pivot && field.pivot.value"
                                class="badge badge-light border text-dark"
                                style="font-size: 0.68rem;"
                            >
                                <strong>@{{ field.name }}:</strong> @{{ field.pivot.value }}
                            </span>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Controles globales: Marcar Contestado + Switch Bot + Agente -->
            <div class="d-flex align-items-center flex-wrap" style="gap: 6px;">
                <button
                    v-if="activeChat && activeChat.id && activeChat.is_last_message_by_contact"
                    type="button"
                    @click="markAsAnswered"
                    :disabled="markingAnswered"
                    class="btn btn-sm btn-outline-success bg-white d-inline-flex align-items-center"
                    style="height: 31px; font-size: 0.74rem; font-weight: 700; border-radius: 6px; padding: 0 10px;"
                    title="Quitar de No Contestados sin enviar mensaje"
                >
                    <span v-if="!markingAnswered">✓ Marcar contestado</span>
                    <span v-else>⏳ Guardando...</span>
                </button>

                <div class="d-flex align-items-center bg-white border rounded px-2 py-1" style="height: 31px;">
                    <div class="form-check form-switch mb-0 d-flex align-items-center">
                        <input class="form-check-input mt-0" type="checkbox" id="enabledBotSwitch" v-model="activeChat.enabled_bot" @change="toggleEnabledBot" style="cursor: pointer;">
                        <label class="form-check-label text-xs font-weight-bold ml-1 mb-0" for="enabledBotSwitch" style="cursor: pointer; color: #111b21;">🤖 Bot</label>
                    </div>
                </div>

                <b-dropdown size="sm" id="dropdown-right" right :text="getAssignedUser(activeChat)" variant="outline-secondary" class="bg-white rounded">
                    <b-dropdown-item v-for="(user, key) in users" :key="key" @click="assignUser(key, activeChat.id)">
                        @{{ user }}
                    </b-dropdown-item>
                </b-dropdown>
            </div>
        </div>

        <!-- Nivel 2: Pestañas por Paciente (si hay 2+) + Grupos y Observaciones del Paciente Seleccionado -->
        <div class="mt-2 pt-2" style="border-top: 1px solid #d8dee4;" v-if="selectedPatient && selectedPatient.id">
            <!-- Selector de paciente (solo cuando hay varios en el mismo teléfono) -->
            <div
                class="d-flex align-items-center flex-wrap mb-2"
                style="gap: 6px;"
                v-if="activeChat.linked_contacts && activeChat.linked_contacts.length > 1"
            >
                <button
                    v-for="lc in activeChat.linked_contacts"
                    :key="'tab_' + lc.id"
                    type="button"
                    @click="selectPatient(lc.id)"
                    class="btn btn-sm py-1 px-2 d-inline-flex align-items-center"
                    :style="selectedPatient.id === lc.id
                        ? 'background-color: #0284c7; color: #ffffff; border: 1px solid #0284c7; font-size: 0.72rem; font-weight: 700; border-radius: 16px; box-shadow: 0 2px 5px rgba(2,132,199,0.25);'
                        : 'background-color: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; font-size: 0.72rem; font-weight: 700; border-radius: 16px;'"
                >
                    <span>👤 @{{ lc.name }}</span>
                    <span v-if="lc.observaciones && lc.observaciones.trim() !== ''" class="ml-1" title="Tiene observaciones">📝</span>
                </button>
            </div>

            <!-- Franja individual: Todos los grupos del paciente activo + botón + Grupo + Observaciones -->
            <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap: 8px;">
                <!-- Grupos del paciente seleccionado -->
                <div class="d-flex align-items-center flex-wrap" style="gap: 5px; flex: 1; min-width: 180px;">
                    <span
                        v-for="grp in (selectedPatient.groups || [])"
                        :key="'pgrp_' + selectedPatient.id + '_' + grp.id"
                        class="badge d-inline-flex align-items-center"
                        :style="grp.esauto
                            ? 'background-color: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; font-size: 0.69rem; font-weight: 700; padding: 4px 8px; border-radius: 6px;'
                            : 'background-color: #dcfce7; color: #166534; border: 1px solid #86efac; font-size: 0.69rem; font-weight: 700; padding: 4px 8px; border-radius: 6px;'"
                    >
                        <span>@{{ grp.name }}</span>
                        <span
                            v-if="!grp.esauto"
                            @click.stop="togglePatientGroup(grp.id, 'detach')"
                            title="Quitar grupo"
                            style="cursor: pointer; margin-left: 5px; font-weight: 900; opacity: 0.75;"
                        >&times;</span>
                    </span>

                    <span v-if="!selectedPatient.groups || selectedPatient.groups.length === 0" class="text-xs text-muted">
                        Sin grupos
                    </span>

                    <!-- Dropdown para agregar / quitar grupos manuales -->
                    <b-dropdown size="sm" id="dropdown-patient-groups" text="+ Grupo" variant="outline-primary" class="bg-white rounded">
                        <b-dropdown-item
                            v-for="group in manualGroups"
                            :key="'mgrp_' + group.id"
                            @click="togglePatientGroup(group.id, 'toggle')"
                        >
                            <span class="mr-1">@{{ patientHasGroup(group.id) ? '✓' : '+' }}</span>
                            @{{ group.name }}
                        </b-dropdown-item>
                    </b-dropdown>
                </div>

                <!-- Observaciones individuales del paciente seleccionado -->
                <div class="d-flex align-items-center bg-white border rounded px-2" style="height: 31px; min-width: 220px; max-width: 100%;">
                    <span class="text-xs font-weight-bold text-muted mr-1">📝</span>
                    <b-form-input
                        id="observaciones"
                        v-model="selectedPatient.observaciones"
                        maxlength="80"
                        :placeholder="activeChat.linked_contacts && activeChat.linked_contacts.length > 1 ? 'Obs. de ' + selectedPatient.name + '...' : 'Observaciones...'"
                        size="sm"
                        class="border-0 p-0 text-xs"
                        style="width: 210px; box-shadow: none;"
                        @blur="updateObservacion"
                        @keyup.enter="$event.target.blur()"
                    ></b-form-input>
                    <span v-if="obsSaved" class="text-success font-weight-bold ml-1" style="font-size: 0.75rem;" title="Guardado">✓</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenedor scrollable de globos de mensajes -->
    <div class="wa-messages-container scrollable-div" ref="scrollableDiv" id="chatMessages">
        @include('wpbox::chat.message')
    </div>
</div>