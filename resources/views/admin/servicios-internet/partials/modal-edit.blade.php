@php
    /** @var \App\Models\ServicioInternet $servicio */
    /** @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\Oficina> $oficinas */
@endphp
<div class="modal-header py-2 px-3 text-white border-0" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
    <div class="d-flex align-items-center gap-2">
        <div class="rounded-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background: rgba(255,255,255,0.2);">
            <i class="bi bi-wifi text-white fs-6"></i>
        </div>
        <div>
            <h6 class="modal-title mb-0 fw-bold text-white" style="font-size: 0.95rem;">Editar Servicio de Internet</h6>
            <div class="text-white-50" style="font-size: 0.72rem;">
                {{ $servicio->nombre_proveedor }} · {{ $servicio->oficina?->nombre_oficina ?? 'Sin oficina' }}
            </div>
        </div>
    </div>
    <button type="button" class="btn-close btn-close-white btn-sm" data-bs-dismiss="modal" aria-label="Cerrar"></button>
</div>

<form id="form-editar-servicio-modal" action="{{ route('admin.servicios-internet.update', $servicio) }}" method="POST">
    @method('PUT')
    <div class="modal-body p-3" style="max-height: 75vh; overflow-y: auto;">
        <div id="modal-servicio-errors" class="alert alert-danger py-2 px-3 small d-none mb-3"></div>
        @include('admin.servicios-internet.form', ['servicio' => $servicio, 'oficinas' => $oficinas, 'hideButtons' => true])
    </div>
    <div class="modal-footer bg-light border-top py-2 px-3 d-flex justify-content-between align-items-center">
        <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">
            <i class="bi bi-x-circle me-1"></i>Cancelar
        </button>
        <button type="submit" class="btn btn-warning btn-sm px-4 text-dark fw-semibold">
            <i class="bi bi-check-circle me-1"></i>Actualizar Servicio
        </button>
    </div>
</form>
