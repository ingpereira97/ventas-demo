@extends('layouts.app')

@section('title', 'Productos Más Vendidos')

@section('content')
<div class="container-fluid" style="max-width: 1100px;">
    
    <!-- ENCABEZADO Y BOTÓN DE IMPRIMIR -->
    <div class="no-print mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-trophy text-warning me-2"></i> Productos Más Vendidos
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
            <h2 class="fw-bold mb-1">RANKING DE PRODUCTOS MÁS VENDIDOS</h2>
            <p class="text-muted mb-0">Periodo: {{ $desde ? \Carbon\Carbon::parse($desde)->format('d/m/Y') : 'Inicio' }} al {{ $hasta ? \Carbon\Carbon::parse($hasta)->format('d/m/Y') : 'Hoy' }}</p>
            <p class="text-muted small">Generado el: {{ now()->format('d/m/Y H:i') }}</p>
        </div>

        <!-- PODIO TOP 3 (Solo se muestra si hay al menos 3 productos) -->
        @if($ranking->count() >= 3)
            <div class="row g-2 mb-5 text-center px-lg-4 align-items-end mt-3">
                
                <!-- TOP 2 (Plata) -->
                <div class="col-4">
                    <div class="p-3 border rounded-3 bg-light shadow-sm position-relative mt-4">
                        <!-- Ícono en círculo flotante -->
                        <div class="position-absolute top-0 start-50 translate-middle bg-white rounded-circle p-2 shadow-sm border">
                            <i class="fas fa-medal fa-2x" style="color: #C0C0C0;"></i>
                        </div>
                        <!-- Empujamos el texto hacia abajo con mt-4 y pt-2 -->
                        <h6 class="fw-bold mt-4 pt-2 mb-2 text-truncate" title="{{ $ranking[1]['nombre'] }}">{{ $ranking[1]['nombre'] }}</h6>
                        
                        <span class="badge bg-secondary mb-2">
                            @if($ranking[1]['tipo'] == 'peso')
                                @if($ranking[1]['cantidad'] < 1)
                                    {{ number_format($ranking[1]['cantidad'] * 1000, 0, ',', '.') }} g
                                @else
                                    {{ rtrim(rtrim(number_format($ranking[1]['cantidad'], 3, '.', ''), '0'), '.') }} Kg
                                @endif
                            @else
                                {{ number_format($ranking[1]['cantidad'], 0, ',', '.') }} un.
                            @endif
                        </span>
                        <div class="text-muted small fw-bold">Gs {{ number_format($ranking[1]['total'], 0, ',', '.') }}</div>
                    </div>
                </div>

                <!-- TOP 1 (Oro) -->
                <div class="col-4" style="z-index: 2;">
                    <div class="p-3 border border-warning rounded-3 bg-warning bg-opacity-10 shadow position-relative mt-4">
                        <!-- Ícono más grande en círculo flotante -->
                        <div class="position-absolute top-0 start-50 translate-middle bg-white rounded-circle p-2 shadow-sm border-warning">
                            <i class="fas fa-trophy fa-3x text-warning"></i>
                        </div>
                        <!-- Empujamos el texto más abajo con mt-5 y pt-2 -->
                        <h5 class="fw-bold mt-5 pt-2 mb-2 text-truncate" title="{{ $ranking[0]['nombre'] }}">{{ $ranking[0]['nombre'] }}</h5>
                        
                        <span class="badge bg-warning text-dark mb-2 fs-6 shadow-sm">
                            @if($ranking[0]['tipo'] == 'peso')
                                @if($ranking[0]['cantidad'] < 1)
                                    {{ number_format($ranking[0]['cantidad'] * 1000, 0, ',', '.') }} g
                                @else
                                    {{ rtrim(rtrim(number_format($ranking[0]['cantidad'], 3, '.', ''), '0'), '.') }} Kg
                                @endif
                            @else
                                {{ number_format($ranking[0]['cantidad'], 0, ',', '.') }} un.
                            @endif
                        </span>
                        <div class="text-dark fw-bold ">Gs {{ number_format($ranking[0]['total'], 0, ',', '.') }}</div>
                    </div>
                </div>

                <!-- TOP 3 (Bronce) -->
                <div class="col-4">
                    <div class="p-3 border rounded-3 bg-light shadow-sm position-relative mt-4">
                        <!-- Ícono en círculo flotante -->
                        <div class="position-absolute top-0 start-50 translate-middle bg-white rounded-circle p-2 shadow-sm border">
                            <i class="fas fa-medal fa-2x" style="color: #CD7F32;"></i>
                        </div>
                        <!-- Empujamos el texto hacia abajo con mt-4 y pt-2 -->
                        <h6 class="fw-bold mt-4 pt-2 mb-2 text-truncate" title="{{ $ranking[2]['nombre'] }}">{{ $ranking[2]['nombre'] }}</h6>
                        
                        <span class="badge bg-secondary mb-2">
                            @if($ranking[2]['tipo'] == 'peso')
                                @if($ranking[2]['cantidad'] < 1)
                                    {{ number_format($ranking[2]['cantidad'] * 1000, 0, ',', '.') }} g
                                @else
                                    {{ rtrim(rtrim(number_format($ranking[2]['cantidad'], 3, '.', ''), '0'), '.') }} Kg
                                @endif
                            @else
                                {{ number_format($ranking[2]['cantidad'], 0, ',', '.') }} un.
                            @endif
                        </span>
                        <div class="text-muted small fw-bold">Gs {{ number_format($ranking[2]['total'], 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        @endif

        <h5 class="fw-bold text-dark mb-3 border-bottom pb-2"><i class="fas fa-list-ol me-1"></i> Listado Completo</h5>

        <!-- TABLA DE RANKING (DATATABLES) -->
        <div class="table-responsive mb-3">
            <table id="tabla-ranking" class="table table-sm table-hover align-middle border w-100">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" width="80">Puesto</th>
                        <th>Producto</th>
                        <th class="text-center">Cantidad Vendida</th>
                        <th class="text-end">Ingresos Generados</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ranking as $index => $producto)
                        <tr>
                            <!-- Ranking -->
                            <td class="text-center fw-bold">
                                @if($index == 0)
                                    <span class="badge bg-warning text-dark rounded-circle p-2"><i class="fas fa-trophy"></i></span>
                                @elseif($index == 1)
                                    <span class="badge rounded-circle p-2" style="background-color: #C0C0C0; color: #000;"><i class="fas fa-medal"></i></span>
                                @elseif($index == 2)
                                    <span class="badge rounded-circle p-2" style="background-color: #CD7F32; color: #fff;"><i class="fas fa-medal"></i></span>
                                @else
                                    <span class="text-muted">#{{ $index + 1 }}</span>
                                @endif
                            </td>
                            
                            <!-- Nombre -->
                            <td class="fw-semibold text-dark">{{ $producto['nombre'] }}</td>
                            
                            <!-- Cantidad con Lógica Inteligente -->
                            <td class="text-center">
                                @if($producto['tipo'] == 'peso')
                                    <span class="badge bg-info text-dark bg-opacity-75 rounded-pill px-3 py-1 border shadow-sm">
                                        <i class="fas fa-weight me-1"></i>
                                        @if($producto['cantidad'] < 1)
                                            {{ number_format($producto['cantidad'] * 1000, 0, ',', '.') }} g
                                        @else
                                            {{ rtrim(rtrim(number_format($producto['cantidad'], 3, '.', ''), '0'), '.') }} Kg
                                        @endif
                                    </span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-75 rounded-pill px-3 py-1 border shadow-sm">
                                        <i class="fas fa-box me-1"></i>
                                        {{ number_format($producto['cantidad'], 0, ',', '.') }} un.
                                    </span>
                                @endif
                            </td>
                            
                            <!-- Total Generado -->
                            <td class="text-end fw-bold text-success" style="font-size: 0.95rem;">
                                Gs {{ number_format($producto['total'], 0, ',', '.') }}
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
    h5, h6 { color: #000 !important; }
    .badge { border: 1px solid #ccc !important; color: #000 !important; background-color: transparent !important; }
}
</style>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#tabla-ranking').DataTable({
            pageLength: 25,
            ordering: false, // Desactivado porque ya viene ordenado desde el controlador
            lengthMenu: [ [10, 25, 50, -1], [10, 25, 50, "Todos"] ],
            language: {
                decimal: ",",
                thousands: ".",
                lengthMenu: "Mostrar _MENU_ productos",
                zeroRecords: "No hay ventas registradas en este periodo",
                info: "Mostrando puesto _START_ al _END_",
                infoEmpty: "Sin registros",
                search: "🔍 Buscar producto:",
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