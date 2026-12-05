@extends('layouts.app')

@section('title', 'Clientes')

@section('content')
<div class="container-fluid">
    
    <!-- ENCABEZADO -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-users text-primary me-2"></i> Listado de Clientes
        </h1>
        <a href="{{ route('clientes.create') }}" class="btn btn-primary shadow-sm fw-bold">
            <i class="fas fa-user-plus me-1"></i> Nuevo Cliente
        </a>
    </div>

    <!-- ALERTA DE ÉXITO -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- TABLA DE CLIENTES -->
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body table-responsive p-4">
            <table id="tabla-clientes" class="table table-hover table-striped align-middle text-nowrap w-100">
                <thead class="table-light">
                    <tr>
                        <th class="text-center">#</th>
                        <th>Nombre / Razón Social</th>
                        <th>Teléfono</th>
                        <th>Email</th>
                        <th>Dirección</th>
                        <th class="text-center no-print">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($clientes as $cliente)
                        <tr>
                            <td class="text-center text-muted fw-bold">{{ $cliente->id }}</td>
                            
                            <td class="fw-bold text-dark">
                                <i class="fas fa-user-circle text-muted me-1"></i> {{ $cliente->nombre }}
                            </td>
                            
                            <td>
                                @if($cliente->telefono)
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $cliente->telefono) }}" target="_blank" class="text-decoration-none text-success" title="Abrir WhatsApp">
                                        <i class="fab fa-whatsapp me-1"></i> {{ $cliente->telefono }}
                                    </a>
                                @else
                                    <span class="text-muted fst-italic">-</span>
                                @endif
                            </td>
                            
                            <td>
                                @if($cliente->email)
                                    <a href="mailto:{{ $cliente->email }}" class="text-decoration-none">
                                        <i class="fas fa-envelope text-primary me-1"></i> {{ $cliente->email }}
                                    </a>
                                @else
                                    <span class="text-muted fst-italic">-</span>
                                @endif
                            </td>
                            
                            <td>
                                <span class="d-inline-block text-truncate" style="max-width: 250px;" title="{{ $cliente->direccion }}">
                                    @if($cliente->direccion)
                                        <i class="fas fa-map-marker-alt text-muted me-1"></i> {{ $cliente->direccion }}
                                    @else
                                        <span class="text-muted fst-italic">-</span>
                                    @endif
                                </span>
                            </td>
                            
                            <td class="text-center no-print">
                                <div class="btn-group shadow-sm" role="group">
                                    <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-sm btn-warning" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalEliminar{{ $cliente->id }}" title="Eliminar">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>

                                <!-- Modal de Eliminación -->
                                <div class="modal fade" id="modalEliminar{{ $cliente->id }}" tabindex="-1" aria-labelledby="modalLabel{{ $cliente->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow">
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title" id="modalLabel{{ $cliente->id }}">
                                                    <i class="fas fa-exclamation-triangle me-2"></i> Confirmar Eliminación
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                            </div>
                                            <div class="modal-body text-center py-4">
                                                <i class="fas fa-user-times fa-3x text-danger mb-3 opacity-50"></i>
                                                <p class="fs-5 mb-0">¿Estás seguro de que deseas eliminar al cliente <br><strong>{{ $cliente->nombre }}</strong>?</p>
                                                <small class="text-muted">Esta acción no se puede deshacer.</small>
                                            </div>
                                            <div class="modal-footer justify-content-center bg-light">
                                                <form action="{{ route('clientes.destroy', $cliente) }}" method="POST">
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
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fas fa-users-slash fa-3x mb-3 opacity-50"></i>
                                <h5 class="fw-bold">No hay clientes registrados</h5>
                                <p>Haz clic en "Nuevo Cliente" para comenzar a armar tu base de datos.</p>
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

        $('#tabla-clientes').DataTable({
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
                    title: 'Directorio de Clientes',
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
                                '<h3>Directorio de Clientes</h3>' +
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
                lengthMenu: "Mostrar _MENU_ clientes por página",
                zeroRecords: "No se encontraron clientes",
                info: "Mostrando _START_ a _END_ de _TOTAL_ clientes",
                infoEmpty: "No hay clientes registrados",
                infoFiltered: "(filtrado de _MAX_ totales)",
                search: "", // Quitamos el texto "Buscar:" para dejar solo el input
                searchPlaceholder: "🔍 Buscar cliente...",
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