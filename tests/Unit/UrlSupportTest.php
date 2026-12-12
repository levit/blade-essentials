<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Tests\Unit;

use Illuminate\Support\Facades\Blade;
use Softtan\BladeEssentials\Support\UrlSupport;
use Softtan\BladeEssentials\Tests\TestCase;

class UrlSupportTest extends TestCase
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function urls(): array
    {
        return [
            'https' => ['https://softtan.com.br/a?b=1', 'https://softtan.com.br/a?b=1'],
            'relativa' => ['/clientes/1/edit', '/clientes/1/edit'],
            'âncora' => ['#topo', '#topo'],
            'protocol-relative' => ['//cdn.exemplo.com/x', '//cdn.exemplo.com/x'],
            'mailto' => ['mailto:contato@exemplo.com', 'mailto:contato@exemplo.com'],
            'tel' => ['tel:+5511999999999', 'tel:+5511999999999'],
            'javascript' => ['javascript:alert(1)', '#'],
            'javascript maiúsculo' => ['JaVaScRiPt:alert(1)', '#'],
            'javascript com tab' => ["java\tscript:alert(1)", '#'],
            'javascript com espaço inicial' => ['  javascript:alert(1)', '#'],
            'data' => ['data:text/html;base64,PHNjcmlwdD4=', '#'],
            'vbscript' => ['vbscript:msgbox(1)', '#'],
            'vazia' => ['', '#'],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('urls')]
    public function test_safe_href(string $input, string $expected): void
    {
        $this->assertSame($expected, UrlSupport::safeHref($input));
    }

    public function test_esquemas_permitidos_sao_configuraveis(): void
    {
        config(['blade-essentials.security.allowed_url_schemes' => ['https', 'whatsapp']]);

        $this->assertSame('whatsapp://send?phone=1', UrlSupport::safeHref('whatsapp://send?phone=1'));
        $this->assertSame('#', UrlSupport::safeHref('http://inseguro.com'));
    }

    public function test_link_e_botao_neutralizam_javascript(): void
    {
        $link = Blade::render('<x-misc.link :href="$u" label="Abrir" />', ['u' => 'javascript:alert(1)']);
        $button = Blade::render('<x-field.button type="link" :route="$u" label="Abrir" />', ['u' => 'javascript:alert(1)']);

        $this->assertStringNotContainsString('javascript:', $link);
        $this->assertStringContainsString('href="#"', $link);
        $this->assertStringNotContainsString('javascript:', $button);
    }
}
