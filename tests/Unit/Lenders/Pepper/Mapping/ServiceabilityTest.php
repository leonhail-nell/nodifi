<?php

declare(strict_types=1);

use App\Enums\LivingExpenseType;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability\BasicExpense;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability\OtherExpense;
use App\Lenders\Integrations\Pepper\Enum\Consumer\BasicExpenseType;
use App\Lenders\Integrations\Pepper\Enum\Consumer\OtherExpenseType;
use App\Lenders\Integrations\Pepper\Enum\Frequency;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\LivingExpense;
use App\Nodifi\Enum\Kinds\Expense as ExpenseKind;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Values\Frequency as NodifiFrequency;
use App\Nodifi\Money\Money;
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
        expect($income->contains('incomeId', $applicantIncome->id))->toBeTrue();
        expect($income->contains('incomeId', $nbsIncome->id))->toBeFalse();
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
