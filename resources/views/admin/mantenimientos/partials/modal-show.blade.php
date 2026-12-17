@php
    $esPrev = $mantenimiento->tipo_mantenimiento === 'Preventivo';
    $nombreActivo = 'Activo #' . $mantenimiento->mantenible_id;
    $serieActivo = 'S/N';
    $oficinaActivo = '—';

    if ($mantenimiento->mantenible_type === 'equipo' && $activo) {
        $nombreActivo = $activo->nombre_dispositivo;
        $serieActivo = $activo->numero_serie ?? 'S/N';
        $oficinaActivo = $activo->oficina?->nombre_oficina ?? '—';
    } elseif ($mantenimiento->mantenible_type === 'impresora' && $activo) {
        $nombreActivo = trim(($activo->marca?->nombre_marca ?? '') . ' ' . ($activo->modelo?->nombre_modelo ?? 'Impresora'));
        $serieActivo = $activo->serie_impresora ?? 'S/N';
        $oficinaActivo = $activo->oficina?->nombre_oficina ?? '—';
    } elseif ($mantenimiento->mantenible_type === 'contabillete' && $activo) {
        $nombreActivo = trim(($activo->marca?->nombre_marca ?? '') . ' ' . ($activo->modelo?->nombre_modelo ?? 'Contabillete'));
        $serieActivo = $activo->serie_contabilletes ?? 'S/N';
        $oficinaActivo = $activo->oficina?->nombre_oficina ?? '—';
    }
@endphp

<div class="modal-header py-2.5 px-3 text-white border-0" style="background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);">
    <div class="d-flex align-items-center gap-2">
        <div class="rounded-2 d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; background: rgba(255,255,255,0.18);">
            <i class="bi bi-clipboard2-check text-white fs-6"></i>
        </div>
        <div>
            <h6 class="modal-title fw-bold text-white mb-0" style="font-size: 0.95rem;">Detalle de Mantenimiento #{{ $mantenimiento->id }}</h6>
            <div class="text-white-50" style="font-size: 0.74rem;">
                {{ $nombreActivo }} · S/N: {{ $serieActivo }}
            </div>
        </div>
    </div>
    <button type="button" class="btn-close btn-close-white btn-sm" data-bs-dismiss="modal" aria-label="Cerrar"></button>
</div>

<div class="modal-body p-3 bg-light bg-opacity-50" style="font-size: 0.82rem;">
    <div class="d-flex flex-wrap gap-3 px-3 py-2 rounded-3 mb-3 bg-white border shadow-xs">
        <div>
            <span class="text-muted d-block" style="font-size: 0.70rem;">CATEGORÍA</span>
            <strong class="text-dark">{{ \App\Models\Mantenimiento::MANTENIBLE_TYPES[$mantenimiento->mantenible_type] ?? $mantenimiento->mantenible_type }}</strong>
        </div>
        <div>
            <span class="text-muted d-block" style="font-size: 0.70rem;">OFICINA</span>
            <strong class="text-dark">{{ $oficinaActivo }}</strong>
        </div>
        <div>
            <span class="text-muted d-block" style="font-size: 0.70rem;">FECHA</span>
            <strong class="text-dark">{{ $mantenimiento->fecha_mantenimiento?->format('d/m/Y') ?? '—' }}</strong>
        </div>
        <div>
            <span class="text-muted d-block" style="font-size: 0.70rem;">TIPO</span>
            <span class="badge bg-{{ $esPrev ? 'success' : 'warning' }}-subtle text-{{ $esPrev ? 'success' : 'warning-emphasis' }} border border-{{ $esPrev ? 'success' : 'warning' }}-subtle">
                {{ $mantenimiento->tipo_mantenimiento }}
            </span>
        </div>
        <div>
            <span class="text-muted d-block" style="font-size: 0.70rem;">TÉCNICO</span>
            <strong class="text-dark">{{ $mantenimiento->tecnico?->name ?? 'Sistema' }}</strong>
        </div>
    </div>

    <div class="border rounded-3 p-2.5 mb-2 bg-white shadow-xs">
        <div class="text-primary fw-bold mb-1" style="font-size: 0.74rem;">DESCRIPCIÓN DEL SERVICIO</div>
        <div class="text-dark">{{ $mantenimiento->descripcion_mantenimiento }}</div>
    </div>

    <div class="row g-2 mb-2">
        <div class="col-md-6">
            <div class="border rounded-3 p-2.5 bg-white shadow-xs h-100" style="border-left: 3px solid #ef4444 !important;">
                <div class="text-danger fw-bold mb-1" style="font-size: 0.74rem;">FALLAS DETECTADAS</div>
                <div class="text-dark">{{ $mantenimiento->fallas_detectadas ?: 'Ninguna registrada.' }}</div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="border rounded-3 p-2.5 bg-white shadow-xs h-100" style="border-left: 3px solid #10b981 !important;">
                <div class="text-success fw-bold mb-1" style="font-size: 0.74rem;">SOLUCIONES APLICADAS</div>
                <div class="text-dark">{{ $mantenimiento->soluciones_aplicadas ?: 'Ninguna registrada.' }}</div>
            </div>
        </div>
    </div>

    @if($mantenimiento->observaciones)
    <div class="border rounded-3 p-2.5 bg-white shadow-xs">
        <div class="text-secondary fw-bold mb-1" style="font-size: 0.74rem;">OBSERVACIONES</div>
        <div class="text-dark">{{ $mantenimiento->observaciones }}</div>
    </div>
    @endif
</div>

<div class="modal-footer py-2 px-3 bg-white border-top d-flex justify-content-between">
    <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Cerrar</button>
    <button type="button" class="btn btn-warning btn-sm px-3 text-dark fw-semibold btn-modal-mantenimiento"
            data-url="{{ route('admin.mantenimientos.edit', $mantenimiento) }}" data-size="modal-lg">
        <i class="bi bi-pencil me-1"></i>Editar Registro
    </button>
</div>
