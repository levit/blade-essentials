<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Support;

/**
 * Sanitização de URLs usadas em atributos href.
 *
 * Bloqueia esquemas executáveis (javascript:, vbscript:, data:...) que transformam um
 * link montado com dado do usuário/banco em XSS. URLs relativas, âncoras e
 * protocol-relative (//host) passam sem alteração.
 */
final class UrlSupport
{
    public const SAFE_FALLBACK = '#';

    /** @var list<string> */
    private const DEFAULT_SCHEMES = ['http', 'https', 'mailto', 'tel', 'sms'];

    public static function safeHref(?string $url): string
    {
        $url = trim((string) $url);

        if ($url === '') {
            return self::SAFE_FALLBACK;
        }

        // Navegadores ignoram espaços e caracteres de controle ao interpretar o esquema
        // ("java\tscript:" executa): compara sem eles.
        $normalized = strtolower((string) preg_replace('/[\x00-\x20]+/', '', $url));

        if (preg_match('/^([a-z][a-z0-9+.\-]*):/', $normalized, $match) !== 1) {
            return $url; // relativa, âncora, query ou //host
        }

        return in_array($match[1], self::allowedSchemes(), true) ? $url : self::SAFE_FALLBACK;
    }

    /**
     * @return list<string>
     */
    public static function allowedSchemes(): array
    {
        $configured = AssetSupport::config('security.allowed_url_schemes');

        return is_array($configured) && $configured !== []
            ? array_values(array_map(static fn (mixed $scheme): string => strtolower((string) $scheme), $configured))
            : self::DEFAULT_SCHEMES;
    }
}
