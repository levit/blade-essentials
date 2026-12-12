<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Support;

/**
 * Gera identificadores previsíveis para componentes sem `id`/`name` explícito.
 *
 * Um contador por prefixo, renovado a cada requisição (binding `scoped`, inclusive no Octane e nas filas):
 * a mesma página produz sempre os mesmos ids na mesma ordem. Isso mantém estável o HTML que o Livewire
 * compara entre renderizações, permite cache de resposta e deixa testes e snapshots determinísticos.
 *
 * Nomes e ids usam contadores separados, então o primeiro `<x-box.row>` recebe `name="row_1"` e
 * `id="row_1_id"`.
 *
 * @internal Use `ComponentIdPrefixEnum::generateId()` / `generateName()`.
 */
final class IdGenerator
{
    /** @var array<string, int> */
    private array $counters = [];

    /** Próximo id do prefixo: `{prefix}_{n}_id`. */
    public function id(string $prefix): string
    {
        return "{$prefix}_" . $this->next("id:{$prefix}") . '_id';
    }

    /** Próximo nome do prefixo: `{prefix}_{n}`. */
    public function name(string $prefix): string
    {
        return "{$prefix}_" . $this->next("name:{$prefix}");
    }

    /** Zera os contadores (o container já faz isso a cada requisição). */
    public function reset(): void
    {
        $this->counters = [];
    }

    private function next(string $key): int
    {
        return $this->counters[$key] = ($this->counters[$key] ?? 0) + 1;
    }
}
