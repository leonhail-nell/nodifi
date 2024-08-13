<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\NotEmployed\Income;
use Illuminate\Testing\Assert;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Lixi', 'Lixi-Mapping');

it('correctly maps not employed income', function (string $kind, string $fieldPrefix) {
    $income = new Income([
        "@{$fieldPrefix}Frequency" => 'Fortnightly',
        "@{$fieldPrefix}Amount" => 650.00,
    ]);

    Assert::assertArraySubset([
        'kind_id' => $kind,
        'net_monthly_amount' => 1408.00,
    ], $income->toNodifi());
})->with('notEmployedIncomeProvider');

it('handles no income details', function () {
    $income = new Income();

    Assert::assertArraySubset([
        'kind_id' => null,
        'net_monthly_amount' => 0.00,
    ], $income->toNodifi());
});

it('calculates monthly amount', function () {
    $income = new Income([
        '@GovernmentBenefitsFrequency' => 'Fortnightly',
        '@GovernmentBenefitsAmount' => 650.00,
    ]);

    expect($income->toMonthly())->toBe(1408.33);
});

it('calculates annual amount', function () {
    $income = new Income([
        '@GovernmentBenefitsFrequency' => 'Fortnightly',
        '@GovernmentBenefitsAmount' => 650.00,
    ]);

    expect($income->toAnnual())->toBe(16900.00);
});

dataset('notEmployedIncomeProvider', function () {
    yield 'Government benefits' => ['12-2', 'GovernmentBenefits'];

    yield 'Newstart' => ['12-10', 'NetNewstartAllowance'];

    yield 'Other' => ['12-11', 'NetOtherIncome'];

    yield 'Private pension' => ['12-20', 'NetPrivatePension'];

    yield 'Superannuation' => ['12-22', 'NetSuperannuation'];
});
