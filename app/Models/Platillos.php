<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Productos;

class Platillos extends Model
{
    use HasFactory;

    protected $table = 'platillos';
    protected $fillable = [
        'codigo',
        'producto_id',
        'nombre',
        'precio',
        'descripcion',

    ];

    public function producto()
    {
        return $this->belongsTo(Productos::class, 'producto_id');
    }
}
