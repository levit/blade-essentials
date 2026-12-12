<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Support\Forms;

/**
 * Normalização de nomes de campo entre a notação HTML ('contatos[0][email]') e a
 * dot-notation usada por old(), errors e regras de validação ('contatos.0.email').
 *
 * @internal Detalhe de implementação: pode mudar sem aviso entre versões menores. Não use diretamente.
 */
final class FieldName
{
    public static function toDot(string $name): string
    {
        return trim(str_replace(['[', ']'], ['.', ''], $name), '.');
    }

    /**
     * Último segmento do nome (a coluna em 'endereco.cidade' é 'cidade').
     */
    public static function leaf(string $name): string
    {
        $dot = self::toDot($name);
        $position = strrpos($dot, '.');

        return $position === false ? $dot : substr($dot, $position + 1);
    }
}
