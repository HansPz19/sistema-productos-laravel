<?php

namespace App\Http\Controllers\InventarioController;

use App\Http\Controllers\Controller;
use App\Models\Inventarios;
use App\Models\Productos;
use Illuminate\Http\Request;

class InventarioController extends Controller
{
    public function index()
    {
        $inventarios = Inventarios::with(['producto:id,nombre', 'categoria:id,nombre'])
        ->select('id', 'codigo', 'producto_id', 'categoria_id', 'unidades')
         ->get();
   
    return view('Inventarios.index', compact('inventarios'));

    }

    public function create()
    {
        $productos = Productos::select('id', 'nombre')->get();
    return view('inventarios.create', compact('productos'));
        
    }

    
     public function store(Request $request)
    {
        $request->validate([
            
            'producto_id' => 'required|string|max:50',
            'cantidad' => 'nullable|string|max:250',
          
        ]);

       

        

        return redirect()->route('inventarios.index')->with('success', '¡Iventario guardado correctamente!');
    }


}
