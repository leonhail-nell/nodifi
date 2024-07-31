<?php

declare(strict_types=1);

use App\Nodifi\Enum\Values\Frequency;
use Carbon\CarbonInterval;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(Frequency::class, function () {
    it('annualises frequency values', function (string $frequency, int $multiplier) {
        expect(Frequency::from($frequency)->annualMultiplier())->toBe($multiplier);
    })->with('frequencyProvider');

    it('gets monthly frequency values', function (string $frequency, float $multiplier) {
        expect(Frequency::from($frequency)->monthlyDividend())->toBe($multiplier);
    })->with('monthlyFrequencyProvider');

    /**
     * @param  (callable(): \App\Nodifi\Enum\Values\Frequency)  $frequency
     */
    it("can identify a frequency's unit in terms of time period", function (
        callable $frequency,
        ?int $periods,
        string $unit,
    ) {
        expect($frequency()->unit($periods))->toBe($unit);
    })->with([
        'Days - null' => [fn () => Frequency::daily(), null, '1 days'],
        'Days - 1' => [fn () => Frequency::daily(), 1, '1 days'],
        'Days - 3' => [fn () => Frequency::daily(), 3, '3 days'],
        'Weeks - null' => [fn () => Frequency::weekly(), null, '1 weeks'],
        'Weeks - 1' => [fn () => Frequency::weekly(), 1, '1 weeks'],
        'Weeks - 3' => [fn () => Frequency::weekly(), 3, '3 weeks'],
        'Fortnightly - null' => [fn () => Frequency::fortnightly(), null, '2 weeks'],
        'Fortnightly - 1' => [fn () => Frequency::fortnightly(), 1, '2 weeks'],
        'Fortnightly - 3' => [fn () => Frequency::fortnightly(), 3, '6 weeks'],
        'Monthly - null' => [fn () => Frequency::monthly(), null, '1 months'],
        'Monthly - 1' => [fn () => Frequency::monthly(), 1, '1 months'],
        'Monthly - 3' => [fn () => Frequency::monthly(), 3, '3 months'],
        'Quarterly - null' => [fn () => Frequency::quarterly(), null, '1 quarters'],
        'Quarterly - 1' => [fn () => Frequency::quarterly(), 1, '1 quarters'],
        'Quarterly - 3' => [fn () => Frequency::quarterly(), 3, '3 quarters'],
        'Half-Yearly - null' => [fn () => Frequency::halfYearly(), null, '6 months'],
        'Half-Yearly - 1' => [fn () => Frequency::halfYearly(), 1, '6 months'],
        'Half-Yearly - 3' => [fn () => Frequency::halfYearly(), 3, '18 months'],
        'Annually - null' => [fn () => Frequency::annual(), null, '1 years'],
        'Annually - 1' => [fn () => Frequency::annual(), 1, '1 years'],
        'Annually - 3' => [fn () => Frequency::annual(), 3, '3 years'],
    ]);

    /**
     * @param  (callable(): \App\Nodifi\Enum\Values\Frequency)  $frequency
     */
    it('resolves interval for a given frequency', function (callable $frequency, CarbonInterval $interval) {
        test()->travelTo('2024-07-31 00:00:00');

        expect($frequency()->interval())->toEqual($interval);
    })->with([
        'Daily' => [fn () => Frequency::daily(), CarbonInterval::day()],
        'Weekly' => [fn () => Frequency::weekly(), CarbonInterval::week()],
        'Fortnightly' => [fn () => Frequency::fortnightly(), CarbonInterval::weeks(2)],
        'Monthly' => [fn () => Frequency::monthly(), CarbonInterval::month(1)],
        'Quarterly' => [fn () => Frequency::quarterly(), CarbonInterval::months(3)],
        'Half-Yearly' => [fn () => Frequency::halfYearly(), CarbonInterval::months(6)],
        'Annual' => [fn () => Frequency::annual(), CarbonInterval::year()],
    ]);

    dataset('frequencyProvider', fn () => [
        'Daily' => ['Daily', 365],
        'Weekly' => ['Weekly', 52],
        'Fortnightly' => ['Fortnightly', 26],
        'Monthly' => ['Monthly', 12],
        'Quarterly' => ['Quarterly', 4],
        'Half-Yearly' => ['Half-Yearly', 2],
        'Annual' => ['Annual', 1],
    ]);

    dataset('monthlyFrequencyProvider', fn () => [
        'Weekly' => ['Weekly', 4.333],
        'Fortnightly' => ['Fortnightly', 2.165],
        'Monthly' => ['Monthly', 1],
        'Daily' => ['Daily', 1],
        'Quarterly' => ['Quarterly', 1],
    ]);
});
