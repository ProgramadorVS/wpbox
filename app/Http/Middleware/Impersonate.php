<?php

namespace App\Http\Middleware;

use App\Models\Company;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Impersonate
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->has('impersonate')) {
            Auth::onceUsingId($request->session()->get('impersonate'));
        }

        if (Auth::check()) {
            $user = Auth::user();
            if (! $user->hasRole('admin')) {
                $company = $user->company;
                if (! $company && $request->session()->has('company_id')) {
                    $company = Company::find($request->session()->get('company_id'));
                }

                if ($company) {
                    config(['settings.paginate' => $company->getPaginateCount()]);
                }
            }
        }

        return $next($request);
    }
}