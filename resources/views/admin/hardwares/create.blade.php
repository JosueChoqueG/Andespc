@extends('layouts.app')

@section('title', 'Crear Configuración de Hardware')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="mb-0 fw-bold text-dark"><i class="bi bi-cpu text-primary me-2"></i>Nuevo Hardware</h4>
                    <small class="text-muted">Registrar una configuración de procesador, RAM y almacenamiento</small>
                </div>
                <a href="{{ route('hardwares.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Volver
                </a>
            </div>

            <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
                <div class="card-header text-white py-2.5 px-3" style="background-color: #1d2d44;">
                    <span class="fw-semibold"><i class="bi bi-plus-circle me-1.5"></i>Especificaciones de Hardware</span>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('hardwares.store') }}" method="POST">
                        @csrf
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="procesador" class="form-label fw-semibold small text-muted">Procesador</label>
                                <input type="text" name="procesador" id="procesador" class="form-control"
                                       placeholder="Intel Core i7-10700K, Ryzen 5..." value="{{ old('procesador') }}">
                            </div>
                            <div class="col-md-6">
                                <label for="ram_gb" class="form-label fw-semibold small text-muted">RAM (GB) <span class="text-danger">*</span></label>
                                <input type="number" name="ram_gb" id="ram_gb"
                                       class="form-control @error('ram_gb') is-invalid @enderror"
                                       required value="{{ old('ram_gb') }}" placeholder="Ej: 16">
                                @error('ram_gb')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="almacenamiento_gb" class="form-label fw-semibold small text-muted">Almacenamiento (GB) <span class="text-danger">*</span></label>
                                <input type="number" name="almacenamiento_gb" id="almacenamiento_gb"
                                       class="form-control @error('almacenamiento_gb') is-invalid @enderror"
                                       required value="{{ old('almacenamiento_gb') }}" placeholder="Ej: 512">
                                @error('almacenamiento_gb')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="tipo_almacenamiento" class="form-label fw-semibold small text-muted">Tipo de Almacenamiento <span class="text-danger">*</span></label>
                                <select name="tipo_almacenamiento" id="tipo_almacenamiento"
                                        class="form-select @error('tipo_almacenamiento') is-invalid @enderror" required>
                                    <option value="">Seleccionar tipo</option>
                                    <option value="HDD" {{ old('tipo_almacenamiento') == 'HDD' ? 'selected' : '' }}>HDD</option>
                                    <option value="SSD" {{ old('tipo_almacenamiento') == 'SSD' ? 'selected' : '' }}>SSD</option>
                                    <option value="NVMe" {{ old('tipo_almacenamiento') == 'NVMe' ? 'selected' : '' }}>NVMe</option>
                                </select>
                                @error('tipo_almacenamiento')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                            <a href="{{ route('hardwares.index') }}" class="btn btn-outline-secondary px-3">Cancelar</a>
                            <button type="submit" class="btn btn-primary px-4 shadow-sm">
                                <i class="bi bi-save me-1"></i>Guardar Hardware
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
