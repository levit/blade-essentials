<?php

declare(strict_types=1);

namespace Softtan\BladeEssentials\Tests\Unit;

use Illuminate\Contracts\Debug\ExceptionHandler;
use LogicException;
use RuntimeException;
use Softtan\BladeEssentials\Support\Diagnostics;
use Softtan\BladeEssentials\Support\Forms\Required\ValidationRulesSource;
use Softtan\BladeEssentials\Tests\TestCase;
use Throwable;

class DiagnosticsTest extends TestCase
{
    /** @var list<Throwable> */
    private array $reported = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->reported = [];
        $handler = $this->createStub(ExceptionHandler::class);
        $handler->method('report')->willReturnCallback(function (Throwable $e): void {
            $this->reported[] = $e;
        });
        $this->app->instance(ExceptionHandler::class, $handler);
    }

    public function test_com_a_opcao_ativa_a_falha_vai_para_o_report_com_contexto(): void
    {
        config(['blade-essentials.report_tolerated_errors' => true]);
        $original = new LogicException('tabela inexistente');

        Diagnostics::tolerated($original, 'leitura do schema');

        $this->assertCount(1, $this->reported);
        $this->assertInstanceOf(RuntimeException::class, $this->reported[0]);
        $this->assertSame('blade-essentials: leitura do schema: tabela inexistente', $this->reported[0]->getMessage());
        $this->assertSame($original, $this->reported[0]->getPrevious());
    }

    public function test_com_a_opcao_desativada_nada_e_reportado(): void
    {
        config(['blade-essentials.report_tolerated_errors' => false, 'app.debug' => true]);

        Diagnostics::tolerated(new LogicException('x'), 'teste');

        $this->assertSame([], $this->reported);
    }

    public function test_sem_a_opcao_segue_o_app_debug(): void
    {
        config(['blade-essentials.report_tolerated_errors' => null, 'app.debug' => false]);
        Diagnostics::tolerated(new LogicException('x'), 'teste');
        $this->assertSame([], $this->reported);

        config(['app.debug' => true]);
        Diagnostics::tolerated(new LogicException('x'), 'teste');
        $this->assertCount(1, $this->reported);
    }

    public function test_falha_no_rules_do_form_request_e_tolerada_e_reportada(): void
    {
        config(['blade-essentials.report_tolerated_errors' => true]);

        $source = $this->app->make(ValidationRulesSource::class);
        $result = $source->isRequired('nome', FailingRulesRequestStub::class, null);

        $this->assertNull($result);
        $this->assertCount(1, $this->reported);
        $this->assertStringContainsString(FailingRulesRequestStub::class . '::rules()', $this->reported[0]->getMessage());
    }
}

final class FailingRulesRequestStub
{
    /** @return array<string, string> */
    public function rules(): array
    {
        throw new LogicException('rules() depende da rota');
    }
}
