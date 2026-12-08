<?php

namespace Modules\Wpbox\Traits;

use App\Models\Company;
use App\Models\Config;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\PersonalAccessToken;
use Modules\Wpbox\Models\Campaign;
use Modules\Wpbox\Models\Contact;
use Modules\Wpbox\Models\Message;
use Modules\Wpbox\Models\Template;

trait Whatsapp
{
    public static $facebookAPI = 'https://graph.facebook.com/v19.0/';

    private function getToken(Company $company = null)
    {
        if ($company == null) {
            $company = $this->getCompany();
        }
        return $company->getConfig('whatsapp_permanent_access_token', '');
    }

    private function getPhoneID(Company $company = null)
    {
        if ($company == null) {
            $company = $this->getCompany();
        }
        return $company->getConfig('whatsapp_phone_number_id', '');
    }

    private function getAccountID(Company $company = null)
    {
        if ($company == null) {
            $company = $this->getCompany();
        }
        return $company->getConfig('whatsapp_business_account_id', '');
    }

    /**
     * Marca una campaña para recalcular sus totales y ejecuta un único GROUP BY
     * máximo una vez cada 15 segundos desde el webhook.
     */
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

            if (Cache::add('wpbox_camp_sync_throttle_' . $campaignId, 1, 15)) {
                $this->recalculateCampaignCounters($campaignId);
            }
        } catch (\Throwable $th) {
            Log::warning('[WHATSAPP] Error marcando sincronización de campaña', [
                'campaign_id' => $campaignId,
                'error' => $th->getMessage(),
            ]);
        }
    }

    /**
     * Recalcula los contadores de una campaña con 1 sola consulta GROUP BY.
     */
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

    /**
     * Sincroniza todas las campañas que quedaron pendientes en caché.
     */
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

    // FUNCION PARA MANDAR EL MENSAJE DE AVISO POR TEMPLATE, ANTES ERA
    // sendMessageToWhatsAppAviso
    private function sendTemplateMessageToWhatsAppAviso(Contact $contact)
    {
        $company = $this->getCompany();

        $aviso_mensaje_sino = $company->getConfig('aviso_mensaje_sino', 'false');
        $aviso_mensaje_template = $company->getConfig('aviso_mensaje_template', 'aviso_mensajes1');
        $aviso_mensaje_celular = $company->getConfig('aviso_mensaje_celular', '');
        $aviso_mensaje_lenguaje = $company->getConfig('aviso_mensaje_lenguaje', '');

        if ($aviso_mensaje_sino === "false") {
            return false;
        }

        if ($company) {
            $url = self::$facebookAPI . $this->getPhoneID($company) . '/messages';
            $accessToken = $this->getToken($company);

            Log::info("[AVISO] URL y Token", [
                'url' => $url,
                'accessToken' => substr($accessToken, 0, 8) . '...'
            ]);

            // Obtener el último mensaje del contacto
            $lastUserMessage = \Modules\Wpbox\Models\Message::where('contact_id', $contact->id)
                ->where('is_message_by_contact', 1)
                ->orderBy('id', 'desc')
                ->first();

            $userMessageText = $lastUserMessage ? $lastUserMessage->value : '';
            Log::info("[AVISO] Último mensaje del usuario", [
                'lastUserMessage_id' => $lastUserMessage ? $lastUserMessage->id : null,
                'userMessageText' => $userMessageText
            ]);

            $componentsArray = [
                [
                    "type" => "body",
                    "parameters" => [
                        [
                            "type" => "text",
                            "text" => $contact->name
                        ],
                        [
                            "type" => "text",
                            "text" => $userMessageText
                        ]
                    ]
                ]
            ];

            $componentsJson = json_encode($componentsArray);
            $components = json_decode($componentsJson, true);

            try {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Content-Type' => 'application/json',
                ])->post($url, [
                    'messaging_product' => 'whatsapp',
                    'to' => $aviso_mensaje_celular,
                    'type' => 'template',
                    'template' => [
                        'name' => $aviso_mensaje_template,
                        'language' => [
                            'code' => $aviso_mensaje_lenguaje
                        ],
                        'components' => $components
                    ]
                ]);

                $statusCode = $response->status();
                $content = json_decode($response->body(), true);
            } catch (\Exception $e) {
                Log::error("[AVISO] Error al mandar mensaje de aviso", [
                    'error' => $e->getMessage()
                ]);
            }
        }
    }

    // funcion que manda los mensajes de la campaña a whatsapp desde el job o normal es lo que
    // se ejecuta al apretar el boton de ENVIAR MENSAJES PENDIENTES ( LOS QUE TIENEN STATUS 0 )
    private function sendCampaignMessageToWhatsApp(Message $message)
    {
        // We need data per company
        $company = null;
        try {
            $company = $message->campaign->company;
            $message->contact->phone;
        } catch (\Throwable $th) {
            $message->error = "The company or contact is not found";
            $message->status = 5;
            $message->update();
            return; // Salir de la función, no continuar con el proceso
        }

        // Validación del número de teléfono
        if ($message->contact->phone === '0000000000') {
            $message->error = "El número no esta especificado";
            $message->status = 5;
            $message->update();
            return; // Salir de la función, no continuar con el proceso
        }

        if ($company) {
            $url = self::$facebookAPI . $this->getPhoneID($company) . '/messages';
            $accessToken = $this->getToken($company);

            $dataToSend = [
                'messaging_product' => 'whatsapp',
                'to' => $message->contact->phone,
                'type' => 'template',
                'template' => [
                    "name" => $message->campaign->template->name,
                    "language" => [
                        "code" => $message->campaign->template->language
                    ],
                    "components" => json_decode($message->components)
                ]
            ];

            try {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Content-Type' => 'application/json',
                ])->post($url, $dataToSend);

                $statusCode = $response->status();
                $content = json_decode($response->body(), true);

                $message->mandado_at = now();
                if (isset($content['messages'])) {
                    $message->fb_message_id = $content['messages'][0]['id'];
                } else {
                    $message->error = isset($content['error']) ? $content['error']['message'] : "Unknown error";
                }

                $message->update();
            } catch (\Exception $e) {
                // Manejo de excepción
            }
        }
    }

    // Este es el webhook que recibe los mensajes de whatsapp
    public function receiveMessage(Request $request, $token)
    {
        $token = PersonalAccessToken::findToken($token);

        if ($token) {
            // Autenticar solo para esta petición (sin disparar evento Login ni crear sesión)
            $user = User::findOrFail($token->tokenable_id);
            Auth::onceUsingId($user->id);

            // if the user is admin
            if ($user->hasRole('admin')) {
                // Find company based on the WABAID
                $wabaid = $request->entry[0]['id'];
                $company_id = Config::where('value', $wabaid)->first()->model_id;
                if ($company_id) {
                    $company = Company::find($company_id);
                    if (!$company) {
                        return response()->json(['send' => false, 'error' => "Company not found"]);
                    }
                } else {
                    return response()->json(['send' => false, 'error' => "Company not found"]);
                }
            } else {
                // Company
                $company = $this->getCompany();
            }

            // Resend the Request to webhook
            try {
                $whatsapp_data_send_webhook = $company->getConfig('whatsapp_data_send_webhook', "");
                if (strlen($whatsapp_data_send_webhook) > 5) {
                    Http::post($whatsapp_data_send_webhook, $request->all());
                }
            } catch (\Throwable $th) {
                // throw $th;
            }

            // Get the message object
            try {
                $value = $request->entry[0]['changes'][0]['value'];
                if (isset($value['statuses'])) {
                    // Status change -- Message update
                    $newStatus = $value['statuses'][0]['status'];
                    $messageFBID = $value['statuses'][0]['id'];
                    $message = Message::where('fb_message_id', $messageFBID)->first();
                    if ($message) {
                        $message_previous_status = $message->status;
                        if ($newStatus == "sent" && !in_array((int) $message->status, [3, 4, 6], true)) {
                            $message->status = 2;
                        } elseif ($newStatus == "delivered" && !in_array((int) $message->status, [4, 6], true)) {
                            $message->status = 3;
                        } elseif ($newStatus == "read" && (int) $message->status !== 6) {
                            $message->status = 4;
                        } elseif ($newStatus == "failed") {
                            $message->status = 5;
                            $message->error = $value['statuses'][0]['errors'][0]['message'] ?? 'Unknown error';
                        }
                        $message->update();

                        if ($message->campaign_id != null && $message_previous_status != $message->status) {
                            $this->markCampaignForCounterSync((int) $message->campaign_id);
                        }
                    }
                } else {
                    // Message receive
                    $phone = $value['messages'][0]['from'];

                    // Check if this phone is in the blacklist
                    $blacklist = $company->getConfig('black_listed_phone_numbers', "");
                    if (strlen($blacklist) > 5) {
                        $blacklist = explode(",", $blacklist);

                        if (in_array($phone, $blacklist)) {
                            return response()->json(['send' => false, 'error' => "Blacklisted"]);
                        }
                    }

                    $type = $value['messages'][0]['type'];
                    $name = $value['contacts'][0]['profile']['name'];
                    $messageID = $value['messages'][0]['id'];

                    // Resolución en cascada del contacto (acotada a la compañía):
                    // Prioridad 1: Si el paciente citó/respondió a un mensaje específico (context.id)
                    $contact = null;
                    $replyToFbId = $value['messages'][0]['context']['id'] ?? null;
                    if ($replyToFbId) {
                        $replyContactId = Message::where('company_id', $company->id)
                            ->where('fb_message_id', $replyToFbId)
                            ->value('contact_id');
                        if ($replyContactId) {
                            $contact = Contact::where('company_id', $company->id)
                                ->find($replyContactId);
                        }
                    }

                    // Prioridad 2: Entre todos los pacientes con ese teléfono, elegir el de actividad más reciente
                    if (!$contact) {
                        $cleanPhone = preg_replace('/\D+/', '', (string) $phone);
                        $phoneVariants = array_values(array_unique(array_filter([
                            (string) $phone,
                            $cleanPhone,
                            '+' . $cleanPhone,
                        ])));

                        $contact = Contact::where('company_id', $company->id)
                            ->whereIn('phone', $phoneVariants)
                            ->orderByDesc('last_reply_at')
                            ->orderByDesc('id')
                            ->first();
                    }

                    if (!$contact) {
                        // Create new contact
                        $contact = Contact::create([
                            'name' => $name . '_' . now()->format('YmdHis'),
                            'phone' => $phone,
                            'avatar' => '',
                            'company_id' => $company->id,
                            'has_chat' => true,
                            'created_at' => now(),
                            'updated_at' => now(),
                            'enabled_bot' => 1,
                            'enabled_ai_bot' => 1,
                            'subscribed' => 1,
                            'last_support_reply_at' => null,
                            'last_reply_at' => now(),
                            "last_message" => "",
                            "is_last_message_by_contact" => true,
                        ]);
                    }

                    if ($type == "image") {
                        $urlLink = $this->downloadAndStoreMedia($value['messages'][0]['image']['id'], ".jpg");
                        $message = $contact->sendMessage($urlLink, true, false, "IMAGE", $messageID);
                    } elseif ($type == "audio") {
                        $urlLink = $this->downloadAndStoreMedia($value['messages'][0]['audio']['id'], '.mp3');
                        $message = $contact->sendMessage($urlLink, true, false, "AUDIO", $messageID);
                    } elseif ($type == "video") {
                        $urlLink = $this->downloadAndStoreMedia($value['messages'][0]['video']['id'], '.mp4');
                        $message = $contact->sendMessage($urlLink, true, false, "VIDEO", $messageID);
                    } elseif ($type == "document") {
                        $urlLink = $this->downloadAndStoreMedia($value['messages'][0]['document']['id'], '.pdf');
                        $message = $contact->sendMessage($urlLink, true, false, "DOCUMENT", $messageID);
                    } elseif ($type == "text") {
                        $message = $value['messages'][0]['text']['body'];
                        $message = $contact->sendMessage($message, true, false, "TEXT", $messageID);
                    } elseif ($type == "interactive") {
                        if ($value['messages'][0]['interactive']['type'] == "button_reply") {
                            $messageContent = $value['messages'][0]['interactive']['button_reply']['title'];
                            $buttonId = $value['messages'][0]['interactive']['button_reply']['id'];
                            $message = $contact->sendMessage($messageContent, true, false, "TEXT", $messageID, $buttonId);

                            try {
                                $contact->botReply($buttonId, $message);
                            } catch (\Throwable $th) {
                                // Manejo de error
                            }
                        }
                    } elseif ($type == "contacts" || $type == "contact") {
                        $message = $contact->sendMessage(__("Contact message is sent. But the message format is unsupported"), true, false, "TEXT", $messageID);
                    } elseif ($type == "location") {
                        $message = "https://www.google.com/maps?q=" . $value['messages'][0]['location']['latitude'] . ',' . $value['messages'][0]['location']['longitude'];
                        $message = $contact->sendMessage($message, true, false, "LOCATION", $messageID);
                    } elseif ($type == "button") {
                        $message = $value['messages'][0]['button']['text'];
                        $message = $contact->sendMessage($message, true, false, "TEXT", $messageID);
                    }
                }

                return response()->json(['send' => true]);
            } catch (\Throwable $th) {
                return response()->json(['send' => false, 'error' => $th, 'data' => $request->all()]);
            }
        } else {
            return response()->json(['send' => false]);
        }
    }

    public function downloadAndStoreMedia($mediaID, $ext = ".jpg")
    {
        $url = self::$facebookAPI . $mediaID;
        $accessToken = $this->getToken();
        $company = $this->getCompany();
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'application/json',
            ])->get($url);

            $statusCode = $response->status();
            $content = json_decode($response->body(), true);

            $responseImage = $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
            ])->get($content['url']);

            $fileContents = $responseImage->getBody()->getContents();

            // Define the local path where you want to save the downloaded file
            if (config('settings.use_s3_as_storage', false)) {
                // S3 - store per company
                $fileName = 'uploads/media/received/' . $company->id . "/" . $content['id'] . $ext;
                $path = Storage::disk('s3')->put($fileName, $fileContents, 'public');
                return Storage::disk('s3')->url($fileName);
            } else {
                // Regular
                $localPath = public_path('uploads/media/' . $content['id'] . $ext);
                file_put_contents($localPath, $fileContents);
                $url = config('app.url') . "/uploads/media/" . $content['id'] . $ext;
                return preg_replace('#(https?:\/\/[^\/]+)\/\/#', '$1/', $url);
            }
        } catch (\Exception $e) {
            dd($e);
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
                    $company->setConfig('whatsapp_webhook_verified', "yes");

                    return response($challenge . 'simon', 200);
                } else {
                    return response()->json([], 403);
                }
            }
        } else {
            return response()->json([], 403);
        }
    }

    /**
     * Upload a file to facebook and return the handle using the upload API
     */
    public function uploadDocumentToFacebook($file)
    {
        $company = $this->getCompany();
        $facebook_app_id = $company->getConfig('whatsapp_business_account_id', '');
        if (strlen($facebook_app_id) < 5) {
            throw new \Exception('Facebook App ID is not set. Please set it in the App Settings.');
        }
        $url = self::$facebookAPI . $facebook_app_id . '/media';
        $mediaURL = self::$facebookAPI . $facebook_app_id . '/uploads';
        $accessToken = $this->getToken();

        try {
            $uploadSessionResponse = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'application/json',
            ])->post($mediaURL, [
                'file_length' => $file->getSize(),
                'file_type' => $file->getMimeType(),
                'file_name' => $file->getClientOriginalName()
            ]);

            $uploadSession = json_decode($uploadSessionResponse->body(), true);

            if (!isset($uploadSession['id'])) {
                throw new \Exception('Failed to get upload session ID');
            }

            $uploadURL = self::$facebookAPI . $uploadSession['id'];

            $response = Http::withHeaders([
                'Authorization' => 'OAuth ' . $accessToken,
                'Content-Type' => 'application/json',
                'file_offset' => '0'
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
        $url = self::$facebookAPI . $this->getAccountID() . '/message_templates';
        $accessToken = $this->getToken();
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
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
        $url = self::$facebookAPI . $this->getAccountID() . '/message_templates?name=' . $templateName;
        $accessToken = $this->getToken();
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'application/json',
            ])->delete($url);

            $statusCode = $response->status();
            $content = json_decode($response->body(), true);
            return ['status' => $statusCode, 'content' => $content];
        } catch (\Exception $e) {
            return ['status' => 500, 'content' => $e->getMessage()];
        }
    }

    public function loadTemplatesFromWhatsApp($after = "")
    {
        $url = self::$facebookAPI . $this->getAccountID() . '/message_templates';
        $queryParams = [
            'fields' => 'name,category,language,quality_score,components,status',
            'limit' => 100
        ];
        if ($after != "") {
            $queryParams['after'] = $after;
        }
        $headers = [
            'Authorization' => 'Bearer ' . $this->getToken()
        ];

        $response = Http::withHeaders($headers)->get($url, $queryParams);

        if ($response->successful()) {
            $responseData = $response->json();
            $companyID = $this->getCompany()->id;

            // 1. Obtén los IDs de la API
            $apiTemplateIds = collect($responseData['data'])->pluck('id')->toArray();

            // 2. Soft delete solo los que ya no existen en la API
            Template::where('company_id', $companyID)
                ->whereNotIn('id', $apiTemplateIds)
                ->update(['deleted_at' => now()]);

            // 3. Upsert los templates de la API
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

            // Si hay más páginas, sigue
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

    public function sendMessageToWhatsApp(Message $message, $contact)
    {
        $url = self::$facebookAPI . $this->getPhoneID() . '/messages';
        $accessToken = $this->getToken();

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
                            ? '[ESTO ES UN DEMO] ' . $message->value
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

                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Content-Type' => 'application/json',
                ])->post($url, $dataToSend);

                $content = json_decode($response->body(), true);

                if (isset($content['error'])) {
                    $message->error = $content['error']['message'];
                    $message->update();
                } elseif (isset($content['messages'][0]['id'])) {
                    $message->fb_message_id = $content['messages'][0]['id'];
                    $message->update();
                }
            } catch (\Exception $e) {
                Log::error('[WHATSAPP] Error enviando mensaje', [
                    'message_id' => $message->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }
}