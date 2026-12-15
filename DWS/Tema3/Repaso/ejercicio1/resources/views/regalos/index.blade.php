@extends('layouts.app')
@section('titulo', 'Regalos')
@section('contenido')
<h1>Regalos</h1>
<ul>
@foreach ($regalos as $regalo)
    <li>
        <a href="{{ route('regalos.detalle', ['id' => $regalo['id']]) }}">{{ $regalo['nombre'] }}</a> ({{ $regalo['precio'] }} €)
            @if ($regalo['tipo'] === 'especial')
                <span>Edición especial</span>
            @endif
    </li>
@endforeach
</ul>
@endsection