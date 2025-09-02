<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ingrediente extends Model
{
    //
    protected $table = 'ingredientes';
    protected $fillable = [
        'codigo_ingrediente',
        'nombre_ingrediente',
        'tipo_ingrediente',
    ];
}
