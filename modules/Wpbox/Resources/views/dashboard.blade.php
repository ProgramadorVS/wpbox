@hasrole(['owner','staff','client'])
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    .wp-quick-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 16px;
        margin-bottom: 22px;
    }
    .wp-quick-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 16px;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 700;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #1e293b !important;
        text-decoration: none !important;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        transition: all 0.15s ease;
    }
    .wp-quick-btn:hover {
        transform: translateY(-1px);
        border-color: #00a884;
        color: #00a884 !important;
    }
    .wp-quick-btn.primary {
        background: #00a884;
        border-color: #00a884;
        color: #ffffff !important;
    }
    .wp-quick-btn.primary:hover {
        background: #008f6f;
        color: #ffffff !important;
    }

    .wp-kpi-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 18px 20px;
        height: 100%;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .wp-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }
    .wp-kpi-label {
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
        margin-bottom: 4px;
    }
    .wp-kpi-value {
        font-size: 1.55rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
    }
    .wp-kpi-sub {
        font-size: 0.78rem;
        color: #64748b;
        margin-top: 10px;
    }

    .wp-chart-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        height: 100%;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
    }
    .wp-chart-title {
        font-size: 1rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 2px;
    }
    .wp-chart-sub {
        font-size: 0.78rem;
        color: #64748b;
        margin-bottom: 16px;
    }
</style>

@php
    $botMode = $wpbox['bot_mode'] ?? [
        'label' => 'Respuestas Automáticas',
        'desc' => '',
        'color' => '#059669',
        'bg' => '#ecfdf5',
        'icon' => 'bi-robot',
    ];
    $isOwner = auth()->user()->hasRole('owner');
    $origenData = $wpbox['chart_origen'] ?? ['consultorio' => 0, 'gemini' => 0];
    $origenTotal = (int) ($origenData['consultorio'] ?? 0) + (int) ($origenData['gemini'] ?? 0);
    $monthlyChartData = $wpbox['chart_monthly'] ?? [
        'labels' => [],
        'asistio' => [],
        'no_asistio' => [],
        'canceladas' => [],
    ];
@endphp

<!-- Accesos Rápidos Operativos -->
<div class="wp-quick-actions">
    <a href="{{ route('calendario.index') }}" class="wp-quick-btn primary">
        <i class="bi bi-calendar3"></i> Calendario
    </a>
    <a href="{{ route('chat.index') }}" class="wp-quick-btn">
        <i class="bi bi-whatsapp text-success"></i> Ir al Chat
    </a>
    <a href="{{ route('contacts.create') }}" class="wp-quick-btn">
        <i class="bi bi-person-plus text-primary"></i> Nuevo Contacto
    </a>
</div>

<!-- Fila 1: 4 Tarjetas KPI -->
<div class="row">
    <!-- 1. Modo de Bot Activo -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="wp-kpi-card" style="border-left: 4px solid {{ $botMode['color'] }};">
            <div class="d-flex align-items-start justify-content-between" style="gap: 10px;">
                <div>
                    <div class="wp-kpi-label">Bot de WhatsApp</div>
                    <div class="wp-kpi-value" style="font-size: 1.15rem; color: {{ $botMode['color'] }};">
                        {{ $botMode['label'] }}
                    </div>
                </div>
                <div class="wp-kpi-icon" style="background: {{ $botMode['bg'] }}; color: {{ $botMode['color'] }};">
                    <i class="bi {{ $botMode['icon'] }}"></i>
                </div>
            </div>
            <div class="wp-kpi-sub d-flex align-items-center justify-content-between" style="gap: 8px;">
                <span>{{ $botMode['desc'] }}</span>
                @if($isOwner)
                    <a href="{{ route('admin.apps.company') }}" class="font-weight-bold text-nowrap" style="color: {{ $botMode['color'] }};">
                        Cambiar <i class="bi bi-arrow-right"></i>
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- 2. Total de Pacientes / Contactos -->
    <div class="col-xl-3 col-md-6 mb-4">
        <a href="{{ route('contacts.index') }}" style="text-decoration: none;">
            <div class="wp-kpi-card" style="border-left: 4px solid #00a884;">
                <div class="d-flex align-items-start justify-content-between" style="gap: 10px;">
                    <div>
                        <div class="wp-kpi-label">{{ $wpbox['contact_label'] ?? 'Pacientes' }}</div>
                        <div class="wp-kpi-value">{{ number_format($wpbox['contacts_total'] ?? 0) }}</div>
                    </div>
                    <div class="wp-kpi-icon" style="background: #ecfdf5; color: #00a884;">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
                <div class="wp-kpi-sub">
                    <span class="badge badge-success mr-1">+{{ number_format($wpbox['contacts_month'] ?? 0) }}</span>
                    nuevos este mes
                </div>
            </div>
        </a>
    </div>

    <!-- 3. Citas de Hoy -->
    <div class="col-xl-3 col-md-6 mb-4">
        <a href="{{ route('calendario.index') }}" style="text-decoration: none;">
            <div class="wp-kpi-card" style="border-left: 4px solid #3b82f6;">
                <div class="d-flex align-items-start justify-content-between" style="gap: 10px;">
                    <div>
                        <div class="wp-kpi-label">Citas de Hoy</div>
                        <div class="wp-kpi-value">{{ number_format($wpbox['citas_hoy_total'] ?? 0) }}</div>
                    </div>
                    <div class="wp-kpi-icon" style="background: #eff6ff; color: #2563eb;">
                        <i class="bi bi-calendar-check-fill"></i>
                    </div>
                </div>
                <div class="wp-kpi-sub">
                    <span class="badge badge-info mr-1">{{ number_format($wpbox['citas_hoy_confirmadas'] ?? 0) }}</span>
                    confirmadas para hoy
                </div>
            </div>
        </a>
    </div>

    <!-- 4. Citas del Mes -->
    <div class="col-xl-3 col-md-6 mb-4">
        <a href="{{ route('appointments.index') }}" style="text-decoration: none;">
            <div class="wp-kpi-card" style="border-left: 4px solid #f59e0b;">
                <div class="d-flex align-items-start justify-content-between" style="gap: 10px;">
                    <div>
                        <div class="wp-kpi-label">Citas del Mes</div>
                        <div class="wp-kpi-value">{{ number_format($wpbox['citas_mes_activas'] ?? 0) }}</div>
                    </div>
                    <div class="wp-kpi-icon" style="background: #fffbeb; color: #d97706;">
                        <i class="bi bi-bar-chart-fill"></i>
                    </div>
                </div>
                <div class="wp-kpi-sub">
                    <span class="text-success font-weight-bold">{{ $wpbox['porcentaje_asistencia'] ?? 0 }}% asistencia</span>
                    · {{ number_format($wpbox['citas_mes_canceladas'] ?? 0) }} canceladas
                </div>
            </div>
        </a>
    </div>
