<?php

namespace Tests\Unit\Lenders\Pepper\Mapping;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability\OtherExpense;
use App\Lenders\Integrations\Pepper\Enum\Consumer\OtherExpenseType;
use App\Lenders\Integrations\Pepper\Enum\Frequency;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Nodifi\Enum\Kinds\Expense as ExpenseKind;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Values\Frequency as NodifiFrequency;
use App\Nodifi\Money\Money;
use Illuminate\Support\Collection;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Pepper
 * @group Lenders-Pepper-Mapping
 */
class ServiceabilityTest extends TenantedTestCase
{
    /** @test */
    public function it_omits_nbs_income_from_serviceability()
    {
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
            $this->assertTrue($income->contains('incomeId', $applicantIncome->id));
            $this->assertFalse($income->contains('incomeId', $nbsIncome->id));
        });
    }

    /**
     * @test
     *
     * @dataProvider housingExpenseProvider
     */
    public function it_maps_housing_expenses(callable $kind)
    {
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
                $this->assertCount(1, $expenses->filter(function (OtherExpense $expense) {
                    return $expense->frequency->equals(Frequency::monthly())
                        && $expense->amount->isEqualTo(Money::make(100))
                        && $expense->type->equals(OtherExpenseType::housing());
                }));
            }
        );
    }

    public function housingExpenseProvider(): iterable
    {
        yield 'Boarder' => [fn () => ExpenseKind::boarder()->value];
        yield 'Employer provided' => [fn () => ExpenseKind::employerProvided()->value];
        yield 'Living with parents' => [fn () => ExpenseKind::livingWithParents()->value];
        yield 'Own outright' => [fn () => ExpenseKind::ownOutright()->value];
        yield 'Renter - Agent' => [fn () => ExpenseKind::renterAgent()->value];
        yield 'Renter - Private' => [fn () => ExpenseKind::renterPrivate()->value];
    }

    /** @test */
    public function it_maps_education_loan_expenses()
    {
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
                $this->assertCount(1, $expenses->filter(function (OtherExpense $expense) {
                    return $expense->frequency->equals(Frequency::monthly())
                        && $expense->amount->isEqualTo(Money::make(216.67))
                        && $expense->type->equals(OtherExpenseType::educationLoan());
                }));
            }
        );
    }

    /** @test */
    public function it_maps_private_school_fees()
    {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()
            ->consumerIndividual()
            ->withLoanSelectedLenderPepperConsumer()
            ->create();

        $application->expenses->first->isLivingExpenses()->update([
            'payment_frequency' => (string) NodifiFrequency::monthly(),
            'lender' => [
                'pepper' => [
                    'privateSchoolFees' => 100.0,
                ],
            ],
        ]
        );

        tap(
            collect(Serviceability::fromModel($application)->otherExpenses),
            function (Collection $expenses) {
                $this->assertCount(1, $expenses->filter(function (OtherExpense $expense) {
                    return $expense->frequency->equals(Frequency::monthly())
                        && $expense->amount->isEqualTo(Money::make(100.0))
                        && $expense->type->equals(OtherExpenseType::privateSchoolFees());
                }));
            }
        );
    }
}
