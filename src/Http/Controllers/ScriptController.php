<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Http\Controllers;

use Illuminate\Http\Request;
use Softtan\BladeEssentials\Support\Assets\ScriptRegistry;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Entrega os scripts do pacote (resources/js) sem exigir vendor:publish.
 *
 * Só serve arquivos catalogados no ScriptRegistry. Com ?v igual à versão atual a
 * resposta é imutável por 1 ano; sem ela, cache curto. Suporta If-None-Match (304).
 *
 * @internal Detalhe de implementação: pode mudar sem aviso entre versões menores. Não use diretamente.
 */
final class ScriptController
{
    private const IMMUTABLE = 'public, max-age=31536000, immutable';

    private const REVALIDATE = 'public, max-age=3600';

    public function __invoke(Request $request, ScriptRegistry $scripts, string $file): Response
    {
        $name = substr($file, 0, -3);

        if (! str_ends_with($file, '.js') || ! $scripts->has($name)) {
            abort(404);
        }

        $version = $scripts->version($name);
        $etag = '"' . $version . '"';
        $headers = [
            'Content-Type' => 'application/javascript; charset=UTF-8',
            'Cache-Control' => $request->query('v') === $version ? self::IMMUTABLE : self::REVALIDATE,
            'ETag' => $etag,
            'X-Content-Type-Options' => 'nosniff',
        ];

        if (in_array($etag, $request->getETags(), true)) {
            return new Response('', Response::HTTP_NOT_MODIFIED, $headers);
        }

        return new BinaryFileResponse($scripts->path($name), Response::HTTP_OK, $headers, true, null, false, false);
    }
}
