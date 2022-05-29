<?php

namespace Tests\Unit\Lixi\Resource\Actions;

use App\Http\Helpers\JsonApi\Resources;
use App\Nodifi\Lixi\Actions\AssociateRealEstateLiability;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class AssociateRealEstateLiabilityTest extends TenantedTestCase
{
    /** @test */
    public function it_associates_real_estate_liability_with_an_application()
    {
        $traveler = LixiTraveler::make()->setApplication(
            FactoryHelpers::factory('applications')->create()
        )->setLixiPackage(new LixiPackage($this->fixture('lixi/package/mycrm-2521439')));

        (new AssociateRealEstateLiability)($traveler, fn (LixiTraveler $traveler) => $traveler);

        $this->assertTrue($traveler->getApplication()->liabilities()->where([
            'kind_id' => '13-21',
            'liability_description' => 'Owner Occupied - Industrial - Mortgage',
        ])->exists());

        $this->assertTrue($traveler->getApplication()->liabilities()->where([
            'kind_id' => '13-20',
            'liability_description' => 'Investment - Residential - Mortgage',
        ])->exists());
    }

    /** @test */
    public function it_associates_real_estate_liability_with_a_person()
    {
        $traveler = LixiTraveler::make()->setApplication(
            $application = FactoryHelpers::factory('applications')->create()
        )->setLixiPackage(new LixiPackage($this->fixture('lixi/package/mycrm-2521439')));

        $traveler->setFamResource(
            'Family_5163091',
            $person = ($application->people()->save(FactoryHelpers::factory('people')->make()))->getKey()
        );

        (new AssociateRealEstateLiability)($traveler, fn (LixiTraveler $traveler) => $traveler);

        $this->assertTrue(Resources::getModel('people')->find($person)->liabilities()->where([
            'kind_id' => '13-21',
            'liability_description' => 'Owner Occupied - Industrial - Mortgage',
        ])->exists());

        $this->assertTrue(Resources::getModel('people')->find($person)->liabilities()->where([
            'kind_id' => '13-20',
            'liability_description' => 'Investment - Residential - Mortgage',
        ])->exists());
    }
}
