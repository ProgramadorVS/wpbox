<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckAgentMenuAccess
{
    public function handle(Request $request, Closure $next, string $menuKey)
    {
        $user = auth()->user();

        if ($user && ! $user->hasRole('admin')) {
            // Permitir crear/guardar mensajes simples de citas cuando el módulo Citas está activo aunque Campañas esté apagado
            if (
                $menuKey === 'campaigns'
                && ($request->query('type') === 'simple' || $request->input('type') === 'simple' || $request->boolean('is_simple'))
                && $user->hasAgentMenuAccess('citas')
            ) {
                return $next($request);
            }

            if (! $user->hasAgentMenuAccess($menuKey)) {
                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json([
                        'status' => false,
                        'message' => 'No tienes permiso para acceder a este módulo.',
                    ], 403);
                }

                abort(403, 'No tienes permiso para acceder a esta sección.');
            }
        }

        return $next($request);
    }
}