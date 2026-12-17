<?php

namespace App\Http\Controllers;

use App\Events\AiHandoffAlertEvent;
use App\Models\AiHandoffAlert;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AiHandoffAlertController extends Controller
{
    private function resolveActiveCompanyId(): ?int
    {
        $user = Auth::user();
        if (! $user) {
            return null;
        }

        if (session()->has('company_id')) {
            return (int) session('company_id');
        }

        if (! empty($user->company_id)) {
            return (int) $user->company_id;
        }

        if ($user->company) {
            return (int) $user->company->id;
        }

        return null;
    }

    public function pending(Request $request): JsonResponse
    {
        $companyId =$this->resolveActiveCompanyId();
        if (! $companyId) {
            return response()->json(['status' => true, 'alerts' => []]);
        }

        $alerts = AiHandoffAlert::where('company_id',$companyId)
            ->where('status', 'pending')
            ->where('created_at', '>=', now()->subHours(12))
            ->orderByDesc('id')
            ->limit(10)
            ->get()
            ->map(fn (AiHandoffAlert $a) =>$a->toFrontendArray())
            ->values();

        return response()->json([
            'status' => true,
            'alerts' => $alerts,
        ]);
    }

    public function attend(Request $request, int$alertId): JsonResponse
    {
        $companyId = $this->resolveActiveCompanyId();$user = Auth::user();

        if (! $companyId \vert{}\vert{} !$user) {
            return response()->json(['status' => false, 'message' => 'Sin autorización.'], 403);
        }

        $alert = AiHandoffAlert::where('company_id', $companyId)->find($alertId);
        if (! $alert) {
            return response()->json(['status' => false, 'message' => 'Alerta no encontrada.'], 404);
        }

        $alreadyAttended =$alert->status === 'attended';

        if (! $alreadyAttended) {$now = now();
            AiHandoffAlert::where('company_id', $companyId)
                ->where('phone_normalized', $alert->phone_normalized)
                ->where('status', 'pending')
                ->update([
                    'status' => 'attended',
                    'attended_by_user_id' => (int) $user->id,
                    'attended_by_name' => (string) $user->name,
                    'attended_at' => $now,
                ]);

            $alert->refresh();

            try {
                event(new AiHandoffAlertEvent($companyId, 'attended',$alert));
            } catch (\Throwable $e) {
                // No bloquear redirección si Pusher falla
            }
        }

        return response()->json([
            'status' => true,
            'already_attended' => $alreadyAttended,
            'attended_by_name' => (string) ($alert->attended_by_name ?? $user->name),
            'chat_url' => route('chat.index', ['contact_id' => $alert->contact_id]),
        ]);
    }
}