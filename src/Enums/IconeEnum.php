<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Enums;

use Softtan\BladeEssentials\Support\Icons\IconActionTranslator;
use Softtan\BladeEssentials\Support\Icons\IconAssetCatalog;

/**
 * Bibliotecas de ícones suportadas: identidade (rótulo, site), apelidos de prefixo
 * ('bi', 'fa', 'fea'...) e resolução da biblioteca de um ícone.
 *
 * Assets ficam em Support\Icons\IconAssetCatalog; rótulos de ações em
 * Support\Icons\IconActionTranslator.
 */
enum IconeEnum: string
{
    case FEATHER = 'feather';
    case BOOTSTRAP = 'bootstrap';
    case FONTAWESOME = 'fontawesome';
    case MATERIAL = 'material';
    case IONICONS = 'ionicons';
    case REMIXICON = 'remixicon';
    case HEROICONS = 'heroicons';

    public function label(): string
    {
        return match ($this) {
            self::FEATHER => 'Feather',
            self::BOOTSTRAP => 'Bootstrap',
            self::FONTAWESOME => 'FontAwesome',
            self::MATERIAL => 'Material',
            self::IONICONS => 'IonIcons',
            self::REMIXICON => 'RemixIcon',
            self::HEROICONS => 'HeroIcons',
        };
    }

    public function site(): string
    {
        return match ($this) {
            self::FEATHER => 'https://feathericons.com/',
            self::BOOTSTRAP => 'https://icons.getbootstrap.com/',
            self::FONTAWESOME => 'https://fontawesome.com/',
            self::MATERIAL => 'https://material.io/resources/icons/',
            self::IONICONS => 'https://ionic.io/ionicons',
            self::REMIXICON => 'https://remixicon.com/',
            self::HEROICONS => 'https://heroicons.com/',
        };
    }

    /**
     * @deprecated desde 2.0, será removido na 3.0. Use Support\Icons\IconAssetCatalog::cssFile($library).
     */
    public function cssFile(): string
    {
        return IconAssetCatalog::cssFile($this);
    }

    /**
     * @deprecated desde 2.0, será removido na 3.0. Use Support\Icons\IconAssetCatalog::jsFile($library).
     */
    public function jsFile(): string
    {
        return IconAssetCatalog::jsFile($this);
    }

    /**
     * @deprecated desde 2.0, será removido na 3.0. Use Support\Icons\IconAssetCatalog::version($library).
     */
    public function version(): string
    {
        return IconAssetCatalog::version($this);
    }

    /**
     * @deprecated desde 2.0, será removido na 3.0. Use Support\Icons\IconAssetCatalog::integrity($library).
     */
    public function integrity(): string
    {
        return IconAssetCatalog::integrity($this);
    }

    /**
     * @deprecated desde 2.0, será removido na 3.0. Use Support\Icons\IconAssetCatalog::mediaType($library).
     */
    public function mediaType(): string
    {
        return IconAssetCatalog::mediaType($this);
    }

    public static function options(): array
    {
        return [
            self::FEATHER->value => self::FEATHER->label(),
            self::BOOTSTRAP->value => self::BOOTSTRAP->label(),
            self::FONTAWESOME->value => self::FONTAWESOME->label(),
            self::MATERIAL->value => self::MATERIAL->label(),
            self::IONICONS->value => self::IONICONS->label(),
            self::REMIXICON->value => self::REMIXICON->label(),
            self::HEROICONS->value => self::HEROICONS->label(),
        ];
    }

    public static function default(): self
    {
        return self::FEATHER;
    }

    public static function values(): array
    {
        return array_map(fn (self $status) => $status->value, self::cases());
    }

    public static function labels(): array
    {
        return array_map(fn (self $status) => $status->label(), self::cases());
    }

    /**
     * Verifica se o nome do ícone possui um prefixo de biblioteca válido.
     */
    public static function hasPrefix(string $iconName): bool
    {
        // Se a string não tem hífen, com certeza não tem prefixo.
        if (! str_contains($iconName, '-')) {
            return false;
        }

        // Pega apenas a primeira parte antes do hífen
        $prefix = explode('-', $iconName)[0];

        // Retorna true se for um prefixo que nós conhecemos, false caso contrário.
        return self::tryFromAlias($prefix) !== null;
    }

    /**
     * Extrai apenas o nome do ícone, removendo o prefixo se existir.
     */
    public static function getNameWithoutPrefix(string $iconName): string
    {
        // Usa o método que criamos anteriormente para garantir
        // que só vamos remover se for um prefixo válido
        if (self::hasPrefix($iconName)) {
            // O parâmetro '2' garante que 'fa-user-circle' vire ['fa', 'user-circle']
            $parts = explode('-', $iconName, 2);

            return $parts[1]; // Retorna apenas o que vem depois do primeiro hífen
        }

        // Se não tem prefixo, o nome informado já é o nome final
        return $iconName;
    }

    /**
     * Tenta encontrar o Enum baseado em um apelido.
     */
    public static function tryFromAlias(string $alias): ?self
    {
        return match (strtolower($alias)) {
            'fea','feather' => self::FEATHER,
            'md','material' => self::MATERIAL,
            'fa','fas','fab','far','fontawesome' => self::FONTAWESOME,
            'ri','remixicon' => self::REMIXICON,
            'bs','bi','bootstrap' => self::BOOTSTRAP,
            'ion','ionicons' => self::IONICONS,
            'hero','heroicons' => self::HEROICONS,
            default => null, // Retorna null se não encontrar nenhum
        };
    }

    /**
     * Descobre a biblioteca baseada no prefixo do ícone ou na indicação explícita.
     */
    /**
     * Descobre a biblioteca pela indicação explícita ou pelo prefixo do ícone ('bi-search').
     */
    public static function resolveLibrary(string $iconName, IconeEnum|string|null $explicitLibrary = null): self
    {
        if ($explicitLibrary instanceof self) {
            return $explicitLibrary;
        }

        if (! empty($explicitLibrary)) {
            $lib = self::tryFromAlias((string) $explicitLibrary) ?? self::tryFrom((string) $explicitLibrary);
            if ($lib !== null) {
                return $lib;
            }
        }

        if (self::hasPrefix($iconName)) {
            $prefix = explode('-', $iconName)[0];
            $lib = self::tryFromAlias($prefix);
            if ($lib !== null) {
                return $lib;
            }
        }

        return self::default();
    }

    /**
     * @deprecated desde 2.0, será removido na 3.0. Use Support\Icons\IconActionTranslator::translate($iconName).
     */
    public static function translateAction(string $iconName): string
    {
        return IconActionTranslator::translate($iconName);
    }
}
