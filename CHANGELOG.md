# Changelog

Todas as mudanças relevantes do pacote. O formato segue [Keep a Changelog](https://keepachangelog.com/pt-BR/1.1.0/) e as versões seguem [Versionamento Semântico](https://semver.org/lang/pt-BR/).

Para atualizar uma aplicação entre versões maiores, veja o [UPGRADE.md](UPGRADE.md).

## [2.2.0] - 2026-12-28

### Adicionado

- `<x-dialog>`: diálogo único para avisos, confirmações, perguntas com botões próprios e um campo de preenchimento, no lugar de `alert()`, `confirm()` e `prompt()` do navegador. Funciona por atributos (`data-confirm`, `data-prompt`) ou por `window.Dialog`.

## [2.1.1] - 2026-12-27

### Alterado

- `<x-datatable.actions>`: os botões visualizar, editar e excluir passam a ser preenchidos (`primary`, `secondary` e `danger`), no mesmo padrão dos demais botões de ação da linha, em vez de ícones sem fundo.

## [2.1.0] - 2026-12-27

### Adicionado

- `<x-box.content :collapsed="true">`: define o estado inicial da box, que passa a poder nascer recolhida.

## [2.0.0] - não lançada

Versão maior: muda o nome do pacote, os requisitos e alguns comportamentos. Siga o [UPGRADE.md](UPGRADE.md).

### Alterado (quebra de compatibilidade)

- Identificadores alinhados ao nome do pacote (`softtan/blade-essentials`): namespace `Softtan\BladeEssentials` (antes `Select\Components`), config `blade-essentials.php`, variáveis de ambiente `BLADE_ESSENTIALS_*`, views no namespace `blade-essentials::` e tags de publicação `blade-essentials-*`.
- Requisitos: PHP 8.6 e Laravel 13.
- Os scripts dos componentes saíram das views e passaram a ser arquivos JavaScript servidos pelo pacote (`@essentialsScript`), por uma rota própria com cache imutável ou publicados em `public/`.
- As views dos componentes passaram a depender da classe do componente. Renderizar `view('blade-essentials::...')` diretamente, sem a classe, deixou de ser suportado: use as tags `<x-...>`.
- `<x-window.crud>` usa o layout de `config('blade-essentials.layout')` e, se ele não existir, o layout do pacote.
- O bloco de erro dos campos ganhou `id` e passou a ser o partial `blade-essentials::field.partials.error`. Views publicadas na 1.x precisam ser publicadas de novo para receber ARIA e o partial.
- Parâmetros de texto dos componentes (placeholders, rótulos, tooltips) têm como padrão o marcador `I18n::AUTO`, resolvido para a tradução do idioma configurado. Subclasses que comparavam esses valores com o texto em português devem usar `I18n::get()`.
- `<x-field.select-checkbox>`: a mensagem de erro aparece uma vez, no grupo, e não mais repetida em cada opção.
- **Ids previsíveis:** componentes sem `id`/`name` recebem ids sequenciais por requisição (`row_1_id`, `input_2_id`), e não mais aleatórios. A mesma página gera sempre o mesmo HTML, o que evita que o Livewire recrie os campos a cada atualização e permite cache e testes determinísticos. Os botões de `<x-datatable.actions>` usam o id do registro no nome.
- **Cores e tamanhos validados:** os parâmetros de cor (`color`, `iconColor`, `submitColor`...) e de tamanho (`size`) aceitam texto ou enum (`ColorEnum`, `SizeEnum`, `BadgeColorEnum`...) e geram `InvalidArgumentException` para valores malformados ou fora da lista do componente. Antes, um tamanho inválido no `<x-misc.kbd>` virava `sm` em silêncio e no `<x-field.switch>` era ignorado.
- **Colunas do datatable validadas:** uma chave desconhecida em `headers` (ex.: `aling`), uma largura que não é medida CSS ou um alinhamento/tipo inválido geram `InvalidArgumentException`. A chave `sortable`, documentada mas ignorada, passou a funcionar.
- **API pública definida:** as classes utilitárias `AssetSupport`, `EmailValidator`, `FormSupport`, `StringSupport` e `UserAgentSupport` passaram a ser `final`. Classes de infraestrutura estão marcadas como `@internal` (lista em `docs/arquitetura.md`, "API pública"). Componentes, `FormBuilder` e `ButtonBuilder` continuam extensíveis.
- `<x-window.crud>` sem `:form` falha ao renderizar, com a mesma mensagem; a verificação de que o model do formulário estende `Model`, que nunca podia falhar (o tipo já garante), foi removida.

### Adicionado

- **Idiomas:** traduções em português (`pt_BR`), inglês (`en`) e espanhol (`es`) para os textos dos componentes, dos scripts e dos rótulos de ação dos ícones. Novas opções `locale` (padrão `pt_BR`; `null` segue o idioma da aplicação) e `fallback_locale`, e a tag `blade-essentials-lang` para publicar e ajustar os textos.
- **Acessibilidade:** campos com erro recebem `aria-invalid` e `aria-describedby` apontando para a mensagem; textos de ajuda (`tags`, `markdown`) também são associados ao campo; o botão do `select-checkbox` recebe `aria-required`. A validação no navegador de e-mail e CPF/CNPJ mantém o ARIA sincronizado.
- `showError` no `<x-field.checkbox>`, para checkboxes que fazem parte de um grupo.
- Erros de itens de campos em lista (`perfis.0`) são associados ao campo `perfis[]`.
- Diretivas `@essentialsNonce` e `@essentialsScript`; nonce do CSP em todos os `<script>`, `<style>` e `<link>`.
- Opção `security.allowed_url_schemes`: `href` com `javascript:`, `data:` e similares vira `#`.
- Opção `icon_action_labels` e as classes `IconAssetCatalog` (arquivos das bibliotecas de ícones) e `IconActionTranslator` (rótulos das ações), que substituem os métodos removidos do `IconeEnum`.
- **Documentação no projeto:** `php artisan blade-essentials:install` publica a configuração, copia README, CHANGELOG, UPGRADE e o manual de uso para `docs/blade-essentials` do projeto e registra no `composer.json` a atualização dessa pasta a cada `composer install`/`update` (`blade-essentials:docs --if-outdated`). Opção `docs.path`.
- **Resolução de rotas dos botões configurável:** interface `ButtonRouteResolver` e opção `form.button_route_resolver`; a convenção padrão (`ConventionButtonRouteResolver`) ficou fora do componente. A chave de sessão dos filtros da listagem (`{route}_filtros`) passou a ser configurável em `form.list_filters_session_key` (`null` desliga). Novo `ButtonBuilder::url($form)`.
- **Falhas toleradas visíveis:** as falhas que o pacote contorna (banco indisponível na inferência de `required`, `rules()` que depende da rota, cache fora do ar, nonce do CSP) vão para o `report()` da aplicação quando `report_tolerated_errors` está ativo (padrão: segue o `APP_DEBUG`), com o contexto de onde ocorreram.
- **Colunas do datatable como objeto:** `Support\Datatable\Column` (`Column::make('Valor')->align('end')->width('120px')->type('number')`). Texto, `Htmlable` e arrays continuam aceitos.
- Enums `ColorEnum` e `SizeEnum`; `ComponentIdPrefixEnum::generateName()`.
- Ferramentas: Pint, PHPStan (Larastan nível 5), testes de JavaScript (jsdom), cobertura mínima de 70% e teste de mutação (Infection) no CI.

### Corrigido

- `:form` e `:model` dos campos aceitam `FormRequest` (instância ou classe), `FormBuilder`, array de regras e model.
- XSS no popup do mapa, no preview do markdown, no placeholder do select dependente e no nome do arquivo do `<x-field.file>`.
- `<x-field.money>`: valor inicial vindo do banco com ponto decimal (`1234.50`) era exibido multiplicado (`123.450,00`); campos com `decimals="0"` usavam 2 casas.
- `<x-form.actions>`: a resolução de rota dos botões pela classe nunca era usada.
- Overrides de views publicadas não eram aplicados; o estado do formulário vazava entre requisições no Octane.
- `<x-misc.messages>` usava uma cópia da lógica das mensagens flash na view, porque a classe nunca era alcançada; agora a view usa `Messages::flashMessages()`.
- `FormBuilder::needsCsrf()` falhava em subclasses que não chamam o construtor; o `<x-window.crud>` escondia o erro com um `catch` genérico.
- A documentação (`docs/`) não era incluída no pacote distribuído pelo Composer.

### Removido

> ⚠️ **APIs removidas sem período de obsolescência.** Elas existiam na 1.x e saem na 2.0, que já quebra compatibilidade. O código que as usa passa a falhar com `Call to undefined method` ou `Cannot access private property`. A substituição de cada uma e como encontrá-las no projeto estão no [UPGRADE.md, passo 10](UPGRADE.md#10-apis-removidas).

- Acesso por propriedade no `FormBuilder` (`$form->title`, `$form->mode`...) e os métodos mágicos `__get()`, `__isset()` e `__call()`: use os getters (`getTitle()`, `getModeValue()`...).
- `FormBuilder::isCreate()`, `isEdit()`, `isShow()` e `isDelete()`: use `isCreateMode()`, `isEditMode()`, `isShowMode()` e `isDeleteMode()`.
- `IconeEnum::cssFile()`, `jsFile()`, `version()`, `integrity()` e `mediaType()`: use `IconAssetCatalog::cssFile($biblioteca)` etc.
- `IconeEnum::translateAction()`: use `IconActionTranslator::translate()`.
- `ButtonBuilder::getObject()`: use `toCollection()` ou `toArray()`.
- Parâmetro `$randomLength` de `ComponentIdPrefixEnum::generateId()`: os ids não são mais aleatórios.
- Blocos `@php` que montavam HTML ou repetiam regras nas views de tabela, filtros, mensagens, botão, ações de formulário, CRUD e modal: a lógica foi para as classes dos componentes.
- Carregamento do arquivo de idioma externo do Flatpickr (`assets.flatpickr.locale_pt`): o calendário usa as traduções do pacote.
- Publicação de assets que apontava para pastas vazias.

## [1.0.9] e anteriores

Versões com o namespace `Select\Components`. O histórico está nas tags do repositório (`git log 1.0.9`).
