<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Support\Assets;

use InvalidArgumentException;
use Softtan\BladeEssentials\Support\Csp\NonceResolver;
use Softtan\BladeEssentials\Support\I18n;

/**
 * Catálogo dos scripts JavaScript próprios do pacote (resources/js).
 *
 * Responsável por localizar o arquivo, calcular sua versão (hash do conteúdo, para
 * cache-busting) e montar a URL/tag conforme o modo configurado:
 *  - 'route': servido pela rota do pacote, sem publicar arquivos;
 *  - 'published': servido de public/vendor/blade-essentials/js (vendor:publish).
 *
 * @internal Detalhe de implementação: pode mudar sem aviso entre versões menores. Não use diretamente.
 */
final class ScriptRegistry
{
    private const NAME_PATTERN = '/^[a-z0-9]+(?:-[a-z0-9]+)*$/';

    public const PUBLISHED_PATH = 'vendor/blade-essentials/js';

    /**
     * Versões calculadas, por caminho + mtime: sobrevivem entre requisições em workers
     * de longa duração e se renovam quando o arquivo muda.
     *
     * @var array<string, string>
     */
    private static array $versions = [];

    public function __construct(
        private readonly string $directory,
        private readonly NonceResolver $nonces,
        private readonly string $mode = 'route',
    ) {
    }

    /**
     * Indica se existe um script do pacote com o nome informado (sem extensão).
     * Só aceita nomes simples: impede path traversal na rota pública.
     */
    public function has(string $name): bool
    {
        return preg_match(self::NAME_PATTERN, $name) === 1 && is_file($this->directory . '/' . $name . '.js');
    }

    public function path(string $name): string
    {
        if (! $this->has($name)) {
            throw new InvalidArgumentException("Script '{$name}' não existe no pacote blade-essentials.");
        }

        return $this->directory . '/' . $name . '.js';
    }

    /**
     * Versão do arquivo: 12 primeiros caracteres do hash do conteúdo (memoizado no processo).
     */
    public function version(string $name): string
    {
        $path = $this->path($name);
        $key = $path . '@' . (int) filemtime($path);

        return self::$versions[$key] ??= substr((string) hash_file('xxh128', $path), 0, 12);
    }

    public function url(string $name): string
    {
        $version = $this->version($name);

        if ($this->mode === 'published') {
            return asset(self::PUBLISHED_PATH . '/' . $name . '.js') . '?v=' . $version;
        }

        return route('blade-essentials.script', ['file' => $name . '.js', 'v' => $version]);
    }

    /**
     * Tag <script> completa, com nonce do CSP quando houver.
     */
    public function tag(string $name, ?string $nonce = null): string
    {
        $nonce = $nonce !== null && $nonce !== '' ? $nonce : $this->nonces->resolve();
        $nonceAttribute = $nonce !== null ? ' nonce="' . e($nonce) . '"' : '';

        return '<script' . $nonceAttribute . ' src="' . e($this->url($name)) . '"' . $this->i18nAttribute($name) . '></script>';
    }

    /**
     * Textos do script no idioma configurado (lang/{idioma}/js.php), entregues
     * como JSON no atributo data-be-i18n. O script lê com document.currentScript;
     * assim nenhum JavaScript inline é necessário (compatível com CSP estrita).
     */
    private function i18nAttribute(string $name): string
    {
        $texts = I18n::group("js.{$name}");

        if ($texts === []) {
            return '';
        }

        return " data-be-i18n=\"" . e((string) json_encode($texts, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)) . "\"";
    }

    public function directory(): string
    {
        return $this->directory;
    }
}
