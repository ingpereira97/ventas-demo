@extends('layouts.app')

@section('title', 'Editar Usuario')

@section('content')
<div class="container-fluid" style="max-width: 850px;">

    <!-- ENCABEZADO -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-user-edit text-primary me-2"></i> Editar Perfil de Usuario
        </h1>
        <a href="{{ route('usuarios.index') }}" class="btn btn-secondary shadow-sm fw-bold">
            <i class="fas fa-arrow-left me-1"></i> Volver a la Lista
        </a>
    </div>

    <!-- TARJETA DEL FORMULARIO -->
    <div class="card shadow-sm border-0 rounded-3 border-top border-primary border-4">
        <div class="card-body p-4 p-md-5">

            <form action="{{ route('usuarios.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- SECCIÓN 1: DATOS PERSONALES -->
                <h5 class="fw-bold text-dark mb-4"><i class="fas fa-id-card text-muted me-2"></i> Información Personal</h5>
                <div class="row g-4 mb-4">
                    
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-muted small">Nombre Completo</label>
                        <div class="input-group shadow-sm rounded-3">
                            <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-muted"></i></span>
                            <input type="text" name="name" class="form-control border-start-0 @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                        </div>
                        @error('name') <small class="text-danger fw-bold mt-1">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold text-muted small">Correo Electrónico</label>
                        <div class="input-group shadow-sm rounded-3">
                            <span class="input-group-text bg-light border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                            <input type="email" name="email" class="form-control border-start-0 @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                        </div>
                        @error('email') <small class="text-danger fw-bold mt-1">{{ $message }}</small> @enderror
                    </div>

                </div>

                <hr class="text-muted opacity-25 my-4">

                <!-- SECCIÓN 2: SEGURIDAD (CONTRASEÑA) -->
                <div class="d-flex align-items-center mb-3">
                    <h5 class="fw-bold text-dark mb-0"><i class="fas fa-lock text-muted me-2"></i> Seguridad de la Cuenta</h5>
                </div>
                
                <div class="alert alert-info bg-info bg-opacity-10 border-info border-opacity-25 d-flex align-items-center p-3 mb-4 rounded-3 shadow-sm">
                    <i class="fas fa-info-circle text-info fa-2x me-3"></i>
                    <p class="mb-0 small text-dark"><strong>¿No quieres cambiar la contraseña?</strong><br>Simplemente deja estos dos campos en blanco y la contraseña actual seguirá funcionando.</p>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-muted small">Nueva Contraseña</label>
                        <div class="input-group shadow-sm rounded-3 has-validation">
                            <input type="password" name="password" id="password" class="form-control border-end-0 @error('password') is-invalid @enderror" placeholder="••••••••">
                            <button class="btn btn-outline-secondary bg-white border-start-0 toggle-password @error('password') border-danger @enderror" type="button" data-target="#password">
                                <i class="fas fa-eye text-muted"></i>
                            </button>
                            @error('password') 
                                <div class="invalid-feedback fw-bold">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold text-muted small">Confirmar Nueva Contraseña</label>
                        <div class="input-group shadow-sm rounded-3">
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control border-end-0" placeholder="••••••••">
                            <button class="btn btn-outline-secondary bg-white border-start-0 toggle-password" type="button" data-target="#password_confirmation">
                                <i class="fas fa-eye text-muted"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <hr class="text-muted opacity-25 my-4">

                <!-- SECCIÓN 3: PERMISOS -->
                <h5 class="fw-bold text-dark mb-4"><i class="fas fa-user-shield text-muted me-2"></i> Permisos del Sistema</h5>
                <div class="row mb-5">
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-muted small">Rol asignado</label>
                        <select name="role" class="form-select shadow-sm border-secondary fw-bold text-primary">
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                                    {{ ucfirst($role->name) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- BOTÓN DE GUARDADO -->
                <div class="d-flex justify-content-end pt-3 mt-4 border-top">
                    <button type="submit" class="btn btn-primary btn-lg fw-bold shadow-sm rounded-pill px-5">
                        <i class="fas fa-save me-2"></i> Guardar Cambios
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Seleccionamos todos los botones que tengan la clase 'toggle-password'
    const toggleButtons = document.querySelectorAll('.toggle-password');

    toggleButtons.forEach(button => {
        button.addEventListener('click', function () {
            // Obtenemos a qué input (id) afecta este botón
            const targetId = this.getAttribute('data-target');
            const input = document.querySelector(targetId);
            const icon = this.querySelector('i');

            // Si es tipo contraseña, lo cambiamos a texto y cambiamos el ícono
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash'); // Ojito tachado
                icon.classList.remove('text-muted');
                icon.classList.add('text-primary'); // Lo pintamos de azul para indicar que está activo
            } else {
                // Si ya era texto, lo volvemos a ocultar
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
                icon.classList.remove('text-primary');
                icon.classList.add('text-muted');
            }
        });
    });
});
</script>
@endpush