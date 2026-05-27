<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    protected $fillable = [
        'titulo',
        'autor',
        'editorial',
        'anio',
        'categoria_id',
        'imagen'
    ];

   public function categoria()
    {
        return $this->belongsTo(Categoria2::class);
    }
}
