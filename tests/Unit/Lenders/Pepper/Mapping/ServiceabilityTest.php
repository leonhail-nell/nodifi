<?php

declare(strict_types=1);

use App\Enums\LivingExpenseType;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability\BasicExpense;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability\OtherExpense;
use App\Lenders\Integrations\Pepper\Enum\Consumer\ApplicantAssetType;
use App\Lenders\Integrations\Pepper\Enum\Consumer\BasicExpenseType;
use App\Lenders\Integrations\Pepper\Enum\Consumer\OtherExpenseType;
use App\Lenders\Integrations\Pepper\Enum\Frequency;
use App\Lenders\Integrations\Pepper\Enum\LiabilityType;
use App\Lenders\Integrations\Pepper\Enum\Owner;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Models\Application\LivingExpense;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Kinds\Expense as ExpenseKind;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Values;
use App\Nodifi\Enum\Values\Frequency as NodifiFrequency;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use App\Nodifi\Support\FinancialObjects\IncomeSplit;
use Illuminate\Support\Collection;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Pepper', 'Lenders-Pepper-Mapping');

it('omits nbs income from serviceability', function () {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()
        ->consumerIndividualNbs()
        ->withLoanSelectedLenderPepperConsumer()
        ->create();

    $applicant = $application->primaryApplicant();
    $nbs = $application->people->firstWhere(fn ($person) => $person->parentParts->pluck('kind_id')->contains(Part::nonBorrowingSpouse()->value));

    /** @var \App\Models\Application\Income */
    $applicantIncome = $applicant->incomes()->save(
        Income::factory()->currentPaygEmployment()->make()
    );

    /** @var \App\Models\Application\Income */
    $nbsIncome = $nbs->incomes()->save(
        Income::factory()->currentPaygEmployment()->make()
    );

    $applicantIncome->application()->associate($application)->save();
    $nbsIncome->application()->associate($application)->save();

    $serviceability = Serviceability::fromModel($application->refresh());

    tap(collect($serviceability->income), function (Collection $income) use ($applicantIncome, $nbsIncome) {
        expect($income->contains(fn ($i) => str_contains($i->incomeId, $applicantIncome->id)))->toBeTrue();
        expect($income->contains(fn ($i) => str_contains($i->incomeId, $nbsIncome->id)))->toBeFalse();
    });
});

it('maps housing expenses', function (callable $kind) {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()
        ->consumerIndividual()
        ->withLoanSelectedLenderPepperConsumer()
        ->create();

    $application->expenses()->save(
        Expense::factory()->make([
            'kind_id' => $kind = $kind(),
            'payment_amount' => 1200.00,
            'payment_frequency' => 'Annual',
        ])
    );

    tap(
        collect(Serviceability::fromModel($application)->otherExpenses),
        function (Collection $expenses) {
            expect($expenses->filter(function (OtherExpense $expense) {
                return $expense->frequency->equals(Frequency::monthly())
                    && $expense->amount->isEqualTo(Money::make(100))
                    && $expense->type->equals(OtherExpenseType::housing());
            }))->toHaveCount(1);
        }
    );
})->with('housingExpenseProvider');

dataset('housingExpenseProvider', function () {
    yield 'Boarder' => [fn () => ExpenseKind::boarder()->value];

    yield 'Employer provided' => [fn () => ExpenseKind::employerProvided()->value];

    yield 'Living with parents' => [fn () => ExpenseKind::livingWithParents()->value];

    yield 'Own outright' => [fn () => ExpenseKind::ownOutright()->value];

    yield 'Renter - Agent' => [fn () => ExpenseKind::renterAgent()->value];

    yield 'Renter - Private' => [fn () => ExpenseKind::renterPrivate()->value];
});

it('maps education loan expenses', function () {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()
        ->consumerIndividual()
        ->withLoanSelectedLenderPepperConsumer()
        ->create();

    $application->expenses()->save(
        Expense::factory()->make([
            'kind_id' => (string) ExpenseKind::HECSHelp(),
            'payment_amount' => 50.00,
            'payment_frequency' => (string) NodifiFrequency::weekly(),
        ])
    );

    tap(
        collect(Serviceability::fromModel($application)->otherExpenses),
        function (Collection $expenses) {
            expect($expenses->filter(function (OtherExpense $expense) {
                return $expense->frequency->equals(Frequency::monthly())
                    && $expense->amount->isEqualTo(Money::make(216.67))
                    && $expense->type->equals(OtherExpenseType::educationLoan());
            }))->toHaveCount(1);
        }
    );
});

