<?php

namespace Tests\Unit\Lixi\Resource;

use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\MotorVehicle;
use PHPUnit\Framework\TestCase;

/**
 * @group Lixi
 * @group Lixi-Resource
 */
class MotorVehicleTest extends TestCase
{
    /** @test */
    public function it_identifies_motor_vehicle_details(): void
    {
        $vehicle = new MotorVehicle([
            '@Make' => 'Tesla',
            '@Model' => 'Model 3',
            '@Variant' => 'Long Range',
            '@Year' => '2022',
        ]);

        $this->assertSame([
            'make' => 'Tesla',
            'model' => 'Model 3 Long Range',
            'year_of_manufacture' => '2022',
        ], $vehicle->toNodifi());
    }

    /** @test */
    public function it_identifies_a_motor_bike(): void
    {
        $vehicle = new MotorVehicle([
            '@Description' => '2022 Harley',
            '@Type' => 'Motorcycle',
        ]);

        $this->assertTrue($vehicle->isMotorcycle());
    }

    /** @test */
    public function it_identifies_a_motor_bike_by_description(): void
    {
        $vehicle = new MotorVehicle([
            '@Description' => '2022 Harley (Bike)',
            '@Type' => 'Car',
        ]);

        $this->assertTrue($vehicle->isMotorcycle());
    }
}
