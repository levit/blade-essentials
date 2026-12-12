<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Tests\Unit;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ViewErrorBag;
use Softtan\BladeEssentials\Support\Forms\FormBuilder;
use Softtan\BladeEssentials\Tests\TestCase;

/**
 * Renderização via tag Blade dos componentes que só eram exercitados por view() ou instância direta.
 */
class ModalWindowMiscComponentsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        View::share('errors', new ViewErrorBag());
    }

    public function test_modal_modal_renderiza_titulo_e_slot(): void
    {
        $html = Blade::render('<x-modal.modal name="confirmar" title="Confirmar exclusão">Tem certeza?</x-modal.modal>');

        $this->assertStringContainsString('class="modal', $html);
        $this->assertStringContainsString('Confirmar exclusão', $html);
        $this->assertStringContainsString('Tem certeza?', $html);
    }

    public function test_alias_modal_e_modal_modal_geram_a_mesma_estrutura(): void
    {
        $viaAlias = Blade::render('<x-modal id="m1" title="T">x</x-modal>');
        $viaNamespace = Blade::render('<x-modal.modal id="m1" title="T">x</x-modal.modal>');

        $semIdsAleatorios = static fn (string $html): string => (string) preg_replace('/id="btn_\w+_id" name="\w+"/', '', $html);

        $this->assertSame($semIdsAleatorios($viaNamespace), $semIdsAleatorios($viaAlias));
    }

    public function test_modal_content_renderiza_titulo_e_corpo(): void
    {
        $html = Blade::render('<x-modal.content name="detalhes" title="Detalhes do registro">Corpo do modal</x-modal.content>');

        $this->assertStringContainsString('modal-content', $html);
        $this->assertStringContainsString('Detalhes do registro', $html);
        $this->assertStringContainsString('Corpo do modal', $html);
    }

    public function test_window_crud_via_tag_usa_layout_do_pacote_quando_app_nao_tem_layout(): void
    {
        config(['blade-essentials.layout' => 'layout.que.nao.existe']);

        $html = Blade::render(
            '<x-window.crud :form="$form"><input name="nome" /></x-window.crud>',
            ['form' => FormBuilder::create('Novo Cargo', 'Cadastro', 'cargos')],
        );

        $this->assertStringContainsString('<title>Novo Cargo</title>', $html);
        $this->assertStringContainsString('id="crudFormPrincipal"', $html);
        $this->assertStringContainsString('name="nome"', $html);
    }

    public function test_window_crud_usa_layout_configurado_quando_existe(): void
    {
        $this->app['view']->addNamespace('app-layout', __DIR__ . '/../fixtures/views/layouts');
        config(['blade-essentials.layout' => 'app-layout::crud']);

        $html = Blade::render(
            '<x-window.crud :form="$form">conteudo</x-window.crud>',
            ['form' => FormBuilder::create('Novo Cargo', 'Cadastro', 'cargos')],
        );

        $this->assertStringContainsString('data-layout="aplicacao"', $html);
    }

    public function test_misc_user_agent_identifica_navegador_e_sistema(): void
    {
        $ua = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36';

        $html = Blade::render('<x-misc.user-agent :agent="$ua" />', ['ua' => $ua]);

        $this->assertStringContainsString('Chrome', $html);
        $this->assertStringContainsString('Windows', $html);
    }

    public function test_alias_switch_equivale_a_field_switch(): void
    {
        $viaAlias = Blade::render('<x-switch name="ativo" label="Ativo" :value="true" />');
        $viaField = Blade::render('<x-field.switch name="ativo" label="Ativo" :value="true" />');

        $this->assertSame($viaField, $viaAlias);
        $this->assertStringContainsString('role="switch"', $viaAlias);
    }
}
