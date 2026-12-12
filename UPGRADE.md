# Guia de atualização

## De 1.x para 2.0

Tempo estimado: menos de uma hora na maioria das aplicações. Os passos estão em ordem de impacto.

### 1. Requisitos

PHP **8.6** e Laravel **13**. O Laravel 12 não roda no PHP 8.6 (falha no `ArraySessionHandler`), por isso a 2.0 exige o 13.

### 2. Atualize o pacote e troque os identificadores

O nome no Composer não muda; atualize a restrição de versão:

```bash
composer require softtan/blade-essentials:^2.0
```

Na 1.x, o código usava o namespace e os nomes `select-components`. Na 2.0, tudo segue o nome do pacote:

| Antes | Agora |
| --- | --- |
| Namespace `Select\Components\...` | `Softtan\BladeEssentials\...` |
| `Select\Components\SelectComponentsServiceProvider` | `Softtan\BladeEssentials\BladeEssentialsServiceProvider` |
| `config/select-components.php` / `config('select-components.*')` | `config/blade-essentials.php` / `config('blade-essentials.*')` |
| `SELECT_COMPONENTS_ICON_LIB` | `BLADE_ESSENTIALS_ICON_LIB` |
| `view('components.field.input')` | `<x-field.input />` (veja o passo 4) |
| Tags `select-components-config` / `-views` | `blade-essentials-config` / `-views` |
| Tag `select-components-assets` | `blade-essentials-assets`: agora publica os scripts de `resources/js` (só para `scripts.mode = 'published'`) |
| Views publicadas em `views/vendor/select-components/components/...` | `views/vendor/blade-essentials/...` (sem a pasta `components`) |

### 3. Views publicadas: publique de novo

Se a aplicação tem cópias das views em `resources/views/vendor/...`, elas não recebem as mudanças da 2.0: scripts em arquivo separado, nonce do CSP, ARIA nos campos, o partial de erro e as traduções. Publique de novo e reaplique suas personalizações:

```bash
php artisan vendor:publish --tag=blade-essentials-views --force
```

Views que você não personalizou podem simplesmente ser apagadas.

### 4. Não renderize as views dos componentes sem a classe

Na 1.x, `view('components.field.checkbox', [...])` funcionava porque cada view repetia os valores padrão da classe. Na 2.0, os padrões ficam só na classe, e a view depende das variáveis que ela calcula (como `$errorId` e `$ariaAttributes`). Troque por tags de componente:

```blade
{{-- antes --}}
{!! view('components.field.checkbox', ['id' => 'todos', 'label' => 'Todos'])->render() !!}

{{-- agora --}}
<x-field.checkbox id="todos" label="Todos" />
```

Em PHP, use `Blade::render('<x-field.checkbox id="todos" label="Todos" />')`.

### 5. Idioma

Os textos dos componentes agora vêm de arquivos de tradução. O padrão continua sendo português (`'locale' => 'pt_BR'`), então nada muda se você não mexer. Para seguir o idioma da aplicação:

```php
// config/blade-essentials.php
'locale' => null, // usa app()->getLocale(); 'es_AR' → 'es', 'en_US' → 'en'
```

Ou defina `BLADE_ESSENTIALS_LOCALE=en` no `.env`. Para ajustar textos, publique as traduções e edite em `lang/vendor/blade-essentials`:

```bash
php artisan vendor:publish --tag=blade-essentials-lang
```

Se você estendeu componentes e compara textos padrão com literais em português (ex.: `$this->placeholder === 'Selecione uma opção'`), passe a usar `I18n::get('components.select.placeholder')`. Os parâmetros de texto agora têm como padrão o marcador `I18n::AUTO`.

### 6. Scripts e CSP

Os scripts saíram das views. Por padrão, o pacote os entrega por uma rota própria (`/blade-essentials/js/<nome>.js`), sem publicar nada. Confira apenas:

- se a CSP permite scripts do próprio domínio (`script-src 'self'` ou o nonce da requisição);
- se, com cache de rotas (`route:cache`), a rota `blade-essentials.script` aparece em `php artisan route:list`. Como alternativa, use `BLADE_ESSENTIALS_SCRIPTS_MODE=published` e publique com `--tag=blade-essentials-assets`.

### 7. Layout do `<x-window.crud>`

O componente usa `config('blade-essentials.layout')` (padrão `layouts.app`) e, se essa view não existir, o layout mínimo do pacote. Antes ele encontrava o `layouts.app` da aplicação por acaso.

### 8. Flatpickr

A opção `assets.flatpickr.locale_pt` foi removida: o calendário usa as traduções do pacote. Se o seu config publicado tem essa chave, pode apagá-la (ela é ignorada).

### 9. Mudanças de comportamento a conferir

