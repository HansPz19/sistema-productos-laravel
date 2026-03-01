<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Compras extends Model
{
    use HasFactory;

      protected $table = 'compras';
    protected $fillable = [
        'codigo',
        'producto_id',
        'peso',
        'precio',
        'total',
        'fecha',
    ];

    public function producto()
    {
        return $this->belongsTo(Productos::class, 'producto_id');
    }

}
