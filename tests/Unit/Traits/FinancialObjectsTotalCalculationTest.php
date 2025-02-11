<?php

namespace Tests\Unit\Traits;

use App\Traits\FinancialObjectsTotalCalculation;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class FinancialObjectsTotalCalculationTest extends TestCase
{
    use FinancialObjectsTotalCalculation;

    public static function monthlyFrequencyProvider(): iterable
    {
        yield 'null monthly amount' => [null, 'Monthly', 0];

        yield 'monthly amount not empty' => [5000, 'Monthly', 5000];

        yield 'monthly frequency not empty' => [5000, 'Monthly', 5000];

        yield 'null monthly frequency' => [5000, null, 0];

        yield 'use daily frequency' => [5000, 'Daily', 0];
    }

    #[DataProvider('monthlyFrequencyProvider')]
    #[Test]
    public function it_handles_monthly_value_and_frequency_for_expenses(
        ?float $amount,
        ?string $frequency,
        float $expected,
    ): void {
        $monthlyValue = $this->getMonthlyValue($amount, $frequency);

        $this->assertEquals($expected, $monthlyValue);
    }
}
