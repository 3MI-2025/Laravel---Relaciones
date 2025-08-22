<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fabrica;

class FabricaController extends Controller
{
    public function Create(Request $request)
    {
        $fabrica = new Fabrica();
        $fabrica->nombre = $request->post('nombre');
        $fabrica->direccion = $request->post('direccion');
        $fabrica->save();

        return $fabrica;
    }

    public function Index(Request $request)
    {
        $fabricas = Fabrica::with('Bebidas')
            ->get();
        return $fabricas;
    }

    public function Details(Request $request, $id)
    {
        $fabrica = Fabrica::findOrFail($id);
        return $fabrica;
    }
}
