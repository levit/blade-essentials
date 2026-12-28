<?php

declare(strict_types=1);

// Textos dos componentes Blade.

return [
    'common' => [
        'close' => 'Cerrar',
        'remove' => 'Quitar',
    ],
    'select' => [
        'placeholder' => 'Seleccione una opción',
        'empty' => 'No hay elementos disponibles',
    ],
    'select_checkbox' => [
        'placeholder' => 'Seleccione las opciones',
        'all_selected' => 'Todos seleccionados',
        'select_all' => 'Seleccionar todos',
        'clear' => 'Limpiar',
        'search' => 'Buscar opción...',
    ],
    'email' => [
        'label' => 'Correo electrónico',
        'placeholder' => 'ejemplo@dominio.com',
        'invalid' => 'Por favor, introduzca una dirección de correo electrónico válida.',
        'required' => 'La dirección de correo electrónico es obligatoria.',
        'suggestion' => '¿Quiso decir',
        'suggestion_end' => '?',
        'fix' => 'Corregir',
    ],
    'cpf_cnpj' => [
        'placeholder' => 'CPF o CNPJ',
    ],
    'ip' => [
        'label' => 'Dirección IP de origen',
        'empty' => 'N/D',
        'empty_title' => 'Dirección IP no informada',
        'local' => 'Dirección local / Servidor (:ip)',
        'private' => 'IP de red privada / local (:ip)',
        'private_details' => 'IP de red privada / local (:ip) - Consultar detalles en ipinfo.io',
        'public' => 'IP pública (:ip) - Consultar geolocalización en ipinfo.io',
        'public_lookup' => 'Consultar geolocalización de la IP :ip (ipinfo.io)',
        'server' => 'Servidor',
        'server_title' => 'Origen local (Servidor)',
        'geo_link' => 'Consultar geolocalización en ipinfo.io',
    ],
    'user_agent' => [
        'label' => 'Navegador / Cliente (User-Agent)',
        'os' => 'Sistema operativo: :name',
        'browser' => 'Navegador / Cliente: :name',
        'os_short' => 'SO: :name',
        'browser_short' => 'Navegador: :name',
        'unknown' => 'Desconocido',
        'web_browser' => 'Navegador web',
    ],
    'tags' => [
        'placeholder' => 'Escriba una palabra clave y pulse coma (,) o punto y coma (;)...',
        'help' => 'Escriba y pulse coma (,) o punto y coma (;) para separar las palabras clave.',
        'empty' => 'No se informaron palabras clave.',
    ],
    'markdown' => [
        'placeholder' => 'Escriba el texto en markdown o inserte fórmulas matemáticas...',
        'math_badge_title' => 'Fórmulas matemáticas con KaTeX / LaTeX',
    ],
    'file' => [
        'button' => 'Seleccionar archivo',
        'remove' => 'Quitar archivo',
        'max_size' => 'Tamaño máximo: :size MB',
    ],
    'image' => [
        'title' => 'Vista previa de la imagen',
        'empty' => 'Ninguna imagen cargada',
    ],
    'datepicker' => [
        'open' => 'Abrir calendario',
    ],
    'maps' => [
        'title' => 'Ubicación',
        'loading' => 'Cargando mapa...',
        'waiting' => 'Esperando la ubicación...',
        'reload' => 'Actualizar',
        'reload_tooltip' => 'Recargar ubicación en el mapa',
        'fullscreen' => 'Ver en pantalla completa en OpenStreetMap',
    ],
    'datatable' => [
        'empty' => 'No se encontraron registros.',
        'view' => 'Ver',
        'edit' => 'Editar',
        'delete' => 'Eliminar',
        'pagination' => 'Mostrando :first a :last de :total registros',
        'pagination_simple' => 'Mostrando registros :first a :last',
        'labels' => [
            'placeholder' => 'Buscar...',
            'perPage' => 'registros por página',
            'noRows' => 'No se encontraron registros',
            'info' => 'Mostrando {start} a {end} de {rows} registros',
            'searchTitle' => 'Buscar registros',
            'pageTitle' => 'Página {page}',
            'noResults' => 'No se encontraron resultados para su búsqueda',
            'sortBy' => 'Ordenar por',
            'sortAsc' => 'Orden ascendente',
            'sortDesc' => 'Orden descendente',
        ],
        'filters' => [
            'search' => 'Buscar por texto',
            'status' => 'Estado',
            'all_status' => 'Todos los estados',
            'date_from' => 'Fecha de inicio',
            'date_to' => 'Fecha de fin',
            'filter' => 'Filtrar',
            'filter_tooltip' => 'Aplicar filtros',
            'clear' => 'Limpiar',
            'clear_tooltip' => 'Limpiar filtros',
        ],
    ],
    'box' => [
        'toggle' => 'Minimizar / Expandir',
    ],
    'messages' => [
        'errors_title' => 'Por favor, corrija los siguientes errores:',
    ],
    'form' => [
        'actions' => 'Opciones',
    ],
    'dialog' => [
        'alert_title' => 'Aviso',
        'confirm_title' => 'Confirmación',
        'prompt_title' => 'Complete',
        'ok' => 'Aceptar',
        'cancel' => 'Cancelar',
    ],
];
