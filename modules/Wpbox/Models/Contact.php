<?php

namespace Modules\Wpbox\Models;

use App\Models\Company;
use App\Services\Whatsapp\BotModeDispatcher;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use Modules\Contacts\Models\Contact as ModelsContact;
use Modules\Wpbox\Events\AgentReplies;
use Modules\Wpbox\Events\Chatlistchange;
use Modules\Wpbox\Events\ContactReplies;
use Modules\Wpbox\Traits\Whatsapp;

class Contact extends ModelsContact
{
    use Whatsapp;

    public function notes()
    {
        return $this->hasMany(Message::class)
            ->where('is_note', true)
            ->orderBy('created_at', 'DESC');
    }

    public function trimString($str, $maxLength)
    {
        if (mb_strlen($str) <= $maxLength) {
            return $str;
        } else {
            $trimmed = mb_substr($str, 0, $maxLength);
            $lastSpaceIndex = mb_strrpos($trimmed, ' ');

            if ($lastSpaceIndex !== false) {
                return mb_substr($trimmed, 0, $lastSpaceIndex).'...';
            } else {
                return $trimmed.'...';
            }
        }
    }

    public function sendDemoMessage($content, $is_message_by_contact = true, $is_campaign_messages = false, $messageType = 'TEXT', $fb_message_id = null)
    {
        $messageToBeSend = Message::create([
            'contact_id'            => $this->id,
            'company_id'            => $this->company_id,
            'value'                 => $messageType == 'TEXT' ? $content : '',
            'header_image'          => $messageType == 'IMAGE' ? $content : '',
            'header_document'       => $messageType == 'DOCUMENT' ? $content : '',
            'header_video'          => $messageType == 'VIDEO' ? $content : '',
            'header_location'       => $messageType == 'LOCATION' ? $content : '',
            'is_message_by_contact' => $is_message_by_contact,
            'is_campign_messages'   => $is_campaign_messages,
            'status'                => 1,
            'buttons'               => '[]',
            'components'            => '',
            'fb_message_id'         => $fb_message_id,
        ]);
        $messageToBeSend->save();
    }

    public function addNote($content)
    {
        $messageToBeSend = Message::create([
            'contact_id'            => $this->id,
            'company_id'            => $this->company_id,
            'value'                 => $content,
            'header_text'           => __('Note'),
            'header_image'          => '',
            'header_document'       => '',
            'header_video'          => '',
            'header_location'       => '',
            'is_message_by_contact' => false,
            'is_campign_messages'   => false,
            'status'                => 4,
            'buttons'               => '[]',
            'components'            => '',
            'is_note'               => true,
            'fb_message_id'         => null,
        ]);
        if (auth()->check()) {
            $messageToBeSend->sender_name = auth()->user()->name;
        }
        $messageToBeSend->save();

        $companyUser = Company::findOrFail($this->company_id)->user;
        event(new AgentReplies($companyUser, $messageToBeSend, $this));

        return $messageToBeSend;
    }

    public function sendReply(Reply $reply)
    {
        $buttons = [];

        for ($i = 1; $i < 4; $i++) {
            if ($reply->{'button'.$i} != '') {
                $buttons[sizeof($buttons)] = [
                    'type'  => 'reply',
                    'reply' => [
                        'id'    => $reply->{'button'.$i.'_id'},
                        'title' => $reply->{'button'.$i},
                    ],
                ];
            }
        }

        $is_cta = false;
        if (sizeof($buttons) == 0) {
            if ($reply->button_name && $reply->button_name != '' && $reply->button_url && $reply->button_url != '') {
                $is_cta = true;
                $buttons[0] = [
                    'link'     => $reply->button_url,
                    'filename' => $reply->button_name,
                ];
            }
        }

        $messageToBeSend = Message::create([
            'contact_id'            => $this->id,
            'company_id'            => $this->company_id,
            'value'                 => $reply->text,
            'header_text'           => $reply->header,
            'footer_text'           => $reply->footer,
            'buttons'               => json_encode($buttons),
            'is_message_by_contact' => false,
            'is_campign_messages'   => false,
            'status'                => 1,
            'fb_message_id'         => null,
        ]);
        $messageToBeSend->save();
        if ($is_cta) {
            $messageToBeSend->is_cta = true;
        }

        $company = Company::find($this->company_id);

        $this->last_support_reply_at = now();
        $this->is_last_message_by_contact = false;
        $this->sendMessageToWhatsApp($messageToBeSend, $this, $company);

        $companyUser = $company?->user;
        if ($companyUser) {
            event(new AgentReplies($companyUser, $messageToBeSend, $this));
        }

        $this->last_message = $this->trimString($reply->text, 40);
        $this->update();

        return $messageToBeSend;
    }

