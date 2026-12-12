<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Components\Misc;

use Softtan\BladeEssentials\Support\Ui\Tokens;
use Softtan\BladeEssentials\Enums\ComponentIdPrefixEnum;
use Softtan\BladeEssentials\Enums\IconeEnum;
use Softtan\BladeEssentials\Support\Icons\IconActionTranslator;
use Softtan\BladeEssentials\Support\AssetSupport;
use Softtan\BladeEssentials\Support\StringSupport;
use BackedEnum;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * Componente Blade para Ícones do Sistema.
 *
 * Suporta múltiplas bibliotecas (Bootstrap Icons, Feather, FontAwesome, Ionicons, Material, Remixicon, Heroicons)
 * com resolução dinâmica, cores contextuais, tamanhos padronizados e carregamento único de dependências.
 */
class Icone extends Component
{
    /**
     * Instância do IconeEnum resolvida para a biblioteca.
     */
    public IconeEnum $enumLib;

    /**
     * Nome do ícone sem prefixos de biblioteca.
     */
    public string $iconName;

    /**
     * Caminho do arquivo CSS da biblioteca (se houver).
     */
    public ?string $cssFile;

    /**
     * Caminho do arquivo JS da biblioteca (se houver).
     */
    public ?string $jsFile;

    /**
     * Hash SRI do arquivo CSS (null quando o asset não é o padrão do CDN).
     */
    public ?string $cssIntegrity;

    /**
     * Hash SRI do arquivo JS (null quando o asset não é o padrão do CDN).
     */
    public ?string $jsIntegrity;

    /**
     * Classes CSS completas resolvidas.
     */
    public string $computedClasses;

    /**
     * Rótulo de acessibilidade / tooltip traduzido.
     */
    public string $tooltipText;

    /**
     * Texto alternativo para acessibilidade.
     */
    public string $altText;

    /**
     * Indica se o ícone possui nome válido a ser exibido.
     */
    public bool $hasIcon;

    /**
     * Cria uma nova instância do componente Icone.
     */
    public function __construct(
        public ?string $name = null,
        public ?string $id = null,
        public string|BackedEnum|null $library = null,
        public string|BackedEnum $icon = '',
        public string|BackedEnum|null $color = null,
        public string $class = '',
        public ?string $title = null,
        public ?string $alt = null,
        public string|BackedEnum|null $size = null,
    ) {
        // Cores e tamanhos: texto ou enum, validados (Support\Ui\Tokens).
        $this->color = Tokens::color($this->color, 'color', null);
        $this->size = Tokens::name($this->size, 'size', null);

        $rawIcon = $this->icon instanceof BackedEnum ? (string) $this->icon->value : (string) $this->icon;
        $this->enumLib = IconeEnum::resolveLibrary($rawIcon, $this->library);
        $this->hasIcon = ! empty(trim($rawIcon));
        $this->iconName = IconeEnum::getNameWithoutPrefix($rawIcon);
        ['url' => $this->cssFile, 'integrity' => $this->cssIntegrity] = AssetSupport::icon($this->enumLib, 'css');
        ['url' => $this->jsFile, 'integrity' => $this->jsIntegrity] = AssetSupport::icon($this->enumLib, 'js');

        $hasExplicitName = StringSupport::hasValue($this->name);
        $resolvedName = $this->name ?? ComponentIdPrefixEnum::ICON->generateName();
        $this->name = $resolvedName;
        $this->id = StringSupport::hasValue($this->id)
            ? (string) $this->id
            : ($hasExplicitName ? "ico_{$resolvedName}_id" : ComponentIdPrefixEnum::ICON->generateId());

        $defaultLabel = IconActionTranslator::translate($this->iconName);
        $this->tooltipText = $this->title ?? $defaultLabel;
        $this->altText = $this->alt ?? $this->tooltipText;

        $textColor = empty($this->color) ? '' : "text-{$this->color}";
        $sizeClass = $this->size ? "icon-{$this->size}" : '';
        $this->computedClasses = trim("{$textColor} {$sizeClass} {$this->class}");
    }

    /**
     * Obter a visualização que representa o componente.
     */
    public function render(): View
    {
        return view('blade-essentials::misc.icone');
    }
}