it('maps private school fees', function () {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()
        ->consumerIndividual()
        ->withLoanSelectedLenderPepperConsumer()
        ->create();

    $application->expenses->first->isLivingExpenses()->livingExpenses()->save(
        LivingExpense::factory()->make([
            'type' => LivingExpenseType::PrivateSchooling,
            'amount' => 100.00,
            'frequency' => NodifiFrequency::monthly(),
        ])
    );

    tap(
        collect(Serviceability::fromModel($application)->otherExpenses),
        function (Collection $expenses) {
            expect($expenses->filter(function (OtherExpense $expense) {
                return $expense->frequency->equals(Frequency::monthly())
                    && $expense->amount->isEqualTo(Money::make(100.0))
                    && $expense->type->equals(OtherExpenseType::privateSchoolFees());
            }))->toHaveCount(1);
        }
    );
});

it('maps new living expenses', function () {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()
        ->consumerIndividual()
        ->withLoanSelectedLenderPepperConsumer()
        ->create();

    $application->expenses->first->isLivingExpenses()->livingExpenses()->saveMany([
        LivingExpense::factory()->groceriesFoodAndAlcohol()->make(),
        LivingExpense::factory()->motorVehicleMaintenance()->make(),
        LivingExpense::factory()->electricity()->make(),
        LivingExpense::factory()->recreationAndEntertainment()->make(),
        LivingExpense::factory()->phoneAndInternet()->make(),
        LivingExpense::factory()->earlyChildhoodEducation()->make(),
        LivingExpense::factory()->familyMaintenance()->make(),
        LivingExpense::factory()->homeAndContentsInsurance()->make(),
        LivingExpense::factory()->publicSchooling()->make(),
        LivingExpense::factory()->otherGeneralLiving()->make(),
    ]);

    $serviceability = Serviceability::fromModel($application);

    expect(extractExpenseByType(OtherExpenseType::household(), $serviceability->otherExpenses))
        ->amount->toFloat()->toBe(100.00)
        ->and(extractExpenseByType(OtherExpenseType::additionalVehicleExpenses(), $serviceability->otherExpenses))
        ->amount->toFloat()->toBe(100.00)
        ->and(extractExpenseByType(OtherExpenseType::other(), $serviceability->otherExpenses))
        ->amount->toFloat()->toBe(200.00)
        ->and(extractExpenseByType(OtherExpenseType::alimonyPayment(), $serviceability->otherExpenses))
        ->amount->toFloat()->toBe(100.00)
        ->and(extractExpenseByType(BasicExpenseType::utilities(), $serviceability->basicExpenses))
        ->amount->toFloat()->toBe(100.00)
        ->and(extractExpenseByType(BasicExpenseType::basic(), $serviceability->basicExpenses))
        ->amount->toFloat()->toBe(100.00)
        ->and(extractExpenseByType(BasicExpenseType::fees(), $serviceability->basicExpenses))
        ->amount->toFloat()->toBe(200.00)
        ->and(extractExpenseByType(BasicExpenseType::homeInsurance(), $serviceability->basicExpenses))
        ->amount->toFloat()->toBe(100.00);
});

function extractExpenseByType(OtherExpenseType|BasicExpenseType $type, array $expenses): OtherExpense|BasicExpense
{
    return collect($expenses)->first(fn (OtherExpense|BasicExpense $expense) => $expense->type->equals($type));
}

it("maps only valid applicants' assets", function () {
    $application = Application::factory()
        ->consumerIndividualNbs()
        ->create();

    $notOnPartTree = $application->people()->save(Person::factory()->create());

    $fo = FinancialObject::empty()
        ->addAsset(Asset::factory()->businessAccount()->create())
        ->attachApplication($application)
        ->attachParty($application->primaryApplicant());

    FinancialObject::empty()
        ->addAsset(Asset::factory()->businessAccount()->create())
        ->attachApplication($application)
        ->attachParty($application->secondaryPerson());

    FinancialObject::empty()
        ->addAsset(Asset::factory()->businessAccount()->create())
        ->attachApplication($application)
        ->attachParty($notOnPartTree);

    $serviceability = Serviceability::fromModel($application);

    expect($serviceability->applicantAssets)
        ->toHaveCount(1)
        ->{0}->applicantAssetId->toContain($fo->asset->id)
        ->{0}->type->toBe(ApplicantAssetType::savings())
        ->{0}->value->toBe(54321.0)
        ->{0}->description->toBe('')
        ->{0}->owner->toBe(Owner::Primary);
});

