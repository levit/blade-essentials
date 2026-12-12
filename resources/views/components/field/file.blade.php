{{--
/**
 * Componente de Campo de Arquivo (File) - Princípio de Responsabilidade Única (SOLID)
 *
 * Responsável estritamente pelo controle de envio de arquivos:
 * - Botão estilizado de seleção e input file
 * - Validação client-side de tamanho (maxSize) e formatos (accept)
 * - Botão de remoção e sinalização de exclusão (nameField_remove)
 * - Sincronização reativa com o componente externo de visualização (x-field.image ou tag img)
 *
 * A responsabilidade de renderizar molduras, placeholders ou imagens cabe exclusivamente
 * ao componente <x-field.image>.
 */
--}}

@use('Softtan\BladeEssentials\Support\I18n')
<div {{ $attributes->merge(['class' => 'field-file-wrapper']) }}>
    <x-misc.label :for="$id" :label="$label" :required="$isRequired" :labelClass="$labelClass" />

    <div class="file-input-wrapper mb-2">
        <input
            type="file"
            id="{{ $id }}"
            name="{{ $nameField }}"
            accept="{{ $accept }}"
            class="d-none {{ ($visibleButtons && !$isDisabled) ? '' : 'd-none' }}"
            @required($required)
            @disabled($isDisabled)
            data-max-size="{{ $maxSize }}"
            data-be-file
            data-be-file-target="{{ $targetPreviewId }}"
            {{ $ariaAttributes() }}
        />

        <div class="d-flex flex-wrap align-items-center gap-2">
            <label for="{{ $id }}"
                class="btn btn-sm btn-primary mb-0 shadow-sm {{ $isDisabled ? 'disabled' : '' }} {{ ($visibleButtons && !$isDisabled) ? '' : 'd-none' }}">
                <x-misc.icone :icon="$buttonIcon" color="secondary"/> {{ $buttonText }}
            </label>

            @if($allowRemove && $hasFile && !$isDisabled)
                <button
                    type="button"
                    id="btn_remove_{{ $id }}"
                    class="btn btn-sm btn-outline-danger mb-0 {{ $visibleButtons ? '' : 'd-none' }}"
                    data-be-file-remove="{{ $id }}">
                    <x-misc.icone :icon="$removeIcon" color="danger" /> {{ $removeText }}
                </button>
            @endif

            @if($allowRemove)
                <input type="hidden" name="{{ $nameField }}_remove" id="{{ $id }}_remove" value="0">
            @endif
        </div>

        @if($showFileName)
            <div id="filename_{{ $id }}" class="small text-primary fw-semibold mt-2" style="display: none;"></div>
        @endif
    </div>

    {{-- INFORMAÇÃO DE TAMANHO MÁXIMO (SE NÃO HOUVER INSTRUÇÃO EXTERNA) --}}
    @if($maxSize && $visibleButtons && !$isDisabled)
        <div class="form-text small text-muted mt-1">
            {{ I18n::get('components.file.max_size', ['size' => $maxSize]) }}
        </div>
    @endif

    {{-- ERRO DE VALIDAÇÃO --}}
    @include('blade-essentials::field.partials.error', ['errorClass' => 'invalid-feedback d-block mt-1'])
</div>

@once
    @push('scripts')
        @essentialsScript('file')
    @endpush
@endonce
