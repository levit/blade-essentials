<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Tests\Unit;

use Illuminate\Support\Facades\Blade;
use Softtan\BladeEssentials\Tests\TestCase;

class DialogComponentTest extends TestCase
{
    public function test_renderiza_o_dialogo_com_textos_traduzidos_e_o_script(): void
    {
        config(['blade-essentials.locale' => 'pt_BR']);

        $html = Blade::render('<x-dialog />');

        $this->assertStringContainsString('data-be-dialog', $html);
        $this->assertStringContainsString('data-confirm-title="Confirmação"', $html);
        $this->assertStringContainsString('data-cancel-label="Cancelar"', $html);
        $this->assertRendersScript($html, 'dialog', ['data-confirm', 'data-prompt', 'window.Dialog']);
    }

    public function test_textos_podem_ser_trocados(): void
    {
        $html = Blade::render('<x-dialog id="meu" ok-label="Entendi" alert-title="<b>" />');

        $this->assertStringContainsString('id="meu"', $html);
        $this->assertStringContainsString('data-ok-label="Entendi"', $html);
        $this->assertStringContainsString('data-alert-title="&lt;b&gt;"', $html);
    }
}
