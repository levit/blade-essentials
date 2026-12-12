<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class BladeEssentialsServiceProvider extends ServiceProvider
{
    /**
     * Mapeamento de componentes e seus respectivos aliases Blade.
     *
     * @var array<string, class-string>
     */
    protected array $components = [
        // Box
        'box.col' => \Softtan\BladeEssentials\Components\Box\Col::class,
        'box.content' => \Softtan\BladeEssentials\Components\Box\Content::class,
        'box.row' => \Softtan\BladeEssentials\Components\Box\Row::class,

        // Datatable
        'datatable.actions' => \Softtan\BladeEssentials\Components\Datatable\Actions::class,
        'datatable.cell' => \Softtan\BladeEssentials\Components\Datatable\Cell::class,
        'datatable.empty' => \Softtan\BladeEssentials\Components\Datatable\EmptyState::class,
        'datatable.empty-state' => \Softtan\BladeEssentials\Components\Datatable\EmptyState::class,
        'datatable.filters' => \Softtan\BladeEssentials\Components\Datatable\Filters::class,
        'datatable.header' => \Softtan\BladeEssentials\Components\Datatable\Header::class,
        'datatable.row' => \Softtan\BladeEssentials\Components\Datatable\Row::class,
        'datatable.table' => \Softtan\BladeEssentials\Components\Datatable\Table::class,

        // Field
        'field.button' => \Softtan\BladeEssentials\Components\Field\Button::class,
        'field.cep' => \Softtan\BladeEssentials\Components\Field\Cep::class,
        'field.checkbox' => \Softtan\BladeEssentials\Components\Field\Checkbox::class,
        'field.cpf-cnpj' => \Softtan\BladeEssentials\Components\Field\CpfCnpj::class,
        'field.datepicker' => \Softtan\BladeEssentials\Components\Field\Datepicker::class,
        'field.datetime' => \Softtan\BladeEssentials\Components\Field\Datetime::class,
        'field.email' => \Softtan\BladeEssentials\Components\Field\Email::class,
        'field.file' => \Softtan\BladeEssentials\Components\Field\File::class,
        'field.hidden' => \Softtan\BladeEssentials\Components\Field\Hidden::class,
        'field.image' => \Softtan\BladeEssentials\Components\Field\Image::class,
        'field.input' => \Softtan\BladeEssentials\Components\Field\Input::class,
        'field.input-group' => \Softtan\BladeEssentials\Components\Field\InputGroup::class,
        'field.ip' => \Softtan\BladeEssentials\Components\Field\Ip::class,
        'field.markdown' => \Softtan\BladeEssentials\Components\Field\Markdown::class,
        'field.money' => \Softtan\BladeEssentials\Components\Field\Money::class,
        'field.number' => \Softtan\BladeEssentials\Components\Field\Number::class,
        'field.phone' => \Softtan\BladeEssentials\Components\Field\Phone::class,
        'field.radio' => \Softtan\BladeEssentials\Components\Field\Radio::class,
        'field.select' => \Softtan\BladeEssentials\Components\Field\Select::class,
        'field.select-checkbox' => \Softtan\BladeEssentials\Components\Field\SelectCheckbox::class,
        'field.switch' => \Softtan\BladeEssentials\Components\Field\SwitchField::class,
        'switch' => \Softtan\BladeEssentials\Components\Field\SwitchField::class,
        'field.tags' => \Softtan\BladeEssentials\Components\Field\Tags::class,
        'field.textarea' => \Softtan\BladeEssentials\Components\Field\Textarea::class,
        'field.url' => \Softtan\BladeEssentials\Components\Field\Url::class,
        'field.user-agent' => \Softtan\BladeEssentials\Components\Field\UserAgent::class,

        // Form
        'form.actions' => \Softtan\BladeEssentials\Components\Form\Actions::class,
        'form.form' => \Softtan\BladeEssentials\Components\Form\Form::class,

        // Misc
        'misc.badge' => \Softtan\BladeEssentials\Components\Misc\Badge::class,
        'badge' => \Softtan\BladeEssentials\Components\Misc\Badge::class,
        'misc.icone' => \Softtan\BladeEssentials\Components\Misc\Icone::class,
        'misc.image' => \Softtan\BladeEssentials\Components\Misc\Image::class,
        'misc.ip' => \Softtan\BladeEssentials\Components\Misc\Ip::class,
        'misc.kbd' => \Softtan\BladeEssentials\Components\Misc\Kbd::class,
        'misc.label' => \Softtan\BladeEssentials\Components\Misc\Label::class,
        'misc.link' => \Softtan\BladeEssentials\Components\Misc\Link::class,
        'misc.messages' => \Softtan\BladeEssentials\Components\Misc\Messages::class,
        'misc.user-agent' => \Softtan\BladeEssentials\Components\Misc\UserAgent::class,

        // Modal
        'modal' => \Softtan\BladeEssentials\Components\Modal::class,
        'modal.modal' => \Softtan\BladeEssentials\Components\Modal\Modal::class,
        'modal.content' => \Softtan\BladeEssentials\Components\Modal\Content::class,

        // Window
        'window.content' => \Softtan\BladeEssentials\Components\Window\Content::class,
        'window.crud' => \Softtan\BladeEssentials\Components\Window\Crud::class,
        'window.header' => \Softtan\BladeEssentials\Components\Window\Header::class,
        'window.modal' => \Softtan\BladeEssentials\Components\Window\Modal::class,

        // Maps
        'maps' => \Softtan\BladeEssentials\Components\Maps::class,
    ];

    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/blade-essentials.php', 'blade-essentials');
    }

    public function boot(): void
    {
        // 1. Carrega as views e registra o diretório de componentes para resolução direta de view('components.*')
        $this->loadViewsFrom(__DIR__ . '/../resources/views/components', 'blade-essentials');
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'blade-essentials');
        $this->app['view']->addLocation(__DIR__ . '/../resources/views');

        // 2. Registro explícito de aliases no Blade (<x-field.*>, <x-misc.*>, <x-badge>, etc.)
        foreach ($this->components as $alias => $class) {
            Blade::component($class, $alias);
        }

        // 3. Mapeamento de namespaces no Blade (suporte a sintaxe com prefixo <x-field::*>)
        Blade::componentNamespace('Softtan\\BladeEssentials\\Components\\Field', 'field');
        Blade::componentNamespace('Softtan\\BladeEssentials\\Components\\Misc', 'misc');
        Blade::componentNamespace('Softtan\\BladeEssentials\\Components\\Datatable', 'datatable');
        Blade::componentNamespace('Softtan\\BladeEssentials\\Components\\Box', 'box');
        Blade::componentNamespace('Softtan\\BladeEssentials\\Components\\Window', 'window');
        Blade::componentNamespace('Softtan\\BladeEssentials\\Components\\Form', 'form');
        Blade::componentNamespace('Softtan\\BladeEssentials\\Components\\Modal', 'modal');

        // 4. Publicações via vendor:publish
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/blade-essentials.php' => config_path('blade-essentials.php'),
            ], 'blade-essentials-config');

            $this->publishes([
                __DIR__ . '/../resources/views' => resource_path('views/vendor/blade-essentials'),
            ], 'blade-essentials-views');

            $this->publishes([
                __DIR__ . '/../resources/css' => public_path('vendor/blade-essentials/css'),
                __DIR__ . '/../resources/js' => public_path('vendor/blade-essentials/js'),
            ], 'blade-essentials-assets');
        }
    }
}
