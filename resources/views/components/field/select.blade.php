@php
    $attributes ??= new \Illuminate\View\ComponentAttributeBag;
@endphp

@if($wrapperClass)
    <div class="{{ $wrapperClass }}">
@endif

@if($readonly)
    @if(!empty($label))
        <x-misc.label :for="$id" :label="$label" :required="$required" :labelClass="$labelClass" />
    @endif

    <input
        type="text"
        id="{{ $id }}"
        value="{{ $displayValue }}"
        readonly
        {{ $attributes->merge(['class' => $readonlyClass]) }}
    />

    @if($resolvedName)
        <input type="hidden" name="{{ $resolvedName }}" value="{{ $hiddenValue }}">
    @endif

    @if(($hasError ?? false) || (isset($errors) && $cleanName && $errors->has($cleanName)))
        <div class="invalid-feedback">
            {{ $errorMessage ?: $errors->first($cleanName) }}
        </div>
    @endif
@else
    @if(!empty($label))
        <x-misc.label :for="$id" :label="$label" :required="$required" :labelClass="$labelClass" />
    @endif

    @if($disabled && $selectedValue && $resolvedName)
        <input type="hidden" name="{{ $resolvedName }}" value="{{ $selectedValue }}">
    @endif

    <select
        id="{{ $id }}"
        @if($resolvedName) name="{{ $resolvedName }}" @endif

        data-dynamic-select="{{ ($hasUrl || $targetUpdate || $dependsOn) ? 'true' : 'false' }}"
        @if($hasUrl || $targetUpdate || $dependsOn)
            data-selected="{{ $selectedValue }}"
            data-placeholder="{{ $placeholder }}"
            data-load-on-init="{{ $loadOnInit ? 'true' : 'false' }}"
            @if($apiUrl) data-api-url="{{ $apiUrl }}" @endif
            @if($urlParam) data-url-param="{{ $urlParam }}" @endif
            @if($dependsOn) data-depends-on="{{ $dependsOn }}" @endif
            @if($targetUpdate) data-target-update="{{ $targetUpdate }}" @endif
        @endif

        @if($required) required @endif
        @disabled($isDisabled)
        @readonly($readonly)
        @if($isHtmlSize) size="{{ $size }}" @endif
        
        {{ $attributes->merge(['class' => $classes]) }}>

        @if($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif

        @if($hasOptions)
            @foreach($options as $optionValue => $text)
                <option value="{{ $optionValue }}" @selected((string)$value === (string)$optionValue)>
                    {{ $text }}
                </option>
            @endforeach
        @endif
        {{ $slot }}
    </select>

    @if(($hasError ?? false) || (isset($errors) && $cleanName && $errors->has($cleanName)))
        <div class="invalid-feedback">
            {{ $errorMessage ?: $errors->first($cleanName) }}
        </div>
    @endif
@endif

@if($wrapperClass)
    </div>
@endif

@if($hasUrl || $targetUpdate || $dependsOn)
    @once
        @push('scripts')
        @essentialsScript('select')
        @endpush
    @endonce
@endif