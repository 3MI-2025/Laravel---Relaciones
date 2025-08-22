<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bebida;

class BebidaController extends Controller
{

    public function Index(){
        $bebidas = Bebida::with("Oferta")->get();
        return $bebidas;
    }

    public function Insertar(Request $request){
        $bebida = new Bebida();
        $bebida->nombre = $request->post("nombre");
        $bebida->capacidad = $request->post("capacidad");
        $bebida->stock = $request->post("stock");
        $bebida->tipo = $request->post("tipo");
        $bebida->marca = $request->post("marca");
        $bebida->oferta_id = $request->post("oferta_id");
        $bebida->save();
        return $bebida;
    }

    public function Detalle(Request $request, $id){
        $bebida = Bebida::findOrFail($id); 
        return $bebida;
    }
   
    public function Eliminar(Request $request, $id){
        $bebida = Bebida::findOrFail($id);
        $bebida->delete();
        return [
            "mensaje" => "Bebida eliminada correctamente",
        ];
    }


    public function Editar(Request $request, $id){
        $bebida = Bebida::findOrFail($id);
        $bebida->nombre = $request->nombre;
        $bebida->capacidad = $request->capacidad;
        $bebida->stock = $request->stock;   
        $bebida->tipo = $request->tipo;
        $bebida->marca = $request->marca;
        $bebida->save();
        return $bebida;
    }
}