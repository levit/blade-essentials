# Changelog

Todas as mudanças relevantes do pacote. O formato segue [Keep a Changelog](https://keepachangelog.com/pt-BR/1.1.0/) e as versões seguem [Versionamento Semântico](https://semver.org/lang/pt-BR/).

Para atualizar uma aplicação entre versões maiores, veja o [UPGRADE.md](UPGRADE.md).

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

### Adicionado

- **Idiomas:** traduções em português (`pt_BR`), inglês (`en`) e espanhol (`es`) para os textos dos componentes, dos scripts e dos rótulos de ação dos ícones. Novas opções `locale` (padrão `pt_BR`; `null` segue o idioma da aplicação) e `fallback_locale`, e a tag `blade-essentials-lang` para publicar e ajustar os textos.
- **Acessibilidade:** campos com erro recebem `aria-invalid` e `aria-describedby` apontando para a mensagem; textos de ajuda (`tags`, `markdown`) também são associados ao campo; o botão do `select-checkbox` recebe `aria-required`. A validação no navegador de e-mail e CPF/CNPJ mantém o ARIA sincronizado.
- `showError` no `<x-field.checkbox>`, para checkboxes que fazem parte de um grupo.
- Erros de itens de campos em lista (`perfis.0`) são associados ao campo `perfis[]`.
- Diretivas `@essentialsNonce` e `@essentialsScript`; nonce do CSP em todos os `<script>`, `<style>` e `<link>`.
- Opção `security.allowed_url_schemes`: `href` com `javascript:`, `data:` e similares vira `#`.
- Opção `icon_action_labels` e as classes `IconAssetCatalog` e `IconActionTranslator`.
- Ferramentas: Pint, PHPStan (Larastan nível 5), testes de JavaScript (jsdom), cobertura mínima de 70% e teste de mutação (Infection) no CI.

### Corrigido

- `:form` e `:model` dos campos aceitam `FormRequest` (instância ou classe), `FormBuilder`, array de regras e model.
- XSS no popup do mapa, no preview do markdown, no placeholder do select dependente e no nome do arquivo do `<x-field.file>`.
- `<x-field.money>`: valor inicial vindo do banco com ponto decimal (`1234.50`) era exibido multiplicado (`123.450,00`); campos com `decimals="0"` usavam 2 casas.
- `<x-form.actions>`: a resolução de rota dos botões pela classe nunca era usada.
- Overrides de views publicadas não eram aplicados; o estado do formulário vazava entre requisições no Octane.

### Removido

- Carregamento do arquivo de idioma externo do Flatpickr (`assets.flatpickr.locale_pt`): o calendário usa as traduções do pacote.
- Publicação de assets que apontava para pastas vazias.

### Obsoleto (removido na 3.0)

- `IconeEnum::cssFile()`, `jsFile()`, `version()`, `integrity()` e `mediaType()`: use `IconAssetCatalog`.
- `IconeEnum::translateAction()`: use `IconActionTranslator::translate()`.
- `ButtonBuilder::getObject()`: use `toCollection()` ou `toArray()`.

## [1.0.9] e anteriores

Versões com o namespace `Select\Components`. O histórico está nas tags do repositório (`git log 1.0.9`).
