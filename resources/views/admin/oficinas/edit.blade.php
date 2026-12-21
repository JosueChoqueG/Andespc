@extends('layouts.app')

@section('title', 'Editar Oficina')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="mb-0 fw-bold text-dark"><i class="bi bi-door-open text-warning me-2"></i>Editar Oficina</h4>
                    <small class="text-muted">Actualizar los datos de la oficina seleccionada</small>
                </div>
                <a href="{{ route('oficinas.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Volver
                </a>
            </div>

            <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
                <div class="card-header py-2.5 px-3 text-dark" style="background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);">
                    <span class="fw-semibold"><i class="bi bi-pencil-square me-1.5"></i>{{ $oficina->nombre_oficina }}</span>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('oficinas.update', $oficina) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="nombre_oficina" class="form-label fw-semibold small text-muted">Nombre de la Oficina <span class="text-danger">*</span></label>
                            <input type="text" name="nombre_oficina" id="nombre_oficina"
                                   class="form-control @error('nombre_oficina') is-invalid @enderror"
                                   required value="{{ old('nombre_oficina', $oficina->nombre_oficina) }}">
                            @error('nombre_oficina')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="agencia_id" class="form-label fw-semibold small text-muted">Agencia <span class="text-danger">*</span></label>
                            <select name="agencia_id" id="agencia_id" class="form-select select2 @error('agencia_id') is-invalid @enderror" required>
                                <option value="">Seleccionar agencia</option>
                                @foreach($agencias as $agencia)
                                    <option value="{{ $agencia->id }}"
                                        {{ old('agencia_id', $oficina->agencia_id) == $agencia->id ? 'selected' : '' }}>
                                        {{ $agencia->nombre_agencia }} ({{ $agencia->codigo_agencia }})
                                    </option>
                                @endforeach
                            </select>
                            @error('agencia_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                            <a href="{{ route('oficinas.index') }}" class="btn btn-outline-secondary px-3">Cancelar</a>
                            <button type="submit" class="btn btn-warning px-4 shadow-sm fw-semibold text-dark">
                                <i class="bi bi-save me-1"></i>Actualizar Oficina
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
