@php
    $cspNonce = ($cspNonce ?? null) ?: \Softtan\BladeEssentials\Support\AssetSupport::nonce();
    $mdStyles = array_merge(
        \Softtan\BladeEssentials\Support\AssetSupport::list('easymde.css'),
        \Softtan\BladeEssentials\Support\AssetSupport::list('easymde.icon_css'),
        \Softtan\BladeEssentials\Support\AssetSupport::list('katex.css'),
    );
    $mdScripts = array_merge(
        \Softtan\BladeEssentials\Support\AssetSupport::list('dompurify.js'),
        \Softtan\BladeEssentials\Support\AssetSupport::list('easymde.js'),
        \Softtan\BladeEssentials\Support\AssetSupport::list('katex.js'),
        \Softtan\BladeEssentials\Support\AssetSupport::list('katex.auto_render'),
    );
@endphp
@push('styles')
    @once
        @foreach($mdStyles as $asset)
            <link @essentialsNonce rel="stylesheet" href="{{ $asset['url'] }}" @if($asset['integrity']) integrity="{{ $asset['integrity'] }}" crossorigin="anonymous" @endif>
        @endforeach
        <style @essentialsNonce($cspNonce)>
            .EasyMDEContainer .CodeMirror {
                font-family: var(--bs-font-monospace, monospace);
                font-size: 0.95rem;
                min-height: 180px;
                border-bottom-left-radius: 0.35rem;
                border-bottom-right-radius: 0.35rem;
            }
            .EasyMDEContainer .editor-toolbar {
                border-top-left-radius: 0.35rem;
                border-top-right-radius: 0.35rem;
                border-color: #ced4da;
                background-color: #f8fafc;
            }
            .EasyMDEContainer .editor-toolbar button {
                color: #495057 !important;
            }
            .EasyMDEContainer .editor-toolbar button:hover,
            .EasyMDEContainer .editor-toolbar button.active {
                background-color: #e2e8f0;
                border-color: #cbd5e1;
            }
            .EasyMDEContainer .editor-toolbar button i,
            .EasyMDEContainer .editor-toolbar button i.fa {
                font-size: 14px;
                display: inline-block;
            }
            /* Previne interferência de classes do Bootstrap (.table) na barra de ferramentas */
            .EasyMDEContainer .editor-toolbar button.table,
            .EasyMDEContainer .editor-toolbar button.table-grid,
            .EasyMDEContainer .editor-toolbar .table {
                all: unset;
                display: inline-flex !important;
                align-items: center;
                justify-content: center;
                width: 30px !important;
                min-width: 30px !important;
                max-width: 30px !important;
                height: 30px !important;
                margin: 0 !important;
                padding: 0 !important;
                border: 1px solid transparent !important;
                border-radius: 3px !important;
                background: transparent !important;
                color: #495057 !important;
                box-shadow: none !important;
                vertical-align: middle !important;
                cursor: pointer !important;
                box-sizing: border-box !important;
                float: none !important;
                clear: none !important;
            }
            .EasyMDEContainer .editor-toolbar button.table:hover,
            .EasyMDEContainer .editor-toolbar button.table-grid:hover,
            .EasyMDEContainer .editor-toolbar button.table.active,
            .EasyMDEContainer .editor-toolbar button.table-grid.active {
                background-color: #e2e8f0 !important;
                border-color: #cbd5e1 !important;
            }
            /* Botões personalizados para fórmulas matemáticas */
            .EasyMDEContainer .editor-toolbar button.btn-math-sqrt:before {
                content: "√x";
                font-size: 13px;
                font-weight: bold;
                font-family: serif, "Times New Roman", Times;
                line-height: 1;
            }
            .EasyMDEContainer .editor-toolbar button.btn-math-fraction:before {
                content: "½";
                font-size: 14px;
                font-weight: bold;
                font-family: serif, "Times New Roman", Times;
                line-height: 1;
            }
            .EasyMDEContainer .editor-toolbar button.btn-math-sigma:before {
                content: "∑";
                font-size: 15px;
                font-weight: bold;
                font-family: serif, "Times New Roman", Times;
                line-height: 1;
            }
            .EasyMDEContainer .editor-toolbar button.btn-math-integral:before {
                content: "∫";
                font-size: 16px;
                font-weight: bold;
                font-family: serif, "Times New Roman", Times;
                line-height: 1;
            }
            .EasyMDEContainer .editor-toolbar button.btn-math-matrix:before {
                content: "(::)";
                font-size: 11px;
                font-weight: bold;
                font-family: monospace, sans-serif;
                line-height: 1;
                letter-spacing: -1px;
            }
            [data-bs-theme="dark"] .EasyMDEContainer .editor-toolbar {
                background-color: #1e293b;
                border-color: #334155;
            }
            [data-bs-theme="dark"] .EasyMDEContainer .editor-toolbar button,
            [data-bs-theme="dark"] .EasyMDEContainer .editor-toolbar button.table,
            [data-bs-theme="dark"] .EasyMDEContainer .editor-toolbar button.table-grid {
                color: #e2e8f0 !important;
            }
            [data-bs-theme="dark"] .EasyMDEContainer .editor-toolbar button:hover,
            [data-bs-theme="dark"] .EasyMDEContainer .editor-toolbar button.active,
            [data-bs-theme="dark"] .EasyMDEContainer .editor-toolbar button.table:hover,
            [data-bs-theme="dark"] .EasyMDEContainer .editor-toolbar button.table-grid:hover,
            [data-bs-theme="dark"] .EasyMDEContainer .editor-toolbar button.table.active,
            [data-bs-theme="dark"] .EasyMDEContainer .editor-toolbar button.table-grid.active {
                background-color: #334155 !important;
                border-color: #475569 !important;
            }
            [data-bs-theme="dark"] .EasyMDEContainer .CodeMirror {
                background-color: #0f172a;
                border-color: #334155;
                color: #f8fafc;
            }
            [data-bs-theme="dark"] .EasyMDEContainer .editor-preview-full,
            [data-bs-theme="dark"] .EasyMDEContainer .editor-preview-side {
                background-color: #0f172a;
                color: #f8fafc;
                border-color: #334155;
            }
            .EasyMDEContainer .editor-preview-active {
                border-radius: 0.35rem;
                padding: 1rem 1.25rem;
            }
            [data-bs-theme="dark"] .katex {
                color: #f8fafc;
            }
        </style>
    @endonce
