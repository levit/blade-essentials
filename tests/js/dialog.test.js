// Comportamento (jsdom) do diálogo: respostas, campo único e envio do formulário.
import { test } from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { JSDOM } from 'jsdom';

const source = readFileSync(new URL('../../resources/js/dialog.js', import.meta.url), 'utf8');
const tick = () => new Promise((resolve) => setTimeout(resolve, 20));

function load(extra = '') {
    const dom = new JSDOM(`<div id="d" data-be-dialog data-ok-label="OK" data-confirm-label="Confirmar" data-cancel-label="Cancelar">
        <form data-dialog-form><h5 class="modal-title"></h5><p data-dialog-message></p>
        <div data-dialog-field><label data-dialog-label></label></div><div data-dialog-buttons></div></form></div>${extra}`, { runScripts: 'outside-only' });
    const w = dom.window;
    const instances = new Map();
    w.bootstrap = {
        Modal: {
            getInstance: (element) => instances.get(element),
            getOrCreateInstance(element) {
                const modal = instances.get(element) ?? {
                    show: () => setTimeout(() => element.dispatchEvent(new w.Event('shown.bs.modal')), 0),
                    hide: () => setTimeout(() => element.dispatchEvent(new w.Event('hidden.bs.modal')), 0),
                };
                instances.set(element, modal);

                return modal;
            },
        },
    };
    w.eval(source);

    return w;
}

const buttons = (w) => [...w.document.querySelectorAll('[data-dialog-buttons] button')];
const click = (w, label) => buttons(w).find((button) => button.textContent === label).click();

test('confirm devolve true ao confirmar e false ao cancelar', async () => {
    const w = load();
    const yes = w.Dialog.confirm('Seguir?');
    await tick();
    click(w, 'Confirmar');
    assert.equal(await yes, true);

    const no = w.Dialog.confirm('Seguir?');
    await tick();
    click(w, 'Cancelar');
    assert.equal(await no, false);
});

test('ask devolve o valor do botão escolhido', async () => {
    const w = load();
    const answer = w.Dialog.ask('Qual?', { buttons: [{ value: 'a', label: 'A' }, { value: 'b', label: 'B' }] });
    await tick();
    click(w, 'B');
    assert.equal(await answer, 'b');
});

test('prompt valida o campo obrigatório e devolve o texto', async () => {
    const w = load();
    const answer = w.Dialog.prompt('Motivo', { required: true });
    await tick();
    const form = w.document.querySelector('[data-dialog-form]');
    form.reportValidity = () => form.checkValidity();
    form.requestSubmit();
    await tick();
    assert.equal(w.document.querySelectorAll('[data-dialog-field] .form-control').length, 1);
    w.document.querySelector('[data-dialog-field] .form-control').value = 'duplicado';
    form.requestSubmit();
    assert.equal(await answer, 'duplicado');
});

test('data-prompt só envia o formulário depois da resposta, com o valor no campo informado', async () => {
    const w = load('<form id="f" data-prompt="Motivo" data-prompt-name="motivo"><button type="submit">Ir</button></form>');
    const form = w.document.getElementById('f');
    const sent = [];
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        sent.push(new w.FormData(form).get('motivo'));
    });
    form.requestSubmit();
    await tick();
    assert.deepEqual(sent, []);
    w.document.querySelector('[data-dialog-field] .form-control').value = 'fora do prazo';
    click(w, 'Confirmar');
    await tick();
    assert.deepEqual(sent, ['fora do prazo']);
});
