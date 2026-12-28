<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\ServiceProvider;
use Softtan\BladeEssentials\Console\DocsCommand;
use Softtan\BladeEssentials\Console\InstallCommand;
use Softtan\BladeEssentials\Support\Docs\DocsPublisher;
use Softtan\BladeEssentials\Http\Controllers\ScriptController;
use Softtan\BladeEssentials\Support\Assets\ScriptRegistry;
use Softtan\BladeEssentials\Support\AssetSupport;
use Softtan\BladeEssentials\Support\Csp\NonceResolver;
use Softtan\BladeEssentials\Support\Forms\ButtonRouteResolver;
use Softtan\BladeEssentials\Support\Forms\ConventionButtonRouteResolver;
use Softtan\BladeEssentials\Support\Forms\FormContext;
use Softtan\BladeEssentials\Support\IdGenerator;
use Softtan\BladeEssentials\Support\Forms\Required\DatabaseSchemaSource;
use Softtan\BladeEssentials\Support\Forms\Required\RequiredFieldResolver;
use Softtan\BladeEssentials\Support\Forms\Required\RequiredSource;
use Softtan\BladeEssentials\Support\Forms\Required\ValidationRulesSource;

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

        // Dialog
        'dialog' => \Softtan\BladeEssentials\Components\Dialog::class,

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

        // CSP: resolvido a cada uso (barato) para respeitar o nonce da requisição corrente.
        $this->app->bind(NonceResolver::class, static fn (Application $app): NonceResolver => new NonceResolver(
            $app,
            (array) AssetSupport::config('csp'),
        ));

        $this->app->scoped(ScriptRegistry::class, static fn (Application $app): ScriptRegistry => new ScriptRegistry(
            dirname(__DIR__) . '/resources/js',
            $app->make(NonceResolver::class),
            (string) AssetSupport::config('scripts.mode'),
        ));

        // Documentação copiada para o projeto (docs/blade-essentials).
        $this->app->bind(DocsPublisher::class, static fn (Application $app): DocsPublisher => new DocsPublisher(
            $app->make(Filesystem::class),
            dirname(__DIR__),
        ));

        // Ids sequenciais por requisição (HTML determinístico; ver Support\IdGenerator).
        $this->app->scoped(IdGenerator::class);

        // Botões de formulário: a classe configurada decide a URL de cada botão.
        $this->app->bind(ConventionButtonRouteResolver::class, static fn (Application $app): ConventionButtonRouteResolver => new ConventionButtonRouteResolver(
            $app->make('url'),
            $app->bound('session.store') ? $app->make('session.store') : null,
            is_string($key = AssetSupport::config('form.list_filters_session_key')) ? $key : null,
        ));
        $this->app->bind(ButtonRouteResolver::class, static fn (Application $app): ButtonRouteResolver => $app->make(
            (string) (AssetSupport::config('form.button_route_resolver') ?: ConventionButtonRouteResolver::class),
        ));

        // Formulários: estado e memoização por requisição ('scoped' é renovado pelo Octane e pelas filas).
        $this->app->scoped(FormContext::class);
        $this->app->scoped(ValidationRulesSource::class);
        $this->app->singleton(DatabaseSchemaSource::class, static fn (Application $app): DatabaseSchemaSource => new DatabaseSchemaSource(
            $app->make('cache')->store(),
            array_values((array) AssetSupport::config('required.ignored_columns')),
        ));
        $this->app->scoped(RequiredFieldResolver::class, static fn (Application $app): RequiredFieldResolver => new RequiredFieldResolver(
            $app->make(FormContext::class),
            array_map(
                static fn (string $source): RequiredSource => $app->make($source),
                array_values((array) AssetSupport::config('required.sources')),
            ),
        ));
    }

    public function boot(): void
    {
        // 1. Views do pacote no namespace 'blade-essentials' (ex.: view('blade-essentials::field.input')).
        //    A pasta components/ vem primeiro; resources/views atende 'blade-essentials::layouts.app'.
        //    Overrides da aplicação em resources/views/vendor/blade-essentials têm precedência.
        $this->loadViewsFrom([
            __DIR__ . '/../resources/views/components',
            __DIR__ . '/../resources/views',
        ], 'blade-essentials');

        // Traduções em lang/{pt_BR,en,es}; idioma escolhido em blade-essentials.locale (ver I18n).
        // Overrides da aplicação em lang/vendor/blade-essentials têm precedência.
        $this->loadTranslationsFrom(__DIR__ . '/../lang', 'blade-essentials');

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

        // 4. @essentialsNonce: emite nonce="..." do CSP em <script>/<style>/<link> (vazio sem nonce).
        //    Aceita um nonce explícito opcional: @essentialsNonce($cspNonce ?? null).
        Blade::directive('essentialsNonce', static fn (string $expression): string => '<?php echo \\' . AssetSupport::class
            . '::nonceAttribute(' . ($expression !== '' ? $expression : 'null') . '); ?>');

        // 5. @essentialsScript('nome'): <script src> de um arquivo de resources/js, com nonce e versão.
        Blade::directive('essentialsScript', static fn (string $expression): string => '<?php echo app(\\' . ScriptRegistry::class
            . '::class)->tag(' . $expression . '); ?>');

        // 6. Rota que entrega os scripts do pacote (modo 'route'), fora do grupo 'web': sem sessão/cookies.
        if (AssetSupport::config('scripts.mode') === 'route' && ! $this->app->routesAreCached()) {
            Route::get(trim((string) AssetSupport::config('scripts.route_prefix'), '/') . '/{file}', ScriptController::class)
                ->where('file', '[a-z0-9-]+\\.js')
                ->middleware((array) AssetSupport::config('scripts.middleware'))
                ->name('blade-essentials.script');
        }

        // 7. Publicações via vendor:publish e comandos de instalação
        if ($this->app->runningInConsole()) {
            $this->commands([InstallCommand::class, DocsCommand::class]);

            $this->publishes([
                __DIR__ . '/../config/blade-essentials.php' => config_path('blade-essentials.php'),
            ], 'blade-essentials-config');

            $this->publishes([
                __DIR__ . '/../resources/views/components' => resource_path('views/vendor/blade-essentials'),
                __DIR__ . '/../resources/views/layouts' => resource_path('views/vendor/blade-essentials/layouts'),
            ], 'blade-essentials-views');

            $this->publishes([
                __DIR__ . '/../lang' => $this->app->langPath('vendor/blade-essentials'),
            ], 'blade-essentials-lang');

            // Para scripts.mode = 'published' (servidos pelo servidor web, sem passar pelo PHP).
            $this->publishes([
                __DIR__ . '/../resources/js' => public_path(ScriptRegistry::PUBLISHED_PATH),
            ], 'blade-essentials-assets');
        }
    }
}
