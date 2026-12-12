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
        <script @essentialsNonce>
        @verbatim
            (function () {
                'use strict';

                if (window.BladeEssentials && window.BladeEssentials.markdown) {
                    return;
                }

                function escapeHtml(value) {
                    return String(value ?? '').replace(/[&<>"']/g, (char) => ({
                        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
                    }[char]));
                }

                /**
                 * Sanitiza o HTML do preview. Usa o DOMPurify (assets.dompurify) quando carregado;
                 * sem ele, aplica um filtro conservador: remove elementos ativos, handlers on* e
                 * URLs javascript:/vbscript:/data: (exceto data:image em <img>).
                 */
                const BLOCKED_TAGS = 'script,iframe,frame,frameset,object,embed,applet,link,meta,base,form,style,template,noscript';
                const URL_ATTRIBUTES = ['href', 'src', 'xlink:href', 'action', 'formaction', 'poster', 'srcset'];

                function fallbackSanitize(html) {
                    const template = document.createElement('template');
                    template.innerHTML = html;

                    template.content.querySelectorAll(BLOCKED_TAGS).forEach((node) => node.remove());
                    template.content.querySelectorAll('*').forEach((element) => {
                        Array.from(element.attributes).forEach((attribute) => {
                            const name = attribute.name.toLowerCase();
                            const value = attribute.value.replace(/[\u0000- ]/g, '').toLowerCase();

                            if (name.startsWith('on')) {
                                element.removeAttribute(attribute.name);
                                return;
                            }

                            if (URL_ATTRIBUTES.includes(name)) {
                                const isImageData = element.tagName === 'IMG' && name === 'src' && value.startsWith('data:image/');
                                if (/^(javascript|vbscript|data):/.test(value) && !isImageData) {
                                    element.removeAttribute(attribute.name);
                                }
                            }
                        });
                    });

                    return template.innerHTML;
                }

                function sanitize(html) {
                    if (window.DOMPurify && typeof window.DOMPurify.sanitize === 'function') {
                        return window.DOMPurify.sanitize(html);
                    }
                    return fallbackSanitize(html);
                }

                // Envolve a seleção (ou insere um exemplo) com os delimitadores da fórmula.
                function insertMathSnippet(editor, prefix, defaultCode, suffix) {
                    const cm = editor.codemirror;
                    const selection = cm.getSelection();
                    cm.replaceSelection(prefix + (selection || defaultCode) + suffix);
                    cm.focus();
                }

                function mathButton(name, className, title, prefix, code, suffix) {
                    return { name, className, title, action: (editor) => insertMathSnippet(editor, prefix, code, suffix) };
                }

                function toolbar() {
                    return [
                        'bold', 'italic', 'heading', '|',
                        'quote', 'unordered-list', 'ordered-list', '|',
                        'link', 'image',
                        { name: 'table-grid', action: EasyMDE.drawTable, className: 'fa fa-table', title: 'Inserir Tabela' },
                        'horizontal-rule', '|',
                        mathButton('math-block', 'btn-math-sqrt', 'Fórmula em Bloco / Equação ($$ ... $$)', '$$\n', 'x = \\frac{-b \\pm \\sqrt{b^2 - 4ac}}{2a}', '\n$$'),
                        mathButton('math-fraction', 'btn-math-fraction', 'Fração Matemática (\\frac{a}{b})', '\\frac{', 'a', '}{b}'),
                        mathButton('math-sigma', 'btn-math-sigma', 'Somatório / Expressão (\\sum)', '$$\n', '\\sum_{i=1}^{n} x_i', '\n$$'),
                        mathButton('math-integral', 'btn-math-integral', 'Integral Definida (\\int_{a}^{b} f(x) dx)', '$$\n', '\\int_{a}^{b} f(x) \\, dx = F(b) - F(a)', '\n$$'),
                        mathButton('math-matrix', 'btn-math-matrix', 'Matriz (\\begin{pmatrix} ... \\end{pmatrix})', '$$\n', 'A = \\begin{pmatrix} 1 & 2 \\\\ 3 & 4 \\end{pmatrix}', '\n$$'),
                        mathButton('math-inline', 'fa fa-superscript', 'Fórmula em Linha ($ ... $)', '$', 'f(x) = y', '$'),
                        '|',
                        'preview', 'side-by-side', 'fullscreen', '|',
                        'guide',
                    ];
                }

                function renderMath(item) {
                    if (!window.katex || !window.katex.renderToString) {
                        return escapeHtml(item.math);
                    }

                    try {
                        if (item.isBlock) {
                            const formula = item.math.replace(/^\$\$|^\\\[/, '').replace(/\$\$$|\\\]$/, '').trim();
                            return '<div class="katex-display my-2 text-center">'
                                + window.katex.renderToString(formula, { displayMode: true, throwOnError: false })
                                + '</div>';
                        }

                        const formula = item.math.replace(/^\$|^\\\(|\$$|\\\)$/g, '').trim();
                        return window.katex.renderToString(formula, { displayMode: false, throwOnError: false });
                    } catch (error) {
                        return escapeHtml(item.math);
                    }
                }

                /**
                 * Preview: protege as fórmulas, compila o markdown, sanitiza o HTML e só então
                 * insere o KaTeX (gerado pela própria biblioteca, sem conteúdo bruto do usuário).
                 */
                function previewRender(plainText, preview) {
                    const mathBlocks = [];
                    let counter = 0;
                    const protect = (isBlock) => (match) => {
                        const id = `@@MATH_${isBlock ? 'BLOCK' : 'INLINE'}_${counter++}@@`;
                        mathBlocks.push({ id, math: match, isBlock });
                        return id;
                    };

                    let text = plainText.replace(/(\$\$[\s\S]*?\$\$|\\\[[\s\S]*?\\\])/g, protect(true));
                    text = text.replace(/(\$(?!\$)((?:\\.|[^$\\\n])+?)\$|\\\(((?:\\.|[^\\])+?)\\\))/g, protect(false));

                    let html = sanitize(this.parent.markdown(text));

                    mathBlocks.forEach((item) => {
                        const rendered = renderMath(item);
                        html = html.replace(item.id, () => rendered);
                    });

                    setTimeout(() => {
                        if (window.renderMathInElement && preview) {
                            window.renderMathInElement(preview, {
                                delimiters: [
                                    { left: '$$', right: '$$', display: true },
                                    { left: '$', right: '$', display: false },
                                    { left: '\\(', right: '\\)', display: false },
                                    { left: '\\[', right: '\\]', display: true },
                                ],
                                throwOnError: false,
                            });
                        }
                    }, 40);

                    return html;
                }

                function initEditor(textarea) {
                    if (textarea.dataset.easymdeInitialized || typeof EasyMDE === 'undefined') {
                        return;
                    }
                    textarea.dataset.easymdeInitialized = 'true';

                    const isReadOnly = textarea.dataset.beMarkdownReadonly === 'true';

                    const editor = new EasyMDE({
                        element: textarea,
                        spellChecker: false,
                        autosave: { enabled: false },
                        placeholder: textarea.getAttribute('placeholder') || '',
                        status: ['lines', 'words', 'cursor'],
                        toolbar: isReadOnly ? false : toolbar(),
                        tabSize: 4,
                        autoDownloadFontAwesome: true,
                        readOnly: isReadOnly,
                        minHeight: '340px',
                        renderingConfig: {
                            singleLineBreaks: false,
                            codeSyntaxHighlighting: true,
                            sanitizerFunction: sanitize,
                        },
                        previewRender,
                    });

                    // Instância exposta no textarea para integrações externas.
                    textarea.easyMDE = editor;

                    if (isReadOnly) {
                        setTimeout(() => {
                            if (!editor.isPreviewActive()) {
                                editor.togglePreview();
                            }
                        }, 100);
                    }

                    editor.codemirror.on('change', () => {
                        textarea.value = editor.value();
                    });

                    if (textarea.form) {
                        textarea.form.addEventListener('submit', () => {
                            textarea.value = editor.value();
                        });
                    }
                }

                function init(scope) {
                    (scope || document).querySelectorAll('textarea[data-be-markdown]').forEach(initEditor);
                }

                window.BladeEssentials = window.BladeEssentials || {};
                window.BladeEssentials.markdown = { init, sanitize };

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', () => init());
                } else {
                    init();
                }
            })();
        @endverbatim
        </script>
    @endonce
@endpush
