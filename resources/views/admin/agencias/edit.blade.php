@extends('layouts.app')

@section('title', 'Editar Agencia')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="mb-0 fw-bold text-dark"><i class="bi bi-building text-warning me-2"></i>Editar Agencia</h4>
                    <small class="text-muted">Modificar información de la sede seleccionada</small>
                </div>
                <a href="{{ route('agencias.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Volver
                </a>
            </div>

            <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
                <div class="card-header py-2.5 px-3 text-dark" style="background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);">
                    <span class="fw-semibold"><i class="bi bi-pencil-square me-1.5"></i>{{ $agencia->nombre_agencia }}</span>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('agencias.update', $agencia) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="codigo_agencia" class="form-label fw-semibold small text-muted">Código <span class="text-danger">*</span></label>
                            <input type="text" name="codigo_agencia" id="codigo_agencia"
                                   class="form-control @error('codigo_agencia') is-invalid @enderror"
                                   required value="{{ old('codigo_agencia', $agencia->codigo_agencia) }}">
                            @error('codigo_agencia')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="nombre_agencia" class="form-label fw-semibold small text-muted">Nombre de la Agencia <span class="text-danger">*</span></label>
                            <input type="text" name="nombre_agencia" id="nombre_agencia"
                                   class="form-control @error('nombre_agencia') is-invalid @enderror"
                                   required value="{{ old('nombre_agencia', $agencia->nombre_agencia) }}">
                            @error('nombre_agencia')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                            <a href="{{ route('agencias.index') }}" class="btn btn-outline-secondary px-3">Cancelar</a>
                            <button type="submit" class="btn btn-warning px-4 shadow-sm fw-semibold text-dark">
                                <i class="bi bi-save me-1"></i>Actualizar Agencia
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
