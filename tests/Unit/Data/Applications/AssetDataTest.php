<?php

declare(strict_types=1);

use App\Data\Applications\AssetData;
use App\Models\Application\Asset;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('Data');

it('creates and returns the correct asset data', function () {
    $asset = Asset::factory()->withApplication()->create([
        'financial_institution' => null,
        'asset_value' => null,
    ]);

    $assetData = AssetData::from($asset);

    $this->assertInstanceOf(AssetData::class, $assetData);
});
