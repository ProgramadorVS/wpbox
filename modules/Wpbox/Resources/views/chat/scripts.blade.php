<script>
    "use strict";
    var chatList = null;
    var lastmessagetime = "none";
    var chatMessages = {};
    var chatHasMore = {};
    var pusherConn = null;
    var pusherConnForUpdates = null;
    var channel = null;
    var channelUpdate = null;
    var pusherActiveChat = null;
    var companyID = "<?php echo auth()->user()->company_id; ?>";
    var serverTimezone = "<?php echo config('app.timezone'); ?>";
    var pusherAvailable = false;
    var emojiPickerInitialized = false;
    var statusPollingInterval = null;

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

    var connectToChannel = function(chatID) {
        if (pusherActiveChat != chatID && pusherAvailable) {
            if (channel != null) {
                channel.unsubscribe();
                channel.unbind('general', receivedMessageInPusher);
            }
            pusherActiveChat = chatID;
            channel = pusherConn.subscribe('chat.' + chatID);
            channel.bind('general', receivedMessageInPusher);
        }
    };

    var receivedMessageInPusher = function(data) {
        const index = chatList.all.findIndex(item => item.id === data.contact.id);
        if (index !== -1) {
            chatList.all[index].last_message = data.message.value;
            chatList.all[index].last_reply_at = data.message.created_at;
            chatList.all[index].is_last_message_by_contact = data.message.is_message_by_contact ? 1 : 0;
        }

        chatList.reorderContacts();
        chatList.filterContacts();

        if (chatList.activeChat && chatList.activeChat.id === data.contact.id) {
            if (!chatMessages[data.contact.id]) {
                chatMessages[data.contact.id] = [];
            }

            const list = chatMessages[data.contact.id];
            const exactIndex = list.findIndex(m => m.id === data.message.id);
            if (exactIndex !== -1) {
                // Si ya existe, actualizar su status por si cambió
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
        if (!chatList.activeChat || data.contact !== chatList.activeChat.id) {
            getChatsJS();
        }
    };

    // Refresca en tiempo real las palomitas (enviado, entregado, leído) del chat activo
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

    var getChatJS = function(contact_id) {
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

        connectToChannel(contact_id);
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
                        const index = chatList.all.findIndex(item => item.id === chatList.activeChat.id);
                        if (index !== -1) {
                            chatList.all[index].isActive = true;
                            chatList.activeChat = chatList.all[index];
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

                activeChat: {},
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
                // Sincronizar palomitas de lectura/entrega cada 4 segundos en segundo plano
                statusPollingInterval = setInterval(() => {
                    pollActiveChatStatuses();
                }, 4000);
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
                }
            },

            methods: {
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

                    if (!confirm('¿Deseas enviar la plantilla de saludo a ' + this.activeChat.name + ' para iniciar conversación?')) {
                        return;
                    }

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
                    return this.all.filter(c => groupContactIds.has(c.id) && c.is_last_message_by_contact).length;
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
                                return inContactGroups || groupContactIds.has(contacto.id);
                            });
                        }
                    }

                    if (this.searchQuery && this.searchQuery.trim() !== '') {
                        const q = this.searchQuery.toLowerCase().trim();
                        baseList = baseList.filter(c =>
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

                getGroupNameForActiveChat() {
                    if (!this.activeChat || !this.activeChat.id) return 'SIN GRUPO';

                    const groupId = this.contactGroups[this.activeChat.id];
                    if (groupId) {
                        const group = this.grupos.find(g => g.id === groupId);
                        return group ? group.name : 'SIN GRUPO';
                    }

                    const contacto = this.all.find(c => c.id === this.activeChat.id);
                    if (!contacto || !contacto.groups || contacto.groups.length === 0) return 'SIN GRUPO';

                    return contacto.groups[0].name || 'SIN GRUPO';
                },

                assignGroup(groupId, contactId) {
                    axios.post('/api/contacts/' + contactId + '/toggle-cambiar-grupo', {
                        group_id: groupId
                    })
                    .then(() => {
                        this.$set(this.contactGroups, contactId, groupId);
                        const contacto = this.all.find(c => c.id === contactId);
                        const group = this.grupos.find(g => g.id === groupId);
                        if (contacto && group) {
                            this.$set(contacto, 'groups', [group]);
                        }
                        this.filterContacts();
                    })
                    .catch(error => {
                        console.error('Error updating Grupo:', error);
                    });
                },

                updateObservacion() {
                    axios.post('/api/contacts/' + this.activeChat.id + '/toggle-cambiar-observacion', {
                        observaciones: this.activeContact.observaciones
                    })
                    .catch(error => {
                        console.error('Error Observacion:', error);
                    });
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

                    this.all.forEach(c => { c.isActive = (c.id === contact_id); });
                    this.contacts.forEach(c => { c.isActive = (c.id === contact_id); });

                    let selected = this.all.find(c => c.id === contact_id) || this.contacts.find(c => c.id === contact_id);
                    if (!selected) return;

                    this.activeChat = selected;
                    getChatJS(contact_id);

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
                    message = message.replace("\{\{name\}\}", this.activeChat.name);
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