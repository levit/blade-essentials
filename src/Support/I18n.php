<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Support;

use Illuminate\Support\Facades\Lang;

/**
 * Textos exibidos pelos componentes, no idioma configurado.
 *
 * O idioma vem de config('blade-essentials.locale'). Com null, segue o idioma
 * da aplicação (app()->getLocale()). Variações regionais sem tradução própria
 * usam o idioma base (es_AR → es; en_US → en). Idiomas que não vêm com o pacote
 * valem se a aplicação publicou traduções para eles. Sem nada disso, vale o
 * idioma de reserva (blade-essentials.fallback_locale).
 *
 * As traduções ficam em lang/{idioma}/*.php e podem ser publicadas com
 * a tag blade-essentials-lang para ajuste na aplicação.
 */
final class I18n
{
    public const NAMESPACE = 'blade-essentials';

    /**
     * Valor padrão de parâmetros de texto dos componentes: indica "usar a
     * tradução do pacote". Mantém null com o significado que já tinha
     * (ex.: placeholder null = sem opção vazia no select).
     */
    public const AUTO = "\0blade-essentials:auto";

    /**
     * Idiomas que o pacote traduz.
     */
    public const SUPPORTED = ['pt_BR', 'en', 'es'];

    /**
     * Códigos aceitos (em minúsculas, com "_") => idioma suportado. Inclui os
     * próprios idiomas e apelidos que não seguem o padrão "base + região".
     */
    private const CODES = [
        'pt_br' => 'pt_BR',
        'pt' => 'pt_BR',
        'pt_pt' => 'pt_BR',
        'en' => 'en',
        'es' => 'es',
    ];

    /**
     * Traduz uma chave no formato "arquivo.chave" (ex.: 'components.select.placeholder').
     *
     * @param array<string, string|int|float> $replace
     */
    public static function get(string $key, array $replace = []): string
    {
        $value = self::raw($key, $replace);

        return is_string($value) ? $value : $key;
    }

    /**
     * Devolve a tradução de $key quando $value é o marcador AUTO; senão, $value.
     *
     * @param array<string, string|int|float> $replace
     */
    public static function auto(?string $value, string $key, array $replace = []): ?string
    {
        return $value === self::AUTO ? self::get($key, $replace) : $value;
    }

    /**
     * Traduz uma chave que aponta para um grupo de textos (array).
     *
     * @return array<string, mixed>
     */
    public static function group(string $key): array
    {
        $value = self::raw($key);

        return is_array($value) ? $value : [];
    }

    /**
     * Idioma efetivo dos textos do pacote.
     */
    public static function locale(): string
    {
        $configured = AssetSupport::config('locale');
        $requested = is_string($configured) && $configured !== '' ? $configured : app()->getLocale();

        return self::resolve($requested) ?? self::published($requested) ?? self::fallback();
    }

    /**
     * Idioma usado quando o pedido não tem tradução no pacote.
     */
    public static function fallback(): string
    {
        $fallback = AssetSupport::config('fallback_locale');

        return (is_string($fallback) ? self::resolve($fallback) : null) ?? 'pt_BR';
    }

    /**
     * Converte um código de idioma para um dos idiomas suportados, ou null.
     */
    public static function resolve(string $locale): ?string
    {
        $normalized = strtolower(str_replace('-', '_', trim($locale)));

        // Código exato (ex.: 'pt_br') ou, para variações regionais, o idioma base ('es_ar' → 'es').
        return self::CODES[$normalized] ?? self::CODES[explode('_', $normalized)[0]] ?? null;
    }

    /**
     * Idioma que não vem com o pacote, mas tem traduções publicadas pela aplicação
     * em lang/vendor/blade-essentials/{idioma} (exato ou idioma base).
     */
    private static function published(string $locale): ?string
    {
        $normalized = str_replace('-', '_', trim($locale));

        foreach (array_unique([$normalized, explode('_', $normalized)[0]]) as $candidate) {
            if ($candidate !== '' && Lang::hasForLocale(self::NAMESPACE . '::components.common.close', $candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    /**
     * @param array<string, string|int|float> $replace
     */
    private static function raw(string $key, array $replace = []): mixed
    {
        $fullKey = self::NAMESPACE . '::' . $key;
        $locale = self::locale();

        if (!Lang::hasForLocale($fullKey, $locale)) {
            $locale = self::fallback();
        }

        return Lang::get($fullKey, $replace, $locale, false);
    }
}
