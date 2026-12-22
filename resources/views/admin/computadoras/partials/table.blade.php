<style>
    .table-equipos {
        font-size: 0.815rem;
    }
    .table-equipos th {
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        background-color: #f8fafc !important;
        color: #64748b;
        font-weight: 600;
        padding-top: 0.65rem !important;
        padding-bottom: 0.65rem !important;
    }
    .table-equipos td {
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
    <table class="table table-hover table-equipos align-middle mb-0">
        <thead class="text-nowrap border-bottom">
            <tr>
                <th class="ps-3">Dispositivo / Red</th>
                <th>Hardware & SO</th>
                <th>Clasificación</th>
                <th>Custodia & Ubicación</th>
                <th class="text-center">Estado</th>
                <th class="text-center pe-3">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($equipos as $equipo)
            @php
                $tipoLower = strtolower($equipo->tipoEquipo?->nombre_tipo ?? '');
                $iconClass = 'bi-pc-display';
                $iconBg = 'bg-primary';

                if (str_contains($tipoLower, 'laptop') || str_contains($tipoLower, 'notebook')) {
                    $iconClass = 'bi-laptop';
                    $iconBg = 'bg-indigo';
                } elseif (str_contains($tipoLower, 'all in one') || str_contains($tipoLower, 'aio')) {
                    $iconClass = 'bi-display';
                    $iconBg = 'bg-teal';
                } elseif (str_contains($tipoLower, 'mini') || str_contains($tipoLower, 'tiny')) {
                    $iconClass = 'bi-cpu';
                    $iconBg = 'bg-dark';
                }

                $estadoColores = [
                    'Operativo'                   => ['bg' => 'success', 'text' => 'success', 'icon' => 'bi-check-circle-fill'],
                    'Operativo con Observacion'   => ['bg' => 'warning', 'text' => 'warning', 'icon' => 'bi-exclamation-triangle-fill'],
                    'Operativo con observaciones' => ['bg' => 'warning', 'text' => 'warning', 'icon' => 'bi-exclamation-triangle-fill'],
                    'En mantenimiento'            => ['bg' => 'info',    'text' => 'info',    'icon' => 'bi-tools'],
                    'Fuera de servicio'           => ['bg' => 'danger',  'text' => 'danger',  'icon' => 'bi-slash-circle-fill'],
                    'De baja'                     => ['bg' => 'secondary','text' => 'secondary','icon' => 'bi-x-circle-fill'],
                ];
                $estadoConf = $estadoColores[$equipo->estado_equipo] ?? ['bg' => 'secondary', 'text' => 'secondary', 'icon' => 'bi-circle-fill'];
            @endphp
            <tr>
                {{-- 1. Dispositivo y Red --}}
                <td class="ps-3 py-2">
                    <div class="d-flex align-items-center">
                        <div class="device-icon-box bg-opacity-10 {{ $iconBg }} text-primary me-2.5">
                            <i class="bi {{ $iconClass }} fs-6"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-1.5 flex-wrap">
                                <span class="fw-bold text-dark">{{ $equipo->nombre_dispositivo ?: 'Sin Nombre' }}</span>
                                @if($equipo->numero_serie)
                                    <span class="badge bg-light text-muted border font-mono-compact py-0.5 px-1.5" title="Número de Serie">
                                        <i class="bi bi-upc-scan me-0.5 text-secondary"></i>{{ $equipo->numero_serie }}
                                    </span>
                                @endif
                            </div>
                            <div class="d-flex align-items-center gap-2 mt-0.5 text-muted small">
                                @if($equipo->direccion_ip)
                                    <span class="badge bg-light text-primary border font-mono-compact py-0.5 px-1.5" title="Dirección IP">
                                        <i class="bi bi-hdd-network me-0.5"></i>{{ $equipo->direccion_ip }}
                                    </span>
                                @endif
                                @if($equipo->direccion_mac)
                                    <span class="font-mono-compact text-muted" style="font-size: 0.70rem;" title="Dirección MAC">
                                        {{ $equipo->direccion_mac }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </td>

                {{-- 2. Hardware & Sistema Operativo --}}
                <td class="py-2">
                    <div class="fw-medium text-dark text-truncate" style="max-width: 220px;" title="{{ $equipo->hardware?->procesador ?? 'Sin procesador' }}">
                        <i class="bi bi-cpu text-muted me-1"></i>{{ $equipo->hardware?->procesador ?? 'Procesador N/A' }}
                    </div>
                    <div class="d-flex align-items-center gap-1 mt-1 flex-wrap">
                        @if($equipo->hardware?->ram_gb)
                            <span class="badge bg-secondary-subtle text-secondary border badge-subtle">
                                <i class="bi bi-memory me-0.5"></i>{{ $equipo->hardware->ram_gb }} GB
                            </span>
                        @endif
                        @if($equipo->hardware?->almacenamiento_gb)
                            <span class="badge bg-secondary-subtle text-secondary border badge-subtle">
                                <i class="bi bi-hdd me-0.5"></i>{{ $equipo->hardware->almacenamiento_gb }} GB {{ $equipo->hardware->tipo_almacenamiento ?? 'SSD' }}
                            </span>
                        @endif
                        @if($equipo->sistemaOperativo)
                            <span class="badge bg-light text-dark border badge-subtle" title="{{ $equipo->sistemaOperativo->nombre_so }} {{ $equipo->sistemaOperativo->edicion }} {{ $equipo->sistemaOperativo->version }}">
                                <i class="bi bi-windows text-primary me-0.5"></i>{{ $equipo->sistemaOperativo->nombre_so }} {{ $equipo->sistemaOperativo->edicion }}
                            </span>
                        @endif
                    </div>
                </td>

                {{-- 3. Clasificación (Tipo, Marca, Modelo) --}}
                <td class="py-2 text-nowrap">
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle badge-subtle mb-1">
                        {{ $equipo->tipoEquipo?->nombre_tipo ?? 'EQUIPO' }}
                    </span>
                    <div class="text-muted small">
                        <i class="bi bi-tag me-1"></i>
                        <span class="text-dark fw-medium">{{ $equipo->modelo?->marca?->nombre_marca ?? 'N/A' }}</span>
                        <span class="mx-0.5">•</span>
                        <span>{{ $equipo->modelo?->nombre_modelo ?? 'Estándar' }}</span>
                    </div>
                </td>

                {{-- 4. Custodia & Ubicación --}}
                <td class="py-2">
                    <div class="d-flex align-items-center text-truncate" style="max-width: 200px;">
                        <i class="bi bi-person-fill text-muted me-1.5 fs-7"></i>
                        <span class="fw-semibold text-dark text-truncate" title="{{ $equipo->responsable?->nombre_responsable ?? 'Sin custodio' }}">
                            {{ $equipo->responsable?->nombre_responsable ?? 'Sin asignar' }}
                        </span>
                    </div>
                    <div class="d-flex align-items-center text-muted small mt-0.5">
                        <i class="bi bi-geo-alt-fill text-danger me-1 fs-7"></i>
                        <span class="text-truncate" style="max-width: 190px;" title="{{ $equipo->oficina?->agencia?->nombre_agencia ?? '' }} - {{ $equipo->oficina?->nombre_oficina ?? 'Sin oficina' }}">
                            @if($equipo->oficina?->agencia)
                                <strong class="text-secondary">{{ $equipo->oficina->agencia->nombre_agencia }}</strong> /
                            @endif
                            {{ $equipo->oficina?->nombre_oficina ?? 'Sin oficina' }}
                        </span>
                    </div>
                </td>

                {{-- 5. Estado Operativo & Mantenimiento --}}
                <td class="py-2 text-center text-nowrap">
                    <span class="badge bg-{{ $estadoConf['bg'] }}-subtle text-{{ $estadoConf['text'] }} border border-{{ $estadoConf['bg'] }}-subtle rounded-pill px-2.5 py-1 fw-semibold shadow-xs">
                        <i class="bi {{ $estadoConf['icon'] }} me-1" style="font-size: 0.68rem;"></i>{{ $equipo->estado_equipo }}
                    </span>
                    @if($equipo->ultimoMantenimiento?->fecha_mantenimiento)
                        <div class="text-muted mt-1 font-mono-compact" style="font-size: 0.70rem;" title="Último Mantenimiento">
                            <i class="bi bi-tools text-secondary me-0.5"></i>{{ \Carbon\Carbon::parse($equipo->ultimoMantenimiento?->fecha_mantenimiento)->format('d/m/Y') }}
                        </div>
                    @elseif($equipo->fecha_adquisicion)
                        <div class="text-muted mt-1 font-mono-compact" style="font-size: 0.70rem;" title="Fecha de Adquisición">
                            <i class="bi bi-calendar3 me-0.5"></i>{{ \Carbon\Carbon::parse($equipo->fecha_adquisicion)->format('d/m/Y') }}
                        </div>
                    @endif
                </td>

                {{-- 6. Acciones Compactas --}}
                <td class="py-2 pe-3 text-center text-nowrap">
                    <div class="btn-group btn-group-sm shadow-xs border rounded" role="group">
                        <button type="button" class="btn btn-light btn-action-compact text-info border-end btn-modal-equipo"
                                data-url="{{ route('admin.computadoras.show', $equipo) }}" data-size="modal-auto"
                                title="Ver Ficha Técnica Completa">
                            <i class="bi bi-eye"></i>
                        </button>
                        <button type="button" class="btn btn-light btn-action-compact text-warning border-end btn-modal-equipo"
                                data-url="{{ route('admin.computadoras.edit', $equipo) }}" data-size="modal-auto"
                                title="Editar Especificaciones">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button type="button" class="btn btn-light btn-action-compact text-success border-end btn-modal-equipo"
                                data-url="{{ route('admin.mantenimientos.create', ['mantenible_type' => 'equipo', 'mantenible_id' => $equipo->id]) }}" data-size="modal-auto"
                                title="Registrar Mantenimiento">
                            <i class="bi bi-tools"></i>
                        </button>
                        <button type="button" class="btn btn-light btn-action-compact text-secondary border-end btn-modal-equipo"
                                data-url="{{ route('admin.mantenimientos.index', ['mantenible_type' => 'equipo', 'mantenible_id' => $equipo->id]) }}" data-size="modal-auto"
                                title="Historial de Intervenciones">
                            <i class="bi bi-clock-history"></i>
                        </button>
                        <a href="{{ route('admin.computadoras.hoja-vida', $equipo) }}" 
                           class="btn btn-light btn-action-compact text-danger border-end" 
                           title="Descargar Hoja de Vida (PDF)" target="_blank">
                            <i class="bi bi-file-earmark-pdf"></i>
                        </a>
                        <form action="{{ route('admin.computadoras.destroy', $equipo) }}" method="POST" class="d-inline form-delete-equipo">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-light btn-action-compact text-danger rounded-0 rounded-end"
                                    data-nombre="{{ $equipo->nombre_dispositivo }}"
                                    title="Eliminar Computadora">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-5 text-muted">
                    <div class="d-flex flex-column align-items-center">
                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mb-2" style="width: 60px; height: 60px;">
                            <i class="bi bi-pc-display text-secondary fs-3"></i>
                        </div>
                        <h6 class="fw-semibold text-dark mb-1">No se encontraron equipos</h6>
                        <p class="small text-muted mb-0">No hay registros que coincidan con los filtros aplicados.</p>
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
        Mostrando <span class="fw-semibold text-dark">{{ $equipos->firstItem() ?? 0 }}</span> a <span class="fw-semibold text-dark">{{ $equipos->lastItem() ?? 0 }}</span> de <span class="fw-semibold text-dark">{{ $equipos->total() }}</span> equipos
    </div>
    <div class="pagination-sm">
        {{ $equipos->links('pagination::bootstrap-5') }}
    </div>
</div>
