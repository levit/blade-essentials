// Testes de comportamento (jsdom): máscaras de digitação e select dependente.
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { JSDOM } from 'jsdom';

const source = (name) => readFileSync(new URL(`../../resources/js/${name}.js`, import.meta.url), 'utf8');
const tick = () => new Promise((resolve) => setTimeout(resolve, 30));

async function load(html, script, setup = () => {}) {
    const dom = new JSDOM(html, { runScripts: 'outside-only' });
    setup(dom.window);
    dom.window.eval(source(script));
    dom.window.document.dispatchEvent(new dom.window.Event('DOMContentLoaded'));
    await tick();
    return dom.window;
}

function type(w, input, value) {
    input.value = value;
    input.dispatchEvent(new w.Event('input', { bubbles: true }));
    return input.value;
}

test('money: formata centavos enquanto digita e o valor inicial', async () => {
    const w = await load(
        '<input id="v" data-money="true" data-decimals="2"><input id="i" data-money="true" value="1234.5">'
        + '<input id="old" data-money="true" value="1.234,56"><input id="d" data-money="true" data-decimals="3">'
        + '<input id="z" data-money="true" data-decimals="0" value="1.234">',
        'money',
    );

    // Valor bruto do banco (ponto decimal), valor reenviado após erro de validação (pt-BR) e campo sem decimais.
    assert.equal(w.document.getElementById('i').value, '1.234,50');
    assert.equal(w.document.getElementById('old').value, '1.234,56');
    assert.equal(w.document.getElementById('z').value, '1.234');
    assert.equal(type(w, w.document.getElementById('v'), '1'), '0,01');
    assert.equal(type(w, w.document.getElementById('v'), '123456'), '1.234,56');
    assert.equal(type(w, w.document.getElementById('v'), 'R$ 9,9x9'), '9,99');
    assert.equal(type(w, w.document.getElementById('d'), '1500'), '1,500');
});

test('phone: máscara de fixo, celular e limite por tipo', async () => {
    const w = await load(
        '<input id="b" data-phone="true"><input id="f" data-phone="true" data-phone-type="phone"><input id="c" data-phone="true" data-phone-type="mobile">',
        'phone',
    );

    assert.equal(type(w, w.document.getElementById('b'), '11'), '(11');
    assert.equal(type(w, w.document.getElementById('b'), '1133334444'), '(11) 3333-4444');
    assert.equal(type(w, w.document.getElementById('b'), '11987654321'), '(11) 98765-4321');
    assert.equal(type(w, w.document.getElementById('f'), '119876543210'), '(11) 9876-5432');
    assert.equal(type(w, w.document.getElementById('c'), '11987654321999'), '(11) 98765-4321');
});

test('cpf-cnpj: formata, valida dígitos e marca inválido no blur', async () => {
    const w = await load(
        '<input id="doc" data-cpf-cnpj="true" data-doc-type="both"><div id="doc_feedback" class="invalid-feedback"></div>'
        + '<input id="cnpj" data-cpf-cnpj="true" data-doc-type="cnpj"><div id="cnpj_feedback" class="invalid-feedback"></div>',
        'cpf-cnpj',
    );
    const doc = w.document.getElementById('doc');

    assert.equal(type(w, doc, '52998224725'), '529.982.247-25');
    doc.dispatchEvent(new w.Event('blur'));
    assert.equal(doc.classList.contains('is-invalid'), false);

    type(w, doc, '11111111111');
    doc.dispatchEvent(new w.Event('blur'));
    assert.equal(doc.classList.contains('is-invalid'), true);
    assert.equal(doc.getAttribute('aria-invalid'), 'true');
    assert.equal(w.document.getElementById('doc_feedback').textContent, 'O CPF informado é inválido.');

    const cnpj = w.document.getElementById('cnpj');
    assert.equal(type(w, cnpj, '11222333000181'), '11.222.333/0001-81');
    cnpj.dispatchEvent(new w.Event('blur'));
    assert.equal(cnpj.classList.contains('is-invalid'), false);
    assert.equal(cnpj.hasAttribute('aria-invalid'), false);
});

test('cep: aplica a máscara durante a digitação sem consultar a API', async () => {
    let calls = 0;
    const w = await load('<input id="cep" data-field-cep="true" data-autofill="true" data-search-url="/cep/:cep">', 'cep', (win) => {
        win.fetch = () => { calls++; return new Promise(() => {}); };
    });

    assert.equal(type(w, w.document.getElementById('cep'), '01001000'), '01001-000');
    assert.equal(calls, 0);
});

test('select dependente: troca do pai carrega as opções do filho pela URL montada', async () => {
    const requested = [];
    const w = await load(
        '<select id="uf" data-dynamic-select="true" data-target-update="cidade"><option value="">-</option><option value="SP">SP</option><option value="RJ">RJ</option></select>'
        + '<select id="cidade" data-dynamic-select="true" data-depends-on="uf" data-api-url="/api/cidades/:uf" data-placeholder="Escolha"><option value="">Escolha</option></select>',
        'select',
        (win) => {
            win.fetch = (url, options) => {
                requested.push({ url, signal: options.signal });
                const data = url.endsWith('/SP') ? { 1: 'São Paulo', 2: 'Campinas' } : { 3: 'Niterói' };
                return Promise.resolve({ ok: true, json: () => Promise.resolve(data) });
            };
        },
    );
    const uf = w.document.getElementById('uf');
    const cidade = w.document.getElementById('cidade');

    uf.value = 'SP';
    uf.dispatchEvent(new w.Event('change'));
    await tick();

    assert.equal(requested.at(-1).url, '/api/cidades/SP');
    assert.deepEqual([...cidade.options].map((o) => o.text), ['Escolha', 'São Paulo', 'Campinas']);
    assert.equal(cidade.disabled, false);

    uf.value = 'RJ';
    uf.dispatchEvent(new w.Event('change'));
    await tick();

    assert.equal(requested.at(-1).url, '/api/cidades/RJ');
    assert.deepEqual([...cidade.options].map((o) => o.text), ['Escolha', 'Niterói']);
});

test('select dependente: a requisição anterior é cancelada quando o pai muda de novo', async () => {
    const signals = [];
    const w = await load(
        '<select id="uf" data-dynamic-select="true" data-target-update="cidade"><option value="">-</option><option value="SP">SP</option><option value="RJ">RJ</option></select>'
        + '<select id="cidade" data-dynamic-select="true" data-depends-on="uf" data-api-url="/api/cidades/:uf"><option value=""></option></select>',
        'select',
        (win) => {
            win.fetch = (url, options) => { signals.push(options.signal); return new Promise(() => {}); };
        },
    );
    const uf = w.document.getElementById('uf');

    uf.value = 'SP';
    uf.dispatchEvent(new w.Event('change'));
    uf.value = 'RJ';
    uf.dispatchEvent(new w.Event('change'));

    assert.equal(signals.length, 2);
    assert.equal(signals[0].aborted, true);
    assert.equal(signals[1].aborted, false);
});
