<?php

namespace App\Models;

use App\Traits\HasHashId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FaturacaoCliente extends Model
{
    use SoftDeletes, HasHashId;

    protected $table = 'faturacao_clientes';

    protected $fillable = [
        'tipo_cliente',
        'paciente_id',
        'nome',
        'tipo_documento',
        'numero_documento',
        'telefone',
        'email',
        'morada',
        'seguradora_id',
        'user_id_criacao',
        'user_id_atualizacao',
        'user_id_delete',
        'motivo_exclusao',
        'status',
    ];

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class, 'paciente_id');
    }

    public function seguradora(): BelongsTo
    {
        return $this->belongsTo(Seguradora::class, 'seguradora_id');
    }

    public function faturas(): HasMany
    {
        return $this->hasMany(FaturacaoFatura::class, 'cliente_id');
    }
}

