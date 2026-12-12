<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Tests\Unit;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\ServiceProvider;
use Softtan\BladeEssentials\BladeEssentialsServiceProvider;
use Softtan\BladeEssentials\Console\InstallCommand;
use Softtan\BladeEssentials\Support\Docs\DocsPublisher;
use Softtan\BladeEssentials\Tests\TestCase;

class DocsPublishingTest extends TestCase
{
    private string $project;

    /** Destino da config publicada (definido no boot, antes da troca de base path do teste). */
    private string $publishedConfig;

    private Filesystem $files;

    protected function setUp(): void
    {
        parent::setUp();

        $this->files = new Filesystem();
        $this->project = sys_get_temp_dir() . '/be-docs-' . bin2hex(random_bytes(4));
        $this->files->ensureDirectoryExists($this->project);
        $this->publishedConfig = (string) array_values(ServiceProvider::pathsToPublish(BladeEssentialsServiceProvider::class, 'blade-essentials-config'))[0];
        $this->assertFileDoesNotExist($this->publishedConfig, 'O teste não deve sobrescrever uma config existente.');
        $this->app->setBasePath($this->project);
    }

    protected function tearDown(): void
    {
        $this->files->deleteDirectory($this->project);
        $this->files->delete($this->publishedConfig);

        parent::tearDown();
    }

    private function publisher(?string $packageRoot = null): DocsPublisher
    {
        return new DocsPublisher($this->files, $packageRoot ?? dirname(__DIR__, 2));
    }

    public function test_copia_readme_changelog_upgrade_e_manual(): void
    {
        $written = $this->publisher()->publish($this->project . '/docs/blade-essentials');

        foreach (['README.md', 'CHANGELOG.md', 'UPGRADE.md', 'manual/README.md', 'manual/arquitetura.md', 'manual/fields/inputs.md', 'manual/datatable/datatable.md', '.version'] as $file) {
            $this->assertFileExists($this->project . '/docs/blade-essentials/' . $file);
        }
        $this->assertContains('manual/fields/overview.md', $written);
    }

    public function test_links_relativos_continuam_validos_na_copia(): void
    {
        $target = $this->project . '/docs/blade-essentials';
        $this->publisher()->publish($target);

        $broken = [];
        foreach ($this->files->allFiles($target) as $file) {
            if ($file->getExtension() !== 'md') {
                continue;
            }
            preg_match_all('/\]\(([^)\s#]+)(?:#[^)\s]*)?\)/', $file->getContents(), $matches);
            foreach ($matches[1] as $link) {
                if (preg_match('#^([a-z][a-z0-9+.-]*:|/)#i', $link)) {
                    continue;
                }
                if (! file_exists($file->getPath() . '/' . $link)) {
                    $broken[] = $file->getRelativePathname() . ' -> ' . $link;
                }
            }
        }

        // Links para arquivos fora da cópia apontam para o pacote em vendor/; aqui o "vendor" é o próprio repositório.
        $this->assertSame([], $broken);
    }

    public function test_reescreve_os_links_conforme_a_nova_posicao(): void
    {
        $package = $this->project . '/vendor/softtan/blade-essentials';
        $this->files->ensureDirectoryExists($package . '/docs/fields');
        $this->files->put($package . '/README.md', "[Campos](docs/fields/inputs.md#x) [Composer](composer.json) [Site](https://exemplo.com) [Topo](#topo)\n");
        $this->files->put($package . '/docs/fields/inputs.md', "[Início](../../README.md) [Arquitetura](../arquitetura.md) [Config](../../config/blade-essentials.php)\n");

        $target = $this->project . '/docs/blade-essentials';
        $this->publisher($package)->publish($target);

        $this->assertSame(
            "[Campos](manual/fields/inputs.md#x) [Composer](../../vendor/softtan/blade-essentials/composer.json) [Site](https://exemplo.com) [Topo](#topo)\n",
            $this->files->get($target . '/README.md'),
        );
        $this->assertSame(
            "[Início](../../README.md) [Arquitetura](../arquitetura.md) [Config](../../../../vendor/softtan/blade-essentials/config/blade-essentials.php)\n",
            $this->files->get($target . '/manual/fields/inputs.md'),
        );
    }

    public function test_paginas_removidas_do_pacote_somem_da_copia(): void
    {
        $target = $this->project . '/docs/blade-essentials';
        $this->files->ensureDirectoryExists($target . '/manual');
        $this->files->put($target . '/manual/antiga.md', 'x');

        $this->publisher()->publish($target);

        $this->assertFileDoesNotExist($target . '/manual/antiga.md');
    }

    public function test_comando_docs_respeita_if_outdated(): void
    {
        $this->artisan('blade-essentials:docs')->assertSuccessful();
        $this->assertFileExists($this->project . '/docs/blade-essentials/README.md');

        $this->files->put($this->project . '/docs/blade-essentials/README.md', 'editado');
        $this->artisan('blade-essentials:docs', ['--if-outdated' => true])->assertSuccessful();
        $this->assertSame('editado', $this->files->get($this->project . '/docs/blade-essentials/README.md'), 'Mesma versão: não copia de novo.');

        $this->files->put($this->project . '/docs/blade-essentials/.version', 'outra');
        $this->artisan('blade-essentials:docs', ['--if-outdated' => true])->assertSuccessful();
        $this->assertNotSame('editado', $this->files->get($this->project . '/docs/blade-essentials/README.md'));
    }

    public function test_install_publica_config_docs_e_registra_o_script_no_composer(): void
    {
        $this->files->put($this->project . '/composer.json', json_encode([
            'name' => 'acme/app',
            'scripts' => ['post-update-cmd' => ['@php artisan vendor:publish --tag=laravel-assets --ansi --force']],
        ]));

        $this->artisan('blade-essentials:install')->assertSuccessful();
        $this->artisan('blade-essentials:install')->assertSuccessful(); // idempotente

        $this->assertFileExists($this->publishedConfig);
        $this->assertFileExists($this->project . '/docs/blade-essentials/manual/README.md');

        $composer = json_decode($this->files->get($this->project . '/composer.json'), true);
        $this->assertSame(
            ['@php artisan vendor:publish --tag=laravel-assets --ansi --force', InstallCommand::COMPOSER_SCRIPT],
            $composer['scripts']['post-update-cmd'],
        );
        $this->assertSame([InstallCommand::COMPOSER_SCRIPT], $composer['scripts']['post-install-cmd']);
        $this->assertSame('acme/app', $composer['name']);
    }

    public function test_install_sem_script_no_composer(): void
    {
        $this->files->put($this->project . '/composer.json', '{"name": "acme/app"}');

        $this->artisan('blade-essentials:install', ['--no-composer-script' => true])->assertSuccessful();

        $this->assertSame('{"name": "acme/app"}', $this->files->get($this->project . '/composer.json'));
    }
}
