@extends('layouts.app')

@section('title', 'Informe de Cobros')

@section('content')
<div class="container-fluid" style="max-width: 1100px;">
    
    <!-- ENCABEZADO Y BOTÓN DE IMPRIMIR -->
    <div class="no-print mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-hand-holding-usd text-success me-2"></i> Reporte de Cobros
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
                            <i class="fas fa-filter me-1"></i> Filtrar Periodo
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
            <h2 class="fw-bold mb-1">REPORTE DE INGRESOS (COBROS)</h2>
            <p class="text-muted mb-0">Periodo: {{ $desde ? \Carbon\Carbon::parse($desde)->format('d/m/Y') : 'Inicio' }} al {{ $hasta ? \Carbon\Carbon::parse($hasta)->format('d/m/Y') : 'Hoy' }}</p>
            <p class="text-muted small">Generado el: {{ now()->format('d/m/Y H:i') }}</p>
        </div>

        <!-- DASHBOARD DE TOTALES -->
        <div class="row g-3 mb-5 text-center">

            <!-- Efectivo -->
            <div class="col-md-4">
                <div class="p-3 border rounded-3 bg-success bg-opacity-10 border-success border-opacity-25 shadow-sm h-100 position-relative overflow-hidden">
                    <i class="fas fa-money-bill-wave fa-4x position-absolute opacity-25 text-white" style="right: -10px; bottom: -10px;"></i>
                    <span class="small fw-bold text-uppercase d-block mb-1 text-white">Ingresos en Efectivo</span>
                    <h4 class="fw-bold mb-0 text-white" id="dinamico-efectivo">Gs {{ number_format($totalEfectivo, 0, ',', '.') }}</h4>
                </div>
            </div>

            <!-- Banco / Transferencias -->
            <div class="col-md-4">
                <div class="p-3 border rounded-3 bg-info bg-opacity-10 border-info border-opacity-25 shadow-sm h-100 position-relative overflow-hidden">
                    <i class="fas fa-university fa-4x position-absolute opacity-25 text-white" style="right: -10px; bottom: -10px;"></i>
                    <span class="small fw-bold text-uppercase d-block mb-1 text-info-emphasis">Banco / Transferencias</span>
                    <h4 class="fw-bold mb-0 text-info-emphasis" id="dinamico-banco">Gs {{ number_format($totalBanco, 0, ',', '.') }}</h4>
                </div>
            </div>

              <!-- Total General -->
            <div class="col-md-4">
                <div class="p-3 border-0 rounded-3 bg-primary text-white shadow-sm h-100 position-relative overflow-hidden">
                    <i class="fas fa-wallet fa-4x position-absolute opacity-25" style="right: -10px; bottom: -10px;"></i>
                    <span class="small fw-bold text-uppercase d-block mb-1 text-white-50">Total Recaudado</span>
                    <h4 class="fw-bold mb-0" id="dinamico-general">Gs {{ number_format($totalGeneral, 0, ',', '.') }}</h4>
                </div>
            </div>
            
        </div>

        <h5 class="fw-bold text-dark mb-3 border-bottom pb-2"><i class="fas fa-list-ul me-1"></i> Historial de Recibos</h5>

        <!-- TABLA DE COBROS (DATATABLES) -->
        <div class="table-responsive mb-3">
            <table id="tabla-cobros" class="table table-sm table-hover align-middle border w-100">
                <thead class="table-light">
                    <tr>
                        <th>Fecha de Cobro</th>
                        <th>Cliente</th>
                        <th>Origen (Venta)</th>
                        <th class="text-center">Método</th>
                        <th class="text-end">Monto Cobrado</th>
                        <th class="text-center no-print">Ticket</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cobros as $cobro)
                        <!-- Metemos los datos en el TR para sumarlos dinámicamente si se usa el buscador -->
                        <tr data-monto="{{ $cobro->monto_aplicado }}" data-metodo="{{ strtolower($cobro->metodo_pago) }}">
                            
                            <!-- Fecha -->
                            <td class="text-muted" style="font-size: 0.9rem;">
                                {{ $cobro->created_at->format('d/m/Y') }} <strong class="ms-1">{{ $cobro->created_at->format('H:i') }}</strong>
                            </td>
                            
                            <!-- Cliente -->
                            <td class="fw-semibold text-dark">
                                <i class="fas fa-user-circle text-muted me-1"></i> {{ optional($cobro->venta->cliente)->nombre ?? 'Ocasional' }}
                            </td>
                            
                            <!-- Origen Venta -->
                            <td class="text-muted" style="font-size: 0.9rem;">
                                Ref: <strong>{{ optional($cobro->venta)->nro_comprobante ?? 'Venta #'.$cobro->venta_id }}</strong>
                            </td>
                            
                            <!-- Método -->
                            <td class="text-center">
                                @if(strtolower($cobro->metodo_pago) == 'efectivo')
                                    <span class="badge bg-success bg-opacity-75 rounded-pill px-3 py-1 shadow-sm border"><i class="fas fa-money-bill-wave me-1"></i> Efectivo</span>
                                @else
                                    <span class="badge bg-info text-dark bg-opacity-75 rounded-pill px-3 py-1 shadow-sm border"><i class="fas fa-exchange-alt me-1"></i> {{ ucfirst($cobro->metodo_pago) }}</span>
                                @endif
                            </td>
                            
                            <!-- Monto -->
                            <td class="text-end fw-bold text-success" style="font-size: 0.95rem;">
                                Gs {{ number_format($cobro->monto_aplicado, 0, ',', '.') }}
                            </td>
                            
                            <!-- Acciones -->
                            <td class="text-center no-print">
                                <a href="{{ route('ventas.show', $cobro->venta_id) }}" class="btn btn-outline-secondary btn-sm shadow-sm rounded-circle" title="Ver Venta / Recibo">
                                    <i class="fas fa-receipt"></i>
                                </a>
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>

