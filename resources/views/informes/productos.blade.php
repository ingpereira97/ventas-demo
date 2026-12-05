@extends('layouts.app')

@section('title', 'Informe de Productos e Inventario')

@section('content')
<div class="container-fluid" style="max-width: 1100px;">
    
    <!-- ENCABEZADO Y BOTÓN DE IMPRIMIR -->
    <div class="no-print mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-boxes text-primary me-2"></i> Reporte de Inventario
            </h1>
            <button onclick="window.print()" class="btn btn-primary shadow-sm fw-bold">
                <i class="fas fa-print me-1"></i> Imprimir Reporte
            </button>
        </div>
    </div>

    <!-- ==========================================
         INICIO DEL ÁREA IMPRIMIBLE
    =========================================== -->
    <div id="area-imprimir" class="bg-white p-4 rounded-3 shadow-sm print-area">
        
        <!-- CABECERA IMPRESIÓN -->
        <div class="text-center mb-4 pb-3 border-bottom d-none d-print-block">
            <h2 class="fw-bold mb-1">REPORTE DE INVENTARIO Y STOCK</h2>
            <p class="text-muted small">Generado el: {{ now()->format('d/m/Y H:i') }}</p>
        </div>

        <!-- CÁLCULOS PARA EL DASHBOARD -->
        @php
            $totalInvertido = 0;
            $productosSinStock = 0;
            
            foreach($productos as $p) {
                $totalInvertido += ($p->stock * $p->precio);
                if($p->stock <= 0) {
                    $productosSinStock++;
                }
            }
        @endphp

        <!-- DASHBOARD DE TOTALES -->
        <div class="row g-3 mb-4 text-center">
            
            <!-- Valor Total del Inventario -->
            <div class="col-md-4">
                <div class="p-3 border-0 rounded-3 bg-primary text-white shadow-sm h-100 position-relative overflow-hidden">
                    <i class="fas fa-money-bill-wave fa-4x position-absolute opacity-25" style="right: -10px; bottom: -10px;"></i>
                    <span class="small fw-bold text-uppercase d-block mb-1 text-white-50">Valor Total en Stock</span>
                    <h4 class="fw-bold mb-0">Gs {{ number_format($totalInvertido, 0, ',', '.') }}</h4>
                </div>
            </div>

            <!-- Cantidad de Productos -->
            <div class="col-md-4">
                <div class="p-3 border rounded-3 bg-success bg-opacity-10 border-success border-opacity-25 shadow-sm h-100">
                    <span class="small fw-bold text-uppercase d-block mb-1 text-white-50"><i class="fas fa-box-open me-1"></i> Total de Productos</span>
                    <h4 class="fw-bold mb-0 text-white">{{ $productos->count() }} ítems</h4>
                </div>
            </div>

            <!-- Alertas de Stock -->
            <div class="col-md-4">
                <div class="p-3 border rounded-3 bg-danger bg-opacity-10 border-danger border-opacity-25 shadow-sm h-100">
                    <span class="small fw-bold text-uppercase d-block mb-1 text-white-50"><i class="fas fa-exclamation-triangle me-1"></i> Productos sin Stock</span>
                    <h4 class="fw-bold mb-0 text-white">{{ $productosSinStock }} ítems</h4>
                </div>
            </div>
            
        </div>

        <h5 class="fw-bold text-dark mb-3 border-bottom pb-2"><i class="fas fa-list me-1"></i> Lista de Productos</h5>

        <!-- TABLA DE INVENTARIO (DATATABLES) -->
        <div class="table-responsive mb-3">
            <table id="tabla-productos" class="table table-sm table-hover align-middle border w-100">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" width="60">Cód.</th>
                        <th>Nombre del Producto</th>
                        <th class="text-center">Stock Actual</th>
                        <th class="text-end">Precio Unit.</th>
                        <th class="text-end">Valor Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($productos as $producto)
                        <!-- Guardamos el valor total en 'data-total' para sumarlo con JS -->
                        <tr data-total="{{ $producto->stock > 0 ? ($producto->stock * $producto->precio) : 0 }}">
                            
                            <!-- Código/ID -->
                            <td class="text-center text-muted fw-bold">{{ $producto->id }}</td>
                            
                            <!-- Nombre -->
                            <td class="fw-semibold text-dark">{{ $producto->nombre }}</td>
                            
                            <!-- Lógica de Stock -->
                            <td class="text-center">
                                @if($producto->stock <= 0)
                                    <span class="badge bg-danger bg-opacity-75 rounded-pill px-3 py-1 shadow-sm border">
                                        <i class="fas fa-times me-1"></i> Agotado
                                    </span>
                                @elseif($producto->tipo == 'peso')
                                    <span class="badge bg-info text-dark bg-opacity-75 rounded-pill px-3 py-1 shadow-sm border">
                                        <i class="fas fa-weight me-1"></i>
                                        @if($producto->stock < 1)
                                            {{ number_format($producto->stock * 1000, 0, ',', '.') }} g
                                        @else
                                            {{ rtrim(rtrim(number_format($producto->stock, 3, '.', ''), '0'), '.') }} Kg
                                        @endif
                                    </span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-75 rounded-pill px-3 py-1 shadow-sm border">
                                        <i class="fas fa-cubes me-1"></i>
                                        {{ number_format($producto->stock, 0, ',', '.') }} un.
                                    </span>
                                @endif
                            </td>
                            
                            <!-- Precio Unitario -->
                            <td class="text-end fw-bold text-secondary" style="font-size: 0.95rem;">
                                Gs {{ number_format($producto->precio, 0, ',', '.') }}
                            </td>
                            
                            <!-- Valor Total del Inventario de este producto -->
                            <td class="text-end fw-bold text-success" style="font-size: 0.95rem;">
                                Gs {{ number_format($producto->stock * $producto->precio, 0, ',', '.') }}
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- TOTAL DINÁMICO (Cambia según el filtro) -->
        <div class="d-flex justify-content-end align-items-center p-3 bg-light rounded-3 border">
            <h5 class="mb-0 fw-bold text-muted me-3 text-uppercase small">Valor del stock mostrado: </h5>
            <h4 class="mb-0 fw-bold text-primary" id="total-dinamico">
                 Gs {{ number_format($totalInvertido, 0, ',', '.') }}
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
    .badge { border: 1px solid #ccc !important; color: #000 !important; background-color: transparent !important; }
}
</style>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        
        // Inicializar DataTables
        var tablaProductos = $('#tabla-productos').DataTable({
            pageLength: 10,
            lengthMenu: [ [10, 25, 50, -1], [10, 25, 50, "Todos"] ],
            language: {
                decimal: ",",
                thousands: ".",
                lengthMenu: "Mostrar _MENU_ productos",
                zeroRecords: "No se encontraron productos",
                info: "Mostrando _START_ a _END_ de _TOTAL_ productos",
                infoEmpty: "Sin registros",
                infoFiltered: "(filtrado de _MAX_ totales)",
                search: "🔍 Buscar producto:",
                paginate: {
                    first: "Primero",
                    last: "Último",
                    next: "Siguiente",
                    previous: "Anterior"
                }
            }
        });

        // Recalcular el "Valor Mostrado" dinámicamente si buscas un producto
        tablaProductos.on('draw.dt', function () {
            var sumaFiltro = 0;

            // Recorre solo las filas filtradas
            tablaProductos.rows({ search: 'applied' }).every(function () {
                var nodoFila = this.node();
                var monto = parseFloat($(nodoFila).attr('data-total')) || 0;
                sumaFiltro += monto;
            });

            // Actualizamos el número en pantalla
            $('#total-dinamico').text('Gs ' + new Intl.NumberFormat('es-PY').format(sumaFiltro));
        });

    });
</script>
@endpush