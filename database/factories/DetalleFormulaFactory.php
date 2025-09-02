<?php

namespace Database\Factories;

use App\Models\DetalleFormula;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Formula;
use App\Models\MateriaPrima;


/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DetalleFormula>
 */
class DetalleFormulaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //

            'formula_id' => Formula::query()->inRandomOrder()->value('id') ?? Formula::factory()->create()->id,

            'materia_prima_id' => MateriaPrima::query()->inRandomOrder()->value('id') ?? MateriaPrima::factory()->create()->id,

            'cantidad' => $this->faker->randomFloat(2, 1, 100), // Cantidad entre 1 y 100


        ];
    }
}
