<?php

declare(strict_types=1);

namespace Tests\Unit\Data\Applications;

use App\Data\Applications\OccupancyData;
use App\Models\Application\Occupancy;
use Tests\TenantedTestCase;

class OccupancyDataTest extends TenantedTestCase
{
    /** @test */
    public function it_creates_and_returns_the_correct_occupancy_data()
    {

        $occupancy = Occupancy::factory()->withApplication()->ownerOccupied()->create([
            'occupancy_situation' => null,
            'residential_situation' => null,
        ]);

        $occupancyTest = OccupancyData::from($occupancy);

        $this->assertInstanceOf(OccupancyData::class, $occupancyTest);
    }
}
