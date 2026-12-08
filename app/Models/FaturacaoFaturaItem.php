<?php

namespace App\Models;

use App\Traits\HasHashId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class FaturacaoFaturaItem extends Model
{
    use HasHashId, SoftDeletes;

    protected $table = 'faturacao_fatura_itens';

    protected $fillable = [
        'fatura_id',
        'tipo_item',
        'produto_id',
        'farmacia_dispensacao_item_id',
        'descricao',
        'quantidade',
        'preco_unitario',
        'total_item',
        'status',
        'user_id_criacao',
        'user_id_atualizacao',
        'user_id_delete',
        'motivo_exclusao',
    ];

    protected $casts = [
        'quantidade' => 'decimal:4',
        'preco_unitario' => 'decimal:2',
        'total_item' => 'decimal:2',
    ];

    public function fatura(): BelongsTo
    {
        return $this->belongsTo(FaturacaoFatura::class, 'fatura_id');
    }

    public function produto(): BelongsTo
    {
        return $this->belongsTo(EstoqueProduto::class, 'produto_id');
    }

    public function farmaciaDispensacaoItem(): BelongsTo
    {
        return $this->belongsTo(FarmaciaDispensacaoItem::class, 'farmacia_dispensacao_item_id');
    }
}
