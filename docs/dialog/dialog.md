# `<x-dialog>`

Diálogo único da aplicação para **avisos**, **perguntas** e, no máximo, **um campo** de preenchimento.
Substitui `alert()`, `confirm()` e `prompt()` do navegador. Formulários completos continuam no `<x-modal>`.

Requer Bootstrap 5 (CSS e `bootstrap.bundle`). Coloque uma vez no layout, **fora de qualquer formulário**:

```blade
<x-dialog />
```

## Atributos

| Atributo | Padrão (tradução do pacote) |
| :--- | :--- |
| `id` | `blade-essentials-dialog` |
| `alert-title` / `confirm-title` / `prompt-title` | Aviso / Confirmação / Informe |
| `ok-label` / `confirm-label` / `cancel-label` / `close-label` | OK / Confirmar / Cancelar / Fechar |

## Sem JavaScript próprio: atributos no formulário ou no botão de envio

```blade
<x-form.form method="DELETE" :action="$url" data-confirm="Excluir o registro?" data-dialog-color="danger">
    <x-field.button type="submit" color="danger" label="Excluir" />
</x-form.form>

<x-form.form method="POST" :action="$url"
    data-prompt="Por que o pedido será cancelado?"
    data-prompt-name="motivo" data-prompt-type="textarea" data-prompt-required>
    <x-field.button type="submit" label="Cancelar pedido" />
</x-form.form>
```

| Atributo | Para que serve |
| :--- | :--- |
| `data-confirm` | Mensagem da confirmação |
| `data-prompt` | Mensagem do pedido de preenchimento |
| `data-prompt-name` | Nome do campo enviado com o formulário (padrão `value`) |
| `data-prompt-type` | `text`, `textarea`, `number`, `password`, `email`, `date`, `tel`, `url` |
| `data-prompt-label`, `data-prompt-placeholder`, `data-prompt-value` | Rótulo, dica e valor inicial |
| `data-prompt-required`, `data-prompt-minlength`, `data-prompt-maxlength`, `data-prompt-min`, `data-prompt-max`, `data-prompt-step` | Validação |
| `data-dialog-title`, `data-dialog-color`, `data-dialog-confirm-label`, `data-dialog-cancel-label` | Aparência |

A validação do servidor continua obrigatória.

## Em JavaScript (todas devolvem `Promise`)

```js
await Dialog.alert('Linha copiada!');

if (await Dialog.confirm('Remover o critério?', { color: 'danger' })) { /* ... */ }

const escolha = await Dialog.ask('Salvar antes de sair?', {
    buttons: [
        { value: 'nao', label: 'Não', color: 'secondary' },
        { value: 'sim', label: 'Sim' },
    ],
}); // 'sim', 'nao' ou null se fechar

const motivo = await Dialog.prompt('Motivo do cancelamento', { type: 'textarea', required: true }); // texto ou null
```

O retorno não bloqueia a página como o diálogo nativo: use `await` quando o passo seguinte depender da resposta (ex.: antes de recarregar).
