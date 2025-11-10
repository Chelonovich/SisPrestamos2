@extends('adminlte::page')

@section('content_header')
    <h1><b>Notificaciones/Listado de Préstamos</b></h1>
    <hr>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-primary shadow-lg rounded-lg">
                <div class="card-header text-white rounded-t-lg" style="background-color: #007bff;">
                    <h3 class="card-title">Préstamos pendientes</h3>
                    <div class="card-tools">
                        <a href="{{ route('prestamos.create') }}" class="btn btn-primary">Crear Nuevo</a>
                    </div>
                </div>
                <div class="card-body">
                    <table id="example1" class="table table-bordered table-hover table-striped table-sm">
                        <thead>
                            <tr>
                                <th style="text-align: center">Nro</th>
                                <th style="text-align: center">Equipo</th>
                                <th style="text-align: center">Usuario</th>
                                <th style="text-align: center">Celular</th> 
                                <th style="text-align: center">Fecha de Préstamo</th>
                                <th style="text-align: center">Fecha de Devolución</th>
                                <th style="text-align: center">Estado</th>
                                <th style="text-align: center">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                            $contador = 1;
                            $fechaActual = \Carbon\Carbon::now(); 
                            @endphp
                            
                            @foreach($prestamos as $prestamo)
                                @if($prestamo->estado != 'devuelto')
                                
                                    @php
                                        // Lógica para el Estado (badge)
                                        $fechaProgramada = \Carbon\Carbon::parse($prestamo->fecha_devolucion_programada);
                                        $badgeClass = 'badge-primary';
                                        $badgeText = 'Activo';
                                        $mensajeAlerta = 'vence pronto';

                                        if ($fechaProgramada->lt($fechaActual)) {
                                            $badgeClass = 'badge-danger';
                                            $badgeText = 'Atrasado'; 
                                            $mensajeAlerta = 'está ATRASADA';
                                        } elseif ($fechaProgramada->isSameDay($fechaActual)) {
                                            $badgeClass = 'badge-warning';
                                            $badgeText = 'Vence Hoy';
                                            $mensajeAlerta = 'vence HOY';
                                        }

                                        // Lógica para el Link de WhatsApp
                                        $numero = $prestamo->usuario->telefono ?? ''; 
                                        $nombreCliente = $prestamo->usuario->name;
                                        $nombreEquipo = $prestamo->equipo->nombre;
                                        $fechaProgramadaStr = $fechaProgramada->format('d/m/Y H:i');

                                        $mensaje = "Hola {$nombreCliente}, soy del sistema de préstamos. Te recuerdo que la devolución del equipo '{$nombreEquipo}' {$mensajeAlerta} ({$fechaProgramadaStr}). Por favor, contáctanos para coordinar la devolución lo antes posible. ¡Gracias!";
                                        $linkWhatsApp = "https://wa.me/{$numero}?text=" . urlencode($mensaje);
                                        
                                        // Lógica para el Link de Email
                                        $email = $prestamo->usuario->email ?? '';
                                        $subject = urlencode("Recordatorio de Devolución de Equipo: {$nombreEquipo}");
                                        $body = urlencode(str_replace("\n", "%0D%0A", $mensaje));
                                        $linkEmail = "mailto:{$email}?subject={$subject}&body={$body}";

                                    @endphp

                                    <tr>
                                        <td style="text-align: center">{{ $contador++ }}</td>
                                        <td>{{ $prestamo->equipo->nombre }}</td>
                                        <td>{{ $prestamo->usuario->name }}</td>
                                        <td>{{ $prestamo->usuario->telefono ?? 'N/A' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($prestamo->fecha_prestamo)->format('d/m/Y H:i') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($prestamo->fecha_devolucion_programada)->format('d/m/Y H:i') }}</td>
                                        <td style="text-align: center;">
                                            <span class="badge {{ $badgeClass }}">{{ $badgeText }}</span>
                                        </td>
                                        <td style="text-align: center;">
                                            <div class="btn-group" role="group" aria-label="Acciones de préstamo">
                                                {{-- BOTÓN DE WHATSAPP --}}
                                                <a href="{{ $linkWhatsApp }}" target="_blank" class="btn btn-success btn-sm whatsapp-btn" title="Notificar por WhatsApp">
                                                    <i class="fab fa-whatsapp"> Celular</i>
                                                </a>
                                                {{-- BOTÓN DE EMAIL 
                                                <a href="{{ $linkEmail }}" class="btn btn-info btn-sm email-btn" title="Enviar Email">
                                                    <i class="fas fa-envelope"> Correo</i>
                                                </a>--}}
                                            </div>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@stop

{{-- ----------------------------------------------------------------------------------------- --}}

@section('css')
<style>
    /* Estilos para el contenedor de los botones de DataTables */
    #example1_wrapper .dt-buttons {
        background-color: transparent;
        box-shadow: none;
        border: none;
        display: flex;
        justify-content: flex-start;
        gap: 10px;
        margin-bottom: 15px;
        flex-wrap: wrap;
    }

    /* Estilo general para los botones de la tabla */
    #example1_wrapper .btn {
        color: #fff !important;
        border-radius: 4px;
        padding: 5px 15px; /* Valor base */
        font-size: 14px;
        border: none !important;
        line-height: 1.5;
    }
    
    /* Colores específicos para cada tipo de botón */
    .btn-danger { background-color: #dc3545 !important; border: none !important; }
    .btn-success { background-color: #28a745 !important; border: none !important; }
    .btn-info { background-color: #17a2b8 !important; border: none !important; }
    .btn-warning { background-color: #ffc107 !important; color: #212529 !important; border: none !important; }
    .btn-default { background-color: #444444ff !important; color: #fff !important; border: none !important; }
    .btn-primary { background-color: #007bff !important; border: none !important; }

   
</style>
@stop

{{-- ----------------------------------------------------------------------------------------- --}}

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        var table = $("#example1").DataTable({
            "pageLength": 10, 
            "language": {
                "sProcessing": "Procesando...",
                "sLengthMenu": "Mostrar _MENU_ Préstamos",
                "sZeroRecords": "Sin resultados encontrados",
                "sEmptyTable": "Ningún dato disponible en esta tabla",
                "sInfo": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ Préstamos",
                "sInfoEmpty": "Mostrando registros del 0 al 0 de un total de 0 Préstamos",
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

        // Lógica de SweetAlert2 para mostrar la notificación en la esquina superior derecha
        @if(session('success'))
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });
        @endif
    });
</script>
@stop