@extends('layouts.app', ['title' => __('Chat'), 'hideActions'=>true ])
@section('content')
<style>
    /* Bloqueo total de elementos crudos antes de que inicie Vue */
    [v-cloak] {
        display: none !important;
    }

    /* Ocultar cualquier footer residual del layout principal en la vista de chat */
    footer, .footer {
        display: none !important;
    }

    /* Contenedor general del módulo de chat a pantalla completa */
    .wa-app-wrapper {
        height: calc(100vh - 24px);
        min-height: 600px;
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        display: flex;
        border: 1px solid #e2e8f0;
    }

    /* Panel Izquierdo: Conversaciones */
    .wa-sidebar {
        border-right: 1px solid #e2e8f0;
        background: #ffffff;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    /* Buscador rápido */
    .wa-search-box {
        padding: 10px 14px;
        background: #ffffff;
        border-bottom: 1px solid #f1f5f9;
        position: relative;
    }
    .wa-search-icon {
        position: absolute;
        left: 26px;
        top: 50%;
        transform: translateY(-50%);
        color: #64748b;
        font-size: 0.85rem;
        pointer-events: none;
    }
    .wa-search-input {
        background: #f0f2f5;
        border: 1px solid transparent;
        border-radius: 20px;
        padding: 7px 32px 7px 34px;
        font-size: 0.85rem;
        width: 100%;
        transition: all 0.2s;
        color: #111b21;
    }
    .wa-search-input:focus {
        background: #ffffff;
        border-color: #00a884;
        outline: none;
        box-shadow: 0 0 0 2px rgba(0, 168, 132, 0.15);
    }

    /* Barra de Categorías / Nichos (Chips modernos) */
    .wa-categories-bar {
        padding: 8px 12px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        max-height: 118px;
        overflow-y: auto;
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
    }
    .wa-chip {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 16px;
        font-size: 0.71rem;
        font-weight: 600;
        cursor: pointer;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #475569;
        transition: all 0.15s ease;
        user-select: none;
        line-height: 1.2;
    }
    .wa-chip:hover {
        background: #f1f5f9;
        border-color: #94a3b8;
    }
    .wa-chip.active {
        background: #00a884;
        color: #ffffff;
        border-color: #00a884;
        box-shadow: 0 2px 5px rgba(0, 168, 132, 0.25);
    }
    .wa-chip .chip-count {
        margin-left: 5px;
        padding: 1px 6px;
        border-radius: 10px;
        font-size: 0.66rem;
        background: #e2e8f0;
        color: #1e293b;
    }
    .wa-chip.active .chip-count {
        background: rgba(255, 255, 255, 0.25);
        color: #ffffff;
    }

    /* Lista de contactos */
    .wa-contact-list {
        flex: 1;
        overflow-y: auto;
        overflow-x: hidden;
    }
    .wa-contact-item {
        padding: 10px 14px;
        border-bottom: 1px solid #f1f5f9;
        cursor: pointer;
        transition: background-color 0.15s ease;
        position: relative;
    }
    .wa-contact-item:hover {
        background-color: #f8fafc;
    }
    .wa-contact-item.is-active {
        background-color: #e8f5e9;
        border-left: 4px solid #00a884;
    }
    .wa-unread-dot {
        width: 9px;
        height: 9px;
        background-color: #25d366;
        border-radius: 50%;
        display: inline-block;
        flex-shrink: 0;
        box-shadow: 0 0 0 2px rgba(37, 211, 102, 0.25);
    }
    .wa-niche-badge {
        font-size: 0.64rem;
        padding: 2px 7px;
        border-radius: 5px;
        background-color: #e0f2fe;
        color: #0369a1;
        font-weight: 600;
        margin-right: 4px;
        margin-top: 4px;
        display: inline-block;
        letter-spacing: 0.01em;
    }

    /* Panel Derecho: Lienzo de Conversación WhatsApp */
    .wa-chat-area {
        display: flex;
        flex-direction: column;
        height: 100%;
        background-color: #efeae2;
        background-image: radial-gradient(#cbd5e1 0.65px, transparent 0.65px);
        background-size: 18px 18px;
    }

    /* Cabecera del chat activo */
    .wa-chat-header {
        background: #f0f2f5;
        padding: 10px 16px;
        border-bottom: 1px solid #d1d7db;
        z-index: 10;
    }

    /* Contenedor de mensajes */
    .wa-messages-container {
        flex: 1;
        overflow-y: auto;
        overflow-x: hidden;
        padding: 16px 24px;
    }

    /* Separador de fecha estilo WhatsApp */
    .wa-date-pill {
        background-color: #ffffff;
        color: #54656f;
        font-size: 0.74rem;
        font-weight: 600;
        padding: 4px 12px;
        border-radius: 8px;
        box-shadow: 0 1px 2px rgba(11, 20, 26, 0.12);
        display: inline-block;
        text-transform: uppercase;
        letter-spacing: 0.02em;
    }

    /* Contenedor de ancho responsivo del globo */
    .wa-bubble-col {
        max-width: 75%;
    }
    .wa-bubble-col.is-campaign {
        max-width: min(460px, 85%);
    }

    /* Globos / Burbujas de Mensaje */
    .wa-bubble {
        position: relative;
        padding: 7px 11px 5px 11px;
        border-radius: 9px;
        box-shadow: 0 1px 1.5px rgba(11, 20, 26, 0.14);
        font-size: 0.91rem;
        line-height: 1.42;
        word-wrap: break-word;
        overflow-wrap: break-word;
        max-width: 100%;
    }
    /* Asegurar que ninguna imagen o video desborde el globo en móvil */
    .wa-bubble img,
    .wa-bubble .inChatImage {
        max-width: 100% !important;
        width: auto !important;
        height: auto !important;
        max-height: 260px;
        border-radius: 8px;
        object-fit: contain;
        display: block;
    }

    /* Globo Recibido (Paciente -> Blanco a la izquierda) */
    .wa-bubble-in {
        background-color: #ffffff;
        color: #111b21;
        border-top-left-radius: 0px;
    }
    .wa-bubble-in::before {
        content: "";
        position: absolute;
        top: 0;
        left: -8px;
        width: 0;
        height: 0;
        border-top: 8px solid #ffffff;
        border-left: 8px solid transparent;
    }

    /* Globo Enviado (Clínica/Bot -> Verde WhatsApp a la derecha) */
    .wa-bubble-out {
        background-color: #d9fdd3;
        color: #111b21;
        border-top-right-radius: 0px;
        text-align: left;
    }
    .wa-bubble-out::before {
        content: "";
        position: absolute;
        top: 0;
        right: -8px;
        width: 0;
        height: 0;
        border-top: 8px solid #d9fdd3;
        border-right: 8px solid transparent;
    }

    /* Metadatos del globo (Hora y Doble Check) */
    .wa-bubble-meta {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 4px;
        font-size: 0.68rem;
        color: #667781;
        margin-top: 2px;
        line-height: 1;
        user-select: none;
    }

    /* Barra inferior de herramientas / escritura */
    .wa-footer-bar {
        background: #f0f2f5;
        padding: 10px 16px;
        border-top: 1px solid #d1d7db;
    }
    .wa-tool-btn {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        border: none;
        background: transparent;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #54656f;
        transition: background-color 0.15s;
        margin-right: 4px;
    }
    .wa-tool-btn:hover {
        background: rgba(11, 20, 26, 0.08);
    }
    .wa-input-pill {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 22px;
        padding: 9px 18px;
        font-size: 0.92rem;
        color: #111b21;
        width: 100%;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
    }
    .wa-input-pill:focus {
        outline: none;
        border-color: #00a884;
        box-shadow: 0 0 0 2px rgba(0, 168, 132, 0.15);
    }
    .wa-btn-send {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: #00a884;
        color: #ffffff;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.15s ease, background-color 0.15s ease;
        flex-shrink: 0;
    }
    .wa-btn-send:hover {
        background-color: #008f6f;
        transform: scale(1.04);
    }

    /* Scrollbars limpios */
    .scrollable-div::-webkit-scrollbar,
    .wa-contact-list::-webkit-scrollbar,
    .wa-categories-bar::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    .scrollable-div::-webkit-scrollbar-thumb,
    .wa-contact-list::-webkit-scrollbar-thumb,
    .wa-categories-bar::-webkit-scrollbar-thumb {
        background-color: rgba(11, 20, 26, 0.2);
        border-radius: 3px;
    }

    /* Ajustes exclusivos del Chat en versión móvil (PC intacto) */
    @media (max-width: 767.98px) {
        .wa-app-wrapper {
            height: calc(100dvh - 54px);
            min-height: 460px;
            border-radius: 8px;
        }

        .wa-chat-header {
            padding: 7px 10px !important;
        }
        #theChatHeader .avatar,
        #theChatHeader .avatar-content {
            width: 32px !important;
            height: 32px !important;
            font-size: 0.82rem !important;
        }
        #theChatHeader h5 {
            font-size: 0.8rem !important;
            line-height: 1.15 !important;
        }
        #theChatHeader .text-xs {
            font-size: 0.68rem !important;
        }
        #theChatHeader .badge {
            font-size: 0.62rem !important;
            padding: 2px 6px !important;
        }
        #theChatHeader .btn-sm,
        #theChatHeader .dropdown-toggle {
            font-size: 0.68rem !important;
            padding: 2px 7px !important;
            line-height: 1.25 !important;
        }
        #theChatHeader .bg-white.border.rounded {
            height: 26px !important;
            padding-top: 1px !important;
            padding-bottom: 1px !important;
        }
        #theChatHeader .mt-2.pt-2 {
            margin-top: 6px !important;
            padding-top: 6px !important;
        }
        #theChatHeader .mb-2 {
            margin-bottom: 5px !important;
        }
        #theChatHeader #observaciones {
            font-size: 0.72rem !important;
            width: 100% !important;
        }

        .wa-contact-item {
            padding: 8px 10px;
        }
        .wa-contact-item h5 {
            font-size: 0.82rem !important;
        }
        .wa-messages-container {
            padding: 10px 10px;
        }
        .wa-bubble-col,
        .wa-bubble-col.is-campaign {
            max-width: 88% !important;
        }
        .wa-bubble {
            font-size: 0.82rem;
            padding: 6px 9px 4px 9px;
        }
        .wa-footer-bar {
            padding: 6px 8px;
        }
        .wa-tool-btn {
            width: 32px;
            height: 32px;
            margin-right: 1px;
        }
        .wa-input-pill {
            padding: 7px 12px;
            font-size: 0.84rem;
        }
        .fg-emoji-picker {
            width: 92vw !important;
            max-width: 340px !important;
            left: 4vw !important;
            bottom: 70px !important;
            top: auto !important;
        }
    }
