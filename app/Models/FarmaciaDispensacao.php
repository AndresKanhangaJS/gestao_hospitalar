<?php

namespace App\Models;

use App\Traits\HasHashId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class FarmaciaDispensacao extends Model
{
    use SoftDeletes, HasHashId;

    protected $table = 'farmacia_dispensacoes';

    protected $fillable = [
        'codigo_dispensacao',
        'episodio_id',
        'paciente_id',
        'cliente_id',
        'user_id_criacao',
        'user_id_atualizacao',
        'user_id_delete',
        'motivo_exclusao',
        'situacao',
        'data_dispensacao',
        'observacoes',
        'total',
        'status',
    ];

    protected $casts = [
        'data_dispensacao' => 'datetime',
        'total' => 'decimal:2',
    ];

    public function itens(): HasMany
    {
        return $this->hasMany(FarmaciaDispensacaoItem::class, 'dispensacao_id');
    }

    public function episodio(): BelongsTo
    {
        return $this->belongsTo(Episodio::class, 'episodio_id');
    }

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class, 'paciente_id');
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(FaturacaoCliente::class, 'cliente_id');
    }
}

