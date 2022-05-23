<?php

namespace Tests\Unit\Lixi\Resource\Mapping;

use App\Nodifi\Lixi\Resources\Package\Content\Application\Household;
use Tests\Unit\Lixi\Resource\MappingTest;

/**
 * @group Lixi
 * @group Lixi-Mapping
 */
class HouseholdTest extends MappingTest
{
    /** @test */
    public function it_correctly_maps_a_household()
    {
        $household = new Household($this->fixture('household'));

        $this->assertSame([
            'number_of_dependants' => 2,
            'age_of_dependants' => '7,6',
            'expenses' => [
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
            ],
        ], $household->toNodifi());
    }
}
