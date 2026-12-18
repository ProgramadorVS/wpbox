<?php

namespace Modules\Wpbox\Traits;

use App\Models\Company;
use App\Models\Config;
use App\Models\User;
use App\Services\Whatsapp\BotModeDispatcher;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\PersonalAccessToken;
use Modules\Wpbox\Models\Contact;
use Modules\Wpbox\Models\Message;
use Modules\Wpbox\Models\Template;

trait Whatsapp
{
    public static $facebookAPI = 'https://graph.facebook.com/v19.0/';

    private function getToken(?Company $company = null)
    {
        if ($company === null) {
            $company = $this->getCompany();
        }

        return $company ? $company->getConfig('whatsapp_permanent_access_token', '') : '';
    }

    private function getPhoneID(?Company $company = null)
    {
        if ($company === null) {
            $company = $this->getCompany();
        }

        return $company ? $company->getConfig('whatsapp_phone_number_id', '') : '';
    }

    private function getAccountID(?Company $company = null)
    {
        if ($company === null) {
            $company = $this->getCompany();
        }

        return $company ? $company->getConfig('whatsapp_business_account_id', '') : '';
    }

    public function markCampaignForCounterSync(int $campaignId): void
    {
        if ($campaignId <= 0) {
            return;
        }

        try {
            $dirty = Cache::get('wpbox_dirty_campaigns', []);
            if (! is_array($dirty)) {
                $dirty = [];
            }

            if (! in_array($campaignId, $dirty, true)) {
                $dirty[] = $campaignId;
                Cache::put('wpbox_dirty_campaigns', $dirty, now()->addHours(2));
            }

            if (Cache::add('wpbox_camp_sync_throttle_'.$campaignId, 1, 15)) {
                $this->recalculateCampaignCounters($campaignId);
            }
        } catch (\Throwable $th) {
            Log::warning('[WHATSAPP] Error marcando sincronización de campaña', [
                'campaign_id' => $campaignId,
                'error' => $th->getMessage(),
            ]);
        }
    }

    public function recalculateCampaignCounters(int $campaignId): void
    {
        if ($campaignId <= 0) {
            return;
        }

        $counts = DB::table('messages')
            ->selectRaw('status, COUNT(*) as total')
            ->where('campaign_id', $campaignId)
            ->groupBy('status')
            ->pluck('total', 'status');

        $c1 = (int) ($counts[1] ?? 0);
        $c2 = (int) ($counts[2] ?? 0);
        $c3 = (int) ($counts[3] ?? 0);
        $c4 = (int) ($counts[4] ?? 0);
        $c5 = (int) ($counts[5] ?? 0);
        $c6 = (int) ($counts[6] ?? 0);

        $sendedTo = 0;
        foreach ($counts as $status => $total) {
            if ((int) $status !== 0) {
                $sendedTo += (int) $total;
            }
        }

        DB::table('wa_campaings')
            ->where('id', $campaignId)
            ->update([
                'sended_to' => $sendedTo,
                'sending_to' => $c1,
                'delivered_to' => $c2 + $c3 + $c4 + $c6,
                'read_by' => $c4,
                'con_error' => $c5,
                'contestado_por' => $c6,
                'updated_at' => now(),
            ]);
    }

    public function syncPendingCampaignCounters(): int
    {
        try {
            $dirty = Cache::pull('wpbox_dirty_campaigns', []);
            if (! is_array($dirty) || empty($dirty)) {
                return 0;
            }

            $ids = array_values(array_unique(array_map('intval', $dirty)));
            foreach ($ids as $campaignId) {
                if ($campaignId > 0) {
                    $this->recalculateCampaignCounters($campaignId);
                }
            }

            return count($ids);
        } catch (\Throwable $th) {
            Log::warning('[WHATSAPP] Error sincronizando contadores pendientes', [
                'error' => $th->getMessage(),
            ]);

            return 0;
        }
    }

