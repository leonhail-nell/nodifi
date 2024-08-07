<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\Repayment;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Lixi', 'Lixi-Resource');

it('calculates monthly repayment frequency', function (string $frequency, float $amount, float $monthly) {
    $repayment = new Repayment([
        '@RepaymentFrequency' => $frequency,
        '@RepaymentAmount' => $amount,
    ]);

    expect($repayment->toMonthly())->toBe($monthly);
})->with([
    'Daily' => ['Daily', 5.00, 152.08],
    'Fortnightly' => ['Fortnightly', 2500.00, 5416.67],
    'Half Yearly' => ['Half Yearly', 6.00, 1.00],
    'Monthly' => ['Monthly', 12.00, 12.00],
    'One Off' => ['One Off', 1200.00, 100.00],
    'Quarterly' => ['Quarterly', 30.00, 10.00],
    'Seasonal' => ['Seasonal', 120.00, 10.00],
    'Weekly' => ['Weekly', 500, 2166.67],
    'Yearly' => ['Yearly', 120.00, 10.00],
]);
