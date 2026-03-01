<?php

namespace App\Http\Controllers\PlatillosController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Platillos;
use App\Models\Productos;



class PlatillosController extends Controller
{
   public function index()
{
    $platillos = Platillos::with(['producto:id,nombre'])
        ->select('id','nombre')
        ->get();

    $productos = Productos::select('id','nombre')->get();

    return view("Platillos.index", compact('platillos','productos'));
}
}
