<style>
    .table-impresoras {
        font-size: 0.815rem;
    }
    .table-impresoras th {
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        background-color: #f8fafc !important;
        color: #64748b;
        font-weight: 600;
        padding-top: 0.65rem !important;
        padding-bottom: 0.65rem !important;
    }
    .table-impresoras td {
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
    <table class="table table-hover table-impresoras align-middle mb-0">
        <thead class="text-nowrap border-bottom">
            <tr>
                <th class="ps-3">Impresora / Serie</th>
                <th>Modelo & Consumible</th>
                <th>Conexión & Red</th>
                <th>Custodia & Ubicación</th>
                <th class="text-center">Estado</th>
                <th class="text-center pe-3">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($impresoras as $impresora)
            @php
                $estado = trim($impresora->estado_impresora ?? '');
                $estadoConf = [
                    'Operativo'                 => ['bg' => 'success',   'text' => 'success',   'icon' => 'bi-check-circle-fill'],
                    'Operativo con Observacion' => ['bg' => 'warning',   'text' => 'warning',   'icon' => 'bi-exclamation-triangle-fill'],
                    'En mantenimiento'          => ['bg' => 'info',      'text' => 'info',      'icon' => 'bi-tools'],
                    'Fuera de servicio'         => ['bg' => 'danger',    'text' => 'danger',    'icon' => 'bi-slash-circle-fill'],
                    'Baja'                      => ['bg' => 'secondary', 'text' => 'secondary', 'icon' => 'bi-x-circle-fill'],
                ][$estado] ?? ['bg' => 'secondary', 'text' => 'secondary', 'icon' => 'bi-circle-fill'];

                $iconosConexion = [
                    'USB'         => 'bi-usb-symbol text-primary',
                    'WIFI'        => 'bi-wifi text-success',
                    'WI-FI'       => 'bi-wifi text-success',
                    'ETHERNET'    => 'bi-diagram-3 text-info',
                    'WIFI-DIRECT' => 'bi-wifi text-warning',
                    'SERIAL'      => 'bi-plug text-warning',
                    'BLUETOOTH'   => 'bi-bluetooth text-primary',
                ];
                $iconConn = $iconosConexion[$impresora->tipo_conexion] ?? 'bi-plug text-secondary';
            @endphp
            <tr>
                {{-- 1. Impresora y Serie --}}
                <td class="ps-3 py-2">
                    <div class="d-flex align-items-center">
                        <div class="device-icon-box bg-primary bg-opacity-10 text-primary me-2.5">
                            <i class="bi bi-printer fs-6"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-1.5 flex-wrap">
                                <span class="fw-bold text-dark">{{ $impresora->marca_impresora ?: 'Impresora' }}</span>
                                <span class="badge bg-light text-muted border font-mono-compact py-0.5 px-1.5" title="Número de Serie">
                                    <i class="bi bi-upc-scan me-0.5 text-secondary"></i>{{ $impresora->serie_impresora ?? 'S/N' }}
                                </span>
                            </div>
                            <div class="d-flex align-items-center gap-2 mt-0.5 text-muted small">
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle badge-subtle">
                                    {{ $impresora->tipo_impresora ?? 'Estándar' }}
                                </span>
                                @if($impresora->nombre_host)
                                    <span class="font-mono-compact text-muted" style="font-size: 0.70rem;" title="Nombre de Host">
                                        <i class="bi bi-pc me-0.5"></i>{{ $impresora->nombre_host }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </td>

                {{-- 2. Modelo & Consumible --}}
                <td class="py-2">
                    <div class="fw-medium text-dark text-truncate" style="max-width: 200px;" title="{{ $impresora->modelo_impresora }}">
                        <i class="bi bi-tags text-muted me-1"></i>{{ $impresora->modelo_impresora ?? 'Modelo N/A' }}
                    </div>
                    <div class="d-flex align-items-center gap-1 mt-1 flex-wrap">
                        @if($impresora->modelo_consumible)
                            <span class="badge bg-secondary-subtle text-secondary border badge-subtle" title="Modelo de Consumible / Tóner">
                                <i class="bi bi-droplet-half me-0.5 text-primary"></i>{{ $impresora->modelo_consumible }}
                            </span>
                        @endif
                        @if($impresora->velocidad_impresion)
                            <span class="badge bg-light text-muted border badge-subtle" title="Velocidad">
                                <i class="bi bi-speedometer2 me-0.5"></i>{{ $impresora->velocidad_impresion }}
                            </span>
                        @endif
                    </div>
                </td>

                {{-- 3. Conexión & Red --}}
                <td class="py-2">
                    <div class="d-flex align-items-center mb-0.5">
                        <i class="bi {{ $iconConn }} me-1.5"></i>
                        <span class="fw-medium text-dark">{{ $impresora->tipo_conexion ?? 'N/A' }}</span>
                    </div>
                    @if($impresora->direccion_ip)
                        <span class="badge bg-light text-primary border font-mono-compact py-0.5 px-1.5" title="Dirección IP">
                            <i class="bi bi-hdd-network me-0.5"></i>{{ $impresora->direccion_ip }}
                        </span>
                    @else
                        <span class="text-muted small">Sin IP asignada</span>
                    @endif
                </td>

                {{-- 4. Custodia & Ubicación --}}
                <td class="py-2">
                    <div class="d-flex align-items-center text-truncate" style="max-width: 200px;">
                        <i class="bi bi-person-fill text-muted me-1.5 fs-7"></i>
                        <span class="fw-semibold text-dark text-truncate" title="{{ $impresora->responsable?->nombre_responsable ?? 'Sin custodio' }}">
                            {{ $impresora->responsable?->nombre_responsable ?? 'Sin asignar' }}
                        </span>
                    </div>
                    <div class="d-flex align-items-center text-muted small mt-0.5">
                        <i class="bi bi-geo-alt-fill text-danger me-1 fs-7"></i>
                        <span class="text-truncate" style="max-width: 190px;" title="{{ $impresora->oficina?->agencia?->nombre_agencia ?? '' }} - {{ $impresora->oficina?->nombre_oficina ?? 'Sin oficina' }}">
                            @if($impresora->oficina?->agencia)
                                <strong class="text-secondary">{{ $impresora->oficina->agencia->nombre_agencia }}</strong> /
                            @endif
                            {{ $impresora->oficina?->nombre_oficina ?? 'Sin oficina' }}
                        </span>
                    </div>
                </td>

                {{-- 5. Estado & Mantenimiento --}}
                <td class="py-2 text-center text-nowrap">
                    <span class="badge bg-{{ $estadoConf['bg'] }}-subtle text-{{ $estadoConf['text'] }} border border-{{ $estadoConf['bg'] }}-subtle rounded-pill px-2.5 py-1 fw-semibold shadow-xs">
                        <i class="bi {{ $estadoConf['icon'] }} me-1" style="font-size: 0.68rem;"></i>{{ $impresora->estado_impresora }}
                    </span>
                    @if($impresora->ultimoMantenimiento?->fecha_mantenimiento)
                        <div class="text-muted mt-1 font-mono-compact" style="font-size: 0.70rem;" title="Último Mantenimiento">
                            <i class="bi bi-tools text-secondary me-0.5"></i>{{ \Carbon\Carbon::parse($impresora->ultimoMantenimiento->fecha_mantenimiento)->format('d/m/Y') }}
                        </div>
                    @elseif($impresora->fecha_adquisicion)
                        <div class="text-muted mt-1 font-mono-compact" style="font-size: 0.70rem;" title="Fecha de Adquisición">
                            <i class="bi bi-calendar3 me-0.5"></i>{{ \Carbon\Carbon::parse($impresora->fecha_adquisicion)->format('d/m/Y') }}
                        </div>
                    @endif
                </td>

                {{-- 6. Acciones Compactas --}}
                <td class="py-2 pe-3 text-center text-nowrap">
                    <div class="btn-group btn-group-sm shadow-xs border rounded" role="group">
                        <button type="button" class="btn btn-light btn-action-compact text-info border-end btn-modal-impresora"
                                data-bs-toggle="modal" data-bs-target="#modalImpresora"
                                data-url="{{ route('admin.impresoras.show', $impresora->id) }}" data-size="modal-auto"
                                title="Ver detalles">
                            <i class="bi bi-eye"></i>
                        </button>
                        <button type="button" class="btn btn-light btn-action-compact text-warning border-end btn-modal-impresora"
                                data-bs-toggle="modal" data-bs-target="#modalImpresora"
                                data-url="{{ route('admin.impresoras.edit', $impresora->id) }}" data-size="modal-auto"
                                title="Editar">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button type="button" class="btn btn-light btn-action-compact text-primary border-end btn-modal-impresora"
                                data-bs-toggle="modal" data-bs-target="#modalImpresora"
                                data-url="{{ route('admin.mantenimientos.create', ['mantenible_type' => 'impresora', 'mantenible_id' => $impresora->id]) }}" data-size="modal-auto"
                                title="Registrar Mantenimiento">
                            <i class="bi bi-tools"></i>
                        </button>
                        <button type="button" class="btn btn-light btn-action-compact text-secondary border-end btn-modal-impresora"
                                data-bs-toggle="modal" data-bs-target="#modalImpresora"
                                data-url="{{ route('admin.mantenimientos.index', ['mantenible_type' => 'impresora', 'mantenible_id' => $impresora->id]) }}" data-size="modal-auto"
                                title="Historial de Mantenimientos">
                            <i class="bi bi-clock-history"></i>
                        </button>
                        <button type="button" class="btn btn-light btn-action-compact text-success border-end btn-modal-impresora"
                                data-bs-toggle="modal" data-bs-target="#modalImpresora"
                                data-url="{{ route('admin.informes-impresora.create', $impresora->id) }}" data-size="modal-auto"
                                title="Nuevo Informe">
                            <i class="bi bi-file-earmark-text"></i>
                        </button>
                        <a href="{{ route('admin.impresoras.hoja-vida', $impresora->id) }}" 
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
                            <i class="bi bi-printer text-secondary fs-3"></i>
                        </div>
                        <h6 class="fw-semibold text-dark mb-1">No hay impresoras registradas</h6>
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
        Mostrando <span class="fw-semibold text-dark">{{ $impresoras->firstItem() ?? 0 }}</span> a <span class="fw-semibold text-dark">{{ $impresoras->lastItem() ?? 0 }}</span> de <span class="fw-semibold text-dark">{{ $impresoras->total() }}</span> impresoras
    </div>
    <div class="pagination-sm">
        {{ $impresoras->links('pagination::bootstrap-5') }}
    </div>
</div>
