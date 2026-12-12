# 📝 Formulários e Ações (`<x-form.*>`)

O namespace `<x-form.*>` centraliza a criação de formulários HTML integrados às diretivas do Laravel e barras de botões de ação padronizadas.

Componentes do namespace:
* [`<x-form.form>`](#x-formform)
* [`<x-form.actions>`](#x-formactions)

---

## `<x-form.form>`

Container `<form>` que trata automaticamente:
1. Injeção do token `@csrf` do Laravel.
2. Spoofing de métodos HTTP (`@method('PUT')`, `@method('DELETE')`, `@method('PATCH')`).
3. Suporte a envio de arquivos binários (`enctype="multipart/form-data"`).

### Atributos

| Atributo | Tipo | Padrão | Descrição |
| :--- | :--- | :--- | :--- |
| `action` | `string` | *(Obrigatório)* | URL de destino do formulário. |
| `method` | `string` | `'POST'` | Método HTTP (`'GET'`, `'POST'`, `'PUT'`, `'DELETE'`, `'PATCH'`). Se for diferente de GET/POST, injeta a diretiva `@method()`. |
| `hasFiles` | `bool` | `false` | Se `true`, adiciona `enctype="multipart/form-data"`. |
| `autocomplete` | `string` | `'off'` | Atributo de auto-completar do navegador. |
| `enableCsrf` | `bool` | `true` | Se `true`, injeta automaticamente a diretiva `@csrf` para métodos que não sejam GET. |
| `class` | `string\|null` | `null` | Classes CSS do elemento `<form>`. |
| `id` | `string\|null` | `null` | ID HTML do formulário. |

---

## `<x-form.actions>`

Coluna com os botões do `FormBuilder` (Salvar, Cancelar, Voltar...). Cada botão vira um `<x-field.button>` com a URL resolvida pelo `ButtonRouteResolver` configurado.

### Atributos

| Atributo | Tipo | Padrão | Descrição |
| :--- | :--- | :--- | :--- |
| `form` | `FormBuilder\|null` | `null` | Formulário com os botões (`addButton()`, `createDefaultButtons()`...). Sem ele, nada é exibido. |
| `titulo` | `string` | traduzido (`Opções`) | Título da seção de ações. |
| `useIconHeader` | `bool` | `false` | Exibe ícone no título. |

Atributos extras (`class`, `id`...) vão para a coluna que envolve os botões.

### URL de cada botão

| Situação | URL |
| :--- | :--- |
| Ação absoluta (`https://...`, `/painel`) | Usada como está. |
| Botão com chave primária (`usePrimaryKey`) e formulário com registro | `route("{baseRoute}.{action}", $primaryKey)` |
| Ação `list` com filtros guardados na sessão | `route("{baseRoute}.list", $filtros)`, para voltar à listagem filtrada. Chave em `form.list_filters_session_key` (padrão `{route}_filtros`; `null` desliga). |
| Demais casos | `route("{baseRoute}.{action}")` |

Para outra convenção de rotas, implemente `ButtonRouteResolver` e aponte `form.button_route_resolver` para a sua classe. Veja [Arquitetura](../arquitetura.md#rotas-dos-botões-de-formulário). A mesma URL está disponível em PHP com `$button->url($form)`.

Os botões usam `formmethod="GET"` ou `POST`: o HTML não aceita outros métodos, então PUT/PATCH/DELETE seguem por POST com o `_method` do formulário.

> ⚠️ **Removido na 2.0:** o acesso por propriedade no `FormBuilder` (`$form->title`, `$form->mode`) e os métodos `isCreate()`, `isEdit()`, `isShow()` e `isDelete()`. Use os getters (`getTitle()`, `getModeValue()`) e `isCreateMode()`, `isEditMode()`, `isShowMode()`, `isDeleteMode()`. Veja o [UPGRADE.md](../../UPGRADE.md#10-apis-removidas).

---

## 🛠️ Exemplo Completo de Formulário com Ações

```blade
<x-form.form action="{{ route('clientes.update', $cliente->id) }}" method="PUT" :hasFiles="true">
    
    <x-box.content title="Editar Cadastro de Cliente" icon="bi-pencil-square">
        <x-box.row>
            <x-box.col sizeMd="6">
                <x-field.input nameField="nome" label="Nome Completo" :value="$cliente->nome" :required="true" />
            </x-box.col>
            <x-box.col sizeMd="6">
                <x-field.cpf-cnpj nameField="documento" label="CPF/CNPJ" :value="$cliente->documento" :required="true" />
            </x-box.col>
        </x-box.row>

        <x-box.row>
            <x-box.col sizeMd="12">
                <x-field.file nameField="anexo" label="Documento Comprobatório (PDF)" accept=".pdf" />
            </x-box.col>
        </x-box.row>
    </x-box.content>

    {{-- Botões soltos: use <x-field.button> dentro de uma linha. --}}
    <x-box.row class="justify-content-end mt-3">
        <x-box.col sizeMd="auto">
            <x-field.button label="Cancelar" color="secondary" type="link" :route="route('clientes.index')" />
            <x-field.button type="submit" label="Salvar Alterações" icon="bi-check-lg" color="primary" shortcut="S" />
        </x-box.col>
    </x-box.row>

</x-form.form>
```

### Botões a partir do `FormBuilder`

`<x-form.actions>` não usa o conteúdo entre as tags: ele exibe os botões configurados no `FormBuilder`, com as URLs resolvidas pela convenção de rotas.

```php
// No controller
$form = FormBuilder::edit('Clientes', 'Editar cliente', $cliente, 'clientes', $cliente->id)
    ->editDefaultButtons();

return view('clientes.edit', ['form' => $form]);
```

```blade
<x-form.actions :form="$form" class="mt-3" />
```

