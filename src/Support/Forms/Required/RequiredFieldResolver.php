<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Support\Forms\Required;

use Softtan\BladeEssentials\Support\Diagnostics;
use Illuminate\Database\Eloquent\Model;
use Softtan\BladeEssentials\Support\Forms\FormBuilder;
use Softtan\BladeEssentials\Support\Forms\FormContext;
use Throwable;

/**
 * Decide se um campo é obrigatório, em cascata:
 *  1. valor explícito da view (:required="true|false");
 *  2. fontes configuradas, em ordem (padrão: regras de validação, schema do banco);
 *  3. false.
 *
 * Quando a view não informa :form/:model, usa o formulário/Model ativos do FormContext.
 *
 * @internal Detalhe de implementação: pode mudar sem aviso entre versões menores. Não use diretamente.
 */
final class RequiredFieldResolver
{
    /**
     * @param  iterable<RequiredSource>  $sources
     */
    public function __construct(
        private readonly FormContext $context,
        private readonly iterable $sources,
    ) {
    }

    /**
     * @param  Model|class-string<Model>|null  $model
     * @param  FormBuilder|object|class-string|array<array-key, mixed>|null  $form
     */
    public function resolve(string $field, mixed $model = null, mixed $form = null, ?bool $explicit = null): bool
    {
        if ($explicit !== null) {
            return $explicit;
        }

        $form ??= $this->context->form();
        $model = self::toModel($model)
            ?? ($form instanceof FormBuilder ? $form->getModelClass() : null)
            ?? $this->context->model();

        foreach ($this->sources as $source) {
            $decision = $source->isRequired($field, $form, $model);

            if ($decision !== null) {
                return $decision;
            }
        }

        return false;
    }

    private static function toModel(mixed $model): ?Model
    {
        if ($model instanceof Model) {
            return $model;
        }

        if (is_string($model) && is_subclass_of($model, Model::class)) {
            try {
                return new $model();
            } catch (Throwable $error) {
                Diagnostics::tolerated($error, "instanciação do Model {$model}");

                return null;
            }
        }

        return null;
    }
}
