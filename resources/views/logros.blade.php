@extends('plantilla')
@section('contenido')

<div class="logros-container">
    
    <div class="logros-header">
        <h1>Mis Logros</h1>
        <p class="progreso-texto">
            Has desbloqueado <strong>{{ $logrosObtenidos->count() }}</strong> de <strong>{{ $logros->count() }}</strong> trofeos.
        </p>
        <div class="progress-bar-container">
            @php
                $porcentaje = $logros->count() > 0 ? ($logrosObtenidos->count() / $logros->count()) * 100 : 0;
            @endphp
            <div class="progress-bar-fill" style="width: {{ $porcentaje }}%;"></div>
        </div>
    </div>

    <div class="logros-grid">
        @foreach($logros as $logro)
            @php
                // Verificamos si el ID de este logro está en la colección de logros del usuario
                $desbloqueado = $logrosObtenidos->contains('id', $logro->id);
            @endphp

            <div class="logro-card {{ $desbloqueado ? 'unlocked' : 'locked' }}">
                <div class="logro-icon-wrapper">
                    @if($desbloqueado)
                        <i class="fas fa-medal"></i>
                    @else
                        <i class="fas fa-lock"></i>
                    @endif
                </div>
                
                <h3 class="logro-titulo">{{ $logro->nombre }}</h3>
                <p class="logro-desc">{{ $logro->descripcion }}</p>
                
                <div class="logro-status">
                    @if($desbloqueado)
                        <span class="badge-success"><i class="fas fa-check"></i> Obtenido</span>
                    @else
                        <span class="badge-pending">Falta por descubrir</span>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection