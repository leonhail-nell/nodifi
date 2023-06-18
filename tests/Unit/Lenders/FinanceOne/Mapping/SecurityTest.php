<?php

namespace Tests\Unit\Lenders\FinanceOne\Mapping;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Security;
use App\Lenders\Integrations\FinanceOne\Enum\WaterCraftType;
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
final class SecurityTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_security()
    {
        $this->assertMatchesJsonSnapshot(
            Security::fromPurchase($this->application->purchases->first())->toArray()
        );
    }

    /** @test */
    public function it_sends_motor_vehicles()
    {
        $purchase = Purchase::factory()->make([
            'kind_id' => (string) PurchaseKind::motorVehicle(),
            'body_type' => 'lightTruck',
        ]);

        $this->assertNotEmpty(Security::fromPurchase($purchase)->motorVehicles);
    }

    /** @test */
    public function it_sends_motor_bikes()
    {
        $purchase = Purchase::factory()->make([
            'kind_id' => (string) PurchaseKind::motorbikeRoadRegistered(),
            'year' => 2020,
            'odometer' => 500,
            'payout_amount' => 20000,
        ]);

        $this->assertNotEmpty(Security::fromPurchase($purchase)->motorbikes);
    }

    /** @test */
    public function it_sends_recreational_assets()
    {
        $purchase = Purchase::factory()->make([
            'kind_id' => (string) PurchaseKind::caravan(),
        ]);

        $this->assertNotEmpty(Security::fromPurchase($purchase)->recreationalAssets);
    }

    /** @test */
    public function it_sends_watercraft()
    {
        $purchase = Purchase::factory()->make([
            'kind_id' => (string) PurchaseKind::jetski(),
            'lender' => [
                'financeOne' => [
                    'watercraftType' => WaterCraftType::leisure(),
                ],
            ],
            'year' => 2020,
        ]);

        $this->assertNotEmpty(Security::fromPurchase($purchase)->watercraft);
    }

    /** @test */
    public function it_sends_other_goods()
    {
        $purchase = Purchase::factory()->make([
            'kind_id' => (string) PurchaseKind::solarEquipment(),
        ]);

        $this->assertNotEmpty(Security::fromPurchase($purchase)->otherGoods);
    }
}
