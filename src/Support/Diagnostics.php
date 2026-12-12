<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Support;

use RuntimeException;
use Throwable;

/**
 * Registra as falhas que o pacote tolera de propósito (banco fora do ar, FormRequest que depende da rota,
 * store de cache indisponível...).
 *
 * A renderização continua com o valor padrão, mas a falha não some: com `blade-essentials.report_tolerated_errors`
 * ativo (por padrão, o mesmo que `app.debug`), ela vai para o `report()` da aplicação, embrulhada numa exceção
 * que diz onde ocorreu.
 *
 * @internal
 */
final class Diagnostics
{
    public static function tolerated(Throwable $error, string $context): void
    {
        if (! self::enabled()) {
            return;
        }

        report(new RuntimeException("blade-essentials: {$context}: {$error->getMessage()}", 0, $error));
    }

    private static function enabled(): bool
    {
        $setting = config('blade-essentials.report_tolerated_errors');

        return (bool) ($setting ?? config('app.debug', false));
    }
}
