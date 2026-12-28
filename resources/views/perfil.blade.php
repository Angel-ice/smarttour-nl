@extends('plantilla')
@section('contenido')

<div class="profile-container">
    <div class="profile-card">
        <div class="profile-header">
            <h1>Mi Perfil</h1>
            <img src="https://ui-avatars.com/api/?name={{ $usuario->name }}&background=00d4ff&color=000" 
                 alt="Avatar de {{ $usuario->name }}" 
                 class="profile-avatar">
            
            <h2 class="profile-name">{{ $usuario->name }}</h2>
            <p class="profile-info"><i class="fas fa-envelope"></i> {{ $usuario->email }}</p>
            <p class="profile-info"><i class="fas fa-calendar-alt"></i> Miembro desde: {{ $usuario->created_at->format('d/m/Y') }}</p>
        </div>
        
        <div class="profile-actions">
            <a href="{{ route('preferencias') }}" class="btn-outline"><i class="fas fa-sliders-h"></i> Personalizar preferencias</a>
            <a href="{{ route('misComentarios') }}" class="btn-outline"><i class="fas fa-comments"></i> Mis comentarios</a>
            <a href="{{ route('sitiosVisitados') }}" class="btn-outline"><i class="fas fa-map-marker-alt"></i> Sitios visitados</a>
            <a href="{{ route('usuariosGlobales') }}" class="btn-outline"><i class="fa-solid fa-user"></i> Usuarios globales</a>
        </div>
    </div>
</div>
@endsection