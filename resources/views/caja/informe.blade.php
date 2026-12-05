@extends('layouts.app')

@section('title', 'Informe de Cierre de Caja')

@section('content')
<div class="container-fluid" style="max-width: 1000px;">
    
    <!-- ENCABEZADO Y BOTONES (No se imprimen) -->
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-file-invoice-dollar text-primary me-2"></i> Reporte de Turno
        </h1>
        <div>
            <a href="{{ route('caja.index') }}" class="btn btn-secondary shadow-sm fw-bold me-2">
                <i class="fas fa-arrow-left me-1"></i> Volver
            </a>
            <button onclick="window.print()" class="btn btn-primary shadow-sm fw-bold">
                <i class="fas fa-print me-1"></i> Imprimir Informe
            </button>
        </div>
    </div>

    <!-- ==========================================
         INICIO DEL ÁREA IMPRIMIBLE
    =========================================== -->
    <div id="area-imprimir" class="bg-white p-4 rounded-3 shadow-sm print-area">
        
        <!-- CABECERA IMPRESIÓN -->
        <div class="text-center mb-4 pb-3 border-bottom">
            <h2 class="fw-bold mb-1">INFORME DE CIERRE DE CAJA</h2>
            <p class="text-muted mb-0">Cajero/a: <strong>{{ auth()->user()->name }}</strong></p>
            <div class="d-flex justify-content-center gap-4 mt-2 small text-muted">
                <span style="margin-right:10px;"><strong>Apertura:</strong> {{ $caja->created_at->format('d/m/Y H:i') }} hs</span>
                <span></span>
                <span><strong>Cierre:</strong> {{ $caja->fecha_cierre ? \Carbon\Carbon::parse($caja->fecha_cierre)->format('d/m/Y H:i') : 'En curso' }} hs</span>
            </div>
        </div>

        <!-- DASHBOARD DE ARQUEO FÍSICO (GAVETA) -->
        <h5 class="fw-bold text-dark mb-3"><i class="fas fa-cash-register me-1"></i> Arqueo de Efectivo Físico</h5>
        <div class="row g-3 mb-4 text-center">
            
            <div class="col-md-3">
                <div class="p-3 border rounded-3 bg-light shadow-sm h-100">
                    <span class="small fw-bold text-uppercase d-block mb-1 text-muted">Fondo Inicial</span>
                    <h5 class="fw-bold mb-0 text-dark">Gs {{ number_format($caja->monto_inicial, 0, ',', '.') }}</h5>
                </div>
            </div>

            <div class="col-md-3">
                <div class="p-3 border rounded-3 bg-success bg-opacity-10 border-success border-opacity-25 shadow-sm h-100">
                    <span class="small fw-bold text-uppercase d-block mb-1 text-white-50">(+) Entradas Efectivo</span>
                    <h5 class="fw-bold mb-0 text-white">Gs {{ number_format($totalEfectivo, 0, ',', '.') }}</h5>
                </div>
            </div>

            <div class="col-md-3">
                <div class="p-3 border rounded-3 bg-warning bg-opacity-10 border-warning border-opacity-50 shadow-sm h-100">
                    <span class="small fw-bold text-uppercase d-block mb-1 text-warning-emphasis">(-) Salidas / Compras</span>
                    <h5 class="fw-bold mb-0 text-warning-emphasis">Gs {{ number_format($totalEgresos, 0, ',', '.') }}</h5>
                </div>
            </div>

            <div class="col-md-3">
                <div class="p-3 border-0 rounded-3 bg-primary text-white shadow-sm h-100">
                    <span class="small fw-bold text-uppercase d-block mb-1 text-white-50">Efectivo Esperado</span>
                    <h5 class="fw-bold mb-0">Gs {{ number_format($totalEsperado, 0, ',', '.') }}</h5>
                </div>
            </div>

        </div>

        <!-- RESUMEN DE CIERRE Y TRANSFERENCIAS -->
        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="p-3 bg-light rounded-3 border h-100">
                    <h6 class="fw-bold text-dark border-bottom pb-2"><i class="fas fa-university me-1 text-info"></i> Resumen de Transferencias</h6>
                    <div class="d-flex justify-content-between py-1">
                        <span class="text-muted">Total General Vendido:</span>
                        <span class="fw-bold text-dark">Gs {{ number_format($totalVentas, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span class="text-muted">Cobros por Banco/Tarjeta:</span>
                        <span class="fw-bold text-info">Gs {{ number_format($totalTransferencia, 0, ',', '.') }}</span>
                    </div>
                    <small class="text-muted d-block mt-2 font-italic" style="font-size: 0.75rem;">*Este dinero no se contabiliza en el efectivo físico de la gaveta.</small>
                </div>
            </div>

            <div class="col-md-6">
                <div class="p-3 bg-light rounded-3 border h-100">
                    <h6 class="fw-bold text-dark border-bottom pb-2"><i class="fas fa-check-double me-1 text-primary"></i> Resultado del Cierre</h6>
                    <div class="d-flex justify-content-between py-1">
                        <span class="text-muted">Monto declarado por el Cajero:</span>
                        <span class="fw-bold fs-5 text-dark">Gs {{ number_format($caja->monto_cierre, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-1 align-items-center mt-2">
                        <span class="text-muted fw-bold">Diferencia:</span>
                        @if($diferencia == 0)
                            <span class="badge bg-success px-3 py-2 fs-6 shadow-sm"><i class="fas fa-check-circle me-1"></i> Cuadre Perfecto</span>
                        @elseif($diferencia > 0)
                            <span class="badge bg-primary px-3 py-2 fs-6 shadow-sm"><i class="fas fa-arrow-up me-1"></i> Sobrante: Gs {{ number_format($diferencia, 0, ',', '.') }}</span>
                        @else
                            <span class="badge bg-danger px-3 py-2 fs-6 shadow-sm"><i class="fas fa-arrow-down me-1"></i> Faltante: Gs {{ number_format($diferencia, 0, ',', '.') }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- TABLAS DE DETALLES (DATATABLES) -->
        <div class="row g-4">
            
            <!-- Columna Ventas (Cobros) -->
            <div class="col-lg-6">
                <h6 class="fw-bold text-success mb-3"><i class="fas fa-hand-holding-usd me-1"></i> Ingresos (Ventas del Turno)</h6>
                <div class="table-responsive">
                    <table id="tabla-cobros" class="table table-sm table-hover align-middle border w-100">
                        <thead class="table-light">
                            <tr>
                                <th>Hora</th>
                                <th>Cliente</th>
                                <th class="text-center">Método</th>
                                <th class="text-end">Monto</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cobros as $cobro)
                                <tr>
                                    <td class="text-muted" style="font-size: 0.85rem;">{{ $cobro->created_at->format('H:i') }}</td>
                                    <td class="fw-semibold" style="font-size: 0.9rem;">{{ $cobro->venta->cliente->nombre ?? 'Ocasional' }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-secondary bg-opacity-10 text-dark border" style="font-size: 0.7rem;">
                                            {{ ucfirst($cobro->metodo_pago) }}
                                        </span>
                                    </td>
                                    <td class="fw-bold text-end text-success" style="font-size: 0.9rem;">
                                        Gs {{ number_format($cobro->monto_aplicado, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Columna Egresos -->
            <div class="col-lg-6">
                <h6 class="fw-bold text-danger mb-3"><i class="fas fa-arrow-up me-1"></i> Retiros y Egresos</h6>
                <div class="table-responsive">
                    <table id="tabla-egresos" class="table table-sm table-hover align-middle border w-100">
                        <thead class="table-light">
                            <tr>
                                <th>Hora</th>
                                <th>Descripción</th>
                                <th class="text-end">Monto</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($egresos as $egreso)
                                <tr>
                                    <td class="text-muted" style="font-size: 0.85rem;">{{ $egreso->created_at->format('H:i') }}</td>
                                    <td style="font-size: 0.9rem;">{{ $egreso->descripcion }}</td>
                                    <td class="fw-bold text-end text-danger" style="font-size: 0.9rem;">
                                        Gs {{ number_format($egreso->monto, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
/* Ajustes estéticos para DataTables y la impresión */
div.dataTables_wrapper div.dataTables_filter { margin-bottom: 10px; }
div.dataTables_wrapper div.dataTables_length { margin-bottom: 10px; font-size: 0.85rem;}
.table-responsive { overflow-x: visible; }

@media print {
    body * { visibility: hidden; }
    #area-imprimir, #area-imprimir * { visibility: visible; }
    #area-imprimir { position: absolute; left: 0; top: 0; width: 100%; margin: 0; padding: 10px; }
    .no-print, nav, footer, button, .btn, .dataTables_filter, .dataTables_length, .dataTables_info, .dataTables_paginate { display: none !important; }
    .shadow-sm, .shadow { box-shadow: none !important; }
    .border { border: 1px solid #ddd !important; }
    table { font-size: 11px !important; }
    h5, h6 { color: #000 !important; }
    .badge { border: 1px solid #ccc !important; color: #000 !important; background-color: transparent !important; }
}
</style>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        
        // 1. Configuración compartida de idioma para ambas tablas
        const dtIdioma = {
            decimal: ",",
            thousands: ".",
            lengthMenu: "Ver _MENU_",
            info: "_START_ - _END_ de _TOTAL_",
            infoEmpty: "Sin registros",
            infoFiltered: "(de _MAX_)",
            search: "🔍",
            searchPlaceholder: "Buscar...",
            paginate: {
                first: "«",
                last: "»",
                next: "›",
                previous: "‹"
            }
        };

        // 2. Inicializar DataTable de COBROS
        $('#tabla-cobros').DataTable({
            pageLength: 10,
            ordering: false, // Desactivado para mantener el orden cronológico
            lengthMenu: [ [10, 25, 50, -1], [10, 25, 50, "Todos"] ],
            language: Object.assign({}, dtIdioma, {
                zeroRecords: '<div class="text-center py-3 text-muted small"><i class="fas fa-info-circle mb-2 d-block"></i>Sin cobros registrados en este turno.</div>'
            })
        });

        // 3. Inicializar DataTable de EGRESOS
        $('#tabla-egresos').DataTable({
            pageLength: 10,
            ordering: false, // Desactivado para mantener el orden cronológico
            lengthMenu: [ [10, 25, 50, -1], [10, 25, 50, "Todos"] ],
            language: Object.assign({}, dtIdioma, {
                zeroRecords: '<div class="text-center py-3 text-muted small"><i class="fas fa-info-circle mb-2 d-block"></i>No se registraron salidas de dinero.</div>'
            })
        });

    });
</script>
@endpush