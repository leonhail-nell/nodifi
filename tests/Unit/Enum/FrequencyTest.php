<?php

namespace Tests\Unit\Enum;

use App\Nodifi\Enum\Values\Frequency;
use Tests\TestCase;

class FrequencyTest extends TestCase
{
    /**
     * @test
     *
     * @dataProvider frequencyProvider
     */
    public function it_annualises_frequency_values(string $frequency, int $multiplier): void
    {
        $this->assertSame($multiplier, Frequency::from($frequency)->annualMultiplier());
    }

    /**
     * @test
     *
     * @dataProvider monthlyFrequencyProvider
     */
    public function it_gets_monthly_frequency_values(string $frequency, float $multiplier): void
    {
        $this->assertSame($multiplier, Frequency::from($frequency)->monthlyDividend());
    }

    public static function frequencyProvider(): array
    {
        return [
            'Daily' => ['Daily', 365],
            'Weekly' => ['Weekly', 52],
            'Fortnightly' => ['Fortnightly', 26],
            'Monthly' => ['Monthly', 12],
            'Quarterly' => ['Quarterly', 4],
            'Half-Yearly' => ['Half-Yearly', 2],
            'Annual' => ['Annual', 1],
        ];
    }

    public static function monthlyFrequencyProvider(): array
    {
        return [
            'Weekly' => ['Weekly', 4.333],
            'Fortnightly' => ['Fortnightly', 2.165],
            'Monthly' => ['Monthly', 1],
            'Daily' => ['Daily', 1],
            'Quarterly' => ['Quarterly', 1],
        ];
    }
}
