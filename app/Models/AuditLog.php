<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Registo imutável de auditoria. Não tem updated_at e não deve ser editado.
 */
class AuditLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id', 'evento', 'auditable_type', 'auditable_id',
        'antes', 'depois', 'ip', 'user_agent', 'created_at',
    ];

    protected $casts = [
        'antes' => 'array',
        'depois' => 'array',
        'created_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Regista um evento manual (ex.: consulta de prontuário). */
    public static function registar(string $evento, \Illuminate\Database\Eloquent\Model $modelo): void
    {
        try {
            static::create([
                'user_id' => auth()->id(),
                'evento' => $evento,
                'auditable_type' => $modelo->getMorphClass(),
                'auditable_id' => $modelo->getKey(),
                'ip' => request()->ip(),
                'user_agent' => substr((string) request()->userAgent(), 0, 255),
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            report($e); // a auditoria nunca deve derrubar a operação clínica
        }
    }
}
