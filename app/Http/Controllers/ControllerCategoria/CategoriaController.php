<?php

namespace App\Http\Controllers\ControllerCategoria;

use App\Http\Controllers\Controller;
use App\Models\Categorias;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
            $categorias=Categorias::select('id','codigo','nombre','descripcion')
        ->get();
        // 
          return view("Categorias.categorias",["categorias"=>$categorias]);
    }

    public function create()
    {
        return view("Categorias.create");
    }
    public function store(Request $request)
{
    $request->validate([
        'nombre' => 'required|max:100',
        'descripcion' => 'nullable|max:255',
    ]);

    /* Generar código automático */
    $ultima = Categorias::latest('id')->first();

    if ($ultima && preg_match('/CAT-(\d+)/', $ultima->codigo, $coincidencias)) {
        $numero = intval($coincidencias[1]) + 1;
        $nuevoCodigo = 'CAT-' . str_pad($numero, 4, '0', STR_PAD_LEFT);
    } else {
        $nuevoCodigo = 'CAT-0001';
    }

    Categorias::create([
        'codigo' => $nuevoCodigo,
        'nombre' => $request->nombre,
        'descripcion' => $request->descripcion,
    ]);

    return redirect()->route('categorias.index')
                     ->with('success', 'Categoría creada correctamente');
}

    

  
}
