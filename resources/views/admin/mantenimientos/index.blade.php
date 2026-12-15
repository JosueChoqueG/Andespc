@extends('layouts.app')

@section('title', 'Mantenimientos')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-0"><i class="bi bi-tools me-2 text-primary"></i>Mantenimientos</h4>
            <small class="text-muted">Registro unificado de mantenimientos (Computadoras, Impresoras y Contabilletes)</small>
        </div>
        <a href="{{ route('admin.mantenimientos.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i> Nuevo Mantenimiento
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show py-2" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm mb-3">
        <div class="card-body py-2">
            <form method="GET" action="{{ route('admin.mantenimientos.index') }}" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small mb-1">Tipo de Activo</label>
                    <select name="mantenible_type" class="form-select form-select-sm">
                        <option value="">Todos</option>
                        @foreach(\App\Models\Mantenimiento::MANTENIBLE_TYPES as $key => $label)
                            <option value="{{ $key }}" {{ request('mantenible_type') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small mb-1">Tipo Mantenimiento</label>
                    <select name="tipo_mantenimiento" class="form-select form-select-sm">
                        <option value="">Todos</option>
                        @foreach(\App\Models\Mantenimiento::TIPOS as $tipo)
                            <option value="{{ $tipo }}" {{ request('tipo_mantenimiento') === $tipo ? 'selected' : '' }}>{{ $tipo }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small mb-1">Buscar</label>
                    <input type="text" name="search" class="form-control form-control-sm" value="{{ request('search') }}" placeholder="Descripción, fallas, soluciones...">
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-search me-1"></i>Filtrar</button>
                    <a href="{{ route('admin.mantenimientos.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-x-lg"></i></a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover table-sm align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Fecha</th>
                        <th>Activo</th>
                        <th>ID Activo</th>
                        <th>Tipo</th>
                        <th>Descripción</th>
                        <th>Técnico</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mantenimientos as $m)
                        <tr>
                            <td>{{ $m->fecha_mantenimiento?->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge bg-info text-dark">
                                    {{ \App\Models\Mantenimiento::MANTENIBLE_TYPES[$m->mantenible_type] ?? $m->mantenible_type }}
                                </span>
                            </td>
                            <td>#{{ $m->mantenible_id }}</td>
                            <td>
                                <span class="badge {{ $m->tipo_mantenimiento === 'Preventivo' ? 'bg-success' : 'bg-warning text-dark' }}">
                                    {{ $m->tipo_mantenimiento }}
                                </span>
                            </td>
                            <td>{{ \Illuminate\Support\Str::limit($m->descripcion_mantenimiento, 60) }}</td>
                            <td>{{ $m->tecnico->name ?? 'N/A' }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.mantenimientos.show', $m) }}" class="btn btn-outline-info btn-sm py-0 px-1.5" title="Ver"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('admin.mantenimientos.edit', $m) }}" class="btn btn-outline-warning btn-sm py-0 px-1.5" title="Editar"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('admin.mantenimientos.destroy', $m) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar este mantenimiento?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm py-0 px-1.5" title="Eliminar"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No hay mantenimientos registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($mantenimientos->hasPages())
            <div class="card-footer py-2">
                {{ $mantenimientos->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
