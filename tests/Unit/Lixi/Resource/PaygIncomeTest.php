<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\PAYG\Income;
use Illuminate\Testing\Assert;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Lixi', 'Lixi-Resource');

it('calculates net monthly work allowance', function () {
    $income = new Income([
        '@CarAllowanceAmount' => 100.00,
        '@CarAllowanceFrequency' => 'Weekly',
        '@WorkAllowanceAmount' => 200.00,
        '@WorkAllowanceFrequency' => 'Fortnightly',
        '@PermanentAllowanceAmount' => 500.00,
        '@PermanentAllowanceFrequency' => 'Monthly',
    ]);

    expect($income->netMonthlyWorkAllowance())->toBe(1366.66);

    Assert::assertArraySubset([
        'work_allowance_net_monthly' => 1366.00,
    ], $income->toNodifi());
});

it('calculates net monthly salary', function () {
    $income = new Income([
        '@GrossSalaryAmount' => 500.00,
        '@GrossSalaryFrequency' => 'Weekly',
    ]);

    expect($income->netMonthlyAmount())->toBe(2166.67);

    Assert::assertArraySubset([
        'net_monthly_amount' => 2166.00,
    ], $income->toNodifi());
});

it('calculates net monthly bonus', function () {
    $income = new Income([
        '@BonusAmount' => 500.00,
        '@BonusFrequency' => 'Weekly',
    ]);

    expect($income->netMonthlyBonus())->toBe(2166.67);

    Assert::assertArraySubset([
        'bonus_monthly_net' => 2166.00,
    ], $income->toNodifi());
});

it('calculates net monthly commission', function () {
    $income = new Income([
        '@CommissionAmount' => 500.00,
        '@CommissionFrequency' => 'Weekly',
    ]);

    expect($income->netMonthlyCommission())->toBe(2166.67);

    Assert::assertArraySubset([
        'commission_monthly_net' => 2166.00,
    ], $income->toNodifi());
});

it('calculates net monthly overtime', function () {
    $income = new Income([
        '@GrossRegularOvertimeAmount' => 500.00,
        '@GrossRegularOvertimeFrequency' => 'Weekly',
    ]);

    expect($income->netMonthlyOvertime())->toBe(2166.67);
});

it('calculates net income', function () {
    $income = new Income([
        '@CommissionAmount' => 5000.10,
        '@CommissionFrequency' => 'Yearly',
        '@GrossRegularOvertimeAmount' => 500.20,
        '@GrossRegularOvertimeFrequency' => 'Weekly',
        '@GrossSalaryAmount' => 500.30,
        '@GrossSalaryFrequency' => 'Weekly',
    ]);

    expect($income->netAnnualIncome())->toBe(57026.10);

    Assert::assertArraySubset([
        'net_income' => 57026.00,
    ], $income->toNodifi());
});

it('calculates bonus income', function () {
    $income = new Income([
        '@BonusAmount' => 5000.00,
        '@BonusFrequency' => 'Yearly',
    ]);

    expect($income->netMonthlyBonus())->toBe(416.67);
});

it('calculates gross annual income', function () {
    $income = new Income([
        '@GrossSalaryAmount' => 1923.08,
        '@GrossSalaryFrequency' => 'Weekly',
    ]);

    expect($income->grossAnnualIncome())->toBe(100000.16);
});

it('handles null income inputs', function (string $method, string $field) {
    $income = new Income();

    expect($income->{$method}())->toBe(0.00);

    Assert::assertArraySubset([
        $field => 0.00,
    ], $income->toNodifi());
})->with('nullIncomeInputProvider');

dataset('nullIncomeInputProvider', function () {
    yield 'Work allowance' => ['netMonthlyWorkAllowance', 'work_allowance_net_monthly'];

    yield 'Salary' => ['netMonthlyAmount', 'net_monthly_amount'];

    yield 'Bonus' => ['netMonthlyBonus', 'bonus_monthly_net'];

    yield 'Commission' => ['netMonthlyCommission', 'commission_monthly_net'];

    yield 'Overtime' => ['netMonthlyOvertime', 'commission_monthly_net'];
});
