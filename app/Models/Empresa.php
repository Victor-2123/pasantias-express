<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    protected static function booted()
    {
        static::created(function ($empresa) {
            \App\Models\Notificacion::create([
                'tipo' => 'empresa',
                'mensaje' => 'Nueva empresa afiliada: ' . $empresa->nombre,
                'color' => 'morado'
            ]);
        });
    }

    public function retos()
    {
        return $this->hasMany(Reto::class);
    }

    public function getMaestriaPara($user_id)
    {
        $totalRetos = $this->retos()->count();
        if ($totalRetos === 0) return 0;

        $retosCompletados = \App\Models\Submission::where('user_id', $user_id)
            ->whereIn('challenge_title', $this->retos()->pluck('titulo'))
            ->where('score', '>=', 80)
            ->count();

        return round(($retosCompletados / $totalRetos) * 100);
    }
}
