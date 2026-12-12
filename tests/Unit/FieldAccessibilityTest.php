<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Tests\Unit;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use PHPUnit\Framework\Attributes\DataProvider;
use Softtan\BladeEssentials\Tests\TestCase;

/**
 * Garante que os campos anunciam erros de validação a leitores de tela:
 * aria-invalid no campo e aria-describedby apontando para a mensagem.
 */
class FieldAccessibilityTest extends TestCase
{
    /**
     * @param array<string, string> $messages
     */
    private function withErrors(array $messages): void
    {
        $bag = new ViewErrorBag();
        $bag->put('default', new MessageBag(array_map(fn ($m) => [$m], $messages)));
        session()->put('errors', $bag);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function camposComErro(): array
    {
        return [
            'input' => ['<x-field.input name="nome" />', 'nome'],
            'textarea' => ['<x-field.textarea name="obs" />', 'obs'],
            'number' => ['<x-field.number name="qtd" />', 'qtd'],
            'phone' => ['<x-field.phone name="tel" />', 'tel'],
            'money' => ['<x-field.money name="valor" />', 'valor'],
            'cep' => ['<x-field.cep name="cep" />', 'cep'],
            'datetime' => ['<x-field.datetime name="quando" />', 'quando'],
            'datepicker' => ['<x-field.datepicker name="dia" />', 'dia'],
            'url' => ['<x-field.url name="site" />', 'site'],
            'file' => ['<x-field.file name="logo" />', 'logo'],
            'markdown' => ['<x-field.markdown name="texto" />', 'texto'],
            'tags' => ['<x-field.tags name="kw" />', 'kw'],
            'select' => ['<x-field.select name="uf" :options="[\'SP\' => \'SP\']" />', 'uf'],
            'checkbox' => ['<x-field.checkbox name="aceite" />', 'aceite'],
            'switch' => ['<x-field.switch name="ativo" />', 'ativo'],
            'radio' => ['<x-field.radio name="sexo" :options="[\'f\' => \'F\']" />', 'sexo'],
            'array' => ['<x-field.input name="contatos[0][email]" />', 'contatos.0.email'],
        ];
    }

    #[DataProvider('camposComErro')]
    public function test_campo_com_erro_aponta_para_a_mensagem(string $blade, string $errorKey): void
    {
        $this->withErrors([$errorKey => 'Campo inválido.']);

        $html = Blade::render($blade);

        $this->assertStringContainsString('aria-invalid="true"', $html);
        $this->assertMatchesRegularExpression('/aria-describedby="(?:[^"]* )?([^" ]+_error)"/', $html);
        preg_match('/aria-describedby="(?:[^"]* )?([^" ]+_error)"/', $html, $m);
        $this->assertStringContainsString('id="' . $m[1] . '"', $html);
        $this->assertSame(1, substr_count($html, 'Campo inválido.'), 'A mensagem deve aparecer uma única vez.');
    }

    #[DataProvider('camposComErro')]
    public function test_campo_sem_erro_nao_e_marcado_como_invalido(string $blade, string $errorKey): void
    {
        $html = Blade::render($blade);

        $this->assertStringNotContainsString('aria-invalid', $html);
        $this->assertStringNotContainsString('_error"', $html);
    }

    public function test_email_e_cpf_cnpj_reaproveitam_o_bloco_de_feedback_do_navegador(): void
    {
        $this->withErrors(['contato' => 'E-mail inválido.', 'doc' => 'Documento inválido.']);

        $email = Blade::render('<x-field.email name="contato" id="em" />');
        $doc = Blade::render('<x-field.cpf-cnpj name="doc" id="dc" />');

        $this->assertStringContainsString('aria-describedby="em_feedback"', $email);
        $this->assertMatchesRegularExpression('/id="em_feedback"[^>]*aria-live="polite">E-mail inválido\.</', $email);
        $this->assertStringContainsString('aria-describedby="dc_feedback"', $doc);
        $this->assertMatchesRegularExpression('/id="dc_feedback"[^>]*>Documento inválido\.</', $doc);
    }

    public function test_show_error_desligado_nao_exibe_mensagem_nem_aria(): void
    {
        $this->withErrors(['nome' => 'Campo inválido.']);

        $html = Blade::render('<x-field.input name="nome" :showError="false" />');

        $this->assertStringNotContainsString('Campo inválido.', $html);
        $this->assertStringNotContainsString('aria-invalid', $html);
    }

    public function test_select_checkbox_mostra_o_erro_uma_vez_no_grupo(): void
    {
        $this->withErrors(['perfis.0' => 'Perfil inválido.']);

        $html = Blade::render('<x-field.select-checkbox name="perfis" id="pf" :required="true" :options="[1 => \'A\', 2 => \'B\']" />');

        $this->assertSame(1, substr_count($html, 'Perfil inválido.'));
        $this->assertMatchesRegularExpression('/<button[^>]*id="pf"[^>]*aria-invalid="true" aria-describedby="pf_error"[^>]*aria-required="true"/s', $html);
        $this->assertStringContainsString('id="pf_error"', $html);
    }

    public function test_texto_de_ajuda_e_associado_ao_campo(): void
    {
        $html = Blade::render('<x-field.tags name="kw" id="kw" />');

        $this->assertStringContainsString('aria-describedby="kw_help"', $html);
        $this->assertStringContainsString('id="kw_help"', $html);

        $this->withErrors(['kw' => 'Informe ao menos uma.']);
        $comErro = Blade::render('<x-field.tags name="kw" id="kw" />');

        $this->assertStringContainsString('aria-describedby="kw_help kw_error"', $comErro);
    }

    public function test_campo_somente_leitura_nao_recebe_aria_required(): void
    {
        $html = Blade::render('<x-field.select-checkbox name="perfis" :required="true" :disabled="true" :options="[1 => \'A\']" />');

        $this->assertStringNotContainsString('aria-required', $html);
    }
}
