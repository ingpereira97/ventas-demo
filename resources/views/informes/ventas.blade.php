@extends('layouts.app')

@section('title', 'Informe de Ventas')

@section('content')
<div class="container-fluid" style="max-width: 1100px;">
    
    <!-- ENCABEZADO Y BOTÓN DE IMPRIMIR -->
    <div class="no-print mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-chart-line text-primary me-2"></i> Reporte de Ventas
            </h1>
            <button onclick="window.print()" class="btn btn-primary shadow-sm fw-bold">
                <i class="fas fa-print me-1"></i> Imprimir Reporte
            </button>
        </div>

        <!-- FILTRO DE FECHAS -->
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body p-3">
                <form method="GET" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label text-muted fw-bold small mb-1"><i class="far fa-calendar-alt me-1"></i> Desde</label>
                        <input type="date" name="desde" value="{{ $desde }}" class="form-control shadow-sm">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted fw-bold small mb-1"><i class="far fa-calendar-alt me-1"></i> Hasta</label>
                        <input type="date" name="hasta" value="{{ $hasta }}" class="form-control shadow-sm">
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-dark w-100 fw-bold shadow-sm">
                            <i class="fas fa-filter me-1"></i> Filtrar Fechas
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ==========================================
         INICIO DEL ÁREA IMPRIMIBLE
    =========================================== -->
    <div id="area-imprimir" class="bg-white p-4 rounded-3 shadow-sm print-area">
        
        <!-- CABECERA IMPRESIÓN -->
        <div class="text-center mb-4 pb-3 border-bottom d-none d-print-block">
            <h2 class="fw-bold mb-1">REPORTE DE VENTAS</h2>
            <p class="text-muted mb-0">Periodo: {{ $desde ? \Carbon\Carbon::parse($desde)->format('d/m/Y') : 'Inicio' }} al {{ $hasta ? \Carbon\Carbon::parse($hasta)->format('d/m/Y') : 'Hoy' }}</p>
            <p class="text-muted small">Generado el: {{ now()->format('d/m/Y H:i') }}</p>
        </div>

        <!-- DASHBOARD DE TOTALES -->
        <div class="row g-3 mb-4 text-center">
            
            <div class="col-6 col-lg-3">
                <div class="p-3 border rounded-3 bg-success bg-opacity-10 border-success border-opacity-25 shadow-sm h-100">
                    <span class="small fw-bold text-uppercase d-block mb-1 text-white-50"><i class="fas fa-check-circle me-1"></i> Pagadas</span>
                    <h5 class="fw-bold mb-0 text-white">Gs {{ number_format($totalPagadas, 0, ',', '.') }}</h5>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="p-3 border rounded-3 bg-warning bg-opacity-10 border-warning border-opacity-50 shadow-sm h-100">
                    <span class="small fw-bold text-uppercase d-block mb-1 text-warning-emphasis"><i class="fas fa-clock me-1"></i> Pendientes</span>
                    <h5 class="fw-bold mb-0 text-warning-emphasis">Gs {{ number_format($totalPendientes, 0, ',', '.') }}</h5>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="p-3 border rounded-3 bg-danger bg-opacity-10 border-danger border-opacity-25 shadow-sm h-100">
                    <span class="small fw-bold text-uppercase d-block mb-1 text-white-50"><i class="fas fa-times-circle me-1"></i> Anuladas</span>
                    <h5 class="fw-bold mb-0 text-white">Gs {{ number_format($totalAnuladas, 0, ',', '.') }}</h5>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="p-3 border-0 rounded-3 bg-primary text-white shadow-sm h-100">
                    <span class="small fw-bold text-uppercase d-block mb-1 text-white-50"><i class="fas fa-coins me-1"></i> Total General</span>
                    <h5 class="fw-bold mb-0">Gs {{ number_format($total, 0, ',', '.') }}</h5>
                </div>
            </div>
        </div>

        <!-- FILTRO DINÁMICO POR ESTADO Y TÍTULO -->
        <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
            <h5 class="fw-bold text-dark mb-0"><i class="fas fa-list me-1"></i> Detalle de Ventas</h5>
            
            <div class="no-print d-flex align-items-center" style="width: 250px;">
                <label class="form-label fw-bold text-muted small mb-0 me-2 text-nowrap">Filtrar tabla:</label>
                <select id="filtroEstado" class="form-select form-select-sm shadow-sm border-secondary">
                    <option value="">Todos los estados</option>
                    <option value="pagado">Pagados</option>
                    <option value="pendiente">Pendientes</option>
                    <option value="anulada">Anuladas</option>
                </select>
            </div>
        </div>

        <!-- TABLA DE VENTAS (DATATABLES) -->
        <div class="table-responsive mb-3">
            <table id="tabla-ventas" class="table table-sm table-hover align-middle border w-100">
                <thead class="table-light">
                    <tr>
                        <th class="text-center">N° Venta</th>
                        <th>Cliente</th>
                        <th>Fecha y Hora</th>
                        <th class="text-center">Estado</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ventas as $venta)
                        <tr data-total="{{ $venta->total }}">
                            <td class="text-center text-muted fw-bold">#{{ $venta->id }}</td>
                            <td class="fw-semibold text-dark">{{ $venta->cliente->nombre ?? 'Ocasional' }}</td>
                            <td class="text-muted" style="font-size: 0.9rem;">
                                {{ $venta->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="text-center">
                                @if($venta->estado == 'pendiente')
                                    <span class="badge rounded-pill bg-warning text-dark px-3 py-1 border border-warning shadow-sm">
                                        <i class="fas fa-hourglass-half me-1"></i> Pendiente
                                    </span>
                                @elseif($venta->estado == 'pagado')
                                    <span class="badge rounded-pill bg-success px-3 py-1 shadow-sm">
                                        <i class="fas fa-check me-1"></i> Pagado
                                    </span>
                                @elseif($venta->estado == 'anulada')
                                    <span class="badge rounded-pill bg-danger px-3 py-1 shadow-sm">
                                        <i class="fas fa-times me-1"></i> Anulada
                                    </span>
                                @else
                                    <span class="badge rounded-pill bg-secondary px-3 py-1 shadow-sm">
                                        {{ ucfirst($venta->estado) }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-end fw-bold text-success" style="font-size: 0.95rem;">
                                Gs {{ number_format($venta->total, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- TOTAL DINÁMICO (Cambia según el filtro) -->
        <div class="d-flex justify-content-end align-items-center p-3 bg-light rounded-3 border">
            <h5 class="mb-0 fw-bold text-muted me-3 text-uppercase small">Total Mostrado: </h5>
            <h4 class="mb-0 fw-bold text-primary" id="total-dinamico">
                 Gs {{ number_format($total, 0, ',', '.') }}
            </h4>
        </div>

    </div>
</div>

<style>
/* Ajustes estéticos para DataTables y la impresión */
div.dataTables_wrapper div.dataTables_filter { margin-bottom: 10px; }
.table-responsive { overflow-x: visible; }

@media print {
    body * { visibility: hidden; }
    #area-imprimir, #area-imprimir * { visibility: visible; }
    #area-imprimir { position: absolute; left: 0; top: 0; width: 100%; margin: 0; padding: 10px; }
    .no-print, nav, footer, button, .btn, .dataTables_filter, .dataTables_length, .dataTables_info, .dataTables_paginate { display: none !important; }
    .shadow-sm, .shadow { box-shadow: none !important; }
    .border { border: 1px solid #ddd !important; }
    .d-print-block { display: block !important; }
    table { font-size: 12px !important; }
    h5, h4, h3 { color: #000 !important; }
}
</style>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        
        // 1. Inicializar DataTables
        var tablaVentas = $('#tabla-ventas').DataTable({
            pageLength: 10,
            ordering: false, // Desactivamos el ordenamiento automático para mantener el tuyo por ID/Fecha
            lengthMenu: [ [10, 25, 50, -1], [10, 25, 50, "Todos"] ],
            language: {
                decimal: ",",
                thousands: ".",
                lengthMenu: "Mostrar _MENU_ ventas",
                zeroRecords: "No se encontraron ventas",
                info: "Mostrando _START_ a _END_ de _TOTAL_ ventas",
                infoEmpty: "Sin registros",
                infoFiltered: "(filtrado de _MAX_ totales)",
                search: "🔍 Buscar:",
                paginate: {
                    first: "Primero",
                    last: "Último",
                    next: "Siguiente",
                    previous: "Anterior"
                }
            }
        });

        // 2. Filtro personalizado por Estado (Conectado a DataTables)
        $('#filtroEstado').on('change', function () {
            var valor = $(this).val();
            
            // La columna de Estado es la número 3 (empezando a contar desde 0)
            tablaVentas.column(3).search(valor).draw();

            // Cambiar los colores del Total inferior según el estado elegido
            const totalSpan = $('#total-dinamico');
            if (valor === 'pendiente') {
                totalSpan.removeClass().addClass('mb-0 fw-bold text-warning');
            } else if (valor === 'anulada') {
                totalSpan.removeClass().addClass('mb-0 fw-bold text-danger');
            } else if (valor === 'pagado') {
                totalSpan.removeClass().addClass('mb-0 fw-bold text-success');
            } else {
                totalSpan.removeClass().addClass('mb-0 fw-bold text-primary');
            }
        });

        // 3. Recalcular el "Total Mostrado" dinámicamente
        // Esto se ejecuta automáticamente cada vez que DataTables filtra o cambia de página
        tablaVentas.on('draw.dt', function () {
            var sumaFiltro = 0;

            // Recorre solo las filas filtradas (ignorando las que no coinciden con la búsqueda/estado)
            tablaVentas.rows({ search: 'applied' }).every(function () {
                var nodoFila = this.node();
                var monto = parseFloat($(nodoFila).attr('data-total')) || 0;
                sumaFiltro += monto;
            });

            // Actualizamos el número en pantalla con el formato Gs 1.500.000
            $('#total-dinamico').text('Gs ' + new Intl.NumberFormat('es-PY').format(sumaFiltro));
        });

    });
</script>
@endpush