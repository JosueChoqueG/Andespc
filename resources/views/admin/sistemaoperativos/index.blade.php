@extends('layouts.app')

@section('title', 'Sistemas Operativos')

@section('content')
<div class="container py-2" style="max-width: 860px;">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h4 class="mb-0 fw-bold text-dark">
                <i class="bi bi-windows text-primary me-2"></i>Sistemas Operativos
            </h4>
            <small class="text-muted">Sistemas operativos, ediciones y versiones</small>
        </div>
        <button type="button" class="btn btn-primary btn-sm shadow-sm px-3" data-bs-toggle="modal" data-bs-target="#modalCrearSO">
            <i class="bi bi-plus-lg me-1"></i> Nuevo Sistema
        </button>
    </div>

    <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
        <div class="card-header bg-white border-bottom py-2.5 px-3 d-flex justify-content-between align-items-center gap-2 flex-wrap">
            <div class="input-group input-group-sm" style="max-width: 280px;">
                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control bg-light border-start-0" placeholder="Buscar sistema operativo..." data-table-search="tabla-so">
            </div>
            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1.5 fw-semibold">
                {{ $sistemaoperativos->count() }} {{ $sistemaoperativos->count() === 1 ? 'registro' : 'registros' }}
            </span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="tabla-so">
                <thead style="background-color: #f8fafc; font-size: 0.78rem;" class="text-uppercase text-muted">
                    <tr>
                        <th class="py-2 ps-3">Nombre</th>
                        <th class="py-2">Edición</th>
                        <th class="py-2" style="width: 120px;">Versión</th>
                        <th class="py-2 pe-3 text-end" style="width: 140px;">Acciones</th>
                    </tr>
                </thead>
                <tbody style="font-size: 0.9rem;">
                    @forelse($sistemaoperativos as $so)
                        <tr>
                            <td class="ps-3 py-2 fw-medium text-dark">
                                <i class="bi bi-windows text-primary opacity-75 me-2"></i>{{ $so->nombre_so }}
                            </td>
                            <td class="py-2">
                                <span class="badge bg-light text-dark border px-2 py-1 fw-normal">{{ $so->edicion ?? 'N/A' }}</span>
                            </td>
                            <td class="py-2 font-monospace text-muted">{{ $so->version ?? 'N/A' }}</td>
                            <td class="pe-3 py-2 text-end text-nowrap">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('sistemaoperativos.show', $so) }}" class="btn btn-light border text-info" title="Ver"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('sistemaoperativos.edit', $so) }}" class="btn btn-light border text-warning" title="Editar"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('sistemaoperativos.destroy', $so) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar este sistema?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-light border text-danger rounded-0 rounded-end" title="Eliminar"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">
                                <i class="bi bi-windows fs-3 d-block mb-1 opacity-50"></i>
                                No hay sistemas operativos registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Crear Sistema Operativo --}}
<div class="modal fade" id="modalCrearSO" tabindex="-1" aria-labelledby="modalCrearSOLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 460px;">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 py-3 px-4 text-white" style="background: linear-gradient(135deg, #1d2d44 0%, #2b4366 100%);">
                <div class="d-flex align-items-center gap-2.5">
                    <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                        <i class="bi bi-windows text-white fs-5"></i>
                    </div>
                    <div>
                        <h6 class="modal-title fw-bold mb-0" id="modalCrearSOLabel">Nuevo Sistema Operativo</h6>
                        <small class="text-white-50" style="font-size: 0.78rem;">Registrar sistema, edición y versión</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form action="{{ route('sistemaoperativos.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="nombre_so" class="form-label fw-semibold small text-secondary mb-1">Nombre <span class="text-danger">*</span></label>
                        <input type="text" name="nombre_so" id="nombre_so"
                               class="form-control @error('nombre_so') is-invalid @enderror"
                               placeholder="Ej: Windows 11, Ubuntu..." value="{{ old('nombre_so') }}" required>
                        @error('nombre_so')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label for="edicion" class="form-label fw-semibold small text-secondary mb-1">Edición</label>
                            <input type="text" name="edicion" id="edicion" class="form-control"
                                   placeholder="Ej: Pro, Home, LTS..." value="{{ old('edicion') }}">
                        </div>
                        <div class="col-sm-6">
                            <label for="version" class="form-label fw-semibold small text-secondary mb-1">Versión</label>
                            <input type="text" name="version" id="version" class="form-control"
                                   placeholder="Ej: 23H2, 24.04..." value="{{ old('version') }}">
                        </div>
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
document.querySelector('[data-table-search="tabla-so"]')?.addEventListener('input', function () {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#tabla-so tbody tr').forEach(tr => {
        tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
});
</script>
@if($errors->any())
<script>
document.addEventListener('DOMContentLoaded', () => {
    const el = document.getElementById('modalCrearSO');
    if (el && window.bootstrap) new bootstrap.Modal(el).show();
});
</script>
@endif
@endsection
