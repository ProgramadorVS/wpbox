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

    @media (max-width: 767.98px) {
        .camp-modal-dialog {
            padding: 18px;
            margin: 10px auto;
        }
    }
</style>
@endsection

@section('cardbody')
<div class="camp-shell-card">
    <div class="p-3 p-md-4">
        <!-- Chips Resumen Operativo -->
        <div class="camp-kpi-bar">
            <span class="camp-kpi-chip limit">
                <i class="bi bi-speedometer2"></i>
                Límite diario: {{ number_format((int) ($companyLabels['total_mensajes_dia'] ?? 200)) }} mensajes
            </span>
            @if(! auth()->user()->hasRole('staff'))
                <span class="camp-kpi-chip yesterday">
                    <i class="bi bi-calendar-minus"></i>
                    Ayer ({{ $setup['fecha_ayer'] }}): {{ number_format((int) ($setup['totales']['ayer'] ?? 0)) }}
                </span>
                <span class="camp-kpi-chip today">
                    <i class="bi bi-calendar-check"></i>
                    Hoy ({{ $setup['fecha_hoy'] }}): {{ number_format((int) ($setup['totales']['hoy_mandados'] ?? 0)) }} mandados
                </span>
            @endif
        </div>

        <!-- Modal Límites Diarios -->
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

        @if(! auth()->user()->hasRole('staff'))
            <div class="row align-items-stretch">
                <!-- Día anterior -->
                <div class="col-lg-4 col-md-6 col-12 mb-3 mb-lg-0">
                    <div class="camp-hour-box">
                        <div class="camp-hour-header">
                            <span><i class="bi bi-calendar2-week mr-1 text-muted"></i> Ayer · {{ $setup['fecha_ayer'] }}</span>
                            <span class="badge badge-light border text-dark">{{ number_format((int) ($setup['totales']['ayer'] ?? 0)) }}</span>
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
                                        <td>{{ number_format((int) ($setup['totales']['ayer'] ?? 0)) }}</td>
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
                            <span class="badge badge-success">{{ number_format((int) ($setup['totales']['hoy_mandados'] ?? 0)) }}</span>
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
                                        <td>{{ number_format((int) ($setup['totales']['hoy_mandados'] ?? 0)) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Acciones operativas -->
                <div class="col-lg-4 col-md-12 col-12">
                    <div class="camp-hour-box p-3 d-flex flex-column justify-content-center" style="background: #f8fafc; gap: 12px;">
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

@livewire('campaigns-live-index')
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