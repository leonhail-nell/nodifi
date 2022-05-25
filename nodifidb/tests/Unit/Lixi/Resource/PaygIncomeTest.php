<?php

namespace Tests\Unit\Lixi\Resource;

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\PAYG\Income;
use Illuminate\Foundation\Testing\Assert;
use Tests\TestCase as TestsTestCase;

/**
 * @group Lixi
 * @group Lixi-Resource
 */
class PaygIncomeTest extends TestsTestCase
{
    /** @test */
    public function it_calculates_net_monthly_work_allowance()
    {
        $income = new Income([
            '@NetCarAllowanceAmount' => 100.00,
            '@NetCarAllowanceFrequency' => 'Weekly',
            '@NetWorkAllowanceAmount' => 200.00,
            '@NetWorkAllowanceFrequency' => 'Fortnightly',
            '@PermanentAllowanceAmount' => 500.00,
            '@PermanentAllowanceFrequency' => 'Monthly',
        ]);

        $this->assertSame(1366.66, $income->netMonthlyWorkAllowance());

        Assert::assertArraySubset([
            'work_allowance_net_monthly' => 1366.66,
        ], $income->toNodifi());
    }

    /** @test */
    public function it_calculates_net_monthly_salary()
    {
        $income = new Income([
            '@NetSalaryAmount' => 500.00,
            '@NetSalaryFrequency' => 'Weekly',
        ]);

        $this->assertSame(2166.67, $income->netMonthlyAmount());

        Assert::assertArraySubset([
            'net_monthly_amount' => 2166.67,
        ], $income->toNodifi());
    }

    /** @test */
    public function it_calculates_net_monthly_bonus()
    {
        $income = new Income([
            '@NetBonusAmount' => 500.00,
            '@NetBonusFrequency' => 'Weekly',
        ]);

        $this->assertSame(2166.67, $income->netMonthlyBonus());

        Assert::assertArraySubset([
            'bonus_monthly_net' => 2166.67,
        ], $income->toNodifi());
    }

    /** @test */
    public function it_calculates_net_monthly_commission()
    {
        $income = new Income([
            '@NetCommissionAmount' => 500.00,
            '@NetCommissionFrequency' => 'Weekly',
        ]);

        $this->assertSame(2166.67, $income->netMonthlyCommission());

        Assert::assertArraySubset([
            'commission_monthly_net' => 2166.67,
        ], $income->toNodifi());
    }

    /** @test */
    public function it_calculates_net_monthly_overtime()
    {
        $income = new Income([
            '@NetRegularOvertimeAmount' => 500.00,
            '@NetRegularOvertimeFrequency' => 'Weekly',
        ]);

        $this->assertSame(2166.67, $income->netMonthlyOvertime());
    }

    /** @test */
    public function it_calculates_net_income()
    {
        $income = new Income([
            '@NetCommissionAmount' => 5000.00,
            '@NetCommissionFrequency' => 'Yearly',
            '@NetRegularOvertimeAmount' => 500.00,
            '@NetRegularOvertimeFrequency' => 'Weekly',
            '@NetSalaryAmount' => 500.00,
            '@NetSalaryFrequency' => 'Weekly',
        ]);

        $this->assertSame(57000.00, $income->netAnnualIncome());

        Assert::assertArraySubset([
            'net_income' => 57000.00,
        ], $income->toNodifi());
    }

    /** @test */
    public function it_calculates_bonus_income()
    {
        $income = new Income([
            '@NetBonusAmount' => 5000.00,
            '@NetBonusFrequency' => 'Yearly',
        ]);

        $this->assertSame(416.67, $income->netMonthlyBonus());
    }

    /** @test */
    public function it_calculates_gross_annual_income()
    {
        $income = new Income([
            '@GrossSalaryAmount' => 1923.08,
            '@GrossSalaryFrequency' => 'Weekly',
        ]);

        $this->assertSame(100000.16, $income->grossAnnualIncome());
    }

    /**
     * @test
     * @dataProvider nullIncomeInputProvider
     */
    public function it_handles_null_income_inputs(string $method, string $field)
    {
        $income = new Income;

        $this->assertSame(0.00, $income->{$method}());

        Assert::assertArraySubset([
            $field => 0.00,
        ], $income->toNodifi());
    }

    public function nullIncomeInputProvider(): iterable
    {
        yield 'Work allowance' => ['netMonthlyWorkAllowance', 'work_allowance_net_monthly'];
        yield 'Salary' => ['netMonthlyAmount', 'net_monthly_amount'];
        yield 'Bonus' => ['netMonthlyBonus', 'bonus_monthly_net'];
        yield 'Commission' => ['netMonthlyCommission', 'commission_monthly_net'];
        yield 'Overtime' => ['netMonthlyOvertime', 'commission_monthly_net'];
    }
}
