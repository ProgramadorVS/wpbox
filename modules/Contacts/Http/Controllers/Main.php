<?php

namespace Modules\Contacts\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Contacts\Exports\ContactsExport;
use Modules\Contacts\Imports\ContactsImport;
use Modules\Contacts\Models\Contact;
use Modules\Contacts\Models\Field;
use Modules\Contacts\Models\Group;

class Main extends Controller
{
    private $provider = Contact::class;
    private $webroute_path = 'contacts.';
    private $view_path = 'contacts::contacts.';
    private $parameter_name = 'contact';
    private $title = 'Contacto';
    private $titlePlural = 'Contactos';

    private function isExternalSyncEnabled(): bool
    {
        $company = $this->getCompany();
        if (! $company) {
            return false;
        }
        $val = $company->getConfig('sync_external_contacts', 'false');

        return in_array($val, [true, 1, '1', 'true', 'on'], true);
    }

    private function canModifyContact(Contact $contact): bool
    {
        if (! $this->isExternalSyncEnabled()) {
            return true;
        }

        return strtoupper(trim((string) $contact->expediente)) === 'PRIMERA VEZ'
            || (int) ($contact->esprimeravez ?? 0) === 1;
    }

    private function hasAccessToAIBots()
    {
        $allowedPluginsPerPlan = auth()->user()->company ? auth()->user()->company->getPlanAttribute()['allowedPluginsPerPlan'] : [];
        if ($allowedPluginsPerPlan == null || in_array('flowiseai', $allowedPluginsPerPlan)) {
            return true;
        }

        return false;
    }

    private function getFields($class = 'col-md-4', $getCustom = true)
    {
        $fields = [];

        $fields[0] = ['class' => $class, 'ftype' => 'image', 'name' => 'Avatar', 'id' => 'avatar', 'style' => 'width: 200px; height:200'];

        $expedienteField = [
            'class' => $class,
            'ftype' => 'input',
            'name' => 'Expediente',
            'id' => 'expediente',
            'placeholder' => 'Captura el Expediente',
            'required' => false,
        ];

        if ($getCustom && $this->isExternalSyncEnabled()) {
            $expedienteField['value'] = 'PRIMERA VEZ';
        }

        $fields[1] = $expedienteField;
        $fields[2] = ['class' => $class, 'ftype' => 'input', 'name' => 'Name', 'id' => 'name', 'placeholder' => 'Enter name', 'required' => true];
        $fields[3] = [
            'class' => $class.' phone-mask',
            'ftype' => 'input',
            'type' => 'tel',
            'name' => 'Phone',
            'id' => 'phone',
            'placeholder' => 'Teclee el Teléfono',
            'required' => true,
            'maxlength' => '13',
        ];
        $fields[4] = ['class' => $class, 'ftype' => 'input', 'type' => 'email', 'name' => 'Email', 'id' => 'email', 'placeholder' => 'Escribe Email', 'required' => false];

        if (! $getCustom) {
            $fields[5] = ['class' => $class, 'multiple' => true, 'classselect' => 'select2init', 'ftype' => 'select', 'name' => 'Groups', 'id' => 'groups[]', 'placeholder' => 'Select group', 'data' => Group::get()->pluck('name', 'id'), 'required' => true];
        } else {
            $fields[5] = ['class' => $class, 'multiple' => true, 'classselect' => 'select2init', 'ftype' => 'select', 'name' => 'Groups', 'id' => 'groups[]', 'placeholder' => 'Select group', 'data' => Group::where('esauto', 0)->get()->pluck('name', 'id'), 'required' => true];
        }

        $company = $this->getCompany();
      //  $agent_enable = $company->getConfig('agent_enable', 'false');
      $agent_enable = "true"; 
      if ($agent_enable == 'true') {
            $fields[6] = [
                'class' => $class,
                'ftype' => 'select',
                'name' => 'Agente',
                'id' => 'user_id',
                'placeholder' => 'Selecciona un agente',
                'data' => User::where('company_id', $company->id)->pluck('name', 'id'),
                'required' => true,
            ];
        }

        $fields[7] = ['class' => $class, 'ftype' => 'input', 'type' => 'observaciones', 'name' => 'Observaciones', 'id' => 'observaciones', 'placeholder' => 'Teclee Observaciones', 'required' => false];
        $fields[8] = ['class' => $class, 'ftype' => 'bool', 'name' => 'Habilitar BOT normal reply', 'id' => 'enabled_bot', 'placeholder' => 'Habilitar BOT normal reply', 'required' => false, 'value' => true];
        $fields[9] = ['class' => $class, 'ftype' => 'bool', 'name' => 'Habilitar IA BOT reply', 'id' => 'enabled_ai_bot', 'placeholder' => 'AI Bot replies enabled', 'required' => false, 'value' => true];

        $customFieldStart = 9;
        if ($getCustom) {
            $customFields = Field::get()->toArray();
            $i = $customFieldStart;
            foreach ($customFields as $customField) {
                $i++;
                $fields[$i] = ['class' => $class, 'ftype' => 'input', 'type' => $customField['type'], 'name' => __($customField['name']), 'id' => 'custom['.$customField['id'].']', 'placeholder' => __($customField['name']), 'required' => false];
            }
        }

        return $fields;
    }

