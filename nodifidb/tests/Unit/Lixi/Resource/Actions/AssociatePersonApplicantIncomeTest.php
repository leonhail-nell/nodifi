<?php

namespace Tests\Unit\Lixi\Resource\Actions;

use App\Nodifi\Lixi\Actions\AssociatePersonApplicantIncome;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class AssociatePersonApplicantIncomeTest extends TenantedTestCase
{
    /** @test */
    public function it_associates_the_employer_address()
    {
        $traveler = LixiTraveler::make()->setApplication(
            $application = FactoryHelpers::factory('applications')->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440')));

        $traveler->setFamResource(
            'Address_6460336',
            ($address = $application->addresses()->save(FactoryHelpers::factory('addresses')->make()))->getKey()
        );

        AssociatePersonApplicantIncome::make($traveler)->execute();

        $this->assertTrue(
            $application->incomes()->where('address_id', $address->getKey())->exists()
        );
    }
}
