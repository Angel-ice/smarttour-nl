@extends('plantilla')
@section('contenido')
<div>
    <h1>{{ $titulo }}</h1>
    <p>{{ $mensaje }}</p>
    <a href="{{ route('inicio') }}">Ir al inicio</a>
</div>
@endsection