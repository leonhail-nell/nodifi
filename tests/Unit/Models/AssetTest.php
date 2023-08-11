<?php

namespace Tests\Unit\Models;

use App\Models\Application\Address;
use App\Models\Application\Asset;
use App\Nodifi\Enum\Kinds\Asset as AssetKind;
use App\Nodifi\Enum\Values\State;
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
            'state' => (string) State::outsideAustralia(),
        ]))->create();

        $this->assertTrue($asset->isOutsideAustalia());
    }

    public function savingsAssetProvider(): array
    {
        return [
            'Business account' => [fn () => AssetKind::businessAccount(), true],
            'Personal account' => [fn () => AssetKind::personalAccount(), true],
            'Term deposit' => [fn () => AssetKind::termDeposit(), true],
            'Shares' => [fn () => AssetKind::shares(), false],
        ];
    }

    public function sharesAssetProvider(): array
    {
        return [
            'Shares' => [fn () => AssetKind::shares(), true],
            'Business equity' => [fn () => AssetKind::businessEquity(), true],
            'Managerd funds' => [fn () => AssetKind::managedFunds(), true],
            'Goodwill of business' => [fn () => AssetKind::goodwillOfBusiness(), true],
            'Business account' => [fn () => AssetKind::businessAccount(), false],
        ];
    }

    public function vehicleAssetProvider(): array
    {
        return [
            'Motor Vehicle' => [fn () => AssetKind::motorVehicle(), true],
            'Boat' => [fn () => AssetKind::boat(), true],
            'Camper trailer' => [fn () => AssetKind::camperTrailer(), true],
            'Caravan' => [fn () => AssetKind::caravan(), true],
            'Heavy vehicles' => [fn () => AssetKind::heavyVehicles(), true],
            'Prime mover' => [fn () => AssetKind::primeMover(), true],
            'Rigid truck' => [fn () => AssetKind::rigidTruck45t(), true],
            'Trailer (truck)' => [fn () => AssetKind::trailerTruck(), true],
            'Bus' => [fn () => AssetKind::bus(), true],
            'Crane' => [fn () => AssetKind::crane(), true],
            'Motor bike' => [fn () => AssetKind::motorBike(), true],
            'Jetski' => [fn () => AssetKind::jetski(), true],
            'Motor home' => [fn () => AssetKind::motorHome(), true],
            'Light trailer' => [fn () => AssetKind::lightTrailer(), true],
            'Horse float' => [fn () => AssetKind::horseFloat(), true],
            'Machinery' => [fn () => AssetKind::machinery(), false],
        ];
    }

    public function homeContentsAssetProvider(): array
    {
        return [
            'Home contents' => [fn () => AssetKind::homeContents(), true],
            'Motor vehicle' => [fn () => AssetKind::motorVehicle(), false],
        ];
    }

    public function propertyAssetProvider(): array
    {
        return [
            'Investment property' => [fn () => AssetKind::investmentProperty(), true],
            'Owner occupied' => [fn () => AssetKind::ownerOccupied(), true],
            'Property - owner occupied' => [fn () => AssetKind::propertyOwnerOccupied(), true],
            'Motor vehicle' => [fn () => AssetKind::motorVehicle(), false],
        ];
    }

    public function otherAssetProvider(): array
    {
        return [
            'Industrial plant' => [fn () => AssetKind::industrialPlantLathesEtc(), true],
            'Computer hardware' => [fn () => AssetKind::computerHardware(), true],
            'Machinery' => [fn () => AssetKind::machinery(), true],
            'Business account' => [fn () => AssetKind::businessAccount(), false],
            'Personal account' => [fn () => AssetKind::personalAccount(), false],
            'Term deposit' => [fn () => AssetKind::termDeposit(), false],
            'Shares' => [fn () => AssetKind::shares(), false],
            'Business equity' => [fn () => AssetKind::businessEquity(), false],
            'Managerd funds' => [fn () => AssetKind::managedFunds(), false],
            'Goodwill of business' => [fn () => AssetKind::goodwillOfBusiness(), false],
            'Motor Vehicle' => [fn () => AssetKind::motorVehicle(), false],
            'Boat' => [fn () => AssetKind::boat(), false],
            'Camper trailer' => [fn () => AssetKind::camperTrailer(), false],
            'Caravan' => [fn () => AssetKind::caravan(), false],
            'Heavy vehicles' => [fn () => AssetKind::heavyVehicles(), false],
            'Prime mover' => [fn () => AssetKind::primeMover(), false],
            'Rigid truck' => [fn () => AssetKind::rigidTruck45t(), false],
            'Trailer (truck)' => [fn () => AssetKind::trailerTruck(), false],
            'Bus' => [fn () => AssetKind::bus(), false],
            'Crane' => [fn () => AssetKind::crane(), false],
            'Motor bike' => [fn () => AssetKind::motorBike(), false],
            'Jetski' => [fn () => AssetKind::jetski(), false],
            'Motor home' => [fn () => AssetKind::motorHome(), false],
            'Light trailer' => [fn () => AssetKind::lightTrailer(), false],
            'Horse float' => [fn () => AssetKind::horseFloat(), false],
            'Home contents' => [fn () => AssetKind::homeContents(), false],
        ];
    }
}
