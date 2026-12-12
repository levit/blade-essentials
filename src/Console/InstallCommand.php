<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Console;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;

/**
 * Instalação no projeto: publica a configuração, copia a documentação para docs/blade-essentials
 * e (opcional) registra no composer.json a atualização automática da documentação.
 */
final class InstallCommand extends Command
{
    /** Script incluído em post-update-cmd e post-install-cmd do composer.json do projeto. */
    public const COMPOSER_SCRIPT = '@php artisan blade-essentials:docs --if-outdated --ansi';

    protected $signature = 'blade-essentials:install
        {--force : Sobrescreve config/blade-essentials.php se já existir}
        {--no-composer-script : Não registra a atualização automática da documentação no composer.json}';

    protected $description = 'Instala o blade-essentials: configuração e documentação em docs/blade-essentials';

    public function handle(Filesystem $files): int
    {
        $this->call('vendor:publish', array_filter([
            '--tag' => 'blade-essentials-config',
            '--force' => (bool) $this->option('force'),
        ]));

        $this->call('blade-essentials:docs');

        if (! $this->option('no-composer-script')) {
            $this->registerComposerScript($files);
        }

        $this->components->info('blade-essentials instalado. Comece por docs/blade-essentials/README.md.');

        return self::SUCCESS;
    }

    /**
     * Inclui o comando de documentação em post-install-cmd e post-update-cmd, para a pasta acompanhar
     * cada composer install/update. Não mexe em nada além dessas duas listas.
     */
    private function registerComposerScript(Filesystem $files): void
    {
        $path = base_path('composer.json');
        if (! $files->isFile($path)) {
            return;
        }

        $composer = json_decode($files->get($path), true);
        if (! is_array($composer)) {
            $this->components->warn('composer.json ilegível: a atualização automática da documentação não foi registrada.');

            return;
        }

        $changed = false;
        foreach (['post-install-cmd', 'post-update-cmd'] as $event) {
            $scripts = (array) ($composer['scripts'][$event] ?? []);
            if (! in_array(self::COMPOSER_SCRIPT, $scripts, true)) {
                $scripts[] = self::COMPOSER_SCRIPT;
                $composer['scripts'][$event] = array_values($scripts);
                $changed = true;
            }
        }

        if (! $changed) {
            return;
        }

        $files->put($path, json_encode($composer, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "\n");
        $this->components->info('composer.json: a documentação será atualizada a cada composer install/update.');
    }
}
