const map = L.map('map').setView([25.6866, -100.3161], 13);

L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
    attribution: '&copy; OpenStreetMap contributors &copy; CARTO',
    subdomains: 'abcd',
    maxZoom: 19
}).addTo(map);

// Icono del usuario (Ahora usa la clase con la animación pulse)
const userIcon = L.divIcon({
    className: 'custom-div-icon',
    html: "<div class='user-pulse-marker'></div>",
    iconSize: [20, 20],
    iconAnchor: [10, 10]
});

// ==========================================
// GEOLOCALIZACIÓN Y DISTANCIA AL SITIO
// ==========================================
if ('geolocation' in navigator) {
    navigator.geolocation.getCurrentPosition(
        (position) => {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            const ubicacionUsuario = L.latLng(lat, lng);

            // Mover la cámara y poner marcador del usuario
            map.setView([lat, lng], 15);
            L.marker([lat, lng], { icon: userIcon }).addTo(map)
             .bindPopup("<div class='custom-popup-content'><h3>¡Estás aquí!</h3><p class='popup-desc'>Ubicación en vivo.</p></div>").openPopup();

            let sitioMasCercano = null;
            let distanciaMinima = Infinity;

            if (window.sitiosDesdeBD && window.sitiosDesdeBD.length > 0) {
                // CALCULAR DISTANCIA
                window.sitiosDesdeBD.forEach(function (sitio) {
                    const ubicacionSitio = L.latLng(parseFloat(sitio.latitud), parseFloat(sitio.longitud));
                    const distanciaMetros = map.distance(ubicacionUsuario, ubicacionSitio);

                    if (distanciaMetros < distanciaMinima) {
                        distanciaMinima = distanciaMetros;
                        sitioMasCercano = sitio;
                    }
                });

                if (sitioMasCercano) {
                    const distanciaKm = (distanciaMinima / 1000).toFixed(2);
                    const DISTANCIA_PERMITIDA_METROS = 150; 

                    if (distanciaMinima <= DISTANCIA_PERMITIDA_METROS) {
                        // CASO 1: ESTÁ EN EL LUGAR
                        map.setView([lat, lng], 18);
                        const tarjetaVisita = document.createElement('div');
                        tarjetaVisita.className = 'floating-visit-card';
                        tarjetaVisita.innerHTML = `
                            <span>¡Llegaste a <strong>${sitioMasCercano.nombre}</strong>!</span>
                            <a href="/sitios/${sitioMasCercano.id}/visitar" class="btn-checkin">
                                <i class="fas fa-check-circle"></i> Marcar Visita
                            </a>
                        `;
                        document.getElementById('map-container').appendChild(tarjetaVisita);
                    } else {
                        // CASO 2: ESTÁ LEJOS (Ruta sugerida)
                        const ubicacionDestino = L.latLng(parseFloat(sitioMasCercano.latitud), parseFloat(sitioMasCercano.longitud));
                        const rutaSugerida = L.polyline([ubicacionUsuario, ubicacionDestino], {
                            color: '#00d4ff', 
                            weight: 4, 
                            dashArray: '10, 15', 
                            className: 'linea-animada' // La animación del CSS
                        }).addTo(map);

                        map.fitBounds(rutaSugerida.getBounds(), { padding: [80, 80], maxZoom: 16 });
                        rutaSugerida.bindTooltip(`Sitio más cercano: ${sitioMasCercano.nombre} a ${distanciaKm} km`, {
                            permanent: true, direction: 'center', className: 'tooltip-ruta'
                        });
                    }
                }
            }
        },
        (error) => { console.warn("Error GPS:", error.message); },
        { enableHighAccuracy: true, timeout: 5000 }
    );
}

// ==========================================
// DIBUJAR MARCADORES CON FOTOS Y ESTRELLAS
// ==========================================
if (window.sitiosDesdeBD && window.sitiosDesdeBD.length > 0) {
    window.sitiosDesdeBD.forEach(function (sitio) {
        const lat = parseFloat(sitio.latitud);
        const lng = parseFloat(sitio.longitud);

        // --- CREACIÓN DEL ICONO DINÁMICO (Limpio y con clases CSS) ---
        const dynamicIcon = L.divIcon({
            className: 'custom-sitio-icon',
            html: `<div class='site-marker'>
                      <i class="fas ${sitio.icono_cat}"></i>
                   </div>`,
            iconSize: [32, 32],
            iconAnchor: [16, 16]
        });

        // Lógica de Estrellas
        let estrellasHtml = sitio.promedio 
            ? `<div class="popup-stars"><i class="fas fa-star"></i> <strong>${sitio.promedio}</strong> / 5</div>`
            : `<div class="popup-stars-empty">Sin valoraciones aún</div>`;

        // Lógica de Fotos
        let fotosHtml = '';
        if (sitio.fotos_recientes && sitio.fotos_recientes.length > 0) {
            let imagenes = sitio.fotos_recientes.map(url => `<img src="${url}" alt="Foto del sitio">`).join('');
            fotosHtml = `<div class="popup-gallery">${imagenes}</div>`;
        }

        // Pop-up con estructura limpia
        let descripcionCorta = sitio.descripcion ? sitio.descripcion.substring(0, 60) + '...' : '';
        
        const popupContent = `
            <div class="custom-popup-content">
                <h3>${sitio.nombre}</h3>
                ${estrellasHtml}
                <p class="popup-desc">${descripcionCorta}</p>
                ${fotosHtml}
                <a href="/sitios/${sitio.id}" class="btn-explorar">Explorar Lugar</a>
            </div>
        `;

        L.marker([lat, lng], { icon: dynamicIcon }).addTo(map).bindPopup(popupContent);
    });
}