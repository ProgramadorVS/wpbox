<?php

namespace App\Traits;

use Akaunting\Module\Facade as Module;

trait Modules
{
    private function vendorFields($configs, $fieldsType = 'vendor_fields', bool $includeAdminOnly = false, bool $includeDisabledModules = false)
    {
        $fields = [];
        $allowedPluginsPerPlan = auth()->user()->company ? auth()->user()->company->getPlanAttribute()['allowedPluginsPerPlan'] : null;

        $flowsRaw = $configs['module_flows_enabled'] ?? '0';
        $flowsEnabled = in_array(strtolower(trim((string) $flowsRaw)), ['1', 'true', 'yes', 'on'], true);

        $checadorRaw = $configs['module_checador_enabled'] ?? '0';
        $checadorEnabled = in_array(strtolower(trim((string) $checadorRaw)), ['1', 'true', 'yes', 'on'], true);

        foreach (Module::all() as $key => $module) {
            if (is_array($module->get($fieldsType)) && ($allowedPluginsPerPlan == null || in_array($module->get('alias'), $allowedPluginsPerPlan))) {
                $insertThisModuleVendorFields = true;
                // If Module is payment method, check if admin has approved usage
                if ($module->get('isPaymentModule')) {
                    if (! config($module->get('alias').'.useVendor')) {
                        $insertThisModuleVendorFields = false;
                    }
                }

                if ($insertThisModuleVendorFields) {
                    foreach ($module->get($fieldsType) as $key => $field) {
                        if (! $includeAdminOnly && ! empty($field['admin_only'])) {
                            continue;
                        }
                        if (! $includeDisabledModules && ! $checadorEnabled && str_starts_with((string) ($field['key'] ?? ''), 'checador_')) {
                            continue;
                        }
                        if ($field['key'] == 'time_zone') {
                            $field['data'] = config('timezones');
                        }
                        if ($field['key'] == 'whatsapp_bot_mode' && ! $flowsEnabled && isset($field['data']['flow'])) {
                            unset($field['data']['flow']);
                        }
                        if (! (isset($field['onlyin']) && $field['onlyin'] != config('settings.app_project_type'))) {
                            array_push($fields, $field);
                        }
                    }
                }
            }
        }

        foreach ($fields as &$field) {
            if (isset($configs[$field['key']])) {
                $field['value'] = $configs[$field['key']];
            } elseif (! isset($field['value'])) {
                $field['value'] = '';
            }

            if (in_array($field['key'], ['module_flows_enabled', 'module_campaigns_enabled', 'module_citas_enabled', 'module_checador_enabled'], true)) {
                $field['value'] = in_array(strtolower(trim((string) $field['value'])), ['1', 'true', 'yes', 'on'], true);
            }

            if ($field['key'] == 'whatsapp_bot_mode' && ! $flowsEnabled && ($field['value'] ?? '') === 'flow') {
                $field['value'] = 'none';
            }
        }
        unset($field);

        return $fields;
    }

    private function filterAllowedCustomConfigs(array $customInput, bool $includeAdminOnly = false): array
    {
        $allowedFields = $this->vendorFields([], 'vendor_fields', $includeAdminOnly, true);
        $allowedKeys = array_column($allowedFields, 'key');

        return array_intersect_key($customInput, array_flip($allowedKeys));
    }

    public function setMultipleConfig($repo, $request, $fields)
    {
        if ($request->has('custom')) {
            for ($i = 0; $i < count($fields); $i++) {
                if ($fields[$i]['ftype'] == 'image') {
                    if (isset($request->custom[$fields[$i]['key']])) {
                        $image = $this->saveImageVersions(
                            'uploads/companies/',
                            $request->custom[$fields[$i]['key']],
                            [
                                ['name' => 'large'],
                            ],
                            true
                        );
                        $repo->setConfig($fields[$i]['key'], $image);
                    }
                } else {
                    $repo->setConfig($fields[$i]['key'], $request->get('custom')[$fields[$i]['key']]);
                }
            }
        }
    }
}