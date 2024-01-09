<?php

declare(strict_types=1);

use App\Data\Applications\OccupancyData;
use App\Models\Application\Occupancy;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Data');

it('creates and returns the correct occupancy data', function () {

    $occupancy = Occupancy::factory()->withApplication()->ownerOccupied()->create([
        'occupancy_situation' => null,
        'residential_situation' => null,
    ]);

    $occupancyTest = OccupancyData::from($occupancy);

    $this->assertInstanceOf(OccupancyData::class, $occupancyTest);
});
