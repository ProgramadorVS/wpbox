<?php

namespace Modules\Wpbox\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\Ai\HandoffService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Modules\Contacts\Models\Field;
use Modules\Contacts\Models\Group;
use Modules\Wpbox\Events\Chatlistchange;
use Modules\Wpbox\Models\Contact;
use Modules\Wpbox\Models\Message;
use Modules\Wpbox\Models\Reply;
use Modules\Wpbox\Models\Template;
use Modules\Wpbox\Traits\Whatsapp;

class ChatController extends Controller
{
    use Whatsapp;

    private const CONTACT_CHAT_COLUMNS = [
        'contacts.id',
        'contacts.company_id',
        'contacts.name',
        'contacts.phone',
        'contacts.avatar',
        'contacts.expediente',
        'contacts.observaciones',
        'contacts.borrado',
        'contacts.has_chat',
        'contacts.is_last_message_by_contact',
        'contacts.last_message',
        'contacts.last_reply_at',
        'contacts.last_client_reply_at',
        'contacts.last_support_reply_at',
        'contacts.user_id',
        'contacts.enabled_bot',
        'contacts.language',
    ];

    private const MESSAGE_CHAT_COLUMNS = [
        'id',
        'contact_id',
        'value',
        'header_text',
        'header_image',
        'header_document',
        'header_video',
        'header_audio',
        'header_location',
        'footer_text',
        'buttons',
        'is_message_by_contact',
        'is_campign_messages',
        'status',
        'error',
        'created_at',
    ];

    private function handleHumanChatInteraction(Contact $contact, bool $pauseBot = true): void
    {
        try {
            $handoff = app(HandoffService::class);
            if ($pauseBot) {
                $handoff->pauseBotForHumanReply((int) $contact->company_id, (int) $contact->id);
            }
            $handoff->markPendingAlertsAttended((int) $contact->company_id, (string) $contact->phone, Auth::user());
        } catch (\Throwable $e) {
            Log::warning('[CHAT] Error sincronizando pausa/alerta de handoff', ['error' => $e->getMessage()]);
        }
    }

    private function resolveActiveContactTemplate()
    {
        $company = $this->getCompany();
        if (! $company) {
            return null;
        }

        $configuredId = trim((string) $company->getConfig('whatsapp_contact_template_id', ''));
        if ($configuredId !== '') {
            $tpl = Template::where('id', $configuredId)
                ->where('status', 'APPROVED')
                ->first();
            if ($tpl) {
                return $tpl;
            }
        }

        return Template::where('plantilla_contacto', 1)
            ->where('status', 'APPROVED')
            ->first();
    }

    private function registerChatAccessLog(Request $request): void
    {
        $userId = Auth::id();
        if (! $userId || session()->has('impersonate')) {
            return;
        }

        $sessionKey = 'acceso_chat_logged_' . $userId;
        if (session()->get($sessionKey, false)) {
            return;
        }

        try {
            DB::table('logs')->insert([
                'user_id' => (int) $userId,
                'ip_address' => (string) $request->ip(),
                'actividad' => 'acceso_chat',
                'last_activity' => now(),
            ]);

            session()->put($sessionKey, true);
        } catch (\Throwable $e) {
            Log::warning('No se pudo registrar acceso_chat en logs: ' . $e->getMessage());
        }
    }

    private function normalizePhone(?string $phone): string
    {
        return preg_replace('/\D+/', '', (string) $phone);
    }

    private function getPhoneVariants(?string $phone): array
    {
        $raw = trim((string) $phone);
        $clean = $this->normalizePhone($raw);

        return array_values(array_unique(array_filter([
            $raw,
            $clean,
            $clean !== '' ? '+' . $clean : '',
        ])));
    }

