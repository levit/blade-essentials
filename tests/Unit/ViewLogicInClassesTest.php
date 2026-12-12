<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Tests\Unit;

use Illuminate\Support\Facades\Blade;
use InvalidArgumentException;
use Softtan\BladeEssentials\Components\Datatable\Filters;
use Softtan\BladeEssentials\Components\Field\Button;
use Softtan\BladeEssentials\Components\Form\Actions;
use Softtan\BladeEssentials\Components\Window\Crud;
use Softtan\BladeEssentials\Support\Forms\FormBuilder;
use Softtan\BladeEssentials\Tests\TestCase;

/**
 * A lógica que estava em blocos @php das views agora está nas classes (docs/arquitetura.md).
 */
class ViewLogicInClassesTest extends TestCase
{
    public function test_mensagens_flash_sao_exibidas_pela_classe(): void
    {
        session()->flash('success', 'Registro salvo.');
        session()->flash('error', 'Falhou.');

        $html = Blade::render('<x-misc.messages />');

        $this->assertStringContainsString('alert-success', $html);
        $this->assertStringContainsString('Registro salvo.', $html);
        $this->assertStringContainsString('alert-danger', $html);
        $this->assertStringContainsString('Falhou.', $html);
    }

    public function test_filtros_escondem_a_busca_quando_o_slot_traz_a_propria(): void
    {
        $filters = new Filters(action: '/cargos');

        $this->assertTrue($filters->showSearch(''));
        $this->assertFalse($filters->showSearch('<input name="search">'));
        $this->assertFalse((new Filters(action: '/cargos', mostrarBuscaTexto: false))->showSearch(''));
    }

    public function test_atributos_do_botao_vem_da_classe(): void
    {
        $button = new Button(label: 'Salvar', name: 'salvar', shortcut: 'alt+s', isDisabled: true);

        $this->assertSame([
            'id' => 'btn_salvar_id',
            'name' => 'salvar',
            'title' => 'Salvar (Alt+S)',
            'alt' => 'Salvar (Alt+S)',
            'aria-label' => 'Salvar (Alt+S)',
            'accesskey' => 's',
            'data-shortcut' => 'alt+s',
            'tabindex' => '-1',
            'aria-disabled' => 'true',
        ], $button->htmlAttributes());
    }

    public function test_formmethod_dos_botoes(): void
    {
        $this->assertSame('POST', (new Actions())->formMethod());
        $this->assertSame('POST', (new Actions(form: FormBuilder::create('T', 'C', 'cargos')))->formMethod());
    }

    public function test_crud_sem_formulario_falha_com_mensagem_clara(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("A variável 'form' deve ser fornecida");

        (new Crud())->render();
    }
}