    private function sendTemplateMessageToWhatsAppAviso(Contact $contact)
    {
        $company = Company::find($contact->company_id) ?? $this->getCompany();
        if (! $company) {
            return false;
        }

        $aviso_mensaje_sino = $company->getConfig('aviso_mensaje_sino', 'false');
        $aviso_mensaje_template = $company->getConfig('aviso_mensaje_template', 'aviso_mensajes1');
        $aviso_mensaje_celular = $company->getConfig('aviso_mensaje_celular', '');
        $aviso_mensaje_lenguaje = $company->getConfig('aviso_mensaje_lenguaje', '');

        if ($aviso_mensaje_sino === 'false') {
            return false;
        }

        $url = self::$facebookAPI.$this->getPhoneID($company).'/messages';
        $accessToken = $this->getToken($company);

        $lastUserMessage = Message::withoutGlobalScopes()
            ->where('contact_id', $contact->id)
            ->where('is_message_by_contact', 1)
            ->orderBy('id', 'desc')
            ->first();

        $userMessageText = $lastUserMessage ? $lastUserMessage->value : '';

        $components = [
            [
                'type' => 'body',
                'parameters' => [
                    [
                        'type' => 'text',
                        'text' => $contact->name,
                    ],
                    [
                        'type' => 'text',
                        'text' => $userMessageText,
                    ],
                ],
            ],
        ];

        try {
            Http::withHeaders([
                'Authorization' => 'Bearer '.$accessToken,
                'Content-Type' => 'application/json',
            ])->post($url, [
                'messaging_product' => 'whatsapp',
                'to' => $aviso_mensaje_celular,
                'type' => 'template',
                'template' => [
                    'name' => $aviso_mensaje_template,
                    'language' => [
                        'code' => $aviso_mensaje_lenguaje,
                    ],
                    'components' => $components,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('[AVISO] Error al mandar mensaje de aviso', [
                'error' => $e->getMessage(),
            ]);
        }
    }

    private function sendCampaignMessageToWhatsApp(Message $message)
    {
        $company = null;
        try {
            $company = $message->campaign->company;
            $message->contact->phone;
        } catch (\Throwable $th) {
            $message->error = 'The company or contact is not found';
            $message->status = 5;
            $message->update();

            return;
        }

        if ($message->contact->phone === '0000000000') {
            $message->error = 'El número no esta especificado';
            $message->status = 5;
            $message->update();

            return;
        }

        if ($company) {
            $url = self::$facebookAPI.$this->getPhoneID($company).'/messages';
            $accessToken = $this->getToken($company);

            $dataToSend = [
                'messaging_product' => 'whatsapp',
                'to' => $message->contact->phone,
                'type' => 'template',
                'template' => [
                    'name' => $message->campaign->template->name,
                    'language' => [
                        'code' => $message->campaign->template->language,
                    ],
                    'components' => json_decode($message->components),
                ],
            ];

            try {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer '.$accessToken,
                    'Content-Type' => 'application/json',
                ])->post($url, $dataToSend);

                $content = json_decode($response->body(), true);

                $message->mandado_at = now();
                if (isset($content['messages'])) {
                    $message->fb_message_id = $content['messages'][0]['id'];
                } else {
                    $message->error = isset($content['error']) ? $content['error']['message'] : 'Unknown error';
                }

                $message->update();
            } catch (\Exception $e) {
                Log::error('[WHATSAPP] Error en sendCampaignMessageToWhatsApp', [
                    'message_id' => $message->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

    private function resolveExtensionFromMimeType(?string $mimeType, string $fallbackExt = '.bin'): string
    {
        $cleanMime = strtolower(trim(explode(';', (string) $mimeType)[0]));

        return match ($cleanMime) {
            'audio/ogg', 'application/ogg' => '.ogg',
            'audio/mpeg', 'audio/mp3' => '.mp3',
            'audio/mp4', 'audio/aac', 'audio/m4a' => '.m4a',
            'audio/wav', 'audio/x-wav' => '.wav',
            'audio/amr' => '.amr',
            'image/jpeg', 'image/jpg' => '.jpg',
            'image/png' => '.png',
            'image/webp' => '.webp',
            'video/mp4' => '.mp4',
            'application/pdf' => '.pdf',
            default => $fallbackExt,
        };
    }

    public function receiveMessage(Request $request, $token)
    {
        $token = PersonalAccessToken::findToken($token);

        if (! $token) {
            return response()->json(['send' => false]);
        }

        $user = User::findOrFail($token->tokenable_id);
        Auth::onceUsingId($user->id);

        if ($user->hasRole('admin')) {
            $wabaid = $request->entry[0]['id'] ?? null;
            $company_id = $wabaid ? Config::where('value', $wabaid)->value('model_id') : null;
            $company = $company_id ? Company::find($company_id) : null;
            if (! $company) {
                return response()->json(['send' => false, 'error' => 'Company not found']);
            }
        } else {
            $company = $this->getCompany();
            if (! $company) {
                return response()->json(['send' => false, 'error' => 'Company not found']);
            }
        }

        try {
            $whatsapp_data_send_webhook = $company->getConfig('whatsapp_data_send_webhook', '');
            if (strlen((string) $whatsapp_data_send_webhook) > 5) {
                Http::timeout(5)->post($whatsapp_data_send_webhook, $request->all());
            }
        } catch (\Throwable $th) {
            // No bloquear el procesamiento principal
        }

        try {
            $value = $request->entry[0]['changes'][0]['value'] ?? [];

            if (isset($value['statuses'])) {
                $newStatus = $value['statuses'][0]['status'];
                $messageFBID = $value['statuses'][0]['id'];
                $message = Message::withoutGlobalScopes()
                    ->where('company_id', $company->id)
                    ->where('fb_message_id', $messageFBID)
                    ->first();

                if ($message) {
                    $message_previous_status = $message->status;
                    if ($newStatus == 'sent' && ! in_array((int) $message->status, [3, 4, 6], true)) {
                        $message->status = 2;
                    } elseif ($newStatus == 'delivered' && ! in_array((int) $message->status, [4, 6], true)) {
                        $message->status = 3;
                    } elseif ($newStatus == 'read' && (int) $message->status !== 6) {
                        $message->status = 4;
                    } elseif ($newStatus == 'failed') {
                        $message->status = 5;
                        $message->error = $value['statuses'][0]['errors'][0]['message'] ?? 'Unknown error';
                    }
                    $message->update();

                    if ($message->campaign_id != null && $message_previous_status != $message->status) {
                        $this->markCampaignForCounterSync((int) $message->campaign_id);
                    }
                }
            } elseif (isset($value['messages'][0])) {
                $incoming = $value['messages'][0];
                $phone = $incoming['from'];

                $blacklist = $company->getConfig('black_listed_phone_numbers', '');
                if (strlen((string) $blacklist) > 5) {
                    $blacklistArr = array_map('trim', explode(',', $blacklist));
                    if (in_array($phone, $blacklistArr, true)) {
                        return response()->json(['send' => false, 'error' => 'Blacklisted']);
                    }
                }

                $type = $incoming['type'] ?? 'text';
                $name = $value['contacts'][0]['profile']['name'] ?? $phone;
                $messageID = $incoming['id'] ?? null;

                $contact = null;
                $replyToFbId = $incoming['context']['id'] ?? null;
                if ($replyToFbId) {
                    $replyContactId = Message::withoutGlobalScopes()
                        ->where('company_id', $company->id)
                        ->where('fb_message_id', $replyToFbId)
                        ->value('contact_id');
                    if ($replyContactId) {
                        $contact = Contact::withoutGlobalScopes()
                            ->where('company_id', $company->id)
                            ->find($replyContactId);
                    }
                }

                if (! $contact) {
                    $cleanPhone = preg_replace('/\D+/', '', (string) $phone);
                    $phoneVariants = array_values(array_unique(array_filter([
                        (string) $phone,
                        $cleanPhone,
                        '+'.$cleanPhone,
                    ])));

                    $contact = Contact::withoutGlobalScopes()
                        ->where('company_id', $company->id)
                        ->whereIn('phone', $phoneVariants)
                        ->orderByDesc('last_reply_at')
                        ->orderByDesc('id')
                        ->first();
                }

                $dispatcher = app(BotModeDispatcher::class);
                $effectiveBotMode = $dispatcher->resolveEffectiveModeForPhone($company, (string) $phone);

                if (! $contact) {
                    $contact = Contact::create([
                        'name' => $name.'_'.now()->format('YmdHis'),
                        'phone' => $phone,
                        'expediente' => null,
                        'esprimeravez' => 0,
                        'avatar' => '',
                        'company_id' => $company->id,
                        'has_chat' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                        'enabled_bot' => 1,
                        'enabled_ai_bot' => 1,
                        'subscribed' => 1,
                        'origen_contacto' => $effectiveBotMode === BotModeDispatcher::MODE_GEMINI ? 2 : 0,
                        'last_support_reply_at' => null,
                        'last_reply_at' => now(),
                        'last_message' => '',
                        'is_last_message_by_contact' => true,
                    ]);
                }

                if ($type == 'image') {
                    $urlLink = $this->downloadAndStoreMedia($incoming['image']['id'], '.jpg', $company);
                    $contact->sendMessage($urlLink, true, false, 'IMAGE', $messageID);
                } elseif ($type == 'audio') {
                    $urlLink = $this->downloadAndStoreMedia($incoming['audio']['id'], null, $company);
                    $contact->sendMessage($urlLink, true, false, 'AUDIO', $messageID);
                } elseif ($type == 'video') {
                    $urlLink = $this->downloadAndStoreMedia($incoming['video']['id'], '.mp4', $company);
                    $contact->sendMessage($urlLink, true, false, 'VIDEO', $messageID);
                } elseif ($type == 'document') {
                    $urlLink = $this->downloadAndStoreMedia($incoming['document']['id'], '.pdf', $company);
                    $contact->sendMessage($urlLink, true, false, 'DOCUMENT', $messageID);
                } elseif ($type == 'text') {
                    $body = $incoming['text']['body'] ?? '';
                    $contact->sendMessage($body, true, false, 'TEXT', $messageID);
                } elseif ($type == 'interactive') {
                    if (($incoming['interactive']['type'] ?? '') == 'button_reply') {
                        $messageContent = $incoming['interactive']['button_reply']['title'] ?? '';
                        $buttonId = $incoming['interactive']['button_reply']['id'] ?? '';
                        $message = $contact->sendMessage($messageContent, true, false, 'TEXT', $messageID, $buttonId);

                        if ($effectiveBotMode === BotModeDispatcher::MODE_AUTO && $dispatcher->isBotEnabledForContact($contact)) {
                            try {
                                $contact->botReply($buttonId, $message);
                            } catch (\Throwable $th) {
                                Log::warning('[WHATSAPP] Error en button_reply botReply', ['error' => $th->getMessage()]);
                            }
                        }
                    }
                } elseif ($type == 'contacts' || $type == 'contact') {
                    $contact->sendMessage(__('Contact message is sent. But the message format is unsupported'), true, false, 'TEXT', $messageID);
                } elseif ($type == 'location') {
                    $locUrl = 'https://www.google.com/maps?q='.($incoming['location']['latitude'] ?? '').','.($incoming['location']['longitude'] ?? '');
                    $contact->sendMessage($locUrl, true, false, 'LOCATION', $messageID);
                } elseif ($type == 'button') {
                    $btnText = $incoming['button']['text'] ?? '';
                    $contact->sendMessage($btnText, true, false, 'TEXT', $messageID);
                }
            }

            return response()->json(['send' => true]);
        } catch (\Throwable $th) {
            Log::error('[WHATSAPP] Error en receiveMessage', [
                'company_id' => $company->id ?? null,
                'error' => $th->getMessage(),
                'line' => $th->getLine(),
            ]);

            return response()->json(['send' => false, 'error' => $th->getMessage()]);
        }
    }

    public function downloadAndStoreMedia($mediaID, $ext = null, ?Company $company = null)
    {
        $resolvedCompany = $company ?? $this->getCompany();
        if (! $resolvedCompany) {
            Log::error('[WHATSAPP] downloadAndStoreMedia sin compañía resuelta', ['media_id' => $mediaID]);

            return '';
        }

        $url = self::$facebookAPI.$mediaID;
        $accessToken = $this->getToken($resolvedCompany);

        try {
            $response = Http::timeout(15)->withHeaders([
                'Authorization' => 'Bearer '.$accessToken,
                'Content-Type' => 'application/json',
            ])->get($url);

            if (! $response->successful()) {
                Log::error('[WHATSAPP] Error obteniendo metadata multimedia de Meta', [
                    'company_id' => $resolvedCompany->id,
                    'media_id' => $mediaID,
                    'status' => $response->status(),
                ]);

                return '';
            }

            $content = json_decode($response->body(), true);
            if (empty($content['url']) || empty($content['id'])) {
                Log::error('[WHATSAPP] Metadata multimedia incompleta desde Meta', [
                    'company_id' => $resolvedCompany->id,
                    'media_id' => $mediaID,
                ]);

                return '';
            }

            $resolvedExt = $ext ?: $this->resolveExtensionFromMimeType($content['mime_type'] ?? null, '.ogg');

            $responseMedia = Http::timeout(25)->withHeaders([
                'Authorization' => 'Bearer '.$accessToken,
            ])->get($content['url']);

            if (! $responseMedia->successful()) {
                Log::error('[WHATSAPP] Error descargando archivo multimedia de Meta', [
                    'company_id' => $resolvedCompany->id,
                    'media_id' => $mediaID,
                    'status' => $responseMedia->status(),
                ]);

                return '';
            }

            $fileContents = $responseMedia->body();

            if (config('settings.use_s3_as_storage', false)) {
                $fileName = 'uploads/media/received/'.$resolvedCompany->id.'/'.$content['id'].$resolvedExt;
                Storage::disk('s3')->put($fileName, $fileContents, 'public');

                return Storage::disk('s3')->url($fileName);
            } else {
                $dir = public_path('uploads/media');
                if (! is_dir($dir)) {
                    @mkdir($dir, 0755, true);
                }

                $localPath = $dir.'/'.$content['id'].$resolvedExt;
                file_put_contents($localPath, $fileContents);
                $publicUrl = config('app.url').'/uploads/media/'.$content['id'].$resolvedExt;

                return preg_replace('#(https?:\/\/[^\/]+)\/\/#', '$1/', $publicUrl);
            }
        } catch (\Throwable $e) {
            Log::error('[WHATSAPP] Excepción en downloadAndStoreMedia', [
                'company_id' => $resolvedCompany->id,
                'media_id' => $mediaID,
                'error' => $e->getMessage(),
            ]);

            return '';
        }
    }

    public function verifyWebhook(Request $request, $tokenViaURL)
    {
        $mode = $request->query('hub_mode');
        $token = $request->query('hub_verify_token');
        $challenge = $request->query('hub_challenge');

        $token = PersonalAccessToken::findToken($token);
        if ($token) {
            if ($mode && $token) {
                if ($mode === 'subscribe') {
                    $user = User::findOrFail($token->tokenable_id);
                    Auth::onceUsingId($user->id);

                    $company = $this->getCompany();
                    $company->setConfig('whatsapp_webhook_verified', 'yes');

                    return response($challenge.'simon', 200);
                } else {
                    return response()->json([], 403);
                }
            }
        } else {
            return response()->json([], 403);
        }
    }

    public function uploadDocumentToFacebook($file)
    {
        $company = $this->getCompany();
        $facebook_app_id = $company->getConfig('whatsapp_business_account_id', '');
        if (strlen($facebook_app_id) < 5) {
            throw new \Exception('Facebook App ID is not set. Please set it in the App Settings.');
        }
        $mediaURL = self::$facebookAPI.$facebook_app_id.'/uploads';
        $accessToken = $this->getToken($company);

        try {
            $uploadSessionResponse = Http::withHeaders([
                'Authorization' => 'Bearer '.$accessToken,
                'Content-Type' => 'application/json',
            ])->post($mediaURL, [
                'file_length' => $file->getSize(),
                'file_type' => $file->getMimeType(),
                'file_name' => $file->getClientOriginalName(),
            ]);

            $uploadSession = json_decode($uploadSessionResponse->body(), true);

            if (! isset($uploadSession['id'])) {
                throw new \Exception('Failed to get upload session ID');
            }

            $uploadURL = self::$facebookAPI.$uploadSession['id'];

            $response = Http::withHeaders([
                'Authorization' => 'OAuth '.$accessToken,
                'Content-Type' => 'application/json',
                'file_offset' => '0',
            ])->withBody(
                file_get_contents($file->getRealPath()),
                $file->getMimeType()
            )->post($uploadURL);

            $result = json_decode($response->body(), true);

            if (isset($result['h'])) {
                return $result['h'];
            }

            throw new \Exception('Failed to upload document');
        } catch (\Exception $e) {
            return null;
        }
    }

    public function submitWhatsAppTemplate($templateData)
    {
        $company = $this->getCompany();
        $url = self::$facebookAPI.$this->getAccountID($company).'/message_templates';
        $accessToken = $this->getToken($company);
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer '.$accessToken,
                'Content-Type' => 'application/json',
            ])->post($url, $templateData);

            $statusCode = $response->status();
            $content = json_decode($response->body(), true);

            return ['status' => $statusCode, 'content' => $content];
        } catch (\Exception $e) {
            return ['status' => 500, 'content' => $e->getMessage()];
        }
    }

    public function deleteWhatsAppTemplate($templateName)
    {
        $company = $this->getCompany();
        $url = self::$facebookAPI.$this->getAccountID($company).'/message_templates?name='.$templateName;
        $accessToken = $this->getToken($company);
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer '.$accessToken,
                'Content-Type' => 'application/json',
            ])->delete($url);

            $statusCode = $response->status();
            $content = json_decode($response->body(), true);

            return ['status' => $statusCode, 'content' => $content];
        } catch (\Exception $e) {
            return ['status' => 500, 'content' => $e->getMessage()];
        }
    }

