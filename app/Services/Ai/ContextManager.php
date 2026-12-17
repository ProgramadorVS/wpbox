<?php

namespace App\Services\Ai;

use App\Models\AiConversationContext;
use Modules\Wpbox\Models\Message;

class ContextManager
{
    private const HISTORY_LIMIT = 12;
    private const CONTEXT_TTL_HOURS = 4;

    public function __construct(
        private readonly PatientIdentityService $patientIdentityService
    ) {
    }

    /**
     * Obtiene o crea el contexto persistente por compañía y teléfono normalizado.
     * Si expiró por inactividad, reinicia el estado transitorio.
     */
    public function loadOrCreate(int $companyId, string $phone, int $contactId): AiConversationContext
    {
        $normPhone = $this->patientIdentityService->normalizePhone($phone);
        if ($normPhone === '') {
            $normPhone = 'contact_'.$contactId;
        }

        $context = AiConversationContext::firstOrCreate(
            [
                'company_id' => $companyId,
                'phone_normalized' => $normPhone,
            ],
            [
                'active_contact_id' => $contactId,
                'state_json' => [],
                'last_interaction_at' => now(),
                'expires_at' => now()->addHours(self::CONTEXT_TTL_HOURS),
            ]
        );

        if ($context->isExpired()) {
            $context->state_json = [];
            $context->summary = null;
            $context->active_contact_id = $contactId;
        }

        return $context;
    }

    /**
     * Construye el arreglo `contents` para Gemini a partir de los últimos mensajes
     * de todos los contactos hermanos que comparten el teléfono, asegurando alternancia de roles.
     *
     * @param  array{mime_type: string, data: string}|null  $currentAudioInline
     * @return array<int, array<string, mixed>>
     */
    public function buildContents(
        int $companyId,
        string $phone,
        Message $currentInboundMessage,
        ?array $currentAudioInline = null
    ): array {
        $siblingIds = $this->patientIdentityService->getAllSiblingContactIdsByPhone($companyId, $phone);
        if (empty($siblingIds)) {
            $siblingIds = [(int) $currentInboundMessage->contact_id];
        }

        $messages = Message::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->whereIn('contact_id', $siblingIds)
            ->where(function ($q) {
                $q->whereNull('is_note')->orWhere('is_note', 0);
            })
            ->where('status', '>', 0)
            ->where('id', '<=', $currentInboundMessage->id)
            ->orderByDesc('id')
            ->limit(self::HISTORY_LIMIT)
            ->get([
                'id',
                'value',
                'header_audio',
                'header_image',
                'header_document',
                'header_video',
                'header_location',
                'is_message_by_contact',
                'created_at',
            ])
            ->reverse()
            ->values();

        $contents = [];

        foreach ($messages as $msg) {
            $role = (int) $msg->is_message_by_contact === 1 ? 'user' : 'model';
            $isCurrent = (int) $msg->id === (int) $currentInboundMessage->id;
            $parts = [];

            if ($isCurrent && $currentAudioInline !== null) {
                $parts[] = [
                    'text' => 'El paciente envió la siguiente nota de voz por WhatsApp. Escúchala cuidadosamente y responde como recepcionista:',
                ];
                $parts[] = [
                    'inline_data' => [
                        'mime_type' => $currentAudioInline['mime_type'],
                        'data' => $currentAudioInline['data'],
                    ],
                ];
            } else {
                $text = trim((string) ($msg->value ?? ''));

                if ($text === '') {
                    if (! empty($msg->header_audio)) {
                        $text = '[Nota de voz previa del paciente]';
                    } elseif (! empty($msg->header_image)) {
                        $text = '[Imagen enviada]';
                    } elseif (! empty($msg->header_document)) {
                        $text = '[Documento enviado]';
                    } elseif (! empty($msg->header_video)) {
                        $text = '[Video enviado]';
                    } elseif (! empty($msg->header_location)) {
                        $text = '[Ubicación enviada: '.$msg->header_location.']';
                    } else {
                        continue;
                    }
                }

                $parts[] = ['text' => $text];
            }

            // Gemini requiere que el primer turno sea 'user'
            if (empty($contents) && $role !== 'user') {
                continue;
            }

            // Fusionar mensajes consecutivos del mismo rol para evitar rechazos de la API
            $lastIdx = count($contents) - 1;
            if ($lastIdx >= 0 && $contents[$lastIdx]['role'] === $role) {
                foreach ($parts as $p) {
                    $contents[$lastIdx]['parts'][] = $p;
                }
            } else {
                $contents[] = [
                    'role' => $role,
                    'parts' => $parts,
                ];
            }
        }

        // Garantizar que el historial no quede vacío
        if (empty($contents)) {
            $fallbackParts = $currentAudioInline !== null
                ? [
                    ['text' => 'El paciente envió la siguiente nota de voz por WhatsApp. Escúchala y responde como recepcionista:'],
                    ['inline_data' => $currentAudioInline],
                ]
                : [['text' => trim((string) ($currentInboundMessage->value ?? 'Hola'))]];

            $contents[] = [
                'role' => 'user',
                'parts' => $fallbackParts,
            ];
        }

        return $contents;
    }

    /**
     * Actualiza y persiste el estado estructurado tras un turno completado.
     *
     * @param  array<string, mixed>  $stateUpdates
     */
    public function persist(
        AiConversationContext $context,
        int $inboundMessageId,
        array $stateUpdates = [],
        ?int $activeContactId = null
    ): void {
        $currentState = is_array($context->state_json) ? $context->state_json : [];
        $mergedState = array_merge($currentState, $stateUpdates);

        if ($activeContactId !== null && $activeContactId > 0) {
            $context->active_contact_id = $activeContactId;
        }

        $context->state_json = $mergedState;
        $context->last_message_id = $inboundMessageId;
        $context->last_interaction_at = now();
        $context->expires_at = now()->addHours(self::CONTEXT_TTL_HOURS);
        $context->save();
    }
}