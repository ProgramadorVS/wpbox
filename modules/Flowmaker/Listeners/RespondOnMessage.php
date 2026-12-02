<?php

namespace Modules\Flowmaker\Listeners;

use App\Models\Company;
use Illuminate\Support\Facades\Log;
use Modules\Flowmaker\Models\Flow;

class RespondOnMessage
{
    public function handleMessageByContact($event)
    {
        try {
            $contact = $event->message->contact;
            $message = $event->message;

            if ($contact->enabled_bot && ! $message->bot_has_replied && ! $message->ai_has_replied) {
                $company_id = $contact->company_id;
                $company = Company::findOrFail($company_id);

                Log::info('================================');
                Log::info('Message received in RespondOnMessage', [
                    'message_id' => $message->id ?? null,
                    'message_value' => $message->value ?? null,
                    'extra' => $message->extra ?? null,
                ]);

                $flows = Flow::where('company_id', $company_id)->get();

                foreach ($flows as $flow) {
                    Log::info('Flow: '.$flow->name);
                    $flow->processMessage($message);
                    Log::info('Flow processed');
                }

                Log::info('STATUS MENSAJE: ', ['flow_has_replied' => $message->flow_has_replied]);

                $message = \Modules\Wpbox\Models\Message::find($message->id);

                if (! $message->flow_has_replied) {
                    $welcomeMessage = $contact->botReplyWelcome($message->value, $message);
                    Log::info('No flow has replied, checking for welcome message');
                    Log::info('mensaje a buscar el Welcome', ['Message' => $welcomeMessage]);
                }
            }
        } catch (\Throwable $th) {
            Log::error('Error in handleMessageByContact', ['error' => $th->getMessage()]);
        }
    }

    public function subscribe($events)
    {
        $events->listen(
            'Modules\Wpbox\Events\ContactReplies',
            [RespondOnMessage::class, 'handleMessageByContact']
        );
    }
}