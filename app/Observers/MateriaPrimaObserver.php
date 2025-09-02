<?php

namespace App\Observers;
use App\Models\MateriaPrima;

class MateriaPrimaObserver
{
    //
    public function creating( MateriaPrima $materiaPrima)
    {
        // Aquí puedes agregar lógica antes de crear una materia prima
        $materiaPrima->sort = MateriaPrima::max('sort') + 1; // Asigna el siguiente valor de sort
    }
}
