<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Support\Icons;

use Softtan\BladeEssentials\Enums\IconeEnum;

/**
 * Assets padrão de cada biblioteca de ícones: arquivos CSS/JS, versão, hash SRI e tipo.
 *
 * Mantém o IconeEnum restrito à identidade da biblioteca. As URLs aqui são o padrão do
 * pacote; a aplicação sobrescreve por config('blade-essentials.assets.icons.<lib>'),
 * resolvida em AssetSupport::icon().
 */
final class IconAssetCatalog
{
    public static function cssFile(IconeEnum $library): string
    {
        return match ($library) {
            IconeEnum::BOOTSTRAP => asset('vendor/bootstrap-icons/font/bootstrap-icons.min.css'),
            IconeEnum::FONTAWESOME => 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
            IconeEnum::MATERIAL => 'https://cdn.jsdelivr.net/npm/material-icons@1.13.12/iconfont/material-icons.min.css',
            IconeEnum::REMIXICON => 'https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css',
            IconeEnum::HEROICONS => 'https://cdn.jsdelivr.net/npm/heroicons-css@0.1.1/heroicons.min.css',
            IconeEnum::FEATHER, IconeEnum::IONICONS => '',
        };
    }

    public static function jsFile(IconeEnum $library): string
    {
        return match ($library) {
            IconeEnum::FEATHER => 'https://cdnjs.cloudflare.com/ajax/libs/feather-icons/4.29.0/feather.min.js',
            IconeEnum::IONICONS => 'https://cdnjs.cloudflare.com/ajax/libs/ionicons/8.0.13/esm/ionicons.min.js',
            IconeEnum::BOOTSTRAP, IconeEnum::FONTAWESOME, IconeEnum::MATERIAL,
            IconeEnum::REMIXICON, IconeEnum::HEROICONS => '',
        };
    }

    public static function version(IconeEnum $library): string
    {
        return match ($library) {
            IconeEnum::FEATHER => '4.29.0',
            IconeEnum::BOOTSTRAP => '1.13.1',
            IconeEnum::FONTAWESOME => '6.5.1',
            IconeEnum::MATERIAL => '1.13.12',
            IconeEnum::IONICONS => '8.0.13',
            IconeEnum::REMIXICON => '4.6.0',
            IconeEnum::HEROICONS => '0.1.1',
        };
    }

    /**
     * Hash SRI do asset padrão (vazio para o Bootstrap Icons, servido localmente).
     */
    public static function integrity(IconeEnum $library): string
    {
        return match ($library) {
            IconeEnum::FEATHER => 'sha512-24XP4a9KVoIinPFUbcnjIjAjtS59PUoxQj3GNVpWc86bCqPuy3YxAcxJrxFCxXe4GHtAumCbO2Ze2bddtuxaRw==',
            IconeEnum::BOOTSTRAP => '',
            IconeEnum::FONTAWESOME => 'sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==',
            IconeEnum::MATERIAL => 'sha512-L11YampkUyrugx1fxE1yX+WdTy1WRSqHsIm1aaMT/YDNvOamYVq8M/INJgd4KXoHj6NLSuSWsJa+8PbqPFehbQ==',
            IconeEnum::IONICONS => 'sha512-FmSOv8ykH6wXPQvMmIjbOq9VOgcm6ksJ8tm7IsPXYUeTKTck/fCdyyAxiP5HZeowzqBelKf/Q9bspX/RtRjdHg==',
            IconeEnum::REMIXICON => 'sha512-XcIsjKMcuVe0Ucj/xgIXQnytNwBttJbNjltBV18IOnru2lDPe9KRRyvCXw6Y5H415vbBLRm8+q6fmLUU7DfO6Q==',
            IconeEnum::HEROICONS => 'sha512-SowWVa2mz9FLbfzLdYUin0agG8E2P5aemzz6Tp+i14NTOvcSpPgi44w5QqtiAUgULo8O4zEKxFRhKEtPRxfoQA==',
        };
    }

    /**
     * Como a biblioteca é carregada: 'stylesheet' (CSS) ou 'javascript'.
     */
    public static function mediaType(IconeEnum $library): string
    {
        return match ($library) {
            IconeEnum::FEATHER, IconeEnum::IONICONS => 'javascript',
            IconeEnum::BOOTSTRAP, IconeEnum::FONTAWESOME, IconeEnum::MATERIAL,
            IconeEnum::REMIXICON, IconeEnum::HEROICONS => 'stylesheet',
        };
    }
}
