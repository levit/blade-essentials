<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Support\Forms;

use Illuminate\Contracts\Routing\UrlGenerator;
use Illuminate\Contracts\Session\Session;

/**
 * Resolução padrão das rotas dos botões de formulário, por convenção de rotas nomeadas.
 *
 *  - ação absoluta (`https://...`, `/caminho`): usada como está;
 *  - botão com chave primária e formulário com registro: `route("{baseRoute}.{action}", $primaryKey)`;
 *  - ação `list` com filtros guardados na sessão: `route("{baseRoute}.list", $filtros)`, para a listagem
 *    voltar filtrada. A chave da sessão vem de `blade-essentials.form.list_filters_session_key`
 *    (`{route}` vira a rota base com `-` trocado por `_`); null desliga esse comportamento;
 *  - demais casos: `route("{baseRoute}.{action}")`.
 */
final class ConventionButtonRouteResolver implements ButtonRouteResolver
{
    public function __construct(
        private readonly UrlGenerator $url,
        private readonly ?Session $session = null,
        private readonly ?string $listFiltersSessionKey = null,
    ) {
    }

    public function resolve(ButtonBuilder $button, FormBuilder $form): ?string
    {
        $action = $button->getAction();
        if ($action === null || $action === '') {
            return null;
        }

        if (str_starts_with($action, 'http://') || str_starts_with($action, 'https://') || str_starts_with($action, '/')) {
            return $action;
        }

        $baseRoute = $form->getBaseRoute();
        $primaryKey = $form->getPrimaryKey();

        if ($button->getUsePrimaryKey() && ! empty($primaryKey)) {
            return $this->url->route("{$baseRoute}.{$action}", $primaryKey);
        }

        if ($action === 'list') {
            $filters = $this->listFilters($baseRoute);
            if ($filters !== null) {
                return $this->url->route("{$baseRoute}.list", $filters);
            }
        }

        return $this->url->route("{$baseRoute}.{$action}");
    }

    /**
     * Filtros da listagem guardados na sessão, quando a convenção está ligada.
     */
    private function listFilters(string $baseRoute): mixed
    {
        if ($this->session === null || $this->listFiltersSessionKey === null || $this->listFiltersSessionKey === '') {
            return null;
        }

        $key = str_replace('{route}', str_replace('-', '_', $baseRoute), $this->listFiltersSessionKey);

        return $this->session->has($key) ? $this->session->get($key) : null;
    }
}
