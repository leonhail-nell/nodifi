<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails\OtherCommitment;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Lixi', 'Lixi-Resource');

it('calculates monthly payment frequency', function (string $frequency, float $amount, float $monthly) {
    $repayment = new OtherCommitment([
        '@Frequency' => $frequency,
        '@Amount' => $amount,
    ]);

    expect($repayment->toMonthly())->toBe($monthly);
})->with('repaymentFrequencyProvider');

it('identifies accommodation expenses', function (string $category, bool $isAccommodation) {
    $repayment = new OtherCommitment([
        '@Category' => $category,
    ]);

    expect($repayment->isAccommodation())->toBe($isAccommodation);
})->with('accommodationExpenseProvider');

dataset('repaymentFrequencyProvider', function () {
    yield 'Daily' => ['Daily', 5.00, 152.08];

    yield 'Fortnightly' => ['Fortnightly', 2500.00, 5416.67];

    yield 'Half Yearly' => ['Half Yearly', 6.00, 1.00];

    yield 'Monthly' => ['Monthly', 12.00, 12.00];

    yield 'One Off' => ['One Off', 1200.00, 100.00];

    yield 'Quarterly' => ['Quarterly', 30.00, 10.00];

    yield 'Seasonal' => ['Seasonal', 120.00, 10.00];

    yield 'Weekly' => ['Weekly', 500, 2166.67];

    yield 'Yearly' => ['Yearly', 120.00, 10.00];
});

dataset('accommodationExpenseProvider', function () {
    yield 'Rent' => ['Rent', true];

    yield 'Board' => ['Board', true];

    yield 'Child Maintenance' => ['Child Maintenance', false];
});