    public function botReply($content, $messageToBeSend)
    {
        $textReplies = Reply::whereNotIn('type', [1, 5])
            ->where('company_id', $this->company_id)
            ->where('active', 1)
            ->orderBy('type', 'asc')
            ->get();
        $replySend = false;

        foreach ($textReplies as $key => $qr) {
            if (! $replySend) {
                $replySend = $qr->shouldWeUseIt($content, $this);
            }
        }

        if (! $replySend) {
            $campaignReplies = Campaign::where('is_bot', 1)
                ->where('is_bot_active', 1)
                ->where('company_id', $this->company_id)
                ->get();
            foreach ($campaignReplies as $key => $cr) {
                if (! $replySend) {
                    $replySend = $cr->shouldWeUseIt($content, $this);
                }
            }
        }

        if ($replySend) {
            $messageToBeSend->bot_has_replied = true;
            $messageToBeSend->update();
        }
    }

    public function botReplyWelcome($content, $messageToBeSend)
    {
        $textReplies = Reply::where('type', 5)
            ->where('company_id', $this->company_id)
            ->where('active', 1)
            ->orderBy('type', 'asc')
            ->get();
        $replySend = false;

        foreach ($textReplies as $key => $qr) {
            if (! $replySend) {
                $replySend = $qr->shouldWeUseIt($content, $this);
            }
        }

        if ($replySend) {
            $messageToBeSend->bot_has_replied = true;
            $messageToBeSend->update();

            return $messageToBeSend;
        } else {
            $reply = new Reply();
            $replySend = $reply->MensajeAviso($content, $this);

            return null;
        }
    }

