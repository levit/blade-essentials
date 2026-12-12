{{--
/**
 * Componente de Campo de Formulário para URL
 * 
 * Este componente renderiza um label, um input do tipo url e as mensagens de erro do Laravel.
 * Suporta modo de visualização (browse) que desabilita o campo mas mantém o valor via hidden.
 *
 */
--}}

<x-misc.label :for="$id" :label="$label" :required="$isRequired" :labelClass="$labelClass" />

@if($disabled && $resolvedValue)
    <x-field.hidden :nameField="$nameField" :value="$resolvedValue" />
@endif

<input
    class="{{ $classes }}"
    id="{{ $id }}"
    name="{{ $nameField }}"
    type="url"
    value="{{ $resolvedValue }}"
    @readonly($readonly)
    @disabled($disabled)    
    @required($isRequired)
    {{ $ariaAttributes() }}
    {{ $attributes }}
/>

@include('blade-essentials::field.partials.error')
