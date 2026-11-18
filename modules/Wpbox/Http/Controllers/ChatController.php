<?php

namespace Modules\Wpbox\Http\Controllers;

use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use Modules\Wpbox\Models\Contact;
use Modules\Wpbox\Models\Message;
use Illuminate\Support\Facades\Storage;
use Modules\Wpbox\Models\Reply;
use Modules\Wpbox\Models\Template;
use Modules\Wpbox\Traits\Whatsapp;
use Illuminate\Support\Facades\Validator;
use Modules\Wpbox\Events\Chatlistchange;
use Modules\Contacts\Models\Field;
use Modules\Contacts\Models\Group;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;

class ChatController extends Controller
{
    use Whatsapp;

    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        if ($this->getCompany()->getConfig('whatsapp_webhook_verified', 'no') != 'yes' || $this->getCompany()->getConfig('whatsapp_settings_done', 'no') != 'yes') {
            return redirect(route('whatsapp.setup'));
        }

        $templates = Template::where('status', 'APPROVED')->select('name', 'id', 'language')->get();
        $replies = Reply::where('type', 1)->whereNull('flow_id')->get();
        $users = $this->getCompany()->users()->pluck('name', 'id');

        // Optimización: Traer grupos únicamente con el ID de sus contactos para no saturar la RAM
        $grupos = Group::with(['contacts' => function ($q) {
            $q->select('contacts.id');
        }])->get();

        // Consulta optimizada de contactos (sin el eager loading innecesario de messages)
        $query = Contact::whereNotNull('last_reply_at')
            ->with([
                'groups:id,name',
                'country:id,name,iso2',
                'fields' => function ($q) {
                    $q->select('custom_contacts_fields.id', 'name')
                      ->withPivot('value');
                }
            ])
            ->select('contacts.*')
            ->orderByDesc('last_reply_at');

        if (auth()->user()->hasRole('staff') && $this->getCompany()->getConfig('agent_assigned_only', 'false') != 'false') {
            $query->where('user_id', auth()->user()->id);
        }

        // Límite sano de las 250 conversaciones más recientes para carga instantánea
        $contactos_respondieron = $query->limit(250)->get();

        // Procesamiento de campos personalizados
        $fieldsTemplate = $this->getFields('col-md-4', true);

        $contactos_respondieron->transform(function ($contact) use ($fieldsTemplate) {
            $contact->custom_fields = collect($fieldsTemplate)->map(function ($field) use ($contact) {
                $field['value'] = $contact->fields->firstWhere('id', $field['id'])->pivot->value ?? null;
                return $field;
            })->toArray();
            return $contact;
        });

