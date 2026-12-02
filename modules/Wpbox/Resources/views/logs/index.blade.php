@extends('layouts.app', ['title' => __('Logs de Usuarios')])

@section('head')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    .lg-kpi-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 14px;
    }

    .lg-kpi-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.78rem;
        font-weight: 700;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #334155;
    }

    .lg-kpi-chip.total { background: #f8fafc; border-color: #cbd5e1; color: #0f172a; }
    .lg-kpi-chip.users { background: #ecfdf5; border-color: #a7f3d0; color: #065f46; }
    .lg-kpi-chip.ips { background: #eff6ff; border-color: #bfdbfe; color: #1e3a8a; }
    .lg-kpi-chip.company { background: #eef2ff; border-color: #c7d2fe; color: #4338ca; }

    .lg-filter-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 16px;
        margin-bottom: 16px;
    }

    .lg-filter-label {
        display: block;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        margin-bottom: 4px;
    }

    .lg-input,
    .lg-select {
        height: 40px;
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        background-color: #ffffff !important;
        color: #0f172a !important;
        font-size: 0.85rem !important;
        font-weight: 600 !important;
        padding: 6px 12px !important;
    }

    .lg-input:focus,
    .lg-select:focus {
        border-color: #00a884 !important;
        box-shadow: 0 0 0 3px rgba(0, 168, 132, 0.15) !important;
    }

    .lg-table-wrap {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        background: #ffffff;
    }

    .lg-table {
        width: 100%;
        margin-bottom: 0;
        border-collapse: collapse;
    }

    .lg-table thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
    }

    .lg-table tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: background-color 0.15s ease;
    }

    .lg-table tbody tr:hover {
        background-color: #f8fafc;
    }

    .lg-table tbody td {
        padding: 11px 14px;
        vertical-align: middle;
        font-size: 0.85rem;
        color: #1e293b;
    }

    .lg-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: linear-gradient(135deg, #00a884 0%, #10b981 100%);
        color: #ffffff;
        font-weight: 700;
        font-size: 0.76rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .lg-ip-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 9px;
        border-radius: 8px;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 0.76rem;
        font-weight: 600;
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #e2e8f0;
    }

    .lg-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 0.72rem;
        font-weight: 700;
        border: 1px solid transparent;
        white-space: nowrap;
    }

    .lg-badge.act-login { background: #ecfdf5; border-color: #a7f3d0; color: #065f46; }
    .lg-badge.act-logout { background: #fef2f2; border-color: #fecaca; color: #991b1b; }
    .lg-badge.act-other { background: #eff6ff; border-color: #bfdbfe; color: #1e3a8a; }
    .lg-badge.comp { background: #eef2ff; border-color: #c7d2fe; color: #4338ca; }

    .lg-mobile-list {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        background: #ffffff;
    }

    .lg-mobile-item {
        padding: 13px 14px;
        border-bottom: 1px solid #e2e8f0;
    }

    .lg-mobile-item:last-child {
        border-bottom: none;
    }
</style>
@endsection

@section('content')
    <div class="header pb-7 pt-5 pt-md-7">
        <div class="container-fluid">
            <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap: 10px;">
                <div>
                    <h1 class="mb-0" style="font-size: 1.45rem; font-weight: 800; color: #0f172a;">
                        <i class="bi bi-shield-lock mr-2" style="color: #00a884;"></i>Logs de Actividad
                    </h1>
                    <p class="text-muted small mb-0 mt-1">Historial de inicios de sesión, direcciones IP y actividad de usuarios.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid mt--6 pb-5">
        <div class="card shadow-sm" style="border-radius: 16px; border: 1px solid #e2e8f0;">
            <div class="card-body p-3 p-md-4">
                <livewire:logs-table />
            </div>
        </div>
    </div>
@endsection