<?php

namespace App\Services\Ai;

use App\Models\AiInteractionLog;
use App\Models\Company;
use App\Services\Ai\DTOs\AiTurnRequest;
use App\Services\Ai\Providers\GeminiProvider;
use App\Services\Ai\Tools\ToolRegistry;
use App\Services\Whatsapp\BotModeDispatcher;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Modules\Wpbox\Events\AgentReplies;
use Modules\Wpbox\Events\Chatlistchange;
use Modules\Wpbox\Models\Contact;
use Modules\Wpbox\Models\Message;
use Modules\Wpbox\Traits\Whatsapp;

class GeminiReceptionistOrchestrator
{
    use Whatsapp;

    private const MAX_TOOL_ITERATIONS = 8;

    public function __construct(
        private readonly BotModeDispatcher $botModeDispatcher,
        private readonly PatientIdentityService $patientIdentityService,
        private readonly ContextManager $contextManager,
        private readonly PromptBuilder $promptBuilder,
        private readonly AudioMediaLoader $audioMediaLoader,
        private readonly AiProviderFactory $aiProviderFactory,
        private readonly ToolRegistry $toolRegistry
    ) {
    }

    public function processInboundMessage(int $companyId, int $contactId, int $messageId): void
    {
        $company = Company::find($companyId);
        $contact = Contact::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->find($contactId);
        $inboundMessage = Message::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->find($messageId);

        if (! $company || ! $contact || ! $inboundMessage) {
            return;
        }

        $normPhone = $this->patientIdentityService->normalizePhone($contact->phone);
        $lockKey = "gemini_conv:{$companyId}:".($normPhone !== '' ? $normPhone : $contactId);
        $lock = Cache::lock($lockKey, 45);

        try {
            $lock->block(20, function () use ($company, $contactId, $messageId, $normPhone) {
                $this->executeLockedTurn($company, $contactId, $messageId, $normPhone);
            });
        } catch (\Throwable $e) {
            Log::error('[GEMINI][ORCHESTRATOR] Error adquiriendo lock o ejecutando turno', [
                'company_id' => $companyId,
                'contact_id' => $contactId,
                'message_id' => $messageId,
                'error' => $e->getMessage(),
            ]);
        }
    }

