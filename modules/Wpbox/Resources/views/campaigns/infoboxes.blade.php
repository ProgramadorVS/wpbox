@if (! $item->is_bot && ! $item->is_api)
@php
    $sendTo = max(0, (int) ($item->send_to ?? 0));
    $sendingTo = max(0, (int) ($item->sending_to ?? 0));
    $sendedTo = max(0, (int) ($item->sended_to ?? 0));
    $deliveredTo = max(0, (int) ($item->delivered_to ?? 0));
    $readBy = max(0, (int) ($item->read_by ?? 0));
    $conError = max(0, (int) ($item->con_error ?? 0));
    $contestadoPor = max(0, (int) ($item->contestado_por ?? 0));

    $pctOf = function (int $val) use ($sendTo): string {
        if ($sendTo <= 0 || $val <= 0) {
            return '0%';
        }
        $calc = round(($val / $sendTo) * 100, 1);
        return rtrim(rtrim(number_format($calc, 1, '.', ''), '0'), '.') . '%';
    };

    $progressPct = $sendTo > 0
        ? min(100, round((($sendedTo + $deliveredTo + $readBy + $contestadoPor) / $sendTo) * 100))
        : 0;

    $respList = isset($responsesByCampaign[$item->id])
        ? collect($responsesByCampaign[$item->id])
        : \Modules\Wpbox\Models\Message::where('campaign_id', $item->id)
            ->whereNotNull('respuesta')
            ->where('respuesta', '!=', '')
            ->select('respuesta', \Illuminate\Support\Facades\DB::raw('COUNT(*) as total'))
            ->groupBy('respuesta')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($r) => ['respuesta' => $r->respuesta, 'total' => (int) $r->total]);

    $totalRespuestas = $respList->sum('total');
    $respRate = $sendTo > 0 && $totalRespuestas > 0
        ? rtrim(rtrim(number_format(round(($totalRespuestas / $sendTo) * 100, 1), 1, '.', ''), '0'), '.') . '%'
        : '0%';
@endphp

