@php
    $cspNonce = ($cspNonce ?? null) ?: \Softtan\BladeEssentials\Support\AssetSupport::nonce();
@endphp

@if($hasIcon)
    @if($enumLib === \Softtan\BladeEssentials\Enums\IconeEnum::FEATHER)
        <i name="{{ $name }}" id="{{ $id }}" title="{{ $tooltipText }}" alt="{{ $altText }}" aria-label="{{ $altText }}" data-feather="{{ $iconName }}" @class([$computedClasses])></i>
    @elseif($enumLib === \Softtan\BladeEssentials\Enums\IconeEnum::BOOTSTRAP)
        <i name="{{ $name }}" id="{{ $id }}" title="{{ $tooltipText }}" alt="{{ $altText }}" aria-label="{{ $altText }}" @class(["bi", "bi-$iconName", $computedClasses])></i>
    @elseif($enumLib === \Softtan\BladeEssentials\Enums\IconeEnum::FONTAWESOME)
        <i name="{{ $name }}" id="{{ $id }}" title="{{ $tooltipText }}" alt="{{ $altText }}" aria-label="{{ $altText }}" @class(["fa-solid", "fa-$iconName", $computedClasses])></i>
    @elseif($enumLib === \Softtan\BladeEssentials\Enums\IconeEnum::MATERIAL)
        <i name="{{ $name }}" id="{{ $id }}" title="{{ $tooltipText }}" alt="{{ $altText }}" aria-label="{{ $altText }}" @class(["material-icons", $computedClasses])>{{ $iconName }}</i>
    @elseif($enumLib === \Softtan\BladeEssentials\Enums\IconeEnum::IONICONS)
        <ion-icon name="{{ $name }}" id="{{ $id }}" title="{{ $tooltipText }}" alt="{{ $altText }}" aria-label="{{ $altText }}" @class(["ionicons","ion-$iconName", $computedClasses])></ion-icon>
    @elseif($enumLib === \Softtan\BladeEssentials\Enums\IconeEnum::REMIXICON)
        <i name="{{ $name }}" id="{{ $id }}" title="{{ $tooltipText }}" alt="{{ $altText }}" aria-label="{{ $altText }}" @class(["ri-$iconName", $computedClasses])></i>
    @elseif($enumLib === \Softtan\BladeEssentials\Enums\IconeEnum::HEROICONS)
        <i name="{{ $name }}" id="{{ $id }}" title="{{ $tooltipText }}" alt="{{ $altText }}" aria-label="{{ $altText }}" @class(["heroicon", "heroicon-$iconName", $computedClasses])></i>
    @endif
@endif

@once('icon-lib-' . $enumLib->value)
    @if (!empty($cssFile))
        @push('styles')
            <link @essentialsNonce($cspNonce) rel="stylesheet" href="{{ $cssFile }}" @if(!empty($cssIntegrity)) integrity="{{ $cssIntegrity }}" crossorigin="anonymous" @endif>
        @endpush
    @endif

    @if(!empty($jsFile))
        @push('scripts')
            <script @if(!empty($cspNonce))nonce="{{ $cspNonce }}"@endif src="{{ $jsFile }}" @if(!empty($jsIntegrity)) integrity="{{ $jsIntegrity }}" crossorigin="anonymous" @endif data-search-pseudo-elements defer></script>
        @endpush
    @endif
@endonce
