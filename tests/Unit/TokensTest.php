<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Tests\Unit;

use Illuminate\Support\Facades\Blade;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use Softtan\BladeEssentials\Components\Field\Button;
use Softtan\BladeEssentials\Components\Field\Select;
use Softtan\BladeEssentials\Components\Misc\Kbd;
use Softtan\BladeEssentials\Components\Modal\Modal;
use Softtan\BladeEssentials\Enums\BadgeColorEnum;
use Softtan\BladeEssentials\Enums\ColorEnum;
use Softtan\BladeEssentials\Enums\SizeEnum;
use Softtan\BladeEssentials\Support\Ui\Tokens;
use Softtan\BladeEssentials\Tests\TestCase;

class TokensTest extends TestCase
{
    public function test_enum_e_texto_produzem_o_mesmo_valor(): void
    {
        $this->assertSame('danger', Tokens::color(ColorEnum::DANGER, 'color'));
        $this->assertSame('danger', Tokens::color('danger', 'color'));
        $this->assertSame('indigo', Tokens::color(BadgeColorEnum::INDIGO, 'color'));
        $this->assertSame('lg', Tokens::oneOf(SizeEnum::LG, 'size', ['sm', 'lg']));
    }

    public function test_vazio_usa_o_padrao(): void
    {
        $this->assertSame('primary', Tokens::color(null, 'color', 'primary'));
        $this->assertSame('primary', Tokens::color('  ', 'color', 'primary'));
        $this->assertNull(Tokens::oneOf('', 'size', ['sm']));
    }

    public function test_cores_proprias_do_tema_sao_aceitas(): void
    {
        $this->assertSame('brand', Tokens::color('brand', 'color'));
        $this->assertSame('primary-subtle', Tokens::color('primary-subtle', 'color'));
        $this->assertSame('outline-primary', Tokens::color('outline-primary', 'color'));
    }

    /** @return iterable<string, array{string}> */
    public static function coresMalformadas(): iterable
    {
        yield 'espaço (injeta outra classe)' => ['primary d-none'];
        yield 'aspas' => ['primary" onclick="x'];
        yield 'começa com dígito' => ['1primary'];
        yield 'prefixo de classe' => ['.primary'];
    }

    #[DataProvider('coresMalformadas')]
    public function test_cor_malformada_e_rejeitada(string $value): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("valor inválido para 'color'");

        Tokens::color($value, 'color');
    }

    public function test_valor_fora_da_lista_informa_os_aceitos(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("blade-essentials: valor inválido para 'size': 'xxl'. Use um destes valores: sm, lg.");

        Tokens::oneOf('xxl', 'size', ['sm', 'lg']);
    }

    public function test_componentes_aceitam_enum(): void
    {
        $html = Blade::render('<x-field.button label="Ok" :color="$c" :size="$s" />', ['c' => ColorEnum::SUCCESS, 's' => SizeEnum::LG]);

        $this->assertStringContainsString('btn-success', $html);
        $this->assertStringContainsString('btn-lg', $html);
    }

    public function test_tamanho_invalido_nos_componentes_gera_excecao(): void
    {
        $cases = [
            'button' => static fn () => new Button(label: 'Ok', size: 'gigante'),
            'kbd (antes caía em sm sem aviso)' => static fn () => new Kbd(keys: 'ctrl+s', size: 'lg'),
            'modal' => static fn () => new Modal(size: 'gigante'),
            'select' => static fn () => new Select(name: 's', size: 'xl'),
        ];

        foreach ($cases as $label => $factory) {
            try {
                $factory();
                $this->fail("Esperava InvalidArgumentException: {$label}");
            } catch (InvalidArgumentException $e) {
                $this->assertStringContainsString("'size'", $e->getMessage(), $label);
            }
        }
    }

    public function test_modal_aceita_prefixo_enum_e_variantes_fullscreen(): void
    {
        $this->assertSame('modal-xl', (new Modal(size: 'modal-xl'))->sizeClass);
        $this->assertSame('modal-xl', (new Modal(size: SizeEnum::XL))->sizeClass);
        $this->assertSame('modal-fullscreen-md-down', (new Modal(size: 'fullscreen-md-down'))->sizeClass);
    }

    public function test_select_continua_aceitando_numero_de_linhas(): void
    {
        $select = new Select(name: 's', size: '10');

        $this->assertTrue($select->isHtmlSize);
        $this->assertSame('10', $select->size);
        $this->assertSame('sm', (new Select(name: 's', size: SizeEnum::SM))->size);
    }
}
