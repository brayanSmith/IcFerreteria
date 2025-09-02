<?php

namespace App\Livewire;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Ingrediente;

class IngredientesTable extends DataTableComponent
{
    protected $model = Ingrediente::class;

    public function configure(): void
    {
        $this->setPrimaryKey('id');
    }

    public function columns(): array
    {
        return [
            Column::make("Id", "id")
                ->sortable(),
            Column::make("Codigo ingrediente", "codigo_ingrediente")
                ->sortable(),
            Column::make("Nombre ingrediente", "nombre_ingrediente")
                ->sortable(),
            Column::make("Tipo ingrediente", "tipo_ingrediente")
                ->sortable(),
            Column::make("Created at", "created_at")
                ->sortable(),
            Column::make("Updated at", "updated_at")
                ->sortable(),
        ];
    }
}