<style>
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
        
        var tablaCobros = $('#tabla-cobros').DataTable({
            pageLength: 15,
            ordering: false, // Ya vienen ordenados de más reciente a más antiguo desde el backend
            lengthMenu: [ [15, 30, 50, -1], [15, 30, 50, "Todos"] ],
            language: {
                decimal: ",",
                thousands: ".",
                lengthMenu: "Mostrar _MENU_ cobros",
                zeroRecords: '<div class="text-center py-4 text-muted"><i class="fas fa-search-dollar fa-3x mb-3 opacity-50"></i><h5 class="fw-bold">No hay cobros registrados</h5><p class="mb-0">No ingresó dinero en las fechas seleccionadas.</p></div>',
                info: "Mostrando _START_ a _END_ de _TOTAL_ cobros",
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

        // RECALCULAR EL DASHBOARD SUPERIOR SI EL USUARIO USA LA BARRA DE BÚSQUEDA
        tablaCobros.on('draw.dt', function () {
            var sumaGeneral = 0;
            var sumaEfectivo = 0;
            var sumaBanco = 0;

            // Recorre solo las filas que están visibles después de buscar
            tablaCobros.rows({ search: 'applied' }).every(function () {
                var nodoFila = this.node();
                var monto = parseFloat($(nodoFila).attr('data-monto')) || 0;
                var metodo = $(nodoFila).attr('data-metodo');

                sumaGeneral += monto;
                if(metodo === 'efectivo') {
                    sumaEfectivo += monto;
                } else {
                    sumaBanco += monto;
                }
            });

            // Formateador de moneda Gs
            const formatear = new Intl.NumberFormat('es-PY');

            $('#dinamico-general').text('Gs ' + formatear.format(sumaGeneral));
            $('#dinamico-efectivo').text('Gs ' + formatear.format(sumaEfectivo));
            $('#dinamico-banco').text('Gs ' + formatear.format(sumaBanco));
        });

    });
</script>
@endpush