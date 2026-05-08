<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mentor extends Model
{
    use HasFactory;

    protected $table = 'mentores';

    protected $fillable = [
        'user_id',
        'cedula_profesional',
        'linkedin_url',
        'especialidad',
        'empresa',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