</div>

<!-- Fila 2: Gráficas -->
<div class="row">
    <!-- Gráfica de Barras: Citas por Mes -->
    <div class="col-xl-8 mb-4">
        <div class="wp-chart-card">
            <div class="wp-chart-title">
                <i class="bi bi-bar-chart-line mr-2" style="color: #00a884;"></i>Citas por Mes (Últimos 6 meses)
            </div>
            <div class="wp-chart-sub">Comparativa de asistencia, pendientes / no asistió y canceladas</div>
            <div style="position: relative; height: 300px;">
                <canvas id="citasPorMesChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Gráfica de Dona: Origen de Citas del Mes -->
    <div class="col-xl-4 mb-4">
        <div class="wp-chart-card">
            <div class="wp-chart-title">
                <i class="bi bi-pie-chart mr-2" style="color: #6366f1;"></i>Origen de Citas (Este Mes)
            </div>
            <div class="wp-chart-sub">Distribución por canal de agendado</div>
            @if($origenTotal > 0)
                <div style="position: relative; height: 300px;">
                    <canvas id="origenCitasChart"></canvas>
                </div>
            @else
                <div class="d-flex flex-column align-items-center justify-content-center text-muted" style="height: 260px;">
                    <i class="bi bi-calendar-x" style="font-size: 2.2rem;"></i>
                    <p class="mt-2 mb-0 small">Aún no hay citas registradas este mes.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const monthlyData = @json($monthlyChartData);
    const origenData = @json($origenData);

    const barCtx = document.getElementById('citasPorMesChart');
    if (barCtx) {
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: monthlyData.labels || [],
                datasets: [
                    {
                        label: 'Asistió',
                        data: monthlyData.asistio || [],
                        backgroundColor: '#10b981',
                        borderRadius: 6,
                        maxBarThickness: 28
                    },
                    {
                        label: 'No asistió / Pendiente',
                        data: monthlyData.no_asistio || [],
                        backgroundColor: '#f59e0b',
                        borderRadius: 6,
                        maxBarThickness: 28
                    },
                    {
                        label: 'Canceladas',
                        data: monthlyData.canceladas || [],
                        backgroundColor: '#ef4444',
                        borderRadius: 6,
                        maxBarThickness: 28
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { usePointStyle: true, padding: 16 }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }

    const donutCtx = document.getElementById('origenCitasChart');
    if (donutCtx) {
        new Chart(donutCtx, {
            type: 'doughnut',
            data: {
                labels: ['Consultorio (Recepción)', 'IA Gemini (WhatsApp)'],
                datasets: [{
                    data: [
                        origenData.consultorio || 0,
                        origenData.gemini || 0
                    ],
                    backgroundColor: ['#3b82f6', '#6366f1'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '62%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { usePointStyle: true, padding: 14 }
                    }
                }
            }
        });
    }
});
</script>
@endhasrole