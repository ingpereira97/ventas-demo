@extends('layouts.app')

@section('title', 'Ventas Registradas')

@section('content')
<div class="container-fluid">
    
    <!-- ENCABEZADO -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-shopping-cart text-primary me-2"></i> Historial de Ventas
        </h1>
        <a href="{{ route('ventas.create') }}" class="btn btn-primary shadow-sm fw-bold">
            <i class="fas fa-plus-circle me-1"></i> Nueva Venta
        </a>
    </div>

    <!-- ALERTA DE ÉXITO -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- 📅 BARRA DE FILTRO POR FECHA Y TOTAL DEL DÍA -->
    <div class="card mb-4 shadow-sm border-0 rounded-3">
        <div class="card-body py-3 px-4">
            <div class="row align-items-center g-3">
                
                <!-- Filtro de Fecha (Izquierda) -->
                <div class="col-lg-7">
                    @php
                        $fechaCarbon = \Carbon\Carbon::parse($fecha);
                        $fechaAyer = $fechaCarbon->copy()->subDay()->format('Y-m-d');
                        $fechaManana = $fechaCarbon->copy()->addDay()->format('Y-m-d');
                        $esHoy = ($fecha == date('Y-m-d'));
                    @endphp

                    <form action="{{ route('ventas.index') }}" method="GET" id="form-fecha">
                        <label for="fecha" class="form-label text-muted fw-semibold small mb-1">
                            <i class="fas fa-calendar-alt text-primary me-1"></i> FILTRAR POR FECHA
                        </label>

                        <div class="input-group">
                            <a href="{{ route('ventas.index', ['fecha' => $fechaAyer]) }}" class="btn btn-outline-secondary shadow-sm" title="Día anterior">
                                <i class="fas fa-chevron-left"></i>
                            </a>

                            <input type="date" name="fecha" id="fecha" class="form-control fw-bold border-secondary-subtle text-center shadow-sm" 
                                   value="{{ $fecha }}" onchange="this.form.submit()" style="max-width: 170px;">

                            <a href="{{ route('ventas.index', ['fecha' => $fechaManana]) }}" class="btn btn-outline-secondary shadow-sm" title="Día siguiente">
                                <i class="fas fa-chevron-right"></i>
                            </a>

                            @if(!$esHoy)
                                <a href="{{ route('ventas.index') }}" class="btn btn-primary fw-semibold px-3 shadow-sm ms-2 rounded-2">
                                    <i class="fas fa-calendar-day me-1"></i> Ir a Hoy
                                </a>
                            @else
                                <span class="input-group-text bg-success-subtle text-success border-success-subtle fw-semibold ms-2 rounded-2 shadow-sm">
                                    <i class="fas fa-check-circle me-1"></i> Hoy
                                </span>
                            @endif
                        </div>
                    </form>
                </div>

                <!-- Total del Día Grande (Derecha) -->
                <div class="col-lg-5 text-lg-end">
                    <div class="d-inline-flex align-items-center bg-success text-white px-4 py-2 rounded-3 shadow-sm">
                        <i class="fas fa-cash-register fa-2x me-3 opacity-75"></i>
                        <div class="text-end">
                            <small class="d-block text-uppercase fw-semibold opacity-75" style="font-size: 0.7rem; letter-spacing: 1px;">
                                Total del {{ $fechaCarbon->isoFormat('DD/MM/YYYY') }}
                            </small>
                            <span class="fs-2 fw-bold leading-none">
                                Gs {{ number_format($totalDia ?? 0, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- TABLA DE VENTAS -->
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body table-responsive p-4">
            <table id="tabla-ventas" class="table table-hover table-striped align-middle text-nowrap w-100">
                <thead class="table-light">
                    <tr>
                        <th>Fecha y Hora</th>
                        <th>N° Ticket</th>
                        <th>Cliente</th>
                        <th class="text-end">Total</th>
                        <th class="text-end">Deuda (Saldo)</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center no-print">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ventas as $venta)
                        <tr>
                            <!-- Fecha -->
                            <td>
                                <i class="far fa-clock text-muted me-1"></i> 
                                {{ $venta->created_at->format('d/m/Y') }} 
                                <strong class="ms-1">{{ $venta->created_at->format('H:i') }}</strong>
                            </td>
                            
                            <!-- Comprobante -->
                            <td class="fw-bold text-muted">
                                <i class="fas fa-receipt me-1"></i> {{ $venta->nro_comprobante ?? 'S/N' }}
                            </td>
                            
                            <!-- Cliente -->
                            <td class="fw-bold text-dark">
                                <i class="fas fa-user-circle text-muted me-1"></i> 
                                {{ optional($venta->cliente)->nombre ?? 'Ocasional' }}
                            </td>
                            
                            <!-- Total -->
                            <td class="text-end fw-bold text-success fs-5">
                                Gs {{ number_format($venta->total, 0, ',', '.') }}
                            </td>
                            
                            <!-- Saldo -->
                            <td class="text-end">
                                @if($venta->estado == 'pendiente')
                                    <span class="text-danger fw-bold bg-danger-subtle px-2 py-1 rounded-2">
                                        Gs {{ number_format($venta->saldo, 0, ',', '.') }}
                                    </span>
                                @else
                                    <span class="text-muted fst-italic">0</span>
                                @endif
                            </td>
                            
                            <!-- Estado -->
                            <td class="text-center">
                                @if($venta->estado == 'pendiente')
                                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill shadow-sm"><i class="fas fa-hourglass-half me-1"></i> Pendiente</span>
                                @elseif($venta->estado == 'pagado')
                                    <span class="badge bg-success px-3 py-2 rounded-pill shadow-sm"><i class="fas fa-check me-1"></i> Pagado</span>
                                @elseif($venta->estado == 'anulada')
                                    <span class="badge bg-danger px-3 py-2 rounded-pill shadow-sm"><i class="fas fa-ban me-1"></i> Anulada</span>
                                @else
                                    <span class="badge bg-secondary px-3 py-2 rounded-pill shadow-sm">{{ ucfirst($venta->estado) }}</span>
                                @endif
                            </td>
                            
                            <!-- Acciones -->
                            <td class="text-center no-print">
                                <div class="btn-group shadow-sm" role="group">
                                    
                                    @if($venta->estado === 'anulada')
                                        <a href="{{ route('ventas.show', $venta->id) }}" class="btn btn-secondary btn-sm" title="Ver Recibo Anulado">
                                            <i class="fas fa-file-invoice"></i>
                                        </a>

                                    @elseif($venta->estado === 'pendiente')
                                        <a href="{{ route('cobros.create', $venta->id) }}" class="btn btn-success btn-sm fw-bold" title="Cobrar Deuda">
                                            <i class="fas fa-dollar-sign me-1"></i> Cobrar
                                        </a>
                                        
                                        <a href="{{ route('ventas.show', $venta->id) }}" class="btn btn-info btn-sm text-white" title="Ver Recibo">
                                            <i class="fas fa-file-invoice"></i>
                                        </a>

                                        <button type="button" class="btn btn-danger btn-sm" onclick="anularVenta({{ $venta->id }})" title="Anular Venta">
                                            <i class="fas fa-times"></i>
                                        </button>

                                    @else
                                        <!-- Si está Pagado -->
                                        <a href="{{ route('ventas.show', $venta->id) }}" class="btn btn-info btn-sm text-white fw-bold" title="Ver Recibo">
                                            <i class="fas fa-receipt me-1"></i> Recibo
                                        </a>
                                    @endif

                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<form id="anularForm" method="POST" style="display: none;">
    @csrf
    @method('PUT')
</form>

@endsection

@push('scripts')
    @if(session('vuelto') !== null)
    <script>
        Swal.fire({
            title: '¡Cobro Exitoso!',
            html: '<h2 class="text-success fw-bold my-3">Vuelto: Gs {{ number_format(session('vuelto'), 0, ',', '.') }}</h2>',
            icon: 'success',
            confirmButtonText: '<i class="fas fa-thumbs-up me-1"></i> Aceptar',
            confirmButtonColor: '#198754'
        });
    </script>
    @endif

    <script>
        $(document).ready(function () {
            
            var fechaSeleccionada = "{{ \Carbon\Carbon::parse($fecha)->format('d/m/Y') }}";

            $('#tabla-ventas').DataTable({
                order: [[0, 'desc']], // Ordenar por fecha desc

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
                        title: 'Reporte de Ventas del ' + fechaSeleccionada,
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
                                .prepend('<div style="text-align:center; margin-bottom:20px;"><h3>Reporte de Ventas</h3><p class="text-muted">Fecha: ' + fechaSeleccionada + '</p></div>');
                            $(win.document.body).find('table').addClass('table table-bordered').css({ 'font-size': '10pt', 'width': '100%', 'margin': '0 auto' });
                            $(win.document.body).find('th, td').css({ 'text-align': 'center', 'padding': '8px' });
                        }
                    }
                ],

                language: {
                    decimal: ",",
                    thousands: ".",
                    lengthMenu: "Mostrar _MENU_ ventas",
                    
                    // 🔥 ESTE ES EL MENSAJE SI NO HAY VENTAS EN LA FECHA
                    emptyTable: `<div class="text-center py-5 text-muted">
                                    <i class="fas fa-store-slash fa-3x mb-3 opacity-50"></i>
                                    <h5 class="fw-bold">No hay ventas en esta fecha</h5>
                                    <p class="mb-0">Intenta buscando en otra fecha o registra una nueva venta.</p>
                                </div>`,
                                
                    // 🔥 ESTE ES EL MENSAJE SI BUSCAN ALGO Y NO SE ENCUENTRA
                    zeroRecords: `<div class="text-center py-4 text-muted">
                                    <i class="fas fa-search fa-2x mb-2 opacity-50"></i>
                                    <h6 class="fw-bold">No se encontraron coincidencias</h6>
                                </div>`,
                                
                    info: "Mostrando _START_ a _END_ de _TOTAL_ ventas",
                    infoEmpty: "No hay ventas registradas",
                    infoFiltered: "(filtrado de _MAX_ totales)",
                    search: "", 
                    searchPlaceholder: "🔍 Buscar cliente, ticket...",
                    paginate: { 
                        first: "Primero", 
                        last: "Último", 
                        next: "Siguiente", 
                        previous: "Anterior" 
                    }
                }
            });
        });

        // Evento para Anular Venta con SweetAlert
        function anularVenta(id) {
            Swal.fire({
                title: '¿Anular esta venta?',
                text: "Esta acción devolverá los productos al stock.",
                icon: 'warning',
                input: 'textarea',
                inputLabel: 'Motivo de anulación (Obligatorio)',
                inputPlaceholder: 'Escriba por qué se anula esta venta...',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-trash-alt me-1"></i> Sí, Anular',
                cancelButtonText: 'Cancelar',
                inputValidator: (value) => {
                    if (!value) {
                        return 'Debes escribir el motivo de la anulación.';
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    let form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `{{ url('/ventas') }}/${id}/anular`;
                    form.innerHTML = `
                        @csrf
                        <input type="hidden" name="_method" value="PUT">
                        <input type="hidden" name="motivo" value="${result.value}">
                    `;
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }
    </script>
@endpush