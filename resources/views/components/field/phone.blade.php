{{--
/**
 * Componente de Campo de Formulário para Telefone
 * 
 * Este componente renderiza um label, um input com máscara de telefone e as mensagens de erro do Laravel.
 * Suporta modo de visualização (browse) que desabilita o campo mas mantém o valor via hidden.
 *
 */
--}}

<x-misc.label :for="$id" :label="$label" :required="$isRequired" :labelClass="$labelClass" />

@if($disabled && $resolvedValue)
    <input type="hidden" name="{{ $nameField }}" value="{{ $resolvedValue }}">
@endif

<input
    type="tel"
    id="{{ $id }}"
    name="{{ $nameField }}"
    value="{{ $resolvedValue }}"
    placeholder="{{ $placeholder }}"
    autocomplete="off"
    maxlength="{{ $maxlength }}"
    data-phone="true"
    data-phone-type="{{ $type }}"
    @required($isRequired)
    @readonly($readonly)
    @disabled($disabled)
    {{ $ariaAttributes() }}
    {{ $attributes->merge(['class' => $classes]) }}
/>

@include('blade-essentials::field.partials.error')

@once
    @push('scripts')
    {{-- Máscara de telefone brasileiro --}}
    @essentialsScript('phone')
    @endpush
@endonce
