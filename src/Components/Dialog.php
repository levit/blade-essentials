<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Softtan\BladeEssentials\Support\I18n;

/**
 * Diálogo único da aplicação para avisos, perguntas e um campo de preenchimento.
 *
 * Vai uma vez no layout, fora de qualquer formulário. O comportamento fica em
 * resources/js/dialog.js (window.Dialog e os atributos data-confirm e data-prompt).
 * Formulários completos continuam no <x-modal>.
 */
final class Dialog extends Component
{
    public function __construct(
        public string $id = 'blade-essentials-dialog',
        public string $alertTitle = I18n::AUTO,
        public string $confirmTitle = I18n::AUTO,
        public string $promptTitle = I18n::AUTO,
        public string $okLabel = I18n::AUTO,
        public string $confirmLabel = I18n::AUTO,
        public string $cancelLabel = I18n::AUTO,
        public string $closeLabel = I18n::AUTO,
    ) {
        $this->alertTitle = (string) I18n::auto($alertTitle, 'components.dialog.alert_title');
        $this->confirmTitle = (string) I18n::auto($confirmTitle, 'components.dialog.confirm_title');
        $this->promptTitle = (string) I18n::auto($promptTitle, 'components.dialog.prompt_title');
        $this->okLabel = (string) I18n::auto($okLabel, 'components.dialog.ok');
        $this->confirmLabel = (string) I18n::auto($confirmLabel, 'actions.confirm');
        $this->cancelLabel = (string) I18n::auto($cancelLabel, 'components.dialog.cancel');
        $this->closeLabel = (string) I18n::auto($closeLabel, 'actions.close');
    }

    public function render(): View
    {
        return view('blade-essentials::dialog');
    }
}
