<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Support\Csp;

use Softtan\BladeEssentials\Support\Diagnostics;
use Closure;
use Illuminate\Contracts\Container\Container;
use Illuminate\Support\Facades\Vite;
use Throwable;

/**
 * Resolve o nonce do Content Security Policy da requisição atual.
 *
 * Consulta, em ordem: variável compartilhada com o Blade, atributo da requisição,
 * binding do container e Vite::cspNonce(). A primeira string não vazia vence.
 *
 * @internal Detalhe de implementação: pode mudar sem aviso entre versões menores. Não use diretamente.
 */
final class NonceResolver
{
    /**
     * @param  array{view_share_key?: string, request_attribute?: string, container_binding?: string}  $keys
     */
    public function __construct(
        private readonly Container $container,
        private readonly array $keys = [],
    ) {
    }

    public function resolve(): ?string
    {
        foreach ($this->candidates() as $candidate) {
            try {
                $value = $candidate();
            } catch (Throwable $error) {
                Diagnostics::tolerated($error, 'resolução do nonce do CSP');

                continue;
            }

            if (is_string($value) && $value !== '') {
                return $value;
            }
        }

        return null;
    }

    /**
     * @return list<Closure(): mixed>
     */
    private function candidates(): array
    {
        $viewKey = $this->keys['view_share_key'] ?? 'cspNonce';
        $requestAttribute = $this->keys['request_attribute'] ?? 'csp_nonce';
        $binding = $this->keys['container_binding'] ?? 'csp-nonce';

        return [
            fn (): mixed => $this->container->make('view')->shared($viewKey),
            fn (): mixed => $this->container->bound('request')
                ? $this->container->make('request')->attributes->get($requestAttribute)
                : null,
            fn (): mixed => $this->container->bound($binding) ? $this->container->make($binding) : null,
            static fn (): mixed => class_exists(Vite::class) ? Vite::cspNonce() : null,
        ];
    }
}
