<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Tests\Unit;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ViewErrorBag;
use Softtan\BladeEssentials\Enums\IconeEnum;
use Softtan\BladeEssentials\Support\AssetSupport;
use Softtan\BladeEssentials\Tests\TestCase;

class AssetsAndCspTest extends TestCase
{
    private const string NONCE = 'nonce-de-teste-123';

    protected function setUp(): void
    {
        parent::setUp();

        View::share('errors', new ViewErrorBag());
    }

    private function renderWithStacks(string $template, array $data = []): string
    {
        return Blade::render($template . "\n@stack('styles')\n@stack('scripts')", $data);
    }

    // ── AssetSupport ────────────────────────────────────────────────────────

    public function test_nonce_retorna_null_sem_nonce_disponivel(): void
    {
        $this->assertNull(AssetSupport::nonce());
    }

    public function test_nonce_ignora_string_vazia_compartilhada_e_usa_atributo_da_requisicao(): void
    {
        View::share('cspNonce', '');
        request()->attributes->set('csp_nonce', self::NONCE);

        $this->assertSame(self::NONCE, AssetSupport::nonce());
    }

    public function test_nonce_prioriza_variavel_compartilhada_com_o_blade(): void
    {
        View::share('cspNonce', self::NONCE);
        $this->app->instance('csp-nonce', 'outro-nonce');

        $this->assertSame(self::NONCE, AssetSupport::nonce());
    }

    public function test_nonce_usa_binding_do_container_configurado(): void
    {
        $this->app->instance('csp-nonce', self::NONCE);

        $this->assertSame(self::NONCE, AssetSupport::nonce());
    }

    public function test_url_padrao_e_cdn_e_caminho_relativo_e_resolvido_com_asset(): void
    {
        $this->assertSame('https://cdn.jsdelivr.net/npm/flatpickr', AssetSupport::url('flatpickr.js'));

        config(['blade-essentials.assets.flatpickr.js' => 'vendor/flatpickr/flatpickr.min.js']);

        $this->assertSame(asset('vendor/flatpickr/flatpickr.min.js'), AssetSupport::url('flatpickr.js'));
    }

    public function test_url_null_desativa_e_chave_ausente_cai_no_padrao_do_pacote(): void
    {
        // Config da aplicação com 'assets' parcial: mergeConfigFrom não mescla níveis internos.
        config(['blade-essentials.assets' => ['flatpickr' => ['css' => null]]]);

        $this->assertNull(AssetSupport::url('flatpickr.css'));
        $this->assertSame('https://cdn.jsdelivr.net/npm/flatpickr', AssetSupport::url('flatpickr.js'));
        $this->assertNotNull(AssetSupport::url('simple_datatables.js'));
    }

    public function test_integrity_e_list_normalizam_entradas(): void
    {
        $this->assertStringStartsWith('sha384-', (string) AssetSupport::integrity('easymde.js'));
        $this->assertCount(2, AssetSupport::list('easymde.icon_css'));

        config(['blade-essentials.assets.easymde.icon_css' => []]);
        $this->assertSame([], AssetSupport::list('easymde.icon_css'));

        config(['blade-essentials.assets.easymde.icon_css' => 'vendor/fa/all.css']);
        $this->assertSame([['url' => asset('vendor/fa/all.css'), 'integrity' => null]], AssetSupport::list('easymde.icon_css'));
    }

    public function test_icon_usa_padrao_do_enum_com_sri_e_respeita_sobrescrita(): void
    {
        $padrao = AssetSupport::icon(IconeEnum::FEATHER, 'js');
        $this->assertSame(IconeEnum::FEATHER->jsFile(), $padrao['url']);
        $this->assertSame(IconeEnum::FEATHER->integrity(), $padrao['integrity']);
        $this->assertSame(['url' => null, 'integrity' => null], AssetSupport::icon(IconeEnum::FEATHER, 'css'));

        config(['blade-essentials.assets.icons' => [
            'feather' => ['js' => null],
            'fontawesome' => ['css' => null, 'js' => 'vendor/font-awesome/js/all.min.js'],
        ]]);

        $this->assertNull(AssetSupport::icon(IconeEnum::FEATHER, 'js')['url']);
        $this->assertNull(AssetSupport::icon(IconeEnum::FONTAWESOME, 'css')['url']);
        $this->assertSame(
            ['url' => asset('vendor/font-awesome/js/all.min.js'), 'integrity' => null],
            AssetSupport::icon(IconeEnum::FONTAWESOME, 'js'),
        );
    }

    // ── Componentes ─────────────────────────────────────────────────────────

    public function test_icone_aplica_nonce_e_sri_no_asset_padrao(): void
    {
        View::share('cspNonce', self::NONCE);

        $html = $this->renderWithStacks('<x-misc.icone icon="fea-user" />');

        $this->assertStringContainsString('nonce="' . self::NONCE . '"', $html);
        $this->assertStringContainsString('src="' . IconeEnum::FEATHER->jsFile() . '"', $html);
        $this->assertStringContainsString('integrity="' . IconeEnum::FEATHER->integrity() . '"', $html);
    }

