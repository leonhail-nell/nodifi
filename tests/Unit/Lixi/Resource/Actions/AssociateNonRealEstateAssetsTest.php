<?php

namespace Tests\Unit\Lixi\Resource\Actions;

use App\Models\Application\Application;
use App\Nodifi\Lixi\Actions\AssociateNonRealEstateAssets;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

/**
 * @group Lixi
 * @group Lixi-Action
 */
class AssociateNonRealEstateAssetsTest extends TenantedTestCase
{
    use InvokesActions;

    /** @test */
    public function it_associates_non_real_estate_assets(): void
    {
        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->create()
        )->setLixiPackage(new LixiPackage($this->fixture('lixi/package/mycrm-2521439')));

        $traveler->setFamResource(
            'Family_5163091',
            ($person1 = $application->people()->create())->getKey()
        );

        $traveler->setFamResource(
            'Family_5163092',
            ($person2 = $application->people()->create())->getKey()
        );

        $this->invokeAction(AssociateNonRealEstateAssets::class, $traveler);

        // There are four motor bikes associated with both people records
        $this->assertSame(4, $application->assets()->with('people')->where([
            'kind_id' => '10-44',
        ])->whereHas('people', fn ($q) => $q->whereIn('id', [$person1->getKey(), $person2->getKey()]), 2)->count());
    }

    /** @test */
    public function it_associates_expenses_for_non_real_estate_assets(): void
    {
        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->create()
        )->setLixiPackage(new LixiPackage($this->fixture('lixi/package/mycrm-2521439')));

        $traveler->setFamResource(
            'Family_5163091',
            ($person1 = $application->people()->create())->getKey()
        );

        $traveler->setFamResource(
            'Family_5163092',
            ($person2 = $application->people()->create())->getKey()
        );

        $this->invokeAction(AssociateNonRealEstateAssets::class, $traveler);

        // There are four motor bikes associated with both people records
        $this->assertSame(4, $application->assets()->with('people')->where([
            'kind_id' => '10-44',
        ])->whereHas('people', fn ($q) => $q->whereIn('id', [$person1->getKey(), $person2->getKey()]), 2)->count());
    }

    /** @test */
    public function it_does_not_associate_non_controlling_owners(): void
    {
        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->create()
        )->setLixiPackage(new LixiPackage($this->fixture('lixi/package/mycrm-f2b15545-d5db-4aa2-8158-c6f77f1ad57f-non-controlling-owners')));

        $traveler->setFamResource(
            'Family_5163259',
            ($person1 = $application->people()->create())->getKey()
        );

        $traveler->setFamResource(
            'Family_5163260',
            ($person2 = $application->people()->create())->getKey()
        );

        $this->invokeAction(AssociateNonRealEstateAssets::class, $traveler);

        // The boat is 50% owned by both person 1 and person 2
        $this->assertTrue(
            $application
                ->assets()->where([
                    'kind_id' => '10-35',
                    'asset_description' => 'BOATDESCRIPTIONFIELD',
                ])
                ->whereHas('people', fn ($q) => $q->whereIn('assetable_id', [$person1->getKey(), $person2->getKey()]), 2)
                ->exists()
        );

        // The Harley is 100% owned by person 1
        $this->assertTrue(
            $application
                ->assets()->where([
                    'kind_id' => '10-44',
                    'asset_description' => '2022 Harley (Bike)',
                ])
                ->whereHas('people', fn ($q) => $q->whereIn('assetable_id', [$person1->getKey(), $person2->getKey()]), 1)
                ->exists()
        );

        // The Jeep is 100% owned by person 1
        $this->assertTrue(
            $application
                ->assets()->where([
                    'kind_id' => '10-33',
                    'asset_description' => '2021 Jeep (4WD)',
                ])
                ->whereHas('people', fn ($q) => $q->whereIn('assetable_id', [$person1->getKey(), $person2->getKey()]), 1)
                ->exists()
        );
    }

    /** @test */
    public function it_correctly_associates_company_assets(): void
    {
        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->create()
        )->setLixiPackage(new LixiPackage($this->fixture('lixi/package/mycrm-company-asset-association')));

        $traveler->setFamResource(
            'Family_300624',
            ($business = $application->businesses()->create())->getKey()
        );

        $traveler->setFamResource(
            'Family_7635048',
            ($person1 = $application->people()->create())->getKey()
        );

        $traveler->setFamResource(
            'Family_7642234',
            ($person2 = $application->people()->create())->getKey()
        );

        $this->invokeAction(AssociateNonRealEstateAssets::class, $traveler);

        $this->assertTrue(
            $application
                ->assets()->where([
                    'kind_id' => '10-26',
                    'asset_description' => 'Machinery',
                    'asset_value' => 100000,
                ])
                ->whereHas('businesses', fn ($q) => $q->whereIn('assetable_id', [$business->getKey()]), 1)
                ->whereDoesntHave('people', fn ($q) => $q->whereIn('assetable_id', [$person1->getKey(), $person2->getKey()]), 2)
                ->exists()
        );

        $this->assertTrue(
            $application
                ->assets()->where([
                    'kind_id' => '10-31',
                    'asset_description' => 'Tools',
                    'asset_value' => 50000,
                ])
                ->whereHas('businesses', fn ($q) => $q->whereIn('assetable_id', [$business->getKey()]), 1)
                ->whereDoesntHave('people', fn ($q) => $q->whereIn('assetable_id', [$person1->getKey(), $person2->getKey()]), 2)
                ->exists()
        );
    }

    /** @test */
    public function it_does_not_resolve_non_real_estate_assets_without_a_kind(): void
    {
        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->create()
        )->setLixiPackage(new LixiPackage($this->fixture('lixi/package/mycrm-2521439-kindless-non-real-estate-asset')));

        $traveler->setFamResource(
            'Family_5163091',
            $application->people()->create()->getKey()
        );

        $traveler->setFamResource(
            'Family_5163092',
            $application->people()->create()->getKey()
        );

        $this->invokeAction(AssociateNonRealEstateAssets::class, $traveler);

        $this->assertTrue(
            $application
                ->assets()->where([
                    'asset_description' => 'Super Speed Turbo',
                    'asset_value' => 50000,
                ])
                ->doesntExist()
        );
    }
}
