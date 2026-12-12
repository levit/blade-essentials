/*! Blade Essentials · markdown.js · componente <x-field.markdown> */
// Textos no idioma configurado, vindos do atributo data-be-i18n da tag <script>.
(function (script) {
    const root = (window.BladeEssentials = window.BladeEssentials || {});
    root.i18n = root.i18n || {};
    try {
        root.i18n['markdown'] = JSON.parse((script && script.dataset.beI18n) || '{}');
    } catch (e) {
        root.i18n['markdown'] = {};
    }
})(document.currentScript);
(function () {
    'use strict';
    // Texto traduzido; {nome} em 'vars' é substituído. Sem tradução, usa o padrão em português.
    function t(key, fallback, vars) {
        const texts = (window.BladeEssentials.i18n || {})['markdown'] || {};
        let text = typeof texts[key] === 'string' ? texts[key] : fallback;
        Object.keys(vars || {}).forEach(function (k) { text = text.split('{' + k + '}').join(String(vars[k])); });
        return text;
    }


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
            { name: 'table-grid', action: EasyMDE.drawTable, className: 'fa fa-table', title: t('insert_table', 'Inserir Tabela') },
            'horizontal-rule', '|',
            mathButton('math-block', 'btn-math-sqrt', t('math_block', 'Fórmula em Bloco / Equação ($$ ... $$)'), '$$\n', 'x = \\frac{-b \\pm \\sqrt{b^2 - 4ac}}{2a}', '\n$$'),
            mathButton('math-fraction', 'btn-math-fraction', t('math_fraction', 'Fração Matemática (\\frac{a}{b})'), '\\frac{', 'a', '}{b}'),
            mathButton('math-sigma', 'btn-math-sigma', t('math_sum', 'Somatório / Expressão (\\sum)'), '$$\n', '\\sum_{i=1}^{n} x_i', '\n$$'),
            mathButton('math-integral', 'btn-math-integral', t('math_integral', 'Integral Definida (\\int_{a}^{b} f(x) dx)'), '$$\n', '\\int_{a}^{b} f(x) \\, dx = F(b) - F(a)', '\n$$'),
            mathButton('math-matrix', 'btn-math-matrix', t('math_matrix', 'Matriz (\\begin{pmatrix} ... \\end{pmatrix})'), '$$\n', 'A = \\begin{pmatrix} 1 & 2 \\\\ 3 & 4 \\end{pmatrix}', '\n$$'),
            mathButton('math-inline', 'fa fa-superscript', t('math_inline', 'Fórmula em Linha ($ ... $)'), '$', 'f(x) = y', '$'),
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
