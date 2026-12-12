<x-misc.label :label="$label" :required="$required" :labelClass="$labelClass" />

@if($disabled && $value)
    <input type="hidden" name="{{ $nameField ?? $name }}" value="{{ $value }}">
@endif

@foreach($options as $optionValue => $text)
    <div class="{{ $wrapperClasses ?? 'form-check' }}">
        <input
            type="radio"
            id="{{ $id }}_{{ $optionValue }}"
            name="{{ $nameField ?? $name }}"
            value="{{ $optionValue }}"
            @checked((string) $selected === (string) $optionValue)
            @disabled($isDisabled)
            @if($required) required @endif
            {{ $ariaAttributes() }}
            {{ $attributes->merge(['class' => $baseRadioClasses ?? 'form-check-input']) }}
        />

        <label class="{{ $labelClass }}" for="{{ $id }}_{{ $optionValue }}">
            {{ $text }}
        </label>
    </div>
@endforeach

@include('blade-essentials::field.partials.error', ['errorClass' => 'text-danger small mt-1'])
