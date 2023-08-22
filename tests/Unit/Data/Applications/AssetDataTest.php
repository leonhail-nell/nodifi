<?php

declare(strict_types=1);

namespace Tests\Unit\Data\Applications;

use App\Data\Applications\AssetData;
use App\Models\Application\Asset;
use Tests\TenantedTestCase;

class AssetDataTest extends TenantedTestCase
{
    /** @test */
    public function it_creates_and_returns_the_correct_asset_data()
    {
        $asset = Asset::factory()->withApplication()->create([
            'financial_institution' => null,
            'asset_value' => null,
        ]);

        $assetData = AssetData::from($asset);

        $this->assertInstanceOf(AssetData::class, $assetData);
    }
}
