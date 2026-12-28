@extends('plantilla')
@section('contenido')
<div class="pref-wrapper">
<div class="admin-header-actions">
    <form action="{{ route('logrosAdmin') }}" method="GET" class="search-form">
        <div class="search-wrapper">
            <i class="fas fa-search"></i>
            <input type="text" name="q" placeholder="Buscar sitios..." value="{{ request('q') }}">
        </div>
        <button type="submit" class="btn-primary"><i class="fas fa-search"></i></button>
    </form>
</div>

<div class="table-container">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Visitas</th>
                <th>Agregador por</th>
                <th>Estado</th>
                <th class="text-center">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sitios as $sitio)
                <tr>
                    <td class="fw-bold">{{ $sitio->nombre }}</td>
                    <td>{{ $sitio->visitas->count() }}</td>
                    <td>{{ $sitio->user->name }}</td>
                    <td>
                        @if($sitio->aprobado)
                            <span class="badge bg-success">Aprobado</span>
                        @else
                            <span class="badge bg-warning">Pendiente</span>
                        @endif
                    </td>

                    <td class="table-actions">
                        <a href="{{route('sitiosAdminVer', ['id' => $sitio->id])}}" class="btn-icon btn-edit" title="Editar"><i class="fa-solid fa-eye"></i></a>
                       
                    </td>
                </tr>
            @endforeach

            @if($sitios->isEmpty())
                <tr>
                    <td colspan="3" class="empty-state">
                        <i class="fas fa-folder-open"></i>
                        <p>No se encontraron sitios registrados.</p>
                    </td>
                </tr>
            @endif
        </tbody>
    </table>
</div>
</div>


@endsection