@extends('layouts.app')
@section('titulo', 'Solicitud')
@section('contenido')
<h1>Solicitud: {{ $taller['nombre'] }}</h1>
<form action="{{ route('talleres.guardar', ['id' => $taller['id']]) }}" method="post">
    @csrf
    <label>Nombre <input name="nombre" value="{{ old('nombre') }}"></label>
    @error('nombre') <p class="error">{{ $message }}</p> @enderror
    <label>Plazas <input type="number" name="plazas" value="{{ old('plazas', 1) }}"></label>
    @error('plazas') <p class="error">{{ $message }}</p> @enderror
    <button type="submit">Solicitar</button>
</form>
@endsection