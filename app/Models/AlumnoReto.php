<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class AlumnoReto extends Model
{
    protected $table = 'alumno_reto';

    protected $fillable = [
        'user_id',
        'reto_id',
        'started_at',
        'expires_at',
        'blocked_until',
        'status',
    ];

    protected $casts = [
        'started_at'    => 'datetime',
        'expires_at'    => 'datetime',
        'blocked_until' => 'datetime',
    ];

    /* ──── Constantes de estado ──── */
    const STATUS_PENDIENTE  = 'pendiente';
    const STATUS_PROGRESO   = 'progreso';
    const STATUS_ENTREGADO  = 'entregado';
    const STATUS_FALLADO    = 'fallado';
    const STATUS_BLOQUEADO  = 'bloqueado';

    const MAX_ACTIVE = 3;
    const BLOCK_HOURS = 72; // 3 días

    /**
     * Horas de duración según dificultad del reto.
     */
    const DIFFICULTY_HOURS = [
        'fácil'    => 12,
        'facil'    => 12,
        'media'    => 24,
        'medio'    => 24,
        'difícil'  => 36,
        'dificil'  => 36,
        'avanzada' => 48,
        'avanzado' => 48,
    ];

    /* ──── Relaciones ──── */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reto()
    {
        return $this->belongsTo(Reto::class);
    }

    /* ──── Scopes ──── */

    public function scopeEnProgreso($query)
    {
        return $query->where('status', self::STATUS_PROGRESO);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /* ──── Helpers ──── */

    /**
     * Verifica si el reto ha expirado y aplica la lógica de fallo.
     * Retorna true si se cambió a fallado/bloqueado.
     */
    public function checkAndApplyExpiry(): bool
    {
        if ($this->status !== self::STATUS_PROGRESO) {
            return false;
        }

        if ($this->expires_at && now()->greaterThan($this->expires_at)) {
            $this->update([
                'status'        => self::STATUS_FALLADO,
                'blocked_until' => now()->addHours(self::BLOCK_HOURS),
            ]);
            return true;
        }

        return false;
    }

    /**
     * Verifica si el bloqueo ya expiró.
     */
    public function isBlockExpired(): bool
    {
        return $this->blocked_until && now()->greaterThan($this->blocked_until);
    }

    /**
     * Verifica si el reto está activamente bloqueado.
     */
    public function isActivelyBlocked(): bool
    {
        return in_array($this->status, [self::STATUS_FALLADO, self::STATUS_BLOQUEADO])
            && $this->blocked_until
            && now()->lessThan($this->blocked_until);
    }

    /**
     * Obtiene las horas de duración para una dificultad dada.
     */
    public static function getHoursForDifficulty(string $difficulty): int
    {
        return self::DIFFICULTY_HOURS[strtolower(trim($difficulty))] ?? 12;
    }
}
