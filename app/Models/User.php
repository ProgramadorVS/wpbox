<?php

namespace App\Models;

use Akaunting\Module\Facade as Module;
use App\Traits\HasConfig;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Session;
use Laravel\Cashier\Billable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Spatie\WelcomeNotification\ReceivesWelcomeNotification;

class User extends Authenticatable
{
    use Billable;
    use HasApiTokens;
    use HasConfig;
    use HasFactory;
    use HasProfilePhoto;
    use HasRoles;
    use Notifiable;
    use ReceivesWelcomeNotification;
    use TwoFactorAuthenticatable;

    public const AGENT_MENUS = [
        'contacts' => 'Contactos',
        'chat' => 'Chat',
        'citas' => 'Citas',
        'campaigns' => 'Campañas',
        'permisos' => 'Permisos y Vacaciones',
    ];

    public const DEFAULT_AGENT_MENUS = [
        'contacts',
        'chat',
        'citas',
    ];

    protected $modelName = "App\Models\User";

    protected $fillable = [
        'name',
        'email',
        'password',
        'company_id',
        'allowed_menus',
        'requiere_asistencia',
        'can_login',
        'requiere_aprobacion_permisos',
        'checador_pin',
        'numero_empleado',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
        'checador_pin',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'allowed_menus' => 'array',
        'requiere_asistencia' => 'boolean',
        'can_login' => 'boolean',
        'requiere_aprobacion_permisos' => 'boolean',
    ];

    protected $appends = [
        'profile_photo_url',
    ];

    public function company()
    {
        if ($this->hasRole('owner')) {
            return $this->hasOne(Company::class);
        } else {
            return $this->hasOne(Company::class, 'id', 'company_id');
        }
    }

    public function resolveCompanyId(): ?int
    {
        if ($this->hasRole('owner')) {
            $ownerCompanyId = $this->company?->id;
            if ($ownerCompanyId) {
                return (int) $ownerCompanyId;
            }
        }

        if (! empty($this->company_id)) {
            return (int) $this->company_id;
        }

        $sessionCompanyId = session('company_id');

        return $sessionCompanyId ? (int) $sessionCompanyId : null;
    }

    public function doctor()
    {
        return $this->hasOne(Doctor::class, 'user_id')->withoutGlobalScopes();
    }

    public function requiresPermissionApproval(): bool
    {
        if ($this->hasRole('owner') || $this->hasRole('admin')) {
            return false;
        }

        return (bool) ($this->requiere_aprobacion_permisos ?? true);
    }

    public function horarios()
    {
        return $this->hasMany(AgentHorario::class, 'user_id');
    }

    public function attendanceLogs()
    {
        return $this->hasMany(AttendanceLog::class, 'user_id');
    }

    public function attendanceExceptions()
    {
        return $this->hasMany(AttendanceException::class, 'user_id');
    }

    public function plan()
    {
        return $this->hasOne(\App\Models\Plans::class, 'id', 'plan_id');
    }

    public function mplanid()
    {
        return $this->plan_id ? $this->plan_id : intval(config('settings.free_pricing_id'));
    }

    public function getAllowedAgentMenus(): array
    {
        $allowedKeys = array_keys(self::AGENT_MENUS);
        $company = $this->company;

        if (! $company || ! $company->hasCampaignsEnabled()) {
            $allowedKeys = array_values(array_diff($allowedKeys, ['campaigns']));
        }

        if (! $company || ! $company->hasCitasEnabled()) {
            $allowedKeys = array_values(array_diff($allowedKeys, ['citas']));
        }

        if (! $company || ! $company->hasChecadorEnabled()) {
            $allowedKeys = array_values(array_diff($allowedKeys, ['permisos']));
        }

        if ($this->allowed_menus === null) {
            return array_values(array_intersect(self::DEFAULT_AGENT_MENUS, $allowedKeys));
        }

        return array_values(array_intersect($this->allowed_menus, $allowedKeys));
    }

    public function hasAgentMenuAccess(string $menuKey): bool
    {
        if ($menuKey === 'checador') {
            return (bool) ($this->company && $this->company->hasChecadorEnabled());
        }

        if ($menuKey === 'permisos' && (! $this->company || ! $this->company->hasChecadorEnabled())) {
            return false;
        }

        if ($menuKey === 'campaigns' && $this->company && ! $this->company->hasCampaignsEnabled()) {
            return false;
        }

        if ($menuKey === 'citas' && $this->company && ! $this->company->hasCitasEnabled()) {
            return false;
        }

        if (! $this->hasRole('staff')) {
            return true;
        }

        return in_array($menuKey, $this->getAllowedAgentMenus(), true);
    }

    private function applyDynamicMenuLabels(array $menus): array
    {
        $company = $this->company;
        if (! $company) {
            return $menus;
        }

        $respPluralRaw = (string) $company->getConfig('label_responsable_name_plural', 'Doctores');
        $respPlural = mb_convert_case(mb_strtolower(trim($respPluralRaw), 'UTF-8'), MB_CASE_TITLE, 'UTF-8');

        foreach ($menus as &$menu) {
            if (($menu['route'] ?? '') === 'doctores.index') {
                $menu['name'] = $respPlural;
            }

            if (! empty($menu['menus']) && is_array($menu['menus'])) {
                foreach ($menu['menus'] as &$sub) {
                    if (($sub['route'] ?? '') === 'doctores.index') {
                        $sub['name'] = $respPlural;
                    }
                }
                unset($sub);
            }
        }
        unset($menu);

        return $menus;
    }

