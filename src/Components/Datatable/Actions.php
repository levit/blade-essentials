<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Components\Datatable;

use Softtan\BladeEssentials\Support\I18n;
use Softtan\BladeEssentials\Enums\ComponentIdPrefixEnum;
use Softtan\BladeEssentials\Enums\IconeEnum;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * Componente Blade para Ações em Linhas de Tabelas (Actions).
 *
 * Renderiza o conjunto de botões rápidos de ação por registro (visualizar, editar, excluir)
 * com ícones, tooltips e rotas resolvidas dinamicamente via prefixo ou URLs explícitas.
 */
class Actions extends Component
{
    public string|int|null $resolvedRecordId;

    public string $resolvedLib;

    /** Sufixo dos nomes dos botões: o id do registro ou, sem ele, um nome sequencial. */
    public string $buttonSuffix;

    public ?string $urlView;

    public ?string $urlEdit;

    public ?string $urlDelete;

    /**
     * Cria uma nova instância do componente Actions.
     */
    public function __construct(
        public string $routePrefix = '',
        public string|int|null $recordId = null,
        public string|int|null $id = null,
        public bool $isDisabled = false,
        public string $iconLibrary = 'bootstrap',
        public string $iconView = 'eye',
        public string $iconEdit = 'pencil-square',
        public string $iconDelete = 'trash',
        public string $tooltipView = I18n::AUTO,
        public string $tooltipEdit = I18n::AUTO,
        public string $tooltipDelete = I18n::AUTO,
        public bool $showView = true,
        public bool $showEdit = true,
        public bool $showDelete = true,
        public ?string $viewRoute = null,
        public ?string $editRoute = null,
        public ?string $deleteRoute = null,
    ) {
        // Textos padrão no idioma configurado (blade-essentials.locale).
        $this->tooltipView = (string) I18n::auto($this->tooltipView, 'components.datatable.view');
        $this->tooltipEdit = (string) I18n::auto($this->tooltipEdit, 'components.datatable.edit');
        $this->tooltipDelete = (string) I18n::auto($this->tooltipDelete, 'components.datatable.delete');

        $this->resolvedRecordId = $this->recordId ?? $this->id;
        $this->buttonSuffix = $this->resolvedRecordId !== null && $this->resolvedRecordId !== ''
            ? (string) $this->resolvedRecordId
            : ComponentIdPrefixEnum::BUTTON->generateName();
        $libEnum = IconeEnum::resolveLibrary('', $this->iconLibrary);
        $this->resolvedLib = $libEnum->value;

        $hasPrefixAndId = $this->routePrefix !== '' && $this->resolvedRecordId !== null;
        $this->urlView = $this->viewRoute ?: ($hasPrefixAndId ? route($this->routePrefix . '.show', $this->resolvedRecordId) : null);
        $this->urlEdit = $this->editRoute ?: ($hasPrefixAndId ? route($this->routePrefix . '.edit', $this->resolvedRecordId) : null);
        $this->urlDelete = $this->deleteRoute ?: ($hasPrefixAndId ? route($this->routePrefix . '.delete', $this->resolvedRecordId) : null);
    }

    /**
     * Determina se há pelo menos uma ação configurada para exibição.
     */
    public function hasActions(): bool
    {
        return (bool) ($this->resolvedRecordId || $this->urlView || $this->urlEdit || $this->urlDelete);
    }

    /**
     * Obter a visualização que representa o componente.
     */
    public function render(): View
    {
        return view('blade-essentials::datatable.actions');
    }
}
