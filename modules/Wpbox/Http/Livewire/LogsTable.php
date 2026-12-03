<?php

namespace Modules\Wpbox\Http\Livewire;

use App\Models\Company;
use App\Models\Log;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class LogsTable extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $companyId = '';
    public $userId = '';
    public $activity = '';
    public $search = '';
    public $dateFrom = '';
    public $dateTo = '';

    public bool $isAdmin = false;
    public string $currentCompanyName = '';

    public function mount(): void
    {
        $user = auth()->user();
        $this->isAdmin = $user && $user->hasRole('admin');

        if (! $this->isAdmin) {
            $company = $user?->company;
            $this->companyId = $company ? (string) $company->id : '';
            $this->currentCompanyName = $company ? (string) $company->name : 'Sin compañía';
        }
    }

    public function updatingCompanyId(): void
    {
        $this->userId = '';
        $this->resetPage();
    }

    public function updatingUserId(): void
    {
        $this->resetPage();
    }

    public function updatingActivity(): void
    {
        $this->resetPage();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingDateFrom(): void
    {
        $this->resetPage();
    }

    public function updatingDateTo(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        if ($this->isAdmin) {
            $this->companyId = '';
        }
        $this->userId = '';
        $this->activity = '';
        $this->search = '';
        $this->dateFrom = '';
        $this->dateTo = '';
        $this->resetPage();
    }

    private function getCompanyUserIds(?int $companyId): array
    {
        if (! $companyId) {
            return [];
        }

        $company = Company::find($companyId);
        if (! $company) {
            return [];
        }

        return User::where(function ($q) use ($company) {
            $q->where('company_id', $company->id);
            if ($company->user_id) {
                $q->orWhere('id', $company->user_id);
            }
        })->pluck('id')->map(fn ($id) => (int) $id)->all();
    }

    public function render()
    {
        $companies = $this->isAdmin
            ? Company::orderBy('name')->get(['id', 'name'])
            : collect();

        $selectedCompanyId = $this->companyId !== '' ? (int) $this->companyId : null;
        $allowedUserIds = null;

        if (! $this->isAdmin) {
            $allowedUserIds = $this->getCompanyUserIds($selectedCompanyId);
        } elseif ($selectedCompanyId) {
            $allowedUserIds = $this->getCompanyUserIds($selectedCompanyId);
        }

        // Usuarios disponibles para el filtro
        $usersQuery = User::query()->orderBy('name');
        if ($allowedUserIds !== null) {
            if (empty($allowedUserIds)) {
                $usersQuery->whereRaw('1 = 0');
            } else {
                $usersQuery->whereIn('id', $allowedUserIds);
            }
        }
        $users = $usersQuery->get(['id', 'name', 'email']);

        // Consulta base de logs
        $query = Log::with(['user']);

        if ($allowedUserIds !== null) {
            if (empty($allowedUserIds)) {
                $query->whereRaw('1 = 0');
            } else {
                $query->whereIn('user_id', $allowedUserIds);
            }
        }

        // Actividades disponibles dentro del alcance de compañía
        $activities = (clone $query)
            ->select('actividad')
            ->whereNotNull('actividad')
            ->where('actividad', '!=', '')
            ->distinct()
            ->orderBy('actividad')
            ->pluck('actividad');

        if ($this->userId !== '') {
            $query->where('user_id', (int) $this->userId);
        }

        if ($this->activity !== '') {
            $query->where('actividad', $this->activity);
        }

        $search = trim((string) $this->search);
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('ip_address', 'like', '%'.$search.'%')
                    ->orWhere('actividad', 'like', '%'.$search.'%')
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', '%'.$search.'%')
                            ->orWhere('email', 'like', '%'.$search.'%');
                    });
            });
        }

        if ($this->dateFrom !== '') {
            $query->whereDate('last_activity', '>=', $this->dateFrom);
        }

        if ($this->dateTo !== '') {
            $query->whereDate('last_activity', '<=', $this->dateTo);
        }

        // KPIs del conjunto filtrado
        $uniqueUsers = (clone $query)->distinct('user_id')->count('user_id');
        $uniqueIps = (clone $query)
            ->whereNotNull('ip_address')
            ->where('ip_address', '!=', '')
            ->distinct('ip_address')
            ->count('ip_address');

        $logs = $query
            ->orderByDesc('last_activity')
            ->orderByDesc('id')
            ->paginate(config('settings.paginate', 20));

        // Mapa rápido de compañía por usuario para mostrar badge en vista Admin
        $companyNamesByUserId = [];
        if ($this->isAdmin) {
            $ownerCompanies = Company::pluck('name', 'user_id')->all();
            $companiesById = Company::pluck('name', 'id')->all();
            foreach ($logs as $log) {
                if ($log->user) {
                    $u = $log->user;
                    $companyNamesByUserId[$u->id] = $ownerCompanies[$u->id]
                        ?? ($u->company_id ? ($companiesById[$u->company_id] ?? 'Sin compañía') : 'Admin');
                }
            }
        }

        $hasActiveFilters = ($this->isAdmin && $this->companyId !== '')
            || $this->userId !== ''
            || $this->activity !== ''
            || $search !== ''
            || $this->dateFrom !== ''
            || $this->dateTo !== '';

        return view('wpbox::Livewire.logs.logs-table', [
            'logs' => $logs,
            'users' => $users,
            'companies' => $companies,
            'activities' => $activities,
            'uniqueUsers' => $uniqueUsers,
            'uniqueIps' => $uniqueIps,
            'companyNamesByUserId' => $companyNamesByUserId,
            'hasActiveFilters' => $hasActiveFilters,
        ]);
    }
}