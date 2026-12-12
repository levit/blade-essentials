<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Enums;

/**
 * Cores do tema (Bootstrap 5) aceitas pelos parâmetros de cor dos componentes
 * (`color`, `iconColor`, `submitColor`...). Os parâmetros também aceitam texto,
 * inclusive cores próprias do tema da aplicação (ex.: `brand`, `primary-subtle`).
 */
enum ColorEnum: string
{
    case PRIMARY = 'primary';
    case SECONDARY = 'secondary';
    case SUCCESS = 'success';
    case DANGER = 'danger';
    case WARNING = 'warning';
    case INFO = 'info';
    case LIGHT = 'light';
    case DARK = 'dark';
    case BODY = 'body';
    case MUTED = 'muted';
    case WHITE = 'white';
    case LINK = 'link';
}
