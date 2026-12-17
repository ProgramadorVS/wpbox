@php
    $handoffUser = auth()->user();
    $handoffCompanyId = null;
    if ($handoffUser) {
        if (session()->has('company_id')) {
            $handoffCompanyId = (int) session('company_id');
        } elseif (! empty($handoffUser->company_id)) {
            $handoffCompanyId = (int) $handoffUser->company_id;
        } elseif ($handoffUser->company) {
            $handoffCompanyId = (int) $handoffUser->company->id;
        }
    }
@endphp

@if($handoffCompanyId)
<style>
    .ai-handoff-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.58);
        backdrop-filter: blur(2px);
        z-index: 10950;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }
    .ai-handoff-overlay.is-visible {
        display: flex;
    }
    .ai-handoff-card {
        width: 100%;
        max-width: 520px;
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.35);
        overflow: hidden;
        border: 2px solid #f59e0b;
        animation: aiHandoffPop 0.2s ease-out;
    }
    @keyframes aiHandoffPop {
        from { transform: scale(0.95); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
    .ai-handoff-header {
        background: linear-gradient(135deg, #d97706, #f59e0b);
        color: #ffffff;
        padding: 14px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .ai-handoff-header.is-attended {
        background: linear-gradient(135deg, #059669, #10b981);
    }
    .ai-handoff-title {
        font-size: 0.95rem;
        font-weight: 800;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .ai-handoff-body {
        padding: 18px;
        font-size: 0.88rem;
        color: #1e293b;
    }
    .ai-handoff-patient {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 12px;
        margin-bottom: 12px;
    }
    .ai-handoff-msg-box {
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-radius: 10px;
        padding: 10px 12px;
        margin-bottom: 12px;
        white-space: pre-wrap;
        word-break: break-word;
    }
    .ai-handoff-meta {
        font-size: 0.78rem;
        color: #475569;
        margin-bottom: 6px;
    }
    .ai-handoff-footer {
        padding: 12px 18px 16px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
    }
    .ai-handoff-attended-banner {
        display: none;
        background: #ecfdf5;
        border: 1px solid #6ee7b7;
        color: #065f46;
        border-radius: 10px;
        padding: 10px 12px;
        font-weight: 700;
        margin-bottom: 10px;
        text-align: center;
    }
</style>

<div id="aiHandoffOverlay" class="ai-handoff-overlay" role="dialog" aria-modal="true" aria-labelledby="aiHandoffTitle">
    <div class="ai-handoff-card">
        <div id="aiHandoffHeader" class="ai-handoff-header">
            <h5 id="aiHandoffTitle" class="ai-handoff-title">
                <span>🔔</span>
                <span id="aiHandoffHeaderText">Paciente solicita atención de Recepción</span>
            </h5>
            <span id="aiHandoffTime" style="font-size: 0.78rem; font-weight: 700; opacity: 0.95;"></span>
        </div>
        <div class="ai-handoff-body">
            <div id="aiHandoffAttendedBanner" class="ai-handoff-attended-banner"></div>

            <div class="ai-handoff-patient">
                <div style="font-weight: 800; font-size: 0.96rem; color: #0f172a;" id="aiHandoffPatientName"></div>
                <div style="font-size: 0.82rem; color: #475569;" id="aiHandoffPatientPhone"></div>
            </div>

            <div class="ai-handoff-meta">
                <strong>Motivo:</strong> <span id="aiHandoffReason"></span>
            </div>

            <div id="aiHandoffSummaryWrap" class="ai-handoff-meta" style="display: none;">
                <strong>Resumen IA:</strong> <span id="aiHandoffSummary"></span>
            </div>

            <div class="ai-handoff-meta" style="margin-top: 10px;"><strong>Último mensaje del paciente:</strong></div>
            <div id="aiHandoffLastMsg" class="ai-handoff-msg-box"></div>
        </div>
        <div class="ai-handoff-footer">
            <button type="button" id="aiHandoffDismissBtn" class="btn btn-sm btn-outline-secondary" style="border-radius: 9px; font-weight: 700;">
                Cerrar aviso
            </button>
            <div class="d-flex align-items-center" style="gap: 8px;">
                <span id="aiHandoffQueueBadge" class="badge badge-warning" style="display: none; font-size: 0.74rem;"></span>
                <button type="button" id="aiHandoffGoChatBtn" class="btn btn-sm btn-success" style="background: #00a884; border-color: #00a884; border-radius: 9px; font-weight: 700; padding: 8px 16px;">
                    Ir al chat a contestar
                </button>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var COMPANY_ID = {{ (int) $handoffCompanyId }};
    var PENDING_URL = "{{ route('ai.handoff.pending') }}";
    var ATTEND_URL_TEMPLATE = "{{ route('ai.handoff.attend', ['alertId' => '__ID__']) }}";
    var CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    var overlay = document.getElementById('aiHandoffOverlay');
    var headerEl = document.getElementById('aiHandoffHeader');
    var headerTextEl = document.getElementById('aiHandoffHeaderText');
    var timeEl = document.getElementById('aiHandoffTime');
    var bannerEl = document.getElementById('aiHandoffAttendedBanner');
    var nameEl = document.getElementById('aiHandoffPatientName');
    var phoneEl = document.getElementById('aiHandoffPatientPhone');
    var reasonEl = document.getElementById('aiHandoffReason');
    var summaryWrap = document.getElementById('aiHandoffSummaryWrap');
    var summaryEl = document.getElementById('aiHandoffSummary');
    var lastMsgEl = document.getElementById('aiHandoffLastMsg');
    var queueBadge = document.getElementById('aiHandoffQueueBadge');
    var goChatBtn = document.getElementById('aiHandoffGoChatBtn');
    var dismissBtn = document.getElementById('aiHandoffDismissBtn');

    var alertQueue = [];
    var currentAlert = null;
    var dismissedIds = new Set();
    var closeTimer = null;

    function playChime() {
        try {
            var AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (!AudioCtx) return;
            var ctx = new AudioCtx();
            var osc = ctx.createOscillator();
            var gain = ctx.createGain();
            osc.type = 'sine';
            osc.frequency.setValueAtTime(880, ctx.currentTime);
            osc.frequency.exponentialRampToValueAtTime(660, ctx.currentTime + 0.18);
            gain.gain.setValueAtTime(0.08, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.25);
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start();
            osc.stop(ctx.currentTime + 0.26);
        } catch (e) {}
    }

    function isAlreadyViewingContactChat(contactId) {
        var path = window.location.pathname || '';
        if (path.indexOf('/chat') === -1) return false;
        var params = new URLSearchParams(window.location.search);
        return String(params.get('contact_id') || '') === String(contactId);
    }

    function renderCurrentAlert() {
        if (!currentAlert) {
            overlay.classList.remove('is-visible');
            return;
        }

        headerEl.classList.remove('is-attended');
        headerTextEl.textContent = 'Paciente solicita atención de Recepción';
        bannerEl.style.display = 'none';
        bannerEl.textContent = '';

        nameEl.textContent = currentAlert.patient_name || 'Paciente';
        phoneEl.textContent = 'WhatsApp: ' + (currentAlert.phone || '');
        reasonEl.textContent = currentAlert.reason || 'Solicitud de atención';
        timeEl.textContent = currentAlert.created_at_human || '';

        if (currentAlert.summary) {
            summaryEl.textContent = currentAlert.summary;
            summaryWrap.style.display = 'block';
        } else {
            summaryWrap.style.display = 'none';
        }

        lastMsgEl.textContent = currentAlert.last_message || '(Sin texto en último mensaje)';

        if (alertQueue.length > 0) {
            queueBadge.textContent = '+' + alertQueue.length + ' pendiente(s)';
            queueBadge.style.display = 'inline-block';
        } else {
            queueBadge.style.display = 'none';
        }

        goChatBtn.disabled = false;
        goChatBtn.textContent = 'Ir al chat a contestar';
        overlay.classList.add('is-visible');
    }

    function enqueueAlert(alertObj, withSound) {
        if (!alertObj || !alertObj.id) return;
        if (alertObj.status === 'attended') return;
        if (dismissedIds.has(alertObj.id)) return;
        if (isAlreadyViewingContactChat(alertObj.contact_id)) return;

        if (currentAlert && currentAlert.id === alertObj.id) return;
        if (alertQueue.some(function (a) { return a.id === alertObj.id; })) return;

        if (!currentAlert) {
            currentAlert = alertObj;
            renderCurrentAlert();
        } else {
            alertQueue.push(alertObj);
            renderCurrentAlert();
        }

        if (withSound) {
            playChime();
        }
    }

    function showNextOrClose() {
        if (closeTimer) {
            clearTimeout(closeTimer);
            closeTimer = null;
        }
        currentAlert = alertQueue.length > 0 ? alertQueue.shift() : null;
        renderCurrentAlert();
    }

    function handleAttendedEvent(alertObj) {
        if (!alertObj) return;
        alertQueue = alertQueue.filter(function (a) {
            return a.id !== alertObj.id && String(a.contact_id) !== String(alertObj.contact_id);
        });

        if (currentAlert && (currentAlert.id === alertObj.id || String(currentAlert.contact_id) === String(alertObj.contact_id))) {
            headerEl.classList.add('is-attended');
            headerTextEl.textContent = 'Solicitud atendida';
            bannerEl.textContent = 'Atendido por ' + (alertObj.attended_by_name || 'otra asistente');
            bannerEl.style.display = 'block';
            goChatBtn.disabled = true;

            if (closeTimer) clearTimeout(closeTimer);
            closeTimer = setTimeout(function () {
                showNextOrClose();
            }, 1600);
        } else {
            renderCurrentAlert();
        }
    }

    if (dismissBtn) {
        dismissBtn.addEventListener('click', function () {
            if (currentAlert) {
                dismissedIds.add(currentAlert.id);
            }
            showNextOrClose();
        });
    }

    if (goChatBtn) {
        goChatBtn.addEventListener('click', function () {
            if (!currentAlert) return;
            var targetId = currentAlert.id;
            var fallbackUrl = currentAlert.chat_url;

            goChatBtn.disabled = true;
            goChatBtn.textContent = 'Abriendo chat...';

            fetch(ATTEND_URL_TEMPLATE.replace('__ID__', String(targetId)), {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                window.location.href = (data && data.chat_url) ? data.chat_url : fallbackUrl;
            })
            .catch(function () {
                window.location.href = fallbackUrl;
            });
        });
    }

    function fetchPendingAlerts(withSound) {
        fetch(PENDING_URL, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(function (r) { return r.ok ? r.json() : null; })
        .then(function (data) {
            if (!data || !Array.isArray(data.alerts)) return;
            var pendingIds = new Set(data.alerts.map(function (a) { return a.id; }));

            // Si la alerta actual ya fue atendida por otra persona mientras no había Pusher
            if (currentAlert && !pendingIds.has(currentAlert.id)) {
                showNextOrClose();
            }

            data.alerts.slice().reverse().forEach(function (a) {
                enqueueAlert(a, withSound);
            });
        })
        .catch(function () {});
    }

    document.addEventListener('DOMContentLoaded', function () {
        // 1. Revisión inicial al cargar cualquier vista (Calendario, Citas, etc.)
        fetchPendingAlerts(false);

        // 2. Suscripción en tiempo real vía Pusher
        var pusherConnected = false;
        if (typeof window.Pusher !== 'undefined' && typeof PUSHER_APP_KEY !== 'undefined' && PUSHER_APP_KEY) {
            try {
                var handoffPusher = new Pusher(PUSHER_APP_KEY, {
                    cluster: (typeof PUSHER_APP_CLUSTER !== 'undefined' && PUSHER_APP_CLUSTER) ? PUSHER_APP_CLUSTER : 'mt1'
                });
                var channel = handoffPusher.subscribe('company.' + COMPANY_ID + '.handoff');
                channel.bind('handoff.updated', function (payload) {
                    if (!payload || !payload.alert) return;
                    if (payload.action === 'created') {
                        enqueueAlert(payload.alert, true);
                    } else if (payload.action === 'attended') {
                        handleAttendedEvent(payload.alert);
                    }
                });
                pusherConnected = true;
            } catch (e) {
                pusherConnected = false;
            }
        }

        // 3. Polling de respaldo cada 20s si Pusher no está configurado
        if (!pusherConnected) {
            setInterval(function () {
                fetchPendingAlerts(true);
            }, 20000);
        }
    });
})();
</script>
@endif