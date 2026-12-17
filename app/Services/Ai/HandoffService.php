<?php

namespace App\Services\Ai;

use App\Events\AiHandoffAlertEvent;
use App\Models\AiHandoffAlert;
use App\Models\Company;
use App\Models\Doctor;
use App\Models\User;
use App\Services\DoctorBlockService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Modules\Wpbox\Events\AgentReplies;
use Modules\Wpbox\Events\Chatlistchange;
use Modules\Wpbox\Models\Contact;
use Modules\Wpbox\Models\Message;

class HandoffService
{
    public const DEFAULT_RECEPTION_SCHEDULE = 'Lun-Vie 09:00-14:00, 16:00-20:00; Sab 09:00-14:00';
    public const DEFAULT_PAUSE_MINUTES = 20;

    public function __construct(
        private readonly PatientIdentityService $patientIdentityService,
        private readonly DoctorBlockService $doctorBlockService
    ) {
    }

    /**
     * Evalúa si la recepción está en horario laboral y si hoy NO es día festivo / inhábil.
     *
     * @return array{open: bool, is_holiday: bool, holiday_reason: ?string, schedule_text: string}
     */
    public function evaluateReceptionAvailability(Company $company): array
    {
        $tz = trim((string) $company->getConfig('time_zone', config('app.timezone', 'America/Mexico_City')));
        try {
            $now = Carbon::now($tz);
        } catch (\Throwable $e) {
            $now = Carbon::now();
        }

        $scheduleText = trim((string) $company->getConfig('gemini_reception_schedule', self::DEFAULT_RECEPTION_SCHEDULE));
        if ($scheduleText === '') {
            $scheduleText = self::DEFAULT_RECEPTION_SCHEDULE;
        }

        // 1. Verificar días festivos / inhábiles globales usando DoctorBlockService
        $activeDoctorIds = Doctor::withoutGlobalScopes()
            ->where('company_id', $company->id)
            ->where('activo', 1)
            ->pluck('id');

        if ($activeDoctorIds->isNotEmpty()) {
            $todayStr = $now->toDateString();
            $allBlockedFullDay = true;
            $holidayReason = null;

            foreach ($activeDoctorIds as $docId) {
                $blocks = $this->doctorBlockService->getEffectiveBlocksForDoctorDate((int) $docId, $todayStr, (int) $company->id);
                $fullDay = $blocks->first(fn (array $b) => (bool) ($b['todo_el_dia'] ?? false));
                if (! $fullDay) {
                    $allBlockedFullDay = false;
                    break;
                }
                if ($holidayReason === null && ! empty($fullDay['motivo'])) {
                    $holidayReason = (string) $fullDay['motivo'];
                }
            }

            if ($allBlockedFullDay) {
                return [
                    'open' => false,
                    'is_holiday' => true,
                    'holiday_reason' => $holidayReason ?: 'Día inhábil / festivo',
                    'schedule_text' => $scheduleText,
                ];
            }
        }

        // 2. Evaluar horario configurado de recepción
        $isOpen = $this->matchesSchedule($scheduleText, $now);

        return [
            'open' => $isOpen,
            'is_holiday' => false,
            'holiday_reason' => null,
            'schedule_text' => $scheduleText,
        ];
    }

    /**
     * Pausa temporalmente el bot para este contacto y sus hermanos cuando un humano interviene.
     * NO apaga enabled_bot; al vencer el tiempo se reactiva automáticamente.
     */
    public function pauseBotForHumanReply(int $companyId, int $contactId): ?Carbon
    {
        $company = Company::find($companyId);
        if (! $company) {
            return null;
        }

        $minutes = max(0, (int) $company->getConfig('gemini_human_pause_minutes', self::DEFAULT_PAUSE_MINUTES));
        if ($minutes === 0) {
            return null;
        }

        $contact = Contact::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->find($contactId);

        if (! $contact) {
            return null;
        }

        $pauseUntil = now()->addMinutes($minutes);
        $variants = $this->patientIdentityService->getPhoneVariants($contact->phone);

        Contact::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where(function ($q) use ($contact, $variants) {
                $q->where('id', $contact->id);
                if (! empty($variants)) {
                    $q->orWhereIn('phone', $variants);
                }
            })
            ->update([
                'bot_paused_until' => $pauseUntil,
            ]);

        return $pauseUntil;
    }

