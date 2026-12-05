@extends('layouts.app')

@section('title', 'Cobros Realizados')

@section('content')
<div class="container-fluid">
    
    <!-- ENCABEZADO -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-hand-holding-usd text-success me-2"></i> Historial de Cobros
        </h1>
        <a href="{{ route('ventas.index') }}" class="btn btn-secondary shadow-sm fw-bold">
            <i class="fas fa-arrow-left me-1"></i> Volver a Ventas
        </a>
    </div>

    <!-- ALERTA DE ÉXITO -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- TABLA DE COBROS -->
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body table-responsive p-4">
            <table id="tabla-cobros" class="table table-hover table-striped align-middle text-nowrap w-100">
                <thead class="table-light">
                    <tr>
                        <th>Fecha de Cobro</th>
                        <th>N° Ticket</th>
                        <th>Cliente</th>
                        <th class="text-center">Método de Pago</th>
                        <th class="text-end">Total Venta</th>
                        <th class="text-end">Monto Cobrado</th>
                        <th class="text-end">Deuda (Saldo)</th>
                        <th class="text-center">Estado Venta</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cobros as $cobro)
                        <tr>
                            <!-- Fecha de cobro -->
                            <td data-sort="{{ $cobro->created_at->format('Y-m-d H:i:s') }}">
                                <i class="far fa-clock text-muted me-1" ></i> 
                                {{ $cobro->created_at->format('d/m/Y') }} 
                                <strong class="ms-1">{{ $cobro->created_at->format('H:i') }}</strong>
                            </td>

                            <!-- Nro Comprobante -->
                            <td class="fw-bold text-muted">
                                <i class="fas fa-receipt me-1"></i> {{ $cobro->venta->nro_comprobante ?? 'S/N' }}
                            </td>
                            
                            <!-- Cliente -->
                            <td class="fw-bold text-dark">
                                <i class="fas fa-user-circle text-muted me-1"></i> 
                                {{ optional($cobro->venta->cliente)->nombre ?? 'Ocasional' }}
                            </td>
                            
                            <!-- Método de pago -->
                            <td class="text-center">
                                @php
                                    $metodo = strtolower($cobro->metodo_pago);
                                    $badgeMetodo = match($metodo) {
                                        'efectivo' => 'bg-success',
                                        'tarjeta' => 'bg-primary',
                                        'transferencia' => 'bg-info text-dark',
                                        default => 'bg-secondary'
                                    };
                                @endphp
                                <span class="badge {{ $badgeMetodo }} rounded-pill px-3 py-2 shadow-sm">
                                    {{ ucfirst($cobro->metodo_pago) }}
                                </span>
                            </td>

                            <!-- Total Venta -->
                            <td class="text-end fw-bold text-secondary">
                                Gs {{ number_format($cobro->venta->total, 0, ',', '.') }}
                            </td>
                            
                            <!-- Monto Pagado (Cobro) -->
                            <td class="text-end fw-bold text-success fs-5">
                                Gs {{ number_format($cobro->monto_pagado, 0, ',', '.') }}
                            </td>
                            
                            <!-- Saldo -->
                            <td class="text-end">
                                @if($cobro->venta->saldo > 0)
                                    <span class="text-danger fw-bold bg-danger-subtle px-2 py-1 rounded-2">
                                        Gs {{ number_format($cobro->venta->saldo, 0, ',', '.') }}
                                    </span>
                                @else
                                    <span class="text-muted fst-italic">0</span>
                                @endif
                            </td>
                            
                            <!-- Estado de la Venta -->
                            <td class="text-center">
                                @if($cobro->venta->estado == 'pendiente')
                                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill shadow-sm"><i class="fas fa-hourglass-half me-1"></i> Pendiente</span>
                                @elseif($cobro->venta->estado == 'pagado')
                                    <span class="badge bg-success px-3 py-2 rounded-pill shadow-sm"><i class="fas fa-check me-1"></i> Pagado</span>
                                @else
                                    <span class="badge bg-secondary px-3 py-2 rounded-pill shadow-sm">{{ ucfirst($cobro->venta->estado) }}</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function () {

        var fechaActual = new Date().toLocaleDateString();

        $('#tabla-cobros').DataTable({
            order: [[0, 'desc']], // Ordenar por fecha de cobro

            // Diseño del buscador y botones estilo profesional
            dom: "<'row mb-3 align-items-center'<'col-md-6'B><'col-md-6 text-end'<'p-2'f>>>" +
                 "<'row'<'col-12'tr>>" +
                 "<'row mt-3'<'col-md-5'i><'col-md-7'p>>",

            buttons: [
                {
                    extend: 'excel',
                    text: '<i class="fas fa-file-excel me-1"></i> Excel',
                    className: 'btn btn-success btn-sm shadow-sm me-2',
                    exportOptions: { columns: ':not(.no-print)' }
                },
                {
                    extend: 'pdf',
                    text: '<i class="fas fa-file-pdf me-1"></i> PDF',
                    className: 'btn btn-danger btn-sm shadow-sm me-2',
                    exportOptions: { columns: ':not(.no-print)' },
                    title: 'Reporte de Cobros Realizados',
                    messageTop: 'Fecha de emisión: ' + fechaActual,
                    customize: function (doc) {
                        doc.pageMargins = [40, 60, 40, 60];
                        doc.styles.title = { alignment: 'center', fontSize: 16, bold: true, margin: [0, 0, 0, 20] };
                        doc.styles.tableHeader = { bold: true, fontSize: 11, alignment: 'center', fillColor: '#f8f9fa', color: '#000' };
                        doc.content[1].alignment = 'center';
                        
                        var tableBody = doc.content[2].table.body;
                        tableBody.forEach(function(row) {
                            row.forEach(function(cell) {
                                cell.alignment = 'center';
                                cell.margin = [3, 5, 3, 5];
                            });
                        });
                    }
                },
                {
                    extend: 'print',
                    text: '<i class="fas fa-print me-1"></i> Imprimir',
                    className: 'btn btn-primary btn-sm shadow-sm',
                    exportOptions: { columns: ':not(.no-print)' },
                    customize: function (win) {
                        $(win.document.body).css('font-size', '10pt')
                            .prepend('<div style="text-align:center; margin-bottom:20px;"><h3>Reporte de Cobros</h3><p class="text-muted">Fecha: ' + fechaActual + '</p></div>');
                        $(win.document.body).find('table').addClass('table table-bordered').css({ 'font-size': '10pt', 'width': '100%', 'margin': '0 auto' });
                        $(win.document.body).find('th, td').css({ 'text-align': 'center', 'padding': '8px' });
                    }
                }
            ],

            language: {
                decimal: ",",
                thousands: ".",
                lengthMenu: "Mostrar _MENU_ cobros",
                
                emptyTable: `<div class="text-center py-5 text-muted">
                                <i class="fas fa-money-bill-slash fa-3x mb-3 opacity-50"></i>
                                <h5 class="fw-bold">No hay cobros registrados</h5>
                            </div>`,
                            
                zeroRecords: `<div class="text-center py-4 text-muted">
                                <i class="fas fa-search fa-2x mb-2 opacity-50"></i>
                                <h6 class="fw-bold">No se encontraron coincidencias</h6>
                            </div>`,
                            
                info: "Mostrando _START_ a _END_ de _TOTAL_ cobros",
                infoEmpty: "Sin cobros registrados",
                infoFiltered: "(filtrado de _MAX_ totales)",
                search: "", 
                searchPlaceholder: "🔍 Buscar cliente, ticket...",
                paginate: { first: "Primero", last: "Último", next: "Siguiente", previous: "Anterior" }
            }
        });

    });
</script>
@endpush