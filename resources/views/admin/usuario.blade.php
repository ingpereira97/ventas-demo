@extends('layouts.app')

@section('title', 'Gestión de Usuarios')

@section('content')
<div class="container-fluid" style="max-width: 1100px;">

    <!-- ENCABEZADO -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-users-cog text-primary me-2"></i> Gestión de Usuarios
        </h1>
        
        <!-- Botón para crear nuevo usuario (Asegúrate de tener esta ruta creada) -->
        <a href="{{ route('usuarios.create') }}" class="btn btn-primary shadow-sm fw-bold">
            <i class="fas fa-user-plus me-1"></i> Nuevo Usuario
        </a>
    </div>

    <!-- TARJETA PRINCIPAL -->
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body p-4">
            
            <div class="table-responsive">
                <table id="tabla-usuarios" class="table table-hover align-middle border w-100">
                    <thead class="table-light">
                        <tr>
                            <th>Usuario</th>
                            <th>Correo Electrónico</th>
                            <th class="text-center">Nivel de Acceso (Rol)</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>

                            <!-- USUARIO Y AVATAR -->
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-gradient text-white rounded-circle d-flex justify-content-center align-items-center me-3 shadow-sm"
                                         style="width: 42px; height: 42px; font-size: 1.2rem; font-weight: bold;">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <strong class="text-dark d-block" style="font-size: 1.05rem;">{{ $user->name }}</strong>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary border mt-1" style="font-size: 0.7rem;">
                                            ID: {{ $user->id }}
                                        </span>
                                    </div>
                                </div>
                            </td>

                            <!-- EMAIL -->
                            <td class="text-muted fw-semibold">
                                <i class="far fa-envelope me-1 opacity-75"></i> {{ $user->email }}
                            </td>

                            <!-- CAMBIAR ROL (BOTONES AGRUPADOS) -->
                            <td class="text-center">
                                <div class="btn-group shadow-sm" role="group">
                                    @foreach($roles as $role)
                                        <form action="{{ route('usuarios.updateRole', $user->id) }}" method="POST" class="m-0 p-0" style="display:inline;">
                                            @csrf
                                            <input type="hidden" name="role" value="{{ $role->name }}">
                                            
                                            <!-- Si ya tiene el rol, el botón se ve oscuro y no se puede clickear -->
                                            <button type="button"
                                                class="btn btn-sm fw-bold {{ $user->hasRole($role->name) ? 'btn-dark' : 'btn-outline-secondary' }}"
                                                onclick="confirmarCambioBoton(this)"
                                                style="{{ $user->hasRole($role->name) ? 'pointer-events: none;' : '' }}"
                                                title="{{ $user->hasRole($role->name) ? 'Rol actual' : 'Cambiar a ' . ucfirst($role->name) }}">
                                                {{ ucfirst($role->name) }}
                                            </button>
                                        </form>
                                    @endforeach
                                </div>
                            </td>

                            <!-- ACCIONES -->
                            <td class="text-center">
                                <div class="btn-group shadow-sm">
                                    <!-- Editar -->
                                    <a href="{{ route('usuarios.edit', $user->id) }}" class="btn btn-info btn-sm text-white" title="Editar Usuario">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <!-- Eliminar (Con bloqueo de seguridad) -->
                                    @if(auth()->id() !== $user->id)
                                        <form action="{{ route('usuarios.destroy', $user->id) }}" method="POST" style="display:inline;" class="m-0 p-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-danger btn-sm" onclick="confirmarEliminar(this)" title="Eliminar Usuario">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    @else
                                        <!-- Botón bloqueado para no eliminarse a sí mismo -->
                                        <button type="button" class="btn btn-secondary btn-sm opacity-50" disabled title="No puedes eliminar tu propio usuario">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>

                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')

    <!-- TOASTS DE SWEETALERT (Éxito y Error) -->
    @if(session('success'))
        <script>
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
        </script>
    @endif

    @if(session('error'))
        <script>
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'error',
            title: "{{ session('error') }}",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
        </script>
    @endif

    <script>
    // Inicializar DataTables
    $(document).ready(function () {
        $('#tabla-usuarios').DataTable({
            pageLength: 10,
            language: {
                decimal: ",",
                thousands: ".",
                lengthMenu: "Mostrar _MENU_ usuarios",
                zeroRecords: "No se encontraron usuarios",
                info: "Mostrando _START_ a _END_ de _TOTAL_ usuarios",
                infoEmpty: "Sin registros",
                infoFiltered: "(filtrado de _MAX_ totales)",
                search: "🔍 Buscar:",
                paginate: {
                    first: "Primero",
                    last: "Último",
                    next: "Siguiente",
                    previous: "Anterior"
                }
            },
            columnDefs: [
                { orderable: false, targets: [2, 3] } // Desactiva el ordenamiento en las columnas de Rol y Acciones
            ]
        });
    });

    // Confirmación de Cambio de Rol
    function confirmarCambioBoton(btn) {
        let form = btn.closest('form');
        Swal.fire({
            title: '¿Modificar permisos?',
            text: "El usuario tendrá acceso a nuevas funciones.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#212529',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fas fa-check me-1"></i> Sí, cambiar rol',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    }

    // Confirmación de Eliminación
    function confirmarEliminar(btn) {
        let form = btn.closest('form');
        Swal.fire({
            title: '¿Eliminar usuario?',
            text: "Esta persona perderá el acceso al sistema para siempre.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fas fa-trash-alt me-1"></i> Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    }
    </script>
@endpush