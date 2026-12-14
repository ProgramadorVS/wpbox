(function () {
    var injectDiv = "embed-whatsapp-chat";
    var config = {
        url: @json($url),
        logo: @json($logo),
        chatlink: @json($chatlink),
        header_text: @json($header_text),
        header_subtext: @json($header_subtext),
        message: @json($message),
        button_text: @json($button_text ?: 'Iniciar chat por WhatsApp'),
        widget_type: String(@json($widget_type ?? '1')),
        placeholder: @json($input_field_placeholder ?: 'Escribe tu mensaje...'),
        button_color: @json($button_color ?: '#14c656'),
        header_color: @json($header_color ?: '#006654')
    };

    function escapeHtml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    var root = ':root { --chat-opened-bg-color: ' + config.button_color + '; --chat-wrapper-bg-color: #efe8e0; --chat-head-bg-color: ' + config.header_color + '; --chat-button-bg-color: ' + config.button_color + '; --chat-vendor-bubble-bg-color: #FFFFFF; --chat-text-color: #1f2937; --chat-box-shadow-color: rgba(0, 0, 0, 0.14); --chat-border-radius: 16px; --chat-wrapper-bg-img: url(\'' + config.url + 'bg-chat.png\'); }';

    var rules = '#whatsAppChatOpener::after,#whatsAppChatOpener::before{background-color:var(--chat-button-bg-color);background-repeat:no-repeat;border-radius:50px}.mobidonia_whatsapp_popup{font:400 14px/18px system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;text-rendering:optimizeLegibility;position:relative;z-index:9999}#whatsAppChatOpener{position:fixed;right:26px;bottom:22px;height:62px;width:62px;text-align:center;border-radius:50px;font-size:30px;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;padding-top:0;z-index:2;box-shadow:0 8px 22px rgba(0,0,0,.22)}#whatsAppChatOpener::before{position:absolute;content:"";width:100%;height:100%;inset:0;background-size:cover;z-index:0;transform:scale(1);transition:.2s}#whatsAppChatOpener::after,.whatsAppChatWrapper::after{position:absolute;width:100%;height:100%;background-image:var(--chat-wrapper-bg-img);background-size:cover;z-index:-1;content:"";inset:0}#whatsAppChatOpener:hover::before{filter:brightness(.94)}#whatsAppChatOpener i{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%) rotate(0);transition:transform .2s linear}#whatsAppChatOpener i.mob_whats_opened{opacity:0;pointer-events:none;transition:transform .2s linear,opacity .1s}#whatsAppChatClick:checked~#whatsAppChatOpener i.mob_whats_opened{opacity:1;pointer-events:auto;transform:translate(-50%,-50%) rotate(90deg)}#whatsAppChatClick:checked~#whatsAppChatOpener i.mob_whats_closed{opacity:0;pointer-events:none}.whatsAppChatWrapper{position:fixed;right:26px;bottom:0;width:340px;max-width:calc(100vw - 32px);margin-bottom:24px;background-color:var(--chat-wrapper-bg-color);border-radius:var(--chat-border-radius);box-shadow:0 12px 36px var(--chat-box-shadow-color);opacity:0;pointer-events:none;transition:.2s cubic-bezier(.68,-.55,.265,1.55);overflow:hidden}.whatsAppChatWrapper::after{filter:invert(1);mix-blend-mode:overlay;opacity:.8}#whatsAppChatClick:checked~.whatsAppChatWrapper{opacity:1;bottom:76px;pointer-events:auto}.whatsAppChatHeader{display:flex;align-items:center;gap:12px;background:var(--chat-head-bg-color);padding:16px 18px}.whatsAppChatVendor{position:relative;flex-shrink:0}.whatsAppChatVendorLogo{width:48px;height:48px;background-color:#ffffff;border-radius:50%;overflow:hidden;display:flex;align-items:center;justify-content:center}.whatsAppChatVendorLogo img{object-fit:cover;width:100%;height:100%}.whatsAppChatStatus{bottom:1px;right:1px;width:11px;height:11px;box-sizing:border-box;position:absolute;z-index:4;border-radius:50%;border:2px solid #fff;background-color:#22c55e}.whatsAppChatName{line-height:1.25;color:#fff;font-weight:700;font-size:16px}.whatsAppChatStatusText{font-size:12px;font-weight:400;line-height:1.4;color:rgba(255,255,255,.88)}.whatsAppChatBox{display:flex;z-index:1;position:relative;padding:18px 18px 14px;overflow:auto;max-height:300px}.whatsAppChatBubble{display:flex;flex-direction:column;padding:10px 14px;position:relative;z-index:2;color:var(--chat-text-color);font-size:14px;line-height:1.45;max-width:88%;border-radius:0 14px 14px 14px;background-color:var(--chat-vendor-bubble-bg-color);box-shadow:0 1px 2px rgba(0,0,0,.12)}.whatsAppChatBubble svg{position:absolute;top:0;left:-8px;fill:var(--chat-vendor-bubble-bg-color)}.whatsAppChatMessageTime{text-align:right;margin-top:4px;font-size:11px;opacity:.55}.whatsAppChatFooter{display:flex;justify-content:center;background:#fff;padding:12px 16px;border-top:1px solid rgba(0,0,0,.06)}.whatsAppChatButton{position:relative;display:flex;justify-content:center;align-items:center;gap:8px;border-radius:24px;width:100%;border:none;background-color:var(--chat-button-bg-color);padding:11px 20px;box-shadow:0 4px 12px rgba(0,0,0,.15);cursor:pointer;transition:.2s}.whatsAppChatButton:hover{filter:brightness(.95)}.whatsAppChatButton span{font-size:14px;color:#fff;font-weight:700}.whatsAppChatMessageField{display:flex;gap:8px;width:100%;align-items:center}.whatsAppChatMessageField input{flex:1;height:38px;border:1px solid #d1d5db;border-radius:20px;padding:0 14px;font-size:13px;outline:none;color:#111827}.whatsAppChatMessageField input:focus{border-color:var(--chat-button-bg-color)}.whatsAppChatMessageField button{border:none;height:38px;width:38px;border-radius:50%;background-color:var(--chat-button-bg-color);color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0}#whatsAppChatClick{display:none}.icon-small{width:26px;height:26px}';

    var footerHtml = config.widget_type === '2'
        ? '<div class="whatsAppChatFooter"><div class="whatsAppChatMessageField"><input type="text" id="waWidgetInputMsg" placeholder="' + escapeHtml(config.placeholder) + '"><button type="button" id="waWidgetSendBtn" title="Enviar"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg></button></div></div>'
        : '<div class="whatsAppChatFooter"><button type="button" id="waWidgetOpenBtn" class="whatsAppChatButton"><img src="' + config.url + 'whatsapp.svg" class="icon-small" alt=""><span>' + escapeHtml(config.button_text) + '</span></button></div>';

    var now = new Date();
    var hh = String(now.getHours()).padStart(2, '0');
    var mm = String(now.getMinutes()).padStart(2, '0');

    var logoHtml = config.logo
        ? '<img src="' + config.logo + '" alt="Logo">'
        : '<span style="color:' + config.header_color + ';font-weight:800;font-size:18px;">' + escapeHtml((config.header_text || 'W').charAt(0).toUpperCase()) + '</span>';

    var body = '<div class="mobidonia_whatsapp_popup">'
        + '<input type="checkbox" id="whatsAppChatClick">'
        + '<label for="whatsAppChatClick" id="whatsAppChatOpener">'
        + '<i class="mob_whats_closed"><img src="' + config.url + 'mob_whats_closed.svg" class="icon-small" alt=""></i>'
        + '<i class="mob_whats_opened"><img src="' + config.url + 'mob_whats_open.svg" class="icon-small" alt=""></i>'
        + '</label>'
        + '<div class="whatsAppChatWrapper">'
        + '<div class="whatsAppChatHeader">'
        + '<div class="whatsAppChatVendor"><div class="whatsAppChatVendorLogo">' + logoHtml + '</div><div class="whatsAppChatStatus"></div></div>'
        + '<div class="whatsAppChatTitle"><div class="whatsAppChatName">' + escapeHtml(config.header_text) + '</div><div class="whatsAppChatStatusText">' + escapeHtml(config.header_subtext) + '</div></div>'
        + '</div>'
        + '<div class="whatsAppChatBox"><div class="whatsAppChatBubble">'
        + '<svg xmlns="http://www.w3.org/2000/svg" width="9" height="17" viewBox="0 0 9 17"><path d="M0.772965 3.01404C-0.0113096 1.68077 0.950002 0 2.49683 0H9V17L0.772965 3.01404Z"></path></svg>'
        + '<div id="theMessage">' + escapeHtml(config.message).replace(/\n/g, '<br />') + '</div>'
        + '<div class="whatsAppChatMessageTime">' + hh + ':' + mm + '</div>'
        + '</div></div>'
        + footerHtml
        + '</div></div>';

    function mountWidget() {
        var el = document.getElementById(injectDiv);
        if (!el) return;
        el.innerHTML = '<style>' + root + rules + '</style>' + body;

        var openBtn = document.getElementById('waWidgetOpenBtn');
        if (openBtn) {
            openBtn.addEventListener('click', function () {
                window.open(config.chatlink, '_blank', 'noopener,noreferrer');
            });
        }

        var sendBtn = document.getElementById('waWidgetSendBtn');
        var inputEl = document.getElementById('waWidgetInputMsg');
        if (sendBtn && inputEl) {
            var sendAction = function () {
                var txt = (inputEl.value || '').trim();
                var target = txt ? (config.chatlink + '?text=' + encodeURIComponent(txt)) : config.chatlink;
                window.open(target, '_blank', 'noopener,noreferrer');
            };
            sendBtn.addEventListener('click', sendAction);
            inputEl.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    sendAction();
                }
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', mountWidget);
    } else {
        mountWidget();
    }
})();