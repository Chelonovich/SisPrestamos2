

@extends('adminlte::page')

@section('content_header')
    <h1><b>Devoluciones Pendientes</b></h1>
    <hr>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-warning shadow-lg rounded-lg">
            <div class="card-header text-white rounded-t-lg" style="background-color: #ffc107;">
                <h3 class="card-title" style="color: black;">Equipos con Devolución Pendiente</h3>
                <div class="card-tools">
                    </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <table id="example1" class="table table-bordered table-hover table-striped table-sm">
                    <thead>
                        <tr>
                            <th style="text-align: center">Nro</th>
                            <th style="text-align: center">Equipo</th>
                            <th style="text-align: center">Usuario</th>
                            <th style="text-align: center">Hora de Devolución</th>
                            <th style="text-align: center">Tiempo Restante</th>
                            <th style="text-align: center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                        $contador=1;
                        @endphp
                        @forelse($prestamosActivos as $prestamo)
                            <tr>
                                <td style="text-align: center">{{ $contador++ }}</td>
                                <td>{{ $prestamo->equipo->nombre }}</td>
                                <td>{{ $prestamo->usuario->name }}</td>
                                <td style="text-align: center;">{{ \Carbon\Carbon::parse($prestamo->fecha_devolucion_programada)->format('d/m/Y H:i') }}</td>
                                <td id="timer-{{ $prestamo->id }}" data-due-time="{{ $prestamo->fecha_devolucion_programada }}" style="text-align: center;"></td>
                                <td style="text-align: center;">
                                    <form action="{{ route('devoluciones.devolver', $prestamo->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm">Devolver</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No hay equipos con devoluciones pendientes.</td>
                            </tr>
                        @endforelse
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
        justify-content: flex-start;
        gap: 10px;
        margin-bottom: 15px;
        flex-wrap: wrap;
    }

    /* Estilo general para los botones de la tabla */
    #example1_wrapper .btn {
        color: #fff !important;
        border-radius: 4px;
        padding: 5px 15px;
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

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Solicita permiso para mostrar notificaciones de escritorio
    document.addEventListener('DOMContentLoaded', function() {
        if (Notification.permission !== "granted") {
            Notification.requestPermission();
        }
    });

    // Función para mostrar notificación y reproducir sonido
    function mostrarNotificacionDesktop(equipo) {
        if (Notification.permission === "granted") {
            new Notification("¡Devolución Atrasada!", {
                body: `El equipo ${equipo} debía ser devuelto ya.`,
                icon: "/assets/icono.png" // Debes tener este archivo en public/assets/
            });
            reproducirSonidoAlerta();
        }
    }

    // Función para reproducir sonido
    function reproducirSonidoAlerta() {
        const audio = new Audio('/assets/alerta.mp3'); // Debes tener este archivo en public/assets/
        audio.play();
    }

    // Lógica para el contador de tiempo y la alerta de atrasado
    function updateTimers() {
        document.querySelectorAll('[data-due-time]').forEach(element => {
            const dueTime = new Date(element.dataset.dueTime);
            const now = new Date();
            const diff = dueTime - now;
            const row = element.closest('tr');

            if (diff <= 0) {
                element.innerHTML = '<span class="text-danger font-weight-bold">¡Atrasado!</span>';
                
                // Agrega una clase para resaltar la fila si está atrasada
                if (!row.classList.contains('table-danger')) {
                    row.classList.add('table-danger');
                    
                    // Muestra una notificación si el cronómetro llega a cero
                    if (!element.dataset.notified) {
                        Swal.fire({
                            title: '¡Devolución Atrasada!',
                            html: `El equipo <b>${row.querySelector('td:nth-child(2)').innerText}</b> debía ser devuelto ya.`,
                            icon: 'error',
                            confirmButtonText: 'Entendido'
                        });
                        // Notificación de escritorio y sonido
                        mostrarNotificacionDesktop(row.querySelector('td:nth-child(2)').innerText);
                        element.dataset.notified = 'true';
                    }
                }
            } else {
                const hours = Math.floor(diff / (1000 * 60 * 60));
                const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((diff % (1000 * 60)) / 1000);
                element.innerHTML = `${hours}h ${minutes}m ${seconds}s`;
                row.classList.remove('table-danger');
            }
        });
    }

    setInterval(updateTimers, 1000);
    updateTimers();

    $(document).ready(function() {
        // Lógica para la notificación de éxito de SweetAlert2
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

        // Lógica de DataTable
        // Verifica si la instancia de DataTables ya existe en la tabla #example1
        if ($.fn.DataTable.isDataTable('#example1')) {
            // Si existe, la destruye para evitar el error de "Cannot reinitialise DataTable"
            $('#example1').DataTable().destroy();
        }

        // Inicializa la tabla de forma segura
        var table = $("#example1").DataTable({
            "pageLength": 10,
            "language": {
                "sProcessing": "Procesando...",
                "sLengthMenu": "Mostrar _MENU_ Devoluciones",
                "sZeroRecords": "Sin resultados encontrados",
                "sEmptyTable": "Ningún dato disponible en esta tabla",
                "sInfo": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ Devoluciones",
                "sInfoEmpty": "Mostrando registros del 0 al 0 de un total de 0 Devoluciones",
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