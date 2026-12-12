<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Console;

use Illuminate\Console\Command;
use Softtan\BladeEssentials\Support\Docs\DocsPublisher;

/**
 * Copia (ou atualiza) a documentação do pacote no projeto: README, CHANGELOG, UPGRADE e o manual de uso.
 */
final class DocsCommand extends Command
{
    protected $signature = 'blade-essentials:docs
        {--path= : Pasta de destino, relativa à raiz do projeto (padrão: blade-essentials.docs.path)}
        {--if-outdated : Só copia se a pasta não existe ou é de outra versão do pacote}';

    protected $description = 'Copia a documentação do blade-essentials para docs/blade-essentials do projeto';

    public function handle(DocsPublisher $publisher): int
    {
        $relative = trim((string) ($this->option('path') ?: config('blade-essentials.docs.path', 'docs/blade-essentials')), '/');
        $target = base_path($relative);

        if ($this->option('if-outdated') && $publisher->isCurrent($target)) {
            $this->components->info("Documentação em {$relative} já está na versão instalada.");

            return self::SUCCESS;
        }

        $written = $publisher->publish($target);

        $this->components->info(sprintf('Documentação do blade-essentials (%s) copiada para %s: %d arquivos.', $publisher->version(), $relative, count($written)));
        $this->components->bulletList([
            "{$relative}/README.md: visão geral e instalação",
            "{$relative}/manual/: manual de uso dos componentes",
            "{$relative}/CHANGELOG.md e UPGRADE.md: mudanças e guia de atualização",
        ]);
        $this->components->warn('A pasta é gerida pelo pacote e é sobrescrita a cada atualização: não edite esses arquivos.');

        return self::SUCCESS;
    }
}