    public function sendMessage($content, $is_message_by_contact = true, $is_campaign_messages = false, $messageType = 'TEXT', $fb_message_id = null, $extra = null)
    {
        $cleanFbId = is_string($fb_message_id) ? trim($fb_message_id) : null;
        if ($cleanFbId === '') {
            $cleanFbId = null;
        }

        if ($is_message_by_contact && $cleanFbId !== null) {
            $existing = Message::withoutGlobalScopes()
                ->where('company_id', $this->company_id)
                ->where('fb_message_id', $cleanFbId)
                ->first();
            if ($existing) {
                return $existing;
            }
        }

        try {
            $messageToBeSend = Message::create([
                'contact_id'            => $this->id,
                'company_id'            => $this->company_id,
                'value'                 => $messageType == 'TEXT' ? $content : '',
                'header_image'          => $messageType == 'IMAGE' ? $content : '',
                'header_document'       => $messageType == 'DOCUMENT' ? $content : '',
                'header_video'          => $messageType == 'VIDEO' ? $content : '',
                'header_audio'          => $messageType == 'AUDIO' ? $content : '',
                'header_location'       => $messageType == 'LOCATION' ? $content : '',
                'is_message_by_contact' => $is_message_by_contact,
                'is_campign_messages'   => $is_campaign_messages,
                'status'                => 1,
                'buttons'               => '[]',
                'components'            => '',
                'fb_message_id'         => $cleanFbId,
                'extra'                 => $extra ?? '',
            ]);
            $messageToBeSend->save();
        } catch (QueryException $e) {
            // Protección ante reintentos paralelos de Meta con el mismo fb_message_id
            if ((int) ($e->errorInfo[1] ?? 0) === 1062 && $cleanFbId !== null) {
                $existing = Message::withoutGlobalScopes()
                    ->where('company_id', $this->company_id)
                    ->where('fb_message_id', $cleanFbId)
                    ->first();
                if ($existing) {
                    return $existing;
                }
            }

            throw $e;
        }

        $company = Company::find($this->company_id);
        $actorUser = auth()->user() ?? $company?->user;

        if (! $is_campaign_messages) {
            $now = now();
            $this->has_chat = true;
            $this->last_reply_at = $now;
            $this->last_message = $this->trimString($content, 40);

            if ($is_message_by_contact) {
                $this->last_client_reply_at = $now;
                $this->is_last_message_by_contact = true;
                $this->update();

                // Sincronizar ventana de 24h con otros pacientes que compartan el mismo teléfono
                $cleanPhone = preg_replace('/\D+/', '', (string) $this->phone);
                $phoneVariants = array_values(array_unique(array_filter([
                    (string) $this->phone,
                    $cleanPhone,
                    '+'.$cleanPhone,
                ])));
                if (! empty($phoneVariants)) {
                    self::withoutGlobalScopes()
                        ->where('company_id', $this->company_id)
                        ->where('id', '!=', $this->id)
                        ->whereIn('phone', $phoneVariants)
                        ->update(['last_client_reply_at' => $now]);
                }

                // Enrutador exclusivo según whatsapp_bot_mode (auto | flow | gemini | none)
                app(BotModeDispatcher::class)->dispatch($this, $messageToBeSend, (string) $content);

                if ($actorUser) {
                    event(new ContactReplies($actorUser, $messageToBeSend, $this));
                }
                event(new Chatlistchange($this->id, $this->company_id));
            } else {
                $this->last_support_reply_at = $now;
                $this->is_last_message_by_contact = false;
                $this->update();

                $this->sendMessageToWhatsApp($messageToBeSend, $this, $company);

                if ($actorUser) {
                    event(new AgentReplies($actorUser, $messageToBeSend, $this));
                }
            }
        } else {
            $this->last_message = $this->trimString($content, 40);
            $this->update();
        }

        return $messageToBeSend;
    }

    public function getFullContactForBroadcast()
    {
        $contact = self::with([
            'groups:id,name',
            'country:id,name,iso2',
            'fields' => function ($query) {
                $query->select('custom_contacts_fields.id', 'name')
                    ->withPivot('value');
            },
        ])->find($this->id);

        $fieldsTemplate = app(\Modules\Wpbox\Http\Controllers\ChatController::class)->getFields('col-md-4', true);
        $contact->custom_fields = collect($fieldsTemplate)->map(function ($field) use ($contact) {
            $field['value'] = $contact->fields->firstWhere('id', $field['id'])->pivot->value ?? null;

            return $field;
        })->toArray();

        return $contact;
    }

    public function sendReplyAviso(Contact $contact)
    {
        $lastAgentMessage = Message::where('contact_id', $contact->id)
            ->where('is_message_by_contact', 0)
            ->orderBy('id', 'desc')
            ->first();

        $lastContactMessage = Message::where('contact_id', $contact->id)
            ->where('is_message_by_contact', 1)
            ->orderBy('id', 'desc')
            ->first();

        if (! $lastContactMessage) {
            return;
        }

        if ($lastAgentMessage && $lastAgentMessage->id > $lastContactMessage->id) {
            return;
        }

        $avisoSent = Message::where('contact_id', $contact->id)
            ->where('is_message_by_contact', 1)
            ->where('id', '>', $lastAgentMessage ? $lastAgentMessage->id : 0)
            ->where('extra', 'aviso_sent')
            ->exists();

        if ($avisoSent) {
            $lastContactMessage->extra = 'aviso_sent';
            $lastContactMessage->save();

            return;
        }

        $this->sendTemplateMessageToWhatsAppAviso($contact);
        $lastContactMessage->extra = 'aviso_sent';
        $lastContactMessage->save();
    }
}