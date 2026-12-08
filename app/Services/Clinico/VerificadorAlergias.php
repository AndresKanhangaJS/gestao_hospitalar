<?php

namespace App\Services\Clinico;

/**
 * Cruza as alergias registadas do paciente com os medicamentos prescritos.
 *
 * É uma verificação de APOIO: detecta o nome exacto e as classes mais comuns
 * (ex.: alergia a penicilina vs amoxicilina). Não substitui o juízo clínico nem
 * uma base de interacções certificada; a lista de classes deve ser validada e
 * ampliada por um farmacêutico clínico.
 */
class VerificadorAlergias
{
    /** Classe => [termos que identificam a alergia, medicamentos da classe]. */
    private const CLASSES = [
        'penicilinas' => [
            ['penicilina', 'betalactamico', 'beta-lactamico'],
            ['penicilina', 'amoxicilina', 'ampicilina', 'flucloxacilina', 'oxacilina', 'piperacilina', 'augmentin', 'clavulanato'],
        ],
        'cefalosporinas' => [
            ['cefalosporina', 'betalactamico', 'beta-lactamico'],
            ['cefalexina', 'cefuroxima', 'ceftriaxona', 'cefixima', 'cefazolina', 'cefotaxima', 'cefalosporina'],
        ],
        'sulfonamidas' => [
            ['sulfa', 'sulfonamida', 'sulfamida', 'cotrimoxazol'],
            ['sulfametoxazol', 'cotrimoxazol', 'bactrim', 'sulfadiazina', 'sulfasalazina'],
        ],
        'aines' => [
            ['aine', 'anti-inflamatorio', 'antiinflamatorio', 'ibuprofeno', 'diclofenaco', 'aspirina', 'acido acetilsalicilico', 'aas'],
            ['ibuprofeno', 'diclofenaco', 'naproxeno', 'cetoprofeno', 'nimesulida', 'piroxicam', 'meloxicam', 'indometacina', 'aspirina', 'acido acetilsalicilico', 'aas'],
        ],
        'pirazolonas' => [
            ['dipirona', 'metamizol', 'novalgina'],
            ['dipirona', 'metamizol', 'novalgina'],
        ],
        'macrolidos' => [
            ['macrolido', 'eritromicina', 'azitromicina', 'claritromicina'],
            ['eritromicina', 'azitromicina', 'claritromicina'],
        ],
        'quinolonas' => [
            ['quinolona', 'fluoroquinolona', 'ciprofloxacina', 'levofloxacina'],
            ['ciprofloxacina', 'levofloxacina', 'norfloxacina', 'ofloxacina', 'moxifloxacina'],
        ],
    ];

    /** Expressões que significam "sem alergias" e não devem gerar alertas. */
    private const NEGATIVAS = ['nenhuma', 'nega', 'sem alergias', 'sem alergia', 'nao tem', 'n/a', 'na', 'nao refere', 'nao'];

    public static function normalizar(string $texto): string
    {
        $texto = mb_strtolower($texto, 'UTF-8');
        $texto = strtr($texto, [
            'á'=>'a','à'=>'a','â'=>'a','ã'=>'a','ä'=>'a','é'=>'e','è'=>'e','ê'=>'e','ë'=>'e',
            'í'=>'i','ì'=>'i','î'=>'i','ï'=>'i','ó'=>'o','ò'=>'o','ô'=>'o','õ'=>'o','ö'=>'o',
            'ú'=>'u','ù'=>'u','û'=>'u','ü'=>'u','ç'=>'c',
        ]);

        return trim(preg_replace('/\s+/', ' ', $texto));
    }

    /** @return string[] alergias individuais já normalizadas */
    public static function extrairAlergias(?string $alergias): array
    {
        if ($alergias === null || trim($alergias) === '') {
            return [];
        }

        $partes = preg_split('/[,;\/\n]+|\se\s/u', self::normalizar($alergias));

        return array_values(array_filter(array_map('trim', $partes), function ($p) {
            return $p !== '' && mb_strlen($p) >= 3 && !in_array($p, self::NEGATIVAS, true);
        }));
    }

    /**
     * @param  string[] $medicamentos nomes digitados pelo médico
     * @return array<int, array{medicamento:string, alergia:string, motivo:string}>
     */
    public static function conflitos(?string $alergias, array $medicamentos): array
    {
        $lista = self::extrairAlergias($alergias);
        if (!$lista) {
            return [];
        }

        $achados = [];
        foreach ($medicamentos as $original) {
            $med = self::normalizar((string) $original);
            if ($med === '') {
                continue;
            }

            foreach ($lista as $alergia) {
                // 1. Mesmo nome (ou um contém o outro)
                if (str_contains($med, $alergia) || (mb_strlen($med) >= 4 && str_contains($alergia, $med))) {
                    $achados[] = ['medicamento' => $original, 'alergia' => $alergia, 'motivo' => 'Alergia registada ao mesmo medicamento'];
                    continue 2;
                }

                // 2. Mesma classe terapêutica
                foreach (self::CLASSES as $nomeClasse => [$gatilhos, $membros]) {
                    $alergiaNaClasse = (bool) array_filter($gatilhos, fn ($g) => str_contains($alergia, $g));
                    $medNaClasse = (bool) array_filter($membros, fn ($m) => str_contains($med, $m));
                    if ($alergiaNaClasse && $medNaClasse) {
                        $achados[] = ['medicamento' => $original, 'alergia' => $alergia, 'motivo' => "Possível reacção cruzada ({$nomeClasse})"];
                        continue 3;
                    }
                }
            }
        }

        return $achados;
    }
}
