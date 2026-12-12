<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Tests\Unit;

use PHPUnit\Framework\TestCase;
use ReflectionClass;

/**
 * Garante a fronteira da API pública (docs/arquitetura.md, "API pública"): as classes concretas são
 * `final`, exceto as feitas para herança, e os detalhes de implementação estão marcados como @internal.
 */
class PublicApiTest extends TestCase
{
    /** Classes concretas feitas para herança (além dos componentes Blade). */
    private const EXTENSIBLE = [
        \Softtan\BladeEssentials\BladeEssentialsServiceProvider::class,
        \Softtan\BladeEssentials\Support\Forms\FormBuilder::class,
        \Softtan\BladeEssentials\Support\Forms\ButtonBuilder::class,
    ];

    private const INTERNAL = [
        \Softtan\BladeEssentials\Http\Controllers\ScriptController::class,
        \Softtan\BladeEssentials\Support\Assets\ScriptRegistry::class,
        \Softtan\BladeEssentials\Support\Csp\NonceResolver::class,
        \Softtan\BladeEssentials\Support\Diagnostics::class,
        \Softtan\BladeEssentials\Support\Docs\DocsPublisher::class,
        \Softtan\BladeEssentials\Support\Forms\FieldName::class,
        \Softtan\BladeEssentials\Support\Forms\FormContext::class,
        \Softtan\BladeEssentials\Support\Forms\Required\RequiredFieldResolver::class,
        \Softtan\BladeEssentials\Support\IdGenerator::class,
    ];

    public function test_classes_concretas_sao_final_exceto_as_feitas_para_heranca(): void
    {
        $open = [];
        foreach (self::classes() as $class) {
            $ref = new ReflectionClass($class);
            if ($ref->isInterface() || $ref->isEnum() || $ref->isTrait() || $ref->isAbstract() || $ref->isFinal()) {
                continue;
            }

            $isComponent = str_starts_with($class, 'Softtan\\BladeEssentials\\Components\\');
            if (! $isComponent && ! in_array($class, self::EXTENSIBLE, true)) {
                $open[] = $class;
            }
        }

        $this->assertSame([], $open, 'Marque como final, ou inclua em EXTENSIBLE e documente em docs/arquitetura.md.');
    }

    public function test_detalhes_de_implementacao_estao_marcados_como_internal(): void
    {
        foreach (self::INTERNAL as $class) {
            $this->assertStringContainsString('@internal', (string) (new ReflectionClass($class))->getDocComment(), $class);
        }
    }

    /** @return list<class-string> */
    private static function classes(): array
    {
        $root = dirname(__DIR__, 2) . '/src';
        $classes = [];
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS));
        foreach ($files as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }
            $relative = substr($file->getPathname(), strlen($root) + 1, -4);
            $class = 'Softtan\\BladeEssentials\\' . str_replace('/', '\\', $relative);
            if (class_exists($class) || interface_exists($class) || enum_exists($class)) {
                $classes[] = $class;
            }
        }
        sort($classes);

        return $classes;
    }
}
