<?php

namespace App\Support\Estoque;

class TipoMovimentoEstoque
{
    public const ENTRADA = 'entrada';
    public const SAIDA = 'saida';
    public const TRANSFERENCIA = 'transferencia';
    public const AJUSTE_POSITIVO = 'ajuste_positivo';
    public const AJUSTE_NEGATIVO = 'ajuste_negativo';
    public const DISPENSACAO = 'dispensacao';
    public const DEVOLUCAO = 'devolucao';
    public const CONSUMO = 'consumo';
    public const VENDA = 'venda';

    public static function entradas(): array
    {
        return [
            self::ENTRADA,
            self::AJUSTE_POSITIVO,
            self::DEVOLUCAO,
        ];
    }

    public static function saidas(): array
    {
        return [
            self::SAIDA,
            self::AJUSTE_NEGATIVO,
            self::DISPENSACAO,
            self::CONSUMO,
            self::VENDA,
        ];
    }

    public static function todos(): array
    {
        return [
            self::ENTRADA,
            self::SAIDA,
            self::TRANSFERENCIA,
            self::AJUSTE_POSITIVO,
            self::AJUSTE_NEGATIVO,
            self::DISPENSACAO,
            self::DEVOLUCAO,
            self::CONSUMO,
            self::VENDA,
        ];
    }
}
