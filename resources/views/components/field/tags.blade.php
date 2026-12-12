{{--
/**
 * Componente de Campo de Formulário para Tags / Palavras-chave Dinâmicas
 * 
 * Permite digitação com separação imediata por vírgula (,), ponto e vírgula (;) ou Enter em badges/tags,
 * com suporte a remoção individual, colagem de texto múltiplo e sincronização em input oculto.
 */
--}}

@php
    $attributes ??= new \Illuminate\View\ComponentAttributeBag;
    $id ??= 'tags_' . \Illuminate\Support\Str::slug($nameField ?? ($name ?? 'tags'), '_') . '_id';
    $nameField = $nameField ?? ($name ?? 'tags');
    $label ??= null;
    $labelClass ??= 'small mb-1';
    $placeholder ??= 'Digite uma palavra-chave e tecle vírgula (,) ou ponto e vírgula (;)...';
    $helpText ??= 'Digite e pressione vírgula (,) ou ponto e vírgula (;) para separar as palavras-chave.';
    $maxTags ??= null;
    $isRequired ??= ($required ?? false);
    $isDisabled ??= ($disabled ?? ($readonly ?? false));

    if (!isset($tagsList)) {
        $rawVal = $value ?? null;
        if (is_array($rawVal)) {
            $tList = $rawVal;
        } elseif (is_string($rawVal) && trim($rawVal) !== '') {
            $tList = preg_split('/[,;]+/', $rawVal, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        } else {
            $tList = [];
        }
        $tagsList = array_values(array_unique(array_map('trim', $tList)));
    }
    $initialValueString ??= implode(', ', $tagsList);
    $hasError ??= false;
    $errorMessage ??= null;
@endphp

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
                        <button type="button" class="btn-close btn-close-white p-0 ms-1 btn-remove-tag" style="font-size: 0.55rem; cursor: pointer;" aria-label="Remover"></button>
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
                   @if($isRequired && empty($tagsList)) required @endif />
        @elseif (empty($tagsList))
            <span class="text-muted small fst-italic">Nenhuma palavra-chave informada.</span>
        @endif
    </div>

    {{-- Input hidden que envia o valor serializado para o backend --}}
    <input type="hidden"
           name="{{ $nameField }}"
           id="{{ $id }}_hidden"
           value="{{ $initialValueString }}"
           @if($isRequired) required @endif />

    @if ($helpText && !$isDisabled)
        <div class="form-text text-muted small mt-1">
            <x-misc.icone icon="bi-info-circle" class="me-1" />{{ $helpText }}
        </div>
    @endif

    @if($hasError)
        <div class="invalid-feedback d-block">{{ $errorMessage }}</div>
    @endif
</div>

@once
    @push('scripts')
    @essentialsScript('tags')
    @endpush
@endonce

