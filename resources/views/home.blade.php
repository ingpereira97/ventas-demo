@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800 fw-bold">
            <i class="fas fa-chart-pie text-primary me-2"></i> Panel de Control
        </h1>
        <span class="text-muted fw-bold text-capitalize">{{ \Carbon\Carbon::now()->locale('es')->isoFormat('dddd, D [de] MMMM [del] YYYY') }}</span>
    </div>

    <!-- FILA 1: KPIs (Tarjetas Rápidas) -->
    <div class="row g-4 mb-4">
        
        <!-- Recaudado Hoy -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 bg-success text-white rounded-4 overflow-hidden position-relative">
                <i class="fas fa-cash-register fa-4x position-absolute opacity-25" style="right: -10px; bottom: -10px;"></i>
                <div class="card-body p-4">
                    <span class="text-white-50 fw-bold text-uppercase small">Ingresos de Hoy</span>
                    <h3 class="fw-bold mb-0 mt-2">Gs {{ number_format($recaudadoHoy, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        <!-- Recaudado Mes -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 bg-primary text-white rounded-4 overflow-hidden position-relative">
                <i class="fas fa-calendar-check fa-4x position-absolute opacity-25" style="right: -10px; bottom: -10px;"></i>
                <div class="card-body p-4">
                    <span class="text-white-50 fw-bold text-uppercase small">Ingresos este Mes</span>
                    <h3 class="fw-bold mb-0 mt-2">Gs {{ number_format($recaudadoMes, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        <!-- Gastos Mes -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 bg-warning text-dark rounded-4 overflow-hidden position-relative">
                <i class="fas fa-arrow-down fa-4x position-absolute opacity-25 text-black" style="right: -10px; bottom: -10px;"></i>
                <div class="card-body p-4">
                    <span class="text-black-50 fw-bold text-uppercase small">Gastos del Mes</span>
                    <h3 class="fw-bold mb-0 mt-2 text-dark">Gs {{ number_format($gastosMes, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        <!-- Alerta de Stock -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100 bg-danger text-white rounded-4 overflow-hidden position-relative">
                <i class="fas fa-boxes fa-4x position-absolute opacity-25" style="right: -10px; bottom: -10px;"></i>
                <div class="card-body p-4">
                    <span class="text-white-50 fw-bold text-uppercase small">Productos sin Stock</span>
                    <h3 class="fw-bold mb-0 mt-2">{{ $alertasStock }} <small class="fs-6">ítems</small></h3>
                </div>
            </div>
        </div>

    </div>

    <!-- FILA 2: GRÁFICOS -->
    <div class="row g-4">
        
        <!-- Gráfico de Líneas (Dinámico) -->
        <div class="col-xl-8">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 pb-0 d-flex justify-content-between align-items-center flex-wrap">
                    <h5 class="fw-bold text-dark mb-2"><i class="fas fa-chart-line text-primary me-2"></i> Evolución de Ingresos</h5>
                    <!-- 🔥 EL FILTRO (SIN FORMULARIO) -->
                    <select id="filtro-rango" class="form-select form-select-sm shadow-sm border-primary fw-bold text-primary" style="width: auto;">
                        <option value="7">Últimos 7 días</option>
                        <option value="15">Últimos 15 días</option>
                        <option value="30">Último mes (30 días)</option>
                    </select>
                </div>
                <div class="card-body">
                    <canvas id="graficoVentas" height="100"></canvas>
                </div>
            </div>
        </div>

        <!-- Gráfico de Torta (Métodos de Pago) -->
        <div class="col-xl-4">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="fw-bold text-dark"><i class="fas fa-wallet text-success me-2"></i> Medios de Pago (Mes)</h5>
                </div>
                <div class="card-body">
                    <!-- 🔥 EL SECRETO ESTÁ AQUÍ: Un div con altura fija y position relative -->
                    <div style="position: relative; height: 250px; width: 100%; display: flex; justify-content: center;">
                        <canvas id="graficoMetodos"></canvas>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- FILA 3: TABLAS DE INFORMACIÓN RÁPIDA -->
    <div class="row g-4 mt-1 mb-5">
        
        <!-- Últimas Ventas Realizadas -->
        <div class="col-lg-7">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-dark mb-0"><i class="fas fa-shopping-cart text-primary me-2"></i> Últimas Ventas</h5>
                    <a href="{{ route('ventas.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Ver todas</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-muted small">
                                <tr>
                                    <th class="ps-4">Hora</th>
                                    <th>Cliente</th>
                                    <th class="text-end">Total</th>
                                    <th class="text-center pe-4">Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($ultimasVentas as $venta)
                                    <tr>
                                        <td class="ps-4 text-muted small">{{ $venta->created_at->format('H:i') }}</td>
                                        <td class="fw-semibold text-dark">{{ optional($venta->cliente)->nombre ?? 'Ocasional' }}</td>
                                        <td class="text-end fw-bold text-success">Gs {{ number_format($venta->total, 0, ',', '.') }}</td>
                                        <td class="text-center pe-4">
                                            @if($venta->estado == 'pagado')
                                                <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill">Pagado</span>
                                            @elseif($venta->estado == 'pendiente')
                                                <span class="badge bg-warning bg-opacity-10 text-warning-emphasis border border-warning rounded-pill">Pendiente</span>
                                            @else
                                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger rounded-pill">Anulada</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted py-4">No hay ventas registradas hoy.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alertas de Stock Crítico -->
        <div class="col-lg-5">
            <div class="card shadow-sm border-0 rounded-4 h-100 border-top border-danger border-4">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-dark mb-0"><i class="fas fa-exclamation-triangle text-danger me-2"></i> Reponer Stock</h5>
                    <a href="{{ route('productos.index') }}" class="btn btn-sm btn-outline-danger rounded-pill px-3">Inventario</a>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($productosBajoStock as $producto)
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3 px-4 border-bottom">
                                <div class="d-flex align-items-center">
                                    
                                    <!-- Icono dinámico según el stock -->
                                    @if($producto->stock <= 0)
                                        <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex justify-content-center align-items-center me-3" style="width: 40px; height: 40px;">
                                            <i class="fas fa-box-open"></i> <!-- Caja vacía -->
                                        </div>
                                    @else
                                        <div class="bg-warning bg-opacity-10 text-warning-emphasis rounded-circle d-flex justify-content-center align-items-center me-3" style="width: 40px; height: 40px;">
                                            <i class="fas fa-box"></i> <!-- Caja normal -->
                                        </div>
                                    @endif

                                    <div>
                                        <h6 class="mb-0 fw-bold text-dark">{{ $producto->nombre }}</h6>
                                        <small class="text-muted">Cod: {{ $producto->codigo ?? 'S/N' }}</small>
                                    </div>
                                </div>
                                
                                <!-- Pastilla (Badge) de texto dinámico -->
                                @if($producto->stock <= 0)
                                    <span class="badge bg-danger rounded-pill fs-6 shadow-sm px-3">
                                        <i class="fas fa-times-circle me-1"></i> Agotado
                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark rounded-pill fs-6 shadow-sm px-3 border border-warning">
                                        {{ (float)$producto->stock }} en stock
                                    </span>
                                @endif
                                
                            </li>
                        @empty
                            <div class="text-center py-5">
                                <i class="fas fa-check-circle fa-3x text-success opacity-50 mb-3"></i>
                                <h6 class="fw-bold text-muted">Inventario Saludable</h6>
                                <p class="small text-muted mb-0">Ningún producto con stock bajo.</p>
                            </div>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<!-- Importamos Chart.js desde su CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        
        // Formateador para mostrar "Gs 1.500.000" al pasar el mouse por los gráficos
        const tooltipFormat = {
            callbacks: {
                label: function(context) {
                    let label = context.dataset.label || '';
                    if (label) { label += ': '; }
                    if (context.parsed.y !== null) {
                        label += 'Gs ' + new Intl.NumberFormat('es-PY').format(context.parsed.y || context.parsed);
                    }
                    return label;
                }
            }
        };

        // ==========================================
        // 1. GRÁFICO DE LÍNEAS (Ventas)
        // ==========================================
        const ctxVentas = document.getElementById('graficoVentas').getContext('2d');
        
        // Lo guardamos en una variable 'let' para poder modificarlo después
        let miGraficoVentas = new Chart(ctxVentas, {
            type: 'line',
            data: {
                labels: @json($fechasSemana),
                datasets: [{
                    label: 'Ingresos diarios',
                    data: @json($ingresosSemana),
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13, 110, 253, 0.1)',
                    borderWidth: 3,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#0d6efd',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    tooltip: tooltipFormat
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Gs ' + new Intl.NumberFormat('es-PY').format(value);
                            }
                        }
                    }
                }
            }
        });

        // 🔥 LA MAGIA AJAX / FETCH API
        document.getElementById('filtro-rango').addEventListener('change', function() {
            let rangoSeleccionado = this.value;
            
            // Hacemos la petición silenciosa al controlador
            fetch(`{{ route('home.chartData') }}?rango=${rangoSeleccionado}`)
                .then(response => response.json())
                .then(data => {
                    // Actualizamos los datos del gráfico
                    miGraficoVentas.data.labels = data.fechas;
                    miGraficoVentas.data.datasets[0].data = data.ingresos;
                    
                    // Ordenamos a Chart.js que se re-dibuje con la animación
                    miGraficoVentas.update();
                })
                .catch(error => console.error('Error al actualizar el gráfico:', error));
        });

        // ==========================================
        // 2. GRÁFICO DE TORTA (Doughnut)
        // ==========================================
        const ctxMetodos = document.getElementById('graficoMetodos').getContext('2d');
        new Chart(ctxMetodos, {
            type: 'doughnut',
            data: {
                labels: @json($nombresMetodos),
                datasets: [{
                    data: @json($totalesMetodos),
                    backgroundColor: [
                        '#198754', // Verde (Efectivo)
                        '#0dcaf0', // Celeste (Transferencia)
                        '#ffc107', // Amarillo (Tarjeta)
                        '#6c757d'  // Gris (Otros)
                    ],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return ' Gs ' + new Intl.NumberFormat('es-PY').format(context.parsed);
                            }
                        }
                    }
                }
            }
        });

    });
</script>
@endpush