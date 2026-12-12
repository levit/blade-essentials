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

@php
    $attributes ??= new \Illuminate\View\ComponentAttributeBag;
    $id ??= 'file_' . \Illuminate\Support\Str::slug($nameField ?? ($name ?? 'file'), '_') . '_id';
    $nameField = $nameField ?? ($name ?? 'file');
    $label ??= '';
    $labelClass ??= 'small mb-1 fw-semibold text-dark';
    $isRequired ??= ($required ?? false);
    $isDisabled ??= ($disabled ?? ($readonly ?? false));
    $accept ??= 'image/png,image/jpeg,image/webp,image/svg+xml';
    $visibleButtons ??= true;
    $allowRemove ??= true;
    $hasFile ??= false;
    $showFileName ??= true;
    $buttonIcon ??= 'upload';
    $buttonText ??= 'Selecionar arquivo';
    $removeIcon ??= 'trash';
    $removeText ??= 'Remover arquivo';
    $maxSize ??= '5';
    $targetPreviewId ??= $nameField;
    $hasError ??= false;
    $errorMessage ??= null;
@endphp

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
            Tamanho máximo: {{ $maxSize }} MB
        </div>
    @endif

    {{-- ERRO DE VALIDAÇÃO --}}
    @if($hasError)
        <div class="invalid-feedback d-block mt-1">
            {{ $errorMessage }}
        </div>
    @endif
</div>

@once
    @push('scripts')
        <script @essentialsNonce>
        @verbatim
            (function () {
                const byId = (id) => document.getElementById(id);

                function hideFileName(span) {
                    if (span) {
                        span.replaceChildren();
                        span.style.display = 'none';
                    }
                }

                function rejectFile(input, span, message) {
                    alert(message);
                    input.value = '';
                    hideFileName(span);
                }

                function isAccepted(file, accept) {
                    if (!accept) {
                        return true;
                    }

                    return accept.split(',').map((t) => t.trim()).filter(Boolean).some((type) => {
                        if (type.startsWith('.')) {
                            return file.name.toLowerCase().endsWith(type.toLowerCase());
                        }

                        return new RegExp('^' + type.replace(/[.+?^${}()|[\]\\]/g, '\\$&').replace('*', '.*') + '$').test(file.type);
                    });
                }

                function previewElements(targetId) {
                    return {
                        img: byId('preview_img_' + targetId) || byId(targetId),
                        container: byId('preview_container_' + targetId),
                        placeholder: byId('preview_placeholder_' + targetId),
                    };
                }

                function showFileName(span, file) {
                    if (!span) {
                        return;
                    }

                    const icon = document.createElement('i');
                    icon.className = 'bi bi-file-earmark-check me-1';
                    const label = document.createElement('strong');
                    label.textContent = 'Arquivo selecionado:';
                    const size = document.createElement('span');
                    size.className = 'text-muted';
                    size.textContent = '(' + (file.size / (1024 * 1024)).toFixed(2) + ' MB)';

                    span.replaceChildren(icon, label, ' ' + file.name + ' ', size);
                    span.style.display = 'block';
                }

                function handleChange(input) {
                    const span = byId('filename_' + input.id);
                    const removeInput = byId(input.id + '_remove');
                    const targetId = input.dataset.beFileTarget || '';

                    if (!input.files || input.files.length === 0) {
                        hideFileName(span);
                        return;
                    }

                    const file = input.files[0];

                    // Validação client-side de tipo de arquivo
                    if (!isAccepted(file, input.accept)) {
                        rejectFile(input, span, 'Tipo de arquivo não permitido.');
                        return;
                    }

                    // Validação client-side de tamanho em MB
                    const maxSize = parseFloat(input.dataset.maxSize || 0);
                    if (maxSize > 0 && file.size / (1024 * 1024) > maxSize) {
                        rejectFile(input, span, `Arquivo muito grande. Tamanho máximo: ${maxSize} MB`);
                        return;
                    }

                    showFileName(span, file);

                    // Se houver sinalização de remoção pendente, reseta para 0
                    if (removeInput) {
                        removeInput.value = '0';
                    }

                    // Sincronização reativa com o componente de visualização x-field.image
                    if (file.type.startsWith('image/') && targetId) {
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            const preview = previewElements(targetId);
                            if (preview.img) {
                                preview.img.src = e.target.result;
                            }
                            if (preview.container) {
                                preview.container.classList.remove('d-none');
                                preview.container.style.display = 'block';
                            }
                            if (preview.placeholder) {
                                preview.placeholder.classList.add('d-none');
                            }
                        };
                        reader.readAsDataURL(file);
                    }
                }

                function handleRemove(button) {
                    const id = button.dataset.beFileRemove;
                    const fileInput = byId(id);
                    const removeInput = byId(id + '_remove');
                    const targetId = fileInput ? (fileInput.dataset.beFileTarget || '') : '';

                    // Sincronização com o componente de visualização x-field.image
                    if (targetId) {
                        const preview = previewElements(targetId);
                        if (preview.container) {
                            preview.container.classList.add('d-none');
                            preview.container.style.display = 'none';
                        }
                        if (preview.img) {
                            preview.img.src = '';
                        }
                        if (preview.placeholder) {
                            preview.placeholder.classList.remove('d-none');
                        }
                    }

                    // Sinalização de exclusão e reset do controle
                    if (removeInput) {
                        removeInput.value = '1';
                    }
                    if (fileInput) {
                        fileInput.value = '';
                    }
                    hideFileName(byId('filename_' + id));
                    button.classList.add('d-none');
                }

                // Delegação: atende instâncias renderizadas depois (modais, conteúdo dinâmico).
                document.addEventListener('change', (event) => {
                    if (event.target instanceof HTMLInputElement && event.target.matches('[data-be-file]')) {
                        handleChange(event.target);
                    }
                });

                document.addEventListener('click', (event) => {
                    const button = event.target instanceof Element ? event.target.closest('[data-be-file-remove]') : null;
                    if (button) {
                        handleRemove(button);
                    }
                });
            })();
        @endverbatim
        </script>
    @endpush
@endonce
