<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Support\Forms\Required;

use Illuminate\Database\Eloquent\Model;

/**
 * Fonte de evidência sobre a obrigatoriedade de um campo.
 *
 * O RequiredFieldResolver consulta as fontes em ordem (config 'blade-essentials.required.sources');
 * a primeira que devolver true/false decide. Null significa "sem opinião".
 * Para uma nova fonte (ex.: atributos PHP, JSON Schema), implemente esta interface e
 * adicione a classe à config, sem alterar o resolvedor.
 */
interface RequiredSource
{
    /**
     * @param  string  $field  Nome do campo como veio da view (aceita colchetes ou pontos).
     * @param  mixed  $form  Origem das regras: FormBuilder, FormRequest, class-string ou array.
     */
    public function isRequired(string $field, mixed $form, ?Model $model): ?bool;
}
