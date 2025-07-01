<?php

declare(strict_types=1);

use App\Enums\LivingExpenseType;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\LivingExpense;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Lixi\Actions\AssociateLivingExpenses;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use App\Nodifi\Money\Money;
use Illuminate\Support\Collection;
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
        expect($expense->payment_amount)->toBe(0.00);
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

    $expense = $application->expenses()->create([
        'kind_id' => '11-16',
        'living_other_living_expenses' => 100.00,
        'payment_amount' => 100.00,
    ]);

    $expense->livingExpenses()->save(
        LivingExpense::factory()->make([
            'type' => LivingExpenseType::OtherGeneralLiving,
            'amount' => Money::make(100.00),
            'frequency' => Frequency::monthly(),
        ])
    );

    $this->invokeAction(AssociateLivingExpenses::class, $traveler);

    $expenses = $traveler->getApplication()->expenses()->get();

    expect($expenses)->toHaveCount(1);

    tap($expenses->first(), function (Expense $expense) {
        expect($expense->livingExpenses)->toHaveCount(1)
            ->and($expense->livingExpenseByType(LivingExpenseType::OtherGeneralLiving))
            ->amount->toFloat()->toBe(200.00)
            ->frequency->toBe(Frequency::monthly());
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

    $directorOneLivingExpenses = $directorOneExpenses->livingExpenses->map->only(['type', 'amount', 'frequency']);
    $directorTwoLivingExpenses = $directorTwoExpenses->livingExpenses->map->only(['type', 'amount', 'frequency']);

    expect($directorOneLivingExpenses)->toHaveCount(16);

    expectLivingExpenseMatch($directorOneLivingExpenses, [
        ['type' => LivingExpenseType::ClothingAndPersonalCare, 'amount' => 340.00, 'frequency' => Frequency::monthly()],
        ['type' => LivingExpenseType::Electricity, 'amount' => 87.50, 'frequency' => Frequency::monthly()],
        ['type' => LivingExpenseType::GroceriesFoodAndAlcohol, 'amount' => 1_600.00, 'frequency' => Frequency::monthly()],
        ['type' => LivingExpenseType::MedicalAndHealth, 'amount' => 100.00, 'frequency' => Frequency::monthly()],
        ['type' => LivingExpenseType::MotorVehicleFuel, 'amount' => 157.50, 'frequency' => Frequency::monthly()],
        ['type' => LivingExpenseType::MotorVehicleMaintenance, 'amount' => 82.50, 'frequency' => Frequency::monthly()],
        ['type' => LivingExpenseType::MotorVehicleRegistration, 'amount' => 52.50, 'frequency' => Frequency::monthly()],
        ['type' => LivingExpenseType::OtherGeneralLiving, 'amount' => 530.00, 'frequency' => Frequency::monthly()],
        ['type' => LivingExpenseType::OwnerOccupiedCouncilRates, 'amount' => 82.50, 'frequency' => Frequency::monthly()],
        ['type' => LivingExpenseType::OwnerOccupiedPropertyMaintenance, 'amount' => 62.50, 'frequency' => Frequency::monthly()],
        ['type' => LivingExpenseType::PayTvAndStreamingServices, 'amount' => 20.00, 'frequency' => Frequency::monthly()],
        ['type' => LivingExpenseType::PhoneAndInternet, 'amount' => 65.00, 'frequency' => Frequency::monthly()],
        ['type' => LivingExpenseType::PrivateSchooling, 'amount' => 875.00, 'frequency' => Frequency::monthly()],
        ['type' => LivingExpenseType::PublicTransportAndParking, 'amount' => 10.00, 'frequency' => Frequency::monthly()],
        ['type' => LivingExpenseType::RecreationAndEntertainment, 'amount' => 475.00, 'frequency' => Frequency::monthly()],
        ['type' => LivingExpenseType::Water, 'amount' => 60.00, 'frequency' => Frequency::monthly()],
    ]);

    expect($directorTwoLivingExpenses)->toHaveCount(14);

    expectLivingExpenseMatch($directorTwoLivingExpenses, [
        ['type' => LivingExpenseType::ClothingAndPersonalCare, 'amount' => 425.00, 'frequency' => Frequency::monthly()],
        ['type' => LivingExpenseType::GroceriesFoodAndAlcohol, 'amount' => 750.00, 'frequency' => Frequency::monthly()],
        ['type' => LivingExpenseType::HealthInsurance, 'amount' => 155.00, 'frequency' => Frequency::monthly()],
        ['type' => LivingExpenseType::HomeAndContentsInsurance, 'amount' => 90.00, 'frequency' => Frequency::monthly()],
        ['type' => LivingExpenseType::MedicalAndHealth, 'amount' => 100.00, 'frequency' => Frequency::monthly()],
        ['type' => LivingExpenseType::MotorVehicleFuel, 'amount' => 150.00, 'frequency' => Frequency::monthly()],
        ['type' => LivingExpenseType::MotorVehicleInsurance, 'amount' => 35.00, 'frequency' => Frequency::monthly()],
        ['type' => LivingExpenseType::MotorVehicleRegistration, 'amount' => 47.50, 'frequency' => Frequency::monthly()],
        ['type' => LivingExpenseType::OwnerOccupiedCouncilRates, 'amount' => 175.00, 'frequency' => Frequency::monthly()],
        ['type' => LivingExpenseType::OwnerOccupiedPropertyMaintenance, 'amount' => 200.00, 'frequency' => Frequency::monthly()],
        ['type' => LivingExpenseType::PayTvAndStreamingServices, 'amount' => 100.00, 'frequency' => Frequency::monthly()],
        ['type' => LivingExpenseType::PrivateSchooling, 'amount' => 500.00, 'frequency' => Frequency::monthly()],
        ['type' => LivingExpenseType::RecreationAndEntertainment, 'amount' => 600.00, 'frequency' => Frequency::monthly()],
        ['type' => LivingExpenseType::Water, 'amount' => 50.00, 'frequency' => Frequency::monthly()],
    ]);
});

/**
 * @param  array{type: \App\Enums\LivingExpenseType, amount: float, frequency: \App\Nodifi\Enum\Values\Frequency}  $expectations
 */
function expectLivingExpenseMatch(Collection $expenses, array $expectations): void
{
    foreach ($expectations as $expectation) {
        expect($expenses->firstWhere('type', $expectation['type']))
            ->not->toBeNull()
            ->amount->toFloat()->toBe($expectation['amount'])
            ->frequency->toBe($expectation['frequency']);
    }
}
