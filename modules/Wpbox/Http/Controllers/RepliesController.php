<?php

namespace Modules\Wpbox\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Wpbox\Models\Campaign;
use Modules\Wpbox\Models\Reply;

class RepliesController extends Controller
{
    private $provider = Reply::class;
    private $webroute_path = 'replies.';
    private $view_path = 'wpbox::replies.';
    private $parameter_name = 'reply';
    private $title = 'Respuesta Automática';
    private $titlePlural = 'Respuestas Automáticas';

    private function authChecker()
    {
        $this->ownerAndClientOnly();
    }

    public function index()
    {
        $this->authChecker();

        $isQuickReplies = request()->has('type') && request()->get('type') === 'qr';

        if ($isQuickReplies) {
            $items = $this->provider::where('type', 1)
                ->whereNull('flow_id')
                ->orderBy('id', 'desc')
                ->paginate(config('settings.paginate'));
        } else {
            $textBots = $this->provider::where('type', '!=', 1)
                ->whereNull('flow_id')
                ->orderBy('id', 'desc')
                ->get();

            $templateBots = Campaign::whereNull('contact_id')
                ->where('is_bot', true)
                ->orderBy('id', 'desc')
                ->get();

            $items = $textBots->merge($templateBots);
        }

        $totalItems = $isQuickReplies ? $items->total() : $items->count();

        $setup = [
            'iscontent' => true,
            'title' => $isQuickReplies ? __('Respuestas Rápidas') : __('Manejador de Respuestas Automáticas'),
            'subtitle' => $totalItems === 1 ? '1 registro' : $totalItems.' registros',
            'items' => $items,
            'item_names' => $this->titlePlural,
            'webroute_path' => $this->webroute_path,
            'parameter_name' => $this->parameter_name,
            'is_quick_replies' => $isQuickReplies,
            'hidePaging' => ! $isQuickReplies,
            'reply_action_link' => $isQuickReplies
                ? route($this->webroute_path.'create', ['type' => 'reply'])
                : route($this->webroute_path.'create', ['type' => 'bot']),
            'reply_action_name' => $isQuickReplies
                ? __('Crear Respuesta Rápida')
                : __('Crear Respuesta Automática'),
            'reply_action_link2' => $isQuickReplies ? null : route('campaigns.create', ['type' => 'bot']),
            'reply_action_name2' => $isQuickReplies ? null : __('Crear Respuesta (Plantilla)'),
        ];

        return view($this->view_path.'index', ['setup' => $setup]);
    }

    public function create()
    {
        $this->authChecker();

        $isBot = ! request()->has('type') || request()->get('type') === 'bot';

        return view($this->view_path.'edit', [
            'setup' => [
                'title' => $isBot ? __('Nueva Respuesta Automática') : __('Nueva Respuesta Rápida'),
                'action_link' => route($this->webroute_path.'index', ['type' => $isBot ? 'bot' : 'qr']),
                'action_name' => __('crud.back'),
                'iscontent' => true,
                'action' => route($this->webroute_path.'store'),
                'is_bot' => $isBot,
            ],
            'reply' => null,
        ]);
    }

    public function store(Request $request)
    {
        $this->authChecker();

        $type = (int) $request->input('type', 2);

        $field = $this->provider::create([
            'name' => trim((string) $request->name),
            'type' => $type,
            'text' => (string) $request->text,
            'trigger' => trim((string) $request->trigger),
            'active' => $request->boolean('active', true) ? 1 : 0,
            'header' => $type !== 1 ? trim((string) $request->header) : '',
            'footer' => $type !== 1 ? trim((string) $request->footer) : '',
            'button1' => $type !== 1 ? trim((string) $request->button1) : '',
            'button1_id' => $type !== 1 ? trim((string) $request->button1_id) : '',
            'button2' => $type !== 1 ? trim((string) $request->button2) : '',
            'button2_id' => $type !== 1 ? trim((string) $request->button2_id) : '',
            'button3' => $type !== 1 ? trim((string) $request->button3) : '',
            'button3_id' => $type !== 1 ? trim((string) $request->button3_id) : '',
            'button_name' => $type !== 1 ? trim((string) $request->button_name) : '',
            'button_url' => $type !== 1 ? trim((string) $request->button_url) : '',
        ]);

        return redirect()
            ->route($this->webroute_path.'index', ['type' => $type === 1 ? 'qr' : 'bot'])
            ->withStatus(__('crud.item_has_been_added', ['item' => __($this->title)]));
    }

    public function edit(Reply $reply)
    {
        $this->authChecker();

        $isBot = (int) $reply->type !== 1;

        return view($this->view_path.'edit', [
            'setup' => [
                'title' => __('Editar').': '.$reply->name,
                'action_link' => route($this->webroute_path.'index', ['type' => $isBot ? 'bot' : 'qr']),
                'action_name' => __('crud.back'),
                'iscontent' => true,
                'isupdate' => true,
                'action' => route($this->webroute_path.'update', [$this->parameter_name => $reply->id]),
                'is_bot' => $isBot,
            ],
            'reply' => $reply,
        ]);
    }

    public function update(Request $request, $id)
    {
        $this->authChecker();

        $item = $this->provider::findOrFail($id);
        $type = (int) $request->input('type', $item->type);

        $item->name = trim((string) $request->name);
        $item->type = $type;
        $item->text = (string) $request->text;
        $item->trigger = trim((string) $request->trigger);
        $item->active = $request->boolean('active', true) ? 1 : 0;

        if ($type !== 1) {
            $item->header = trim((string) $request->header);
            $item->footer = trim((string) $request->footer);
            $item->button1 = trim((string) $request->button1);
            $item->button1_id = trim((string) $request->button1_id);
            $item->button2 = trim((string) $request->button2);
            $item->button2_id = trim((string) $request->button2_id);
            $item->button3 = trim((string) $request->button3);
            $item->button3_id = trim((string) $request->button3_id);
            $item->button_name = trim((string) $request->button_name);
            $item->button_url = trim((string) $request->button_url);
        }

        $item->update();

        return redirect()
            ->route($this->webroute_path.'index', ['type' => $type === 1 ? 'qr' : 'bot'])
            ->withStatus(__('crud.item_has_been_updated', ['item' => __($this->title)]));
    }

    public function toggleStatus($id)
    {
        $this->authChecker();

        $item = $this->provider::findOrFail($id);
        $item->active = (int) ($item->active ?? 1) === 1 ? 0 : 1;
        $item->save();

        $isQr = (int) $item->type === 1;
        $msg = (int) $item->active === 1
            ? 'Respuesta activada correctamente.'
            : 'Respuesta inactivada correctamente.';

        return redirect()
            ->route($this->webroute_path.'index', ['type' => $isQr ? 'qr' : 'bot'])
            ->withStatus($msg);
    }

    public function destroy($id)
    {
        $this->authChecker();

        $item = $this->provider::findOrFail($id);
        $isQr = (int) $item->type === 1;
        $item->delete();

        return redirect()
            ->route($this->webroute_path.'index', ['type' => $isQr ? 'qr' : 'bot'])
            ->withStatus(__('crud.item_has_been_removed', ['item' => __($this->title)]));
    }
}