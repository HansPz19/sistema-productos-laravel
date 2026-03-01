<?php

namespace App\Http\Controllers\ProductosController;

use App\Http\Controllers\Controller;
use App\Models\Categorias;
use App\Models\Productos;
use Illuminate\Http\Request;

class ProductosController extends Controller
{
   
public function index()
{
    $productos = Productos::with('categoria:id,nombre') 
        ->select('id', 'codigo', 'nombre', 'descripcion', 'imagen', 'categoria_id')
        ->get();

   
    return view('Productos.productos', compact('productos'));
}
    
   public function create()
{
    $categorias = Categorias::select('id', 'nombre')->get();
    return view('productos.create', compact('categorias'));

    /*Generar el codigo del producto para diferenciasr*/
    $codigoProducto = Productos::latest('id')->first();
    if($codigoProducto && preg_match('/PROD-(\d+)/', $codigoProducto->codigo, $coincidencias)) {
        $numero = intval($matches[1]) + 1;
        $nuevoCodigo = 'PROD-' . str_pad($numero, 4, '0', STR_PAD_LEFT);
    } else {
            $nuevoCodigo = 'PROD-0001';
    }
    return view('productos.create', compact('categorias', 'nuevoCodigo'));
}

     public function store(Request $request)
    {
        $request->validate([
            
            'nombre' => 'required|string|max:50',
            'descripcion' => 'nullable|string|max:250',
           'imagen' => 'required|image|mimes:png,jpg,jpeg,webp',
            'categoria_id' => 'required|exists:categorias,id', 
        ]);

        // Guardar imagen
        $file = $request->file('imagen');
        $name = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('imagenes'), $name);

            /*Generar el codigo del producto para diferenciasr*/
        $codigoProducto = Productos::latest('id')->first();
        if($codigoProducto && preg_match('/PROD-(\d+)/', $codigoProducto->codigo, $coincidencias)) {
            $numero = intval($coincidencias[1]) + 1;
            $codigo = 'PROD-' . str_pad($numero, 4, '0', STR_PAD_LEFT);
        } else {
                $codigo = 'PROD-0001';
        }

           Productos::create([
            'codigo' => $codigo,
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'imagen' => $name,
            'categoria_id' => $request->categoria_id,
            'estado' => true, // Por defecto, el producto está activo
        ]);
        

        return redirect()->route('productos.index')->with('success', '¡Producto guardado correctamente!');
    }
    
}

