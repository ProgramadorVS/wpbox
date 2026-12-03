@extends('general.index', $setup)

@section('head')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    /* Ocultar tabla genérica del layout general.index en esta vista */
    .card > .table-responsive,
    .card > .card-footer {
        display: none !important;
    }

    .camp-show-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        margin: 14px 18px 18px 18px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        overflow: hidden;
    }

    .camp-show-bar {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 14px 18px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .camp-show-input {
        height: 38px;
        min-width: 230px;
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        background: #ffffff !important;
        color: #0f172a !important;
        font-size: 0.84rem !important;
        font-weight: 600 !important;
        padding: 6px 12px !important;
    }

    .camp-show-input:focus {
        border-color: #00a884 !important;
        box-shadow: 0 0 0 3px rgba(0, 168, 132, 0.15) !important;
    }

    .camp-show-select {
        height: 38px;
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        background: #ffffff !important;
        color: #0f172a !important;
        font-size: 0.84rem !important;
        font-weight: 700 !important;
        padding: 6px 12px !important;
    }

    /* Escritorio (>= 768px) vs Móvil (< 768px) controlado explícitamente */
    .camp-show-desktop-wrap {
        display: block;
    }

    .camp-show-mobile-wrap {
        display: none;
    }

    .camp-show-table {
        width: 100%;
        margin-bottom: 0;
        border-collapse: collapse;
    }

    .camp-show-table thead th {
        background: #f8fafc;
        color: #64748b;
        font-size: 0.7rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 11px 14px;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
    }

    .camp-show-table tbody td {
        padding: 10px 14px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.82rem;
        color: #1e293b;
        vertical-align: middle;
    }

    .camp-show-table tbody tr:last-child td {
        border-bottom: none;
    }

    .camp-show-table tbody tr:hover {
        background: #f8fafc;
    }

    /* Control tipo lista móvil (homologado con Contactos) */
    .camp-mobile-card-item {
        padding: 13px 14px;
        border-bottom: 1px solid #e2e8f0;
        background: #ffffff;
    }

    .camp-mobile-card-item:last-child {
        border-bottom: none;
    }

    .camp-mobile-name {
        font-size: 0.92rem;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.3;
        word-break: break-word;
    }

    .camp-mobile-sub {
        font-size: 0.76rem;
        color: #64748b;
        margin-top: 4px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }

    .camp-show-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        border: 1px solid transparent;
        white-space: nowrap;
    }

    .camp-show-badge.b-warn { background: #fffbeb; border-color: #fde68a; color: #92400e; }
    .camp-show-badge.b-blue { background: #eff6ff; border-color: #bfdbfe; color: #1e40af; }
    .camp-show-badge.b-cyan { background: #f0f9ff; border-color: #bae6fd; color: #0369a1; }
    .camp-show-badge.b-green { background: #ecfdf5; border-color: #a7f3d0; color: #065f46; }
    .camp-show-badge.b-purple { background: #f5f3ff; border-color: #ddd6fe; color: #5b21b6; }
    .camp-show-badge.b-red { background: #fef2f2; border-color: #fecaca; color: #991b1b; }

    /* Acordeón de mensaje colapsado por defecto */
    .camp-msg-toggle {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 9px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #0f172a;
        font-size: 0.76rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .camp-msg-toggle:hover {
        border-color: #00a884;
        color: #00a884;
        background: #f8fafc;
    }

    .camp-msg-toggle.is-open {
        background: #ecfdf5;
        border-color: #6ee7b7;
        color: #065f46;
    }

    .camp-msg-collapse {
        display: none;
        margin-top: 8px;
    }

    .camp-msg-collapse.is-open {
        display: block;
    }

    .camp-show-msg-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 12px;
        font-size: 0.8rem;
        color: #0f172a;
        white-space: pre-line;
        max-width: 420px;
        word-break: break-word;
    }

    .camp-show-pagination {
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        padding: 12px 18px;
        display: flex;
        justify-content: flex-end;
    }

    @media (max-width: 767.98px) {
        .camp-show-desktop-wrap {
            display: none !important;
        }
        .camp-show-mobile-wrap {
            display: block !important;
        }
        .camp-show-panel {
            margin: 10px 8px 14px 8px;
            border-radius: 14px;
        }
        .camp-show-bar {
            padding: 12px;
        }
        .camp-show-input,
        .camp-show-select {
            width: 100%;
            min-width: 100%;
        }
        .camp-show-msg-box {
            max-width: 100%;
        }
    }
</style>
@endsection

@section('customheading')
<div class="mt-4">
    @include('wpbox::campaigns.infoboxes', $item)
</div>
@endsection

@section('contenttop')
<div class="camp-show-panel">
    <div class="camp-show-bar">
        <div class="d-flex align-items-center" style="gap: 8px;">
            <i class="bi bi-chat-left-text-fill" style="color: #00a884; font-size: 1rem;"></i>
            <div>
                <div class="font-weight-bold text-dark" style="font-size: 0.9rem;">Mensajes de la Campaña</div>
                <small class="text-muted">Busca por teléfono, nombre, respuesta o mensaje, o filtra por estatus</small>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center w-100 w-md-auto" style="gap: 8px;">
            <input type="text"
                   id="campShowSearch"
                   class="form-control camp-show-input"
                   placeholder="Buscar teléfono, nombre, respuesta o mensaje...">

            <select id="campShowStatus" class="form-control camp-show-select">
                <option value="">Todos los estatus</option>
                <option value="0">Pendiente</option>
                <option value="1">Enviado (1)</option>
                <option value="2">Mandado</option>
                <option value="3">Entregado</option>
                <option value="4">Leído</option>
                <option value="5">Error</option>
                <option value="6">Contestado</option>
            </select>
        </div>
    </div>

    @if(isset($setup['items']) && count($setup['items']))
        <!-- Escritorio: Tabla -->
        <div class="camp-show-desktop-wrap">
            <div class="table-responsive">
                <table class="camp-show-table">
                    <thead>
                        <tr>
                            <th>{{ __('Phone') }}</th>
                            <th>{{ __('Name') }}</th>
                            <th>{{ __('Programado') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th>{{ __('Respuesta') }}</th>
                            <th>{{ __('Message') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($setup['items'] as $msg)
                            @isset($msg->contact)
                                @php
                                    $st = (int) ($msg->status ?? 0);
                                @endphp
                                <tr class="camp-show-row" data-status="{{ $st }}">
                                    <td style="white-space: nowrap;">
                                        <span class="font-weight-bold text-dark">{{ $msg->contact->phone }}</span>
                                    </td>
                                    <td>
                                        <span class="font-weight-bold text-dark">{{ $msg->contact->name }}</span>
                                    </td>
                                    <td class="small text-muted" style="white-space: nowrap;">
                                        {{ $msg->scchuduled_at ?: '--' }}
                                    </td>
                                    <td style="white-space: nowrap;">
                                        @if ($st === 0)
                                            <span class="camp-show-badge b-warn">
                                                <i class="bi bi-hourglass-split"></i>
                                                <span>{{ __('PENDING SENT') }} {{ __($msg->error) }}</span>
                                            </span>
                                        @elseif ($st === 1)
                                            <span class="camp-show-badge b-blue">
                                                <i class="bi bi-arrow-up-circle"></i>
                                                <span>{{ __('SENT') }} {{ __($msg->error) }}</span>
                                            </span>
                                        @elseif ($st === 2)
                                            <span class="camp-show-badge b-blue">
                                                <i class="bi bi-check"></i>
                                                <span>{{ __('SENT') }}</span>
                                            </span>
                                        @elseif ($st === 3)
                                            <span class="camp-show-badge b-cyan">
                                                <i class="bi bi-check2"></i>
                                                <span>{{ __('DELIVERED') }} {{ __($msg->error) }}</span>
                                            </span>
                                        @elseif ($st === 4)
                                            <span class="camp-show-badge b-green">
                                                <i class="bi bi-check2-all"></i>
                                                <span>{{ __('READ') }} {{ __($msg->error) }}</span>
                                            </span>
                                        @elseif ($st === 5)
                                            <span class="camp-show-badge b-red">
                                                <i class="bi bi-exclamation-triangle-fill"></i>
                                                <span>{{ __('FAILED') }} : {{ __($msg->error) }}</span>
                                            </span>
                                        @elseif ($st === 6)
                                            <span class="camp-show-badge b-purple">
                                                <i class="bi bi-chat-left-quote-fill"></i>
                                                <span>{{ __('CONTESTADO') }}</span>
                                            </span>
                                        @else
                                            <span class="camp-show-badge b-warn">{{ $st }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if(!empty($msg->respuesta))
                                            <span class="camp-show-badge b-green">{{ $msg->respuesta }}</span>
                                        @else
                                            <span class="text-muted small">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button type="button"
                                                class="camp-msg-toggle"
                                                data-target="camp-msg-pc-{{ $loop->index }}"
                                                aria-expanded="false">
                                            <i class="bi bi-chevron-down"></i>
                                            <span>Ver mensaje</span>
                                        </button>
                                        <div id="camp-msg-pc-{{ $loop->index }}" class="camp-msg-collapse">
                                            <div class="camp-show-msg-box">{{ $msg->value }}</div>
                                        </div>
                                    </td>
                                </tr>
                            @endisset
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Móvil: Control tipo lista limpia (sin tabla) -->
        <div class="camp-show-mobile-wrap">
            @foreach ($setup['items'] as $msg)
                @isset($msg->contact)
                    @php
                        $st = (int) ($msg->status ?? 0);
                    @endphp
                    <div class="camp-mobile-card-item camp-show-row" data-status="{{ $st }}">
                        <div class="camp-mobile-name">{{ $msg->contact->name }}</div>
                        <div class="camp-mobile-sub">
                            <span><i class="bi bi-telephone"></i> {{ $msg->contact->phone }}</span>
                            <span><i class="bi bi-clock"></i> {{ $msg->scchuduled_at ?: '--' }}</span>
                        </div>

                        <div class="mt-2 d-flex flex-wrap align-items-center" style="gap: 6px;">
                            @if ($st === 0)
                                <span class="camp-show-badge b-warn"><i class="bi bi-hourglass-split"></i> {{ __('PENDING SENT') }}</span>
                            @elseif ($st === 1)
                                <span class="camp-show-badge b-blue"><i class="bi bi-arrow-up-circle"></i> {{ __('SENT') }}</span>
                            @elseif ($st === 2)
                                <span class="camp-show-badge b-blue"><i class="bi bi-check"></i> {{ __('SENT') }}</span>
                            @elseif ($st === 3)
                                <span class="camp-show-badge b-cyan"><i class="bi bi-check2"></i> {{ __('DELIVERED') }}</span>
                            @elseif ($st === 4)
                                <span class="camp-show-badge b-green"><i class="bi bi-check2-all"></i> {{ __('READ') }}</span>
                            @elseif ($st === 5)
                                <span class="camp-show-badge b-red"><i class="bi bi-exclamation-triangle-fill"></i> {{ __('FAILED') }}</span>
                            @elseif ($st === 6)
                                <span class="camp-show-badge b-purple"><i class="bi bi-chat-left-quote-fill"></i> {{ __('CONTESTADO') }}</span>
                            @else
                                <span class="camp-show-badge b-warn">{{ $st }}</span>
                            @endif

                            @if(!empty($msg->respuesta))
                                <span class="camp-show-badge b-green">{{ $msg->respuesta }}</span>
                            @endif
                        </div>

                        @if($st === 5 && !empty($msg->error))
                            <div class="small text-danger mt-2" style="word-break: break-word;">
                                <strong>Error:</strong> {{ __($msg->error) }}
                            </div>
                        @endif

                        <div class="mt-2">
                            <button type="button"
                                    class="camp-msg-toggle"
                                    data-target="camp-msg-mob-{{ $loop->index }}"
                                    aria-expanded="false">
                                <i class="bi bi-chevron-down"></i>
                                <span>Ver mensaje</span>
                            </button>
                            <div id="camp-msg-mob-{{ $loop->index }}" class="camp-msg-collapse">
                                <div class="camp-show-msg-box">{{ $msg->value }}</div>
                            </div>
                        </div>
                    </div>
                @endisset
            @endforeach
        </div>

        <div id="campShowEmptyFilter" class="text-center py-4 text-muted" style="display: none;">
            <i class="bi bi-search" style="font-size: 1.5rem;"></i>
            <p class="mt-2 mb-0 small">No hay mensajes que coincidan con el filtro.</p>
        </div>

        @unless(isset($setup['hidePaging']) && $setup['hidePaging'])
            <div class="camp-show-pagination">
                {{ $setup['items']->links() }}
            </div>
        @endunless
    @else
        <div class="text-center py-4 text-muted">
            <p class="mb-0 small">{{ __('crud.no_items', ['items' => $setup['item_names'] ?? 'registros']) }}</p>
        </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.camp-msg-toggle').forEach(btn => {
        btn.addEventListener('click', function () {
            const targetId = this.dataset.target;
            const panel = targetId ? document.getElementById(targetId) : null;
            if (!panel) return;

            const isOpen = panel.classList.toggle('is-open');
            this.classList.toggle('is-open', isOpen);
            this.setAttribute('aria-expanded', String(isOpen));

            const label = this.querySelector('span');
            const icon = this.querySelector('i');
            if (label) label.textContent = isOpen ? 'Ocultar mensaje' : 'Ver mensaje';
            if (icon) {
                icon.classList.toggle('bi-chevron-down', !isOpen);
                icon.classList.toggle('bi-chevron-up', isOpen);
            }
        });
    });

    const searchEl = document.getElementById('campShowSearch');
    const statusEl = document.getElementById('campShowStatus');
    const emptyFilterEl = document.getElementById('campShowEmptyFilter');
    const rows = document.querySelectorAll('.camp-show-row');

    function applyCampShowFilters() {
        const q = (searchEl?.value || '').trim().toLowerCase();
        const st = statusEl?.value || '';
        let visible = 0;

        rows.forEach(el => {
            const txt = (el.textContent || '').toLowerCase();
            const rowSt = String(el.dataset.status || '');
            const ok = (!q || txt.includes(q)) && (!st || rowSt === st);
            el.style.display = ok ? '' : 'none';
            if (ok) visible++;
        });

        if (emptyFilterEl) {
            emptyFilterEl.style.display = (visible === 0 && rows.length > 0) ? 'block' : 'none';
        }
    }

    searchEl?.addEventListener('input', applyCampShowFilters);
    statusEl?.addEventListener('change', applyCampShowFilters);
});
</script>
@endsection
