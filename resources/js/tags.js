/*! Blade Essentials · tags.js · componente <x-field.tags> */
// Textos no idioma configurado, vindos do atributo data-be-i18n da tag <script>.
(function (script) {
    const root = (window.BladeEssentials = window.BladeEssentials || {});
    root.i18n = root.i18n || {};
    try {
        root.i18n['tags'] = JSON.parse((script && script.dataset.beI18n) || '{}');
    } catch (e) {
        root.i18n['tags'] = {};
    }
})(document.currentScript);
document.addEventListener('DOMContentLoaded', function() {
    // Texto traduzido; {nome} em 'vars' é substituído. Sem tradução, usa o padrão em português.
    function t(key, fallback, vars) {
        const texts = (window.BladeEssentials.i18n || {})['tags'] || {};
        let text = typeof texts[key] === 'string' ? texts[key] : fallback;
        Object.keys(vars || {}).forEach(function (k) { text = text.split('{' + k + '}').join(String(vars[k])); });
        return text;
    }

    initAllTagsContainers();
});

if (document.readyState === 'interactive' || document.readyState === 'complete') {
    initAllTagsContainers();
}

function initAllTagsContainers() {
    const containers = document.querySelectorAll('[data-tags-container="true"]');
    containers.forEach(function(container) {
        if (container.dataset.initialized === 'true') return;
        container.dataset.initialized = 'true';

        const fieldId = container.dataset.fieldId;
        const input = document.getElementById(fieldId + '_input');
        const hidden = document.getElementById(fieldId + '_hidden');
        const badgesList = document.getElementById(fieldId + '_badges');
        const maxTags = container.dataset.maxTags ? parseInt(container.dataset.maxTags) : null;
        const placeholder = input ? input.dataset.placeholder : '';

        container.addEventListener('click', function(e) {
            if (e.target.classList.contains('btn-remove-tag')) return;
            if (input) input.focus();
        });

        badgesList.addEventListener('click', function(e) {
            const btn = e.target.closest('.btn-remove-tag');
            if (!btn) return;
            e.stopPropagation();
            const badge = btn.closest('.badge');
            if (badge) {
                badge.remove();
                syncHidden();
                if (input) input.focus();
            }
        });

        function getTagsArray() {
            const badges = badgesList.querySelectorAll('.badge');
            const arr = [];
            badges.forEach(function(b) {
                const val = b.dataset.tagValue || b.querySelector('span')?.textContent?.trim();
                if (val) arr.push(val);
            });
            return arr;
        }

        function syncHidden() {
            const tags = getTagsArray();
            if (hidden) {
                hidden.value = tags.join(', ');
            }
            if (input) {
                input.placeholder = tags.length === 0 ? placeholder : '';
            }
        }

        function addTag(rawText) {
            if (!rawText) return;
            const parts = rawText.split(/[,;]+/);
            const currentTags = getTagsArray();

            parts.forEach(function(part) {
                const clean = part.trim();
                if (clean.length === 0) return;
                if (maxTags !== null && currentTags.length >= maxTags) return;

                const exists = currentTags.some(function(t) {
                    return t.toLowerCase() === clean.toLowerCase();
                });

                if (!exists) {
                    currentTags.push(clean);

                    const badge = document.createElement('span');
                    badge.className = 'badge bg-primary text-white d-inline-flex align-items-center gap-1 px-2 py-1 fs-7 fw-semibold shadow-none me-1 mb-1';
                    badge.dataset.tagValue = clean;

                    const span = document.createElement('span');
                    span.textContent = clean;
                    badge.appendChild(span);

                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'btn-close btn-close-white p-0 ms-1 btn-remove-tag';
                    btn.style.fontSize = '0.55rem';
                    btn.style.cursor = 'pointer';
                    btn.setAttribute('aria-label', t('remove', 'Remover'));
                    badge.appendChild(btn);

                    badgesList.appendChild(badge);
                }
            });

            syncHidden();
        }

        if (input) {
            input.addEventListener('keydown', function(e) {
                if (e.key === ',' || e.key === ';' || e.key === 'Enter') {
                    e.preventDefault();
                    addTag(this.value);
                    this.value = '';
                } else if (e.key === 'Backspace' && this.value === '') {
                    const badges = badgesList.querySelectorAll('.badge');
                    if (badges.length > 0) {
                        badges[badges.length - 1].remove();
                        syncHidden();
                    }
                }
            });

            input.addEventListener('input', function() {
                if (this.value.includes(',') || this.value.includes(';')) {
                    addTag(this.value);
                    this.value = '';
                }
            });

            input.addEventListener('paste', function(e) {
                e.preventDefault();
                const text = (e.clipboardData || window.clipboardData).getData('text');
                if (text) {
                    addTag(text);
                    this.value = '';
                }
            });

            input.addEventListener('blur', function() {
                if (this.value.trim() !== '') {
                    addTag(this.value);
                    this.value = '';
                }
            });
        }
    });
}
