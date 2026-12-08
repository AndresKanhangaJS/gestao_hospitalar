<?php

namespace App\Models;

use App\Traits\HasHashId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstoqueLocal extends Model
{
    use SoftDeletes, HasHashId;

    protected $table = 'estoque_locais';

    protected $fillable = [
        'codigo',
        'nome',
        'tipo',
        'descricao',
        'permite_dispensacao',
        'ativo',
        'local_pai_id',
        'user_id_criacao',
        'user_id_atualizacao',
        'user_id_delete',
        'motivo_exclusao',
    ];

    protected $casts = [
        'permite_dispensacao' => 'boolean',
        'ativo' => 'boolean',
    ];

    public function localPai(): BelongsTo
    {
        return $this->belongsTo(self::class, 'local_pai_id');
    }

    public function filhos(): HasMany
    {
        return $this->hasMany(self::class, 'local_pai_id');
    }

    public function saldos(): HasMany
    {
        return $this->hasMany(EstoqueSaldo::class, 'local_id');
    }

    public function reservas(): HasMany
    {
        return $this->hasMany(EstoqueReserva::class, 'local_id');
    }

    public function movimentosOrigem(): HasMany
    {
        return $this->hasMany(EstoqueMovimento::class, 'local_origem_id');
    }

    public function movimentosDestino(): HasMany
    {
        return $this->hasMany(EstoqueMovimento::class, 'local_destino_id');
    }

    public function scopeActivos($query)
    {
        return $query->where('ativo', true)->whereNull('deleted_at');
    }
}
