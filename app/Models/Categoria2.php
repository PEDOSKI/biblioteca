<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria2 extends Model
{
    protected $table = 'categoria2s';

    protected $fillable = [
        'nombre',
        'descripcion'
    ];

    public function libros()
    {
        return $this->hasMany(Libro::class);
    }
}
