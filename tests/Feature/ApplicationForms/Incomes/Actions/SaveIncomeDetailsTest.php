<?php

declare(strict_types=1);

use App\ApplicationForms\Incomes\Actions\SaveIncomeDetails;
use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormData;
use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormTraveller;
use App\Enums\Applications\NoIncomeReason;
use App\Models\Application\Income;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Frequency;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('saves the income detals data', function () {
    $data = IncomeFormData::fromIncome(Income::factory()->make([
        'kind_id' => Kinds\Income::otherIncome()->value,
        'net_income' => 123.45,
        'income_period' => Frequency::daily()->value,
        'no_income_reason' => NoIncomeReason::Prison->value,
        'additional_notes' => 'The additional comments.',
        'other_benefit_description' => 'The other benefits description.',
    ]));

    $traveller = (new SaveIncomeDetails())->__invoke(new IncomeFormTraveller(
        Income::factory()->current()->create([
            'kind_id' => (string) Kinds\Income::otherIncome(),
        ]),
        $data
    ));

    expect($traveller->income)
        ->net_income->toBe(123.45)
        ->net_monthly_amount->toBe(3754.94)
        ->income_period->toBe(Frequency::daily()->value)
        ->no_income_reason->toBe(NoIncomeReason::Prison->value)
        ->additional_notes->toBe('The additional comments.')
        ->other_benefit_description->toBe('The other benefits description.');
});

it('does not save data if income is self employed', function () {
    $data = IncomeFormData::fromIncome(Income::factory()->make([
        'kind_id' => Kinds\Income::otherIncome()->value,
        'net_standard_pay' => 123.45,
        'income_period' => Frequency::daily()->value,
        'no_income_reason' => NoIncomeReason::Prison->value,
        'additional_notes' => 'The additional comments.',
        'other_benefit_description' => 'The other benefits description.',
    ]));

    $traveller = (new SaveIncomeDetails())->__invoke(new IncomeFormTraveller(
        Income::factory()->current()->create([
            'kind_id' => Kinds\Income::selfEmployed()->value,
            'net_standard_pay' => 0.0,
            'income_period' => Frequency::monthly()->value,
            'no_income_reason' => NoIncomeReason::Travel->value,
            'additional_notes' => 'Unchanged',
            'other_benefit_description' => 'Unchanged',
        ]),
        $data
    ));

    expect($traveller->income)
        ->net_standard_pay->toBe(0.0)
        ->income_period->toBe(Frequency::monthly()->value)
        ->no_income_reason->toBe(NoIncomeReason::Travel->value)
        ->additional_notes->toBe('Unchanged')
        ->other_benefit_description->toBe('Unchanged');
});

it('does not save data if income is payg employment', function () {
    $data = IncomeFormData::fromIncome(Income::factory()->make([
        'kind_id' => Kinds\Income::otherIncome()->value,
        'net_standard_pay' => 123.45,
        'income_period' => Frequency::daily()->value,
        'no_income_reason' => NoIncomeReason::Prison->value,
        'additional_notes' => 'The additional comments.',
        'other_benefit_description' => 'The other benefits description.',
    ]));

    $traveller = (new SaveIncomeDetails())->__invoke(new IncomeFormTraveller(
        Income::factory()->current()->create([
            'kind_id' => Kinds\Income::PAYGEmployment()->value,
            'net_standard_pay' => 0.0,
            'income_period' => Frequency::monthly()->value,
            'no_income_reason' => NoIncomeReason::Travel->value,
            'additional_notes' => 'Unchanged',
            'other_benefit_description' => 'Unchanged',
        ]),
        $data
    ));

    expect($traveller->income)
        ->net_standard_pay->toBe(0.0)
        ->income_period->toBe(Frequency::monthly()->value)
        ->no_income_reason->toBe(NoIncomeReason::Travel->value)
        ->additional_notes->toBe('Unchanged')
        ->other_benefit_description->toBe('Unchanged');
});

it('saves previous employments', function () {
    $data = IncomeFormData::fromIncome(Income::factory()->make([
        'kind_id' => Kinds\Income::otherIncome()->value,
        'net_income' => 123.45,
        'income_period' => Frequency::daily()->value,
        'no_income_reason' => NoIncomeReason::Prison->value,
        'additional_notes' => 'The additional comments.',
        'other_benefit_description' => 'The other benefits description.',
    ]));

    $traveller = (new SaveIncomeDetails())->__invoke(new IncomeFormTraveller(
        Income::factory()->previous()->create([
            'kind_id' => Kinds\Income::otherIncome()->value,
            'net_income' => 0.0,
            'income_period' => Frequency::monthly()->value,
            'no_income_reason' => NoIncomeReason::Travel->value,
            'additional_notes' => 'Unchanged',
            'other_benefit_description' => 'Unchanged',
        ]),
        $data
    ));

    expect($traveller->income)
        ->net_income->toBe(123.45)
        ->income_period->toBe(Frequency::daily()->value)
        ->no_income_reason->toBe(NoIncomeReason::Prison->value)
        ->additional_notes->toBe('The additional comments.')
        ->other_benefit_description->toBe('The other benefits description.');
});

it('saves the investment amount for rental incomes', function () {
    $data = IncomeFormData::fromIncome(Income::factory()->make([
        'kind_id' => Kinds\Income::otherIncome()->value,
        'net_income' => 123.45,
    ]));

    $traveller = (new SaveIncomeDetails())->__invoke(new IncomeFormTraveller(
        Income::factory()->current()->create([
            'kind_id' => Kinds\Income::rentalIncome()->value,
            'net_standard_pay' => null,
            'investment_income' => null,
        ]),
        $data
    ));

    expect($traveller->income)
        ->net_standard_pay->toBeNull()
        ->investment_income->toBe(123.45);
});
