@extends('layouts.app')

@section('title', 'Detalle del Cliente')

@section('content')
<div class="container-fluid" style="max-width: 1100px;">
    
    <!-- ENCABEZADO -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-user-circle text-primary me-2"></i> {{ $cliente->nombre }}
        </h1>
        <a href="{{ route('informes.clientes') }}" class="btn btn-secondary shadow-sm fw-bold">
            <i class="fas fa-arrow-left me-1"></i> Volver a Informe Clientes
        </a>
    </div>

    @php
        $totalCompradoInicial = $ventasPendientes->sum('total') + $ventasParciales->sum('total') + $ventasPagadas->sum('total');
        $deudaTotalInicial = $ventasPendientes->sum('saldo') + $ventasParciales->sum('saldo');
        $totalPagadoInicial = max(0, $totalCompradoInicial - $deudaTotalInicial);
    @endphp

    <!-- TARJETA DE ESTADO DE CUENTA CON TOTALES INTEGRADOS -->
    <div class="card shadow-sm border-0 mb-4 bg-light border-start border-primary border-4">
        <div class="card-body p-4">
            <div class="row align-items-center g-3">
                <div class="col-lg-4">
                    <h5 class="fw-bold text-dark mb-1">Estado de Cuenta</h5>
                    <p class="text-muted mb-0 small">Resumen según el período y filtros seleccionados.</p>
                </div>
                <div class="col-lg-8">
                    <div class="row g-2 text-lg-end">
                        <div class="col-sm-4">
                            <span class="text-muted small fw-bold text-uppercase d-block">Total Comprado</span>
                            <h5 class="fw-bold text-primary mb-0" id="totalCompradoFiltro">
                                Gs {{ number_format($totalCompradoInicial, 0, ',', '.') }}
                            </h5>
                        </div>
                        <div class="col-sm-4">
                            <span class="text-muted small fw-bold text-uppercase d-block">Ya Pagado</span>
                            <h5 class="fw-bold text-success mb-0" id="totalPagadoFiltro">
                                Gs {{ number_format($totalPagadoInicial, 0, ',', '.') }}
                            </h5>
                        </div>
                        <div class="col-sm-4">
                            <span class="text-muted small fw-bold text-uppercase d-block">Deuda Pendiente</span>
                            <h5 class="fw-bold mb-0 {{ $deudaTotalInicial > 0 ? 'text-danger' : 'text-success' }}" id="totalDeudaFiltro">
                                Gs {{ number_format($deudaTotalInicial, 0, ',', '.') }}
                            </h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FILTROS, FECHAS Y BUSCADOR -->
    <div class="card shadow-sm border-0 mb-4 rounded-3">
        <div class="card-body p-3 bg-white">
            <div class="row g-3 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" id="buscarVenta" class="form-control border-start-0 ps-0" placeholder="Buscar por N° comprobante, fecha o monto...">
                    </div>
                </div>
                <div class="col-md-7 text-md-end">
                    <label class="fw-bold text-muted small me-2">Mostrar:</label>
                    <div class="btn-group shadow-sm" role="group" id="filtroBotones">
                        <input type="radio" class="btn-check" name="filtroVentas" id="btnTodas" value="todas" autocomplete="off" checked>
                        <label class="btn btn-outline-primary btn-sm fw-bold" for="btnTodas">Todas</label>

                        <input type="radio" class="btn-check" name="filtroVentas" id="btnPendientes" value="pendientes" autocomplete="off">
                        <label class="btn btn-outline-danger btn-sm fw-bold" for="btnPendientes">Pendientes</label>

                        <input type="radio" class="btn-check" name="filtroVentas" id="btnParciales" value="parciales" autocomplete="off">
                        <label class="btn btn-outline-warning btn-sm fw-bold text-dark" for="btnParciales">Pagos Parciales</label>

                        <input type="radio" class="btn-check" name="filtroVentas" id="btnPagadas" value="pagadas" autocomplete="off">
                        <label class="btn btn-outline-success btn-sm fw-bold" for="btnPagadas">Pagadas</label>
                    </div>
                </div>
            </div>

            <!-- FILTRADOR DE FECHAS -->
            <hr class="my-3 text-muted opacity-25">
            <div class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted mb-1">Período rápido</label>
                    <select id="filtroPeriodo" class="form-select form-select-sm fw-semibold">
                        <option value="todo" selected>Todo el historial</option>
                        <option value="mes_actual">Este mes</option>
                        <option value="ultimos_30">Últimos 30 días</option>
                        <option value="ultimos_7">Últimos 7 días</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Desde</label>
                    <input type="date" id="fechaDesde" class="form-control form-control-sm">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Hasta</label>
                    <input type="date" id="fechaHasta" class="form-control form-control-sm">
                </div>
                <div class="col-md-2 d-grid">
                    <button type="button" id="limpiarFechas" class="btn btn-sm btn-outline-secondary fw-bold">
                        <i class="fas fa-undo me-1"></i> Limpiar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MENSAJE DE SIN RESULTADOS -->
    <div id="sinResultados" class="text-center py-5" style="display:none;">
        <i class="fas fa-search-minus fa-3x text-muted mb-3 opacity-50"></i>
        <h5 class="text-muted fw-bold">No se encontraron ventas</h5>
        <p class="text-muted small">Intenta cambiar el rango de fechas o el término de búsqueda.</p>
    </div>

    <!-- =====================================
