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

    private function getSavedFilters(): array
    {
        $filters = session('contacts_last_filters', []);

        return is_array($filters) ? $filters : [];
    }

    private function getIndexUrl(): string
    {
        $filters = $this->getSavedFilters();

        return empty($filters)
            ? route($this->webroute_path.'index')
            : route($this->webroute_path.'index', $filters);
    }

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

    private function getPhoneVariants(?string $phone): array
    {
        $raw = trim((string) $phone);
        $clean = preg_replace('/\D+/', '', $raw);

        return array_values(array_unique(array_filter([
            $raw,
            $clean,
            $clean !== '' ? '+'.$clean : '',
        ])));
    }

    private function buildHistoryBlockedMessage(array $counts): string
    {
        $parts = [];
        if ($counts['citas'] > 0) {
            $parts[] = $counts['citas'].' '.($counts['citas'] === 1 ? 'cita' : 'citas');
        }
        if ($counts['messages'] > 0) {
            $parts[] = $counts['messages'].' '.($counts['messages'] === 1 ? 'mensaje' : 'mensajes');
        }
        if ($counts['campaigns'] > 0) {
            $parts[] = $counts['campaigns'].' '.($counts['campaigns'] === 1 ? 'campaña directa' : 'campañas directas');
        }

        $detail = ! empty($parts) ? implode(', ', $parts) : 'registros relacionados en el sistema';

        return "No se puede eliminar este contacto porque tiene historial asociado ({$detail}). Para ocultarlo sin perder reportes ni historial, utiliza la opción Inactivar.";
    }

    private function formatQueryExceptionErrors(QueryException $e): array
    {
        $driverCode = (int) ($e->errorInfo[1] ?? 0);
        $sqlMessage = (string) ($e->errorInfo[2] ?? $e->getMessage());

        if ($driverCode === 1451) {
            return ['error' => 'No se puede eliminar el contacto porque tiene historial asociado (citas o mensajes). Inactívalo en su lugar.'];
        }

        if ($driverCode === 1062) {
            if (preg_match("/for key ['`]?([^'`\s]+)['`]?/i", $sqlMessage, $m)) {
                $keyName = strtolower($m[1]);
                if (str_contains($keyName, 'name')) {
                    return ['name' => 'El Nombre del Contacto ya existe en el sistema.'];
                }
                if (str_contains($keyName, 'phone')) {
                    return ['phone' => 'El Teléfono ya existe en el sistema (índice: '.$m[1].').'];
                }
                if (str_contains($keyName, 'email')) {
                    return ['email' => 'El Correo Electrónico ya existe en el sistema (índice: '.$m[1].').'];
                }
                if (str_contains($keyName, 'expediente')) {
                    return ['expediente' => 'El Expediente ya existe en el sistema (índice: '.$m[1].').'];
                }

                return ['error' => 'Registro duplicado en índice único ('.$m[1].'): '.$sqlMessage];
            }

            return ['error' => 'Registro duplicado en base de datos: '.$sqlMessage];
        }

        return ['error' => 'Error de base de datos (SQL '.$driverCode.'): '.$sqlMessage];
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
            $fields[5] = ['class' => $class, 'multiple' => true, 'classselect' => 'select2init', 'ftype' => 'select', 'name' => 'Groups', 'id' => 'groups[]', 'placeholder' => 'Select group', 'data' => Group::get()->pluck('name', 'id'), 'required' => false];
        } else {
            $fields[5] = ['class' => $class, 'multiple' => true, 'classselect' => 'select2init', 'ftype' => 'select', 'name' => 'Groups', 'id' => 'groups[]', 'placeholder' => 'Select group', 'data' => Group::where('esauto', 0)->get()->pluck('name', 'id'), 'required' => false];
        }

        $company = $this->getCompany();
        $agent_enable = 'true';
        if ($agent_enable == 'true') {
            $fields[6] = [
                'class' => $class,
                'ftype' => 'select',
                'name' => 'Agente',
                'id' => 'user_id',
                'placeholder' => 'Selecciona un agente',
                'data' => User::where('company_id', $company->id)->pluck('name', 'id'),
                'required' => false,
            ];
        }

        $fields[7] = ['class' => $class, 'ftype' => 'input', 'type' => 'observaciones', 'name' => 'Observaciones', 'id' => 'observaciones', 'placeholder' => 'Teclee Observaciones', 'required' => false];

        $customFieldStart = 7;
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

        $agent_enable = 'true';
        if ($agent_enable == 'true') {
            $fields[6]['required'] = false;
            unset($fields[6]['multiple']);
            $fields[6]['data'] = ['none' => '[SIN AGENTE]'] + $fields[6]['data']->toArray();
        }

        unset($fields[7]);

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

        $filterKeys = ['q', 'group', 'user_id', 'estado', 'expediente', 'name', 'phone', 'email', 'page'];
        $activeFilters = array_filter(
            $request->only($filterKeys),
            fn ($v) => $v !== null && trim((string) $v) !== ''
        );

        if (! $request->has('report')) {
            if (! empty($activeFilters)) {
                session(['contacts_last_filters' => $activeFilters]);
            } else {
                session()->forget('contacts_last_filters');
            }
        }

        $company = $this->getCompany();
        $agent_enable = 'true';
        $syncExternal = $this->isExternalSyncEnabled();

        $estado = strtolower(trim((string) $request->query('estado', 'activos')));
        if (! in_array($estado, ['activos', 'inactivos', 'todos'], true)) {
            $estado = 'activos';
        }

        if ($estado === 'inactivos') {
            $items = $this->provider::withTrashed()->where('contacts.borrado', 1);
        } elseif ($estado === 'todos') {
            $items = $this->provider::withTrashed();
        } else {
            $items = $this->provider::query()->where('contacts.borrado', 0);
        }

        $search = trim((string) $request->query('q', ''));
        if (strlen($search) > 0) {
            $items->where(function ($query) use ($search) {
                $query->where('contacts.name', 'like', '%'.$search.'%')
                    ->orWhere('contacts.expediente', 'like', '%'.$search.'%')
                    ->orWhere('contacts.phone', 'like', '%'.$search.'%');
            });
        }

        if ($request->filled('expediente') && strlen($request->query('expediente')) > 1) {
            $items->where('contacts.expediente', 'like', '%'.$request->query('expediente').'%');
        }
        if ($request->filled('name') && strlen($request->query('name')) > 1) {
            $items->where('contacts.name', 'like', '%'.$request->query('name').'%');
        }
        if ($request->filled('phone') && strlen($request->query('phone')) > 1) {
            $items->where('contacts.phone', 'like', '%'.$request->query('phone').'%');
        }
        if ($request->filled('email') && strlen($request->query('email')) > 1) {
            $items->where('contacts.email', 'like', '%'.$request->query('email').'%');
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
                $items->whereNull('contacts.user_id');
            } else {
                $items->where('contacts.user_id', $request->query('user_id'));
            }
        }

        $items->orderBy('contacts.name', 'asc');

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

        $hasActiveFilters = count(array_filter(
            $request->except(['page', 'estado']),
            fn ($v) => $v !== null && trim((string) $v) !== ''
        )) > 0 || $estado !== 'activos';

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
            'parameters' => $hasActiveFilters,
            'estado_actual' => $estado,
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
                'Estado' => (int) ($contact->borrado ?? 0) === 1 ? 'INACTIVO' : 'ACTIVO',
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

            $items[] = $item;
        }

        $columns = ['Expediente', 'Name', 'Phone', 'Email', 'Estado', 'Observaciones', 'Groups'];
        foreach ($customFields as $field) {
            $columns[] = $field->name;
        }

        return Excel::download(
            new ContactsExport($items, $columns),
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
                'action_link' => $this->getIndexUrl(),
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
            $expediente = trim((string) $request->expediente);
            if ($this->isExternalSyncEnabled() && $expediente === '') {
                $expediente = 'PRIMERA VEZ';
            }

            $enabledBot = 1;
            $company = $this->getCompany();
            $phoneVariants = $this->getPhoneVariants($request->phone);
            if ($company && ! empty($phoneVariants)) {
                $sibling = Contact::where('company_id', $company->id)
                    ->whereIn('phone', $phoneVariants)
                    ->orderByDesc('updated_at')
                    ->first();
                if ($sibling) {
                    $enabledBot = (int) ($sibling->enabled_bot ?? 1);
                }
            }

            $email = trim((string) $request->email);
            $userId = $request->filled('user_id') ? (int) $request->user_id : null;

            $contact = $this->provider::create([
                'expediente' => $expediente !== '' ? $expediente : null,
                'name' => trim((string) $request->name),
                'phone' => trim((string) $request->phone),
                'email' => $email !== '' ? $email : null,
                'user_id' => $userId,
                'observaciones' => trim((string) $request->observaciones),
                'borrado' => 0,
                'enabled_bot' => $enabledBot,
                'enabled_ai_bot' => $enabledBot,
                'esprimeravez' => strtoupper($expediente) === 'PRIMERA VEZ' ? 1 : 0,
            ]);
            $contact->save();

            if ($request->has('avatar')) {
                if (config('settings.use_s3_as_storage', false)) {
                    $contact->avatar = Storage::disk('s3')->url($request->avatar->storePublicly('uploads/'.$contact->company_id.'/contacts', 's3'));
                } else {
                    $contact->avatar = Storage::disk('public_media_upload')->url($request->avatar->store(null, 'public_media_upload'));
                }
                $contact->update();
            }

            $groups = array_filter((array) $request->input('groups', []));
            if (! empty($groups)) {
                $contact->groups()->attach($groups);
            }

            if (isset($request->custom)) {
                $this->syncCustomFieldsToContact($request->custom, $contact);
            }

            return redirect($this->getIndexUrl())->withStatus(__('crud.item_has_been_added', ['item' => __($this->title)]));
        } catch (QueryException $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors($this->formatQueryExceptionErrors($e));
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

        $agent_enable = 'true';
        $fields = $this->getFields();
        $fields[0]['value'] = $contact->avatar;
        $fields[1]['value'] = $contact->expediente;
        $fields[2]['value'] = $contact->name;
        $fields[3]['value'] = $contact->phone;
        $fields[4]['value'] = $contact->email;
        $fields[5]['multipleselected'] = $contact->groups->pluck('id')->toArray();

        if ($agent_enable == 'true') {
            $fields[6]['value'] = $contact->user_id;
        }

        $fields[7]['value'] = $contact->observaciones;

        $customFieldsValues = $contact->fields->toArray();
        foreach ($customFieldsValues as $fieldWithPivot) {
            foreach ($fields as &$formField) {
                if ($formField['id'] == 'custom['.$fieldWithPivot['id'].']') {
                    $formField['value'] = $fieldWithPivot['pivot']['value'];
                }
            }
        }
        unset($formField);

        $parameter = [];
        $parameter[$this->parameter_name] = $contact->id;

        return view($this->view_path.'edit', [
            'setup' => [
                'title' => __('crud.edit_item_name', ['item' => __($this->title), 'name' => $contact->name]),
                'action_link' => $this->getIndexUrl(),
                'action_name' => __('crud.back'),
                'iscontent' => true,
                'inrow' => true,
                'isupdate' => true,
                'action' => route($this->webroute_path.'update', $parameter),
                'agent_enable' => $agent_enable,
                'sync_external_contacts' => $this->isExternalSyncEnabled(),
            ],
            'fields' => $fields,
        ]);
    }

    public function update(Request $request, $id)
    {
        $this->authChecker();

        try {
            $item = $this->provider::findOrFail($id);

            if (! $this->canModifyContact($item)) {
                abort(403, 'Este contacto se sincroniza desde SQL Server y no puede modificarse.');
            }

            $expediente = trim((string) $request->expediente);
            $email = trim((string) $request->email);

            $item->expediente = $expediente !== '' ? $expediente : null;
            $item->name = trim((string) $request->name);
            $item->phone = trim((string) $request->phone);
            $item->email = $email !== '' ? $email : null;
            $item->user_id = $request->filled('user_id') ? (int) $request->user_id : null;
            $item->observaciones = trim((string) $request->observaciones);

            if ($request->has('avatar')) {
                if (config('settings.use_s3_as_storage', false)) {
                    $item->avatar = Storage::disk('s3')->url($request->avatar->storePublicly('uploads/'.$item->company_id.'/contacts', 's3'));
                } else {
                    $item->avatar = Storage::disk('public_media_upload')->url($request->avatar->store(null, 'public_media_upload'));
                }
            }

            $item->update();

            if (isset($request->custom)) {
                $this->syncCustomFieldsToContact($request->custom, $item);
            }

            $groups = array_filter((array) $request->input('groups', []));
            $item->groups()->sync($groups);
            $item->update();

            return redirect($this->getIndexUrl())->withStatus(__('crud.item_has_been_updated', ['item' => __($this->title)]));
        } catch (QueryException $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors($this->formatQueryExceptionErrors($e));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect($this->getIndexUrl())
                ->withErrors(['error' => 'El registro no fue encontrado.']);
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Ocurrió un error inesperado: '.$e->getMessage()]);
        }
    }

    public function syncCustomFieldsToContact($fields, $contact)
    {
        $contact->fields()->sync([]);
        foreach ($fields as $key => $value) {
            if ($value) {
                $contact->fields()->attach($key, ['value' => $value]);
            }
        }
        $contact->update();
    }

    /**
     * Inactivar (borrado = 1) o Reactivar (borrado = 0) un contacto.
     */
    public function toggleStatus(Request $request, $id)
    {
        $this->authChecker();

        $item = $this->provider::withTrashed()->findOrFail($id);

        $nuevoEstado = (int) ($item->borrado ?? 0) === 1 ? 0 : 1;
        $item->borrado = $nuevoEstado;
        $item->save();

        $msg = $nuevoEstado === 1
            ? 'Contacto marcado como INACTIVO. Ya no aparecerá en búsquedas de citas ni nuevas campañas, pero su historial y reportes se conservan.'
            : 'Contacto REACTIVADO correctamente.';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'success',
                'borrado' => $nuevoEstado,
                'message' => $msg,
            ], 200);
        }

        return redirect($this->getIndexUrl())->withStatus($msg);
    }

    public function destroy(Request $request, $id)
    {
        $this->authChecker();
        $item = $this->provider::withTrashed()->findOrFail($id);

        if (! $this->canModifyContact($item)) {
            $msg = 'Este contacto se sincroniza desde SQL Server y no puede eliminarse.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['status' => 'error', 'message' => $msg], 403);
            }
            abort(403, $msg);
        }

        $counts = $item->getProtectedHistoryCounts();
        if ($counts['total'] > 0) {
            $msg = $this->buildHistoryBlockedMessage($counts);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 'blocked',
                    'message' => $msg,
                    'can_deactivate' => (int) ($item->borrado ?? 0) === 0,
                    'toggle_url' => route($this->webroute_path.'toggleStatus', ['contact' => $item->id]),
                    'counts' => $counts,
                ], 409);
            }

            return redirect($this->getIndexUrl())->withErrors(['error' => $msg]);
        }

        try {
            $item->forceDelete();

            $okMsg = __('crud.item_has_been_removed', ['item' => __($this->title)]);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 'success',
                    'message' => $okMsg,
                ], 200);
            }

            return redirect($this->getIndexUrl())->withStatus($okMsg);
        } catch (QueryException $e) {
            $driverCode = (int) ($e->errorInfo[1] ?? 0);
            $msg = $driverCode === 1451
                ? 'No se puede eliminar este contacto por integridad referencial (tiene citas, mensajes o campañas vinculadas). Utiliza la opción Inactivar.'
                : 'No se pudo eliminar el contacto (SQL '.$driverCode.').';

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 'blocked',
                    'message' => $msg,
                    'can_deactivate' => (int) ($item->borrado ?? 0) === 0,
                    'toggle_url' => route($this->webroute_path.'toggleStatus', ['contact' => $item->id]),
                ], 409);
            }

            return redirect($this->getIndexUrl())->withErrors(['error' => $msg]);
        }
    }

    public function bulkremove($ids)
    {
        $this->authChecker();
        $ids = array_values(array_filter(array_map('intval', explode(',', (string) $ids))));

        if (empty($ids)) {
            return response()->json([
                'status' => 'error',
                'message' => 'No se seleccionaron contactos.',
            ], 422);
        }

        $query = $this->provider::whereIn('id', $ids);

        if ($this->isExternalSyncEnabled()) {
            $query->where(function ($q) {
                $q->where('expediente', 'PRIMERA VEZ')->orWhere('esprimeravez', 1);
            });
        }

        $contacts = $query->get();

        $deletedCount = 0;
        $blockedCount = 0;

        foreach ($contacts as $contact) {
            $counts = $contact->getProtectedHistoryCounts();
            if ($counts['total'] > 0) {
                $blockedCount++;
                continue;
            }

            try {
                $contact->forceDelete();
                $deletedCount++;
            } catch (QueryException $e) {
                $blockedCount++;
            }
        }

        if ($deletedCount > 0 && $blockedCount === 0) {
            return response()->json([
                'status' => 'success',
                'message' => "Se eliminaron {$deletedCount} contacto(s) correctamente.",
            ], 200);
        }

        if ($deletedCount > 0 && $blockedCount > 0) {
            return response()->json([
                'status' => 'warning',
                'message' => "Se eliminaron {$deletedCount} contacto(s). {$blockedCount} no se eliminaron porque tienen citas o mensajes (puedes inactivarlos).",
            ], 200);
        }

        return response()->json([
            'status' => 'blocked',
            'message' => "No se eliminó ningún contacto: {$blockedCount} tienen historial de citas o mensajes. Usa la opción Inactivar para ocultarlos sin perder reportes.",
        ], 409);
    }

    public function bulkinactivate($ids)
    {
        $this->authChecker();
        $ids = array_values(array_filter(array_map('intval', explode(',', (string) $ids))));

        if (empty($ids)) {
            return response()->json([
                'status' => 'error',
                'message' => 'No se seleccionaron contactos.',
            ], 422);
        }

        $updated = $this->provider::withTrashed()
            ->whereIn('id', $ids)
            ->where('borrado', 0)
            ->update(['borrado' => 1]);

        if ($updated > 0) {
            return response()->json([
                'status' => 'success',
                'message' => "Se inactivaron {$updated} contacto(s) correctamente. Ya no aparecerán en citas ni nuevas campañas, pero su historial se conserva.",
            ], 200);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Los contactos seleccionados ya se encontraban inactivos.',
        ], 200);
    }

    public function removeagent($ids)
    {
        $this->authChecker();
        $ids = explode(',', $ids);

        foreach ($ids as $contactId) {
            $contact = Contact::find($contactId);
            if ($contact) {
                $contact->user_id = null;
                $contact->save();
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => __('Se removió el agente de los contactos correctamente.'),
        ], 200);
    }

    public function assigntoagent($ids, Request $request)
    {
        $this->authChecker();
        $ids = explode(',', $ids);
        $user = User::find($request->get('user_id'));

        if (! $user) {
            return response()->json([
                'status' => 'error',
                'message' => __('No user selected'),
            ], 404);
        }

        foreach ($ids as $contactId) {
            $contact = Contact::find($contactId);
            if ($contact) {
                $contact->user_id = $user->id;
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
        $ids = explode(',', $ids);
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
        $ids = explode(',', $ids);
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
        $this->authChecker('owner');
        $groups = Group::pluck('name', 'id');

        return view('contacts::'.$this->webroute_path.'import', ['groups' => $groups]);
    }

    public function import(Request $request)
    {
        $this->authChecker('owner');
        Excel::import(new ContactsImport, $request->csv);

        return redirect($this->getIndexUrl())->withStatus(__('Contactos importados'));
    }

    public function toggleEnabledBot(Request $request, $id)
    {
        $contact = Contact::findOrFail($id);
        $enabled = $request->boolean('enabled_bot') ? 1 : 0;
        $contact->enabled_bot = $enabled;
        $contact->enabled_ai_bot = $enabled;
        $contact->save();

        $phoneVariants = $this->getPhoneVariants($contact->phone);

        if (! empty($phoneVariants)) {
            Contact::where('company_id', $contact->company_id)
                ->where('id', '!=', $contact->id)
                ->whereIn('phone', $phoneVariants)
                ->update([
                    'enabled_bot' => $enabled,
                    'enabled_ai_bot' => $enabled,
                ]);
        }

        return response()->json([
            'status' => true,
            'enabled_bot' => $enabled,
            'message' => 'Status actualizado con éxito.',
        ]);
    }

    public function toggleCambiarGrupo(Request $request, $id)
    {
        $contact = Contact::findOrFail($id);
        $groupId = (int) $request->input('group_id');
        $action = $request->input('action', 'toggle');

        $group = Group::findOrFail($groupId);

        if ($action === 'detach') {
            $contact->groups()->detach($group->id);
        } elseif ($action === 'attach') {
            $contact->groups()->syncWithoutDetaching([$group->id]);
        } else {
            $contact->groups()->toggle([$group->id]);
        }

        $updatedGroups = $contact->groups()
            ->select('groups.id', 'groups.name', 'groups.esauto')
            ->orderBy('groups.name')
            ->get()
            ->map(fn ($g) => [
                'id' => (int) $g->id,
                'name' => $g->name,
                'esauto' => (int) ($g->esauto ?? 0),
            ])
            ->values();

        return response()->json([
            'status' => true,
            'message' => 'Grupo actualizado con éxito.',
            'groups' => $updatedGroups,
        ]);
    }

    public function toggleCambiarObservacion(Request $request, $id)
    {
        $contact = Contact::findOrFail($id);
        $contact->observaciones = trim((string) $request->input('observaciones', ''));
        $contact->save();

        return response()->json([
            'status' => true,
            'message' => true,
            'msg' => 'Observación actualizada',
            'observaciones' => $contact->observaciones,
        ]);
    }
}