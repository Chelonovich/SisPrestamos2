@extends('adminlte::page')

@section('title', 'Crear Préstamo')

@section('content_header')
    <h1>Crear Nuevo Préstamo</h1>
@stop

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Formulario de Préstamo</h3>
                </div>
                <form method="POST" action="{{ route('prestamos.store') }}">
                    @csrf
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="form-group">
                            <label for="equipo_id">Equipo</label>
                            <select class="form-control" id="equipo_id" name="equipo_id" required>
                                <option value="">Seleccione un equipo</option>
                                @foreach($equipos as $equipo)
                                    <option value="{{ $equipo->id }}">{{ $equipo->nombre }} ({{ $equipo->codigo_inventario }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="usuario_id">Usuario</label>
                            <select class="form-control" id="usuario_id" name="usuario_id" required>
                                <option value="">Seleccione un usuario</option>
                                @foreach($usuarios as $usuario)
                                    <option value="{{ $usuario->id }}">{{ $usuario->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="fecha_devolucion_programada">Fecha y Hora de Devolución</label>
                            <input type="datetime-local" class="form-control" id="fecha_devolucion_programada" name="fecha_devolucion_programada" required>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Guardar Préstamo</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop

@section('js')
    <script>
        // Si necesitas algún script adicional, puedes agregarlo aquí
    </script>
@stop