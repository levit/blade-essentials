<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Tests\Unit;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;
use InvalidArgumentException;
use Softtan\BladeEssentials\Components\Datatable\Table;
use Softtan\BladeEssentials\Support\Datatable\Column;
use Softtan\BladeEssentials\Tests\TestCase;

class DatatableColumnTest extends TestCase
{
    public function test_column_gera_os_atributos_do_th(): void
    {
        $html = Blade::render('<x-datatable.table :headers="$h" :jsDatatable="false" />', ['h' => [
            Column::make('Valor')->align('end')->width('120px')->class('fw-bold'),
            'Nome',
        ]]);

        $this->assertStringContainsString('<th class="fw-bold text-end" style="width: 120px;">Valor</th>', $html);
        $this->assertStringContainsString('<th >Nome</th>', $html);
    }

    public function test_array_continua_aceito(): void
    {
        $html = Blade::render('<x-datatable.table :headers="$h" :jsDatatable="false" />', ['h' => [
            ['label' => 'Ações', 'align' => 'center', 'width' => '10%'],
        ]]);

        $this->assertStringContainsString('<th class="text-center" style="width: 10%;">Ações</th>', $html);
    }

    public function test_label_e_escapado_e_html_ou_htmlable_nao(): void
    {
        $html = Blade::render('<x-datatable.table :headers="$h" :jsDatatable="false" />', ['h' => [
            ['label' => '<b>texto</b>'],
            ['html' => '<i class="bi bi-star"></i>'],
            new HtmlString('<em>htmlable</em>'),
        ]]);

        $this->assertStringContainsString('&lt;b&gt;texto&lt;/b&gt;', $html);
        $this->assertStringContainsString('<i class="bi bi-star"></i>', $html);
        $this->assertStringContainsString('<em>htmlable</em>', $html);
    }

    public function test_chave_com_erro_de_digitacao_e_rejeitada(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("chave desconhecida na coluna do datatable: 'aling'");

        Column::from(['label' => 'Valor', 'aling' => 'end']);
    }

    public function test_largura_que_injetaria_css_e_rejeitada(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Column::from(['label' => 'x', 'width' => '10px; background: url(https://x)']);
    }

    public function test_alinhamento_e_tipo_invalidos_sao_rejeitados(): void
    {
        foreach ([fn () => Column::make('x')->align('middle'), fn () => Column::make('x')->type('texto')] as $factory) {
            try {
                $factory();
                $this->fail('Esperava InvalidArgumentException.');
            } catch (InvalidArgumentException $e) {
                $this->assertStringContainsString('blade-essentials:', $e->getMessage());
            }
        }
    }

    public function test_ordenacao_por_tipo_ou_explicita(): void
    {
        $table = new Table(headers: [
            Column::make('Nome')->type('string'),
            Column::make('Foto'),
            ['label' => 'Ações', 'sortable' => false, 'type' => 'string'],
            Column::make('Livre')->sortable(),
        ], ordenavel: true);

        $this->assertSame([true, false, false, true], array_column($table->columnsJs, 'sortable'));
        $this->assertSame([false, false, false, false], array_column((new Table(headers: $table->columns))->columnsJs, 'sortable'), 'Tabela não ordenável.');
    }

    public function test_colspan_do_vazio_usa_o_numero_de_colunas(): void
    {
        $html = Blade::render('<x-datatable.table :headers="[\'A\', \'B\', \'C\']" :items="[]" :jsDatatable="false" />');

        $this->assertStringContainsString('colspan="3"', $html);
    }
}
