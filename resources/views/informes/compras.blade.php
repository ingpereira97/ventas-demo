@extends('layouts.app')

@section('title', 'Informe de Compras')

@section('content')
<div class="container-fluid" style="max-width: 1100px;">
    
    <!-- ENCABEZADO Y BOTÓN DE IMPRIMIR (No se imprime) -->
    <div class="no-print mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-shopping-cart text-primary me-2"></i> Reporte de Compras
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
                            <i class="fas fa-filter me-1"></i> Filtrar Compras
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
        
        <!-- CABECERA IMPRESIÓN (Solo visible al imprimir) -->
        <div class="text-center mb-4 pb-3 border-bottom d-none d-print-block">
            <h2 class="fw-bold mb-1">REPORTE DE COMPRAS</h2>
            <p class="text-muted mb-0">Periodo: {{ \Carbon\Carbon::parse($desde)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($hasta)->format('d/m/Y') }}</p>
            <p class="text-muted small">Generado el: {{ now()->format('d/m/Y H:i') }}</p>
        </div>

        <!-- DASHBOARD DE TOTALES DESGLOSADOS -->
        <div class="row g-3 mb-4">
            
            

            <!-- Efectivo -->
            <div class="col-6 col-lg-3">
                <div class="p-3 border rounded-3 bg-success bg-opacity-10 border-success border-opacity-25 shadow-sm h-100">
                    <span class="small fw-bold text-uppercase d-block mb-1 text-white-50"><i class="fas fa-money-bill-wave me-1"></i> En Efectivo</span>
                    <h5 class="fw-bold mb-0 text-white shadow-sm h-100">Gs {{ number_format($totalEfectivo, 0, ',', '.') }}</h5>
                </div>
            </div>

            <!-- Transferencia -->
            <div class="col-6 col-lg-3">
                <div class="p-3 border rounded-3 bg-primary bg-opacity-10 border-primary border-opacity-25 shadow-sm h-100">
                    <span class="small fw-bold text-uppercase d-block mb-1 text-white-50"><i class="fas fa-university me-1"></i> Transferencia</span>
                    <h5 class="fw-bold mb-0 text-white">Gs {{ number_format($totalTransferencia, 0, ',', '.') }}</h5>
                </div>
            </div>

            <!-- A Crédito -->
            <div class="col-6 col-lg-3">
                <div class="p-3 border rounded-3 bg-warning bg-opacity-10 border-warning border-opacity-50 shadow-sm h-100">
                    <span class="small fw-bold text-uppercase d-block mb-1 text-warning-emphasis"><i class="fas fa-book-open me-1"></i> A Crédito</span>
                    <h5 class="fw-bold mb-0 text-warning-emphasis">Gs {{ number_format($totalCredito, 0, ',', '.') }}</h5>
                </div>
            </div>

            <!-- Total General -->
            <div class="col-6 col-lg-3">
                <div class="p-3 border-0 rounded-3 bg-danger text-white shadow-sm h-100">
                    <span class="small fw-bold text-uppercase d-block mb-1 text-white-50"><i class="fas fa-calculator me-1"></i> Total Invertido</span>
                    <h5 class="fw-bold mb-0">Gs {{ number_format($total, 0, ',', '.') }}</h5>
                </div>
            </div>

        </div>

        <!-- TABLA DE DETALLES -->
        <h5 class="fw-bold text-dark mb-3 border-bottom pb-2"><i class="fas fa-list me-1"></i> Detalle de Facturas de Compra</h5>
        <div class="table-responsive">
            <table class="table table-sm table-hover align-middle border">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" width="50">#</th>
                        <th>Fecha Factura</th>
                        <th>N° Comprobante</th>
                        <th>Proveedor</th>
                        <th class="text-center">Método Pago</th>
                        <th class="text-end">Monto Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($compras as $compra)
                        <tr>
                            <!-- ID del Sistema -->
                            <td class="text-center text-muted fw-bold">{{ $compra->id }}</td>
                            
                            <!-- Fecha de Compra Real -->
                            <td>
                                <div class="fw-bold text-dark">
                                    <i class="far fa-calendar-alt text-muted me-1"></i> 
                                    @if($compra->fecha_compra)
                                        {{ \Carbon\Carbon::parse($compra->fecha_compra)->format('d/m/Y') }}
                                    @else
                                        {{ $compra->created_at->format('d/m/Y') }}
                                    @endif
                                </div>
                                <small class="text-muted" style="font-size: 0.75rem;">Reg: {{ $compra->created_at->format('d/m/Y') }}</small>
                            </td>

                            <!-- Nro de Comprobante / Factura -->
                            <td class="fw-bold text-secondary">
                                <i class="fas fa-file-invoice me-1"></i> {{ $compra->nro_comprobante ?? 'S/N' }}
                            </td>
                            
                            <!-- Proveedor -->
                            <td class="fw-semibold">
                                <i class="fas fa-building text-muted me-1"></i> {{ $compra->proveedor->nombre ?? 'Proveedor Eliminado' }}
                            </td>

                            <!-- Método de Pago -->
                            <td class="text-center">
                                @php
                                    $metodo = strtolower($compra->metodo_pago ?? 's/n');
                                    $badge = match($metodo) {
                                        'efectivo' => 'bg-success text-white border-success',
                                        'transferencia' => 'bg-primary text-white border-primary',
                                        'credito' => 'bg-warning text-dark border-warning',
                                        default => 'bg-secondary text-white'
                                    };
                                @endphp
                                <span class="badge {{ $badge }} bg-opacity-75 rounded-pill px-3 py-1 shadow-sm border" style="font-size: 0.75rem;">
                                    {{ ucfirst($compra->metodo_pago ?? 'N/A') }}
                                </span>
                            </td>

                            <!-- Total -->
                            <td class="fw-bold text-end text-danger" style="font-size: 0.95rem;">
                                Gs {{ number_format($compra->total, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fas fa-shopping-basket fa-3x mb-3 opacity-50"></i>
                                <h5 class="fw-bold">No hay compras registradas</h5>
                                <p class="mb-0">No se encontraron registros de compras en este rango de fechas.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

<style>
/* Estilos Optimizados para Impresión */
@media print {
    body * { visibility: hidden; }
    #area-imprimir, #area-imprimir * { visibility: visible; }
    #area-imprimir { position: absolute; left: 0; top: 0; width: 100%; margin: 0; padding: 10px; }
    .no-print, nav, footer, button, .btn { display: none !important; }
    .shadow-sm, .shadow { box-shadow: none !important; }
    .border { border: 1px solid #ddd !important; }
    .d-print-block { display: block !important; }
    table { font-size: 11px !important; }
    h5, h3 { font-size: 14px !important; color: #000 !important; }
    .badge { border: 1px solid #ccc !important; color: #000 !important; background-color: transparent !important; }
    .text-danger, .text-success, .text-primary, .text-white { color: #000 !important; }
    .bg-danger { background-color: transparent !important; border: 2px solid #000 !important; }
}
</style>
@endsection