    public function getExtraMenus()
    {
        $menus = [];
        if ($this->hasRole('admin')) {
            foreach (Module::all() as $key => $module) {
                if (is_array($module->get('adminmenus'))) {
                    foreach ($module->get('adminmenus') as $key => $menu) {
                        $menu['alias'] = $module->get('alias');
                        if (isset($menu['onlyin'])) {
                            if (config('app.'.$menu['onlyin'])) {
                                array_push($menus, $menu);
                            }
                        } else {
                            array_push($menus, $menu);
                        }
                    }
                }

                $availableApps = config('settings.apps_available', '');
                if ($availableApps != '') {
                    $availableApps = explode(',', $availableApps);
                    $menus = array_filter($menus, function ($menu) use ($availableApps) {
                        return in_array($menu['alias'], $availableApps);
                    });
                }
            }
        } elseif ($this->hasRole('client')) {
            $company = $this->company;
            $citasEnabled = $company ? $company->hasCitasEnabled() : false;

            foreach (Module::all() as $key => $module) {
                if (is_array($module->get('clientmenus'))) {
                    foreach ($module->get('clientmenus') as $key => $menu) {
                        if ((($menu['id'] ?? '') === 'citasMenu' || ($menu['route'] ?? '') === 'appointments.index') && ! $citasEnabled) {
                            continue;
                        }
                        if (isset($menu['onlyin'])) {
                            if (config('app.'.$menu['onlyin'])) {
                                array_push($menus, $menu);
                            }
                        } else {
                            array_push($menus, $menu);
                        }
                    }
                }
            }
        } elseif ($this->hasRole('owner')) {
            $company = auth()->user()->company;
            $allowedPluginsPerPlan = $company ? $company->getPlanAttribute()['allowedPluginsPerPlan'] : null;
            $flowsEnabled = $company ? $company->hasFlowsEnabled() : false;
            $campaignsEnabled = $company ? $company->hasCampaignsEnabled() : false;
            $citasEnabled = $company ? $company->hasCitasEnabled() : false;
            $checadorEnabled = $company ? $company->hasChecadorEnabled() : false;

            foreach (Module::all() as $key => $module) {
                if ($module->get('alias') === 'flowmaker' && ! $flowsEnabled) {
                    continue;
                }

                if (is_array($module->get('ownermenus')) && ($module->get('alwayson') || $allowedPluginsPerPlan == null || in_array($module->get('alias'), $allowedPluginsPerPlan))) {
                    foreach ($module->get('ownermenus') as $key => $menu) {
                        if (($menu['route'] ?? '') === 'flows.index' && ! $flowsEnabled) {
                            continue;
                        }
                        if ((($menu['id'] ?? '') === 'CampaignsMenu' || ($menu['route'] ?? '') === 'campaigns.index') && ! $campaignsEnabled) {
                            continue;
                        }
                        if ((($menu['id'] ?? '') === 'citasMenu' || ($menu['route'] ?? '') === 'appointments.index') && ! $citasEnabled) {
                            continue;
                        }
                        if ((($menu['id'] ?? '') === 'checadorMenu' || in_array(($menu['menu_key'] ?? ''), ['checador', 'permisos'], true)) && ! $checadorEnabled) {
                            continue;
                        }
                        if (isset($menu['onlyin'])) {
                            if (config('app.'.$menu['onlyin'])) {
                                array_push($menus, $menu);
                            }
                        } else {
                            array_push($menus, $menu);
                        }
                    }
                }
            }
        } elseif ($this->hasRole('staff')) {
            $allowedMenus = $this->getAllowedAgentMenus();
            $checadorEnabled = $this->company ? $this->company->hasChecadorEnabled() : false;

            foreach (Module::all() as $key => $module) {
                if (is_array($module->get('staffmenus'))) {
                    foreach ($module->get('staffmenus') as $key => $menu) {
                        if (($menu['menu_key'] ?? '') === 'checador') {
                            if ($checadorEnabled) {
                                array_push($menus, $menu);
                            }
                            continue;
                        }
                        if (($menu['menu_key'] ?? '') === 'permisos') {
                            if ($checadorEnabled && in_array('permisos', $allowedMenus, true)) {
                                array_push($menus, $menu);
                            }
                            continue;
                        }
                        if (isset($menu['menu_key'])) {
                            if (in_array($menu['menu_key'], $allowedMenus, true)) {
                                array_push($menus, $menu);
                            }
                        } else {
                            array_push($menus, $menu);
                        }
                    }
                }
            }
        }

        return $this->applyDynamicMenuLabels($menus);
    }

    public function setImpersonating($id)
    {
        Session::put('impersonate', $id);
    }

    public function stopImpersonating()
    {
        Session::forget('impersonate');
    }

    public function isImpersonating()
    {
        return Session::has('impersonate');
    }

    public function companies()
    {
        return $this->hasMany(Company::class);
    }
}