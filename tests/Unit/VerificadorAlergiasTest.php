<?php

namespace Tests\Unit;

use App\Services\Clinico\VerificadorAlergias;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class VerificadorAlergiasTest extends TestCase
{
    public static function casos(): array
    {
        return [
            'mesmo medicamento'        => ['Penicilina', ['Amoxicilina 500mg'], 1],
            'pirazolona (sinónimo)'    => ['Penicilina, Dipirona', ['Paracetamol', 'Metamizol'], 1],
            'sem alergias'             => ['Nenhuma', ['Amoxicilina'], 0],
            'campo vazio'              => ['', ['Ibuprofeno'], 0],
            'duas classes'             => ['AINEs e sulfa', ['Diclofenaco', 'Bactrim', 'Paracetamol'], 2],
            'nome com dose'            => ['Ibuprofeno', ['ibuprofeno 400'], 1],
            'alergia não medicamentosa' => ['Camarão, poeira', ['Paracetamol'], 0],
            'acentos'                  => ['Aspirina', ['Ácido Acetilsalicílico'], 1],
        ];
    }

    #[DataProvider('casos')]
    public function test_deteccao(string $alergias, array $medicamentos, int $esperado): void
    {
        $this->assertCount($esperado, VerificadorAlergias::conflitos($alergias, $medicamentos));
    }
}
