<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carrera extends Model
{
    protected static function booted()
    {
        static::created(function ($carrera) {
            \App\Models\Notificacion::create([
                'tipo' => 'carrera',
                'mensaje' => 'Nueva carrera agregada: ' . $carrera->nombre,
                'color' => 'azul'
            ]);
        });
    }
}
