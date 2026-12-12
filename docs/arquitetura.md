# 🏛️ Arquitetura e Extensão

Este documento descreve como o pacote se organiza internamente e onde estendê-lo. É útil para quem vai manter o pacote ou adaptar um comportamento sem alterar o código dele.

---

## Visão geral

| Camada | Onde | Responsabilidade |
| :--- | :--- | :--- |
| Componentes | `src/Components/**` | Recebem os atributos da tag Blade e calculam o que a view exibe. |
| Views | `resources/views/components/**` | Marcação HTML. Lógica mínima, apenas para apresentação. |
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
| `Support\Icons\IconActionTranslator` | SRP · OCP | Rótulo em português da ação de um ícone (`bi-trash` → "Excluir"). O dicionário é ampliado por `icon_action_labels`, sem alterar o código. |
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
| `composer test` | PHPUnit: componentes, serviços, rota de scripts, CSP e sanitização de URLs. |
| `composer analyse` | PHPStan com Larastan (nível 5). |
| `composer format:check` | Estilo PSR-12 (Pint). |
| `npm test` | Comportamento dos scripts no jsdom: sanitização do markdown, escape do popup do mapa, placeholder do select. |
| `npm run lint` | Sintaxe de todos os arquivos de `resources/js`. |
