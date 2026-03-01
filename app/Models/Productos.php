<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Productos extends Model
{
    use HasFactory;

      protected $table = 'productos';
      protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'categoria_id',
        'imagen',
    ];

    public function categoria()
    {
      return $this->belongsTo(Categorias::class,'categoria_id');
    }

    
}