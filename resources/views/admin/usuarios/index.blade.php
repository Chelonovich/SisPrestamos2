@extends('adminlte::page')

@section('content_header')
    <h1 class="text-2xl font-bold">Listado de Usuarios</h1>
    <hr class="border-gray-300 my-2">
@stop

@section('content')
<div class="row">
    <div class="col-md-10 mx-auto">
        <div class="card card-outline card-info shadow-lg rounded-lg">
            <div class="card-header bg-secondary text-white rounded-t-lg">
                <h3 class="card-title text-xl font-semibold">Usuarios registrados</h3>
                <div class="card-tools">
                    <a href="{{route('admin.usuarios.create')}}" class="btn btn-light btn-sm shadow-sm">Crear Nuevo</a>
                </div>
            </div>
            <div class="card-body p-4">
                <table id="example1" class="table table-hover table-striped table-sm">
                    <thead>
                        <tr>
                            <th class="text-center">Nro</th>
                            <th class="text-center">Rol del Usuario</th>
                            <th>Nombre del Usuario</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                            <th class="text-center">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                        $contador = 1;
                        @endphp
                        @foreach($usuarios as $usuario)
                        <tr class="hover:bg-gray-100">
                            <td class="text-center">{{$contador++}}</td>
                            <td class="text-center">
                                @if($usuario->roles->isNotEmpty())
                                    @foreach($usuario->roles as $rol)
                                        <span class="badge badge-primary">{{$rol->name}}</span>
                                    @endforeach
                                @else
                                    <span class="badge badge-secondary">Sin rol asignado</span>
                                @endif
                            </td>
                            <td>{{$usuario->name}}</td> 
                            <td>{{$usuario->email}}</td> 
                            <td>{{$usuario->telefono ?? 'No registrado'}}</td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{route('admin.usuarios.show', $usuario->id)}}" 
                                       class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{route('admin.usuarios.edit', $usuario->id)}}" 
                                       class="btn btn-success btn-sm">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>
                                    <form action="{{route('admin.usuarios.destroy', $usuario->id)}}" 
                                          method="post" 
                                          onsubmit="preguntar{{$usuario->id}}(event)" 
                                          id="miFormulario{{$usuario->id}}" 
                                          style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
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
@stop

@section('css')
<style>
    /* Nuevos estilos para una apariencia moderna */
    .card-outline.card-info {
        border-top: 3px solid #17a2b8 !important;
    }

    .card-header.bg-primary {
        background-color: #007bff !important;
    }
    
    .btn.btn-light {
        color: #212529 !important;
        background-color: #f8f9fa !important;
        border-color: #f8f9fa !important;
    }
    
    .btn-group .btn {
        border-radius: 0 !important;
    }
    
    .btn-group .btn:first-child {
        border-top-left-radius: 0.25rem !important;
        border-bottom-left-radius: 0.25rem !important;
    }
    
    .btn-group .btn:last-child {
        border-top-right-radius: 0.25rem !important;
        border-bottom-right-radius: 0.25rem !important;
    }

    /* Estilos para los botones de la tabla de datos */
    #example1_wrapper .dt-buttons .btn {
        text-transform: uppercase;
        font-weight: 600;
        letter-spacing: 0.5px;
    }
    .badge.badge-primary {
        background-color: #007bff;
        color: white;
    }
</style>
@stop

@section('js')
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // ===== NOTIFICACIONES SWEETALERT2 (SUPERIOR DERECHA) =====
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

    @if(session('warning'))
        Swal.fire({
            position: 'top-end',
            icon: 'warning',
            title: '¡Advertencia!',
            text: {!! json_encode(session('message') ?? session('warning')) !!},
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true,
            toast: true,
            background: '#ffffff',
            color: '#333',
            iconColor: '#ffc107'
        });
    @endif

    @if(session('info'))
        Swal.fire({
            position: 'top-end',
            icon: 'info',
            title: 'Información',
            text: {!! json_encode(session('message') ?? session('info')) !!},
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            toast: true,
            background: '#ffffff',
            color: '#333',
            iconColor: '#17a2b8'
        });
    @endif

    // ===== CONFIGURACIÓN DE DATATABLE =====
    $(document).ready(function() {
        var table = $("#example1").DataTable({
            "pageLength": 10,
            "language": {
                "sProcessing": "Procesando...",
                "sLengthMenu": "Mostrar _MENU_ Usuarios",
                "sZeroRecords": "Sin resultados encontrados",
                "sEmptyTable": "Ningún dato disponible en esta tabla",
                "sInfo": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ Usuarios",
                "sInfoEmpty": "Mostrando registros del 0 al 0 de un total de 0 Usuarios",
                "sInfoFiltered": "(filtrado de un total de _MAX_ registros)",
                "sInfoPostFix": "",
                "sSearch": "Buscador:",
                "sUrl": "",
                "sInfoThousands": ",",
                "sLoadingRecords": "Cargando...",
                "oPaginate": {
                    "sFirst": "Primero",
                    "sLast": "Último",
                    "sNext": "Siguiente",
                    "sPrevious": "Anterior"
                },
                "oAria": {
                    "sSortAscending": ": Activar para ordenar la columna de manera ascendente",
                    "sSortDescending": ": Activar para ordenar la columna de manera descendente"
                },
                "buttons": {
                    "copy": "Copiar",
                    "csv": "CSV",
                    "excel": "Excel",
                    "pdf": "PDF",
                    "print": "Imprimir"
                }
            },
            "responsive": true,
            "lengthChange": true,
            "autoWidth": false,
            "dom": '<"row"<"col-md-6"lB><"col-md-6"f>><"row"<"col-sm-12"tr>><"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
            "buttons": [
                {
                    "extend": 'copy',
                    "text": '<i class="fas fa-copy"></i> COPIAR',
                    "className": 'btn btn-default'
                },
                {
                    "extend": 'pdf',
                    "text": '<i class="fas fa-file-pdf"></i> PDF',
                    "className": 'btn btn-danger'
                },
                {
                    "extend": 'csv',
                    "text": '<i class="fas fa-file-csv"></i> CSV',
                    "className": 'btn btn-info'
                },
                {
                    "extend": 'excel',
                    "text": '<i class="fas fa-file-excel"></i> EXCEL',
                    "className": 'btn btn-success'
                },
                {
                    "extend": 'print',
                    "text": '<i class="fas fa-print"></i> IMPRIMIR',
                    "className": 'btn btn-warning'
                }
            ]
        });
    });

    // ===== FUNCIÓN PARA CONFIRMAR ELIMINACIÓN =====
    @foreach($usuarios as $usuario)
    function preguntar{{$usuario->id}}(event) {
        event.preventDefault();
        Swal.fire({
            title: '¿Desea eliminar este registro?',
            text: 'Esta acción no se puede deshacer',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Eliminar',
            confirmButtonColor: '#a5161d',
            cancelButtonColor: '#6c757d',
            cancelButtonText: 'Cancelar',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Mostrar loading mientras se procesa
                Swal.fire({
                    title: 'Eliminando...',
                    text: 'Por favor espere',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    willOpen: () => {
                        Swal.showLoading();
                    }
                });
                document.getElementById('miFormulario{{$usuario->id}}').submit();
            }
        });
    }
    @endforeach
</script>
@stop