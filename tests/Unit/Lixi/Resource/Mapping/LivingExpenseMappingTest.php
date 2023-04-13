<?php

namespace Tests\Unit\Lixi\Resource\Mapping;

use App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails\LivingExpense;
use Tests\Unit\Lixi\Resource\MappingTest;

/**
 * @group Lixi
 * @group Lixi-Mapping
 */
class LivingExpenseMappingTest extends MappingTest
{
    /** @test */
    public function it_correctly_maps_a_living_expense()
    {
        $livingExpense = new LivingExpense($this->fixture('living-expense'));

        $this->assertSame([
            'living_child_care_fees' => 100.00,
        ], $livingExpense->toNodifi());
    }
}
