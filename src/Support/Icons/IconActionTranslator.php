<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Support\Icons;

use Softtan\BladeEssentials\Enums\IconeEnum;
use Softtan\BladeEssentials\Support\AssetSupport;
use Softtan\BladeEssentials\Support\StringSupport;

/**
 * Traduz o nome de um ícone de ação para um rótulo em português ('bi-trash' => 'Excluir').
 *
 * Usado como tooltip/texto acessível padrão de botões e ícones. A aplicação amplia ou
 * substitui o dicionário em config('blade-essentials.icon_action_labels') sem alterar
 * esta classe; nomes desconhecidos viram texto legível ('cloud-upload' => 'Cloud upload').
 */
final class IconActionTranslator
{
    /** @var array<string, string> */
    private const LABELS = [
        'Visualizar' => 'eye eye-fill show view',
        'Ocultar' => 'eye-slash eye-slash-fill hide',
        'Editar' => 'pencil pencil-square pencil-fill edit edit-2 edit-3',
        'Excluir' => 'trash trash-fill trash2 trash3 trash3-fill delete remove',
        'Adicionar' => 'plus plus-lg plus-circle plus-circle-fill plus-square plus-square-fill add',
        'Confirmar' => 'check check-lg check-circle check-circle-fill check-square check2 check2-circle',
        'Fechar' => 'x x-lg x-circle x-circle-fill x-square close',
        'Filtrar' => 'filter funnel funnel-fill',
        'Pesquisar' => 'search magnifying-glass',
        'Baixar' => 'download arrow-down-tray',
        'Enviar' => 'upload arrow-up-tray',
        'Voltar' => 'arrow-left arrow-return-left chevron-left',
        'Avançar' => 'arrow-right chevron-right',
        'Imprimir' => 'printer printer-fill',
        'Copiar' => 'copy files',
        'Compartilhar' => 'share share-fill',
        'Redefinir Senha' => 'key key-fill',
        'Bloquear' => 'lock lock-fill',
        'Desbloquear' => 'unlock unlock-fill',
        'Aprovar' => 'person-check person-check-fill',
        'Reprovar' => 'person-x person-x-fill person-dash',
        'Segurança' => 'shield-check shield-lock',
        'Informação' => 'info-circle info',
        'Ajuda' => 'question-circle question',
        'Alerta' => 'exclamation-triangle exclamation-circle alert-triangle',
        'Conferência' => 'card-checklist clipboard-check',
        'Relatório' => 'file-earmark-bar-graph bar-chart bar-chart-2',
    ];

    /**
     * Índice nome-do-ícone => rótulo, montado uma vez por processo.
     *
     * @var array<string, string>|null
     */
    private static ?array $index = null;

    public static function translate(string $iconName): string
    {
        $name = strtolower(IconeEnum::getNameWithoutPrefix($iconName));

        $custom = AssetSupport::config('icon_action_labels');
        if (is_array($custom) && isset($custom[$name]) && is_string($custom[$name])) {
            return $custom[$name];
        }

        return self::index()[$name] ?? StringSupport::humanize($name);
    }

    /**
     * @return array<string, string>
     */
    private static function index(): array
    {
        if (self::$index === null) {
            self::$index = [];
            foreach (self::LABELS as $label => $names) {
                foreach (explode(' ', $names) as $name) {
                    self::$index[$name] = $label;
                }
            }
        }

        return self::$index;
    }
}
