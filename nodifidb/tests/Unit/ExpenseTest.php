<?php

namespace Tests\Unit;

use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class ExpenseTest extends TenantedTestCase
{
    /** @test */
    public function it_identifies_if_an_expense_is_related_to_a_person()
    {
        /** @var \App\Models\Application\Expense $expense */
        $expense = FactoryHelpers::factory('expenses')->create();

        /** @var \App\Models\Application\Person $person */
        $person = $expense->people()->save(
            FactoryHelpers::factory('people')->make()
        );

        $this->assertTrue($expense->hasPerson($person->getKey()));
        $this->assertFalse($expense->doesntHavePerson($person->getKey()));
    }
}
