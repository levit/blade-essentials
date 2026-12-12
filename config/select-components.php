<?php

return [
    'default_icon_library' => env('SELECT_COMPONENTS_ICON_LIB', 'bootstrap'),
    'enable_interactive_email_suggestion' => true,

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
            'locale_pt' => 'https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/pt.js',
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
