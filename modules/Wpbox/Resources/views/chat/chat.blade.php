<div class="d-flex flex-column flex-grow-1 overflow-hidden" style="height: calc(100% - 62px);" v-cloak>
    <!-- Cabecera compacta moderna tipo WhatsApp Web + Controles Clínicos -->
    <div class="wa-chat-header" id="theChatHeader">
        <div class="d-flex flex-wrap justify-content-between align-items-center">
            <!-- Izquierda: Botón regresar (móvil) + Avatar + Nombre + Teléfono + Estado 24h -->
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

                <a :href="'/contacts/contacts/' + activeChat.id + '/edit'" class="position-relative mr-3">
                    <div
                        v-if="activeChat && activeChat.name && activeChat.name[0] && (!activeChat.avatar)"
                        class="avatar avatar-content rounded-circle d-flex align-items-center justify-content-center text-white font-weight-bold"
                        style="width: 42px; height: 42px; background: #00a884; font-size: 1rem;"
                    >
                        @{{ activeChat.name[0] }}
                    </div>
                    <img
                        v-if="activeChat && activeChat.avatar"
                        alt=""
                        :src="activeChat.avatar"
                        class="avatar rounded-circle"
                        style="width: 42px; height: 42px; object-fit: cover;"
                    />
                    <span
                        id="userCountry"
                        v-if="activeChat && activeChat.country && activeChat.country.iso2"
                        :class="'fi-' + activeChat.country.iso2.toLowerCase()"
                        class="fi fis flag-icon position-absolute"
                        style="bottom: -2px; right: -2px; border-radius: 50%; width: 16px; height: 16px;"
                    ></span>
                    <b-tooltip v-if="activeChat && activeChat.country" target="userCountry">@{{ activeChat.country.name }}</b-tooltip>
                </a>

                <div>
                    <div class="d-flex align-items-center flex-wrap">
                        <a :href="'/contacts/contacts/' + activeChat.id + '/edit'" class="mr-2">
                            <h5 class="mb-0 font-weight-bold" style="color: #111b21; font-size: 0.98rem;">
                                @{{ activeChat.name }}
                            </h5>
                        </a>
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

            <!-- Derecha: Switch Bot + Agente + Grupo + Observaciones -->
            <div class="d-flex align-items-center flex-wrap" style="gap: 6px;">
                <!-- Switch Bot -->
                <div class="d-flex align-items-center bg-white border rounded px-2 py-1 mr-1" style="height: 31px;">
                    <div class="form-check form-switch mb-0 d-flex align-items-center">
                        <input class="form-check-input mt-0" type="checkbox" id="enabledBotSwitch" v-model="activeChat.enabled_bot" @change="toggleEnabledBot" style="cursor: pointer;">
                        <label class="form-check-label text-xs font-weight-bold ml-1 mb-0" for="enabledBotSwitch" style="cursor: pointer; color: #111b21;">🤖 Bot</label>
                    </div>
                </div>

                <!-- Dropdown Agente -->
                <b-dropdown size="sm" id="dropdown-right" right :text="getAssignedUser(activeChat)" variant="outline-secondary" class="bg-white rounded">
                    <b-dropdown-item v-for="(user, key) in users" :key="key" @click="assignUser(key, activeChat.id)">
                        @{{ user }}
                    </b-dropdown-item>
                </b-dropdown>

                <!-- Dropdown Grupo / Categoría -->
                <b-dropdown size="sm" id="dropdown-groups" right :text="getGroupNameForActiveChat()" variant="outline-primary" class="bg-white rounded">
                    <b-dropdown-item v-for="group in grupos" :key="group.id" @click="assignGroup(group.id, activeChat.id)">
                        @{{ group.name }}
                    </b-dropdown-item>
                </b-dropdown>

                <!-- Observaciones -->
                <div class="d-flex align-items-center bg-white border rounded px-2" style="height: 31px;">
                    <span class="text-xs font-weight-bold text-muted mr-1">📝</span>
                    <b-form-input
                        id="observaciones"
                        v-model="activeContact.observaciones"
                        maxlength="40"
                        placeholder="Observaciones..."
                        size="sm"
                        class="border-0 p-0 text-xs"
                        style="width: 155px; box-shadow: none;"
                        @blur="updateObservacion"
                        @keyup.enter="$event.target.blur()"
                    ></b-form-input>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenedor scrollable de globos de mensajes -->
    <div class="wa-messages-container scrollable-div" ref="scrollableDiv" id="chatMessages">
        @include('wpbox::chat.message')
    </div>
</div>