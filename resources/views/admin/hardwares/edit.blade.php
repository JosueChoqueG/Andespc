@extends('layouts.app')

@section('title', 'Editar Configuración de Hardware')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="mb-0 fw-bold text-dark"><i class="bi bi-cpu text-warning me-2"></i>Editar Hardware</h4>
                    <small class="text-muted">Actualizar especificaciones de la configuración seleccionada</small>
                </div>
                <a href="{{ route('hardwares.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Volver
                </a>
            </div>

            <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
                <div class="card-header py-2.5 px-3 text-dark" style="background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);">
                    <span class="fw-semibold"><i class="bi bi-pencil-square me-1.5"></i>{{ $hardware->procesador ?? 'Hardware #' . $hardware->id }}</span>
                </div>
                <div class="card-body p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger py-2 px-3 small">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('hardwares.update', $hardware) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="procesador" class="form-label fw-semibold small text-muted">Procesador</label>
                                <input type="text" name="procesador" id="procesador" class="form-control"
                                       value="{{ old('procesador', $hardware->procesador) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="ram_gb" class="form-label fw-semibold small text-muted">RAM (GB) <span class="text-danger">*</span></label>
                                <input type="number" name="ram_gb" id="ram_gb" class="form-control" required
                                       value="{{ old('ram_gb', $hardware->ram_gb) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="almacenamiento_gb" class="form-label fw-semibold small text-muted">Almacenamiento (GB) <span class="text-danger">*</span></label>
                                <input type="number" name="almacenamiento_gb" id="almacenamiento_gb" class="form-control" required
                                       value="{{ old('almacenamiento_gb', $hardware->almacenamiento_gb) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="tipo_almacenamiento" class="form-label fw-semibold small text-muted">Tipo de Almacenamiento <span class="text-danger">*</span></label>
                                <select name="tipo_almacenamiento" id="tipo_almacenamiento" class="form-select" required>
                                    <option value="">Seleccionar tipo</option>
                                    <option value="HDD" {{ old('tipo_almacenamiento', $hardware->tipo_almacenamiento) == 'HDD' ? 'selected' : '' }}>HDD</option>
                                    <option value="SSD" {{ old('tipo_almacenamiento', $hardware->tipo_almacenamiento) == 'SSD' ? 'selected' : '' }}>SSD</option>
                                    <option value="NVMe" {{ old('tipo_almacenamiento', $hardware->tipo_almacenamiento) == 'NVMe' ? 'selected' : '' }}>NVMe</option>
                                </select>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                            <a href="{{ route('hardwares.index') }}" class="btn btn-outline-secondary px-3">Cancelar</a>
                            <button type="submit" class="btn btn-warning px-4 shadow-sm fw-semibold text-dark">
                                <i class="bi bi-save me-1"></i>Actualizar Hardware
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
