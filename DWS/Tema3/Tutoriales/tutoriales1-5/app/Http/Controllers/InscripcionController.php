<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InscripcionController extends Controller
{
    public function formulario()
    {
        return view('inscripcion.formulario');
    }
    
    public function guardar(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|min:3|max:40',
            'plazas' => 'required|integer|min:1|max:4',
        ]);
        return view('inscripcion.confirmacion', [
            'nombre' => $datos['nombre'],
            'plazas' => (int) $datos['plazas'],
        ]);
    }
}
