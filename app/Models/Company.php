<?php

namespace App\Models;

use App\Traits\HasConfig;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends MyModel
{
    use HasConfig;
    use HasFactory;
    use SoftDeletes;

    protected $modelName = "App\Models\Company";

    protected $guarded = [];

    protected $imagePath = '/uploads/companies/';

    /**
     * Get the user that owns the company.
     */
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function getAliasAttribute()
    {
        return $this->subdomain;
    }

    public function hasFlowsEnabled(): bool
    {
        $val = $this->getConfig('module_flows_enabled', '0');

        return in_array(strtolower(trim((string) $val)), ['1', 'true', 'yes', 'on'], true);
    }

    public function hasCampaignsEnabled(): bool
    {
        $val = $this->getConfig('module_campaigns_enabled', '0');

        return in_array(strtolower(trim((string) $val)), ['1', 'true', 'yes', 'on'], true);
    }

    public function hasCitasEnabled(): bool
    {
        $val = $this->getConfig('module_citas_enabled', '0');

        return in_array(strtolower(trim((string) $val)), ['1', 'true', 'yes', 'on'], true);
    }



public function hasChecadorEnabled(): bool
    {
        $val = $this->getConfig('module_checador_enabled', '0');

        return in_array(strtolower(trim((string) $val)), ['1', 'true', 'yes', 'on'], true);
    }

    public function getChecadorSettings(): array
    {
        return [
            'minutos_antes' => max(0, min(240, (int) $this->getConfig('checador_minutos_antes', 30))),
            'tolerancia_retardo' => max(0, min(120, (int) $this->getConfig('checador_tolerancia_retardo', 10))),
            'minutos_despues_salida' => max(15, min(360, (int) $this->getConfig('checador_minutos_despues_salida', 120))),
            'bloqueo_doble_min' => max(1, min(60, (int) $this->getConfig('checador_bloqueo_doble_min', 5))),
        ];
    }



    public function getPaginateCount(): int
    {
        $val = (int) $this->getConfig('company_paginate', 20);
        if ($val < 5) {
            return 20;
        }

        return min($val, 200);
    }

    public function getGiroKey(): string
    {
        $giro = (string) $this->getConfig('company_giro', '');
        if (in_array($giro, ['medico', 'negocios'], true)) {
            return $giro;
        }

        $respSing = mb_strtoupper((string) $this->getConfig('label_responsable_name_singular', 'DOCTOR'), 'UTF-8');

        return str_contains($respSing, 'RESPONSABLE') ? 'negocios' : 'medico';
    }

    public function getGiroInfo(): array
    {
        if ($this->getGiroKey() === 'negocios') {
            return [
                'key' => 'negocios',
                'label' => 'Negocios',
                'full_label' => 'Negocios / Servicios (Responsables y Clientes)',
                'icon' => 'bi-briefcase-fill',
                'class' => 'giro-neg',
            ];
        }

        return [
            'key' => 'medico',
            'label' => 'Médico',
            'full_label' => 'Clínica / Médico (Doctores y Pacientes)',
            'icon' => 'bi-heart-pulse-fill',
            'class' => 'giro-med',
        ];
    }

    public function getPlanAttribute()
    {
        $planInfo = [
            'plan' => null,
            'canMakeNewOrder' => false,
            'canAddNewItems' => false,
            'itemsMessage' => '',
            'itemsAlertType' => 'success',
            'ordersMessage' => '',
            'ordersAlertType' => 'success',
        ];

        $currentPlan = Plans::withTrashed()->find($this->user->mplanid());
        if ($currentPlan == null) {
            $currentPlan = new Plans();
            $currentPlan->name = __('No plan found');
            $currentPlan->price = 0;
            $currentPlan->limit_items = 0;
            $currentPlan->enable_ordering = 1;
            $currentPlan->limit_orders = 0;
            $currentPlan->period = 1;
        }
        $planInfo['plan'] = $currentPlan->toArray();

        $planInfo['ordersMessage'] = $currentPlan->name.' - '.rtrim(money($currentPlan['price'], config('settings.cashier_currency'), config('settings.do_convertion', true))->format(), '.00').'/'.($currentPlan['period'] == 1 ? __('m') : __('y'));
        $planInfo['itemsMessage'] = $currentPlan->features;

        $plugins = $currentPlan->getConfig('plugins', null);

        if ($plugins) {
            $planInfo['allowedPluginsPerPlan'] = json_decode($plugins, false);
        } else {
            $planInfo['allowedPluginsPerPlan'] = null;
        }

        return $planInfo;
    }

    public function getLinkAttribute()
    {
        if (config('settings.wildcard_domain_ready')) {
            return str_replace('://', '://'.$this->subdomain.'.', config('app.url', ''));
        } else {
            return route('vendor', $this->subdomain);
        }
    }

    public function getLogomAttribute()
    {
        return $this->getImage($this->logo, config('global.company_details_image'));
    }

    public function getLogowideAttribute()
    {
        return $this->getImage($this->getConfig('resto_wide_logo', null), '/default/company_wide.png', '_original.png');
    }

    public function getLogowidedarkAttribute()
    {
        return $this->getImage($this->getConfig('resto_wide_logo_dark', null), '/default/company_wide_dark.png', '_original.png');
    }

    public function getIconAttribute()
    {
        return $this->getImage($this->logo, str_replace('_large.jpg', '_thumbnail.jpg', config('global.company_details_image')), '_thumbnail.jpg');
    }

    public function getCovermAttribute()
    {
        return $this->getImage($this->cover, config('global.company_details_cover_image'), '_cover.jpg');
    }

    public function getGeminiFullPrompt(): string
    {
        $configs = $this->getAllConfigs();
        $basePrompt = trim((string) ($configs['gemini_system_prompt'] ?? ''));
        $clinicInfo = trim((string) ($configs['gemini_clinic_info'] ?? ''));

        $clinicBlock = $clinicInfo !== ''
            ? "INFORMACIÓN DE LA CLÍNICA:\n".$clinicInfo
            : '';

        if (str_contains($basePrompt, '{{INFO_CLINICA}}')) {
            return trim(str_replace('{{INFO_CLINICA}}', $clinicBlock, $basePrompt));
        }

        if ($clinicBlock !== '') {
            return trim($basePrompt."\n\n".$clinicBlock);
        }

        return $basePrompt;
    }

    public function staff(): HasMany
    {
        return $this->hasMany(\App\Models\User::class, 'company_id', 'id')->role('staff');
    }

    public function users(): HasMany
    {
        return $this->hasMany(\App\Models\User::class, 'company_id', 'id');
    }
}