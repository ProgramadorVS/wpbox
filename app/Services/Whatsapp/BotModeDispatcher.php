<?php

namespace App\Services\Whatsapp;

use App\Models\Company;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Modules\Wpbox\Models\Contact;
use Modules\Wpbox\Models\Message;

class BotModeDispatcher
{
    public const MODE_AUTO = 'auto';
    public const MODE_AUTO_GEMINI_TEST = 'auto_gemini_test';
    public const MODE_FLOW = 'flow';
    public const MODE_GEMINI = 'gemini';
    public const MODE_NONE = 'none';

    public const DEFAULT_TEST_PHONES = '5212291686944';

    public function resolveCompanyBotMode(Company $company): string
    {
        $mode = strtolower(trim((string) $company->getConfig('whatsapp_bot_mode', self::MODE_AUTO)));

        $allowed = [
            self::MODE_AUTO,
            self::MODE_AUTO_GEMINI_TEST,
            self::MODE_FLOW,
            self::MODE_GEMINI,
            self::MODE_NONE,
        ];

        if (! in_array($mode, $allowed, true)) {
            return self::MODE_AUTO;
        }

        return $mode;
    }

    public function isGeminiTestPhone(Company $company, ?string $phone): bool
    {
        $incomingDigits = (string) preg_replace('/\D+/', '', (string) $phone);
        if ($incomingDigits === '') {
            return false;
        }

        $configured = trim((string) $company->getConfig('gemini_test_phones', self::DEFAULT_TEST_PHONES));
        if ($configured === '') {
            $configured = self::DEFAULT_TEST_PHONES;
        }

        $incomingLast10 = strlen($incomingDigits) >= 10 ? substr($incomingDigits, -10) : $incomingDigits;

        foreach (explode(',', $configured) as $candidate) {
            $candidateDigits = (string) preg_replace('/\D+/', '', trim($candidate));
            if ($candidateDigits === '') {
                continue;
            }

            if ($candidateDigits === $incomingDigits) {
                return true;
            }

            if (strlen($candidateDigits) >= 10 && strlen($incomingDigits) >= 10) {
                if (substr($candidateDigits, -10) === $incomingLast10) {
                    return true;
                }
            }
        }

        return false;
    }

    public function resolveEffectiveModeForPhone(Company $company, ?string $phone): string
    {
        $companyMode = $this->resolveCompanyBotMode($company);

        if ($companyMode === self::MODE_AUTO_GEMINI_TEST) {
            return $this->isGeminiTestPhone($company, $phone)
                ? self::MODE_GEMINI
                : self::MODE_AUTO;
        }

        return $companyMode;
    }

    /**
     * Determina si el contacto tiene habilitado el bot y NO está en pausa temporal por atención humana.
     */
    public function isBotEnabledForContact(Contact $contact): bool
    {
        if ((int) ($contact->enabled_bot ?? 0) !== 1) {
            return false;
        }

        if (! empty($contact->bot_paused_until)) {
            try {
                if (Carbon::parse($contact->bot_paused_until)->isFuture()) {
                    return false;
                }
            } catch (\Throwable $e) {
                // Ignorar fecha inválida
            }
        }

        return true;
    }

    public function dispatch(Contact $contact, Message $message, string $content = ''): void
    {
        if (! $message->is_message_by_contact) {
            return;
        }

        $company = Company::find($contact->company_id);
        if (! $company) {
            return;
        }

        $effectiveMode = $this->resolveEffectiveModeForPhone($company, (string) $contact->phone);

        if ($effectiveMode === self::MODE_NONE) {
            return;
        }

        if (! $this->isBotEnabledForContact($contact)) {
            return;
        }

        if ($effectiveMode === self::MODE_AUTO) {
            $contact->botReply($content, $message);

            $freshMessage = Message::withoutGlobalScopes()->find($message->id);
            if ($freshMessage && ! $freshMessage->bot_has_replied) {
                $contact->botReplyWelcome($content, $freshMessage);
            }

            return;
        }

        if ($effectiveMode === self::MODE_FLOW) {
            return;
        }

        if ($effectiveMode === self::MODE_GEMINI) {
            if ((int) ($message->ai_bot_has_replied ?? 0) === 1) {
                return;
            }

            $jobClass = \App\Jobs\ProcessGeminiMessageJob::class;
            if (class_exists($jobClass)) {
                $jobClass::dispatchAfterResponse((int) $company->id, (int) $contact->id, (int) $message->id);
            } else {
                Log::info('[GEMINI] Modo gemini activo, pendiente de implementar ProcessGeminiMessageJob.', [
                    'company_id' => $company->id,
                    'contact_id' => $contact->id,
                    'message_id' => $message->id,
                ]);
            }
        }
    }
}