@extends('general.index', $setup)

@section('head')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    .ag-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, #00a884, #10b981);
        color: #fff;
        font-weight: 700;
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .ag-action-btn {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #475569;
        transition: all 0.15s ease;
        text-decoration: none !important;
    }
    .ag-action-btn:hover { transform: translateY(-1px); }
    .ag-action-btn.login:hover { background: #ecfdf5; border-color: #a7f3d0; color: #059669; }
    .ag-action-btn.edit:hover { background: #eff6ff; border-color: #bfdbfe; color: #2563eb; }
    .ag-action-btn.del:hover { background: #fef2f2; border-color: #fecaca; color: #dc2626; }

    /* Lista móvil estilo Contactos */
    .ag-mobile-list {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        background: #ffffff;
    }
    .ag-mobile-item {
        padding: 13px 14px;
        border-bottom: 1px solid #e2e8f0;
        background: #ffffff;
    }
    .ag-mobile-item:last-child {
        border-bottom: none;
    }
    .ag-mobile-title {
        font-size: 0.92rem;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.25;
        word-break: break-word;
    }
    .ag-mobile-email {
        font-size: 0.78rem;
        color: #64748b;
        word-break: break-all;
    }
    .ag-mobile-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 10px;
    }
    .ag-mobile-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #1e293b !important;
        font-size: 0.76rem;
        font-weight: 700;
        text-decoration: none !important;
    }
    .ag-mobile-btn.login:hover { background: #ecfdf5; border-color: #a7f3d0; color: #059669 !important; }
    .ag-mobile-btn.edit:hover { background: #eff6ff; border-color: #bfdbfe; color: #2563eb !important; }
    .ag-mobile-btn.del:hover { background: #fef2f2; border-color: #fecaca; color: #dc2626 !important; }

    @media (max-width: 767.98px) {
        .card > .table-responsive {
            display: none !important;
        }
    }
</style>
@endsection

@section('contenttop')
<div class="d-flex justify-content-end px-3 pt-3">
    <a href="{{ route('logs.index') }}" class="btn btn-sm btn-outline-primary" style="border-radius: 8px; font-weight: 700;">
        <i class="bi bi-journal-text mr-1"></i> Ver Logs
    </a>
</div>

<div class="d-block d-md-none px-3 pb-2">
    <div class="ag-mobile-list">
        @foreach ($setup['items'] as $item)
            @php
                $param = [$setup['parameter_name'] => $item->id];
                $parts = preg_split('/\s+/', trim((string) $item->name));
                $initials = strtoupper(substr($parts[0] ?? 'A', 0, 1) . substr($parts[1] ?? '', 0, 1));
                $menus = $item->getAllowedAgentMenus();
            @endphp
            <div class="ag-mobile-item">
                <div class="d-flex align-items-start" style="gap: 10px;">
                    <span class="ag-avatar">{{ $initials }}</span>
                    <div style="min-width: 0; flex: 1;">
                        <div class="ag-mobile-title">{{ $item->name }}</div>
                        <div class="ag-mobile-email">{{ $item->email }}</div>
                        <div class="mt-2">
                            @if (empty($menus))
                                <span class="badge badge-secondary">Solo Dashboard</span>
                            @else
                                @foreach ($menus as $menuKey)
                                    <span class="badge badge-info mr-1 mb-1">{{ $setup['available_menus'][$menuKey] ?? $menuKey }}</span>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>

                <div class="ag-mobile-actions">
                    <a href="{{ route($setup['webroute_path'].'loginas', ['agent' => $item->id]) }}" class="ag-mobile-btn login">
                        <i class="bi bi-box-arrow-in-right"></i> Entrar
                    </a>
                    <a href="{{ route($setup['webroute_path'].'edit', $param) }}" class="ag-mobile-btn edit">
                        <i class="bi bi-pencil"></i> Editar
                    </a>
                    <a href="{{ route($setup['webroute_path'].'delete', $param) }}"
                       class="ag-mobile-btn del"
                       onclick="return window.sysConfirmLink(event, this, '¿Seguro que deseas eliminar este agente?', { confirmText: 'Sí, eliminar' })">
                        <i class="bi bi-trash"></i> Eliminar
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

@section('tbody')
@foreach ($setup['items'] as $item)
    @php
        $param = [$setup['parameter_name'] => $item->id];
        $parts = preg_split('/\s+/', trim((string) $item->name));
        $initials = strtoupper(substr($parts[0] ?? 'A', 0, 1) . substr($parts[1] ?? '', 0, 1));
        $menus = $item->getAllowedAgentMenus();
    @endphp
    <tr>
        <td>
            <div class="d-flex align-items-center" style="gap: 10px;">
                <span class="ag-avatar">{{ $initials }}</span>
                <div>
                    <div class="font-weight-bold text-dark">{{ $item->name }}</div>
                    <span class="badge badge-success" style="font-size: 0.68rem;">Agente (Staff)</span>
                </div>
            </div>
        </td>
        <td class="text-muted">{{ $item->email }}</td>
        <td>
            @if (empty($menus))
                <span class="badge badge-secondary">Solo Dashboard</span>
            @else
                @foreach ($menus as $menuKey)
                    <span class="badge badge-info mr-1 mb-1">{{ $setup['available_menus'][$menuKey] ?? $menuKey }}</span>
                @endforeach
            @endif
        </td>
        <td style="white-space: nowrap;">
            <div class="d-inline-flex align-items-center" style="gap: 6px;">
                <a href="{{ route($setup['webroute_path'].'loginas', ['agent' => $item->id]) }}" class="ag-action-btn login" title="Entrar como este agente">
                    <i class="bi bi-box-arrow-in-right"></i>
                </a>
                <a href="{{ route($setup['webroute_path'].'edit', $param) }}" class="ag-action-btn edit" title="Editar agente">
                    <i class="bi bi-pencil"></i>
                </a>
                <a href="{{ route($setup['webroute_path'].'delete', $param) }}"
                   class="ag-action-btn del"
                   title="Eliminar agente"
                   onclick="return window.sysConfirmLink(event, this, '¿Seguro que deseas eliminar este agente?', { confirmText: 'Sí, eliminar' })">
                    <i class="bi bi-trash"></i>
                </a>
            </div>
        </td>
    </tr>
@endforeach
@endsection