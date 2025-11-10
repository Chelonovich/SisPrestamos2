@extends('adminlte::page')

@section('content_header')
    <h1><b>Reportes de Préstamos</b></h1>
    <hr>
@stop

@section('content')
    <div class="row">
        {{-- Opción A: Préstamos Pendientes (Blanco con Borde Rojo) --}}
        <div class="col-md-6 col-lg-4">
            {{-- Clases modificadas: 'bg-danger' por 'bg-white', 'border border-danger' y 'shadow-lg' para la sombra --}}
            <div class="info-box bg-white border border-danger shadow-lg">
                {{-- Color del ícono cambiado a rojo para destacar --}}
                <span class="info-box-icon text-danger"><i class="fas fa-exclamation-triangle"></i></span>
                <div class="info-box-content text-dark">
                    <span class="info-box-text">Préstamos Pendientes</span>
                    <span class="info-box-number">Equipos no devueltos</span>
                    {{-- El botón se mantiene con color de contorno rojo para consistencia --}}
                    <a href="{{ route('admin.reportes.pendientes') }}" class="btn btn-sm btn-outline-danger mt-1">Generar Reporte</a>
                </div>
            </div>
        </div>

        {{-- Opción B: Histórico Completo (Blanco con Borde Azul) --}}
        <div class="col-md-6 col-lg-4">
            {{-- Clases modificadas: 'bg-primary' por 'bg-white', 'border border-primary' y 'shadow-lg' para la sombra --}}
            <div class="info-box bg-white border border-primary shadow-lg">
                {{-- Color del ícono cambiado a azul para destacar --}}
                <span class="info-box-icon text-primary"><i class="fas fa-history"></i></span>
                <div class="info-box-content text-dark">
                    <span class="info-box-text">Histórico de Préstamos</span>
                    <span class="info-box-number">Todos los registros (Activos/Devueltos)</span>
                    {{-- El botón se mantiene con color de contorno azul para consistencia --}}
                    <a href="{{ route('admin.reportes.historico') }}" class="btn btn-sm btn-outline-primary mt-1">Generar Reporte</a>
                </div>
            </div>
        </div>

        <div class="col-md-12"><hr></div>
        
        {{-- Opción D: Filtro por Usuario/Equipo (Se mantiene igual) --}}
        <div class="col-md-12">
            <div class="card card-outline card-info shadow-lg rounded-lg">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-filter"></i> Reporte Detallado por Filtros</h3>
                </div>
                <form action="{{ route('admin.reportes.filtrar') }}" method="POST">
                    @csrf 
                    <div class="card-body row">
                        <div class="form-group col-md-6">
                            <label for="user_id">Filtrar por Usuario:</label>
                            <select name="user_id" id="user_id" class="form-control select2">
                                <option value="all">-- Todos los Usuarios --</option>
                                @foreach($usuarios as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="equipo_id">Filtrar por Equipo:</label>
                            <select name="equipo_id" id="equipo_id" class="form-control select2">
                                <option value="all">-- Todos los Equipos --</option>
                                @foreach($equipos as $equipo)
                                    <option value="{{ $equipo->id }}">{{ $equipo->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-search"></i> Generar Reporte Filtrado
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop

@section('js')
    {{-- Inicializar Select2 --}}
    <script>
        $(document).ready(function() {
            $('.select2').select2({
                theme: 'bootstrap4'
            });
        });
    </script>
@stop