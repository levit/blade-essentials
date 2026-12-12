<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Tests\Unit;

use Illuminate\Support\Facades\Blade;
use PHPUnit\Framework\Attributes\DataProvider;
use Softtan\BladeEssentials\Support\Assets\ScriptRegistry;
use Softtan\BladeEssentials\Support\I18n;
use Softtan\BladeEssentials\Support\Icons\IconActionTranslator;
use Softtan\BladeEssentials\Support\UserAgentSupport;
use Softtan\BladeEssentials\Tests\TestCase;

class I18nTest extends TestCase
{
    /**
     * @return array<string, array{string, string|null}>
     */
    public static function codigosDeIdioma(): array
    {
        return [
            'exato' => ['es', 'es'],
            'caixa diferente' => ['PT_br', 'pt_BR'],
            'hífen' => ['pt-BR', 'pt_BR'],
            'variação regional' => ['es_AR', 'es'],
            'variação com hífen' => ['en-US', 'en'],
            'apelido pt' => ['pt', 'pt_BR'],
            'apelido pt_PT' => ['pt_PT', 'pt_BR'],
            'não suportado' => ['fr', null],
            'vazio' => ['', null],
        ];
    }

    #[DataProvider('codigosDeIdioma')]
    public function test_resolve_codigos_de_idioma(string $requested, ?string $expected): void
    {
        $this->assertSame($expected, I18n::resolve($requested));
    }

    public function test_padrao_e_portugues_mesmo_com_aplicacao_em_ingles(): void
    {
        app()->setLocale('en');

        $this->assertSame('pt_BR', I18n::locale());
        $this->assertStringContainsString('Selecione uma opção', Blade::render('<x-field.select name="uf" :options="[]" />'));
    }

    public function test_locale_nulo_segue_o_idioma_da_aplicacao(): void
    {
        config(['blade-essentials.locale' => null]);
        app()->setLocale('es_MX');

        $this->assertSame('es', I18n::locale());
        $this->assertStringContainsString('Seleccione una opción', Blade::render('<x-field.select name="uf" :options="[]" />'));
    }

    public function test_idioma_publicado_pela_aplicacao_e_aceito(): void
    {
        app('translator')->addLines([
            'components.common.close' => 'Fermer',
            'components.select.placeholder' => 'Choisissez une option',
        ], 'fr', 'blade-essentials');
        config(['blade-essentials.locale' => 'fr_CA']);

        $this->assertSame('fr', I18n::locale());
        $this->assertStringContainsString('Choisissez une option', Blade::render('<x-field.select name="uf" :options="[]" />'));
        // Chave ainda não traduzida no idioma novo: usa o idioma de reserva.
        $this->assertSame('Nenhum item disponível', I18n::get('components.select.empty'));
    }

    public function test_idioma_sem_traducao_usa_o_idioma_de_reserva(): void
    {
        config(['blade-essentials.locale' => 'fr', 'blade-essentials.fallback_locale' => 'en']);

        $this->assertSame('en', I18n::locale());
        $this->assertSame('Close', I18n::get('components.common.close'));
    }

    /**
     * @return array<string, array{string, string, string}>
     */
    public static function textosPorIdioma(): array
    {
        return [
            'select en' => ['en', '<x-field.select name="uf" :options="[]" />', 'Select an option'],
            'select es' => ['es', '<x-field.select name="uf" :options="[]" />', 'Seleccione una opción'],
            'datatable vazio en' => ['en', '<x-datatable.empty />', 'No records found.'],
            'datatable vazio es' => ['es', '<x-datatable.empty />', 'No se encontraron registros.'],
            'email en' => ['en', '<x-field.email />', 'Please enter a valid email address.'],
            'tags es' => ['es', '<x-field.tags name="kw" />', 'Escriba y pulse coma'],
            'modal en' => ['en', '<x-modal id="m">x</x-modal>', 'aria-label="Close"'],
            'ip local es' => ['es', '<x-misc.ip ip="127.0.0.1" />', 'Dirección local / Servidor (127.0.0.1)'],
            'arquivo en' => ['en', '<x-field.file name="logo" />', 'Maximum size: 5 MB'],
            'mapa es' => ['es', '<x-maps />', 'Esperando la ubicación...'],
        ];
    }

