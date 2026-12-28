@extends('plantilla')
@section('contenido')

<div class="pref-wrapper">
@foreach ($sitios as $sitio)

    <div class="card">
        <h2>{{ $sitio->nombre }}</h2>
        <p>{{ $sitio->descripcion }}</p>
        <p><strong>Dirección:</strong> {{ $sitio->direccion }}</p>
        <p><strong>Latitud:</strong> {{ $sitio->latitud }}</p>
        <p><strong>Longitud:</strong> {{ $sitio->longitud }}</p>
        <p><strong>Aprobado:</strong> {{ $sitio->aprobado ? 'Sí' : 'No' }}</p>
        @if($sitio->aprobado == true)
        <div>
            <a href="{{ route('misSitiosEventos', ['id' => $sitio->id]) }}">Eventos</a>
            <a href="{{ route('opiniones', ['id' => $sitio->id]) }}">Ver opiniones</a>
            <a href="{{ route('opiniones', ['id' => $sitio->id]) }}">Editar</a>
        </div>
        @endif
    </div>

@endforeach
</div>
@endsection