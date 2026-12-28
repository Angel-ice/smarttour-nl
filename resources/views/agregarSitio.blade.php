@extends('plantilla')
@section('contenido')

<div class="smart-form-container">
     <a href="{{ route('monedas') }}" class="btn-back" style="margin-bottom: 15px;"> <i class="fas fa-arrow-left"></i>
                Regresar
            </a>

    <form action="{{ route('registrarSitio') }}" method="POST" class="smart-form">
        
        @csrf

        <h1>Datos del nuevo sitio turístico</h1>
        
        @if ($errors->any())
            <div class="alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="input-group">
            <label for="nombre"><i class="fas fa-tag"></i> Nombre del sitio</label>
            <input type="text" id="nombre" name="nombre" placeholder="Nombre del sitio turístico" required>
        </div>

        <div class="input-group">
            <label for="categoria_id"><i class="fas fa-list"></i> Categoría</label>
            <select name="categoria_id" id="categoria_id" required>
                <option value="">Seleccionar categoría</option>
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                @endforeach
            </select>
        </div>

        <div class="input-group">
            <label for="descripcion"><i class="fas fa-align-left"></i> Descripción</label>
            <textarea name="descripcion" id="descripcion" cols="30" rows="5" placeholder="Descripción del sitio turístico" required></textarea>
        </div>

        <div class="input-group">
            <label for="direccion"><i class="fas fa-map-marker-alt"></i> Dirección</label>
            <input type="text" id="direccion" name="direccion" placeholder="Dirección completa" required>
        </div>

        <div class="input-group">
            <label for="latitud"><i class="fas fa-map-pin"></i> Latitud</label>
            <input type="number" step="any" id="latitud" name="latitud" placeholder="Ej. 25.6866" required>
        </div>
    
        <div class="input-group">
            <label for="longitud"><i class="fas fa-map-pin"></i> Longitud</label>
            <input type="number" step="any" id="longitud" name="longitud" placeholder="Ej. -100.3161" required>
        </div>

        <button type="submit" class="btn-primary">Registrar sitio</button>
    </form>
</div>
@endsection