<?php

namespace Tests\Unit\Lixi\Resource\Actions;

use App\Http\Helpers\JsonApi\Resources;
use App\Nodifi\Lixi\Actions\AssociateOccupancies;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

/**
 * @group Lixi
 * @group Lixi-Action
 */
class AssociateOccupanciesTest extends TenantedTestCase
{
    /** @test */
    public function it_associates_occupancies_with_an_application()
    {
        $traveler = LixiTraveler::make()->setApplication(
            $application = FactoryHelpers::factory('applications')->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521456')));

        $traveler->setFamResource(
            'Address_3726633',
            /** @var \App\Models\Application\Address $address */
            ($address = $application->addresses()->save(FactoryHelpers::factory('addresses')->make()))->getKey()
        );

        $traveler->setFamResource(
            'Family_5163105',
            /** @var \App\Models\Application\Person $person */
            ($person = $application->people()->save(FactoryHelpers::factory('people')->make()))->getKey()
        );

        AssociateOccupancies::make($traveler)->execute();

        $this->assertTrue(Resources::getModel('occupancies')->where([
            'application_id' => $application->getKey(),
            'address_id' => $address->getKey(),
            'person_id' => $person->getKey(),
            'end_date' => null,
            'start_date' => '2012-04-01',
            'residential_situation' => 'Renter - Agent',
            'occupancy_situation' => 'Current',
        ])->exists());
    }

    /** @test */
    public function it_associates_previous_occupancies_with_an_application()
    {
        $traveler = LixiTraveler::make()->setApplication(
            $application = FactoryHelpers::factory('applications')->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi-package-car-loan')));

        $traveler->setFamResource(
            'x8248da319c2',
            /** @var \App\Models\Application\Address $address */
            ($address = $application->addresses()->save(FactoryHelpers::factory('addresses')->make()))->getKey()
        );

        $traveler->setFamResource(
            'x509c626a1c2811ecaaea0242a',
            /** @var \App\Models\Application\Person $person */
            ($person = $application->people()->save(FactoryHelpers::factory('people')->make()))->getKey()
        );

        AssociateOccupancies::make($traveler)->execute();

        $this->assertTrue(Resources::getModel('occupancies')->where([
            'application_id' => $application->getKey(),
            'address_id' => $address->getKey(),
            'person_id' => $person->getKey(),
            'end_date' => '2022-06-30',
            'start_date' => '2021-06-01',
            'residential_situation' => 'Renter - Agent',
            'occupancy_situation' => 'Previous',
        ])->exists());
    }

    /** @test */
    public function it_associates_prior_occupancies_with_an_application()
    {
        $traveler = LixiTraveler::make()->setApplication(
            $application = FactoryHelpers::factory('applications')->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi-package-car-loan')));

        $traveler->setFamResource(
            'x8248da319c3',
            /** @var \App\Models\Application\Address $address */
            ($address = $application->addresses()->save(FactoryHelpers::factory('addresses')->make()))->getKey()
        );

        $traveler->setFamResource(
            'x509c626a1c2811ecaaea0242a',
            /** @var \App\Models\Application\Person $person */
            ($person = $application->people()->save(FactoryHelpers::factory('people')->make()))->getKey()
        );

        AssociateOccupancies::make($traveler)->execute();

        $this->assertTrue(Resources::getModel('occupancies')->where([
            'application_id' => $application->getKey(),
            'address_id' => $address->getKey(),
            'person_id' => $person->getKey(),
            'end_date' => '2021-06-30',
            'start_date' => '2019-06-01',
            'residential_situation' => 'Renter - Agent',
            'occupancy_situation' => 'Previous',
        ])->exists());
    }

    /** @test */
    public function it_does_not_duplicate_previous_addresses()
    {
        $traveler = LixiTraveler::make()->setApplication(
            $application = FactoryHelpers::factory('applications')->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-65884f80-0ff1-4005-8a48-5cd8fac717c4-address-duplicates')));

        foreach (['Address_6460461', 'Address_6460323', 'Address_6460461', 'Address_6460323'] as $addressId) {
            $traveler->setFamResource(
                $addressId,
                /** @var \App\Models\Application\Address $address */
                ($address = $application->addresses()->save(FactoryHelpers::factory('addresses')->make()))->getKey()
            );
        }

        $traveler->setFamResource(
            'Family_5163101',
            /** @var \App\Models\Application\Person $person */
            ($person = $application->people()->save(FactoryHelpers::factory('people')->make()))->getKey()
        );

        AssociateOccupancies::make($traveler)->execute();

        $this->assertSame(2, $person->occupancies()->where('occupancy_situation', 'Previous')->count());
        $this->assertSame(2, $traveler->getApplication()->occupancies()->count());
    }
}