    /**
     * Marca como atendidas todas las alertas pendientes de un teléfono y notifica a las demás pantallas.
     */
    public function markPendingAlertsAttended(int $companyId, string $phone, ?User $user = null): int
    {
        $normPhone = $this->patientIdentityService->normalizePhone($phone);
        if ($normPhone === '') {
            return 0;
        }

        $pending = AiHandoffAlert::where('company_id', $companyId)
            ->where('phone_normalized', $normPhone)
            ->where('status', 'pending')
            ->get();

        if ($pending->isEmpty()) {
            return 0;
        }

        $now = now();
        $userId = $user ? (int) $user->id : null;
        $userName = $user ? (string) $user->name : 'Recepción';

        AiHandoffAlert::where('company_id', $companyId)
            ->where('phone_normalized', $normPhone)
            ->where('status', 'pending')
            ->update([
                'status' => 'attended',
                'attended_by_user_id' => $userId,
                'attended_by_name' => $userName,
                'attended_at' => $now,
            ]);

        foreach ($pending as $alert) {
            $alert->status = 'attended';
            $alert->attended_by_user_id = $userId;
            $alert->attended_by_name = $userName;
            $alert->attended_at = $now;

            try {
                event(new AiHandoffAlertEvent($companyId, 'attended', $alert));
            } catch (\Throwable $e) {
                Log::warning('[HANDOFF] Error emitiendo evento attended', ['error' => $e->getMessage()]);
            }
        }

        return $pending->count();
    }

    /**
     * Transfiere la conversación a recepción SOLO si está dentro de horario laboral y no es festivo.
     * En lugar de apagar enabled_bot, aplica pausa temporal (bot_paused_until) y dispara modal global.
     *
     * @return array<string, mixed>
     */
    public function transferToHuman(
        int $companyId,
        int $contactId,
        string $reason,
        ?string $summary = null
    ): array {
        $company = Company::find($companyId);
        $contact = Contact::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->find($contactId);

        if (! $company || ! $contact) {
            return ['transferred' => false, 'error' => 'Contacto o compañía no encontrados.'];
        }

        // 1. Validar horario de recepción y días festivos
        $availability = $this->evaluateReceptionAvailability($company);
        if (! $availability['open']) {
            return [
                'transferred' => false,
                'outside_reception_hours' => true,
                'is_holiday' => $availability['is_holiday'],
                'holiday_reason' => $availability['holiday_reason'],
                'reception_schedule' => $availability['schedule_text'],
                'instruction' => $availability['is_holiday']
                    ? 'Hoy es día inhábil/festivo ('.$availability['holiday_reason'].') y recepción no labora. Informa amablemente que recepción no está disponible hoy, comparte el horario habitual ('.$availability['schedule_text'].') y ofrece seguir ayudándole automáticamente con citas o información.'
                    : 'Recepción se encuentra fuera de horario laboral en este momento. Informa amablemente el horario de atención de recepción ('.$availability['schedule_text'].') y ofrece seguir ayudándole automáticamente con citas o información general.',
            ];
        }

        // 2. Pausa temporal parametrizable (NO apaga enabled_bot)
        $pauseUntil = $this->pauseBotForHumanReply($companyId, $contactId);

        $contact->is_last_message_by_contact = 1;
        $contact->last_reply_at = now();
        $contact->save();

        // 3. Nota interna para el historial del chat
        $noteBody = 'Transferido a recepción por IA. Motivo: '.trim($reason);
        if ($summary !== null && trim($summary) !== '') {
            $noteBody .= "\nResumen: ".trim($summary);
        }

        $noteMessage = Message::create([
            'contact_id' => $contact->id,
            'company_id' => $companyId,
            'value' => $noteBody,
            'header_text' => 'Transferencia a Recepción',
            'header_image' => '',
            'header_document' => '',
            'header_video' => '',
            'header_location' => '',
            'header_audio' => '',
            'is_message_by_contact' => false,
            'is_campign_messages' => false,
            'status' => 4,
            'buttons' => '[]',
            'components' => '',
            'is_note' => true,
            'sender_name' => 'Asistente IA',
            'fb_message_id' => null,
        ]);

        // 4. Obtener último mensaje del paciente para mostrar en el modal global
        $siblingIds = $this->patientIdentityService->getAllSiblingContactIdsByPhone($companyId, (string) $contact->phone);
        $lastInbound = Message::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->whereIn('contact_id', ! empty($siblingIds) ? $siblingIds : [$contact->id])
            ->where('is_message_by_contact', 1)
            ->orderByDesc('id')
            ->first();

        $lastMsgText = $lastInbound
            ? (trim((string) $lastInbound->value) !== '' ? trim((string) $lastInbound->value) : '[Nota de voz / Multimedia]')
            : '';

        $normPhone = $this->patientIdentityService->normalizePhone((string) $contact->phone);

        // 5. Registrar alerta y emitir modal global en tiempo real a todas las pantallas activas
        $alert = AiHandoffAlert::create([
            'company_id' => $companyId,
            'contact_id' => (int) $contact->id,
            'phone_normalized' => $normPhone !== '' ? $normPhone : (string) $contact->id,
            'patient_name' => (string) $contact->name,
            'phone' => (string) $contact->phone,
            'reason' => mb_substr(trim($reason), 0, 255),
            'summary' => $summary !== null ? trim($summary) : null,
            'last_message' => $lastMsgText,
            'status' => 'pending',
        ]);

        try {
            event(new AiHandoffAlertEvent($companyId, 'created', $alert));
        } catch (\Throwable $e) {
            Log::warning('[HANDOFF] Error emitiendo alerta modal Pusher', ['error' => $e->getMessage()]);
        }

        $companyUser = $company->user;
        if ($companyUser) {
            event(new AgentReplies($companyUser, $noteMessage, $contact));
        }
        event(new Chatlistchange($contact->id, $companyId));

        return [
            'transferred' => true,
            'contact_id' => (int) $contact->id,
            'alert_id' => (int) $alert->id,
            'note_message_id' => (int) $noteMessage->id,
            'bot_paused_until' => $pauseUntil?->format('H:i'),
            'reception_only_notice' => 'Indica claramente al paciente que el doctor no se encuentra disponible por WhatsApp y que en breve será atendido únicamente por la recepcionista.',
        ];
    }

