<?php

namespace Tests\Unit\Lixi\Resource\Mapping;

use App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails;
use Illuminate\Foundation\Testing\Assert;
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

        Assert::assertArraySubset([
            'living_expenses' => [
                'Family_5163095' => [
                    'kind_id' => '11-16',
                    'living_child_care_fees' => 100.00,
                    'living_education' => 35.00,
                    'living_food_and_clothing' => 470.00,
                    'living_insurance' => 88.00,
                    'living_lifestyle' => 696.00,
                    'living_other_living_expenses' => 1369.33,
                    'living_transport' => 1574.99,
                    'living_tv_and_communications' => 50.00,
                    'payment_amount' => 5468.32,
                    'payment_frequency' => 'Monthly',
                    'living_utilities_and_rates' => 1085.00,
                ],
            ],
            'other_commitments' => [
                'Family_5163095' => [
                    'kind_id' => '11-16',
                    'payment_amount' => 50.00,
                    'payment_frequency' => 'Monthly',
                    'living_family_maintenance' => 50.00,
                ],
            ],
        ], $expenseDetails->toNodifi());
    }

    /** @test */
    public function it_correctly_handles_no_expenses()
    {
        $expenseDetails = new ExpenseDetails();

        $this->assertSame([
            'living_expenses' => [],
            'other_commitments' => [],
        ], $expenseDetails->toNodifi());
    }
}
