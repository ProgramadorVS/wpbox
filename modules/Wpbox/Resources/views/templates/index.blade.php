@extends('general.index', $setup)

@section('head')
<style>
    .tpl-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 11px;
        border-radius: 20px;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.02em;
    }
    .tpl-status-approved {
        background-color: #ecfdf5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }
    .tpl-status-pending {
        background-color: #fefce8;
        color: #854d0e;
        border: 1px solid #fde047;
    }
    .tpl-status-rejected {
        background-color: #fef2f2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }
    .tpl-cat-utility {
        background-color: #eff6ff;
        color: #1e40af;
        border: 1px solid #bfdbfe;
    }
    .tpl-cat-marketing {
        background-color: #f5f3ff;
        color: #5b21b6;
        border: 1px solid #ddd6fe;
    }
    .tpl-preview-box {
        max-width: 380px;
        font-size: 0.8rem;
        color: #475569;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-left: 3px solid #00a884;
        border-radius: 6px;
        padding: 6px 10px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .tpl-name-cell {
        font-weight: 700;
        color: #0f172a;
        font-size: 0.88rem;
        font-family: monospace;
    }
</style>
@endsection

@section('thead')
    <th>{{ __('Nombre de Plantilla') }}</th>
    <th>{{ __('Vista Previa del Mensaje') }}</th>
    <th>{{ __('Estado') }}</th>
    <th>{{ __('Categoría') }}</th>
    <th>{{ __('Idioma') }}</th>
    <th class="text-right">{{ __('Acciones') }}</th>
@endsection

@section('tbody')
    @php foreach ($setup['items'] as $item): @endphp
        @php
            $bodyText = '';
            $comps = is_string($item->components) ? json_decode($item->components, true) : $item->components;
            if (is_array($comps)) {
                foreach ($comps as $c) {
                    if (($c['type'] ?? '') === 'BODY') {
                        $bodyText = $c['text'] ?? '';
                        break;
                    }
                }
            }
        @endphp
        <tr>
            <td class="align-middle">
                <span class="tpl-name-cell">{{ $item->name }}</span>
            </td>
            <td class="align-middle">
                <div class="tpl-preview-box" title="{{ $bodyText }}">
                    {{ $bodyText ?: 'Sin texto de cuerpo' }}
                </div>
            </td>
            <td class="align-middle">
                @if ($item->status == 'APPROVED')
                    <span class="tpl-badge tpl-status-approved">
                        <span style="width:7px;height:7px;border-radius:50%;background:#10b981;"></span>
                        APROBADA
                    </span>
                @elseif ($item->status == 'REJECTED')
                    <span class="tpl-badge tpl-status-rejected">
                        <span style="width:7px;height:7px;border-radius:50%;background:#ef4444;"></span>
                        RECHAZADA
                    </span>
                @else
                    <span class="tpl-badge tpl-status-pending">
                        <span style="width:7px;height:7px;border-radius:50%;background:#eab308;"></span>
                        {{ __($item->status) }}
                    </span>
                @endif
            </td>
            <td class="align-middle">
                @if ($item->category == 'UTILITY')
                    <span class="tpl-badge tpl-cat-utility">🛠️ UTILIDAD</span>
                @else
                    <span class="tpl-badge tpl-cat-marketing">📢 {{ __($item->category) }}</span>
                @endif
            </td>
            <td class="align-middle">
                <span class="badge badge-light border text-dark px-2 py-1">{{ $item->language }}</span>
            </td>
            <td class="align-middle text-right">
                <form action="{{ route('templates.destroy', $item->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="btn btn-outline-danger btn-sm"
                            style="border-radius: 8px; font-weight: 600;"
                            onclick="return window.sysConfirmLink(event, this, '{{ __('¿Estás seguro de que deseas eliminar esta plantilla en Meta?') }}', { confirmText: 'Sí, eliminar' })">
                        🗑️ {{ __('Eliminar') }}
                    </button>
                </form>
            </td>
        </tr>
    @php endforeach; @endphp
@endsection