    private function getSiblingContactIds(int $contactId): array
    {
        $contact = Contact::select('id', 'phone')->find($contactId);
        if (! $contact) {
            return [$contactId];
        }

        $variants = $this->getPhoneVariants($contact->phone);
        if (empty($variants)) {
            return [$contactId];
        }

        $ids = Contact::whereIn('phone', $variants)->pluck('id')->map(fn ($id) => (int) $id)->all();

        return ! empty($ids) ? $ids : [$contactId];
    }

    private function formatUnifiedDisplayName($siblings): string
    {
        $names = collect($siblings)
            ->pluck('name')
            ->map(fn ($n) => mb_strtoupper(trim((string) $n), 'UTF-8'))
            ->filter()
            ->unique()
            ->values();

        if ($names->count() <= 1) {
            return (string) ($names->first() ?? '');
        }

        $tokenized = $names->map(fn ($n) => preg_split('/\s+/', $n));
        $firstTokens = $tokenized->first();

        if (count($firstTokens) >= 3) {
            $baseP1 = $firstTokens[0];
            $baseP2 = $firstTokens[1];

            $allShareTwoSurnames = $tokenized->every(function ($tokens) use ($baseP1, $baseP2) {
                return count($tokens) >= 3
                    && $tokens[0] === $baseP1
                    && $tokens[1] === $baseP2;
            });

            if ($allShareTwoSurnames) {
                $prefix = $firstTokens[0] . ' ' . $firstTokens[1];
                $givenNames = $tokenized
                    ->map(fn ($tokens) => implode(' ', array_slice($tokens, 2)))
                    ->unique()
                    ->implode(' / ');

                return $prefix . ' ' . $givenNames;
            }
        }

        return $names->implode(' / ');
    }

