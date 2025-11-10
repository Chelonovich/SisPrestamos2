@extends('adminlte::page')

@section('content_header')
    <h1><b>Reporte: {{ $titulo }}</b></h1>
    <hr>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-primary shadow-lg rounded-lg">
                <div class="card-header text-white rounded-t-lg" style="background-color: #007bff;">
                    <h3 class="card-title">Detalle del Reporte</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.reportes.index') }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-arrow-left"></i> Volver a Opciones
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <table id="reportes_table" class="table table-bordered table-hover table-striped table-sm">
                        <thead>
                            <tr>
                                <th style="text-align: center">ID Préstamo</th>
                                <th style="text-align: center">Equipo</th>
                                <th style="text-align: center">Usuario</th>
                                <th style="text-align: center">Teléfono</th>
                                <th style="text-align: center">F. Préstamo</th>
                                <th style="text-align: center">F. Devolución P.</th>
                                <th style="text-align: center">Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($prestamos as $prestamo)
                                @php
                                    $fechaProgramada = \Carbon\Carbon::parse($prestamo->fecha_devolucion_programada);
                                    $fechaActual = \Carbon\Carbon::now();
                                    
                                    $badgeClass = 'badge-success';
                                    $badgeText = ucfirst($prestamo->estado);

                                    if ($prestamo->estado == 'activo' && $fechaProgramada->lt($fechaActual)) {
                                        $badgeClass = 'badge-danger';
                                        $badgeText = 'Atrasado';
                                    } elseif ($prestamo->estado == 'activo' && $fechaProgramada->isSameDay($fechaActual)) {
                                        $badgeClass = 'badge-warning';
                                        $badgeText = 'Vence Hoy';
                                    } elseif ($prestamo->estado == 'activo') {
                                        $badgeClass = 'badge-primary';
                                        $badgeText = 'Activo';
                                    }
                                    
                                @endphp
                                <tr>
                                    <td style="text-align: center">{{ $prestamo->id }}</td>
                                    <td>{{ $prestamo->equipo->nombre }}</td>
                                    <td>{{ $prestamo->usuario->name }}</td>
                                    <td>{{ $prestamo->usuario->telefono ?? 'N/A' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($prestamo->fecha_prestamo)->format('d/m/Y H:i') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($prestamo->fecha_devolucion_programada)->format('d/m/Y H:i') }}</td>
                                    <td style="text-align: center;">
                                        <span class="badge {{ $badgeClass }}">{{ $badgeText }}</span>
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

{{-- ----------------------------------------------------------------------------------------- --}}

@section('js')
<script>
    $(document).ready(function() {
        $("#reportes_table").DataTable({
            "pageLength": 10, 
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Spanish.json"
            },
            "responsive": true,
            "lengthChange": true,
            "autoWidth": false,
            "dom": '<"row"<"col-md-6"lB><"col-md-6"f>><"row"<"col-sm-12"tr>><"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
            "buttons": [
                { "extend": 'copy', "text": '<i class="fas fa-copy"></i> COPIAR', "className": 'btn btn-default' },
                { "extend": 'pdf', "text": '<i class="fas fa-file-pdf"></i> PDF', "className": 'btn btn-danger' },
                { "extend": 'csv', "text": '<i class="fas fa-file-csv"></i> CSV', "className": 'btn btn-info' },
                { "extend": 'excel', "text": '<i class="fas fa-file-excel"></i> EXCEL', "className": 'btn btn-success' },
                { "extend": 'print', "text": '<i class="fas fa-print"></i> IMPRIMIR', "className": 'btn btn-warning' }
            ]
        });
    });
</script>
@stop