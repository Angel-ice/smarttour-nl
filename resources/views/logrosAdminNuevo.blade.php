@extends('plantilla')
@section('contenido')
<a href="{{ url()->previous() }}" class="btn-outline" style="width: auto; display: inline-flex; margin-bottom: 20px;">
    <i class="fas fa-arrow-left"></i> Regresar
</a>
<div class="form">
 <form action="{{ route('registrarLogro') }}" method="POST">
        @csrf

        <h1>Datos del nuevo logro</h1>
        <p>! Para agregar un nuevo logro el disparador ya teiene que estar configurado en el sistema</p>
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
        <div class="form-grid">
    
    <div class="input-group full-width">
        <label for="nombre"><i class="fas fa-tag"></i> Nombre del logro</label>
        <input type="text" id="nombre" name="nombre" placeholder="Nombre del logro" required>
    </div>
    
    <div class="input-group full-width">
        <label for="descripcion"><i class="fas fa-align-left"></i> Descripción</label>
        <textarea name="descripcion" id="descripcion" cols="30" rows="4" placeholder="Descripción del logro"></textarea>
    </div>
    
    <div class="input-group">
        <label for="xp"><i class="fas fa-star"></i> XP:</label>
        <input type="number" id="xp" name="xp" placeholder="Puntos de experiencia" required>
    </div>
    
    <div class="input-group">
        <label for="monedas"><i class="fas fa-coins"></i> Monedas:</label>
        <input type="number" id="monedas" name="monedas" placeholder="Cantidad de monedas" required>
    </div>

</div>
        

        <button type="submit" class="btn-primary">Registrar logro</button>
    </form>
</div>
@endsection