<style>
    .table-termicas {
        font-size: 0.815rem;
    }
    .table-termicas th {
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        background-color: #f8fafc !important;
        color: #64748b;
        font-weight: 600;
        padding-top: 0.65rem !important;
        padding-bottom: 0.65rem !important;
    }
    .table-termicas td {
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
    <table class="table table-hover table-termicas align-middle mb-0">
        <thead class="text-nowrap border-bottom">
            <tr>
                <th class="ps-3">Ticketera / Serie</th>
                <th>Modelo & Consumible</th>
                <th>Conexión & Red</th>
                <th>Custodia & Ubicación</th>
                <th class="text-center">Estado</th>
                <th class="text-center pe-3">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($termicas as $termica)
            @php
                $estado = strtoupper(trim($termica->estado_termica ?? ''));
                $estadoConf = [
                    'OPTIMO'     => ['bg' => 'success', 'text' => 'success', 'icon' => 'bi-check-circle-fill'],
                    'BUENO'      => ['bg' => 'info',    'text' => 'info',    'icon' => 'bi-hand-thumbs-up-fill'],
                    'REGULAR'    => ['bg' => 'warning', 'text' => 'warning', 'icon' => 'bi-exclamation-triangle-fill'],
                    'DEFICIENTE' => ['bg' => 'danger',  'text' => 'danger',  'icon' => 'bi-slash-circle-fill'],
                    'DE BAJA'    => ['bg' => 'secondary','text' => 'secondary','icon' => 'bi-x-circle-fill'],
                ][$estado] ?? ['bg' => 'secondary', 'text' => 'secondary', 'icon' => 'bi-circle-fill'];

                $iconosConexion = [
                    'USB'       => 'bi-usb-symbol text-primary',
                    'WI-FI'     => 'bi-wifi text-success',
                    'ETHERNET'  => 'bi-diagram-3 text-info',
                    'SERIAL'    => 'bi-plug text-warning',
                    'BLUETOOTH' => 'bi-bluetooth text-primary'
                ];
                $iconConn = $iconosConexion[$termica->tipo_conexion] ?? 'bi-plug text-secondary';
            @endphp
            <tr>
                {{-- 1. Ticketera y Serie --}}
                <td class="ps-3 py-2">
                    <div class="d-flex align-items-center">
                        <div class="device-icon-box bg-info bg-opacity-10 text-info me-2.5">
                            <i class="bi bi-receipt fs-6"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-1.5 flex-wrap">
                                <span class="fw-bold text-dark">{{ $termica->marca_termica ?: 'Ticketera' }}</span>
                                <span class="badge bg-light text-muted border font-mono-compact py-0.5 px-1.5" title="Número de Serie">
                                    <i class="bi bi-upc-scan me-0.5 text-secondary"></i>{{ $termica->serie_termica ?? 'S/N' }}
                                </span>
                            </div>
                            <div class="d-flex align-items-center gap-2 mt-0.5 text-muted small">
                                <span class="badge bg-info-subtle text-info border border-info-subtle badge-subtle">
                                    {{ $termica->tipo_termica ?? 'Térmica' }}
                                </span>
                                @if($termica->nombre_host)
                                    <span class="font-mono-compact text-muted" style="font-size: 0.70rem;" title="Nombre de Host">
                                        <i class="bi bi-pc me-0.5"></i>{{ $termica->nombre_host }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </td>

                {{-- 2. Modelo & Consumible --}}
                <td class="py-2">
                    <div class="fw-medium text-dark text-truncate" style="max-width: 200px;" title="{{ $termica->modelo_termica }}">
                        <i class="bi bi-tags text-muted me-1"></i>{{ $termica->modelo_termica ?? 'Modelo N/A' }}
                    </div>
                    <div class="d-flex align-items-center gap-1 mt-1 flex-wrap">
                        @if($termica->modelo_consumible)
                            <span class="badge bg-secondary-subtle text-secondary border badge-subtle" title="Consumible / Papel Térmico">
                                <i class="bi bi-journal-text me-0.5 text-primary"></i>{{ $termica->modelo_consumible }}
                            </span>
                        @endif
                        @if($termica->velocidad_impresion)
                            <span class="badge bg-light text-muted border badge-subtle" title="Velocidad">
                                <i class="bi bi-speedometer2 me-0.5"></i>{{ $termica->velocidad_impresion }}
                            </span>
                        @endif
                    </div>
                </td>

                {{-- 3. Conexión & Red --}}
                <td class="py-2">
                    <div class="d-flex align-items-center mb-0.5">
                        <i class="bi {{ $iconConn }} me-1.5"></i>
                        <span class="fw-medium text-dark">{{ $termica->tipo_conexion ?? 'N/A' }}</span>
                    </div>
                    @if($termica->direccion_ip)
                        <span class="badge bg-light text-primary border font-mono-compact py-0.5 px-1.5" title="Dirección IP">
                            <i class="bi bi-hdd-network me-0.5"></i>{{ $termica->direccion_ip }}
                        </span>
                    @else
                        <span class="text-muted small">Sin IP asignada</span>
                    @endif
                </td>

                {{-- 4. Custodia & Ubicación --}}
                <td class="py-2">
                    <div class="d-flex align-items-center text-truncate" style="max-width: 200px;">
                        <i class="bi bi-person-fill text-muted me-1.5 fs-7"></i>
                        <span class="fw-semibold text-dark text-truncate" title="{{ $termica->responsable?->nombre_responsable ?? 'Sin custodio' }}">
                            {{ $termica->responsable?->nombre_responsable ?? 'Sin asignar' }}
                        </span>
                    </div>
                    <div class="d-flex align-items-center text-muted small mt-0.5">
                        <i class="bi bi-geo-alt-fill text-danger me-1 fs-7"></i>
                        <span class="text-truncate" style="max-width: 190px;" title="{{ $termica->oficina?->agencia?->nombre_agencia ?? '' }} - {{ $termica->oficina?->nombre_oficina ?? 'Sin oficina' }}">
                            @if($termica->oficina?->agencia)
                                <strong class="text-secondary">{{ $termica->oficina->agencia->nombre_agencia }}</strong> /
                            @endif
                            {{ $termica->oficina?->nombre_oficina ?? 'Sin oficina' }}
                        </span>
                    </div>
                </td>

                {{-- 5. Estado & Mantenimiento --}}
                <td class="py-2 text-center text-nowrap">
                    <span class="badge bg-{{ $estadoConf['bg'] }}-subtle text-{{ $estadoConf['text'] }} border border-{{ $estadoConf['bg'] }}-subtle rounded-pill px-2.5 py-1 fw-semibold shadow-xs">
                        <i class="bi {{ $estadoConf['icon'] }} me-1" style="font-size: 0.68rem;"></i>{{ $termica->estado_termica }}
                    </span>
                    @if($termica->ultimoMantenimiento?->fecha_mantenimiento)
                        <div class="text-muted mt-1 font-mono-compact" style="font-size: 0.70rem;" title="Último Mantenimiento">
                            <i class="bi bi-tools text-secondary me-0.5"></i>{{ \Carbon\Carbon::parse($termica->ultimoMantenimiento->fecha_mantenimiento)->format('d/m/Y') }}
                        </div>
                    @elseif($termica->fecha_adquisicion)
                        <div class="text-muted mt-1 font-mono-compact" style="font-size: 0.70rem;" title="Fecha de Adquisición">
                            <i class="bi bi-calendar3 me-0.5"></i>{{ \Carbon\Carbon::parse($termica->fecha_adquisicion)->format('d/m/Y') }}
                        </div>
                    @endif
                </td>

                {{-- 6. Acciones Compactas --}}
                <td class="py-2 pe-3 text-center text-nowrap">
                    <div class="btn-group btn-group-sm shadow-xs border rounded" role="group">
                        <button type="button" class="btn btn-light btn-action-compact text-info border-end btn-modal-termica"
                                data-bs-toggle="modal" data-bs-target="#modalTermica"
                                data-url="{{ route('admin.termicas.show', $termica->id) }}" data-size="modal-lg"
                                title="Ver detalles">
                            <i class="bi bi-eye"></i>
                        </button>
                        <button type="button" class="btn btn-light btn-action-compact text-warning border-end btn-modal-termica"
                                data-bs-toggle="modal" data-bs-target="#modalTermica"
                                data-url="{{ route('admin.termicas.edit', $termica->id) }}" data-size="modal-lg"
                                title="Editar">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button type="button" class="btn btn-light btn-action-compact text-primary border-end btn-modal-termica"
                                data-bs-toggle="modal" data-bs-target="#modalTermica"
                                data-url="{{ route('admin.mantenimientos-termica.create', $termica->id) }}" data-size="modal-lg"
                                title="Registrar Mantenimiento">
                            <i class="bi bi-tools"></i>
                        </button>
                        <button type="button" class="btn btn-light btn-action-compact text-secondary border-end btn-modal-termica"
                                data-bs-toggle="modal" data-bs-target="#modalTermica"
                                data-url="{{ route('admin.mantenimientos-termica.historial', $termica->id) }}" data-size="modal-lg"
                                title="Historial de Mantenimientos">
                            <i class="bi bi-clock-history"></i>
                        </button>
                        <a href="{{ route('admin.termicas.hoja-vida', $termica->id) }}" 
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
                            <i class="bi bi-receipt text-secondary fs-3"></i>
                        </div>
                        <h6 class="fw-semibold text-dark mb-1">No hay impresoras térmicas registradas</h6>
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
        Mostrando <span class="fw-semibold text-dark">{{ $termicas->firstItem() ?? 0 }}</span> a <span class="fw-semibold text-dark">{{ $termicas->lastItem() ?? 0 }}</span> de <span class="fw-semibold text-dark">{{ $termicas->total() }}</span> térmicas
    </div>
    <div class="pagination-sm">
        {{ $termicas->links('pagination::bootstrap-5') }}
    </div>
</div>
