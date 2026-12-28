@extends('plantilla')
@section('contenido')
<div class="card">
    <h2>Detalles del sitio</h2>
    <div class="info-grid">
        <p><strong>Nombre:</strong> {{ $sitio->nombre }}</p>
        <p><strong>Categoría:</strong> {{ $sitio->categoria->nombre }}</p>
        <p><strong>Descripción:</strong> {{ $sitio->descripcion }}</p>
        <p><strong>Dirección:</strong> {{ $sitio->direccion }}</p>
    </div>

    <div id="map-detalle">
        <div id="map-detalle" style="height: 300px; border-radius: 15px; margin: 20px 0; border: 1px solid var(--border-color);"></div>
    </div>

    <div class="actions" style="display: flex; gap: 10px; align-items: center;">
        <a href="{{ url()->previous() }}" class="btn-outline">
            <i class="fas fa-arrow-left"></i> Regresar
        </a>

        @if($sitio->aprobado == false)
            <form action="{{ route('aprobarSitio') }}" method="POST">
                @csrf
                <input type="hidden" name="id" value="{{$sitio->id}}">
                <button class="btn-approve">Aprobar sitio</button>
            </form>
        @else 
            <form action="{{ route('eliminarSitio') }}" method="POST" class="form-eliminar">
                @csrf
                <input type="hidden" name="id" value="{{$sitio->id}}">
                <button class="btn-delete-full">Eliminar sitio</button>
            </form>
        @endif
    </div>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Obtenemos los datos desde Laravel
        const lat = {{ $sitio->latitud }};
        const lng = {{ $sitio->longitud }};
        const nombre = "{{ $sitio->nombre }}";

        // 1. Inicializar el mapa centrado en el sitio
        const mapDetalle = L.map('map-detalle').setView([lat, lng], 16);

        // 2. Capa de mapa oscuro (estilo SmartTour)
        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; OpenStreetMap contributors &copy; CARTO'
        }).addTo(mapDetalle);

        // 3. Icono personalizado para el sitio
        const sitioIcon = L.divIcon({
            className: 'custom-sitio-icon',
            html: "<div style='background-color:#ff4757; width:20px; height:20px; border-radius:50%; border:3px solid #fff; box-shadow: 0 0 15px #ff4757; display:flex; justify-content:center; align-items:center;'><i class='fas fa-map-marker-alt' style='color:white; font-size:10px;'></i></div>",
            iconSize: [26, 26],
            iconAnchor: [13, 13]
        });

        // 4. Agregar el marcador
        L.marker([lat, lng], { icon: sitioIcon })
            .addTo(mapDetalle)
            .bindPopup(`<b>${nombre}</b><br>Ubicación exacta.`)
            .openPopup();
            
        // Forzar el redimensionamiento por si el mapa carga en un contenedor oculto
        setTimeout(() => {
            mapDetalle.invalidateSize();
        }, 400);
    });
</script>

@endsection