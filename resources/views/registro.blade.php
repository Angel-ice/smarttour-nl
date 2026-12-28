@extends('plantillaSesion')
@section('contenido')
    <form action="{{ route('registarUsuario') }}" method="POST">
        @csrf
        <h1>Crear cuenta</h1>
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
            <label for="nombre"><i class="fas fa-user"></i> Nombre Completo</label>
            <input type="text" id="nombre" name="name" placeholder="Ej. Juan Pérez" required>
        </div>

        <div class="input-group">
            <label for="correo"><i class="fas fa-envelope"></i> Correo Electrónico</label>
            <input type="email" id="correo" name="email" placeholder="correo@ejemplo.com" required>
        </div>

        <div class="input-group">
            <label for="tipo"><i class="fas fa-id-badge"></i> Tipo de Cuenta</label>
            <select id="tipo" name="tipo_cuenta">
                <option value="turista">Turista</option>
                <option value="empresa">Empresa</option>
            </select>
        </div>

        <div class="input-group">
            <label for="password"><i class="fas fa-lock"></i> Contraseña</label>
            <input type="password" id="password" name="password" placeholder="••••••••" required>
        </div>

        <div class="input-group">
            <label for="password_confirm"><i class="fas fa-lock"></i> Confirma Contraseña</label>
            <input type="password" id="password_confirm" name="password_confirmation" placeholder="••••••••" required>
        </div>

        <button type="submit" class="btn-primary">Crear Cuenta</button>
    </form>
    <p class="footer-text">¿Ya tienes cuenta? <a href="{{ route('iniciarSesion') }}">Inicia sesión</a></p>
@endsection
