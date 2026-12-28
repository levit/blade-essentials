<?php

declare(strict_types=1);

// Textos dos componentes Blade.

return [
    'common' => [
        'close' => 'Close',
        'remove' => 'Remove',
    ],
    'select' => [
        'placeholder' => 'Select an option',
        'empty' => 'No items available',
    ],
    'select_checkbox' => [
        'placeholder' => 'Select the options',
        'all_selected' => 'All selected',
        'select_all' => 'Select all',
        'clear' => 'Clear',
        'search' => 'Search option...',
    ],
    'email' => [
        'label' => 'Email',
        'placeholder' => 'example@domain.com',
        'invalid' => 'Please enter a valid email address.',
        'required' => 'The email address is required.',
        'suggestion' => 'Did you mean',
        'suggestion_end' => '?',
        'fix' => 'Fix',
    ],
    'cpf_cnpj' => [
        'placeholder' => 'CPF or CNPJ',
    ],
    'ip' => [
        'label' => 'Source IP address',
        'empty' => 'N/A',
        'empty_title' => 'IP address not provided',
        'local' => 'Local address / Server (:ip)',
        'private' => 'Private / local network IP (:ip)',
        'private_details' => 'Private / local network IP (:ip) - See details on ipinfo.io',
        'public' => 'Public IP (:ip) - See geolocation on ipinfo.io',
        'public_lookup' => 'See geolocation of IP :ip (ipinfo.io)',
        'server' => 'Server',
        'server_title' => 'Local origin (Server)',
        'geo_link' => 'See geolocation on ipinfo.io',
    ],
    'user_agent' => [
        'label' => 'Browser / Client (User-Agent)',
        'os' => 'Operating system: :name',
        'browser' => 'Browser / Client: :name',
        'os_short' => 'OS: :name',
        'browser_short' => 'Browser: :name',
        'unknown' => 'Unknown',
        'web_browser' => 'Web browser',
    ],
    'tags' => [
        'placeholder' => 'Type a keyword and press comma (,) or semicolon (;)...',
        'help' => 'Type and press comma (,) or semicolon (;) to separate the keywords.',
        'empty' => 'No keywords provided.',
    ],
    'markdown' => [
        'placeholder' => 'Type markdown text or insert math formulas...',
        'math_badge_title' => 'Math formulas with KaTeX / LaTeX',
    ],
    'file' => [
        'button' => 'Select file',
        'remove' => 'Remove file',
        'max_size' => 'Maximum size: :size MB',
    ],
    'image' => [
        'title' => 'Image preview',
        'empty' => 'No image loaded',
    ],
    'datepicker' => [
        'open' => 'Open calendar',
    ],
    'maps' => [
        'title' => 'Location',
        'loading' => 'Loading map...',
        'waiting' => 'Waiting for location...',
        'reload' => 'Refresh',
        'reload_tooltip' => 'Reload location on the map',
        'fullscreen' => 'View full screen on OpenStreetMap',
    ],
    'datatable' => [
        'empty' => 'No records found.',
        'view' => 'View',
        'edit' => 'Edit',
        'delete' => 'Delete',
        'pagination' => 'Showing :first to :last of :total records',
        'pagination_simple' => 'Showing records :first to :last',
        'labels' => [
            'placeholder' => 'Search...',
            'perPage' => 'records per page',
            'noRows' => 'No records found',
            'info' => 'Showing {start} to {end} of {rows} records',
            'searchTitle' => 'Search records',
            'pageTitle' => 'Page {page}',
            'noResults' => 'No results match your search',
            'sortBy' => 'Sort by',
            'sortAsc' => 'Ascending order',
            'sortDesc' => 'Descending order',
        ],
        'filters' => [
            'search' => 'Search by text',
            'status' => 'Status',
            'all_status' => 'All statuses',
            'date_from' => 'Start date',
            'date_to' => 'End date',
            'filter' => 'Filter',
            'filter_tooltip' => 'Apply filters',
            'clear' => 'Clear',
            'clear_tooltip' => 'Clear filters',
        ],
    ],
    'box' => [
        'toggle' => 'Collapse / Expand',
    ],
    'messages' => [
        'errors_title' => 'Please fix the following errors:',
    ],
    'form' => [
        'actions' => 'Options',
    ],
    'dialog' => [
        'alert_title' => 'Notice',
        'confirm_title' => 'Confirmation',
        'prompt_title' => 'Fill in',
        'ok' => 'OK',
        'cancel' => 'Cancel',
    ],
];
