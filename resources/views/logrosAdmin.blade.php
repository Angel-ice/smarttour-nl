@extends('plantilla')
@section('contenido')
<div class="pref-wrapper">
    <div class="admin-header-actions">
        <form action="{{ route('logrosAdmin') }}" method="GET" class="search-form">
            <div class="search-wrapper">
                <i class="fas fa-search"></i>
                <input type="text" name="q" placeholder="Buscar logros..." value="{{ request('q') }}">
            </div>
            <button type="submit" class="btn-primary"><i class="fas fa-search"></i></button>
        </form>

        <a href="{{ route('logrosAdminNuevo') }}" class="btn-success"><i class="fas fa-plus-circle"></i> Agregar nuevo
            logro</a>
    </div>

    <div class="table-container">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>XP</th>
                    <th>Monedas</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($logros as $logro)
                    <tr>
                        <td>{{ $logro->id }}</td>
                        <td class="fw-bold">{{ $logro->nombre }}</td>
                        <td>{{ $logro->descripcion }}</td>
                        <td>{{ $logro->xp }}</td>
                        <td>{{ $logro->monedas }}</td>
                        <td class="table-actions">
                            <a href="{{ route('logrosAdminEditar', $logro->id) }}" class="btn-icon btn-edit"
                                title="Editar"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('logrosAdminEliminar', $logro->id) }}" method="POST"
                                class="form-eliminar" style="display: inline-block;">
                                @csrf
                                <button type="submit" class="btn-icon btn-delete" title="Eliminar">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach

                @if ($logros->isEmpty())
                    <tr>
                        <td colspan="5" class="empty-state">
                            <i class="fas fa-folder-open"></i>
                            <p>No se encontraron logros registrados.</p>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
    <script>
    // Seleccionar todos los formularios que tengan la clase 'form-eliminar'
    const formulariosEliminar = document.querySelectorAll('.form-eliminar');

    formulariosEliminar.forEach(formulario => {
        formulario.addEventListener('submit', function(e) {
            e.preventDefault(); // Detiene el envío inmediato del formulario

            Swal.fire({
                title: '¿Estás seguro?',
                text: "¡Esta acción no se puede deshacer y el logro desaparecerá!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff4757', // Tu rojo de peligro
                cancelButtonColor: '#2a2a2a',  // Tu color de borde oscuro
                confirmButtonText: '<i class="fas fa-trash"></i> Sí, eliminar',
                cancelButtonText: 'Cancelar',
                background: '#1a1a1a',         // Tu fondo de tarjeta oscuro
                color: '#ffffff',              // Tu texto blanco
                customClass: {
                    // Le agregamos un resplandor rojo al popup para que se vea premium
                    popup: 'border border-danger shadow-lg' 
                }
            }).then((result) => {
                // Si el usuario hace clic en "Sí, eliminar"
                if (result.isConfirmed) {
                    // Ahora sí, enviamos el formulario a Laravel
                    this.submit(); 
                }
            });
        });
    });
</script>
@endsection
