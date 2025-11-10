@extends('adminlte::page')

@section('content_header')
    <h1><b>Detalles del Equipo</b></h1>
    <hr>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-info shadow-lg rounded-lg">
            <div class="card-header text-white rounded-t-lg" style="background-color: #17a2b8;">
                <h3 class="card-title">Información del Equipo</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-hover">
                    <tbody>
                        <tr>
                            <th style="width: 200px;">Nombre</th>
                            <td>{{ $equipo->nombre }}</td>
                        </tr>
                        <tr>
                            <th>Código de Inventario</th>
                            <td>{{ $equipo->codigo_inventario }}</td>
                        </tr>
                        <tr>
                            <th>Estado</th>
                            <td>
                                @if($equipo->estado == 'disponible')
                                    <span class="badge badge-success">Disponible</span>
                                @elseif($equipo->estado == 'prestado')
                                    <span class="badge badge-warning">Prestado</span>
                                @else
                                    <span class="badge badge-secondary">{{ $equipo->estado }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Creado</th>
                            <td>{{ $equipo->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Última Actualización</th>
                            <td>{{ $equipo->updated_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                <a href="{{ route('equipos.index') }}" class="btn btn-default">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>
        </div>
    </div>
</div>
@stop