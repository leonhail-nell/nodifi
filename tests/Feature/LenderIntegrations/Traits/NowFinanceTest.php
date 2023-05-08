<?php

namespace Tests\Feature\LenderIntegrations\Traits;

use App\Lenders\Integrations\NowFinance\NowFinance;
use Tests\TenantedTestCase;

/**
 * @group Services
 * @group Lenders
 * @group Lenders-NowFinance
 */
class NowFinanceTest extends TenantedTestCase
{
    use NowFinance;

    /**
     * @test
     *
     * @dataProvider monthlyFrequencyValueProvider
     */
    public function it_can_get_income_per_tax_correctly(string $frequency, float $netMonthlyIncome, float $expected): void
    {
        $this->assertEquals($expected, $this->getIncomeAfterTax($netMonthlyIncome, $frequency));
    }

    public function monthlyFrequencyValueProvider(): iterable
    {
        return [
            'Monthly' => ['Monthly', 12345.00, 12345.00],
            'Annual' => ['Annual', 12345.00, 12345.00],
            'Weekly' => ['Weekly', 12345.00, 2849.00],
            'Fortnightly' => ['Fortnightly', 12345.00, 5702.00],
            'Daily' => ['Daily', 543.00, 543.00],
            'Quarterly' => ['Quarterly', 123.00, 123.00],
        ];
    }
}
