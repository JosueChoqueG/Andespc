<style>
    .table-mantenimientos { font-size: 0.815rem; }
    .table-mantenimientos th {
        font-size: 0.74rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        background-color: #f8fafc !important;
        color: #64748b;
        font-weight: 600;
        padding-top: 0.65rem !important;
        padding-bottom: 0.65rem !important;
    }
    .table-mantenimientos td {
        padding-top: 0.55rem !important;
        padding-bottom: 0.55rem !important;
        vertical-align: middle;
    }
</style>

<div class="table-responsive shadow-sm rounded-3 border bg-white">
    <table class="table table-hover table-mantenimientos align-middle mb-0">
        <thead class="text-nowrap border-bottom">
            <tr>
                <th class="ps-3">Fecha</th>
                <th>Activo / Serie</th>
                <th>Categoría</th>
                <th class="text-center">Tipo</th>
                <th>Descripción / Diagnóstico</th>
                <th>Técnico</th>
                <th class="text-center pe-3">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mantenimientos as $m)
                @php
                    $key = "{$m->mantenible_type}_{$m->mantenible_id}";
                    $info = $activosMap[$key] ?? null;

                    $catConf = match($m->mantenible_type) {
                        'equipo'       => ['label' => 'Computadora',  'bg' => 'primary', 'icon' => 'bi-pc-display'],
                        'impresora'    => ['label' => 'Impresora',    'bg' => 'info',    'icon' => 'bi-printer'],
                        'contabillete' => ['label' => 'Contabillete', 'bg' => 'purple',  'icon' => 'bi-cash-coin'],
                        default        => ['label' => $m->mantenible_type, 'bg' => 'secondary', 'icon' => 'bi-box'],
                    };
                    $esPrev = $m->tipo_mantenimiento === 'Preventivo';
                @endphp
                <tr>
                    <td class="ps-3 text-nowrap">
                        <div class="fw-semibold text-dark">{{ $m->fecha_mantenimiento?->format('d/m/Y') ?? '—' }}</div>
                        <div class="text-muted" style="font-size: 0.70rem;">
                            {{ $m->fecha_mantenimiento?->diffForHumans() }}
                        </div>
                    </td>
                    <td>
                        <div class="fw-bold text-dark text-truncate" style="max-width: 220px;" title="{{ $info['nombre'] ?? 'Activo #' . $m->mantenible_id }}">
                            {{ $info['nombre'] ?? ('Activo #' . $m->mantenible_id) }}
                        </div>
                        <div class="d-flex align-items-center gap-1.5 text-muted" style="font-size: 0.72rem;">
                            @if(!empty($info['serie']))
                                <span class="badge bg-light text-dark border font-monospace py-0 px-1">{{ $info['serie'] }}</span>
                            @endif
                            @if(!empty($info['oficina']))
                                <span class="text-truncate" style="max-width: 130px;">{{ $info['oficina'] }}</span>
                            @endif
                        </div>
                    </td>
                    <td class="text-nowrap">
                        <span class="badge rounded-pill px-2 py-1 fw-medium {{ $catConf['bg'] === 'purple' ? 'text-white' : 'bg-' . $catConf['bg'] . '-subtle text-' . $catConf['bg'] . ' border border-' . $catConf['bg'] . '-subtle' }}"
                              @if($catConf['bg'] === 'purple') style="background-color: #7c3aed;" @endif>
                            <i class="bi {{ $catConf['icon'] }} me-1"></i>{{ $catConf['label'] }}
                        </span>
                    </td>
                    <td class="text-center text-nowrap">
                        <span class="badge rounded-pill px-2.5 py-1 fw-semibold bg-{{ $esPrev ? 'success' : 'warning' }}-subtle text-{{ $esPrev ? 'success' : 'warning-emphasis' }} border border-{{ $esPrev ? 'success' : 'warning' }}-subtle">
                            <i class="bi {{ $esPrev ? 'bi-shield-check' : 'bi-wrench-adjustable' }} me-1"></i>{{ $m->tipo_mantenimiento }}
                        </span>
                    </td>
                    <td>
                        <div class="text-dark text-truncate" style="max-width: 260px;" title="{{ $m->descripcion_mantenimiento }}">
                            {{ $m->descripcion_mantenimiento }}
                        </div>
                        @if($m->fallas_detectadas)
                            <div class="text-danger text-truncate" style="max-width: 260px; font-size: 0.72rem;" title="{{ $m->fallas_detectadas }}">
                                <i class="bi bi-exclamation-triangle me-0.5"></i>{{ $m->fallas_detectadas }}
                            </div>
                        @endif
                    </td>
                    <td class="text-nowrap">
                        <span class="text-dark fw-medium"><i class="bi bi-person-badge text-muted me-1"></i>{{ $m->tecnico?->name ?? 'Sistema' }}</span>
                    </td>
                    <td class="pe-3 text-center text-nowrap">
                        <div class="btn-group btn-group-sm shadow-xs border rounded" role="group">
                            <button type="button" class="btn btn-light btn-modal-mantenimiento text-info border-end py-1 px-2"
                                    data-url="{{ route('admin.mantenimientos.show', $m) }}" data-size="modal-lg" title="Ver Detalles">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button type="button" class="btn btn-light btn-modal-mantenimiento text-warning border-end py-1 px-2"
                                    data-url="{{ route('admin.mantenimientos.edit', $m) }}" data-size="modal-lg" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('admin.mantenimientos.destroy', $m) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Está seguro de eliminar este mantenimiento?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-light text-danger py-1 px-2" title="Eliminar" style="border-top-left-radius: 0; border-bottom-left-radius: 0;">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 56px; height: 56px;">
                            <i class="bi bi-tools text-secondary fs-4"></i>
                        </div>
                        <h6 class="fw-semibold text-dark mb-1">No hay mantenimientos registrados</h6>
                        <p class="small mb-0">Ajusta los filtros o registra un nuevo mantenimiento.</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-between align-items-center mt-3 px-1">
    <div class="text-muted small">
        Mostrando <span class="fw-semibold text-dark">{{ $mantenimientos->firstItem() ?? 0 }}</span> a <span class="fw-semibold text-dark">{{ $mantenimientos->lastItem() ?? 0 }}</span> de <span class="fw-semibold text-dark">{{ $mantenimientos->total() }}</span> registros
    </div>
    <div class="pagination-sm">
        {{ $mantenimientos->links('pagination::bootstrap-5') }}
    </div>
</div>
