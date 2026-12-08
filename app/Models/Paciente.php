<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Hashids\Hashids;
use App\Traits\HasHashId;

class Paciente extends Model
{
    use \App\Traits\Auditable;
    use SoftDeletes; use HasHashId;

    protected $table = 'pacientes';

    protected $fillable = [
        'nome_completo', 'codigo_paciente', 'seguradora_id', 'numero_cartao_seguro', 'user_id','data_nascimento', 'genero', 'tipo_documento',
        'numero_documento', 'telefone', 'email', 'morada',
        'grupo_sanguineo', 'alergias', 'user_id_criacao', 'status', 'motivo_exclusao',
        'user_id_delete', 'user_id_atualizacao'
    ];

    protected $casts = [
        'data_nascimento' => 'date',
    ];

    /**
     * Pesquisa de pacientes: nome por palavras/prefixos (FULLTEXT) e código,
     * documento, telefone e e-mail por começo do valor (usa índices).
     * Sem o índice FULLTEXT (migration por executar) recai no LIKE antigo.
     */
    public function scopePesquisar($query, ?string $termo)
    {
        $termo = trim((string) $termo);
        if ($termo === '') {
            return $query;
        }

        $comFulltext = \Illuminate\Support\Facades\Cache::remember('pacientes.tem_fulltext', 600, fn () =>
            \Illuminate\Support\Facades\Schema::hasIndex('pacientes', 'ft_pacientes_nome')
        );

        // Palavras sem os operadores especiais do modo booleano
        $palavras = array_values(array_filter(
            preg_split('/\s+/u', preg_replace('/[\+\-<>()~*\"@]+/u', ' ', $termo)),
            fn ($p) => $p !== ''
        ));

        return $query->where(function ($q) use ($termo, $palavras, $comFulltext) {
            if ($comFulltext && $palavras) {
                $longas = array_filter($palavras, fn ($p) => mb_strlen($p) >= 3);
                $curtas = array_filter($palavras, fn ($p) => mb_strlen($p) < 3);

                $q->where(function ($nome) use ($longas, $curtas) {
                    if ($longas) {
                        $booleano = implode(' ', array_map(fn ($p) => "+{$p}*", $longas));
                        $nome->whereRaw('MATCH(nome_completo) AGAINST (? IN BOOLEAN MODE)', [$booleano]);
                    }
                    foreach ($curtas as $c) {
                        $nome->where('nome_completo', 'like', "%{$c}%");
                    }
                });
            } else {
                $q->where('nome_completo', 'like', "%{$termo}%");
            }

            $q->orWhere('codigo_paciente', 'like', "{$termo}%")
              ->orWhere('numero_documento', 'like', "{$termo}%")
              ->orWhere('telefone', 'like', "{$termo}%")
              ->orWhere('email', 'like', "{$termo}%");
        });
    }

    // Relacionamentos
    public function episodios(): HasMany
    {
        return $this->hasMany(Episodio::class, 'paciente_id');
    }

    public function seguradora()
    {
        return $this->belongsTo(Seguradora::class);
    }

    public function criador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id_criacao');
    }

    public function atualizador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id_atualizacao');
    }

    public function usuarioDeletou()
    {
        return $this->belongsTo(User::class, 'user_id_delete');
    }

    // // Hashids para rotas amigáveis
    // public function getRouteKey()
    // {
    //     // Quando o Laravel gerar a URL, ele codifica o ID
    //     return codificar($this->id);
    // }

    // public function resolveRouteBinding($value, $field = null)
    // {
    //     // Quando o Laravel recebe a URL, ele decodifica antes de chegar no Controller
    //     $id = decodificar($value);

    //     if (!$id) return null;

    //     return $this->where('id', $id)->firstOrFail();
    // }
}
