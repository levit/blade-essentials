<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Enums;

/**
 * Tamanhos aceitos pelos parâmetros `size` dos componentes. Cada componente aceita
 * um subconjunto (ex.: botão: sm, md, lg; modal: sm, lg, xl, fullscreen); um valor
 * fora dele gera InvalidArgumentException com a lista aceita.
 */
enum SizeEnum: string
{
    case XS = 'xs';
    case SM = 'sm';
    case MD = 'md';
    case LG = 'lg';
    case XL = 'xl';
    case FULLSCREEN = 'fullscreen';
}
