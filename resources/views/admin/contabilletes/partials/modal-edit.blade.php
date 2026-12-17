{{-- Modal Edit: Editar Contadora de Billetes --}}
<div class="modal-header py-2.5 px-3 text-dark border-0" style="background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);">
    <div class="d-flex align-items-center gap-2">
        <div class="rounded-2 d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; background: rgba(255,255,255,0.35);">
            <i class="bi bi-pencil-square text-dark fs-6"></i>
        </div>
        <div>
            <h6 class="modal-title fw-bold text-dark mb-0" style="font-size: 0.95rem;">
                Editar Contadora: {{ $contabillete->marca_contabilletes }} {{ $contabillete->modelo_contabilletes }}
            </h6>
            <div class="text-dark text-opacity-75" style="font-size: 0.74rem;">
                S/N: <strong>{{ $contabillete->serie_contabilletes }}</strong> &bull; {{ $contabillete->oficina->nombre_oficina ?? 'Sin oficina' }}
            </div>
        </div>
    </div>
    <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal" aria-label="Cerrar"></button>
</div>

<form action="{{ route('admin.contabilletes.update', $contabillete->id) }}" method="POST" id="form-editar-contabillete-modal">
    @csrf
    @method('PUT')

    <div class="modal-body p-3 bg-light bg-opacity-50" style="max-height: 78vh; overflow-y: auto; font-size: 0.82rem;">
        <div id="modal-contabillete-errors" class="alert alert-danger py-2 px-3 small d-none mb-2.5"></div>

        {{-- Sección 1: Identificación y Asignación --}}
        <div class="border rounded-3 p-2.5 mb-2.5 bg-white shadow-xs" style="border-left: 3px solid #f59e0b !important;">
            <div class="text-warning-emphasis fw-bold mb-2 d-flex align-items-center gap-1" style="font-size: 0.76rem; letter-spacing: 0.4px;">
                <i class="bi bi-tag-fill"></i> 1. IDENTIFICACIÓN Y ASIGNACIÓN
            </div>
            <div class="row g-2">
                <div class="col-md-4 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Oficina <span class="text-danger">*</span></label>
                    <select name="oficina_id" class="form-select form-select-sm modal-select2" required>
                        <option value="">— Seleccionar —</option>
                        @foreach($oficinas as $oficina)
                            <option value="{{ $oficina->id }}" {{ old('oficina_id', $contabillete->oficina_id) == $oficina->id ? 'selected' : '' }}>
                                {{ $oficina->nombre_oficina }} ({{ $oficina->agencia->nombre_agencia ?? 'N/A' }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Responsable</label>
                    <select name="responsable_id" class="form-select form-select-sm modal-select2">
                        <option value="">— Sin asignar —</option>
                        @foreach($responsables as $responsable)
                            <option value="{{ $responsable->id }}" {{ old('responsable_id', $contabillete->responsable_id) == $responsable->id ? 'selected' : '' }}>
                                {{ $responsable->nombre_responsable }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Tipo <span class="text-danger">*</span></label>
                    <input type="text" name="tipo_contabilletes" class="form-control form-control-sm"
                           value="{{ old('tipo_contabilletes', $contabillete->tipo_contabilletes) }}" required>
                </div>
                <div class="col-md-3 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Marca <span class="text-danger">*</span></label>
                    <select name="marca_id" class="form-select form-select-sm modal-select2" required>
                        <option value="">Seleccione Marca</option>
                        @foreach($marcas as $marca)
                            <option value="{{ $marca->id }}" {{ old('marca_id', $contabillete->marca_id) == $marca->id ? 'selected' : '' }}>{{ $marca->nombre_marca }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Modelo <span class="text-danger">*</span></label>
                    <select name="modelo_id" class="form-select form-select-sm modal-select2" required>
                        <option value="">Seleccione Modelo</option>
                        @foreach($modelos as $modelo)
                            <option value="{{ $modelo->id }}" {{ old('modelo_id', $contabillete->modelo_id) == $modelo->id ? 'selected' : '' }}>
                                {{ $modelo->nombre_modelo }} ({{ $modelo->marca->nombre_marca ?? '' }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">N° Serie <span class="text-danger">*</span></label>
                    <input type="text" name="serie_contabilletes" class="form-control form-control-sm font-monospace"
                           value="{{ old('serie_contabilletes', $contabillete->serie_contabilletes) }}" required>
                </div>
                <div class="col-md-3 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Estado</label>
                    <select name="estado_contabilletes" class="form-select form-select-sm">
                        @foreach(\App\Models\Contabillete::ESTADO_CONTABILLETE as $est)
                            <option value="{{ $est }}" {{ old('estado_contabilletes', $contabillete->estado_contabilletes) == $est ? 'selected' : '' }}>{{ $est }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- Sección 2: Especificaciones Técnicas --}}
        <div class="border rounded-3 p-2.5 bg-white shadow-xs" style="border-left: 3px solid #10b981 !important;">
            <div class="fw-bold mb-2 d-flex align-items-center gap-1" style="font-size: 0.76rem; letter-spacing: 0.4px; color: #10b981;">
                <i class="bi bi-sliders"></i> 2. ESPECIFICACIONES TÉCNICAS
            </div>
            <div class="row g-2">
                <div class="col-md-4 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Velocidad Conteo</label>
                    <input type="text" name="velocidad_contabilletes" class="form-control form-control-sm"
                           value="{{ old('velocidad_contabilletes', $contabillete->velocidad_contabilletes) }}" placeholder="1000 billetes/min">
                </div>
                <div class="col-md-4 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Capacidad Tolva</label>
                    <input type="number" name="capacidad_tolva" class="form-control form-control-sm"
                           value="{{ old('capacidad_tolva', $contabillete->capacidad_tolva) }}" min="0">
                </div>
                <div class="col-md-4 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Capacidad Bandeja</label>
                    <input type="number" name="capacidad_bandeja" class="form-control form-control-sm"
                           value="{{ old('capacidad_bandeja', $contabillete->capacidad_bandeja) }}" min="0">
                </div>
                <div class="col-md-4 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Detección Falsos</label>
                    <input type="text" name="tipo_deteccion" class="form-control form-control-sm"
                           value="{{ old('tipo_deteccion', $contabillete->tipo_deteccion) }}" placeholder="UV / MG / IR / CIS">
                </div>
                <div class="col-md-4 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Pantalla</label>
                    <input type="text" name="pantalla_contabilletes" class="form-control form-control-sm"
                           value="{{ old('pantalla_contabilletes', $contabillete->pantalla_contabilletes) }}" placeholder="LCD / LED">
                </div>
                <div class="col-md-4 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">F. Adquisición</label>
                    <input type="date" name="fecha_adquisicion" class="form-control form-control-sm"
                           value="{{ old('fecha_adquisicion', $contabillete->fecha_adquisicion ? $contabillete->fecha_adquisicion->format('Y-m-d') : '') }}">
                </div>
            </div>
        </div>
    </div>

    <div class="modal-footer py-2 px-3 bg-white border-top d-flex justify-content-between align-items-center">
        <span class="text-muted" style="font-size: 0.74rem;"><i class="bi bi-info-circle me-1"></i>Campos con <strong class="text-danger">*</strong> obligatorios</span>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-warning btn-sm px-3 text-dark fw-semibold">
                <i class="bi bi-check-circle me-1"></i>Guardar Cambios
            </button>
        </div>
    </div>
</form>
