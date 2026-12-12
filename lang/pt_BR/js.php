<?php

declare(strict_types=1);

// Textos dos scripts do pacote (resources/js). {nome} é substituído no navegador.

return [
    'select' => [
        'placeholder' => 'Selecione uma opção',
        'loading' => 'Carregando...',
    ],
    'select-checkbox' => [
        'placeholder' => 'Selecione...',
        'all_selected' => 'Todos selecionados',
        'count_selected' => '{count} selecionados',
    ],
    'tags' => [
        'remove' => 'Remover',
    ],
    'file' => [
        'selected' => 'Arquivo selecionado:',
        'invalid_type' => 'Tipo de arquivo não permitido.',
        'too_large' => 'Arquivo muito grande. Tamanho máximo: {size} MB',
    ],
    'cpf-cnpj' => [
        'cpf_length' => 'O CPF deve conter 11 dígitos.',
        'cpf_invalid' => 'O CPF informado é inválido.',
        'cnpj_length' => 'O CNPJ deve conter 14 dígitos.',
        'cnpj_invalid' => 'O CNPJ informado é inválido.',
        'cpf_incomplete' => 'CPF incompleto.',
        'incomplete' => 'Documento incompleto',
    ],
    'cep' => [
        'not_found_database' => 'Aviso: CEP não encontrado na base de dados. Você pode preencher o endereço manualmente.',
        'not_found' => 'Aviso: CEP não localizado. Você pode preencher o endereço manualmente.',
        'lookup_failed' => 'Aviso: Não foi possível consultar o CEP automaticamente. Você pode preencher o endereço manualmente.',
        'invalid' => 'Aviso: CEP inválido ou incompleto. Você pode preencher o endereço manualmente.',
    ],
    'email' => [
        'spaces' => 'O e-mail não pode conter espaços.',
        'missing_at' => 'O endereço de e-mail deve conter o caractere \'@\'.',
        'multiple_at' => 'O e-mail deve conter apenas um caractere \'@\'.',
        'missing_user' => 'Informe o nome de usuário antes do \'@\'.',
        'missing_domain' => 'Informe o domínio após o \'@\' (ex: gmail.com).',
        'consecutive_dots' => 'O e-mail não pode conter pontos consecutivos (..).',
        'domain_dot_edge' => 'O domínio não pode iniciar ou terminar com ponto.',
        'domain_no_tld' => 'O domínio deve possuir uma extensão (ex: .com ou .com.br).',
        'domain_typo' => 'O domínio \'{domain}\' parece incorreto. Você quis dizer \'{suggestion}\' ?',
        'tld_typo' => 'A extensão \'.{tld}\' é inválida. Você quis dizer \'.{suggestion}\' ?',
        'tld_short' => 'A extensão \'.{tld}\' é muito curta e inválida.',
    ],
    'maps' => [
        'title' => 'Localização',
        'cep' => 'CEP',
        'street' => 'Endereço',
        'district' => 'Bairro',
        'city' => 'Cidade',
        'located' => 'Localizado ({source})',
        'fixed_coordinates' => 'Coordenadas Fixas',
        'preset_position' => 'Posição pré-definida',
        'looking_up_cep' => 'Consultando CEP (BrasilAPI)...',
        'locating_street' => 'Localizando rua no mapa...',
        'source_osm_cep' => 'OSM CEP',
        'source_osm_city' => 'OSM Cidade',
        'not_found' => 'Localização não encontrada',
    ],
    'markdown' => [
        'insert_table' => 'Inserir Tabela',
        'math_block' => 'Fórmula em Bloco / Equação ($$ ... $$)',
        'math_fraction' => 'Fração Matemática (\\frac{a}{b})',
        'math_sum' => 'Somatório / Expressão (\\sum)',
        'math_integral' => 'Integral Definida (\\int_{a}^{b} f(x) dx)',
        'math_matrix' => 'Matriz (\\begin{pmatrix} ... \\end{pmatrix})',
        'math_inline' => 'Fórmula em Linha ($ ... $)',
    ],
    'datepicker' => [
        'locale' => [
            'weekdays' => [
                'shorthand' => ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'],
                'longhand' => ['Domingo', 'Segunda-feira', 'Terça-feira', 'Quarta-feira', 'Quinta-feira', 'Sexta-feira', 'Sábado'],
            ],
            'months' => [
                'shorthand' => ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'],
                'longhand' => ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'],
            ],
            'firstDayOfWeek' => 0,
            'rangeSeparator' => ' até ',
            'time_24hr' => true,
        ],
    ],
];
