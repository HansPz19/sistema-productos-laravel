<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\Productos;
use Illuminate\Support\Facades\DB;

class ProductoSeeder extends Seeder
{
    public function run()
    {
         DB::table('productos')->insert([
            [
                'codigo'=> 'P001',
                'nombre' => 'Tomate',
                'descripcion' => 'Tomate fresco y rojo',
                'categoria_id' => '1',
                'imagen' => '',
            ],
            [
                'codigo'=> 'P002',
                'nombre' => 'Pan Integral',
                'descripcion' => 'Pan saludable de trigo integral',
                'categoria_id' => '1',
                'imagen' => '',
                
            ],
            
        ]);

        // Puedes agregar más productos aquí
    }
}