    private function getFilterFields()
    {
        $fields = $this->getFields('col-md-3', false);
        unset($fields[0]);

        $fields[1]['required'] = false;
        $fields[2]['required'] = false;
        $fields[3]['required'] = false;
        $fields[4]['required'] = false;

        $fields[5]['required'] = false;
        $fields[5]['id'] = 'group';
        unset($fields[5]['multiple']);
        $fields[5]['data'] = ['none' => '[SIN GRUPO]'] + $fields[5]['data']->toArray();

        $company = $this->getCompany();
      //  $agent_enable = $company->getConfig('agent_enable', 'false');
      $agent_enable = "true"; 
      if ($agent_enable == 'true') {
            $fields[6]['required'] = false;
            unset($fields[6]['multiple']);
            $fields[6]['data'] = ['none' => '[SIN AGENTE]'] + $fields[6]['data']->toArray();
        }

        unset($fields[7], $fields[8], $fields[9]);

        return $fields;
    }

    private function authChecker($role = null)
    {
        if ($role === 'owner') {
            if (! auth()->user()->hasRole('owner')) {
                abort(403, 'Acción exclusiva para el administrador de la empresa.');
            }
        } else {
            $this->ownerAndStaffOnly();
        }
    }

    public function index(Request $request)
    {
        $this->authChecker();

        $company = $this->getCompany();
     //   $agent_enable = $company->getConfig('agent_enable', 'false');
       $agent_enable = "true";
        $syncExternal = $this->isExternalSyncEnabled();

        $items = $this->provider::query();

        $search = trim((string) $request->query('q', ''));
        if (strlen($search) > 0) {
            $items->where(function ($query) use ($search) {
                $query->where('name', 'like', '%'.$search.'%')
                    ->orWhere('expediente', 'like', '%'.$search.'%')
                    ->orWhere('phone', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%');
            });
        }

        if ($request->filled('expediente') && strlen($request->query('expediente')) > 1) {
            $items->where('expediente', 'like', '%'.$request->query('expediente').'%');
        }
        if ($request->filled('name') && strlen($request->query('name')) > 1) {
            $items->where('name', 'like', '%'.$request->query('name').'%');
        }
        if ($request->filled('phone') && strlen($request->query('phone')) > 1) {
            $items->where('phone', 'like', '%'.$request->query('phone').'%');
        }
        if ($request->filled('email') && strlen($request->query('email')) > 1) {
            $items->where('email', 'like', '%'.$request->query('email').'%');
        }

        if ($request->has('group') && strlen((string) $request->query('group')) > 0) {
            if ($request->query('group') === 'none') {
                $items->whereDoesntHave('groups');
            } else {
                $groupId = $request->query('group');
                $items->whereHas('groups', function ($query) use ($groupId) {
                    $query->where('groups.id', $groupId);
                });
            }
        }

        if ($agent_enable == 'true' && $request->has('user_id') && strlen((string) $request->query('user_id')) > 0) {
            if ($request->query('user_id') === 'none') {
                $items->whereNull('user_id');
            } else {
                $items->where('user_id', $request->query('user_id'));
            }
        }

        $items->orderBy('name', 'asc');

        if ($request->has('report')) {
            return $this->exportCSV($items->with(['fields', 'groups'])->get());
        }

        $totalItems = $items->count();

        $items = $items->with([
            'groups',
            'user',
            'fields',
            'appointments' => function ($query) {
                $query->with('doctor')
                    ->orderBy('fecha', 'desc')
                    ->orderBy('hora', 'desc');
            },
        ])->paginate(config('settings.paginate'))->appends($request->query());

        $users = User::where('company_id', $company->id)->orderBy('name')->get();
        $allGroups = Group::orderBy('name')->get();
        $manualGroups = Group::where('esauto', 0)->orderBy('name')->get();

        $companyLabels = [
            'contact_singular' => $company ? $company->getConfig('label_contact_name_singular', 'Paciente') : 'Paciente',
            'contact_plural' => $company ? $company->getConfig('label_contact_name_plural', 'Pacientes') : 'Pacientes',
            'responsable_singular' => $company ? $company->getConfig('label_responsable_name_singular', 'Doctor') : 'Doctor',
        ];

        return view($this->view_path.'index', ['setup' => [
            'iscontent' => true,
            'title' => $this->titlePlural,
            'subtitle' => $totalItems == 1 ? __('1 Contact') : $totalItems.' '.__('Contacts'),
            'contacts_action_link' => route($this->webroute_path.'create'),
            'contacts_action_name' => __('crud.add_new_item', ['item' => __($this->title)]),
            'contacts_action_link2' => route($this->webroute_path.'groups.index'),
            'contacts_action_name2' => __('Groups'),
            'contacts_action_link3' => route($this->webroute_path.'fields.index'),
            'contacts_action_name3' => __('Fields'),
            'contacts_action_link4' => route($this->webroute_path.'index', array_merge($request->query(), ['report' => true])),
            'contacts_action_name4' => __('Export'),
            'items' => $items,
            'item_names' => $this->titlePlural,
            'webroute_path' => $this->webroute_path,
            'fields' => $this->getFields(),
            'filterFields' => $this->getFilterFields(),
            'parameter_name' => $this->parameter_name,
            'parameters' => count($request->except('page')) != 0,
            'groups' => $manualGroups,
            'filter_groups' => $allGroups,
            'users' => $users,
            'agent_enable' => $agent_enable,
            'sync_external_contacts' => $syncExternal,
            'companyLabels' => $companyLabels,
        ]]);
    }

    public function exportCSV($contactsToDownload)
    {
        $items = [];
        $customFields = Field::get();

        foreach ($contactsToDownload as $contact) {
            $item = [
                'Expediente' => $contact->expediente,
                'Name' => $contact->name,
                'Phone' => substr($contact->phone, -10),
                'Email' => $contact->email,
                'Observaciones' => $contact->observaciones,
            ];

            $groups = $contact->groups()->pluck('name')->implode(', ');
            $item['Groups'] = $groups;

            foreach ($customFields as $field) {
                $item[$field->name] = '';
                foreach ($contact->fields as $contactField) {
                    if ($field->name == $contactField->name) {
                        $item[$field->name] = $contactField->pivot->value;
                        break;
                    }
                }
            }

            $items[] =$item;
        }

        $columns = ['Expediente', 'Name', 'Phone', 'Email', 'Observaciones', 'Groups'];
        foreach ($customFields as$field) {
            $columns[] =$field->name;
        }

        return Excel::download(
            new ContactsExport($items,$columns),
            'contacts_'.time().'.xlsx',
            \Maatwebsite\Excel\Excel::XLSX
        );
    }

    public function create()
    {
        $this->authChecker();

        return view($this->view_path.'edit', [
            'setup' => [
                'title' => __('crud.new_item', ['item' => __($this->title)]),
                'action_link' => route($this->webroute_path.'index'),
                'action_name' => __('crud.back'),
                'iscontent' => true,
                'inrow' => true,
                'action' => route($this->webroute_path.'store'),
                'sync_external_contacts' => $this->isExternalSyncEnabled(),
            ],
            'fields' => $this->getFields(),
        ]);
    }

    public function store(Request $request)
    {
        $this->authChecker();

        try {
            $expediente =$request->expediente;
            if ($this->isExternalSyncEnabled() && empty(trim((string) $expediente))) {$expediente = 'PRIMERA VEZ';
            }

            $contact =$this->provider::create([
                'expediente' => $expediente,
                'name' => $request->name,
                'phone' => $request->phone,
                'email' => $request->email,
                'observaciones' => $request->observaciones,
                'esprimeravez' => strtoupper(trim((string) $expediente)) === 'PRIMERA VEZ' ? 1 : 0,
            ]);$contact->save();

            if ($request->has('avatar')) {
                if (config('settings.use_s3_as_storage', false)) {
                    $contact->avatar = Storage::disk('s3')->url($request->avatar->storePublicly('uploads/'.$contact->company_id.'/contacts', 's3'));
                } else {
                    $contact->avatar = Storage::disk('public_media_upload')->url($request->avatar->store(null, 'public_media_upload'));
                }
                $contact->update();
            }

            if ($request->has('groups')) {
                $contact->groups()->attach($request->groups);
            }

            if (isset($request->custom)) {$this->syncCustomFieldsToContact($request->custom,$contact);
            }

            return redirect()->route($this->webroute_path.'index')->withStatus(__('crud.item_has_been_added', ['item' => __($this->title)]));
        } catch (QueryException $e) {
            if ($e->getCode() == 23000) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['name' => 'El Nombre del Contacto ya existe en el sistema.']);
            }

            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Error al guardar: '.$e->getMessage()]);
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Ocurrió un error inesperado: '.$e->getMessage()]);
        }
    }

    public function edit(Contact $contact)
    {
        $this->authChecker();

        if (! $this->canModifyContact($contact)) {
            abort(403, 'Este contacto se sincroniza desde SQL Server y no puede editarse.');
        }

        $company =$this->getCompany();
      //  $agent_enable =$company->getConfig('agent_enable', 'false');
$agent_enable = "true";
        $fields =$this->getFields();
        $fields[0]['value'] =$contact->avatar;
        $fields[1]['value'] =$contact->expediente;
        $fields[2]['value'] =$contact->name;
        $fields[3]['value'] =$contact->phone;
        $fields[4]['value'] =$contact->email;
        $fields[5]['multipleselected'] =$contact->groups->pluck('id')->toArray();

        if ($agent_enable == 'true') {
            $fields[6]['value'] =$contact->user_id;
        }

        $fields[7]['value'] =$contact->observaciones;
        $fields[8]['value'] =$contact->enabled_bot.'' == '1';
        $fields[9]['value'] =$contact->enabled_ai_bot.'' == '1';

        $customFieldsValues =$contact->fields->toArray();
        foreach ($customFieldsValues as$fieldWithPivot) {
            foreach ($fields as &$formField) {
                if ($formField['id'] == 'custom['.$fieldWithPivot['id'].']') {
                    $formField['value'] =$fieldWithPivot['pivot']['value'];
                }
            }
        }
        unset($formField);

        $parameter = [];$parameter[$this->parameter_name] =$contact->id;

        return view($this->view_path.'edit', [
            'setup' => [
                'title' => __('crud.edit_item_name', ['item' => __($this->title), 'name' =>$contact->name]),
                'action_link' => route($this->webroute_path.'index'),
                'action_name' => __('crud.back'),
                'iscontent' => true,
                'inrow' => true,
                'isupdate' => true,
                'action' => route($this->webroute_path.'update',$parameter),
                'agent_enable' => $agent_enable,
                'sync_external_contacts' => $this->isExternalSyncEnabled(),
            ],
            'fields' => $fields,
        ]);
    }

    public function update(Request $request,$id)
    {
        $this->authChecker();

        try {
            $item = $this->provider::findOrFail($id);

            if (! $this->canModifyContact($item)) {
                abort(403, 'Este contacto se sincroniza desde SQL Server y no puede modificarse.');
            }

            $item->expediente =$request->expediente;
            $item->name =$request->name;
            $item->phone =$request->phone;
            $item->email =$request->email;
            $item->user_id =$request->user_id;
            $item->observaciones =$request->observaciones;
            $item->enabled_bot =$request->enabled_bot == 'true';

            if ($this->hasAccessToAIBots()) {
                $item->enabled_ai_bot =$request->enabled_ai_bot == 'true';
            }

            if ($request->has('avatar')) {
                if (config('settings.use_s3_as_storage', false)) {
                    $item->avatar = Storage::disk('s3')->url($request->avatar->storePublicly('uploads/'.$item->company_id.'/contacts', 's3'));
                } else {
                    $item->avatar = Storage::disk('public_media_upload')->url($request->avatar->store(null, 'public_media_upload'));
                }
            }

            $item->update();

            if (isset($request->custom)) {$this->syncCustomFieldsToContact($request->custom,$item);
            }

            $item->groups()->sync($request->groups ?? []);
            $item->update();

            return redirect()->route($this->webroute_path.'index')->withStatus(__('crud.item_has_been_updated', ['item' => __($this->title)]));
        } catch (QueryException $e) {
            if ($e->getCode() == 23000) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['name' => 'El Nombre ya existe en el sistema.']);
            }

            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Error al actualizar: '.$e->getMessage()]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route($this->webroute_path.'index')
                ->withErrors(['error' => 'El registro no fue encontrado.']);
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Ocurrió un error inesperado: '.$e->getMessage()]);
        }
    }

    public function syncCustomFieldsToContact($fields,$contact)
    {
        $contact->fields()->sync([]);
        foreach ($fields as $key =>$value) {
            if ($value) {$contact->fields()->attach($key, ['value' =>$value]);
            }
        }
        $contact->update();
    }

    public function destroy($id)
    {
        $this->authChecker();$item = $this->provider::findOrFail($id);

        if (! $this->canModifyContact($item)) {
            abort(403, 'Este contacto se sincroniza desde SQL Server y no puede eliminarse.');
        }

        $item->forceDelete();

        return redirect()->route($this->webroute_path.'index')->withStatus(__('crud.item_has_been_removed', ['item' => __($this->title)]));
    }

    public function bulkremove($ids)
    {
        $this->authChecker();
        $ids = explode(',',$ids);

        if ($this->isExternalSyncEnabled()) {$deletableIds = $this->provider::whereIn('id',$ids)
                ->where(function ($q) {$q->where('expediente', 'PRIMERA VEZ')->orWhere('esprimeravez', 1);
                })
                ->pluck('id')
                ->toArray();

            $this->provider::destroy($deletableIds);
        } else {
            $this->provider::destroy($ids);
        }

        return response()->json([
            'status' => 'success',
            'message' => __('crud.items_have_been_removed', ['item' => __($this->titlePlural)]),
        ], 200);
    }

    public function removeagent($ids)
    {
        $this->authChecker();
        $ids = explode(',',$ids);

        foreach ($ids as$contactId) {
            $contact = Contact::find($contactId);
            if ($contact) {$contact->user_id = null;
                $contact->save();
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => __('Se removió el agente de los contactos correctamente.'),
        ], 200);
    }

    public function assigntoagent($ids, Request$request)
    {
        $this->authChecker();
        $ids = explode(',',$ids);
        $user = User::find($request->get('user_id'));

        if (! $user) {
            return response()->json([
                'status' => 'error',
                'message' => __('No user selected'),
            ], 404);
        }

        foreach ($ids as$contactId) {
            $contact = Contact::find($contactId);
            if ($contact) {
                $contact->user_id =$user->id;
                $contact->save();
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => __('Se asignaron los contactos al agente correctamente.'),
        ], 200);
    }

    public function assigntogroup($ids)
    {
        $this->authChecker();
        $ids = explode(',',$ids);
        $group = Group::find($_GET['group_id']);

        if (! $group) {
            return response()->json([
                'status' => 'error',
                'message' => __('No group selected'),
            ], 404);
        }

        $group->contacts()->syncWithoutDetaching($ids);

        return response()->json([
            'status' => 'success',
            'message' => __('crud.items_has_been_updated', ['item' => __($this->titlePlural)]),
        ], 200);
    }

    public function removefromgroup($ids)
    {
        $this->authChecker();
        $ids = explode(',',$ids);
        $group = Group::find($_GET['group_id']);

        if (! $group) {
            return response()->json([
                'status' => 'error',
                'message' => __('No group selected'),
            ], 404);
        }

        $group->contacts()->detach($ids);

        return response()->json([
            'status' => 'success',
            'message' => __('crud.items_has_been_updated', ['item' => __($this->titlePlural)]),
        ], 200);
    }

    public function importindex()
    {
        $this->authChecker('owner');$groups = Group::pluck('name', 'id');

        return view('contacts::'.$this->webroute_path.'import', ['groups' =>$groups]);
    }

    public function import(Request $request)
    {
        $this->authChecker('owner');
        Excel::import(new ContactsImport, $request->csv);

        return redirect()->route($this->webroute_path.'index')->withStatus(__('Contactos importados'));
    }

    public function toggleEnabledBot(Request $request,$id)
    {
        $contact = Contact::findOrFail($id);
        $enabled =$request->boolean('enabled_bot') ? 1 : 0;
        $contact->enabled_bot =$enabled;
        $contact->save();

        // Sincronizar el switch Bot en todos los pacientes que compartan el mismo teléfono
        $cleanPhone = preg_replace('/\D+/', '', (string) $contact->phone);$phoneVariants = array_values(array_unique(array_filter([
            (string) $contact->phone,$cleanPhone,
            $cleanPhone !== '' ? '+' .$cleanPhone : '',
        ])));

        if (! empty($phoneVariants)) {
            Contact::where('company_id', $contact->company_id)
                ->where('id', '!=', $contact->id)
                ->whereIn('phone', $phoneVariants)
                ->update(['enabled_bot' => $enabled]);
        }

        return response()->json(['status' => true, 'message' => 'Status actualizado con éxito.']);
    }

    public function toggleCambiarGrupo(Request $request,$id)
    {
        $contact = Contact::findOrFail($id);
        $groupId = (int)$request->input('group_id');
        $action =$request->input('action', 'toggle');

        $group = Group::findOrFail($groupId);

        if ($action === 'detach') {
            $contact->groups()->detach($group->id);
        } elseif ($action === 'attach') {
            $contact->groups()->syncWithoutDetaching([$group->id]);
        } else {
            $contact->groups()->toggle([$group->id]);
        }

        $updatedGroups =$contact->groups()
            ->select('groups.id', 'groups.name', 'groups.esauto')
            ->orderBy('groups.name')
            ->get()
            ->map(fn ($g) => [
                'id'     => (int) $g->id,
                'name'   => $g->name,
                'esauto' => (int) ($g->esauto ?? 0),
            ])
            ->values();

        return response()->json([
            'status'  => true,
            'message' => 'Grupo actualizado con éxito.',
            'groups'  => $updatedGroups,
        ]);
    }

    public function toggleCambiarObservacion(Request $request,$id)
    {
        $contact = Contact::findOrFail($id);$contact->observaciones = trim((string) $request->input('observaciones', ''));$contact->save();

        return response()->json([
            'status'        => true,
            'message'       => true,
            'msg'           => 'Observación actualizada',
            'observaciones' => $contact->observaciones,
        ]);
    }
}