@extends('adminlte::page')

@section('content_header')
    <h1><b>Registrar Nuevo Equipo</b></h1>
    <hr>
@stop

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card card-outline card-primary shadow-lg rounded-lg">
            <div class="card-header text-white rounded-t-lg" style="background-color: #007bff;">
                <h3 class="card-title">Formulario de Registro de Equipo</h3>
            </div>
            <form method="POST" action="{{ route('equipos.store') }}">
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
                        <label for="nombre">Nombre del Equipo</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Ej: Laptop HP, Proyector Epson" required>
                    </div>
                    <div class="form-group">
                        <label for="codigo_inventario">Código de Inventario</label>
                        <input type="text" class="form-control" id="codigo_inventario" name="codigo_inventario" placeholder="Ej: INV-001" required>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Guardar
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

@section('css')
<style>
    .card-outline.card-primary {
        border-top: 3px solid #007bff;
    }
</style>
@stop

@section('js')
<script>
    // Scripts adicionales si son necesarios
</script>
@stop