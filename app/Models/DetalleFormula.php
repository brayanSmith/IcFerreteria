<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetalleFormula extends Model
{
    //
    use HasFactory;
    protected $table = 'detalles_formulas';
    protected $fillable = [
        'formula_id',
        'materia_prima_id',
        'cantidad',
    ];
}
