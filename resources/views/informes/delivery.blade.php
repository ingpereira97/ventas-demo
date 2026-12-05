@extends('layouts.app')

@section('title', 'Informe de Delivery')

@section('content')
<div class="container-fluid" style="max-width: 1200px;">

    <!-- ENCABEZADO -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2 no-print">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-motorcycle text-primary me-2"></i> Informe de Delivery
        </h1>
        <button onclick="window.print()" class="btn btn-primary shadow-sm fw-bold">
            <i class="fas fa-print me-1"></i> Imprimir Reporte
        </button>
    </div>

    <!-- TARJETA DE FILTROS -->
    <div class="card shadow-sm border-0 mb-4 rounded-3 no-print">
        <div class="card-body p-3 bg-white">
            <form method="GET" action="{{ route('informes.delivery') }}" id="formFiltroDelivery" class="row g-3 align-items-end">
                
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted mb-1">Filtrar por</label>
                    <select name="tipo" id="tipoFiltro" class="form-select form-select-sm fw-semibold">
                        <option value="rango" {{ ($filtroTipo ?? 'rango') === 'rango' ? 'selected' : '' }}>Rango / Fechas</option>
                        <option value="dia" {{ ($filtroTipo ?? '') === 'dia' ? 'selected' : '' }}>Por Día</option>
                        <option value="mes" {{ ($filtroTipo ?? '') === 'mes' ? 'selected' : '' }}>Por Mes</option>
                    </select>
                </div>

                <!-- FILTRO POR DÍA -->
                <div class="col-md-3 bloque-filtro" id="filtro-dia" style="display: none;">
                    <label class="form-label small fw-bold text-muted mb-1">Día específico</label>
                    <input type="date" name="fecha" class="form-control form-control-sm" value="{{ $fechaDia ?? now()->format('Y-m-d') }}">
                </div>

                <!-- FILTRO POR MES -->
                <div class="col-md-3 bloque-filtro" id="filtro-mes" style="display: none;">
                    <label class="form-label small fw-bold text-muted mb-1">Mes</label>
                    <input type="month" name="mes" class="form-control form-control-sm" value="{{ $mes ?? now()->format('Y-m') }}">
                </div>

                <!-- FILTRO POR RANGO DESDE / HASTA -->
                <div class="col-md-2 bloque-filtro" id="filtro-rango-desde">
                    <label class="form-label small fw-bold text-muted mb-1">Desde</label>
                    <input type="date" name="desde" class="form-control form-control-sm" value="{{ $desde ?? '' }}">
                </div>
                <div class="col-md-2 bloque-filtro" id="filtro-rango-hasta">
                    <label class="form-label small fw-bold text-muted mb-1">Hasta</label>
                    <input type="date" name="hasta" class="form-control form-control-sm" value="{{ $hasta ?? '' }}">
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm fw-bold flex-fill">
                        <i class="fas fa-filter me-1"></i> Filtrar
                    </button>
                    <a href="{{ route('informes.delivery') }}" class="btn btn-outline-secondary btn-sm fw-bold" title="Limpiar filtros">
                        <i class="fas fa-undo"></i>
                    </a>
                </div>

            </form>
        </div>
    </div>

    <!-- ÁREA IMPRIMIBLE -->
    <div id="area-imprimir" class="bg-white p-4 rounded-3 shadow-sm">

        <div class="text-center mb-4 pb-3 border-bottom d-none d-print-block">
            <h2 class="fw-bold mb-1">REPORTE DE DELIVERY APARTADO</h2>
            <p class="text-muted small">Generado el: {{ now()->format('d/m/Y H:i') }}</p>
        </div>

        <!-- RESUMEN DE TOTALES CON CONTRASTE CORRECTO -->
        <div class="row g-3 mb-4 text-center">
            <!-- Azul con texto blanco -->
            <div class="col-md-3 col-sm-6">
                <div class="p-3 border-0 rounded-3 bg-primary text-white shadow-sm h-100">
                    <span class="small fw-bold text-uppercase d-block mb-1 text-white" style="opacity: 0.85;">Total Delivery</span>
                    <h4 class="fw-bold mb-0 text-white">Gs {{ number_format($totalDelivery, 0, ',', '.') }}</h4>
                </div>
            </div>

            <!-- Verde con texto blanco -->
            <div class="col-md-3 col-sm-6">
                <div class="p-3 border-0 rounded-3 bg-success text-white shadow-sm h-100">
                    <span class="small fw-bold text-uppercase d-block mb-1 text-white" style="opacity: 0.85;">Ventas sin Delivery</span>
                    <h4 class="fw-bold mb-0 text-white">Gs {{ number_format($totalSinDelivery, 0, ',', '.') }}</h4>
                </div>
            </div>

            <!-- Celeste con texto negro -->
            <div class="col-md-3 col-sm-6">
                <div class="p-3 border-0 rounded-3 bg-info text-dark shadow-sm h-100">
                    <span class="small fw-bold text-uppercase d-block mb-1 text-dark" style="opacity: 0.85;">Entregas / Promedio</span>
                    <h5 class="fw-bold mb-0 text-dark">
                        {{ $cantidadEntregas }} <small class="fw-semibold text-dark">· Gs {{ number_format($promedioDelivery, 0, ',', '.') }}</small>
                    </h5>
                </div>
            </div>

            <!-- Gris oscuro con texto blanco -->
            <div class="col-md-3 col-sm-6">
                <div class="p-3 border-0 rounded-3 bg-secondary text-white shadow-sm h-100">
                    <span class="small fw-bold text-uppercase d-block mb-1 text-white" style="opacity: 0.85;">Total Ventas</span>
                    <h4 class="fw-bold mb-0 text-white">Gs {{ number_format($totalVentasConDelivery, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>

        <!-- TABLA DETALLE -->
        <div class="table-responsive">
            <table id="tabla-delivery" class="table table-sm table-hover align-middle border w-100">
                <thead class="table-light">
                    <tr>
                        <th>Fecha y Hora</th>
                        <th>Comprobante / Venta</th>
                        <th>Cliente</th>
                        <th class="text-end">Sin Delivery</th>
                        <th class="text-end">Delivery</th>
                        <th class="text-end">Total Venta</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($entregas as $entrega)
                        @php
                            $deliveryMonto = (float) $entrega->costo_delivery;
                            $sinDeliveryMonto = max(0, (float) $entrega->total - $deliveryMonto);
                        @endphp
                        <tr>
                            <td class="text-muted" data-sort="{{ $entrega->created_at->format('Y-m-d H:i:s') }}">
                                <i class="far fa-clock me-1"></i>
                                {{ $entrega->created_at->format('d/m/Y') }}
                                <strong class="ms-1">{{ $entrega->created_at->format('H:i') }}</strong>
                            </td>
                            <td class="fw-semibold text-dark">
                                {{ $entrega->nro_comprobante ?? ('Venta #' . $entrega->id) }}
                            </td>
                            <td class="text-dark">
                                {{ optional($entrega->cliente)->nombre ?? 'Consumidor Final' }}
                            </td>
                            <td class="text-end text-success fw-semibold">
                                Gs {{ number_format($sinDeliveryMonto, 0, ',', '.') }}
                            </td>
                            <td class="text-end fw-bold text-primary">
                                Gs {{ number_format($deliveryMonto, 0, ',', '.') }}
                            </td>
                            <td class="text-end fw-bold text-dark">
                                Gs {{ number_format($entrega->total, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted fst-italic">
                                No hay registros de delivery para el filtro seleccionado.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

<style>
@media print {
    body * { visibility: hidden; }
    #area-imprimir, #area-imprimir * { visibility: visible; }
    #area-imprimir { position: absolute; left: 0; top: 0; width: 100%; }
    .no-print, nav, footer, button, .btn, .dataTables_filter, .dataTables_length, .dataTables_info, .dataTables_paginate { display: none !important; }
    .d-print-block { display: block !important; }
    #area-imprimir .bg-primary,
    #area-imprimir .bg-success,
    #area-imprimir .bg-info,
    #area-imprimir .bg-secondary {
        background-color: #f8f9fa !important;
        color: #000 !important;
        border: 1px solid #ccc !important;
    }
    #area-imprimir .text-white,
    #area-imprimir .text-dark {
        color: #000 !important;
    }
}
</style>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tipoFiltro = document.getElementById('tipoFiltro');
    const filtroDia = document.getElementById('filtro-dia');
    const filtroMes = document.getElementById('filtro-mes');
    const filtroRangoDesde = document.getElementById('filtro-rango-desde');
    const filtroRangoHasta = document.getElementById('filtro-rango-hasta');

    function actualizarCamposFiltro() {
        const val = tipoFiltro.value;
        filtroDia.style.display = (val === 'dia') ? '' : 'none';
        filtroMes.style.display = (val === 'mes') ? '' : 'none';
        filtroRangoDesde.style.display = (val === 'rango') ? '' : 'none';
        filtroRangoHasta.style.display = (val === 'rango') ? '' : 'none';
    }

    tipoFiltro.addEventListener('change', actualizarCamposFiltro);
    actualizarCamposFiltro();

    if ($('#tabla-delivery tbody tr').length > 0 && !$('#tabla-delivery tbody tr td').first().attr('colspan')) {
        $('#tabla-delivery').DataTable({
            order: [[0, 'desc']],
            pageLength: 15,
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
            }
        });
    }
});
</script>
@endpush