@extends('layouts.app')

@section('title', 'Nuevo Mantenimiento')

@section('content')
<div class="container py-3" style="max-width: 820px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0"><i class="bi bi-plus-circle me-2 text-primary"></i>Nuevo Mantenimiento</h4>
        <a href="{{ route('admin.mantenimientos.index') }}" class="btn btn-outline-secondary btn-sm">Volver</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.mantenimientos.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-medium">Tipo de Activo <span class="text-danger">*</span></label>
                        <select name="mantenible_type" id="mantenible_type" class="form-select form-select-sm" required>
                            @foreach(\App\Models\Mantenimiento::MANTENIBLE_TYPES as $key => $label)
                                <option value="{{ $key }}" {{ old('mantenible_type') === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-medium">Activo <span class="text-danger">*</span></label>
                        <select name="mantenible_id" id="mantenible_id" class="form-select form-select-sm" required></select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-medium">Tipo Mantenimiento <span class="text-danger">*</span></label>
                        <select name="tipo_mantenimiento" class="form-select form-select-sm" required>
                            @foreach(\App\Models\Mantenimiento::TIPOS as $tipo)
                                <option value="{{ $tipo }}" {{ old('tipo_mantenimiento') === $tipo ? 'selected' : '' }}>{{ $tipo }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Fecha Mantenimiento <span class="text-danger">*</span></label>
                        <input type="date" name="fecha_mantenimiento" class="form-control form-control-sm" value="{{ old('fecha_mantenimiento', date('Y-m-d')) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Técnico</label>
                        <select name="tecnico_id" class="form-select form-select-sm">
                            <option value="">Usuario actual</option>
                            @foreach($tecnicos as $tec)
                                <option value="{{ $tec->id }}" {{ old('tecnico_id', auth()->id()) == $tec->id ? 'selected' : '' }}>{{ $tec->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-medium">Descripción <span class="text-danger">*</span></label>
                        <textarea name="descripcion_mantenimiento" class="form-control form-control-sm" rows="3" required>{{ old('descripcion_mantenimiento') }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Fallas Detectadas</label>
                        <textarea name="fallas_detectadas" class="form-control form-control-sm" rows="2">{{ old('fallas_detectadas') }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Soluciones Aplicadas</label>
                        <textarea name="soluciones_aplicadas" class="form-control form-control-sm" rows="2">{{ old('soluciones_aplicadas') }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-medium">Observaciones</label>
                        <textarea name="observaciones" class="form-control form-control-sm" rows="2">{{ old('observaciones') }}</textarea>
                    </div>
                </div>
                <div class="mt-3 text-end">
                    <button type="submit" class="btn btn-primary btn-sm px-4"><i class="bi bi-save me-1"></i>Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

@php
    $assetsMap = [
        'equipo' => $equipos->map(fn($e) => ['id' => $e->id, 'label' => "{$e->nombre_dispositivo} ({$e->numero_serie})"]),
        'impresora' => $impresoras->map(fn($i) => ['id' => $i->id, 'label' => "{$i->marca_impresora} {$i->modelo_impresora} - {$i->tipo_impresora} ({$i->serie_impresora})"]),
        'contabillete' => $contabilletes->map(fn($c) => ['id' => $c->id, 'label' => "{$c->marca_contabilletes} {$c->modelo_contabilletes} ({$c->serie_contabilletes})"]),
    ];
@endphp
<script>
document.addEventListener('DOMContentLoaded', function () {
    const assetsMap = @json($assetsMap);
    const typeSelect = document.getElementById('mantenible_type');
    const idSelect = document.getElementById('mantenible_id');

    function populateAssets() {
        const list = assetsMap[typeSelect.value] || [];
        idSelect.innerHTML = '';
        list.forEach(item => {
            const opt = document.createElement('option');
            opt.value = item.id;
            opt.textContent = item.label;
            idSelect.appendChild(opt);
        });
    }

    typeSelect.addEventListener('change', populateAssets);
    populateAssets();
});
</script>
@endsection
