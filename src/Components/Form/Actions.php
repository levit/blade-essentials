<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Components\Form;

use Softtan\BladeEssentials\Support\I18n;
use Softtan\BladeEssentials\Support\Forms\ButtonBuilder;
use Softtan\BladeEssentials\Support\Forms\FormBuilder;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * Componente Blade para Seção de Ações de Formulário (Actions).
 *
 * Renderiza o conjunto de botões de ação vinculados ao FormBuilder (salvar, cancelar, voltar, etc.)
 * com as rotas resolvidas pelo ButtonRouteResolver configurado.
 */
class Actions extends Component
{
    /**
     * Cria uma nova instância do componente Actions de Formulário.
     *
     * @param FormBuilder|null $form Instância do FormBuilder contendo os botões configurados.
     * @param string $titulo Rótulo ou título da seção de ações (padrão: 'Opções').
     * @param bool $useIconHeader Se deve exibir ícone no cabeçalho das ações.
     */
    public function __construct(
        public ?FormBuilder $form = null,
        public string $titulo = I18n::AUTO,
        public bool $useIconHeader = false,
    ) {
        // Textos padrão no idioma configurado (blade-essentials.locale).
        $this->titulo = (string) I18n::auto($this->titulo, 'components.form.actions');

    }

    /**
     * Retorna a lista de botões configurados no formulário ativo.
     *
     * @return array<ButtonBuilder>
     */
    public function buttons(): array
    {
        return $this->form?->getButtons() ?? [];
    }

    /**
     * URL de destino do botão. A regra fica no ButtonRouteResolver configurado
     * (blade-essentials.form.button_route_resolver), não no componente.
     */
    public function resolveButtonRoute(ButtonBuilder $button): ?string
    {
        return $this->form === null ? null : $button->url($this->form);
    }

    /**
     * Valor de formmethod dos botões: só GET e POST são aceitos pelo HTML;
     * PUT/PATCH/DELETE seguem por POST com o _method do formulário.
     */
    public function formMethod(): string
    {
        $method = strtoupper($this->form?->getMethod() ?? 'POST');

        return in_array($method, ['GET', 'POST'], true) ? $method : 'POST';
    }

    /**
     * Obter a visualização que representa o componente.
     */
    public function render(): View
    {
        return view('blade-essentials::form.actions');
    }
}