        return view('wpbox::chat.master', [
            'templates'      => $templates->toArray(),
            'replies'        => $replies->toArray(),
            'users'          => $users->toArray(),
            'grupos'         => $grupos->toArray(),
            'gruposEloquent' => $grupos,
            'contactos'      => $contactos_respondieron->toArray(),
        ]);
    }

    /**
     * API: Obtener lista de chats actualizada
     */
    public function chatlist($lastmessagetime)
    {
        $shouldWeReturnChats = $lastmessagetime == "none";

        if (!$shouldWeReturnChats) {
            $lastUpdated = Contact::whereNotNull('last_reply_at')
                ->orderByDesc('last_reply_at')
                ->value('last_reply_at');

            $shouldWeReturnChats = ($lastUpdated != $lastmessagetime);
        }

        if ($shouldWeReturnChats) {
            $query = Contact::whereNotNull('last_reply_at')
                ->with([
                    'groups:id,name',
                    'country:id,name,iso2',
                    'fields' => function ($q) {
                        $q->select('custom_contacts_fields.id', 'name')
                          ->withPivot('value');
                    }
                ])
                ->select('contacts.*')
                ->orderByDesc('last_reply_at');

            if (auth()->user()->hasRole('staff') && $this->getCompany()->getConfig('agent_assigned_only', 'false') != 'false') {
                $query->where('user_id', auth()->user()->id);
            }

            $chatList = $query->limit(250)->get();

            $fieldsTemplate = $this->getFields('col-md-4', true);
            $chatList->transform(function ($contact) use ($fieldsTemplate) {
                $contact->custom_fields = collect($fieldsTemplate)->map(function ($field) use ($contact) {
                    $field['value'] = $contact->fields->firstWhere('id', $field['id'])->pivot->value ?? null;
                    return $field;
                })->toArray();
                return $contact;
            });

            return response()->json([
                'data'          => $chatList,
                'status'        => true,
                'errMsg'        => '',
                'last_reply_at' => $chatList->first()->last_reply_at ?? null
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

   public function chatmessages(Request $request, $contact)
    {
        $limit = 40;
        $beforeId = $request->query('before_id');

        $query = Message::where('contact_id', $contact)
            ->where('status', '>', 0);

        if ($beforeId) {
            $query->where('id', '<', $beforeId);
        }

        // Pedimos 1 más del límite para saber si hay más historial hacia atrás sin hacer un COUNT() extra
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
            'message' => 'required|string|max:500'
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

        return response()->json([
            'status'      => true,
            'messagetime' => $messageSend->created_at->format('Y-m-d H:i:s'),
            'message'     => $messageSend,
            'errMsg'      => '',
        ]);
    }

    public function sendImageMessageToContact(Request $request, Contact $contact)
    {
        $imageUrl = "";
        if (config('settings.use_s3_as_storage', false)) {
            $path = $request->image->storePublicly('uploads/media/send/' . $contact->company_id, 's3');
            $imageUrl = Storage::disk('s3')->url($path);
        } else {
            $path = $request->image->store(null, 'public_media_upload');
            $imageUrl = Storage::disk('public_media_upload')->url($path);
        }

        $fileType = $request->file('image')->getMimeType();
        if (str_contains($fileType, 'image')) {
            $messageType = "IMAGE";
        } elseif (str_contains($fileType, 'video')) {
            $messageType = "VIDEO";
        } elseif (str_contains($fileType, 'audio')) {
            $messageType = "AUDIO";
        } else {
            $messageType = "IMAGE";
        }

        $messageSend = $contact->sendMessage($imageUrl, false, false, $messageType);
        return response()->json([
            'message'     => $messageSend,
            'messagetime' => $messageSend->created_at->format('Y-m-d H:i:s'),
            'status'      => true,
            'errMsg'      => '',
        ]);
    }

    public function sendDocumentMessageToContact(Request $request, Contact $contact)
    {
        $fileURL = "";
        if (config('settings.use_s3_as_storage', false)) {
            $path = $request->file->storePublicly('uploads/media/send/' . $contact->company_id, 's3');
            $fileURL = Storage::disk('s3')->url($path);
        } else {
            $path = $request->file->store(null, 'public_media_upload');
            $fileURL = Storage::disk('public_media_upload')->url($path);
        }

        $messageSend = $contact->sendMessage($fileURL, false, false, "DOCUMENT");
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
                    'required'    => false
                ];
            }
        }

        return $fields;
    }

public function sendDefaultContactTemplate(Request $request, Contact $contact)
    {
        try {
            // 1. Buscar la plantilla activa en wa_templates
            $template = Template::where('plantilla_contacto', 1)
                ->where('status', 'APPROVED')
                ->first();

            if (!$template) {
                return response()->json([
                    'status' => false,
                    'errMsg' => 'No hay ninguna Plantilla de Contacto activa configurada en /campanias.',
                ]);
            }

            // 2. Extraer el texto de la plantilla para pintarlo en el globo del chat
            $content = "";
            $header_text = "";
            $footer = "";
            $buttons = [];

            $components = is_string($template->components)
                ? (json_decode($template->components, true) ?? [])
                : (is_array($template->components) ? $template->components : []);

            foreach ($components as $component) {
                $type = strtoupper($component['type'] ?? '');
                if ($type === "HEADER" && strtoupper($component['format'] ?? '') === "TEXT") {
                    $header_text = $component['text'] ?? '';
                } elseif ($type === "BODY") {
                    $content = $component['text'] ?? '';
                } elseif ($type === "FOOTER") {
                    $footer = $component['text'] ?? '';
                } elseif ($type === "BUTTONS") {
                    $buttons = $component['buttons'] ?? [];
                }
            }

            // 3. Obtener credenciales de WhatsApp de la empresa
            $company = $this->getCompany();
            $accessToken = $company->getConfig('whatsapp_permanent_access_token', '');
            $phoneNumberId = $company->getConfig('whatsapp_phone_number_id', '');

            if (empty($accessToken) || empty($phoneNumberId)) {
                return response()->json([
                    'status' => false,
                    'errMsg' => 'Faltan las credenciales de WhatsApp Cloud API en la configuración.',
                ]);
            }

            // 4. Enviar la plantilla directamente a Facebook Graph API (sin requerir campaña)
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

            // 5. Guardar el mensaje en la tabla messages
            $messageSent = Message::create([
                "contact_id"            => $contact->id,
                "company_id"            => $contact->company_id,
                "value"                 => $content !== "" ? $content : $template->name,
                "header_image"          => "",
                "header_video"          => "",
                "header_audio"          => "",
                "header_document"       => "",
                "footer_text"           => $footer,
                "buttons"               => json_encode($buttons),
                "header_text"           => $header_text,
                "is_message_by_contact" => false,
                "is_campign_messages"   => true,
                "status"                => $errorMessage ? 0 : 1,
                "fb_message_id"         => $fbMessageId,
                "error"                 => $errorMessage ?? "",
                "scchuduled_at"         => now(),
                "components"            => "[]",
            ]);

            // 6. Actualizar la vista previa del contacto en la columna izquierda
            $contact->has_chat = true;
            $contact->last_reply_at = now();
            $contact->last_support_reply_at = now();
            $contact->is_last_message_by_contact = false;
            $contact->last_message = $contact->trimString($content !== "" ? $content : $template->name, 40);
            $contact->save();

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
            \Illuminate\Support\Facades\Log::error('Error en sendDefaultContactTemplate: ' . $e->getMessage(), [
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]);

            return response()->json([
                'status' => false,
                'errMsg' => 'Error interno: ' . $e->getMessage(),
            ]);
        }
    }

    public function chatMessageStatuses($contact)
    {
        $statuses = Message::where('contact_id', $contact)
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