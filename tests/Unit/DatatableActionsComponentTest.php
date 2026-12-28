<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Tests\Unit;

use Illuminate\Support\Facades\Blade;
use Softtan\BladeEssentials\Tests\TestCase;

class DatatableActionsComponentTest extends TestCase
{
    public function test_renderiza_acoes_com_route_prefix_e_record_id(): void
    {
        $uuid = '0191eb7c-7200-7212-9c3f-67db6f272a2e';
        $html = Blade::render('<x-datatable.actions routePrefix="parceiros" :recordId="$uuid" />', [
            'uuid' => $uuid,
        ]);

        $this->assertStringContainsString(route('parceiros.show', $uuid), $html);
        $this->assertStringContainsString(route('parceiros.edit', $uuid), $html);
        $this->assertStringContainsString(route('parceiros.delete', $uuid), $html);
        $this->assertStringContainsString('Visualizar', $html);
        $this->assertStringContainsString('Editar', $html);
        $this->assertStringContainsString('Excluir', $html);
    }

    public function test_renderiza_acoes_com_alias_id(): void
    {
        $uuid = '0191eb7c-7200-7212-9c3f-67db6f272a2e';
        $html = Blade::render('<x-datatable.actions routePrefix="parceiros" :id="$uuid" />', [
            'uuid' => $uuid,
        ]);

        $this->assertStringContainsString(route('parceiros.show', $uuid), $html);
        $this->assertStringContainsString(route('parceiros.edit', $uuid), $html);
        $this->assertStringContainsString(route('parceiros.delete', $uuid), $html);
    }

    public function test_renderiza_botoes_preenchidos_com_cor_por_acao(): void
    {
        $html = Blade::render('<x-datatable.actions routePrefix="parceiros" recordId="0191eb7c-7200-7212-9c3f-67db6f272a2e" />');

        foreach (['btn-primary', 'btn-secondary', 'btn-danger'] as $classe) {
            $this->assertStringContainsString($classe, $html);
        }

        $this->assertStringNotContainsString('btn-outline-secondary', $html);
        $this->assertStringNotContainsString('text-danger', $html);
    }
}
