/*! Blade Essentials · dialog.js · componente <x-dialog> */
(function () {
    'use strict';
    if (window.Dialog && window.Dialog.blade) return;

    const COLORS = ['primary', 'secondary', 'success', 'danger', 'warning', 'info', 'light', 'dark'];
    const FIELD_TYPES = ['text', 'textarea', 'number', 'password', 'email', 'date', 'tel', 'url'];
    const FIELD_ATTRIBUTES = ['placeholder', 'maxlength', 'minlength', 'min', 'max', 'step'];
    const confirmed = new WeakSet();
    const pending = new WeakSet();
    let queue = Promise.resolve();

    const color = (value, fallback) => (COLORS.includes(value) ? value : fallback);

    function createButton(type, label, buttonColor) {
        const button = document.createElement('button');
        button.type = type;
        button.className = `btn btn-sm btn-${buttonColor}`;
        button.textContent = label;

        return button;
    }

    function createField(id, field) {
        const type = FIELD_TYPES.includes(field.type) ? field.type : 'text';
        const control = document.createElement(type === 'textarea' ? 'textarea' : 'input');
        control.id = id;
        control.className = 'form-control';
        if (type === 'textarea') control.rows = 3;
        else control.type = type;
        FIELD_ATTRIBUTES.forEach((name) => {
            if (field[name] !== undefined && field[name] !== '') control.setAttribute(name, field[name]);
        });
        control.required = Boolean(field.required);
        control.value = field.value ?? '';

        return control;
    }

    /*
     * Mostra o diálogo e devolve o que o usuário escolheu:
     * { value, text } de um botão, ou null quando fecha sem escolher.
     */
    function show({ message, title, buttons, field }) {
        const element = document.querySelector('[data-be-dialog]');
        if (!element) throw new Error('Inclua <x-dialog /> no layout antes de usar Dialog.');

        const form = element.querySelector('[data-dialog-form]');
        const wrapper = element.querySelector('[data-dialog-field]');
        const label = element.querySelector('[data-dialog-label]');
        const footer = element.querySelector('[data-dialog-buttons]');
        const modal = window.bootstrap.Modal.getOrCreateInstance(element);
        const other = [...document.querySelectorAll('.modal.show')].find((open) => open !== element);
        const trap = other ? window.bootstrap.Modal.getInstance(other)?._focustrap : null;
        const body = element.querySelector('[data-dialog-message]');

        element.querySelector('.modal-title').textContent = title;
        body.textContent = message ?? '';
        body.style.whiteSpace = 'pre-line';
        wrapper.querySelector('.form-control')?.remove();
        wrapper.classList.toggle('d-none', !field);
        label.classList.toggle('d-none', !field?.label);
        label.textContent = field?.label ?? '';

        let control = null;
        if (field) {
            control = createField(`${element.id}-input`, field);
            label.htmlFor = control.id;
            if (!field.label) control.setAttribute('aria-labelledby', `${element.id}-title`);
            wrapper.append(control);
        }

        return new Promise((resolve) => {
            let answer = null;
            const choose = (value) => {
                answer = { value, text: control ? control.value : null };
                modal.hide();
            };
            const submit = (event) => {
                event.preventDefault();
                event.stopPropagation();
                const main = buttons.find((button) => button.submit);
                if (main && form.reportValidity()) choose(main.value);
            };

            footer.replaceChildren(...buttons.map((button) => {
                const node = createButton(button.submit ? 'submit' : 'button', button.label, button.color);
                if (!button.submit) node.addEventListener('click', () => choose(button.value));

                return node;
            }));
            form.addEventListener('submit', submit);

            // Sobre outra janela, o diálogo e o fundo dele sobem juntos
            element.style.zIndex = other ? '1080' : '';
            trap?.deactivate();

            element.addEventListener('shown.bs.modal', () => {
                const backdrops = document.querySelectorAll('.modal-backdrop');
                if (other && backdrops.length) backdrops[backdrops.length - 1].style.zIndex = '1075';
                // Em ação destrutiva o foco começa em quem não destrói
                const destructive = footer.querySelector('[type="submit"].btn-danger');
                const main = destructive ? footer.querySelector('[type="button"]') : footer.querySelector('[type="submit"]');
                (control ?? main ?? footer.querySelector('button'))?.focus();
            }, { once: true });

            element.addEventListener('hidden.bs.modal', () => {
                form.removeEventListener('submit', submit);
                if (other && other.classList.contains('show')) {
                    document.body.classList.add('modal-open');
                    trap?.activate();
                }
                resolve(answer);
            }, { once: true });

            modal.show();
        });
    }

    // Um diálogo por vez: o pedido seguinte espera o anterior fechar
    function enqueue(build) {
        const result = queue.then(() => show(build(document.querySelector('[data-be-dialog]')?.dataset ?? {})));
        queue = result.catch(() => {});

        return result;
    }

    const cancelButton = (text, options) => ({ value: false, label: options.cancelLabel || text.cancelLabel, color: 'secondary' });
    const mainButton = (label, options) => ({ value: true, label, color: color(options.color, 'primary'), submit: true });

    const api = {
        blade: true,

        alert(message, options = {}) {
            return enqueue((text) => ({
                message,
                title: options.title || text.alertTitle,
                buttons: [mainButton(options.okLabel || text.okLabel, options)],
            })).then(() => undefined);
        },

        confirm(message, options = {}) {
            return enqueue((text) => ({
                message,
                title: options.title || text.confirmTitle,
                buttons: [cancelButton(text, options), mainButton(options.confirmLabel || text.confirmLabel, options)],
            })).then((answer) => answer?.value === true);
        },

        // Pergunta com botões próprios (ex.: Sim, Não, Talvez): devolve o value escolhido ou null
        ask(message, { buttons = [], title } = {}) {
            return enqueue((text) => ({
                message,
                title: title || text.confirmTitle,
                buttons: buttons.map((button) => ({
                    value: button.value,
                    label: button.label,
                    color: color(button.color, 'primary'),
                })),
            })).then((answer) => (answer ? answer.value : null));
        },

        // Um único campo: devolve o texto informado ou null quando cancelado
        prompt(message, options = {}) {
            return enqueue((text) => ({
                message,
                title: options.title || text.promptTitle,
                field: options,
                buttons: [cancelButton(text, options), mainButton(options.confirmLabel || text.confirmLabel, options)],
            })).then((answer) => (answer?.value === true ? answer.text : null));
        },
    };

    window.Dialog = api;

    // Esc fecha só o diálogo: não chega aos atalhos da página
    document.addEventListener('keydown', (event) => {
        const element = event.key === 'Escape' ? event.target.closest?.('[data-be-dialog]') : null;
        if (!element) return;
        event.stopPropagation();
        window.bootstrap.Modal.getInstance(element)?.hide();
    }, true);

    function hidden(form, name, value) {
        let input = form.querySelector(`input[type="hidden"][data-dialog-value="${name}"]`);
        if (!input) {
            input = document.createElement('input');
            input.type = 'hidden';
            input.name = name;
            input.dataset.dialogValue = name;
            form.append(input);
        }
        input.value = value;
    }

    function request(data) {
        if (data.prompt !== undefined) {
            return api.prompt(data.prompt, {
                title: data.dialogTitle,
                color: data.dialogColor,
                confirmLabel: data.dialogConfirmLabel,
                cancelLabel: data.dialogCancelLabel,
                type: data.promptType,
                label: data.promptLabel,
                value: data.promptValue,
                placeholder: data.promptPlaceholder,
                required: data.promptRequired !== undefined && data.promptRequired !== 'false',
                maxlength: data.promptMaxlength,
                minlength: data.promptMinlength,
                min: data.promptMin,
                max: data.promptMax,
                step: data.promptStep,
            });
        }

        return api.confirm(data.confirm, {
            title: data.dialogTitle,
            color: data.dialogColor,
            confirmLabel: data.dialogConfirmLabel,
            cancelLabel: data.dialogCancelLabel,
        }).then((accepted) => (accepted ? true : null));
    }

    // data-confirm e data-prompt no formulário ou no botão de envio
    document.addEventListener('submit', (event) => {
        const form = event.target;
        const submitter = event.submitter;
        const asks = (element) => element && (element.dataset.confirm !== undefined || element.dataset.prompt !== undefined);
        const source = asks(submitter) ? submitter : form;

        if (!asks(source) || confirmed.delete(form)) return;

        event.preventDefault();
        event.stopImmediatePropagation();
        if (pending.has(form)) return;
        pending.add(form);

        const data = source.dataset;
        request(data).then((answer) => {
            pending.delete(form);
            if (answer === null) return;
            if (data.prompt !== undefined) hidden(form, data.promptName || 'value', answer);
            confirmed.add(form);
            form.requestSubmit(submitter ?? undefined);
        });
    }, true);
})();
