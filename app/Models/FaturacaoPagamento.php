<?php

namespace App\Models;

use App\Traits\HasHashId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FaturacaoPagamento extends Model
{
    use \App\Traits\Auditable;
    use HasHashId;

    protected $table = 'faturacao_pagamentos';

    protected $fillable = [
        'fatura_id',
        'forma_pagamento',
        'valor',
        'data_pagamento',
        'referencia',
        'user_id_criacao',
        'status',
    ];

    protected $casts = [
        'data_pagamento' => 'datetime',
        'valor' => 'decimal:2',
    ];

    public function fatura(): BelongsTo
    {
        return $this->belongsTo(FaturacaoFatura::class, 'fatura_id');
    }
}

