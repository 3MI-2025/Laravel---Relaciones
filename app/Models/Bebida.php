<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Bebida extends Model
{
    use SoftDeletes;

    // SELECT * FROM bebidas 
    // JOIN ofertas ON bebidas.oferta_id = ofertas.id
    // WHERE bebida.id = XX;
    public function Oferta(): BelongsTo
    {
        return $this->belongsTo(Oferta::class, 'oferta_id');
    }
}
