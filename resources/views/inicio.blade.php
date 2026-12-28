@extends('plantilla')
@section('contenido')

    <div id="map-container">
        <div id="map"></div>
    </div>
    <script>
        window.sitiosDesdeBD = @json($sitios ?? []);
    </script>
@endsection
