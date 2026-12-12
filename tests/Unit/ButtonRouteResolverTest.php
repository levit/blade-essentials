<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Tests\Unit;

use Illuminate\Support\Facades\Blade;
use Softtan\BladeEssentials\Support\Forms\ButtonBuilder;
use Softtan\BladeEssentials\Support\Forms\ButtonRouteResolver;
use Softtan\BladeEssentials\Support\Forms\ConventionButtonRouteResolver;
use Softtan\BladeEssentials\Support\Forms\FormBuilder;
use Softtan\BladeEssentials\Tests\TestCase;

class ButtonRouteResolverTest extends TestCase
{
    private function form(string $baseRoute, int|string|null $primaryKey = null): FormBuilder
    {
        return new class ($baseRoute, $primaryKey) extends FormBuilder {
            public function __construct(string $baseRoute, int|string|null $primaryKey)
            {
                $this->setBaseRoute($baseRoute);
                $this->setPrimaryKey($primaryKey);
            }
        };
    }

    private function button(?string $action, bool $usePrimaryKey = true): ButtonBuilder
    {
        return new ButtonBuilder('Botão', 'b', null, $action, $usePrimaryKey);
    }

    public function test_o_container_entrega_o_resolvedor_por_convencao(): void
    {
        $this->assertInstanceOf(ConventionButtonRouteResolver::class, $this->app->make(ButtonRouteResolver::class));
    }

    public function test_convencao_de_rotas_nomeadas(): void
    {
        $this->assertSame(route('parceiros.edit', 7), $this->button('edit')->url($this->form('parceiros', 7)));
        $this->assertSame(route('cargos.create'), $this->button('create')->url($this->form('cargos')));
        $this->assertSame(route('cargos.list'), $this->button('list', false)->url($this->form('cargos', 7)));
    }

    public function test_acao_absoluta_e_usada_como_esta_e_sem_acao_nao_ha_url(): void
    {
        $this->assertSame('https://exemplo.com/x', $this->button('https://exemplo.com/x')->url($this->form('cargos')));
        $this->assertSame('/painel', $this->button('/painel')->url($this->form('cargos')));
        $this->assertNull($this->button(null)->url($this->form('cargos')));
    }

    public function test_botao_list_volta_para_a_listagem_filtrada_da_sessao(): void
    {
        $this->app['session.store']->put('cargos_filtros', ['nome' => 'ana']);

        $this->assertSame(route('cargos.list', ['nome' => 'ana']), $this->button('list', false)->url($this->form('cargos')));
    }

    public function test_chave_da_sessao_e_configuravel_e_pode_ser_desligada(): void
    {
        $this->app['session.store']->put('filtros.cargos', ['nome' => 'ana']);
        $this->app['session.store']->put('cargos_filtros', ['nome' => 'bia']);

        config(['blade-essentials.form.list_filters_session_key' => 'filtros.{route}']);
        $this->assertSame(route('cargos.list', ['nome' => 'ana']), $this->button('list', false)->url($this->form('cargos')));

        config(['blade-essentials.form.list_filters_session_key' => null]);
        $this->assertSame(route('cargos.list'), $this->button('list', false)->url($this->form('cargos')));
    }

    public function test_aplicacao_pode_trocar_o_resolvedor_pela_configuracao(): void
    {
        config(['blade-essentials.form.button_route_resolver' => FixedButtonRouteResolverStub::class]);

        $html = Blade::render('<x-form.actions :form="$form" />', [
            'form' => $this->form('cargos')->addButton($this->button('create')),
        ]);

        $this->assertStringContainsString('formaction="/fixo/create"', $html);
    }
}

final class FixedButtonRouteResolverStub implements ButtonRouteResolver
{
    public function resolve(ButtonBuilder $button, FormBuilder $form): ?string
    {
        return '/fixo/' . $button->getAction();
    }
}
