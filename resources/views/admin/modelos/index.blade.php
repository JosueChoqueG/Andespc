@extends('layouts.app')

@section('title', 'Modelos')

@section('content')
<div class="container py-2" style="max-width: 820px;">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h4 class="mb-0 fw-bold text-dark">
                <i class="bi bi-box-seam text-primary me-2"></i>Modelos
            </h4>
            <small class="text-muted">Modelos asociados a cada marca</small>
        </div>
        <button type="button" class="btn btn-primary btn-sm shadow-sm px-3" data-bs-toggle="modal" data-bs-target="#modalCrearModelo">
            <i class="bi bi-plus-lg me-1"></i> Nuevo Modelo
        </button>
    </div>

    <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
        <div class="card-header bg-white border-bottom py-2.5 px-3 d-flex justify-content-between align-items-center gap-2 flex-wrap">
            <div class="input-group input-group-sm" style="max-width: 280px;">
                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control bg-light border-start-0" placeholder="Buscar modelo o marca..." data-table-search="tabla-modelos">
            </div>
            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1.5 fw-semibold">
                {{ $modelos->count() }} {{ $modelos->count() === 1 ? 'registro' : 'registros' }}
            </span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="tabla-modelos">
                <thead style="background-color: #f8fafc; font-size: 0.78rem;" class="text-uppercase text-muted">
                    <tr>
                        <th class="py-2 ps-3">Modelo</th>
                        <th class="py-2">Marca</th>
                        <th class="py-2 pe-3 text-end" style="width: 140px;">Acciones</th>
                    </tr>
                </thead>
                <tbody style="font-size: 0.9rem;">
                    @forelse($modelos as $m)
                        <tr>
                            <td class="ps-3 py-2 fw-medium text-dark">{{ $m->nombre_modelo }}</td>
                            <td class="py-2">
                                <span class="badge bg-light text-dark border px-2 py-1 fw-normal">
                                    <i class="bi bi-tag text-primary me-1"></i>{{ $m->marca->nombre_marca ?? 'N/A' }}
                                </span>
                            </td>
                            <td class="pe-3 py-2 text-end text-nowrap">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('modelos.show', $m) }}" class="btn btn-light border text-info" title="Ver"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('modelos.edit', $m) }}" class="btn btn-light border text-warning" title="Editar"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('modelos.destroy', $m) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar este modelo?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-light border text-danger rounded-0 rounded-end" title="Eliminar"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-4 text-muted">
                                <i class="bi bi-box-seam fs-3 d-block mb-1 opacity-50"></i>
                                No hay modelos registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Crear Modelo --}}
<div class="modal fade" id="modalCrearModelo" tabindex="-1" aria-labelledby="modalCrearModeloLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 460px;">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 py-3 px-4 text-white" style="background: linear-gradient(135deg, #1d2d44 0%, #2b4366 100%);">
                <div class="d-flex align-items-center gap-2.5">
                    <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                        <i class="bi bi-box-seam text-white fs-5"></i>
                    </div>
                    <div>
                        <h6 class="modal-title fw-bold mb-0" id="modalCrearModeloLabel">Nuevo Modelo</h6>
                        <small class="text-white-50" style="font-size: 0.78rem;">Registrar un modelo asociado a una marca</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form action="{{ route('modelos.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="nombre_modelo" class="form-label fw-semibold small text-secondary mb-1">Nombre del Modelo <span class="text-danger">*</span></label>
                        <input type="text" name="nombre_modelo" id="nombre_modelo"
                               class="form-control @error('nombre_modelo') is-invalid @enderror"
                               placeholder="Ej: ThinkPad E14, OptiPlex 7090..." value="{{ old('nombre_modelo') }}" required>
                        @error('nombre_modelo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-0">
                        <label for="marca_id" class="form-label fw-semibold small text-secondary mb-1">Marca <span class="text-danger">*</span></label>
                        <select name="marca_id" id="marca_id" class="form-select @error('marca_id') is-invalid @enderror" required>
                            <option value="">Seleccionar marca...</option>
                            @foreach($marcas as $marca)
                                <option value="{{ $marca->id }}" {{ old('marca_id') == $marca->id ? 'selected' : '' }}>
                                    {{ $marca->nombre_marca }}
                                </option>
                            @endforeach
                        </select>
                        @error('marca_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 py-2.5 px-4 d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary btn-sm px-4 shadow-sm">
                        <i class="bi bi-check2-circle me-1"></i>Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
document.querySelector('[data-table-search="tabla-modelos"]')?.addEventListener('input', function () {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#tabla-modelos tbody tr').forEach(tr => {
        tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
});
</script>
@if($errors->any())
<script>
document.addEventListener('DOMContentLoaded', () => {
    const el = document.getElementById('modalCrearModelo');
    if (el && window.bootstrap) new bootstrap.Modal(el).show();
});
</script>
@endif
@endsection
