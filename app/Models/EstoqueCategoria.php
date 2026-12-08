<?php

namespace App\Models;

use App\Traits\HasHashId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstoqueCategoria extends Model
{
    use SoftDeletes, HasHashId;

    protected $table = 'estoque_categorias';

    protected $fillable = [
        'nome',
        'descricao',
        'status',
        'user_id_criacao',
        'user_id_atualizacao',
        'user_id_delete',
        'motivo_exclusao',
    ];

    public function produtos(): HasMany
    {
        return $this->hasMany(EstoqueProduto::class, 'categoria_id');
    }
}

