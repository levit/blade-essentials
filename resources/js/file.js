/*! Blade Essentials · file.js · componente <x-field.file> */
// Textos no idioma configurado, vindos do atributo data-be-i18n da tag <script>.
(function (script) {
    const root = (window.BladeEssentials = window.BladeEssentials || {});
    root.i18n = root.i18n || {};
    try {
        root.i18n['file'] = JSON.parse((script && script.dataset.beI18n) || '{}');
    } catch (e) {
        root.i18n['file'] = {};
    }
})(document.currentScript);
(function () {
    // Texto traduzido; {nome} em 'vars' é substituído. Sem tradução, usa o padrão em português.
    function t(key, fallback, vars) {
        const texts = (window.BladeEssentials.i18n || {})['file'] || {};
        let text = typeof texts[key] === 'string' ? texts[key] : fallback;
        Object.keys(vars || {}).forEach(function (k) { text = text.split('{' + k + '}').join(String(vars[k])); });
        return text;
    }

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
        label.textContent = t('selected', 'Arquivo selecionado:');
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
            rejectFile(input, span, t('invalid_type', 'Tipo de arquivo não permitido.'));
            return;
        }

        // Validação client-side de tamanho em MB
        const maxSize = parseFloat(input.dataset.maxSize || 0);
        if (maxSize > 0 && file.size / (1024 * 1024) > maxSize) {
            rejectFile(input, span, t('too_large', 'Arquivo muito grande. Tamanho máximo: {size} MB', { size: maxSize }));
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
