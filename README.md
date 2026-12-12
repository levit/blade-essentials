# 🧩 Blade Essentials

[![PHP Version](https://img.shields.io/badge/PHP-%5E8.3-777bb4.svg?style=flat-square&logo=php)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-11%20%7C%2012%20%7C%2013-ff2d20.svg?style=flat-square&logo=laravel)](https://laravel.com/)
[![License: Proprietary](https://img.shields.io/badge/license-proprietary-lightgrey.svg?style=flat-square)](composer.json)
[![Tests](https://img.shields.io/badge/tests-PHPUnit-blue.svg?style=flat-square)](phpunit.xml)

**Blade Essentials** é uma biblioteca corporativa de componentes Blade para aplicações Laravel. O pacote reúne campos de formulário, elementos de interface, tabelas e componentes de layout para reutilizar padrões visuais e comportamentais.

Os componentes integram-se às views Blade e podem ser personalizados por meio das views publicáveis e da configuração do pacote.

> 📖 **Documentação Completa:** Para a referência detalhada de todos os atributos, tipos e exemplos práticos de cada componente, acesse a [**Documentação em docs/**](docs/README.md).

---

## 📋 Requisitos

- **PHP:** `>=8.3`
- **Framework:** Laravel 11, 12 ou 13
- **CSS e JavaScript:** Bootstrap 5 para as classes e comportamentos de interface usados pelos componentes

Alguns componentes também dependem de bibliotecas específicas, como Leaflet para mapas e Simple-DataTables para a tabela interativa. Consulte [Assets e configuração](#-assets-e-configuração).

---

## 📥 Instalação

Adicione o pacote ao projeto via [Composer](https://getcomposer.org/):

```bash
composer require softtan/blade-essentials
```

O provider `Softtan\BladeEssentials\BladeEssentialsServiceProvider` é descoberto automaticamente pelo Laravel. Não é necessário registrá-lo manualmente em aplicações com package discovery habilitado.

Para publicar a configuração:

```bash
php artisan vendor:publish --tag=blade-essentials-config
```

Para publicar as views e personalizá-las na aplicação:

```bash
php artisan vendor:publish --tag=blade-essentials-views
```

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
@php
    $headers = [
        ['label' => 'Código', 'width' => '10%'],
        ['label' => 'Nome'],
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
| `default_icon_library` | `bootstrap` | Opção declarada no arquivo; não altera atualmente o fallback de ícones, que é Feather. |
| `enable_interactive_email_suggestion` | `true` | Opção declarada no arquivo; use `enableSuggestion` no campo de e-mail para controlar as sugestões. |
| `csp.view_share_key` | `cspNonce` | Variável compartilhada com o Blade (`View::share`) que contém o nonce do CSP. |
| `csp.request_attribute` | `csp_nonce` | Atributo da requisição consultado quando a variável compartilhada estiver vazia. |
| `csp.container_binding` | `csp-nonce` | Binding do container consultado em seguida. O último recurso é `Vite::cspNonce()`. |
| `assets.*` | CDNs | URLs de Flatpickr, Simple-DataTables, EasyMDE e KaTeX. |
| `assets.icons.<lib>` | padrão do `IconeEnum` | Sobrescreve `css`/`js` de uma biblioteca de ícones (chave = `value` do enum). |
| `datatable.filters_toggle_script` | `true` | Emite o script inline que alterna o painel de filtros do `<x-datatable.filters>`. |

### Content Security Policy

Todo `<script>`/`<style>` emitido pelos componentes recebe o nonce da requisição, resolvido pelas chaves `csp.*` acima. Sem nonce disponível, o atributo não é emitido. O `<x-misc.image>` com `fallbackText` não usa `onerror` inline: marca a imagem com `data-has-fallback="true"` e registra um handler único (com nonce).

### Assets internalizados (sem CDN)

Cada entrada de `assets` aceita URL absoluta, caminho relativo (resolvido com `asset()`) ou `['url' => ..., 'integrity' => ...]`. `null` ou `''` desativa a carga, útil quando o layout já importa a biblioteca. Exemplo para servir os arquivos de `public/vendor`:

```php
'assets' => [
    'flatpickr' => [
        'css' => 'vendor/flatpickr/flatpickr.min.css',
        'js' => 'vendor/flatpickr/flatpickr.min.js',
        'locale_pt' => 'vendor/flatpickr/l10n/pt.js',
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

O pacote também registra a publicação `blade-essentials-assets`; consulte a versão instalada do pacote para saber quais arquivos de assets ela disponibiliza (a distribuição pode não incluir arquivos CSS/JS próprios).

---

## 🧪 Executando os Testes

Instale as dependências de desenvolvimento e execute a suíte PHPUnit:

```bash
composer install
composer test
```

---

## 📜 Licença e Créditos

Este pacote é distribuído sob licença proprietária (`proprietary`).

© Select.
