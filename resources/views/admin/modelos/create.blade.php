@extends('layouts.app')

@section('title', 'Crear Modelo')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="mb-0 fw-bold text-dark"><i class="bi bi-box-seam text-primary me-2"></i>Nuevo Modelo</h4>
                    <small class="text-muted">Registrar un modelo asociado a una marca</small>
                </div>
                <a href="{{ route('modelos.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Volver
                </a>
            </div>

            <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
                <div class="card-header text-white py-2.5 px-3" style="background-color: #1d2d44;">
                    <span class="fw-semibold"><i class="bi bi-plus-circle me-1.5"></i>Datos del Modelo</span>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('modelos.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="nombre_modelo" class="form-label fw-semibold small text-muted">Nombre del Modelo <span class="text-danger">*</span></label>
                            <input type="text" name="nombre_modelo" id="nombre_modelo"
                                   class="form-control @error('nombre_modelo') is-invalid @enderror"
                                   placeholder="Ej: ThinkPad E14, OptiPlex 7090..." required value="{{ old('nombre_modelo') }}">
                            @error('nombre_modelo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="marca_id" class="form-label fw-semibold small text-muted">Marca <span class="text-danger">*</span></label>
                            <select name="marca_id" id="marca_id" class="form-select select2 @error('marca_id') is-invalid @enderror" required>
                                <option value="">Seleccionar marca</option>
                                @foreach($marcas as $marca)
                                    <option value="{{ $marca->id }}" {{ old('marca_id') == $marca->id ? 'selected' : '' }}>
                                        {{ $marca->nombre_marca }}
                                    </option>
                                @endforeach
                            </select>
                            @error('marca_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                            <a href="{{ route('modelos.index') }}" class="btn btn-outline-secondary px-3">Cancelar</a>
                            <button type="submit" class="btn btn-primary px-4 shadow-sm">
                                <i class="bi bi-save me-1"></i>Guardar Modelo
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
