<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Support\Forms\Required;

use Softtan\BladeEssentials\Support\Diagnostics;
use Illuminate\Contracts\Cache\Repository as Cache;
use Illuminate\Database\Eloquent\Model;
use Softtan\BladeEssentials\Support\Forms\FieldName;
use Throwable;

/**
 * Deduz a obrigatoriedade a partir do schema da tabela do Model: NOT NULL, sem DEFAULT,
 * não auto-incremento, não gerada, presente no $fillable e fora das colunas ignoradas.
 *
 * Cache em dois níveis: memória do processo e o store de cache da aplicação (24h),
 * com chave por conexão + tabela e versão global para invalidar tudo de uma vez.
 */
final class DatabaseSchemaSource implements RequiredSource
{
    private const VERSION_KEY = 'blade_essentials_schema_required:version';

    private const TTL_SECONDS = 86400;

    /** @var array<string, array<string, bool>> */
    private array $memory = [];

    private ?int $version = null;

    /**
     * @param  list<string>  $ignoredColumns  Colunas técnicas nunca inferidas como obrigatórias.
     */
    public function __construct(
        private readonly Cache $cache,
        private readonly array $ignoredColumns = [],
    ) {
    }

    public function isRequired(string $field, mixed $form, ?Model $model): ?bool
    {
        if ($model === null) {
            return null;
        }

        $column = FieldName::leaf($field);

        if (in_array($column, $this->ignoredColumns, true)) {
            return false;
        }

        // Com $fillable definido, um campo fora dele não é preenchido pelo formulário.
        $fillable = $model->getFillable();
        if ($fillable !== [] && ! in_array($column, $fillable, true)) {
            return false;
        }

        try {
            $table = $model->getTable();
            $connection = $model->getConnectionName() ?? (string) config('database.default');

            return $this->requiredColumns($model, $connection, $table)[$column] ?? false;
        } catch (Throwable $error) {
            // Tabela inexistente, conexão indisponível ou driver sem suporte.
            Diagnostics::tolerated($error, "leitura do schema da coluna '{$column}'");

            return null;
        }
    }

    /**
     * Invalida o cache: de uma tabela (opcionalmente numa conexão) ou de todas.
     */
    public function clear(?string $table = null, ?string $connection = null): void
    {
        if ($table === null) {
            $this->memory = [];
            $this->safely(fn () => $this->cache->forever(self::VERSION_KEY, $this->version() + 1));
            $this->version = null;

            return;
        }

        foreach (array_keys($this->memory) as $key) {
            [$keyConnection, $keyTable] = explode('.', $key, 2);

            if ($keyTable === $table && ($connection === null || $keyConnection === $connection)) {
                unset($this->memory[$key]);
                $this->safely(fn () => $this->cache->forget($this->cacheKey($key)));
            }
        }

        if ($connection !== null) {
            $this->safely(fn () => $this->cache->forget($this->cacheKey($connection . '.' . $table)));
        }
    }

    /**
     * @return array<string, bool>
     */
    private function requiredColumns(Model $model, string $connection, string $table): array
    {
        $key = $connection . '.' . $table;

        return $this->memory[$key] ??= $this->cache->remember(
            $this->cacheKey($key),
            self::TTL_SECONDS,
            static function () use ($model, $table): array {
                $required = [];

                foreach ($model->getConnection()->getSchemaBuilder()->getColumns($table) as $column) {
                    $required[$column['name']] = ! $column['nullable']
                        && $column['default'] === null
                        && ! $column['auto_increment']
                        && empty($column['generation']);
                }

                return $required;
            }
        );
    }

    private function cacheKey(string $connectionAndTable): string
    {
        return 'blade_essentials_schema_required:v' . $this->version() . ':' . $connectionAndTable;
    }

    private function version(): int
    {
        return $this->version ??= (int) ($this->safely(fn () => $this->cache->get(self::VERSION_KEY, 1)) ?? 1);
    }

    private function safely(callable $operation): mixed
    {
        try {
            return $operation();
        } catch (Throwable $error) {
            Diagnostics::tolerated($error, 'cache do schema'); // Segue sem cache persistente.

            return null;
        }
    }
}
