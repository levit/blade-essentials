<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Support\Docs;

use Composer\InstalledVersions;
use Illuminate\Filesystem\Filesystem;

/**
 * Copia a documentação do pacote para o projeto que o usa (padrão: docs/blade-essentials).
 *
 *     docs/blade-essentials/
 *     ├── README.md       visão geral e instalação
 *     ├── CHANGELOG.md    histórico de versões
 *     ├── UPGRADE.md      guia de atualização entre versões
 *     └── manual/         manual de uso, por grupo de componente
 *
 * Os links entre os arquivos copiados continuam funcionando; links para arquivos do pacote que não são
 * copiados (composer.json, phpunit.xml...) passam a apontar para a pasta do pacote em vendor/.
 * O arquivo .version guarda a versão copiada, para a cópia ser refeita só quando o pacote muda.
 *
 * @internal Use os comandos blade-essentials:install e blade-essentials:docs.
 */
final class DocsPublisher
{
    public const PACKAGE = 'softtan/blade-essentials';

    private const ROOT_FILES = ['README.md', 'CHANGELOG.md', 'UPGRADE.md'];

    private const MARKER = '.version';

    public function __construct(
        private readonly Filesystem $files,
        private readonly string $packageRoot,
    ) {
    }

    /**
     * Copia (ou atualiza) a documentação em $target.
     *
     * @return list<string> arquivos escritos, relativos a $target
     */
    public function publish(string $target): array
    {
        $target = rtrim($target, '/\\');
        $written = [];

        // A pasta é gerida pelo pacote: o manual é recriado para não sobrar página removida.
        $this->files->deleteDirectory($target . '/manual');
        $this->files->ensureDirectoryExists($target);

        foreach (self::ROOT_FILES as $file) {
            $source = $this->packageRoot . '/' . $file;
            if ($this->files->isFile($source)) {
                $this->files->put($target . '/' . $file, $this->rewriteLinks($this->files->get($source), '', $target));
                $written[] = $file;
            }
        }

        $manual = $this->packageRoot . '/docs';
        if ($this->files->isDirectory($manual)) {
            foreach ($this->files->allFiles($manual) as $file) {
                $relative = str_replace('\\', '/', $file->getRelativePathname());
                $destination = $target . '/manual/' . $relative;
                $this->files->ensureDirectoryExists(dirname($destination));

                $content = $file->getExtension() === 'md'
                    ? $this->rewriteLinks($file->getContents(), 'docs/' . $relative, $target)
                    : $file->getContents();

                $this->files->put($destination, $content);
                $written[] = 'manual/' . $relative;
            }
        }

        $this->files->put($target . '/' . self::MARKER, $this->version() . "\n");

        return $written;
    }

    /** A cópia em $target corresponde à versão instalada do pacote? */
    public function isCurrent(string $target): bool
    {
        $marker = rtrim($target, '/\\') . '/' . self::MARKER;

        return $this->files->isFile($marker) && trim($this->files->get($marker)) === $this->version();
    }

    /** Versão instalada (com o commit, para detectar mudanças em versões de desenvolvimento). */
    public function version(): string
    {
        if (class_exists(InstalledVersions::class) && InstalledVersions::isInstalled(self::PACKAGE)) {
            return trim(InstalledVersions::getPrettyVersion(self::PACKAGE) . ' ' . (InstalledVersions::getReference(self::PACKAGE) ?? ''));
        }

        $changelog = $this->packageRoot . '/CHANGELOG.md';

        return 'dev ' . ($this->files->isFile($changelog) ? md5_file($changelog) : '');
    }

    /**
     * Ajusta os links relativos de um arquivo do pacote (caminho $sourcePath, relativo à raiz do pacote)
     * para a nova posição em $target.
     */
    private function rewriteLinks(string $markdown, string $sourcePath, string $target): string
    {
        $sourceDir = dirname($sourcePath === '' ? 'x' : $sourcePath);

        return (string) preg_replace_callback(
            '/(\]\()([^)\s#]+)((?:#[^)\s]*)?\))/',
            function (array $m) use ($sourceDir, $target): string {
                $link = $m[2];
                if (preg_match('#^([a-z][a-z0-9+.-]*:|/|\#)#i', $link)) {
                    return $m[0]; // URL absoluta, caminho absoluto ou âncora.
                }

                $packagePath = self::normalize(($sourceDir === '.' ? '' : $sourceDir . '/') . $link);
                $copied = $this->copiedPath($packagePath);
                $from = $this->copiedPath($sourceDir === '.' ? 'README.md' : $sourceDir . '/x') ?? '';

                $destination = $copied ?? $this->vendorPath($target) . '/' . $packagePath;

                return $m[1] . self::relative(dirname($from), $destination) . $m[3];
            },
            $markdown,
        );
    }

    /** Posição, dentro da cópia, de um arquivo do pacote; null se ele não é copiado. */
    private function copiedPath(string $packagePath): ?string
    {
        if (in_array($packagePath, self::ROOT_FILES, true)) {
            return $packagePath;
        }

        if ($packagePath === 'docs' || str_starts_with($packagePath, 'docs/')) {
            return 'manual' . substr($packagePath, 4);
        }

        return null;
    }

    /** Pasta do pacote em vendor/, relativa à pasta de destino. */
    private function vendorPath(string $target): string
    {
        return self::relative(self::normalize($target), self::normalize($this->packageRoot));
    }

    private static function normalize(string $path): string
    {
        $path = str_replace('\\', '/', $path);
        $absolute = str_starts_with($path, '/');
        $parts = [];
        foreach (explode('/', $path) as $part) {
            if ($part === '' || $part === '.') {
                continue;
            }
            if ($part === '..' && $parts !== [] && end($parts) !== '..') {
                array_pop($parts);
            } else {
                $parts[] = $part;
            }
        }

        return ($absolute ? '/' : '') . implode('/', $parts);
    }

    /** Caminho relativo de $fromDir até $to (ambos relativos à mesma base, ou ambos absolutos). */
    private static function relative(string $fromDir, string $to): string
    {
        $from = $fromDir === '.' || $fromDir === '' ? [] : explode('/', trim(self::normalize($fromDir), '/'));
        $dest = explode('/', trim(self::normalize($to), '/'));

        while ($from !== [] && $dest !== [] && $from[0] === $dest[0]) {
            array_shift($from);
            array_shift($dest);
        }

        return str_repeat('../', count($from)) . implode('/', $dest);
    }
}
