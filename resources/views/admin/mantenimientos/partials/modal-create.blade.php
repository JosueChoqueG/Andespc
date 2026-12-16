@php
    $errorDivMap = [
        'equipo'       => 'modal-equipo-errors',
        'impresora'    => 'modal-impresora-errors',
        'contabillete' => 'modal-contabillete-errors',
    ];
    $errorDivId = $errorDivMap[$mantenibleType] ?? 'modal-equipo-errors';

    $tituloActivo = 'Activo';
    $subtituloActivo = '';
    $iconoActivo = 'bi-tools';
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

<div class="modal-header py-2 px-3 text-white border-0" style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);">
    <div class="d-flex align-items-center gap-2">
        <div class="rounded-2 d-flex align-items-center justify-content-center" style="width: 30px; height: 30px; background: rgba(255,255,255,0.18);">
            <i class="bi {{ $iconoActivo }} text-white"></i>
        </div>
        <div>
            <h6 class="modal-title mb-0 fw-bold text-white" style="font-size: 0.92rem;">Registrar Mantenimiento</h6>
            <div class="text-white-50" style="font-size: 0.72rem;">
                {{ $tituloActivo }} · {{ $subtituloActivo }}
            </div>
        </div>
    </div>
    <button type="button" class="btn-close btn-close-white btn-sm" data-bs-dismiss="modal" aria-label="Cerrar"></button>
</div>

<form id="form-crear-mantenimiento-modal" action="{{ route('admin.mantenimientos.store') }}" method="POST">
    @csrf
    <input type="hidden" name="mantenible_type" value="{{ $mantenibleType }}">
    <input type="hidden" name="mantenible_id" value="{{ $mantenibleId }}">

    <div class="modal-body p-3" style="font-size: 0.82rem;">
        <div id="{{ $errorDivId }}" class="alert alert-danger py-2 px-3 small d-none mb-2"></div>

        @if($activo?->oficina)
        <div class="px-2.5 py-1.5 rounded-2 mb-2.5 border d-flex flex-wrap gap-3" style="background-color: #f8fafc; font-size: 0.75rem;">
            <div><span class="text-muted">Oficina:</span> <strong class="text-dark">{{ $activo->oficina->nombre_oficina }}</strong></div>
            <div><span class="text-muted">Categoría:</span> <strong class="text-dark">{{ \App\Models\Mantenimiento::MANTENIBLE_TYPES[$mantenibleType] ?? $mantenibleType }}</strong></div>
        </div>
        @endif

        <div class="row g-2 mb-4">
            <div class="col-md-4">
                <label class="form-label fw-semibold mb-1 small">Tipo Mantenimiento <span class="text-danger">*</span></label>
                <select name="tipo_mantenimiento" class="form-select form-select-sm" required>
                    @foreach(\App\Models\Mantenimiento::TIPOS as $tipo)
                        <option value="{{ $tipo }}">{{ $tipo }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold mb-1 small">Fecha <span class="text-danger">*</span></label>
                <input type="date" name="fecha_mantenimiento" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="col-md-5">
                <label class="form-label fw-semibold mb-1 small">Técnico</label>
                <select name="tecnico_id" class="form-select form-select-sm">
                    <option value="">Usuario actual</option>
                    @foreach($tecnicos as $tec)
                        <option value="{{ $tec->id }}" {{ auth()->id() == $tec->id ? 'selected' : '' }}>{{ $tec->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mb-2">
            <label class="form-label fw-semibold mb-1 small">Descripción del Mantenimiento <span class="text-danger">*</span></label>
            <textarea name="descripcion_mantenimiento" class="form-control form-control-sm" rows="2" placeholder="Detalle del servicio realizado..." required></textarea>
        </div>

        <div class="row g-2 mb-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold mb-1 small">Fallas Detectadas</label>
                <textarea name="fallas_detectadas" class="form-control form-control-sm" rows="2" placeholder="Ninguna / detalle de fallas..."></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold mb-1 small">Soluciones Aplicadas</label>
                <textarea name="soluciones_aplicadas" class="form-control form-control-sm" rows="2" placeholder="Limpieza, cambio de pieza, ajuste..."></textarea>
            </div>
        </div>

        <div>
            <label class="form-label fw-semibold mb-1 small">Observaciones</label>
            <textarea name="observaciones" class="form-control form-control-sm" rows="2" placeholder="Observaciones adicionales..."></textarea>
        </div>
    </div>

    <div class="modal-footer py-2 px-3 bg-light border-top d-flex justify-content-between">
        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-sm btn-primary px-3">
            <i class="bi bi-save me-1"></i>Guardar Mantenimiento
        </button>
    </div>
</form>
