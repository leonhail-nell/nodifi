<?php

namespace Tests\Unit;

use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Support\NormalisePaymentFrequency;
use Tests\TestCase;

class NormalisePaymentFrequencyTest extends TestCase
{
    /** @test */
    public function it_handles_null_input()
    {
        $this->assertSame(0.00, (new NormalisePaymentFrequency)->toMonthly());
        $this->assertSame(0.00, (new NormalisePaymentFrequency)->toAnnual());
    }

    /**
     * @test
     *
     * @dataProvider monthlyFrequencyProvider
     */
    public function it_normalises_to_monthly(string $frequency, float $amount, float $monthlyAmount)
    {
        $this->assertSame(
            $monthlyAmount,
            (new NormalisePaymentFrequency(Frequency::from($frequency), $amount))->toMonthly()
        );
    }

    /**
     * @test
     *
     * @dataProvider annualFrequencyProvider
     */
    public function it_normalises_to_annual(string $frequency, float $amount, float $annualAmount)
    {
        $this->assertSame(
            $annualAmount,
            (new NormalisePaymentFrequency(Frequency::from($frequency), $amount))->toAnnual()
        );
    }

    public function monthlyFrequencyProvider(): iterable
    {
        yield 'Daily' => ['Daily', 1.00, 30.42];
        yield 'Weekly' => ['Weekly', 7.00, 30.33];
        yield 'Fortnightly' => ['Fortnightly', 14.00, 30.33];
        yield 'Monthly' => ['Monthly', 30.00, 30.00];
        yield 'Quarterly' => ['Quarterly', 90.00, 30.00];
        yield 'Half-Yearly' => ['Half-Yearly', 182.00, 30.33];
        yield 'Annual' => ['Annual', 365.00, 30.42];
    }

    public function annualFrequencyProvider(): iterable
    {
        yield 'Daily' => ['Daily', 1.00, 365.00];
        yield 'Weekly' => ['Weekly', 7.00, 364.00];
        yield 'Fortnightly' => ['Fortnightly', 14.00, 364.00];
        yield 'Monthly' => ['Monthly', 30.00, 360.00];
        yield 'Quarterly' => ['Quarterly', 90.00, 360.00];
        yield 'Half-Yearly' => ['Half-Yearly', 182.00, 364.00];
        yield 'Annual' => ['Annual', 365.00, 365.00];
    }
}