it('maps living expenses', function () {
    $application = Application::factory()
        ->consumerIndividualNbs()
        ->create();

    $application->expenses()->save(Expense::factory()
        ->has(LivingExpense::factory()->state([
            'type' => LivingExpenseType::RecreationAndEntertainment,
            'amount' => 100,
            'frequency' => Values\Frequency::monthly(),
        ]))
        ->has(LivingExpense::factory()->state([
            'type' => LivingExpenseType::ClothingAndPersonalCare,
            'amount' => 100,
            'frequency' => Values\Frequency::monthly(),
        ]))
        ->has(LivingExpense::factory()->state([
            'type' => LivingExpenseType::Electricity,
            'amount' => 100,
            'frequency' => Values\Frequency::monthly(),
        ]))
        ->has(LivingExpense::factory()->state([
            'type' => LivingExpenseType::HomeAndContentsInsurance,
            'amount' => 100,
            'frequency' => Values\Frequency::monthly(),
        ]))
        ->has(LivingExpense::factory()->state([
            'type' => LivingExpenseType::MotorVehicleInsurance,
            'amount' => 100,
            'frequency' => Values\Frequency::monthly(),
        ]))
        ->has(LivingExpense::factory()->state([
            'type' => LivingExpenseType::EarlyChildhoodEducation,
            'amount' => 100,
            'frequency' => Values\Frequency::monthly(),
        ]))
        ->has(LivingExpense::factory()->state([
            'type' => LivingExpenseType::HolidaysAndTravel,
            'amount' => 100,
            'frequency' => Values\Frequency::monthly(),
        ]))
        ->create([
            'kind_id' => (string) Kinds\Expense::livingExpenses(),
        ])
    );

    $serviceability = Serviceability::fromModel($application);

    expect($serviceability->basicExpenses)
        ->toHaveCount(8)
        ->{0}->amount->toFloat()->toBe(100.0)
        ->{1}->amount->toFloat()->toBe(100.0)
        ->{2}->amount->toFloat()->toBe(100.0)
        ->{3}->amount->toFloat()->toBe(100.0)
        ->{4}->amount->toFloat()->toBe(100.0)
        ->{5}->amount->toFloat()->toBe(100.0)
        ->{6}->amount->toFloat()->toBe(100.0)
        ->{7}->amount->toFloat()->toBe(0.0);
});

it('maps other expenses', function () {
    $application = Application::factory()
        ->consumerIndividualNbs()
        ->create();

    $application->expenses()->save(Expense::factory()
        ->has(LivingExpense::factory()->state([
            'type' => LivingExpenseType::OwnerOccupiedCouncilRates,
            'amount' => 100,
            'frequency' => Values\Frequency::monthly(),
        ]))
        ->has(LivingExpense::factory()->state([
            'type' => LivingExpenseType::InvestmentPropertyCouncilRates,
            'amount' => 100,
            'frequency' => Values\Frequency::monthly(),
        ]))
        ->has(LivingExpense::factory()->state([
            'type' => LivingExpenseType::PhoneAndInternet,
            'amount' => 100,
            'frequency' => Values\Frequency::monthly(),
        ]))
        ->has(LivingExpense::factory()->state([
            'type' => LivingExpenseType::HealthInsurance,
            'amount' => 100,
            'frequency' => Values\Frequency::monthly(),
        ]))
        ->has(LivingExpense::factory()->state([
            'type' => LivingExpenseType::SicknessAccidentIncomeLifeInsurance,
            'amount' => 100,
            'frequency' => Values\Frequency::monthly(),
        ]))
        ->has(LivingExpense::factory()->state([
            'type' => LivingExpenseType::MotorVehicleMaintenance,
            'amount' => 100,
            'frequency' => Values\Frequency::monthly(),
        ]))
        ->has(LivingExpense::factory()->state([
            'type' => LivingExpenseType::GroceriesFoodAndAlcohol,
            'amount' => 100,
            'frequency' => Values\Frequency::monthly(),
        ]))
        ->has(LivingExpense::factory()->state([
            'type' => LivingExpenseType::FamilyMaintenance,
            'amount' => 100,
            'frequency' => Values\Frequency::monthly(),
        ]))
        ->has(LivingExpense::factory()->state([
            'type' => LivingExpenseType::PrivateSchooling,
            'amount' => 100,
            'frequency' => Values\Frequency::monthly(),
        ]))
        ->create([
            'kind_id' => (string) Kinds\Expense::livingExpenses(),
        ])
    );

    $application->primaryApplicant()->expenses()->save(Expense::factory()->create([
        'application_id' => $application->id,
        'kind_id' => Kinds\Expense::renterAgent(),
        'payment_amount' => 100,
        'payment_frequency' => Values\Frequency::monthly(),
    ]));

    $application->primaryApplicant()->expenses()->save(Expense::factory()->create([
        'application_id' => $application->id,
        'kind_id' => Kinds\Expense::HECSHelp(),
        'payment_amount' => 100,
        'payment_frequency' => Values\Frequency::monthly(),
    ]));

    $serviceability = Serviceability::fromModel($application->refresh());

    expect($serviceability->otherExpenses)
        ->toHaveCount(12)
        ->{0}->amount->toFloat()->toBe(100.0)
        ->{1}->amount->toFloat()->toBe(100.0)
        ->{2}->amount->toFloat()->toBe(100.0)
        ->{3}->amount->toFloat()->toBe(100.0)
        ->{4}->amount->toFloat()->toBe(100.0)
        ->{5}->amount->toFloat()->toBe(100.0)
        ->{6}->amount->toFloat()->toBe(100.0)
        ->{7}->amount->toFloat()->toBe(100.0)
        ->{8}->amount->toFloat()->toBe(100.0)
        ->{9}->amount->toFloat()->toBe(0.0)
        ->{10}->amount->toFloat()->toBe(100.0)
        ->{11}->amount->toFloat()->toBe(100.0);
});

