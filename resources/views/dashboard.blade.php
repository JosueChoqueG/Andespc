@extends('layouts.app')

@section('title', 'Dashboard TI')

@section('content')
<div class="container-fluid py-2">
    {{-- Encabezado --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h4 class="mb-0 fw-bold text-dark"><i class="bi bi-speedometer2 text-primary me-2"></i>Panel de Control TI</h4>
            <small class="text-muted">Resumen general de activos tecnológicos y mantenimientos</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.computadoras.index') }}" class="btn btn-sm btn-outline-primary shadow-sm px-3">
                <i class="bi bi-pc-display me-1"></i> Computadoras
            </a>
            <a href="{{ route('admin.mantenimientos.index') }}" class="btn btn-sm btn-primary shadow-sm px-3">
                <i class="bi bi-tools me-1"></i> Mantenimientos
            </a>
        </div>
    </div>

    {{-- KPIs Principales --}}
    <div class="row g-3 mb-3">
        <div class="col-xl-2 col-md-4 col-6">
            <a href="{{ route('admin.computadoras.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-3 h-100">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted fw-bold text-uppercase d-block" style="font-size: 0.68rem;">Computadoras</span>
                            <h4 class="mb-0 fw-bold text-dark">{{ $totalEquipos }}</h4>
                        </div>
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="bi bi-pc-display fs-5"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted fw-bold text-uppercase d-block" style="font-size: 0.68rem;">Operativas</span>
                        <h4 class="mb-0 fw-bold text-success">{{ $equiposOperativos }}</h4>
                    </div>
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="bi bi-check-circle fs-5"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-6">
            <a href="{{ route('admin.impresoras.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-3 h-100">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted fw-bold text-uppercase d-block" style="font-size: 0.68rem;">Impresoras</span>
                            <h4 class="mb-0 fw-bold text-info">{{ $totalImpresoras }}</h4>
                        </div>
                        <div class="bg-info bg-opacity-10 text-info rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="bi bi-printer fs-5"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-2 col-md-4 col-6">
            <a href="{{ route('admin.contabilletes.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-3 h-100">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted fw-bold text-uppercase d-block" style="font-size: 0.68rem;">Contabilletes</span>
                            <h4 class="mb-0 fw-bold text-dark">{{ $totalContabilletes }}</h4>
                        </div>
                        <div class="bg-secondary bg-opacity-10 text-secondary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="bi bi-cash-coin fs-5"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-2 col-md-4 col-6">
            <a href="{{ route('admin.servicios-internet.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-3 h-100">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted fw-bold text-uppercase d-block" style="font-size: 0.68rem;">Internet</span>
                            <h4 class="mb-0 fw-bold text-dark">{{ $totalServicios }}</h4>
                        </div>
                        <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="bi bi-wifi fs-5"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-2 col-md-4 col-6">
            <a href="{{ route('admin.mantenimientos.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-3 h-100">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted fw-bold text-uppercase d-block" style="font-size: 0.68rem;">Mantenimientos</span>
                            <h4 class="mb-0 fw-bold text-primary">{{ $totalMantenimientos }}</h4>
                        </div>
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="bi bi-tools fs-5"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- Fila de Resumen --}}
    <div class="row g-3 mb-3">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-header bg-white border-bottom py-2.5 px-3">
                    <span class="fw-bold text-dark small"><i class="bi bi-pie-chart text-primary me-1"></i>Estado de Computadoras</span>
                </div>
                <div class="card-body p-3">
                    @foreach($equiposPorEstado as $estado => $cantidad)
                        @php
                            $pct = $totalEquipos > 0 ? round(($cantidad / $totalEquipos) * 100, 1) : 0;
                            $color = str_contains(strtolower($estado), 'observa') ? 'warning' : (str_contains(strtolower($estado), 'operativo') ? 'success' : 'danger');
                        @endphp
                        <div class="mb-2.5">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="fw-medium text-dark">{{ $estado }}</span>
                                <span class="text-muted"><strong>{{ $cantidad }}</strong> ({{ $pct }}%)</span>
                            </div>
                            <div class="progress" style="height: 7px;">
                                <div class="progress-bar bg-{{ $color }}" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-header bg-white border-bottom py-2.5 px-3">
                    <span class="fw-bold text-dark small"><i class="bi bi-bar-chart text-success me-1"></i>Mantenimientos por Tipo</span>
                </div>
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center p-2.5 rounded-3 bg-success bg-opacity-10 mb-2">
                        <span class="fw-semibold text-success small"><i class="bi bi-shield-check me-1"></i>Preventivos</span>
                        <span class="badge bg-success rounded-pill px-3">{{ $mantenimientosPreventivos }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center p-2.5 rounded-3 bg-warning bg-opacity-10 mb-3">
                        <span class="fw-semibold text-dark small"><i class="bi bi-wrench me-1"></i>Correctivos</span>
                        <span class="badge bg-warning text-dark rounded-pill px-3">{{ $mantenimientosCorrectivos }}</span>
                    </div>
                    <div class="border-top pt-2">
                        <small class="text-muted fw-semibold d-block mb-1.5">Por tipo de activo:</small>
                        @foreach($mantenimientosPorActivo as $tipo => $total)
                            <div class="d-flex justify-content-between small py-0.5">
                                <span class="text-capitalize text-muted">{{ \App\Models\Mantenimiento::MANTENIBLE_TYPES[$tipo] ?? $tipo }}</span>
                                <strong class="text-dark">{{ $total }}</strong>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-header bg-white border-bottom py-2.5 px-3">
                    <span class="fw-bold text-dark small"><i class="bi bi-building text-info me-1"></i>Infraestructura</span>
                </div>
                <div class="card-body p-3 d-flex flex-column justify-content-center gap-2">
                    <div class="d-flex justify-content-between align-items-center p-2 rounded-2 bg-light border">
                        <span class="small text-muted"><i class="bi bi-building me-1 text-primary"></i>Agencias</span>
                        <strong class="text-dark">{{ $totalAgencias }}</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center p-2 rounded-2 bg-light border">
                        <span class="small text-muted"><i class="bi bi-door-open me-1 text-info"></i>Oficinas</span>
                        <strong class="text-dark">{{ $totalOficinas }}</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center p-2 rounded-2 bg-light border">
                        <span class="small text-muted"><i class="bi bi-receipt me-1 text-warning"></i>Térmicas POS</span>
                        <strong class="text-dark">{{ $totalTermicas }}</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center p-2 rounded-2 bg-light border">
                        <span class="small text-muted"><i class="bi bi-exclamation-triangle me-1 text-danger"></i>Baja / Fuera serv.</span>
                        <strong class="text-danger">{{ $equiposBaja }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Mantenimientos Recientes --}}
    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
        <div class="card-header bg-white border-bottom py-2.5 px-3 d-flex justify-content-between align-items-center">
            <span class="fw-bold text-dark small"><i class="bi bi-clock-history text-primary me-1"></i>Mantenimientos Recientes</span>
            <a href="{{ route('admin.mantenimientos.index') }}" class="btn btn-sm btn-light border py-0.5 px-2.5" style="font-size: 0.78rem;">Ver todos</a>
        </div>
        <div class="table-responsive">
            <table class="table table-sm table-hover align-middle mb-0" style="font-size: 0.85rem;">
                <thead style="background-color: #f8fafc;" class="text-muted text-uppercase">
                    <tr>
                        <th class="ps-3 py-2">Fecha</th>
                        <th class="py-2">Activo</th>
                        <th class="py-2">Tipo</th>
                        <th class="py-2">Descripción</th>
                        <th class="py-2 pe-3">Técnico</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mantenimientosRecientes as $m)
                        <tr>
                            <td class="ps-3 py-2 text-nowrap">{{ $m->fecha_mantenimiento?->format('d/m/Y') }}</td>
                            <td class="py-2">
                                <span class="badge bg-info bg-opacity-10 text-dark border">
                                    {{ \App\Models\Mantenimiento::MANTENIBLE_TYPES[$m->mantenible_type] ?? $m->mantenible_type }} #{{ $m->mantenible_id }}
                                </span>
                            </td>
                            <td class="py-2">
                                <span class="badge {{ $m->tipo_mantenimiento === 'Preventivo' ? 'bg-success' : 'bg-warning text-dark' }}">
                                    {{ $m->tipo_mantenimiento }}
                                </span>
                            </td>
                            <td class="py-2">{{ \Illuminate\Support\Str::limit($m->descripcion_mantenimiento, 70) }}</td>
                            <td class="py-2 pe-3 text-muted">{{ $m->tecnico->name ?? 'N/A' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No hay mantenimientos registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
