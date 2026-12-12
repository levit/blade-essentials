{{--
/**
 * Componente de Campo de Formulário para Tags / Palavras-chave Dinâmicas
 * 
 * Permite digitação com separação imediata por vírgula (,), ponto e vírgula (;) ou Enter em badges/tags,
 * com suporte a remoção individual, colagem de texto múltiplo e sincronização em input oculto.
 */
--}}

@use('Softtan\BladeEssentials\Support\I18n')
<x-misc.label :for="$id . '_input'" :label="$label" :required="$isRequired" :labelClass="$labelClass" />

<div class="tags-field-wrapper" id="{{ $id }}_wrapper" {{ $attributes }}>
    {{-- Container com aparência visual de form-control --}}
    <div class="form-control tags-input-container d-flex flex-wrap align-items-center gap-1 p-2 {{ $hasError ? 'is-invalid' : '' }}"
         id="{{ $id }}_container"
         data-tags-container="true"
         data-field-id="{{ $id }}"
         data-max-tags="{{ $maxTags ?? '' }}"
         style="min-height: calc(1.5em + 0.75rem + 2px); cursor: {{ $isDisabled ? 'default' : 'text' }}; background-color: {{ $isDisabled ? '#e9ecef' : '#fff' }};">
        
        {{-- Área onde as badges são renderizadas --}}
        <div class="tags-badges-list d-inline-flex flex-wrap align-items-center gap-1" id="{{ $id }}_badges">
            @foreach ($tagsList as $tag)
                <span class="badge bg-primary text-white d-inline-flex align-items-center gap-1 px-2 py-1 fs-7 fw-semibold shadow-none me-1 mb-1" data-tag-value="{{ $tag }}">
                    <span>{{ $tag }}</span>
                    @if (!$isDisabled)
                        <button type="button" class="btn-close btn-close-white p-0 ms-1 btn-remove-tag" style="font-size: 0.55rem; cursor: pointer;" aria-label="{{ I18n::get('components.common.remove') }}"></button>
                    @endif
                </span>
            @endforeach
        </div>

        @if (!$isDisabled)
            {{-- Input inline sem bordas para digitação contínua --}}
            <input type="text"
                   id="{{ $id }}_input"
                   class="tags-inline-input border-0 bg-transparent flex-grow-1 p-0 m-0 text-dark"
                   style="outline: none; box-shadow: none; min-width: 160px; font-size: 0.875rem;"
                   placeholder="{{ empty($tagsList) ? $placeholder : '' }}"
                   data-placeholder="{{ $placeholder }}"
                   autocomplete="off"
                   {{ $ariaAttributes(helpId: $helpText ? $id.'_help' : null) }}
                   @if($isRequired && empty($tagsList)) required @endif />
        @elseif (empty($tagsList))
            <span class="text-muted small fst-italic">{{ I18n::get('components.tags.empty') }}</span>
        @endif
    </div>

    {{-- Input hidden que envia o valor serializado para o backend --}}
    <input type="hidden"
           name="{{ $nameField }}"
           id="{{ $id }}_hidden"
           value="{{ $initialValueString }}"
           @if($isRequired) required @endif />

    @if ($helpText && !$isDisabled)
        <div id="{{ $id }}_help" class="form-text text-muted small mt-1">
            <x-misc.icone icon="bi-info-circle" class="me-1" />{{ $helpText }}
        </div>
    @endif

    @include('blade-essentials::field.partials.error')
</div>

@once
    @push('scripts')
    @essentialsScript('tags')
    @endpush
@endonce
