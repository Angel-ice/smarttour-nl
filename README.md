# SmartTour NL

Página de turismo en Monterrey hecha en equipo con Laravel, MySQL y Leaflet.

## Mi parte

Me encargué de los mapas y la geolocalización:

- Detectar la ubicación del usuario.
- Mostrar el sitio más cercano.
- Colocar lugares de interés en el mapa.

## Tecnologías

PHP, Laravel, MySQL y Leaflet.

## Cómo ejecutarlo

Necesitas PHP, Composer, Node.js y MySQL.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Configura tu base de datos en `.env` y después ejecuta:

```bash
php artisan migrate
npm run build
php artisan serve
```
## Nota

Las migraciones crean las tablas, pero no incluyen lugares de ejemplo. Hay que registrarlos para verlos en el mapa.
