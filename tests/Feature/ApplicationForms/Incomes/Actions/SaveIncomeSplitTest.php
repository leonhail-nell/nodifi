<?php

declare(strict_types=1);

use App\ApplicationForms\Incomes\Actions\SaveIncomeSplit;
use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormData;
use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormTraveller;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Nodifi\Enum\Kinds;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('saves the income split', function () {
    $data = IncomeFormData::fromIncome(Income::factory()
        ->create([
            'kind_id' => Kinds\Income::otherIncome()->value,
            'primary_income_split' => '30.0',
        ]));

    $traveller = (new SaveIncomeSplit())->__invoke(new IncomeFormTraveller(
        Income::factory()
            ->current()
            ->for(Application::factory()->consumerNonBorrowingSpouse())
            ->create([
                'kind_id' => Kinds\Income::rentalIncome()->value,
                'primary_income_split' => 100,
            ]),
        $data
    ));

    expect($traveller->income)
        ->primary_income_split->toBe(30)
        ->people->count()->toBe(2);
});

it('ignores the split percentage when there is not two people on the application', function () {
    $data = IncomeFormData::fromIncome(Income::factory()
        ->create([
            'kind_id' => Kinds\Income::otherIncome()->value,
            'primary_income_split' => 30,
        ]));

    $traveller = (new SaveIncomeSplit())->__invoke(new IncomeFormTraveller(
        Income::factory()
            ->current()
            ->for(Application::factory()->consumerIndividual())
            ->create([
                'kind_id' => Kinds\Income::rentalIncome()->value,
                'primary_income_split' => 100,
            ]),
        $data
    ));

    expect($traveller->income)
        ->primary_income_split->toBe(100)
        ->people->count()->toBe(1);
});

it('ignores the split if the income is not a rental', function () {
    $data = IncomeFormData::fromIncome(Income::factory()
        ->create([
            'kind_id' => Kinds\Income::otherIncome()->value,
            'primary_income_split' => 30,
        ]));

    $traveller = (new SaveIncomeSplit())->__invoke(new IncomeFormTraveller(
        Income::factory()
            ->current()
            ->for(Application::factory()->consumerIndividual())
            ->create([
                'kind_id' => Kinds\Income::otherIncome()->value,
                'primary_income_split' => 100,
            ]),
        $data
    ));

    expect($traveller->income)
        ->primary_income_split->toBe(100)
        ->people->count()->toBe(0);
});

it('saves a previously split income', function () {
    $data = IncomeFormData::fromIncome(Income::factory()
        ->create([
            'kind_id' => Kinds\Income::otherIncome()->value,
            'primary_income_split' => 100,
        ]));

    $traveller = (new SaveIncomeSplit())->__invoke(new IncomeFormTraveller(
        Income::factory()
            ->current()
            ->for(Application::factory()->consumerJoint())
            ->create([
                'kind_id' => Kinds\Income::rentalIncome()->value,
                'primary_income_split' => 30,
            ]),
        $data
    ));

    expect($traveller->income)
        ->primary_income_split->toBe(100)
        ->people->count()->toBe(1);
});
