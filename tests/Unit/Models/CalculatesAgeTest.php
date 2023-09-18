<?php

namespace Tests\Unit\Models;

use App\Models\Concerns\CalculatesAge;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Date;
use PHPUnit\Framework\TestCase;

/**
 * @group Models
 */
class CalculatesAgeTest extends TestCase
{
    use CalculatesAge;

    /**
     * @test
     *
     * @dataProvider itReturnsDateDiffRemainingProvider
     */
    public function it_returns_date_diff_remaining_months(CarbonInterface $start, CarbonInterface $end, int $expectedYears, int $expectedMonths): void
    {
        $this->assertEquals($expectedYears, $this->diffDates($start, $end));
        $this->assertEquals($expectedMonths, $this->diffDates($start, $end, true));
    }

    /**
     * @test
     *
     * @dataProvider itReturnsDateDiffProvider
     */
    public function it_returns_date_diff_months(CarbonInterface $start, CarbonInterface $end, int $expectedYears, int $expectedMonths): void
    {
        $this->assertEquals($expectedYears, $this->diffDates($start, $end, false, true));
        $this->assertEquals($expectedMonths, $this->diffDates($start, $end, true, true));
    }

    /** @test */
    public function it_handles_null_inputs(): void
    {
        Carbon::setTestNow('2022-11-28');

        $this->assertEquals(1, $this->diffDates(Date::parse('2021-11-28')));
        $this->assertEquals(1, $this->diffDates(null, Date::parse('2021-11-28')));
        $this->assertEquals(0, $this->diffDates());

        $this->assertEquals(1, $this->diffDates(Date::parse('2021-10-28'), null, true));
        $this->assertEquals(2, $this->diffDates(null, Date::parse('2021-09-28'), true));
        $this->assertEquals(0, $this->diffDates(null, null, true));
    }

    public function itReturnsDateDiffRemainingProvider(): iterable
    {
        yield 'Happy path' => [
            Date::parse('2020-01-01'),
            Date::parse('2022-11-01'),
            2,
            10,
        ];

        yield 'Zero years' => [
            Date::parse('2020-01-01'),
            Date::parse('2020-07-01'),
            0,
            6,
        ];

        yield 'Zero months' => [
            Date::parse('2020-01-01'),
            Date::parse('2021-01-01'),
            1,
            0,
        ];

        yield 'Negative time' => [
            Date::parse('2021-01-01'),
            Date::parse('2019-10-01'),
            1,
            3,
        ];
    }

    public function itReturnsDateDiffProvider(): iterable
    {
        yield 'Happy path' => [
            Date::parse('2020-01-01'),
            Date::parse('2022-11-01'),
            2,
            34,
        ];

        yield 'Zero years' => [
            Date::parse('2020-01-01'),
            Date::parse('2020-07-01'),
            0,
            6,
        ];

        yield 'Zero months' => [
            Date::parse('2020-01-01'),
            Date::parse('2021-01-01'),
            1,
            12,
        ];

        yield 'Negative time' => [
            Date::parse('2021-01-01'),
            Date::parse('2019-10-01'),
            1,
            15,
        ];
    }
}
