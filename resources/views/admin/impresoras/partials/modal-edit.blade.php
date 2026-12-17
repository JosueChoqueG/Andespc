{{-- Modal Edit: Editar Impresora --}}
<div class="modal-header py-2.5 px-3 text-dark border-0" style="background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);">
    <div class="d-flex align-items-center gap-2">
        <div class="rounded-2 d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; background: rgba(255,255,255,0.35);">
            <i class="bi bi-pencil-square text-dark fs-6"></i>
        </div>
        <div>
            <h6 class="modal-title fw-bold text-dark mb-0" style="font-size: 0.95rem;">
                Editar Impresora: {{ $impresora->marca_impresora }} {{ $impresora->modelo_impresora }}
            </h6>
            <div class="text-dark text-opacity-75" style="font-size: 0.74rem;">
                S/N: <strong>{{ $impresora->serie_impresora }}</strong> &bull; {{ $impresora->oficina->nombre_oficina ?? 'Sin oficina' }}
            </div>
        </div>
    </div>
    <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal" aria-label="Cerrar"></button>
</div>

<form action="{{ route('admin.impresoras.update', $impresora->id) }}" method="POST" id="form-editar-impresora-modal">
    @csrf
    @method('PUT')

    <div class="modal-body p-3 bg-light bg-opacity-50" style="max-height: 78vh; overflow-y: auto; font-size: 0.82rem;">
        <div id="modal-impresora-errors" class="alert alert-danger py-2 px-3 small d-none mb-2.5"></div>

        {{-- Sección 1: Identificación y Asignación --}}
        <div class="border rounded-3 p-2.5 mb-2.5 bg-white shadow-xs" style="border-left: 3px solid #f59e0b !important;">
            <div class="text-warning-emphasis fw-bold mb-2 d-flex align-items-center gap-1" style="font-size: 0.76rem; letter-spacing: 0.4px;">
                <i class="bi bi-tag-fill"></i> 1. IDENTIFICACIÓN Y ASIGNACIÓN
            </div>
            <div class="row g-2">
                <div class="col-md-4 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Oficina <span class="text-danger">*</span></label>
                    <select name="oficina_id" class="form-select form-select-sm modal-select2" required>
                        <option value="">Seleccione Oficina</option>
                        @foreach($oficinas as $oficina)
                            <option value="{{ $oficina->id }}" {{ old('oficina_id', $impresora->oficina_id) == $oficina->id ? 'selected' : '' }}>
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
                            <option value="{{ $resp->id }}" {{ old('responsable_id', $impresora->responsable_id) == $resp->id ? 'selected' : '' }}>
                                {{ $resp->nombre_responsable }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Tipo de Impresora <span class="text-danger">*</span></label>
                    <select name="tipo_impresora" class="form-select form-select-sm" required>
                        @php
                            $tipos = ['Multifuncional', 'Láser', 'Inyección', 'Escaner', 'Térmica POS'];
                            $tipoActual = old('tipo_impresora', $impresora->tipo_impresora);
                        @endphp
                        @if($tipoActual && !in_array($tipoActual, $tipos))
                            <option value="{{ $tipoActual }}" selected>{{ $tipoActual }}</option>
                        @endif
                        @foreach($tipos as $tipo)
                            <option value="{{ $tipo }}" {{ $tipoActual === $tipo ? 'selected' : '' }}>{{ $tipo }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Marca <span class="text-danger">*</span></label>
                    <select name="marca_id" class="form-select form-select-sm modal-select2" required>
                        <option value="">Seleccione Marca</option>
                        @foreach($marcas as $marca)
                            <option value="{{ $marca->id }}" {{ old('marca_id', $impresora->marca_id) == $marca->id ? 'selected' : '' }}>{{ $marca->nombre_marca }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Modelo <span class="text-danger">*</span></label>
                    <select name="modelo_id" class="form-select form-select-sm modal-select2" required>
                        <option value="">Seleccione Modelo</option>
                        @foreach($modelos as $modelo)
                            <option value="{{ $modelo->id }}" {{ old('modelo_id', $impresora->modelo_id) == $modelo->id ? 'selected' : '' }}>
                                {{ $modelo->nombre_modelo }} ({{ $modelo->marca->nombre_marca ?? '' }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">N° de Serie <span class="text-danger">*</span></label>
                    <input type="text" name="serie_impresora" class="form-control form-control-sm font-monospace"
                           value="{{ old('serie_impresora', $impresora->serie_impresora) }}" maxlength="20" required>
                </div>
                <div class="col-md-3 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Estado</label>
                    <select name="estado_impresora" class="form-select form-select-sm">
                        @foreach(\App\Models\Impresora::ESTADO_IMPRESORA as $est)
                            <option value="{{ $est }}" {{ old('estado_impresora', $impresora->estado_impresora) === $est ? 'selected' : '' }}>{{ $est }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- Sección 2: Conectividad y Red --}}
        <div class="border rounded-3 p-2.5 mb-2.5 bg-white shadow-xs" style="border-left: 3px solid #7c3aed !important;">
            <div class="fw-bold mb-2 d-flex align-items-center gap-1" style="font-size: 0.76rem; letter-spacing: 0.4px; color: #7c3aed;">
                <i class="bi bi-wifi"></i> 2. CONECTIVIDAD Y RED
            </div>
            <div class="row g-2">
                <div class="col-md-3 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Tipo Conexión</label>
                    <select name="tipo_conexion" class="form-select form-select-sm">
                        <option value="">Seleccione</option>
                        @foreach(\App\Models\Impresora::TIPO_CONEXION as $con)
                            <option value="{{ $con }}" {{ old('tipo_conexion', $impresora->tipo_conexion) === $con ? 'selected' : '' }}>{{ $con }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Nombre Host</label>
                    <input type="text" name="nombre_host" class="form-control form-control-sm"
                           value="{{ old('nombre_host', $impresora->nombre_host) }}" placeholder="PRN-OFICINA-01">
                </div>
                <div class="col-md-3 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Dirección IP</label>
                    <input type="text" name="direccion_ip" class="form-control form-control-sm font-monospace"
                           value="{{ old('direccion_ip', $impresora->direccion_ip) }}" placeholder="192.168.1.50">
                </div>
                <div class="col-md-3 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Fecha Adquisición</label>
                    <input type="date" name="fecha_adquisicion" class="form-control form-control-sm"
                           value="{{ old('fecha_adquisicion', $impresora->fecha_adquisicion?->format('Y-m-d')) }}">
                </div>
            </div>
        </div>

        {{-- Sección 3: Especificaciones y Consumibles --}}
        <div class="border rounded-3 p-2.5 bg-white shadow-xs" style="border-left: 3px solid #0d9488 !important;">
            <div class="fw-bold mb-2 d-flex align-items-center gap-1" style="font-size: 0.76rem; letter-spacing: 0.4px; color: #0d9488;">
                <i class="bi bi-droplet-half"></i> 3. ESPECIFICACIONES Y CONSUMIBLES
            </div>
            <div class="row g-2">
                <div class="col-md-3 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Velocidad</label>
                    <input type="text" name="velocidad_impresion" class="form-control form-control-sm"
                           value="{{ old('velocidad_impresion', $impresora->velocidad_impresion) }}" placeholder="40 ppm">
                </div>
                <div class="col-md-3 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Modelo Consumible</label>
                    <input type="text" name="modelo_consumible" class="form-control form-control-sm"
                           value="{{ old('modelo_consumible', $impresora->modelo_consumible) }}" placeholder="TK-3182">
                </div>
                <div class="col-md-3 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Tipo Consumible</label>
                    <input type="text" name="tipo_consumible" class="form-control form-control-sm"
                           value="{{ old('tipo_consumible', $impresora->tipo_consumible ?? 'Toner') }}">
                </div>
                <div class="col-md-3 col-sm-6">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Capacidad Impresión</label>
                    <input type="number" name="capacidad_impresion" class="form-control form-control-sm"
                           value="{{ old('capacidad_impresion', $impresora->capacidad_impresion) }}" min="0">
                </div>
                <div class="col-md-4 col-sm-4">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Contador Impresiones</label>
                    <input type="number" name="cantidad_impresion" class="form-control form-control-sm"
                           value="{{ old('cantidad_impresion', $impresora->cantidad_impresion ?? 0) }}" min="0">
                </div>
                <div class="col-md-4 col-sm-4">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Contador Escaneos</label>
                    <input type="number" name="cantidad_escaneo" class="form-control form-control-sm"
                           value="{{ old('cantidad_escaneo', $impresora->cantidad_escaneo ?? 0) }}" min="0">
                </div>
                <div class="col-md-4 col-sm-4">
                    <label class="form-label mb-0.5 fw-semibold text-secondary" style="font-size: 0.76rem;">Total Fallos</label>
                    <input type="number" name="cantidad_fallos" class="form-control form-control-sm"
                           value="{{ old('cantidad_fallos', $impresora->cantidad_fallos ?? 0) }}" min="0">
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
