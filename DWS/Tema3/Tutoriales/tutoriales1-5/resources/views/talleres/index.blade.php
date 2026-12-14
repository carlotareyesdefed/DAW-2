@extends('layouts.app')
@section('titulo', 'Talleres')
@section('contenido')
<h1>Talleres del centro</h1>
@if (count($talleres) === 0)
<p>No hay talleres.</p>
@else
<ul>
@foreach ($talleres as $taller)
<li>
<a href="{{ route('talleres.detalle', ['id' => $taller['id']]) }}">
{{ $taller['nombre'] }}
</a>
</li>
@endforeach
</ul>
@endif
@endsection