@extends('adminlte::page')

@section('content_header')
    <h1><b>Usuarios / Ver Usuario</b></h1>
    <hr>
@stop

@section('content')
    <div class="row">
        <div class="col-md-6">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Detalles del Usuario</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label><strong>ID del Usuario:</strong></label>
                                <p>{{ $usuario->id }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label><strong>Rol:</strong></label>
                                <p>
                                    @if($usuario->roles->isNotEmpty())
                                        @foreach($usuario->roles as $rol)
                                            <span class="badge badge-primary">{{ $rol->name }}</span>
                                        @endforeach
                                    @else
                                        <span class="badge badge-secondary">Sin rol asignado</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label><strong>Nombre del Usuario:</strong></label>
                                <p>{{ $usuario->name }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label><strong>Email:</strong></label>
                                <p>{{ $usuario->email }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label><strong>Teléfono:</strong></label>
                                <p>{{ $usuario->telefono ?? 'No registrado' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label><strong>Fecha de Creación:</strong></label>
                                <p>{{ $usuario->created_at->format('d/m/Y H:i:s') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label><strong>Última Actualización:</strong></label>
                                <p>{{ $usuario->updated_at->format('d/m/Y H:i:s') }}</p>
                            </div>
                        </div>
                    </div>

                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <a href="{{ route('admin.usuarios.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Volver al listado
                            </a>
                            <a href="{{ route('admin.usuarios.edit', $usuario->id) }}" class="btn btn-success">
                                <i class="fas fa-edit"></i> Editar
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    <style>
        .form-group label {
            color: #495057;
            font-weight: 600;
        }
        
        .form-group p {
            margin-bottom: 0;
            padding: 8px 0;
            border-bottom: 1px solid #e9ecef;
        }
        
        .badge {
            font-size: 0.9em;
        }
    </style>
@stop