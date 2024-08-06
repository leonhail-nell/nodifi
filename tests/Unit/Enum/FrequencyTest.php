<?php

declare(strict_types=1);

use App\Nodifi\Enum\Values\Frequency;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(Frequency::class, function () {
    it('annualises frequency values', function (string $frequency, int $multiplier) {
        expect(Frequency::from($frequency)->annualMultiplier())->toBe($multiplier);
    })->with('frequencyProvider');

    it('gets monthly frequency values', function (string $frequency, float $multiplier) {
        expect(Frequency::from($frequency)->monthlyDividend())->toBe($multiplier);
    })->with('monthlyFrequencyProvider');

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
