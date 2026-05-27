<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $fillable = [
        'alumno_id',
        'libro_id',
        'fecha'
    ];

    public function alumno()
    {
        return $this->belongsTo(Alumno::class);
    }
}
