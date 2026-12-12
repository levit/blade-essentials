<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Support\Forms;

use Illuminate\Database\Eloquent\Model;

/**
 * Formulário e Model ativos durante a renderização (ex.: definidos por <x-window.crud>).
 *
 * Registrado como 'scoped' no container: cada requisição (inclusive no Octane e em
 * filas) recebe uma instância nova, sem estado estático vazando entre requisições.
 *
 * @internal Detalhe de implementação: pode mudar sem aviso entre versões menores. Não use diretamente.
 */
final class FormContext
{
    private ?FormBuilder $form = null;

    private ?Model $model = null;

    public function setForm(?FormBuilder $form): void
    {
        $this->form = $form;
    }

    public function form(): ?FormBuilder
    {
        return $this->form;
    }

    public function setModel(?Model $model): void
    {
        $this->model = $model;
    }

    /**
     * Model explícito, senão o do formulário ativo.
     */
    public function model(): ?Model
    {
        return $this->model ?? $this->form?->getModelClass();
    }

    public function clear(): void
    {
        $this->form = null;
        $this->model = null;
    }
}
