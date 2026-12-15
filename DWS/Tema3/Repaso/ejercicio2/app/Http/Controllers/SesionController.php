<?php
namespace App\Http\Controllers;

use App\Datos\Catalogo;
use Illuminate\Http\Request;

class SesionController extends Controller
{
    public function index()
    {
        // Obtengo los datos y los paso a la vista del catálogo.
        return view('sesiones.index', ['sesiones' => Catalogo::todos()]);
    }

    public function detalle(int $id)
    {
        // Busco el elemento, compruebo si existe y muestro su ficha.
        $sesion = Catalogo::buscar($id);
        if ($sesion === null)
            abort(404);
        return view('sesiones.detalle', ['sesion' => $sesion]);
    }

    public function formulario(int $id)
    {
        // Busco el elemento, compruebo si existe y muestro el formulario.
        $sesion = Catalogo::buscar($id);
        if ($sesion === null) {
            abort(404);
        }
        return view('sesiones.formulario', ['sesion' => $sesion]);
    }


    public function guardar(Request $request, int $id)
    {
        // Compruebo el ID, valido los datos, calculo el importe y muestro la confirmación.
        $sesion = Catalogo::buscar($id);
        if ($sesion === null) {
            abort(404);
        }

        $datos = $request->validate([
            'nombre' => 'required|string|min:3|max:40',
            'tipo' => 'required|in:general,reducida',
            'cantidad' => 'required|integer|min:1|max:5',
        ]);

        $precio = $datos['tipo'] === 'general' ? $sesion['general'] : $sesion['reducida'];
        $cantidad = (int) $datos['cantidad'];
        $total = $precio * $cantidad;

        return view('sesiones.confirmacion', [
            'titulo' => $sesion['titulo'],
            'hora' => $sesion['hora'],
            'nombre' => $datos['nombre'],
            'tipo' => $datos['tipo'],
            'cantidad' => $cantidad,
            'precio' => $precio,
            'total' => $total,
        ]);
    }
}
