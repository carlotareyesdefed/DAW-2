@extends('layouts.app')
@section('titulo', 'Confirmación')
@section('contenido')
<h1>Solicitud recibida</h1>
<p>{{ $nombre }} ha solicitado {{ $plazas }} plaza(s) para {{ $taller['nombre'] }}.</p>
<p>Importe total: {{ $total }} €</p>
<a href="{{ route('talleres.index') }}">Volver a talleres</a>
@endsection