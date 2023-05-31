<?php

namespace Tests\Unit\Fields\Purchase;

use App\DataTransferObjects\Lender\Purchase as LenderPurchase;
use App\Models\Application\Purchase;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

class MoneyPlaceLenderFieldTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_handles_null_lender_field()
    {
        $purchase = Purchase::factory()->create([
            'lender' => null,
        ]);

        $this->assertNull($purchase->lender->moneyPlace->assetSellerCompany);
    }

    /** @test */
    public function it_can_access_lender_field_data()
    {
        /** @var \App\Models\Application\Purchase */
        $purchase = Purchase::factory()->make([
            'lender' => [
                'moneyPlace' => [
                    'assetSellerCompany' => 'Seller Company Test',
                    'assetSellerEmail' => 'test.seller@notvalidemai.com',
                ],
            ],
        ]);

        $this->assertSame('Seller Company Test', $purchase->lender->moneyPlace->assetSellerCompany);

        $this->assertMatchesJsonSnapshot($purchase->lender->moneyPlace->toArray());
    }

    /** @test */
    public function it_can_update_lender_field_data()
    {

        $purchase = Purchase::factory()->create([
            'lender' => [
                'moneyPlace' => [
                    'assetSellerCompany' => 'Seller Company Test',
                ],
            ],
        ]);

        $purchase->lender->moneyPlace->assetSellerCompany = 'Seller Another Company';

        $this->assertSame('Seller Another Company', $purchase->lender->moneyPlace->assetSellerCompany);

        $purchase->save();

        $this->assertSame('Seller Another Company', $purchase->fresh()->lender->moneyPlace->assetSellerCompany);
    }

    /** @test */
    public function it_can_set_a_lender_field_null()
    {
        $purchase = Purchase::factory()->make([
            'lender' => [
                'moneyPlace' => [
                    'assetSellerCompany' => 'Seller Company Test',
                ],
            ],
        ]);

        $this->assertInstanceOf(LenderPurchase::class, $purchase->lender);

        $purchase->lender->moneyPlace->assetSellerCompany = null;

        $this->assertNull($purchase->lender->moneyPlace->assetSellerCompany);

        $purchase->save();

        $this->assertNull($purchase->lender->moneyPlace->assetSellerCompany);
    }

    /** @test */
    public function it_can_persist_a_lender_field_as_null()
    {
        $purchase = Purchase::factory()->create([
            'lender' => [
                'moneyPlace' => [
                    'assetSellerCompany' => 'Seller Company Test',
                ],
            ],
        ]);

        $this->assertInstanceOf(LenderPurchase::class, $purchase->lender);

        $purchase->update([
            'lender' => null,
        ]);

        $this->assertInstanceOf(LenderPurchase::class, $purchase->lender);
        $this->assertNull($purchase->lender->moneyPlace->assetSellerCompany);
    }
}
