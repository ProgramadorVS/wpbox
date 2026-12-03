<?php

namespace Modules\Agents\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class Main extends Controller
{
    private $provider = User::class;
    private $webroute_path = 'agent.';
    private $view_path = 'agents::';
    private $parameter_name = 'agent';
    private $title = 'Agente';
    private $titlePlural = 'Agentes';

    private function authChecker()
    {
        if (! auth()->user()->hasRole('owner')) {
            abort(403, 'Unauthorized action.');
        }
    }

    private function getAvailableMenusForCompany(): array
    {
        $menus = User::AGENT_MENUS;
        $company = $this->getCompany();

        if (! $company || ! $company->hasCampaignsEnabled()) {
            unset($menus['campaigns']);
        }

        if (! $company || ! $company->hasCitasEnabled()) {
            unset($menus['citas']);
        }

        return $menus;
    }

    private function getFields($isUpdate = false)
    {
        return [
            ['class' => 'col-md-4', 'ftype' => 'input', 'name' => 'Nombre', 'id' => 'name', 'placeholder' => 'Nombre completo', 'required' => true],
            ['class' => 'col-md-4', 'ftype' => 'input', 'type' => 'text', 'name' => 'Usuario / Correo', 'id' => 'email', 'placeholder' => 'usuario o correo@empresa.com', 'required' => true],
            ['class' => 'col-md-4', 'ftype' => 'input', 'type' => 'password', 'name' => $isUpdate ? 'Nueva Contraseña (opcional)' : 'Contraseña', 'id' => 'password', 'placeholder' => $isUpdate ? 'Dejar vacío para no cambiar' : 'Mínimo 6 caracteres', 'required' => ! $isUpdate],
        ];
    }

    public function index()
    {
        $this->authChecker();
        $fields = $this->getFields();
        unset($fields[2]);
        $fields[] = ['name' => 'Menús Permitidos'];

        return view($this->view_path.'index', ['setup' => [
            'title' => 'Gestión de Agentes',
            'action_link' => route($this->webroute_path.'create'),
            'action_name' => '+ Nuevo Agente',
            'items' => $this->getCompany()->staff()->orderBy('name')->paginate(config('settings.paginate')),
            'item_names' => $this->titlePlural,
            'webroute_path' => $this->webroute_path,
            'fields' => $fields,
            'parameter_name' => $this->parameter_name,
            'available_menus' => $this->getAvailableMenusForCompany(),
        ]]);
    }

    public function create()
    {
        $this->authChecker();
        $availableMenus = $this->getAvailableMenusForCompany();

        return view($this->view_path.'form', [
            'setup' => [
                'inrow' => true,
                'title' => 'Nuevo Agente',
                'action_link' => route($this->webroute_path.'index'),
                'action_name' => 'Regresar',
                'iscontent' => true,
                'action' => route($this->webroute_path.'store'),
            ],
            'fields' => $this->getFields(false),
            'available_menus' => $availableMenus,
            'selected_menus' => array_values(array_intersect(User::DEFAULT_AGENT_MENUS, array_keys($availableMenus))),
        ]);
    }

    public function store(Request $request)
    {
        $this->authChecker();
        $availableMenus = $this->getAvailableMenusForCompany();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255|unique:users,email',
            'password' => 'required|string|min:6',
            'allowed_menus' => 'nullable|array',
            'allowed_menus.*' => 'string|in:'.implode(',', array_keys($availableMenus)),
        ]);

        $item = $this->provider::create([
            'name' => $request->name,
            'email' => trim($request->email),
            'password' => Hash::make($request->password),
            'api_token' => Str::random(80),
            'company_id' => $this->getCompany()->id,
            'allowed_menus' => array_values(array_unique($request->input('allowed_menus', []))),
        ]);

        $item->assignRole('staff');

        return redirect()->route($this->webroute_path.'index')->withStatus('Agente creado correctamente.');
    }

    public function loginas($id)
    {
        $this->authChecker();
        if (config('settings.is_demo', false)) {
            return redirect()->back()->withStatus('Not allowed in demo');
        }

        $agent = User::findOrFail($id);

        if ((int) $agent->company_id !== (int) $this->getCompany()->id) {
            abort(403, 'Unauthorized action.');
        }

        Session::put('company_id', $agent->company_id);
        Session::put('impersonate', $agent->id);

        return redirect(route('home'));
    }

    public function edit($id)
    {
        $this->authChecker();

        $item = $this->provider::findOrFail($id);
        if ((int) $this->getCompany()->id !== (int) $item->company_id) {
            abort(403, 'Unauthorized action.');
        }

        $availableMenus = $this->getAvailableMenusForCompany();

        $fields = $this->getFields(true);
        $fields[0]['value'] = $item->name;
        $fields[1]['value'] = $item->email;

        $parameter = [];
        $parameter[$this->parameter_name] = $id;

        return view($this->view_path.'form', [
            'setup' => [
                'inrow' => true,
                'title' => 'Editar Agente: '.$item->name,
                'action_link' => route($this->webroute_path.'index'),
                'action_name' => 'Regresar',
                'iscontent' => true,
                'isupdate' => true,
                'action' => route($this->webroute_path.'update', $parameter),
            ],
            'fields' => $fields,
            'available_menus' => $availableMenus,
            'selected_menus' => array_values(array_intersect($item->getAllowedAgentMenus(), array_keys($availableMenus))),
        ]);
    }

    public function update(Request $request, $id)
    {
        $this->authChecker();
        $item = $this->provider::findOrFail($id);

        if ((int) $this->getCompany()->id !== (int) $item->company_id) {
            abort(403, 'Unauthorized action.');
        }

        $availableMenus = $this->getAvailableMenusForCompany();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255|unique:users,email,'.$item->id,
            'password' => 'nullable|string|min:6',
            'allowed_menus' => 'nullable|array',
            'allowed_menus.*' => 'string|in:'.implode(',', array_keys($availableMenus)),
        ]);

        $item->name = $request->name;
        $item->email = trim($request->email);
        if ($request->filled('password') && strlen($request->password) >= 6) {
            $item->password = Hash::make($request->password);
        }
        $item->allowed_menus = array_values(array_unique($request->input('allowed_menus', [])));
        $item->update();

        return redirect()->route($this->webroute_path.'index')->withStatus('Agente actualizado correctamente.');
    }

    public function destroy($id)
    {
        $this->authChecker();
        $item = $this->provider::findOrFail($id);

        if ((int) $this->getCompany()->id !== (int) $item->company_id) {
            abort(403, 'Unauthorized action.');
        }

        $item->delete();

        return redirect()->route($this->webroute_path.'index')->withStatus('Agente eliminado correctamente.');
    }
}