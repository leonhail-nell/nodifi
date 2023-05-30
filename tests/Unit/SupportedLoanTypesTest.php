<?php

namespace Tests\Unit;

use App\Enums\LoanType;
use App\Models\Application\ConnectorType;
use App\Models\Application\Lender;
use Tests\TenantedTestCase;

class SupportedLoanTypesTest extends TenantedTestCase
{
    /**
     * @test
     *
     * @dataProvider supportedLoanProvider
     *
     * @param  class-string<\App\Models\Model>  $model
     */
    public function it_identifies_supported_loan_types(string $model, LoanType $loanType)
    {
        $model = $model::factory()->create([
            'supported_loans' => array_reduce(
                LoanType::cases(),
                fn (int $carry, LoanType $supportedLoan) => $carry | $supportedLoan->value,
                0
            ),
        ]);

        $this->assertTrue($model->supports($loanType));
        $this->assertTrue($model->query()->supports($loanType)->exists());
    }

    /**
     * @test
     *
     * @param  class-string<\App\Models\Model>  $model
     *
     * @dataProvider supportedLoanProvider
     */
    public function it_identifies_unsupported_loan_types(string $model, LoanType $loanType)
    {
        $model = $model::factory()->create([
            'supported_loans' => array_reduce(
                LoanType::cases(),
                fn (int $carry, LoanType $type) => $carry | $type->value,
                0
            ),
        ]);

        // Remove the bit for the loan type we want to test
        $model->supported_loans &= ~$loanType->value;
        $model->save();

        $this->assertFalse($model->supports($loanType));
        $this->assertFalse($model->query()->supports($loanType)->where('id', $model->id)->exists());

        // Check the remaining supported loan types
        foreach (array_filter(
            LoanType::cases(),
            fn (LoanType $type) => ($type->value & $loanType->value) !== $loanType->value,
        ) as $type) {
            $this->assertTrue($model->supports($type));
        }
    }

    public function supportedLoanProvider(): iterable
    {
        foreach ([Lender::class, ConnectorType::class] as $model) {
            foreach (LoanType::cases() as $loanType) {
                yield sprintf('%s - %s', class_basename($model), $loanType->name) => [
                    $model,
                    $loanType,
                ];
            }
        }
    }
}
