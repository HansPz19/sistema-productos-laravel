<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventarios extends Model
{
    use HasFactory;
     protected $table = 'inventarios';
      protected $fillable = [
        'codigo',
        'producto_id',
        'categoria_id',
        'unidades',
        
    ];

    public function categoria()
    {
      return $this->belongsTo(Categorias::class,'categoria_id');
    }
    public function producto()
    {
      return $this->belongsTo(Productos::class,'producto_id');
    }
}