<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Tests\Unit;

use Illuminate\Support\Facades\Blade;
use Softtan\BladeEssentials\Enums\ComponentIdPrefixEnum;
use Softtan\BladeEssentials\Support\IdGenerator;
use Softtan\BladeEssentials\Tests\TestCase;

/**
 * Ids sem valor explícito são sequenciais por requisição: a mesma página gera sempre o mesmo HTML
 * (estável para o Livewire, para cache e para testes).
 */
class DeterministicIdTest extends TestCase
{
    private const PAGE = <<<'BLADE'
        <x-box.row><x-box.col><x-field.button label="Salvar" /></x-box.col></x-box.row>
        <x-box.row><x-misc.icone icon="house" /></x-box.row>
        <x-field.input />
        <x-datatable.actions view-route="/v" edit-route="/e" delete-route="/d" />
        BLADE;

    public function test_a_mesma_pagina_gera_o_mesmo_html_em_requisicoes_diferentes(): void
    {
        $first = Blade::render(self::PAGE);

        // Nova requisição: o binding 'scoped' é descartado e os contadores recomeçam.
        $this->app->forgetScopedInstances();
        $second = Blade::render(self::PAGE);

        $this->assertSame($first, $second);
        $this->assertStringContainsString('id="row_1_id"', $first);
        $this->assertStringContainsString('id="row_2_id"', $first);
        $this->assertStringContainsString('id="col_1_id"', $first);
        $this->assertStringContainsString('id="input_1_id"', $first);
    }

    public function test_ids_nao_se_repetem_na_mesma_requisicao(): void
    {
        $html = Blade::render(self::PAGE . self::PAGE);

        preg_match_all('/\sid="([^"]+)"/', $html, $matches);
        $this->assertSame($matches[1], array_values(array_unique($matches[1])));
    }

    public function test_nome_e_id_usam_contadores_separados(): void
    {
        $this->assertSame('row_1', ComponentIdPrefixEnum::ROW->generateName());
        $this->assertSame('row_1_id', ComponentIdPrefixEnum::ROW->generateId());
        $this->assertSame('row_2', ComponentIdPrefixEnum::ROW->generateName());
    }

    public function test_reset_zera_os_contadores(): void
    {
        $generator = $this->app->make(IdGenerator::class);
        $generator->id('x');
        $generator->reset();

        $this->assertSame('x_1_id', $generator->id('x'));
    }

    public function test_id_explicito_tem_precedencia(): void
    {
        $this->assertSame('meu', ComponentIdPrefixEnum::ROW->generateId('meu'));
    }
}
