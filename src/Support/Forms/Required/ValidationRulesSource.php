<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Support\Forms\Required;

use Softtan\BladeEssentials\Support\Diagnostics;
use Illuminate\Contracts\Container\Container;
use Illuminate\Database\Eloquent\Model;
use Softtan\BladeEssentials\Support\Forms\FieldName;
use Softtan\BladeEssentials\Support\Forms\FormBuilder;
use Stringable;
use Throwable;

/**
 * Deduz a obrigatoriedade a partir das regras de validação (FormRequest, FormBuilder ou array).
 *
 * As regras de cada origem são calculadas uma única vez por requisição (instância 'scoped'):
 * um formulário com 30 campos instancia o FormRequest uma vez, e não 30.
 */
final class ValidationRulesSource implements RequiredSource
{
    /** @var array<string, array<array-key, mixed>|null> */
    private array $rulesCache = [];

    public function __construct(private readonly Container $container)
    {
    }

    public function isRequired(string $field, mixed $form, ?Model $model): ?bool
    {
        $rules = $this->rules($form);

        if ($rules === null) {
            return null;
        }

        return self::interpret(self::findFieldRules($field, $rules));
    }

    /**
     * Regras da origem informada, memoizadas por classe/instância.
     *
     * @return array<array-key, mixed>|null
     */
    public function rules(mixed $source): ?array
    {
        if ($source instanceof FormBuilder) {
            $source = $source->getRequestClass();
        }

        if (is_array($source)) {
            return $source;
        }

        $key = match (true) {
            is_string($source) && $source !== '' => 'class:' . $source,
            is_object($source) => 'object:' . spl_object_id($source),
            default => null,
        };

        if ($key === null) {
            return null;
        }

        if (! array_key_exists($key, $this->rulesCache)) {
            $this->rulesCache[$key] = $this->extract($source);
        }

        return $this->rulesCache[$key];
    }

    /**
     * @return array<array-key, mixed>|null
     */
    private function extract(mixed $source): ?array
    {
        if (is_string($source)) {
            if (! class_exists($source)) {
                return null;
            }

            try {
                $source = new $source();
            } catch (Throwable $error) {
                Diagnostics::tolerated($error, "instanciação de {$source}");

                return null;
            }
        }

        if (! is_object($source) || ! method_exists($source, 'rules')) {
            return null;
        }

        try {
            $rules = $this->container->call([$source, 'rules']);
        } catch (Throwable $error) {
            Diagnostics::tolerated($error, 'chamada de ' . $source::class . '::rules()');

            return null;
        }

        return is_array($rules) ? $rules : null;
    }

    /**
     * Regras do campo: chave exata, dot-notation ou curinga (ex.: 'vagas.*.nome').
     *
     * @param  array<array-key, mixed>  $rules
     */
    private static function findFieldRules(string $name, array $rules): mixed
    {
        $normalizedName = FieldName::toDot($name);

        if (array_key_exists($name, $rules)) {
            return $rules[$name];
        }

        if (array_key_exists($normalizedName, $rules)) {
            return $rules[$normalizedName];
        }

        foreach ($rules as $key => $fieldRules) {
            if (! is_string($key) || ! str_contains($key, '*')) {
                continue;
            }

            $pattern = '/^' . str_replace('\*', '[^.]+', preg_quote($key, '/')) . '$/';
            if (preg_match($pattern, $normalizedName) === 1) {
                return $fieldRules;
            }
        }

        return null;
    }

    /**
     * true (required), false (nullable/sometimes) ou null (sem regra conclusiva).
     *
     * Regras condicionais em string (required_if, required_with...) não marcam o campo;
     * objetos como Rule::requiredIf() são avaliados pela representação em string.
     */
    private static function interpret(mixed $fieldRules): ?bool
    {
        if ($fieldRules === null) {
            return null;
        }

        $tokens = [];
        foreach (is_array($fieldRules) ? $fieldRules : [$fieldRules] as $rule) {
            if (is_string($rule)) {
                $tokens = [...$tokens, ...explode('|', $rule)];
            } elseif ($rule instanceof Stringable) {
                try {
                    $tokens[] = (string) $rule;
                } catch (Throwable $error) {
                    Diagnostics::tolerated($error, 'conversão da regra ' . $rule::class . ' em texto');

                    continue;
                }
            }
        }

        $hasRequired = false;

        foreach ($tokens as $token) {
            $ruleName = strtolower(trim(explode(':', $token, 2)[0]));

            if ($ruleName === 'nullable' || $ruleName === 'sometimes') {
                return false;
            }

            $hasRequired = $hasRequired || $ruleName === 'required';
        }

        return $hasRequired ? true : null;
    }
}