1. TABLA VENTAS PENDIENTES 
    ====================================== -->
    <div id="seccion-pendientes" class="mb-5 seccion-tabla">
        <h5 class="fw-bold text-danger mb-3 border-bottom pb-2">
            <i class="fas fa-hourglass-half me-1"></i> Ventas Pendientes (Crédito)
            <span class="badge bg-danger rounded-pill ms-2">{{ $ventasPendientes->count() }}</span>
        </h5>
        
        <div class="table-responsive shadow-sm rounded border bg-white">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-center">Fecha Venta</th>
                        <th>N° Comprobante</th>
                        <th class="text-end">Total Venta</th>
                        <th class="text-end">Deuda (Saldo)</th>
                        <th class="text-center" width="20%">Progreso</th>
                        <th class="text-center">Acción</th>
                    </tr>
                </thead>
                <tbody id="body-pendientes">
                    @forelse($ventasPendientes as $venta)
                        @php
                            $pagadoFila = max(0, $venta->total - $venta->saldo);
                        @endphp
                        <tr class="fila-venta"
                            data-fecha="{{ $venta->created_at->format('Y-m-d') }}"
                            data-total="{{ $venta->total }}"
                            data-pagado="{{ $pagadoFila }}"
                            data-saldo="{{ $venta->saldo }}">
                            <td class="fecha text-center text-muted" style="font-size: 0.9rem;">
                                {{ $venta->created_at->format('d/m/Y') }} <strong class="ms-1">{{ $venta->created_at->format('H:i') }}</strong>
                            </td>
                            <td class="comprobante fw-semibold text-dark">
                                <i class="fas fa-file-invoice text-muted me-1"></i> {{ $venta->nro_comprobante ?? 'S/N' }}
                            </td>
                            <td class="monto text-end fw-bold text-secondary">
                                Gs {{ number_format($venta->total, 0, ',', '.') }}
                            </td>
                            <td class="text-end text-danger fw-bold fs-6">
                                Gs {{ number_format($venta->saldo, 0, ',', '.') }}
                            </td>
                            <td class="text-center align-middle">
                                <div class="progress rounded-pill shadow-sm bg-light border" style="height: 12px;">
                                    <div class="progress-bar bg-danger rounded-pill" role="progressbar" style="width: 0%"></div>
                                </div>
                                <small class="text-muted fw-bold d-block mt-1" style="font-size: 0.7rem;">0% Pagado</small>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('cobros.create', $venta->id) }}" class="btn btn-success btn-sm shadow-sm rounded-pill fw-bold px-3">
                                    <i class="fas fa-hand-holding-usd me-1"></i> Cobrar
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr class="fila-vacia"><td colspan="6" class="text-center py-4 text-muted fst-italic">El cliente no tiene ventas pendientes de pago total.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- =====================================
2. TABLA PAGOS PARCIALES 
    ====================================== -->
    <div id="seccion-parciales" class="mb-5 seccion-tabla">
        <h5 class="fw-bold text-warning-emphasis mb-3 border-bottom pb-2">
            <i class="fas fa-adjust me-1"></i> Ventas con Pagos Parciales
            <span class="badge bg-warning text-dark rounded-pill ms-2">{{ $ventasParciales->count() }}</span>
        </h5>

        <div class="table-responsive shadow-sm rounded border bg-white">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-center">Fecha Venta</th>
                        <th>N° Comprobante</th>
                        <th class="text-end">Total Venta</th>
                        <th class="text-end">Deuda Restante</th>
                        <th class="text-center" width="20%">Progreso de Pago</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody id="body-parciales">
                    @forelse($ventasParciales as $venta)
                        @php
                            $pagado = max(0, $venta->total - $venta->saldo);
                            $porcentaje = $venta->total > 0 ? ($pagado / $venta->total) * 100 : 0;
                        @endphp
                        <tr class="fila-venta"
                            data-fecha="{{ $venta->created_at->format('Y-m-d') }}"
                            data-total="{{ $venta->total }}"
                            data-pagado="{{ $pagado }}"
                            data-saldo="{{ $venta->saldo }}">
                            <td class="fecha text-center text-muted" style="font-size: 0.9rem;">
                                {{ $venta->created_at->format('d/m/Y') }} <strong class="ms-1">{{ $venta->created_at->format('H:i') }}</strong>
                            </td>
                            <td class="comprobante fw-semibold text-dark">
                                <i class="fas fa-file-invoice text-muted me-1"></i> {{ $venta->nro_comprobante ?? 'S/N' }}
                            </td>
                            <td class="monto text-end fw-bold text-secondary">
                                Gs {{ number_format($venta->total, 0, ',', '.') }}
                            </td>
                            <td class="text-end text-warning-emphasis fw-bold fs-6">
                                Gs {{ number_format($venta->saldo, 0, ',', '.') }}
                            </td>
                            <td class="text-center align-middle">
                                <div class="progress rounded-pill shadow-sm bg-light border" style="height: 12px;">
                                    <div class="progress-bar bg-warning rounded-pill" role="progressbar" style="width: {{ $porcentaje }}%"></div>
                                </div>
                                <small class="text-warning-emphasis fw-bold d-block mt-1" style="font-size: 0.7rem;">{{ number_format($porcentaje, 0) }}% Pagado</small>
                            </td>
                            <td class="text-center">
                                <div class="btn-group shadow-sm">
                                    <a href="{{ route('ventas.show', $venta->id) }}" class="btn btn-outline-info btn-sm" title="Ver Detalles"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('cobros.create', $venta->id) }}" class="btn btn-success btn-sm fw-bold"><i class="fas fa-hand-holding-usd me-1"></i> Cobrar Resto</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="fila-vacia"><td colspan="6" class="text-center py-4 text-muted fst-italic">El cliente no tiene ventas con pagos a medias.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- =====================================
