<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Components\Window;

use Softtan\BladeEssentials\Support\Forms\FormBuilder;
use Softtan\BladeEssentials\Support\AssetSupport;
use Softtan\BladeEssentials\Support\Forms\FormContext;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use Illuminate\View\Component;
use InvalidArgumentException;

/**
 * Componente Blade para Janela CRUD Completa (Crud).
 *
 * Envelopa a tela de formulário no layout configurado em blade-essentials.layout (padrão: layouts.app), configurando título,
 * cabeçalho (window.header), container de conteúdo (window.content) e formulário integrado.
 */
class Crud extends Component
{
    /**
     * Cria uma nova instância do componente Crud.
     *
     * @param FormBuilder|null $form Instância do FormBuilder associada à tela CRUD.
     */
    public function __construct(
        public ?FormBuilder $form = null,
    ) {
        if ($this->form !== null) {
            // getModelClass() já é tipado como ?Model: não há o que validar nem exceção a capturar.
            $modelClass = $this->form->getModelClass();

            $context = app(FormContext::class);
            $context->setForm($this->form);
            if ($modelClass) {
                $context->setModel($modelClass);
            }
        }
    }

    /**
     * Obtém o título da tela através do formulário ativo.
     */
    public function getTitle(): string
    {
        return $this->form?->getTitle() ?? '';
    }

    /**
     * Obtém o ícone do cabeçalho da janela através do formulário ativo.
     */
    public function getCaptionIcon(): ?string
    {
        return $this->form?->getCaptionIcon();
    }

    /**
     * Obtém o método HTTP através do formulário ativo.
     */
    public function getMethod(): string
    {
        return $this->form?->getMethod() ?? 'POST';
    }

    /**
     * Obtém o enctype de upload através do formulário ativo.
     */
    public function getEnctype(): ?string
    {
        return $this->form?->getEnctype();
    }

    /**
     * Determina se o formulário ativo requer proteção CSRF.
     */
    public function needsCsrf(): bool
    {
        return $this->form?->needsCsrf() ?? true;
    }

    /**
     * Obter a visualização que representa o componente.
     */
    public function render(): View
    {
        if ($this->form === null) {
            throw new InvalidArgumentException("A variável 'form' deve ser fornecida para construção do formulário.");
        }

        return view('blade-essentials::window.crud', ['layout' => $this->resolveLayout()]);
    }

    /**
     * Layout estendido pela tela: config('blade-essentials.layout') quando a view existe
     * na aplicação, ou o layout mínimo do pacote como fallback.
     */
    protected function resolveLayout(): string
    {
        $configured = AssetSupport::config('layout');

        if (is_string($configured) && $configured !== '' && view()->exists($configured)) {
            return $configured;
        }

        return 'blade-essentials::layouts.app';
    }
}
