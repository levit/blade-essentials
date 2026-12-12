<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Components\Datatable;

use Softtan\BladeEssentials\Support\I18n;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * Componente Blade para Estado Vazio em Tabelas (EmptyState).
 *
 * Renderiza uma linha informando a ausência de registros com ícone ilustrativo
 * e mensagem customizada, cobrindo o colspan especificado.
 */
class EmptyState extends Component
{
    /**
     * Cria uma nova instância do componente EmptyState.
     *
     * @param string|int|null $colspan Quantidade de colunas que a célula deve ocupar.
     * @param string $message Mensagem informativa para listagem vazia.
     * @param string $icon Nome do ícone ilustrativo centralizado.
     */
    public function __construct(
        public string|int|null $colspan = null,
        public string $message = I18n::AUTO,
        public string $icon = 'inbox',
    ) {
        // Textos padrão no idioma configurado (blade-essentials.locale).
        $this->message = (string) I18n::auto($this->message, 'components.datatable.empty');

    }

    /**
     * Obter a visualização que representa o componente.
     */
    public function render(): View
    {
        return view('blade-essentials::datatable.empty');
    }
}
