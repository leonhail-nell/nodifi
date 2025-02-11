<?php

namespace Tests\Unit;

use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\NormalisePaymentFrequency;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class NormalisePaymentFrequencyTest extends TestCase
{
    public static function monthlyFrequencyProvider(): iterable
    {
        yield 'Daily' => ['Daily', Money::make(1.00), Money::make(30.42)];

        yield 'Weekly' => ['Weekly', Money::make(7.00), Money::make(30.33)];

        yield 'Fortnightly' => ['Fortnightly', Money::make(14.00), Money::make(30.33)];

        yield 'Monthly' => ['Monthly', Money::make(30.00), Money::make(30.00)];

        yield 'Quarterly' => ['Quarterly', Money::make(90.00), Money::make(30.00)];

        yield 'Half-Yearly' => ['Half-Yearly', Money::make(182.00), Money::make(30.33)];

        yield 'Annual' => ['Annual', Money::make(365.00), Money::make(30.42)];
    }

    public static function annualFrequencyProvider(): iterable
    {
        yield 'Daily' => ['Daily', Money::make(1.00), Money::make(365.00)];

        yield 'Weekly' => ['Weekly', Money::make(7.00), Money::make(364.00)];

        yield 'Fortnightly' => ['Fortnightly', Money::make(14.00), Money::make(364.00)];

        yield 'Monthly' => ['Monthly', Money::make(30.00), Money::make(360.00)];

        yield 'Quarterly' => ['Quarterly', Money::make(90.00), Money::make(360.00)];

        yield 'Half-Yearly' => ['Half-Yearly', Money::make(182.00), Money::make(364.00)];

        yield 'Annual' => ['Annual', Money::make(365.00), Money::make(365.00)];
    }

    #[Test]
    public function it_handles_no_input(): void
    {
        // @phpstan-ignore-next-line
        tap(NormalisePaymentFrequency::make(), function (NormalisePaymentFrequency $payment) {
            $this->assertSame(0.00, $payment->toMonthly());
            $this->assertSame(0.00, $payment->toAnnual());
        });
    }

    #[Test]
    public function it_handles_explicit_null_input(): void
    {
        tap(NormalisePaymentFrequency::make(null, null), function (NormalisePaymentFrequency $payment) {
            $this->assertSame(0.00, $payment->toMonthly());
            $this->assertSame(0.00, $payment->toAnnual());
        });
    }

    #[Test]
    public function it_handles_integers_passed_as_amount(): void
    {
        $this->assertSame(5.00, NormalisePaymentFrequency::make(Frequency::monthly(), 5)->toMonthly());
        $this->assertSame(60.00, NormalisePaymentFrequency::make(Frequency::monthly(), 5)->toAnnual());
    }

    #[DataProvider('monthlyFrequencyProvider')]
    #[Test]
    public function it_normalises_to_monthly(string $frequency, Money $amount, Money $monthlyAmount): void
    {
        $this->assertSame(
            $monthlyAmount->toFloat(),
            NormalisePaymentFrequency::make(Frequency::from($frequency), $amount)->toMonthly()
        );
    }

    #[DataProvider('annualFrequencyProvider')]
    #[Test]
    public function it_normalises_to_annual(string $frequency, Money $amount, Money $annualAmount): void
    {
        $this->assertSame(
            $annualAmount->toFloat(),
            NormalisePaymentFrequency::make(Frequency::from($frequency), $amount)->toAnnual()
        );
    }
}
