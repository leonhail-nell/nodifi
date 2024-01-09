<?php

declare(strict_types=1);

use App\Lenders\Integrations\Wisr\DataTransferObjects\Income;
use Tests\Unit\Lenders\Wisr\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Wisr', 'Lenders-Wisr-Actions');

it('correctly maps an income object', function () {
    expect(
        Income::fromModel(
            $this->traveler->getApplication()->getPrimaryPerson()->incomes->first->isCurrent(),
        )->toArray()
    )->toMatchSnapshot();
});

it('computes net amount correctly', function (float $actualAmount, float $expectedAmount, string $actualFrequency, string $expectedFrequency) {
    $income = $this->traveler->getApplication()->getPrimaryPerson()->incomes->first->isCurrent();
    $income->update([
        'net_monthly_amount' => $actualAmount,
        'income_period' => $actualFrequency,
    ]);

    tap(Income::fromModel($income)->toArray(), function (array $serialised) use ($expectedAmount, $expectedFrequency) {
        expect($serialised['netAmount'])->toEqual($expectedAmount);
        expect($serialised['incomeFrequency'])->toBe($expectedFrequency);
    });
})->with('netAmountProvider');

dataset('netAmountProvider', function () {
    return [
        'Monthly' => [119442.0, 119442.0, 'Monthly', 'monthly'],
        'Weekly' => [119442.0, 119442.0, 'Weekly', 'monthly'],
        'Fortnightly' => [119442.0, 119442.0, 'Fortnightly', 'monthly'],
    ];
});
