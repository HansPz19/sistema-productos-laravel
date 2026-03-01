<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
     public function run()
    {
         DB::table('categorias')->insert([
            [
                'codigo'=> 'P001',
                'nombre' => 'Vegetal',
                'descripcion' => 'Tomate fresco y rojo',
            ],
            [
                'codigo'=> 'P002',
                'nombre' => 'Lacteos',
                'descripcion' => 'Pan saludable de trigo integral',
            ],
            [
                'codigo'=> 'P003',
                'nombre' => 'Jugos',
                'descripcion' => 'Jugo natural sin azúcar',

            ],
             
        ]);

        // Puedes agregar más productos aquí
    }
}
