<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Support\Ui;

use BackedEnum;
use InvalidArgumentException;

/**
 * Normaliza e valida os valores visuais dos componentes (cores, tamanhos, variantes).
 *
 * Todos os parâmetros aceitam texto ou enum (`ColorEnum`, `SizeEnum`, `BadgeColorEnum`...). Os valores
 * entram em nomes de classe CSS (`btn-{cor}`, `modal-{tamanho}`), então um valor malformado ou fora da
 * lista do componente gera InvalidArgumentException em vez de produzir uma classe sem efeito em silêncio.
 */
final class Tokens
{
    /** Nome de cor/tamanho: letras, dígitos e hífen, começando por letra (ex.: primary, black-50). */
    private const NAME = '/^[a-z][a-z0-9-]*$/i';

    /**
     * Cor do tema. Aceita qualquer nome válido, inclusive cores próprias da aplicação.
     */
    public static function color(string|BackedEnum|null $value, string $param, ?string $default = null): ?string
    {
        $value = self::scalar($value);
        if ($value === null) {
            return $default;
        }

        if (! preg_match(self::NAME, $value)) {
            throw self::invalid($param, $value, 'um nome de cor do tema (ex.: primary, danger) ou um ColorEnum');
        }

        return $value;
    }

    /**
     * Valor de uma lista fechada (tamanhos, variantes).
     *
     * @param  list<string>  $allowed
     */
    public static function oneOf(string|BackedEnum|null $value, string $param, array $allowed, ?string $default = null): ?string
    {
        $value = self::scalar($value);
        if ($value === null) {
            return $default;
        }

        if (! in_array($value, $allowed, true)) {
            throw self::invalid($param, $value, 'um destes valores: ' . implode(', ', $allowed));
        }

        return $value;
    }

    /**
     * Nome livre usado em classe CSS (ex.: tamanho de ícone: sm, 2x, xl).
     */
    public static function name(string|BackedEnum|null $value, string $param, ?string $default = null): ?string
    {
        $value = self::scalar($value);
        if ($value === null) {
            return $default;
        }

        if (! preg_match('/^[a-z0-9][a-z0-9-]*$/i', $value)) {
            throw self::invalid($param, $value, 'letras, dígitos e hífen (ex.: sm, 2x)');
        }

        return $value;
    }

    /** Enum vira o seu valor; texto vazio ou só espaços vira null. */
    private static function scalar(string|BackedEnum|null $value): ?string
    {
        if ($value instanceof BackedEnum) {
            $value = (string) $value->value;
        }

        $value = $value === null ? '' : trim($value);

        return $value === '' ? null : $value;
    }

    private static function invalid(string $param, string $value, string $expected): InvalidArgumentException
    {
        return new InvalidArgumentException(sprintf("blade-essentials: valor inválido para '%s': '%s'. Use %s.", $param, $value, $expected));
    }
}
