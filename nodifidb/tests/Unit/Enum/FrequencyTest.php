<?php

namespace Tests\Unit\Enum;

use App\Nodifi\Enum\Values\Frequency;
use Tests\TestCase;

class FrequencyTest extends TestCase
{
    /**
     * @test
     * @dataProvider frequencyProvider
     */
    public function it_annualises_frequency_values(string $frequency, int $multiplier)
    {
        $this->assertSame($multiplier, Frequency::from($frequency)->annualMultiplier());
    }

    public function frequencyProvider(): array
    {
        return [
            'Daily' => ['Daily', 365],
            'Weekly' => ['Weekly', 52],
            'Fortnightly' => ['Fortnightly', 26],
            'Monthly' => ['Monthly', 12],
            'Quarterly' => ['Quarterly', 4],
            'Annual' => ['Annual', 1],
        ];
    }
}