    private function executeLockedTurn(Company $company, int $contactId, int $messageId, string $normPhone): void
    {
        $startedAt = microtime(true);
        $companyId = (int) $company->id;

        $contact = Contact::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->find($contactId);
        $inboundMessage = Message::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->find($messageId);

        if (! $contact || ! $inboundMessage) {
            return;
        }

        if ($this->botModeDispatcher->resolveEffectiveModeForPhone($company, (string) $contact->phone) !== BotModeDispatcher::MODE_GEMINI) {
            return;
        }

        if (! $this->botModeDispatcher->isBotEnabledForContact($contact)) {
            return;
        }

        if ((int) ($inboundMessage->ai_bot_has_replied ?? 0) === 1) {
            return;
        }

        $inputType = ! empty($inboundMessage->header_audio)
            ? 'audio'
            : (trim((string) $inboundMessage->value) !== '' ? 'text' : 'other');

        $dailyLimit = (int) $company->getConfig('gemini_daily_limit', 500);
        if ($dailyLimit > 0) {
            $todayCount = AiInteractionLog::where('company_id', $companyId)
                ->whereDate('created_at', today())
                ->where('status', 'ok')
                ->count();

            if ($todayCount >= $dailyLimit) {
                $this->recordLog($companyId, $contactId, $normPhone, $messageId, null, 'gemini', null, $inputType, 'quota_exceeded', [], 0, 0, 0, $startedAt, 'Límite diario de interacciones IA alcanzado.');
                Log::warning('[GEMINI] Cuota diaria alcanzada', ['company_id' => $companyId, 'limit' => $dailyLimit]);

                return;
            }
        }

        $providerName = (string) $company->getConfig('ai_provider', 'gemini');
        $provider = $this->aiProviderFactory->make($providerName);
        $model = trim((string) $company->getConfig('gemini_model', GeminiProvider::DEFAULT_MODEL));
        if ($model === '') {
            $model = GeminiProvider::DEFAULT_MODEL;
        }
        $apiKey = (string) $company->getConfig('gemini_api_key', '');

        if ($inputType === 'other') {
            $replyText = 'Por el momento solo puedo atender mensajes de texto o notas de voz. ¿Podrías indicarme por escrito o audio en qué te puedo ayudar? Si necesitas enviar un estudio o receta, indícame y con gusto te comunico con recepción en horario laboral.';
            $outMsg = $this->sendFinalReplyIfStillAllowed($company, $contact, $inboundMessage, $replyText, false);
            $this->recordLog($companyId, $contactId, $normPhone, $messageId, $outMsg?->id, $provider->getProviderName(), $model, $inputType, $outMsg ? 'ok' : 'discarded_human_takeover', [], 0, 0, 0, $startedAt, null);

            return;
        }

        $audioInline = null;
        if ($inputType === 'audio') {
            $loadedAudio = $this->audioMediaLoader->loadForGemini((string) $inboundMessage->header_audio);
            if (! $loadedAudio['ok']) {
                $replyText = 'Disculpa, no pude escuchar correctamente tu nota de voz. ¿Podrías enviármela de nuevo o escribirme tu mensaje, por favor?';
                $outMsg = $this->sendFinalReplyIfStillAllowed($company, $contact, $inboundMessage, $replyText, false);
                $this->recordLog($companyId, $contactId, $normPhone, $messageId, $outMsg?->id, $provider->getProviderName(), $model, $inputType, 'audio_error', [], 0, 0, 0, $startedAt, $loadedAudio['error'] ?? 'Error de audio');

                return;
            }
            $audioInline = [
                'mime_type' => $loadedAudio['mime_type'],
                'data' => $loadedAudio['data'],
            ];
        }

        $context = $this->contextManager->loadOrCreate($companyId, (string) $contact->phone, $contactId);
        $systemPrompt = $this->promptBuilder->buildSystemPrompt($company, $context);
        $contents = $this->contextManager->buildContents($companyId, (string) $contact->phone, $inboundMessage, $audioInline);
        $toolDeclarations = $this->toolRegistry->getDeclarations();

        $totalPromptTokens = 0;
        $totalCompletionTokens = 0;
        $totalTokens = 0;
        $toolsUsed = [];
        $stateUpdates = [];
        $activeContactId = $context->active_contact_id ?: $contactId;
        $handoffTriggered = false;
        $finalReplyText = '';
        $errorMessage = null;

        for ($iteration = 0; $iteration < self::MAX_TOOL_ITERATIONS; $iteration++) {
            $turnResponse = $provider->generateTurn(new AiTurnRequest(
                apiKey: $apiKey,
                model: $model,
                systemPrompt: $systemPrompt,
                contents: $contents,
                toolDeclarations: $toolDeclarations
            ));

            $totalPromptTokens += $turnResponse->promptTokens;
            $totalCompletionTokens += $turnResponse->completionTokens;
            $totalTokens += $turnResponse->totalTokens;

            if (! $turnResponse->ok) {
                $errorMessage = $turnResponse->errorMessage;
                break;
            }

            if (! $turnResponse->hasToolCalls()) {
                $finalReplyText = $turnResponse->text;
                break;
            }

            if ($turnResponse->rawModelContent !== null) {
                $contents[] = $turnResponse->rawModelContent;
            }

            $functionResponseParts = [];

            foreach ($turnResponse->toolCalls as $call) {
                $toolName = $call['name'];
                $toolArgs = $call['args'];

                $toolResult = $this->toolRegistry->execute($toolName, $toolArgs, [
                    'company_id' => $companyId,
                    'phone' => (string) $contact->phone,
                    'contact_id' => $contactId,
                ]);

                $toolsUsed[] = [
                    'tool' => $toolName,
                    'ok' => (bool) ($toolResult['ok'] ?? true),
                ];

                if (! empty($toolArgs['doctor_id'])) {
                    $stateUpdates['selected_doctor_id'] = (int) $toolArgs['doctor_id'];
                }
                if (! empty($toolArgs['tipo_cita'])) {
                    $stateUpdates['selected_tipocita'] = (int) $toolArgs['tipo_cita'];
                }
                if (! empty($toolResult['contact_id'])) {
                    $activeContactId = (int) $toolResult['contact_id'];
                    $stateUpdates['selected_contact_id'] = $activeContactId;
                }
                if (! empty($toolResult['appointment_id'])) {
                    $stateUpdates['last_appointment_id'] = (int) $toolResult['appointment_id'];
                }
                if (! empty($toolResult['handoff_triggered'])) {
                    $handoffTriggered = true;
                }

                $functionResponseParts[] = [
                    'functionResponse' => [
                        'name' => $toolName,
                        'response' => [
                            'result' => $toolResult,
                        ],
                    ],
                ];
            }

            $contents[] = [
                'role' => 'user',
                'parts' => $functionResponseParts,
            ];
        }

        $status = 'ok';
        if ($errorMessage !== null || trim($finalReplyText) === '') {
            $status = 'error';
            $finalReplyText = 'Disculpa, en este momento tengo un problema técnico para consultar el sistema. Por favor intenta nuevamente en unos momentos.';
        }

        $outMsg = $this->sendFinalReplyIfStillAllowed($company, $contact, $inboundMessage, $finalReplyText, $handoffTriggered);

        if (! $outMsg) {
            $status = 'discarded_human_takeover';
        }

        $this->contextManager->persist($context, $messageId, $stateUpdates, $activeContactId);

        $this->recordLog(
            $companyId,
            $contactId,
            $normPhone,
            $messageId,
            $outMsg?->id,
            $provider->getProviderName(),
            $model,
            $inputType,
            $status,
            $toolsUsed,
            $totalPromptTokens,
            $totalCompletionTokens,
            $totalTokens,
            $startedAt,
            $errorMessage
        );
    }

