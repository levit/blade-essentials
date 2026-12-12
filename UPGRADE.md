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
- **`<x-form.actions>`:** a rota dos botões é resolvida pela classe do componente. URLs absolutas ou iniciadas por `/` continuam sendo usadas como estão.

### 10. Métodos obsoletos (removidos na 3.0)

Continuam funcionando na 2.0, mas troque quando puder:

| Obsoleto | Use |
| --- | --- |
| `IconeEnum::X->cssFile()`, `jsFile()`, `version()`, `integrity()`, `mediaType()` | `IconAssetCatalog::cssFile(IconeEnum::X)` etc. |
| `IconeEnum::translateAction($icone)` | `IconActionTranslator::translate($icone)` |
| `ButtonBuilder::getObject()` | `toCollection()` ou `toArray()` |
