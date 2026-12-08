<?php

namespace App\Models;

use App\Traits\HasHashId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EstoqueMovimento extends Model
{
    use \App\Traits\Auditable;
    use HasHashId;

    protected $table = 'estoque_movimentos';

    protected $fillable = [
        'produto_id',
        'lote_id',
        'local_origem_id',
        'local_destino_id',
        'tipo_movimento',
        'natureza_movimento',
        'quantidade',
        'custo_unitario',
        'referencia_tipo',
        'referencia_id',
        'reserva_id',
        'observacoes',
        'user_id_criacao',
        'status',
        'data_movimento',
        'afeta_saldo',
        'gerado_automaticamente',
    ];

    protected $casts = [
        'quantidade' => 'decimal:4',
        'custo_unitario' => 'decimal:4',
        'data_movimento' => 'datetime',
        'afeta_saldo' => 'boolean',
        'gerado_automaticamente' => 'boolean',
    ];

    public function produto(): BelongsTo
    {
        return $this->belongsTo(EstoqueProduto::class, 'produto_id');
    }

    public function lote(): BelongsTo
    {
        return $this->belongsTo(EstoqueLote::class, 'lote_id');
    }

    public function localOrigem(): BelongsTo
    {
        return $this->belongsTo(EstoqueLocal::class, 'local_origem_id');
    }

    public function localDestino(): BelongsTo
    {
        return $this->belongsTo(EstoqueLocal::class, 'local_destino_id');
    }

    public function reserva(): BelongsTo
    {
        return $this->belongsTo(EstoqueReserva::class, 'reserva_id');
    }
}