    private function sendFinalReplyIfStillAllowed(
        Company $company,
        Contact $contact,
        Message $inboundMessage,
        string $replyText,
        bool $handoffTriggered
    ): ?Message {
        $freshCompany = Company::find($company->id);
        $freshContact = Contact::withoutGlobalScopes()
            ->where('company_id', $company->id)
            ->find($contact->id);

        if (! $freshCompany || ! $freshContact) {
            return null;
        }

        if ($this->botModeDispatcher->resolveEffectiveModeForPhone($freshCompany, (string) $freshContact->phone) !== BotModeDispatcher::MODE_GEMINI) {
            return null;
        }

        if (! $handoffTriggered && ! $this->botModeDispatcher->isBotEnabledForContact($freshContact)) {
            return null;
        }

        $siblingIds = $this->patientIdentityService->getAllSiblingContactIdsByPhone((int) $company->id, (string) $freshContact->phone);
        $humanRepliedInFlight = Message::withoutGlobalScopes()
            ->where('company_id', $company->id)
            ->whereIn('contact_id', ! empty($siblingIds) ? $siblingIds : [$freshContact->id])
            ->where('id', '>', $inboundMessage->id)
            ->where('is_message_by_contact', 0)
            ->where('is_campign_messages', 0)
            ->where(function ($q) {
                $q->whereNull('is_note')->orWhere('is_note', 0);
            })
            ->where('sender_name', '!=', 'Asistente IA')
            ->exists();

        if ($humanRepliedInFlight) {
            return null;
        }

        $cleanText = trim($replyText);

        $outboundMessage = Message::create([
            'contact_id' => $freshContact->id,
            'company_id' => $company->id,
            'value' => $cleanText,
            'header_text' => '',
            'footer_text' => '',
            'header_image' => '',
            'header_document' => '',
            'header_video' => '',
            'header_audio' => '',
            'header_location' => '',
            'is_message_by_contact' => false,
            'is_campign_messages' => false,
            'status' => 1,
            'buttons' => '[]',
            'components' => '',
            'sender_name' => 'Asistente IA',
            'fb_message_id' => null,
            'extra' => 'gemini_ai',
        ]);

        $this->sendMessageToWhatsApp($outboundMessage, $freshContact, $freshCompany);

        Message::withoutGlobalScopes()
            ->where('id', $inboundMessage->id)
            ->update(['ai_bot_has_replied' => 1]);

        $now = now();
        $freshContact->has_chat = true;
        $freshContact->last_reply_at = $now;
        $freshContact->last_support_reply_at = $now;
        $freshContact->last_message = $freshContact->trimString($cleanText, 40);
        $freshContact->is_last_message_by_contact = $handoffTriggered ? 1 : 0;
        $freshContact->save();

        $companyUser = $freshCompany->user;
        if ($companyUser) {
            event(new AgentReplies($companyUser, $outboundMessage, $freshContact));
        }
        event(new Chatlistchange($freshContact->id, $company->id));

        return $outboundMessage;
    }

    /**
     * @param  array<int, array<string, mixed>>  $toolsUsed
     */
    private function recordLog(
        int $companyId,
        int $contactId,
        string $normPhone,
        int $inboundMessageId,
        ?int $outboundMessageId,
        string $provider,
        ?string $model,
        string $inputType,
        string $status,
        array $toolsUsed,
        int $promptTokens,
        int $completionTokens,
        int $totalTokens,
        float $startedAt,
        ?string $errorMessage
    ): void {
        try {
            AiInteractionLog::create([
                'company_id' => $companyId,
                'contact_id' => $contactId,
                'phone_normalized' => $normPhone !== '' ? $normPhone : (string) $contactId,
                'inbound_message_id' => $inboundMessageId,
                'outbound_message_id' => $outboundMessageId,
                'provider' => $provider,
                'model' => $model,
                'input_type' => $inputType,
                'status' => $status,
                'tool_calls_count' => count($toolsUsed),
                'tools_used_json' => ! empty($toolsUsed) ? $toolsUsed : null,
                'prompt_tokens' => $promptTokens,
                'completion_tokens' => $completionTokens,
                'total_tokens' => $totalTokens,
                'latency_ms' => (int) round((microtime(true) - $startedAt) * 1000),
                'error_message' => $errorMessage,
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('[GEMINI][LOG] No se pudo escribir ai_interaction_logs', [
                'error' => $e->getMessage(),
            ]);
        }
    }
}