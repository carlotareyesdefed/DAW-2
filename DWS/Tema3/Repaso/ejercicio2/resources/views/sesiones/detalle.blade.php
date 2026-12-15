@extends('layouts.app')
@section('titulo', 'Ficha de la sesión')
@section('contenido')
<h1>{{ $sesion['titulo'] }}</h1>
<p>Hora: {{ $sesion['hora'] }}</p>
<p>Tipo: {{ $sesion['tipo'] }}</p>
<p>Precio general: {{ $sesion['general'] }} €</p>
<p>Precio reducido: {{ $sesion['reducida'] }} €</p>
<a href="{{ route('sesiones.formulario', ['id' => $sesion['id']]) }}">Pedir entradas</a>
@endsection