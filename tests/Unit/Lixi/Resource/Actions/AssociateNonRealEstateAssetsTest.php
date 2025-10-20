<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Lixi\Actions\AssociateNonRealEstateAssets;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseMissing;

uses(
    TenantedTestCase::class,
    InvokesActions::class,
)->group('Lixi', 'Lixi-Action');

describe(AssociateNonRealEstateAssets::class, function () {
    it('associates non real estate assets', function () {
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
        expect($application->assets()->with('people')->where([
            'kind_id' => '10-44',
        ])->whereHas('people', fn ($q) => $q->whereIn('id', [$person1->getKey(), $person2->getKey()]), 2)->count())->toBe(4);
    });

    it('associates expenses for non real estate assets', function () {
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
        expect($application->assets()->with('people')->where([
            'kind_id' => '10-44',
        ])->whereHas('people', fn ($q) => $q->whereIn('id', [$person1->getKey(), $person2->getKey()]), 2)->count())->toBe(4);
    });

    it('does not associate non controlling owners', function () {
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
        expect($application
            ->assets()->where([
                'kind_id' => '10-35',
                'asset_description' => 'BOATDESCRIPTIONFIELD',
            ])
            ->whereHas('people', fn ($q) => $q->whereIn('assetable_id', [$person1->getKey(), $person2->getKey()]), 2)
            ->exists())->toBeTrue();

        // The Harley is 100% owned by person 1
        expect($application
            ->assets()->where([
                'kind_id' => '10-44',
                'asset_description' => '2022 Harley (Bike)',
            ])
            ->whereHas('people', fn ($q) => $q->whereIn('assetable_id', [$person1->getKey(), $person2->getKey()]), 1)
            ->exists())->toBeTrue();

        // The Jeep is 100% owned by person 1
        expect($application
            ->assets()->where([
                'kind_id' => '10-33',
                'asset_description' => '2021 Jeep (4WD)',
            ])
            ->whereHas('people', fn ($q) => $q->whereIn('assetable_id', [$person1->getKey(), $person2->getKey()]), 1)
            ->exists())->toBeTrue();
    });

    it('correctly associates company assets', function () {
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

        expect($application
            ->assets()->where([
                'kind_id' => '10-26',
                'asset_description' => 'Machinery',
                'asset_value' => 100000,
            ])
            ->whereHas('businesses', fn ($q) => $q->whereIn('assetable_id', [$business->getKey()]), 1)
            ->whereDoesntHave('people', fn ($q) => $q->whereIn('assetable_id', [$person1->getKey(), $person2->getKey()]), 2)
            ->exists())->toBeTrue();

        expect($application
            ->assets()->where([
                'kind_id' => '10-31',
                'asset_description' => 'Tools',
                'asset_value' => 50000,
            ])
            ->whereHas('businesses', fn ($q) => $q->whereIn('assetable_id', [$business->getKey()]), 1)
            ->whereDoesntHave('people', fn ($q) => $q->whereIn('assetable_id', [$person1->getKey(), $person2->getKey()]), 2)
            ->exists())->toBeTrue();
    });

    it('does not resolve non real estate assets without a kind', function () {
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

        expect($application
            ->assets()->where([
                'asset_description' => 'Super Speed Turbo',
                'asset_value' => 50000,
            ])
            ->doesntExist())->toBeTrue();
    });

    it('does not associate an asset that is listed as a security', function () {
        $fixture = $this->fixture('lixi/package/loan-options-pkg-4cd95b84-1715-4cb5-8a90-a09f888568b1');

        // Munge the fixture a bit to make it look as though the property is a security
        Arr::set($fixture, 'Package.Content.Application.LoanDetails.0.Security', [
            [
                '@x_Security' => 'asset-vehicles-0-2dcab9d4-d65d-4464-9bd0-8c4eb0f5845d',
            ],
        ]);

        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->create()
        )->setLixiPackage(new LixiPackage($fixture));

        $traveler->setFamResource(
            'person-1233e2f0-59f1-48f9-9adf-e82e8de28a72',
            $application->people()->create()->getKey()
        );

        $this->invokeAction(AssociateNonRealEstateAssets::class, $traveler);

        assertDatabaseMissing(Asset::class, [
            'kind_id' => Kinds\Asset::motorVehicle()->value,
            'asset_value' => 1_000.0,
        ]);
    });

    it('truncates asset data when saving to the database', function () {
        $package = new LixiPackage($this->fixture('lixi/package/mycrm-2521439-long-asset-properties'));

        $traveler = LixiTraveler::make()
            ->setApplication($application = Application::factory()->create())
            ->setLixiPackage($package);

        $traveler->setFamResource(
            'Family_5163091',
            $application->people()->create()->getKey(),
        );

        $traveler->setFamResource(
            'Family_5163092',
            $application->people()->create()->getKey(),
        );

        $this->invokeAction(AssociateNonRealEstateAssets::class, $traveler);

        expect($application
            ->refresh()
            ->assets()
            ->where('bank_account_name', 'Account with Long Name')
            ->first()
        )
            ->bank_account_number->toBe('This is a really l')
            ->bsb_number->toBe('This is a really l');
    });
});
