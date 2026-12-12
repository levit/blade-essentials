# 🏛️ Arquitetura e Extensão

Este documento descreve como o pacote se organiza internamente e onde estendê-lo. É útil para quem vai manter o pacote ou adaptar um comportamento sem alterar o código dele.

---

## Visão geral

| Camada | Onde | Responsabilidade |
| :--- | :--- | :--- |
| Componentes | `src/Components/**` | Recebem os atributos da tag Blade e calculam o que a view exibe. |
| Views | `resources/views/components/**` | Marcação HTML. Lógica mínima, apenas para apresentação. Dependem das variáveis calculadas pela classe: não repetem valores padrão e não são renderizadas sem ela. |
| Traduções | `lang/{pt_BR,en,es}/*.php` | Textos dos componentes (`components.php`), rótulos de ação (`actions.php`) e textos dos scripts (`js.php`). |
| Scripts | `resources/js/*.js` | Comportamento no navegador. Configurados por atributos `data-*`, sem código inline. |
| Serviços | `src/Support/**` | Regras compartilhadas (obrigatoriedade, nonce, assets, URLs), registradas no container. |
| Fachadas estáticas | `FormSupport`, `AssetSupport` | Mantidas por compatibilidade; só delegam para os serviços. |

---

## Serviços e princípios aplicados

| Serviço | Princípio (SOLID / GRASP) | Papel |
| :--- | :--- | :--- |
| `Support\Forms\FormContext` | SRP · *Information Expert* | Guarda o formulário e o Model ativos. Registrado como `scoped`: cada requisição (e cada job de fila ou requisição no Octane) recebe uma instância nova, sem estado estático vazando. |
| `Support\Forms\Required\RequiredFieldResolver` | *Controller* · OCP | Coordena a cascata de obrigatoriedade: valor explícito → fontes configuradas → `false`. Não conhece os detalhes de nenhuma fonte. |
| `Support\Forms\Required\RequiredSource` | DIP · *Protected Variations* | Interface das fontes. O resolvedor depende da abstração, não das implementações. |
| `Support\Forms\Required\ValidationRulesSource` | SRP · *Information Expert* | Lê as regras de FormRequest, FormBuilder ou array. Memoiza as regras por requisição (o FormRequest é instanciado uma vez, não uma vez por campo). |
| `Support\Forms\Required\DatabaseSchemaSource` | SRP · *Pure Fabrication* | Lê o schema da tabela do Model, com cache em memória e no store da aplicação (chave por conexão e tabela, versão para invalidar tudo). |
| `Support\Forms\FieldName` | *Information Expert* · DRY | Conversão única entre `contatos[0][email]` e `contatos.0.email`. |
| `Support\Csp\NonceResolver` | SRP | Descobre o nonce do CSP da requisição (view compartilhada → atributo da requisição → binding → Vite). |
| `Support\Assets\ScriptRegistry` | SRP · *Creator* | Catálogo dos scripts do pacote: caminho, versão (hash do conteúdo), URL e tag `<script>`. |
| `Http\Controllers\ScriptController` | SRP | Entrega os scripts com cache HTTP. Só serve arquivos do catálogo. |
| `Support\UrlSupport` | *Pure Fabrication* | Sanitiza `href` (bloqueia `javascript:`, `data:` etc.). |
| `Enums\IconeEnum` | SRP | Só a identidade das bibliotecas de ícones: rótulo, site, apelidos de prefixo e resolução da biblioteca de um ícone. |
| `Support\Icons\IconAssetCatalog` | SRP · *Information Expert* | Arquivos CSS/JS, versão, SRI e tipo de cada biblioteca de ícones (sobrescritos por `assets.icons.<lib>`). |
| `Support\Icons\IconActionTranslator` | SRP · OCP | Rótulo da ação de um ícone no idioma configurado (`bi-trash` → "Excluir" / "Delete" / "Eliminar"). Mapeia ícone → ação; o texto vem de `actions.php`. Ampliado por `icon_action_labels`, sem alterar o código. |
| `Support\I18n` | SRP · *Protected Variations* | Resolve o idioma (config `locale`, idioma da aplicação, idioma base de variações regionais, `fallback_locale`) e traduz chaves do pacote. Os componentes não conhecem o idioma; pedem a chave. |
| `BaseFieldComponent::ariaAttributes()` + partial `field.partials.error` | *Information Expert* · DRY | A classe sabe se o campo tem erro e qual é o `id` da mensagem; a view só imprime os atributos. Um único bloco de erro para todos os campos. |
| `Components\Modal\Modal::sizeClassFor()` / `bootstrapOption()` | *Information Expert* · DRY | Regras de tamanho e backdrop do modal, usadas pela classe e pelas views. |

---

## Fluxo da obrigatoriedade (`required`)

