<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotaClinica extends Model
{
    use \App\Traits\Auditable;
    use SoftDeletes;

    protected $table = 'notas_clinicas';

    protected $fillable = [
        'episodio_id', 'user_id_criacao', 'user_id_atualizacao',
        'queixa_principal', 'historia_doenca', 'exame_fisico',
        'diagnostico_hipotese', 'plano_tratamento', 'status', 'situacao',
        'motivo_exclusao', 'user_id_delete', 'user_id_atualizacao',
        'versao', 'motivo_ultima_edicao'
    ];

    /** Versões anteriores desta nota, da mais recente para a mais antiga. */
    public function versoes()
    {
        return $this->hasMany(NotaClinicaVersao::class, 'nota_clinica_id')->orderByDesc('versao');
    }

    public function criador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id_criacao');
    }
    
    public function episodio(): BelongsTo
    {
        return $this->belongsTo(Episodio::class, 'episodio_id');
    }

    public function autor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id_criacao');
    }
}
