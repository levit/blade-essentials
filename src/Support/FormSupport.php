<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Support;

use BackedEnum;
use Illuminate\Database\Eloquent\Model;
use Softtan\BladeEssentials\Support\Forms\FormBuilder;
use Softtan\BladeEssentials\Support\Forms\FormContext;
use Softtan\BladeEssentials\Support\Forms\Required\DatabaseSchemaSource;
use Softtan\BladeEssentials\Support\Forms\Required\RequiredFieldResolver;

/**
 * Fachada estática de formulários, mantida por compatibilidade.
 *
 * Cada responsabilidade vive num serviço do container:
 *  - Forms\FormContext: formulário/Model ativos na renderização (scoped por requisição);
 *  - Forms\Required\RequiredFieldResolver: cascata de obrigatoriedade (required);
 *  - Forms\Required\ValidationRulesSource / DatabaseSchemaSource: fontes da cascata.
 *
 * Em código novo, prefira injetar esses serviços.
 */
final class FormSupport
{
    public static function setActiveForm(?FormBuilder $form): void
    {
        self::context()->setForm($form);
    }

    public static function getActiveForm(): ?FormBuilder
    {
        return self::context()->form();
    }

    public static function setActiveModel(?Model $model): void
    {
        self::context()->setModel($model);
    }

    /**
     * Model ativo (explícito ou o do formulário ativo).
     */
    public static function getActiveModel(): ?Model
    {
        return self::context()->model();
    }

    /**
     * Limpa o formulário e o Model ativos.
     */
    public static function clear(): void
    {
        self::context()->clear();
    }

    /**
     * Limpa o cache de schema: de uma tabela (opcionalmente numa conexão) ou de todas.
     */
    public static function clearSchemaCache(?string $table = null, ?string $connection = null): void
    {
        app(DatabaseSchemaSource::class)->clear($table, $connection);
    }

    /**
     * Valor de um campo: old() da sessão > atributo do Model (enums viram ->value) > padrão.
     *
     * @param  string  $name  Nome do campo (ex.: 'nome', 'endereco.cidade').
     * @param  Model|null  $model  Model da tela; null usa o Model ativo.
     */
    public static function value(string $name, ?Model $model = null, mixed $default = null): mixed
    {
        $targetModel = $model ?? self::getActiveModel();

        if ($targetModel === null) {
            return old($name, $default);
        }

        $modelValue = data_get($targetModel, $name, $default);

        if ($modelValue instanceof BackedEnum) {
            $modelValue = $modelValue->value;
        }

        return old($name, $modelValue);
    }

    /**
     * Indica se o campo é obrigatório (veja RequiredFieldResolver).
     *
     * @param  Model|class-string<Model>|null  $model  Model ou classe; null usa o Model ativo.
     * @param  mixed  $form  FormBuilder, FormRequest (instância ou classe) ou array de regras.
     * @param  bool|null  $explicit  Valor explícito da view (:required).
     */
    public static function isRequired(string $name, mixed $model = null, mixed $form = null, ?bool $explicit = null): bool
    {
        return app(RequiredFieldResolver::class)->resolve($name, $model, $form, $explicit);
    }

    private static function context(): FormContext
    {
        return app(FormContext::class);
    }
}
