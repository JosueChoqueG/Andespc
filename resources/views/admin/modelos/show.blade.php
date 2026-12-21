@extends('layouts.app')

@section('title', 'Ver Modelo')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="mb-0 fw-bold text-dark"><i class="bi bi-box-seam text-info me-2"></i>Detalles del Modelo</h4>
                    <small class="text-muted">Información registrada en el sistema</small>
                </div>
                <a href="{{ route('modelos.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Volver
                </a>
            </div>

            <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
                <div class="card-header text-white py-2.5 px-3" style="background-color: #1d2d44;">
                    <span class="fw-semibold"><i class="bi bi-info-circle me-1.5"></i>{{ $modelo->nombre_modelo }}</span>
                </div>
                <div class="card-body p-4">
                    <dl class="row mb-0 g-2">
                        <dt class="col-sm-4 text-muted small text-uppercase">Modelo</dt>
                        <dd class="col-sm-8 fw-semibold text-dark">{{ $modelo->nombre_modelo }}</dd>

                        <dt class="col-sm-4 text-muted small text-uppercase">Marca</dt>
                        <dd class="col-sm-8">
                            <span class="badge bg-light text-dark border px-2.5 py-1">
                                <i class="bi bi-tag text-primary me-1"></i>{{ $modelo->marca->nombre_marca ?? 'N/A' }}
                            </span>
                        </dd>
                    </dl>
                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('modelos.index') }}" class="btn btn-outline-secondary px-3">Volver</a>
                        <a href="{{ route('modelos.edit', $modelo) }}" class="btn btn-warning px-4 shadow-sm fw-semibold text-dark">
                            <i class="bi bi-pencil-square me-1"></i>Editar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
