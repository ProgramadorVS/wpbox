<?php

namespace App\Http\Controllers;

use Akaunting\Module\Facade as Module;
use App\Models\Company;
use App\Traits\Fields;
use App\Traits\Modules;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Modules\Embedwhatsapp\Models\Whatsappwidget;
use ZipArchive;

class AppsController extends Controller
{
    use Fields;
    use Modules;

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
        }
        unset($field);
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

    private function loadCompanyWidget(Company $company): array
    {
        $record = Whatsappwidget::where('company_id', $company->id)->first();

        if (! $record) {
            return [
                'logo' => '',
                'phone_number' => (string) ($company->phone ?? ''),
                'header_text' => (string) ($company->name ?: 'Nombre de tu empresa'),
                'header_subtext' => 'En línea · Respuesta rápida',
                'widget_text' => "Hola 👋\n¿En qué podemos ayudarte hoy?",
                'button_text' => 'Chatear por WhatsApp',
                'widget_type' => '1',
                'input_field_placeholder' => 'Escribe tu mensaje...',
                'button_color' => '#14c656',
                'header_color' => '#006654',
                'url' => null,
            ];
        }

        $id = $record->getAttributes()['id'];
        $imageLink = $record->getImageLinkAttribute();
        $data = $record->toArray();
        $data['logo'] = $imageLink;
        $data['url'] = rtrim((string) config('app.url'), '/').'/popup/whatsapp?id='.$id;

        return $data;
    }

    public function companyApps(Request $request): View
    {
        $company = $this->getCompany();

        // App fields (solo campos visibles para owner)
        $rawFields = $this->vendorFields($company->getAllConfigs(), 'vendor_fields', false);
        $this->injectContactTemplateFieldOptions($rawFields, $company);

        $appFields = $this->convertJSONToFields($rawFields);

        $vendorModules = [];
        foreach (Module::all() as $key => $module) {
            if ($module->get('isVendorModule')) {
                array_push($vendorModules, $module->get('alias'));
            }
        }

        $separators = [];
        $icons = [];
        try {
            foreach ($appFields as $key => $field) {
                if ($field['separator']) {
                    $snake = Str::slug($field['separator'], '_');
                    if (isset($field['icon'])) {
                        $icon = $field['icon'];
                    } elseif (isset($icons[$snake])) {
                        $icon = $icons[$snake];
                    } else {
                        $icon = '⚙️';
                    }
                    $field['snake'] = $snake;

                    array_push($separators, ['icon' => $icon, 'name' => $field['separator'], 'snake' => $snake]);
                    $separators[count($separators) - 1]['fields'][] = $field;
                } else {
                    // Get the last separator
                    $snake = $separators[count($separators) - 1]['snake'];
                    $field['snake'] = $snake;
                    $separators[count($separators) - 1]['fields'][] = $field;
                }
            }
        } catch (\Throwable $th) {
            if (config('app.debug')) {
                dd($th);
            }
        }

        $activeTab = (string) $request->query('tab', 'company_info');

        return view('apps.company', [
            'company' => $company,
            'separators' => $separators,
            'widget' => $this->loadCompanyWidget($company),
            'activeTab' => $activeTab,
        ]);
    }

    public function updateApps(Request $request): RedirectResponse
    {
        $request->validate([
            'company_phone' => 'nullable|string|max:50',
            'company_email' => 'nullable|email|max:255',
            'company_address' => 'nullable|string|max:255',
            'company_logo' => 'nullable|image|max:5120',
        ]);

        $company = $this->getCompany();

        $companyDirty = false;

        if ($request->has('company_phone')) {
            $company->phone = strip_tags((string) $request->input('company_phone', ''));
            $companyDirty = true;
        }
        if ($request->has('company_email')) {
            $company->email = trim(strip_tags((string) $request->input('company_email', ''))) ?: null;
            $companyDirty = true;
        }
        if ($request->has('company_address')) {
            $company->address = strip_tags((string) $request->input('company_address', ''));
            $companyDirty = true;
        }
        if ($request->hasFile('company_logo')) {
            $imagePath = config('app.images_upload_path');
            $company->logo = $this->saveImageVersions(
                $imagePath,
                $request->company_logo,
                [
                    ['name' => 'large', 'w' => 590, 'h' => 400],
                    ['name' => 'medium', 'w' => 295, 'h' => 200],
                    ['name' => 'thumbnail', 'w' => 200, 'h' => 200],
                ]
            );
            $companyDirty = true;
        }

        if ($companyDirty) {
            $company->save();
        }

        // Update custom fields (solo claves permitidas para owner)
        if ($request->has('custom') && is_array($request->custom)) {
            $allowedCustom = $this->filterAllowedCustomConfigs($request->custom, false);
            if (! $company->hasFlowsEnabled() && ($allowedCustom['whatsapp_bot_mode'] ?? null) === 'flow') {
                $allowedCustom['whatsapp_bot_mode'] = 'none';
            }
            if (array_key_exists('company_paginate', $allowedCustom)) {
                $paginateVal = (int) $allowedCustom['company_paginate'];
                $allowedCustom['company_paginate'] = (string) ($paginateVal >= 5 ? min($paginateVal, 200) : 20);
            }
            if (array_key_exists('whatsapp_contact_template_id', $allowedCustom)) {
                $allowedCustom['whatsapp_contact_template_id'] = $this->syncContactTemplateFlag(
                    $company,
                    (string) ($allowedCustom['whatsapp_contact_template_id'] ?? '')
                );
            }
            $company->setMultipleConfig($allowedCustom);
        }

        return redirect()->route('admin.apps.company')->withStatus('Configuración actualizada correctamente.');
    }

    public function index(): View
    {
        $this->adminOnly();

        $appsLink = 'https://gist.githubusercontent.com/dimovdaniel/b1621923f8bb30327a6a53a7d6562216/raw/apps.json';

        $installed = [];
        foreach (Module::all() as $key => $module) {
            array_push($installed, $module->alias);
        }

        $response = (new \GuzzleHttp\Client())->get($appsLink);

        $rawApps = [];
        if ($response->getStatusCode() == 200) {
            $rawApps = json_decode($response->getBody());
        }

        foreach ($rawApps as $key => &$app) {
            $app->installed = Module::has($app->alias);

            if ($app->installed) {
                $app->version = Module::get($app->alias)->get('version');

                if ($app->version == '') {
                    $app->version = '1.0';
                }

                if ($app->latestVersion) {
                    $app->updateAvailable = $app->latestVersion != $app->version.'';
                } else {
                    $app->updateAvailable = false;
                }
            }
            if (! isset($app->category)) {
                $app->category = ['tools'];
            }
        }

        $apps = [];
        $newRawApps = unserialize(serialize($rawApps));
        foreach ($newRawApps as $key => $app) {
            if (isset($app->rule) && $app->rule) {
                $rules = explode(',', $app->rule);
                $alreadyAdded = false;
                foreach ($rules as $keyrule => $rule) {
                    if (! $alreadyAdded && config('settings.app_code_name', '') == $rule) {
                        $alreadyAdded = true;
                        array_push($apps, $app);
                    }
                }
            } else {
                $alreadyAdded = true;
                array_push($apps, $app);
            }

            if ($alreadyAdded && isset($app->rulenot) && $app->rulenot) {
                $alreadyRemoved = false;
                $rulesNot = explode(',', $app->rulenot);
                foreach ($rulesNot as $keyrulnot => $rulenot) {
                    if (! $alreadyRemoved && config('app.'.$rulenot)) {
                        $alreadyRemoved = true;
                        array_pop($apps);
                    }
                }
            }
        }

        return view('apps.index', compact('apps'));
    }

    public function remove($alias): RedirectResponse
    {
        if (! auth()->user()->hasRole('admin') || strlen($alias) < 2 || config('settings.is_demo')) {
            abort(404);
        }
        $destination = Module::get($alias)->getPath();
        if (File::exists($destination)) {
            File::deleteDirectory($destination);

            return redirect()->route('apps.index')->withStatus(__('Removed'));
        } else {
            abort(404);
        }
    }

    public function store(Request $request): RedirectResponse
    {
        $this->adminOnly();
        if ($request->has('file_url')) {
            $fileContent = file_get_contents($request->file_url);
            $fullPath = storage_path('app/appupload/'.basename($request->file_url));
            file_put_contents($fullPath, $fileContent);
        } else {
            $path = $request->appupload->storeAs('appupload', $request->appupload->getClientOriginalName());
            $fullPath = storage_path('app/'.$path);
        }

        $zip = new ZipArchive;

        if ($zip->open($fullPath)) {
            $destination = public_path('../modules');
            $message = __('App is installed');

            if (strpos($fullPath, '_lang') !== false) {
                $destination = public_path('../resources/lang');
                $message = __('Language pack is installed');
            } elseif (strpos($fullPath, '_update') !== false) {
                $destination = public_path('../');
                $message = __('Update is installed. Please go to settings.');
            }

            $zip->extractTo($destination);
            $zip->close();

            return redirect()->route('admin.apps.index')->withStatus($message);
        } else {
            return redirect(route('admin.apps.index'))->withError(__('There was an error on app install. Please try manual install'));
        }
    }
}