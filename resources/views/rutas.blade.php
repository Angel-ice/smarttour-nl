@extends('plantilla')
@section('contenido')
    <div class="ruta-exploracion-wrapper">
        <form action="{{ route('rutas') }}" method="GET" class="ruta-filtros-form">
    
    <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar por nombre..." class="ruta-busqueda-input">
    
    <select name="categoria" class="ruta-busqueda-select">
        <option value="">Todas las categorías</option>
        @foreach ($categorias as $categoria)
            <option value="{{ $categoria->id }}" {{ request('categoria') == $categoria->id ? 'selected' : '' }}>
                {{ $categoria->nombre }}
            </option>
        @endforeach
    </select>
    
    <button type="submit" class="btn-primary ruta-busqueda-btn">
        <i class="fas fa-search"></i>
    </button>
</form>

        <h1 style="text-align: center; color: var(--text-main); margin-bottom: 40px;">
            <i class="fas fa-map-marked-alt" style="color: var(--accent-color);"></i> Rutas Recomendadas
        </h1>

        <div class="ruta-timeline-container">
            @foreach ($sitios as $index => $sitio)
                <div class="ruta-item {{ $index % 2 == 0 ? 'ruta-izquierda' : 'ruta-derecha' }}">
                    
                    <div class="ruta-punto-conexion">
                        <i class="fas fa-route"></i>
                    </div>

                    <div class="ruta-card">
                        <div class="ruta-imagen-wrapper">
                            @if($sitio->ultimaVisitaConFoto)
                                <img src="{{ asset($sitio->ultimaVisitaConFoto->foto) }}" alt="Foto de {{ $sitio->nombre }}">
                            @else
                                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSGZjYKPjVrCS_uKmuUXIkYNXPA3x0q_Y-hYQ&s" alt="Sin foto disponible">
                            @endif
                        </div>
                
                        <div class="ruta-card-body">
                            <h2>{{ $sitio->nombre }}</h2>
                            <div class="ruta-acciones">
                                <a href="{{ route('sitioDetalle', ['id' => $sitio->id]) }}" class="btn-primary" style="width: auto;">
                                    <i class="fas fa-eye"></i> Ver sitio
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection