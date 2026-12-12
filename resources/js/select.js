/*! Blade Essentials · select.js · componente <x-field.select> */
// Textos no idioma configurado, vindos do atributo data-be-i18n da tag <script>.
(function (script) {
    const root = (window.BladeEssentials = window.BladeEssentials || {});
    root.i18n = root.i18n || {};
    try {
        root.i18n['select'] = JSON.parse((script && script.dataset.beI18n) || '{}');
    } catch (e) {
        root.i18n['select'] = {};
    }
})(document.currentScript);
(function() {
    'use strict';
    // Texto traduzido; {nome} em 'vars' é substituído. Sem tradução, usa o padrão em português.
    function t(key, fallback, vars) {
        const texts = (window.BladeEssentials.i18n || {})['select'] || {};
        let text = typeof texts[key] === 'string' ? texts[key] : fallback;
        Object.keys(vars || {}).forEach(function (k) { text = text.split('{' + k + '}').join(String(vars[k])); });
        return text;
    }


    /**
     * Monta a URL da API substituindo :param, :id, :uf ou anexando ao final
     */
    function buildApiUrl(baseUrl, paramValue, urlParamName) {
        if (!baseUrl) return '';
        const encoded = encodeURIComponent(paramValue);

        if (baseUrl.includes(':param')) {
            return baseUrl.replace(':param', encoded);
        }
        if (urlParamName && baseUrl.includes(':' + urlParamName)) {
            return baseUrl.replace(':' + urlParamName, encoded);
        }
        if (baseUrl.includes(':id')) {
            return baseUrl.replace(':id', encoded);
        }
        if (baseUrl.includes(':uf')) {
            return baseUrl.replace(':uf', encoded);
        }
        if (baseUrl.includes(':modulo')) {
            return baseUrl.replace(':modulo', encoded);
        }

        // Se não tiver placeholder na URL, anexa ao final se for padrão REST
        return baseUrl.endsWith('/') ? `${baseUrl}${encoded}` : `${baseUrl}/${encoded}`;
    }

    /**
     * Substitui as opções por uma única opção vazia (texto via Option: sem interpretar HTML)
     */
    function resetOptions(select, text) {
        select.replaceChildren(new Option(text, ''));
    }

    // Requisição em andamento por select: uma troca rápida do pai cancela a anterior.
    const pendingRequests = new WeakMap();

    /**
     * Limpa recursivamente os selects descendentes em cascata
     */
    function resetCascade(select) {
        const targetId = select.dataset.targetUpdate;
        if (!targetId) return;

        const targetSelect = document.getElementById(targetId);
        if (!targetSelect) return;

        const placeholder = targetSelect.dataset.placeholder || t('placeholder', 'Selecione uma opção');
        resetOptions(targetSelect, placeholder);
        targetSelect.value = '';
        targetSelect.dataset.selected = '';

        // Propaga o reset recursivo para os próximos dependentes na cadeia
        resetCascade(targetSelect);
    }

    /**
     * Carrega as opções de um select via API
     */
    function loadOptions(select, url, selectedValue = null) {
        const placeholder = select.dataset.placeholder || t('placeholder', 'Selecione uma opção');

        resetOptions(select, t('loading', 'Carregando...'));
        select.disabled = true;

        const previous = pendingRequests.get(select);
        if (previous) previous.abort();
        const controller = new AbortController();
        pendingRequests.set(select, controller);

        fetch(url, {
            signal: controller.signal,
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(response => {
                if (!response.ok) throw new Error(`HTTP ${response.status}`);
                return response.json();
            })
            .then(data => {
                resetOptions(select, placeholder);

                // Popula as opções retornadas
                Object.entries(data).forEach(([key, value]) => {
                    const isSelected = selectedValue !== null && selectedValue !== '' && String(key) === String(selectedValue);
                    const option = new Option(value, key, false, isSelected);
                    select.add(option);
                });

                select.disabled = false;
                pendingRequests.delete(select);

                // Se houver valor selecionado após preencher e tiver dependente, notifica
                if (select.value && select.dataset.targetUpdate) {
                    notifyDependent(select);
                }
            })
            .catch(error => {
                if (error.name === 'AbortError') return;
                console.error('Erro ao carregar opções do campo ' + (select.name || select.id) + ':', error);
                resetOptions(select, placeholder);
                select.disabled = false;
            });
    }

    /**
     * Notifica um select dependente que o valor do pai mudou
     */
    function notifyDependent(sourceSelect) {
        const targetId = sourceSelect.dataset.targetUpdate;
        if (!targetId) return;

        const targetSelect = document.getElementById(targetId);
        if (!targetSelect) return;

        const value = sourceSelect.value;

        if (!value) {
            resetCascade(sourceSelect);
            return;
        }

        const baseUrl = targetSelect.dataset.apiUrl;
        if (!baseUrl) return;

        const url = buildApiUrl(baseUrl, value, targetSelect.dataset.urlParam);
        const targetVal = targetSelect.dataset.selected || targetSelect.value;
        loadOptions(targetSelect, url, targetVal);

        targetSelect.dataset.selected = '';
    }

    /**
     * Inicializa um select dinâmico
     */
    function initDynamicSelect(select) {
        if (select.dataset.initialized === 'true') return;
        select.dataset.initialized = 'true';

        const loadOnInit = select.dataset.loadOnInit === 'true';
        const dependsOn = select.dataset.dependsOn;

        // Se não depende de outro select e deve carregar ao iniciar via API
        if (!dependsOn && loadOnInit && select.dataset.apiUrl && select.options.length <= 1) {
            const apiUrl = select.dataset.apiUrl;
            const selected = select.dataset.selected || select.value;
            loadOptions(select, apiUrl, selected);
        }

        // Se depende de outro select e este select ainda não tem options carregados
        if (dependsOn && select.dataset.apiUrl && select.options.length <= 1) {
            const parentSelect = document.getElementById(dependsOn);
            if (parentSelect && parentSelect.value) {
                const url = buildApiUrl(select.dataset.apiUrl, parentSelect.value, select.dataset.urlParam);
                const selected = select.dataset.selected || select.value;
                loadOptions(select, url, selected);
            }
        }

        // Listener para mudanças quando este select atualiza outro
        if (select.dataset.targetUpdate) {
            select.addEventListener('change', function() {
                notifyDependent(this);
            });
        }
    }

    // Inicializa quando o DOM estiver pronto
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('[data-dynamic-select="true"]').forEach(initDynamicSelect);
        });
    } else {
        document.querySelectorAll('[data-dynamic-select="true"]').forEach(initDynamicSelect);
    }

    window.initDynamicSelects = function() {
        document.querySelectorAll('[data-dynamic-select="true"]').forEach(initDynamicSelect);
    };
})();
