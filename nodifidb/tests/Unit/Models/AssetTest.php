<?php

namespace Tests\Unit\Models;

use App\Models\Application\Asset;
use App\Nodifi\Enum\Kinds\Asset as KindsAsset;
use Tests\TenantedTestCase;

class AssetTest extends TenantedTestCase
{
    /**
     * @test
     *
     * @dataProvider savingsAssetProvider
     */
    public function it_identifies_savings_assets(callable $kind, bool $assertion)
    {
        $this->assertSame($assertion, Asset::make(['kind_id' => $kind()])->isSavings());
    }

    /**
     * @test
     *
     * @dataProvider sharesAssetProvider
     */
    public function it_identifies_shares_assets(callable $kind, bool $assertion)
    {
        $this->assertSame($assertion, Asset::make(['kind_id' => $kind()])->isShares());
    }

    /**
     * @test
     *
     * @dataProvider vehicleAssetProvider
     */
    public function it_identifies_vehicle_assets(callable $kind, bool $assertion)
    {
        $this->assertSame($assertion, Asset::create(['kind_id' => $kind()])->isVehicle());
    }

    /**
     * @test
     *
     * @dataProvider homeContentsAssetProvider
     */
    public function it_identifies_a_home_contents_assets(callable $kind, bool $assertion)
    {
        $this->assertSame($assertion, Asset::create(['kind_id' => $kind()])->isHomeContents());
    }

    /**
     * @test
     *
     * @dataProvider otherAssetProvider
     */
    public function it_identifies_other_assets(callable $kind, bool $assertion)
    {
        $this->assertSame($assertion, Asset::make(['kind_id' => $kind()])->isOther());
    }

    /**
     * @test
     *
     * @dataProvider propertyAssetProvider
     */
    public function it_identifies_property_assets(callable $kind, bool $assertion)
    {
        $this->assertSame($assertion, Asset::make(['kind_id' => $kind()])->isProperty());
    }

    public function savingsAssetProvider(): array
    {
        return [
            'Business account' => [fn () => KindsAsset::businessAccount(), true],
            'Personal account' => [fn () => KindsAsset::personalAccount(), true],
            'Term deposit' => [fn () => KindsAsset::termDeposit(), true],
            'Shares' => [fn () => KindsAsset::shares(), false],
        ];
    }

    public function sharesAssetProvider(): array
    {
        return [
            'Shares' => [fn () => KindsAsset::shares(), true],
            'Business equity' => [fn () => KindsAsset::businessEquity(), true],
            'Managerd funds' => [fn () => KindsAsset::managedFunds(), true],
            'Goodwill of business' => [fn () => KindsAsset::goodwillOfBusiness(), true],
            'Business account' => [fn () => KindsAsset::businessAccount(), false],
        ];
    }

    public function vehicleAssetProvider(): array
    {
        return [
            'Motor Vehicle' => [fn () => KindsAsset::motorVehicle(), true],
            'Boat' => [fn () => KindsAsset::boat(), true],
            'Camper trailer' => [fn () => KindsAsset::camperTrailer(), true],
            'Caravan' => [fn () => KindsAsset::caravan(), true],
            'Heavy vehicles' => [fn () => KindsAsset::heavyVehicles(), true],
            'Prime mover' => [fn () => KindsAsset::primeMover(), true],
            'Rigid truck' => [fn () => KindsAsset::rigidTruck45t(), true],
            'Trailer (truck)' => [fn () => KindsAsset::trailerTruck(), true],
            'Bus' => [fn () => KindsAsset::bus(), true],
            'Crane' => [fn () => KindsAsset::crane(), true],
            'Motor bike' => [fn () => KindsAsset::motorBike(), true],
            'Jetski' => [fn () => KindsAsset::jetski(), true],
            'Motor home' => [fn () => KindsAsset::motorHome(), true],
            'Light trailer' => [fn () => KindsAsset::lightTrailer(), true],
            'Horse float' => [fn () => KindsAsset::horseFloat(), true],
            'Machinery' => [fn () => KindsAsset::machinery(), false],
        ];
    }

    public function homeContentsAssetProvider(): array
    {
        return [
            'Home contents' => [fn () => KindsAsset::homeContents(), true],
            'Motor vehicle' => [fn () => KindsAsset::motorVehicle(), false],
        ];
    }

    public function propertyAssetProvider(): array
    {
        return [
            'Investment property' => [fn () => KindsAsset::investmentProperty(), true],
            'Owner occupied' => [fn () => KindsAsset::ownerOccupied(), true],
            'Property - owner occupied' => [fn () => KindsAsset::propertyOwnerOccupied(), true],
            'Motor vehicle' => [fn () => KindsAsset::motorVehicle(), false],
        ];
    }

    public function otherAssetProvider(): array
    {
        return [
            'Industrial plant' => [fn () => KindsAsset::industrialPlantLathesEtc(), true],
            'Computer hardware' => [fn () => KindsAsset::computerHardware(), true],
            'Machinery' => [fn () => KindsAsset::machinery(), true],
            'Business account' => [fn () => KindsAsset::businessAccount(), false],
            'Personal account' => [fn () => KindsAsset::personalAccount(), false],
            'Term deposit' => [fn () => KindsAsset::termDeposit(), false],
            'Shares' => [fn () => KindsAsset::shares(), false],
            'Shares' => [fn () => KindsAsset::shares(), false],
            'Business equity' => [fn () => KindsAsset::businessEquity(), false],
            'Managerd funds' => [fn () => KindsAsset::managedFunds(), false],
            'Goodwill of business' => [fn () => KindsAsset::goodwillOfBusiness(), false],
            'Business account' => [fn () => KindsAsset::businessAccount(), false],
            'Motor Vehicle' => [fn () => KindsAsset::motorVehicle(), false],
            'Boat' => [fn () => KindsAsset::boat(), false],
            'Camper trailer' => [fn () => KindsAsset::camperTrailer(), false],
            'Caravan' => [fn () => KindsAsset::caravan(), false],
            'Heavy vehicles' => [fn () => KindsAsset::heavyVehicles(), false],
            'Prime mover' => [fn () => KindsAsset::primeMover(), false],
            'Rigid truck' => [fn () => KindsAsset::rigidTruck45t(), false],
            'Trailer (truck)' => [fn () => KindsAsset::trailerTruck(), false],
            'Bus' => [fn () => KindsAsset::bus(), false],
            'Crane' => [fn () => KindsAsset::crane(), false],
            'Motor bike' => [fn () => KindsAsset::motorBike(), false],
            'Jetski' => [fn () => KindsAsset::jetski(), false],
            'Motor home' => [fn () => KindsAsset::motorHome(), false],
            'Light trailer' => [fn () => KindsAsset::lightTrailer(), false],
            'Horse float' => [fn () => KindsAsset::horseFloat(), false],
            'Home contents' => [fn () => KindsAsset::homeContents(), false],
        ];
    }
}
