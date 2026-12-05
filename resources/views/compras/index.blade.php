@extends('layouts.app')

@section('title', 'Registro de Compras')

@section('content')
<div class="container-fluid">
    
    <!-- ENCABEZADO -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-shopping-bag text-primary me-2"></i> Registro de Compras
        </h1>
        <a href="{{ route('compras.create') }}" class="btn btn-primary shadow-sm fw-bold">
            <i class="fas fa-cart-plus me-1"></i> Nueva Compra
        </a>
    </div>

    <!-- ALERTAS -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- TABLA DE COMPRAS -->
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body table-responsive p-4">
            <table id="tabla-compras" class="table table-hover table-striped align-middle text-nowrap w-100">
                <thead class="table-light">
                    <tr>
                        <th class="text-center">#</th>
                        <th>Fecha de Compra</th>
                        <th>N° Factura</th>
                        <th>Proveedor</th>
                        <th class="text-center">Método Pago</th>
                        <th class="text-end">Total Factura</th>
                        <th>Registrado por</th>
                        <th class="text-center no-print">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($compras as $compra)
                        <tr>
                            <td class="text-center text-muted fw-bold">{{ $compra->id }}</td>
                            
                            <!-- NUEVA FECHA DE COMPRA (REAL) -->
                            <td>
                                <i class="fas fa-calendar-alt text-muted me-1"></i> 
                                @if($compra->fecha_compra)
                                    {{ \Carbon\Carbon::parse($compra->fecha_compra)->format('d/m/Y') }}
                                @else
                                    {{ $compra->created_at->format('d/m/Y') }}
                                @endif
                                <br><small class="text-muted" style="font-size: 0.75rem;">Reg: {{ $compra->created_at->format('d/m/Y H:i') }}</small>
                            </td>

                            <!-- NUEVO NRO COMPROBANTE -->
                            <td class="fw-bold">
                                @if($compra->nro_comprobante)
                                    <i class="fas fa-file-invoice text-muted me-1"></i> {{ $compra->nro_comprobante }}
                                @else
                                    <span class="text-muted fst-italic">S/N</span>
                                @endif
                            </td>
                            
                            <td class="fw-bold text-dark">
                                <i class="fas fa-building text-muted me-1"></i> 
                                {{ $compra->proveedor->nombre ?? 'N/A' }}
                            </td>
                            
                            <td class="text-center">
                                @php
                                    $metodo = strtolower($compra->metodo_pago);
                                    $badgeClass = match($metodo) {
                                        'efectivo' => 'bg-success',
                                        'tarjeta' => 'bg-primary',
                                        'transferencia' => 'bg-info text-dark',
                                        default => 'bg-secondary'
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }} rounded-pill px-3 py-2 shadow-sm">
                                    {{ ucfirst($compra->metodo_pago) }}
                                </span>
                            </td>
                            
                            <td class="fw-bold text-danger text-end fs-5">
                                Gs {{ number_format($compra->total, 0, ',', '.') }}
                            </td>
                            
                            <td>
                                <i class="fas fa-user-circle text-muted me-1"></i> 
                                {{ $compra->user->name ?? 'N/A' }}
                            </td>
                            
                            <td class="text-center no-print">
                                <a href="{{ route('compras.show', $compra->id) }}" 
                                   class="btn btn-sm btn-info shadow-sm text-white fw-bold" title="Ver Detalle de Factura">
                                    <i class="fas fa-eye"></i> Ver Detalle
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="fas fa-shopping-basket fa-3x mb-3 opacity-50"></i>
                                <h5 class="fw-bold">No hay compras registradas</h5>
                                <p>Haz clic en "Nueva Compra" para registrar tu primera factura de proveedor.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function () {
        
        var fechaActual = new Date().toLocaleDateString();

        $('#tabla-compras').DataTable({
            order: [[0, 'desc']], // Ordenar por la columna ID (más recientes primero)
            
            // Diseño del buscador y botones estilo profesional
            dom: "<'row mb-3 align-items-center'<'col-md-6'B><'col-md-6 text-end'<'p-2'f>>>" +
                 "<'row'<'col-12'tr>>" +
                 "<'row mt-3'<'col-md-5'i><'col-md-7'p>>",

            buttons: [
                {
                    extend: 'excel',
                    text: '<i class="fas fa-file-excel me-1"></i> Excel',
                    className: 'btn btn-success btn-sm shadow-sm me-2',
                    exportOptions: {
                        columns: ':not(.no-print)'
                    }
                },
                {
                    extend: 'pdf',
                    text: '<i class="fas fa-file-pdf me-1"></i> PDF',
                    className: 'btn btn-danger btn-sm shadow-sm me-2',
                    exportOptions: {
                        columns: ':not(.no-print)'
                    },
                    title: 'Registro de Compras (Facturas)',
                    messageTop: 'Reporte generado el: ' + fechaActual,
                    customize: function (doc) {
                        doc.pageMargins = [40, 60, 40, 60];
                        doc.styles.title = {
                            alignment: 'center',
                            fontSize: 16,
                            bold: true,
                            margin: [0, 0, 0, 20]
                        };
                        doc.styles.tableHeader = {
                            bold: true,
                            fontSize: 11,
                            alignment: 'center',
                            fillColor: '#f8f9fa',
                            color: '#000'
                        };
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
                    exportOptions: {
                        columns: ':not(.no-print)'
                    },
                    customize: function (win) {
                        $(win.document.body)
                            .css('font-size', '10pt')
                            .prepend(
                                '<div style="text-align:center; margin-bottom:20px;">' +
                                '<h3>Registro de Compras</h3>' +
                                '<p class="text-muted">Fecha: ' + fechaActual + '</p>' +
                                '</div>'
                            );

                        $(win.document.body).find('table')
                            .addClass('table table-bordered compact')
                            .css({
                                'font-size': '10pt',
                                'width': '100%',
                                'margin': '0 auto'
                            });
                            
                        $(win.document.body).find('th, td').css({
                            'text-align': 'center',
                            'padding': '6px'
                        });
                    }
                }
            ],

            language: {
                decimal: ",",
                thousands: ".",
                lengthMenu: "Mostrar _MENU_ facturas",
                zeroRecords: "No se encontraron facturas de compras",
                info: "Mostrando _START_ a _END_ de _TOTAL_ facturas",
                infoEmpty: "No hay compras registradas",
                infoFiltered: "(filtrado de _MAX_ totales)",
                search: "", 
                searchPlaceholder: "🔍 Buscar factura, proveedor...",
                paginate: {
                    first: "Primero",
                    last: "Último",
                    next: "Siguiente",
                    previous: "Anterior"
                }
            }
        });

    });
</script>
@endpush
@endsection