</style>

<div class="col-12">
    @include('partials.flash')
</div>
<div class="container-fluid pt-2 pb-1 px-2" id="chatList" v-cloak>
    <div class="row mx-0 wa-app-wrapper">
        <div v-if="conversationsShown" class="col-lg-4 col-md-5 col-12 px-0 h-100">
            @include('wpbox::chat.conversations')
        </div>
        <div v-cloak id="chatAndTools" class="col-lg-8 col-md-7 col-12 px-0 h-100 wa-chat-area" v-if="activeChat && activeChat.name">
            @include('wpbox::chat.chat')
            @include('wpbox::chat.tools')
        </div>
        <div v-cloak class="col-lg-8 col-md-7 d-none d-md-flex align-items-center justify-content-center h-100 wa-chat-area" v-else>
            <div class="text-center p-4" style="background: rgba(255,255,255,0.9); border-radius: 16px; max-width: 420px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                <div class="mb-3" style="font-size: 3rem;">💬</div>
                <h4 class="text-dark mb-1">Selecciona una conversación</h4>
                <p class="text-muted text-sm mb-0">Elige un paciente de la lista izquierda o filtra por categoría clínica para ver e iniciar el seguimiento por WhatsApp.</p>
            </div>
        </div>
    </div>
</div>
@include('wpbox::chat.scripts')

<script src="{{ asset('vendor/emoji/emojiPicker.js') }}"></script>
@endsection