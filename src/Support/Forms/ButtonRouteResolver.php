<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Support\Forms;

/**
 * Decide a URL de destino de um botão de formulário.
 *
 * O padrão (ConventionButtonRouteResolver) segue a convenção de rotas nomeadas `{baseRoute}.{action}`.
 * Para outra convenção, implemente esta interface e aponte `blade-essentials.form.button_route_resolver`
 * para a sua classe (resolvida pelo container, então pode receber dependências no construtor).
 */
interface ButtonRouteResolver
{
    /**
     * URL do botão, ou null quando ele não navega (sem ação, ou um submit puro).
     */
    public function resolve(ButtonBuilder $button, FormBuilder $form): ?string;
}
