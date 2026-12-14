<form method="post" action="{{ route('inscripcion.guardar') }}">
@csrf
<label>Nombre <input name="nombre" value="{{ old('nombre') }}"></label>
@error('nombre') <p>{{ $message }}</p> @enderror
<label>Plazas <input type="number" name="plazas" value="{{ old('plazas', 1) }}"></label>
@error('plazas') <p>{{ $message }}</p> @enderror
<button type="submit">Confirmar</button>
</form>