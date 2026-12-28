<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>SmartTour</title>
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    @if (session('success'))
        <div class="alert-success">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif
    <div class="dashboard-container">
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-logo">
                <i class="fas fa-map-marked-alt"></i>
                <h2>Smart<span>Tour</span></h2>
            </div>

            <nav class="sidebar-nav">
                <a href="{{ route('inicio') }}" class="{{ request()->routeIs('inicio') ? 'active' : '' }}">
                    <i class="fas fa-compass"></i> <span class="nav-text">Explorar</span>
                </a>

                @auth
                    @if (Auth::user()->tipo_cuenta === 'turista')
                        <a href="{{ route('rutas') }}" class="{{ request()->routeIs('rutas') ? 'active' : '' }}">
                            <i class="fas fa-route"></i> <span class="nav-text">Rutas</span>
                        </a>
                        <a href="{{ route('eventos') }}" class="{{ request()->routeIs('eventos') ? 'active' : '' }}">
                            <i class="fa-solid fa-calendar"></i> <span class="nav-text">Eventos</span>
                        </a>
                        <a href="{{ route('monedas') }}" class="{{ request()->routeIs('monedas') ? 'active' : '' }}">
                            <i class="fa-solid fa-coins"></i> <span class="nav-text">Canjear Monedas</span>
                        </a>
                        <a href="{{ route('logros') }}" class="{{ request()->routeIs('logros') ? 'active' : '' }}">
                            <i class="fas fa-trophy"></i> <span class="nav-text">Logros</span>
                        </a>
                    @elseif(Auth::user()->tipo_cuenta === 'empresa')
                        <a href="{{ route('agregarSitio') }}"
                            class="{{ request()->routeIs('agregarSitio') ? 'active' : '' }}">
                            <i class="fas fa-plus-circle"></i> <span class="nav-text">Agregar sitio</span>
                        </a>
                        <a href="{{route('misSitios')}}" class="{{ request()->routeIs('misSitios') ? 'active' : '' }}"><i class="fas fa-building"></i> <span class="nav-text">Mis sitios</span></a>

                         @elseif(Auth::user()->tipo_cuenta === 'admin')
                          <a href="{{ route('logrosAdmin') }}" class="{{ request()->routeIs('logrosAdmin') ? 'active' : '' }}">

                <i class="fas fa-clipboard-check"></i> Gestionar logros

            </a>

            <a href="{{ route('sitiosAdmin') }}" class="{{ request()->routeIs('sitiosAdmin') ? 'active' : '' }}"><i class="fa-solid fa-map-pin"></i> Solicitudes de sitios</a>

            <a href="{{ route('categoriasAdmin') }}" class="{{ request()->routeIs('categoriasAdmin') ? 'active' : '' }}"><i class="fa-solid fa-comment"></i> Categorias</a>

            <a href="{{ route('usuariosAdmin') }}" class="{{ request()->routeIs('usuariosAdmin') ? 'active' : '' }}"><i class="fas fa-users"></i> Usuarios</a>

             <a href="{{ route('agregarSitio') }}" class="{{ request()->routeIs('agregarSitio') ? 'active' : '' }}">

                <i class="fas fa-plus-circle"></i> Agregar sitio

            </a>

            <a href="{{route('misSitios')}}" class="{{ request()->routeIs('misSitios') ? 'active' : '' }}"><i class="fas fa-building"></i> Mis sitios</a>

             <a href="{{ route('rutas') }}" class="{{ request()->routeIs('rutas') ? 'active' : '' }}">

                <i class="fas fa-route"></i> Rutas

            </a>

            <a href="{{ route('eventos') }}" class="{{ request()->routeIs('eventos') ? 'active' : '' }}">

                <i class="fa-solid fa-calendar"></i> Eventos

            </a>

            <a href="{{ route('logros') }}" class="{{ request()->routeIs('logros') ? 'active' : '' }}"><i class="fas fa-trophy"></i> Logros</a>
                    @endif

                    <a href="{{ route('perfil') }}" class="{{ request()->routeIs('perfil') ? 'active' : '' }}">
                        <i class="fas fa-user-circle"></i> <span class="nav-text">Mi Perfil</span>
                    </a>
                @endauth
            </nav>
            @auth
                  <div class="sidebar-footer">
                <a href="{{ route('cerrarSesion') }}" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> <span class="nav-text">Cerrar Sesión</span>
                </a>
            </div>     
            @endauth
        </aside>

        <main class="main-content">
            <header class="top-header">
                <div class="header-left">
                    <button id="sidebar-toggle" class="toggle-btn"><i class="fas fa-bars"></i></button>
                    <h1>{{ $titulo ?? 'SmartTour' }}</h1>
                </div>

                <div class="user-info">
    @if (Auth::check())
        <div class="user-stats">
            <div class="stat-badge xp-badge" title="Puntos de Experiencia">
                <i class="fas fa-bolt"></i>
                <span>{{ Auth::user()->xp ?? 0 }} XP</span>
            </div>
            
            <div class="stat-badge coin-badge" title="Monedas SmartTour">
                <i class="fas fa-coins"></i>
                <span>{{ Auth::user()->monedas ?? 0 }}</span>
            </div>
        </div>

        <div class="user-profile-menu">
            <span>Hola, {{ Auth::user()->name }}</span>
            <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=00d4ff&color=000"
                alt="Avatar" class="avatar">
        </div>
    @else
        <a href="{{ route('iniciarSesion') }}" class="btn-principal">Iniciar sesión</a>
    @endif
</div>
            </header>

            <div id="map-container" class="map-container">
                @yield('contenido')
            </div>
        </main>
    </div>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="{{ asset('js/mapa.js') }}"></script>
    <script src="{{ asset('js/success.js') }}"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
    const toggleBtn = document.getElementById('sidebar-toggle');
    const sidebar = document.getElementById('sidebar');

    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', function() {
            // Revisamos si estamos en celular (menos de 768px de ancho)
            if (window.innerWidth <= 768) {
                // En móvil: Alternamos la clase 'mobile-open' que hicimos en el CSS
                sidebar.classList.toggle('mobile-open');
                
                // Quitamos el 'collapsed' por si acaso
                sidebar.classList.remove('collapsed');
            } else {
                // En PC: Hacemos el comportamiento normal de colapsar
                sidebar.classList.toggle('collapsed');
                sidebar.classList.remove('mobile-open');
            }
        });
    }

    // EXTRA: Si estamos en celular y hacemos clic afuera de la barra, que se cierre sola
    window.addEventListener('click', function(event) {
        if (window.innerWidth <= 768) {
            // Si la barra está abierta, y el clic NO fue en la barra ni en el botón hamburguesa
            if (sidebar.classList.contains('mobile-open') && !sidebar.contains(event.target) && !toggleBtn.contains(event.target)) {
                sidebar.classList.remove('mobile-open');
            }
        }
    });
});
    </script>
</body>
</body>

</html>
