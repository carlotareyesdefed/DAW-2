@extends('layouts.app')
@section('titulo', 'Ficha del taller')
@section('contenido')
<h1>{{ $taller['nombre'] }}</h1>
<p>Precio por plaza: {{ $taller['precio'] }} €</p>
<a href="{{ route('talleres.formulario', ['id' => $taller['id']]) }}">Solicitar plazas</a>
@endsection