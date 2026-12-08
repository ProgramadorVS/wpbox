<?php

namespace Modules\Wpbox\Models;

use App\Scopes\CompanyScope;
use Illuminate\Database\Eloquent\Model;

class Reply extends Model
{
    protected $table = 'replies';
    public $guarded = [];

    private function normalizeText(?string $value): string
    {
        $clean = preg_replace('/\s+/u', ' ', trim((string) $value));

        return mb_strtolower($clean, 'UTF-8');
    }

    private function saveCampaignResponse(Contact $contact, string $originalMessage): void
    {
        $mensajeCampania = Message::withoutGlobalScopes()
            ->where('company_id', $contact->company_id)
            ->where('contact_id', $contact->id)
            ->where('is_campign_messages', 1)
            ->where('is_message_by_contact', 0)
            ->orderByDesc('id')
            ->first();

        if (! $mensajeCampania) {
            return;
        }

        $mensajeCampania->respuesta = trim($originalMessage);
        $mensajeCampania->status = 6; // Contestado
        $mensajeCampania->save();

        if ($mensajeCampania->campaign_id) {
            $contestadoPor = Message::withoutGlobalScopes()
                ->where('campaign_id', $mensajeCampania->campaign_id)
                ->where('is_campign_messages', 1)
                ->where('status', 6)
                ->distinct('contact_id')
                ->count('contact_id');

            Campaign::withoutGlobalScopes()
                ->where('id', $mensajeCampania->campaign_id)
                ->update(['contestado_por' => $contestadoPor]);
        }
    }

    private function replaceVariables(?string $content, Contact $contact): string
    {
        if ($content === null || trim($content) === '') {
            return '';
        }

        $text = $content;
        $pattern = '/{{\s*([^}]+)\s*}}/';
        preg_match_all($pattern, $text, $matches);

        foreach ($matches[1] as $variable) {
            if ($variable === 'name') {
                $val = (string) $contact->name;
            } elseif ($variable === 'phone') {
                $val = (string) $contact->phone;
            } else {
                $field = $contact->fields->where('name', $variable)->first();
                $val = $field ? (string) ($field->pivot->value ?? '') : '';
            }

            $text = str_replace('{{'.$variable.'}}', $val, $text);
        }

        return $text;
    }

    public function shouldWeUseIt($receivedMessage, Contact $contact)
    {
        if (! $contact->enabled_bot) {
            return false;
        }

        if ((int) ($this->active ?? 1) !== 1) {
            return false;
        }

        $originalReceived = trim((string) $receivedMessage);
        $normalizedReceived = $this->normalizeText($originalReceived);
        $shouldWeUseIt = false;

        $today = now()->toDateString();
        $messagesToday = $contact->messages()
            ->whereDate('created_at', $today)
            ->where('is_message_by_contact', 1)
            ->get();
        $existsToday = $messagesToday->count() > 1;

        // 1: quick reply | 2: exact match (con comas) | 3: contains (con comas)
        // 4: exact match + guarda respuesta (frase completa, sin dividir por comas) | 5: bienvenida
        if ((int) $this->type === 5 && ! $existsToday) {
            $shouldWeUseIt = true;
        } elseif ((int) $this->type === 4) {
            $normalizedTrigger = $this->normalizeText($this->trigger);
            if ($normalizedTrigger !== '' && $normalizedReceived === $normalizedTrigger) {
                $shouldWeUseIt = true;
                $this->saveCampaignResponse($contact, $originalReceived);
            }
        } else {
            $rawTriggers = strpos((string) $this->trigger, ',') !== false
                ? explode(',', (string) $this->trigger)
                : [(string) $this->trigger];

            foreach ($rawTriggers as $rawTrigger) {
                $normalizedTrigger = $this->normalizeText($rawTrigger);
                if ($normalizedTrigger === '') {
                    continue;
                }

                if ((int) $this->type === 2 && $normalizedReceived === $normalizedTrigger) {
                    $shouldWeUseIt = true;
                    break;
                }

                if ((int) $this->type === 3 && mb_stripos($normalizedReceived, $normalizedTrigger, 0, 'UTF-8') !== false) {
                    $shouldWeUseIt = true;
                    break;
                }
            }
        }

        if ($shouldWeUseIt === true) {
            $this->increment('used', 1);
            $this->update();

            $this->text = $this->replaceVariables($this->text, $contact);
            $this->header = $this->replaceVariables($this->header, $contact);

            $contact->sendReply($this);

            try {
                if ($this->next_reply_id) {
                    $nextReply = Reply::where('active', 1)->find($this->next_reply_id);
                    if ($nextReply) {
                        $nextReply->sendTheReply($originalReceived, $contact);
                    }
                }
            } catch (\Throwable $th) {
            }

            return true;
        }

        return false;
    }

    public function sendTheReply($receivedMessage, Contact $contact)
    {
        if ((int) ($this->active ?? 1) !== 1) {
            return false;
        }

        $this->increment('used', 1);
        $this->update();

        $this->text = $this->replaceVariables($this->text, $contact);
        $this->header = $this->replaceVariables($this->header, $contact);

        $contact->sendReply($this);

        try {
            if ($this->next_reply_id) {
                $nextReply = Reply::where('active', 1)->find($this->next_reply_id);
                if ($nextReply) {
                    $nextReply->sendTheReply($receivedMessage, $contact);
                }
            }
        } catch (\Throwable $th) {
        }

        return true;
    }

    public function MensajeAviso($receivedMessage, Contact $contact)
    {
        $contact->sendReplyAviso($contact);

        return true;
    }

    protected static function booted()
    {
        static::addGlobalScope(new CompanyScope);

        static::creating(function ($model) {
            $company_id = session('company_id', null);
            if ($company_id) {
                $model->company_id = $company_id;
            }
        });
    }
}