    #[DataProvider('textosPorIdioma')]
    public function test_componentes_exibem_o_idioma_configurado(string $locale, string $blade, string $expected): void
    {
        config(['blade-essentials.locale' => $locale]);

        $this->assertStringContainsString($expected, Blade::render($blade));
    }

    public function test_texto_informado_no_componente_prevalece_sobre_a_traducao(): void
    {
        config(['blade-essentials.locale' => 'en']);

        $this->assertStringContainsString('Escolha a UF', Blade::render('<x-field.select name="uf" placeholder="Escolha a UF" :options="[]" />'));
    }

    public function test_placeholder_nulo_continua_sem_opcao_vazia(): void
    {
        $html = Blade::render('<x-field.select name="uf" :placeholder="null" :options="[\'SP\' => \'SP\']" />');

        $this->assertStringNotContainsString('<option value="">', $html);
    }

    public function test_rotulos_de_acao_sao_traduzidos_e_config_prevalece(): void
    {
        config(['blade-essentials.locale' => 'es']);
        $this->assertSame('Eliminar', IconActionTranslator::translate('bi-trash'));

        config(['blade-essentials.locale' => 'en']);
        $this->assertSame('Delete', IconActionTranslator::translate('bi-trash'));

        config(['blade-essentials.icon_action_labels' => ['trash' => 'Descartar']]);
        $this->assertSame('Descartar', IconActionTranslator::translate('bi-trash'));
    }

    public function test_aplicacao_pode_sobrescrever_textos(): void
    {
        app('translator')->addLines(['components.select.placeholder' => 'Escolha...'], 'pt_BR', 'blade-essentials');

        $this->assertStringContainsString('Escolha...', Blade::render('<x-field.select name="uf" :options="[]" />'));
    }

    public function test_script_recebe_textos_do_idioma_em_data_attribute(): void
    {
        config(['blade-essentials.locale' => 'es']);

        $tag = app(ScriptRegistry::class)->tag('select-checkbox');

        $this->assertMatchesRegularExpression('/data-be-i18n="([^"]+)"/', $tag);
        preg_match('/data-be-i18n="([^"]+)"/', $tag, $m);
        $texts = json_decode(html_entity_decode($m[1]), true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame('{count} seleccionados', $texts['count_selected']);
    }

    public function test_script_sem_textos_nao_recebe_atributo(): void
    {
        $this->assertStringNotContainsString('data-be-i18n', app(ScriptRegistry::class)->tag('phone'));
    }

    public function test_cache_do_user_agent_respeita_o_idioma(): void
    {
        config(['blade-essentials.locale' => 'pt_BR']);
        $this->assertSame('Desconhecido', UserAgentSupport::parse('')['os']);

        config(['blade-essentials.locale' => 'en']);
        $this->assertSame('Unknown', UserAgentSupport::parse('')['os']);
    }

    public function test_arquivos_de_idioma_tem_as_mesmas_chaves(): void
    {
        $root = dirname(__DIR__, 2) . '/lang';
        $files = array_map('basename', glob("{$root}/pt_BR/*.php") ?: []);
        $this->assertNotEmpty($files);

        foreach ($files as $file) {
            $reference = $this->flattenKeys(require "{$root}/pt_BR/{$file}");

            foreach (array_diff(I18n::SUPPORTED, ['pt_BR']) as $locale) {
                $this->assertFileExists("{$root}/{$locale}/{$file}");
                $keys = $this->flattenKeys(require "{$root}/{$locale}/{$file}");
                $this->assertSame($reference, $keys, "{$locale}/{$file} difere de pt_BR/{$file}");
            }
        }
    }

    /**
     * @param array<string, mixed> $tree
     * @return list<string>
     */
    private function flattenKeys(array $tree, string $prefix = ''): array
    {
        $keys = [];
        foreach ($tree as $key => $value) {
            if (is_array($value) && !array_is_list($value)) {
                array_push($keys, ...$this->flattenKeys($value, "{$prefix}{$key}."));
            } else {
                $keys[] = $prefix . $key;
            }
        }
        sort($keys);

        return $keys;
    }
}
