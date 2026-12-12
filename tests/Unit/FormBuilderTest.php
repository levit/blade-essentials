<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Tests\Unit;

use Error;
use Softtan\BladeEssentials\Enums\ComponentIdPrefixEnum;
use Softtan\BladeEssentials\Support\Forms\ButtonBuilder;
use Softtan\BladeEssentials\Support\Forms\FormBuilder;
use Softtan\BladeEssentials\Tests\TestCase;

/**
 * APIs removidas na 2.0 (eram obsoletas): o acesso por propriedade e os aliases de modo do FormBuilder,
 * ButtonBuilder::getObject() e o tamanho aleatório de ComponentIdPrefixEnum::generateId().
 */
class FormBuilderTest extends TestCase
{
    public function test_acesso_por_propriedade_foi_removido(): void
    {
        $form = FormBuilder::create('Clientes', 'Novo cliente', 'clientes');

        $this->assertFalse(method_exists($form, '__get'));
        $this->assertFalse(method_exists($form, '__isset'));
        $this->assertFalse(isset($form->title), 'Propriedade privada não é exposta.');

        $this->expectException(Error::class);
        $this->expectExceptionMessage('Cannot access private property');

        $form->title;
    }

    public function test_getters_substituem_as_propriedades(): void
    {
        $form = FormBuilder::create('Clientes', 'Novo cliente', 'clientes');

        $this->assertSame('Clientes', $form->getTitle());
        $this->assertSame('Novo cliente', $form->getCaption());
        $this->assertSame('create', $form->getModeValue());
        $this->assertSame('clientes', $form->getBaseRoute());
    }

    public function test_aliases_de_modo_foram_removidos(): void
    {
        foreach (['isCreate', 'isEdit', 'isShow', 'isDelete', '__call'] as $method) {
            $this->assertFalse(method_exists(FormBuilder::class, $method), "FormBuilder::{$method}() foi removido na 2.0.");
        }

        $form = FormBuilder::create('Clientes', 'Novo cliente', 'clientes');
        $this->assertTrue($form->isCreateMode());
        $this->assertFalse($form->isEditMode());
    }

    public function test_button_builder_get_object_foi_removido(): void
    {
        $this->assertFalse(method_exists(ButtonBuilder::class, 'getObject'));
        $this->assertSame('Salvar', (new ButtonBuilder('Salvar'))->toCollection()->get('label'));
    }

    public function test_generate_id_nao_aceita_mais_o_tamanho_aleatorio(): void
    {
        $this->assertSame(1, (new \ReflectionMethod(ComponentIdPrefixEnum::class, 'generateId'))->getNumberOfParameters());
    }
}
