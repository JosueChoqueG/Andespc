@extends('layouts.app')

@section('title', 'Detalle de Mantenimiento')

@section('content')
<div class="container py-3" style="max-width: 760px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0"><i class="bi bi-tools me-2 text-info"></i>Mantenimiento #{{ $mantenimiento->id }}</h4>
        <a href="{{ route('admin.mantenimientos.index') }}" class="btn btn-outline-secondary btn-sm">Volver</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-4">Tipo de Activo</dt>
                <dd class="col-sm-8">{{ \App\Models\Mantenimiento::MANTENIBLE_TYPES[$mantenimiento->mantenible_type] ?? $mantenimiento->mantenible_type }} (#{{ $mantenimiento->mantenible_id }})</dd>

                <dt class="col-sm-4">Tipo Mantenimiento</dt>
                <dd class="col-sm-8">{{ $mantenimiento->tipo_mantenimiento }}</dd>

                <dt class="col-sm-4">Fecha</dt>
                <dd class="col-sm-8">{{ $mantenimiento->fecha_mantenimiento?->format('d/m/Y') }}</dd>

                <dt class="col-sm-4">Técnico</dt>
                <dd class="col-sm-8">{{ $mantenimiento->tecnico->name ?? 'N/A' }}</dd>

                <dt class="col-sm-4">Descripción</dt>
                <dd class="col-sm-8">{{ $mantenimiento->descripcion_mantenimiento }}</dd>

                <dt class="col-sm-4">Fallas Detectadas</dt>
                <dd class="col-sm-8">{{ $mantenimiento->fallas_detectadas ?: 'Ninguna' }}</dd>

                <dt class="col-sm-4">Soluciones Aplicadas</dt>
                <dd class="col-sm-8">{{ $mantenimiento->soluciones_aplicadas ?: 'N/A' }}</dd>

                <dt class="col-sm-4">Observaciones</dt>
                <dd class="col-sm-8">{{ $mantenimiento->observaciones ?: 'Ninguna' }}</dd>
            </dl>
        </div>
    </div>
</div>
@endsection
