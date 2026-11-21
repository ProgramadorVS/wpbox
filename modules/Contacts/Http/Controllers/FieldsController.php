<?php

namespace Modules\Contacts\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Contacts\Models\Field;

class FieldsController extends Controller
{
    private $provider = Field::class;
    private $webroute_path = 'contacts.fields.';
    private $view_path = 'contacts::fields.';
    private $parameter_name = 'field';
    private $title = 'campo';
    private $titlePlural = 'Campos';

    private function getFields($class = 'col-md-4') {$fields = [];

        $fields[0] = [ 'class' =>$class,
            'ftype' => 'input',
            'name' => 'Name',
            'id' => 'name',
            'placeholder' => 'Nombre del campo',
            'required' => true,
        ];

        $fields[1] = [ 'class' =>$class,
            'value' => 'text',
            'ftype' => 'select',
            'name' => 'Type',
            'id' => 'type',
            'placeholder' => 'Selecciona el tipo',
            'data' => [
                'text' => __('Text'),
                'number' => __('Number'),
                'date' => __('Date'),
                'email' => __('Email'),
            ],
            'required' => true,
        ];

        $fields[2] = [ 'class' =>$class,
            'value' => '0',
            'ftype' => 'select',
            'name' => 'Mostrar en reporte',
            'id' => 'mostrarenreporte',
            'placeholder' => '¿Mostrar en reporte?',
            'data' => [
                '1' => 'SI',
                '0' => 'NO',
            ],
            'required' => true,
        ];

        return $fields;
    }

    private function getFilterFields()
    {
        $fields = $this->getFields('col-md-3');$fields[0]['required'] = false;
        unset($fields[1]);
        unset($fields[2]);

        return $fields;
    }

    private function authChecker()
    {
        $this->ownerAndStaffOnly();
    }

    public function index(Request $request)
    {
        $this->authChecker();

        $items =$this->provider::query()->orderBy('name', 'asc');

        $search = trim((string) $request->query('q',$request->query('name', '')));
        if (strlen($search) > 0) {
            $items->where('name', 'like', '\%' .$search . '%');
        }

        $type = (string)$request->query('type', '');
        if (in_array($type, ['text', 'number', 'date', 'email'], true)) {
            $items->where('type',$type);
        }

        $mostrar = (string)$request->query('mostrarenreporte', '');
        if (in_array($mostrar, ['0', '1'], true)) {
            $items->where('mostrarenreporte', (int)$mostrar);
        }

        $totalItems = $items->count();$items = $items->paginate(config('settings.paginate'))->appends($request->query());

        return view($this->view_path . 'index', ['setup' => [
            'iscontent' => true,
            'title' => $this->titlePlural,
            'subtitle' => $totalItems == 1 ? '1 Campo personalizado' :$totalItems . ' Campos personalizados',
            'fields_action_link' => route($this->webroute_path . 'create'),
            'fields_action_name' => __('crud.add_new_item', ['item' => __($this->title)]),
            'contacts_back_link' => route('contacts.index'),
            'items' => $items,
            'item_names' => $this->titlePlural,
            'webroute_path' => $this->webroute_path,
            'fields' => $this->getFields(),
            'filterFields' => $this->getFilterFields(),
            'parameter_name' => $this->parameter_name,
            'parameters' => count($request->except('page')) != 0,
            'breadcrumbs' => [
                [__('Contacts'), route('contacts.index')],
                [$this->titlePlural, '#'],
            ],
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
            'type' => 'required|in:text,number,date,email',
            'mostrarenreporte' => 'required|in:0,1',
        ]);

        $field =$this->provider::create([
            'name' => trim($request->name),
            'type' => $request->type,
            'mostrarenreporte' => (int) $request->mostrarenreporte,
        ]);
        $field->save();

        return redirect()->route($this->webroute_path . 'index')
            ->withStatus(__('crud.item_has_been_added', ['item' => __($this->title)]));
    }

    public function edit(Field $field)
    {
        $this->authChecker();

        $fields =$this->getFields();
        $fields[0]['value'] =$field->name;
        $fields[1]['value'] =$field->type;
        $fields[2]['value'] = (string) ($field->mostrarenreporte ?? 0);

        $parameter = [];$parameter[$this->parameter_name] =$field->id;

        return view($this->view_path . 'edit', [
            'setup' => [
                'title' => __('crud.edit_item_name', ['item' => __($this->title), 'name' =>$field->name]),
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
            'type' => 'required|in:text,number,date,email',
            'mostrarenreporte' => 'required|in:0,1',
        ]);

        $item = $this->provider::findOrFail($id);
        $item->name = trim($request->name);
        $item->type =$request->type;
        $item->mostrarenreporte = (int)$request->mostrarenreporte;
        $item->update();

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