    private function matchesSchedule(string $scheduleText, Carbon $now): bool
    {
        $dayMap = [
            'dom' => 0, 'domingo' => 0,
            'lun' => 1, 'lunes' => 1,
            'mar' => 2, 'martes' => 2,
            'mie' => 3, 'miercoles' => 3,
            'jue' => 4, 'jueves' => 4,
            'vie' => 5, 'viernes' => 5,
            'sab' => 6, 'sabado' => 6,
        ];

        $normalized = mb_strtolower($scheduleText, 'UTF-8');
        $normalized = str_replace(['á', 'é', 'í', 'ó', 'ú'], ['a', 'e', 'i', 'o', 'u'], $normalized);

        $currentDay = (int) $now->dayOfWeek;
        $currentTime = $now->format('H:i');

        $segments = preg_split('/[;\r\n]+/', $normalized) ?: [];

        foreach ($segments as $segment) {
            $segment = trim($segment);
            if ($segment === '') {
                continue;
            }

            if (! preg_match_all('/(\d{1,2}:\d{2})\s*-\s*(\d{1,2}:\d{2})/', $segment, $timeMatches, PREG_SET_ORDER)) {
                continue;
            }

            // Extraer parte de días antes del primer horario
            $firstPos = strpos($segment, $timeMatches[0][0]);
            $daysPart = $firstPos !== false ? trim(substr($segment, 0, $firstPos)) : '';
            $daysPart = trim($daysPart, ": \t");

            $allowedDays = [];
            if ($daysPart === '' || str_contains($daysPart, 'todos')) {
                $allowedDays = [0, 1, 2, 3, 4, 5, 6];
            } else {
                $tokens = preg_split('/[\s,]+/', $daysPart) ?: [];
                foreach ($tokens as $token) {
                    if (str_contains($token, '-')) {
                        [$d1, $d2] = array_pad(explode('-', $token, 2), 2, '');
                        $k1 = substr($d1, 0, 3);
                        $k2 = substr($d2, 0, 3);
                        if (isset($dayMap[$k1], $dayMap[$k2])) {
                            $startD = $dayMap[$k1];
                            $endD = $dayMap[$k2];
                            if ($startD <= $endD) {
                                for ($d = $startD; $d <= $endD; $d++) {
                                    $allowedDays[] = $d;
                                }
                            } else {
                                for ($d = $startD; $d <= 6; $d++) {
                                    $allowedDays[] = $d;
                                }
                                for ($d = 0; $d <= $endD; $d++) {
                                    $allowedDays[] = $d;
                                }
                            }
                        }
                    } else {
                        $k = substr($token, 0, 3);
                        if (isset($dayMap[$k])) {
                            $allowedDays[] = $dayMap[$k];
                        }
                    }
                }
            }

            if (! in_array($currentDay, $allowedDays, true)) {
                continue;
            }

            foreach ($timeMatches as $tm) {
                $startTime = sprintf('%02d:%02d', ...(array_map('intval', explode(':', $tm[1]))));
                $endTime = sprintf('%02d:%02d', ...(array_map('intval', explode(':', $tm[2]))));

                if ($currentTime >= $startTime && $currentTime < $endTime) {
                    return true;
                }
            }
        }

        return false;
    }
}