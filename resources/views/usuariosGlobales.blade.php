@extends('plantilla')
@section('contenido')
    <div class="pref-wrapper">
        <div style="margin-bottom: 25px;">
            <a href="{{ route('perfil') }}" class="btn-back" style="margin-bottom: 15px;"> <i class="fas fa-arrow-left"></i>
                Volver a Mi Perfil
            </a>

        </div>

        <div class="comentarios-list">
            @foreach ($usuarios as $usuario)
                <div class="comentario-card">

                    <div class="comentario-content">
                        <h3 style="display: flex; align-items: center; gap: 10px;">
                            <img src="https://ui-avatars.com/api/?name={{ $usuario->name }}&background=00d4ff&color=000"
                                alt="Avatar" class="avatar">
                            {{ $usuario->name }} - {{ $usuario->xp }} XP
                        </h3>
                        <p class="texto">{{ $usuario->email }}</p>
                        <span class="fecha"><i class="fas fa-clock"></i>
                            {{ $usuario->created_at->format('d/m/Y H:i') }}</span>
                    </div>



                </div>
            @endforeach

            @if ($usuarios->isEmpty())
                <div class="sd-empty-state">
                    <i class="fas fa-user-friends"
                        style="font-size: 2rem; margin-bottom: 10px; color: var(--text-dim);"></i>
                    <p>No hay otros usuarios registrados.</p>
                </div>
            @endif
        </div>
    </div>
@endsection