    public function loadTemplatesFromWhatsApp($after = '')
    {
        $company = $this->getCompany();
        $url = self::$facebookAPI.$this->getAccountID($company).'/message_templates';
        $queryParams = [
            'fields' => 'name,category,language,quality_score,components,status',
            'limit' => 100,
        ];
        if ($after != '') {
            $queryParams['after'] = $after;
        }
        $headers = [
            'Authorization' => 'Bearer '.$this->getToken($company),
        ];

        $response = Http::withHeaders($headers)->get($url, $queryParams);

        if ($response->successful()) {
            $responseData = $response->json();
            $companyID = $company->id;

            $apiTemplateIds = collect($responseData['data'])->pluck('id')->toArray();

            Template::where('company_id', $companyID)
                ->whereNotIn('id', $apiTemplateIds)
                ->update(['deleted_at' => now()]);

            foreach ($responseData['data'] as $template) {
                try {
                    $data = [
                        'id' => $template['id'],
                        'name' => $template['name'],
                        'category' => $template['category'],
                        'language' => $template['language'],
                        'status' => $template['status'],
                        'company_id' => $companyID,
                        'components' => json_encode($template['components']),
                        'deleted_at' => null,
                    ];
                    Template::updateOrCreate(
                        ['id' => $template['id'], 'company_id' => $companyID],
                        $data
                    );
                } catch (\Throwable $th) {
                    //
                }
            }

            if (
                isset($responseData['paging']['next']) &&
                isset($responseData['paging']['cursors']['after'])
            ) {
                return $this->loadTemplatesFromWhatsApp($responseData['paging']['cursors']['after']);
            } else {
                return true;
            }
        } else {
            return false;
        }
    }

