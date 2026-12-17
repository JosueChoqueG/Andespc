@php
    $assetsMap = [
        'equipo' => $equipos->map(fn($e) => ['id' => $e->id, 'label' => "{$e->nombre_dispositivo} (" . ($e->numero_serie ?: 'S/N') . ")"]),
        'impresora' => $impresoras->map(fn($i) => ['id' => $i->id, 'label' => trim(($i->marca?->nombre_marca ?? '') . ' ' . ($i->modelo?->nombre_modelo ?? '')) . " - {$i->tipo_impresora} (" . ($i->serie_impresora ?: 'S/N') . ")"]),
        'contabillete' => $contabilletes->map(fn($c) => ['id' => $c->id, 'label' => trim(($c->marca?->nombre_marca ?? '') . ' ' . ($c->modelo?->nombre_modelo ?? '')) . " (" . ($c->serie_contabilletes ?: 'S/N') . ")"]),
    ];
@endphp

<div class="modal-header py-2.5 px-3 text-dark border-0" style="background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);">
    <div class="d-flex align-items-center gap-2">
        <div class="rounded-2 d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; background: rgba(255,255,255,0.35);">
            <i class="bi bi-pencil-square text-dark fs-6"></i>
        </div>
        <div>
            <h6 class="modal-title fw-bold text-dark mb-0" style="font-size: 0.95rem;">Editar Mantenimiento #{{ $mantenimiento->id }}</h6>
            <div class="text-dark text-opacity-75" style="font-size: 0.74rem;">
                {{ \App\Models\Mantenimiento::MANTENIBLE_TYPES[$mantenimiento->mantenible_type] ?? $mantenimiento->mantenible_type }} · {{ $mantenimiento->fecha_mantenimiento?->format('d/m/Y') }}
            </div>
        </div>
    </div>
    <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal" aria-label="Cerrar"></button>
</div>

<form id="form-mantenimiento-modal" action="{{ route('admin.mantenimientos.update', $mantenimiento) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="modal-body p-3 bg-light bg-opacity-50" style="font-size: 0.82rem; max-height: 78vh; overflow-y: auto;">
        <div id="modal-mantenimiento-errors" class="alert alert-danger py-2 px-3 small d-none mb-2.5"></div>

        <div class="border rounded-3 p-2.5 mb-2.5 bg-white shadow-xs" style="border-left: 3px solid #f59e0b !important;">
            <div class="text-warning-emphasis fw-bold mb-2" style="font-size: 0.76rem; letter-spacing: 0.4px;">
                <i class="bi bi-pc-display me-1"></i> 1. ACTIVO Y FECHA
            </div>
            <div class="row g-2">
                <div class="col-md-4">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Categoría <span class="text-danger">*</span></label>
                    <select name="mantenible_type" id="modal_mantenible_type" class="form-select form-select-sm" required
                            data-assets='@json($assetsMap)' data-selected-id="{{ $mantenimiento->mantenible_id }}">
                        @foreach(\App\Models\Mantenimiento::MANTENIBLE_TYPES as $key => $label)
                            <option value="{{ $key }}" {{ $mantenimiento->mantenible_type === $key ? 'selected' : '' }}>{{ $label }}</option>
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
                            <option value="{{ $tipo }}" {{ $mantenimiento->tipo_mantenimiento === $tipo ? 'selected' : '' }}>{{ $tipo }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Fecha <span class="text-danger">*</span></label>
                    <input type="date" name="fecha_mantenimiento" class="form-control form-control-sm" value="{{ $mantenimiento->fecha_mantenimiento?->format('Y-m-d') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Técnico</label>
                    <select name="tecnico_id" class="form-select form-select-sm">
                        <option value="">Usuario actual</option>
                        @foreach($tecnicos as $tec)
                            <option value="{{ $tec->id }}" {{ $mantenimiento->tecnico_id == $tec->id ? 'selected' : '' }}>{{ $tec->name }}</option>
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
                <textarea name="descripcion_mantenimiento" class="form-control form-control-sm" rows="2" required>{{ $mantenimiento->descripcion_mantenimiento }}</textarea>
            </div>
            <div class="row g-2 mb-2">
                <div class="col-md-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Fallas Detectadas</label>
                    <textarea name="fallas_detectadas" class="form-control form-control-sm" rows="2">{{ $mantenimiento->fallas_detectadas }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Soluciones Aplicadas</label>
                    <textarea name="soluciones_aplicadas" class="form-control form-control-sm" rows="2">{{ $mantenimiento->soluciones_aplicadas }}</textarea>
                </div>
            </div>
            <div>
                <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Observaciones</label>
                <textarea name="observaciones" class="form-control form-control-sm" rows="2">{{ $mantenimiento->observaciones }}</textarea>
            </div>
        </div>
    </div>

    <div class="modal-footer py-2 px-3 bg-white border-top d-flex justify-content-between">
        <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-warning btn-sm px-3 text-dark fw-semibold">
            <i class="bi bi-check-circle me-1"></i>Guardar Cambios
        </button>
    </div>
</form>
