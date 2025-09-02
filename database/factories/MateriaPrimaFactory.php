<?php

namespace Database\Factories;

use App\Models\UnidadMedida;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MateriaPrima>
 */
class MateriaPrimaFactory extends Factory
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
            'nombre' => $this->faker->words(2, true), // Ej: "Harina Trigo"
            'descripcion' => $this->faker->sentence(),
            'unidad_medida_id' => UnidadMedida::inRandomOrder()->first()->id,
            'costo' => $this->faker->randomFloat(2, 100, 5000), // Entre 100 y 5000
            'codigo' => $this->faker->unique()->bothify('MP-###??'), // Ej: MP-123AB
        ];
    }
}
