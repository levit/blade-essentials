/*! Blade Essentials · maps.js · componente <x-maps> */
// Textos no idioma configurado, vindos do atributo data-be-i18n da tag <script>.
(function (script) {
    const root = (window.BladeEssentials = window.BladeEssentials || {});
    root.i18n = root.i18n || {};
    try {
        root.i18n['maps'] = JSON.parse((script && script.dataset.beI18n) || '{}');
    } catch (e) {
        root.i18n['maps'] = {};
    }
})(document.currentScript);
(function () {
    'use strict';
    // Texto traduzido; {nome} em 'vars' é substituído. Sem tradução, usa o padrão em português.
    function t(key, fallback, vars) {
        const texts = (window.BladeEssentials.i18n || {})['maps'] || {};
        let text = typeof texts[key] === 'string' ? texts[key] : fallback;
        Object.keys(vars || {}).forEach(function (k) { text = text.split('{' + k + '}').join(String(vars[k])); });
        return text;
    }


    if (window.BladeEssentials && window.BladeEssentials.maps) {
        return;
    }

    // Coordenadas padrão (centro do Brasil - Brasília) quando nada é localizado.
    const FALLBACK = { lat: -15.793889, lng: -47.882778 };
    const instances = new Map();

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, (char) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
        }[char]));
    }

    function setStatus(badge, variant, iconHtml, text) {
        if (!badge) {
            return;
        }
        badge.className = `badge bg-${variant}-subtle text-${variant === 'secondary' ? 'muted' : variant} border border-${variant}-subtle py-1 px-2`;
        badge.innerHTML = iconHtml;
        badge.append(document.createTextNode(text));
    }

    const SPINNER = '<span class="spinner-border spinner-border-sm me-1"></span>';

    async function fetchJson(url) {
        try {
            const response = await fetch(url, { headers: { Accept: 'application/json' } });
            return response.ok ? await response.json() : null;
        } catch (error) {
            console.warn('[Maps Component] Falha na consulta:', url, error);
            return null;
        }
    }

    async function nominatim(params) {
        const query = new URLSearchParams({ format: 'json', countrycodes: 'br', limit: '1', ...params });
        const data = await fetchJson(`https://nominatim.openstreetmap.org/search?${query}`);
        return Array.isArray(data) && data.length > 0 ? data[0] : null;
    }

    function brasilApiCep(cep) {
        return fetchJson(`https://brasilapi.com.br/api/cep/v2/${encodeURIComponent(cep)}`);
    }

    function brasilApiCoords(data) {
        const coords = data && data.location && data.location.coordinates;
        if (!coords || !coords.latitude || !coords.longitude) {
            return null;
        }
        const lat = parseFloat(coords.latitude);
        const lng = parseFloat(coords.longitude);
        return Number.isNaN(lat) || Number.isNaN(lng) ? null : { lat, lng };
    }

    function shortName(item) {
        return String(item.display_name || '').split(',').slice(0, 3).join(', ');
    }

    function createInstance(root, config) {
        const byId = (id) => (id ? document.getElementById(id) : null);
        const container = byId(config.containerId);
        const loader = byId(config.loaderId);
        const statusBadge = byId(config.statusId);
        const addressInfo = byId(config.addressInfoId);
        const externalLink = byId(config.externalLinkId);
        const address = Object.assign({ cep: '', logradouro: '', bairro: '', cidade: '', uf: '', titulo: t('title', 'Localização') }, config.address || {});

        let map = null;
        let marker = null;
        let isLocked = Boolean(config.locked);
        let current = { lat: config.lat ?? null, lng: config.lng ?? null };
        let lookupId = 0;

        function addressLine() {
            return `${address.logradouro || ''} - ${address.cidade || ''}/${address.uf || ''}`;
        }

        function applyLock(lock) {
            isLocked = lock;
            if (!map) {
                return;
            }
            const handlers = [map.dragging, map.touchZoom, map.doubleClickZoom, map.scrollWheelZoom, map.boxZoom, map.keyboard];
            handlers.forEach((handler) => (lock ? handler.disable() : handler.enable()));
            const zoomControl = container.querySelector('.leaflet-control-zoom');
            if (zoomControl) {
                zoomControl.style.display = lock ? 'none' : '';
            }
            container.style.cursor = lock ? 'default' : 'grab';
        }

        function popupHtml(lat, lng, source) {
            const digits = String(address.cep || '').replace(/\D/g, '');
            const cep = digits ? digits.replace(/^(\d{5})(\d)/, '$1-$2') : '';
            const row = (label, value) => (value ? `<div><strong>${label}:</strong> ${escapeHtml(value)}</div>` : '');
            const city = address.cidade || address.uf ? `${address.cidade || ''}/${address.uf || ''}` : '';

            return `<div style="min-width: 180px; font-size: 13px;">`
                + `<strong style="color: #0d6efd; display: block; margin-bottom: 3px;"><i class="bi bi-geo-alt-fill"></i> ${escapeHtml(address.titulo)}</strong>`
                + row(t('cep', 'CEP'), cep) + row(t('street', 'Endereço'), address.logradouro) + row(t('district', 'Bairro'), address.bairro) + row(t('city', 'Cidade'), city)
                + `<div style="margin-top: 6px; padding-top: 4px; border-top: 1px solid #eee; font-size: 11px; color: #6c757d;">`
                + `${lat.toFixed(5)}, ${lng.toFixed(5)} (${escapeHtml(source)})</div></div>`;
        }

        function placeOnMap(lat, lng, zoom, source, info) {
            current = { lat, lng };
            if (!map || !marker) {
                return;
            }

            map.setView([lat, lng], zoom);
            marker.setLatLng([lat, lng]);
            marker.bindPopup(popupHtml(lat, lng, source)).openPopup();

            setStatus(statusBadge, 'success', '<i class="bi bi-check-circle-fill me-1"></i>', t('located', 'Localizado ({source})', { source: source }));

            const infoText = info || addressLine();
            if (addressInfo) {
                addressInfo.textContent = infoText;
            }
            if (externalLink) {
                externalLink.href = `https://www.openstreetmap.org/?mlat=${lat}&mlon=${lng}#map=${zoom}/${lat}/${lng}`;
            }

            // Notifica integrações externas (ex.: botão "abrir no Google Maps").
            window.dispatchEvent(new CustomEvent(`mapaCoordenadasAtualizadas_${config.id}`, {
                detail: { lat, lng, zoom, fonte: source, infoTexto: infoText },
            }));
        }

        // Cascata de geocodificação: coordenadas fixas > rua (Nominatim) > CEP (Nominatim) > BrasilAPI > cidade.
        async function locate() {
            const ticket = ++lookupId;
            const stale = () => ticket !== lookupId;

            if (current.lat !== null && current.lng !== null) {
                placeOnMap(current.lat, current.lng, config.zoom, t('fixed_coordinates', 'Coordenadas Fixas'), t('preset_position', 'Posição pré-definida'));
                return;
            }

            const cep = String(address.cep || '').replace(/\D/g, '');
            const hasCep = cep.length === 8;
            let brasilApiFallback = null;
            let brasilApiQueried = false;

            if ((!address.logradouro || !address.cidade) && hasCep) {
                setStatus(statusBadge, 'info', SPINNER, t('looking_up_cep', 'Consultando CEP (BrasilAPI)...'));
                const data = await brasilApiCep(cep);
                brasilApiQueried = true;
                if (stale()) return;
                if (data) {
                    address.logradouro = address.logradouro || data.street || '';
                    address.bairro = address.bairro || data.neighborhood || '';
                    address.cidade = address.cidade || data.city || '';
                    address.uf = address.uf || data.state || '';
                    brasilApiFallback = brasilApiCoords(data);
                }
            }

            if (address.logradouro && (address.cidade || address.uf)) {
                setStatus(statusBadge, 'warning', SPINNER, t('locating_street', 'Localizando rua no mapa...'));
                const attempts = [
                    [address.logradouro, address.bairro, address.cidade, address.uf, 'Brasil'],
                    address.bairro ? [address.logradouro, address.cidade, address.uf, 'Brasil'] : null,
                ];
                const street = address.logradouro.split(/[,-]/)[0].trim();
                if (street && street !== address.logradouro) {
                    attempts.push([street, address.cidade, address.uf, 'Brasil']);
                }

                for (const parts of attempts.filter(Boolean)) {
                    const item = await nominatim({ q: parts.filter(Boolean).join(', ') });
                    if (stale()) return;
                    if (item) {
                        placeOnMap(parseFloat(item.lat), parseFloat(item.lon), 17, 'OpenStreetMap', shortName(item));
                        return;
                    }
                }
            }

            if (hasCep) {
                const formatted = cep.replace(/^(\d{5})(\d{3})$/, '$1-$2');
                const item = (await nominatim({ postalcode: formatted })) || (await nominatim({ postalcode: cep }));
                if (stale()) return;
                if (item) {
                    placeOnMap(parseFloat(item.lat), parseFloat(item.lon), 16, t('source_osm_cep', 'OSM CEP'), shortName(item));
                    return;
                }

                if (!brasilApiQueried) {
                    const data = await brasilApiCep(cep);
                    if (stale()) return;
                    brasilApiFallback = brasilApiCoords(data);
                }
            }

            if (brasilApiFallback) {
                placeOnMap(brasilApiFallback.lat, brasilApiFallback.lng, 15, 'BrasilAPI', `${address.logradouro || ''}, ${address.cidade || ''} - ${address.uf || ''}`);
                return;
            }

            if (address.cidade && address.uf) {
                const item = await nominatim({ q: `${address.cidade}, ${address.uf}, Brasil` });
                if (stale()) return;
                if (item) {
                    placeOnMap(parseFloat(item.lat), parseFloat(item.lon), 12, t('source_osm_city', 'OSM Cidade'), `${address.cidade}/${address.uf}`);
                    return;
                }
            }

            setStatus(statusBadge, 'secondary', '<i class="bi bi-info-circle me-1"></i>', t('not_found', 'Localização não encontrada'));
        }

        function reload(newAddress) {
            if (newAddress && typeof newAddress === 'object') {
                Object.assign(address, newAddress);
            }
            current = { lat: null, lng: null };
            locate();
        }

        function initMap() {
            if (!container || typeof L === 'undefined' || map) {
                return;
            }

            const start = current.lat !== null ? current : FALLBACK;
            map = L.map(container, {
                center: [start.lat, start.lng],
                zoom: current.lat !== null ? config.zoom : 4,
                scrollWheelZoom: true,
                zoomControl: true,
            });

            L.tileLayer(config.tileUrl, {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer">OpenStreetMap</a>',
            }).addTo(map);

            const images = config.imagesUrl;
            marker = L.marker([start.lat, start.lng], {
                icon: L.icon({
                    iconUrl: `${images}marker-icon.png`,
                    iconRetinaUrl: `${images}marker-icon-2x.png`,
                    shadowUrl: `${images}marker-shadow.png`,
                    iconSize: [25, 41],
                    iconAnchor: [12, 41],
                    popupAnchor: [1, -34],
                    shadowSize: [41, 41],
                }),
            }).addTo(map);

            window[`mapInstance_${config.id}`] = map;
            if (loader) {
                loader.style.display = 'none';
            }

            applyLock(isLocked);
            locate();

            // Redesenha os tiles quando o mapa aparece depois de abas/collapse.
            setTimeout(() => map.invalidateSize(), 300);
        }

        function bindSyncFields() {
            const sync = config.syncFields;
            if (!sync || typeof sync !== 'object') {
                return;
            }

            const fieldValue = (selector) => {
                const element = selector ? document.querySelector(selector) : null;
                if (!element) {
                    return null;
                }
                return element.tagName === 'SELECT' && element.selectedIndex >= 0
                    ? element.options[element.selectedIndex].text
                    : element.value;
            };

            const mapping = {
                cep: sync.cep,
                logradouro: sync.logradouro,
                bairro: sync.bairro,
                uf: sync.estado_uf,
                cidade: sync.cidade || sync.cidade_id,
            };

            const capture = () => {
                let changed = false;
                Object.entries(mapping).forEach(([key, selector]) => {
                    const value = fieldValue(selector);
                    if (value !== null && value !== address[key] && (key !== 'cidade' || value !== '')) {
                        address[key] = value;
                        changed = true;
                    }
                });
                if (changed) {
                    reload();
                }
            };

            Object.values(sync).forEach((selector) => {
                const element = selector ? document.querySelector(selector) : null;
                if (element) {
                    element.addEventListener('change', capture);
                    element.addEventListener('blur', capture);
                }
            });
        }

        // API pública mantida por compatibilidade: window.recarregarMapa_<id>(), etc.
        window[`recarregarMapa_${config.id}`] = reload;
        window[`toggleTravaMapa_${config.id}`] = () => {
            applyLock(!isLocked);
            return isLocked;
        };
        window[`isMapaTravado_${config.id}`] = () => isLocked;

        bindSyncFields();
        initMap();

        return {
            reload,
            invalidate: () => map && map.invalidateSize(),
            get map() {
                return map;
            },
        };
    }

    function init(scope) {
        (scope || document).querySelectorAll('[data-be-maps]').forEach((root) => {
            if (instances.has(root)) {
                return;
            }
            let config;
            try {
                config = JSON.parse(root.dataset.beMaps);
            } catch (error) {
                console.warn('[Maps Component] Configuração inválida:', error);
                return;
            }
            instances.set(root, createInstance(root, config));
        });
    }

    // Listeners únicos para todos os mapas da página.
    document.addEventListener('click', (event) => {
        const target = event.target instanceof Element ? event.target : null;
        const reloadButton = target && target.closest('[data-be-maps-reload]');
        if (reloadButton) {
            const reload = window[`recarregarMapa_${reloadButton.dataset.beMapsReload}`];
            if (typeof reload === 'function') {
                reload();
            }
            return;
        }
        if (target && target.closest('[data-bs-toggle="collapse"]')) {
            setTimeout(() => instances.forEach((instance) => instance.invalidate()), 350);
        }
    });

    let resizeTimer = null;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => instances.forEach((instance) => instance.invalidate()), 100);
    });

    window.BladeEssentials = window.BladeEssentials || {};
    window.BladeEssentials.maps = { init };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => init());
    } else {
        init();
    }
})();
