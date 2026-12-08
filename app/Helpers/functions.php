<?php
use Hashids\Hashids;

if (!function_exists('codificar')) {
    function codificar($dado): string {
        return app(Hashids::class)->encode($dado);
    }
}

if (!function_exists('decodificar')) {
    function decodificar(string $dado): ?int {
        return app(Hashids::class)->decode($dado)[0] ?? null;
    }
}


if (!function_exists('sanitizar_html')) {
    /**
     * Sanitiza HTML vindo do editor rich-text (Quill): mantém apenas formatação segura.
     * Remove scripts, iframes, atributos on*, estilos e URLs javascript:.
     */
    function sanitizar_html(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        $permitidas = ['p','br','strong','b','em','i','u','s','ul','ol','li','h1','h2','h3','h4','blockquote','span','sub','sup','table','thead','tbody','tr','td','th'];

        $dom = new \DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8" ?><div id="__raiz">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();

        $limpar = function (\DOMNode $no) use (&$limpar, $permitidas) {
            foreach (iterator_to_array($no->childNodes) as $filho) {
                if ($filho instanceof \DOMElement) {
                    $tag = strtolower($filho->tagName);
                    if (!in_array($tag, $permitidas, true)) {
                        // elementos perigosos são removidos por completo; os restantes ficam só com o texto
                        if (in_array($tag, ['script','style','iframe','object','embed','link','meta','form','svg','math'], true)) {
                            $no->removeChild($filho);
                        } else {
                            $limpar($filho);
                            while ($filho->firstChild) {
                                $no->insertBefore($filho->firstChild, $filho);
                            }
                            $no->removeChild($filho);
                        }
                        continue;
                    }
                    foreach (iterator_to_array($filho->attributes) as $attr) {
                        $filho->removeAttribute($attr->name);
                    }
                    $limpar($filho);
                } elseif ($filho instanceof \DOMComment) {
                    $no->removeChild($filho);
                }
            }
        };

        $raiz = $dom->getElementById('__raiz');
        if (!$raiz) {
            return e(strip_tags($html));
        }
        $limpar($raiz);

        $saida = '';
        foreach ($raiz->childNodes as $filho) {
            $saida .= $dom->saveHTML($filho);
        }

        return $saida;
    }
}

if (!function_exists('proxima_sequencia')) {
    /**
     * Gera o próximo código sequencial e sem buracos (ex.: FAT-2026-000042).
     * Usa a tabela `sequencias` com bloqueio de linha; deve ser chamado dentro
     * da transacção do documento, para que um rollback devolva o número.
     */
    function proxima_sequencia(string $prefixo): string
    {
        $ano = date('Y');
        $chave = "{$prefixo}-{$ano}";

        return \Illuminate\Support\Facades\DB::transaction(function () use ($prefixo, $ano, $chave) {
            \Illuminate\Support\Facades\DB::table('sequencias')->insertOrIgnore([
                'chave' => $chave, 'valor' => 0, 'created_at' => now(), 'updated_at' => now(),
            ]);
            $linha = \Illuminate\Support\Facades\DB::table('sequencias')->where('chave', $chave)->lockForUpdate()->first();
            $novo = (int) $linha->valor + 1;
            \Illuminate\Support\Facades\DB::table('sequencias')->where('chave', $chave)->update(['valor' => $novo, 'updated_at' => now()]);

            return sprintf('%s-%s-%06d', $prefixo, $ano, $novo);
        });
    }
}
