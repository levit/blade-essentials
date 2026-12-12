{{--
/**
 * Componente de Campo de Formulário para CEP
 * 
 * Este componente renderiza um label, um input com máscara de CEP e as mensagens de erro do Laravel.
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
    data-field-cep="true"
    data-autofill="{{ $autofill ? 'true' : 'false' }}"
    data-search-url="{{ $resolvedSearchUrl }}"
    @if($containerSelector) data-container-selector="{{ $containerSelector }}" @endif
    @required($isRequired)
    @readonly($readonly)
    @disabled($disabled)
    {{ $attributes->merge(['class' => $classes]) }}
/>

{{-- Alerta/aviso amigável quando CEP não for localizado ou for inválido, permitindo continuar normalmente --}}
<div class="cep-warning-feedback small text-warning mt-1 d-none" id="{{ $id }}_warning" role="status">
    <x-misc.icone icon="bi-exclamation-triangle-fill" class="me-1 text-warning" />
    <span class="cep-warning-message"></span>
</div>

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
    @push('scripts')
        @essentialsScript('cep')
    @endpush
@endonce