@extends('layouts.app')

@section('title', 'Productos')

@section('content')
<div class="container-fluid">
    
    <!-- ENCABEZADO -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-box-open text-primary me-2"></i> Lista de Productos
        </h1>
        <a href="{{ route('productos.create') }}" class="btn btn-primary shadow-sm fw-bold">
            <i class="fas fa-plus-circle me-1"></i> Nuevo producto
        </a>
    </div>

    <!-- ALERTA DE ÉXITO -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- TABLA DE PRODUCTOS -->
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body table-responsive p-4">
            <table id="tabla-productos" class="table table-hover table-striped align-middle text-nowrap w-100">
                <thead class="table-light">
                    <tr>
                        <th class="text-center">#</th>
                        <th>Código de Barras</th>                            
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Precio</th>
                        <th class="text-center">Stock</th>
                        <th class="text-center no-print">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($productos as $producto)
                        <tr>
                            <td class="text-center text-muted fw-bold">{{ $producto->id }}</td>
                            
                            <td>
                                @if($producto->codigo_barras)
                                    <i class="fas fa-barcode text-muted me-1"></i> {{ $producto->codigo_barras }}
                                @else
                                    <span class="text-muted fst-italic">Sin código</span>
                                @endif
                            </td>
                            
                            <td class="fw-bold">{{ $producto->nombre }}</td>
                            
                            <td>
                                <span class="d-inline-block text-truncate" style="max-width: 200px;" title="{{ $producto->descripcion }}">
                                    {{ $producto->descripcion ?: '-' }}
                                </span>
                            </td>
                            
                            <td class="fw-bold text-success">
                                Gs {{ number_format($producto->precio, 0, ',', '.') }}
                            </td>
                            
                            <td class="text-center">
                                @php
                                    // 1. Formatear la cantidad según el tipo (Peso vs Unidad)
                                    $textoCantidad = '';
                                    if ($producto->tipo == 'peso') {
                                        if ($producto->stock < 1) {
                                            $textoCantidad = number_format($producto->stock * 1000, 0, ',', '.') . ' g';
                                        } else {
                                            $textoCantidad = rtrim(rtrim(number_format($producto->stock, 3, '.', ''), '0'), '.') . ' Kg';
                                        }
                                    } else {
                                        $textoCantidad = number_format($producto->stock, 0, ',', '.') . ' Unid.';
                                    }

                                    // 2. Definir los colores del badge
                                    if ($producto->stock <= 0) {
                                        $badgeClass = 'bg-danger'; // Agotado
                                    } elseif ($producto->stock <= 3) {
                                        $badgeClass = 'bg-warning text-dark'; // Por agotarse
                                    } else {
                                        $badgeClass = 'bg-success'; // Normal
                                    }
                                @endphp

                                <span class="badge {{ $badgeClass }} rounded-pill px-3 py-2 fs-6 shadow-sm">
                                    {{ $textoCantidad }}
                                </span>
                            </td>
                            
                            <td class="text-center no-print">
                                <div class="btn-group shadow-sm" role="group">
                                    <a href="{{ route('productos.edit', $producto) }}" class="btn btn-sm btn-warning" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalEliminar{{ $producto->id }}" title="Eliminar">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                                 
                                <!-- Modal de Eliminación -->
                                <div class="modal fade" id="modalEliminar{{ $producto->id }}" tabindex="-1" aria-labelledby="modalEliminarLabel{{ $producto->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow">
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title" id="modalEliminarLabel{{ $producto->id }}">
                                                    <i class="fas fa-exclamation-triangle me-2"></i> Confirmar Eliminación
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                            </div>
                                            <div class="modal-body text-center py-4">
                                                <i class="fas fa-trash-alt fa-3x text-danger mb-3 opacity-50"></i>
                                                <p class="fs-5 mb-0">¿Estás seguro de que deseas eliminar el producto <br><strong>{{ $producto->nombre }}</strong>?</p>
                                                <small class="text-muted">Esta acción no se puede deshacer.</small>
                                            </div>
                                            <div class="modal-footer justify-content-center bg-light">
                                                <form action="{{ route('productos.destroy', $producto->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancelar</button>
                                                    <button type="submit" class="btn btn-danger px-4">Sí, eliminar</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fas fa-box-open fa-3x mb-3 opacity-50"></i>
                                <h5 class="fw-bold">No hay productos registrados</h5>
                                <p>Haz clic en "Nuevo producto" para comenzar a cargar tu inventario.</p>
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

        $('#tabla-productos').DataTable({
            // Diseño del buscador y botones estilo profesional
            dom: "<'row mb-3 align-items-center'<'col-md-6'B><'col-md-6 text-end'<'p-2'f>>>" +
                 "<'row'<'col-12'tr>>" +
                 "<'row mt-3'<'col-md-5'i><'col-md-7'p>>",

            buttons: [
                {
                    extend: 'excel',
                    text: '<i class="fas fa-file-excel me-1"></i> Excel',
                    className: 'btn btn-success btn-sm shadow-sm',
                    exportOptions: {
                        columns: ':not(.no-print)'
                    }
                },
                {
                    extend: 'pdf',
                    text: '<i class="fas fa-file-pdf me-1"></i> PDF',
                    className: 'btn btn-danger btn-sm shadow-sm ms-2',
                    exportOptions: {
                        columns: ':not(.no-print)'
                    },
                    title: 'Inventario de Productos',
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
                    className: 'btn btn-primary btn-sm shadow-sm ms-2',
                    exportOptions: {
                        columns: ':not(.no-print)'
                    },
                    customize: function (win) {
                        $(win.document.body)
                            .css('font-size', '10pt')
                            .prepend(
                                '<div style="text-align:center; margin-bottom:20px;">' +
                                '<h3>Inventario de Productos</h3>' +
                                '<p class="text-muted">Fecha: ' + fechaActual + '</p>' +
                                '</div>'
                            );

                        $(win.document.body).find('table')
                            .addClass('table table-bordered')
                            .css({
                                'font-size': '10pt',
                                'width': '100%',
                                'margin': '0 auto'
                            });
                            
                        $(win.document.body).find('th, td').css({
                            'text-align': 'center',
                            'padding': '8px'
                        });
                    }
                }
            ],

            language: {
                decimal: ",",
                thousands: ".",
                lengthMenu: "Mostrar _MENU_ registros por página",
                zeroRecords: "No se encontraron productos",
                info: "Mostrando _START_ a _END_ de _TOTAL_ productos",
                infoEmpty: "No hay productos registrados",
                infoFiltered: "(filtrado de _MAX_ totales)",
                search: "", // Quitamos el texto "Buscar:" para dejar solo el input
                searchPlaceholder: "🔍 Buscar producto...",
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