<div class="wa-sidebar" v-cloak>
    <!-- Cabecera y contador general -->
    <div class="d-flex justify-content-between align-items-center px-3 py-2" style="background: #f0f2f5; border-bottom: 1px solid #d1d7db;">
        <h4 class="mb-0 font-weight-bold" style="color: #111b21; font-size: 1.05rem;">
            {{ __('Conversations') }}
        </h4>
        <span class="badge badge-pill" style="background: #00a884; color: #fff; font-size: 0.72rem;" v-if="newCount > 0">
            @{{ newCount }} sin contestar
        </span>
    </div>

    <!-- Buscador instantáneo con debounce -->
    <div class="wa-search-box">
        <span class="wa-search-icon">🔍</span>
        <input
            type="text"
            v-model="searchQuery"
            @input="onSearchInput"
            class="wa-search-input"
            placeholder="Buscar paciente, teléfono o mensaje..."
        >
        <span
            v-if="searchQuery"
            @click="clearSearch"
            style="position: absolute; right: 24px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #94a3b8; font-weight: bold;"
        >✕</span>
    </div>

    <!-- Filtros por Categorías / Nichos en formato Chips modernos -->
    <div class="wa-categories-bar">
        <div class="wa-chip" :class="{ active: tab === 'all' }" @click.prevent="allMessages">
            {{ __('All') }}
            <span class="chip-count">@{{ allCount }}</span>
        </div>

        <div class="wa-chip" :class="{ active: tab === 'mine' }" @click.prevent="mineMessages">
            {{ __('Mine') }}
            <span class="chip-count">@{{ mineCount }}</span>
        </div>

        <div class="wa-chip" :class="{ active: tab === 'new' }" @click.prevent="newMessages" v-if="newCount > 0">
            No Contestado
            <span class="chip-count">@{{ newCount }}</span>
        </div>

        @if (!empty($grupos))
            @foreach ($grupos as $grupo)
                <div
                    class="wa-chip"
                    :class="{ active: tab === 'group_{{ $grupo['id'] }}' }"
                    @click.prevent="groupMessages({{ $grupo['id'] }})"
                >
                    {{ $grupo['name'] }}
                    <span class="chip-count" v-text="groupNewCounts[{{ $grupo['id'] }}] || 0"></span>
                </div>
            @endforeach
        @endif
    </div>

    <!-- Lista de conversaciones con render progresivo -->
    <div class="wa-contact-list" @scroll.passive="onContactsScroll" v-cloak>
        <div
            v-for="contact in visibleContacts"
            :key="contact.id"
            class="wa-contact-item"
            :class="{ 'is-active': contact.isActive }"
            @click="setCurrentChat(contact.id)"
        >
            <div class="d-flex align-items-start">
                <!-- Avatar -->
                <div class="position-relative mr-3" style="width: 44px; min-width: 44px;">
                    <div
                        v-if="(contact.display_name || contact.name) && (!contact.avatar)"
                        class="avatar avatar-content rounded-circle d-flex align-items-center justify-content-center font-weight-bold text-white"
                        :style="contact.is_inactive_only
                            ? 'width: 44px; height: 44px; background: linear-gradient(135deg, #dc2626, #ef4444); font-size: 1rem;'
                            : 'width: 44px; height: 44px; background: linear-gradient(135deg, #00a884, #0284c7); font-size: 1rem;'"
                    >
                        @{{ (contact.display_name || contact.name)[0] }}
                    </div>
                    <img
                        v-if="contact.avatar"
                        alt="avatar"
                        loading="lazy"
                        decoding="async"
                        :src="contact.avatar"
                        class="avatar rounded-circle shadow-sm"
                        style="width: 44px; height: 44px; object-fit: cover;"
                    >
                </div>

                <!-- Contenido del contacto -->
                <div style="flex: 1; min-width: 0;">
                    <div class="d-flex justify-content-between align-items-baseline mb-1">
                        <div class="d-flex align-items-center" style="min-width: 0; max-width: 74%; gap: 5px;">
                            <h5
                                class="mb-0 text-truncate font-weight-bold"
                                style="font-size: 0.9rem; color: #111b21;"
                                :title="contact.display_name || contact.name"
                            >
                                @{{ contact.display_name || contact.name }}
                            </h5>
                            <span
                                v-if="contact.is_inactive_only"
                                class="badge badge-danger flex-shrink-0"
                                style="font-size: 0.6rem; font-weight: 800; padding: 2px 5px;"
                            >
                                INACTIVO
                            </span>
                        </div>
                        <span class="text-xs" style="color: #667781; white-space: nowrap; font-size: 0.72rem;">
                            @{{ contact._timeAgo }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <p
                            class="mb-0 text-truncate"
                            :style="{
                                fontSize: '0.82rem',
                                color: contact.is_last_message_by_contact == 1 ? '#111b21' : '#667781',
                                fontWeight: contact.is_last_message_by_contact == 1 ? '700' : '400',
                                maxWidth: '90%'
                            }"
                        >
                            @{{ contact.last_message }}
                        </p>
                        <span v-if="contact.is_last_message_by_contact == 1" class="wa-unread-dot" title="Mensaje pendiente de responder"></span>
                    </div>

                    <!-- Etiquetas / Nichos directos desde contact.groups -->
                    <div class="d-flex flex-wrap mt-1" v-if="contact.groups && contact.groups.length > 0">
                        <span
                            v-for="group in contact.groups"
                            :key="group.id"
                            class="wa-niche-badge"
                        >
                            @{{ group.name }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="contacts.length > visibleLimit" class="text-center py-2">
            <button
                type="button"
                @click="loadMoreContacts"
                class="btn btn-sm btn-light border text-muted"
                style="border-radius: 16px; font-size: 0.74rem; font-weight: 600;"
            >
                Mostrar más (@{{ contacts.length - visibleLimit }} restantes)
            </button>
        </div>

        <div v-if="contacts.length === 0" class="text-center p-4 mt-3">
            <p class="text-muted text-sm mb-0">{{ __('No se encontraron conversaciones en este filtro.') }}</p>
        </div>
    </div>
</div>