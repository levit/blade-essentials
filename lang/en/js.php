<?php

declare(strict_types=1);

// Textos dos scripts do pacote (resources/js). {nome} é substituído no navegador.

return [
    'select' => [
        'placeholder' => 'Select an option',
        'loading' => 'Loading...',
    ],
    'select-checkbox' => [
        'placeholder' => 'Select...',
        'all_selected' => 'All selected',
        'count_selected' => '{count} selected',
    ],
    'tags' => [
        'remove' => 'Remove',
    ],
    'file' => [
        'selected' => 'Selected file:',
        'invalid_type' => 'File type not allowed.',
        'too_large' => 'File too large. Maximum size: {size} MB',
    ],
    'cpf-cnpj' => [
        'cpf_length' => 'The CPF must have 11 digits.',
        'cpf_invalid' => 'The CPF provided is invalid.',
        'cnpj_length' => 'The CNPJ must have 14 digits.',
        'cnpj_invalid' => 'The CNPJ provided is invalid.',
        'cpf_incomplete' => 'Incomplete CPF.',
        'incomplete' => 'Incomplete document',
    ],
    'cep' => [
        'not_found_database' => 'Notice: postal code not found in the database. You can fill in the address manually.',
        'not_found' => 'Notice: postal code not found. You can fill in the address manually.',
        'lookup_failed' => 'Notice: the postal code could not be looked up automatically. You can fill in the address manually.',
        'invalid' => 'Notice: invalid or incomplete postal code. You can fill in the address manually.',
    ],
    'email' => [
        'spaces' => 'The email cannot contain spaces.',
        'missing_at' => 'The email address must contain the \'@\' character.',
        'multiple_at' => 'The email must contain only one \'@\' character.',
        'missing_user' => 'Enter the user name before the \'@\'.',
        'missing_domain' => 'Enter the domain after the \'@\' (e.g. gmail.com).',
        'consecutive_dots' => 'The email cannot contain consecutive dots (..).',
        'domain_dot_edge' => 'The domain cannot start or end with a dot.',
        'domain_no_tld' => 'The domain must have an extension (e.g. .com or .co.uk).',
        'domain_typo' => 'The domain \'{domain}\' looks wrong. Did you mean \'{suggestion}\'?',
        'tld_typo' => 'The extension \'.{tld}\' is invalid. Did you mean \'.{suggestion}\'?',
        'tld_short' => 'The extension \'.{tld}\' is too short and invalid.',
    ],
    'maps' => [
        'title' => 'Location',
        'cep' => 'Postal code',
        'street' => 'Address',
        'district' => 'District',
        'city' => 'City',
        'located' => 'Located ({source})',
        'fixed_coordinates' => 'Fixed coordinates',
        'preset_position' => 'Preset position',
        'looking_up_cep' => 'Looking up postal code (BrasilAPI)...',
        'locating_street' => 'Locating street on the map...',
        'source_osm_cep' => 'OSM postal code',
        'source_osm_city' => 'OSM city',
        'not_found' => 'Location not found',
    ],
    'markdown' => [
        'insert_table' => 'Insert table',
        'math_block' => 'Block formula / Equation ($$ ... $$)',
        'math_fraction' => 'Fraction (\\frac{a}{b})',
        'math_sum' => 'Summation / Expression (\\sum)',
        'math_integral' => 'Definite integral (\\int_{a}^{b} f(x) dx)',
        'math_matrix' => 'Matrix (\\begin{pmatrix} ... \\end{pmatrix})',
        'math_inline' => 'Inline formula ($ ... $)',
    ],
    'datepicker' => [
        'locale' => [
            'weekdays' => [
                'shorthand' => ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
                'longhand' => ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
            ],
            'months' => [
                'shorthand' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                'longhand' => ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
            ],
            'firstDayOfWeek' => 0,
            'rangeSeparator' => ' to ',
            'time_24hr' => false,
        ],
    ],
];