@endpush

@php
    $attributes ??= new \Illuminate\View\ComponentAttributeBag;
    $id ??= 'markdown_' . \Illuminate\Support\Str::slug($nameField ?? ($name ?? 'markdown'), '_') . '_id';
    $nameField = $nameField ?? ($name ?? 'markdown');
    $label ??= '';
    $labelClass ??= 'small mb-1 fw-bold';
    $rows ??= 12;
    $placeholder ??= 'Digite o texto em markdown ou insira fórmulas matemáticas...';
    $resolvedValue ??= ($value ?? '');
    $isRequired ??= ($required ?? false);
    $disabled ??= false;
    $readonly ??= false;
    $isReadOnlyOrDisabled ??= ($readonly || $disabled);
    $showMdBadge ??= false;
    $showMathBadge ??= false;
    $helpText ??= '';
    $hasError ??= false;
    $errorMessage ??= null;
@endphp

<div class="mb-3">
    @if ($label)
        <div class="d-flex justify-content-between align-items-center mb-1">
            <x-misc.label :for="$id" :label="$label" :required="$isRequired" :labelClass="$labelClass" class="mb-0" />
            <div class="d-flex gap-1">
                @if ($showMdBadge)
                    <x-misc.badge color="light" class="text-secondary border font-monospace small">
                        <x-misc.icone icon="bi-markdown" class="me-1" />Markdown
                    </x-misc.badge>
                @endif
                @if ($showMathBadge)
                    <x-misc.badge color="light" class="text-primary border font-monospace small" title="Fórmulas matemáticas com KaTeX / LaTeX">
                        <x-misc.icone icon="bi-calculator" class="me-1" />LaTeX/KaTeX
                    </x-misc.badge>
                @endif
            </div>
        </div>
    @endif

    <textarea
        id="{{ $id }}"
        name="{{ $nameField }}"
        rows="{{ $rows }}"
        placeholder="{{ $placeholder }}"
        data-be-markdown
        data-be-markdown-readonly="{{ $isReadOnlyOrDisabled ? 'true' : 'false' }}"
        @disabled($disabled)
        @readonly($readonly)
        class="form-control {{ $hasError ? 'is-invalid' : '' }}"
        {{ $attributes }}
    >{{ $resolvedValue }}</textarea>

    @if ($helpText && !$isReadOnlyOrDisabled)
        <div class="form-text text-muted small mt-1">
            <x-misc.icone icon="bi-info-circle" class="me-1" />{{ $helpText }}
        </div>
    @endif

    @if($hasError)
        <div class="invalid-feedback d-block">{{ $errorMessage }}</div>
    @endif
</div>

@push('scripts')
    @once
        @foreach($mdScripts as $asset)
            <script @essentialsNonce($cspNonce) src="{{ $asset['url'] }}" @if($asset['integrity']) integrity="{{ $asset['integrity'] }}" crossorigin="anonymous" @endif></script>
        @endforeach
        @essentialsScript('markdown')
    @endonce
@endpush
