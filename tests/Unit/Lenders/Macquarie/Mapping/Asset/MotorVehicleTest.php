<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Macquarie\Mapping\Asset;

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Asset\MotorVehicle;
use App\Models\Application\Purchase;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Macquarie\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Macquarie
 * @group Lenders-Macquarie-Mapping
 */
final class MotorVehicleTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_motor_vehicle_asset(): void
    {
        $this->assertMatchesJsonSnapshot(
            MotorVehicle::fromPurchase($this->application->purchases->first())->toArray()
        );
    }

    /** @test */
    public function it_maps_purchase_with_empty_values(): void
    {
        $this->application->purchases()->delete();

        $this->application->purchases()->save(
            Purchase::factory()->null()->make()
        );

        $motorVehicle = MotorVehicle::fromPurchase($this->application->purchases->first())->toArray();

        $this->assertIsNotString($motorVehicle['odometer_reading']);

        $this->assertEqualsCanonicalizing([
            'body_type' => null,
            'engine_num' => null,
            'make' => null,
            'model' => null,
            'registration_num' => null,
            'retail_value' => '0.00',
            'nvic' => null,
            'odometer_reading' => null,
            'use_glasses_flag' => false,
        ], $motorVehicle);
    }

    /** @test */
    public function it_maps_glasses_guide_correctly(): void
    {
        $this->assertNotEmpty($this->application->purchases->first()->nvic);
        $this->assertTrue(MotorVehicle::fromPurchase($this->application->purchases->first())->toArray()['use_glasses_flag']);
    }
}
