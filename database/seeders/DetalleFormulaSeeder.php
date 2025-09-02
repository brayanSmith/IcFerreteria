<?php

namespace Database\Seeders;

use App\Models\DetalleFormula;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class DetalleFormulaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DetalleFormula::factory()->count(50)->create(); // Crea 50 registros de DetalleFormula

    }
}
