<?php

namespace Tests\Unit\Lixi\Resource\Actions;

use App\Nodifi\Lixi\Actions\AssociateLivingExpenses;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class AssociateLivingExpensesTest extends TenantedTestCase
{
    /** @test */
    public function it_associates_living_expenses_with_an_application()
    {
        $traveler = LixiTraveler::make()->setApplication(
            FactoryHelpers::factory('applications')->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440')));

        AssociateLivingExpenses::make($traveler)->execute();

        $this->assertTrue($traveler->getApplication()->expenses()->where([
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
        ])->exists());
    }
}
