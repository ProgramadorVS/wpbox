<?php

namespace Modules\Dashboard\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Plans;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->hasRole(['admin'])) {
            return $this->asAdmin();
        } else {
            return null;
        }
    }

    public function asAdmin()
    {
        $startOfMonth = Carbon::now()->startOfMonth();

        // Conteo de compañías
        $totalCompanies = Company::count();
        $activeCompanies = Company::where('active', 1)->count();
        $inactiveCompanies = Company::where('active', 0)->count();
        $companiesThisMonth = Company::where('created_at', '>=', $startOfMonth)->count();

        // Últimas compañías con su usuario propietario
        $clients = Company::with('user')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Conteos de usuarios, contactos y mensajes por compañía (sin CompanyScope)
        $companyIds = $clients->pluck('id')->toArray();

        $usersByCompany = !empty($companyIds)
            ? DB::table('users')
                ->select('company_id', DB::raw('COUNT(*) as total'))
                ->whereIn('company_id', $companyIds)
                ->groupBy('company_id')
                ->pluck('total', 'company_id')
                ->toArray()
            : [];

        $contactsByCompany = !empty($companyIds)
            ? DB::table('contacts')
                ->select('company_id', DB::raw('COUNT(*) as total'))
                ->whereIn('company_id', $companyIds)
                ->groupBy('company_id')
                ->pluck('total', 'company_id')
                ->toArray()
            : [];

        $messagesByCompany = !empty($companyIds)
            ? DB::table('messages')
                ->select('company_id', DB::raw('COUNT(*) as total'))
                ->whereIn('company_id', $companyIds)
                ->where(function ($q) {
                    $q->whereNull('is_note')->orWhere('is_note', 0);
                })
                ->groupBy('company_id')
                ->pluck('total', 'company_id')
                ->toArray()
            : [];

        foreach ($clients as $client) {
            $usersCount = (int) ($usersByCompany[$client->id] ?? 0);
            if ($usersCount === 0 && !empty($client->user_id)) {
                $usersCount = 1;
            }
            $client->users_count = $usersCount;
            $client->contacts_count = (int) ($contactsByCompany[$client->id] ?? 0);
            $client->messages_count = (int) ($messagesByCompany[$client->id] ?? 0);
        }

        return [
            'total_companies' => $totalCompanies,
            'active_companies' => $activeCompanies,
            'inactive_companies' => $inactiveCompanies,
            'companies_this_month' => $companiesThisMonth,
            'clients' => $clients,
            'plans' => Plans::pluck('name', 'id')->toArray(),
        ];
    }
}