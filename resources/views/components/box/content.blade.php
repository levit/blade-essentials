@use('Softtan\BladeEssentials\Support\I18n')
@php
    $cspNonce = ($cspNonce ?? null) ?: \Softtan\BladeEssentials\Support\AssetSupport::nonce();
@endphp

@if($renderRow)
    <div class="row {{ $bottom_space }}">
@endif

    <div name="{{ $name }}" id="{{ $id }}" @class([
        'col-12' => !$hasCustomSizes,
        "col-{$sizeXs}" => !empty($sizeXs) && $sizeXs !== 'auto',
        "col-sm-{$sizeSm}" => !empty($sizeSm) && $sizeSm !== 'auto',
        "col-md-{$sizeMd}" => !empty($sizeMd) && $sizeMd !== 'auto',
        "col-lg-{$sizeLg}" => !empty($sizeLg) && $sizeLg !== 'auto',
        "col-xl-{$sizeXl}" => !empty($sizeXl) && $sizeXl !== 'auto',
        "col-xxl-{$sizeXxl}" => !empty($sizeXxl) && $sizeXxl !== 'auto',
        $bottom_space => !$renderRow && !empty($bottom_space),
        $class => !empty($class),
    ]) @style([$style => !empty($style)]) {{ $attributes ?? '' }}>

        <div @class(['card shadow-sm', $cardClass => !empty($cardClass)])>
            @if ($title)
                <div class="card-header d-flex justify-content-between align-items-center {{ $bgTitleColor }}">
                    <div class="d-flex align-items-center">
                        @if ($hasIcon)
                            <x-misc.icone :icon="$icon" :color="$resolvedIconColor" class="me-2" />
                        @endif

                        <span @class(["text-{$titleColor}" => !empty($titleColor), 'fw-semibold' => true])>
                            {{ $title }}
                        </span>
                    </div>
                    
                    <div class="d-flex align-items-center gap-2">
                        @if (isset($actions) && $actions)
                            <div>{{ $actions }}</div>
                        @endif

                        @if ($collapse)
                            <button @class(['btn btn-sm btn-icon box-collapse-btn', $collapseButtonClass, 'collapsed' => $startsCollapsed])
                                type="button" 
                                data-bs-toggle="collapse"
                                data-bs-target="#{{ $collapseId }}"
                                aria-expanded="{{ $startsCollapsed ? 'false' : 'true' }}" 
                                aria-controls="{{ $collapseId }}" 
                                title="{{ I18n::get('components.box.toggle') }}">
                                <x-misc.icone icon="bi-dash-lg" class="me-0 collapse-icon-expanded" :color="$collapseIconColor" size="sm" />
                                <x-misc.icone icon="bi-plus-lg" class="me-0 collapse-icon-collapsed" :color="$collapseIconColor" size="sm" />
                            </button>
                        @endif
                    </div>
                </div>
            @endif
            <div id="{{ $collapseId }}" @class(['collapse flex-grow-1', 'show' => !$startsCollapsed])>
                <div @class([
                    'card-body',
                    $bodyClass => !empty($bodyClass),
                    'h-100 flex-grow-1 d-flex flex-column' => !empty($cardClass) && str_contains((string)$cardClass, 'h-100'),
                ])>
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>

@if($renderRow)
    </div>
@endif

@once
    @push('styles')
        <style @if(!empty($cspNonce))nonce="{{ $cspNonce }}"@endif>
            .box-collapse-btn.collapsed .collapse-icon-expanded {
                display: none !important;
            }
            .box-collapse-btn:not(.collapsed) .collapse-icon-collapsed {
                display: none !important;
            }
        </style>
    @endpush
@endonce
