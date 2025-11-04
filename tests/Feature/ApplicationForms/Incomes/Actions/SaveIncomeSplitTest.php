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

    expect($traveller->income->refresh())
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

    expect($traveller->income->refresh())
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

    expect($traveller->income->refresh())
        ->primary_income_split->toBe(100)
        ->people->count()->toBe(1);
});

it('saves rental income to secondary person', function () {
    $data = IncomeFormData::fromIncome(Income::factory()
        ->create([
            'kind_id' => Kinds\Income::otherIncome()->value,
            'primary_income_split' => 0,
        ]));

    $application = Application::factory()->consumerNonBorrowingSpouse()->create();
    $secondaryApplicant = $application->people->first(fn ($person) => ! $person->isPrimaryApplicant());

    $rentalIncome = Income::factory()
        ->current()
        ->for($application)
        ->create([
            'kind_id' => Kinds\Income::rentalIncome()->value,
        ]);

    $traveller = (new SaveIncomeSplit())->__invoke(new IncomeFormTraveller(
        $rentalIncome,
        $data,
        $secondaryApplicant
    ));

    expect($traveller->data->incomeSplit)
        ->primaryPerson->percentage->toBe(0)
        ->secondaryPerson->percentage->toBe(100);

    expect($traveller->income)
        ->primary_income_split->toBe(0)
        ->people->first()->isSecondaryPerson()->toBe(true);
});

it('assigns the income to the second person if percentage is 0', function () {
    $application = Application::factory()->consumerJoint()->create();

    $rentalIncome = Income::factory()
        ->current()
        ->for($application)
        ->create([
            'kind_id' => Kinds\Income::rentalIncome()->value,
        ]);

    $data = IncomeFormData::fromIncome(Income::factory()->centrelink()->create());
    $data->incomeSplit->splitRentalIncome = true;
    $data->incomeSplit->primaryPerson->percentage = 0;

    new SaveIncomeSplit()->__invoke(new IncomeFormTraveller(
        $rentalIncome,
        $data,
        $application->primaryApplicant(),
    ));

    expect($rentalIncome->refresh())
        ->primary_income_split->toBe(0)
        ->people->toHaveCount(1)
        ->people->get(0)->id->toBe($application->secondaryPerson()->id);
});

it('assigns the income to the primary person if percentage is 100', function () {
    $application = Application::factory()->consumerJoint()->create();

    $rentalIncome = Income::factory()
        ->current()
        ->for($application)
        ->create([
            'kind_id' => Kinds\Income::rentalIncome()->value,
        ]);

    $data = IncomeFormData::fromIncome(Income::factory()->centrelink()->create());
    $data->incomeSplit->splitRentalIncome = true;
    $data->incomeSplit->primaryPerson->percentage = 100;

    new SaveIncomeSplit()->__invoke(new IncomeFormTraveller(
        $rentalIncome,
        $data,
        $application->primaryApplicant(),
    ));

    expect($rentalIncome->refresh())
        ->primary_income_split->toBe(100)
        ->people->toHaveCount(1)
        ->people->get(0)->id->toBe($application->primaryApplicant()->id);
});

it('assigns the income to the second person if income is not split and is for the second person', function () {
    $application = Application::factory()->consumerJoint()->create();

    $rentalIncome = Income::factory()
        ->current()
        ->for($application)
        ->create([
            'kind_id' => Kinds\Income::rentalIncome()->value,
        ]);

    $data = IncomeFormData::fromIncome(Income::factory()->centrelink()->create());
    $data->incomeSplit->splitRentalIncome = false;
    $data->incomeSplit->primaryPerson->percentage = 50;

    new SaveIncomeSplit()->__invoke(new IncomeFormTraveller(
        $rentalIncome,
        $data,
        $application->secondaryPerson(),
    ));

    expect($rentalIncome->refresh())
        ->primary_income_split->toBe(0)
        ->people->toHaveCount(1)
        ->people->get(0)->id->toBe($application->secondaryPerson()->id);
});

it('assigns the income to the primary person if income is not split and is for the primary person', function () {
    $application = Application::factory()->consumerJoint()->create();

    $rentalIncome = Income::factory()
        ->current()
        ->for($application)
        ->create([
            'kind_id' => Kinds\Income::rentalIncome()->value,
        ]);

    $data = IncomeFormData::fromIncome(Income::factory()->centrelink()->create());
    $data->incomeSplit->splitRentalIncome = false;
    $data->incomeSplit->primaryPerson->percentage = 50;

    new SaveIncomeSplit()->__invoke(new IncomeFormTraveller(
        $rentalIncome,
        $data,
        $application->primaryApplicant(),
    ));

    expect($rentalIncome->refresh())
        ->primary_income_split->toBe(100)
        ->people->toHaveCount(1)
        ->people->get(0)->id->toBe($application->primaryApplicant()->id);
});

it('does not split an income if there is only one person on the application', function () {
    $application = Application::factory()->consumerIndividual()->create();

    $rentalIncome = Income::factory()
        ->current()
        ->for($application)
        ->create([
            'kind_id' => Kinds\Income::rentalIncome()->value,
        ]);

    $data = IncomeFormData::fromIncome(Income::factory()->centrelink()->create());
    $data->incomeSplit->splitRentalIncome = true;
    $data->incomeSplit->primaryPerson->percentage = 50;

    new SaveIncomeSplit()->__invoke(new IncomeFormTraveller(
        $rentalIncome,
        $data,
        $application->primaryApplicant(),
    ));

    expect($rentalIncome->refresh())
        ->primary_income_split->toBe(100)
        ->people->toHaveCount(1)
        ->people->get(0)->id->toBe($application->primaryApplicant()->id);
});
