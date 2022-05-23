<?php

namespace Tests\Unit\Lixi\Resource\Mapping;

use App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails;
use Tests\Unit\Lixi\Resource\MappingTest;

/**
 * @group Lixi
 * @group Lixi-Mapping
 */
class ExpenseDetailsTest extends MappingTest
{
    /** @test */
    public function it_correctly_maps_expense_details()
    {
        $expenseDetails = new ExpenseDetails($this->fixture('expense-details'));

        $this->assertSame([
            'kind_id' => '11-16',
            'payment_amount' => 5518.32,
            'payment_frequency' => 'Monthly',
            'living_child_care_fees' => 100.00,
            'living_education' => 35.00,
            'living_family_maintenance' => 50.00,
            'living_food_and_clothing' => 470.00,
            'living_insurance' => 88.00,
            'living_lifestyle' => 696.00,
            'living_other_living_expenses' => 1369.33,
            'living_transport' => 1574.99,
            'living_tv_and_communications' => 50.00,
            'living_utilities_and_rates' => 1085.00,
        ], $expenseDetails->toNodifi());
    }
}
