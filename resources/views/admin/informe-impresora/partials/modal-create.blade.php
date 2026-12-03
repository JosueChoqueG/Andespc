@php
    $mapEstado = ['OPTIMO' => 'OPTIMO', 'BUENO' => 'BUENO', 'REGULAR' => 'REGULAR', 'DEFICIENTE' => 'DEFICIENTE', 'DE BAJA' => 'DEFICIENTE'];
    $estadoDefault = $mapEstado[$impresora->estado_impresora] ?? 'REGULAR';

    $incidenciaDefault = 'Es grato dirigirme a usted para saludarlo cordialmente e informarle sobre la impresora ' .
        $impresora->tipo_impresora . ' ' . $impresora->marca_impresora . ' ' . $impresora->modelo_impresora .
        ', con número de serie ' . $impresora->serie_impresora . '.' .
        ($impresora->oficina ? ' Dicho equipo fue asignado a la ' . $impresora->oficina->nombre_oficina . '.' : '') .
        ' El equipo presenta inconvenientes al realizar impresiones y/o copias.' .
        ($impresora->modelo_consumible ? ' Consumible: ' . $impresora->modelo_consumible . '.' : '');

    $contadorTexto = $impresora->cantidad_impresion ? number_format($impresora->cantidad_impresion) : 'N/A';
    $consumibleTexto = $impresora->modelo_consumible ? 'Verificar consumible ' . $impresora->modelo_consumible : 'Verificar nivel de consumible (tóner/tinta)';
    $procsDefault = [
        $consumibleTexto . ' (resultado)',
        'Prueba: Primera impresión (resultado)',
        'Prueba: Impresión múltiple (resultado)',
        'Prueba: Copia (resultado)',
        'Impresión de página de estado (total copias/impresiones: ' . $contadorTexto . ') [Página de estado]',
    ];

    $capacidadTexto = $impresora->capacidad_impresion ? number_format($impresora->capacidad_impresion) : null;
    $contadorObs    = $impresora->cantidad_impresion   ? number_format($impresora->cantidad_impresion)   : null;
    $observDefault  = 'Se realizaron pruebas de impresión, copias y se reinició el equipo.';
    if ($capacidadTexto && $contadorObs) {
        $observDefault .= "\nEl equipo " . $impresora->marca_impresora . ' ' . $impresora->modelo_impresora
            . ' (serie: ' . $impresora->serie_impresora . ')'
            . ' registra actualmente ' . $contadorObs . ' copias/impresiones'
            . ' de una capacidad estimada de ' . $capacidadTexto . '. [Foto] [Página de Estado].';
    } elseif ($contadorObs) {
        $observDefault .= "\nEl equipo registra actualmente " . $contadorObs . ' copias/impresiones. [Foto] [Página de Estado].';
    }

    $recomDefault = '';
    if ($impresora->cantidad_impresion) {
        $recomDefault = 'Actualmente, el contador registra un total de ' . number_format($impresora->cantidad_impresion) . ' copias e impresiones.';
    }
    $recomDefault .= ($recomDefault ? ' ' : '') . 'Se recomienda realizar el mantenimiento correspondiente o remitirlo al proveedor si el equipo se encuentra dentro del periodo de garantía.';
@endphp

<div class="modal-header py-2 px-3 text-white border-0" style="background: linear-gradient(135deg, #1d2d44, #0d1b2a);">
    <div class="d-flex align-items-center gap-2">
        <div class="rounded-2 d-flex align-items-center justify-content-center" style="width: 30px; height: 30px; background: rgba(255,255,255,0.12);">
            <i class="bi bi-file-earmark-text text-warning"></i>
        </div>
        <div>
            <h6 class="modal-title mb-0 fw-semibold" style="font-size: 0.92rem;">Nuevo Informe Técnico</h6>
            <div class="text-white-50" style="font-size: 0.72rem;">
                {{ $impresora->marca_impresora }} {{ $impresora->modelo_impresora }} · S/N: {{ $impresora->serie_impresora ?? '—' }}
            </div>
        </div>
    </div>
    <button type="button" class="btn-close btn-close-white btn-sm" data-bs-dismiss="modal" aria-label="Cerrar"></button>