```mermaid
flowchart TD
    A["Campo x-field.*"] --> B{":required informado?"}
    B -- sim --> Z["Usa o valor explícito"]
    B -- não --> C["RequiredFieldResolver"]
    C --> D["Fonte 1: ValidationRulesSource"]
    D -- "true / false" --> Y["Decide"]
    D -- "sem regra" --> E["Fonte 2: DatabaseSchemaSource"]
    E -- "true / false" --> Y
    E -- "sem informação" --> F["false"]
```

O formulário e o Model usados vêm de `:form` / `:model` ou, se omitidos, do `FormContext` (preenchido por `<x-window.crud>`).

### Adicionando uma fonte de `required`

1. Implemente a interface:

```php
use Illuminate\Database\Eloquent\Model;
use Softtan\BladeEssentials\Support\Forms\Required\RequiredSource;

final class AtributoRequiredSource implements RequiredSource
{
    public function isRequired(string $field, mixed $form, ?Model $model): ?bool
    {
        // true = obrigatório, false = opcional, null = sem opinião (passa para a próxima fonte)
        return null;
    }
}
```

2. Inclua a classe na ordem desejada em `config/blade-essentials.php`:

```php
'required' => [
    'sources' => [
        \App\Forms\AtributoRequiredSource::class,
        \Softtan\BladeEssentials\Support\Forms\Required\ValidationRulesSource::class,
        \Softtan\BladeEssentials\Support\Forms\Required\DatabaseSchemaSource::class,
    ],
],
```

As fontes são resolvidas pelo container, então podem receber dependências no construtor.

---

## Entrega dos scripts

```mermaid
sequenceDiagram
    participant V as View do componente
    participant R as ScriptRegistry
    participant N as Navegador
    participant C as ScriptController
    V->>R: @essentialsScript('maps')
    R-->>V: script com nonce e src .../maps.js?v=hash
    N->>C: GET /blade-essentials/js/maps.js?v=hash
    C-->>N: 200 + Cache-Control immutable (1 ano) + ETag
    N->>C: revalidação com If-None-Match
    C-->>N: 304 Not Modified
```

- `@once` garante uma única tag por página, mesmo com vários campos do mesmo tipo.
- A versão é o hash do conteúdo, então uma atualização do pacote invalida o cache do navegador automaticamente.
- A rota fica fora do grupo `web`: não inicia sessão, não lê cookies e não grava cookies.
- Com `scripts.mode = 'published'`, os arquivos são servidos de `public/vendor/blade-essentials/js` diretamente pelo servidor web.
- Os textos de cada script vão no atributo `data-be-i18n` da própria tag (JSON de `lang/{idioma}/js.php`). O script lê com `document.currentScript` ao carregar e guarda em `window.BladeEssentials.i18n[nome]`; cada script tem um `t(chave, padrão, variáveis)`, com o texto em português como padrão.

### Usando os scripts em views próprias

```blade
@once
    @push('scripts')
        @essentialsScript('cep')
    @endpush
@endonce
```

Scripts que montam componentes expõem um `init` para conteúdo inserido depois do carregamento:

```js
window.BladeEssentials.maps.init(container);
window.BladeEssentials.markdown.init(container);
window.initDynamicSelects();
```

---

## Testes

| Comando | O que verifica |
| :--- | :--- |
| `composer test` | PHPUnit: componentes, serviços, rota de scripts, CSP, sanitização de URLs, acessibilidade e traduções (inclusive se os três idiomas têm as mesmas chaves). |
| `composer test:coverage` | Cobertura de linhas, com mínimo de 70% (`tests/tools/coverage-check.php`). |
| `composer mutation` | Teste de mutação (Infection) nas classes de obrigatoriedade, URLs e idioma; MSI mínimo de 70%. |
| `composer analyse` | PHPStan com Larastan (nível 5). |
| `composer format:check` | Estilo PSR-12 (Pint). |
| `npm test` | Comportamento dos scripts no jsdom: máscaras (dinheiro, telefone, CPF/CNPJ, CEP), select dependente, entrega de traduções, ARIA na validação e proteções contra XSS. |
| `npm run lint` | Sintaxe de todos os arquivos de `resources/js`. |

---

## Adicionando um idioma

1. Publique as traduções: `php artisan vendor:publish --tag=blade-essentials-lang`.
2. Copie `lang/vendor/blade-essentials/en` para a pasta do novo idioma (ex.: `fr`) e traduza os três arquivos.
3. Configure `'locale' => 'fr'` (ou `null` com a aplicação em francês). O `I18n` aceita idiomas com traduções publicadas, e chaves que faltarem usam o `fallback_locale`.

Para incluir o idioma no próprio pacote, acrescente os arquivos em `lang/`, o código em `I18n::SUPPORTED` e no mapa de códigos da classe; o teste `test_arquivos_de_idioma_tem_as_mesmas_chaves` confere se nenhuma chave ficou faltando.

Para só ajustar textos de um idioma existente, basta editar o arquivo publicado: as traduções da aplicação têm precedência.

