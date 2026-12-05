@extends('layouts.app')

@section('title', 'Nueva Venta (Punto de Venta)')

@section('content')

<!-- Cargar estilos de Select2 (Para buscar clientes rápido) -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

<style>
    /* Estilos para el buscador en vivo */
    #resultados {
        position: absolute;
        z-index: 1000;
        width: 100%;
        max-height: 300px;
        overflow-y: auto;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .resultado-item.active {
        background-color: #0d6efd;
        color: white;
    }
    /* Estilo del input de tabla */
    .input-cantidad-tabla {
        width: 100px;
        text-align: center;
        font-weight: bold;
    }
</style>

<div class="container-fluid pb-5">
    
    <!-- ENCABEZADO -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-desktop text-primary me-2"></i> Punto de Venta (POS)
        </h1>
        <a href="{{ route('ventas.index') }}" class="btn btn-secondary shadow-sm fw-bold">
            <i class="fas fa-arrow-left me-1"></i> Volver a Ventas
        </a>
    </div>

    @if(session('error'))
        <div class="alert alert-danger shadow-sm border-0">
            <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
        </div>
    @endif

    <form id="ventaForm" action="{{ route('ventas.store') }}" method="POST">
        @csrf
        
        <div class="row g-4">
            
            <!-- COLUMNA IZQUIERDA: BUSCADOR Y CARRITO -->
            <div class="col-xl-8 col-lg-7">
                <div class="card shadow-sm border-0 h-100">
                    
                    <!-- Buscador de Productos -->
                    <div class="card-header bg-primary text-white py-3 border-0">
                        <div class="row g-2 align-items-center">
                            <div class="col-md-9 position-relative">
                                <div class="input-group input-group-lg shadow-sm">
                                    <span class="input-group-text bg-white border-0 text-primary"><i class="fas fa-barcode"></i></span>
                                    <input type="text" id="buscar_producto" class="form-control border-0" placeholder="Escanear código o buscar nombre..." autocomplete="off" autofocus>
                                </div>
                                <div id="resultados" class="list-group mt-1 rounded-3 border-0"></div>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group input-group-lg shadow-sm">
                                    <span class="input-group-text bg-white border-0 text-muted" style="font-size:0.9rem">Cant.</span>
                                    <input type="number" id="cantidad_scan" class="form-control border-0 text-center fw-bold" value="1" min="0.001" step="0.001">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tabla del Carrito -->
                    <div class="card-body p-0 table-responsive" style="min-height: 400px; max-height: 500px; overflow-y: auto;">
                        <table class="table table-hover align-middle mb-0" id="tabla-productos">
                            <thead class="table-light sticky-top" style="z-index: 10;">
                                <tr>
                                    <th class="px-3">Producto</th>
                                    <th class="text-center" width="130">Cantidad</th>
                                    <th class="text-end">Precio Unit.</th>
                                    <th class="text-end">Subtotal</th>
                                    <th class="text-center" width="50"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Los productos caerán aquí -->
                            </tbody>
                        </table>
                        
                        <!-- Mensaje de carrito vacío -->
                        <div id="carrito-vacio" class="text-center py-5 text-muted">
                            <i class="fas fa-shopping-cart fa-4x mb-3 opacity-25"></i>
                            <h4 class="fw-bold opacity-50">El carrito está vacío</h4>
                            <p>Usa el buscador de arriba para agregar productos.</p>
                        </div>
                        
                        <!-- inputs ocultos -->
                        <div id="inputs-hidden" class="d-none"></div>
                    </div>
                </div>
            </div>

            <!-- COLUMNA DERECHA: DATOS DE VENTA Y PAGO -->
            <div class="col-xl-4 col-lg-5">
                <div class="card shadow-sm border-0 bg-light h-100">
                    <div class="card-body p-4">
                        
                        <!-- Cliente -->
                        <div class="mb-4 bg-white p-3 rounded-3 shadow-sm border">
                            <label for="cliente_id" class="form-label fw-bold text-primary"><i class="fas fa-user me-1"></i> Seleccionar Cliente</label>
                            <select name="cliente_id" id="cliente_id" class="form-select" required>
                                <option value="0">Ocasional (Sin nombre)</option>
                                @foreach ($clientes as $cliente)
                                    <option value="{{ $cliente->id }}">{{ $cliente->nombre }} {{ $cliente->telefono ? ' - '.$cliente->telefono : '' }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Tipo de Venta -->
                        <div class="mb-4 bg-white p-3 rounded-3 shadow-sm border">
                            <label class="form-label fw-bold text-primary"><i class="fas fa-hand-holding-usd me-1"></i> Condición de Venta</label>
                            <div class="d-flex gap-3">
                                <div class="form-check w-50 p-0">
                                    <input type="radio" class="btn-check" name="tipo_pago" id="pago_contado" value="contado" checked>
                                    <label class="btn btn-outline-success w-100 fw-bold shadow-sm" for="pago_contado"><i class="fas fa-money-bill-wave d-block mb-1 fs-5"></i> Contado</label>
                                </div>
                                <div class="form-check w-50 p-0">
                                    <input type="radio" class="btn-check" name="tipo_pago" id="pago_credito" value="credito">
                                    <label class="btn btn-outline-warning w-100 fw-bold shadow-sm" for="pago_credito"><i class="fas fa-book-open d-block mb-1 fs-5"></i> Crédito</label>
                                </div>
                            </div>
                        </div>

                        <!-- Delivery -->
                        <div class="mb-4 bg-white p-3 rounded-3 shadow-sm border border-info border-opacity-50">
                            <div class="form-check form-switch fs-5 mb-2">
                                <input class="form-check-input" type="checkbox" id="con_delivery" name="con_delivery" value="1">
                                <label class="form-check-label fw-bold text-info-emphasis" for="con_delivery"><i class="fas fa-motorcycle me-1"></i> Incluye Delivery</label>
                            </div>
                            <!-- Input Costo Delivery -->
                            <div class="input-group d-none shadow-sm" id="div_costo_delivery">
                                <span class="input-group-text bg-light text-muted fw-bold">Gs</span>
                                <input type="number" name="costo_delivery" id="costo_delivery" class="form-control fw-bold text-end" placeholder="Ingrese costo del flete" value="0" min="0">
                            </div>
                        </div>

                        <hr class="opacity-25 my-4">

                        <!-- TOTAL Y BOTÓN COBRAR -->
                        <div class="text-center mb-3">
                            <span class="text-muted fw-bold text-uppercase d-block mb-1">Total a Cobrar</span>
                            <h1 class="display-4 fw-bold text-success mb-0 leading-none">Gs <span id="total_vista">0</span></h1>
                            <input type="hidden" name="total" id="total" value="0">
                        </div>

                        <button type="submit" id="btn-guardar" class="btn btn-primary btn-lg w-100 py-3 shadow fw-bold fs-4" disabled>
                            <i class="fas fa-check-circle me-2"></i> CONFIRMAR VENTA
                        </button>
                        
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>

<!-- Modal Alertas (Opcional, manejado por SweetAlert en JS) -->
@endsection

@push('scripts')
<!-- Cargar JS de Select2 -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    let productosDB = @json($productos);
</script>

<script>
    // Inicializar Buscador de Clientes
    $(document).ready(function() {
        $('#cliente_id').select2({
            theme: 'bootstrap-5',
            width: '100%',
            language: { noResults: function() { return "No se encontró el cliente"; } }
        });
    });

    // Formateador de moneda Gs
    const formatoGs = new Intl.NumberFormat('es-PY', { minimumFractionDigits: 0, maximumFractionDigits: 2 });

    let ignorarBusqueda = false;
    let productos = [];
    let indexSeleccionado = -1;
    let resultadosActuales = [];
    let ultimoQuery = '';

    document.getElementById('buscar_producto').addEventListener('input', function() {
        if (ignorarBusqueda) {
            ignorarBusqueda = false;
            return;
        }
        let query = this.value.trim();
        ultimoQuery = query;

        if (/^\d{8,}$/.test(query)) return; // Ignorar si es código de barras largo

        if (query.length < 2) {
            document.getElementById('resultados').innerHTML = '';
            resultadosActuales = [];
            return;
        }

        fetch(`/buscar-productos?q=${query}`)
            .then(res => res.json())
            .then(data => {
                if (query !== ultimoQuery || ignorarBusqueda) return;
                resultadosActuales = data;
                indexSeleccionado = data.length > 0 ? 0 : -1;

                let html = '';
                data.forEach((p, index) => {
                    let cantDisp = p.tipo === 'peso' ? `${parseFloat(p.stock)} Kg` : `${parseInt(p.stock)} Und`;
                    html += `
                        <a href="#" class="list-group-item list-group-item-action resultado-item border-start-0 border-end-0 py-3" data-index="${index}">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-0 fw-bold">${p.nombre}</h6>
                                    <small class="text-muted">Stock: ${cantDisp}</small>
                                </div>
                                <span class="badge bg-primary rounded-pill fs-6 shadow-sm">Gs ${formatoGs.format(p.precio)}</span>
                            </div>
                        </a>
                    `;
                });

                document.getElementById('resultados').innerHTML = html;

                setTimeout(() => {
                    let items = document.querySelectorAll('.resultado-item');
                    actualizarSeleccion(items);
                }, 50);
            });
    });

    document.getElementById('buscar_producto').addEventListener('keydown', function(e) {
        let items = document.querySelectorAll('.resultado-item');

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            indexSeleccionado++;
            if (indexSeleccionado >= items.length) indexSeleccionado = 0;
            actualizarSeleccion(items);
            return;
        }

        if (e.key === 'ArrowUp') {
            e.preventDefault();
            indexSeleccionado--;
            if (indexSeleccionado < 0) indexSeleccionado = items.length - 1;
            actualizarSeleccion(items);
            return;
        }

        if (e.key === 'Enter') {
            e.preventDefault();
            let codigo = this.value.trim();

            if (/^[a-zA-Z0-9]{6,}$/.test(codigo)) {
                ignorarBusqueda = true;
                ultimoQuery = '';
                let producto = productosDB.find(p => String(p.codigo_barras) === String(codigo));

                if (producto) {
                    agregarProductoDesdeBusqueda(producto);
                } else {
                    Swal.fire({ toast:true, position:'top-end', icon:'error', title:'Producto no encontrado', showConfirmButton:false, timer:2000 });
                }
                limpiarBuscador();
                return;
            }

            if (indexSeleccionado >= 0 && resultadosActuales[indexSeleccionado]) {
                agregarProductoDesdeBusqueda(resultadosActuales[indexSeleccionado]);
                limpiarBuscador();
            }
        }
    });

    function limpiarBuscador() {
        document.getElementById('buscar_producto').value = '';
        document.getElementById('resultados').innerHTML = '';
        indexSeleccionado = -1;
    }

    document.addEventListener('click', function(e) {
        if (e.target.closest('.resultado-item')) {
            e.preventDefault();
            let item = e.target.closest('.resultado-item');
            let index = item.getAttribute('data-index');
            agregarProductoDesdeBusqueda(resultadosActuales[index]);
        }
        if (!e.target.closest('#buscar_producto') && !e.target.closest('#resultados')) {
            document.getElementById('resultados').innerHTML = '';
        }
    });

    function actualizarSeleccion(items) {
        items.forEach(item => item.classList.remove('active'));
        if (items[indexSeleccionado]) {
            items[indexSeleccionado].classList.add('active');
            items[indexSeleccionado].scrollIntoView({ block: 'nearest' });
        }
    }

    function renderTabla() {
        let tbody = document.querySelector('#tabla-productos tbody');
        let inputs = document.getElementById('inputs-hidden');
        let divVacio = document.getElementById('carrito-vacio');

        tbody.innerHTML = '';
        inputs.innerHTML = '';

        let total = 0;
        let hayError = false;

        if(productos.length === 0) {
            divVacio.classList.remove('d-none');
        } else {
            divVacio.classList.add('d-none');
        }

        productos.forEach((p, index) => {
            let cantidad = parseFloat(p.cantidad) || 0;
            if (cantidad <= 0) hayError = true;

            let subtotal = p.precio * cantidad;
            total += subtotal;

            let stockMsg = p.stock <= 0 ? '<span class="text-danger fw-bold"><i class="fas fa-times"></i> SIN STOCK</span>' : `<span class="text-muted">Stock: ${p.stock} ${p.tipo === 'peso' ? 'Kg' : 'Und'}</span>`;
            let txtPrecio = p.tipo === 'peso' ? `Gs ${formatoGs.format(p.precio)} <small class="text-muted">/Kg</small>` : `Gs ${formatoGs.format(p.precio)}`;

            tbody.innerHTML += `
                <tr>
                    <td class="px-3">
                        <div class="fw-bold text-dark">${p.nombre}</div>
                        <small>${stockMsg}</small>
                    </td>

                    <td class="text-center">
                        <input type="number" step="${p.tipo === 'peso' ? '0.001' : '1'}" min="${p.tipo === 'peso' ? '0.001' : '1'}"
                            value="${p.cantidad}" class="form-control mx-auto input-cantidad-tabla shadow-sm ${cantidad <= 0 || cantidad > p.stock ? 'is-invalid border-danger' : 'border-secondary-subtle'}"
                            onchange="cambiarCantidad(${index}, this.value)">
                    </td>

                    <td class="text-end text-muted">${txtPrecio}</td>
                    
                    <td class="text-end fw-bold text-dark fs-6">Gs ${formatoGs.format(subtotal)}</td>

                    <td class="text-center">
                        <button type="button" class="btn btn-outline-danger btn-sm shadow-sm" onclick="eliminarProducto(${index})" title="Quitar">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td>
                </tr>
            `;

            inputs.innerHTML += `
                <input type="hidden" name="productos[]" value="${p.id}">
                <input type="hidden" name="cantidades[]" value="${cantidad}">
                <input type="hidden" name="precios[]" value="${p.precio}">
            `;
        });

        // Sumar Delivery
        let costoDelivery = parseFloat(document.getElementById('costo_delivery').value) || 0;
        let totalFinal = parseFloat(total.toFixed(3)) + costoDelivery; 

        // Actualizar visual y oculto
        document.getElementById('total_vista').innerText = formatoGs.format(totalFinal);
        document.getElementById('total').value = totalFinal;

        // Validar Guardado
        let btnGuardar = document.getElementById('btn-guardar');
        if (productos.length === 0 || totalFinal <= 0 || hayError) {
            btnGuardar.disabled = true;
        } else {
            btnGuardar.disabled = false;
        }
    }

    function agregarProductoDesdeBusqueda(producto) {
        let cantidadInput = document.getElementById('cantidad_scan').value;
        let cantidad = parseFloat(cantidadInput) || 1;
        let existente = productos.find(p => p.id == producto.id);

        if (existente) {
            if (existente.cantidad + cantidad > producto.stock) {
                Swal.fire({ toast:true, position:'top-end', icon:'warning', title:'Stock insuficiente', showConfirmButton:false, timer:2000 });
                return;
            }
            existente.cantidad += cantidad;
        } else {
            if (producto.stock <= 0) {
                Swal.fire({ toast:true, position:'top-end', icon:'error', title:'Producto Agotado', showConfirmButton:false, timer:2000 });
                return;
            }
            productos.push({
                id: producto.id,
                nombre: producto.nombre,
                precio: parseFloat(producto.precio),
                cantidad: cantidad,
                tipo: producto.tipo,
                stock: parseFloat(producto.stock)
            });
        }

        renderTabla();
        limpiarBuscador();

        document.getElementById('cantidad_scan').value = 1;
        document.getElementById('buscar_producto').value = '';
        document.getElementById('resultados').innerHTML = '';
        document.getElementById('buscar_producto').focus(); // Vuelve el foco al buscador
        indexSeleccionado = -1;
    }

    function cambiarCantidad(index, valor) {
        let producto = productos[index];
        let cantidad = parseFloat(valor) || 0;

        if (producto.stock <= 0) {
            Swal.fire("Agotado", "Este producto no tiene stock.", "error");
            return;
        }
        if (cantidad <= 0) {
            productos[index].cantidad = producto.tipo === 'peso' ? 0.001 : 1;
        } else if (cantidad > producto.stock) {
            Swal.fire("Atención", "Stock insuficiente, ajustado al máximo disponible.", "warning");
            productos[index].cantidad = producto.stock;
        } else {
            productos[index].cantidad = cantidad;
        }
        renderTabla();
    }

    function eliminarProducto(index) {
        productos.splice(index, 1);
        renderTabla();
    }

    // LÓGICA DELIVERY
    const chkDelivery = document.getElementById('con_delivery');
    const divCostoDelivery = document.getElementById('div_costo_delivery');
    const inputCostoDelivery = document.getElementById('costo_delivery');

    chkDelivery.addEventListener('change', function() {
        if (this.checked) {
            divCostoDelivery.classList.remove('d-none');
            inputCostoDelivery.value = ''; 
            inputCostoDelivery.focus();
        } else {
            divCostoDelivery.classList.add('d-none');
            inputCostoDelivery.value = 0; 
        }
        renderTabla();
    });

    inputCostoDelivery.addEventListener('input', function() {
        renderTabla();
    });

    // Iniciar con tabla vacía renderizada
    renderTabla();
</script>
@endpush