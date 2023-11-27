<?php

declare(strict_types=1);

namespace Tests\Unit\Calculators;

use App\Calculators\Enum\Frequency;

/**
 * @group Calculators
 */
class YTDWageCalculatorOutputTest extends YTDWageCalculator
{
    /**
     * @test
     *
     * @dataProvider amountPerCycleProvider
     */
    public function it_calculates_amount_per_cycle(
        Frequency $frequency,
        string $expected,
    ) {
        $this->wage->frequency = $frequency;
        $this->assertSame($expected, $this->output->amountPerCycle()->toDecimal());
    }

    /**
     * @test
     *
     * @dataProvider annualisedAmountProvider
     */
    public function it_calculates_annualised_amount(
        Frequency $frequency,
        string $expected,
    ) {
        $this->wage->frequency = $frequency;
        $this->assertSame($expected, $this->output->annualisedAmount()->toDecimal());
    }

    /** @test */
    public function it_calculates_ytd_amount()
    {
        $this->assertSame('12037.05', $this->output->ytdMonthly()->toDecimal());
    }

    public function amountPerCycleProvider(): iterable
    {
        yield 'Weekly' => [
            Frequency::Weekly,
            '2777.78',
        ];
        yield 'Fortnightly' => [
            Frequency::Fortnightly,
            '5555.56',
        ];
        yield 'Bi-Monthly' => [
            Frequency::BiMonthly,
            '5555.56',
        ];
        yield 'Monthly' => [
            Frequency::Monthly,
            '10000.00',
        ];
    }

    public function annualisedAmountProvider(): iterable
    {
        yield 'Weekly' => [
            Frequency::Weekly,
            '144444.56',
        ];
        yield 'Fortnightly' => [
            Frequency::Fortnightly,
            '144444.56',
        ];
        yield 'Bi-Monthly' => [
            Frequency::BiMonthly,
            '133333.44',
        ];
        yield 'Monthly' => [
            Frequency::Monthly,
            '120000.00',
        ];
    }
}
