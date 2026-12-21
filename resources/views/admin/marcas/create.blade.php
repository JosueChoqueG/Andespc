@extends('layouts.app')

@section('title', 'Crear Marca')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="mb-0 fw-bold text-dark"><i class="bi bi-tags text-primary me-2"></i>Nueva Marca</h4>
                    <small class="text-muted">Agregar una nueva marca al catálogo</small>
                </div>
                <a href="{{ route('marcas.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Volver
                </a>
            </div>

            <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
                <div class="card-header text-white py-2.5 px-3" style="background-color: #1d2d44;">
                    <span class="fw-semibold"><i class="bi bi-plus-circle me-1.5"></i>Datos de la Marca</span>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('marcas.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="nombre_marca" class="form-label fw-semibold small text-muted">Nombre de la Marca <span class="text-danger">*</span></label>
                            <input type="text" name="nombre_marca" id="nombre_marca"
                                   class="form-control @error('nombre_marca') is-invalid @enderror"
                                   placeholder="Ej: Lenovo, HP, Epson..." required value="{{ old('nombre_marca') }}">
                            @error('nombre_marca')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                            <a href="{{ route('marcas.index') }}" class="btn btn-outline-secondary px-3">Cancelar</a>
                            <button type="submit" class="btn btn-primary px-4 shadow-sm">
                                <i class="bi bi-save me-1"></i>Guardar Marca
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
