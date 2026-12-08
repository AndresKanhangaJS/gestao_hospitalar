<?php

namespace App\Models;

use App\Traits\HasHashId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EstoqueReserva extends Model
{
    use HasHashId;

    protected $table = 'estoque_reservas';

    protected $fillable = [
        'produto_id',
        'lote_id',
        'local_id',
        'quantidade',
        'status',
        'referencia_tipo',
        'referencia_id',
        'reservado_em',
        'expira_em',
        'observacoes',
        'user_id_criacao',
        'user_id_atualizacao',
    ];

    protected $casts = [
        'quantidade' => 'decimal:4',
        'reservado_em' => 'datetime',
        'expira_em' => 'datetime',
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
}
