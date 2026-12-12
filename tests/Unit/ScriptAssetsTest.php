<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Tests\Unit;

use Illuminate\Support\Facades\View;
use Softtan\BladeEssentials\Support\Assets\ScriptRegistry;
use Softtan\BladeEssentials\Tests\TestCase;

class ScriptAssetsTest extends TestCase
{
    public function test_rota_entrega_script_com_cache_imutavel_quando_versao_confere(): void
    {
        $version = app(ScriptRegistry::class)->version('cep');

        $response = $this->get('/blade-essentials/js/cep.js?v=' . $version);

        $response->assertOk();
        $this->assertStringStartsWith('application/javascript', (string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString('immutable', (string) $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('max-age=31536000', (string) $response->headers->get('Cache-Control'));
        $response->assertHeader('ETag', '"' . $version . '"');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertStringContainsString('formatCep', (string) file_get_contents($response->baseResponse->getFile()->getPathname()));
    }

    public function test_rota_sem_versao_usa_cache_curto(): void
    {
        $response = $this->get('/blade-essentials/js/cep.js');

        $response->assertOk();
        $this->assertStringNotContainsString('immutable', (string) $response->headers->get('Cache-Control'));
    }

    public function test_rota_responde_304_quando_etag_confere(): void
    {
        $version = app(ScriptRegistry::class)->version('maps');

        $this->get('/blade-essentials/js/maps.js', ['If-None-Match' => '"' . $version . '"'])->assertStatus(304);
    }

    public function test_rota_nao_define_cookies_de_sessao(): void
    {
        $response = $this->get('/blade-essentials/js/cep.js');

        $this->assertSame([], $response->headers->getCookies());
    }

    /**
     * @return array<string, array{string}>
     */
    public static function caminhosInvalidos(): array
    {
        return [
            'inexistente' => ['/blade-essentials/js/nao-existe.js'],
            'traversal codificado' => ['/blade-essentials/js/..%2F..%2Fcomposer.json'],
            'traversal' => ['/blade-essentials/js/../../composer.json'],
            'extensão diferente' => ['/blade-essentials/js/cep.php'],
            'maiúsculas' => ['/blade-essentials/js/CEP.js'],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('caminhosInvalidos')]
    public function test_rota_recusa_arquivos_fora_do_catalogo(string $uri): void
    {
        $this->get($uri)->assertNotFound();
    }

    public function test_registry_recusa_nomes_fora_do_padrao(): void
    {
        $registry = app(ScriptRegistry::class);

        $this->assertTrue($registry->has('select-checkbox'));
        $this->assertFalse($registry->has('../cep'));
        $this->assertFalse($registry->has('cep.js'));
        $this->assertFalse($registry->has(''));
    }

    public function test_tag_inclui_nonce_e_versao(): void
    {
        View::share('cspNonce', 'abc123');

        $tag = app(ScriptRegistry::class)->tag('phone');

        $this->assertMatchesRegularExpression('#^<script nonce="abc123" src="http://localhost/blade-essentials/js/phone\.js\?v=[a-f0-9]{12}"></script>$#', $tag);
    }

    public function test_modo_published_aponta_para_public_vendor(): void
    {
        config(['blade-essentials.scripts.mode' => 'published']);
        $this->app->forgetScopedInstances();

        $url = app(ScriptRegistry::class)->url('tags');

        $this->assertMatchesRegularExpression('#^http://localhost/vendor/blade-essentials/js/tags\.js\?v=[a-f0-9]{12}$#', $url);
    }

    public function test_versao_muda_quando_o_conteudo_muda(): void
    {
        $directory = sys_get_temp_dir() . '/be-scripts-' . bin2hex(random_bytes(4));
        mkdir($directory);
        file_put_contents($directory . '/demo.js', 'console.log(1);');

        $registry = new ScriptRegistry($directory, app(\Softtan\BladeEssentials\Support\Csp\NonceResolver::class));
        $first = $registry->version('demo');

        file_put_contents($directory . '/demo.js', 'console.log(2);');
        touch($directory . '/demo.js', time() + 5);
        clearstatcache();

        $this->assertNotSame($first, $registry->version('demo'));

        unlink($directory . '/demo.js');
        rmdir($directory);
    }

    public function test_todo_arquivo_js_do_pacote_e_usado_por_alguma_view(): void
    {
        $views = '';
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(dirname(__DIR__, 2) . '/resources/views')) as $file) {
            if ($file->isFile()) {
                $views .= file_get_contents($file->getPathname());
            }
        }

        foreach (glob(dirname(__DIR__, 2) . '/resources/js/*.js') ?: [] as $script) {
            $name = basename($script, '.js');
            $this->assertStringContainsString("@essentialsScript('{$name}')", $views, "{$name}.js não é carregado por nenhuma view.");
        }
    }
}
