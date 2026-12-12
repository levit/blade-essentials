<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Enums;

use Softtan\BladeEssentials\Support\IdGenerator;
use Softtan\BladeEssentials\Support\StringSupport;

/**
 * Enum que define os prefixos padronizados de identificadores HTML (id) dos componentes da interface.
 */
enum ComponentIdPrefixEnum: string
{
    // Campos de Formulário (Fields)
    case INPUT = 'input';
    case SELECT = 'select';
    case SELECT_CHECKBOX = 'selectChk';
    case RADIO = 'radio';
    case CHECKBOX = 'check';
    case TEXTAREA = 'textarea';
    case HIDDEN = 'hidden';
    case FILE = 'file';
    case DATEPICKER = 'datepicker';
    case DATETIME = 'datetime';
    case CEP = 'cep';
    case MONEY = 'money';
    case NUMBER = 'number';
    case PHONE = 'phone';
    case SWITCH = 'switch';
    case TAGS = 'tags';
    case MARKDOWN = 'markdown';
    case INPUT_GROUP = 'inputGroup';
    case PREVIEW_IMAGE = 'previewImg';

    // Ações e Botões
    case BUTTON = 'btn';
    case LINK = 'link';

    // Layout e Estrutura
    case COL = 'col';
    case ROW = 'row';
    case BOX = 'box';
    case FORM = 'form';
    case MODAL = 'modal';
    case MODAL_CONTENT = 'content';
    case WINDOW_HEADER = 'windowHeader';
    case MAPS = 'maps';
    case ICON = 'ico';
    case DATATABLE = 'datatable';

    /**
     * Resolve o id HTML do componente.
     *
     * Um id explícito com valor tem precedência. Sem ele, o id é sequencial por prefixo e por requisição
     * (`input_1_id`, `input_2_id`...): a mesma página gera sempre os mesmos ids, o que mantém estável o
     * HTML comparado pelo Livewire e permite cache e testes determinísticos.
     *
     * @param  string|null  $explicitId  ID explicitamente definido pelo desenvolvedor.
     * @param  int|null  $randomLength  Obsoleto desde 2.0 e ignorado: os ids não são mais aleatórios.
     * @return string ID HTML resolvido.
     */
    public function generateId(?string $explicitId = null, ?int $randomLength = null): string
    {
        if (StringSupport::hasValue($explicitId)) {
            return $explicitId;
        }

        return app(IdGenerator::class)->id($this->value);
    }

    /**
     * Nome sequencial por prefixo e por requisição (`row_1`, `row_2`...), para componentes sem `name`.
     */
    public function generateName(): string
    {
        return app(IdGenerator::class)->name($this->value);
    }
}