    private function buildUnifiedChatList($rawContacts)
    {
        if ($rawContacts->isEmpty()) {
            return collect([]);
        }

        $allVariants = $rawContacts
            ->flatMap(fn ($c) => $this->getPhoneVariants($c->phone))
            ->unique()
            ->values()
            ->all();

        $allSiblings = ! empty($allVariants)
            ? Contact::select('id', 'name', 'phone', 'expediente', 'observaciones', 'borrado', 'last_reply_at', 'last_client_reply_at')
                ->whereIn('phone', $allVariants)
                ->with(['groups:id,name,esauto'])
                ->orderByDesc('last_reply_at')
                ->orderByDesc('id')
                ->get()
            : collect([]);

        $siblingsByPhone = $allSiblings->groupBy(fn ($c) => $this->normalizePhone($c->phone));

        $seenPhones = [];
        $unified = collect([]);

        foreach ($rawContacts as $contact) {
            $normPhone = $this->normalizePhone($contact->phone);
            $groupKey = $normPhone !== '' ? $normPhone : 'id_' . $contact->id;

            if (isset($seenPhones[$groupKey])) {
                continue;
            }
            $seenPhones[$groupKey] = true;

            $siblings = ($normPhone !== '' && $siblingsByPhone->has($normPhone))
                ? $siblingsByPhone->get($normPhone)
                : collect([$contact]);

            if (! $siblings->contains('id', $contact->id)) {
                $siblings = $siblings->prepend($contact);
            }

            $activeSiblings = $siblings
                ->filter(fn ($s) => (int) ($s->borrado ?? 0) === 0)
                ->values();

            $isInactiveOnly = $activeSiblings->isEmpty();
            $displaySiblings = $isInactiveOnly ? collect([$contact]) : $activeSiblings;

            $contact->is_inactive_only = $isInactiveOnly;
            $contact->display_name = $this->formatUnifiedDisplayName($displaySiblings);
            $contact->linked_contact_ids = $siblings->pluck('id')->map(fn ($id) => (int) $id)->values()->all();
            $contact->linked_contacts = $displaySiblings->map(fn ($s) => [
                'id'            => (int) $s->id,
                'name'          => mb_strtoupper(trim((string) $s->name), 'UTF-8'),
                'expediente'    => $s->expediente ?? '',
                'observaciones' => (string) ($s->observaciones ?? ''),
                'borrado'       => (int) ($s->borrado ?? 0),
                'groups'        => ($s->groups ?? collect([]))->map(fn ($g) => [
                    'id'     => (int) $g->id,
                    'name'   => $g->name,
                    'esauto' => (int) ($g->esauto ?? 0),
                ])->values()->all(),
            ])->values()->all();
            $contact->searchable_names = $displaySiblings->pluck('name')->filter()->implode(' ');

            $maxClientReply = $siblings->pluck('last_client_reply_at')->filter()->max();
            if ($maxClientReply) {
                $contact->last_client_reply_at = $maxClientReply;
            }

            $mergedGroups = $displaySiblings->flatMap(fn ($s) => $s->groups ?? collect([]))->unique('id')->values();
            $contact->setRelation('groups', $mergedGroups);
            $contact->group_ids = $mergedGroups->pluck('id')->map(fn ($id) => (int) $id)->values()->all();

            $unified->push($contact);
        }

        return $unified->values();
    }

    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index(Request $request)
    {
        if ($this->getCompany()->getConfig('whatsapp_webhook_verified', 'no') != 'yes' || $this->getCompany()->getConfig('whatsapp_settings_done', 'no') != 'yes') {
            return redirect(route('whatsapp.setup'));
        }

        $onlyAssigned = auth()->user()->hasRole('staff') && $this->getCompany()->getConfig('agent_assigned_only', 'false') != 'false';
        $initialContactId = $request->integer('contact_id') ?: null;
        $targetContact = null;

        if ($initialContactId) {
            $targetContact = Contact::select(self::CONTACT_CHAT_COLUMNS)
                ->with([
                    'groups:id,name,esauto',
                    'fields' => function ($q) {
                        $q->select('custom_contacts_fields.id', 'name')
                          ->withPivot('value');
                    },
                ])
                ->find($initialContactId);

            if ($targetContact) {
                if ($onlyAssigned) {
                    if ($targetContact->user_id === null) {
                        $targetContact->user_id = auth()->id();
                    } elseif ((int) $targetContact->user_id !== (int) auth()->id()) {
                        abort(403, 'No tienes permiso para acceder a este chat.');
                    }
                }

                $needsSave = $targetContact->isDirty('user_id');

                if (! $targetContact->has_chat || $targetContact->last_reply_at === null) {
                    $targetContact->has_chat = 1;
                    if ($targetContact->last_reply_at === null) {
                        $targetContact->last_reply_at = now();
                    }
                    if ($targetContact->last_message === null) {
                        $targetContact->last_message = '';
                    }
                    $needsSave = true;
                }

                if ($needsSave) {
                    $targetContact->save();
                }

                // Al abrir el chat de este contacto, cerrar cualquier alerta pendiente en las demás asistentes
                $this->handleHumanChatInteraction($targetContact, false);
            } else {
                $initialContactId = null;
            }
        }

        $templates = Template::where('status', 'APPROVED')->select('name', 'id', 'language')->get();
        $replies = Reply::where('type', 1)->whereNull('flow_id')->select('id', 'name', 'text')->get();
        $users = $this->getCompany()->users()->pluck('name', 'id');
        $hasContactTemplate = $this->resolveActiveContactTemplate() !== null;

        $grupos = Group::select('id', 'name', 'esauto')->orderBy('name')->get();

        $query = Contact::select(self::CONTACT_CHAT_COLUMNS)
            ->whereNotNull('last_reply_at')
            ->with([
                'groups:id,name,esauto',
                'fields' => function ($q) {
                    $q->select('custom_contacts_fields.id', 'name')
                      ->withPivot('value');
                },
            ])
            ->orderByDesc('last_reply_at');

        if ($onlyAssigned) {
            $query->where('user_id', auth()->user()->id);
        }

        $contactos_respondieron = $query->limit(250)->get();

        if ($targetContact && ! $contactos_respondieron->contains('id', $targetContact->id)) {
            $contactos_respondieron->prepend($targetContact);
        }

        $contactos_unificados = $this->buildUnifiedChatList($contactos_respondieron);

        if ($initialContactId) {
            $matchedThread = $contactos_unificados->first(function ($c) use ($initialContactId) {
                return (int) $c->id === (int) $initialContactId
                    || in_array((int) $initialContactId, $c->linked_contact_ids ?? [], true);
            });
            $initialContactId = $matchedThread ? (int) $matchedThread->id : null;
        }

        $this->registerChatAccessLog($request);

        return view('wpbox::chat.master', [
            'templates'          => $templates->toArray(),
            'replies'            => $replies->toArray(),
            'users'              => $users->toArray(),
            'grupos'             => $grupos->toArray(),
            'gruposEloquent'     => $grupos,
            'contactos'          => $contactos_unificados->toArray(),
            'initialContactId'   => $initialContactId,
            'hasContactTemplate' => $hasContactTemplate,
        ]);
    }

