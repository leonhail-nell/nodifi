<?php

namespace Tests\Unit;

use App\Models\Application\Expense;
use App\Models\Application\Person;
use Tests\TenantedTestCase;

class ExpenseTest extends TenantedTestCase
{
    /** @test */
    public function it_identifies_if_an_expense_is_related_to_a_person()
    {
        /** @var \App\Models\Application\Expense $expense */
        $expense = factory(Expense::class)->create();

        /** @var \App\Models\Application\Person $person */
        $person = $expense->people()->save(
            factory(Person::class)->make()
        );

        $this->assertTrue($expense->hasPerson($person->getKey()));
        $this->assertFalse($expense->doesntHavePerson($person->getKey()));
    }

    /**
     * @test
     *
     * @dataProvider rentalExpensesProvider
     */
    public function it_identifies_rental_expenses(string $kind, bool $result)
    {
        /** @var \App\Models\Application\Expense */
        $expense = factory(Expense::class)->create([
            'kind_id' => $kind,
        ]);

        $this->assertSame($result, $expense->isRental());
    }

    public function rentalExpensesProvider(): iterable
    {
        yield 'Agent' => ['11-8', true];
        yield 'Private' => ['11-9', true];
        yield 'Mortgage - Owner Occupied' => ['13-21', false];
    }
}
