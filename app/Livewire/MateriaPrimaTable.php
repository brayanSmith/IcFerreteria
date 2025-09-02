<?php

namespace App\Livewire;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\MateriaPrima;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Columns\ButtonGroupColumn;
use Rappasoft\LaravelLivewireTables\Views\Columns\LinkColumn;




use function Laravel\Prompts\search;


class MateriaPrimaTable extends DataTableComponent
{
    //protected $model = MateriaPrima::class;

    public function configure(): void
    {
        $this->setPrimaryKey('id');
    }

    public function columns(): array
    {
        return [
            Column::make("Id", "id")
                ->sortable()
                ->searchable(),
            Column::make("Nombre", "nombre")
                ->sortable()
                ->searchable(),
            Column::make("Descripcion", "descripcion")
                ->sortable()
                ->searchable(),
            Column::make("Unidad Medida", "unidadMedida.nombre")
                ->sortable()
                ->searchable(),
            Column::make("Costo", "costo")
                ->sortable(),
            Column::make("Codigo", "codigo")
                ->sortable(),
            Column::make('My one off column')
                ->label(
                    fn($row, Column $column)  => view('livewire.projects.action-columns')
                    ->with([
                        'row' => $row,
                        'column' => $column,
                    ])
                    ->render()
                )
                ->html(),

        ];
    }
    public function builder(): Builder
    {
        return MateriaPrima::query()->with('unidadMedida');
    }
}
