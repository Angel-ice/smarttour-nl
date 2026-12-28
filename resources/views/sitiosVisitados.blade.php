@extends('plantilla')
@section('contenido')
<div class="pref-wrapper"> <div style="margin-bottom: 25px;">
        <a href="{{ route('perfil') }}" class="btn-back" style="margin-bottom: 15px;"> <i class="fas fa-arrow-left"></i> Volver a Mi Perfil
        </a>
    </div>

    <div class="comentarios-list">
        @foreach ($visitas as $comentario)
            <div class="comentario-card">
                
                <div class="comentario-content">
                    <h3><i class="fas fa-map-marker-alt" style="color: var(--accent-color);"></i> {{ $comentario->sitio->nombre }}</h3>
                
                    <span class="fecha"><i class="fas fa-clock"></i> {{ $comentario->created_at->format('d/m/Y H:i') }}</span>
                </div>
             

            </div>
        @endforeach

        @if($visitas->isEmpty())
            <div class="sd-empty-state"> 
                <i class="fa-solid fa-map" style="font-size: 2rem; margin-bottom: 10px; color: var(--text-dim);"></i>
                <p>No has visitado ningún sitio aún.</p>
            </div>
        @endif
    </div>
</div>
@endsection