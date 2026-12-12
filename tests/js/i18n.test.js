// Testes (jsdom) da entrega de textos traduzidos aos scripts pelo atributo data-be-i18n.
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { JSDOM } from 'jsdom';

const source = (name) => readFileSync(new URL(`../../resources/js/${name}.js`, import.meta.url), 'utf8');
const domReady = () => new Promise((resolve) => setTimeout(resolve, 30));

// Executa o script como uma tag <script> real, para que document.currentScript exista.
function loadAsTag(html, name, texts) {
    const dom = new JSDOM(html, { runScripts: 'dangerously' });
    const { document } = dom.window;
    const script = document.createElement('script');
    if (texts !== undefined) {
        script.dataset.beI18n = JSON.stringify(texts);
    }
    script.textContent = source(name);
    document.body.appendChild(script);
    document.dispatchEvent(new dom.window.Event('DOMContentLoaded'));
    return dom.window;
}

// O texto do botão só é recalculado quando uma opção muda.
function nudgeThirdOption(w) {
    const cb = w.document.querySelector('.select-checkbox-item[value="3"]');
    cb.checked = true;
    cb.dispatchEvent(new w.Event('change', { bubbles: true }));
    cb.checked = false;
    cb.dispatchEvent(new w.Event('change', { bubbles: true }));
}

const selectCheckboxHtml = `
<div data-select-checkbox="true" data-placeholder="" data-all-selected-text="" data-max-display="1" data-total-options="3">
  <button type="button"><span class="dropdown-selected-text"></span></button>
  <div class="form-check"><input type="checkbox" class="select-checkbox-item" value="1" checked><label class="form-check-label">A</label></div>
  <div class="form-check"><input type="checkbox" class="select-checkbox-item" value="2" checked><label class="form-check-label">B</label></div>
  <div class="form-check"><input type="checkbox" class="select-checkbox-item" value="3"><label class="form-check-label">C</label></div>
</div>`;

test('select-checkbox: usa o texto traduzido e substitui {count}', async () => {
    const w = loadAsTag(selectCheckboxHtml, 'select-checkbox', { count_selected: '{count} seleccionados' });
    await domReady();
    nudgeThirdOption(w);

    assert.equal(w.BladeEssentials.i18n['select-checkbox'].count_selected, '{count} seleccionados');
    assert.equal(w.document.querySelector('.dropdown-selected-text').textContent, '2 seleccionados');
});

test('select-checkbox: sem data-be-i18n, mantém o texto padrão em português', async () => {
    const w = loadAsTag(selectCheckboxHtml, 'select-checkbox');
    await domReady();
    nudgeThirdOption(w);

    assert.equal(w.document.querySelector('.dropdown-selected-text').textContent, '2 selecionados');
});

test('data-be-i18n inválido não quebra o script', async () => {
    const dom = new JSDOM(selectCheckboxHtml, { runScripts: 'dangerously' });
    const script = dom.window.document.createElement('script');
    script.setAttribute('data-be-i18n', '{inválido');
    script.textContent = source('select-checkbox');
    dom.window.document.body.appendChild(script);
    dom.window.document.dispatchEvent(new dom.window.Event('DOMContentLoaded'));
    await domReady();
    nudgeThirdOption(dom.window);

    assert.deepEqual({ ...dom.window.BladeEssentials.i18n['select-checkbox'] }, {});
    assert.equal(dom.window.document.querySelector('.dropdown-selected-text').textContent, '2 selecionados');
});

test('email: mensagens de validação no idioma entregue e ARIA sincronizado', async () => {
    const html = `<form><input type="email" id="em" data-field-email="true" data-suggest="false">
        <div id="em_feedback" class="invalid-feedback" data-feedback-for="em"></div></form>`;
    const w = loadAsTag(html, 'email', { spaces: 'The email cannot contain spaces.' });
    await domReady();

    const input = w.document.getElementById('em');
    input.value = 'a b@x.com';
    input.dispatchEvent(new w.Event('blur'));
    input.dispatchEvent(new w.Event('input'));
    await domReady();

    assert.equal(w.document.getElementById('em_feedback').textContent, 'The email cannot contain spaces.');
    assert.equal(input.getAttribute('aria-invalid'), 'true');
    assert.match(input.getAttribute('aria-describedby') || '', /\bem_feedback\b/);

    input.value = 'ana@gmail.com';
    input.dispatchEvent(new w.Event('blur'));
    input.dispatchEvent(new w.Event('input'));
    await domReady();

    assert.equal(input.hasAttribute('aria-invalid'), false);
});
