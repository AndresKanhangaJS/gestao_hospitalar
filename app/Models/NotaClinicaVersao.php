<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Versão anterior de uma nota clínica. Imutável: não pode ser alterada nem apagada.
 */
class NotaClinicaVersao extends Model
{
    protected $table = 'notas_clinicas_versoes';

    public $timestamps = false;

    protected $guarded = [];

    protected $casts = [
        'versao_criada_em' => 'datetime',
        'created_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::updating(fn () => false);
        static::deleting(fn () => false);
    }

    public function nota()
    {
        return $this->belongsTo(NotaClinica::class, 'nota_clinica_id');
    }

    public function autor()
    {
        return $this->belongsTo(User::class, 'autor_versao_id');
    }

    public function substituidaPor()
    {
        return $this->belongsTo(User::class, 'substituida_por_id');
    }
}
