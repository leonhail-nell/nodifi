<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;
use Illuminate\Testing\Assert;
use Tests\Unit\Lixi\Resource\Mapping;

uses(Mapping::class)
    ->group('Lixi', 'Lixi-Mapping');

it('correctly maps a real estate asset', function () {
    $asset = new RealEstateAsset($this->fixture('real-estate-asset'));

    Assert::assertArraySubset([
        'address_id' => 'Address_6460338',
        'kind_id' => '10-16',
        'asset_description' => 'Owner Primary',
        'asset_value' => 2000000.00,
        'description_other' => 'Owns',
    ], $asset->toNodifi());
});

it('correctly maps an investment real estate asset', function () {
    $asset = new RealEstateAsset([
        '@PrimaryPurpose' => 'Investment',
        '@Occupancy' => 'Owner Secondary',
    ]);

    Assert::assertArraySubset([
        'kind_id' => '10-14',
    ], $asset->toNodifi());
});
