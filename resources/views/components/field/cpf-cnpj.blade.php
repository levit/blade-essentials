{{--
/**
 * Componente de Campo de Formulário para CPF ou CNPJ
 * 
 * Este componente renderiza um label, um input com máscara e validação algorítmica
 * (dígitos verificadores oficiais) client-side e as mensagens de erro do Laravel.
 * Suporta modo de visualização (browse) que desabilita o campo mas mantém o valor via hidden.
 *
 */
--}}

<x-misc.label :for="$id" :label="$label" :required="$isRequired" :labelClass="$labelClass" />

@if($disabled && $resolvedValue)
    <input type="hidden" name="{{ $nameField }}" value="{{ $resolvedValue }}">
@endif

<input
    type="text"
    id="{{ $id }}"
    name="{{ $nameField }}"
    value="{{ $resolvedValue }}"
    placeholder="{{ $placeholder }}"
    maxlength="{{ $maxlength }}"
    data-cpf-cnpj="true"
    data-doc-type="{{ $type }}"
    @required($isRequired)
    @readonly($readonly)
    @disabled($disabled)
    {{ $attributes->merge(['class' => $classes]) }}
/>

<div id="{{ $id }}_feedback" class="invalid-feedback" data-feedback-for="{{ $id }}">
    @if($hasError)
        {{ $errorMessage }}
    @elseif(isset($errors) && ($errors->has($nameField) || ($dotName && $errors->has($dotName))))
        {{ $errors->first($nameField) ?: $errors->first($dotName) }}
    @endif
</div>

@once
    @push('scripts')
        @essentialsScript('cpf-cnpj')
    @endpush
@endonce