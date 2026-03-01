<?php

use App\Http\Controllers\ControllerCategoria\CategoriaController;
use App\Http\Controllers\InventarioController\InventarioController;
use App\Http\Controllers\PlatillosController\PlatillosController;
use App\Http\Controllers\ProductosController\ProductosController;
use App\Http\Controllers\SidebarController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/





Route::get('/', [SidebarController::class, 'index']);

////----Productos-----////
Route::get('/productos', [ProductosController::class, 'index'])->name('productos.index');
// Mostrar formulario (GET)
Route::get('/productos/create', [ProductosController::class, 'create'])->name('productos.create');
// Guardar producto (POST)
Route::post('/productos', [ProductosController::class, 'store'])->name('productos.store');

////----Categorias-----////
Route::get('/categorias', [CategoriaController::class, 'index'])->name('categorias.index');
Route::resource('categorias', CategoriaController::class);

////----Platillos-----////
Route::get('/platillos', [PlatillosController::class, 'index'])->name('platillos.index');

////----Inventario-----////
//Primero ruta de vista y luego la funcion del controlador y llama la vista//
Route::resource('inventarios', InventarioController::class);
Route::get('/inventarios',[InventarioController::class,'index'])->name('inventarios.index');
Route::get('/inventarios/create',[InventarioController::class,'create'])->name('inventarios.create');
Route::post('/inventarios', [InventarioController::class, 'store'])->name('inventarios.store');