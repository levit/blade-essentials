<x-misc.label :for="$id" :label="$label" :required="$required" :labelClass="$labelClass" />

@if($disabled && $value)
    <x-field.hidden :nameField="$nameField ?? $name" :value="$value" />
@endif

<textarea
    id="{{ $id }}"
    name="{{ $nameField ?? $name }}"
    rows="{{ $rows }}"
    @readonly($readonly)
    @disabled($disabled)
    @if($required) required @endif
    {{ $ariaAttributes() }}
    {{ $attributes->merge(['class' => $classes]) }}
>{{ $value }}</textarea>

@include('blade-essentials::field.partials.error')
