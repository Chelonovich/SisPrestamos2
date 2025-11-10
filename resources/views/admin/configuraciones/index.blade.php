@extends('adminlte::page')

@section('content_header')
    <h1><b>Datos de la Configuracion</b></h1>
    <hr>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-success shadow-lg rounded-lg">
            <div class="card-header text-white rounded-t-lg" style="background-color: #40c471;">
                <h3 class="card-title">Configuraciones registradas</h3>

                <div class="card-tools">
                    <a href="{{url('/Admin/configuraciones/create')}}" class="btn btn-success">Crear Nuevo</a>
                    
                </div>
            </div>
            <div class="card-body">
                <table id="example1" class="table table-bordered table-hover table-striped table-sm">
                    <thead>
                        <tr>
                            <th style="text-align: center">Nro</th>
                            <th style="text-align: center">Nombre</th>
                            <th style="text-align: center">Descripción</th>
                            <th style="text-align: center">Teléfono</th>
                            <th style="text-align: center">Email</th>
                            <th style="text-align: center">Moneda</th>
                            <th style="text-align: center">Logo</th>
                            <th style="text-align: center">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                        $contador=1;
                        @endphp
                        @foreach($configuraciones as $configuracion)
                        <tr>
                            <td style="text-align: center">{{$contador++}}</td>
                            <td>{{$configuracion->nombre}}</td>
                            <td>{{$configuracion->descripcion}}</td>
                            <td style="text-align: center">{{$configuracion->telefono}}</td>
                            <td>{{$configuracion->email}}</td>
                            <td style="text-align: center">{{$configuracion->moneda}}</td>
                            <td style="text-align: center">
                                @if($configuracion->logo)
                                    <img src="{{ asset('storage/' . $configuracion->logo) }}" alt="Logo" width="50px" height="50px">
                                @else
                                    Sin Logo
                                @endif
                            </td>
                            <td style="text-align: center;">
    <div class="btn-group" role="group" aria-label="Basic example">
        <a href="{{url('/Admin/configuraciones/'.$configuracion->id)}}" style="border-radius: 4px 0px px 4px" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>
        <a href="{{url('/Admin/configuraciones/'.$configuracion->id.'/edit')}}" style="border-radius: 0px 0px 0px 0px" class="btn btn-success btn-sm"><i class="fas fa-pencil-alt"></i></a>
        
        <!-- FORMULARIO CORREGIDO -->
        <form action="{{url('/Admin/configuraciones/'.$configuracion->id)}}" 
              method="post" 
              onsubmit="preguntar{{$configuracion->id}}(event)" 
              id="miFormulario{{$configuracion->id}}" 
              style="display: inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm" style="border-radius: 0px 4px 4px 0px">
                <i class="fas fa-trash"></i>
            </button>
        </form>
    </div>
</td>

<!-- SCRIPT CORREGIDO -->
<script>
function preguntar{{$configuracion->id}}(event) {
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
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('miFormulario{{$configuracion->id}}').submit();
        }
    });
}
</script>
                            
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
    /* Estilos para el contenedor de los botones */
    #example1_wrapper .dt-buttons {
        background-color: transparent;
        box-shadow: none;
        border: none;
        display: flex;
        justify-content: flex-start; /* Alinea los botones a la izquierda */
        gap: 10px;
        margin-bottom: 15px;
        flex-wrap: wrap; /* Permite que los botones se ajusten en pantallas pequeñas */
    }

    /* Estilo general para los botones de la tabla */
    #example1_wrapper .btn {
        color: #fff !important; /* ⭐ FUERZA EL COLOR DE TEXTO A BLANCO ⭐ */
        border-radius: 4px;
        padding: 5px 15px;
        font-size: 14px;
        border: none !important; /* ⭐ FUERZA LA AUSENCIA DE BORDES ⭐ */
        /* Puede que necesites ajustar 'line-height' si el texto no se centra verticalmente */
        line-height: 1.5; /* Ajuste común para centrado vertical en botones de Bootstrap */
    }

    /* Colores específicos para cada tipo de botón, forzados con !important */
    .btn-danger { background-color: #dc3545 !important; border: none !important; }
    .btn-success { background-color: #28a745 !important; border: none !important; }
    .btn-info { background-color: #17a2b8 !important; border: none !important; }
    .btn-warning { background-color: #ffc107 !important; color: #212529 !important; border: none !important; } /* Texto oscuro para fondo claro */
    .btn-default { background-color: #444444ff !important; color: #212529 !important; border: none !important; } /* Texto oscuro para fondo claro */
</style>
@stop

@section('js')
<script>
    $(document).ready(function() {
        var table = $("#example1").DataTable({
            "pageLength": 5,
            "language": {
                "sProcessing": "Procesando...",
                "sLengthMenu": "Mostrar _MENU_ Configuraciones",
                "sZeroRecords": "Sin resultados encontrados",
                "sEmptyTable": "Ningún dato disponible en esta tabla",
                "sInfo": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ Configuraciones",
                "sInfoEmpty": "Mostrando registros del 0 al 0 de un total de 0 Configuraciones",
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
</script>
@stop