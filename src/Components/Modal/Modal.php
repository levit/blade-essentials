<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Components\Modal;

use Softtan\BladeEssentials\Support\Ui\Tokens;
use BackedEnum;
use Softtan\BladeEssentials\Support\I18n;
use Softtan\BladeEssentials\Enums\ComponentIdPrefixEnum;
use Softtan\BladeEssentials\Support\StringSupport;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * Componente Blade para Janela Modal (Modal).
 *
 * Renderiza modal Bootstrap 5 / SB Admin Pro padronizado, gerenciando backdrop,
 * teclado, animações fade, dimensões responsivas e formulários integrados.
 */
class Modal extends Component
{
    public string $id;

    public string $dialogId;

    public string $contentId;

    public string $labelId;

    public string $sizeClass;

    public ?string $bsBackdrop;

    public ?string $bsKeyboard;

    /**
     * Cria uma nova instância do componente Modal.
     *
     * @param string|null $name Nome do modal (utilizado para gerar IDs automáticos).
     * @param string|null $id Identificador HTML único do container modal.
     * @param string|null $dialogId Identificador HTML para modal-dialog.
     * @param string|null $contentId Identificador HTML para modal-content.
     * @param string|null $labelId Identificador HTML para o título/label de acessibilidade.
     * @param string $title Título exibido no cabeçalho do modal.
     * @param string $titleClass Classes adicionais aplicadas ao título.
     * @param string|null $icon Nome do ícone no cabeçalho.
     * @param string|null $iconColor Cor do ícone do cabeçalho.
     * @param string $iconClass Classes adicionais do ícone.
     * @param string|null $size Tamanho do modal ('sm', 'lg', 'xl', 'fullscreen', etc.).
     * @param bool $centered Centralização vertical na tela (modal-dialog-centered).
     * @param bool $scrollable Habilita rolagem interna de conteúdo longo (modal-dialog-scrollable).
     * @param bool $fade Ativa efeito de transição suave ao abrir e fechar.
     * @param bool $static Backdrop estático que bloqueia fechamento ao clicar fora.
     * @param string|bool|null $backdrop Valor explícito para data-bs-backdrop.
     * @param string|bool|null $keyboard Valor explícito para data-bs-keyboard.
     * @param string $color Esquema de cor do cabeçalho ('primary', 'light', 'white', 'dark', 'danger', etc.).
     * @param string|null $headerClass Classes CSS customizadas para o modal-header.
     * @param string $bodyClass Classes CSS customizadas para o modal-body.
     * @param string $footerClass Classes CSS customizadas para o modal-footer.
     * @param string $contentClass Classes CSS customizadas para o modal-content.
     * @param string $dialogClass Classes CSS customizadas para o modal-dialog.
     * @param bool $showHeader Se o cabeçalho deve ser renderizado.
     * @param bool $dismissible Se deve exibir botão de fechar no canto superior direito.
     * @param string $closeLabel Texto acessível para o botão de fechar.
     * @param bool $rawBody Se true, não envelopa o slot em uma div modal-body padrão.
     * @param string|null $formAction URL de action caso o modal seja um formulário direto.
     * @param string $formMethod Método HTTP do formulário (padrão: 'POST').
     * @param string|null $formEnctype Enctype do formulário (ex: multipart/form-data).
     * @param string|null $cancelLabel Texto do botão cancelar/fechar no rodapé.
     * @param string $cancelColor Cor do botão cancelar (padrão: 'secondary').
     * @param string|null $cancelIcon Ícone do botão cancelar.
     * @param string|null $submitLabel Texto do botão de submissão no rodapé.
     * @param string $submitColor Cor do botão de submissão (padrão: 'primary').
     * @param string|null $submitIcon Ícone do botão de submissão.
     */
    public function __construct(
        public ?string $name = null,
        ?string $id = null,
        ?string $dialogId = null,
        ?string $contentId = null,
        ?string $labelId = null,
        public string $title = '',
        public string $titleClass = '',
        public ?string $icon = null,
        public string|BackedEnum|null $iconColor = null,
        public string $iconClass = 'me-2 fs-5',
        public string|BackedEnum|null $size = null,
        public bool $centered = true,
        public bool $scrollable = true,
        public bool $fade = true,
        public bool $static = false,
        public string|bool|null $backdrop = null,
        public string|bool|null $keyboard = null,
        public string|BackedEnum|null $color = 'primary',
        public ?string $headerClass = null,
        public string $bodyClass = '',
        public string $footerClass = 'bg-light border-top',
        public string $contentClass = 'border shadow-lg',
        public string $dialogClass = '',
        public bool $showHeader = true,
        public bool $dismissible = true,
        public string $closeLabel = I18n::AUTO,
        public bool $rawBody = false,
        public ?string $formAction = null,
        public string $formMethod = 'POST',
        public ?string $formEnctype = null,
        public ?string $cancelLabel = null,
        public string|BackedEnum|null $cancelColor = 'secondary',
        public ?string $cancelIcon = null,
        public ?string $submitLabel = null,
        public string|BackedEnum|null $submitColor = 'primary',
        public ?string $submitIcon = null,
    ) {
        // Cores e tamanhos: texto ou enum, validados (Support\Ui\Tokens).
        $this->iconColor = Tokens::color($this->iconColor, 'iconColor', null);
        $this->color = Tokens::color($this->color, 'color', 'primary');
        $this->cancelColor = Tokens::color($this->cancelColor, 'cancelColor', 'secondary');
        $this->submitColor = Tokens::color($this->submitColor, 'submitColor', 'primary');
        $this->size = self::normalizeSize($this->size);

        // Textos padrão no idioma configurado (blade-essentials.locale).
        $this->closeLabel = (string) I18n::auto($this->closeLabel, 'components.common.close');

        $this->id = StringSupport::hasValue($id)
            ? (string) $id
            : ($this->name ? "modal_{$this->name}" : ComponentIdPrefixEnum::MODAL->generateId());
        $this->dialogId = $dialogId ?? "{$this->id}Dialog";
        $this->contentId = $contentId ?? "{$this->id}Content";
        $this->labelId = $labelId ?? "{$this->id}Label";

        $this->sizeClass = self::sizeClassFor($this->size);
        $this->bsBackdrop = self::bootstrapOption($this->backdrop, $this->static, 'static');
        $this->bsKeyboard = self::bootstrapOption($this->keyboard, $this->static, 'false');
    }

