<?php

declare(strict_types=1);

/*
 * Falha (exit 1) quando a cobertura de linhas do relatório clover fica abaixo do mínimo.
 *
 * Uso: php tests/tools/coverage-check.php build/coverage/clover.xml 70
 */

[$script, $file, $minimum] = $argv + [null, 'build/coverage/clover.xml', '70'];

if (!is_file($file)) {
    fwrite(STDERR, "Relatório de cobertura não encontrado: {$file}\n");
    exit(1);
}

$xml = simplexml_load_file($file);
$metrics = $xml !== false ? $xml->xpath('/coverage/project/metrics') : false;

if ($metrics === false || $metrics === null || $metrics === []) {
    fwrite(STDERR, "Relatório clover inválido: {$file}\n");
    exit(1);
}

$total = (int) $metrics[0]['statements'];
$covered = (int) $metrics[0]['coveredstatements'];
$percent = $total > 0 ? $covered / $total * 100 : 0.0;

printf("Cobertura de linhas: %.2f%% (%d/%d); mínimo: %s%%\n", $percent, $covered, $total, $minimum);

exit($percent + 1e-9 >= (float) $minimum ? 0 : 1);
