@extends('layouts.app')

@section('title', 'Detalle de Compra')

@section('content')
<div class="container-fluid" style="max-width: 900px;">
    
    <!-- BOTONES DE ACCIÓN SUPERIORES (Se ocultan al imprimir) -->
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-file-invoice text-primary me-2"></i> Detalle de Factura
        </h1>
        <div>
            <a href="{{ route('compras.index') }}" class="btn btn-secondary shadow-sm fw-bold me-2">
                <i class="fas fa-arrow-left me-1"></i> Volver
            </a>
            <button onclick="window.print()" class="btn btn-primary shadow-sm fw-bold">
                <i class="fas fa-print me-1"></i> Imprimir
            </button>
        </div>
    </div>

    <!-- ÁREA IMPRIMIBLE -->
    <div id="area-imprimir">
        <div class="card shadow border-0 rounded-3 mb-4">
            
            <!-- CABECERA DE LA FACTURA -->
            <div class="card-header bg-white border-bottom py-4 px-4">
                <div class="row align-items-center">
                    <div class="col-sm-6 text-center text-sm-start mb-3 mb-sm-0">
                        <h3 class="text-uppercase fw-bold text-dark mb-0">Comprobante de Compra</h3>
                        <span class="text-muted">Registro Interno #{{ str_pad($compra->id, 6, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="col-sm-6 text-center text-sm-end">
                        <h5 class="fw-bold text-danger mb-1">
                            Factura N° {{ $compra->nro_comprobante ?? 'S/N' }}
                        </h5>
                        <p class="text-muted mb-0">
                            Fecha Factura: <span class="text-dark fw-bold">{{ $compra->fecha_compra ? \Carbon\Carbon::parse($compra->fecha_compra)->format('d/m/Y') : 'N/A' }}</span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- DATOS DEL PROVEEDOR Y PAGO -->
            <div class="card-body px-4 py-4 bg-light">
                <div class="row g-3">
                    <div class="col-md-6">
                        <p class="mb-1 text-muted text-uppercase small fw-bold">Datos del Proveedor</p>
                        <h6 class="fw-bold mb-1"><i class="fas fa-building text-secondary me-2"></i> {{ $compra->proveedor->nombre ?? 'Sin proveedor' }}</h6>
                        @if(isset($compra->proveedor->telefono))
                            <p class="mb-0 text-muted"><i class="fas fa-phone-alt text-secondary me-2"></i> {{ $compra->proveedor->telefono }}</p>
                        @endif
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p class="mb-1 text-muted text-uppercase small fw-bold">Información de Pago</p>
                        <h6 class="fw-bold mb-1 text-success"><i class="fas fa-wallet text-secondary me-2"></i> Pago en {{ ucfirst($compra->metodo_pago) }}</h6>
                        <p class="mb-0 text-muted" style="font-size: 0.85rem;"><i class="fas fa-user-check text-secondary me-2"></i> Registrado por: {{ $compra->user->name ?? 'Sistema' }}</p>
                    </div>
                </div>
            </div>

            <!-- DETALLE DE PRODUCTOS -->
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th class="px-4">Descripción del Producto</th>
                                <th class="text-center">Cantidad</th>
                                <th class="text-end">Costo Unit.</th>
                                <th class="text-end px-4">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($compra->detalles as $detalle)
                                <tr>
                                    <td class="px-4 fw-bold text-dark">
                                        {{ $detalle->producto->nombre ?? 'Producto Eliminado' }}
                                    </td>
                                    
                                    <td class="text-center">
                                        @php
                                            $tipo = $detalle->producto->tipo ?? 'unidad';
                                            $cant = $detalle->cantidad;
                                            if($tipo == 'peso'){
                                                $textoCant = ($cant < 1) ? number_format($cant * 1000, 0, ',', '.') . ' g' : rtrim(rtrim(number_format($cant, 3, '.', ''), '0'), '.') . ' Kg';
                                            } else {
                                                $textoCant = number_format($cant, 0, ',', '.') . ' Und';
                                            }
                                        @endphp
                                        <span class="badge bg-secondary px-2 py-1 fs-6">{{ $textoCant }}</span>
                                    </td>
                                    
                                    <td class="text-end text-muted">
                                        Gs {{ number_format($detalle->precio_compra, 0, ',', '.') }}
                                    </td>
                                    
                                    <td class="text-end fw-bold text-dark px-4">
                                        Gs {{ number_format($detalle->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">
                                        No hay productos registrados en esta factura.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- TOTAL FINAL -->
            <div class="card-footer bg-white border-top-0 py-4 px-4 text-end">
                <div class="d-inline-block text-end bg-light p-3 rounded-3 shadow-sm border">
                    <span class="text-uppercase fw-bold text-muted me-3">Total a Pagar:</span>
                    <span class="fs-2 fw-bold text-danger">Gs {{ number_format($compra->total, 0, ',', '.') }}</span>
                </div>
            </div>
            
        </div>
    </div>
</div>

<style>
/* Estilos Específicos para Impresión */
@media print {
    body * {
        visibility: hidden;
    }
    
    #area-imprimir, #area-imprimir * {
        visibility: visible;
    }
    
    #area-imprimir {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        margin: 0;
        padding: 0;
    }

    .no-print, .btn, footer, header, nav {
        display: none !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    
    .table-dark {
        background-color: #f8f9fa !important;
        color: #000 !important;
    }
    
    .table-dark th {
        border-bottom: 2px solid #000 !important;
    }
    
    .bg-light {
        background-color: #fff !important;
    }
}
</style>
@endsection