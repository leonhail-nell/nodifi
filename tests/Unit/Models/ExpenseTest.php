<?php

namespace Tests\Unit\Models;

use App\Models\Application\Expense;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Expense as KindsExpense;
use Tests\TenantedTestCase;

class ExpenseTest extends TenantedTestCase
{
    /** @test */
    public function it_identifies_if_an_expense_is_related_to_a_person(): void
    {
        /** @var \App\Models\Application\Expense $expense */
        $expense = Expense::factory()->create();

        /** @var \App\Models\Application\Person $person */
        $person = $expense->people()->save(
            Person::factory()->make()
        );

        $this->assertTrue($expense->hasPerson($person->getKey()));
        $this->assertFalse($expense->doesntHavePerson($person->getKey()));
    }

    /**
     * @test
     *
     * @dataProvider rentalExpensesProvider
     */
    public function it_identifies_rental_expenses(?callable $kind, bool $result): void
    {
        /** @var \App\Models\Application\Expense */
        $expense = Expense::factory()->create([
            'kind_id' => $kind(),
        ]);

        $this->assertSame($result, $expense->isRental());
    }

    /**
     * @test
     *
     * @dataProvider livingExpensesProvider
     */
    public function it_identifies_living_expenses(callable $kind, bool $assertion): void
    {
        $this->assertSame($assertion, Expense::make(['kind_id' => $kind()])->isLivingExpenses());
    }

    public function livingExpensesProvider(): array
    {
        return [
            'Living Expenses' => [fn () => KindsExpense::livingExpenses(), true],
            'Other Expense' => [fn () => KindsExpense::otherExpense(), false],
            'Null' => [fn () => null, false],
        ];
    }

    public function rentalExpensesProvider(): array
    {
        return [
            'Renter Agent' => [fn () => KindsExpense::renterAgent(), true],
            'Renter Private' => [fn () => KindsExpense::renterPrivate(), true],
            'Living With Parents' => [fn () => KindsExpense::livingWithParents(), false],
            'Null' => [fn () => null, false],
        ];
    }
}
