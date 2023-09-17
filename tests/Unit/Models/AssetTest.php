<?php

namespace Tests\Unit\Models;

use App\Models\Application\Address;
use App\Models\Application\Asset;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values;
use Tests\TenantedTestCase;

class AssetTest extends TenantedTestCase
{
    /**
     * @test
     *
     * @dataProvider savingsAssetProvider
     */
    public function it_identifies_savings_assets(callable $kind, bool $assertion): void
    {
        $this->assertSame($assertion, Asset::make(['kind_id' => $kind()])->isSavings());
    }

    /**
     * @test
     *
     * @dataProvider sharesAssetProvider
     */
    public function it_identifies_shares_assets(callable $kind, bool $assertion): void
    {
        $this->assertSame($assertion, Asset::make(['kind_id' => $kind()])->isShares());
    }

    /**
     * @test
     *
     * @dataProvider vehicleAssetProvider
     */
    public function it_identifies_vehicle_assets(callable $kind, bool $assertion): void
    {
        $this->assertSame($assertion, Asset::create(['kind_id' => $kind()])->isVehicle());
    }

    /**
     * @test
     *
     * @dataProvider homeContentsAssetProvider
     */
    public function it_identifies_a_home_contents_assets(callable $kind, bool $assertion): void
    {
        $this->assertSame($assertion, Asset::create(['kind_id' => $kind()])->isHomeContents());
    }

    /**
     * @test
     *
     * @dataProvider otherAssetProvider
     */
    public function it_identifies_other_assets(callable $kind, bool $assertion): void
    {
        $this->assertSame($assertion, Asset::make(['kind_id' => $kind()])->isOther());
    }

    /**
     * @test
     *
     * @dataProvider propertyAssetProvider
     */
    public function it_identifies_property_assets(callable $kind, bool $assertion): void
    {
        $this->assertSame($assertion, Asset::make(['kind_id' => $kind()])->isProperty());
    }

    /** @test */
    public function it_identifies_the_asset_name()
    {
        $this->assertSame('Bus', Asset::factory()->bus()->make()->name());

        $asset = Asset::factory()->ownerOccupied()->for(Address::factory()->new([
            'street_number' => 262,
            'street_name' => 'Marion',
            'street_type' => 'Road',
        ]))->create();

        $this->assertSame('Owner Occupied - 262 Marion Road', $asset->name());
    }

    /** @test */
    public function it_identifies_the_address_is_outside_australia()
    {
        $asset = Asset::factory()->ownerOccupied()->for(Address::factory()->new([
            'state' => (string) Values\State::outsideAustralia(),
        ]))->create();

        $this->assertTrue($asset->isOutsideAustalia());
    }

    /**
     * @test
     *
     * @dataProvider assetDescriptionProvider
     */
    public function it_identifies_asset_description(string $description, callable $properties)
    {
        $this->assertSame($description, Asset::make($properties())->description);
    }

    public function assetDescriptionProvider(): array
    {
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

            'Savings account' => ['Savings account (Westpac)', fn () => [
                'kind_id' => Kinds\Asset::businessAccount()->value,
                'financial_institution' => Values\FinancialInstitution::westpac()->value,
            ]],

            'Savings account (no institution)' => ['Savings account', fn () => [
                'kind_id' => Kinds\Asset::businessAccount()->value,
                'financial_institution' => null,
            ]],

            'Property' => ['Investment Property', fn () => [
                'kind_id' => Kinds\Asset::investmentProperty()->value,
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
    }

    public function savingsAssetProvider(): array
    {
        return [
            'Business account' => [fn () => Kinds\Asset::businessAccount(), true],
            'Personal account' => [fn () => Kinds\Asset::personalAccount(), true],
            'Term deposit' => [fn () => Kinds\Asset::termDeposit(), true],
            'Shares' => [fn () => Kinds\Asset::shares(), false],
        ];
    }

    public function sharesAssetProvider(): array
    {
        return [
            'Shares' => [fn () => Kinds\Asset::shares(), true],
            'Business equity' => [fn () => Kinds\Asset::businessEquity(), true],
            'Managerd funds' => [fn () => Kinds\Asset::managedFunds(), true],
            'Goodwill of business' => [fn () => Kinds\Asset::goodwillOfBusiness(), true],
            'Business account' => [fn () => Kinds\Asset::businessAccount(), false],
        ];
    }

    public function vehicleAssetProvider(): array
    {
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
    }

    public function homeContentsAssetProvider(): array
    {
        return [
            'Home contents' => [fn () => Kinds\Asset::homeContents(), true],
            'Motor vehicle' => [fn () => Kinds\Asset::motorVehicle(), false],
        ];
    }

    public function propertyAssetProvider(): array
    {
        return [
            'Investment property' => [fn () => Kinds\Asset::investmentProperty(), true],
            'Owner occupied' => [fn () => Kinds\Asset::ownerOccupied(), true],
            'Property - owner occupied' => [fn () => Kinds\Asset::propertyOwnerOccupied(), true],
            'Motor vehicle' => [fn () => Kinds\Asset::motorVehicle(), false],
        ];
    }

    public function otherAssetProvider(): array
    {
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
    }
}
