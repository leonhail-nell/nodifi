<?php

namespace Tests\Unit\Lenders\Money3\Mapping;

use App\Lenders\Integrations\Money3\DataTransferObjects\Expense;
use App\Lenders\Integrations\Money3\Enum\ExpenseType;
use App\Models\Application\Expense as NodifiExpense;
use App\Nodifi\Money\Money;
use Illuminate\Support\Arr;
use Spatie\Enum\Phpunit\EnumAssertions;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Money3\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Money3
 * @group Lenders-Money3-Mapping
 */
final class ExpenseTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_expense()
    {
        $expense = $this->application->expenses()->save(
            NodifiExpense::factory()->mortgageInvestment()->make()
        );

        $this->assertMatchesJsonSnapshot(
            Arr::except(
                Expense::fromModel($expense)->toArray(),
                ['owners', 'id']
            )

        );
    }

    /** @test */
    public function it_links_to_owners()
    {
        $expense = Expense::fromModel($this->application->expenses->reject->isLivingExpenses()->first())->toArray();

        $this->assertEquals(1, count($expense['owners']));
    }

    /** @test */
    public function it_correctly_maps_living_expense()
    {
        $this->assertMatchesJsonSnapshot(
            Arr::except(
                Expense::fromLivingExpense($this->application->expenses->first->isLivingExpenses())
                    ->setId(001, 'Food and Entertainment')
                    ->setAmount(1000)
                    ->setExpenseType('Food and Entertainment')
                    ->toArray(),
                ['owners']
            )
        );
    }

    /** @test */
    public function it_links_living_expenses_to_owners()
    {
        $expense = Expense::fromLivingExpense($this->application->expenses->first->isLivingExpenses())
            ->setId(001, 'Food and Entertainment')
            ->setAmount(1000)
            ->setExpenseType('Food and Entertainment')
            ->toArray();

        $this->assertEquals(1, count($expense['owners']));
    }

    /** @test */
    public function it_correctly_sets_living_expense_amount()
    {
        $expense = Expense::fromLivingExpense($this->application->expenses->first->isLivingExpenses())
            ->setAmount(1000);

        $this->assertInstanceOf(Money::class, $expense->amount);
        $this->assertEquals(1000.0, $expense->amount->toFloat());

        //EnumAssertions::assertSameEnum(Industry::consultingStrategy(), $income->lender->moneyPlace->primaryIndustry);
    }

    /** @test */
    public function it_correctly_sets_living_expense_expense_type()
    {
        $expense = Expense::fromLivingExpense($this->application->expenses->first->isLivingExpenses())
            ->setExpenseType('Food and Entertainment');

        $this->assertInstanceOf(ExpenseType::class, $expense->expenseType);
        EnumAssertions::assertSameEnum(ExpenseType::foodAndEntertainment(), $expense->expenseType);
    }

    /** @test */
    public function it_correctly_sets_living_expense_id()
    {
        $expense = Expense::fromLivingExpense($this->application->expenses->first->isLivingExpenses())
            ->setId(143, 'Test Expense Type');
        $this->assertSame('{expense-test-expense-type-143}', $expense->id);
    }
}
