@extends('plantilla')
@section('contenido')
    <div class="sd-container sd-container-wide"> 

        <div class="sd-layout-grid">
            
            <div class="sd-main-column">
                
                <div class="sd-header">
                    <h1>{{ $sitio->nombre }}</h1>
                    <span class="sd-badge">{{ $sitio->categoria->nombre ?? 'Sin categoría' }}</span>
                    <p class="sd-description">{{ $sitio->descripcion }}</p>
                    <p class="sd-creator"><i class="fas fa-user-circle"></i> Añadido por: {{ $sitio->user->name }}</p>
                </div>

                <div class="sd-section">
                    <h3><i class="fas fa-map-marked-alt"></i> Ubicación Exacta</h3>
                    <p class="sd-address"><i class="fas fa-location-arrow"></i> {{ $sitio->direccion }}</p>
                    <div id="mapa-sitio" class="sd-map"></div>
                </div>

                <div class="sd-section">
                    <h3><i class="fas fa-calendar-alt"></i> Próximos Eventos</h3>
                    <div class="sd-grid-events">
                        @forelse($sitio->eventos as $evento)
                            <div class="sd-event-card">
                                <h4>{{ $evento->nombre }}</h4>
                                <p class="sd-event-date"><i class="fas fa-clock"></i> {{ \Carbon\Carbon::parse($evento->fecha)->format('d/m/Y H:i') }}</p>
                                <p>{{ $evento->descripcion }}</p>
                            </div>
                        @empty
                            <div class="sd-empty-state">
                                <p>No hay eventos programados para este lugar aún.</p>
                            </div>
                        @endforelse
                         
                    </div>
                     <div class="sd-actions" style="margin-top: 20px; margin-bottom: 20px;">
                        <button id="btn-abrir-modal" class="btn-primary" style="width: 100%;">
                            <i class="fas fa-pencil-alt"></i> Agregar un evento
                        </button>
                    </div>
                </div>
                
            </div> <div class="sd-sidebar-column">
                
                <div class="sd-section sd-sticky-sidebar">
                    <h3><i class="fas fa-comments"></i> Opiniones</h3>
                    
                    <div class="sd-actions" style="margin-top: 0; margin-bottom: 20px;">
                        <button id="btn-abrir-modal" class="btn-primary" style="width: 100%;">
                            <i class="fas fa-pencil-alt"></i> Escribir una opinión
                        </button>
                    </div>

                    <div class="sd-comments-list">
                        @forelse($sitio->visitas as $visita)
                            <div class="sd-comment-card">
                                <div class="sd-comment-header">
                                    <strong><i class="fas fa-user"></i> {{ $visita->usuario->name ?? 'Turista Anónimo' }}</strong>
                                    <span class="sd-comment-date">{{ $visita->created_at->diffForHumans() }}</span>
                                </div>
                                
                                @if ($visita->calificacion)
                                    <div class="sd-stars">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star" style="color: {{ $i <= $visita->calificacion ? 'gold' : '#444' }};"></i>
                                        @endfor
                                    </div>
                                @endif

                                <p class="sd-comment-text">{{ $visita->comentario }}</p>
                                
                                @if ($visita->foto)
                                    <div class="sd-comment-photo">
                                        <img src="{{ asset($visita->foto) }}" alt="Foto">
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="sd-empty-state">
                                <p>Sé el primero en dejar una opinión.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
                
            </div> </div> <div id="modal-opinion" class="sd-modal-overlay">
            <div class="sd-modal-content">
                <span class="sd-close-btn">&times;</span>
                <h2><i class="fas fa-star" style="color: var(--accent-color);"></i> Deja tu opinión</h2>

                <form action="{{ route('guardarOpinion') }}" method="POST" enctype="multipart/form-data" class="sd-form">
                    @csrf
                    <input type="hidden" value="{{ $sitio->id }}" name="id_sitio">

                    <div class="input-group">
                        <label for="comentario"><i class="fas fa-comment-dots"></i> ¿Qué te pareció este lugar?</label>
                        <textarea name="comentario" id="comentario" cols="30" rows="4" placeholder="Escribe tu experiencia aquí..." required></textarea>
                    </div>

                    <div class="input-group">
                        <label for="foto"><i class="fas fa-camera"></i> Subir una foto (opcional)</label>
                        <input type="file" name="foto" id="foto" accept="image/*" class="sd-file-input">
                    </div>
                    
                    <div class="input-group">
                        <label for="calificacion"><i class="fas fa-star"></i> Calificación</label>
                        <input type="number" name="calificacion" id="calificacion" min="1" max="5" placeholder="Del 1 al 5 (Opcional)">
                    </div>

                    <button type="submit" class="btn-primary" style="width: 100%; margin-top: 10px;">
                        <i class="fas fa-paper-plane"></i> Enviar Opinión
                    </button>
                </form>
            </div>
        </div>
        
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Extraemos las variables de Laravel a JavaScript
            const lat = {{ $sitio->latitud }};
            const lng = {{ $sitio->longitud }};
            const nombreSitio = "{{ $sitio->nombre }}";

            // 2. Inicializamos el mapa centrado en el sitio turístico con un zoom cercano (16)
            const map = L.map('mapa-sitio').setView([lat, lng], 16);

            // 3. Cargamos la capa oscura premium de SmartTour
            L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/">CARTO</a>',
                maxZoom: 19
            }).addTo(map);

            // 4. Creamos tu icono rojo brillante para el destino
            const sitioIcon = L.divIcon({
                className: 'custom-sitio-icon',
                html: "<div style='background-color:#ff4757; width:20px; height:20px; border-radius:50%; border:3px solid #fff; box-shadow: 0 0 15px #ff4757; display:flex; justify-content:center; align-items:center;'><i class='fas fa-map-marker-alt' style='color:white; font-size:10px;'></i></div>",
                iconSize: [26, 26],
                iconAnchor: [13, 13]
            });


            L.marker([lat, lng], {
                    icon: sitioIcon
                })
                .addTo(map)
                .bindPopup(
                    `<h4 style="margin:0; color:#00d4ff;">${nombreSitio}</h4><p style="margin:5px 0 0 0; font-size:12px;">Ubicación exacta</p>`
                )
                .openPopup();


            setTimeout(() => {
                map.invalidateSize();
            }, 300);
        });
    </script>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
    const modal = document.getElementById('modal-opinion');
    const btnAbrir = document.getElementById('btn-abrir-modal');
    const btnCerrar = document.querySelector('.sd-close-btn');

    // Abrir modal
    if (btnAbrir) {
        btnAbrir.addEventListener('click', function() {
            modal.classList.add('active');
        });
    }

    // Cerrar modal al dar clic en la 'X'
    if (btnCerrar) {
        btnCerrar.addEventListener('click', function() {
            modal.classList.remove('active');
        });
    }

    // Cerrar modal al dar clic fuera del formulario (en el fondo oscuro)
    window.addEventListener('click', function(event) {
        if (event.target === modal) {
            modal.classList.remove('active');
        }
    });
});
</script>
@endsection
