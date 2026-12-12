// Testes de comportamento (jsdom) das proteções contra XSS dos scripts do pacote.
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { JSDOM } from 'jsdom';

const source = (name) => readFileSync(new URL(`../../resources/js/${name}.js`, import.meta.url), 'utf8');
const domReady = () => new Promise((resolve) => setTimeout(resolve, 30));

function load(html, script, setup = () => {}) {
    const dom = new JSDOM(html, { runScripts: 'outside-only' });
    setup(dom.window);
    dom.window.eval(source(script));
    return dom.window;
}

test('markdown: sanitizador de fallback remove handlers, esquemas perigosos e tags ativas', () => {
    const w = load('', 'markdown', (win) => {
        win.EasyMDE = function () {};
    });

    const out = w.BladeEssentials.markdown.sanitize(
        '<p>ok</p><img src=x onerror="alert(1)"><a href="javascript:alert(1)">x</a>'
        + '<a href=" java\tscript:alert(1)">y</a><script>alert(1)</script><iframe src="//evil"></iframe>'
        + '<img src="data:image/png;base64,AAAA"><a href="https://ok">ok</a>',
    );

    assert.doesNotMatch(out, /onerror/i);
    assert.doesNotMatch(out, /javascript/i);
    assert.doesNotMatch(out, /<script|<iframe/i);
    assert.match(out, /data:image\/png/);
    assert.match(out, /https:\/\/ok/);
});

test('markdown: preview sanitiza o HTML e escapa fórmulas quando o KaTeX não está carregado', async () => {
    let options = null;
    const w = load('<textarea data-be-markdown data-be-markdown-readonly="true"></textarea>', 'markdown', (win) => {
        win.EasyMDE = function (opts) {
            options = opts;
            this.codemirror = { on() {} };
            this.isPreviewActive = () => true;
        };
        win.EasyMDE.drawTable = () => {};
    });
    await domReady();

    assert.equal(options.readOnly, true);
    assert.equal(options.renderingConfig.sanitizerFunction, w.BladeEssentials.markdown.sanitize);

    const html = options.previewRender.call(
        { parent: { markdown: (text) => `<p>${text}</p><img src=x onerror=alert(2)>` } },
        'texto $<img src=x onerror=alert(1)>$ fim',
        null,
    );

    const rendered = w.document.createElement('div');
    rendered.innerHTML = html;
    assert.equal(rendered.querySelectorAll('[onerror]').length, 0, 'nenhum elemento com handler');
    assert.equal(rendered.querySelectorAll('img').length, 1, 'só a <img> do markdown, já sem onerror');
    assert.match(html, /\$&lt;img src=x onerror=alert\(1\)&gt;\$/, 'fórmula exibida como texto');
});

test('maps: popup e status escapam os dados de endereço', async () => {
    const config = {
        id: 'm1', containerId: 'c1', loaderId: 'l1', statusId: 's1', addressInfoId: 'a1', externalLinkId: 'e1',
        zoom: 15, locked: false, lat: -23.5, lng: -46.6, syncFields: {}, tileUrl: 't', imagesUrl: 'i/',
        address: { cep: '', logradouro: '<img src=x onerror=alert(1)>', bairro: '', cidade: 'SP', uf: 'SP', titulo: '<b>t</b>' },
    };
    const attribute = JSON.stringify(config).replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;');
    let popup = null;
    const handler = { disable() {}, enable() {} };
    const fakeMap = {
        dragging: handler, touchZoom: handler, doubleClickZoom: handler, scrollWheelZoom: handler,
        boxZoom: handler, keyboard: handler, setView() {}, invalidateSize() {},
    };

    const w = load(
        `<div data-be-maps="${attribute}"><div id="c1"></div><span id="s1"></span><span id="a1"></span><a id="e1"></a></div>`,
        'maps',
        (win) => {
            win.L = {
                map: () => fakeMap,
                tileLayer: () => ({ addTo() {} }),
                icon: () => ({}),
                marker: () => ({
                    addTo() { return this; },
                    setLatLng() {},
                    bindPopup(html) { popup = html; return { openPopup() {} }; },
                }),
            };
        },
    );
    await domReady();

    assert.equal(typeof popup, 'string');
    assert.doesNotMatch(popup, /<img|<b>t<\/b>/);
    assert.match(popup, /&lt;img/);
    assert.equal(w.mapInstance_m1, fakeMap);
    assert.equal(typeof w.recarregarMapa_m1, 'function');
    assert.match(w.document.getElementById('s1').textContent, /Localizado/);
});

test('select: placeholder do select dependente é inserido como texto', async () => {
    const w = load(
        '<select id="pai" data-dynamic-select="true" data-target-update="filho"><option value="1" selected>1</option></select>'
        + '<select id="filho" data-dynamic-select="true" data-placeholder="&lt;img src=x onerror=alert(1)&gt;"><option>x</option></select>',
        'select',
        (win) => {
            win.fetch = () => new Promise(() => {});
        },
    );
    await domReady();

    const parent = w.document.getElementById('pai');
    parent.value = '';
    parent.dispatchEvent(new w.Event('change'));

    const child = w.document.getElementById('filho');
    assert.equal(child.querySelector('img'), null);
    assert.match(child.options[0].text, /<img/);
});
