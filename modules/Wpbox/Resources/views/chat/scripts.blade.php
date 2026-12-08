<script>
    "use strict";
    var chatList = null;
    var lastmessagetime = "none";
    var chatMessages = {};
    var chatHasMore = {};
    var pusherConn = null;
    var pusherConnForUpdates = null;
    var pusherChannels = {};
    var channelUpdate = null;
    var companyID = "<?php echo auth()->user()->company_id; ?>";
    var serverTimezone = "<?php echo config('app.timezone'); ?>";
    var pusherAvailable = false;
    var emojiPickerInitialized = false;
    var statusPollingInterval = null;

    var findThreadByContactId = function(list, contactId) {
        if (!Array.isArray(list)) return null;
        const targetId = Number(contactId);
        return list.find(item =>
            Number(item.id) === targetId ||
            (Array.isArray(item.linked_contact_ids) && item.linked_contact_ids.map(Number).includes(targetId))
        ) || null;
    };

    var isContactInActiveChat = function(contactId) {
        if (!chatList || !chatList.activeChat || !chatList.activeChat.id) return false;
        const targetId = Number(contactId);
        if (Number(chatList.activeChat.id) === targetId) return true;
        if (Array.isArray(chatList.activeChat.linked_contact_ids)) {
            return chatList.activeChat.linked_contact_ids.map(Number).includes(targetId);
        }
        return false;
    };

    var initEmojiPicker = function() {
        if (emojiPickerInitialized) return;
        var btn = document.querySelector('#emoji-btn');
        var input = document.querySelector('#message');

        if (typeof EmojiPicker !== 'undefined' && btn && input) {
            emojiPickerInitialized = true;
            new EmojiPicker({
                trigger: [
                    {
                        selector: '#emoji-btn',
                        insertInto: ['#message']
                    }
                ],
                closeButton: true,
                specialButtons: 'green'
            });

            document.addEventListener('click', function(e) {
                if (e.target && e.target.closest('.fg-emoji-picker-item, .fg-emoji-picker')) {
                    setTimeout(function() {
                        var msgInput = document.getElementById('message');
                        if (msgInput && chatList) {
                            chatList.activeMessage = msgInput.value;
                        }
                    }, 50);
                }
            });
        }
    };

    var initPusher = function() {
        if (typeof Pusher !== 'undefined') {
            Pusher.logToConsole = false;

            pusherConn = new Pusher(PUSHER_APP_KEY, {
                cluster: PUSHER_APP_CLUSTER
            });
            pusherAvailable = true;

            pusherConnForUpdates = new Pusher(PUSHER_APP_KEY, {
                cluster: PUSHER_APP_CLUSTER
            });

            channelUpdate = pusherConnForUpdates.subscribe('chatupdate.' + companyID);
            channelUpdate.bind('general', chatListUpdate);
        } else {
            js.notify("Error: Pusher is not defined. Chat will not load new messages. Please check documentation", "danger");
        }
    };

    var connectToChannels = function(contactIds) {
        if (!pusherAvailable) return;
        const desiredIds = Array.from(new Set((contactIds || []).map(Number).filter(Boolean)));

        Object.keys(pusherChannels).forEach(function(idKey) {
            const numericId = Number(idKey);
            if (!desiredIds.includes(numericId)) {
                try {
                    pusherChannels[idKey].unbind('general', receivedMessageInPusher);
                    pusherConn.unsubscribe('chat.' + idKey);
                } catch (e) {}
                delete pusherChannels[idKey];
            }
        });

        desiredIds.forEach(function(id) {
            const idKey = String(id);
            if (!pusherChannels[idKey]) {
                const ch = pusherConn.subscribe('chat.' + idKey);
                ch.bind('general', receivedMessageInPusher);
                pusherChannels[idKey] = ch;
            }
        });
    };

    var receivedMessageInPusher = function(data) {
        const incomingContactId = data.contact.id;
        const thread = findThreadByContactId(chatList.all, incomingContactId);
        if (thread) {
            thread.last_message = data.message.value;
            thread.last_reply_at = data.message.created_at;
            thread.is_last_message_by_contact = data.message.is_message_by_contact ? 1 : 0;
            if (data.message.is_message_by_contact == 1) {
                thread.last_client_reply_at = data.message.created_at;
            }
        }

        chatList.reorderContacts();
        chatList.filterContacts();

        if (isContactInActiveChat(incomingContactId)) {
            const activeId = chatList.activeChat.id;
            if (!chatMessages[activeId]) {
                chatMessages[activeId] = [];
            }

            const list = chatMessages[activeId];
            const exactIndex = list.findIndex(m => m.id === data.message.id);
            if (exactIndex !== -1) {
                chatList.$set(list[exactIndex], 'status', data.message.status);
                return;
            }

            const tempIndex = list.findIndex(m => String(m.id).startsWith('temp_') && m.value === data.message.value);
            if (tempIndex !== -1) {
                chatList.$set(list, tempIndex, data.message);
                return;
            }

            list.push(data.message);
            chatList.messages = list;

            chatList.$nextTick(() => {
                chatList.scrollToBottomOfChat();
            });
        } else if (data.message.is_message_by_contact == 1) {
            playSound();
        }
    };

    var chatListUpdate = function(data) {
        if (!isContactInActiveChat(data.contact)) {
            getChatsJS();
        }
    };

    var pollActiveChatStatuses = function() {
        if (document.hidden || !chatList || !chatList.activeChat || !chatList.activeChat.id) {
            return;
        }

        const contactId = chatList.activeChat.id;
        const currentMessages = chatMessages[contactId];
        if (!currentMessages || currentMessages.length === 0) {
            return;
        }

        axios.get('/api/wpbox/chat-status/' + contactId).then(function(response) {
            if (response.data && response.data.status && Array.isArray(response.data.data)) {
                response.data.data.forEach(function(updatedItem) {
                    const msg = currentMessages.find(m => m.id === updatedItem.id);
                    if (msg) {
                        if (msg.status !== updatedItem.status) {
                            chatList.$set(msg, 'status', updatedItem.status);
                        }
                        if (updatedItem.error && msg.error !== updatedItem.error) {
                            chatList.$set(msg, 'error', updatedItem.error);
                        }
                    }
                });
            }
        }).catch(function() {});
    };

    var getChatJS = function(contact_id, linkedIds) {
        if (chatMessages[contact_id]) {
            chatList.messages = chatMessages[contact_id];
            chatList.hasMoreMessages = !!chatHasMore[contact_id];
            chatList.$nextTick(() => {
                chatList.scrollToBottomOfChat();
            });
        }
        axios.get('/api/wpbox/chat/' + contact_id).then(function(response) {
            var messages = response.data.data;
            messages = messages.reverse();
            chatMessages[contact_id] = messages;
            chatHasMore[contact_id] = !!response.data.has_more;

            if (chatList.activeChat && chatList.activeChat.id === contact_id) {
                chatList.messages = chatMessages[contact_id];
                chatList.hasMoreMessages = chatHasMore[contact_id];
                chatList.$nextTick(() => {
                    chatList.scrollToBottomOfChat();
                });
            }
        }).catch(function(error) {
            console.error(error);
        });

        connectToChannels(Array.isArray(linkedIds) && linkedIds.length > 0 ? linkedIds : [contact_id]);
    };

    var getChatsJS = function() {
        axios.get('/api/wpbox/chats/' + lastmessagetime).then(function(response) {
            if (response.data.status) {
                var initialChatLoad = chatList.all.length == 0;
                chatList.all = response.data.data;
                chatList.contactos = response.data.data;
                chatList.filterContacts();

                if (chatList.all.length > 0) {
                    if (chatList.activeChat && chatList.activeChat.id != null) {
                        const matched = findThreadByContactId(chatList.all, chatList.activeChat.id);
                        if (matched) {
                            matched.isActive = true;
                            chatList.activeChat = matched;
                            const hasSelected = Array.isArray(matched.linked_contacts)
                                && matched.linked_contacts.some(lc => Number(lc.id) === Number(chatList.selectedPatientId));
                            if (!hasSelected) {
                                chatList.selectedPatientId = matched.id;
                            }
                        }
                    }
                    lastmessagetime = chatList.all[0].last_reply_at;

                    if (!initialChatLoad) {
                        playSound();
                    }
                }
            }
        }).catch(function(error) {
            console.error(error);
        });
    };

    function playSound() {
        var audio = new Audio('/vendor/meta/pling.mp3');
        audio.play().catch(() => {});
    }

    document.addEventListener('DOMContentLoaded', function() {
        moment.locale('es');
        initPusher();

        Vue.config.devtools = true;

        var initialContacts = @json($contactos);
        if (initialContacts && initialContacts.length > 0) {
            lastmessagetime = initialContacts[0].last_reply_at;
        }

        chatList = new Vue({
            el: '#chatList',
            data: {
                templates: @json($templates ?? []),
                replies: @json($replies ?? []),
                users: @json($users),
                contactos: initialContacts,
                all: initialContacts,
                contacts: initialContacts,
                grupos: @json($grupos),
                currentUserID: "{{ auth()->user()->id }}",
                initialContactId: @json($initialContactId ?? null),
                hasContactTemplate: @json($hasContactTemplate ?? false),

                activeChat: {},
                selectedPatientId: null,
                obsSaved: false,
                contactGroups: {},
                messages: [],
                hasMoreMessages: false,
                loadingOlderMessages: false,
                sendingTemplate: false,

                activeMessage: "",
                searchQuery: "",
                selectedImage: null,
                selectedFile: null,
                filterText: '',
                filterTemplates: '',
                mobileChat: window.innerWidth < 768,
                conversationsShown: true,
                tab: "all",
            },

            mounted() {
                statusPollingInterval = setInterval(() => {
                    pollActiveChatStatuses();
                }, 4000);

                if (this.initialContactId) {
                    this.setCurrentChat(this.initialContactId);
                    if (window.history && window.history.replaceState) {
                        window.history.replaceState({}, document.title, window.location.pathname);
                    }
                }
            },

            errorCaptured(err, component, info) {
                console.error('An error occurred:', err, info);
                return false;
            },

            computed: {
                filteredReplies() {
                    const filterText = this.filterText.toLowerCase();
                    return (this.replies || []).filter(item => item.name && item.name.toLowerCase().includes(filterText));
                },
                filteredTemplates() {
                    const filterTemplates = this.filterTemplates.toLowerCase();
                    return (this.templates || []).filter(item => item.name && item.name.toLowerCase().includes(filterTemplates));
                },
                manualGroups() {
                    const list = this.grupos || [];
                    const onlyManual = list.filter(g => Number(g.esauto || 0) === 0);
                    return onlyManual.length > 0 ? onlyManual : list;
                },
                newCount() {
                    return this.all.filter(contact => contact.is_last_message_by_contact).length;
                },
                mineCount() {
                    return this.all.filter(contact => contact.user_id == this.currentUserID).length;
                },
                allCount() {
                    return this.all.length;
                },
                activeContact() {
                    return this.all.find(contacto => contacto.id === this.activeChat.id) || this.activeChat || {};
                },
                selectedPatient() {
                    if (!this.activeChat || !this.activeChat.id) return null;
                    const linked = this.activeChat.linked_contacts;
                    if (Array.isArray(linked) && linked.length > 0) {
                        const found = linked.find(lc => Number(lc.id) === Number(this.selectedPatientId));
                        return found || linked[0];
                    }
                    return this.activeChat;
                }
            },

            methods: {
                selectPatient(patientId) {
                    this.selectedPatientId = Number(patientId);
                    this.obsSaved = false;
                },

                patientHasGroup(groupId) {
                    if (!this.selectedPatient || !Array.isArray(this.selectedPatient.groups)) return false;
                    return this.selectedPatient.groups.some(g => Number(g.id) === Number(groupId));
                },

                syncThreadMergedGroups() {
                    if (!this.activeChat || !Array.isArray(this.activeChat.linked_contacts)) return;
                    const map = {};
                    this.activeChat.linked_contacts.forEach(lc => {
                        (lc.groups || []).forEach(g => {
                            map[g.id] = g;
                        });
                    });
                    const merged = Object.values(map);
                    this.$set(this.activeChat, 'groups', merged);
                    const inAll = this.all.find(c => c.id === this.activeChat.id);
                    if (inAll) {
                        this.$set(inAll, 'groups', merged);
                    }
                },

                togglePatientGroup(groupId, action = 'toggle') {
                    const patient = this.selectedPatient;
                    if (!patient || !patient.id) return;

                    axios.post('/api/contacts/' + patient.id + '/toggle-cambiar-grupo', {
                        group_id: groupId,
                        action: action
                    })
                    .then(response => {
                        if (response.data && Array.isArray(response.data.groups)) {
                            this.$set(patient, 'groups', response.data.groups);
                            this.syncThreadMergedGroups();
                            this.filterContacts();
                        }
                    })
                    .catch(error => {
                        console.error('Error updating Grupo:', error);
                        js.notify('No se pudo actualizar el grupo', 'danger');
                    });
                },

                updateObservacion() {
                    const patient = this.selectedPatient;
                    if (!patient || !patient.id) return;

                    axios.post('/api/contacts/' + patient.id + '/toggle-cambiar-observacion', {
                        observaciones: patient.observaciones || ''
                    })
                    .then(() => {
                        if (Number(patient.id) === Number(this.activeChat.id)) {
                            this.$set(this.activeChat, 'observaciones', patient.observaciones || '');
                        }
                        this.obsSaved = true;
                        setTimeout(() => { this.obsSaved = false; }, 1600);
                    })
                    .catch(error => {
                        console.error('Error Observacion:', error);
                    });
                },

                loadOlderMessages() {
                    if (this.loadingOlderMessages || !this.activeChat || !this.activeChat.id) return;
                    const contactId = this.activeChat.id;
                    const currentList = chatMessages[contactId] || [];

                    const oldestMsg = currentList.find(m => !String(m.id).startsWith('temp_'));
                    if (!oldestMsg) return;

                    this.loadingOlderMessages = true;
                    const scrollableDiv = this.$refs.scrollableDiv;
                    const prevScrollHeight = scrollableDiv ? scrollableDiv.scrollHeight : 0;

                    axios.get('/api/wpbox/chat/' + contactId + '?before_id=' + oldestMsg.id)
                        .then(response => {
                            if (response.data && response.data.status) {
                                const olderMessages = (response.data.data || []).reverse();
                                if (olderMessages.length > 0) {
                                    chatMessages[contactId] = olderMessages.concat(currentList);
                                    this.messages = chatMessages[contactId];
                                }
                                chatHasMore[contactId] = !!response.data.has_more;
                                this.hasMoreMessages = chatHasMore[contactId];

                                this.$nextTick(() => {
                                    if (scrollableDiv) {
                                        const newScrollHeight = scrollableDiv.scrollHeight;
                                        scrollableDiv.scrollTop = newScrollHeight - prevScrollHeight;
                                    }
                                });
                            }
                        })
                        .catch(err => {
                            console.error('Error cargando historial:', err);
                        })
                        .finally(() => {
                            this.loadingOlderMessages = false;
                        });
                },

                sendDefaultContactTemplate() {
                    if (!this.activeChat || !this.activeChat.id || this.sendingTemplate) return;

                    if (!this.hasContactTemplate) {
                        const warningMsg = 'Requiere configurar plantilla de primera conversación. El Administrador debe configurarla en la sección Configuración → Configuración de Chat.';
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Plantilla no configurada',
                                text: warningMsg,
                                confirmButtonColor: '#dc2626',
                                confirmButtonText: 'Entendido'
                            });
                        } else if (typeof js !== 'undefined' && typeof js.notify === 'function') {
                            js.notify(warningMsg, 'danger');
                        } else {
                            alert(warningMsg);
                        }
                        return;
                    }

                    const displayName = this.activeChat.display_name || this.activeChat.name;
                    const executeSend = () => {
                        this.sendingTemplate = true;
                        const contactId = this.activeChat.id;

                        axios.post('/api/wpbox/send-contact-template/' + contactId)
                            .then(response => {
                                if (response.data && response.data.status && response.data.message) {
                                    if (!chatMessages[contactId]) {
                                        chatMessages[contactId] = [];
                                    }
                                    const exists = chatMessages[contactId].some(m => m.id === response.data.message.id);
                                    if (!exists) {
                                        chatMessages[contactId].push(response.data.message);
                                    }
                                    this.messages = chatMessages[contactId];

                                    const msgText = response.data.message.value || 'Plantilla enviada';
                                    this.activeChat.last_message = msgText.length > 40 ? msgText.substring(0, 40) + '...' : msgText;
                                    this.activeChat.last_reply_at = response.data.message.created_at;
                                    this.activeChat.is_last_message_by_contact = 0;
                                    this.reorderContacts();

                                    this.$nextTick(() => {
                                        this.scrollToBottomOfChat();
                                    });
                                    js.notify("Plantilla de contacto enviada correctamente", "success");
                                } else {
                                    js.notify(response.data.errMsg || "No se pudo enviar la plantilla", "danger");
                                }
                            })
                            .catch(err => {
                                console.error(err);
                                const msg = err.response?.data?.errMsg || err.response?.data?.message || "Error al enviar la plantilla de contacto";
                                js.notify(msg, "danger");
                            })
                            .finally(() => {
                                this.sendingTemplate = false;
                            });
                    };

                    if (typeof window.sysConfirm === 'function') {
                        window.sysConfirm({
                            title: 'Iniciar conversación',
                            text: '¿Deseas enviar la plantilla de saludo a ' + displayName + '?',
                            icon: 'question',
                            confirmText: 'Sí, enviar saludo'
                        }).then((ok) => { if (ok) executeSend(); });
                    } else if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: 'Iniciar conversación',
                            text: '¿Deseas enviar la plantilla de saludo a ' + displayName + '?',
                            icon: 'question',
                            showCancelButton: true,
                            confirmButtonColor: '#00a884',
                            cancelButtonColor: '#64748b',
                            confirmButtonText: 'Sí, enviar saludo',
                            cancelButtonText: 'Cancelar'
                        }).then((res) => { if (res.isConfirmed) executeSend(); });
                    } else if (confirm('¿Deseas enviar la plantilla de saludo a ' + displayName + ' para iniciar conversación?')) {
                        executeSend();
                    }
                },

                reorderContacts() {
                    const sorter = (a, b) => {
                        if (!a.last_reply_at) return 1;
                        if (!b.last_reply_at) return -1;
                        return new Date(b.last_reply_at) - new Date(a.last_reply_at);
                    };
                    this.all.sort(sorter);
                    this.contacts.sort(sorter);
                },

                groupNewCount(groupId) {
                    const grupo = this.grupos.find(g => g.id === groupId);
                    if (!grupo || !grupo.contacts) return 0;
                    const groupContactIds = new Set(grupo.contacts.map(c => c.id));
                    return this.all.filter(c => {
                        const ids = Array.isArray(c.linked_contact_ids) ? c.linked_contact_ids : [c.id];
                        return ids.some(id => groupContactIds.has(id)) && c.is_last_message_by_contact;
                    }).length;
                },

                mineMessages() {
                    this.tab = "mine";
                    this.filterContacts();
                },
                allMessages() {
                    this.tab = "all";
                    this.filterContacts();
                },
                newMessages() {
                    this.tab = "new";
                    this.filterContacts();
                },
                groupMessages(groupId) {
                    this.tab = `group_${groupId}`;
                    this.filterContacts();
                },

                filterContacts() {
                    let baseList = [];

                    if (this.tab === "all") {
                        baseList = this.all.filter(contact => contact.has_chat == 1);
                    } else if (this.tab === "mine") {
                        baseList = this.all.filter(contact => contact.user_id == this.currentUserID && contact.has_chat == 1);
                    } else if (this.tab === "new") {
                        baseList = this.all.filter(contact => contact.is_last_message_by_contact && contact.has_chat == 1);
                    } else if (this.tab.startsWith("group_")) {
                        const groupId = parseInt(this.tab.split('_')[1]);
                        if (groupId) {
                            const grupo = this.grupos.find(g => g.id === groupId);
                            const groupContactIds = grupo && grupo.contacts ? new Set(grupo.contacts.map(c => c.id)) : new Set();

                            baseList = this.all.filter(contacto => {
                                if (contacto.has_chat != 1) return false;
                                const inContactGroups = Array.isArray(contacto.groups) && contacto.groups.some(g => g.id === groupId);
                                const ids = Array.isArray(contacto.linked_contact_ids) ? contacto.linked_contact_ids : [contacto.id];
                                return inContactGroups || ids.some(id => groupContactIds.has(id));
                            });
                        }
                    }

                    if (this.searchQuery && this.searchQuery.trim() !== '') {
                        const q = this.searchQuery.toLowerCase().trim();
                        baseList = baseList.filter(c =>
                            (c.display_name && c.display_name.toLowerCase().includes(q)) ||
                            (c.searchable_names && c.searchable_names.toLowerCase().includes(q)) ||
                            (c.name && c.name.toLowerCase().includes(q)) ||
                            (c.phone && String(c.phone).toLowerCase().includes(q)) ||
                            (c.observaciones && c.observaciones.toLowerCase().includes(q)) ||
                            (c.last_message && c.last_message.toLowerCase().includes(q))
                        );
                    }

                    this.contacts = baseList.sort((a, b) => {
                        if (!a.last_reply_at) return 1;
                        if (!b.last_reply_at) return -1;
                        return new Date(b.last_reply_at) - new Date(a.last_reply_at);
                    });
                },

                getGroupsForContact(contactId) {
                    const contacto = this.all.find(c => c.id === contactId);
                    return contacto && contacto.groups ? contacto.groups : [];
                },

                toggleEnabledBot() {
                    axios.post('/api/contacts/' + this.activeChat.id + '/toggle-enabled-bot', {
                        enabled_bot: this.activeChat.enabled_bot
                    })
                    .catch(error => {
                        console.error('Error updating bot enabled status:', error);
                    });
                },

                formatIt(message) {
                    if (!message) return '';
                    const linkRegex = /https?:\/\/[^\s/$.?#].[^\s]*/g;
                    let formatted = message.replace(linkRegex, '<a href="$&" target="_blank" class="text-primary font-weight-bold">$&</a>');
                    formatted = formatted.replace(/\*([^*]+)\*/g, '<strong>$1</strong>');
                    formatted = formatted.replace(/\n/g, '<br>');
                    return formatted;
                },

                getAssignedUser(contact) {
                    if (contact && contact.user_id) {
                        const user = Object.keys(this.users).find(u => u == contact.user_id);
                        return this.users[user] ? this.users[user] : '-';
                    }
                    return 'Sin Asignar Agente';
                },

                assignUser(user_id, contact_id) {
                    axios.post('/api/wpbox/assign/' + contact_id, { user_id: user_id }).then(response => {
                        if (response.data.status) {
                            this.activeChat.user_id = user_id;
                            const indexUpdate = this.all.findIndex(item => item.id == contact_id);
                            if (indexUpdate !== -1) {
                                this.all[indexUpdate].user_id = user_id;
                            }
                            this.filterContacts();
                        } else {
                            js.notify(response.data.errMsg, "danger");
                        }
                    }).catch(error => {
                        console.error(error);
                    });
                },

                getReplyNotification(contact) {
                    if (!contact || !contact.last_client_reply_at) {
                        return { class: "badge-danger", text: "{{ __('You can no longer reply') }}!" };
                    }
                    var timeSinceLastClientReply = moment.tz(contact.last_client_reply_at, serverTimezone).add(24, 'hours');
                    const minutesDifference = timeSinceLastClientReply.diff(moment.now(), 'minutes');
                    var statusOfReply = {
                        "class": "badge-danger",
                        "text": "{{ __('You can no longer reply') }}!"
                    };
                    if (minutesDifference > 0) {
                        if (minutesDifference > 60) {
                            statusOfReply.class = "badge-success";
                            statusOfReply.text = moment.duration(minutesDifference, 'minutes').humanize();
                        } else {
                            statusOfReply.class = "badge-warning";
                            statusOfReply.text = moment.duration(minutesDifference, 'minutes').humanize();
                        }
                        statusOfReply.text += " {{ __('left to reply') }}";
                    }
                    return statusOfReply;
                },

                setCurrentChat(contact_id) {
                    if (this.mobileChat) {
                        this.conversationsShown = false;
                    }

                    let selected = findThreadByContactId(this.all, contact_id) || findThreadByContactId(this.contacts, contact_id);
                    if (!selected) return;

                    this.all.forEach(c => { c.isActive = (c.id === selected.id); });
                    this.contacts.forEach(c => { c.isActive = (c.id === selected.id); });

                    this.activeChat = selected;
                    this.obsSaved = false;

                    // Preseleccionar la píldora exacta si venía contact_id de un hermano específico
                    const requestedInLinked = Array.isArray(selected.linked_contacts)
                        && selected.linked_contacts.some(lc => Number(lc.id) === Number(contact_id));
                    this.selectedPatientId = requestedInLinked
                        ? Number(contact_id)
                        : (Array.isArray(selected.linked_contacts) && selected.linked_contacts.length > 0
                            ? Number(selected.linked_contacts[0].id)
                            : Number(selected.id));

                    getChatJS(selected.id, selected.linked_contact_ids);

                    this.$nextTick(() => {
                        initEmojiPicker();
                    });
                },

                getChats() {
                    getChatsJS();
                },
                momentIt(date) {
                    if (!date) return '';
                    return moment.tz(date, serverTimezone).fromNow();
                },
                momentHM(date) {
                    if (!date) return '';
                    return moment.tz(date, serverTimezone).format('HH:mm');
                },
                momentDay(date) {
                    if (!date) return '';
                    return moment.tz(date, serverTimezone).format('dddd, D MMM, YYYY');
                },
                scrollToBottomOfChat() {
                    const scrollableDiv = this.$refs.scrollableDiv;
                    if (scrollableDiv) {
                        scrollableDiv.scrollTop = scrollableDiv.scrollHeight;
                    }
                },
                parseJSON(jsonString) {
                    if (!jsonString) return [];
                    try {
                        return typeof jsonString === 'object' ? jsonString : JSON.parse(jsonString);
                    } catch (e) {
                        return [];
                    }
                },
                setMessage(message) {
                    this.$bvModal.hide('modal-replies');
                    message = message.replace("\{\{name\}\}", this.activeChat.display_name || this.activeChat.name);
                    message = message.replace("\{\{phone\}\}", this.activeChat.phone);
                    this.activeMessage = message;
                },
                setVueMessage(message) {
                    this.activeMessage = this.activeMessage + message;
                },

                sendChatMessage() {
                    const domInput = document.getElementById('message');
                    if (domInput && domInput.value && this.activeMessage !== domInput.value) {
                        this.activeMessage = domInput.value;
                    }

                    const message = this.activeMessage;
                    if (!message || !message.trim() || !this.activeChat.id) return;

                    this.activeMessage = "";
                    if (domInput) domInput.value = "";

                    const currentContactId = this.activeChat.id;
                    const nowFormatted = moment().tz(serverTimezone).format('YYYY-MM-DD HH:mm:ss');

                    const tempId = 'temp_' + Date.now();
                    const tempMessage = {
                        id: tempId,
                        contact_id: currentContactId,
                        value: message,
                        header_text: '',
                        header_image: '',
                        header_document: '',
                        header_video: '',
                        header_audio: '',
                        header_location: '',
                        footer_text: '',
                        buttons: '[]',
                        is_message_by_contact: 0,
                        is_campign_messages: 0,
                        status: 1,
                        created_at: nowFormatted
                    };

                    if (!chatMessages[currentContactId]) {
                        chatMessages[currentContactId] = [];
                    }
                    chatMessages[currentContactId].push(tempMessage);
                    this.messages = chatMessages[currentContactId];

                    this.activeChat.last_message = message.length > 40 ? message.substring(0, 40) + '...' : message;
                    this.activeChat.last_reply_at = nowFormatted;
                    this.activeChat.is_last_message_by_contact = 0;
                    this.reorderContacts();

                    this.$nextTick(() => {
                        this.scrollToBottomOfChat();
                    });

                    axios.post('/api/wpbox/send/' + currentContactId, { message })
                        .then(response => {
                            if (response.data && response.data.status && response.data.message) {
                                const list = chatMessages[currentContactId];
                                const realId = response.data.message.id;
                                const tempIdx = list.findIndex(m => m.id === tempId);
                                const alreadyByPusherIdx = list.findIndex(m => m.id === realId);

                                if (tempIdx !== -1 && alreadyByPusherIdx !== -1 && tempIdx !== alreadyByPusherIdx) {
                                    list.splice(tempIdx, 1);
                                } else if (tempIdx !== -1) {
                                    this.$set(list, tempIdx, response.data.message);
                                }
                            } else if (response.data && !response.data.status) {
                                js.notify(response.data.errMsg || "No se pudo enviar el mensaje", "danger");
                            }
                        })
                        .catch(() => {
                            js.notify("Error de red al enviar el mensaje", "danger");
                        });
                },

                showConversations() {
                    if (this.activeChat && this.activeChat.id) {
                        const indexRemove = this.contacts.findIndex(item => item.id === this.activeChat.id);
                        if (indexRemove !== -1) {
                            this.contacts[indexRemove].isActive = false;
                        }
                    }
                    this.activeChat = {};
                    this.selectedPatientId = null;
                    this.conversationsShown = true;
                },
                openImageSelector() {
                    this.$refs.imageInput.click();
                },
                openFileSelector() {
                    this.$refs.fileInput.click();
                },
                handleImageChange(event) {
                    this.selectedImage = event.target.files[0];
                    if (!this.selectedImage) return;

                    const formData = new FormData();
                    formData.append('image', this.selectedImage);
                    axios.post('/api/wpbox/sendimage/' + this.activeChat.id, formData).then(res => {
                        if (res.data && res.data.message) {
                            const exists = chatMessages[this.activeChat.id].some(m => m.id === res.data.message.id);
                            if (!exists) {
                                chatMessages[this.activeChat.id].push(res.data.message);
                            }
                            this.$nextTick(() => this.scrollToBottomOfChat());
                        }
                    });
                },
                handleFileChange(event) {
                    this.selectedFile = event.target.files[0];
                    if (!this.selectedFile) return;

                    const formData = new FormData();
                    formData.append('file', this.selectedFile);
                    axios.post('/api/wpbox/sendfile/' + this.activeChat.id, formData).then(res => {
                        if (res.data && res.data.message) {
                            const exists = chatMessages[this.activeChat.id].some(m => m.id === res.data.message.id);
                            if (!exists) {
                                chatMessages[this.activeChat.id].push(res.data.message);
                            }
                            this.$nextTick(() => this.scrollToBottomOfChat());
                        }
                    });
                }
            }
        });
    });
</script>