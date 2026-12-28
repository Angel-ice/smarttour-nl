@extends('plantilla')
@section('contenido')

<div class="pref-wrapper">
    <a href="{{ route('perfil') }}" class="btn-back">
        <i class="fas fa-arrow-left"></i> Volver a Mi Perfil
    </a>

    <div class="sd-header">
        <h1>Intereses de SmartTour</h1>
        <p class="sd-description">Selecciona un máximo de 3 categorías para personalizar tu experiencia en el mapa.</p>
    </div>

    <form action="{{ route('guardarPreferencias') }}" method="POST" class="pref-form">
        @csrf
        <div class="categorias-grid">
            @foreach($categoria as $cat)
                <div class="categoria-card">
                    <input type="checkbox" 
                           id="categoria_{{ $cat->id }}" 
                           name="categorias[]" 
                           value="{{ $cat->id }}"
                           class="cat-checkbox"
                           {{ in_array($cat->id, $misCategoriasIds) ? 'checked' : '' }}>
                    
                    <label for="categoria_{{ $cat->id }}" class="cat-label">
                        <i class="{{ $cat->icono ?? 'fas fa-map-marker-alt' }}"></i>
                        <span>{{ $cat->nombre }}</span>
                    </label>
                </div>
            @endforeach
        </div>
        
        <div style="margin-top: 30px; text-align: center;">
            <button type="submit" class="btn-primary" id="btn-guardar">
                <i class="fas fa-save"></i> Guardar preferencias
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const checkboxes = document.querySelectorAll('.cat-checkbox');
    const maxLimit = 3;

    checkboxes.forEach(box => {
        box.addEventListener('change', function() {
            const checkedCount = document.querySelectorAll('.cat-checkbox:checked').length;
            
            if (checkedCount > maxLimit) {
                this.checked = false;
                // Opcional: Una alerta rápida de SweetAlert si lo tienes instalado
                Swal.fire({
                    icon: 'warning',
                    title: 'Límite alcanzado',
                    text: 'Solo puedes elegir un máximo de 3 categorías.',
                    background: '#1a1a1a',
                    color: '#ffffff',
                    confirmButtonColor: '#00d4ff'
                });
            }
        });
    });
});
</script>
@endsection