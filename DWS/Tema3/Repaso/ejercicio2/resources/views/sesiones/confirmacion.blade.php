@extends('layouts.app')
@section('titulo', 'Confirmación')
@section('contenido')
<h1>Datos de la compra</h1>
<p>Cliente: {{ $nombre }}</p>
<p>Película: {{ $titulo }} </p>
<p>Hora: {{ $hora }}</p>
<p>Tipo de entrada: {{ $tipo }}</p>
<p>Cantidad: {{ $cantidad }}</p>
<p>Precio unitario: {{ $precio }} €</p>
<p>Total: {{ $total }} €</p>
<a href="{{ route('sesiones.index') }}">Volver a la cartelera</a>
@endsection