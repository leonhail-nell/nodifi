<?php

namespace Tests\Unit\Lixi\Resource;

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\PAYG\Income;
use Illuminate\Testing\Assert;
use Tests\TestCase as TestsTestCase;

/**
 * @group Lixi
 * @group Lixi-Resource
 */
class PaygIncomeTest extends TestsTestCase
{
    /** @test */
    public function it_calculates_net_monthly_work_allowance(): void
    {
        $income = new Income([
            '@CarAllowanceAmount' => 100.00,
            '@CarAllowanceFrequency' => 'Weekly',
            '@WorkAllowanceAmount' => 200.00,
            '@WorkAllowanceFrequency' => 'Fortnightly',
            '@PermanentAllowanceAmount' => 500.00,
            '@PermanentAllowanceFrequency' => 'Monthly',
        ]);

        $this->assertSame(1366.66, $income->netMonthlyWorkAllowance());

        Assert::assertArraySubset([
            'work_allowance_net_monthly' => 1366.00,
        ], $income->toNodifi());
    }

    /** @test */
    public function it_calculates_net_monthly_salary(): void
    {
        $income = new Income([
            '@GrossSalaryAmount' => 500.00,
            '@GrossSalaryFrequency' => 'Weekly',
        ]);

        $this->assertSame(2166.67, $income->netMonthlyAmount());

        Assert::assertArraySubset([
            'net_monthly_amount' => 2166.00,
        ], $income->toNodifi());
    }

    /** @test */
    public function it_calculates_net_monthly_bonus(): void
    {
        $income = new Income([
            '@BonusAmount' => 500.00,
            '@BonusFrequency' => 'Weekly',
        ]);

        $this->assertSame(2166.67, $income->netMonthlyBonus());

        Assert::assertArraySubset([
            'bonus_monthly_net' => 2166.00,
        ], $income->toNodifi());
    }

    /** @test */
    public function it_calculates_net_monthly_commission(): void
    {
        $income = new Income([
            '@CommissionAmount' => 500.00,
            '@CommissionFrequency' => 'Weekly',
        ]);

        $this->assertSame(2166.67, $income->netMonthlyCommission());

        Assert::assertArraySubset([
            'commission_monthly_net' => 2166.00,
        ], $income->toNodifi());
    }

    /** @test */
    public function it_calculates_net_monthly_overtime(): void
    {
        $income = new Income([
            '@GrossRegularOvertimeAmount' => 500.00,
            '@GrossRegularOvertimeFrequency' => 'Weekly',
        ]);

        $this->assertSame(2166.67, $income->netMonthlyOvertime());
    }

    /** @test */
    public function it_calculates_net_income(): void
    {
        $income = new Income([
            '@CommissionAmount' => 5000.10,
            '@CommissionFrequency' => 'Yearly',
            '@GrossRegularOvertimeAmount' => 500.20,
            '@GrossRegularOvertimeFrequency' => 'Weekly',
            '@GrossSalaryAmount' => 500.30,
            '@GrossSalaryFrequency' => 'Weekly',
        ]);

        $this->assertSame(57026.10, $income->netAnnualIncome());

        Assert::assertArraySubset([
            'net_income' => 57026.00,
        ], $income->toNodifi());
    }

    /** @test */
    public function it_calculates_bonus_income(): void
    {
        $income = new Income([
            '@BonusAmount' => 5000.00,
            '@BonusFrequency' => 'Yearly',
        ]);

        $this->assertSame(416.67, $income->netMonthlyBonus());
    }

    /** @test */
    public function it_calculates_gross_annual_income(): void
    {
        $income = new Income([
            '@GrossSalaryAmount' => 1923.08,
            '@GrossSalaryFrequency' => 'Weekly',
        ]);

        $this->assertSame(100000.16, $income->grossAnnualIncome());
    }

    /**
     * @test
     *
     * @dataProvider nullIncomeInputProvider
     */
    public function it_handles_null_income_inputs(string $method, string $field): void
    {
        $income = new Income;

        $this->assertSame(0.00, $income->{$method}());

        Assert::assertArraySubset([
            $field => 0.00,
        ], $income->toNodifi());
    }

    public static function nullIncomeInputProvider(): iterable
    {
        yield 'Work allowance' => ['netMonthlyWorkAllowance', 'work_allowance_net_monthly'];
        yield 'Salary' => ['netMonthlyAmount', 'net_monthly_amount'];
        yield 'Bonus' => ['netMonthlyBonus', 'bonus_monthly_net'];
        yield 'Commission' => ['netMonthlyCommission', 'commission_monthly_net'];
        yield 'Overtime' => ['netMonthlyOvertime', 'commission_monthly_net'];
    }
}
