@extends('layouts.app')

@section('title', 'Gestión de Responsables')

@section('content')
<div class="container-fluid">
    {{-- Encabezado --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-1 text-dark fw-bold">
                <i class="bi bi-people-fill text-primary me-2"></i>Responsables de Equipos
            </h4>
            <span class="text-muted" style="font-size: 0.9rem;">
                Administración de personal asignado, cargos y oficinas correspondientes
            </span>
        </div>
        <div>
            <button type="button" class="btn btn-primary shadow-sm px-3" data-bs-toggle="modal" data-bs-target="#modalCrearResponsable" title="Nuevo Responsable">
                <i class="bi bi-plus-circle me-1"></i> Nuevo Responsable
            </button>
        </div>
    </div>

    {{-- Filtros y Búsqueda --}}
    <div class="card shadow-sm border-0 rounded-3 mb-3">
        <div class="card-body p-3">
            <form action="{{ route('responsables.index') }}" method="GET" class="row g-2.5 align-items-end">
                <div class="col-md-4 col-sm-6">
                    <label class="form-label form-label-sm mb-1 fw-semibold text-muted">Búsqueda rápida</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control form-control-sm border-start-0" 
                               placeholder="Buscar por nombre, cargo, oficina..." 
                               value="{{ request('search') }}">
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <label class="form-label form-label-sm mb-1 fw-semibold text-muted">Oficina / Sede</label>
                    <select name="oficina_id" class="form-select form-select-sm select2">
                        <option value="">Todas las Oficinas</option>
                        @foreach($oficinas as $ofi)
                            <option value="{{ $ofi->id }}" {{ request('oficina_id') == $ofi->id ? 'selected' : '' }}>
                                {{ $ofi->nombre_oficina }} ({{ $ofi->agencia->nombre_agencia ?? 'N/A' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 col-sm-6">
                    <label class="form-label form-label-sm mb-1 fw-semibold text-muted">Cargo</label>
                    <select name="cargo" class="form-select form-select-sm select2">
                        <option value="">Todos los Cargos</option>
                        @foreach($cargos as $c)
                            <option value="{{ $c }}" {{ request('cargo') == $c ? 'selected' : '' }}>
                                {{ $c }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2 col-sm-6 d-flex gap-1">
                    <button type="submit" class="btn btn-outline-primary btn-sm flex-grow-1 shadow-sm">
                        <i class="bi bi-funnel me-1"></i> Filtrar
                    </button>
                    @if(request()->hasAny(['search', 'oficina_id', 'cargo']))
                        <a href="{{ route('responsables.index') }}" class="btn btn-outline-danger btn-sm shadow-sm" title="Limpiar filtros">
                            <i class="bi bi-arrow-clockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Tabla de Responsables --}}
    <div class="card shadow-sm border-0 rounded-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark" style="background-color: #1d2d44; font-size: 0.88rem;">
                    <tr>
                        <th class="py-2.5 ps-3" style="width: 50px;">#</th>
                        <th class="py-2.5" style="width: 110px;">DNI</th>
                        <th class="py-2.5">Responsable</th>
                        <th class="py-2.5">Cargo / Puesto</th>
                        <th class="py-2.5">Oficina Asignada</th>
                        <th class="py-2.5">Agencia</th>
                        <th class="py-2.5 text-center" style="width: 140px;">Acciones</th>
                    </tr>
                </thead>
                <tbody style="font-size: 0.92rem;">
                    @forelse($responsables as $resp)
                    <tr>
                        <td class="ps-3 text-muted fw-bold">{{ $resp->id }}</td>
                        <td>
                            @if($resp->dni)
                                <span class="font-monospace fw-bold text-dark badge bg-light text-dark border">
                                    <i class="bi bi-card-heading me-1 text-muted"></i>{{ $resp->dni }}
                                </span>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-2.5" style="width: 36px; height: 36px;">
                                    <i class="bi bi-person fs-5"></i>
                                </div>
                                <div>
                                    <span class="fw-bold text-dark d-block">{{ $resp->nombre_responsable }}</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($resp->cargo)
                                <span class="badge bg-light text-dark border px-2.5 py-1">
                                    <i class="bi bi-briefcase me-1 text-primary"></i>{{ $resp->cargo }}
                                </span>
                            @else
                                <span class="text-muted small italic">— Sin especificar —</span>
                            @endif
                        </td>
                        <td>
                            @if($resp->oficina)
                                <span class="fw-semibold text-dark">
                                    <i class="bi bi-geo-alt text-danger me-1"></i>{{ $resp->oficina->nombre_oficina }}
                                </span>
                            @else
                                <span class="text-muted small">— Sin oficina —</span>
                            @endif
                        </td>
                        <td>
                            <span class="text-muted small">
                                {{ $resp->oficina?->agencia?->nombre_agencia ?? '—' }}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('responsables.show', $resp) }}" class="btn btn-sm btn-outline-info p-1 px-2" title="Ver detalles y equipos asignados">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('responsables.edit', $resp) }}" class="btn btn-sm btn-outline-warning p-1 px-2" title="Editar Responsable">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('responsables.destroy', $resp) }}" method="POST" class="d-inline-block" onsubmit="return confirm('¿Seguro que desea eliminar este responsable?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger p-1 px-2" title="Eliminar">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-people fs-1 d-block mb-2 text-secondary opacity-50"></i>
                            <h6 class="fw-bold">No se encontraron responsables registrados</h6>
                            <p class="small mb-0">Comience agregando uno nuevo con el botón superior.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($responsables->hasPages())
        <div class="card-footer bg-light border-top py-2.5 px-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="text-muted small">
                Mostrando {{ $responsables->firstItem() }} a {{ $responsables->lastItem() }} de {{ $responsables->total() }} responsables
            </span>
            <div>
                {{ $responsables->links('pagination::bootstrap-5') }}
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Modal Crear Responsable --}}
<div class="modal fade" id="modalCrearResponsable" tabindex="-1" aria-labelledby="modalCrearResponsableLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 540px;">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 py-3 px-4 text-white rounded-top-4" style="background: linear-gradient(135deg, #1d2d44 0%, #2b4366 100%);">
                <div class="d-flex align-items-center gap-2.5">
                    <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                        <i class="bi bi-person-plus-fill text-white fs-5"></i>
                    </div>
                    <div>
                        <h6 class="modal-title fw-bold mb-0" id="modalCrearResponsableLabel">Nuevo Responsable</h6>
                        <small class="text-white-50" style="font-size: 0.78rem;">Registrar colaborador para asignación de activos</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form action="{{ route('responsables.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-sm-4">
                            <label for="modal_dni" class="form-label fw-semibold small text-secondary mb-1">DNI</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light"><i class="bi bi-card-heading text-muted"></i></span>
                                <input type="text" name="dni" id="modal_dni"
                                       class="form-control font-monospace @error('dni') is-invalid @enderror"
                                       placeholder="47070551" maxlength="20" value="{{ old('dni') }}">
                                @error('dni')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-sm-8">
                            <label for="modal_nombre_responsable" class="form-label fw-semibold small text-secondary mb-1">Nombre y Apellidos <span class="text-danger">*</span></label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light"><i class="bi bi-person text-muted"></i></span>
                                <input type="text" name="nombre_responsable" id="modal_nombre_responsable"
                                       class="form-control @error('nombre_responsable') is-invalid @enderror"
                                       placeholder="Ej: JUAN CARLOS QUISPE FLORES" value="{{ old('nombre_responsable') }}" required>
                                @error('nombre_responsable')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-sm-6 position-relative">
                            <label for="modal_cargo" class="form-label fw-semibold small text-secondary mb-1">Cargo / Puesto</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light"><i class="bi bi-briefcase text-muted"></i></span>
                                <input type="text" name="cargo" id="modal_cargo" autocomplete="off"
                                       class="form-control @error('cargo') is-invalid @enderror"
                                       placeholder="Ej: Administrador, Cajero..." value="{{ old('cargo') }}">
                                @error('cargo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <ul id="cargoSuggestionsMenu" class="dropdown-menu shadow border bg-white py-1"
                                style="max-height: 380px; overflow-y: auto; z-index: 2000; position: fixed; min-width: 280px; width: max-content; max-width: min(460px, 90vw); border-radius: 6px;">
                                @foreach($cargos as $c)
                                    <li><button type="button" class="dropdown-item small py-1.5 text-dark cargo-suggestion-item">{{ $c }}</button></li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="col-sm-6">
                            <label for="modal_oficina_id" class="form-label fw-semibold small text-secondary mb-1">Oficina Asignada</label>
                            <select name="oficina_id" id="modal_oficina_id"
                                    class="form-select form-select-sm @error('oficina_id') is-invalid @enderror">
                                <option value="">— Seleccionar oficina —</option>
                                @foreach($oficinas as $ofi)
                                    <option value="{{ $ofi->id }}" {{ old('oficina_id') == $ofi->id ? 'selected' : '' }}>
                                        {{ $ofi->nombre_oficina }} ({{ $ofi->agencia->nombre_agencia ?? 'N/A' }})
                                    </option>
                                @endforeach
                            </select>
                            @error('oficina_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 py-2.5 px-4 d-flex justify-content-end gap-2 rounded-bottom-4">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary btn-sm px-4 shadow-sm">
                        <i class="bi bi-check2-circle me-1"></i>Guardar Responsable
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (window.jQuery && $.fn.select2) {
        $('.select2').select2({
            theme: 'bootstrap-5',
            width: '100%',
            allowClear: true
        });
    }

    const cargoInput = document.getElementById('modal_cargo');
    const cargoMenu = document.getElementById('cargoSuggestionsMenu');
    if (cargoInput && cargoMenu) {
        const items = Array.from(cargoMenu.querySelectorAll('.cargo-suggestion-item'));
        document.body.appendChild(cargoMenu);

        function positionCargoMenu() {
            const rect = cargoInput.getBoundingClientRect();
            const spaceAbove = rect.top - 12;
            const spaceBelow = window.innerHeight - rect.bottom - 12;
            cargoMenu.style.left = rect.left + 'px';
            cargoMenu.style.minWidth = Math.max(rect.width, 280) + 'px';

            if (spaceAbove > spaceBelow && spaceAbove >= 200) {
                cargoMenu.style.top = 'auto';
                cargoMenu.style.bottom = (window.innerHeight - rect.top + 4) + 'px';
                cargoMenu.style.maxHeight = Math.min(420, spaceAbove) + 'px';
            } else {
                cargoMenu.style.bottom = 'auto';
                cargoMenu.style.top = (rect.bottom + 4) + 'px';
                cargoMenu.style.maxHeight = Math.min(420, Math.max(180, spaceBelow)) + 'px';
            }
        }

        function filterCargos() {
            const q = cargoInput.value.trim().toLowerCase();
            let visible = 0;
            items.forEach(btn => {
                const match = btn.textContent.toLowerCase().includes(q);
                btn.parentElement.style.display = match ? '' : 'none';
                if (match) visible++;
            });
            if (visible > 0) {
                positionCargoMenu();
                cargoMenu.classList.add('show');
            } else {
                cargoMenu.classList.remove('show');
            }
        }

        cargoInput.addEventListener('focus', filterCargos);
        cargoInput.addEventListener('input', filterCargos);
        window.addEventListener('resize', () => {
            if (cargoMenu.classList.contains('show')) positionCargoMenu();
        });
        cargoMenu.addEventListener('click', function (e) {
            const btn = e.target.closest('.cargo-suggestion-item');
            if (!btn) return;
            cargoInput.value = btn.textContent.trim();
            cargoMenu.classList.remove('show');
        });
        document.addEventListener('click', function (e) {
            if (!cargoInput.contains(e.target) && !cargoMenu.contains(e.target)) {
                cargoMenu.classList.remove('show');
            }
        });
        const modalEl = document.getElementById('modalCrearResponsable');
        if (modalEl) {
            modalEl.addEventListener('hidden.bs.modal', () => cargoMenu.classList.remove('show'));
        }
    }
});
</script>
@if($errors->any())
<script>
document.addEventListener('DOMContentLoaded', () => {
    const el = document.getElementById('modalCrearResponsable');
    if (el && window.bootstrap) new bootstrap.Modal(el).show();
});
</script>
@endif
@endpush
@endsection
