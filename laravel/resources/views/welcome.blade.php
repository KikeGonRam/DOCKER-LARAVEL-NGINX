@extends('layouts.app')

@section('titulo', 'Inicio')

@section('content')
<div class="py-4">
    <h1><i class="bi bi-people-fill"></i> Registro de usuarios</h1>
    <p class="lead">Aplicación de ejemplo de un entorno con Nginx, PHP-FPM y MariaDB sobre Docker Compose.</p>
    <a href="{{ route('usuarios.index') }}" class="btn btn-primary"><i class="bi bi-list-ul"></i> Ver usuarios</a>
    <a href="{{ route('usuarios.graficas') }}" class="btn btn-outline-primary"><i class="bi bi-bar-chart-fill"></i> Ver gráficas</a>
</div>
@endsection
