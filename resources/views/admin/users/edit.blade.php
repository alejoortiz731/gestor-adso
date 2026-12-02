@extends('layouts.app')

@section('title', 'Editar Usuario')

@section('content')
<h1>Editar Usuario: {{ $user->name }}</h1>

@if ($errors->any())
    <div class="danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.users.update', $user) }}" method="POST" style="display: grid; gap: 12px; max-width: 450px;">
    @csrf
    @method('PUT')

    <label>
        Nombre:
        <input type="text" name="name" value="{{ old('name', $user->name) }}" required style="width: 100%;">
    </label>

    <label>
        Correo electrónico:
        <input type="email" name="email" value="{{ old('email', $user->email) }}" required style="width: 100%;">
    </label>

    <label>
        Rol:
        <select name="role" required style="width: 100%;">
            <option value="aprendiz" @selected(old('role', $user->role) === 'aprendiz')>Aprendiz</option>
            <option value="instructor" @selected(old('role', $user->role) === 'instructor')>Instructor</option>
            <option value="admin" @selected(old('role', $user->role) === 'admin')>Administrador</option>
        </select>
    </label>

    <label>
        Nueva contraseña (dejar vacío para mantener la actual):
        <input type="password" name="password" style="width: 100%;">
    </label>

    <label>
        Confirmar nueva contraseña:
        <input type="password" name="password_confirmation" style="width: 100%;">
    </label>

    <div style="display: flex; gap: 10px;">
        <button type="submit">Actualizar usuario</button>
        <a href="{{ route('admin.users.index') }}">Cancelar</a>
    </div>
</form>
@endsection 