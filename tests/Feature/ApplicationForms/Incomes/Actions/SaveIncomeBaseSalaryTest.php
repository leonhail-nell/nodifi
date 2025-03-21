<?php

declare(strict_types=1);

use App\ApplicationForms\Incomes\Actions\SaveIncomeBaseSalary;
use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormData;
use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormTraveller;
use App\Models\Application\Income;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Frequency;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('saves the base salary data for current payg income', function () {
    $data = IncomeFormData::fromIncome(Income::factory()->make([
        'kind_id' => Kinds\Income::otherIncome()->value,
        'net_standard_pay' => 123.45,
        'income_period' => (string) Frequency::daily(),
        'gross_annual_income' => 12345.67,
        'net_monthly_amount' => 1234.56,
    ]));

    $traveller = (new SaveIncomeBaseSalary())->__invoke(new IncomeFormTraveller(
        Income::factory()->current()->create([
            'kind_id' => Kinds\Income::PAYGEmployment()->value,
            'revenue' => null,
            'net_standard_pay' => null,
        ]),
        $data
    ));

    expect($traveller->income)
        ->net_standard_pay->toBe(123.45)
        ->revenue->toBeNull()
        ->income_period->toBe(Frequency::daily()->value)
        ->gross_annual_income->toBe(12345.67)
        ->net_monthly_amount->toBe(3754.94);
});

it('saves the base salary data for current self employed income', function () {
    $data = IncomeFormData::fromIncome(Income::factory()->make([
        'kind_id' => Kinds\Income::otherIncome()->value,
        'net_standard_pay' => 123.45,
        'income_period' => (string) Frequency::daily(),
        'gross_annual_income' => 12345.67,
        'net_monthly_amount' => 1234.56,
    ]));

    $traveller = (new SaveIncomeBaseSalary())->__invoke(new IncomeFormTraveller(
        Income::factory()->current()->create([
            'kind_id' => Kinds\Income::selfEmployed()->value,
            'revenue' => null,
            'net_standard_pay' => null,
        ]),
        $data
    ));

    expect($traveller->income)
        ->net_standard_pay->toBeNull()
        ->revenue->toBe(123.45)
        ->income_period->toBe(Frequency::daily()->value)
        ->gross_annual_income->toBe(12345.67)
        ->net_monthly_amount->toBe(1234.56);
});

it('does not save for previous incomes', function () {
    $data = IncomeFormData::fromIncome(Income::factory()->make([
        'kind_id' => Kinds\Income::otherIncome()->value,
        'net_standard_pay' => 123.45,
        'income_period' => (string) Frequency::daily(),
        'gross_annual_income' => 12345.67,
        'net_monthly_amount' => 1234.56,
    ]));

    $traveller = (new SaveIncomeBaseSalary())->__invoke(new IncomeFormTraveller(
        Income::factory()->previous()->create([
            'kind_id' => Kinds\Income::selfEmployed()->value,
            'revenue' => null,
            'net_standard_pay' => null,
            'income_period' => null,
            'gross_annual_income' => null,
            'net_monthly_amount' => null,
        ]),
        $data
    ));

    expect($traveller->income)
        ->net_standard_pay->toBeNull()
        ->revenue->toBeNull()
        ->income_period->toBeNull()
        ->gross_annual_income->toBeNull()
        ->net_monthly_amount->toBeNull();
});

it('only saves for payg employment and self employed', function (callable $kind) {
    $data = IncomeFormData::fromIncome(Income::factory()->make([
        'kind_id' => Kinds\Income::otherIncome()->value,
        'net_standard_pay' => 123.45,
        'income_period' => (string) Frequency::daily(),
        'gross_annual_income' => 12345.67,
        'net_monthly_amount' => 1234.56,
    ]));

    $traveller = (new SaveIncomeBaseSalary())->__invoke(new IncomeFormTraveller(
        Income::factory()->current()->create([
            'kind_id' => (string) $kind(),
            'revenue' => null,
            'net_standard_pay' => null,
            'income_period' => null,
            'gross_annual_income' => null,
            'net_monthly_amount' => null,
        ]),
        $data
    ));

    expect($traveller->income)
        ->net_standard_pay->toBeNull()
        ->revenue->toBeNull()
        ->income_period->toBeNull()
        ->gross_annual_income->toBeNull()
        ->net_monthly_amount->toBeNull();
})->with([
    fn () => Kinds\Income::otherIncome(),
    fn () => Kinds\Income::workersCompensation(),
    fn () => Kinds\Income::incomeProtectionPayment(),
    fn () => Kinds\Income::otherBenefits(),
    fn () => Kinds\Income::otherInvestment(),
    fn () => Kinds\Income::noIncome(),
    fn () => Kinds\Income::rentalIncome(),
]);

it('calculates the net monthly amount if not provided', function () {
    $data = IncomeFormData::fromIncome(Income::factory()->make([
        'kind_id' => Kinds\Income::otherIncome()->value,
        'net_standard_pay' => 1000,
        'income_period' => (string) Frequency::weekly(),
        'net_monthly_amount' => null,
    ]));

    $traveller = (new SaveIncomeBaseSalary())->__invoke(new IncomeFormTraveller(
        Income::factory()->current()->create([
            'kind_id' => Kinds\Income::PAYGEmployment()->value,
        ]),
        $data
    ));

    expect($traveller->income)
        ->net_monthly_amount->toBe(4333.33);
});

it('will remove any persisted income values if set to previous for payg employment', function () {
    $data = IncomeFormData::fromIncome(Income::factory()->make([
        'kind_id' => Kinds\Income::PAYGEmployment()->value,
        'net_standard_pay' => 123.45,
        'income_period' => (string) Frequency::daily(),
        'gross_annual_income' => 12345.67,
        'net_monthly_amount' => 1234.56,
    ]));

    $traveller = (new SaveIncomeBaseSalary())->__invoke(new IncomeFormTraveller(
        Income::factory()->previous()->create([
            'kind_id' => Kinds\Income::PAYGEmployment()->value,
            'net_standard_pay' => 123.45,
            'income_period' => (string) Frequency::daily(),
            'gross_annual_income' => 12345.67,
            'net_monthly_amount' => 1234.56,
        ]),
        $data
    ));

    expect($traveller->income)
        ->net_standard_pay->toBeNull()
        ->income_period->toBeNull()
        ->gross_annual_income->toBeNull()
        ->net_monthly_amount->toBeNull();
});

it('will remove any persisted income values if set to previous for self employed employment', function () {
    $data = IncomeFormData::fromIncome(Income::factory()->make([
        'kind_id' => Kinds\Income::selfEmployed()->value,
        'revenue' => 123.45,
        'income_period' => (string) Frequency::daily(),
        'gross_annual_income' => 12345.67,
        'net_monthly_amount' => 1234.56,
    ]));

    $traveller = (new SaveIncomeBaseSalary())->__invoke(new IncomeFormTraveller(
        Income::factory()->previous()->create([
            'kind_id' => Kinds\Income::selfEmployed()->value,
            'revenue' => 123.45,
            'income_period' => (string) Frequency::daily(),
            'gross_annual_income' => 12345.67,
            'net_monthly_amount' => 1234.56,
        ]),
        $data
    ));

    expect($traveller->income)
        ->revenue->toBeNull()
        ->income_period->toBeNull()
        ->gross_annual_income->toBeNull()
        ->net_monthly_amount->toBeNull();
});
