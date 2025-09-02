<?php

namespace Database\Seeders;

use App\Models\UnidadMedida;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class UnidadMedidaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        UnidadMedida::create([
            'nombre' => 'Kilogramo',
            'abreviatura' => 'kg',
        ]);
        UnidadMedida::create([
            'nombre' => 'Metro',
            'abreviatura' => 'm',
        ]);
        UnidadMedida::create([
            'nombre' => 'Litro',
            'abreviatura' => 'L',
        ]);
        UnidadMedida::create([
            'nombre' => 'Centímetro',
            'abreviatura' => 'cm',
        ]);
        UnidadMedida::create([
            'nombre' => 'Milímetro',
            'abreviatura' => 'mm',
        ]);
        UnidadMedida::create([
            'nombre' => 'Pulgada',
            'abreviatura' => 'in',
        ]);
        UnidadMedida::create([
            'nombre' => 'Gramo',
            'abreviatura' => 'g',
        ]);
        UnidadMedida::create([
            'nombre' => 'Metro cuadrado',
            'abreviatura' => 'm²',
        ]);
         UnidadMedida::create([
            'nombre' => 'Unidad',
            'abreviatura' => 'u'
        ]);
    }
}
