@extends('adminlte::page')

@section('title', 'Inicio - Equipos')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0">Inventario de Equipos</h1>
        <small class="text-muted">Resumen rápido de estados</small>
    </div>
@stop

@section('content')
<div class="container-fluid">
    {{-- Cards de Resumen... (código omitido por brevedad, no hay cambios aquí) --}}
    <div class="row">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="mr-3">
                        <i class="fas fa-check-circle fa-2x text-success"></i>
                    </div>
                    <div>
                        <h5 class="mb-0">{{ $counts['disponible'] ?? 0 }}</h5>
                        <small class="text-muted">Disponibles</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="mr-3">
                        <i class="fas fa-user-clock fa-2x text-warning"></i>
                    </div>
                    <div>
                        <h5 class="mb-0">{{ $counts['prestado'] ?? 0 }}</h5>
                        <small class="text-muted">Prestados</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="mr-3">
                        <i class="fas fa-tools fa-2x text-secondary"></i>
                    </div>
                    <div>
                        <h5 class="mb-0">{{ $counts['mantenimiento'] ?? 0 }}</h5>
                        <small class="text-muted">Mantenimiento</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="mr-3">
                        <i class="fas fa-layer-group fa-2x text-primary"></i>
                    </div>
                    <div>
                        <h5 class="mb-0">{{ $counts['total'] ?? $equipos->count() ?? 0 }}</h5>
                        <small class="text-muted">Total equipos</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Buscador --}}
    <div class="row mb-3">
        <div class="col-12">
            <input id="search" class="form-control" placeholder="Buscar equipo por nombre o código..." />
        </div>
    </div>

    {{-- Grid de equipos --}}
    <div class="row" id="equipos-grid">
        @forelse($equipos as $equipo)
            @php
                // --- 1. Lógica de Estado ---
                $estado = $equipo->estado ?? 'desconocido';
                $badgeClass = $estado === 'disponible' ? 'badge-success' : ($estado === 'prestado' ? 'badge-warning' : 'badge-secondary');
                $estadoLabel = ucfirst($estado);
                
                // --- 2. Lógica de Icono/Imagen Dinámica ---
                $nombreLower = strtolower($equipo->nombre);
                $esImagen = false;
                $imagenUrl = '';
                $icono = 'fas fa-desktop';
                $colorIcono = 'text-secondary';
                
                if (str_contains($nombreLower, 'parlante')) {
                    $esImagen = true;
                    $imagenUrl = asset('storage/logos/parlante.gif'); 
                } elseif (str_contains($nombreLower, 'televisor') || str_contains($nombreLower, 'tv')) {
                    $esImagen = true;
                    $imagenUrl = asset('storage/logos/televisor.gif'); 
                } elseif (str_contains($nombreLower, 'laptop') || str_contains($nombreLower, 'quipus')) {
                    $esImagen = true;
                    $imagenUrl = asset('storage/logos/quipus.gif'); 
                } elseif (str_contains($nombreLower, 'proyector')) {
                    $esImagen = true;
                    $imagenUrl = asset('storage/logos/proyector.gif'); 
                }
            @endphp

            <div class="col-lg-4 col-md-6 mb-4 equipo-card" data-nombre="{{ strtolower($equipo->nombre) }}" data-codigo="{{ strtolower($equipo->codigo_inventario) }}">
                <div class="card h-100 shadow-sm hover-zoom">
                    <div class="card-body d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-1">{{ $equipo->nombre }}</h5>
                            <p class="text-muted small mb-2">Código: <strong>{{ $equipo->codigo_inventario }}</strong></p>

                            <p class="mb-3">
                                <span class="badge {{ $badgeClass }}" style="font-size:0.95rem;">
                                    {{ $estadoLabel }}
                                </span>
                            </p>

                            {{-- Información adicional --}}
                            @if(isset($equipo->created_at))
                                <p class="small text-muted mb-0">Registrado: {{ $equipo->created_at->format('Y-m-d') }}</p>
                            @endif
                        </div>
                        
                        {{-- Contenedor del Icono/Imagen --}}
                        {{-- AUMENTAMOS el contenedor a 50px para dar espacio al ícono o imagen de 40px --}}
                        <div class="ml-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; flex-shrink: 0;"> 
                            @if($esImagen)
                                {{-- AUMENTAMOS el tamaño de la IMAGEN a 40px --}}
                                <img src="{{ $imagenUrl }}" alt="Equipo" class="imagen-equipo" style="width: 120px !important; height: 120px !important; align-self: left;">
                            @else
                                {{-- Usamos fa-2x para los iconos de Font Awesome, ya que el contenedor es más grande --}}
                                <i class="{{ $icono }} fa-2x {{ $colorIcono }} icono-equipo"></i>
                            @endif
                        </div>
                    </div>

                    <div class="card-footer bg-transparent d-flex justify-content-between">
                        <a href="{{ route('equipos.show', $equipo) }}" class="btn btn-sm btn-primary">Ver</a>

                        {{-- Control de Permisos con Spatie: @can('equipos.create') --}}
                        @can('equipos.create') 
                            @if($equipo->estado === 'disponible')
                                <a href="{{ route('prestamos.create') }}?equipo_id={{ $equipo->id }}" class="btn btn-sm btn-success">Prestar</a>
                            @else
                                <a href="{{ route('prestamos.index') }}" class="btn btn-sm btn-outline-secondary">Ver préstamos</a>
                            @endif
                        @endcan
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">No hay equipos registrados. <a href="{{ route('equipos.create') }}">Crear uno</a></div>
            </div>
        @endforelse
    </div>
</div>
@endsection

@section('css')
<style>
/* Efecto Hover */
.hover-zoom { transition: transform .15s ease, box-shadow .15s ease; }
.hover-zoom:hover { transform: translateY(-6px); box-shadow: 0 12px 30px rgba(0,0,0,.08); }

/* Colores de Badges */
.badge-success { background-color: #28a745; color: #fff; }
.badge-warning { background-color: #ffc107; color: #212529; }
.badge-secondary { background-color: #6c757d; color: #fff; }
.equipo-card { transition: opacity .12s ease; }

/* Iconos (Font Awesome) - Solo definimos la animación, el tamaño lo controla la clase fa-lg */
.icono-equipo {
    animation: float 3s ease-in-out infinite;
    opacity: 0.7;
}

/* Imagen de equipo (El tamaño fijo se fuerza INLINE en el HTML, aquí solo la animación) */
.imagen-equipo {
    object-fit: contain;
    animation: float 3s ease-in-out infinite;
    opacity: 0.9;
}

/* Animaciones */
@keyframes float {
    0%, 100% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-7px); /* Ajustado para el nuevo tamaño */
    }
}

.hover-zoom:hover .icono-equipo,
.hover-zoom:hover .imagen-equipo {
    animation: rotate-scale 0.6s ease-in-out;
    opacity: 1;
}

@keyframes rotate-scale {
    0% {
        transform: rotate(0deg) scale(1);
    }
    50% {
        transform: rotate(10deg) scale(1.15); /* Ajustado para el nuevo tamaño */
    }
    100% {
        transform: rotate(0deg) scale(1);
    }
}
</style>
@stop

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('search');
    input.addEventListener('input', function (e) {
        const q = e.target.value.trim().toLowerCase();
        document.querySelectorAll('.equipo-card').forEach(function(card){
            const nombre = card.dataset.nombre || '';
            const codigo = card.dataset.codigo || '';
            const visible = !q || nombre.includes(q) || codigo.includes(q); 
            card.style.display = visible ? '' : 'none';
        });
    });
});
</script>
@stop