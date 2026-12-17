<?php

namespace App\Http\Controllers;

use Akaunting\Module\Facade as Module;
use App\Events\WebNotification;
use App\Exports\VendorsExport;
use App\Models\Company;
use App\Models\Plans;
use App\Traits\Fields;
use App\Traits\Modules;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class CompaniesController extends Controller
{
    use Fields;
    use Modules;

    private $imagePath = '';

    private function injectContactTemplateFieldOptions(array &$rawFields, Company $company): void
    {
        $templates = DB::table('wa_templates')
            ->where('company_id', $company->id)
            ->where('status', 'APPROVED')
            ->whereNull('deleted_at')
            ->orderBy('name', 'asc')
            ->get(['id', 'name', 'language', 'plantilla_contacto']);

        $options = ['' => '-- Sin plantilla configurada --'];
        $flagTemplateId = '';

        foreach ($templates as $tpl) {
            $idStr = (string) $tpl->id;
            $options[$idStr] = $tpl->name.' ('.$tpl->language.')';
            if ((int) ($tpl->plantilla_contacto ?? 0) === 1 && $flagTemplateId === '') {
                $flagTemplateId = $idStr;
            }
        }

        $configuredId = trim((string) $company->getConfig('whatsapp_contact_template_id', ''));
        $effectiveId = ($configuredId !== '' && array_key_exists($configuredId, $options))
            ? $configuredId
            : $flagTemplateId;

        foreach ($rawFields as &$field) {
            if (($field['key'] ?? '') === 'whatsapp_contact_template_id') {
                $field['data'] = $options;
                $field['value'] = $effectiveId;
            }
            if (($field['key'] ?? '') === 'gemini_api_key') {
                $hasKey = trim((string) ($field['value'] ?? '')) !== '';
                $field['value'] = '';
                $field['placeholder'] = $hasKey
                    ? '•••••••••••••••• (Clave configurada — dejar vacío para conservar)'
                    : 'Ingresa tu API Key de Google AI Studio';
            }
            if (($field['key'] ?? '') === 'gemini_base_prompt') {
                if (trim((string) ($field['value'] ?? '')) === '') {
                    $field['value'] = (string) config('ai_receptionist.base_prompt', '');
                }
            }
        }
        unset($field);
    }

    private function prepareAiCustomConfigs(array $allowedCustom): array
    {
        if (array_key_exists('gemini_api_key', $allowedCustom)) {
            $rawKey = trim((string) ($allowedCustom['gemini_api_key'] ?? ''));
            if ($rawKey === '') {
                unset($allowedCustom['gemini_api_key']);
            } else {
                $allowedCustom['gemini_api_key'] = Crypt::encryptString($rawKey);
            }
        }

        if (array_key_exists('gemini_daily_limit', $allowedCustom)) {
            $limit = max(0, (int) $allowedCustom['gemini_daily_limit']);
            $allowedCustom['gemini_daily_limit'] = (string) $limit;
        }

        if (array_key_exists('gemini_base_prompt', $allowedCustom)) {
            $submitted = str_replace("\r\n", "\n", trim((string) ($allowedCustom['gemini_base_prompt'] ?? '')));
            $defaultBase = str_replace("\r\n", "\n", trim((string) config('ai_receptionist.base_prompt', '')));

            // Si está vacío o coincide con el archivo config/ai_receptionist.php, guardar vacío para heredar cambios futuros
            $allowedCustom['gemini_base_prompt'] = ($submitted === '' || $submitted === $defaultBase)
                ? ''
                : $submitted;
        }

        return $allowedCustom;
    }

    private function syncContactTemplateFlag(Company $company, string $templateId): string
    {
        $cleanId = trim($templateId);

        DB::table('wa_templates')
            ->where('company_id', $company->id)
            ->where('plantilla_contacto', 1)
            ->update(['plantilla_contacto' => 0]);

        if ($cleanId === '') {
            return '';
        }

        $exists = DB::table('wa_templates')
            ->where('company_id', $company->id)
            ->where('id', $cleanId)
            ->where('status', 'APPROVED')
            ->whereNull('deleted_at')
            ->exists();

        if (! $exists) {
            return '';
        }

        DB::table('wa_templates')
            ->where('company_id', $company->id)
            ->where('id', $cleanId)
            ->update(['plantilla_contacto' => 1]);

        return $cleanId;
    }

    public function index()
    {
        if (auth()->user()->hasRole('admin')) {
            $companies = Company::with('user');

            if (isset($_GET['downlodcsv'])) {
                $items = [];
                $vendorsToDownload = $companies->orderBy('id', 'desc')->get();
                foreach ($vendorsToDownload as $key => $vendor) {
                    $item = [
                        'vendor_name' => $vendor->name,
                        'vendor_id' => $vendor->id,
                        'created' => $vendor->created_at,
                        'owner_name' => $vendor->user->name,
                        'owner_email' => $vendor->user->email,
                    ];
                    array_push($items, $item);
                }

                return Excel::download(new VendorsExport($items), 'vendors_'.time().'.csv', \Maatwebsite\Excel\Excel::CSV);
            }

            return view('companies.index', [
                'parameters' => count($_GET) != 0,
                'hasCloner' => Module::has('cloner'),
                'allRes' => $companies->orderBy('id', 'desc')->pluck('name', 'id'),
                'companies' => $companies->orderBy('id', 'desc')->paginate(10),
            ]);
        } else {
            return redirect()->route('dashboard');
        }
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(int $id)
    {
        //
    }

    private function verifyAccess($company)
    {
        return auth()->user()->id == $company->user_id || auth()->user()->hasRole('admin');
    }

    public function edit($company_id)
    {
        $company = Company::findOrFail($company_id);

        if (! $this->verifyAccess($company)) {
            return redirect()->route('dashboard')->withStatus(__('No Access'));
        }

        $available_languages = [];
        $default_language = null;

        if (strlen($company->currency) > 1) {
            $currency = $company->currency;
        } else {
            $currency = config('settings.cashier_currency');
        }

        $isAdmin = auth()->user()->hasRole('admin');
        $rawFields = $this->vendorFields($company->getAllConfigs(), 'vendor_fields', $isAdmin);
        $this->injectContactTemplateFieldOptions($rawFields, $company);
        $appFields = $this->convertJSONToFields($rawFields);

        $separators = [];
        foreach ($appFields as $field) {
            if (! empty($field['separator'])) {
                $snake = Str::slug($field['separator'], '_');
                $separators[] = [
                    'icon' => $field['icon'] ?? '⚙️',
                    'name' => $field['separator'],
                    'snake' => $snake,
                    'admin_only' => ! empty($field['admin_only']),
                    'fields' => [],
                ];
            }

            if (! empty($separators)) {
                $lastIndex = count($separators) - 1;
                $field['snake'] = $separators[$lastIndex]['snake'];
                $separators[$lastIndex]['fields'][] = $field;
            }
        }

        $adminSeparators = array_values(array_filter($separators, fn ($sep) => $sep['admin_only']));
        $ownerSeparators = array_values(array_filter($separators, fn ($sep) => ! $sep['admin_only']));

        return view('companies.edit', [
            'hasCloner' => Module::has('cloner') && auth()->user()->hasRole(['admin', 'manager']),
            'company' => $company,
            'plans' => Plans::get()->pluck('name', 'id'),
            'available_languages' => $available_languages,
            'default_language' => $default_language,
            'currency' => $currency,
            'appFields' => $appFields,
            'adminSeparators' => $adminSeparators,
            'ownerSeparators' => $ownerSeparators,
        ]);
    }

    public function updateApps(Request $request, Company $company): RedirectResponse|JsonResponse
    {
        if (! $this->verifyAccess($company)) {
            abort(403);
        }

        $isAdmin = auth()->user()->hasRole('admin');
        $customInput = $request->input('custom', []);
        if (! is_array($customInput)) {
            $customInput = [];
        }

        if ($isAdmin) {
            foreach (['module_flows_enabled', 'module_campaigns_enabled', 'module_citas_enabled', 'module_checador_enabled'] as $boolKey) {
                $raw = $customInput[$boolKey] ?? null;
                $customInput[$boolKey] = in_array(strtolower(trim((string) $raw)), ['1', 'true', 'yes', 'on'], true)
                    ? 'true'
                    : 'false';
            }
        }

        if (array_key_exists('company_paginate', $customInput)) {
            $paginateVal = (int) $customInput['company_paginate'];
            $customInput['company_paginate'] = (string) ($paginateVal >= 5 ? min($paginateVal, 200) : 20);
        }

        if (! empty($customInput)) {
            $allowedCustom = $this->filterAllowedCustomConfigs($customInput, $isAdmin);
            $allowedCustom = $this->prepareAiCustomConfigs($allowedCustom);

            if (array_key_exists('whatsapp_contact_template_id', $allowedCustom)) {
                $allowedCustom['whatsapp_contact_template_id'] = $this->syncContactTemplateFlag(
                    $company,
                    (string) ($allowedCustom['whatsapp_contact_template_id'] ?? '')
                );
            }
            $company->setMultipleConfig($allowedCustom);
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'status' => true,
                'message' => 'Configuración guardada correctamente.',
                'has_gemini_key' => trim((string) $company->getConfig('gemini_api_key', '')) !== '',
                'using_default_base_prompt' => trim((string) $company->getConfig('gemini_base_prompt', '')) === '',
            ]);
        }

        return redirect()->route('admin.companies.edit', $company->id)->withStatus(__('Company successfully updated.'));
    }

    public function update(Request $request, $companyid): RedirectResponse
    {
        $this->imagePath = config('app.images_upload_path');

        $company = Company::findOrFail($companyid);

        if (! $this->verifyAccess($company)) {
            abort(403);
        }

        $isAdmin = auth()->user()->hasRole('admin');

        $rules = [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'company_giro' => 'nullable|in:medico,negocios',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:255',
            'contact_name' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:50',
        ];

        if ($isAdmin) {
            if ($request->filled('subdomain')) {
                $request->merge([
                    'subdomain' => Str::slug($request->input('subdomain'), '-'),
                ]);
            }
            $rules['subdomain'] = 'nullable|string|max:100|unique:companies,subdomain,'.$company->id;
        }

        $request->validate($rules);

        $company->name = strip_tags($request->name);
        $company->address = strip_tags((string) $request->address);
        $company->phone = strip_tags((string) $request->phone);
        $company->email = trim(strip_tags((string) $request->email)) ?: null;
        $company->description = strip_tags((string) $request->description);

        if ($isAdmin) {
            if ($request->has('subdomain')) {
                $cleanSubdomain = Str::slug((string) $request->subdomain, '-');
                $company->subdomain = $cleanSubdomain !== '' ? $cleanSubdomain : null;
            }
            if ($request->has('is_featured')) {
                $company->is_featured = $request->is_featured != null ? 1 : 0;
            }
        } elseif (Carbon::parse($company->created_at)->diffInDays(Carbon::now()) < 2 && empty($company->subdomain)) {
            $company->subdomain = $this->makeAlias(strip_tags($request->name));
        }

        if ($request->hasFile('company_logo')) {
            $company->logo = $this->saveImageVersions(
                $this->imagePath,
                $request->company_logo,
                [
                    ['name' => 'large', 'w' => 590, 'h' => 400],
                    ['name' => 'medium', 'w' => 295, 'h' => 200],
                    ['name' => 'thumbnail', 'w' => 200, 'h' => 200],
                ]
            );
        }

        if ($request->hasFile('company_cover')) {
            $company->cover = $this->saveImageVersions(
                $this->imagePath,
                $request->company_cover,
                [
                    ['name' => 'cover', 'w' => 2000, 'h' => 1000],
                    ['name' => 'thumbnail', 'w' => 400, 'h' => 200],
                ]
            );
        }

        if ($request->filled('currency')) {
            $company->currency = $request->currency;
        }

        if ($request->has('do_covertion')) {
            $company->do_covertion = $request->do_covertion == 'true' ? 1 : 0;
        }

        $company->update();

        $companyConfigs = [
            'contact_name' => strip_tags((string) $request->input('contact_name', '')),
            'contact_email' => strip_tags((string) $request->input('contact_email', '')),
            'contact_phone' => strip_tags((string) $request->input('contact_phone', '')),
        ];

        if ($request->filled('company_giro')) {
            $giro = $request->input('company_giro');
            $companyConfigs['company_giro'] = $giro;

            if ($giro === 'negocios') {
                $companyConfigs['label_responsable_name_singular'] = 'RESPONSABLE';
                $companyConfigs['label_responsable_name_plural'] = 'RESPONSABLES';
                $companyConfigs['label_responsable_name_full'] = 'NOMBRE DEL RESPONSABLE';
                $companyConfigs['label_contact_name_singular'] = 'CLIENTE';
                $companyConfigs['label_contact_name_plural'] = 'CLIENTES';
                $companyConfigs['label_contact_name_full'] = 'NOMBRE DEL CLIENTE';
            } else {
                $companyConfigs['label_responsable_name_singular'] = 'DOCTOR';
                $companyConfigs['label_responsable_name_plural'] = 'DOCTORES';
                $companyConfigs['label_responsable_name_full'] = 'NOMBRE DEL DOCTOR';
                $companyConfigs['label_contact_name_singular'] = 'PACIENTE';
                $companyConfigs['label_contact_name_plural'] = 'PACIENTES';
                $companyConfigs['label_contact_name_full'] = 'NOMBRE DEL PACIENTE';
            }
        }

        if ($isAdmin) {
            $companyConfigs['sync_external_contacts'] = $request->has('sync_external_contacts') ? 'true' : 'false';
        }

        $company->setMultipleConfig($companyConfigs);

        if ($request->has('custom') && is_array($request->custom)) {
            $allowedCustom = $this->filterAllowedCustomConfigs($request->custom, $isAdmin);
            $allowedCustom = $this->prepareAiCustomConfigs($allowedCustom);
            $company->setMultipleConfig($allowedCustom);
        }

        return redirect()->route('admin.companies.edit', $company->id)->withStatus('Empresa actualizada correctamente.');
    }

    public function destroy($companyid): RedirectResponse
    {
        $company = Company::findOrFail($companyid);
        if (! auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $company->active = 0;
        $company->save();

        return redirect()->route('admin.companies.index')->withStatus(__('Company successfully deactivated.'));
    }

    public function remove($companyid): RedirectResponse
    {
        if (config('settings.is_demo')) {
            return redirect()->route('admin.companies.index')->withStatus(__('Disabled in demo'));
        }
        $company = Company::findOrFail($companyid);
        if (! auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $company->delete();

        return redirect()->route('admin.companies.index')->withStatus(__('Company successfully deleted.'));
    }

    private function makeCompanyActive(Company $company)
    {
        $company->active = 1;
        $company->subdomain = $this->makeAlias($company->name);
        $company->update();
    }

    public function activateCompany($companyid): RedirectResponse
    {
        $company = Company::findOrFail($companyid);
        $this->makeCompanyActive($company);

        return redirect()->route('admin.companies.index')->withStatus(__('Company successfully activated.'));
    }

    public function stopImpersonate(): RedirectResponse
    {
        Auth::user()->stopImpersonating();

        Session::forget('company_id');
        Session::forget('company_currency');
        Session::forget('company_convertion');

        return redirect()->route('home');
    }

    public function loginas($companyid): RedirectResponse
    {
        $company = Company::findOrFail($companyid);
        if (config('settings.is_demo', false)) {
            return redirect()->back()->withStatus('Not allowed in demo');
        }
        if ($this->verifyAccess($company)) {
            Session::put('impersonate', $company->user->id);

            session(['company_id' => $company->id]);
            session(['company_currency' => $company->currency]);
            session(['company_convertion' => $company->do_covertion]);

            return redirect()->route('home');
        } else {
            abort(403);
        }
    }

    public function notify($type, $companyid, $message): JsonResponse
    {
        $company = Company::findOrFail($companyid);
        $CAN_USE_PUSHER = strlen(config('broadcasting.connections.pusher.app_id')) > 2 && strlen(config('broadcasting.connections.pusher.key')) > 2 && strlen(config('broadcasting.connections.pusher.secret')) > 2;
        $messageSend = false;
        $responseMessage = '';
        if ($company->getConfig('enable_notification_'.$type, true) && $CAN_USE_PUSHER) {
            event(new WebNotification($company, $message, $type));
            $responseMessage = $message;
            $messageSend = true;
        } else {
            $responseMessage = __('Notification not enabled');
            $messageSend = false;
        }

        return response()->json([
            'message' => $responseMessage,
            'messageSend' => $messageSend,
        ]);
    }

    public function share(): View
    {
        $url = auth()->user()->company->getLinkAttribute();

        return view('companies.share', ['url' => $url, 'name' => auth()->user()->company->name]);
    }
}
