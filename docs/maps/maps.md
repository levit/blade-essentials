# 🗺️ Mapas e Geolocalização (`<x-maps>`)

O componente `<x-maps>` oferece um mapa geográfico interativo integrado com **Leaflet** e **OpenStreetMap**. É ideal para cadastro de endereços, visualização de coordenadas, geocodificação direta e sincronização bidirecional com campos de formulário.

---

## `<x-maps>`

### Atributos

| Atributo | Tipo | Padrão | Descrição |
| :--- | :--- | :--- | :--- |
| `height` | `string` | `'360px'` | Altura do elemento visual do mapa. |
| `width` | `string` | `'100%'` | Largura do mapa. |
| `latitude` | `float\|int\|string\|null` | `null` | Coordenada inicial de latitude. |
| `longitude` | `float\|int\|string\|null` | `null` | Coordenada inicial de longitude. |
| `zoom` | `int` | `25` | Nível de zoom inicial do mapa. |
| `cep` | `string\|null` | `null` | CEP inicial para geocodificação automática. |
| `logradouro` | `string\|null` | `null` | Rua/Avenida para busca de localização. |
| `bairro` | `string\|null` | `null` | Bairro para busca. |
| `cidade` | `string\|null` | `null` | Cidade para busca. |
| `uf` | `string\|null` | `null` | Estado (UF). |
| `titulo` | `string` | `'Localização'` | Título do marcador no mapa. |
| `locked` | `bool` | `false` | Se `true`, bloqueia arraste, zoom e teclado no mapa (modo somente leitura). |
| `showToolbar` | `bool` | `true` | Exibe barra superior com botão de centralizar e status de endereço. |
| `showExternalLink` | `bool` | `true` | Exibe link direto para abrir no OpenStreetMap externo. |
| `syncFields` | `array` | `[]` | Seletores de campos do formulário cujo valor atualiza o endereço e relocaliza o mapa ao mudar. Chaves: `cep`, `logradouro`, `bairro`, `estado_uf`, `cidade` (ou `cidade_id`, usando o texto da opção selecionada). |

---

## 🛠️ Exemplos Práticos

### 1. Mapa de Visualização Simples com Coordenadas

```blade
<x-maps
    latitude="-23.550520"
    longitude="-46.633308"
    titulo="Marco Zero de São Paulo"
    height="300px"
    :locked="true"
/>
```

### 2. Mapa Interativo com Sincronização em Formulário de Cadastro

```blade
<div class="row">
    <div class="col-md-6">
        <x-field.cep id="cep_id" nameField="cep" label="CEP" />
        <x-field.input id="logradouro_id" nameField="logradouro" label="Logradouro" class="mt-2" />
        <x-field.select id="uf_id" nameField="uf" label="UF" :options="$ufs" class="mt-2" />
        <x-field.select id="cidade_id" nameField="cidade_id" label="Cidade" :options="$cidades" class="mt-2" />
    </div>

    <div class="col-md-6">
        {{-- Ao alterar CEP, rua ou cidade, o mapa se relocaliza --}}
        <x-maps
            height="320px"
            :syncFields="[
                'cep' => '#cep_id',
                'logradouro' => '#logradouro_id',
                'cidade_id' => '#cidade_id',
                'estado_uf' => '#uf_id',
            ]"
        />
    </div>
</div>
```

---

## 🧩 Integração via JavaScript

O comportamento fica em `resources/js/maps.js`, carregado uma vez por página. Cada mapa recebe a configuração no atributo `data-be-maps` (JSON gerado pelo componente); o script não depende de código inline.

| API | Descrição |
| :--- | :--- |
| `window.recarregarMapa_<id>(dados?)` | Relocaliza o mapa; `dados` (opcional) mescla campos de endereço (`{cep, logradouro, bairro, cidade, uf, titulo}`). |
| `window.toggleTravaMapa_<id>()` | Alterna a trava de interação e devolve o novo estado. |
| `window.isMapaTravado_<id>()` | Indica se o mapa está travado. |
| `window.mapInstance_<id>` | Instância do `L.Map` (disponível depois que o mapa é criado). |
| Evento `mapaCoordenadasAtualizadas_<id>` | Disparado em `window` a cada localização, com `detail = {lat, lng, zoom, fonte, infoTexto}`. |
| `window.BladeEssentials.maps.init(elemento?)` | Inicializa mapas inseridos depois do carregamento (ex.: HTML de modal via AJAX). |

O `<id>` é o `id` do componente (padrão `maps_<name>_id`). Os textos de endereço exibidos no popup são escapados, então dados vindos do banco ou digitados pelo usuário não são interpretados como HTML.

O servidor de tiles e as imagens do marcador são configuráveis em `assets.leaflet.tiles` e `assets.leaflet.images`.

