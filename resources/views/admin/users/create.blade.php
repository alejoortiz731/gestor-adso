@extends('layouts.app')

@section('title', 'Crear Aprendiz')

@section('content')

<h1>Crear Aprendiz</h1>

<form action="{{ route('aprendices.store') }}" method="POST" style="max-width: 500px; display: grid; gap: 14px;">
    @include('aprendices._form', [
        'aprendiz' => $aprendiz,
        'buttonText' => 'Guardar aprendiz',
    ])
</form>

<p style="margin-top: 16px;">
    <a href="{{ route('aprendices.index') }}" class="btn-link-muted">
        ← Volver al listado
    </a>
</p>

@endsection