<?php

namespace App\Traits;

use App\Models\AuditLog;

/**
 * Regista criação, alteração e eliminação do modelo em audit_logs.
 */
trait Auditable
{
    /** Campos que nunca devem ser guardados na auditoria. */
    protected static array $auditExcluir = ['password', 'remember_token', 'updated_at', 'created_at'];

    public static function bootAuditable(): void
    {
        static::created(fn ($m) => static::auditar('created', $m, null, $m->getAttributes()));

        static::updated(function ($m) {
            $mudancas = $m->getChanges();
            $antes = array_intersect_key($m->getOriginal(), $mudancas);
            static::auditar('updated', $m, $antes, $mudancas);
        });

        static::deleted(fn ($m) => static::auditar('deleted', $m, $m->getOriginal(), null));
    }

    protected static function auditar(string $evento, $modelo, ?array $antes, ?array $depois): void
    {
        $limpar = fn (?array $d) => $d === null ? null
            : array_diff_key($d, array_flip(static::$auditExcluir));

        $antes = $limpar($antes);
        $depois = $limpar($depois);

        if ($evento === 'updated' && empty($depois)) {
            return;
        }

        try {
            AuditLog::create([
                'user_id' => auth()->id(),
                'evento' => $evento,
                'auditable_type' => $modelo->getMorphClass(),
                'auditable_id' => $modelo->getKey(),
                'antes' => $antes,
                'depois' => $depois,
                'ip' => request()->ip(),
                'user_agent' => substr((string) request()->userAgent(), 0, 255),
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            // Tabela ainda não migrada ou falha de BD: não bloquear a operação
            report($e);
        }
    }
}
