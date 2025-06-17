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

        $this->assertSame(
            $monthlyAmount->toFloat(),
            NormalisePaymentFrequency::make(Frequency::from($frequency), $amount)->toStructured()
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

    #[Test]
    public function it_normalises_to_weekly(): void
    {
        $this->assertSame(7019.23, NormalisePaymentFrequency::make(Frequency::daily(), 1000)->toWeekly());
        $this->assertSame(1000.0, NormalisePaymentFrequency::make(Frequency::weekly(), 1000)->toWeekly());
        $this->assertSame(230.77, NormalisePaymentFrequency::make(Frequency::monthly(), 1000)->toWeekly());
        $this->assertSame(76.92, NormalisePaymentFrequency::make(Frequency::quarterly(), 1000)->toWeekly());
        $this->assertSame(38.46, NormalisePaymentFrequency::make(Frequency::halfYearly(), 1000)->toWeekly());
        $this->assertSame(19.23, NormalisePaymentFrequency::make(Frequency::annual(), 1000)->toWeekly());
        $this->assertSame(230.77, NormalisePaymentFrequency::make(Frequency::structured(), 1000)->toWeekly());
    }

    #[Test]
    public function it_normalises_to_quarterly(): void
    {
        $this->assertSame(91250.0, NormalisePaymentFrequency::make(Frequency::daily(), 1000)->toQuarterly());
        $this->assertSame(13000.0, NormalisePaymentFrequency::make(Frequency::weekly(), 1000)->toQuarterly());
        $this->assertSame(6500.0, NormalisePaymentFrequency::make(Frequency::fortnightly(), 1000)->toQuarterly());
        $this->assertSame(3000.0, NormalisePaymentFrequency::make(Frequency::monthly(), 1000)->toQuarterly());
        $this->assertSame(1000.0, NormalisePaymentFrequency::make(Frequency::quarterly(), 1000)->toQuarterly());
        $this->assertSame(500.0, NormalisePaymentFrequency::make(Frequency::halfYearly(), 1000)->toQuarterly());
        $this->assertSame(250.0, NormalisePaymentFrequency::make(Frequency::annual(), 1000)->toQuarterly());
        $this->assertSame(3000.0, NormalisePaymentFrequency::make(Frequency::structured(), 1000)->toQuarterly());
    }

    #[Test]
    public function it_normalises_to_daily(): void
    {
        $this->assertSame(1000.0, NormalisePaymentFrequency::make(Frequency::daily(), 1000)->toDaily());
        $this->assertSame(142.47, NormalisePaymentFrequency::make(Frequency::weekly(), 1000)->toDaily());
        $this->assertSame(71.23, NormalisePaymentFrequency::make(Frequency::fortnightly(), 1000)->toDaily());
        $this->assertSame(32.88, NormalisePaymentFrequency::make(Frequency::monthly(), 1000)->toDaily());
        $this->assertSame(10.96, NormalisePaymentFrequency::make(Frequency::quarterly(), 1000)->toDaily());
        $this->assertSame(5.48, NormalisePaymentFrequency::make(Frequency::halfYearly(), 1000)->toDaily());
        $this->assertSame(2.74, NormalisePaymentFrequency::make(Frequency::annual(), 1000)->toDaily());
        $this->assertSame(32.88, NormalisePaymentFrequency::make(Frequency::structured(), 1000)->toDaily());
    }

    #[Test]
    public function it_normalises_to_fortnightly(): void
    {
        $this->assertSame(14038.46, NormalisePaymentFrequency::make(Frequency::daily(), 1000)->toFortnightly());
        $this->assertSame(2000.0, NormalisePaymentFrequency::make(Frequency::weekly(), 1000)->toFortnightly());
        $this->assertSame(1000.0, NormalisePaymentFrequency::make(Frequency::fortnightly(), 1000)->toFortnightly());
        $this->assertSame(461.54, NormalisePaymentFrequency::make(Frequency::monthly(), 1000)->toFortnightly());
        $this->assertSame(153.85, NormalisePaymentFrequency::make(Frequency::quarterly(), 1000)->toFortnightly());
        $this->assertSame(76.92, NormalisePaymentFrequency::make(Frequency::halfYearly(), 1000)->toFortnightly());
        $this->assertSame(38.46, NormalisePaymentFrequency::make(Frequency::annual(), 1000)->toFortnightly());
        $this->assertSame(461.54, NormalisePaymentFrequency::make(Frequency::structured(), 1000)->toFortnightly());
    }

    #[Test]
    public function it_normalises_to_half_yearly(): void
    {
        $this->assertSame(182500.0, NormalisePaymentFrequency::make(Frequency::daily(), 1000)->toHalfYearly());
        $this->assertSame(26000.00, NormalisePaymentFrequency::make(Frequency::weekly(), 1000)->toHalfYearly());
        $this->assertSame(13000.0, NormalisePaymentFrequency::make(Frequency::fortnightly(), 1000)->toHalfYearly());
        $this->assertSame(6000.0, NormalisePaymentFrequency::make(Frequency::monthly(), 1000)->toHalfYearly());
        $this->assertSame(1000.0, NormalisePaymentFrequency::make(Frequency::halfYearly(), 1000)->toHalfYearly());
        $this->assertSame(500.0, NormalisePaymentFrequency::make(Frequency::annual(), 1000)->toHalfYearly());
        $this->assertSame(6000.0, NormalisePaymentFrequency::make(Frequency::structured(), 1000)->toHalfYearly());
    }
}
