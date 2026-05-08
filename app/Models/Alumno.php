<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    use HasFactory;

    protected $table = 'alumnos';

    protected $fillable = [
        'user_id',
        'carrera',
        'semestre',
        'universidad',
        'biography',
        'test_completed',
        'vocational_area',
        'recent_activities',
    ];

    protected $casts = [
        'test_completed'    => 'boolean',
        'recent_activities' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
