<?php

declare(strict_types=1);

// Textos dos scripts do pacote (resources/js). {nome} é substituído no navegador.

return [
    'select' => [
        'placeholder' => 'Seleccione una opción',
        'loading' => 'Cargando...',
    ],
    'select-checkbox' => [
        'placeholder' => 'Seleccione...',
        'all_selected' => 'Todos seleccionados',
        'count_selected' => '{count} seleccionados',
    ],
    'tags' => [
        'remove' => 'Quitar',
    ],
    'file' => [
        'selected' => 'Archivo seleccionado:',
        'invalid_type' => 'Tipo de archivo no permitido.',
        'too_large' => 'Archivo demasiado grande. Tamaño máximo: {size} MB',
    ],
    'cpf-cnpj' => [
        'cpf_length' => 'El CPF debe tener 11 dígitos.',
        'cpf_invalid' => 'El CPF informado no es válido.',
        'cnpj_length' => 'El CNPJ debe tener 14 dígitos.',
        'cnpj_invalid' => 'El CNPJ informado no es válido.',
        'cpf_incomplete' => 'CPF incompleto.',
        'incomplete' => 'Documento incompleto',
    ],
    'cep' => [
        'not_found_database' => 'Aviso: código postal no encontrado en la base de datos. Puede completar la dirección manualmente.',
        'not_found' => 'Aviso: código postal no localizado. Puede completar la dirección manualmente.',
        'lookup_failed' => 'Aviso: no fue posible consultar el código postal automáticamente. Puede completar la dirección manualmente.',
        'invalid' => 'Aviso: código postal no válido o incompleto. Puede completar la dirección manualmente.',
    ],
    'email' => [
        'spaces' => 'El correo electrónico no puede contener espacios.',
        'missing_at' => 'La dirección de correo electrónico debe contener el carácter \'@\'.',
        'multiple_at' => 'El correo electrónico debe contener solo un carácter \'@\'.',
        'missing_user' => 'Introduzca el nombre de usuario antes de la \'@\'.',
        'missing_domain' => 'Introduzca el dominio después de la \'@\' (ej.: gmail.com).',
        'consecutive_dots' => 'El correo electrónico no puede contener puntos consecutivos (..).',
        'domain_dot_edge' => 'El dominio no puede comenzar ni terminar con un punto.',
        'domain_no_tld' => 'El dominio debe tener una extensión (ej.: .com o .es).',
        'domain_typo' => 'El dominio \'{domain}\' parece incorrecto. ¿Quiso decir \'{suggestion}\'?',
        'tld_typo' => 'La extensión \'.{tld}\' no es válida. ¿Quiso decir \'.{suggestion}\'?',
        'tld_short' => 'La extensión \'.{tld}\' es demasiado corta y no es válida.',
    ],
    'maps' => [
        'title' => 'Ubicación',
        'cep' => 'Código postal',
        'street' => 'Dirección',
        'district' => 'Barrio',
        'city' => 'Ciudad',
        'located' => 'Ubicado ({source})',
        'fixed_coordinates' => 'Coordenadas fijas',
        'preset_position' => 'Posición predefinida',
        'looking_up_cep' => 'Consultando código postal (BrasilAPI)...',
        'locating_street' => 'Ubicando la calle en el mapa...',
        'source_osm_cep' => 'OSM código postal',
        'source_osm_city' => 'OSM ciudad',
        'not_found' => 'Ubicación no encontrada',
    ],
    'markdown' => [
        'insert_table' => 'Insertar tabla',
        'math_block' => 'Fórmula en bloque / Ecuación ($$ ... $$)',
        'math_fraction' => 'Fracción (\\frac{a}{b})',
        'math_sum' => 'Sumatoria / Expresión (\\sum)',
        'math_integral' => 'Integral definida (\\int_{a}^{b} f(x) dx)',
        'math_matrix' => 'Matriz (\\begin{pmatrix} ... \\end{pmatrix})',
        'math_inline' => 'Fórmula en línea ($ ... $)',
    ],
    'datepicker' => [
        'locale' => [
            'weekdays' => [
                'shorthand' => ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'],
                'longhand' => ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],
            ],
            'months' => [
                'shorthand' => ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
                'longhand' => ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
            ],
            'firstDayOfWeek' => 1,
            'rangeSeparator' => ' a ',
            'time_24hr' => true,
        ],
    ],
];
