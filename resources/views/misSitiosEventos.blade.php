@extends('plantilla')
@section('contenido')
<div class="pref-wrapper">
<a href="{{ url()->previous() }}" class="btn-outline" style="width: auto; display: inline-flex; margin-bottom: 20px;">
    <i class="fas fa-arrow-left"></i> Regresar
</a>
<div>
    @foreach ($eventos as $evento)
        <div class="card">
            <h3>{{ $evento->nombre }}</h3>
            <p>{{ $evento->descripcion }}</p>
            <p><strong>Fecha de inicio:</strong> {{ $evento->fecha_inicio }}</p>
            <p><strong>Fecha de fin:</strong> {{ $evento->fecha_fin }}</p>
        </div>
    @endforeach
    @if ($eventos->isEmpty())
        <p>No hay eventos asociados a este sitio turístico.</p>
    @endif

</div>
<form action="{{ route('registrarEvento', ['id' => $sitio->id]) }}" method="POST">
     @csrf

        <h1>Agregar evento para este sitio</h1>
        @if ($errors->any())
        <div class="alert-danger">
            <div>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif
    <input type="hidden" value="{{$sitio->id}}" name="sitio_id">
     <div class="form-grid">
        <div class="input-group full-width">
            <label for="">Nombre</label>
            <input type="text" name="nombre" id="nombre" required>
        </div>
        <div class="input-group full-width">
            <label for="">Descripcion</label>
            <textarea name="descripcion" id="" cols="30" rows="10"></textarea>
        </div>
        <div class="input-group">
            <label for="">Fecha inicio</label>
            <input type="date" name="fecha_inicio" id="fecha_inicio" required>
        </div>
        <div class="input-group">
            <label for="">Fecha fin</label>
            <input type="date" name="fecha_fin" id="fecha_fin" required>
        </div>
     </div>
     <button type="submit">Agregar evento</button>
</form>
</div>

@endsection