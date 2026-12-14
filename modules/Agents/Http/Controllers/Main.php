<?php

namespace Modules\Agents\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AgentHorario;
use App\Models\User;
use App\Services\AttendanceScheduleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

    private function isChecadorEnabled(): bool
    {
        $company = $this->getCompany();

        return $company ? $company->hasChecadorEnabled() : false;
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

        if (! $company || ! $company->hasChecadorEnabled()) {
            unset($menus['permisos']);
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

        $checadorEnabled = $this->isChecadorEnabled();
        $company = $this->getCompany();

        $query = $company->staff()
            ->where('can_login', 1)
            ->orderBy('name');

        if ($checadorEnabled) {
            $query->withCount(['horarios as horarios_activos_count' => fn ($q) => $q->where('activo', 1)]);
        }

        $items = $query->paginate(config('settings.paginate'));

        // Si algún agente está vinculado a un doctor con horario unificado, reflejar su conteo real de turnos
        if ($checadorEnabled) {
            $scheduleService = app(AttendanceScheduleService::class);
            foreach ($items as $agent) {
                if ($scheduleService->usesDoctorSchedule($company->id, $agent->id)) {
                    $agent->horarios_activos_count = $scheduleService->countActiveShiftsForUser($company->id, $agent->id);
                }
            }
        }

        return view($this->view_path.'index', ['setup' => [
            'title' => 'Gestión de Agentes',
            'action_link' => route($this->webroute_path.'create'),
            'action_name' => '+ Nuevo Agente',
            'items' => $items,
            'item_names' => $this->titlePlural,
            'webroute_path' => $this->webroute_path,
            'fields' => $fields,
            'parameter_name' => $this->parameter_name,
            'available_menus' => $this->getAvailableMenusForCompany(),
            'checador_enabled' => $checadorEnabled,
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
            'checador_enabled' => $this->isChecadorEnabled(),
            'agent_item' => null,
        ]);
    }

    public function store(Request $request)
    {
        $this->authChecker();
        $availableMenus = $this->getAvailableMenusForCompany();
        $checadorEnabled = $this->isChecadorEnabled();

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255|unique:users,email',
            'password' => 'required|string|min:6',
            'allowed_menus' => 'nullable|array',
            'allowed_menus.*' => 'string|in:'.implode(',', array_keys($availableMenus)),
        ];

        if ($checadorEnabled) {
            $rules['requiere_asistencia'] = 'nullable|boolean';
            $rules['numero_empleado'] = 'nullable|string|max:50';
            $rules['checador_pin'] = 'nullable|digits_between:4,6';
        }

        $request->validate($rules);

        $createData = [
            'name' => $request->name,
            'email' => trim($request->email),
            'password' => Hash::make($request->password),
            'api_token' => Str::random(80),
            'company_id' => $this->getCompany()->id,
            'can_login' => true,
            'requiere_aprobacion_permisos' => true,
            'allowed_menus' => array_values(array_unique($request->input('allowed_menus', []))),
        ];

        if ($checadorEnabled) {
            $createData['requiere_asistencia'] = $request->boolean('requiere_asistencia');
            $numEmp = trim((string) $request->input('numero_empleado', ''));
            $createData['numero_empleado'] = $numEmp !== '' ? $numEmp : null;
            if ($request->filled('checador_pin')) {
                $createData['checador_pin'] = Hash::make(trim((string) $request->input('checador_pin')));
            }
        }

        $item = $this->provider::create($createData);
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

        if ((int) $agent->company_id !== (int) $this->getCompany()->id || ! $agent->can_login) {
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
            'checador_enabled' => $this->isChecadorEnabled(),
            'agent_item' => $item,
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
        $checadorEnabled = $this->isChecadorEnabled();

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255|unique:users,email,'.$item->id,
            'password' => 'nullable|string|min:6',
            'allowed_menus' => 'nullable|array',
            'allowed_menus.*' => 'string|in:'.implode(',', array_keys($availableMenus)),
        ];

        if ($checadorEnabled) {
            $rules['requiere_asistencia'] = 'nullable|boolean';
            $rules['numero_empleado'] = 'nullable|string|max:50';
            $rules['checador_pin'] = 'nullable|digits_between:4,6';
        }

        $request->validate($rules);

        $item->name = $request->name;
        $item->email = trim($request->email);
        if ($request->filled('password') && strlen($request->password) >= 6) {
            $item->password = Hash::make($request->password);
        }
        $item->allowed_menus = array_values(array_unique($request->input('allowed_menus', [])));

        if ($checadorEnabled) {
            $item->requiere_asistencia = $request->boolean('requiere_asistencia');
            $numEmp = trim((string) $request->input('numero_empleado', ''));
            $item->numero_empleado = $numEmp !== '' ? $numEmp : null;
            if ($request->filled('checador_pin')) {
                $item->checador_pin = Hash::make(trim((string) $request->input('checador_pin')));
            }
        }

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

    public function getHorarios($id)
    {
        $this->authChecker();
        if (! $this->isChecadorEnabled()) {
            return response()->json(['status' => false, 'message' => 'Módulo de Reloj Checador deshabilitado.'], 403);
        }

        $company = $this->getCompany();
        $agent = User::where('company_id', $company->id)->findOrFail($id);

        $scheduleService = app(AttendanceScheduleService::class);
        $usesDoctor = $scheduleService->usesDoctorSchedule($company->id, $agent->id);
        $rows = $scheduleService->getSchedulesByUserAndDay($company->id, [$agent->id])->get($agent->id, collect());

        $horarios = [];
        foreach (AttendanceScheduleService::DIAS_ORDEN as $diaNum => $diaNombre) {
            $dayRows = $rows->get($diaNum, collect());
            $t1 = $dayRows->firstWhere('turno', 1);
            $t2 = $dayRows->firstWhere('turno', 2);

            $horarios[] = [
                'dia' => $diaNum,
                'nombre' => $diaNombre,
                'activo' => (bool) $t1,
                't1_inicio' => $t1 ? substr((string) $t1->hora_inicio, 0, 5) : '09:00',
                't1_fin' => $t1 ? substr((string) $t1->hora_fin, 0, 5) : '14:00',
                'tiene_t2' => (bool) $t2,
                't2_inicio' => $t2 ? substr((string) $t2->hora_inicio, 0, 5) : '16:00',
                't2_fin' => $t2 ? substr((string) $t2->hora_fin, 0, 5) : '19:00',
            ];
        }

        return response()->json([
            'status' => true,
            'uses_doctor_schedule' => $usesDoctor,
            'agent' => [
                'id' => $agent->id,
                'name' => $agent->name,
                'requiere_asistencia' => (bool) $agent->requiere_asistencia,
            ],
            'horarios' => $horarios,
        ]);
    }

    public function saveHorarios(Request $request, $id)
    {
        $this->authChecker();
        if (! $this->isChecadorEnabled()) {
            return response()->json(['status' => false, 'message' => 'Módulo de Reloj Checador deshabilitado.'], 403);
        }

        $company = $this->getCompany();
        $agent = User::where('company_id', $company->id)->findOrFail($id);

        $scheduleService = app(AttendanceScheduleService::class);
        if ($scheduleService->usesDoctorSchedule($company->id, $agent->id)) {
            return response()->json([
                'status' => false,
                'message' => 'Este colaborador usa sus horarios del módulo de Doctores. Edítalos ahí o desactiva la opción "Usar horarios de atención" en Doctores.',
            ], 422);
        }

        $diasInput = $request->input('horarios', []);
        if (! is_array($diasInput)) {
            return response()->json(['status' => false, 'message' => 'Formato de horarios inválido.'], 422);
        }

        $toInsert = [];
        $now = now();

        foreach ($diasInput as $d) {
            $diaNum = (int) ($d['dia'] ?? -1);
            if ($diaNum < 0 || $diaNum > 6) {
                continue;
            }

            $activo = ! empty($d['activo']);
            if (! $activo) {
                continue;
            }

            $t1Ini = substr(trim((string) ($d['t1_inicio'] ?? '')), 0, 5);
            $t1Fin = substr(trim((string) ($d['t1_fin'] ?? '')), 0, 5);

            if (! preg_match('/^\d{2}:\d{2}$/', $t1Ini) || ! preg_match('/^\d{2}:\d{2}$/', $t1Fin) || $t1Ini >= $t1Fin) {
                return response()->json([
                    'status' => false,
                    'message' => 'Horario inválido en Turno 1 para '.($d['nombre'] ?? 'día '.$diaNum).'. La hora fin debe ser mayor a inicio.',
                ], 422);
            }

            $toInsert[] = [
                'company_id' => $company->id,
                'user_id' => $agent->id,
                'dia_semana' => $diaNum,
                'turno' => 1,
                'hora_inicio' => $t1Ini.':00',
                'hora_fin' => $t1Fin.':00',
                'activo' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            if (! empty($d['tiene_t2'])) {
                $t2Ini = substr(trim((string) ($d['t2_inicio'] ?? '')), 0, 5);
                $t2Fin = substr(trim((string) ($d['t2_fin'] ?? '')), 0, 5);

                if (! preg_match('/^\d{2}:\d{2}$/', $t2Ini) || ! preg_match('/^\d{2}:\d{2}$/', $t2Fin) || $t2Ini >= $t2Fin) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Horario inválido en Turno 2 para '.($d['nombre'] ?? 'día '.$diaNum).'. La hora fin debe ser mayor a inicio.',
                    ], 422);
                }

                if ($t2Ini < $t1Fin) {
                    return response()->json([
                        'status' => false,
                        'message' => 'En '.($d['nombre'] ?? 'día '.$diaNum).', el Turno 2 no puede iniciar antes de terminar el Turno 1.',
                    ], 422);
                }

                $toInsert[] = [
                    'company_id' => $company->id,
                    'user_id' => $agent->id,
                    'dia_semana' => $diaNum,
                    'turno' => 2,
                    'hora_inicio' => $t2Ini.':00',
                    'hora_fin' => $t2Fin.':00',
                    'activo' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        DB::transaction(function () use ($company, $agent, $toInsert) {
            AgentHorario::where('company_id', $company->id)
                ->where('user_id', $agent->id)
                ->delete();

            if (! empty($toInsert)) {
                AgentHorario::insert($toInsert);
            }
        });

        return response()->json([
            'status' => true,
            'message' => 'Horarios guardados correctamente.',
            'turnos_count' => count($toInsert),
        ]);
    }
}