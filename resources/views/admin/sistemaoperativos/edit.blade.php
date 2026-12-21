@extends('layouts.app')

@section('title', 'Editar Sistema Operativo')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="mb-0 fw-bold text-dark"><i class="bi bi-windows text-warning me-2"></i>Editar Sistema Operativo</h4>
                    <small class="text-muted">Actualizar información del sistema operativo</small>
                </div>
                <a href="{{ route('sistemaoperativos.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Volver
                </a>
            </div>

            <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
                <div class="card-header py-2.5 px-3 text-dark" style="background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);">
                    <span class="fw-semibold"><i class="bi bi-pencil-square me-1.5"></i>{{ $sistemaoperativo->nombre_so }}</span>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('sistemaoperativos.update', $sistemaoperativo) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="nombre_so" class="form-label fw-semibold small text-muted">Nombre <span class="text-danger">*</span></label>
                            <input type="text" name="nombre_so" id="nombre_so"
                                   class="form-control @error('nombre_so') is-invalid @enderror"
                                   required value="{{ old('nombre_so', $sistemaoperativo->nombre_so) }}">
                            @error('nombre_so')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="edicion" class="form-label fw-semibold small text-muted">Edición</label>
                                <input type="text" name="edicion" id="edicion" class="form-control"
                                       value="{{ old('edicion', $sistemaoperativo->edicion) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="version" class="form-label fw-semibold small text-muted">Versión</label>
                                <input type="text" name="version" id="version" class="form-control"
                                       value="{{ old('version', $sistemaoperativo->version) }}">
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                            <a href="{{ route('sistemaoperativos.index') }}" class="btn btn-outline-secondary px-3">Cancelar</a>
                            <button type="submit" class="btn btn-warning px-4 shadow-sm fw-semibold text-dark">
                                <i class="bi bi-save me-1"></i>Actualizar Sistema
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
