<?php

namespace App\Models;

use App\Traits\HasHashId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class FarmaciaDispensacaoItem extends Model
{
    use HasHashId, SoftDeletes;

    protected $table = 'farmacia_dispensacao_itens';

    protected $fillable = [
        'dispensacao_id',
        'produto_id',
        'lote_id',
        'quantidade_solicitada',
        'quantidade_dispensada',
        'preco_unitario',
        'valor_total',
        'observacoes',
        'status',
        'user_id_criacao',
        'user_id_atualizacao',
        'user_id_delete',
        'motivo_exclusao',
    ];

    protected $casts = [
        'quantidade_solicitada' => 'decimal:4',
        'quantidade_dispensada' => 'decimal:4',
        'preco_unitario' => 'decimal:2',
        'valor_total' => 'decimal:2',
    ];

    public function dispensacao(): BelongsTo
    {
        return $this->belongsTo(FarmaciaDispensacao::class, 'dispensacao_id');
    }

    public function produto(): BelongsTo
    {
        return $this->belongsTo(EstoqueProduto::class, 'produto_id');
    }

    public function lote(): BelongsTo
    {
        return $this->belongsTo(EstoqueLote::class, 'lote_id');
    }
}
