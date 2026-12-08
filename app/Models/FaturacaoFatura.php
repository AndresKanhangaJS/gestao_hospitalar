<?php

namespace App\Models;

use App\Traits\HasHashId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class FaturacaoFatura extends Model
{
    use \App\Traits\Auditable;
    use SoftDeletes, HasHashId;

    protected $table = 'faturacao_faturas';

    protected $fillable = [
        'codigo_fatura',
        'tipo_documento',
        'fatura_origem_id',
        'motivo_nota_credito',
        'cliente_id',
        'episodio_id',
        'paciente_id',
        'farmacia_dispensacao_id',
        'data_emissao',
        'data_vencimento',
        'moeda',
        'subtotal',
        'desconto',
        'total',
        'total_pago',
        'situacao',
        'status',
        'user_id_criacao',
        'user_id_atualizacao',
        'user_id_delete',
        'motivo_exclusao',
        'observacoes',
    ];

    protected $casts = [
        'data_emissao' => 'datetime',
        'data_vencimento' => 'date',
        'subtotal' => 'decimal:2',
        'desconto' => 'decimal:2',
        'total' => 'decimal:2',
        'total_pago' => 'decimal:2',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(FaturacaoCliente::class, 'cliente_id');
    }

    public function itens(): HasMany
    {
        return $this->hasMany(FaturacaoFaturaItem::class, 'fatura_id');
    }

    public function pagamentos(): HasMany
    {
        return $this->hasMany(FaturacaoPagamento::class, 'fatura_id');
    }

    public function farmaciaDispensacao(): BelongsTo
    {
        return $this->belongsTo(FarmaciaDispensacao::class, 'farmacia_dispensacao_id');
    }

    public function faturaOrigem(): BelongsTo
    {
        return $this->belongsTo(FaturacaoFatura::class, 'fatura_origem_id');
    }

    public function episodio(): BelongsTo
    {
        return $this->belongsTo(Episodio::class, 'episodio_id');
    }

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class, 'paciente_id');
    }
}

