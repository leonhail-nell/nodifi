<?php

declare(strict_types=1);

use App\Models\Application\Address;
use App\Models\Application\Asset;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('identifies savings assets', function (callable $kind, bool $assertion): void {
    $this->assertSame($assertion, Asset::make(['kind_id' => $kind()])->isSavings());
})->with('savingsAssetProvider');

it('identifies shares assets', function (callable $kind, bool $assertion): void {
    $this->assertSame($assertion, Asset::make(['kind_id' => $kind()])->isShares());
})->with('sharesAssetProvider');

it('identifies vehicle assets', function (callable $kind, bool $assertion): void {
    $this->assertSame($assertion, Asset::create(['kind_id' => $kind()])->isVehicle());
})->with('vehicleAssetProvider');

it('identifies a home contents assets', function (callable $kind, bool $assertion): void {
    $this->assertSame($assertion, Asset::create(['kind_id' => $kind()])->isHomeContents());
})->with('homeContentsAssetProvider');

it('identifies other assets', function (callable $kind, bool $assertion): void {
    $this->assertSame($assertion, Asset::make(['kind_id' => $kind()])->isOther());
})->with('otherAssetProvider');

it('identifies property assets', function (callable $kind, bool $assertion): void {
    $this->assertSame($assertion, Asset::make(['kind_id' => $kind()])->isProperty());
})->with('propertyAssetProvider');

it('identifies the asset name', function () {
    $this->assertSame('Bus', Asset::factory()->bus()->make()->name());

    $asset = Asset::factory()->ownerOccupied()->for(Address::factory()->new([
        'street_number' => 262,
        'street_name' => 'Marion',
        'street_type' => 'Road',
    ]))->create();

    $this->assertSame('Owner Occupied - 262 Marion Road', $asset->name());
});

it('identifies the asset name with no address', function () {
    $asset = Asset::factory()->ownerOccupied()->for(Address::factory()->new([
        'street_number' => null,
        'street_name' => null,
        'street_type' => null,
    ]))->create();

    $this->assertSame('Owner Occupied', $asset->name());

    $asset = Asset::factory()->ownerOccupied()->create();

    $this->assertSame('Owner Occupied', $asset->name());
});

it('identifies the address is outside australia', function () {
    $asset = Asset::factory()->ownerOccupied()->for(Address::factory()->new([
        'state' => (string) Values\State::outsideAustralia(),
    ]))->create();

    $this->assertTrue($asset->isOutsideAustalia());
});

it('identifies asset description', function (string $description, callable $properties) {
    $this->assertSame($description, Asset::make($properties())->description);
})->with('assetDescriptionProvider');

dataset('assetDescriptionProvider', function () {
    return [
        'Explicit description' => ['The asset description', fn () => [
            'asset_description' => 'The asset description',
        ]],

        'Motor vehicle' => ['2023 Tesla Model Y', fn () => [
            'kind_id' => Kinds\Asset::motorVehicle()->value,
            'make' => 'Tesla',
            'model' => 'Model Y',
            'year_of_manufacture' => '2023',
        ]],

        'Business Account' => ['Business Account (Westpac)', fn () => [
            'kind_id' => Kinds\Asset::businessAccount()->value,
            'financial_institution' => Values\FinancialInstitution::westpac()->value,
        ]],

        'Business Account (no institution)' => ['Business Account', fn () => [
            'kind_id' => Kinds\Asset::businessAccount()->value,
            'financial_institution' => null,
        ]],

        'Property' => ['Investment Property', fn () => [
            'kind_id' => Kinds\Asset::investmentProperty()->value,
        ]],

        'Property with address' => ['Investment Property (262 Marion Road Netley South Australia 5037 Australia)', fn () => [
            'kind_id' => Kinds\Asset::investmentProperty()->value,
            'address_id' => Address::factory()->business()->create()->id,
        ]],

        'Other investment' => ['Business Equity', fn () => [
            'kind_id' => Kinds\Asset::businessEquity()->value,
        ]],

        'Home Contents' => ['Home Contents', fn () => [
            'kind_id' => Kinds\Asset::homeContents()->value,
        ]],

        'Other description' => ['The other description', fn () => [
            'kind_id' => Kinds\Asset::otherNotListed()->value,
            'description_other' => 'The other description',
        ]],

        'Other description (no description)' => ['Other (Not Listed)', fn () => [
            'kind_id' => Kinds\Asset::otherNotListed()->value,
            'description_other' => null,
        ]],
    ];
});

dataset('savingsAssetProvider', function () {
    return [
        'Business account' => [fn () => Kinds\Asset::businessAccount(), true],
        'Personal account' => [fn () => Kinds\Asset::personalAccount(), true],
        'Term deposit' => [fn () => Kinds\Asset::termDeposit(), true],
        'Shares' => [fn () => Kinds\Asset::shares(), false],
    ];
});

