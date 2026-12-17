@extends('layouts.app')

@section('title', 'Gestión de Mantenimientos')

@section('content')
<div class="container-fluid py-2">
    {{-- Encabezado --}}
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h5 class="fw-bold mb-0 text-dark">
                <i class="bi bi-tools text-primary me-2"></i>Centro de Mantenimientos TI
            </h5>
            <small class="text-muted">Control unificado de mantenimientos preventivos y correctivos</small>
        </div>
        <button type="button" class="btn btn-primary btn-sm shadow-sm px-3 btn-modal-mantenimiento"
                data-url="{{ route('admin.mantenimientos.create') }}" data-size="modal-lg">
            <i class="bi bi-plus-circle me-1"></i> Nuevo Mantenimiento
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show py-2 small" role="alert">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Tarjetas KPI Compactas --}}
    <div class="row g-2 mb-3">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #2563eb !important;">
                <div class="card-body py-2 px-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted fw-semibold" style="font-size: 0.72rem;">TOTAL REGISTROS</div>
                        <div class="fs-5 fw-bold text-dark">{{ number_format($stats['total'] ?? 0) }}</div>
                    </div>
                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                        <i class="bi bi-clipboard2-data fs-5"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #10b981 !important;">
                <div class="card-body py-2 px-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted fw-semibold" style="font-size: 0.72rem;">PREVENTIVOS</div>
                        <div class="fs-5 fw-bold text-success">{{ number_format($stats['preventivos'] ?? 0) }}</div>
                    </div>
                    <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                        <i class="bi bi-shield-check fs-5"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #f59e0b !important;">
                <div class="card-body py-2 px-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted fw-semibold" style="font-size: 0.72rem;">CORRECTIVOS</div>
                        <div class="fs-5 fw-bold text-warning-emphasis">{{ number_format($stats['correctivos'] ?? 0) }}</div>
                    </div>
                    <div class="rounded-circle bg-warning bg-opacity-10 text-warning-emphasis d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                        <i class="bi bi-wrench-adjustable fs-5"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #7c3aed !important;">
                <div class="card-body py-2 px-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted fw-semibold" style="font-size: 0.72rem;">ESTE MES</div>
                        <div class="fs-5 fw-bold" style="color: #7c3aed;">{{ number_format($stats['mes_actual'] ?? 0) }}</div>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: rgba(124,58,237,0.1); color: #7c3aed;">
                        <i class="bi bi-calendar-check fs-5"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filtros en tiempo real --}}
    <div class="card shadow-sm border-0 mb-3">
        <div class="card-body py-2 px-3">
            <form method="GET" action="{{ route('admin.mantenimientos.index') }}" id="filtros-mantenimientos" class="row g-2 align-items-center">
                <div class="col-md-3 col-sm-6">
                    <select name="mantenible_type" id="filtroTipoActivo" class="form-select form-select-sm">
                        <option value="">Todas las categorías</option>
                        @foreach(\App\Models\Mantenimiento::MANTENIBLE_TYPES as $key => $label)
                            <option value="{{ $key }}" {{ request('mantenible_type') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 col-sm-6">
                    <select name="tipo_mantenimiento" id="filtroTipoMant" class="form-select form-select-sm">
                        <option value="">Todos los tipos</option>
                        @foreach(\App\Models\Mantenimiento::TIPOS as $tipo)
                            <option value="{{ $tipo }}" {{ request('tipo_mantenimiento') === $tipo ? 'selected' : '' }}>{{ $tipo }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 col-sm-8">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" id="filtroSearchMant" class="form-control" value="{{ request('search') }}" placeholder="Buscar descripción, falla, solución...">
                    </div>
                </div>
                <div class="col-md-2 col-sm-4 d-flex gap-1">
                    <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-funnel me-1"></i>Filtrar</button>
                    <a href="{{ route('admin.mantenimientos.index') }}" class="btn btn-outline-secondary btn-sm" title="Limpiar"><i class="bi bi-x-lg"></i></a>
                </div>
            </form>
        </div>
    </div>

    {{-- Contenedor AJAX de Tabla --}}
    <div id="mantenimientos-table-container">
        @include('admin.mantenimientos.partials.table')
    </div>
</div>

{{-- Modal Dinámico de Mantenimientos --}}
<div class="modal fade" id="modalMantenimiento" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow border-0" id="modalMantenimientoContent"></div>
    </div>
</div>

@push('scripts')
<style>
    #modalMantenimiento { z-index: 1060 !important; }
    .modal-backdrop { z-index: 1050 !important; }
    .select2-container--open { z-index: 1070 !important; }
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('modalMantenimiento');
    const modalContent = document.getElementById('modalMantenimientoContent');
    const tableContainer = document.getElementById('mantenimientos-table-container');
    const formFiltros = document.getElementById('filtros-mantenimientos');

    if (modalEl && modalEl.parentElement !== document.body) {
        document.body.appendChild(modalEl);
    }

    function initAssetSelector() {
        const typeSelect = document.getElementById('modal_mantenible_type');
        const assetSelect = document.getElementById('modal_mantenible_id');
        if (!typeSelect || !assetSelect) return;

        const assetsMap = JSON.parse(typeSelect.dataset.assets || '{}');
        const preselectedId = typeSelect.dataset.selectedId || '';

        function populate(selectedId) {
            const list = assetsMap[typeSelect.value] || [];
            assetSelect.innerHTML = '<option value="">— Seleccione Activo —</option>';
            list.forEach(item => {
                const opt = document.createElement('option');
                opt.value = item.id;
                opt.textContent = item.label;
                if (String(item.id) === String(selectedId)) opt.selected = true;
                assetSelect.appendChild(opt);
            });

            if (window.jQuery && $.fn.select2) {
                $(assetSelect).select2({
                    theme: 'bootstrap-5',
                    dropdownParent: $('#modalMantenimiento'),
                    width: '100%'
                });
            }
        }

        typeSelect.addEventListener('change', () => populate(''));
        populate(preselectedId);
    }

    function cargarTabla(url) {
        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' } })
            .then(r => r.text())
            .then(html => { tableContainer.innerHTML = html; })
            .catch(() => {});
    }

    // Filtros AJAX
    ['filtroTipoActivo', 'filtroTipoMant'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.addEventListener('change', () => {
            const params = new URLSearchParams(new FormData(formFiltros));
            cargarTabla(formFiltros.action + '?' + params.toString());
        });
    });

    let searchTimer;
    const searchInput = document.getElementById('filtroSearchMant');
    if (searchInput) {
        searchInput.addEventListener('input', () => {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => {
                const params = new URLSearchParams(new FormData(formFiltros));
                cargarTabla(formFiltros.action + '?' + params.toString());
            }, 300);
        });
    }

    // Paginación AJAX y Modales
    document.addEventListener('click', function (e) {
        const pageLink = e.target.closest('#mantenimientos-table-container .pagination a');
        if (pageLink) {
            e.preventDefault();
            cargarTabla(pageLink.href);
            return;
        }

        const btnModal = e.target.closest('.btn-modal-mantenimiento');
        if (btnModal) {
            e.preventDefault();
            const url = btnModal.getAttribute('data-url');
            if (!url) return;

            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' } })
                .then(r => { if (!r.ok) throw new Error(); return r.text(); })
                .then(html => {
                    modalContent.innerHTML = html;
                    const bsModal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                    bsModal.show();
                    initAssetSelector();
                })
                .catch(() => {
                    modalContent.innerHTML = '<div class="modal-body text-center py-4 text-danger small">No se pudo cargar el contenido.</div>';
                    (bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl)).show();
                });
        }
    });

    // Submit AJAX de Create / Edit
    document.addEventListener('submit', function (e) {
        const form = e.target.closest('#form-mantenimiento-modal');
        if (!form) return;

        e.preventDefault();
        const btn = form.querySelector('button[type="submit"]');
        const origHtml = btn ? btn.innerHTML : '';
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Guardando...';
        }

        const errBox = form.querySelector('#modal-mantenimiento-errors');
        if (errBox) { errBox.classList.add('d-none'); errBox.innerHTML = ''; }

        fetch(form.action, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            body: new FormData(form)
        })
        .then(async res => {
            const data = await res.json().catch(() => ({}));
            if (!res.ok) {
                let msg = data.message || 'Error al guardar el mantenimiento.';
                if (data.errors) msg = Object.values(data.errors).flat().join('<br>');
                if (errBox) { errBox.innerHTML = msg; errBox.classList.remove('d-none'); }
                throw new Error(msg);
            }
            const bsModal = bootstrap.Modal.getInstance(modalEl);
            if (bsModal) bsModal.hide();
            window.location.reload();
        })
        .catch(() => {})
        .finally(() => {
            if (btn) { btn.disabled = false; btn.innerHTML = origHtml; }
        });
    });
});
</script>
@endpush
@endsection
