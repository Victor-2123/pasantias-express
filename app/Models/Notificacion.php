<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notificacion extends Model
{
    protected $fillable = ['tipo', 'mensaje', 'color'];

    public function users()
    {
        return $this->belongsToMany(User::class, 'notificacion_user')
                    ->withPivot('is_deleted', 'read_at')
                    ->withTimestamps();
    }
}
