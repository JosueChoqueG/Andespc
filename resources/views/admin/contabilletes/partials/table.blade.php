<style>
    .table-contabilletes {
        font-size: 0.815rem;
    }
    .table-contabilletes th {
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        background-color: #f8fafc !important;
        color: #64748b;
        font-weight: 600;
        padding-top: 0.65rem !important;
        padding-bottom: 0.65rem !important;
    }
    .table-contabilletes td {
        padding-top: 0.5rem !important;
        padding-bottom: 0.5rem !important;
        vertical-align: middle;
    }
    .device-icon-box {
        width: 34px;
        height: 34px;
        min-width: 34px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .badge-subtle {
        font-size: 0.72rem;
        font-weight: 500;
        padding: 0.2rem 0.45rem;
    }
    .font-mono-compact {
        font-family: SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
        font-size: 0.73rem;
    }
    .btn-action-compact {
        padding: 0.25rem 0.45rem !important;
        font-size: 0.75rem !important;
    }
</style>

<div class="table-responsive shadow-sm rounded-3 border bg-white">
    <table class="table table-hover table-contabilletes align-middle mb-0">
        <thead class="text-nowrap border-bottom">
            <tr>
                <th class="ps-3">Contadora / Serie</th>
                <th>Modelo & Detección</th>
                <th>Capacidad & Velocidad</th>
                <th>Custodia & Ubicación</th>
                <th class="text-center">Estado</th>
                <th class="text-center pe-3">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($contabilletes as $contabillete)
            @php
                $estado = trim($contabillete->estado_contabilletes ?? '');
                $estadoConf = [
                    'Operativo'                 => ['bg' => 'success',   'text' => 'success',   'icon' => 'bi-check-circle-fill'],
                    'Operativo con Observacion' => ['bg' => 'warning',   'text' => 'warning',   'icon' => 'bi-exclamation-triangle-fill'],
                    'En mantenimiento'          => ['bg' => 'info',      'text' => 'info',      'icon' => 'bi-tools'],
                    'Fuera de servicio'         => ['bg' => 'danger',    'text' => 'danger',    'icon' => 'bi-slash-circle-fill'],
                    'Baja'                      => ['bg' => 'secondary', 'text' => 'secondary', 'icon' => 'bi-x-circle-fill'],
                ][$estado] ?? ['bg' => 'secondary', 'text' => 'secondary', 'icon' => 'bi-circle-fill'];
            @endphp
            <tr>
                {{-- 1. Contadora y Serie --}}
                <td class="ps-3 py-2">
                    <div class="d-flex align-items-center">
                        <div class="device-icon-box bg-success bg-opacity-10 text-success me-2.5">
                            <i class="bi bi-cash-coin fs-6"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-1.5 flex-wrap">
                                <span class="fw-bold text-dark">{{ $contabillete->marca_contabilletes ?: 'Contadora' }}</span>
                                <span class="badge bg-light text-muted border font-mono-compact py-0.5 px-1.5" title="Número de Serie">
                                    <i class="bi bi-upc-scan me-0.5 text-secondary"></i>{{ $contabillete->serie_contabilletes ?? 'S/N' }}
                                </span>
                            </div>
                            <div class="d-flex align-items-center gap-2 mt-0.5 text-muted small">
                                <span class="badge bg-success-subtle text-success border border-success-subtle badge-subtle">
                                    {{ $contabillete->tipo_contabilletes ?? 'Contabillete' }}
                                </span>
                                @if($contabillete->pantalla_contabilletes)
                                    <span class="text-muted" style="font-size: 0.70rem;" title="Tipo de Pantalla">
                                        <i class="bi bi-display me-0.5"></i>{{ $contabillete->pantalla_contabilletes }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </td>

                {{-- 2. Modelo & Sensores de Detección --}}
                <td class="py-2">
                    <div class="fw-medium text-dark text-truncate" style="max-width: 200px;" title="{{ $contabillete->modelo_contabilletes }}">
                        <i class="bi bi-tags text-muted me-1"></i>{{ $contabillete->modelo_contabilletes ?? 'Modelo N/A' }}
                    </div>
                    <div class="d-flex align-items-center gap-1 mt-1 flex-wrap">
                        @if($contabillete->tipo_deteccion)
                            <span class="badge bg-success-subtle text-success border border-success-subtle badge-subtle" title="Sensores de Detección Falsos (UV/MG/IR)">
                                <i class="bi bi-shield-check me-0.5"></i>{{ $contabillete->tipo_deteccion }}
                            </span>
                        @endif
                    </div>
                </td>

                {{-- 3. Capacidad & Velocidad --}}
                <td class="py-2">
                    <div class="d-flex align-items-center mb-0.5">
                        <i class="bi bi-speedometer2 text-primary me-1.5"></i>
                        <span class="fw-medium text-dark">{{ $contabillete->velocidad_contabilletes ?? 'Velocidad N/A' }}</span>
                    </div>
                    <div class="d-flex align-items-center gap-1 flex-wrap text-muted small">
                        @if($contabillete->capacidad_tolva)
                            <span class="badge bg-light text-muted border badge-subtle" title="Capacidad de Tolva">
                                Tolva: {{ $contabillete->capacidad_tolva }}
                            </span>
                        @endif
                        @if($contabillete->capacidad_bandeja)
                            <span class="badge bg-light text-muted border badge-subtle" title="Capacidad de Bandeja">
                                Bandeja: {{ $contabillete->capacidad_bandeja }}
                            </span>
                        @endif
                    </div>
                </td>

                {{-- 4. Custodia & Ubicación --}}
                <td class="py-2">
                    <div class="d-flex align-items-center text-truncate" style="max-width: 200px;">
                        <i class="bi bi-person-fill text-muted me-1.5 fs-7"></i>
                        <span class="fw-semibold text-dark text-truncate" title="{{ $contabillete->responsable?->nombre_responsable ?? 'Sin custodio' }}">
                            {{ $contabillete->responsable?->nombre_responsable ?? 'Sin asignar' }}
                        </span>
                    </div>
                    <div class="d-flex align-items-center text-muted small mt-0.5">
                        <i class="bi bi-geo-alt-fill text-danger me-1 fs-7"></i>
                        <span class="text-truncate" style="max-width: 190px;" title="{{ $contabillete->oficina?->agencia?->nombre_agencia ?? '' }} - {{ $contabillete->oficina?->nombre_oficina ?? 'Sin oficina' }}">
                            @if($contabillete->oficina?->agencia)
                                <strong class="text-secondary">{{ $contabillete->oficina->agencia->nombre_agencia }}</strong> /
                            @endif
                            {{ $contabillete->oficina?->nombre_oficina ?? 'Sin oficina' }}
                        </span>
                    </div>
                </td>

                {{-- 5. Estado & Mantenimiento --}}
                <td class="py-2 text-center text-nowrap">
                    <span class="badge bg-{{ $estadoConf['bg'] }}-subtle text-{{ $estadoConf['text'] }} border border-{{ $estadoConf['bg'] }}-subtle rounded-pill px-2.5 py-1 fw-semibold shadow-xs">
                        <i class="bi {{ $estadoConf['icon'] }} me-1" style="font-size: 0.68rem;"></i>{{ $contabillete->estado_contabilletes }}
                    </span>
                    @if($contabillete->ultimoMantenimiento?->fecha_mantenimiento)
                        <div class="text-muted mt-1 font-mono-compact" style="font-size: 0.70rem;" title="Último Mantenimiento">
                            <i class="bi bi-tools text-secondary me-0.5"></i>{{ \Carbon\Carbon::parse($contabillete->ultimoMantenimiento->fecha_mantenimiento)->format('d/m/Y') }}
                        </div>
                    @elseif($contabillete->fecha_adquisicion)
                        <div class="text-muted mt-1 font-mono-compact" style="font-size: 0.70rem;" title="Fecha de Adquisición">
                            <i class="bi bi-calendar3 me-0.5"></i>{{ \Carbon\Carbon::parse($contabillete->fecha_adquisicion)->format('d/m/Y') }}
                        </div>
                    @endif
                </td>

                {{-- 6. Acciones Compactas --}}
                <td class="py-2 pe-3 text-center text-nowrap">
                    <div class="btn-group btn-group-sm shadow-xs border rounded" role="group">
                        <button type="button" class="btn btn-light btn-action-compact text-info border-end btn-modal-contabillete"
                                data-bs-toggle="modal" data-bs-target="#modalContabillete"
                                data-url="{{ route('admin.contabilletes.show', $contabillete->id) }}" data-size="modal-auto"
                                title="Ver detalles">
                            <i class="bi bi-eye"></i>
                        </button>
                        <button type="button" class="btn btn-light btn-action-compact text-warning border-end btn-modal-contabillete"
                                data-bs-toggle="modal" data-bs-target="#modalContabillete"
                                data-url="{{ route('admin.contabilletes.edit', $contabillete->id) }}" data-size="modal-auto"
                                title="Editar">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button type="button" class="btn btn-light btn-action-compact text-primary border-end btn-modal-contabillete"
                                data-bs-toggle="modal" data-bs-target="#modalContabillete"
                                data-url="{{ route('admin.mantenimientos.create', ['mantenible_type' => 'contabillete', 'mantenible_id' => $contabillete->id]) }}" data-size="modal-auto"
                                title="Registrar Mantenimiento">
                            <i class="bi bi-tools"></i>
                        </button>
                        <button type="button" class="btn btn-light btn-action-compact text-secondary border-end btn-modal-contabillete"
                                data-bs-toggle="modal" data-bs-target="#modalContabillete"
                                data-url="{{ route('admin.mantenimientos.index', ['mantenible_type' => 'contabillete', 'mantenible_id' => $contabillete->id]) }}" data-size="modal-auto"
                                title="Historial de Mantenimientos">
                            <i class="bi bi-clock-history"></i>
                        </button>
                        <a href="{{ route('admin.contabilletes.hoja-vida', $contabillete->id) }}" 
                           class="btn btn-light btn-action-compact text-danger" title="Descargar Hoja de Vida (PDF)" target="_blank">
                            <i class="bi bi-file-earmark-pdf"></i>
                        </a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-5 text-muted">
                    <div class="d-flex flex-column align-items-center">
                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mb-2" style="width: 60px; height: 60px;">
                            <i class="bi bi-cash-coin text-secondary fs-3"></i>
                        </div>
                        <h6 class="fw-semibold text-dark mb-1">No hay contadoras de billetes registradas</h6>
                        <p class="small text-muted mb-0">No se encontraron registros que coincidan con la búsqueda.</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Paginación Compacta -->
<div class="d-flex justify-content-between align-items-center mt-3 px-1">
    <div class="text-muted small">
        Mostrando <span class="fw-semibold text-dark">{{ $contabilletes->firstItem() ?? 0 }}</span> a <span class="fw-semibold text-dark">{{ $contabilletes->lastItem() ?? 0 }}</span> de <span class="fw-semibold text-dark">{{ $contabilletes->total() }}</span> contadoras
    </div>
    <div class="pagination-sm">
        {{ $contabilletes->links('pagination::bootstrap-5') }}
    </div>
</div>
