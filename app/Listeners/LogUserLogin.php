<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\DB;

class LogUserLogin
{
    public function handle(Login $event): void
    {
        if (app()->runningInConsole() || ! $event->user) {
            return;
        }

        $request = request();
        if (! $request || $request->is('webhook/*', 'api/*', 'ejecutar-cola')) {
            return;
        }

        // No registrar como login real cuando el admin/owner está suplantando sesión
        if (session()->has('impersonate')) {
            return;
        }

        $ip = (string) $request->ip();
        $userId = (int) $event->user->id;

        // Evitar duplicados en ráfaga (mismo usuario e IP en los últimos 60 segundos)
        $alreadyLogged = DB::table('logs')
            ->where('user_id', $userId)
            ->where('ip_address', $ip)
            ->where('actividad', 'login')
            ->where('last_activity', '>=', now()->subSeconds(60))
            ->exists();

        if ($alreadyLogged) {
            return;
        }

        DB::table('logs')->insert([
            'user_id' => $userId,
            'ip_address' => $ip,
            'actividad' => 'login',
            'last_activity' => now(),
        ]);
    }
}