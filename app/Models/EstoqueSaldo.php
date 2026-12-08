<?php

namespace App\Models;

use App\Traits\HasHashId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EstoqueSaldo extends Model
{
    use HasHashId;

    protected $table = 'estoque_saldos';

    protected $fillable = [
        'produto_id',
        'lote_id',
        'local_id',
        'quantidade_disponivel',
        'quantidade_reservada',
        'quantidade_avariada',
    ];

    protected $casts = [
        'quantidade_disponivel' => 'decimal:4',
        'quantidade_reservada' => 'decimal:4',
        'quantidade_avariada' => 'decimal:4',
    ];

    public function produto(): BelongsTo
    {
        return $this->belongsTo(EstoqueProduto::class, 'produto_id');
    }

    public function lote(): BelongsTo
    {
        return $this->belongsTo(EstoqueLote::class, 'lote_id');
    }

    public function local(): BelongsTo
    {
        return $this->belongsTo(EstoqueLocal::class, 'local_id');
    }

    public function getQuantidadeLivreAttribute(): float
    {
        return (float) $this->quantidade_disponivel - (float) $this->quantidade_reservada;
    }
}
