<?php

return [
    'default_icon_library' => env('BLADE_ESSENTIALS_ICON_LIB', 'bootstrap'),
    'enable_interactive_email_suggestion' => true,

    /*
    |--------------------------------------------------------------------------
    | Idioma dos textos dos componentes
    |--------------------------------------------------------------------------
    |
    | Idiomas incluídos: 'pt_BR', 'en' e 'es'. Variações regionais usam o
    | idioma base (ex.: 'es_AR' → 'es', 'en_US' → 'en', 'pt' → 'pt_BR').
    | null: segue o idioma da aplicação (config('app.locale') / App::setLocale).
    |
    | fallback_locale: idioma usado quando o pedido não tem tradução no pacote.
    |
    | Para ajustar textos, publique as traduções e edite em lang/vendor/blade-essentials:
    |   php artisan vendor:publish --tag=blade-essentials-lang
    |
    */
    'locale' => env('BLADE_ESSENTIALS_LOCALE', 'pt_BR'),
    'fallback_locale' => 'pt_BR',

    /*
    |--------------------------------------------------------------------------
    | Rótulos de ações por ícone
    |--------------------------------------------------------------------------
    |
    | Tooltip/texto acessível padrão de botões e ícones sem rótulo explícito.
    | Amplia ou substitui o dicionário do pacote (nome do ícone, sem prefixo,
    | em minúsculas => rótulo). Ex.: 'cloud-upload' => 'Importar'.
    |
    */
    'icon_action_labels' => [],

    /*
    |--------------------------------------------------------------------------
    | Layout das telas CRUD (<x-window.crud>)
    |--------------------------------------------------------------------------
    |
    | View estendida pelo componente window.crud. Quando a view não existe na
    | aplicação, o pacote usa o layout mínimo 'blade-essentials::layouts.app'.
    |
    */
    'layout' => 'layouts.app',

    /*
    |--------------------------------------------------------------------------
    | Scripts do pacote (resources/js)
    |--------------------------------------------------------------------------
    |
    | mode 'route': o pacote entrega os arquivos por uma rota própria, fora do
    | grupo 'web' (sem sessão), com cache imutável e versão pelo hash do conteúdo.
    | Não exige publicar nada.
    | mode 'published': servidos de public/vendor/blade-essentials/js pelo
    | servidor web. Publique (e republique a cada atualização do pacote) com:
    |   php artisan vendor:publish --tag=blade-essentials-assets --force
    |
    */
    'scripts' => [
        'mode' => env('BLADE_ESSENTIALS_SCRIPTS_MODE', 'route'),
        'route_prefix' => 'blade-essentials/js',
        'middleware' => [],
    ],

    /*
    |--------------------------------------------------------------------------
    | Inferência de campos obrigatórios (required)
    |--------------------------------------------------------------------------
    |
    | sources: fontes consultadas em ordem quando a view não informa :required.
    | A primeira com resposta decide. Para outra fonte, implemente
    | Softtan\BladeEssentials\Support\Forms\Required\RequiredSource.
    | ignored_columns: colunas técnicas que nunca são inferidas como obrigatórias
    | pelo schema do banco.
    |
    */
    'required' => [
        'sources' => [
            \Softtan\BladeEssentials\Support\Forms\Required\ValidationRulesSource::class,
            \Softtan\BladeEssentials\Support\Forms\Required\DatabaseSchemaSource::class,
        ],
        'ignored_columns' => [
            'id',
            'uuid',
            'instituicao_id',
            'created_at',
            'updated_at',
            'deleted_at',
            'remember_token',
            'email_verified_at',
            'created_by',
            'updated_by',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Segurança
    |--------------------------------------------------------------------------
    |
    | allowed_url_schemes: esquemas aceitos em href de <x-misc.link> e
    | <x-field.button>. Qualquer outro (javascript:, data:, vbscript:...) vira '#'.
    | URLs relativas e âncoras são sempre aceitas.
    |
    */
    'security' => [
        'allowed_url_schemes' => ['http', 'https', 'mailto', 'tel', 'sms'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Formulários (<x-form.actions>)
    |--------------------------------------------------------------------------
    |
    | button_route_resolver: classe que decide a URL de cada botão. A padrão usa
    | rotas nomeadas "{baseRoute}.{action}". Para outra convenção, implemente
    | Softtan\BladeEssentials\Support\Forms\ButtonRouteResolver.
    | list_filters_session_key: chave da sessão com os filtros da listagem, usada
    | pelo botão "list" para voltar à lista filtrada. "{route}" vira a rota base
    | (com "-" trocado por "_"). null desliga.
    |
    */
    'form' => [
        'button_route_resolver' => \Softtan\BladeEssentials\Support\Forms\ConventionButtonRouteResolver::class,
        'list_filters_session_key' => '{route}_filtros',
    ],

    /*
    |--------------------------------------------------------------------------
    | Documentação no projeto
    |--------------------------------------------------------------------------
    |
    | php artisan blade-essentials:install copia README, CHANGELOG, UPGRADE e o
    | manual de uso para esta pasta (relativa à raiz do projeto) e registra no
    | composer.json a atualização a cada composer install/update.
    |
    */
    'docs' => [
        'path' => 'docs/blade-essentials',
    ],

    /*
    |--------------------------------------------------------------------------
    | Falhas toleradas
    |--------------------------------------------------------------------------
    |
    | Algumas falhas não interrompem a renderização: banco indisponível na
    | inferência de "required", FormRequest cujo rules() depende da rota, store
    | de cache fora do ar, resolução do nonce do CSP. O componente segue com o
    | valor padrão. Com esta opção ativa, cada falha também vai para o report()
    | da aplicação (log, Sentry...). null = segue o APP_DEBUG.
    |
    */
    'report_tolerated_errors' => env('BLADE_ESSENTIALS_REPORT_ERRORS'),

    /*
    |--------------------------------------------------------------------------
    | Content Security Policy (nonce)
    |--------------------------------------------------------------------------
    |
    | Os componentes que emitem <script>/<style> aplicam o nonce do CSP da
    | requisição. A resolução tenta, nesta ordem: a variável compartilhada com
    | o Blade (view_share_key), o atributo da requisição (request_attribute),
    | o binding do container (container_binding) e, por fim, Vite::cspNonce().
    |
    */
    'csp' => [
        'view_share_key' => 'cspNonce',
        'request_attribute' => 'csp_nonce',
        'container_binding' => 'csp-nonce',
    ],

    /*
    |--------------------------------------------------------------------------
    | Assets de terceiros
    |--------------------------------------------------------------------------
    |
    | URLs das bibliotecas carregadas pelos componentes. Aceita URL absoluta
    | (CDN) ou caminho relativo, resolvido com asset() (ex.: 'vendor/flatpickr/
    | flatpickr.min.css' para servir arquivos internalizados em public/).
    | Cada entrada pode ser uma string ou ['url' => ..., 'integrity' => ...].
    | null ou '' desativa a carga (útil quando o layout já importa o asset).
    |
    */
    'assets' => [
        'flatpickr' => [
            'css' => 'https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css',
            'js' => 'https://cdn.jsdelivr.net/npm/flatpickr',
        ],

        'leaflet' => [
            'css' => [
                'url' => 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css',
                'integrity' => 'sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=',
            ],
            'js' => [
                'url' => 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js',
                'integrity' => 'sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=',
            ],
            // Pasta com marker-icon.png, marker-icon-2x.png e marker-shadow.png.
            'images' => 'https://unpkg.com/leaflet@1.9.4/dist/images',
            // Servidor de tiles ({z}/{x}/{y}). Respeite a política de uso do provedor.
            'tiles' => 'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
        ],

        'simple_datatables' => [
            'css' => 'https://cdn.jsdelivr.net/npm/simple-datatables@10/dist/style.min.css',
            'js' => 'https://cdn.jsdelivr.net/npm/simple-datatables@10',
        ],

        'easymde' => [
            'css' => [
                'url' => 'https://cdn.jsdelivr.net/npm/easymde/dist/easymde.min.css',
                'integrity' => 'sha384-ZoLYv3S+AsZX+zhbN1D1+WPpc8f+DmLfxfgw+qn0Nq8wJPOYQQXEW5ZrRhcGozlG',
            ],
            'js' => [
                'url' => 'https://cdn.jsdelivr.net/npm/easymde/dist/easymde.min.js',
                'integrity' => 'sha384-mTM6vzy+/UiHrMBClNGViM9qEv0/26iCGqpJKhSzdnjrxbKjO3vkT62ujXQ8B5iv',
            ],
            // Folhas de ícones usadas pela toolbar do EasyMDE.
            'icon_css' => [
                [
                    'url' => 'https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css',
                    'integrity' => 'sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN',
                ],
                [
                    'url' => 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
                    'integrity' => 'sha384-t1nt8BQoYMLFN5p42tRAtuAAFQaCQODekUVeKKZrEnEyp4H2R0RHFz0KWpmj7i8g',
                ],
            ],
        ],

        // Sanitiza o HTML do preview do <x-field.markdown>. Com null, o componente usa
        // um filtro interno mais simples; mantenha o DOMPurify sempre que possível.
        'dompurify' => [
            'js' => [
                'url' => 'https://cdn.jsdelivr.net/npm/dompurify@3.5.1/dist/purify.min.js',
                'integrity' => 'sha384-0wW2WsM7JTc/TTsxe+kNSzU+dvZH64ADzDeTAofsegjyZ0zHFqR13c2PNlRYidAV',
            ],
        ],

        'katex' => [
            'css' => [
                'url' => 'https://cdn.jsdelivr.net/npm/katex@0.16.11/dist/katex.min.css',
                'integrity' => 'sha384-nB0miv6/jRmo5UMMR1wu3Gz6NLsoTkbqJghGIsx//Rlm+ZU03BU6SQNC66uf4l5+',
            ],
            'js' => [
                'url' => 'https://cdn.jsdelivr.net/npm/katex@0.16.11/dist/katex.min.js',
                'integrity' => 'sha384-7zkQWkzuo3B5mTepMUcHkMB5jZaolc2xDwL6VFqjFALcbeS9Ggm/Yr2r3Dy4lfFg',
            ],
            'auto_render' => [
                'url' => 'https://cdn.jsdelivr.net/npm/katex@0.16.11/dist/contrib/auto-render.min.js',
                'integrity' => 'sha384-43gviWU0YVjaDtb/GhzOouOXtZMP/7XUzwPTstBeZFe/+rCMvRwr4yROQP43s0Xk',
            ],
        ],

        /*
        | Sobrescreve os assets das bibliotecas de ícones (IconeEnum), indexado
        | pelo value do enum. Chave ausente usa o padrão do enum (com SRI);
        | null ou '' desativa a carga. Ex.: 'feather' => ['js' => null] quando
        | o layout já importa o feather.
        */
        'icons' => [
            // 'feather' => ['js' => null],
            // 'bootstrap' => ['css' => null],
            // 'fontawesome' => ['css' => null, 'js' => 'vendor/font-awesome/js/all.min.js'],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Datatable
    |--------------------------------------------------------------------------
    |
    | filters_toggle_script: emite o script inline que alterna o painel de
    | filtros. Desative quando a aplicação já tem um controlador global do
    | toggle; com os dois handlers o painel abre e fecha no mesmo clique.
    |
    */
    'datatable' => [
        'filters_toggle_script' => true,
    ],
];