    public function sendMessageToWhatsApp(Message $message, $contact, ?Company $company = null)
    {
        $resolvedCompany = $company
            ?? Company::find($message->company_id ?: ($contact->company_id ?? null))
            ?? $this->getCompany();

        if (! $resolvedCompany) {
            Log::error('[WHATSAPP] sendMessageToWhatsApp sin compañía resuelta', [
                'message_id' => $message->id,
            ]);

            return;
        }

        $url = self::$facebookAPI.$this->getPhoneID($resolvedCompany).'/messages';
        $accessToken = $this->getToken($resolvedCompany);

        $isCta = (bool) ($message->is_cta ?? false);
        unset($message->is_cta);

        if (strlen((string) $accessToken) > 5) {
            try {
                $dataToSend = [
                    'messaging_product' => 'whatsapp',
                    'recipient_type' => 'individual',
                    'to' => $contact->phone,
                ];

                if (strlen((string) $message->buttons) > 5) {
                    $buttons = array_values(json_decode($message->buttons, true) ?? []);

                    if ($isCta) {
                        $dataToSend['type'] = 'document';
                        $dataToSend['document'] = $buttons[0] ?? [];
                    } else {
                        $dataToSend['type'] = 'interactive';
                        $dataToSend['interactive']['type'] = 'button';

                        if (strlen((string) $message->header_text) > 0) {
                            $headerText = mb_substr((string) $message->header_text, 0, 60);
                            $dataToSend['interactive']['header'] = [
                                'type' => 'text',
                                'text' => $headerText,
                            ];
                        }

                        $dataToSend['interactive']['body'] = [
                            'text' => (string) $message->value,
                        ];

                        if (strlen((string) $message->footer_text) > 0) {
                            $footerText = mb_substr((string) $message->footer_text, 0, 60);
                            $dataToSend['interactive']['footer'] = [
                                'text' => $footerText,
                            ];
                        }

                        foreach ($buttons as &$button) {
                            if (isset($button['type']) && $button['type'] === 'reply' && isset($button['reply']['title'])) {
                                $button['reply']['title'] = mb_substr((string) $button['reply']['title'], 0, 20);
                            }
                        }
                        unset($button);

                        $dataToSend['interactive']['action']['buttons'] = $buttons;
                    }
                } elseif (strlen((string) $message->value) > 0) {
                    $dataToSend['type'] = 'text';
                    $dataToSend['text'] = [
                        'body' => config('settings.is_demo', false)
                            ? '[ESTO ES UN DEMO] '.$message->value
                            : (string) $message->value,
                        'preview_url' => true,
                    ];
                } elseif (strlen((string) $message->header_image) > 0) {
                    $dataToSend['type'] = 'image';
                    $dataToSend['image'] = [
                        'link' => $message->header_image,
                    ];
                } elseif (strlen((string) $message->header_video) > 0) {
                    if (substr((string) $message->header_video, -4) === '.mp3') {
                        $dataToSend['type'] = 'audio';
                        $dataToSend['audio'] = [
                            'link' => $message->header_video,
                        ];
                    } else {
                        $dataToSend['type'] = 'video';
                        $dataToSend['video'] = [
                            'link' => $message->header_video,
                        ];
                    }
                } elseif (strlen((string) $message->header_audio) > 0) {
                    $dataToSend['type'] = 'audio';
                    $dataToSend['audio'] = [
                        'link' => $message->header_audio,
                    ];
                } elseif (strlen((string) $message->header_document) > 0) {
                    $path = parse_url((string) $message->header_document, PHP_URL_PATH);
                    $filename = pathinfo((string) $path, PATHINFO_FILENAME);
                    $dataToSend['type'] = 'document';
                    $dataToSend['document'] = [
                        'link' => $message->header_document,
                        'filename' => $filename,
                    ];
                }

                $response = Http::connectTimeout(10)
                    ->timeout(20)
                    ->withOptions([
                        'curl' => [
                            CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
                        ],
                    ])
                    ->retry(2, 600, function (\Exception $exception) {
                        return $exception instanceof ConnectionException;
                    }, false)
                    ->withHeaders([
                        'Authorization' => 'Bearer '.$accessToken,
                        'Content-Type' => 'application/json',
                    ])
                    ->post($url, $dataToSend);

                $content = json_decode($response->body(), true);

                if (isset($content['messages'][0]['id'])) {
                    $message->fb_message_id = $content['messages'][0]['id'];
                    $message->update();
                } elseif (isset($content['error'])) {
                    $message->status = 5;
                    $message->error = $content['error']['message'] ?? 'Error de WhatsApp API';
                    $message->update();
                } elseif (! $response->successful()) {
                    $message->status = 5;
                    $message->error = 'HTTP '.$response->status().' desde WhatsApp API';
                    $message->update();
                }
            } catch (\Throwable $e) {
                $message->status = 5;
                $message->error = mb_substr($e->getMessage(), 0, 250);
                $message->update();

                Log::error('[WHATSAPP] Error enviando mensaje', [
                    'company_id' => $resolvedCompany->id,
                    'message_id' => $message->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }
}