</div>

<form id="form-crear-informe-modal" action="{{ route('admin.informes-impresora.store', $impresora) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="tecnico_nombre" value="{{ $tecnico }}">

    <div class="modal-body p-3" style="font-size: 0.80rem; max-height: 75vh; overflow-y: auto;">
        <div id="modal-impresora-errors" class="alert alert-danger py-2 px-3 small d-none mb-2"></div>

        {{-- Franja compacta de contexto --}}
        <div class="d-flex flex-wrap gap-3 px-2.5 py-1.5 rounded-2 mb-3 border" style="background: rgba(42,157,143,0.08); border-left: 3px solid #2a9d8f !important; font-size: 0.75rem;">
            <div><span class="text-muted">Oficina:</span> <strong class="text-dark">{{ $impresora->oficina->nombre_oficina ?? '—' }}</strong></div>
            @if($impresora->modelo_consumible)
                <div><span class="text-muted">Consumible:</span> <strong class="text-dark">{{ $impresora->modelo_consumible }}</strong></div>
            @endif
            @if($impresora->cantidad_impresion)
                <div><span class="text-muted">Contador:</span> <strong class="text-dark">{{ number_format($impresora->cantidad_impresion) }}</strong></div>
            @endif
            <div><span class="text-muted">Técnico:</span> <strong class="text-dark">{{ $tecnico }}</strong></div>
        </div>

        {{-- 1. Datos del Informe --}}
        <div class="border rounded-2 p-2.5 mb-2.5 bg-white">
            <div class="fw-semibold text-dark mb-2 pb-1 border-bottom d-flex align-items-center gap-1.5" style="font-size: 0.78rem;">
                <i class="bi bi-calendar3 text-warning"></i> 1. Datos del Informe
            </div>
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-semibold mb-1 small">Fecha <span class="text-danger">*</span></label>
                    <input type="date" name="fecha_informe" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold mb-1 small">Tipo de Informe <span class="text-danger">*</span></label>
                    <select name="tipo_informe" class="form-select form-select-sm" required>
                        <option value="">— Seleccionar —</option>
                        @foreach(\App\Models\InformeImpresora::TIPOS_INFORME as $tipo)
                            <option value="{{ $tipo }}">{{ $tipo }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold mb-1 small">Copias</label>
                    <input type="number" name="contador_copias" min="0" class="form-control form-control-sm" value="{{ $impresora->cantidad_impresion }}" placeholder="0">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold mb-1 small">Estado <span class="text-danger">*</span></label>
                    <select name="estado_equipo" class="form-select form-select-sm" required>
                        @foreach(\App\Models\InformeImpresora::ESTADOS_EQUIPO as $val => $label)
                            <option value="{{ $val }}" {{ $estadoDefault == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 pb-1">
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" id="modal_en_garantia" name="en_garantia" value="1">
                        <label class="form-check-label fw-semibold small" for="modal_en_garantia">
                            <i class="bi bi-shield-check text-success"></i> Garantía
                        </label>
                    </div>
                </div>
            </div>
        </div>

        {{-- 2. Incidencias --}}
        <div class="border rounded-2 p-2.5 mb-2.5 bg-white">
            <div class="fw-semibold text-danger mb-1.5 pb-1 border-bottom d-flex align-items-center gap-1.5" style="font-size: 0.78rem;">
                <i class="bi bi-exclamation-octagon-fill"></i> 2. Incidencias <span class="text-danger">*</span>
            </div>
            <textarea name="incidencias" rows="2" class="form-control form-control-sm" required>{{ $incidenciaDefault }}</textarea>
        </div>

        {{-- 3. Procedimientos Realizados (lista dinámica) --}}
        <div class="border rounded-2 p-2.5 mb-2.5 bg-white">
            <div class="fw-semibold text-success mb-2 pb-1 border-bottom d-flex align-items-center justify-content-between" style="font-size: 0.78rem;">
                <span><i class="bi bi-list-check me-1"></i> 3. Procedimientos Realizados</span>
                <button type="button" class="btn btn-outline-success btn-sm py-0 px-2 btn-add-proc-modal" style="font-size: 0.72rem;">
                    <i class="bi bi-plus-circle me-1"></i>Agregar paso
                </button>
            </div>
            <div id="modal-procedimientos-container">
                @foreach($procsDefault as $i => $proc)
                <div class="d-flex gap-1.5 mb-1.5 modal-proc-item">
                    <span class="badge bg-secondary d-flex align-items-center justify-content-center modal-proc-num" style="min-width:24px;font-size:0.72rem;">{{ $i + 1 }}</span>
                    <input type="text" name="procedimientos[]" class="form-control form-control-sm" value="{{ $proc }}">
                    <button type="button" class="btn btn-outline-danger btn-sm py-0 px-1.5 btn-remove-proc-modal" title="Eliminar paso">
                        <i class="bi bi-trash" style="font-size:0.75rem;"></i>
                    </button>
                </div>
                @endforeach
            </div>
        </div>

        {{-- 4. Conclusión y Recomendaciones --}}
        <div class="border rounded-2 p-2.5 mb-2.5 bg-white">
            <div class="fw-semibold text-dark mb-2 pb-1 border-bottom d-flex align-items-center gap-1.5" style="font-size: 0.78rem;">
                <i class="bi bi-lightbulb-fill text-warning"></i> 4. Conclusión y Recomendaciones
            </div>
            <div class="row g-2">
                <div class="col-md-6">
                    <label class="form-label fw-semibold mb-1 small">Conclusión</label>
                    <textarea name="observaciones" rows="3" class="form-control form-control-sm">{{ $observDefault }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold mb-1 small">Recomendaciones</label>
                    <textarea name="recomendaciones" rows="3" class="form-control form-control-sm">{{ $recomDefault }}</textarea>
                </div>
            </div>
        </div>

        {{-- 5. Evidencias Fotográficas (opcionales) --}}
        <div class="border rounded-2 p-2.5 bg-white">
            <div class="fw-semibold text-primary mb-2 pb-1 border-bottom d-flex align-items-center justify-content-between" style="font-size: 0.78rem;">
                <span><i class="bi bi-camera-fill me-1"></i> 5. Evidencias Fotográficas</span>
                <small class="text-muted fw-normal">Opcionales</small>
            </div>
            <div class="row g-2">
                <div class="col-md-6">
                    <label class="form-label fw-semibold mb-1 small text-danger">Imagen 01 — Evidencia del problema</label>
                    <input type="file" name="imagen_01" class="form-control form-control-sm mb-1" accept="image/*"
                           onchange="if(this.files[0]){const r=new FileReader();r.onload=e=>{const p=document.getElementById('modal-prev-01');p.querySelector('img').src=e.target.result;p.style.display='block';};r.readAsDataURL(this.files[0]);}">
                    <div id="modal-prev-01" class="text-center mb-1" style="display:none"><img src="" class="img-fluid rounded" style="max-height:90px"></div>
                    <input type="text" name="imagen_01_caption" class="form-control form-control-sm" value="Se puede observar atasco de papel en el bloque D" placeholder="Descripción breve">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold mb-1 small text-primary">Imagen 02 — Página de estado</label>
                    <input type="file" name="imagen_02" class="form-control form-control-sm mb-1" accept="image/*"
                           onchange="if(this.files[0]){const r=new FileReader();r.onload=e=>{const p=document.getElementById('modal-prev-02');p.querySelector('img').src=e.target.result;p.style.display='block';};r.readAsDataURL(this.files[0]);}">
                    <div id="modal-prev-02" class="text-center mb-1" style="display:none"><img src="" class="img-fluid rounded" style="max-height:90px"></div>
                    <input type="text" name="imagen_02_caption" class="form-control form-control-sm" value="La imagen muestra todas las características y configuraciones preestablecidas en la impresora." placeholder="Descripción breve">
                </div>
            </div>
        </div>
    </div>

    <div class="modal-footer py-2 px-3 bg-light border-top">
        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-sm btn-success px-3">
            <i class="bi bi-save me-1"></i>Guardar Informe
        </button>
    </div>
</form>
