{{--
/**
 * Componente de Campo de Formulário para E-mail
 *
 * Renderiza label acessível, input type="email" com validador semântico inteligente client-side,
 * diagnóstico explicativo de erros (ausência de @, múltiplos @, espaços, TLDs corrompidos como .coml e .bre),
 * sugestão interativa de correção em 1 clique ("Você quis dizer...? [Corrigir]") e integração
 * com mensagens de erro do Laravel e Bootstrap.
 *
 */
--}}

@php
    $id = $id ?? 'input_' . \Illuminate\Support\Str::slug($nameField ?? ($name ?? 'email'), '_') . '_id';
    $nameField = $nameField ?? ($name ?? 'email');
    $label = $label ?? 'E-mail';
    $labelClass = $labelClass ?? 'small mb-1';
    $resolvedValue = $resolvedValue ?? ($value ?? null);
    $isRequired = $isRequired ?? ($required ?? false);
    $readonly = $readonly ?? false;
    $disabled = $disabled ?? false;
    $hasError = $hasError ?? false;
    $errorMessage = $errorMessage ?? null;
    $classes = $classes ?? ($inputClass ?? 'form-control');
    $placeholder = $placeholder ?? 'exemplo@dominio.com';
    $enableSuggestion = $enableSuggestion ?? true;
    $strictTld = $strictTld ?? true;
    $errorMsg = $errorMessageCustom ?? 'Por favor, informe um endereço de e-mail válido.';
    $requiredMsg = 'O endereço de e-mail é obrigatório.';
@endphp

<x-misc.label :for="$id" :label="$label" :required="$isRequired" :labelClass="$labelClass" />

@if ($disabled && $resolvedValue)
    <x-field.hidden :nameField="$nameField" :value="$resolvedValue" />
@endif

<input type="email" id="{{ $id }}" name="{{ $nameField }}" value="{{ $resolvedValue }}"
    placeholder="{{ $placeholder }}" autocomplete="email" spellcheck="false" data-field-email="true"
    data-suggest="{{ $enableSuggestion ? 'true' : 'false' }}"
    data-strict-tld="{{ $strictTld ? 'true' : 'false' }}"
    data-error-msg="{{ $errorMsg }}" data-required-msg="{{ $requiredMsg }}" @required($isRequired) @readonly($readonly)
    @disabled($disabled) {{ $attributes->merge(['class' => $classes]) }} />

<div id="{{ $id }}_feedback" class="invalid-feedback @if ($hasError) d-block @endif"
    data-feedback-for="{{ $id }}">
    @if ($hasError)
        {{ $errorMessage }}
    @elseif(isset($errors) && ($errors->has($nameField) || ($dotName && $errors->has($dotName))))
        {{ $errors->first($nameField) ?: $errors->first($dotName) }}
    @endif
</div>

@if ($enableSuggestion)
    <div id="{{ $id }}_suggestion" class="email-suggestion-box mt-1 d-none" data-suggestion-for="{{ $id }}">
        <div class="alert alert-warning py-1 px-2 mb-0 d-inline-flex align-items-center gap-1 small rounded-1 shadow-sm border-warning-subtle">
            <x-misc.icone icone="bi-lightbulb" />
            <span>Você quis dizer <strong class="suggestion-text"></strong>?</span>
            <x-field.button type="button" size="sm" color="warning" class="py-0 px-2 btn-xs suggestion-apply-btn" label="Corrigir" />
        </div>
    </div>
@endif

@once
    @push('scripts')
        @essentialsScript('email')
    @endpush
@endonce
