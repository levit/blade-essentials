<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Support\Datatable;

use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;
use Illuminate\View\ComponentAttributeBag;
use InvalidArgumentException;

/**
 * Coluna de `<x-datatable.table>`: rótulo, largura, alinhamento, classe e tipo para ordenação.
 *
 * ```php
 * $headers = [
 *     Column::make('Nome')->type('string'),
 *     Column::make('Valor')->align('end')->width('120px')->type('number'),
 *     'Situação',                                  // texto simples continua aceito
 *     ['label' => 'Ações', 'align' => 'end'],      // array continua aceito, com as chaves validadas
 * ];
 * ```
 *
 * Os atributos do `<th>` saem de attributes(), que escapa tudo; nenhuma view monta HTML concatenando texto.
 */
final class Column
{
    /** Chaves aceitas quando a coluna vem como array. */
    public const KEYS = ['label', 'html', 'width', 'align', 'class', 'type', 'sortable'];

    /** Tipos do simple-datatables. Só os ordenáveis entram na ordenação automática. */
    public const TYPES = ['string', 'number', 'date', 'boolean', 'html', 'other'];

    private const SORTABLE_TYPES = ['string', 'number', 'date'];

    private const ALIGN = ['start' => 'text-start', 'center' => 'text-center', 'end' => 'text-end', 'left' => 'text-start', 'right' => 'text-end'];

    /** Largura CSS simples: número com unidade (px, %, rem, em, ch, vw) ou auto. */
    private const WIDTH = '/^(auto|\d+(\.\d+)?(px|%|rem|em|ch|vw)?)$/';

    private ?string $width = null;

    private ?string $align = null;

    private ?string $class = null;

    private ?string $type = null;

    private ?bool $sortable = null;

    private function __construct(private string|Htmlable $label)
    {
    }

    public static function make(string|Htmlable $label = ''): self
    {
        return new self($label);
    }

    /**
     * Converte um item de `headers`: Column, texto, Htmlable ou array com as chaves de KEYS.
     *
     * @throws InvalidArgumentException Chave desconhecida (erro de digitação) ou valor inválido.
     */
    public static function from(mixed $header): self
    {
        if ($header instanceof self) {
            return $header;
        }

        if (is_string($header) || $header instanceof Htmlable) {
            return new self($header);
        }

        if (is_int($header) || is_float($header)) {
            return new self((string) $header);
        }

        if (! is_array($header)) {
            throw new InvalidArgumentException(sprintf('blade-essentials: coluna do datatable inválida (%s). Use texto, Htmlable, array ou %s.', get_debug_type($header), self::class));
        }

        $unknown = array_diff(array_keys($header), self::KEYS);
        if ($unknown !== []) {
            throw new InvalidArgumentException(sprintf(
                "blade-essentials: chave desconhecida na coluna do datatable: '%s'. Chaves aceitas: %s.",
                implode("', '", $unknown),
                implode(', ', self::KEYS),
            ));
        }

        // 'html' é conteúdo do código (confiável) e sai sem escape; 'label' é sempre escapado.
        $label = isset($header['html']) ? new HtmlString((string) $header['html']) : ($header['label'] ?? '');
        $column = new self($label instanceof Htmlable ? $label : (string) $label);

        isset($header['width']) && $column->width((string) $header['width']);
        isset($header['align']) && $column->align((string) $header['align']);
        isset($header['class']) && $column->class((string) $header['class']);
        isset($header['type']) && $column->type((string) $header['type']);
        isset($header['sortable']) && $column->sortable((bool) $header['sortable']);

        return $column;
    }

    public function width(string $width): self
    {
        $width = trim($width);
        if (! preg_match(self::WIDTH, $width)) {
            throw new InvalidArgumentException("blade-essentials: largura de coluna inválida: '{$width}'. Use um número com unidade (ex.: 120px, 25%, 10rem) ou auto.");
        }

        $this->width = $width;

        return $this;
    }

    public function align(string $align): self
    {
        if (! isset(self::ALIGN[$align])) {
            throw new InvalidArgumentException("blade-essentials: alinhamento de coluna inválido: '{$align}'. Use start, center ou end.");
        }

        $this->align = $align;

        return $this;
    }

    public function class(string $class): self
    {
        $this->class = trim($class) === '' ? null : trim($class);

        return $this;
    }

    public function type(string $type): self
    {
        if (! in_array($type, self::TYPES, true)) {
            throw new InvalidArgumentException("blade-essentials: tipo de coluna inválido: '{$type}'. Use " . implode(', ', self::TYPES) . '.');
        }

        $this->type = $type;

        return $this;
    }

    /** Força a coluna a ser (ou não) ordenável; sem isso, decide pelo tipo. */
    public function sortable(bool $sortable = true): self
    {
        $this->sortable = $sortable;

        return $this;
    }

    /** Conteúdo do `<th>`: Htmlable sai como está; texto é escapado pelo Blade. */
    public function label(): string|Htmlable
    {
        return $this->label;
    }

    /** Atributos do `<th>` (classe, alinhamento e largura), escapados pelo ComponentAttributeBag. */
    public function attributes(): ComponentAttributeBag
    {
        $attributes = [];

        $class = trim(($this->class ?? '') . ' ' . ($this->align !== null ? self::ALIGN[$this->align] : ''));
        if ($class !== '') {
            $attributes['class'] = $class;
        }

        if ($this->width !== null) {
            $attributes['style'] = "width: {$this->width};";
        }

        return new ComponentAttributeBag($attributes);
    }

    /**
     * Configuração da coluna para o simple-datatables.
     *
     * @return array{select: int, width: string, type: string, sortable: bool}
     */
    public function toDatatable(int $index, bool $tableSortable): array
    {
        $type = $this->type ?? 'string';

        return [
            'select' => $index,
            'width' => $this->width ?? 'auto',
            'type' => $type,
            'sortable' => $tableSortable && ($this->sortable ?? ($this->type !== null && in_array($type, self::SORTABLE_TYPES, true))),
        ];
    }
}
