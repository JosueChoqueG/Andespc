@extends('layouts.app')

@section('title', 'Hardware Registrado')

@section('content')
<div class="container py-2" style="max-width: 960px;">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h4 class="mb-0 fw-bold text-dark">
                <i class="bi bi-cpu text-primary me-2"></i>Hardware
            </h4>
            <small class="text-muted">Procesador, memoria RAM y almacenamiento</small>
        </div>
        <button type="button" class="btn btn-primary btn-sm shadow-sm px-3" data-bs-toggle="modal" data-bs-target="#modalCrearHardware">
            <i class="bi bi-plus-lg me-1"></i> Nuevo Hardware
        </button>
    </div>

    <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
        <div class="card-header bg-white border-bottom py-2.5 px-3 d-flex justify-content-between align-items-center gap-2 flex-wrap">
            <div class="input-group input-group-sm" style="max-width: 300px;">
                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control bg-light border-start-0" placeholder="Buscar procesador, RAM, SSD..." data-table-search="tabla-hardware">
            </div>
            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1.5 fw-semibold">
                {{ $hardwares->count() }} {{ $hardwares->count() === 1 ? 'registro' : 'registros' }}
            </span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="tabla-hardware">
                <thead style="background-color: #f8fafc; font-size: 0.78rem;" class="text-uppercase text-muted">
                    <tr>
                        <th class="py-2 ps-3">Procesador</th>
                        <th class="py-2" style="width: 110px;">RAM</th>
                        <th class="py-2" style="width: 150px;">Almacenamiento</th>
                        <th class="py-2" style="width: 100px;">Tipo</th>
                        <th class="py-2 pe-3 text-end" style="width: 140px;">Acciones</th>
                    </tr>
                </thead>
                <tbody style="font-size: 0.9rem;">
                    @forelse($hardwares as $hw)
                        <tr>
                            <td class="ps-3 py-2 fw-medium text-dark">{{ $hw->procesador ?? 'N/A' }}</td>
                            <td class="py-2">
                                <span class="badge bg-light text-dark border px-2 py-1 fw-normal">{{ $hw->ram_gb }} GB</span>
                            </td>
                            <td class="py-2">
                                <span class="badge bg-light text-dark border px-2 py-1 fw-normal">{{ $hw->almacenamiento_gb }} GB</span>
                            </td>
                            <td class="py-2">
                                <span class="badge bg-{{ $hw->tipo_almacenamiento == 'SSD' ? 'success' : ($hw->tipo_almacenamiento == 'NVMe' ? 'primary' : 'secondary') }} px-2 py-1">
                                    {{ $hw->tipo_almacenamiento }}
                                </span>
                            </td>
                            <td class="pe-3 py-2 text-end text-nowrap">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('hardwares.show', $hw) }}" class="btn btn-light border text-info" title="Ver"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('hardwares.edit', $hw) }}" class="btn btn-light border text-warning" title="Editar"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('hardwares.destroy', $hw) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar este hardware? Esta acción no se puede deshacer.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-light border text-danger rounded-0 rounded-end" title="Eliminar"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                <i class="bi bi-cpu fs-3 d-block mb-1 opacity-50"></i>
                                No hay configuraciones de hardware registradas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Crear Hardware --}}
<div class="modal fade" id="modalCrearHardware" tabindex="-1" aria-labelledby="modalCrearHardwareLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 520px;">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 py-3 px-4 text-white" style="background: linear-gradient(135deg, #1d2d44 0%, #2b4366 100%);">
                <div class="d-flex align-items-center gap-2.5">
                    <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                        <i class="bi bi-cpu text-white fs-5"></i>
                    </div>
                    <div>
                        <h6 class="modal-title fw-bold mb-0" id="modalCrearHardwareLabel">Nuevo Hardware</h6>
                        <small class="text-white-50" style="font-size: 0.78rem;">Configuración de procesador, RAM y almacenamiento</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form action="{{ route('hardwares.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="procesador" class="form-label fw-semibold small text-secondary mb-1">Procesador</label>
                            <input type="text" name="procesador" id="procesador" class="form-control"
                                   placeholder="Ej: Intel Core i7-10700K, Ryzen 5..." value="{{ old('procesador') }}">
                        </div>
                        <div class="col-sm-6">
                            <label for="ram_gb" class="form-label fw-semibold small text-secondary mb-1">RAM (GB) <span class="text-danger">*</span></label>
                            <input type="number" name="ram_gb" id="ram_gb"
                                   class="form-control @error('ram_gb') is-invalid @enderror"
                                   placeholder="Ej: 16" value="{{ old('ram_gb') }}" required>
                            @error('ram_gb')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-sm-6">
                            <label for="almacenamiento_gb" class="form-label fw-semibold small text-secondary mb-1">Almacenamiento (GB) <span class="text-danger">*</span></label>
                            <input type="number" name="almacenamiento_gb" id="almacenamiento_gb"
                                   class="form-control @error('almacenamiento_gb') is-invalid @enderror"
                                   placeholder="Ej: 512" value="{{ old('almacenamiento_gb') }}" required>
                            @error('almacenamiento_gb')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label for="tipo_almacenamiento" class="form-label fw-semibold small text-secondary mb-1">Tipo de Almacenamiento <span class="text-danger">*</span></label>
                            <select name="tipo_almacenamiento" id="tipo_almacenamiento"
                                    class="form-select @error('tipo_almacenamiento') is-invalid @enderror" required>
                                <option value="">Seleccionar tipo...</option>
                                <option value="HDD" {{ old('tipo_almacenamiento') == 'HDD' ? 'selected' : '' }}>HDD</option>
                                <option value="SSD" {{ old('tipo_almacenamiento') == 'SSD' ? 'selected' : '' }}>SSD</option>
                                <option value="NVMe" {{ old('tipo_almacenamiento') == 'NVMe' ? 'selected' : '' }}>NVMe</option>
                            </select>
                            @error('tipo_almacenamiento')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
document.querySelector('[data-table-search="tabla-hardware"]')?.addEventListener('input', function () {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#tabla-hardware tbody tr').forEach(tr => {
        tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
});
</script>
@if($errors->any())
<script>
document.addEventListener('DOMContentLoaded', () => {
    const el = document.getElementById('modalCrearHardware');
    if (el && window.bootstrap) new bootstrap.Modal(el).show();
});
</script>
@endif
@endsection
