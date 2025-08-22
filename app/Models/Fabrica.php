<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


class Fabrica extends Model
{
    use SoftDeletes, HasFactory;

    protected $hidden = [
        'created_at', 
        'updated_at',
        'deleted_at',
    ];

    public function Bebidas(): BelongsToMany
    {
        return $this->belongsToMany(Bebida::class, 'producen');
    }

}
