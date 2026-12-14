<?php
namespace App\Http\Controllers;
use App\Datos\Catalogo;
use Illuminate\Http\Request;

class TallerController extends Controller
{
    public function index()
    {
        return view('talleres.index', ['talleres' => Catalogo::todos()]);
    }

    public function detalle(int $id)
    {
        $taller = Catalogo::buscar($id);
        if ($taller === null)
            abort(404);
        return view('talleres.detalle', ['taller' => $taller]);
    }

    public function formulario(int $id)
    {
        $taller = Catalogo::buscar($id);
        if ($taller === null)
            abort(404);
        return view('talleres.formulario', ['taller' => $taller]);
    }

    public function guardar(Request $request, int $id)
    {
        $taller = Catalogo::buscar($id);
        if ($taller === null)
            abort(404);
        $datos = $request->validate([
            'nombre' => 'required|string|min:3|max:40',
            'plazas' => 'required|integer|min:1|max:4',
        ]);
        $plazas = (int) $datos['plazas'];
        $total = $taller['precio'] * $plazas;
        return view('talleres.confirmacion', [
            'taller' => $taller,
            'nombre' => $datos['nombre'],
            'plazas' => $plazas,
            'total' => $total,
        ]);
    }
}