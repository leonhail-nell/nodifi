<?php

namespace Tests\Unit\Lixi\Resource\Actions;

use App\Nodifi\Lixi\Actions\AssociateRealEstateAsset;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class AssociateRealEstateAssetTest extends TenantedTestCase
{
    /** @test */
    public function it_associates_real_estate_asset_with_an_application()
    {
        $traveler = LixiTraveler::make()->setApplication(
            $application = FactoryHelpers::factory('applications')->create()
        )->setLixiPackage(new LixiPackage($this->fixture('lixi/package/mycrm-2521439')));

        $traveler->setFamResource(
            'Family_5163091',
            ($person = $application->people()->create())->getKey()
        );

        AssociateRealEstateAsset::make($traveler)->execute();

        // Owner occupied mortgage
        $this->assertTrue($application->assets()->where([
            'kind_id' => '10-16',
        ])->whereHas('people', fn ($q) => $q->where('id', $person->getKey()))->exists());

        $this->assertTrue($application->liabilities()->where([
            'kind_id' => '13-21',
            'liability_description' => 'Owner Occupied - Industrial - Mortgage',
        ])->whereHas('people', fn ($q) => $q->where('id', $person->getKey()))->exists());

        $this->assertTrue($application->expenses()->where([
            'kind_id' => '11-6',
        ])->whereHas('people', fn ($q) => $q->where('id', $person->getKey()))->exists());

        // Investment mortgage
        $this->assertTrue($application->assets()->where([
            'kind_id' => '10-14',
        ])->whereHas('people', fn ($q) => $q->where('id', $person->getKey()))->exists());

        $this->assertTrue($application->liabilities()->where([
            'kind_id' => '13-20',
            'liability_description' => 'Investment - Residential - Mortgage',
        ])->whereHas('people', fn ($q) => $q->where('id', $person->getKey()))->exists());

        $this->assertTrue($application->expenses()->where([
            'kind_id' => '11-30',
        ])->whereHas('people', fn ($q) => $q->where('id', $person->getKey()))->exists());
    }
}
