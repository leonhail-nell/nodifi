<?php

declare(strict_types=1);

use App\Models\Concerns\CalculatesAge;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Date;
use PHPUnit\Framework\TestCase;

uses(TestCase::class, CalculatesAge::class)
    ->group('Models');

it('returns date diff remaining months', function (
    CarbonInterface $start,
    CarbonInterface $end,
    int $expectedYears,
    int $expectedMonths,
): void {
    $this->assertEquals($expectedYears, $this->diffDates($start, $end));
    $this->assertEquals($expectedMonths, $this->diffDates($start, $end, true));
})->with('itReturnsDateDiffRemainingProvider');

it('returns date diff months', function (
    CarbonInterface $start,
    CarbonInterface $end,
    int $expectedYears,
    int $expectedMonths,
): void {
    $this->assertEquals($expectedYears, $this->diffDates($start, $end, false, true));
    $this->assertEquals($expectedMonths, $this->diffDates($start, $end, true, true));
})->with('itReturnsDateDiffProvider');

it('handles null inputs', function (): void {
    Carbon::setTestNow('2022-11-28');

    $this->assertEquals(1, $this->diffDates(Date::parse('2021-11-28')));
    $this->assertEquals(1, $this->diffDates(null, Date::parse('2021-11-28')));
    $this->assertEquals(0, $this->diffDates());

    $this->assertEquals(1, $this->diffDates(Date::parse('2021-10-28'), null, true));
    $this->assertEquals(2, $this->diffDates(null, Date::parse('2021-09-28'), true));
    $this->assertEquals(0, $this->diffDates(null, null, true));
});

dataset('itReturnsDateDiffRemainingProvider', function () {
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
});

dataset('itReturnsDateDiffProvider', function () {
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
});
