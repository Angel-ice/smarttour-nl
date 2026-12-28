@extends('plantilla')
@section('contenido')

<div class="ev-container">
    
    <div class="ev-sidebar">
        <h2 style="margin-top: 0; color: var(--text-main, #fff);"><i class="fas fa-calendar-star"></i> Calendario</h2>
        
        <div class="ev-list">
            @foreach($eventos as $evento)
                <div class="ev-card" id="card-{{ $evento->id }}" 
                     onclick="enfocarEvento({{ $evento->id }}, {{ $evento->sitio->latitud }}, {{ $evento->sitio->longitud }})">
                    
                    <div class="ev-card-date">
                        <span class="day">{{ \Carbon\Carbon::parse($evento->fecha_inicio)->format('d') }}</span>
                        <span class="month">{{ \Carbon\Carbon::parse($evento->fecha_inicio)->format('M') }}</span>
                    </div>
                    
                    <div class="ev-card-info">
                        <h3>{{ $evento->nombre }}</h3>
                        <p><i class="fas fa-map-marker-alt"></i> {{ $evento->sitio->nombre }}</p>
                        <p class="ev-time"><i class="fas fa-clock"></i> Termina: {{ \Carbon\Carbon::parse($evento->fecha_fin)->format('d M') }}</p>
                    </div>
                </div>
            @endforeach
            @if($eventos->isEmpty())
                <div style="padding: 20px; text-align: center; color: var(--text-dim, #888);">
                    <i class="fas fa-calendar-times" style="font-size: 2rem; margin-bottom: 10px;"></i>
                    <p>No hay eventos próximos programados.</p>
                </div>
            @endif
        </div>
    </div>

    <div class="ev-map-wrapper">
        <div id="map-eventos"></div>
    </div>

</div>

<script>
    // 1. Pasamos los eventos de PHP a JS
    const eventosBD = @json($eventos);
    let marcadores = {}; // Aquí guardaremos los marcadores creados

    document.addEventListener('DOMContentLoaded', function() {
        // 2. Inicializamos el mapa (Centrado en NL por defecto)
        const map = L.map('map-eventos').setView([25.6866, -100.3161], 11);

        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; OpenStreetMap &copy; CARTO'
        }).addTo(map);

        // Icono para los eventos
        const iconoEvento = L.divIcon({
            className: 'custom-event-icon',
            html: "<div style='background-color:#7a28cb; width:24px; height:24px; border-radius:50%; border:3px solid #fff; box-shadow: 0 0 15px #7a28cb; display:flex; justify-content:center; align-items:center;'><i class='fas fa-star' style='color:white; font-size:10px;'></i></div>",
            iconSize: [30, 30],
            iconAnchor: [15, 15]
        });

        // 3. Dibujamos un marcador por cada evento
        if (eventosBD.length > 0) {
            // Variable para calcular los límites y que el mapa enfoque todos los eventos al cargar
            let bounds = []; 

            eventosBD.forEach(evento => {
                const lat = parseFloat(evento.sitio.latitud);
                const lng = parseFloat(evento.sitio.longitud);
                
                const popupHtml = `
                    <div style="text-align:center;">
                        <h4 style="margin:0 0 5px 0; color:#00d4ff;">${evento.nombre}</h4>
                        <p style="margin:0 0 10px 0; font-size:12px;">En: ${evento.sitio.nombre}</p>
                        <a href="/sitios/${evento.sitio.id}" style="background:#00d4ff; color:#fff; padding:5px 10px; border-radius:5px; text-decoration:none; font-size:12px;">Ver Sitio</a>
                    </div>
                `;

                // Creamos el marcador y lo guardamos en nuestro diccionario usando el ID del evento
                marcadores[evento.id] = L.marker([lat, lng], {icon: iconoEvento})
                                         .addTo(map)
                                         .bindPopup(popupHtml);
                
                bounds.push([lat, lng]);
            });

            // Ajustamos el mapa para que todos los eventos sean visibles
            map.fitBounds(bounds, { padding: [50, 50], maxZoom: 14 });
        }

        // 4. FUNCIÓN QUE SE EJECUTA AL HACER CLIC EN UNA TARJETA DE LA LISTA
        window.enfocarEvento = function(eventoId, lat, lng) {
            // Quitamos la clase 'active' de todas las tarjetas
            document.querySelectorAll('.ev-card').forEach(card => card.classList.remove('active'));
            
            // Le ponemos la clase 'active' a la tarjeta clickeada (para que brille)
            document.getElementById('card-' + eventoId).classList.add('active');

            // Hacemos que el mapa "vuele" hacia esa ubicación
            map.flyTo([lat, lng], 16, {
                animate: true,
                duration: 1.5 // Segundos que dura la animación de vuelo
            });

            // Abrimos el PopUp de ese marcador específico
            setTimeout(() => {
                marcadores[eventoId].openPopup();
            }, 1500); // Esperamos a que termine el vuelo para abrir el cartelito
        };
    });
</script>
@endsection