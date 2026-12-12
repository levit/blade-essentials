<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Tests\Unit;

use Softtan\BladeEssentials\Support\Forms\FormBuilder;
use Softtan\BladeEssentials\Tests\TestCase;

class FormBuilderTest extends TestCase
{
    public function test_acesso_por_propriedade_esta_obsoleto_e_usa_o_getter(): void
    {
        $form = FormBuilder::create('Clientes', 'Novo cliente', 'clientes');

        [$value, $messages] = $this->capture(E_USER_DEPRECATED, static fn (): mixed => $form->title);

        $this->assertSame('Clientes', $value);
        $this->assertSame([FormBuilder::class . '::$title está obsoleto desde blade-essentials 2.0 e será removido na 3.0; use getTitle().'], $messages);
    }

    public function test_propriedade_mode_continua_devolvendo_o_valor_do_enum(): void
    {
        $form = FormBuilder::create('Clientes', 'Novo cliente', 'clientes');

        [$value] = $this->capture(E_USER_DEPRECATED, static fn (): mixed => $form->mode);

        $this->assertSame($form->getModeValue(), $value);
    }

    public function test_isset_e_coerente_com_o_acesso_por_propriedade(): void
    {
        $form = FormBuilder::create('Clientes', 'Novo cliente', 'clientes');

        $this->assertTrue(isset($form->title));
        $this->assertFalse(isset($form->primaryKey), 'Sem chave primária no modo de criação.');
        $this->assertFalse(isset($form->requestClass), 'Propriedade interna não é exposta.');
        $this->assertFalse(isset($form->inexistente));
    }

    public function test_propriedade_desconhecida_avisa_em_vez_de_devolver_null_em_silencio(): void
    {
        $form = FormBuilder::create('Clientes', 'Novo cliente', 'clientes');

        [$value, $warnings] = $this->capture(E_USER_WARNING, static fn (): mixed => $form->titel);

        $this->assertNull($value);
        $this->assertSame(['Undefined property: ' . FormBuilder::class . '::$titel'], $warnings);
    }

    public function test_aliases_de_modo_continuam_funcionando(): void
    {
        $form = FormBuilder::create('Clientes', 'Novo cliente', 'clientes');

        $this->assertTrue($form->isCreate());
        $this->assertSame($form->isCreateMode(), $form->isCreate());
        $this->assertFalse($form->isEdit());
    }

    /**
     * Executa $callback capturando as mensagens do nível $level (o handler do Laravel as desviaria para o log).
     *
     * @return array{0: mixed, 1: list<string>}
     */
    private function capture(int $level, callable $callback): array
    {
        $messages = [];
        set_error_handler(static function (int $no, string $message) use (&$messages): bool {
            $messages[] = $message;

            return true;
        }, $level);

        try {
            return [$callback(), $messages];
        } finally {
            restore_error_handler();
        }
    }
}
