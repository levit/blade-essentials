@php
    $enumLib = $enumLib ?? \Select\Components\Enums\IconeEnum::resolveLibrary($icon ?? '', $library ?? null);
    $hasIcon = $hasIcon ?? (!empty($icon) && trim((string)$icon) !== '');
    $iconName = $iconName ?? \Select\Components\Enums\IconeEnum::getNameWithoutPrefix($icon ?? '');
    if (!isset($cssFile, $jsFile)) {
        // Fallback para View::make direto (sem a classe): resolve pela config do pacote
        ['url' => $cssFile, 'integrity' => $cssIntegrity] = \Select\Components\Support\AssetSupport::icon($enumLib, 'css');
        ['url' => $jsFile, 'integrity' => $jsIntegrity] = \Select\Components\Support\AssetSupport::icon($enumLib, 'js');
    }
    $cssIntegrity = $cssIntegrity ?? null;
    $jsIntegrity = $jsIntegrity ?? null;
    $name = $name ?? \Select\Components\Support\StringSupport::nameRandom();
    $id = $id ?? "ico_{$name}_id";
    $tooltipText = $tooltipText ?? ($title ?? \Select\Components\Enums\IconeEnum::translateAction($iconName));
    $altText = $altText ?? ($alt ?? $tooltipText);
    $computedClasses = $computedClasses ?? trim((empty($color) ? '' : "text-{$color}") . ' ' . ($size ? "icon-{$size}" : '') . ' ' . ($class ?? ''));
    $cspNonce = ($cspNonce ?? null) ?: \Select\Components\Support\AssetSupport::nonce();
@endphp

@if($hasIcon)
    @if($enumLib === \Select\Components\Enums\IconeEnum::FEATHER)
        <i name="{{ $name }}" id="{{ $id }}" title="{{ $tooltipText }}" alt="{{ $altText }}" aria-label="{{ $altText }}" data-feather="{{ $iconName }}" @class([$computedClasses])></i>
    @elseif($enumLib === \Select\Components\Enums\IconeEnum::BOOTSTRAP)
        <i name="{{ $name }}" id="{{ $id }}" title="{{ $tooltipText }}" alt="{{ $altText }}" aria-label="{{ $altText }}" @class(["bi", "bi-$iconName", $computedClasses])></i>
    @elseif($enumLib === \Select\Components\Enums\IconeEnum::FONTAWESOME)
        <i name="{{ $name }}" id="{{ $id }}" title="{{ $tooltipText }}" alt="{{ $altText }}" aria-label="{{ $altText }}" @class(["fa-solid", "fa-$iconName", $computedClasses])></i>
    @elseif($enumLib === \Select\Components\Enums\IconeEnum::MATERIAL)
        <i name="{{ $name }}" id="{{ $id }}" title="{{ $tooltipText }}" alt="{{ $altText }}" aria-label="{{ $altText }}" @class(["material-icons", $computedClasses])>{{ $iconName }}</i>
    @elseif($enumLib === \Select\Components\Enums\IconeEnum::IONICONS)
        <ion-icon name="{{ $name }}" id="{{ $id }}" title="{{ $tooltipText }}" alt="{{ $altText }}" aria-label="{{ $altText }}" @class(["ionicons","ion-$iconName", $computedClasses])></ion-icon>
    @elseif($enumLib === \Select\Components\Enums\IconeEnum::REMIXICON)
        <i name="{{ $name }}" id="{{ $id }}" title="{{ $tooltipText }}" alt="{{ $altText }}" aria-label="{{ $altText }}" @class(["ri-$iconName", $computedClasses])></i>
    @elseif($enumLib === \Select\Components\Enums\IconeEnum::HEROICONS)
        <i name="{{ $name }}" id="{{ $id }}" title="{{ $tooltipText }}" alt="{{ $altText }}" aria-label="{{ $altText }}" @class(["heroicon", "heroicon-$iconName", $computedClasses])></i>
    @endif
@endif

@once('icon-lib-' . $enumLib->value)
    @if (!empty($cssFile))
        @push('styles')
            <link rel="stylesheet" href="{{ $cssFile }}" @if(!empty($cssIntegrity)) integrity="{{ $cssIntegrity }}" crossorigin="anonymous" @endif>
        @endpush
    @endif

    @if(!empty($jsFile))
        @push('scripts')
            <script @if(!empty($cspNonce))nonce="{{ $cspNonce }}"@endif src="{{ $jsFile }}" @if(!empty($jsIntegrity)) integrity="{{ $jsIntegrity }}" crossorigin="anonymous" @endif data-search-pseudo-elements defer></script>
        @endpush
    @endif
@endonce
