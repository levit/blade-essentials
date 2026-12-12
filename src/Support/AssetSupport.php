<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Support;

use Illuminate\Support\Arr;
use Softtan\BladeEssentials\Enums\IconeEnum;
use Softtan\BladeEssentials\Support\Csp\NonceResolver;
use Softtan\BladeEssentials\Support\Icons\IconAssetCatalog;

/**
 * Fachada estática para os assets de terceiros (URLs, SRI) e o nonce do CSP.
 * A resolução do nonce fica em Csp\NonceResolver; os scripts do pacote em Assets\ScriptRegistry.
 *
 * As URLs vêm de config('blade-essentials.assets'). Uma chave ausente na config
 * da aplicação cai no padrão do pacote (mergeConfigFrom só mescla o 1º nível);
 * uma chave presente com null ou '' desativa a carga do asset.
 */
final class AssetSupport
{
    /** @var array<string, mixed>|null */
    private static ?array $packageDefaults = null;

    /**
     * Nonce do CSP da requisição atual, ou null quando não houver.
     */
    public static function nonce(): ?string
    {
        return app(NonceResolver::class)->resolve();
    }

    /**
     * Atributo HTML `nonce="..."` (escapado) ou string vazia quando não há nonce.
     * Base da diretiva @essentialsNonce: <script @essentialsNonce>...</script>.
     */
    public static function nonceAttribute(?string $nonce = null): string
    {
        $nonce = is_string($nonce) && $nonce !== '' ? $nonce : self::nonce();

        return $nonce === null ? '' : 'nonce="' . e($nonce) . '"';
    }

    /**
     * URL resolvida de um asset (ex.: 'flatpickr.css'), ou null quando desativado.
     */
    public static function url(string $key): ?string
    {
        return self::normalize(self::assetEntry($key))['url'];
    }

    /**
     * Hash SRI configurado para o asset, ou null.
     */
    public static function integrity(string $key): ?string
    {
        return self::normalize(self::assetEntry($key))['integrity'];
    }

    /**
     * Lista de assets de uma chave que contém várias entradas (ex.: 'easymde.icon_css').
     *
     * @return list<array{url: string, integrity: ?string}>
     */
    public static function list(string $key): array
    {
        $entries = self::assetEntry($key);

        if (! is_array($entries) || array_is_list($entries) === false) {
            $entries = [$entries];
        }

        $resolved = [];

        foreach ($entries as $entry) {
            $normalized = self::normalize($entry);

            if ($normalized['url'] !== null) {
                $resolved[] = $normalized;
            }
        }

        return $resolved;
    }

    /**
     * Asset de uma biblioteca de ícones ('css' ou 'js'), respeitando a sobrescrita em
     * assets.icons.<lib>. Sem sobrescrita, usa o padrão do IconeEnum com o SRI dele.
     *
     * @return array{url: ?string, integrity: ?string}
     */
    public static function icon(IconeEnum $library, string $type): array
    {
        $override = self::assetEntry('icons.' . $library->value);

        if (is_array($override) && array_key_exists($type, $override)) {
            return self::normalize($override[$type]);
        }

        $url = $type === 'css' ? IconAssetCatalog::cssFile($library) : IconAssetCatalog::jsFile($library);
        $integrity = IconAssetCatalog::integrity($library);

        return [
            'url' => $url !== '' ? $url : null,
            'integrity' => $url !== '' && $integrity !== '' ? $integrity : null,
        ];
    }

    /**
     * Valor de config do pacote com fallback para o padrão quando a chave está ausente.
     */
    public static function config(string $key): mixed
    {
        $appConfig = config('blade-essentials', []);

        if (is_array($appConfig) && Arr::has($appConfig, $key)) {
            return Arr::get($appConfig, $key);
        }

        return Arr::get(self::packageDefaults(), $key);
    }

    private static function assetEntry(string $key): mixed
    {
        return self::config('assets.' . $key);
    }

    /**
     * @return array{url: ?string, integrity: ?string}
     */
    private static function normalize(mixed $entry): array
    {
        $url = is_array($entry) ? ($entry['url'] ?? null) : $entry;
        $integrity = is_array($entry) ? ($entry['integrity'] ?? null) : null;

        if (! is_string($url) || trim($url) === '') {
            return ['url' => null, 'integrity' => null];
        }

        return [
            'url' => self::isAbsolute($url) ? $url : asset($url),
            'integrity' => is_string($integrity) && $integrity !== '' ? $integrity : null,
        ];
    }

    private static function isAbsolute(string $url): bool
    {
        return str_starts_with($url, '//') || preg_match('#^[a-z][a-z0-9+.-]*:#i', $url) === 1;
    }

    /**
     * @return array<string, mixed>
     */
    private static function packageDefaults(): array
    {
        return self::$packageDefaults ??= require __DIR__ . '/../../config/blade-essentials.php';
    }
}
