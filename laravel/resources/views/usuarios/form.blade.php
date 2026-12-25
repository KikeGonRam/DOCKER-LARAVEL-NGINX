{{-- Alta y edición: comparten los campos. --}}
@extends('layouts.app')

@php($titulo = $usuario->exists ? 'Editar Usuario' : 'Nuevo Usuario')
@section('titulo', $titulo)

@section('content')
<x-tarjeta :$titulo :icono="$usuario->exists ? 'pencil-square' : 'person-plus-fill'">
    <form action="{{ $usuario->exists ? route('usuarios.update', $usuario) : route('usuarios.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($usuario->exists)
            @method('PUT')
        @endif
        <x-campo nombre="nombre" etiqueta="Nombre" icono="person-fill" :valor="$usuario->nombre" maxlength="255" required />
        <x-campo nombre="apellido_paterno" etiqueta="Apellido Paterno" icono="person-vcard-fill" :valor="$usuario->apellido_paterno" maxlength="255" required />
        <x-campo nombre="apellido_materno" etiqueta="Apellido Materno" icono="person-vcard" :valor="$usuario->apellido_materno" maxlength="255" required />
        <x-campo nombre="fecha_nacimiento" etiqueta="Fecha de Nacimiento" icono="calendar-date" tipo="date" :valor="$usuario->fecha_nacimiento" required />
        <x-campo nombre="foto" etiqueta="Foto" icono="image" tipo="file" accept="image/*">
            @if ($usuario->exists)
                <img src="{{ $usuario->foto_url }}" alt="Foto actual" width="60" class="rounded-circle border border-2 mt-2">
            @endif
        </x-campo>
        <div class="text-end">
            <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> {{ $usuario->exists ? 'Actualizar' : 'Guardar' }}</button>
            <a href="{{ route('usuarios.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Cancelar</a>
        </div>
    </form>
</x-tarjeta>
@endsection
