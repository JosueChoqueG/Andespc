@php
    $tituloActivo = 'Activo';
    $subtituloActivo = '';
    $iconoActivo = 'bi-clock-history';
    $btnClass = match ($mantenibleType) {
        'equipo'       => 'btn-modal-equipo',
        'impresora'    => 'btn-modal-impresora',
        'contabillete' => 'btn-modal-contabillete',
        default        => 'btn-modal-equipo',
    };

    if ($mantenibleType === 'equipo' && $activo) {
        $tituloActivo = $activo->nombre_dispositivo ?? 'Computadora';
        $subtituloActivo = trim(($activo->modelo?->marca?->nombre_marca ?? '') . ' ' . ($activo->modelo?->nombre_modelo ?? '')) . ' · S/N: ' . ($activo->numero_serie ?? '—');
        $iconoActivo = 'bi-pc-display';
    } elseif ($mantenibleType === 'impresora' && $activo) {
        $tituloActivo = trim(($activo->marca_impresora ?? '') . ' ' . ($activo->modelo_impresora ?? 'Impresora'));
        $subtituloActivo = ($activo->tipo_impresora ?? 'Impresora') . ' · S/N: ' . ($activo->serie_impresora ?? '—');
        $iconoActivo = 'bi-printer';
    } elseif ($mantenibleType === 'contabillete' && $activo) {
        $tituloActivo = trim(($activo->marca_contabilletes ?? '') . ' ' . ($activo->modelo_contabilletes ?? 'Contabillete'));
        $subtituloActivo = ($activo->tipo_contabilletes ?? 'Contadora') . ' · S/N: ' . ($activo->serie_contabilletes ?? '—');
        $iconoActivo = 'bi-cash-coin';
    }
@endphp

<div class="modal-header py-2 px-3 text-white border-0" style="background: linear-gradient(135deg, #334155 0%, #1e293b 100%);">
    <div class="d-flex align-items-center gap-2">
        <div class="rounded-2 d-flex align-items-center justify-content-center" style="width: 30px; height: 30px; background: rgba(255,255,255,0.15);">
            <i class="bi {{ $iconoActivo }} text-info"></i>
        </div>
        <div>
            <h6 class="modal-title mb-0 fw-bold text-white" style="font-size: 0.92rem;">
                Historial de Mantenimientos
                <span class="badge bg-info text-dark ms-1" style="font-size: 0.70rem;">{{ $mantenimientos->count() }}</span>
            </h6>
            <div class="text-white-50" style="font-size: 0.72rem;">
                {{ $tituloActivo }} · {{ $subtituloActivo }}
            </div>
        </div>
    </div>
    <button type="button" class="btn-close btn-close-white btn-sm" data-bs-dismiss="modal" aria-label="Cerrar"></button>
</div>

<div class="modal-body p-3" style="font-size: 0.80rem; max-height: 70vh; overflow-y: auto;">
    @forelse($mantenimientos as $m)
        @php
            $esPreventivo = $m->tipo_mantenimiento === 'Preventivo';
            $badgeColor = $esPreventivo ? 'success' : 'warning';
        @endphp
        <div class="border rounded-2 p-2.5 mb-2 bg-white shadow-xs">
            <div class="d-flex justify-content-between align-items-center mb-1.5 pb-1 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-{{ $badgeColor }}-subtle text-{{ $badgeColor }} border border-{{ $badgeColor }}-subtle">
                        <i class="bi {{ $esPreventivo ? 'bi-shield-check' : 'bi-wrench-adjustable' }} me-1"></i>{{ $m->tipo_mantenimiento }}
                    </span>
                    <span class="fw-semibold text-dark">
                        <i class="bi bi-calendar3 text-muted me-1"></i>{{ $m->fecha_mantenimiento?->format('d/m/Y') ?? '—' }}
                    </span>
                </div>
                <small class="text-muted">
                    <i class="bi bi-person-badge me-1"></i>{{ $m->tecnico?->name ?? 'Sistema' }}
                </small>
            </div>

            <div class="text-dark mb-1">
                <strong>Descripción:</strong> {{ $m->descripcion_mantenimiento }}
            </div>

            @if($m->fallas_detectadas || $m->soluciones_aplicadas)
                <div class="row g-2 mt-1" style="font-size: 0.76rem;">
                    @if($m->fallas_detectadas)
                        <div class="col-md-6">
                            <div class="p-1.5 rounded bg-danger-subtle bg-opacity-50 text-danger-emphasis border border-danger-subtle">
                                <strong>Fallas:</strong> {{ $m->fallas_detectadas }}
                            </div>
                        </div>
                    @endif
                    @if($m->soluciones_aplicadas)
                        <div class="col-md-6">
                            <div class="p-1.5 rounded bg-success-subtle bg-opacity-50 text-success-emphasis border border-success-subtle">
                                <strong>Soluciones:</strong> {{ $m->soluciones_aplicadas }}
                            </div>
                        </div>
                    @endif
                </div>
            @endif

            @if($m->observaciones)
                <div class="text-muted mt-1" style="font-size: 0.75rem;">
                    <i class="bi bi-chat-left-text me-1"></i>{{ $m->observaciones }}
                </div>
            @endif
        </div>
    @empty
        <div class="text-center py-4 text-muted">
            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 54px; height: 54px;">
                <i class="bi bi-tools text-secondary fs-4"></i>
            </div>
            <h6 class="fw-semibold text-dark mb-1">Sin mantenimientos registrados</h6>
            <p class="small mb-0">Este activo aún no tiene historial de mantenimientos.</p>
        </div>
    @endforelse
</div>

<div class="modal-footer py-2 px-3 bg-light border-top d-flex justify-content-between">
    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cerrar</button>
    <button type="button" class="btn btn-sm btn-primary px-3 {{ $btnClass }}"
            data-url="{{ route('admin.mantenimientos.create', ['mantenible_type' => $mantenibleType, 'mantenible_id' => $mantenibleId]) }}"
            data-size="modal-auto">
        <i class="bi bi-plus-circle me-1"></i>Nuevo Mantenimiento
    </button>
</div>
