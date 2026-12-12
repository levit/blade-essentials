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

@use('Softtan\BladeEssentials\Support\I18n')
<x-misc.label :for="$id" :label="$label" :required="$isRequired" :labelClass="$labelClass" />

@if ($disabled && $resolvedValue)
    <x-field.hidden :nameField="$nameField" :value="$resolvedValue" />
@endif

<input type="email" id="{{ $id }}" name="{{ $nameField }}" value="{{ $resolvedValue }}"
    placeholder="{{ $placeholder }}" autocomplete="email" spellcheck="false" data-field-email="true"
    data-suggest="{{ $enableSuggestion ? 'true' : 'false' }}"
    data-strict-tld="{{ $strictTld ? 'true' : 'false' }}"
    data-error-msg="{{ $formatErrorMessage }}" data-required-msg="{{ $requiredErrorMessage }}" @required($isRequired) @readonly($readonly)
    @disabled($disabled) {{ $ariaAttributes() }} {{ $attributes->merge(['class' => $classes]) }} />

<div id="{{ $errorId }}" class="invalid-feedback @if ($hasError) d-block @endif"
    data-feedback-for="{{ $id }}" aria-live="polite">@if ($hasError){{ $errorMessage }}@endif</div>

@if ($enableSuggestion)
    <div id="{{ $id }}_suggestion" class="email-suggestion-box mt-1 d-none" data-suggestion-for="{{ $id }}">
        <div class="alert alert-warning py-1 px-2 mb-0 d-inline-flex align-items-center gap-1 small rounded-1 shadow-sm border-warning-subtle">
            <x-misc.icone icone="bi-lightbulb" />
            <span>{{ I18n::get('components.email.suggestion') }} <strong class="suggestion-text"></strong>{{ I18n::get('components.email.suggestion_end') }}</span>
            <x-field.button type="button" size="sm" color="warning" class="py-0 px-2 btn-xs suggestion-apply-btn" :label="I18n::get('components.email.fix')" />
        </div>
    </div>
@endif

@once
    @push('scripts')
        @essentialsScript('email')
    @endpush
@endonce