- **`<x-field.money>`:** valores iniciais com ponto decimal (`"1234.50"`, como vêm do banco) passam a ser exibidos corretamente (`1.234,50`). Se a aplicação compensava o erro antigo formatando o valor antes de passá-lo ao campo, remova essa formatação. `decimals="0"` agora funciona.
- **`<x-field.select-checkbox>`:** a mensagem de erro aparece uma vez, abaixo do grupo.
- **`<x-form.actions>`:** a rota dos botões é resolvida pelo `ButtonRouteResolver` configurado (padrão: rotas nomeadas `{baseRoute}.{action}`). URLs absolutas ou iniciadas por `/` continuam sendo usadas como estão. Se a aplicação guarda os filtros da listagem em outra chave de sessão, ajuste `form.list_filters_session_key`; para outra convenção de rotas, implemente a interface e aponte `form.button_route_resolver` para ela.
- **Ids dos componentes:** sem `id` ou `name`, os ids passam a ser sequenciais (`row_1_id`, `btn_2_id`) em vez de aleatórios. Nada muda para quem informa `id`/`name`. Se algum CSS, JavaScript ou teste dependia do formato aleatório, passe um `id` explícito.
- **Cores e tamanhos:** valores malformados (`color="primary d-none"`) ou fora da lista do componente (`<x-modal size="gigante">`) passam a gerar `InvalidArgumentException` com a lista aceita. Cores próprias do tema (`brand`, `primary-subtle`) continuam aceitas. Rode as telas principais depois de atualizar para encontrar valores que antes eram ignorados em silêncio.
- **Colunas do datatable:** chaves desconhecidas em `headers` geram `InvalidArgumentException` (as aceitas são `label`, `html`, `width`, `align`, `class`, `type` e `sortable`); `width` precisa ser uma medida simples (`120px`, `25%`, `10rem`, `auto`) e `align` aceita `start`, `center`, `end` (e `left`/`right`). Veja também `Column` em [datatable](docs/datatable/datatable.md#colunas-com-column).
- **Classes `final`:** `AssetSupport`, `EmailValidator`, `FormSupport`, `StringSupport` e `UserAgentSupport` não podem mais ser estendidas; use composição. Classes marcadas `@internal` podem mudar entre versões menores: não dependa delas.
- **Falhas toleradas:** com `APP_DEBUG=true`, falhas antes silenciosas (por exemplo, um `FormRequest::rules()` que depende da rota) passam a aparecer no log. É só informação: a tela continua funcionando. Para desligar, `BLADE_ESSENTIALS_REPORT_ERRORS=false`.

### 10. APIs removidas

> ⚠️ **Atenção:** estas APIs existiam na 1.x e foram **removidas na 2.0**, sem período de obsolescência. Quem as usa passa a receber um erro na primeira execução do trecho. Faça a busca abaixo antes de colocar a 2.0 em produção.

| Removido | Use | Erro que aparece |
| --- | --- | --- |
| `$form->title`, `$form->caption`, `$form->captionIcon`, `$form->mode`, `$form->route`, `$form->enctype`, `$form->buttons`, `$form->modelClass`, `$form->baseRoute`, `$form->action`, `$form->primaryKey` | `getTitle()`, `getCaption()`, `getCaptionIcon()`, `getModeValue()` (texto) ou `getMode()` (enum), `getRoute()`, `getEnctype()`, `getButtons()`, `getModelClass()`, `getBaseRoute()`, `getAction()`, `getPrimaryKey()` | `Cannot access private property ...FormBuilder::$title` |
| `isset($form->title)` | `$form->getTitle() !== ''` (ou o getter correspondente) | **Nenhum:** passa a devolver sempre `false`. Revise cada ocorrência. |
| `$form->isCreate()`, `isEdit()`, `isShow()`, `isDelete()` | `isCreateMode()`, `isEditMode()`, `isShowMode()`, `isDeleteMode()` | `Call to undefined method ...FormBuilder::isCreate()` |
| `IconeEnum::X->cssFile()`, `jsFile()`, `version()`, `integrity()`, `mediaType()` | `IconAssetCatalog::cssFile(IconeEnum::X)`, `jsFile(...)`, `version(...)`, `integrity(...)`, `mediaType(...)` | `Call to undefined method ...IconeEnum::cssFile()` |
| `IconeEnum::translateAction($icone)` | `IconActionTranslator::translate($icone)` | `Call to undefined method ...IconeEnum::translateAction()` |
| `$button->getObject()` | `$button->toCollection()` (mesmo retorno) ou `toArray()` | `Call to undefined method ...ButtonBuilder::getObject()` |
| `generateId($id, $tamanho)` | `generateId($id)` | Nenhum com argumento posicional (é ignorado); `Unknown named parameter $randomLength` com argumento nomeado |

As classes novas ficam em `Softtan\BladeEssentials\Support\Icons\IconAssetCatalog` e `Softtan\BladeEssentials\Support\Icons\IconActionTranslator`.

**Como encontrar os usos no projeto.** Rode na raiz da aplicação (inclui as views publicadas):

```bash
# Métodos removidos
grep -rnE -e '->(cssFile|jsFile|integrity|mediaType|getObject)\(|translateAction\(|->is(Create|Edit|Show|Delete)\(\)' app resources

# Acesso por propriedade ao FormBuilder (ajuste $form para o nome da variável usada no projeto)
grep -rnE -e '\$form->(title|caption|captionIcon|mode|route|enctype|buttons|modelClass|baseRoute|action|primaryKey)\b[^(]' app resources

# version() do IconeEnum (o nome é comum: confira se o objeto é um IconeEnum)
grep -rnE -e 'IconeEnum::[A-Z_]+->version\(' app resources
```

Exemplo de ajuste numa view:

```blade
{{-- 1.x --}}
<h1>{{ $form->title }}</h1>
@if($form->isEdit()) ... @endif

{{-- 2.0 --}}
<h1>{{ $form->getTitle() }}</h1>
@if($form->isEditMode()) ... @endif
```

Se a aplicação estende o `FormBuilder` e acessava essas propriedades pela subclasse, nada muda: elas continuam acessíveis dentro da classe; só o acesso de fora foi removido.

### 11. Documentação no projeto

Depois de atualizar, rode uma vez:

```bash
php artisan blade-essentials:install
```

O comando publica a configuração (sem sobrescrever a existente), copia a documentação para `docs/blade-essentials` e registra no `composer.json` a atualização dessa pasta a cada `composer install`/`update`. Veja [Documentação no projeto](README.md#documentação-no-projeto).
