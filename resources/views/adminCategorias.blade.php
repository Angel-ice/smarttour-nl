@extends('plantilla')
@section('contenido')

<div class="admin-header-actions">
    <form action="{{ route('categoriasAdmin') }}" method="GET" class="search-form">
        <div class="search-wrapper">
            <i class="fas fa-search"></i>
            <input type="text" name="q" placeholder="Buscar categoras..." value="{{ request('q') }}">
        </div>
        <button type="submit" class="btn-primary"><i class="fas fa-search"></i></button>
    </form>
    
    <a href="{{route('categoriaNueva')}}" class="btn-success"><i class="fas fa-plus-circle"></i> Agregar nueva categoria</a>
</div>

<div class="table-container">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Descripcion</th>
                <th>Ultima modificacion</th>
                <th class="text-center">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categorias as $categoria)
                <tr>
                    <td class="fw-bold">{{ $categoria->nombre }}</td>
                    <td>{{ $categoria->descripcion }}</td>
                    <td>{{ $categoria->updated_at->format('d/m/Y H:i') }}</td>
                     <td class="table-actions">
                            <a href="{{ route('categoriasAdminEditar', $categoria->id) }}" class="btn-icon btn-edit"
                                title="Editar"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('categoriasAdminEliminar', $categoria->id) }}" method="POST"
                                class="form-eliminar" style="display: inline-block;">
                                @csrf
                                <button type="submit" class="btn-icon btn-delete" title="Eliminar">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                </tr>
            @endforeach

            @if($categorias->isEmpty())
                <tr>
                    <td colspan="4" class="empty-state">
                        <i class="fas fa-folder-open"></i>
                        <p>No se encontraron categorias registradas.</p>
                    </td>
                </tr>
            @endif
        </tbody>
    </table>
</div>


@endsection