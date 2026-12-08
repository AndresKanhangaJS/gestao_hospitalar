<?php

namespace App\Models;

use App\Traits\HasHashId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EstoqueProduto extends Model
{
    use SoftDeletes, HasHashId;

    protected $table = 'estoque_produtos';

    protected $fillable = [
        'categoria_id',
        'codigo_produto',
        'codigo_barras',
        'codigo_interno_hospitalar',
        'nome',
        'descricao',
        'tipo',
        'unidade',
        'requer_lote',
        'controlado',
        'requer_receita',
        'temperatura_controlada',
        'permite_fracionamento',
        'preco_venda_padrao',
        'preco_custo_padrao',
        'estoque_minimo',
        'estoque_maximo',
        'ponto_reposicao',
        'classe_terapeutica',
        'via_administracao',
        'forma_farmaceutica',
        'status',
        'user_id_criacao',
        'user_id_atualizacao',
        'user_id_delete',
        'motivo_exclusao',
    ];

    protected $casts = [
        'requer_lote' => 'boolean',
        'controlado' => 'boolean',
        'requer_receita' => 'boolean',
        'temperatura_controlada' => 'boolean',
        'permite_fracionamento' => 'boolean',
        'preco_venda_padrao' => 'decimal:2',
        'preco_custo_padrao' => 'decimal:2',
        'estoque_minimo' => 'decimal:4',
        'estoque_maximo' => 'decimal:4',
        'ponto_reposicao' => 'decimal:4',
    ];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(EstoqueCategoria::class, 'categoria_id');
    }

    public function lotes(): HasMany
    {
        return $this->hasMany(EstoqueLote::class, 'produto_id');
    }

    public function movimentos(): HasMany
    {
        return $this->hasMany(EstoqueMovimento::class, 'produto_id');
    }

    public function saldos(): HasMany
    {
        return $this->hasMany(EstoqueSaldo::class, 'produto_id');
    }

    public function reservas(): HasMany
    {
        return $this->hasMany(EstoqueReserva::class, 'produto_id');
    }

    public function scopeActivos($query)
    {
        return $query->where('status', 'activo');
    }

    public function getSaldoTotalAttribute(): float
    {
        return (float) $this->saldos()->sum('quantidade_disponivel');
    }
}
