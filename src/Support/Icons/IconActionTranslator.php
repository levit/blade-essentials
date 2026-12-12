<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Support\Icons;

use Softtan\BladeEssentials\Enums\IconeEnum;
use Softtan\BladeEssentials\Support\AssetSupport;
use Softtan\BladeEssentials\Support\I18n;
use Softtan\BladeEssentials\Support\StringSupport;

/**
 * Traduz o nome de um ícone de ação para um rótulo no idioma configurado
 * ('bi-trash' => 'Excluir' / 'Delete' / 'Eliminar').
 *
 * Usado como tooltip/texto acessível padrão de botões e ícones. Cada ação tem uma
 * chave (ex.: 'delete') com os nomes de ícone que a representam; o texto vem de
 * lang/{idioma}/actions.php. A aplicação amplia ou substitui os rótulos em
 * config('blade-essentials.icon_action_labels') sem alterar esta classe; nomes
 * desconhecidos viram texto legível ('cloud-upload' => 'Cloud upload').
 */
final class IconActionTranslator
{
    /**
     * Ação => nomes de ícone (sem prefixo) que a representam.
     *
     * @var array<string, string>
     */
    private const ACTIONS = [
        'view' => 'eye eye-fill show view',
        'hide' => 'eye-slash eye-slash-fill hide',
        'edit' => 'pencil pencil-square pencil-fill edit edit-2 edit-3',
        'delete' => 'trash trash-fill trash2 trash3 trash3-fill delete remove',
        'add' => 'plus plus-lg plus-circle plus-circle-fill plus-square plus-square-fill add',
        'confirm' => 'check check-lg check-circle check-circle-fill check-square check2 check2-circle',
        'close' => 'x x-lg x-circle x-circle-fill x-square close',
        'filter' => 'filter funnel funnel-fill',
        'search' => 'search magnifying-glass',
        'download' => 'download arrow-down-tray',
        'upload' => 'upload arrow-up-tray',
        'back' => 'arrow-left arrow-return-left chevron-left',
        'next' => 'arrow-right chevron-right',
        'print' => 'printer printer-fill',
        'copy' => 'copy files',
        'share' => 'share share-fill',
        'reset_password' => 'key key-fill',
        'lock' => 'lock lock-fill',
        'unlock' => 'unlock unlock-fill',
        'approve' => 'person-check person-check-fill',
        'reject' => 'person-x person-x-fill person-dash',
        'security' => 'shield-check shield-lock',
        'information' => 'info-circle info',
        'help' => 'question-circle question',
        'alert' => 'exclamation-triangle exclamation-circle alert-triangle',
        'checklist' => 'card-checklist clipboard-check',
        'report' => 'file-earmark-bar-graph bar-chart bar-chart-2',
    ];

    /**
     * Índice nome-do-ícone => ação, montado uma vez por processo.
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

        $action = self::index()[$name] ?? null;

        return $action !== null ? I18n::get("actions.{$action}") : StringSupport::humanize($name);
    }

    /**
     * @return array<string, string>
     */
    private static function index(): array
    {
        if (self::$index === null) {
            self::$index = [];
            foreach (self::ACTIONS as $action => $names) {
                foreach (explode(' ', $names) as $name) {
                    self::$index[$name] = $action;
                }
            }
        }

        return self::$index;
    }
}
