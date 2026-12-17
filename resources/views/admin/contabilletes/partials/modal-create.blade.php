{{-- Modal Create: Nueva Contadora de Billetes --}}
<div class="modal-header py-2.5 px-3 text-white border-0" style="background: linear-gradient(135deg, #7c3aed 0%, #5b21b6 100%);">
    <div class="d-flex align-items-center gap-2">
        <div class="rounded-2 d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; background: rgba(255,255,255,0.18);">
            <i class="bi bi-cash-coin text-white fs-6"></i>
        </div>
        <div>
            <h6 class="modal-title fw-bold text-white mb-0" style="font-size: 0.95rem;">Nueva Contadora de Billetes</h6>
            <div class="text-white-50" style="font-size: 0.74rem;">Registrar contadora o detectora de billetes</div>
        </div>
    </div>
    <button type="button" class="btn-close btn-close-white btn-sm" data-bs-dismiss="modal" aria-label="Cerrar"></button>
</div>

<form action="{{ route('admin.contabilletes.store') }}" method="POST" id="form-crear-contabillete-modal">
    @csrf

    <div class="modal-body p-3 bg-light bg-opacity-50" style="max-height: 78vh; overflow-y: auto; font-size: 0.82rem;">
        <div id="modal-contabillete-errors" class="alert alert-danger py-2 px-3 small d-none mb-2.5"></div>

        {{-- Sección 1: Identificación y Asignación --}}
        <div class="border rounded-3 p-2.5 mb-2.5 bg-white shadow-xs" style="border-left: 3px solid #7c3aed !important;">
            <div class="fw-bold mb-2 d-flex align-items-center gap-1" style="font-size: 0.76rem; letter-spacing: 0.4px; color: #7c3aed;">
                <i class="bi bi-tag-fill"></i> 1. IDENTIFICACIÓN Y ASIGNACIÓN
            </div>
            <div class="row g-2">
                <div class="col-md-4 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Oficina <span class="text-danger">*</span></label>
                    <select name="oficina_id" class="form-select form-select-sm modal-select2" required>
                        <option value="">Seleccione Oficina</option>
                        @foreach($oficinas as $oficina)
                            <option value="{{ $oficina->id }}" {{ old('oficina_id') == $oficina->id ? 'selected' : '' }}>
                                {{ $oficina->nombre_oficina }} ({{ $oficina->agencia->nombre_agencia ?? 'N/A' }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Responsable</label>
                    <select name="responsable_id" class="form-select form-select-sm modal-select2">
                        <option value="">— Sin asignar —</option>
                        @foreach($responsables as $resp)
                            <option value="{{ $resp->id }}" {{ old('responsable_id') == $resp->id ? 'selected' : '' }}>
                                {{ $resp->nombre_responsable }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Tipo de Contadora <span class="text-danger">*</span></label>
                    <input type="text" name="tipo_contabilletes" class="form-control form-control-sm"
                           value="{{ old('tipo_contabilletes', 'Contadora de billetes') }}" required>
                </div>
                <div class="col-md-3 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Marca <span class="text-danger">*</span></label>
                    <select name="marca_id" class="form-select form-select-sm modal-select2" required>
                        <option value="">Seleccione Marca</option>
                        @foreach($marcas as $marca)
                            <option value="{{ $marca->id }}" {{ old('marca_id') == $marca->id ? 'selected' : '' }}>{{ $marca->nombre_marca }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Modelo <span class="text-danger">*</span></label>
                    <select name="modelo_id" class="form-select form-select-sm modal-select2" required>
                        <option value="">Seleccione Modelo</option>
                        @foreach($modelos as $modelo)
                            <option value="{{ $modelo->id }}" {{ old('modelo_id') == $modelo->id ? 'selected' : '' }}>
                                {{ $modelo->nombre_modelo }} ({{ $modelo->marca->nombre_marca ?? '' }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">N° de Serie <span class="text-danger">*</span></label>
                    <input type="text" name="serie_contabilletes" class="form-control form-control-sm font-monospace"
                           value="{{ old('serie_contabilletes') }}" placeholder="CB-XXXXX" required>
                </div>
                <div class="col-md-3 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Estado</label>
                    <select name="estado_contabilletes" class="form-select form-select-sm">
                        @foreach(\App\Models\Contabillete::ESTADO_CONTABILLETE as $est)
                            <option value="{{ $est }}" {{ old('estado_contabilletes', 'Operativo') === $est ? 'selected' : '' }}>{{ $est }}</option>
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
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Velocidad (billetes/min)</label>
                    <input type="text" name="velocidad_contabilletes" class="form-control form-control-sm"
                           value="{{ old('velocidad_contabilletes') }}" placeholder="1000 billetes/min">
                </div>
                <div class="col-md-4 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Capacidad Tolva</label>
                    <input type="number" name="capacidad_tolva" class="form-control form-control-sm"
                           value="{{ old('capacidad_tolva') }}" min="0" placeholder="300">
                </div>
                <div class="col-md-4 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Capacidad Bandeja</label>
                    <input type="number" name="capacidad_bandeja" class="form-control form-control-sm"
                           value="{{ old('capacidad_bandeja') }}" min="0" placeholder="200">
                </div>
                <div class="col-md-4 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Detección Falsos</label>
                    <input type="text" name="tipo_deteccion" class="form-control form-control-sm"
                           value="{{ old('tipo_deteccion') }}" placeholder="UV / MG / IR / CIS">
                </div>
                <div class="col-md-4 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Pantalla</label>
                    <input type="text" name="pantalla_contabilletes" class="form-control form-control-sm"
                           value="{{ old('pantalla_contabilletes') }}" placeholder="LCD Color / LED">
                </div>
                <div class="col-md-4 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Fecha Adquisición</label>
                    <input type="date" name="fecha_adquisicion" class="form-control form-control-sm"
                           value="{{ old('fecha_adquisicion') }}">
                </div>
            </div>
        </div>
    </div>

    <div class="modal-footer py-2 px-3 bg-white border-top d-flex justify-content-between align-items-center">
        <span class="text-muted" style="font-size: 0.74rem;"><i class="bi bi-info-circle me-1"></i>Campos con <strong class="text-danger">*</strong> obligatorios</span>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-sm px-3 fw-semibold text-white" style="background-color: #7c3aed;">
                <i class="bi bi-check-circle me-1"></i>Guardar Contadora
            </button>
        </div>
    </div>
</form>
