<?php

namespace App\Livewire;

use App\Models\Company;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Contacts\Models\Group;
use Modules\Wpbox\Models\Campaign;
use Modules\Wpbox\Models\CampaignDetalle;
use Modules\Wpbox\Models\CampaignType;
use Modules\Wpbox\Models\Message;
use Modules\Wpbox\Models\MessageDailyLimit;
use Modules\Wpbox\Models\Template;

class CampaignsLiveIndex extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public function boot(): void
    {
        if (auth()->check() && ! auth()->user()->hasAgentMenuAccess('campaigns')) {
            abort(403);
        }
    }

    public $name = '';
    public $type = null;
    public array $selectedCampaigns = [];

    public $groups = [];
    public $grupo_id = '';
    public $cron = 0;

    public $campaignTypes = [];

    public function toggleActive($id)
    {
        $campaign = Campaign::where('company_id', auth()->user()->company_id)->findOrFail($id);
        $campaign->is_active = ! (bool) $campaign->is_active;
        $campaign->save();

        $this->dispatch(
            'notify',
            type: 'success',
            message: $campaign->is_active ? 'Campaña reanudada (Activa).' : 'Campaña pausada.'
        );
    }

    public function toggleCron($id)
    {
        $this->toggleActive($id);
    }

    public function mount()
    {
        $lastCampaign = Campaign::where('is_simple', 0)
            ->latest()
            ->first();

        if ($lastCampaign) {
            $this->type = $lastCampaign->idtipocampaña;
        }

        $this->campaignTypes = CampaignType::orderBy('name')->pluck('name', 'id');
    }

    public function render()
    {
        $companyId = auth()->user()->company_id;

        $items = Campaign::query()
            ->leftJoin('wa_campaings_tipo as t', 't.id', '=', 'wa_campaings.idtipocampaña')
            ->with(['grupos' => fn ($q) => $q->withoutGlobalScopes(), 'type'])
            ->where('wa_campaings.company_id', $companyId)
            ->whereNull('contact_id')
            ->where(['is_bot' => false, 'is_api' => false])
            ->where('wa_campaings.is_simple', '!=', 1)
            ->when(strlen($this->name) > 1, fn ($q) => $q->where('wa_campaings.name', 'like', "%{$this->name}%"))
            ->when($this->type, fn ($q) => $q->where('wa_campaings.idtipocampaña', $this->type))
            ->orderBy('wa_campaings.created_at', 'desc')
            ->select('wa_campaings.*')
            ->paginate(config('settings.paginate', 20));

        $this->actualizarMensajesContestadosDeTodasLasCampañas($items);

        $pageIds = $items->pluck('id')->filter()->values()->all();
        $responsesByCampaign = [];

        if (! empty($pageIds)) {
            $rawResponses = Message::whereIn('campaign_id', $pageIds)
                ->whereNotNull('respuesta')
                ->where('respuesta', '!=', '')
                ->select('campaign_id', 'respuesta', DB::raw('COUNT(*) as total'))
                ->groupBy('campaign_id', 'respuesta')
                ->orderByDesc('total')
                ->get();

            foreach ($rawResponses as $row) {
                $cid = (int) $row->campaign_id;
                if (! isset($responsesByCampaign[$cid])) {
                    $responsesByCampaign[$cid] = [];
                }
                $responsesByCampaign[$cid][] = [
                    'respuesta' => (string) $row->respuesta,
                    'total' => (int) $row->total,
                ];
            }
        }

        $allCampaigns = Campaign::query()
            ->where('company_id', $companyId)
            ->whereNull('contact_id')
            ->where(['is_bot' => false, 'is_api' => false])
            ->where('is_simple', '!=', 1)
            ->when($this->type, fn ($q) => $q->where('idtipocampaña', $this->type))
            ->orderByDesc('created_at')
            ->orderBy('name')
            ->get();

        $this->groups = Group::withCount(['contacts' => function ($query) {
            $query->where('contacts.borrado', 0)
                ->where('phone', '!=', '0000000000');
        }])
            ->orderBy('name')
            ->get();

        return view('livewire.campaigns-live-index', [
            'responsesByCampaign' => $responsesByCampaign,
            'setup' => [
                'title'          => __('crud.item_managment', ['item' => __('Campañas')]),
                'iscontent'      => true,
                'action_link'    => route('campaigns.create'),
                'action_name'    => __('Send new campaign') . ' 📢',
                'items'          => $items,
                'item_names'     => 'Campañas',
                'webroute_path'  => 'campaigns.',
                'fields'         => [],
                'custom_table'   => true,
                'parameter_name' => 'campaigns',
                'parameters'     => $this->name || $this->type,
                'allCampaigns'   => $allCampaigns,
            ],
        ]);
    }

    public function updatedType()
    {
        $this->selectedCampaigns = [];
        $this->resetPage();
    }

    public function updatedName()
    {
        $this->resetPage();
    }

    public function filterByName()
    {
        $this->resetPage();
    }

    public function exportMultiple()
    {
        $ids = array_values(array_unique(array_filter($this->selectedCampaigns)));

        if (empty($ids)) {
            $this->dispatch('notify', type: 'error', message: 'Selecciona al menos una campaña.');

            return;
        }

        return redirect()->route('campaigns.reportMulti', [
            'campaigns' => $ids,
        ]);
    }

    #[On('eliminar-errores')]
    public function borrarErrores($id)
    {
        $campaignId = $id;
        DB::transaction(function () use ($campaignId) {
            DB::table('messages')
                ->where('campaign_id', $campaignId)
                ->where('is_campign_messages', 1)
                ->where('status', 5)
                ->update([
                    'status'     => 0,
                    'error'      => '',
                    'updated_at' => now(),
                    'mandado_at' => null,
                ]);

            DB::table('wa_campaings')
                ->where('id', $campaignId)
                ->update([
                    'sended_to' => DB::raw('GREATEST(CAST(sended_to AS SIGNED) - CAST(con_error AS SIGNED), 0)'),
                    'con_error' => 0,
                ]);
        });

        $this->dispatch('notify', type: 'success', message: 'Errores borrados, mensajes restablecidos y contador ajustado');
    }

    #[On('eliminar-campaña')]
    public function eliminarCampaña($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $campaign = Campaign::findOrFail($id);
                $campaign->delete();
            });

            $this->selectedCampaigns = array_values(array_diff($this->selectedCampaigns, [(string) $id, (int) $id]));
            $this->dispatch('notify', type: 'success', message: 'Campaña eliminada correctamente.');
        } catch (QueryException $e) {
            report($e);
            $this->dispatch(
                'notify',
                type: 'error',
                message: 'No se pudo eliminar la campaña por una restricción en la base de datos.'
            );
        }
    }

    public function continuarCampañaAgrega($id)
    {
        if (! $this->grupo_id) {
            $this->dispatch('notify', type: 'error', message: 'Debes seleccionar un grupo.');

            return;
        }

        $campaign = Campaign::findOrFail($id);
        $group = Group::findOrFail($this->grupo_id);

        $template = Template::find($campaign->template_id);
        if ($template && $template->components) {
            $template->components = $this->normalizeComponentVariablesString($template->components);
        }

        $variablesValues = json_decode($campaign->variables, true);
        $variables_match = json_decode($campaign->variables_match, true);

        $contacts = $group->contacts()->where('phone', '!=', '0000000')->get();

        $messages = [];
        $lastScheduledTimes = [];

        $company = Company::findOrFail(auth()->user()->company_id);
        $limitePorDia = $company?->getConfig('total_mensajes_dia', '200');

        foreach ($contacts as $contact) {
            $exists = Message::where('campaign_id', $campaign->id)
                ->where('contact_id', $contact->id)
                ->exists();

            if ($exists) {
                continue;
            }

            $fechaEnvio = now()->startOfDay();

            while (true) {
                $quota = MessageDailyLimit::firstOrCreate(
                    [
                        'company_id' => $contact->company_id,
                        'fecha' => $fechaEnvio->toDateString(),
                    ],
                    [
                        'total_programados' => 0,
                    ]
                );

                if ($quota->total_programados < $limitePorDia) {
                    break;
                }

                $fechaEnvio->addDay();
            }

            $companyId = $contact->company_id;

            if (! array_key_exists($companyId, $lastScheduledTimes)) {
                $lastValue = DB::table('messages')
                    ->where('company_id', $companyId)
                    ->orderByDesc('scchuduled_at')
                    ->value('scchuduled_at');

                $lastScheduledTimes[$companyId] = $lastValue ? \Carbon\Carbon::parse($lastValue) : null;
            }

            $lastForCompany = $lastScheduledTimes[$companyId];

            if ($lastForCompany) {
                $ultimoDia = $lastForCompany->toDateString();
                $nuevoDia = $fechaEnvio->toDateString();

                if ($nuevoDia > $ultimoDia) {
                    $sendTime = $lastForCompany->copy()->addHour();
                    $sendTime->setDate($fechaEnvio->year, $fechaEnvio->month, $fechaEnvio->day);
                } else {
                    $primerMensajeHoyValue = DB::table('messages')
                        ->where('company_id', $companyId)
                        ->whereDate('scchuduled_at', $ultimoDia)
                        ->orderBy('scchuduled_at', 'asc')
                        ->value('scchuduled_at');

                    if ($primerMensajeHoyValue) {
                        $sendTime = \Carbon\Carbon::parse($primerMensajeHoyValue);
                    } else {
                        $sendTime = $lastForCompany->copy();
                    }

                    $sendTime->setDate($fechaEnvio->year, $fechaEnvio->month, $fechaEnvio->day);
                }
            } else {
                $sendTime = now();
                $sendTime->setDate($fechaEnvio->year, $fechaEnvio->month, $fechaEnvio->day);
            }

            $lastScheduledTimes[$companyId] = $sendTime->copy();
            $quota->increment('total_programados');

            $sendTimeForDb = $sendTime->format('Y-m-d H:i:s');

            $content = $header_text = $header_image = $header_document = $header_video = $header_audio = $footer = '';
            $buttons = [];
            $APIComponents = [];
            $components = json_decode($template->components, true);

            foreach ($components as $component) {
                $lowKey = strtolower($component['type']);

                if ($component['type'] == 'HEADER' && $component['format'] == 'TEXT') {
                    $header_text = $component['text'];
                    $component['parameters'] = [];
                    if (isset($variables_match[$lowKey])) {
                        $this->setParameter($variables_match[$lowKey], $variablesValues[$lowKey], $component, $header_text, $contact);
                        unset($component['text'], $component['format'], $component['example']);
                        $APIComponents[] = $component;
                    }
                } elseif ($component['type'] == 'BODY') {
                    $content = $component['text'];
                    $component['parameters'] = [];
                    if (isset($variables_match[$lowKey])) {
                        $this->setParameter($variables_match[$lowKey], $variablesValues[$lowKey], $component, $content, $contact);
                        unset($component['text'], $component['format'], $component['example']);
                        $APIComponents[] = $component;
                    }
                } elseif ($component['type'] == 'HEADER' && in_array($component['format'], ['DOCUMENT', 'IMAGE', 'VIDEO', 'AUDIO'])) {
                    $type = strtolower($component['format']);
                    $component['parameters'] = [[
                        'type' => $type,
                        $type => ['link' => $campaign->media_link],
                    ]];
                    ${'header_' . $type} = $campaign->media_link;
                    unset($component['format'], $component['example']);
                    $APIComponents[] = $component;
                } elseif ($component['type'] == 'FOOTER') {
                    $footer = $component['text'];
                } elseif ($component['type'] == 'BUTTONS') {
                    $keyButton = 0;
                    foreach ($component['buttons'] as $keyButtonFromLoop => $valueButton) {
                        if (isset($variables_match[$lowKey][$keyButton]) &&
                            (($valueButton['type'] == 'URL' && stripos($valueButton['url'], '{{') !== false)
                                || ($valueButton['type'] == 'COPY_CODE'))) {
                            $buttonName = '';
                            $button = [
                                'type' => 'button',
                                'sub_type' => strtolower($valueButton['type']),
                                'index' => "$keyButtonFromLoop",
                                'parameters' => [],
                            ];
                            $paramType = $valueButton['type'] == 'COPY_CODE' ? 'coupon_code' : 'text';
                            $this->setParameter($variables_match[$lowKey][$keyButton], $variablesValues[$lowKey][$keyButton], $button, $buttonName, $contact, $paramType);
                            $APIComponents[] = $button;
                            $buttons[] = $valueButton;
                            $keyButton++;
                        } else {
                            $buttons[] = $valueButton;
                        }
                    }
                }
            }

            $messages[] = [
                'contact_id' => $contact->id,
                'company_id' => $contact->company_id,
                'value' => $content,
                'header_image' => $header_image,
                'header_video' => $header_video,
                'header_audio' => $header_audio,
                'header_document' => $header_document,
                'footer_text' => $footer,
                'buttons' => json_encode($buttons),
                'header_text' => $header_text,
                'is_message_by_contact' => false,
                'is_campign_messages' => true,
                'status' => 0,
                'created_at' => now(),
                'scchuduled_at' => $sendTimeForDb,
                'components' => json_encode($APIComponents),
                'campaign_id' => $campaign->id,
            ];
        }

        if (! empty($messages)) {
            Message::insert($messages);
        }

        $totalEnviados = Message::where('campaign_id', $campaign->id)
            ->where('is_campign_messages', true)
            ->count();
        $campaign->send_to = $totalEnviados;
        $campaign->save();

        CampaignDetalle::firstOrCreate([
            'campaign_id' => $campaign->id,
            'group_id' => $group->id,
        ]);

        $this->dispatch('notify', type: 'success', message: 'Mensajes creados a contactos nuevos.');
    }

    public function continuarCampañaAgregaOLD($id)
    {
        if (! $this->grupo_id) {
            $this->dispatch('notify', type: 'error', message: 'Debes seleccionar un grupo.');

            return;
        }

        $campaign = Campaign::findOrFail($id);
        $group = Group::findOrFail($this->grupo_id);

        $template = Template::find($campaign->template_id);
        if ($template && $template->components) {
            $template->components = $this->normalizeComponentVariablesString($template->components);
        }

        $variablesValues = json_decode($campaign->variables, true);
        $variables_match = json_decode($campaign->variables_match, true);

        $contacts = $group->contacts()
            ->where('contacts.borrado', 0)
            ->where('phone', '!=', '0000000')
            ->get();

        foreach ($contacts as $contact) {
            $exists = Message::where('campaign_id', $campaign->id)
                ->where('contact_id', $contact->id)
                ->exists();

            if ($exists) {
                continue;
            }

            $content = '';
            $header_text = '';
            $header_image = '';
            $header_document = '';
            $header_video = '';
            $header_audio = '';
            $footer = '';
            $buttons = [];
            $APIComponents = [];

            $components = json_decode($template->components, true);
            foreach ($components as $component) {
                $lowKey = strtolower($component['type']);

                if ($component['type'] == 'HEADER' && $component['format'] == 'TEXT') {
                    $header_text = $component['text'];
                    $component['parameters'] = [];
                    if (isset($variables_match[$lowKey])) {
                        $this->setParameter($variables_match[$lowKey], $variablesValues[$lowKey], $component, $header_text, $contact);
                        unset($component['text'], $component['format'], $component['example']);
                        array_push($APIComponents, $component);
                    }
                } elseif ($component['type'] == 'BODY') {
                    $content = $component['text'];
                    $component['parameters'] = [];
                    if (isset($variables_match[$lowKey])) {
                        $this->setParameter($variables_match[$lowKey], $variablesValues[$lowKey], $component, $content, $contact);
                        unset($component['text'], $component['format'], $component['example']);
                        array_push($APIComponents, $component);
                    }
                } elseif ($component['type'] == 'HEADER' && $component['format'] == 'DOCUMENT') {
                    $component['parameters'] = [[
                        'type' => 'document',
                        'document' => ['link' => $campaign->media_link],
                    ]];
                    $header_document = $campaign->media_link;
                    unset($component['format'], $component['example']);
                    array_push($APIComponents, $component);
                } elseif ($component['type'] == 'HEADER' && $component['format'] == 'IMAGE') {
                    $component['parameters'] = [[
                        'type' => 'image',
                        'image' => ['link' => $campaign->media_link],
                    ]];
                    $header_image = $campaign->media_link;
                    unset($component['format'], $component['example']);
                    array_push($APIComponents, $component);
                } elseif ($component['type'] == 'HEADER' && $component['format'] == 'VIDEO') {
                    $component['parameters'] = [[
                        'type' => 'video',
                        'video' => ['link' => $campaign->media_link],
                    ]];
                    $header_video = $campaign->media_link;
                    unset($component['format'], $component['example']);
                    array_push($APIComponents, $component);
                } elseif ($component['type'] == 'HEADER' && $component['format'] == 'AUDIO') {
                    $component['parameters'] = [[
                        'type' => 'audio',
                        'audio' => ['link' => $campaign->media_link],
                    ]];
                    $header_audio = $campaign->media_link;
                    unset($component['format'], $component['example']);
                    array_push($APIComponents, $component);
                } elseif ($component['type'] == 'FOOTER') {
                    $footer = $component['text'];
                } elseif ($component['type'] == 'BUTTONS') {
                    $keyButton = 0;
                    foreach ($component['buttons'] as $keyButtonFromLoop => $valueButton) {
                        if (isset($variables_match[$lowKey][$keyButton]) && (($valueButton['type'] == 'URL' && stripos($valueButton['url'], '{{') !== false) || ($valueButton['type'] == 'COPY_CODE'))) {
                            $buttonName = '';
                            $button = [
                                'type' => 'button',
                                'sub_type' => strtolower($valueButton['type']),
                                'index' => $keyButtonFromLoop . '',
                                'parameters' => [],
                            ];
                            $paramType = $valueButton['type'] == 'COPY_CODE' ? 'coupon_code' : 'text';
                            $this->setParameter($variables_match[$lowKey][$keyButton], $variablesValues[$lowKey][$keyButton], $button, $buttonName, $contact, $paramType);
                            array_push($APIComponents, $button);
                            array_push($buttons, $valueButton);
                            $keyButton++;
                        } else {
                            array_push($buttons, $valueButton);
                        }
                    }
                }
            }

            $components = $APIComponents;

            $messages[] = [
                'contact_id' => $contact->id,
                'company_id' => $contact->company_id,
                'value' => $content,
                'header_image' => $header_image,
                'header_video' => $header_video,
                'header_audio' => $header_audio,
                'header_document' => $header_document,
                'footer_text' => $footer,
                'buttons' => json_encode($buttons),
                'header_text' => $header_text,
                'is_message_by_contact' => false,
                'is_campign_messages' => true,
                'status' => 0,
                'created_at' => now(),
                'scchuduled_at' => now(),
                'components' => json_encode($components),
                'campaign_id' => $campaign->id,
            ];
        }

        if (! empty($messages)) {
            Message::insert($messages);
        }

        $totalEnviados = Message::where('campaign_id', $campaign->id)
            ->where('is_campign_messages', true)
            ->count();
        $campaign->send_to = $totalEnviados;
        $campaign->save();

        CampaignDetalle::firstOrCreate([
            'campaign_id' => $campaign->id,
            'group_id' => $group->id,
        ]);

        $this->dispatch('notify', type: 'success', message: 'Mensajes creados a contactos nuevos.');
    }

    private function normalizeComponentVariablesString($componentsJson)
    {
        $components = json_decode($componentsJson, true);
        foreach ($components as &$component) {
            if (isset($component['text'])) {
                if (preg_match('/{{\s*\d+\s*}}/', $component['text'])) {
                    continue;
                }
                preg_match_all('/{{\s*([\w]+)\s*}}/', $component['text'], $matches);
                if (! empty($matches[1])) {
                    $replaceMap = [];
                    foreach ($matches[1] as $idx => $name) {
                        $replaceMap['{{' . $name . '}}'] = '{{' . ($idx + 1) . '}}';
                    }
                    $component['text'] = str_replace(array_keys($replaceMap), array_values($replaceMap), $component['text']);
                }
            }
        }

        return json_encode($components, JSON_UNESCAPED_UNICODE);
    }

    private function setParameter($variables, $values, &$component, &$content, $contact, $type = 'text')
    {
        foreach ($variables as $keyVM => $vm) {
            $data = ['type' => $type];
            if ($vm == '-2') {
                $data[$type] = $values[$keyVM];
                array_push($component['parameters'], $data);
                $content = str_replace('{{' . $keyVM . '}}', $values[$keyVM], $content);
            } elseif ($vm == '-3') {
                try {
                    $extraValueNeeded = $values[$keyVM];
                    $extraValues = $contact->extra_value;
                    $valueNeeded = null;

                    if (isset($extraValues)) {
                        $keys = explode('.', $extraValueNeeded);
                        $valueNeeded = $extraValues;

                        foreach ($keys as $key) {
                            if (isset($valueNeeded[$key])) {
                                $valueNeeded = $valueNeeded[$key];
                            } else {
                                $valueNeeded = $values[$keyVM];
                                break;
                            }
                        }
                    }

                    $data[$type] = $valueNeeded;
                    array_push($component['parameters'], $data);
                    $content = str_replace('{{' . $keyVM . '}}', $valueNeeded, $content);
                } catch (\Throwable $th) {
                    $data[$type] = $values[$keyVM];
                    array_push($component['parameters'], $data);
                    $content = str_replace('{{' . $keyVM . '}}', $values[$keyVM] . '---', $content);
                }
            } elseif ($vm == '-1') {
                $data[$type] = $contact->expediente;
                array_push($component['parameters'], $data);
                $content = str_replace('{{' . $keyVM . '}}', $contact->expediente, $content);
            } elseif ($vm == '0') {
                $data[$type] = $contact->name;
                array_push($component['parameters'], $data);
                $content = str_replace('{{' . $keyVM . '}}', $contact->name, $content);
            } elseif ($vm == '1') {
                $data[$type] = $contact->phone;
                array_push($component['parameters'], $data);
                $content = str_replace('{{' . $keyVM . '}}', $contact->phone, $content);
            } else {
                if ($contact->fields->where('id', $vm)->first()) {
                    $val = $contact->fields->where('id', $vm)->first()->pivot->value;
                    $data[$type] = $val;
                    array_push($component['parameters'], $data);
                    $content = str_replace('{{' . $keyVM . '}}', $val, $content);
                } else {
                    $data[$type] = '';
                    array_push($component['parameters'], $data);
                    $content = str_replace('{{' . $keyVM . '}}', '', $content);
                }
            }
        }
    }

    public function continuarCampaña($id)
    {
        $campaign = Campaign::findOrFail($id);

        $mensajes = Message::where('campaign_id', $campaign->id)
            ->where('status', '<>', 6)
            ->get();

        $delivered = $mensajes->whereIn('status', [2, 3])->count();
        $read = $mensajes->where('status', 4)->count();
        $error = $mensajes->where('status', 5)->count();
        $total = $read + $error + $delivered;

        $campaign->sended_to    = max(0, $campaign->sended_to - $total);
        $campaign->delivered_to = max(0, $campaign->delivered_to - $delivered);
        $campaign->read_by      = max(0, $campaign->read_by - $read);
        $campaign->save();

        Message::where('campaign_id', $campaign->id)
            ->where('status', '<>', 6)
            ->update([
                'status' => 0,
                'mandado_at' => null,
            ]);

        $this->dispatch('notify', type: 'success', message: 'Mensajes reiniciados. Ahora puedes enviarlos a los que no hay contestado');
    }

    private function actualizarMensajesContestadosDeTodasLasCampañas($campañas)
    {
        foreach ($campañas as $campaña) {
            $campaña->contestado_por = Message::where('campaign_id', $campaña->id)
                ->where('status', 6)
                ->distinct('contact_id')
                ->count('contact_id');

            $campaña->sending_to = Message::where('campaign_id', $campaña->id)
                ->where('status', 1)
                ->count();

            $campaña->save();
        }
    }
}