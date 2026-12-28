@extends('plantillaSesion')
@section('contenido')
    <form action="{{route('sesion')}}" method="POST">
    @csrf
    

        <h1>Iniciar sesion</h1>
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
        <div class="input-group">
            <label for="correo"><i class="fas fa-envelope"></i> Correo Electrónico</label>
            <input type="email" id="correo" name="email" placeholder="correo@ejemplo.com" required>
        </div>

        <div class="input-group">
            <label for="password"><i class="fas fa-lock"></i> Contraseña</label>
            <input type="password" id="password" name="password" placeholder="••••••••" required>
        </div>


        <button type="submit" class="btn-primary">Iniciar sesion</button>
    </form>
    <p class="footer-text">¿Aun no tienes una cuenta? <a href="{{ route('registro') }}">Registrate gratis</a></p>
@endsection
