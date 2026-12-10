@extends('general.index', $setup)

@section('head')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    .camp-shell-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        margin-bottom: 18px;
    }

    /* En PC el acordeón operativo es transparente y siempre abierto */
    .camp-ops-acc {
        border: none;
        border-radius: 0;
        background: transparent;
        overflow: visible;
    }

    .camp-ops-acc > .mapp-acc-trigger {
        display: none;
    }

    .camp-ops-acc > .mapp-acc-panel {
        display: block;
        padding: 0;
        border-top: none;
        background: transparent;
    }

    .camp-kpi-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 16px;
    }

    .camp-kpi-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.78rem;
        font-weight: 700;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #334155;
        max-width: 100%;
    }

    .camp-kpi-chip.limit {
        background: #eff6ff;
        border-color: #bfdbfe;
        color: #1e3a8a;
    }

    .camp-kpi-chip.yesterday {
        background: #f8fafc;
        border-color: #cbd5e1;
        color: #0f172a;
    }

    .camp-kpi-chip.today {
        background: #ecfdf5;
        border-color: #a7f3d0;
        color: #065f46;
    }

    .camp-action-btn-primary {
        background: linear-gradient(135deg, #00a884 0%, #059669 100%);
        border: 1px solid #00a884;
        color: #ffffff !important;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.84rem;
        padding: 9px 16px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.16s ease;
        max-width: 100%;
        white-space: normal;
        text-align: center;
    }

    .camp-action-btn-primary:hover {
        filter: brightness(0.96);
        transform: translateY(-1px);
    }

    .camp-action-btn-secondary {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #0f172a !important;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.84rem;
        padding: 9px 16px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.16s ease;
        max-width: 100%;
        white-space: normal;
        text-align: center;
    }

    .camp-action-btn-secondary:hover {
        border-color: #00a884;
        color: #00a884 !important;
        transform: translateY(-1px);
    }

    .camp-hour-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        height: 100%;
    }

    .camp-hour-header {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 10px 14px;
        font-size: 0.8rem;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .camp-hour-table {
        width: 100%;
        margin-bottom: 0;
        border-collapse: collapse;
    }

    .camp-hour-table thead th {
        background: #ffffff;
        color: #64748b;
        font-size: 0.7rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 8px 12px;
        border-bottom: 1px solid #e2e8f0;
    }

    .camp-hour-table tbody td {
        padding: 7px 12px;
        font-size: 0.8rem;
        color: #1e293b;
        border-bottom: 1px solid #f1f5f9;
    }

    .camp-hour-table tbody tr.total-row td {
        background: #f8fafc;
        font-weight: 800;
        color: #0f172a;
        border-top: 1px solid #cbd5e1;
        border-bottom: none;
    }

    /* Modal de Límites Diarios */
    .camp-modal-backdrop {
        display: none;
        position: fixed;
        z-index: 1060;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(2px);
        overflow-y: auto;
        padding: 24px 12px;
    }

    .camp-modal-dialog {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        margin: 24px auto;
        padding: 24px;
        border-radius: 16px;
        width: 100%;
        max-width: 720px;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.22);
        position: relative;
        max-height: calc(100vh - 72px);
        overflow-y: auto;
    }

    .camp-modal-close {
        position: absolute;
        top: 14px;
        right: 18px;
        width: 34px;
        height: 34px;
        border-radius: 9px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #334155;
        font-size: 1.25rem;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .camp-modal-close:hover {
        background: #fef2f2;
        border-color: #fecaca;
        color: #dc2626;
    }

    .loading-modal {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(255, 255, 255, 0.65);
        backdrop-filter: blur(1.5px);
        z-index: 1050;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        gap: 10px;
        color: #0f172a;
        font-weight: 700;
        font-size: 0.95rem;
    }

    .loading-modal img {
        width: 72px;
        height: 72px;
    }

    /* =========================================================
       EXPERIENCIA APP NATIVA EN MÓVIL (< 768px) — PC INTACTO
       ========================================================= */
    @media (max-width: 767.98px) {
        /* Evitar que el botón "Nueva campaña" del card-header se salga de la pantalla */
        body.mapp-edge .main-content .card > .card-header .row {
            margin-left: 0 !important;
            margin-right: 0 !important;
            align-items: center !important;
            gap: 8px;
        }
        body.mapp-edge .main-content .card > .card-header [class*="col-"] {
            padding-left: 0 !important;
            padding-right: 0 !important;
            flex: 0 1 auto !important;
            max-width: 100% !important;
            width: auto !important;
        }
        body.mapp-edge .main-content .card > .card-header .text-right {
            margin-left: auto !important;
            text-align: right !important;
        }
        body.mapp-edge .main-content .card > .card-header h3 {
            font-size: 0.96rem !important;
            font-weight: 800 !important;
            margin: 0 !important;
        }
        body.mapp-edge .main-content .card > .card-header .btn {
            font-size: 0.74rem !important;
            padding: 6px 10px !important;
            border-radius: 9px !important;
            white-space: nowrap !important;
            max-width: 100% !important;
        }

        /* Bloque superior sin tarjeta anidada + Acordeón operativo */
        .camp-shell-card {
            border: none;
            border-bottom: 1px solid #e2e8f0;
            border-radius: 0;
            box-shadow: none;
            margin-bottom: 0;
            background: #ffffff;
        }
        .camp-shell-inner {
            padding: 10px 12px !important;
        }

        .camp-ops-acc {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #ffffff;
            overflow: hidden;
        }
        .camp-ops-acc > .mapp-acc-trigger {
            display: flex;
            padding: 9px 12px;
            font-size: 0.75rem;
            background: #f8fafc;
        }
        .camp-ops-acc > .mapp-acc-panel {
            display: none;
            padding: 10px;
            border-top: 1px solid #e2e8f0;
            background: #ffffff;
        }
        .camp-ops-acc.is-open > .mapp-acc-panel {
            display: block;
        }
        .camp-ops-pill {
            display: inline-block;
            padding: 1px 7px;
            border-radius: 999px;
            font-size: 0.68rem;
            font-weight: 800;
            margin-left: 4px;
        }

        .camp-kpi-bar {
            margin-bottom: 10px;
            gap: 6px;
        }
        .camp-kpi-chip {
            font-size: 0.72rem;
            padding: 5px 10px;
        }
        .camp-hour-box {
            border-radius: 10px;
        }
        .camp-action-btn-primary,
        .camp-action-btn-secondary {
            font-size: 0.8rem;
            padding: 9px 12px;
        }

        /* Modal Límites Diarios como Bottom Sheet en móvil */
        .camp-modal-backdrop {
            padding: 0;
        }
        .camp-modal-dialog {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            margin: 0;
            max-width: 100%;
            max-height: 88dvh;
            border-radius: 20px 20px 0 0;
            padding: 18px 14px 20px 14px;
        }
    }
</style>
@endsection

@section('cardbody')
@php
    $limiteDia = (int) ($companyLabels['total_mensajes_dia'] ?? 200);
    $hoyMandados = (int) ($setup['totales']['hoy_mandados'] ?? 0);
    $ayerMandados = (int) ($setup['totales']['ayer'] ?? 0);
@endphp

<!-- Modal Límites Diarios (fuera del acordeón para abrir siempre) -->
<div id="LimitsModal" class="camp-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="limitsModalTitle">
    <div class="camp-modal-dialog">
        <button type="button" class="camp-modal-close" id="closeLimitsModal" aria-label="Cerrar">&times;</button>
        <div class="pr-4 mb-3 pb-2" style="border-bottom: 1px solid #e2e8f0;">
            <h4 id="limitsModalTitle" class="mb-0" style="font-weight: 800; color: #0f172a;">
                <i class="bi bi-speedometer2 mr-2" style="color: #00a884;"></i>Límites Diarios de Envío
            </h4>
        </div>
        <livewire:message-daily-limits-modal />
    </div>
</div>

<!-- Panel Operativo: En PC abierto completo | En Móvil acordeón compacto -->
<div class="camp-shell-card">
    <div class="p-3 p-md-4 camp-shell-inner">
        <div class="mapp-acc camp-ops-acc">
            <button type="button" class="mapp-acc-trigger" data-mapp-acc-toggle aria-expanded="false">
                <span class="d-inline-flex align-items-center flex-wrap" style="gap: 4px;">
                    <i class="bi bi-speedometer2 mr-1" style="color: #00a884; font-size: 0.9rem;"></i>
                    <span>Cupos y Envíos</span>
                    <span class="camp-ops-pill" style="background: #eff6ff; color: #1e3a8a;">Lím: {{ number_format($limiteDia) }}</span>
                    @if(! auth()->user()->hasRole('staff'))
                        <span class="camp-ops-pill" style="background: #ecfdf5; color: #065f46;">Hoy: {{ number_format($hoyMandados) }}</span>
                    @endif
                </span>
                <span class="mapp-acc-chevron">
                    <i class="bi bi-chevron-down"></i>
                </span>
            </button>

            <div class="mapp-acc-panel">
                <!-- Chips Resumen Operativo -->
                <div class="camp-kpi-bar">
                    <span class="camp-kpi-chip limit">
                        <i class="bi bi-speedometer2"></i>
                        Límite diario: {{ number_format($limiteDia) }} mensajes
                    </span>
                    @if(! auth()->user()->hasRole('staff'))
                        <span class="camp-kpi-chip yesterday">
                            <i class="bi bi-calendar-minus"></i>
                            Ayer ({{ $setup['fecha_ayer'] }}): {{ number_format($ayerMandados) }}
                        </span>
                        <span class="camp-kpi-chip today">
                            <i class="bi bi-calendar-check"></i>
                            Hoy ({{ $setup['fecha_hoy'] }}): {{ number_format($hoyMandados) }} mandados
                        </span>
                    @endif
                </div>

                @if(! auth()->user()->hasRole('staff'))
                    <div class="row align-items-stretch">
                        <!-- Día anterior -->
                        <div class="col-lg-4 col-md-6 col-12 mb-3 mb-lg-0">
                            <div class="camp-hour-box">
                                <div class="camp-hour-header">
                                    <span><i class="bi bi-calendar2-week mr-1 text-muted"></i> Ayer · {{ $setup['fecha_ayer'] }}</span>
                                    <span class="badge badge-light border text-dark">{{ number_format($ayerMandados) }}</span>
                                </div>
                                <div class="table-responsive" style="max-height: 220px; overflow-y: auto;">
                                    <table class="camp-hour-table text-center">
                                        <thead>
                                            <tr>
                                                <th>Hora</th>
                                                <th>Mandados</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($setup['tablaHorasAyer'] as $fila)
                                                <tr>
                                                    <td>{{ str_pad($fila['hora'], 2, '0', STR_PAD_LEFT) }}:00</td>
                                                    <td>{{ number_format((int) $fila['cantidad']) }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="2" class="text-muted py-3">Sin envíos registrados ayer</td>
                                                </tr>
                                            @endforelse
                                            <tr class="total-row">
                                                <td>Total</td>
                                                <td>{{ number_format($ayerMandados) }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Día actual -->
                        <div class="col-lg-4 col-md-6 col-12 mb-3 mb-lg-0">
                            <div class="camp-hour-box">
                                <div class="camp-hour-header">
                                    <span><i class="bi bi-calendar2-check mr-1 text-success"></i> Hoy · {{ $setup['fecha_hoy'] }}</span>
                                    <span class="badge badge-success">{{ number_format($hoyMandados) }}</span>
                                </div>
                                <div class="table-responsive" style="max-height: 220px; overflow-y: auto;">
                                    <table class="camp-hour-table text-center">
                                        <thead>
                                            <tr>
                                                <th>Hora</th>
                                                <th>Mandados</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($setup['tablaHorasHoy'] as $fila)
                                                <tr>
                                                    <td>{{ str_pad($fila['hora'], 2, '0', STR_PAD_LEFT) }}:00</td>
                                                    <td>{{ number_format((int) $fila['cantidad']) }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="2" class="text-muted py-3">Sin envíos registrados hoy</td>
                                                </tr>
                                            @endforelse
                                            <tr class="total-row">
                                                <td>Total</td>
                                                <td>{{ number_format($hoyMandados) }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Acciones operativas -->
                        <div class="col-lg-4 col-md-12 col-12">
                            <div class="camp-hour-box p-3 d-flex flex-column justify-content-center" style="background: #f8fafc; gap: 10px;">
                                <div class="small text-muted font-weight-bold mb-1">
                                    <i class="bi bi-lightning-charge-fill text-warning mr-1"></i>Control de Cola y Cupos
                                </div>
                                <button
                                    onclick="Livewire.dispatch('openLimitsModal')"
                                    type="button"
                                    class="camp-action-btn-secondary w-100">
                                    <i class="bi bi-bar-chart-fill text-primary"></i> Ver Límites Diarios
                                </button>
                                <button
                                    type="button"
                                    class="camp-action-btn-primary w-100"
                                    onclick="confirmSend()">
                                    <i class="bi bi-send-check"></i> Enviar Mensajes Pendientes
                                </button>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@livewire('campaigns-live-index')

<script>
    document.body.classList.add('mapp-edge');
</script>
@endsection

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var limitsModal = document.getElementById('LimitsModal');
        var closeLimitsBtn = document.getElementById('closeLimitsModal');

        Livewire.on('openLimitsModal', function () {
            if (limitsModal) {
                limitsModal.style.display = 'block';
            }
        });

        if (closeLimitsBtn && limitsModal) {
            closeLimitsBtn.onclick = function () {
                limitsModal.style.display = 'none';
            };
        }

        window.addEventListener('click', function (event) {
            if (limitsModal && event.target === limitsModal) {
                limitsModal.style.display = 'none';
            }
        });
    });

    function confirmSend() {
        Swal.fire({
            title: '¿Estás seguro?',
            text: "Se enviarán todos los mensajes pendientes programados",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#00a884',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Sí, enviar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                var w = 520;
                var h = 420;
                var left = (screen.width / 2) - (w / 2);
                var top = (screen.height / 2) - (h / 2);
                window.open(
                    '{{ route('wpbox.sendscheduled') }}',
                    'popup',
                    'width=' + w + ',height=' + h + ',top=' + top + ',left=' + left + ',scrollbars=yes,resizable=yes'
                );
            }
        });
    }
</script>
@endpush