@extends('layouts.app')

@section('title', 'Informe de Clientes')

@section('content')
<div class="container-fluid" style="max-width: 1100px;">
    
    <!-- ENCABEZADO Y BOTÓN DE IMPRIMIR -->
    <div class="no-print mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-users text-primary me-2"></i> Reporte de Clientes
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
            <h2 class="fw-bold mb-1">REPORTE ESTADO DE CLIENTES</h2>
            <p class="text-muted small">Generado el: {{ now()->format('d/m/Y H:i') }}</p>
        </div>

        <!-- CÁLCULOS PARA EL DASHBOARD -->
        @php
            $totalClientes = $clientes->count();
            $clientesConDeuda = $clientes->where('deuda', '>', 0)->count();
            $totalDeudaGeneral = $clientes->sum('deuda');
        @endphp

        <!-- DASHBOARD DE TOTALES -->
        <div class="row g-3 mb-4 text-center">
            
            <!-- Total de Clientes -->
            <div class="col-md-4">
                <div class="p-3 border rounded-3 bg-primary bg-opacity-10 border-primary border-opacity-25 shadow-sm h-100 position-relative overflow-hidden">
                    <i class="fas fa-users fa-3x position-absolute opacity-25" style="right: -10px; bottom: -10px;"></i>
                    <span class="small fw-bold text-uppercase d-block mb-1 text-white-50">Total de Clientes</span>
                    <h4 class="fw-bold mb-0 text-white">{{ $totalClientes }}</h4>
                </div>
            </div>

            <!-- Clientes con Deuda -->
            <div class="col-md-4">
                <div class="p-3 border rounded-3 bg-warning bg-opacity-10 border-warning border-opacity-50 shadow-sm h-100 position-relative overflow-hidden">
                    <i class="fas fa-exclamation-circle fa-3x position-absolute opacity-25" style="right: -10px; bottom: -10px;"></i>
                    <span class="small fw-bold text-uppercase d-block mb-1 text-warning-emphasis">Clientes en Mora / Crédito</span>
                    <h4 class="fw-bold mb-0 text-warning-emphasis">{{ $clientesConDeuda }}</h4>
                </div>
            </div>

            <!-- Total de Deuda en la Calle -->
            <div class="col-md-4">
                <div class="p-3 border-0 rounded-3 bg-danger text-white shadow-sm h-100 position-relative overflow-hidden">
                    <i class="fas fa-hand-holding-usd fa-3x position-absolute opacity-25" style="right: -10px; bottom: -10px;"></i>
                    <span class="small fw-bold text-uppercase d-block mb-1 text-white-50">Deuda Total a Cobrar</span>
                    <h4 class="fw-bold mb-0">Gs {{ number_format($totalDeudaGeneral, 0, ',', '.') }}</h4>
                </div>
            </div>
            
        </div>

        <h5 class="fw-bold text-dark mb-3 border-bottom pb-2"><i class="fas fa-list me-1"></i> Listado y Estado de Cuenta</h5>

        <!-- TABLA DE CLIENTES (DATATABLES) -->
        <div class="table-responsive mb-3">
            <table id="tabla-clientes" class="table table-sm table-hover align-middle border w-100">
                <thead class="table-light">
                    <tr>
                        <th>Cliente</th>
                        <th class="text-end">Deuda Pendiente</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center">Última Compra</th>
                        <th class="text-center">Antigüedad</th>
                        <th class="text-center no-print">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($clientes as $cliente)
                        @php
                            $ultimaVenta = $cliente->ventas->sortByDesc('created_at')->first();
                        @endphp
                        
                        <!-- Guardamos la deuda en 'data-deuda' para sumarla dinámicamente si se filtra -->
                        <tr data-deuda="{{ $cliente->deuda }}">
                            
                            <!-- Nombre del Cliente -->
                            <td class="fw-semibold text-dark">
                                <i class="fas fa-user-circle text-muted me-1"></i> {{ $cliente->nombre }}
                            </td>
                            
                            <!-- Deuda -->
                            <td class="text-end fw-bold {{ $cliente->deuda > 0 ? 'text-danger' : 'text-success' }}" style="font-size: 0.95rem;">
                                Gs {{ number_format($cliente->deuda, 0, ',', '.') }}
                            </td>
                            
                            <!-- Estado -->
                            <td class="text-center">
                                @if($cliente->deuda > 0)
                                    <span class="badge bg-danger bg-opacity-75 rounded-pill px-3 py-1 shadow-sm border">
                                        <i class="fas fa-hand-paper me-1"></i> Debe
                                    </span>
                                @else
                                    <span class="badge bg-success bg-opacity-75 rounded-pill px-3 py-1 shadow-sm border">
                                        <i class="fas fa-check me-1"></i> Al día
                                    </span>
                                @endif
                            </td>
                            
                            <!-- Última Compra -->
                            <td class="text-center text-muted" style="font-size: 0.85rem;">
                                @if($ultimaVenta)
                                    <i class="far fa-calendar-alt me-1"></i> {{ $ultimaVenta->created_at->format('d/m/Y') }}
                                    <div style="font-size: 0.75rem;">{{ $ultimaVenta->created_at->format('H:i') }}</div>
                                @else
                                    <span class="fst-italic">-</span>
                                @endif
                            </td>
                            
                            <!-- Antigüedad -->
                            <td class="text-center fw-semibold" style="font-size: 0.85rem;">
                                @if($ultimaVenta)
                                    @php
                                        $dias = (int) $ultimaVenta->created_at->diffInDays();
                                    @endphp

                                    @if($dias <= 3)
                                        <span class="text-success"><i class="fas fa-bolt text-warning"></i> Reciente</span>
                                    @elseif($dias <= 7)
                                        <span class="text-warning-emphasis">Hace {{ $dias }} días</span>
                                    @else
                                        <span class="text-danger">Hace {{ $dias }} días</span>
                                    @endif
                                @else
                                    <span class="text-muted fst-italic">Sin compras</span>
                                @endif
                            </td>
                            
                            <!-- Acciones -->
                            <td class="text-center no-print">
                                <a href="{{ route('clientes.show', $cliente->id) }}" class="btn btn-primary btn-sm shadow-sm rounded-circle" title="Ver Detalle">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- TOTAL DINÁMICO DE DEUDA (Cambia según el filtro) -->
        <div class="d-flex justify-content-end align-items-center p-3 bg-light rounded-3 border">
            <h5 class="mb-0 fw-bold text-muted me-3 text-uppercase small">Deuda Mostrada: </h5>
            <h4 class="mb-0 fw-bold text-danger" id="total-dinamico">
                 Gs {{ number_format($totalDeudaGeneral, 0, ',', '.') }}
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
        var tablaClientes = $('#tabla-clientes').DataTable({
            pageLength: 10,
            lengthMenu: [ [10, 25, 50, -1], [10, 25, 50, "Todos"] ],
            language: {
                decimal: ",",
                thousands: ".",
                lengthMenu: "Mostrar _MENU_ clientes",
                zeroRecords: "No se encontraron clientes",
                info: "Mostrando _START_ a _END_ de _TOTAL_ clientes",
                infoEmpty: "Sin registros",
                infoFiltered: "(filtrado de _MAX_ totales)",
                search: "🔍 Buscar cliente:",
                paginate: {
                    first: "Primero",
                    last: "Último",
                    next: "Siguiente",
                    previous: "Anterior"
                }
            },
            columnDefs: [
                { orderable: false, targets: 5 } // Desactiva el ordenamiento en la columna "Acción"
            ]
        });

        // Recalcular el "Total de Deuda Mostrada" dinámicamente si buscas un cliente
        tablaClientes.on('draw.dt', function () {
            var sumaFiltro = 0;

            // Recorre solo las filas filtradas
            tablaClientes.rows({ search: 'applied' }).every(function () {
                var nodoFila = this.node();
                var monto = parseFloat($(nodoFila).attr('data-deuda')) || 0;
                sumaFiltro += monto;
            });

            // Actualizamos el número en pantalla
            $('#total-dinamico').text('Gs ' + new Intl.NumberFormat('es-PY').format(sumaFiltro));
        });

    });
</script>
@endpush