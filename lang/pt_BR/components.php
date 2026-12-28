<?php

declare(strict_types=1);

// Textos dos componentes Blade.

return [
    'common' => [
        'close' => 'Fechar',
        'remove' => 'Remover',
    ],
    'select' => [
        'placeholder' => 'Selecione uma opção',
        'empty' => 'Nenhum item disponível',
    ],
    'select_checkbox' => [
        'placeholder' => 'Selecione as opções',
        'all_selected' => 'Todos selecionados',
        'select_all' => 'Selecionar Todos',
        'clear' => 'Limpar',
        'search' => 'Buscar opção...',
    ],
    'email' => [
        'label' => 'E-mail',
        'placeholder' => 'exemplo@dominio.com',
        'invalid' => 'Por favor, informe um endereço de e-mail válido.',
        'required' => 'O endereço de e-mail é obrigatório.',
        'suggestion' => 'Você quis dizer',
        'suggestion_end' => '?',
        'fix' => 'Corrigir',
    ],
    'cpf_cnpj' => [
        'placeholder' => 'CPF ou CNPJ',
    ],
    'ip' => [
        'label' => 'Endereço IP de Origem',
        'empty' => 'N/A',
        'empty_title' => 'Endereço IP não informado',
        'local' => 'Endereço Local / Servidor (:ip)',
        'private' => 'IP de Rede Privada / Local (:ip)',
        'private_details' => 'IP de Rede Privada / Local (:ip) - Consultar detalhes no ipinfo.io',
        'public' => 'IP Público (:ip) - Consultar geolocalização no ipinfo.io',
        'public_lookup' => 'Consultar geolocalização do IP :ip (ipinfo.io)',
        'server' => 'Servidor',
        'server_title' => 'Origem Local (Servidor)',
        'geo_link' => 'Consultar geolocalização no ipinfo.io',
    ],
    'user_agent' => [
        'label' => 'Navegador / Cliente (User-Agent)',
        'os' => 'Sistema Operacional: :name',
        'browser' => 'Navegador / Cliente: :name',
        'os_short' => 'SO: :name',
        'browser_short' => 'Navegador: :name',
        'unknown' => 'Desconhecido',
        'web_browser' => 'Navegador Web',
    ],
    'tags' => [
        'placeholder' => 'Digite uma palavra-chave e tecle vírgula (,) ou ponto e vírgula (;)...',
        'help' => 'Digite e pressione vírgula (,) ou ponto e vírgula (;) para separar as palavras-chave.',
        'empty' => 'Nenhuma palavra-chave informada.',
    ],
    'markdown' => [
        'placeholder' => 'Digite o texto em markdown ou insira fórmulas matemáticas...',
        'math_badge_title' => 'Fórmulas matemáticas com KaTeX / LaTeX',
    ],
    'file' => [
        'button' => 'Selecionar arquivo',
        'remove' => 'Remover arquivo',
        'max_size' => 'Tamanho máximo: :size MB',
    ],
    'image' => [
        'title' => 'Visualização da Imagem',
        'empty' => 'Nenhuma imagem carregada',
    ],
    'datepicker' => [
        'open' => 'Abrir calendário',
    ],
    'maps' => [
        'title' => 'Localização',
        'loading' => 'Carregando mapa...',
        'waiting' => 'Aguardando localização...',
        'reload' => 'Atualizar',
        'reload_tooltip' => 'Recarregar localização no mapa',
        'fullscreen' => 'Ver em tela cheia no OpenStreetMap',
    ],
    'datatable' => [
        'empty' => 'Nenhum registro encontrado.',
        'view' => 'Visualizar',
        'edit' => 'Editar',
        'delete' => 'Excluir',
        'pagination' => 'Mostrando :first até :last de :total registros',
        'pagination_simple' => 'Mostrando :first até :last registros',
        'labels' => [
            'placeholder' => 'Pesquisar...',
            'perPage' => 'registros por página',
            'noRows' => 'Nenhum registro encontrado',
            'info' => 'Mostrando {start} até {end} de {rows} registros',
            'searchTitle' => 'Pesquisar registros',
            'pageTitle' => 'Página {page}',
            'noResults' => 'Nenhum resultado encontrado em sua pesquisa',
            'sortBy' => 'Ordenar por',
            'sortAsc' => 'Ordem crescente',
            'sortDesc' => 'Ordem decrescente',
        ],
        'filters' => [
            'search' => 'Buscar por texto',
            'status' => 'Status',
            'all_status' => 'Todos os Status',
            'date_from' => 'Data Início',
            'date_to' => 'Data Fim',
            'filter' => 'Filtrar',
            'filter_tooltip' => 'Aplicar filtros',
            'clear' => 'Limpar',
            'clear_tooltip' => 'Limpar filtros',
        ],
    ],
    'box' => [
        'toggle' => 'Minimizar / Expandir',
    ],
    'messages' => [
        'errors_title' => 'Por favor, corrija os seguintes erros:',
    ],
    'form' => [
        'actions' => 'Opções',
    ],
    'dialog' => [
        'alert_title' => 'Aviso',
        'confirm_title' => 'Confirmação',
        'prompt_title' => 'Informe',
        'ok' => 'OK',
        'cancel' => 'Cancelar',
    ],
];
