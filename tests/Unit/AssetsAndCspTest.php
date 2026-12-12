<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Tests\Unit;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ViewErrorBag;
use Softtan\BladeEssentials\Enums\IconeEnum;
use Softtan\BladeEssentials\Support\AssetSupport;
use Softtan\BladeEssentials\Support\Icons\IconAssetCatalog;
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
        $this->assertSame(IconAssetCatalog::jsFile(IconeEnum::FEATHER), $padrao['url']);
        $this->assertSame(IconAssetCatalog::integrity(IconeEnum::FEATHER), $padrao['integrity']);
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
        $this->assertStringContainsString('src="' . IconAssetCatalog::jsFile(IconeEnum::FEATHER) . '"', $html);
        $this->assertStringContainsString('integrity="' . IconAssetCatalog::integrity(IconeEnum::FEATHER) . '"', $html);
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
        $this->assertRendersScript($html, 'datepicker', ['getCursorPositionAfterMask']);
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

    // ── Cobertura de nonce em todos os componentes com script/style ────────

    /**
     * @return array<string, array{string}>
     */
    public static function componentesComAssets(): array
    {
        return [
            'phone' => ['<x-field.phone name="telefone" />'],
            'tags' => ['<x-field.tags name="tags" value="a, b" />'],
            'cep' => ['<x-field.cep name="cep" />'],
            'file' => ['<x-field.file name="anexo" accept=".pdf" :allowRemove="true" />'],
            'select-checkbox' => ['<x-field.select-checkbox name="perfis" :options="[\'a\' => \'A\']" />'],
            'money' => ['<x-field.money name="valor" />'],
            'select' => ['<x-field.select name="uf" :options="[\'SP\' => \'São Paulo\']" apiUrl="/api/:param" targetUpdate="cidade" />'],
            'cpf-cnpj' => ['<x-field.cpf-cnpj name="documento" />'],
            'email' => ['<x-field.email name="email" />'],
            'maps' => ['<x-maps name="local" latitude="-23.5" longitude="-46.6" />'],
            'markdown' => ['<x-field.markdown name="texto" placeholder="D\'Ávila" />'],
            'datepicker' => ['<x-field.datepicker name="data" />'],
            'datatable' => ['<x-datatable.table :headers="[\'Nome\']">x</x-datatable.table>'],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('componentesComAssets')]
    public function test_toda_tag_de_asset_recebe_nonce_e_nao_ha_handler_inline(string $template): void
    {
        View::share('cspNonce', self::NONCE);

        $html = $this->renderWithStacks($template);

        preg_match_all('/<(script|style|link)\b[^>]*>/i', $html, $tags);
        $this->assertNotEmpty($tags[0], 'O componente deveria emitir ao menos um asset.');

        foreach ($tags[0] as $tag) {
            $this->assertStringContainsString('nonce="' . self::NONCE . '"', $tag, "Tag sem nonce: {$tag}");
        }

        $this->assertDoesNotMatchRegularExpression('/\son[a-z]+\s*=\s*["\']/i', $html, 'Handlers inline são bloqueados pelo CSP.');
    }

    public function test_diretiva_essentials_nonce_sem_nonce_nao_emite_atributo(): void
    {
        $this->assertSame('<script >', Blade::render('<script @essentialsNonce>'));
    }

    public function test_diretiva_essentials_nonce_aceita_nonce_explicito_e_escapa(): void
    {
        $this->assertSame('<script nonce="a&quot;b">', Blade::render('<script @essentialsNonce($n)>', ['n' => 'a"b']));
    }

    public function test_markdown_configura_editor_por_atributos_e_sanitiza_preview(): void
    {
        $html = $this->renderWithStacks('<x-field.markdown name="texto" placeholder="D\'Ávila" readonly />');

        $this->assertStringContainsString('placeholder="D&#039;Ávila"', $html);
        $this->assertStringContainsString('data-be-markdown-readonly="true"', $html);
        $this->assertStringContainsString('dompurify@3.5.1/dist/purify.min.js', $html);
        $this->assertRendersScript($html, 'markdown', ['sanitizerFunction: sanitize', 'DOMPurify.sanitize', 'return escapeHtml(item.math)']);
    }
}
