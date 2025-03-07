<?php

declare(strict_types=1);

use App\Enums\LivingExpenseType;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Lixi\Actions\AssociateLivingExpenses;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use App\Nodifi\Money\Money;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    InvokesActions::class,
)->group('Lixi', 'Lixi-Action');

it('associates living expenses with an application', function () {
    $traveler = LixiTraveler::make()->setApplication(
        Application::factory()->has(Loan::factory()->consumer())->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440')));

    $this->invokeAction(AssociateLivingExpenses::class, $traveler);

    expect($traveler->getApplication()->expenses()->where([
        'kind_id' => '11-16',
        'payment_frequency' => 'Monthly',
        'payment_amount' => 5468.32,
    ])->count())->toBe(1);
});

it('associates living expenses with an applicant', function () {
    $traveler = LixiTraveler::make()->setApplication(
        $application = Application::factory()->has(Loan::factory()->consumer())->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440')));

    $traveler->setFamResource(
        'Family_5163095',
        ($person = $application->people()->save(Person::factory()->make()))->getKey()
    );

    $this->invokeAction(AssociateLivingExpenses::class, $traveler);

    expect($application
        ->expenses()->where([
            'kind_id' => '11-16',
            'payment_frequency' => 'Monthly',
            'payment_amount' => 5468.32,
        ])
        ->whereHas('people', fn ($q) => $q->where('expenseable_id', $person->getKey()))
        ->exists())->toBeTrue();
});

it('associates living expenses with all applicants', function () {
    $traveler = LixiTraveler::make()->setApplication(
        $application = Application::factory()->has(Loan::factory()->consumer())->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-b7cd9129-6f0a-47a8-b2a8-d53dcccdb8aa-multiple-applicant-expenses')));

    $traveler->setFamResource(
        'Family_7635048',
        ($person1 = $application->people()->save(Person::factory()->make()))->getKey()
    );

    $traveler->setFamResource(
        'Family_7642234',
        ($person2 = $application->people()->save(Person::factory()->make()))->getKey()
    );

    $this->invokeAction(AssociateLivingExpenses::class, $traveler);

    expect($application->expenses()->living()->where([
        'payment_frequency' => 'Monthly',
    ])->whereHas('people', fn ($q) => $q->whereIn('expenseable_id', [$person1->getKey(), $person2->getKey()]), 2)
        ->count())->toBe(1);
});

it('handles no expense details', function () {
    $traveler = LixiTraveler::make()->setApplication(
        Application::factory()->has(Loan::factory()->consumer())->create()
    )->setLixiPackage(LixiPackage::make([
        'Package' => [
            'Content' => [
                'Application' => [
                    'Household' => [
                        [
                            'ExpenseDetails' => [],
                            'OtherCommitment' => [],
                        ],
                    ],
                ],
            ],
        ],
    ]));

    $this->invokeAction(AssociateLivingExpenses::class, $traveler);

    expect($traveler->getApplication()->expenses()->doesntExist())->toBeTrue();
});

it('handles no category details', function () {
    $traveler = LixiTraveler::make()->setApplication(
        Application::factory()->has(Loan::factory()->consumer())->create()
    )->setLixiPackage(LixiPackage::make([
        'Package' => [
            'Content' => [
                'Application' => [
                    'Household' => [
                        [
                            'ExpenseDetails' => [
                                'LivingExpense' => [
                                    [
                                        '@Amount' => 1200.00,
                                        '@Frequency' => 'Yearly',
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ]));

    $this->invokeAction(AssociateLivingExpenses::class, $traveler);

    $expenses = $traveler->getApplication()->expenses()->get();

    expect($expenses)->toHaveCount(1);

    tap($expenses->first(), function (Expense $expense) {
        expect($expense->payment_amount)->toBe(null);
    });
});

it('increments existing living expense records of the same kind', function () {
    $traveler = LixiTraveler::make()->setApplication(
        $application = Application::factory()->has(Loan::factory()->consumer())->create()
    )->setLixiPackage(LixiPackage::make([
        'Package' => [
            'Content' => [
                'Application' => [
                    'Household' => [
                        [
                            'ExpenseDetails' => [
                                'LivingExpense' => [
                                    [
                                        '@Category' => 'Other',
                                        '@Amount' => 1200.00,
                                        '@Frequency' => 'Yearly',
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ]));

    $application->expenses()->create([
        'kind_id' => '11-16',
        'living_other_living_expenses' => 100.00,
        'payment_amount' => 100.00,
    ]);

    $this->invokeAction(AssociateLivingExpenses::class, $traveler);

    $expenses = $traveler->getApplication()->expenses()->get();

    expect($expenses)->toHaveCount(1);

    tap($expenses->first(), function (Expense $expense) {
        expect($expense->living_other_living_expenses)->toBe(200.00);
        expect($expense->payment_amount)->toBe(200.00);
        expect($expense->payment_frequency)->toBe('Monthly');
    });
});

it('associates multiple living expense records for business applications', function () {
    $traveler = LixiTraveler::make()->setApplication(
        $application = Application::factory()->has(Loan::factory()->commercial())->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/engagement-20992-commercial-finance')));

    $traveler->setFamResource(
        'Family_10682751',
        ($directorOne = $application->people()->save(Person::factory()->make([
            'first_name' => 'First',
            'last_name' => 'Director',
        ])))->getKey()
    );

    $traveler->setFamResource(
        'Family_4623810',
        ($directorTwo = $application->people()->save(Person::factory()->make([
            'first_name' => 'Second',
            'last_name' => 'Director',
        ])))->getKey()
    );

    $this->invokeAction(AssociateLivingExpenses::class, $traveler);

    // Ensure the correct number of expenses have been created
    expect($application->expenses()->living()->count())->toBe(2);
    expect($directorOne->expenses()->living()->count())->toBe(1);
    expect($directorTwo->expenses()->living()->count())->toBe(1);

    $directorOneExpenses = $directorOne->expenses()->living()->with('livingExpenses:expense_id,type,amount,frequency')->first();
    $directorTwoExpenses = $directorTwo->expenses()->living()->with('livingExpenses:expense_id,type,amount,frequency')->first();

    // Ensure the correctly portioned expenses have been created
    expect($directorOneExpenses)
        ->living_lifestyle->toBe(915.0)
        ->living_other_living_expenses->toBe(592.5)
        ->living_food_and_clothing->toBe(1_600.0)
        ->living_tv_and_communications->toBe(85.0)
        ->living_insurance->toBe(0.0)
        ->living_transport->toBe(302.50)
        ->living_utilities_and_rates->toBe(230.0)
        ->living_education->toBe(875.0)
        ->payment_amount->toBe(4600.0)
        ->payment_frequency->toEqual(Frequency::monthly());

    expect($directorOneExpenses->livingExpenses->map->only(['type', 'amount', 'frequency']))
        ->toHaveCount(10)
        ->contains([
            ['type' => LivingExpenseType::RecreationAndEntertainment, 'amount' => Money::make(915.0), 'frequency' => Frequency::monthly()],
            ['type' => LivingExpenseType::OtherGeneralLiving, 'amount' => Money::make(592.5), 'frequency' => Frequency::monthly()],
            ['type' => LivingExpenseType::GroceriesFoodAndAlcohol, 'amount' => Money::make(1_600.0), 'frequency' => Frequency::monthly()],
            ['type' => LivingExpenseType::PhoneAndInternet, 'amount' => Money::make(85.0), 'frequency' => Frequency::monthly()],
            ['type' => LivingExpenseType::HomeAndContentsInsurance, 'amount' => Money::make(0.0), 'frequency' => Frequency::monthly()],
            ['type' => LivingExpenseType::MotorVehicleMaintenance, 'amount' => Money::make(302.50), 'frequency' => Frequency::monthly()],
            ['type' => LivingExpenseType::Electricity, 'amount' => Money::make(230.50), 'frequency' => Frequency::monthly()],
            ['type' => LivingExpenseType::PublicSchooling, 'amount' => Money::make(875.0), 'frequency' => Frequency::monthly()],
        ]);

    expect($directorTwoExpenses)
        ->living_lifestyle->toBe(700.0)
        ->living_other_living_expenses->toBe(200.0)
        ->living_food_and_clothing->toBe(1_175.0)
        ->living_tv_and_communications->toBe(100.0)
        ->living_insurance->toBe(245.0)
        ->living_transport->toBe(232.5)
        ->living_utilities_and_rates->toBe(225.0)
        ->living_education->toBe(500.0)
        ->payment_amount->toBe(3_377.5)
        ->payment_frequency->toEqual(Frequency::monthly());

    expect($directorTwoExpenses->livingExpenses->map->only(['type', 'amount', 'frequency']))
        ->toHaveCount(10)
        ->contains([
            ['type' => LivingExpenseType::RecreationAndEntertainment, 'amount' => Money::make(700.0), 'frequency' => Frequency::monthly()],
            ['type' => LivingExpenseType::OtherGeneralLiving, 'amount' => Money::make(200.0), 'frequency' => Frequency::monthly()],
            ['type' => LivingExpenseType::GroceriesFoodAndAlcohol, 'amount' => Money::make(1_175.0), 'frequency' => Frequency::monthly()],
            ['type' => LivingExpenseType::PhoneAndInternet, 'amount' => Money::make(100.0), 'frequency' => Frequency::monthly()],
            ['type' => LivingExpenseType::HomeAndContentsInsurance, 'amount' => Money::make(245.0), 'frequency' => Frequency::monthly()],
            ['type' => LivingExpenseType::MotorVehicleMaintenance, 'amount' => Money::make(232.50), 'frequency' => Frequency::monthly()],
            ['type' => LivingExpenseType::Electricity, 'amount' => Money::make(225.0), 'frequency' => Frequency::monthly()],
            ['type' => LivingExpenseType::PublicSchooling, 'amount' => Money::make(500.0), 'frequency' => Frequency::monthly()],
        ]);
});
