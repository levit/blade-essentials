/*! Blade Essentials · select-checkbox.js · componente <x-field.select-checkbox> */
// Textos no idioma configurado, vindos do atributo data-be-i18n da tag <script>.
(function (script) {
    const root = (window.BladeEssentials = window.BladeEssentials || {});
    root.i18n = root.i18n || {};
    try {
        root.i18n['select-checkbox'] = JSON.parse((script && script.dataset.beI18n) || '{}');
    } catch (e) {
        root.i18n['select-checkbox'] = {};
    }
})(document.currentScript);
document.addEventListener('DOMContentLoaded', function () {
    // Texto traduzido; {nome} em 'vars' é substituído. Sem tradução, usa o padrão em português.
    function t(key, fallback, vars) {
        const texts = (window.BladeEssentials.i18n || {})['select-checkbox'] || {};
        let text = typeof texts[key] === 'string' ? texts[key] : fallback;
        Object.keys(vars || {}).forEach(function (k) { text = text.split('{' + k + '}').join(String(vars[k])); });
        return text;
    }

    function updateSelectCheckboxDropdown(wrapper) {
        const placeholder = wrapper.getAttribute('data-placeholder') || t('placeholder', 'Selecione...');
        const allText = wrapper.getAttribute('data-all-selected-text') || t('all_selected', 'Todos selecionados');
        const maxDisplay = parseInt(wrapper.getAttribute('data-max-display') || '2', 10);
        const totalOptions = parseInt(wrapper.getAttribute('data-total-options') || '0', 10);

        const textSpan = wrapper.querySelector('.dropdown-selected-text');
        const checkboxes = wrapper.querySelectorAll('.select-checkbox-item');
        if (!textSpan || checkboxes.length === 0) return;

        const checkedBoxes = Array.from(checkboxes).filter(cb => cb.checked);
        const count = checkedBoxes.length;

        if (count === 0) {
            textSpan.textContent = placeholder;
        } else if (count === totalOptions && totalOptions > maxDisplay) {
            textSpan.textContent = allText;
        } else if (count <= maxDisplay) {
            const labels = checkedBoxes.map(cb => {
                const labelElem = cb.closest('.form-check')?.querySelector('.form-check-label');
                return labelElem ? labelElem.textContent.trim() : cb.value;
            });
            textSpan.textContent = labels.join(', ');
        } else {
            textSpan.textContent = t('count_selected', '{count} selecionados', { count: count });
        }
    }

    // Listener delegado para alterações em checkboxes do componente
    document.addEventListener('change', function (e) {
        if (e.target && e.target.classList.contains('select-checkbox-item')) {
            const wrapper = e.target.closest('[data-select-checkbox="true"]');
            if (wrapper) {
                updateSelectCheckboxDropdown(wrapper);
            }
        }
    });

    // Ações Selecionar Todos / Limpar
    document.addEventListener('click', function (e) {
        const selectAllBtn = e.target.closest('.select-all-action');
        if (selectAllBtn) {
            e.preventDefault();
            const wrapper = selectAllBtn.closest('[data-select-checkbox="true"]');
            if (wrapper) {
                const checkboxes = wrapper.querySelectorAll('.select-checkbox-item');
                checkboxes.forEach(cb => { cb.checked = true; });
                updateSelectCheckboxDropdown(wrapper);
            }
            return;
        }

        const clearAllBtn = e.target.closest('.clear-all-action');
        if (clearAllBtn) {
            e.preventDefault();
            const wrapper = clearAllBtn.closest('[data-select-checkbox="true"]');
            if (wrapper) {
                const checkboxes = wrapper.querySelectorAll('.select-checkbox-item');
                checkboxes.forEach(cb => { cb.checked = false; });
                updateSelectCheckboxDropdown(wrapper);
            }
        }
    });

    // Filtro em tempo real no campo de busca do dropdown
    document.addEventListener('input', function (e) {
        if (e.target && e.target.classList.contains('select-checkbox-search')) {
            const searchInput = e.target;
            const dropdownMenu = searchInput.closest('.dropdown-menu');
            if (!dropdownMenu) return;

            const query = searchInput.value.toLowerCase().trim().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
            const items = dropdownMenu.querySelectorAll('.dropdown-item-text');

            items.forEach(function (item) {
                const label = (item.textContent || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
                item.style.display = label.includes(query) ? '' : 'none';
            });
        }
    });
});
