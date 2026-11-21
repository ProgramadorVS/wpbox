<?php

namespace Modules\Contacts\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Contacts\Models\Group;

class GroupsController extends Controller
{
    private $provider = Group::class;
    private $webroute_path = 'contacts.groups.';
    private $view_path = 'contacts::groups.';
    private $parameter_name = 'group';
    private $title = 'grupo';
    private $titlePlural = 'Grupos';

    private function getFields($class = 'col-md-4') {$fields = [];
        $fields[0] = [ 'class' =>$class,
            'ftype' => 'input',
            'name' => 'Name',
            'id' => 'name',
            'placeholder' => 'Nombre del grupo',
            'required' => true,
        ];

        return $fields;
    }

    private function getFilterFields()
    {
        $fields = $this->getFields('col-md-3');$fields[0]['required'] = false;

        return $fields;
    }

    private function authChecker()
    {
        $this->ownerAndStaffOnly();
    }

    public function index(Request $request)
    {
        $this->authChecker();

        $items = $this->provider::query()
            ->withCount('contacts')
            ->orderBy('name', 'asc');

        $search = trim((string) $request->query('q', $request->query('name', '')));
        if (strlen($search) > 0) {
            $items->where('name', 'like', '%' . $search . '%');
        }

        $tipo = (string) $request->query('esauto', '');
        if (in_array($tipo, ['0', '1'], true)) {
            $items->where('esauto', (int) $tipo);
        }

        $totalItems = $items->count();
        $items = $items->paginate(config('settings.paginate'))->appends($request->query());

        return view($this->view_path . 'index', ['setup' => [
            'iscontent' => true,
            'title' => $this->titlePlural,
            'subtitle' => $totalItems == 1 ? '1 Grupo' : $totalItems . ' Grupos',
            'groups_action_link' => route($this->webroute_path . 'create'),
            'groups_action_name' => __('crud.add_new_item', ['item' => __($this->title)]),
            'contacts_back_link' => route('contacts.index'),
            'items' => $items,
            'item_names' => $this->titlePlural,
            'webroute_path' => $this->webroute_path,
            'fields' => $this->getFields(),
            'filterFields' => $this->getFilterFields(),
            'parameter_name' => $this->parameter_name,
            'parameters' => count($request->except('page')) != 0,
        ]]);
    }

    public function create()
    {
        $this->authChecker();

        return view($this->view_path . 'edit', [
            'setup' => [
                'title' => __('crud.new_item', ['item' => __($this->title)]),
                'action_link' => route($this->webroute_path . 'index'),
                'action_name' => __('crud.back'),
                'iscontent' => true,
                'action' => route($this->webroute_path . 'store'),
                'breadcrumbs' => [
                    [__('Contacts'), route('contacts.index')],
                ],
            ],
            'fields' => $this->getFields(),
        ]);
    }

    public function store(Request $request)
    {
        $this->authChecker();

        $request->validate([
            'name' => 'required|string|max:191',
        ]);

        $group =$this->provider::create([
            'name' => trim($request->name),
        ]);
        $group->save();

        return redirect()->route($this->webroute_path . 'index')
            ->withStatus(__('crud.item_has_been_added', ['item' => __($this->title)]));
    }

    public function edit(Group $group)
    {
        $this->authChecker();

        $fields =$this->getFields();
        $fields[0]['value'] =$group->name;

        $parameter = [];$parameter[$this->parameter_name] =$group->id;

        return view($this->view_path . 'edit', [
            'setup' => [
                'title' => __('crud.edit_item_name', ['item' => __($this->title), 'name' =>$group->name]),
                'action_link' => route($this->webroute_path . 'index'),
                'action_name' => __('crud.back'),
                'iscontent' => true,
                'isupdate' => true,
                'action' => route($this->webroute_path . 'update',$parameter),
            ],
            'fields' => $fields,
        ]);
    }

    public function update(Request $request,$id)
    {
        $this->authChecker();

        $request->validate([
            'name' => 'required|string|max:191',
        ]);

        $item =$this->provider::findOrFail($id);$item->name = trim($request->name);$item->update();

        return redirect()->route($this->webroute_path . 'index')
            ->withStatus(__('crud.item_has_been_updated', ['item' => __($this->title)]));
    }

    public function destroy($id)
    {
        $this->authChecker();
        $item =$this->provider::findOrFail($id);$item->delete();

        return redirect()->route($this->webroute_path . 'index')
            ->withStatus(__('crud.item_has_been_removed', ['item' => __($this->title)]));
    }
}