@extends('layouts.app')

@section('title', 'Detalles de Hardware')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="mb-0 fw-bold text-dark"><i class="bi bi-cpu text-info me-2"></i>Detalles del Hardware</h4>
                    <small class="text-muted">Especificaciones registradas en el sistema</small>
                </div>
                <a href="{{ route('hardwares.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Volver
                </a>
            </div>

            <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
                <div class="card-header text-white py-2.5 px-3" style="background-color: #1d2d44;">
                    <span class="fw-semibold"><i class="bi bi-info-circle me-1.5"></i>Hardware #{{ $hardware->id }}</span>
                </div>
                <div class="card-body p-4">
                    <dl class="row mb-0 g-2">
                        <dt class="col-sm-5 text-muted small text-uppercase">Procesador</dt>
                        <dd class="col-sm-7 fw-semibold text-dark">{{ $hardware->procesador ?? 'No especificado' }}</dd>

                        <dt class="col-sm-5 text-muted small text-uppercase">RAM</dt>
                        <dd class="col-sm-7"><span class="badge bg-light text-dark border px-2.5 py-1">{{ $hardware->ram_gb }} GB</span></dd>

                        <dt class="col-sm-5 text-muted small text-uppercase">Almacenamiento</dt>
                        <dd class="col-sm-7"><span class="badge bg-light text-dark border px-2.5 py-1">{{ $hardware->almacenamiento_gb }} GB</span></dd>

                        <dt class="col-sm-5 text-muted small text-uppercase">Tipo de Almacenamiento</dt>
                        <dd class="col-sm-7">
                            <span class="badge bg-{{ $hardware->tipo_almacenamiento == 'SSD' ? 'success' : ($hardware->tipo_almacenamiento == 'NVMe' ? 'primary' : 'secondary') }} px-2.5 py-1">
                                {{ $hardware->tipo_almacenamiento }}
                            </span>
                        </dd>
                    </dl>
                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('hardwares.index') }}" class="btn btn-outline-secondary px-3">Volver</a>
                        <a href="{{ route('hardwares.edit', $hardware) }}" class="btn btn-warning px-4 shadow-sm fw-semibold text-dark">
                            <i class="bi bi-pencil-square me-1"></i>Editar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
