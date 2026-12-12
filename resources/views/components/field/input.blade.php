<x-misc.label :for="$id" :label="$label" :required="$required" :labelClass="$labelClass" />

@if($disabled && $value)
    <x-field.hidden :nameField="$nameField ?? $name" :value="$value" />
@endif

<input
    id="{{ $id }}"
    name="{{ $nameField ?? $name }}"  
    type="{{ $inputType }}"
    value="{{ $value }}"
    @if($required) required @endif
    @readonly($readonly)
    @disabled($disabled)
    {{ $ariaAttributes() }}
    {{ $attributes->merge(['class' => $classes]) }}
/>

@include('blade-essentials::field.partials.error')
