# 🧩 Blade Essentials

[![PHP Version](https://img.shields.io/badge/PHP-%5E8.6-777bb4.svg?style=flat-square&logo=php)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-13-ff2d20.svg?style=flat-square&logo=laravel)](https://laravel.com/)
[![License: Proprietary](https://img.shields.io/badge/license-proprietary-lightgrey.svg?style=flat-square)](composer.json)
[![Tests](https://img.shields.io/badge/tests-PHPUnit-blue.svg?style=flat-square)](phpunit.xml)

**Blade Essentials** é uma biblioteca de componentes Blade para aplicações Laravel. O pacote reúne campos de formulário, elementos de interface, tabelas e componentes de layout para reutilizar padrões visuais e comportamentais.

Os componentes integram-se às views Blade e podem ser personalizados por meio das views publicáveis e da configuração do pacote.

> 📖 **Documentação Completa:** Para a referência detalhada de todos os atributos, tipos e exemplos práticos de cada componente, acesse a [**Documentação em docs/**](docs/README.md).

---

## 📋 Requisitos

- **PHP:** `^8.6`
- **Framework:** Laravel 13 (o Laravel 12 não é compatível com o PHP 8.6)
- **CSS e JavaScript:** Bootstrap 5 para as classes e comportamentos de interface usados pelos componentes

Alguns componentes também dependem de bibliotecas específicas, como Leaflet para mapas e Simple-DataTables para a tabela interativa. Consulte [Assets e configuração](#-assets-e-configuração).

---

## 📥 Instalação

Adicione o pacote ao projeto via [Composer](https://getcomposer.org/):

```bash
composer require softtan/blade-essentials
```

O provider `Softtan\BladeEssentials\BladeEssentialsServiceProvider` é descoberto automaticamente pelo Laravel. Não é necessário registrá-lo manualmente em aplicações com package discovery habilitado.

Em seguida, rode o instalador uma vez:

```bash
php artisan blade-essentials:install
```

Ele publica `config/blade-essentials.php` (sem sobrescrever um existente; use `--force` para isso), copia a documentação para `docs/blade-essentials` do projeto e registra no `composer.json` a atualização dessa pasta (veja [Documentação no projeto](#documentação-no-projeto)).

### Documentação no projeto

O instalador cria no projeto:

```
docs/blade-essentials/
├── README.md       visão geral, instalação e configuração (este arquivo)
├── CHANGELOG.md    histórico de versões
├── UPGRADE.md      guia de atualização entre versões
└── manual/         manual de uso, por grupo de componente
```

Os links entre os arquivos continuam funcionando na cópia. O comando `blade-essentials:docs --if-outdated` é incluído em `post-install-cmd` e `post-update-cmd` do `composer.json`, então a pasta acompanha a versão instalada a cada `composer install`/`update`. Para não mexer no `composer.json`, use `php artisan blade-essentials:install --no-composer-script` e atualize com `php artisan blade-essentials:docs` quando quiser. A pasta muda com `docs.path`.

> A pasta é gerida pelo pacote e é sobrescrita a cada atualização: não edite esses arquivos. O Composer não executa código de pacotes na instalação, por isso o primeiro `blade-essentials:install` precisa ser feito à mão.

Para publicar só a configuração:

```bash
php artisan vendor:publish --tag=blade-essentials-config
```

Para publicar as views e personalizá-las na aplicação:

```bash
php artisan vendor:publish --tag=blade-essentials-views
```

As views publicadas ficam em `resources/views/vendor/blade-essentials` (ex.: `field/input.blade.php`) e têm precedência sobre as do pacote. Cada view depende das variáveis calculadas pela classe do componente: use sempre as tags (`<x-field.input />`, ou `Blade::render('<x-field.input />')` em PHP), não `view('blade-essentials::field.input')` direto.

### Atualizando da 1.x

A 2.0 alinha os identificadores ao nome do pacote, exige PHP 8.6 e Laravel 13 e muda alguns comportamentos. O passo a passo está no [UPGRADE.md](UPGRADE.md), e a lista completa de mudanças, no [CHANGELOG.md](CHANGELOG.md).

> ⚠️ **APIs removidas:** o acesso por propriedade no `FormBuilder` (`$form->title`), os aliases `isCreate()`/`isEdit()`/`isShow()`/`isDelete()`, os métodos de assets e `translateAction()` do `IconeEnum` e `ButtonBuilder::getObject()` foram removidos na 2.0. A lista com o substituto de cada um e os comandos para encontrá-los no projeto estão no [UPGRADE.md, passo 10](UPGRADE.md#10-apis-removidas).

---

## ⚡ Guia Rápido de Uso (Quickstart)

Os componentes são usados como tags Blade. Abaixo estão alguns exemplos para começar.

### 1. Campos de formulário

Um campo de entrada:

```blade
<x-field.input
    nameField="usuario"
    label="Usuário"
    value="levi"
    placeholder="Digite seu usuário"
    :required="true"
/>
```

Um select estático:

```blade
<x-field.select
    nameField="uf"
    label="Estado"
    :options="['SP' => 'São Paulo', 'RJ' => 'Rio de Janeiro']"
    selected="SP"
/>
```

Os campos aceitam atributos HTML adicionais e, em geral, oferecem opções como `id`, `nameField`, `label`, `value`, `required`, `readonly`, `disabled` e `onlyView`. Campos com nome podem recuperar o valor enviado anteriormente pelo Laravel (`old()`) e apresentar erros de validação quando disponíveis. `name` é aceito como alternativa a `nameField` em componentes que estendem o componente-base de campos.

Campos de formulário não substituem a validação no servidor: valide os dados recebidos pela aplicação com as regras Laravel apropriadas.

### 2. Tabelas e ações

```blade
@use('Softtan\BladeEssentials\Support\Datatable\Column')
@php
    $headers = [
        Column::make('Código')->width('10%')->type('number'),
        'Nome',                                   // texto simples
        ['label' => 'Ações', 'align' => 'end'],   // array (chaves validadas)
    ];
@endphp

<x-datatable.table :headers="$headers" :jsDatatable="false">
    <x-datatable.row>
        <x-datatable.cell>1</x-datatable.cell>
        <x-datatable.cell>Exemplo</x-datatable.cell>
    </x-datatable.row>
</x-datatable.table>
```

`items` pode receber um paginador Laravel; quando houver páginas, o componente exibe os links e o resumo dos registros. Por padrão, `jsDatatable` habilita a integração com Simple-DataTables. Ações podem receber URLs explícitas ou `routePrefix` e `recordId`; nesse último caso, o componente espera as rotas `{prefix}.show`, `{prefix}.edit` e `{prefix}.delete`.

### 3. Grupos de entrada

```blade
<x-field.input-group label="Preço" :joined="true">
    <x-slot:prepend>
        <span class="input-group-text">R$</span>
    </x-slot:prepend>
    <input class="form-control" type="text" name="preco">
</x-field.input-group>
```

---

## 🗺️ Mapa de Componentes Disponíveis

Acesse os links abaixo para ver a documentação com atributos e exemplos de cada categoria:

| Grupo | Namespace / tags | Componentes e Links de Documentação |
| --- | --- | --- |
| **Formulários** | `<x-field.*>` | • [Visão Geral e BaseField](docs/fields/overview.md)<br>• [Texto e Conteúdo](docs/fields/inputs.md): `input`, `textarea`, `markdown`, `tags`, `hidden`<br>• [Seleções](docs/fields/selects.md): `select`, `select-checkbox`, `checkbox`, `radio`, `switch`<br>• [Máscaras e Números](docs/fields/masks.md): `money`, `phone`, `cep`, `cpf-cnpj`, `number`<br>• [Datas](docs/fields/dates.md): `datepicker`, `datetime`<br>• [Botões e Grupos](docs/fields/buttons.md): `button`, `input-group`<br>• [Mídia e Redes](docs/fields/media-and-network.md): `file`, `image`, `email`, `url`, `ip`, `user-agent` |
| **Tabelas** | `<x-datatable.*>` | [Datatables](docs/datatable/datatable.md): `table`, `header`, `filters`, `row`, `cell`, `empty` (ou `empty-state`) e `actions`. |
| **Layout & Grid** | `<x-box.*>` | [Box e Grid](docs/box/box.md): `row`, `col`, `content` (cards colapsáveis). |
| **Formulários** | `<x-form.*>` | [Formulários e Ações](docs/form/form.md): `form`, `actions`. |
| **Janelas CRUD** | `<x-window.*>` | [Window e CRUD](docs/window/window.md): `header`, `content`, `crud`, `modal`. |
| **Modais** | `<x-modal>` | [Modais](docs/modal/modal.md): `modal`, `modal.content`. |
| **Mapas** | `<x-maps>` | [Mapas](docs/maps/maps.md): Mapa interativo OpenStreetMap + Leaflet com geocodificação. |
| **Elementos de interface** | `<x-misc.*>` | [Utilitários e Misc](docs/misc/misc.md): `badge`, `icone`, `image`, `ip`, `kbd`, `label`, `link`, `messages` e `user-agent`. |
| **Componentes de raiz** | `<x-badge>`, `<x-switch>` | Atalhos para `misc.badge` ([Misc](docs/misc/misc.md)) e `field.switch` ([Selects](docs/fields/selects.md)). |

---

## 🧩 Assets e configuração

Os componentes usam classes e convenções do Bootstrap 5. A aplicação deve carregar o CSS do Bootstrap e, para recursos interativos como modal, collapse e dropdown, o JavaScript do Bootstrap.

Views de componentes podem adicionar dependências às stacks Blade `styles` e `scripts`. Inclua ambas no layout principal para que esses recursos sejam renderizados:

```blade
<!doctype html>
<html lang="pt-BR">
<head>
    {{-- CSS da aplicação e do Bootstrap --}}
    @stack('styles')
</head>
<body>
    @yield('content')

    {{-- JavaScript da aplicação e do Bootstrap --}}
    @stack('scripts')
</body>
</html>
```

O componente de mapas usa Leaflet e OpenStreetMap. A tabela interativa carrega Simple-DataTables quando `jsDatatable` está habilitado. O componente de ícones suporta Bootstrap Icons, Feather, Font Awesome, Material Icons, Ionicons, Remix Icon e Heroicons. Informe `library` ou use um prefixo reconhecido no nome do ícone (por exemplo, `bi-search`) para escolher a biblioteca explicitamente.

O arquivo `config/blade-essentials.php` contém as opções abaixo. Ao publicá-lo, mantenha só as chaves que mudam: uma chave ausente usa o padrão do pacote, mesmo dentro de `assets` (o `mergeConfigFrom` do Laravel só mescla o primeiro nível, e o pacote completa os níveis internos).

| Opção | Padrão | Descrição |
| --- | --- | --- |
| `locale` | `pt_BR` | Idioma dos textos dos componentes: `pt_BR`, `en` ou `es`. `null` segue o idioma da aplicação. Env: `BLADE_ESSENTIALS_LOCALE`. Veja [Idiomas](#idiomas). |
| `fallback_locale` | `pt_BR` | Idioma usado quando o pedido não tem tradução no pacote (ex.: `fr`). |
| `default_icon_library` | `bootstrap` | Opção declarada no arquivo; não altera atualmente o fallback de ícones, que é Feather. |
| `icon_action_labels` | `[]` | Amplia ou substitui os rótulos padrão das ações de ícone (tooltip e texto acessível). Ex.: `'cloud-upload' => 'Importar'`. |
| `enable_interactive_email_suggestion` | `true` | Opção declarada no arquivo; use `enableSuggestion` no campo de e-mail para controlar as sugestões. |
| `csp.view_share_key` | `cspNonce` | Variável compartilhada com o Blade (`View::share`) que contém o nonce do CSP. |
| `csp.request_attribute` | `csp_nonce` | Atributo da requisição consultado quando a variável compartilhada estiver vazia. |
| `csp.container_binding` | `csp-nonce` | Binding do container consultado em seguida. O último recurso é `Vite::cspNonce()`. |
| `layout` | `layouts.app` | Layout estendido pelo `<x-window.crud>`. Sem essa view na aplicação, usa `blade-essentials::layouts.app`. |
| `scripts.mode` | `route` | Como os scripts do pacote chegam ao navegador: `route` (rota do pacote, sem publicar) ou `published` (arquivos em `public/`). Env: `BLADE_ESSENTIALS_SCRIPTS_MODE`. |
| `scripts.route_prefix` | `blade-essentials/js` | Prefixo da rota dos scripts no modo `route`. |
| `scripts.middleware` | `[]` | Middlewares da rota dos scripts. Fica fora do grupo `web` (sem sessão nem cookies). |
| `required.sources` | regras de validação, schema | Fontes consultadas em ordem para inferir `required`. Veja [Arquitetura](docs/arquitetura.md#adicionando-uma-fonte-de-required). |
| `required.ignored_columns` | `id`, timestamps... | Colunas nunca inferidas como obrigatórias pelo schema do banco. |
| `form.button_route_resolver` | `ConventionButtonRouteResolver` | Classe que decide a URL dos botões de `<x-form.actions>`. Veja [Arquitetura](docs/arquitetura.md#rotas-dos-botões-de-formulário). |
| `form.list_filters_session_key` | `{route}_filtros` | Chave da sessão com os filtros da listagem, usada pelo botão `list`. `null` desliga. |
| `report_tolerated_errors` | `null` (segue `APP_DEBUG`) | Envia ao `report()` da aplicação as falhas que o pacote contorna sem quebrar a tela. Env: `BLADE_ESSENTIALS_REPORT_ERRORS`. |
| `docs.path` | `docs/blade-essentials` | Pasta do projeto onde `blade-essentials:install`/`:docs` copiam a documentação. |
| `security.allowed_url_schemes` | `http`, `https`, `mailto`, `tel`, `sms` | Esquemas aceitos em `href` de `<x-misc.link>` e `<x-field.button>`; os demais viram `#`. |
| `assets.*` | CDNs | URLs de Flatpickr, Leaflet (CSS, JS, imagens e tiles), Simple-DataTables, EasyMDE, DOMPurify e KaTeX. |
| `assets.icons.<lib>` | padrão do `IconeEnum` | Sobrescreve `css`/`js` de uma biblioteca de ícones (chave = `value` do enum). |
| `datatable.filters_toggle_script` | `true` | Emite o script inline que alterna o painel de filtros do `<x-datatable.filters>`. |

### Content Security Policy

Todo `<script>`, `<style>` e `<link>` emitido pelos componentes recebe o nonce da requisição, resolvido pelas chaves `csp.*` acima. Sem nonce disponível, o atributo não é emitido. Nenhum componente usa handlers inline (`onclick`, `onchange`, `onerror`): `<x-misc.image>`, `<x-field.file>` e `<x-maps>` registram listeners em scripts com nonce, a partir de atributos `data-*`.

Em views próprias, use a diretiva `@essentialsNonce` para aplicar o mesmo nonce:

```blade
<script @essentialsNonce>
    // ...
</script>

{{-- ou com um nonce explícito --}}
<script @essentialsNonce($meuNonce)></script>
```

### Scripts do pacote

Máscaras, buscas, mapa, editor markdown e demais comportamentos ficam em arquivos JavaScript (`resources/js`), não em código inline. Cada arquivo entra uma única vez por página (`@once`), com o nonce do CSP, e o navegador o guarda em cache. A URL leva a versão do arquivo (`?v=<hash do conteúdo>`): ao atualizar o pacote, o cache é renovado automaticamente.

- **Modo `route` (padrão):** o pacote entrega os arquivos em `/blade-essentials/js/<nome>.js`, com `Cache-Control: immutable` de 1 ano, `ETag` (responde `304`) e `X-Content-Type-Options: nosniff`. A rota não inicia sessão e só serve arquivos do catálogo do pacote. Nada precisa ser publicado.
- **Modo `published`:** para servir os arquivos direto pelo servidor web, sem passar pelo PHP. Defina `BLADE_ESSENTIALS_SCRIPTS_MODE=published` e publique os arquivos de novo a cada atualização do pacote:

```bash
php artisan vendor:publish --tag=blade-essentials-assets --force
```

Em views próprias, carregue um script do pacote com `@essentialsScript('nome')`. Componentes inseridos depois do carregamento (ex.: HTML de modal via AJAX) podem ser inicializados com `window.BladeEssentials.maps.init(elemento)`, `window.BladeEssentials.markdown.init(elemento)` e `window.initDynamicSelects()`.

### Segurança

- **CSP:** todo `<script>`, `<style>` e `<link>` recebe o nonce, e nenhum componente usa handlers inline.
- **Links:** `href` de `<x-misc.link>` e `<x-field.button>` só aceita os esquemas de `security.allowed_url_schemes`. `javascript:`, `data:`, `vbscript:` e variações com espaços ou tabs viram `#`.
- **Markdown:** o preview é sanitizado com DOMPurify (ou, sem ele, por um filtro interno). Fórmulas são escapadas quando o KaTeX não está disponível.
- **Mapa:** os dados de endereço exibidos no popup e na barra de status são escapados.
- **Selects dependentes:** placeholders são inseridos como texto, e uma nova seleção cancela a requisição anterior.
- **Cores, tamanhos e colunas:** valores que entram em classes CSS ou em `style` são validados (`InvalidArgumentException`), então não é possível injetar outra classe (`color="primary d-none"`) ou outra regra CSS pela largura de uma coluna.
- **Valores em JavaScript:** quando a view precisa passar dados ao script, usa `@js()`/JSON em atributos `data-*`, nunca `{{ }}` dentro de `<script>`.

### Idiomas

Os textos dos componentes (placeholders, mensagens, tooltips, rótulos de ação dos ícones), dos scripts (validação de e-mail e CPF/CNPJ, avisos de CEP, mapa, calendário) e da tabela vêm de arquivos de tradução. O pacote inclui **português (`pt_BR`)**, **inglês (`en`)** e **espanhol (`es`)**.

```php
// config/blade-essentials.php
'locale' => 'en',   // idioma fixo
'locale' => null,   // segue app()->getLocale(); 'es_AR' → 'es', 'en_US' → 'en', 'pt' → 'pt_BR'
```

O padrão é `pt_BR`, para que atualizar o pacote não mude o idioma de quem já o usa. Um texto informado no componente sempre prevalece sobre a tradução (ex.: `<x-field.select placeholder="Escolha a UF" />`).

Para ajustar textos ou criar outro idioma, publique as traduções e edite em `lang/vendor/blade-essentials/{idioma}`:

```bash
php artisan vendor:publish --tag=blade-essentials-lang
```

Os scripts recebem seus textos no atributo `data-be-i18n` da própria tag `<script>`, sem código inline (compatível com CSP estrita). O formato de data do `<x-field.datepicker>` continua configurado pela prop `format`; o idioma muda nomes de meses, dias e o primeiro dia da semana.

### Acessibilidade

- **Erros de validação:** o campo com erro recebe `aria-invalid="true"` e `aria-describedby` com o `id` da mensagem, para que leitores de tela anunciem o problema ao focar o campo. A validação no navegador (e-mail, CPF/CNPJ) mantém esses atributos sincronizados, e a mensagem é anunciada (`aria-live`).
- **Textos de ajuda** (`<x-field.tags>`, `<x-field.markdown>`) são associados ao campo por `aria-describedby`.
- **Componentes que não são campos nativos** (o botão do `<x-field.select-checkbox>`) recebem `aria-required` quando obrigatórios.
- **Botões só com ícone** recebem `aria-label` a partir do tooltip ou do rótulo da ação (ex.: `bi-trash` → "Excluir").

Em views publicadas ou componentes próprios que estendem `BaseFieldComponent`, use `{{ $ariaAttributes() }}` na tag do campo e `@include('blade-essentials::field.partials.error')` para a mensagem.

### Assets internalizados (sem CDN)

Cada entrada de `assets` aceita URL absoluta, caminho relativo (resolvido com `asset()`) ou `['url' => ..., 'integrity' => ...]`. `null` ou `''` desativa a carga, útil quando o layout já importa a biblioteca. Exemplo para servir os arquivos de `public/vendor`:

```php
'assets' => [
    'flatpickr' => [
        'css' => 'vendor/flatpickr/flatpickr.min.css',
        'js' => 'vendor/flatpickr/flatpickr.min.js',
    ],
    'simple_datatables' => [
        'css' => 'vendor/simple-datatables/style.css',
        'js' => 'vendor/simple-datatables/simple-datatables.js',
    ],
    'icons' => [
        'feather' => ['js' => null],      // o layout já carrega o feather.min.js
        'bootstrap' => ['css' => null],   // o layout já carrega o bootstrap-icons.css
        'fontawesome' => ['css' => null, 'js' => 'vendor/font-awesome/js/all.min.js'],
    ],
],
```

O SRI do `IconeEnum` só é aplicado ao asset padrão da biblioteca; em uma sobrescrita, informe `integrity` se quiser mantê-lo.

### Filtros com controlador global

Se a aplicação já controla o toggle do painel de filtros (`#toggleFilterBtnId` / `#filterSectionId`) em um script global, defina `'datatable' => ['filters_toggle_script' => false]`. Com os dois handlers ativos, o painel abre e fecha no mesmo clique.

---

## 🧪 Executando os Testes

Instale as dependências de desenvolvimento e execute a suíte PHPUnit:

```bash
composer install
composer test           # PHPUnit
composer analyse        # PHPStan (Larastan, nível 5)
composer format         # Pint (PSR-12) — use format:check para só verificar
composer check          # format:check + analyse + test
composer test:coverage  # cobertura de linhas (mínimo 70%; requer pcov ou xdebug)
composer mutation       # teste de mutação (Infection) nas classes de required, URL e idioma

npm install
npm test                # comportamento dos scripts (jsdom): máscaras, select dependente, traduções, segurança
npm run lint            # sintaxe de resources/js
```

O CI roda todos esses passos.

A organização interna (serviços, princípios SOLID/GRASP e pontos de extensão) está em [docs/arquitetura.md](docs/arquitetura.md).

---

## 📜 Licença e Créditos

Este pacote é distribuído sob licença proprietária (`proprietary`).

© SoftTAN Sistemas.
