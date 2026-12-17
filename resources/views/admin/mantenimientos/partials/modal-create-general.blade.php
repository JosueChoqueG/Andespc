@php
    $assetsMap = [
        'equipo' => $equipos->map(fn($e) => ['id' => $e->id, 'label' => "{$e->nombre_dispositivo} (" . ($e->numero_serie ?: 'S/N') . ")"]),
        'impresora' => $impresoras->map(fn($i) => ['id' => $i->id, 'label' => trim(($i->marca?->nombre_marca ?? '') . ' ' . ($i->modelo?->nombre_modelo ?? '')) . " - {$i->tipo_impresora} (" . ($i->serie_impresora ?: 'S/N') . ")"]),
        'contabillete' => $contabilletes->map(fn($c) => ['id' => $c->id, 'label' => trim(($c->marca?->nombre_marca ?? '') . ' ' . ($c->modelo?->nombre_modelo ?? '')) . " (" . ($c->serie_contabilletes ?: 'S/N') . ")"]),
    ];
@endphp

<div class="modal-header py-2.5 px-3 text-white border-0" style="background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);">
    <div class="d-flex align-items-center gap-2">
        <div class="rounded-2 d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; background: rgba(255,255,255,0.18);">
            <i class="bi bi-tools text-white fs-6"></i>
        </div>
        <div>
            <h6 class="modal-title fw-bold text-white mb-0" style="font-size: 0.95rem;">Nuevo Mantenimiento</h6>
            <div class="text-white-50" style="font-size: 0.74rem;">Registrar intervención preventiva o correctiva</div>
        </div>
    </div>
    <button type="button" class="btn-close btn-close-white btn-sm" data-bs-dismiss="modal" aria-label="Cerrar"></button>
</div>

<form id="form-mantenimiento-modal" action="{{ route('admin.mantenimientos.store') }}" method="POST">
    @csrf

    <div class="modal-body p-3 bg-light bg-opacity-50" style="font-size: 0.82rem; max-height: 78vh; overflow-y: auto;">
        <div id="modal-mantenimiento-errors" class="alert alert-danger py-2 px-3 small d-none mb-2.5"></div>

        <div class="border rounded-3 p-2.5 mb-2.5 bg-white shadow-xs" style="border-left: 3px solid #2563eb !important;">
            <div class="text-primary fw-bold mb-2" style="font-size: 0.76rem; letter-spacing: 0.4px;">
                <i class="bi bi-pc-display me-1"></i> 1. SELECCIÓN DE ACTIVO Y FECHA
            </div>
            <div class="row g-2">
                <div class="col-md-4">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Categoría de Activo <span class="text-danger">*</span></label>
                    <select name="mantenible_type" id="modal_mantenible_type" class="form-select form-select-sm" required
                            data-assets='@json($assetsMap)'>
                        @foreach(\App\Models\Mantenimiento::MANTENIBLE_TYPES as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-8">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Activo Específico <span class="text-danger">*</span></label>
                    <select name="mantenible_id" id="modal_mantenible_id" class="form-select form-select-sm modal-select2" required></select>
                </div>
                <div class="col-md-4">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Tipo Mantenimiento <span class="text-danger">*</span></label>
                    <select name="tipo_mantenimiento" class="form-select form-select-sm" required>
                        @foreach(\App\Models\Mantenimiento::TIPOS as $tipo)
                            <option value="{{ $tipo }}">{{ $tipo }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Fecha <span class="text-danger">*</span></label>
                    <input type="date" name="fecha_mantenimiento" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Técnico</label>
                    <select name="tecnico_id" class="form-select form-select-sm">
                        <option value="">Usuario actual</option>
                        @foreach($tecnicos as $tec)
                            <option value="{{ $tec->id }}" {{ auth()->id() == $tec->id ? 'selected' : '' }}>{{ $tec->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="border rounded-3 p-2.5 bg-white shadow-xs" style="border-left: 3px solid #10b981 !important;">
            <div class="text-success fw-bold mb-2" style="font-size: 0.76rem; letter-spacing: 0.4px;">
                <i class="bi bi-clipboard2-pulse me-1"></i> 2. DETALLE TÉCNICO
            </div>
            <div class="mb-2">
                <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Descripción <span class="text-danger">*</span></label>
                <textarea name="descripcion_mantenimiento" class="form-control form-control-sm" rows="2" placeholder="Detalle del servicio realizado..." required></textarea>
            </div>
            <div class="row g-2 mb-2">
                <div class="col-md-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Fallas Detectadas</label>
                    <textarea name="fallas_detectadas" class="form-control form-control-sm" rows="2" placeholder="Ninguna / detalle de fallas..."></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Soluciones Aplicadas</label>
                    <textarea name="soluciones_aplicadas" class="form-control form-control-sm" rows="2" placeholder="Limpieza, cambio de pasta térmica, ajuste..."></textarea>
                </div>
            </div>
            <div>
                <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Observaciones</label>
                <textarea name="observaciones" class="form-control form-control-sm" rows="2" placeholder="Observaciones adicionales..."></textarea>
            </div>
        </div>
    </div>

    <div class="modal-footer py-2 px-3 bg-white border-top d-flex justify-content-between">
        <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-primary btn-sm px-3 fw-semibold">
            <i class="bi bi-check-circle me-1"></i>Guardar Mantenimiento
        </button>
    </div>
</form>