dataset('sharesAssetProvider', function () {
    return [
        'Shares' => [fn () => Kinds\Asset::shares(), true],
        'Business equity' => [fn () => Kinds\Asset::businessEquity(), true],
        'Managerd funds' => [fn () => Kinds\Asset::managedFunds(), true],
        'Goodwill of business' => [fn () => Kinds\Asset::goodwillOfBusiness(), true],
        'Business account' => [fn () => Kinds\Asset::businessAccount(), false],
    ];
});

dataset('vehicleAssetProvider', function () {
    return [
        'Motor Vehicle' => [fn () => Kinds\Asset::motorVehicle(), true],
        'Boat' => [fn () => Kinds\Asset::boat(), true],
        'Camper trailer' => [fn () => Kinds\Asset::camperTrailer(), true],
        'Caravan' => [fn () => Kinds\Asset::caravan(), true],
        'Heavy vehicles' => [fn () => Kinds\Asset::heavyVehicles(), true],
        'Prime mover' => [fn () => Kinds\Asset::primeMover(), true],
        'Rigid truck' => [fn () => Kinds\Asset::rigidTruck45t(), true],
        'Trailer (truck)' => [fn () => Kinds\Asset::trailerTruck(), true],
        'Bus' => [fn () => Kinds\Asset::bus(), true],
        'Crane' => [fn () => Kinds\Asset::crane(), true],
        'Motor bike' => [fn () => Kinds\Asset::motorBike(), true],
        'Jetski' => [fn () => Kinds\Asset::jetski(), true],
        'Motor home' => [fn () => Kinds\Asset::motorHome(), true],
        'Light trailer' => [fn () => Kinds\Asset::lightTrailer(), true],
        'Horse float' => [fn () => Kinds\Asset::horseFloat(), true],
        'Machinery' => [fn () => Kinds\Asset::machinery(), false],
    ];
});

dataset('homeContentsAssetProvider', function () {
    return [
        'Home contents' => [fn () => Kinds\Asset::homeContents(), true],
        'Motor vehicle' => [fn () => Kinds\Asset::motorVehicle(), false],
    ];
});

dataset('propertyAssetProvider', function () {
    return [
        'Investment property' => [fn () => Kinds\Asset::investmentProperty(), true],
        'Owner occupied' => [fn () => Kinds\Asset::ownerOccupied(), true],
        'Property - owner occupied' => [fn () => Kinds\Asset::propertyOwnerOccupied(), true],
        'Motor vehicle' => [fn () => Kinds\Asset::motorVehicle(), false],
    ];
});

dataset('otherAssetProvider', function () {
    return [
        'Industrial plant' => [fn () => Kinds\Asset::industrialPlantLathesEtc(), true],
        'Computer hardware' => [fn () => Kinds\Asset::computerHardware(), true],
        'Machinery' => [fn () => Kinds\Asset::machinery(), true],
        'Business account' => [fn () => Kinds\Asset::businessAccount(), false],
        'Personal account' => [fn () => Kinds\Asset::personalAccount(), false],
        'Term deposit' => [fn () => Kinds\Asset::termDeposit(), false],
        'Shares' => [fn () => Kinds\Asset::shares(), false],
        'Business equity' => [fn () => Kinds\Asset::businessEquity(), false],
        'Managerd funds' => [fn () => Kinds\Asset::managedFunds(), false],
        'Goodwill of business' => [fn () => Kinds\Asset::goodwillOfBusiness(), false],
        'Motor Vehicle' => [fn () => Kinds\Asset::motorVehicle(), false],
        'Boat' => [fn () => Kinds\Asset::boat(), false],
        'Camper trailer' => [fn () => Kinds\Asset::camperTrailer(), false],
        'Caravan' => [fn () => Kinds\Asset::caravan(), false],
        'Heavy vehicles' => [fn () => Kinds\Asset::heavyVehicles(), false],
        'Prime mover' => [fn () => Kinds\Asset::primeMover(), false],
        'Rigid truck' => [fn () => Kinds\Asset::rigidTruck45t(), false],
        'Trailer (truck)' => [fn () => Kinds\Asset::trailerTruck(), false],
        'Bus' => [fn () => Kinds\Asset::bus(), false],
        'Crane' => [fn () => Kinds\Asset::crane(), false],
        'Motor bike' => [fn () => Kinds\Asset::motorBike(), false],
        'Jetski' => [fn () => Kinds\Asset::jetski(), false],
        'Motor home' => [fn () => Kinds\Asset::motorHome(), false],
        'Light trailer' => [fn () => Kinds\Asset::lightTrailer(), false],
        'Horse float' => [fn () => Kinds\Asset::horseFloat(), false],
        'Home contents' => [fn () => Kinds\Asset::homeContents(), false],
    ];
});
