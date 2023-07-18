<?php

namespace Tests\Unit\Lenders\FinanceOne\Mapping\Security;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Security\MotorVehicle;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds\Purchase as PurchaseKind;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-FinanceOne
 * @group Lenders-FinanceOne-Mapping
 */
final class MotorVehicleTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_motor_vehicle()
    {
        $this->application->purchases()->delete();

        $this->application->purchases()->save(Purchase::factory()->create([
            'kind_id' => (string) PurchaseKind::motorVehicle(),
            'body_type' => 'lightTruck',
            'make' => 'aut',
            'model' => 'et',
            'year_of_manufacture' => 2020,
            'odometer' => 500,
            'nvic' => 1236456,
            'payout_amount' => 100,
        ]));

        $this->assertMatchesJsonSnapshot(
            MotorVehicle::fromPurchase($this->application->purchases->first())->toArray(),
        );
    }
}
