<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Tests\Unit;

use Illuminate\Support\Facades\Blade;
use Softtan\BladeEssentials\Enums\IconeEnum;
use Softtan\BladeEssentials\Support\Icons\IconActionTranslator;
use Softtan\BladeEssentials\Support\Icons\IconAssetCatalog;
use Softtan\BladeEssentials\Tests\TestCase;

class IconSupportTest extends TestCase
{
    /**
     * Dicionário original do IconeEnum::translateAction() (regressão da extração).
     *
     * @return array<string, array{string, string}>
     */
    public static function rotulosOriginais(): array
    {
        return [
            'eye' => ['eye', 'Visualizar'],
            'eye-fill' => ['eye-fill', 'Visualizar'],
            'show' => ['show', 'Visualizar'],
            'view' => ['view', 'Visualizar'],
            'eye-slash' => ['eye-slash', 'Ocultar'],
            'eye-slash-fill' => ['eye-slash-fill', 'Ocultar'],
            'hide' => ['hide', 'Ocultar'],
            'pencil' => ['pencil', 'Editar'],
            'pencil-square' => ['pencil-square', 'Editar'],
            'pencil-fill' => ['pencil-fill', 'Editar'],
            'edit' => ['edit', 'Editar'],
            'edit-2' => ['edit-2', 'Editar'],
            'edit-3' => ['edit-3', 'Editar'],
            'trash' => ['trash', 'Excluir'],
            'trash-fill' => ['trash-fill', 'Excluir'],
            'trash2' => ['trash2', 'Excluir'],
            'trash3' => ['trash3', 'Excluir'],
            'trash3-fill' => ['trash3-fill', 'Excluir'],
            'delete' => ['delete', 'Excluir'],
            'remove' => ['remove', 'Excluir'],
            'plus' => ['plus', 'Adicionar'],
            'plus-lg' => ['plus-lg', 'Adicionar'],
            'plus-circle' => ['plus-circle', 'Adicionar'],
            'plus-circle-fill' => ['plus-circle-fill', 'Adicionar'],
            'plus-square' => ['plus-square', 'Adicionar'],
            'plus-square-fill' => ['plus-square-fill', 'Adicionar'],
            'add' => ['add', 'Adicionar'],
            'check' => ['check', 'Confirmar'],
            'check-lg' => ['check-lg', 'Confirmar'],
            'check-circle' => ['check-circle', 'Confirmar'],
            'check-circle-fill' => ['check-circle-fill', 'Confirmar'],
            'check-square' => ['check-square', 'Confirmar'],
            'check2' => ['check2', 'Confirmar'],
            'check2-circle' => ['check2-circle', 'Confirmar'],
            'x' => ['x', 'Fechar'],
            'x-lg' => ['x-lg', 'Fechar'],
            'x-circle' => ['x-circle', 'Fechar'],
            'x-circle-fill' => ['x-circle-fill', 'Fechar'],
            'x-square' => ['x-square', 'Fechar'],
            'close' => ['close', 'Fechar'],
            'filter' => ['filter', 'Filtrar'],
            'funnel' => ['funnel', 'Filtrar'],
            'funnel-fill' => ['funnel-fill', 'Filtrar'],
            'search' => ['search', 'Pesquisar'],
            'magnifying-glass' => ['magnifying-glass', 'Pesquisar'],
            'download' => ['download', 'Baixar'],
            'arrow-down-tray' => ['arrow-down-tray', 'Baixar'],
            'upload' => ['upload', 'Enviar'],
            'arrow-up-tray' => ['arrow-up-tray', 'Enviar'],
            'arrow-left' => ['arrow-left', 'Voltar'],
            'arrow-return-left' => ['arrow-return-left', 'Voltar'],
            'chevron-left' => ['chevron-left', 'Voltar'],
            'arrow-right' => ['arrow-right', 'Avançar'],
            'chevron-right' => ['chevron-right', 'Avançar'],
            'printer' => ['printer', 'Imprimir'],
            'printer-fill' => ['printer-fill', 'Imprimir'],
            'copy' => ['copy', 'Copiar'],
            'files' => ['files', 'Copiar'],
            'share' => ['share', 'Compartilhar'],
            'share-fill' => ['share-fill', 'Compartilhar'],
            'key' => ['key', 'Redefinir Senha'],
            'key-fill' => ['key-fill', 'Redefinir Senha'],
            'lock' => ['lock', 'Bloquear'],
            'lock-fill' => ['lock-fill', 'Bloquear'],
            'unlock' => ['unlock', 'Desbloquear'],
            'unlock-fill' => ['unlock-fill', 'Desbloquear'],
            'person-check' => ['person-check', 'Aprovar'],
            'person-check-fill' => ['person-check-fill', 'Aprovar'],
            'person-x' => ['person-x', 'Reprovar'],
            'person-x-fill' => ['person-x-fill', 'Reprovar'],
            'person-dash' => ['person-dash', 'Reprovar'],
            'shield-check' => ['shield-check', 'Segurança'],
            'shield-lock' => ['shield-lock', 'Segurança'],
            'info-circle' => ['info-circle', 'Informação'],
            'info' => ['info', 'Informação'],
            'question-circle' => ['question-circle', 'Ajuda'],
            'question' => ['question', 'Ajuda'],
            'exclamation-triangle' => ['exclamation-triangle', 'Alerta'],
            'exclamation-circle' => ['exclamation-circle', 'Alerta'],
            'alert-triangle' => ['alert-triangle', 'Alerta'],
            'card-checklist' => ['card-checklist', 'Conferência'],
            'clipboard-check' => ['clipboard-check', 'Conferência'],
            'file-earmark-bar-graph' => ['file-earmark-bar-graph', 'Relatório'],
            'bar-chart' => ['bar-chart', 'Relatório'],
            'bar-chart-2' => ['bar-chart-2', 'Relatório'],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('rotulosOriginais')]
    public function test_tradutor_preserva_o_dicionario_original(string $icone, string $rotulo): void
    {
        $this->assertSame($rotulo, IconActionTranslator::translate($icone));
        $this->assertSame($rotulo, IconActionTranslator::translate('bi-' . $icone), 'Prefixo da biblioteca deve ser ignorado.');
    }

    public function test_nome_desconhecido_vira_texto_legivel(): void
    {
        $this->assertSame(\Softtan\BladeEssentials\Support\StringSupport::humanize('cloud-upload'), IconActionTranslator::translate('bi-cloud-upload'));
    }

    public function test_dicionario_pode_ser_ampliado_e_sobrescrito_pela_config(): void
    {
        config(['blade-essentials.icon_action_labels' => ['cloud-upload' => 'Importar', 'trash' => 'Remover']]);

        $this->assertSame('Importar', IconActionTranslator::translate('bi-cloud-upload'));
        $this->assertSame('Remover', IconActionTranslator::translate('trash'));
        $this->assertStringContainsString('Importar', Blade::render('<x-field.button icon="bi-cloud-upload" />'));
    }

    public function test_metodos_antigos_do_enum_delegam_para_os_novos_servicos(): void
    {
        foreach (IconeEnum::cases() as $biblioteca) {
            $this->assertSame(IconAssetCatalog::cssFile($biblioteca), $biblioteca->cssFile());
            $this->assertSame(IconAssetCatalog::jsFile($biblioteca), $biblioteca->jsFile());
            $this->assertSame(IconAssetCatalog::version($biblioteca), $biblioteca->version());
            $this->assertSame(IconAssetCatalog::integrity($biblioteca), $biblioteca->integrity());
            $this->assertSame(IconAssetCatalog::mediaType($biblioteca), $biblioteca->mediaType());
        }

        $this->assertSame('Excluir', IconeEnum::translateAction('bi-trash'));
    }

    public function test_cada_biblioteca_tem_ao_menos_um_asset(): void
    {
        foreach (IconeEnum::cases() as $biblioteca) {
            $arquivo = IconAssetCatalog::mediaType($biblioteca) === 'javascript'
                ? IconAssetCatalog::jsFile($biblioteca)
                : IconAssetCatalog::cssFile($biblioteca);

            $this->assertNotSame('', $arquivo, $biblioteca->value);
        }
    }
}