it('maps incomes once, even if they are attached to multiple people', function () {
    $application = Application::factory()->consumerJoint()->create();

    $application->incomes()->delete();

    $income = $application->primaryApplicant()->incomes()->save(
        Income::factory()->current()->make([
            'application_id' => $application,
            'kind_id' => (string) Kinds\Income::rentalIncome(),
            'investment_income' => 1000,
            'income_period' => (string) Values\Frequency::monthly(),
        ])
    );

    $income->people()->save($application->secondaryPerson());

    IncomeSplit::make($income->refresh())->split(25);

    $data = Serviceability::fromModel($application->refresh());

    expect($data->income)->toHaveCount(1);
});

it('maps liabilities, excuding HECS loans', function () {
    $application = Application::factory()
        ->consumerJoint()
        ->create();

    $application->liabilities()->delete();

    FinancialObject::empty()
        ->addLiability(
            Liability::factory()->create([
                'kind_id' => Kinds\Liability::HECSHELP(),
                'amount_owing' => 10_000,
            ]),
            Expense::factory()->create([
                'kind_id' => Kinds\Expense::HECSHelp(),
                'payment_amount' => 1_000,
                'payment_frequency' => Values\Frequency::monthly(),
            ]),
        )
        ->attachApplication($application)
        ->attachParty($application->primaryApplicant());

    $l1 = FinancialObject::empty()
        ->addLiability(
            Liability::factory()->create([
                'kind_id' => Kinds\Liability::carLoan(),
                'amount_financed' => 20_000,
                'amount_owing' => 12_000,
                'financial_institution' => Values\FinancialInstitution::other(),
                'other_institution' => 'Foo Bank',
            ]),
            Expense::factory()->create([
                'kind_id' => Kinds\Expense::carLoan(),
                'payment_amount' => 1_200,
                'payment_frequency' => Values\Frequency::annual(),
            ]),
        )
        ->attachApplication($application)
        ->attachParty($application->primaryApplicant())
        ->liabilities->first();

    $l2 = FinancialObject::empty()
        ->addLiability(
            Liability::factory()->create([
                'kind_id' => Kinds\Liability::mortgageInvestment(),
                'amount_financed' => 100_000,
                'amount_owing' => 80_000,
                'financial_institution' => Values\FinancialInstitution::ANZ(),
            ]),
            Expense::factory()->create([
                'kind_id' => Kinds\Expense::mortgageInvestment(),
                'payment_amount' => 6_000,
                'payment_frequency' => Values\Frequency::monthly(),
            ]),
        )
        ->attachApplication($application)
        ->attachParties([
            $application->primaryApplicant(),
            $application->secondaryPerson(),
        ])
        ->liabilities->first();

    $data = Serviceability::fromModel($application->refresh());

    expect($data->liabilities)
        ->toHaveCount(2)
        ->{0}->liabilityId->toContain($l1->id)
        ->{0}->description->toBe('Car Loan (Foo Bank)')
        ->{0}->expenseAmount->toFloat()->toBe(100.0)
        ->{0}->expenseFrequency->toBe(Frequency::monthly())
        ->{0}->financier->toBe('Foo Bank')
        ->{0}->limit->toFloat()->toBe(20_000.0)
        ->{0}->outstandingAmount->toFloat()->toBe(12_000.0)
        ->{0}->type->toBe(LiabilityType::motorVehicleLoan())
        ->{0}->owner->toBe(Owner::Primary)
        ->{1}->liabilityId->toContain($l2->id)
        ->{1}->description->toBe('Mortgage - Investment (ANZ)')
        ->{1}->expenseAmount->toFloat()->toBe(6000.0)
        ->{1}->expenseFrequency->toBe(Frequency::monthly())
        ->{1}->financier->toBe(Values\FinancialInstitution::ANZ()->value)
        ->{1}->limit->toFloat()->toBe(100_000.0)
        ->{1}->outstandingAmount->toFloat()->toBe(80_000.0)
        ->{1}->type->toBe(LiabilityType::investmentProperties())
        ->{1}->owner->toBe(Owner::Joint);
});
