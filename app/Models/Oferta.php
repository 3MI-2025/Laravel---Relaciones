<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Oferta extends Model
{
    use SoftDeletes, HasFactory;

    public function Bebidas(): HasMany
    {
        return $this->hasMany(Bebida::class);
    }

}
