@extends('plantilla')
@section('contenido')
<div class="pref-wrapper">

<div class="admin-header-actions">
    <form action="{{ route('logrosAdmin') }}" method="GET" class="search-form">
        <div class="search-wrapper">
            <i class="fas fa-search"></i>
            <input type="text" name="q" placeholder="Buscar usuarios..." value="{{ request('q') }}">
        </div>
        <button type="submit" class="btn-primary"><i class="fas fa-search"></i></button>
    </form>
    
    <a href="{{route('logrosAdminNuevo')}}" class="btn-success"><i class="fas fa-plus-circle"></i> Agregar nuevo usuario</a>
</div>

<div class="table-container">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Fecha de creacion</th>
                <th class="text-center">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($usuarios as $usuario)
                <tr>
                    <td class="fw-bold">{{ $usuario->name }}</td>
                    <td>{{ $usuario->email }}</td>
                    <td>{{ $usuario->tipo_cuenta }}</td>
                    <td>{{ $usuario->created_at->format('d/m/Y') }}</td>
                    <td class="table-actions">
                        <a href="" class="btn-icon btn-edit" title="Editar"><i class="fas fa-edit"></i></a>
                        <a href="" class="btn-icon btn-delete" title="Eliminar"><i class="fas fa-trash-alt"></i></a>
                    </td>
                </tr>
            @endforeach

            @if($usuarios->isEmpty())
                <tr>
                    <td colspan="3" class="empty-state">
                        <i class="fas fa-folder-open"></i>
                        <p>No se encontraron usuarios registrados.</p>
                    </td>
                </tr>
            @endif
        </tbody>
    </table>
</div>
</div>

@endsection