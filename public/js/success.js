document.addEventListener("DOMContentLoaded", function() {
    // Buscamos si hay una notificación en la pantalla
    const alerta = document.querySelector('.alert-success');
    
    if (alerta) {
        // Configuramos un temporizador de 4 segundos (4000 milisegundos)
        setTimeout(() => {
            // Le agregamos la clase que la hace transparente y la mueve a la derecha
            alerta.classList.add('fade-out');
            
            // Esperamos medio segundo más (lo que dura la transición CSS) y eliminamos el elemento
            setTimeout(() => {
                alerta.remove();
            }, 500); 
            
        }, 4000); 
    }
});