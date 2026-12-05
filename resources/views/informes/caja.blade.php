@extends('layouts.app')

@section('title', 'Informe de Caja')

@section('content')
<div class="container-fluid" style="max-width: 1100px;">
    
    <!-- ENCABEZADO Y FILTRO (No se imprime) -->
    <div class="no-print mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-chart-pie text-primary me-2"></i> Reporte Financiero de Caja
            </h1>
            <button onclick="window.print()" class="btn btn-primary shadow-sm fw-bold">
                <i class="fas fa-print me-1"></i> Imprimir Reporte
            </button>
        </div>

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
                            <i class="fas fa-filter me-1"></i> Filtrar Fechas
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
            <h2 class="fw-bold mb-1">REPORTE DE CAJA</h2>
            <p class="text-muted mb-0">Periodo: {{ \Carbon\Carbon::parse($desde)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($hasta)->format('d/m/Y') }}</p>
            <p class="text-muted small">Generado el: {{ now()->format('d/m/Y H:i') }}</p>
        </div>

        <!-- TARJETAS DE RESUMEN -->
        <div class="row g-3 mb-4 text-center">
            <div class="col-6 col-md-3">
                <div class="p-3 border rounded-3 bg-success text-white h-100 shadow-sm">
                    <span class="small fw-bold text-uppercase d-block mb-1 text-white-50"><i class="fas fa-arrow-down me-1"></i> Efectivo + Transferencia</span>
                    <h5 class="fw-bold mb-1 text-white">Gs {{ number_format($totalVentas, 0, ',', '.') }}</h5>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 border rounded-3 bg-warning text-dark h-100 shadow-sm">
                    <span class="small fw-bold text-uppercase d-block mb-1 text-black-50"><i class="fas fa-arrow-up me-1"></i> Retiros / Gastos</span>
                    <h5 class="fw-bold mb-1 text-dark">Gs {{ number_format($totalEgresos, 0, ',', '.') }}</h5>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 border rounded-3 bg-danger text-white h-100 shadow-sm">
                    <span class="small fw-bold text-uppercase d-block mb-1 text-white-50"><i class="fas fa-shopping-cart me-1"></i> Compras (Stock)</span>
                    <h5 class="fw-bold mb-1 text-white">Gs {{ number_format($totalCompras, 0, ',', '.') }}</h5>
                </div>
            </div>
            <div class="col-6 col-md-3">
                @php
                    $esGanancia = $balance >= 0;
                    $bgClass = $esGanancia ? 'bg-primary' : 'bg-dark';
                @endphp
                <div class="p-3 border-0 rounded-3 {{ $bgClass }} text-white h-100 shadow-sm">
                    <span class="text-white-50 small fw-bold text-uppercase d-block mb-1">Balance Periodo</span>
                    <h5 class="fw-bold mb-1 text-white">Gs {{ number_format($balance, 0, ',', '.') }}</h5>
                </div>
            </div>
        </div>

        <!-- ARQUEO DE CAJA FÍSICA (EFECTIVO) -->
        <div class="card shadow-sm border-0 mb-4 bg-light border-start border-success border-4">
            <div class="card-body p-4">
                <h5 class="fw-bold text-success mb-3"><i class="fas fa-cash-register me-2"></i> Arqueo de Efectivo en Gaveta (Caja Física)</h5>
                <div class="row text-center g-3">
                    <div class="col-md-4">
                        <div class="p-3 bg-white rounded border shadow-sm">
                            <span class="text-muted small fw-bold d-block">(+) Entradas en Efectivo</span>
                            <h4 class="fw-bold text-success mb-0">Gs {{ number_format($cobrosEfectivo, 0, ',', '.') }}</h4>
                            <small class="text-black-50 mt-2 d-block" style="font-size: 0.75rem;">Todo lo facturado en Efectivo</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 bg-white rounded border shadow-sm">
                            <span class="text-muted small fw-bold d-block">(-) Salidas Efectivo (Gastos+Compras)</span>
                            <h4 class="fw-bold text-danger mb-0">Gs {{ number_format($totalEgresos + $comprasEfectivo, 0, ',', '.') }}</h4>
                            <small class="text-black-50 mt-2 d-block" style="font-size: 0.75rem;">Compras de stock y gastos varios</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 bg-success text-white rounded border shadow-sm">
                            <span class="small fw-bold text-uppercase d-block text-white-50">Efectivo Neto Generado</span>
                            <h4 class="fw-bold mb-1">Gs {{ number_format($efectivoEnCaja, 0, ',', '.') }}</h4>
                            <small class="text-white-50 mt-2 d-block" style="font-size: 0.75rem;">*Ganancia real. No incluye fondo de caja inicial.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- DESGLOSE POR MÉTODO DE PAGO -->
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="p-3 bg-light rounded-3 border">
                    <h6 class="fw-bold text-dark mb-2 small text-uppercase"><i class="fas fa-wallet text-success me-1"></i> Desglose de Cobros (Ingresos)</h6>
                    <div class="d-flex justify-content-between border-bottom py-1">
                        <span class="text-muted">💵 Efectivo (Caja física):</span>
                        <span class="fw-bold text-success">Gs {{ number_format($cobrosEfectivo, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span class="text-muted">🏦 Transferencia / Tarjeta:</span>
                        <span class="fw-bold text-primary">Gs {{ number_format($cobrosBanco ?? 0, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-3 bg-light rounded-3 border">
                    <h6 class="fw-bold text-dark mb-2 small text-uppercase"><i class="fas fa-shopping-bag text-danger me-1"></i> Desglose de Compras (Salidas)</h6>
                    <div class="d-flex justify-content-between border-bottom py-1">
                        <span class="text-muted">💵 Efectivo (Caja física):</span>
                        <span class="fw-bold text-danger">Gs {{ number_format($comprasEfectivo, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span class="text-muted">🏦 Transferencia / Crédito:</span>
                        <span class="fw-bold text-primary">Gs {{ number_format($comprasBanco ?? 0, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- TABLAS DE DETALLES -->
        <div class="row g-4">
            
            <!-- COLUMNA IZQUIERDA: COBROS (INGRESOS) -->
            <div class="col-lg-6">
                <h5 class="fw-bold text-success mb-3 border-bottom pb-2"><i class="fas fa-hand-holding-usd me-1"></i> Detalle de Cobros</h5>
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle border">
                        <thead class="table-light">
                            <tr>
                                <th>Fecha</th>
                                <th>Cliente</th>
                                <th class="text-center">Método</th>
                                <th class="text-end">Monto</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($cobros as $cobro)
                                <tr class="{{ $loop->iteration > 10 ? 'd-none fila-extra-cobros' : '' }}">
                                    <td class="text-muted" style="font-size: 0.85rem;">{{ $cobro->created_at->format('d/m H:i') }}</td>
                                    <td class="fw-semibold" style="font-size: 0.9rem;">{{ $cobro->venta->cliente->nombre ?? 'Ocasional' }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-secondary bg-opacity-10 text-dark border" style="font-size: 0.75rem;">
                                            {{ ucfirst($cobro->metodo_pago) }}
                                        </span>
                                    </td>
                                    <td class="fw-bold text-end text-success" style="font-size: 0.9rem;">
                                        Gs {{ number_format($cobro->monto_pagado, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-3 small">Sin cobros registrados</td></tr>
                            @endforelse

                            <!-- Botón para ver más -->
                            @if(count($cobros) > 10)
                                <tr class="no-print bg-light" id="btn-row-cobros">
                                    <td colspan="4" class="text-center py-2">
                                        <button type="button" class="btn btn-sm btn-link text-decoration-none fw-bold" onclick="toggleTablas('cobros', {{ count($cobros) - 10 }})">
                                            <i class="fas fa-chevron-down me-1"></i> Ver {{ count($cobros) - 10 }} más
                                        </button>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- COLUMNA DERECHA: EGRESOS Y COMPRAS (SALIDAS) -->
            <div class="col-lg-6">
                
                <!-- Compras -->
                <h5 class="fw-bold text-danger mb-3 border-bottom pb-2"><i class="fas fa-shopping-bag me-1"></i> Detalle de Compras</h5>
                <div class="table-responsive mb-4">
                    <table class="table table-sm table-hover align-middle border">
                        <thead class="table-light">
                            <tr>
                                <th>Fecha</th>
                                <th>Proveedor</th>
                                <th class="text-center">Método</th>
                                <th class="text-end">Monto</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($compras as $compra)
                                <tr class="{{ $loop->iteration > 10 ? 'd-none fila-extra-compras' : '' }}">
                                    <td class="text-muted" style="font-size: 0.85rem;">
                                        {{ $compra->fecha_compra ? \Carbon\Carbon::parse($compra->fecha_compra)->format('d/m') : $compra->created_at->format('d/m') }}
                                    </td>
                                    <td class="fw-semibold" style="font-size: 0.9rem;">{{ $compra->proveedor->nombre ?? 'S/N' }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-secondary bg-opacity-10 text-dark border" style="font-size: 0.75rem;">
                                            {{ ucfirst($compra->metodo_pago ?? 'S/N') }}
                                        </span>
                                    </td>
                                    <td class="fw-bold text-end text-danger" style="font-size: 0.9rem;">
                                        Gs {{ number_format($compra->total, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-3 small">Sin compras registradas</td></tr>
                            @endforelse

                            @if(count($compras) > 10)
                                <tr class="no-print bg-light" id="btn-row-compras">
                                    <td colspan="4" class="text-center py-2">
                                        <button type="button" class="btn btn-sm btn-link text-decoration-none fw-bold" onclick="toggleTablas('compras', {{ count($compras) - 10 }})">
                                            <i class="fas fa-chevron-down me-1"></i> Ver {{ count($compras) - 10 }} más
                                        </button>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <!-- Egresos de Caja -->
                <h5 class="fw-bold text-dark mb-3 border-bottom pb-2"><i class="fas fa-money-bill-wave me-1"></i> Retiros y Egresos</h5>
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle border">
                        <thead class="table-light">
                            <tr>
                                <th>Fecha</th>
                                <th>Descripción</th>
                                <th class="text-end">Monto</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($egresos as $egreso)
                                <tr class="{{ $loop->iteration > 10 ? 'd-none fila-extra-egresos' : '' }}">
                                    <td class="text-muted" style="font-size: 0.85rem;">{{ $egreso->created_at->format('d/m H:i') }}</td>
                                    <td style="font-size: 0.9rem;" class="text-truncate" style="max-width: 150px;">{{ $egreso->descripcion }}</td>
                                    <td class="fw-bold text-end text-dark" style="font-size: 0.9rem;">
                                        Gs {{ number_format($egreso->monto, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-3 small">Sin egresos registrados</td></tr>
                            @endforelse

                            @if(count($egresos) > 10)
                                <tr class="no-print bg-light" id="btn-row-egresos">
                                    <td colspan="3" class="text-center py-2">
                                        <button type="button" class="btn btn-sm btn-link text-decoration-none fw-bold text-dark" onclick="toggleTablas('egresos', {{ count($egresos) - 10 }})">
                                            <i class="fas fa-chevron-down me-1"></i> Ver {{ count($egresos) - 10 }} más
                                        </button>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
.table-responsive { overflow-x: visible; }

@media print {
    body * { visibility: hidden; }
    #area-imprimir, #area-imprimir * { visibility: visible; }
    #area-imprimir { position: absolute; left: 0; top: 0; width: 100%; margin: 0; padding: 10px; }
    .no-print, nav, footer, button, .btn { display: none !important; }
    .shadow-sm, .shadow { box-shadow: none !important; }
    .border { border: 1px solid #ddd !important; }
    .d-print-block { display: block !important; }
    table { font-size: 11px !important; }
    h5 { font-size: 14px !important; }
    .badge { border: 1px solid #ccc !important; color: #000 !important; }
    
    /* Mostrar todas las filas al imprimir, independientemente si le dieron a "Ver más" o no */
    .d-none.fila-extra-cobros, .d-none.fila-extra-compras, .d-none.fila-extra-egresos {
        display: table-row !important;
    }
}
</style>

@endsection

@push('scripts')
<script>
    // Función para desplegar/ocultar las filas extras en las tablas
    function toggleTablas(tipo, cantidad) {
        let filasExtras = document.querySelectorAll('.fila-extra-' + tipo);
        let boton = document.querySelector('#btn-row-' + tipo + ' button');

        // Comprobamos si las filas están ocultas actualmente
        let estanOcultas = filasExtras[0].classList.contains('d-none');

        // Recorremos todas las filas extras de esa tabla y les quitamos o ponemos la clase d-none
        filasExtras.forEach(fila => {
            if (estanOcultas) {
                fila.classList.remove('d-none'); // Mostrar
            } else {
                fila.classList.add('d-none'); // Ocultar
            }
        });

        // Cambiamos el texto y el ícono del botón
        if (estanOcultas) {
            boton.innerHTML = '<i class="fas fa-chevron-up me-1"></i> Ocultar';
        } else {
            boton.innerHTML = '<i class="fas fa-chevron-down me-1"></i> Ver ' + cantidad + ' más';
        }
    }
</script>
@endpush