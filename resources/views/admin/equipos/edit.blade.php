@extends('adminlte::page')

@section('content_header')
    <h1><b>Editar Equipo</b></h1>
    <hr>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-warning shadow-lg rounded-lg">
            <div class="card-header text-white rounded-t-lg" style="background-color: #ffc107;">
                <h3 class="card-title" style="color: black;">Formulario de Edición de Equipo</h3>
            </div>
            <form method="POST" action="{{ route('equipos.update', $equipo->id) }}">
                @csrf
                @method('PUT')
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
                        <label for="nombre">Nombre del Equipo</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" value="{{ $equipo->nombre }}" required>
                    </div>
                    <div class="form-group">
                        <label for="codigo_inventario">Código de Inventario</label>
                        <input type="text" class="form-control" id="codigo_inventario" name="codigo_inventario" value="{{ $equipo->codigo_inventario }}" required>
                    </div>
                    <div class="form-group">
                        <label for="estado">Estado</label>
                        <select class="form-control" id="estado" name="estado" required>
                            <option value="disponible" {{ $equipo->estado == 'disponible' ? 'selected' : '' }}>Disponible</option>
                            <option value="prestado" {{ $equipo->estado == 'prestado' ? 'selected' : '' }}>Prestado</option>
                            <option value="mantenimiento" {{ $equipo->estado == 'mantenimiento' ? 'selected' : '' }}>Mantenimiento</option>
                        </select>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-warning" style="color:black;">
                        <i class="fas fa-sync-alt"></i> Actualizar
                    </button>
                    <a href="{{ route('equipos.index') }}" class="btn btn-default">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@stop