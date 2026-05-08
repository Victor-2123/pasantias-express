<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reto extends Model
{
    protected $fillable = [
        'titulo', 'carrera', 'dif', 'cat', 'empresa_id', 'carrera_id',
        'instrucciones_tipo', 'contenido_texto', 'archivo_instrucciones',
        'tags', 'status', 'mentor_id'
    ];

    protected $casts = [
        'tags' => 'array',
    ];

    public function empresa()
    {
        return $this->belongsTo(Empresa::class);
    }

    public function carrera()
    {
        return $this->belongsTo(Carrera::class);
    }
}