    /** Tamanhos do modal do Bootstrap 5 (aceitos também com o prefixo 'modal-'). */
    public const SIZES = ['sm', 'lg', 'xl', 'fullscreen', 'fullscreen-sm-down', 'fullscreen-md-down', 'fullscreen-lg-down', 'fullscreen-xl-down', 'fullscreen-xxl-down'];

    /**
     * Tamanho validado, sem o prefixo 'modal-' (texto ou SizeEnum).
     */
    public static function normalizeSize(string|BackedEnum|null $size): ?string
    {
        if ($size instanceof BackedEnum) {
            $size = (string) $size->value;
        }

        if (is_string($size) && str_starts_with(trim($size), 'modal-')) {
            $size = substr(trim($size), 6);
        }

        return Tokens::oneOf($size, 'size', self::SIZES);
    }

    /**
     * Classe Bootstrap do tamanho ('lg' => 'modal-lg'; 'modal-*' passa direto).
     */
    public static function sizeClassFor(?string $size): string
    {
        if ($size === null || $size === '') {
            return '';
        }

        return str_starts_with($size, 'modal-') ? $size : 'modal-' . $size;
    }

    /**
     * Valor de data-bs-backdrop / data-bs-keyboard: explícito, ou o valor do modo
     * estático quando $static = true, ou null (padrão do Bootstrap).
     */
    public static function bootstrapOption(string|bool|null $value, bool $static, string $staticValue): ?string
    {
        if ($value !== null) {
            return is_bool($value) ? ($value ? 'true' : 'false') : $value;
        }

        return $static ? $staticValue : null;
    }

    /**
     * Obter a visualização que representa o componente.
     */
    public function render(): View
    {
        return view('blade-essentials::modal');
    }
}