<style>
    .camp-info-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        height: 100%;
    }
    .camp-info-title {
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
        margin-bottom: 4px;
    }
    .camp-info-name {
        font-size: 1.02rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 10px;
        word-break: break-word;
    }
    .camp-group-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
        border-radius: 20px;
        padding: 2px 9px;
        font-size: 0.72rem;
        font-weight: 700;
        margin: 0 4px 4px 0;
    }
    .camp-metrics-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
        margin-top: 10px;
    }
    .camp-metric-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 7px 9px;
    }
    .camp-metric-label {
        font-size: 0.68rem;
        font-weight: 700;
        color: #475569;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .camp-metric-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        flex-shrink: 0;
    }
    .camp-metric-val {
        font-size: 0.9rem;
        font-weight: 800;
        color: #0f172a;
        margin-top: 2px;
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 4px;
    }
    .camp-metric-pct {
        font-size: 0.68rem;
        font-weight: 700;
        color: #64748b;
    }
    .camp-resp-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        color: #166534;
        border-radius: 20px;
        padding: 3px 10px;
        font-size: 0.74rem;
        font-weight: 700;
        margin: 0 4px 6px 0;
    }
    @media (max-width: 575.98px) {
        .camp-metrics-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
</style>

<div class="row mt-3">
    <!-- Card 1: Información de la campaña -->
    <div class="col-xl-4 col-md-6 mb-3 mb-xl-0">
        <div class="camp-info-card d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex align-items-start justify-content-between" style="gap: 10px;">
                    <div style="min-width: 0;">
                        <div class="camp-info-title">
                            {{ __('Campaña') }} · {{ $item->type->name ?? 'Sin tipo' }}
                        </div>
                        <div class="camp-info-name">{{ $item->name }}</div>
                    </div>
                    <span class="badge badge-light border text-dark flex-shrink-0">
                        <i class="bi bi-people mr-1"></i>{{ number_format($sendTo) }}
                    </span>
                </div>

                @if($item->grupos && $item->grupos->count())
                    <div class="mt-1 mb-2">
                        <div class="small text-muted font-weight-bold mb-1">{{ __('Grupos:') }}</div>
                        <div>
                            @foreach($item->grupos as $grp)
                                <span class="camp-group-pill">
                                    <i class="bi bi-collection"></i> {{ $grp->name }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="pt-2 mt-2" style="border-top: 1px solid #f1f5f9;">
                <div class="d-flex align-items-center justify-content-between small mb-1">
                    <span class="text-muted font-weight-bold">Avance de gestión</span>
                    <span class="font-weight-bold text-dark">{{ $progressPct }}%</span>
                </div>
                <div class="progress" style="height: 6px; border-radius: 999px; background: #e2e8f0;">
                    <div class="progress-bar" role="progressbar"
                         style="width: {{ $progressPct }}%; background: #00a884; border-radius: 999px;"
                         aria-valuenow="{{ $progressPct }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <div class="small text-muted mt-2">
                    <i class="bi bi-clock mr-1"></i>
                    @if ($item->timestamp_for_delivery > now())
                        {{ __('Programada para') }}: <strong>{{ $item->timestamp_for_delivery }}</strong>
                    @else
                        {{ __('Fecha') }}: <strong>{{ $item->timestamp_for_delivery ? $item->timestamp_for_delivery : $item->created_at }}</strong>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Card 2: Mensajes y Estados -->
    <div class="col-xl-4 col-md-6 mb-3 mb-xl-0">
        <div class="camp-info-card">
            <div class="d-flex align-items-center justify-content-between mb-1">
                <div class="camp-info-title mb-0">{{ __('Mensajes y Estados') }}</div>
                <span class="small text-muted font-weight-bold">Sobre {{ number_format($sendTo) }}</span>
            </div>

            <div class="camp-metrics-grid">
                <div class="camp-metric-box">
                    <div class="camp-metric-label">
                        <span class="camp-metric-dot" style="background: #f59e0b;"></span>{{ __('En cola') }}
                    </div>
                    <div class="camp-metric-val">
                        <span>{{ number_format($sendingTo) }}</span>
                        <span class="camp-metric-pct">{{ $pctOf($sendingTo) }}</span>
                    </div>
                </div>

                <div class="camp-metric-box">
                    <div class="camp-metric-label">
                        <span class="camp-metric-dot" style="background: #3b82f6;"></span>{{ __('Enviados') }}
                    </div>
                    <div class="camp-metric-val">
                        <span>{{ number_format($sendedTo) }}</span>
                        <span class="camp-metric-pct">{{ $pctOf($sendedTo) }}</span>
                    </div>
                </div>

                <div class="camp-metric-box">
                    <div class="camp-metric-label">
                        <span class="camp-metric-dot" style="background: #0ea5e9;"></span>{{ __('Entregados') }}
                    </div>
                    <div class="camp-metric-val">
                        <span>{{ number_format($deliveredTo) }}</span>
                        <span class="camp-metric-pct">{{ $pctOf($deliveredTo) }}</span>
                    </div>
                </div>

                <div class="camp-metric-box">
                    <div class="camp-metric-label">
                        <span class="camp-metric-dot" style="background: #10b981;"></span>{{ __('Leídos') }}
                    </div>
                    <div class="camp-metric-val">
                        <span>{{ number_format($readBy) }}</span>
                        <span class="camp-metric-pct">{{ $pctOf($readBy) }}</span>
                    </div>
                </div>

                <div class="camp-metric-box">
                    <div class="camp-metric-label">
                        <span class="camp-metric-dot" style="background: #8b5cf6;"></span>{{ __('Contestados') }}
                    </div>
                    <div class="camp-metric-val">
                        <span>{{ number_format($contestadoPor) }}</span>
                        <span class="camp-metric-pct">{{ $pctOf($contestadoPor) }}</span>
                    </div>
                </div>

                <div class="camp-metric-box">
                    <div class="camp-metric-label">
                        <span class="camp-metric-dot" style="background: #ef4444;"></span>{{ __('Errores') }}
                    </div>
                    <div class="camp-metric-val">
                        <span>{{ number_format($conError) }}</span>
                        <span class="camp-metric-pct">{{ $pctOf($conError) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 3: Respuestas registradas -->
    <div class="col-xl-4 col-md-12">
        <div class="camp-info-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="camp-info-title mb-0">{{ __('Respuestas') }}</div>
                <span class="badge badge-success">{{ $respRate }} tasa</span>
            </div>

            <div class="d-flex align-items-baseline mb-3" style="gap: 8px;">
                <span style="font-size: 1.5rem; font-weight: 800; color: #0f172a;">{{ number_format($totalRespuestas) }}</span>
                <span class="small text-muted font-weight-bold">{{ __('Respuestas registradas') }}</span>
            </div>

            <div>
                @forelse($respList as $respuesta)
                    <span class="camp-resp-pill">
                        <span>{{ $respuesta['respuesta'] }}</span>
                        <strong>{{ number_format($respuesta['total']) }}</strong>
                    </span>
                @empty
                    <span class="small text-muted">{{ __('Sin respuestas registradas') }}</span>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endif