<?php

namespace Tests\Unit\Lixi\Resource\Actions;

use App\Nodifi\Lixi\Actions\AssociateRealEstateIncome;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

/**
 * @group Lixi
 * @group Lixi-Action
 */
class AssociateRealEstateIncomeTest extends TenantedTestCase
{
    /** @test */
    public function it_associates_real_estate_income()
    {
        $traveler = LixiTraveler::make()->setApplication(
            $application = FactoryHelpers::factory('applications')->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440')));

        $traveler->setFamResource(
            'Address_6460339',
            ($address = $application->addresses()->save(FactoryHelpers::factory('addresses')->make()))->getKey()
        );

        AssociateRealEstateIncome::make($traveler)->execute();

        $this->assertTrue(
            $application->incomes()->where([
                'address_id' => $address->getKey(),
                'income_period' => 'Monthly',
                'income_situation' => 'Secondary',
                'investment_income' => 1083.33,
                'net_monthly_amount' => 1083.33,
            ])->exists()
        );
    }
}
