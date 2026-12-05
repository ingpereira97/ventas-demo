@extends('layouts.app')

@section('title', 'Nuevo Producto')

@section('content')
<div class="container px-4 mx-auto" style="max-width: 1000px;">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Crear nuevo producto</h3>
        </div>

        <form method="POST" action="{{ route('productos.store') }}">
            @csrf
            <div class="card-body">
                
                <!-- CÓDIGO DE BARRAS CON VALIDACIÓN EN VIVO -->
                <div class="form-group">
                    <label for="codigo_barras">Codigo de Barras</label>
                    <input type="text" id="codigo_barras" class="form-control" name="codigo_barras" 
                           placeholder="Escanear producto..." value="{{ old('codigo_barras') }}">
                    <!-- Aquí aparecerá el mensaje de si existe o no -->
                    <div id="feedback_codigo" class="mt-1"></div>
                </div>
                
                <div class="form-group">
                    <label for="nombre">Nombre</label>
                    <input type="text" class="form-control" name="nombre" value="{{ old('nombre') }}" required>
                </div>

                <div class="form-group">
                    <label for="descripcion">Descripción</label>
                    <textarea class="form-control" name="descripcion" rows="3">{{ old('descripcion') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="tipo">Tipo de producto</label>
                    <select name="tipo" id="tipo" class="form-control" required>
                        <option value="unidad" {{ old('tipo') == 'unidad' ? 'selected' : '' }}>Por unidad</option>
                        <option value="peso" {{ old('tipo') == 'peso' ? 'selected' : '' }}>Por kilo (Kg)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="precio">Precio</label>
                    <input type="number" step="any" id="precio_input" class="form-control" name="precio" 
                           value="{{ old('precio') }}" required>
                    
                    <div class="mt-1 d-flex justify-content-between">
                        <small class="text-muted fw-bold">
                            Vista previa: <span id="lbl_precio_vista" class="text-primary" style="font-size: 1.1rem;">Gs 0</span>
                        </small>
                    </div>
                </div>

                <div class="form-group">
                    <label for="stock">
                        Stock <span id="unidad_texto">(Unidades)</span>
                    </label>
                    <input type="number" step="any" class="form-control" name="stock" value="{{ old('stock') }}" required>
                </div>

            </div>

            <div class="card-footer text-right">
                <a href="{{ route('productos.index') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" id="btn_guardar" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<script>
    // --------------------------------------------------------
    // 1. TEXTO DE UNIDADES Y FORMATO DE PRECIO (Lo que ya teníamos)
    // --------------------------------------------------------
    const tipoSelect = document.getElementById('tipo');
    const unidadTexto = document.getElementById('unidad_texto');
    const precioInput = document.getElementById('precio_input');
    const lblPrecioVista = document.getElementById('lbl_precio_vista');

    tipoSelect.addEventListener('change', function () {
        unidadTexto.innerText = (this.value === 'peso') ? '(Kg)' : '(Unidades)';
    });

    const formatoGs = new Intl.NumberFormat('es-PY', { minimumFractionDigits: 0, maximumFractionDigits: 2 });

    precioInput.addEventListener('input', function () {
        const valor = parseFloat(this.value) || 0;
        lblPrecioVista.textContent = 'Gs ' + formatoGs.format(valor);
    });

    // Si la página recarga por error, formatear el precio que ya estaba escrito
    if(precioInput.value) {
        precioInput.dispatchEvent(new Event('input'));
    }

    // --------------------------------------------------------
    // 2. NUEVO: VALIDACIÓN DE CÓDIGO DE BARRAS EN TIEMPO REAL
    // --------------------------------------------------------
    const codigoInput = document.getElementById('codigo_barras');
    const feedbackCodigo = document.getElementById('feedback_codigo');
    const btnGuardar = document.getElementById('btn_guardar');
    let timeoutId = null;

    codigoInput.addEventListener('input', function () {
        // Borramos el temporizador anterior
        clearTimeout(timeoutId);
        
        const codigo = this.value.trim();

        // Si está vacío, limpiamos el mensaje
        if (codigo.length === 0) {
            feedbackCodigo.innerHTML = '';
            btnGuardar.disabled = false;
            codigoInput.classList.remove('is-invalid', 'is-valid');
            return;
        }

        // Esperamos medio segundo después de que deja de teclear/escanear para consultar la base de datos
        timeoutId = setTimeout(() => {
            fetch(`/productos/check-barcode?codigo=${codigo}`)
                .then(response => response.json())
                .then(data => {
                    if (data.existe) {
                        // Si existe: Mostrar en rojo y bloquear botón
                        feedbackCodigo.innerHTML = '<span class="text-danger fw-bold"><i class="fas fa-exclamation-triangle"></i> Este código de barras ya está registrado.</span>';
                        codigoInput.classList.add('is-invalid');
                        codigoInput.classList.remove('is-valid');
                        btnGuardar.disabled = true; 
                    } else {
                        // Si NO existe: Mostrar en verde y liberar botón
                        feedbackCodigo.innerHTML = '<span class="text-success fw-bold"><i class="fas fa-check-circle"></i> Código disponible.</span>';
                        codigoInput.classList.remove('is-invalid');
                        codigoInput.classList.add('is-valid');
                        btnGuardar.disabled = false;
                    }
                })
                .catch(error => console.error('Error verificando código:', error));
        }, 300); // 300ms de retraso
    });
</script>

@endsection