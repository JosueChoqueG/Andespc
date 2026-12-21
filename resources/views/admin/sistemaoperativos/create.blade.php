@extends('layouts.app')

@section('title', 'Crear Sistema Operativo')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="mb-0 fw-bold text-dark"><i class="bi bi-windows text-primary me-2"></i>Nuevo Sistema Operativo</h4>
                    <small class="text-muted">Registrar un sistema operativo, edición y versión</small>
                </div>
                <a href="{{ route('sistemaoperativos.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Volver
                </a>
            </div>

            <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
                <div class="card-header text-white py-2.5 px-3" style="background-color: #1d2d44;">
                    <span class="fw-semibold"><i class="bi bi-plus-circle me-1.5"></i>Datos del Sistema Operativo</span>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('sistemaoperativos.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="nombre_so" class="form-label fw-semibold small text-muted">Nombre <span class="text-danger">*</span></label>
                            <input type="text" name="nombre_so" id="nombre_so"
                                   class="form-control @error('nombre_so') is-invalid @enderror"
                                   placeholder="Ej: Windows 11, Ubuntu..." required value="{{ old('nombre_so') }}">
                            @error('nombre_so')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="edicion" class="form-label fw-semibold small text-muted">Edición</label>
                                <input type="text" name="edicion" id="edicion" class="form-control"
                                       placeholder="Ej: Pro, Home, LTS..." value="{{ old('edicion') }}">
                            </div>
                            <div class="col-md-6">
                                <label for="version" class="form-label fw-semibold small text-muted">Versión</label>
                                <input type="text" name="version" id="version" class="form-control"
                                       placeholder="Ej: 23H2, 24.04..." value="{{ old('version') }}">
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                            <a href="{{ route('sistemaoperativos.index') }}" class="btn btn-outline-secondary px-3">Cancelar</a>
                            <button type="submit" class="btn btn-primary px-4 shadow-sm">
                                <i class="bi bi-save me-1"></i>Guardar Sistema
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
