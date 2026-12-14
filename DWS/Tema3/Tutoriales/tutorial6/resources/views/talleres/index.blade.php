@extends('layouts.app')
@section('titulo', 'Talleres')
@section('contenido')
<h1>Talleres</h1>
<ul>
@foreach ($talleres as $taller)
    <li><a href="{{ route('talleres.detalle', ['id' => $taller['id']]) }}">{{ $taller['nombre'] }}</a> ({{ $taller['precio'] }} €)</li>
@endforeach
</ul>
@endsection