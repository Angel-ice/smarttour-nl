<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartTour - Registro</title>
    <title>SmartTour</title>
    <link rel="stylesheet" href="{{ asset('css/sesion.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="main-container">
        <div class="logo-section">
            <i class="fas fa-map-marked-alt"></i>
            <h1>Smart<span>Tour</span></h1>
            <p>Explora el mundo con inteligencia.</p>
        </div>
        <div class="register-card">
            @yield('contenido')
        </div>
    </div>
</body>
</html>
