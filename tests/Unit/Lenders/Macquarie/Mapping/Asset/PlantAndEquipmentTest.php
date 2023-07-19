<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Macquarie\Mapping\Asset;

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Asset\PlantAndEquipment;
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
final class PlantAndEquipmentTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_plant_and_equipment_asset(): void
    {
        $this->assertMatchesJsonSnapshot(
            PlantAndEquipment::fromPurchase($this->application->purchases->first())->toArray()
        );
    }

    /** @test */
    public function it_maps_purchase_with_empty_values(): void
    {
        $this->application->purchases()->delete();

        $this->application->purchases()->save(
            Purchase::factory()->null()->make()
        );

        $plantAndEquipment = PlantAndEquipment::fromPurchase($this->application->purchases->first())->toArray();

        $this->assertIsNotString($plantAndEquipment['serial_num']);

        $this->assertEqualsCanonicalizing([
            'model_num' => null,
            'description' => null,
            'valuation' => '0.00',
            'serial_num' => null,
        ], $plantAndEquipment);
    }
}
