@extends('plantilla')
@section('contenido')
    <div class="pref-wrapper">
        <div class="comentarios-list">
            <div class="comentario-card">

                <div class="comentario-content">
                    <h3 style="display: flex; align-items: center; gap: 10px;">
                      
                Agregar un sitio nuevo
                    </h3>
              <button class="btn-outline"><i class="fas fa-plus"></i>
                <a href="{{ route('agregarSitio') }}" style="color: inherit; text-decoration: none;">20 monedas</a>
            </button>
                     
                </div>

            </div>
            <div class="comentario-card">

                <div class="comentario-content">
                    <h3 style="display: flex; align-items: center; gap: 10px;">
                      
                Agregar un evento
                    </h3>
                    <button class="btn-outline"><i class="fas fa-plus"></i>
                    <a href="{{ route('eventosCanje') }}" style="color: inherit; text-decoration: none;">20 monedas</a></button>
             
                     
                </div>

            </div>
            
        </div>
    </div>
@endsection
