@extends('adminlte::page')

@section('content_header')
    <h1><b>Usuarios / Editar Usuario</b></h1>
    <hr>
@stop

@section('content')
    <div class="row">
        <div class="col-md-4">
            <div class="card card-success">
                <div class="card-header">
                  <h3 class="card-title">Actualizar los datos del usuario</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.usuarios.update', $usuario->id) }}" method="POST" autocomplete="off">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-12">
                                <!-- ROL -->
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="rol_id">Rol</label><b> (*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-user-check"></i></span>
                                                </div>
                                                <select name="rol_id" id="rol_id" class="form-control" required>
                                                    <option value="">Seleccione un rol</option>
                                                    @foreach($roles as $role)
                                                        <option value="{{ $role->name }}" 
                                                            {{ (old('rol_id') ?? $usuario->roles->first()->name ?? '') == $role->name ? 'selected' : '' }}>
                                                            {{ $role->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @error('rol_id')
                                            <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- NOMBRE -->
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="name">Nombre del Usuario</label><b> (*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                </div>
                                                <input type="text" class="form-control" 
                                                       value="{{ old('name', $usuario->name) }}" 
                                                       name="name" id="name" 
                                                       placeholder="Escriba aquí..." required>
                                            </div>
                                            @error('name')
                                            <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- EMAIL -->
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="email">Email</label><b> (*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                                </div>
                                                <input type="email" class="form-control" 
                                                       value="{{ old('email', $usuario->email) }}" 
                                                       name="email" id="email" 
                                                       placeholder="Escriba aquí..." required>
                                            </div>
                                            @error('email')
                                            <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- CONTRASEÑA -->
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="password">Nueva Contraseña</label>
                                            <small class="text-muted">(Dejar en blanco si no desea cambiarla)</small>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                                </div>
                                                <input type="password" class="form-control" 
                                                       name="password" id="password" 
                                                       placeholder="Nueva contraseña..." 
                                                       autocomplete="new-password">
                                            </div>
                                            @error('password')
                                            <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- REPETIR CONTRASEÑA -->
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="password_confirmation">Repetir Nueva Contraseña</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                                </div>
                                                <input type="password" class="form-control" 
                                                       name="password_confirmation" id="password_confirmation" 
                                                       placeholder="Repetir nueva contraseña..." 
                                                       autocomplete="new-password">
                                            </div>
                                            @error('password_confirmation')
                                            <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- TELÉFONO -->
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="telefono">Teléfono</label><b> (*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                                </div>
                                                <input type="tel" class="form-control" 
                                                       name="telefono" id="telefono" 
                                                       value="{{ old('telefono', $usuario->telefono) }}" 
                                                       placeholder="Ingrese el teléfono" required>
                                            </div>
                                            @error('telefono')
                                            <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save"></i> Actualizar
                                </button>
                                <a href="{{ route('admin.usuarios.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Cancelar
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    <style>
        .text-muted {
            font-size: 0.85em;
            font-style: italic;
        }
    </style>
@stop

@section('js')
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        // Notificaciones SweetAlert2 (Superior Derecha)
        @if(session('success'))
            Swal.fire({
                position: 'top-end',
                icon: 'success',
                title: '¡Éxito!',
                text: {!! json_encode(session('message') ?? session('success')) !!},
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                toast: true,
                background: '#ffffff',
                color: '#333',
                iconColor: '#28a745'
            });
        @endif

        @if(session('error'))
            Swal.fire({
                position: 'top-end',
                icon: 'error',
                title: '¡Error!',
                text: {!! json_encode(session('message') ?? session('error')) !!},
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true,
                toast: true,
                background: '#ffffff',
                color: '#333',
                iconColor: '#dc3545'
            });
        @endif

        // Validación del formulario antes del envío
        document.querySelector('form').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const passwordConfirmation = document.getElementById('password_confirmation').value;
            
            // Solo validar si se ingresó una nueva contraseña
            if (password || passwordConfirmation) {
                if (password !== passwordConfirmation) {
                    Swal.fire({
                        title: '¡Contraseñas no coinciden!',
                        text: 'Las contraseñas ingresadas no son iguales.',
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    });
                    e.preventDefault();
                    return false;
                }
                
                if (password.length < 8) {
                    Swal.fire({
                        title: '¡Contraseña muy corta!',
                        text: 'La contraseña debe tener al menos 8 caracteres.',
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    });
                    e.preventDefault();
                    return false;
                }
            }
        });
    </script>
@stop