@extends('layouts.app')

@section('title', 'Gestión de Usuarios')

@section('content')
<h1>Gestión de Usuarios</h1>

<div class="toolbar">
    <a href="{{ route('admin.users.create') }}" class="button">+ Nuevo usuario</a>

    <form action="{{ route('admin.users.index') }}" method="GET" class="search-form">
        <input
            type="text"
            name="q"
            value="{{ $q }}"
            placeholder="Buscar por nombre o correo"
        >

        <select name="role">
            <option value="">Todos los roles</option>
            <option value="admin" @selected($role === 'admin')>Administrador</option>
            <option value="instructor" @selected($role === 'instructor')>Instructor</option>
            <option value="aprendiz" @selected($role === 'aprendiz')>Aprendiz</option>
        </select>

        <button type="submit">Filtrar</button>

        @if ($q !== '' || $role !== '')
            <a href="{{ route('admin.users.index') }}" class="btn-link-muted">Limpiar</a>
        @endif
    </form>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Rol</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($users as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->email }}</td>
                <td>
                    <span class="role-badge role-{{ $item->role }}">
                        {{ $item->role }}
                    </span>
                </td>
                <td class="actions">
                    <a href="{{ route('admin.users.edit', $item) }}" class="edit-button">Editar</a>

                    @if (auth()->id() !== $item->id)
                        <form
                            action="{{ route('admin.users.destroy', $item) }}"
                            method="POST"
                            onsubmit="return confirm('¿Eliminar este usuario?')"
                        >
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="danger-button">Eliminar</button>
                        </form>
                    @else
                        <span style="color: #64748b; font-size: 0.85rem; font-weight: 600;">(Sesión actual)</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">No se encontraron usuarios.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="pagination">
    {{ $users->links() }}
</div>
@endsection