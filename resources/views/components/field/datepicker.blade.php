{{--
/**
 * Componente de Campo de Formulário para Datepicker
 * 
 * Este componente renderiza um label, um input com máscara de data brasileira (dd/mm/aaaa) e as mensagens de erro do Laravel.
 * Suporta modo de visualização (browse) que desabilita o campo mas mantém o valor via hidden.
 * Possui suporte a ícone lateral clicável para alternar a exibição do calendário (Flatpickr com fallback nativo).
 * Totalmente compatível com Content Security Policy (CSP Nonce).
 *
 */
--}}

@php
    $cspNonceValue = ($cspNonce ?? null) ?: \Softtan\BladeEssentials\Support\AssetSupport::nonce();
    $flatpickrCss = \Softtan\BladeEssentials\Support\AssetSupport::url('flatpickr.css');
    $flatpickrJs = \Softtan\BladeEssentials\Support\AssetSupport::url('flatpickr.js');
    $flatpickrLocalePt = \Softtan\BladeEssentials\Support\AssetSupport::url('flatpickr.locale_pt');
@endphp

<x-misc.label :for="$id" :label="$label" :required="$isRequired" :labelClass="$labelClass" />

@if($disabled && $resolvedValue)
    <input type="hidden" name="{{ $nameField }}" value="{{ $resolvedValue }}">
@endif

@if($showIcon)
    <div class="input-group">
        @if($iconPosition === 'prepend')
            <button
                type="button"
                class="{{ $buttonClass }} datepicker-toggle"
                data-datepicker-toggle="#{{ $id }}"
                title="Abrir calendário"
                aria-label="Abrir calendário"
                tabindex="-1"
                @disabled($disabled || $readonly)
            >
                <x-misc.icone :icon="$icon" :library="$iconLibrary" />
            </button>
        @endif

        <input
            type="text"
            id="{{ $id }}"
            name="{{ $nameField }}"
            value="{{ $resolvedValue }}"
            placeholder="{{ $placeholder }}"
            maxlength="10"
            autocomplete="off"
            data-datepicker="true"
            data-format="{{ $format }}"
            @if($minDate) data-min-date="{{ $minDate }}" @endif
            @if($maxDate) data-max-date="{{ $maxDate }}" @endif
            @if($iconOnly) data-icon-only="true" @endif
            @required($isRequired)
            @readonly($readonly)
            @disabled($disabled)
            {{ $attributes->merge(['class' => $classes]) }}
        />

        <input
            type="date"
            class="datepicker-native-fallback"
            tabindex="-1"
            aria-hidden="true"
            style="position: absolute; opacity: 0.001; width: 1px; height: 1px; pointer-events: none; border: none; padding: 0; margin: 0;"
            @if($minDate) min="{{ $minDate }}" @endif
            @if($maxDate) max="{{ $maxDate }}" @endif
            @disabled($disabled || $readonly)
        />

        @if($iconPosition === 'append')
            <button
                type="button"
                class="{{ $buttonClass }} datepicker-toggle"
                data-datepicker-toggle="#{{ $id }}"
                title="Abrir calendário"
                aria-label="Abrir calendário"
                tabindex="-1"
                @disabled($disabled || $readonly)
            >
                <x-misc.icone :icon="$icon" :library="$iconLibrary" />
            </button>
        @endif
    </div>
@else
    <input
        type="text"
        id="{{ $id }}"
        name="{{ $nameField }}"
        value="{{ $resolvedValue }}"
        placeholder="{{ $placeholder }}"
        maxlength="10"
        autocomplete="off"
        data-datepicker="true"
        data-format="{{ $format }}"
        @if($minDate) data-min-date="{{ $minDate }}" @endif
        @if($maxDate) data-max-date="{{ $maxDate }}" @endif
        @if($iconOnly) data-icon-only="true" @endif
        @required($isRequired)
        @readonly($readonly)
        @disabled($disabled)
        {{ $attributes->merge(['class' => $classes]) }}
    />

    <input
        type="date"
        class="datepicker-native-fallback"
        tabindex="-1"
        aria-hidden="true"
        style="position: absolute; opacity: 0.001; width: 1px; height: 1px; pointer-events: none; border: none; padding: 0; margin: 0;"
        @if($minDate) min="{{ $minDate }}" @endif
        @if($maxDate) max="{{ $maxDate }}" @endif
        @disabled($disabled || $readonly)
    />
@endif

@if($hasError)
    <div class="invalid-feedback d-block">
        {{ $errorMessage }}
    </div>
@elseif(isset($errors) && ($errors->has($nameField) || ($dotName && $errors->has($dotName))))
    <div class="invalid-feedback d-block">
        {{ $errors->first($nameField) ?: $errors->first($dotName) }}
    </div>
@endif

@once
    @push('styles')
        @if($flatpickrCss)
            <link rel="stylesheet" href="{{ $flatpickrCss }}" @if(!empty($cspNonceValue))nonce="{{ $cspNonceValue }}"@endif>
        @endif
    @endpush

    @push('scripts')
        @if($flatpickrJs)
            <script src="{{ $flatpickrJs }}" @if(!empty($cspNonceValue))nonce="{{ $cspNonceValue }}"@endif></script>
        @endif
        @if($flatpickrLocalePt)
            <script src="{{ $flatpickrLocalePt }}" @if(!empty($cspNonceValue))nonce="{{ $cspNonceValue }}"@endif></script>
        @endif
        
        @essentialsScript('datepicker')
    @endpush
@endonce