    public function chatlist($lastmessagetime)
    {
        $shouldWeReturnChats = $lastmessagetime == 'none';

        if (! $shouldWeReturnChats) {
            $lastUpdated = Contact::whereNotNull('last_reply_at')
                ->orderByDesc('last_reply_at')
                ->value('last_reply_at');

            $shouldWeReturnChats = ($lastUpdated != $lastmessagetime);
        }

        if ($shouldWeReturnChats) {
            $query = Contact::select(self::CONTACT_CHAT_COLUMNS)
                ->whereNotNull('last_reply_at')
                ->with([
                    'groups:id,name,esauto',
                    'fields' => function ($q) {
                        $q->select('custom_contacts_fields.id', 'name')
                          ->withPivot('value');
                    },
                ])
                ->orderByDesc('last_reply_at');

            if (auth()->user()->hasRole('staff') && $this->getCompany()->getConfig('agent_assigned_only', 'false') != 'false') {
                $query->where('user_id', auth()->user()->id);
            }

            $rawList = $query->limit(250)->get();
            $chatList = $this->buildUnifiedChatList($rawList);

            return response()->json([
                'data'          => $chatList,
                'status'        => true,
                'errMsg'        => '',
                'last_reply_at' => $chatList->first()->last_reply_at ?? null,
            ]);
        } else {
            return response()->json([
                'status' => false,
                'errMsg' => 'No changes',
            ]);
        }
    }

    public function assignContact(Request $request, Contact $contact)
    {
        $validatedData = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $contact->user_id = $validatedData['user_id'];
        $contact->save();

        event(new Chatlistchange($contact->id, $contact->company_id));

        return response()->json([
            'status'  => true,
            'message' => 'Contact assigned successfully',
        ]);
    }

    public function markAsAnswered(Contact $contact)
    {
        $siblingIds = $this->getSiblingContactIds((int) $contact->id);

        Contact::whereIn('id', $siblingIds)->update([
            'is_last_message_by_contact' => 0,
        ]);

        $this->handleHumanChatInteraction($contact, false);

        event(new Chatlistchange($contact->id, $contact->company_id));

        return response()->json([
            'status'  => true,
            'message' => 'Conversación marcada como contestada.',
        ]);
    }

    public function chatmessages(Request $request, $contact)
    {
        $limit = 40;
        $beforeId = $request->query('before_id');
        $siblingIds = $this->getSiblingContactIds((int) $contact);

        $query = Message::select(self::MESSAGE_CHAT_COLUMNS)
            ->whereIn('contact_id', $siblingIds)
            ->where('status', '>', 0);

        if ($beforeId) {
            $query->where('id', '<', $beforeId);
        }

        $messages = $query->orderBy('id', 'desc')
            ->limit($limit + 1)
            ->get();

        $hasMore = $messages->count() > $limit;
        if ($hasMore) {
            $messages = $messages->slice(0, $limit)->values();
        }

        return response()->json([
            'data'     => $messages,
            'has_more' => $hasMore,
            'status'   => true,
            'errMsg'   => '',
        ]);
    }

