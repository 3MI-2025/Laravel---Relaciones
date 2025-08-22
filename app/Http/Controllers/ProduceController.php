<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produce;

class ProduceController extends Controller
{
    public function Create(Request $request)
    {
        $produce = new Produce();
        $produce->bebida_id = $request->post('bebida_id');
        $produce->fabrica_id = $request->post('fabrica_id');
        $produce->save();

        return $produce;
    }

    public function Index(Request $request)
    {
        $produce = Produce::all()
                    -> makeHidden([
                        'created_at', 
                        'updated_at',
                        'deleted_at',
                        'id'
                    ]);
        return $produce;
    }

    public function Details(Request $request, $id)
    {
        $produce = Produce::findOrFail($id);
        return $produce;
    }


}
