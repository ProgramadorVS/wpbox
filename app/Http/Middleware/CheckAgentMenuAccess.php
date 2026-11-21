<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckAgentMenuAccess
{
    public function handle(Request $request, Closure $next, string $menuKey)
    {
        $user = auth()->user();

        if ($user && $user->hasRole('staff') && ! $user->hasAgentMenuAccess($menuKey)) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'status' => false,
                    'message' => 'No tienes permiso para acceder a este módulo.',
                ], 403);
            }

            abort(403, 'No tienes permiso para acceder a esta sección.');
        }

        return $next($request);
    }
}