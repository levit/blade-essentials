<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Tests;

use Illuminate\Support\Facades\Route;
use Orchestra\Testbench\TestCase as OrchestraTestCase;
use Softtan\BladeEssentials\BladeEssentialsServiceProvider;

abstract class TestCase extends OrchestraTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (!class_exists(\App\Enums\ComponentIdPrefixEnum::class)) {
            class_alias(\Softtan\BladeEssentials\Enums\ComponentIdPrefixEnum::class, 'App\\Enums\\ComponentIdPrefixEnum');
        }

        if (!class_exists('App\\Models\\User')) {
            eval('namespace App\Models; class User extends \Illuminate\Foundation\Auth\User { protected $guarded = []; }');
        }

        if (!class_exists('App\\Models\\Instituicao')) {
            eval('namespace App\Models; class Instituicao extends \Illuminate\Database\Eloquent\Model { protected $guarded = []; }');
        }

        if (!class_exists('App\\Models\\Modulo')) {
            eval('namespace App\Models; class Modulo extends \Illuminate\Database\Eloquent\Model { protected $guarded = []; }');
        }

        if (!class_exists('App\\Services\\MenuService')) {
            eval('namespace App\Services; class MenuService {}');
        }

        $this->app['view']->addLocation(__DIR__ . '/fixtures/views');

        Route::get('/parceiros/{id}', fn () => 'show')->name('parceiros.show');
        Route::get('/parceiros/{id}/edit', fn () => 'edit')->name('parceiros.edit');
        Route::delete('/parceiros/{id}', fn () => 'delete')->name('parceiros.delete');

        Route::get('/cargos', fn () => 'list')->name('cargos.list');
        Route::post('/cargos', fn () => 'store')->name('cargos.store');
        Route::get('/cargos/create', fn () => 'create')->name('cargos.create');
    }

    /**
     * Garante que o HTML referencia o script do pacote (com versão) e que o arquivo
     * contém os trechos esperados.
     *
     * @param  list<string>  $needles
     */
    protected function assertRendersScript(string $html, string $name, array $needles = []): void
    {
        $this->assertMatchesRegularExpression(
            '#<script[^>]*\ssrc="[^"]*/blade-essentials/js/' . preg_quote($name, '#') . '\.js\?v=[a-f0-9]{12}"#',
            $html,
            "O HTML deveria carregar o script '{$name}.js' do pacote."
        );

        $source = (string) file_get_contents(dirname(__DIR__) . '/resources/js/' . $name . '.js');
        foreach ($needles as $needle) {
            $this->assertStringContainsString($needle, $source, "'{$name}.js' deveria conter '{$needle}'.");
        }
    }

    protected function getPackageProviders($app): array
    {
        return [
            BladeEssentialsServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', 'base64:m+Pjl13q9Vw2k9p1sF4G8H8L1a3M5N7Q9U1V3W5Y7Z0=');
    }
}
