@extends('layouts.app')

@section('title', 'Editar Mantenimiento')

@section('content')
<div class="container py-3" style="max-width: 820px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0"><i class="bi bi-pencil-square me-2 text-warning"></i>Editar Mantenimiento #{{ $mantenimiento->id }}</h4>
        <a href="{{ route('admin.mantenimientos.index') }}" class="btn btn-outline-secondary btn-sm">Volver</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.mantenimientos.update', $mantenimiento) }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="mantenible_type" value="{{ $mantenimiento->mantenible_type }}">
                <input type="hidden" name="mantenible_id" value="{{ $mantenimiento->mantenible_id }}">

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-medium">Tipo Mantenimiento <span class="text-danger">*</span></label>
                        <select name="tipo_mantenimiento" class="form-select form-select-sm" required>
                            @foreach(\App\Models\Mantenimiento::TIPOS as $tipo)
                                <option value="{{ $tipo }}" {{ old('tipo_mantenimiento', $mantenimiento->tipo_mantenimiento) === $tipo ? 'selected' : '' }}>{{ $tipo }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-medium">Fecha Mantenimiento <span class="text-danger">*</span></label>
                        <input type="date" name="fecha_mantenimiento" class="form-control form-control-sm" value="{{ old('fecha_mantenimiento', $mantenimiento->fecha_mantenimiento?->format('Y-m-d')) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-medium">Técnico</label>
                        <select name="tecnico_id" class="form-select form-select-sm">
                            <option value="">Sin asignar</option>
                            @foreach($tecnicos as $tec)
                                <option value="{{ $tec->id }}" {{ old('tecnico_id', $mantenimiento->tecnico_id) == $tec->id ? 'selected' : '' }}>{{ $tec->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-medium">Descripción <span class="text-danger">*</span></label>
                        <textarea name="descripcion_mantenimiento" class="form-control form-control-sm" rows="3" required>{{ old('descripcion_mantenimiento', $mantenimiento->descripcion_mantenimiento) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Fallas Detectadas</label>
                        <textarea name="fallas_detectadas" class="form-control form-control-sm" rows="2">{{ old('fallas_detectadas', $mantenimiento->fallas_detectadas) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Soluciones Aplicadas</label>
                        <textarea name="soluciones_aplicadas" class="form-control form-control-sm" rows="2">{{ old('soluciones_aplicadas', $mantenimiento->soluciones_aplicadas) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-medium">Observaciones</label>
                        <textarea name="observaciones" class="form-control form-control-sm" rows="2">{{ old('observaciones', $mantenimiento->observaciones) }}</textarea>
                    </div>
                </div>
                <div class="mt-3 text-end">
                    <button type="submit" class="btn btn-warning btn-sm px-4"><i class="bi bi-save me-1"></i>Actualizar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
