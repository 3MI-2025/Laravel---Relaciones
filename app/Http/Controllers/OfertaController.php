<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Oferta;

class OfertaController extends Controller
{
    public function Create(Request $request)
    {
        $oferta = new Oferta();
        $oferta->nombre = $request->post('nombre');
        $oferta->descripcion = $request->post('descripcion');
        $oferta->save();

        return $oferta;
    }

    public function Index(Request $request)
    {
        $ofertas = Oferta::with("Bebidas")->get();
        return $ofertas;
    }

    public function Details(Request $request, $id)
    {
        $oferta = Oferta::findOrFail($id)  
            ->with('Bebidas') -> first();
        return $oferta ;
               
    }
}
