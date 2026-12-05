@extends('layouts.app')

@section('title', 'Control de Caja')

@section('content')
<div class="container-fluid" style="max-width: 1000px;">
    
    <!-- ENCABEZADO -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-cash-register text-primary me-2"></i> Control de Caja
        </h1>
        <span class="text-muted fw-bold">
            <i class="fas fa-user-circle me-1"></i> Cajero: {{ auth()->user()->name }}
        </span>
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

    @if(!$caja)
        <!-- ==========================================
             PANTALLA: ABRIR CAJA (CAJA CERRADA)
        =========================================== -->
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-lg border-0 rounded-4 text-center mt-4">
                    <div class="card-body p-5">
                        <div class="mb-4">
                            <div class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger rounded-circle" style="width: 80px; height: 80px;">
                                <i class="fas fa-lock fa-3x"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-3">La caja está cerrada</h4>
                        <p class="text-muted mb-4">Para comenzar a operar, debe ingresar el monto de apertura (sencillo en caja).</p>
                        
                        <form action="{{ route('caja.abrir') }}" method="POST">
                            @csrf
                            <div class="input-group input-group-lg mb-4 shadow-sm rounded-3">
                                <span class="input-group-text bg-white border-end-0 text-muted fw-bold">Gs</span>
                                <input type="number" step="any" name="monto_inicial" class="form-control border-start-0 text-center fw-bold fs-4" placeholder="0" required autofocus>
                            </div>
                            <button type="submit" class="btn btn-success btn-lg w-100 fw-bold shadow-sm rounded-pill py-3">
                                <i class="fas fa-key me-2"></i> ABRIR CAJA
                            </button>
                        </form>
                    </div>
                    
                    @if($ultimaCaja)
                        <div class="card-footer bg-light border-top-0 py-3 rounded-bottom-4">
                            <a href="{{ route('caja.show', $ultimaCaja->id) }}" class="text-decoration-none text-primary fw-bold">
                                <i class="fas fa-file-invoice-dollar me-1"></i> Ver Informe de Caja Anterior
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    @else
        <!-- ==========================================
             PANTALLA: CAJA ABIERTA (DASHBOARD)
        =========================================== -->
        <div class="row g-4">
            
            <!-- COLUMNA IZQUIERDA: RESUMEN FINANCIERO -->
            <div class="col-xl-8 col-lg-7">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white border-bottom-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold text-gray-800 mb-0">Resumen del Turno</h5>
                        <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3 py-2">
                            <i class="fas fa-unlock me-1"></i> Estado: ABIERTA
                        </span>
                    </div>
                    
                    <div class="card-body">
                        <p class="text-muted small mb-4"><i class="far fa-clock me-1"></i> Abierta el: {{ $caja->created_at->format('d/m/Y') }} a las {{ $caja->created_at->format('H:i') }} hs</p>
                        
                        <!-- Tarjetas de montos -->
                        <div class="row g-3 mb-4">
                            <!-- Monto Inicial -->
                            <div class="col-sm-6">
                                <div class="p-3 bg-light rounded-3 border">
                                    <span class="text-muted small fw-bold text-uppercase d-block mb-1">Fondo Inicial</span>
                                    <h4 class="fw-bold mb-0 text-dark">Gs {{ number_format($caja->monto_inicial, 0, ',', '.') }}</h4>
                                </div>
                            </div>
                            
                            <!-- Ingresos (SOLO EFECTIVO) -->
                            <div class="col-sm-6">
                                <div class="p-3 bg-success bg-opacity-10 rounded-3 border border-success border-opacity-25">
                                    <span class="text-white-50 small fw-bold text-uppercase d-block mb-1"><i class="fas fa-arrow-down me-1"></i> Entradas (Efectivo)</span>
                                    <h4 class="fw-bold mb-0 text-white">+ Gs {{ number_format($totalEfectivo, 0, ',', '.') }}</h4>
                                    
                                    <!-- Si hay ventas por transferencia, las mostramos chiquitas abajo para que el cajero sepa -->
                                    @if($totalVentas - $totalEfectivo > 0)
                                        <small class="text-white text-opacity-75 fw-bold d-block mt-1" style="font-size: 0.7rem;">
                                            <i class="fas fa-university me-1"></i> Aparte Gs {{ number_format($totalVentas - $totalEfectivo, 0, ',', '.') }} en Banco
                                        </small>
                                    @endif
                                </div>
                            </div>

                            <!-- Egresos (Gastos Manuales) -->
                            <div class="col-sm-6">
                                @php
                                    // Evitamos mostrar el total de compras dentro del cuadro de retiros para no confundir al cajero
                                    $gastosManuales = $totalEgresos - $totalCompras;
                                @endphp
                                <div class="p-3 bg-warning bg-opacity-10 rounded-3 border border-warning border-opacity-50">
                                    <span class="text-warning-emphasis small fw-bold text-uppercase d-block mb-1"><i class="fas fa-arrow-up me-1"></i> Retiros / Gastos</span>
                                    <h4 class="fw-bold mb-0 text-warning-emphasis">- Gs {{ number_format($gastosManuales, 0, ',', '.') }}</h4>
                                </div>
                            </div>

                            <!-- Compras a Proveedores -->
                            <div class="col-sm-6">
                                <div class="p-3 bg-danger bg-opacity-10 rounded-3 border border-danger border-opacity-25">
                                    <span class="text-white-50 small fw-bold text-uppercase d-block mb-1"><i class="fas fa-shopping-cart me-1"></i> Compras (Stock)</span>
                                    <h4 class="fw-bold mb-0 text-white">- Gs {{ number_format($totalCompras, 0, ',', '.') }}</h4>
                                </div>
                            </div>
                        </div>

                        <!-- SALDO TOTAL DE LA CAJA (Lo que debe haber en efectivo) -->
                        <div class="p-4 bg-primary text-white rounded-4 shadow-sm text-center position-relative overflow-hidden">
                            <i class="fas fa-wallet fa-5x position-absolute opacity-25" style="right: -20px; bottom: -20px;"></i>
                            <h6 class="text-white-50 text-uppercase fw-bold letter-spacing-1 mb-2">Efectivo Total en Gaveta (Físico)</h6>
                            <h1 class="display-4 fw-bold mb-0 position-relative z-1">Gs {{ number_format($saldoActual, 0, ',', '.') }}</h1>
                        </div>

                    </div>
                </div>
            </div>

            <!-- COLUMNA DERECHA: ACCIONES Y CIERRE -->
            <div class="col-xl-4 col-lg-5">
                <div class="row g-4">
                    
                    <!-- Tarjeta: Registrar Egreso (Gasto) -->
                    <div class="col-12">
                        <div class="card shadow-sm border-0 border-top border-warning border-4">
                            <div class="card-body">
                                <h6 class="fw-bold text-dark mb-3"><i class="fas fa-hand-holding-usd text-warning me-2"></i> Registrar Retiro / Gasto</h6>
                                <button class="btn btn-outline-warning w-100 fw-bold" data-bs-toggle="collapse" data-bs-target="#egresoForm">
                                    Sacar dinero de caja
                                </button>
                                
                                <div class="collapse mt-3" id="egresoForm">
                                    <form action="{{ route('caja.egreso') }}" method="POST" class="p-3 bg-light rounded-3 border">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold text-muted">Motivo / Descripción</label>
                                            <input type="text" name="descripcion" placeholder="Ej: Pago de flete, pasaje..." class="form-control" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold text-muted">Monto (Gs)</label>
                                            <div class="input-group">
                                                <span class="input-group-text">Gs</span>
                                                <input type="number" step="any" name="monto" class="form-control fw-bold text-danger" required>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-warning w-100 fw-bold">Confirmar Retiro</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tarjeta: Cerrar Caja -->
                    <div class="col-12">
                        <div class="card shadow-sm border-0 bg-danger bg-opacity-10 border border-danger border-opacity-25 text-center">
                            <div class="card-body p-4">
                                <h5 class="fw-bold text-white mb-2"><i class="fas fa-lock me-2"></i> Finalizar Turno</h5>
                                <p class="small text-danger-emphasis mb-4">Al cerrar caja se generará el reporte del día.</p>
                                
                                <form action="{{ route('caja.cerrar') }}" method="POST">
                                    @csrf
                                    <div class="mb-3 text-start">
                                        <label for="monto_cierre" class="form-label small fw-bold text-white">Dinero físico contado (Gs)</label>
                                        <input type="number" step="any" name="monto_cierre" id="monto_cierre" class="form-control form-control-lg text-center fw-bold text-dark border-danger" placeholder="Ingrese lo que hay en caja" required>
                                        <small class="text-white mt-1 d-block text-center">El sistema espera: <strong>Gs {{ number_format($saldoActual, 0, ',', '.') }}</strong></small>
                                    </div>
                                    <button type="submit" class="btn btn-warning btn-lg w-100 fw-bold rounded-pill shadow-sm" onclick="return confirm('¿Está seguro de que desea cerrar la caja con este monto?');">
                                        CERRAR CAJA
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    @endif

</div>
@endsection