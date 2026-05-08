<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'profile_photo_url',
        'skills',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'skills' => 'array',
        ];
    }

    public function alumno()
    {
        return $this->hasOne(Alumno::class);
    }

    public function mentor()
    {
        return $this->hasOne(Mentor::class);
    }

    public function isAlumno(): bool
    {
        return $this->role === 'alumno';
    }

    public function isMentor(): bool
    {
        return $this->role === 'mentor';
    }

    public function notificaciones()
    {
        return $this->belongsToMany(Notificacion::class, 'notificacion_user')
                    ->withPivot('is_deleted', 'read_at')
                    ->withTimestamps();
    }
}