    public function test_icone_nao_carrega_asset_desativado_na_config(): void
    {
        config(['blade-essentials.assets.icons' => ['feather' => ['js' => null]]]);

        $html = $this->renderWithStacks('<x-misc.icone icon="fea-user" />');

        $this->assertStringContainsString('data-feather="user"', $html);
        $this->assertStringNotContainsString('<script', $html);
    }

    public function test_datepicker_usa_assets_configurados_e_nonce(): void
    {
        View::share('cspNonce', self::NONCE);
        config(['blade-essentials.assets.flatpickr' => [
            'css' => 'vendor/flatpickr/flatpickr.min.css',
            'js' => 'vendor/flatpickr/flatpickr.min.js',
            'locale_pt' => null,
        ]]);

        $html = $this->renderWithStacks('<x-field.datepicker name="data_prova" />');

        $this->assertStringContainsString('href="' . asset('vendor/flatpickr/flatpickr.min.css') . '"', $html);
        $this->assertStringContainsString('src="' . asset('vendor/flatpickr/flatpickr.min.js') . '"', $html);
        $this->assertStringNotContainsString('l10n/pt.js', $html);
        $this->assertStringNotContainsString('cdn.jsdelivr.net', $html);
        $this->assertStringContainsString('<script nonce="' . self::NONCE . '"', $html);
        $this->assertStringContainsString('getCursorPositionAfterMask', $html);
    }

    public function test_datepicker_sem_nonce_nao_emite_atributo_vazio(): void
    {
        $html = $this->renderWithStacks('<x-field.datepicker name="data_prova" />');

        $this->assertStringNotContainsString('nonce=', $html);
        $this->assertStringContainsString('https://cdn.jsdelivr.net/npm/flatpickr', $html);
    }

    public function test_markdown_usa_assets_configurados_com_sri_e_nonce(): void
    {
        View::share('cspNonce', self::NONCE);
        config(['blade-essentials.assets.easymde.icon_css' => []]);

        $html = $this->renderWithStacks('<x-field.markdown name="conteudo" />');

        $this->assertStringContainsString('easymde.min.css', $html);
        $this->assertStringContainsString('integrity="' . AssetSupport::integrity('easymde.js') . '"', $html);
        $this->assertStringContainsString('auto-render.min.js', $html);
        $this->assertStringNotContainsString('font-awesome', $html);
        $this->assertStringContainsString('<style nonce="' . self::NONCE . '"', $html);
    }

    public function test_datatable_table_usa_assets_configurados_e_nonce(): void
    {
        View::share('cspNonce', self::NONCE);
        config(['blade-essentials.assets.simple_datatables' => [
            'css' => 'vendor/simple-datatables/style.css',
            'js' => 'vendor/simple-datatables/simple-datatables.js',
        ]]);

        $html = $this->renderWithStacks('<x-datatable.table id="tabela" :headers="[[\'label\' => \'Nome\']]">x</x-datatable.table>');

        $this->assertStringContainsString('href="' . asset('vendor/simple-datatables/style.css') . '"', $html);
        $this->assertStringContainsString('src="' . asset('vendor/simple-datatables/simple-datatables.js') . '"', $html);
        $this->assertStringContainsString('nonce="' . self::NONCE . '"', $html);
    }

    public function test_filters_emite_toggle_por_padrao_e_omite_quando_desativado(): void
    {
        $html = $this->renderWithStacks('<x-datatable.filters action="/cargos" />');
        $this->assertStringContainsString("toggleBtn.addEventListener('click'", $html);
    }

    public function test_filters_nao_emite_toggle_quando_desativado_na_config(): void
    {
        config(['blade-essentials.datatable.filters_toggle_script' => false]);

        $html = $this->renderWithStacks('<x-datatable.filters action="/cargos" />');

        $this->assertStringContainsString('filterSectionId', $html);
        $this->assertStringNotContainsString('addEventListener', $html);
    }

    public function test_image_usa_data_attribute_e_handler_com_nonce_sem_onerror_inline(): void
    {
        View::share('cspNonce', self::NONCE);

        $html = $this->renderWithStacks('<x-misc.image src="/logo.png" alt="Logo" fallbackText="Sem logo" />');

        $this->assertStringNotContainsString('onerror=', $html);
        $this->assertStringContainsString('data-has-fallback="true"', $html);
        $this->assertStringContainsString('<script nonce="' . self::NONCE . '"', $html);
        $this->assertStringContainsString('Sem logo', $html);
    }

    public function test_box_content_e_messages_aplicam_nonce(): void
    {
        View::share('cspNonce', self::NONCE);

        $html = $this->renderWithStacks('<x-box.content title="Caixa">x</x-box.content><x-misc.messages />');

        $this->assertStringContainsString('<style nonce="' . self::NONCE . '"', $html);
        $this->assertStringContainsString('<script nonce="' . self::NONCE . '"', $html);
    }
}