    public function sendMessageToContact(Request $request, \Modules\Wpbox\Models\Contact $contact)
    {
        $validator = Validator::make($request->all(), [
            'message' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            $errorsString = implode("\n", $validator->errors()->all());

            return response()->json([
                'status' => false,
                'errMsg' => $errorsString,
            ]);
        }

        if (strip_tags($request->message) != $request->message) {
            return response()->json([
                'status' => false,
                'errMsg' => __('Only text is allowed!'),
            ]);
        }

        $messageSend = $contact->sendMessage(strip_tags($request->message), false);

        // Pausa temporal del bot (20 min por defecto) + cierra alertas en otras pantallas
        $this->handleHumanChatInteraction($contact, true);

        return response()->json([
            'status'      => true,
            'messagetime' => $messageSend->created_at->format('Y-m-d H:i:s'),
            'message'     => $messageSend,
            'errMsg'      => '',
        ]);
    }

    public function sendImageMessageToContact(Request $request, Contact $contact)
    {
        $imageUrl = '';
        if (config('settings.use_s3_as_storage', false)) {
            $path = $request->image->storePublicly('uploads/media/send/' . $contact->company_id, 's3');
            $imageUrl = Storage::disk('s3')->url($path);
        } else {
            $path = $request->image->store(null, 'public_media_upload');
            $imageUrl = Storage::disk('public_media_upload')->url($path);
        }

        $fileType = $request->file('image')->getMimeType();
        if (str_contains($fileType, 'image')) {
            $messageType = 'IMAGE';
        } elseif (str_contains($fileType, 'video')) {
            $messageType = 'VIDEO';
        } elseif (str_contains($fileType, 'audio')) {
            $messageType = 'AUDIO';
        } else {
            $messageType = 'IMAGE';
        }

        $messageSend = $contact->sendMessage($imageUrl, false, false, $messageType);
        $this->handleHumanChatInteraction($contact, true);

        return response()->json([
            'message'     => $messageSend,
            'messagetime' => $messageSend->created_at->format('Y-m-d H:i:s'),
            'status'      => true,
            'errMsg'      => '',
        ]);
    }

    public function sendDocumentMessageToContact(Request $request, Contact $contact)
    {
        $fileURL = '';
        if (config('settings.use_s3_as_storage', false)) {
            $path = $request->file->storePublicly('uploads/media/send/' . $contact->company_id, 's3');
            $fileURL = Storage::disk('s3')->url($path);
        } else {
            $path = $request->file->store(null, 'public_media_upload');
            $fileURL = Storage::disk('public_media_upload')->url($path);
        }

        $messageSend = $contact->sendMessage($fileURL, false, false, 'DOCUMENT');
        $this->handleHumanChatInteraction($contact, true);

        return response()->json([
            'message'     => $messageSend,
            'messagetime' => $messageSend->created_at->format('Y-m-d H:i:s'),
            'status'      => true,
            'errMsg'      => '',
        ]);
    }

    public function getFields($class = 'col-md-4', $getCustom = true)
    {
        $fields = [];
        $customFieldStart = 0;
        if ($getCustom) {
            $customFields = Field::get()->toArray();
            $i = $customFieldStart;
            foreach ($customFields as $filedkey => $customField) {
                $i++;
                $fields[$i] = [
                    'class'       => $class,
                    'ftype'       => 'input',
                    'type'        => $customField['type'],
                    'name'        => __($customField['name']),
                    'id'          => $customField['id'],
                    'placeholder' => __($customField['name']),
                    'required'    => false,
                ];
            }
        }

        return $fields;
    }

    public function sendDefaultContactTemplate(Request $request, Contact $contact)
    {
        try {
            $template = $this->resolveActiveContactTemplate();

            if (! $template) {
                return response()->json([
                    'status' => false,
                    'errMsg' => 'Requiere configurar la plantilla de primera conversación. El Administrador debe configurarla en la sección Configuración → Configuración de Chat.',
                ]);
            }

            $content = '';
            $header_text = '';
            $footer = '';
            $buttons = [];

            $components = is_string($template->components)
                ? (json_decode($template->components, true) ?? [])
                : (is_array($template->components) ? $template->components : []);

            foreach ($components as $component) {
                $type = strtoupper($component['type'] ?? '');
                if ($type === 'HEADER' && strtoupper($component['format'] ?? '') === 'TEXT') {
                    $header_text = $component['text'] ?? '';
                } elseif ($type === 'BODY') {
                    $content = $component['text'] ?? '';
                } elseif ($type === 'FOOTER') {
                    $footer = $component['text'] ?? '';
                } elseif ($type === 'BUTTONS') {
                    $buttons = $component['buttons'] ?? [];
                }
            }

            $company = $this->getCompany();
            $accessToken = $company->getConfig('whatsapp_permanent_access_token', '');
            $phoneNumberId = $company->getConfig('whatsapp_phone_number_id', '');

            if (empty($accessToken) || empty($phoneNumberId)) {
                return response()->json([
                    'status' => false,
                    'errMsg' => 'Faltan las credenciales de WhatsApp Cloud API en la configuración.',
                ]);
            }

            $url = "https://graph.facebook.com/v19.0/{$phoneNumberId}/messages";
            $payload = [
                'messaging_product' => 'whatsapp',
                'to'                => $contact->phone,
                'type'              => 'template',
                'template'          => [
                    'name'     => $template->name,
                    'language' => [
                        'code' => $template->language,
                    ],
                ],
            ];

            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type'  => 'application/json',
            ])->post($url, $payload);

            $responseData = $response->json();
            $fbMessageId = $responseData['messages'][0]['id'] ?? null;
            $errorMessage = $responseData['error']['message'] ?? null;

            $messageSent = Message::create([
                'contact_id'            => $contact->id,
                'company_id'            => $contact->company_id,
                'value'                 => $content !== '' ? $content : $template->name,
                'header_image'          => '',
                'header_video'          => '',
                'header_audio'          => '',
                'header_document'       => '',
                'footer_text'           => $footer,
                'buttons'               => json_encode($buttons),
                'header_text'           => $header_text,
                'is_message_by_contact' => false,
                'is_campign_messages'   => true,
                'status'                => $errorMessage ? 0 : 1,
                'fb_message_id'         => $fbMessageId,
                'error'                 => $errorMessage ?? '',
                'scchuduled_at'         => now(),
                'components'            => '[]',
            ]);

            $contact->has_chat = true;
            $contact->last_reply_at = now();
            $contact->last_support_reply_at = now();
            $contact->is_last_message_by_contact = false;
            $contact->last_message = $contact->trimString($content !== '' ? $content : $template->name, 40);
            $contact->save();

            $this->handleHumanChatInteraction($contact, true);

            if ($errorMessage) {
                return response()->json([
                    'status'  => false,
                    'message' => $messageSent->fresh(),
                    'errMsg'  => 'Meta API: ' . $errorMessage,
                ]);
            }

            return response()->json([
                'status'  => true,
                'message' => $messageSent->fresh(),
                'errMsg'  => '',
            ]);
        } catch (\Throwable $e) {
            Log::error('Error en sendDefaultContactTemplate: ' . $e->getMessage(), [
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return response()->json([
                'status' => false,
                'errMsg' => 'Error interno: ' . $e->getMessage(),
            ]);
        }
    }

    public function chatMessageStatuses($contact)
    {
        $siblingIds = $this->getSiblingContactIds((int) $contact);

        $statuses = Message::whereIn('contact_id', $siblingIds)
            ->where('is_message_by_contact', 0)
            ->orderBy('id', 'desc')
            ->limit(25)
            ->select('id', 'status', 'error')
            ->get();

        return response()->json([
            'status' => true,
            'data'   => $statuses,
        ]);
    }
}