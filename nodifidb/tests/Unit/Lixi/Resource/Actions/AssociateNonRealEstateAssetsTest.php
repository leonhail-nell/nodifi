<?php

namespace Tests\Unit\Lixi\Resource\Actions;

use App\Nodifi\Lixi\Actions\AssociateNonRealEstateAssets;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

/**
 * @group Lixi
 * @group Lixi-Action
 */
class AssociateNonRealEstateAssetsTest extends TenantedTestCase
{
    /** @test */
    public function it_associates_non_real_estate_assets()
    {
        $traveler = LixiTraveler::make()->setApplication(
            $application = FactoryHelpers::factory('applications')->create()
        )->setLixiPackage(new LixiPackage($this->fixture('lixi/package/mycrm-2521439')));

        $traveler->setFamResource(
            'Family_5163091',
            ($person1 = $application->people()->create())->getKey()
        );

        $traveler->setFamResource(
            'Family_5163092',
            ($person2 = $application->people()->create())->getKey()
        );

        AssociateNonRealEstateAssets::make($traveler)->execute();

        // There are four motor bikes associated with both people records
        $this->assertSame(4, $application->assets()->with('people')->where([
            'kind_id' => '10-44',
        ])->whereHas('people', fn ($q) => $q->whereIn('id', [$person1->getKey(), $person2->getKey()]), 2)->count());
    }

    /** @test */
    public function it_associates_expenses_for_non_real_estate_assets()
    {
        $traveler = LixiTraveler::make()->setApplication(
            $application = FactoryHelpers::factory('applications')->create()
        )->setLixiPackage(new LixiPackage($this->fixture('lixi/package/mycrm-2521439')));

        $traveler->setFamResource(
            'Family_5163091',
            ($person1 = $application->people()->create())->getKey()
        );

        $traveler->setFamResource(
            'Family_5163092',
            ($person2 = $application->people()->create())->getKey()
        );

        AssociateNonRealEstateAssets::make($traveler)->execute();

        // There are four motor bikes associated with both people records
        $this->assertSame(4, $application->assets()->with('people')->where([
            'kind_id' => '10-44',
        ])->whereHas('people', fn ($q) => $q->whereIn('id', [$person1->getKey(), $person2->getKey()]), 2)->count());
    }

    /** @test */
    public function it_does_not_associate_non_controlling_owners()
    {
        $traveler = LixiTraveler::make()->setApplication(
            $application = FactoryHelpers::factory('applications')->create()
        )->setLixiPackage(new LixiPackage($this->fixture('lixi/package/mycrm-f2b15545-d5db-4aa2-8158-c6f77f1ad57f-non-controlling-owners')));

        $traveler->setFamResource(
            'Family_5163259',
            ($person1 = $application->people()->create())->getKey()
        );

        $traveler->setFamResource(
            'Family_5163260',
            ($person2 = $application->people()->create())->getKey()
        );

        AssociateNonRealEstateAssets::make($traveler)->execute();

        // The boat is 50% owned by both person 1 and person 2
        $this->assertTrue(
            $application
                ->assets()->where([
                    'kind_id' => '10-35',
                    'asset_description' => 'Watercraft - BOATDESCRIPTIONFIELD',
                ])
                ->whereHas('people', fn ($q) => $q->whereIn('assetable_id', [$person1->getKey(), $person2->getKey()]), 2)
                ->exists()
        );

        // The Harley is 100% owned by person 1
        $this->assertTrue(
            $application
                ->assets()->where([
                    'kind_id' => '10-44',
                    'asset_description' => 'Car - 2022 Harley (Bike)',
                ])
                ->whereHas('people', fn ($q) => $q->whereIn('assetable_id', [$person1->getKey(), $person2->getKey()]), 1)
                ->exists()
        );

        // The Jeep is 100% owned by person 1
        $this->assertTrue(
            $application
                ->assets()->where([
                    'kind_id' => '10-33',
                    'asset_description' => 'Car - 2021 Jeep (4WD)',
                ])
                ->whereHas('people', fn ($q) => $q->whereIn('assetable_id', [$person1->getKey(), $person2->getKey()]), 1)
                ->exists()
        );
    }
}
