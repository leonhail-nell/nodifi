<?php

namespace Tests\Unit\Lixi\Resource\Actions;

use App\Nodifi\Lixi\Actions\AssociateRealEstateAssets;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

/**
 * @group Lixi
 * @group Lixi-Action
 */
class AssociateRealEstateAssetsTest extends TenantedTestCase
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

        AssociateRealEstateAssets::make($traveler)->execute();

        // Owner occupied mortgage
        $this->assertTrue(
            $application->assets()->where([
                'kind_id' => '10-16',
            ])
            ->whereHas('people', fn ($q) => $q->where('id', $person->getKey()))
            ->whereHas('expenses', fn ($q) => $q->where('kind_id', '11-6'))
            ->whereHas('liabilities', fn ($q) => $q->where([
                'kind_id' => '13-21',
                'liability_description' => 'Owner Occupied - Industrial - Mortgage',
            ]))
            ->exists()
        );

        // Investment mortgage
        $this->assertTrue(
            $application->assets()->where([
                'kind_id' => '10-14',
            ])
            ->whereHas('people', fn ($q) => $q->where('id', $person->getKey()))
            ->whereHas('expenses', fn ($q) => $q->where('kind_id', '11-30'))
            ->whereHas('liabilities', fn ($q) => $q->where([
                'kind_id' => '13-20',
                'liability_description' => 'Investment - Residential - Mortgage',
            ]))
            ->exists()
        );
    }
}
