<?php

namespace App\Models;

use App\Traits\HasHashId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstoqueLote extends Model
{
    use \App\Traits\Auditable;
    use SoftDeletes, HasHashId;

    protected $table = 'estoque_lotes';

    protected $fillable = [
        'produto_id',
        'lote_codigo',
        'data_fabricacao',
        'data_validade',
        'quantidade_inicial',
        'fornecedor_nome',
        'documento_entrada',
        'numero_registo',
        'custo_unitario_entrada',
        'status',
        'bloqueado',
        'motivo_bloqueio',
        'user_id_criacao',
        'user_id_atualizacao',
        'user_id_delete',
        'motivo_exclusao',
    ];

    protected $casts = [
        'data_fabricacao' => 'date',
        'data_validade' => 'date',
        'quantidade_inicial' => 'decimal:4',
        'custo_unitario_entrada' => 'decimal:4',
        'bloqueado' => 'boolean',
    ];

    public function produto(): BelongsTo
    {
        return $this->belongsTo(EstoqueProduto::class, 'produto_id');
    }

    public function movimentos(): HasMany
    {
        return $this->hasMany(EstoqueMovimento::class, 'lote_id');
    }

    public function saldos(): HasMany
    {
        return $this->hasMany(EstoqueSaldo::class, 'lote_id');
    }

    public function reservas(): HasMany
    {
        return $this->hasMany(EstoqueReserva::class, 'lote_id');
    }

    public function scopeActivos($query)
    {
        return $query->where('status', 'activo')
            ->where('bloqueado', false);
    }

    public function getEstaVencidoAttribute(): bool
    {
        return $this->data_validade !== null && $this->data_validade->isPast();
    }
}
