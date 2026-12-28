@extends('plantilla')
@section('contenido')
<a href="{{ url()->previous() }}" class="btn-outline" style="width: auto; display: inline-flex; margin-bottom: 20px;">
    <i class="fas fa-arrow-left"></i> Regresar
</a>
    <form action="{{ route('registrarCategoria') }}" method="POST">
        @csrf

        <h1>Datos de la nueva categoria</h1>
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
        <div class="input-group">
            <label for="nombre"><i class="fas fa-tag"></i> Nombre</label>
            <input type="text" id="nombre" name="nombre" placeholder="Nombre de la categoria" required>
        </div>
        <div class="input-group full-width">
            <label for="descripcion"><i class="fas fa-tag"></i> Descripcion</label>
            <textarea name="descripcion" id="descripcion" cols="30" rows="10" placeholder="Descripción de la categoria" required></textarea>
        </div>
        <div class="input-group">
            <label for="icono"><i class="fas fa-icons"></i> Icono</label>
            <input type="text" id="icono" name="icono" placeholder="Icono de la categoria" required>
        </div>
        <div class="input-group">
            <label for="">Biblioteca de iconos:</label>
            <a href="https://fontawesome.com/search?ic=free-collection" target="_blank">Ver biblioteca</a>
        </div>
    </div>

        

        <button type="submit" class="btn-primary">Registrar categoria</button>
    </form>
@endsection
