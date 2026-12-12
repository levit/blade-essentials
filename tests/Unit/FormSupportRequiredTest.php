<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Tests\Unit;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ViewErrorBag;
use Illuminate\Validation\Rule;
use Softtan\BladeEssentials\Support\FormSupport;
use Softtan\BladeEssentials\Support\Forms\FormBuilder;
use Softtan\BladeEssentials\Tests\TestCase;

class FormSupportRequiredTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        View::share('errors', new ViewErrorBag());
        FormSupport::clear();
        FormSupport::clearSchemaCache();
    }

    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
        $app['config']->set('cache.default', 'array');
    }

    // ── :form no componente ─────────────────────────────────────────────────

    public function test_componente_aceita_instancia_de_form_request(): void
    {
        $html = Blade::render('<x-field.input name="nome" :form="$form" />', ['form' => new ClienteRequestStub()]);

        $this->assertMatchesRegularExpression('/<input[^>]*\srequired/', $html);
    }

    public function test_componente_aceita_class_string_de_form_request(): void
    {
        $html = Blade::render('<x-field.input name="nome" :form="$form" />', ['form' => ClienteRequestStub::class]);

        $this->assertMatchesRegularExpression('/<input[^>]*\srequired/', $html);
    }

    public function test_componente_aceita_array_de_regras(): void
    {
        $html = Blade::render('<x-field.input name="apelido" :form="$form" />', ['form' => ['apelido' => 'required|string']]);

        $this->assertMatchesRegularExpression('/<input[^>]*\srequired/', $html);
    }

    public function test_componente_ignora_form_de_tipo_desconhecido(): void
    {
        $html = Blade::render('<x-field.input name="nome" :form="$form" :model="$model" />', [
            'form' => new \stdClass(),
            'model' => 'nao-e-um-model',
        ]);

        $this->assertDoesNotMatchRegularExpression('/<input[^>]*\srequired/', $html);
    }

    public function test_form_builder_com_request_class(): void
    {
        $builder = FormBuilder::create('Cliente', 'Novo', 'cargos')->setRequestClass(ClienteRequestStub::class);

        $this->assertTrue(FormSupport::isRequired('nome', null, $builder));
        $this->assertFalse(FormSupport::isRequired('observacao', null, $builder));
    }

    // ── Interpretação das regras ────────────────────────────────────────────

    public function test_campo_em_array_usa_regra_curinga(): void
    {
        $rules = [
            'contatos' => 'required|array',
            'contatos.*.email' => 'required|email',
            'contatos.*.telefone' => 'nullable|string',
        ];

        $this->assertTrue(FormSupport::isRequired('contatos[0][email]', null, $rules));
        $this->assertTrue(FormSupport::isRequired('contatos.3.email', null, $rules));
        $this->assertFalse(FormSupport::isRequired('contatos[0][telefone]', null, $rules));
    }

    public function test_campo_filho_nao_herda_required_do_pai(): void
    {
        $rules = ['vagas' => 'required|array'];

        $this->assertFalse(FormSupport::isRequired('vagas[0][nome]', null, $rules));
    }

    public function test_regras_condicionais_em_string_nao_marcam_required(): void
    {
        $rules = [
            'cnpj' => 'required_if:tipo,pj',
            'apelido' => ['required_with:nome', 'string'],
        ];

        $this->assertFalse(FormSupport::isRequired('cnpj', null, $rules));
        $this->assertFalse(FormSupport::isRequired('apelido', null, $rules));
    }

    public function test_rule_required_if_e_avaliada(): void
    {
        $rules = [
            'ativo' => [Rule::requiredIf(true)],
            'inativo' => [Rule::requiredIf(false)],
        ];

        $this->assertTrue(FormSupport::isRequired('ativo', null, $rules));
        $this->assertFalse(FormSupport::isRequired('inativo', null, $rules));
    }

    public function test_nullable_e_sometimes_tornam_opcional(): void
    {
        $rules = [
            'a' => 'required|nullable',
            'b' => ['sometimes', 'required'],
        ];

        $this->assertFalse(FormSupport::isRequired('a', null, $rules));
        $this->assertFalse(FormSupport::isRequired('b', null, $rules));
    }

    public function test_override_explicito_prevalece(): void
    {
        $this->assertFalse(FormSupport::isRequired('nome', null, ClienteRequestStub::class, false));
    }

    // ── Schema do Model ─────────────────────────────────────────────────────

    public function test_model_por_class_string_usa_schema(): void
    {
        $this->criarTabelaClientes();

        $this->assertTrue(FormSupport::isRequired('razao_social', ClienteModelStub::class));
        $this->assertFalse(FormSupport::isRequired('fantasia', ClienteModelStub::class));
    }

    public function test_coluna_gerada_nao_e_inferida_como_required(): void
    {
        Schema::create('clientes_stub', function (Blueprint $table): void {
            $table->id();
            $table->integer('quantidade');
            $table->integer('dobro')->storedAs('quantidade * 2');
        });

        $this->assertTrue(FormSupport::isRequired('quantidade', ClienteModelStub::class));
        $this->assertFalse(FormSupport::isRequired('dobro', ClienteModelStub::class));
    }

    public function test_clear_schema_cache_invalida_cache_persistente(): void
    {
        $this->criarTabelaClientes();
        $this->assertTrue(FormSupport::isRequired('razao_social', new ClienteModelStub()));

        Schema::table('clientes_stub', function (Blueprint $table): void {
            $table->string('razao_social')->nullable()->change();
        });

        FormSupport::clearSchemaCache();

        $this->assertFalse(FormSupport::isRequired('razao_social', new ClienteModelStub()));
    }

    public function test_clear_schema_cache_por_tabela(): void
    {
        $this->criarTabelaClientes();
        $this->assertTrue(FormSupport::isRequired('razao_social', new ClienteModelStub()));

        Schema::table('clientes_stub', function (Blueprint $table): void {
            $table->string('razao_social')->nullable()->change();
        });

        FormSupport::clearSchemaCache('clientes_stub');

        $this->assertFalse(FormSupport::isRequired('razao_social', new ClienteModelStub()));
    }

    // ── Desempenho e extensibilidade ────────────────────────────────────────

    public function test_form_request_e_instanciado_uma_vez_por_requisicao(): void
    {
        ContadorRequestStub::$instancias = 0;

        Blade::render(
            '<x-field.input name="a" :form="$f" /><x-field.input name="b" :form="$f" /><x-field.input name="c" :form="$f" />',
            ['f' => ContadorRequestStub::class],
        );

        $this->assertSame(1, ContadorRequestStub::$instancias);
    }

    public function test_fonte_customizada_pode_ser_adicionada_pela_config(): void
    {
        config(['blade-essentials.required.sources' => [SempreObrigatorioSource::class]]);
        $this->app->forgetScopedInstances();

        $this->assertTrue(FormSupport::isRequired('qualquer_campo'));
    }

    // ── Estado ativo ────────────────────────────────────────────────────────

    public function test_estado_ativo_e_renovado_a_cada_requisicao(): void
    {
        FormSupport::setActiveForm(FormBuilder::create('Cliente', 'Novo', 'cargos'));
        FormSupport::setActiveModel(new ClienteModelStub());

        // O Octane e os workers de fila chamam isto entre requisições/jobs.
        $this->app->forgetScopedInstances();

        $this->assertNull(FormSupport::getActiveForm());
        $this->assertNull(FormSupport::getActiveModel());
    }

    private function criarTabelaClientes(): void
    {
        Schema::create('clientes_stub', function (Blueprint $table): void {
            $table->id();
            $table->string('razao_social');
            $table->string('fantasia')->nullable();
        });
    }
}

class ClienteRequestStub extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nome' => 'required|string|max:120',
            'observacao' => 'nullable|string',
        ];
    }
}

class ContadorRequestStub extends FormRequest
{
    public static int $instancias = 0;

    public function __construct()
    {
        parent::__construct();
        self::$instancias++;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return ['a' => 'required', 'b' => 'required', 'c' => 'nullable'];
    }
}

class SempreObrigatorioSource implements \Softtan\BladeEssentials\Support\Forms\Required\RequiredSource
{
    public function isRequired(string $field, mixed $form, ?Model $model): ?bool
    {
        return true;
    }
}

class ClienteModelStub extends Model
{
    protected $table = 'clientes_stub';

    protected $guarded = [];
}
