@extends('layouts.app')

@section('title', 'Nueva Compra')

@section('content')

<!-- Cargar estilos de Select2 y su tema para Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

<div class="container-fluid" style="max-width: 1200px;">
    
    <!-- ENCABEZADO -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-cart-plus text-primary me-2"></i> Registrar Nueva Compra
        </h1>
        <a href="{{ route('compras.index') }}" class="btn btn-secondary shadow-sm fw-bold">
            <i class="fas fa-arrow-left me-1"></i> Volver
        </a>
    </div>

    <!-- ALERTAS -->
    @if(session('error'))
        <div class="alert alert-danger shadow-sm border-0"><i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger shadow-sm border-0">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('compras.store') }}" method="POST" id="form-compra">
        @csrf

        <div class="row">
            
            <!-- SECCIÓN 1: DATOS DEL COMPROBANTE -->
            <div class="col-xl-4 col-lg-5 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-light border-0 py-3">
                        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-file-invoice me-1"></i> Datos de la Factura</h6>
                    </div>
                    <div class="card-body">
                        
                        <!-- Fecha de Compra -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Fecha de la Compra</label>
                            <input type="date" name="fecha_compra" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>

                        <!-- Número de Comprobante -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">N° Comprobante / Factura</label>
                            <input type="text" name="nro_comprobante" class="form-control" placeholder="001-001-0001234" required>
                        </div>

                        <!-- Proveedor -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Proveedor</label>
                            <select name="proveedor_id" class="form-select" required>
                                <option value="">Seleccione Proveedor...</option>
                                @foreach($proveedores as $proveedor)
                                    <option value="{{ $proveedor->id }}">{{ $proveedor->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Método de pago -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Método de Pago</label>
                            <select name="metodo_pago" class="form-select" required>
                                <option value="efectivo">Efectivo</option>
                                <option value="transferencia">Transferencia</option>
                                <option value="credito">Crédito</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECCIÓN 2: DETALLE DE PRODUCTOS -->
            <div class="col-xl-8 col-lg-7 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-light border-0 py-3">
                        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-box-open me-1"></i> Agregar Productos</h6>
                    </div>
                    
                    <div class="card-body bg-white pb-0">
                        <!-- Buscador y Agregador -->
                        <div class="row g-2 mb-4 align-items-end p-3 bg-light rounded border">
                            <div class="col-md-5">
                                <label class="form-label fw-bold small text-muted">Producto</label>
                                <select id="producto" class="form-select">
                                    <option value="">Buscar producto...</option>
                                    @foreach($productos as $producto)
                                        <option value="{{ $producto->id }}" data-tipo="{{ $producto->tipo }}">
                                            {{ $producto->codigo_barras ? '['.$producto->codigo_barras.'] ' : '' }}{{ $producto->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2">
                                <label class="form-label fw-bold small text-muted">Cantidad</label>
                                <input type="number" step="any" id="cantidad" class="form-control" placeholder="0">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-bold small text-muted">Costo Unitario</label>
                                <input type="number" step="any" id="precio" class="form-control" placeholder="0">
                            </div>

                            <div class="col-md-2">
                                <button type="button" class="btn btn-success w-100 fw-bold shadow-sm" onclick="agregarProducto()">
                                    <i class="fas fa-plus"></i> Añadir
                                </button>
                            </div>
                        </div>

                        <!-- Tabla de Detalles -->
                        <div class="table-responsive">
                            <table class="table table-hover align-middle border-bottom" id="tablaProductos">
                                <thead class="table-light">
                                    <tr>
                                        <th>Producto</th>
                                        <th class="text-center">Cantidad</th>
                                        <th class="text-end">Precio Compra</th>
                                        <th class="text-end">Subtotal</th>
                                        <th class="text-center" width="50"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Aquí caen los productos via JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- TOTAL Y GUARDAR -->
                    <div class="card-footer bg-white border-0 py-4">
                        <div class="row align-items-center">
                            <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                                <span class="text-muted fw-bold text-uppercase">Total Factura:</span><br>
                                <span class="fs-1 fw-bold text-danger leading-none">Gs <span id="total_vista">0</span></span>
                                <input type="hidden" name="total" id="total_input" value="0">
                            </div>
                            <div class="col-md-6 text-end">
                                <button type="submit" class="btn btn-primary btn-lg shadow fw-bold px-5 py-3 w-100" id="btn_guardar">
                                    <i class="fas fa-save me-2"></i> REGISTRAR COMPRA
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>

@endsection

@section('scripts')

<!-- Cargar JS de Select2 -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        // 1. Convertir el select normal en un buscador inteligente
        $('#producto').select2({
            theme: 'bootstrap-5',
            placeholder: '🔍 Escriba nombre o escanee código...',
            allowClear: true,
            width: '100%',
            language: {
                noResults: function() {
                    return "No se encontró el producto";
                }
            }
        });

        // 2. MAGIA EXTRA: Cuando seleccionas un producto (o lo escaneas), 
        // el cursor salta automáticamente al campo "Cantidad"
        $('#producto').on('select2:select', function (e) {
            $('#cantidad').focus();
        });
    });

    // --- AQUÍ EMPIEZA TU CÓDIGO ANTERIOR ---
    let contador = 0;
    let total = 0;

    // Formateador de guaraníes
    const formatoGs = new Intl.NumberFormat('es-PY', { minimumFractionDigits: 0, maximumFractionDigits: 2 });

    function agregarProducto() {
        let productoSelect = document.getElementById('producto');
        
        if (productoSelect.selectedIndex === 0 || productoSelect.value === "") {
            Swal.fire("Atención", "Debe seleccionar un producto de la lista", "warning");
            return;
        }

        let option = productoSelect.options[productoSelect.selectedIndex];
        let productoId = option.value;
        
        let existe = document.querySelector(`input.producto_id_hidden[value="${productoId}"]`);
        if (existe) {
            Swal.fire("Atención", "Este producto ya fue agregado a la lista", "warning");
            return;
        }

        let productoTexto = option.text;
        let tipo = option.getAttribute('data-tipo');

        let cantidad = parseFloat(document.getElementById('cantidad').value) || 0;
        let precio = parseFloat(document.getElementById('precio').value) || 0;

        if (cantidad <= 0 || precio <= 0) {
            Swal.fire("Error", "La cantidad y el precio deben ser mayores a cero", "error");
            return;
        }

        if (tipo === 'unidad') {
            cantidad = Math.floor(cantidad);
        }

        let subtotal = cantidad * precio;
        total += subtotal;

        let unidadTexto = (tipo === 'peso') ? 'Kg' : 'Und';

        let fila = `
            <tr id="fila${contador}">
                <td class="fw-bold">${productoTexto}
                    <input type="hidden" name="productos[${contador}][producto_id]" value="${productoId}" class="producto_id_hidden">
                </td>

                <td class="text-center">
                    <span class="badge bg-secondary px-2 py-1 fs-6">${cantidad} ${unidadTexto}</span>
                    <input type="hidden" name="productos[${contador}][cantidad]" value="${cantidad}">
                </td>

                <td class="text-end text-muted">
                    Gs ${formatoGs.format(precio)}
                    <input type="hidden" name="productos[${contador}][precio]" value="${precio}">
                </td>

                <td class="text-end fw-bold text-dark fs-5">
                    Gs ${formatoGs.format(subtotal)}
                </td>

                <td class="text-center">
                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="eliminar(${contador}, ${subtotal})" title="Quitar">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </td>
            </tr>
        `;

        document.querySelector('#tablaProductos tbody').insertAdjacentHTML('beforeend', fila);

        actualizarTotal();

        // Limpiar campos después de agregar (Incluyendo limpiar Select2)
        document.getElementById('cantidad').value = '';
        document.getElementById('precio').value = '';
        $('#producto').val('').trigger('change'); // Limpia visualmente el Select2
        
        contador++;
    }

    function eliminar(index, subtotal) {
        document.getElementById('fila' + index).remove();
        total -= subtotal;
        if (total < 0) total = 0;
        actualizarTotal();
    }

    function actualizarTotal() {
        document.getElementById('total_vista').innerText = formatoGs.format(total);
        document.getElementById('total_input').value = total;
    }

    // Validación antes de enviar el formulario
    document.getElementById('form-compra').addEventListener('submit', function(e) {
        if(total === 0) {
            e.preventDefault();
            Swal.fire("Error", "Debes agregar al menos un producto a la compra", "error");
        }
    });

</script>
@endsection