@extends('plantilla')
@section('contenido')
<div class="pref-wrapper"> <div style="margin-bottom: 25px;">
        <a href="{{ route('perfil') }}" class="btn-back" style="margin-bottom: 15px;"> <i class="fas fa-arrow-left"></i> Volver a Mi Perfil
        </a>

    </div>

    <div class="comentarios-list">
        @foreach ($comentarios as $comentario)
            <div class="comentario-card">
                
                <div class="comentario-content">
                    <h3><i class="fas fa-map-marker-alt" style="color: var(--accent-color);"></i> {{ $comentario->sitio->nombre }}</h3>
                    <p class="texto">{{ $comentario->comentario }}</p>
                    <span class="fecha"><i class="fas fa-clock"></i> {{ $comentario->created_at->format('d/m/Y H:i') }}</span>
                </div>
                
                <div class="comentario-actions">
                    <form action="{{ route('eliminarComentario') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="comentario_id" value="{{ $comentario->id }}">
                        <button type="submit" class="btn-danger"><i class="fas fa-trash-alt"></i> Eliminar</button>
                    </form>
                </div>

            </div>
        @endforeach

        @if($comentarios->isEmpty())
            <div class="sd-empty-state"> 
                <i class="fas fa-comment-slash" style="font-size: 2rem; margin-bottom: 10px; color: var(--text-dim);"></i>
                <p>No has dejado ningún comentario aún.</p>
            </div>
        @endif
    </div>
</div>
@endsection