3. TABLA VENTAS PAGADAS 
    ====================================== -->
    <div id="seccion-pagadas" class="mb-5 seccion-tabla">
        <h5 class="fw-bold text-success mb-3 border-bottom pb-2">
            <i class="fas fa-check-circle me-1"></i> Historial de Ventas Canceladas (Pagadas)
            <span class="badge bg-success rounded-pill ms-2">{{ $ventasPagadas->count() }}</span>
        </h5>

        <div class="table-responsive shadow-sm rounded border bg-white">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-center">Fecha Venta</th>
                        <th>N° Comprobante</th>
                        <th class="text-center">Último Pago</th>
                        <th class="text-end">Total Pagado</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center">Acción</th>
                    </tr>
                </thead>
                <tbody id="body-pagadas">
                    @forelse($ventasPagadas as $venta)
                        <tr class="fila-venta"
                            data-fecha="{{ $venta->created_at->format('Y-m-d') }}"
                            data-total="{{ $venta->total }}"
                            data-pagado="{{ $venta->total }}"
                            data-saldo="0">
                            <td class="fecha text-center text-muted" style="font-size: 0.9rem;">
                                {{ $venta->created_at->format('d/m/Y') }}
                            </td>
                            <td class="comprobante fw-semibold text-dark">
                                <i class="fas fa-file-invoice text-muted me-1"></i> {{ $venta->nro_comprobante ?? 'S/N' }}
                            </td>
                            <td class="text-center text-muted" style="font-size: 0.85rem;">
                                {{ optional($venta->cobros->last())->created_at?->format('d/m/Y H:i') ?? '-' }}
                            </td>
                            <td class="monto text-end text-success fw-bold fs-6">
                                Gs {{ number_format($venta->total, 0, ',', '.') }}
                            </td>
                            <td class="text-center">
                                <span class="badge bg-success bg-opacity-75 rounded-pill px-3 py-1 border shadow-sm"><i class="fas fa-check me-1"></i> Cancelado</span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('ventas.show', $venta->id) }}" class="btn btn-outline-info btn-sm shadow-sm rounded-circle" title="Ver Detalle">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr class="fila-vacia"><td colspan="6" class="text-center py-4 text-muted fst-italic">El cliente no tiene ventas canceladas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    
    const buscador = document.getElementById('buscarVenta');
    const botonesFiltro = document.querySelectorAll('input[name="filtroVentas"]');
    const filtroPeriodo = document.getElementById('filtroPeriodo');
    const fechaDesde = document.getElementById('fechaDesde');
    const fechaHasta = document.getElementById('fechaHasta');
    const limpiarFechas = document.getElementById('limpiarFechas');
    
    const secPendientes = document.getElementById('seccion-pendientes');
    const secParciales = document.getElementById('seccion-parciales');
    const secPagadas = document.getElementById('seccion-pagadas');
    const sinResultados = document.getElementById('sinResultados');

    const totalCompradoEl = document.getElementById('totalCompradoFiltro');
    const totalPagadoEl = document.getElementById('totalPagadoFiltro');
    const totalDeudaEl = document.getElementById('totalDeudaFiltro');

    function formatGs(valor) {
        return 'Gs ' + new Intl.NumberFormat('es-PY').format(Math.round(valor));
    }

    function toIsoDate(dateObj) {
        const y = dateObj.getFullYear();
        const m = String(dateObj.getMonth() + 1).padStart(2, '0');
        const d = String(dateObj.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    }

    function aplicarPeriodoRapido() {
        const periodo = filtroPeriodo.value;
        const hoy = new Date();

        if (periodo === 'todo') {
            fechaDesde.value = '';
            fechaHasta.value = '';
        } else if (periodo === 'mes_actual') {
            const primerDiaMes = new Date(hoy.getFullYear(), hoy.getMonth(), 1);
            fechaDesde.value = toIsoDate(primerDiaMes);
            fechaHasta.value = toIsoDate(hoy);
        } else if (periodo === 'ultimos_30') {
            const hace30 = new Date();
            hace30.setDate(hoy.getDate() - 29);
            fechaDesde.value = toIsoDate(hace30);
            fechaHasta.value = toIsoDate(hoy);
        } else if (periodo === 'ultimos_7') {
            const hace7 = new Date();
            hace7.setDate(hoy.getDate() - 6);
            fechaDesde.value = toIsoDate(hace7);
            fechaHasta.value = toIsoDate(hoy);
        }
    }

    function pasaFiltroFecha(fechaStr) {
        if (!fechaStr) return true;
        const desde = fechaDesde.value;
        const hasta = fechaHasta.value;

        if (desde && fechaStr < desde) return false;
        if (hasta && fechaStr > hasta) return false;
        return true;
    }

    function filtrarVentas() {
        let textoBusqueda = buscador.value.toLowerCase().trim();
        let tipoFiltro = document.querySelector('input[name="filtroVentas"]:checked').value;
        let coincidenciasGlobales = 0;

        let sumaComprado = 0;
        let sumaPagado = 0;
        let sumaDeuda = 0;

        secPendientes.style.display = (tipoFiltro === 'todas' || tipoFiltro === 'pendientes') ? '' : 'none';
        secParciales.style.display = (tipoFiltro === 'todas' || tipoFiltro === 'parciales') ? '' : 'none';
        secPagadas.style.display = (tipoFiltro === 'todas' || tipoFiltro === 'pagadas') ? '' : 'none';

        ['pendientes', 'parciales', 'pagadas'].forEach(tipo => {
            let seccionEl = document.getElementById('seccion-' + tipo);
            if (seccionEl.style.display === 'none') return;

            let filas = document.querySelectorAll('#body-' + tipo + ' .fila-venta');
            let coincidenciasEnSeccion = 0;

            filas.forEach(fila => {
                let comprobante = fila.querySelector('.comprobante')?.innerText.toLowerCase() || '';
                let fechaTexto = fila.querySelector('.fecha')?.innerText.toLowerCase() || '';
                let montoTexto = fila.querySelector('.monto')?.innerText.toLowerCase() || '';
                let fechaIso = fila.getAttribute('data-fecha') || '';

                let textoFila = comprobante + " " + fechaTexto + " " + montoTexto;
                let coincideTexto = textoFila.includes(textoBusqueda);
                let coincideFecha = pasaFiltroFecha(fechaIso);

                if (coincideTexto && coincideFecha) {
                    fila.style.display = '';
                    coincidenciasEnSeccion++;
                    coincidenciasGlobales++;

                    sumaComprado += parseFloat(fila.getAttribute('data-total')) || 0;
                    sumaPagado += parseFloat(fila.getAttribute('data-pagado')) || 0;
                    sumaDeuda += parseFloat(fila.getAttribute('data-saldo')) || 0;
                } else {
                    fila.style.display = 'none';
                }
            });

            if (coincidenciasEnSeccion === 0 && filas.length > 0) {
                seccionEl.style.display = 'none';
            }
        });

        totalCompradoEl.textContent = formatGs(sumaComprado);
        totalPagadoEl.textContent = formatGs(sumaPagado);
        totalDeudaEl.textContent = formatGs(sumaDeuda);

        totalDeudaEl.classList.toggle('text-danger', sumaDeuda > 0);
        totalDeudaEl.classList.toggle('text-success', sumaDeuda === 0);

        if (coincidenciasGlobales === 0 && document.querySelectorAll('.fila-venta').length > 0) {
            sinResultados.style.display = '';
        } else {
            sinResultados.style.display = 'none';
        }
    }

    buscador.addEventListener('keyup', filtrarVentas);

    botonesFiltro.forEach(boton => {
        boton.addEventListener('change', function() {
            filtrarVentas();
        });
    });

    filtroPeriodo.addEventListener('change', function() {
        aplicarPeriodoRapido();
        filtrarVentas();
    });

    fechaDesde.addEventListener('change', function() {
        filtroPeriodo.value = 'todo';
        filtrarVentas();
    });

    fechaHasta.addEventListener('change', function() {
        filtroPeriodo.value = 'todo';
        filtrarVentas();
    });

    limpiarFechas.addEventListener('click', function() {
        filtroPeriodo.value = 'todo';
        fechaDesde.value = '';
        fechaHasta.value = '';
        buscador.value = '';
        document.getElementById('btnTodas').checked = true;
        filtrarVentas();
    });

});
</script>
@endpush