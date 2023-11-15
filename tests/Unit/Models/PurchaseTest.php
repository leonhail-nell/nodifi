<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds\Purchase as KindsPurchase;
use Tests\TenantedTestCase;

class PurchaseTest extends TenantedTestCase
{
    /** @test */
    public function it_generates_formatted_description_for_motor_vehicles()
    {
        $p = Purchase::factory()
            ->motorVehicle()
            ->withApplication()
            ->create(['year_of_manufacture' => '2023', 'make' => 'Tesla', 'model' => '3', 'variant' => 'Long Range']);

        $this->assertSame('2023 Tesla 3 Long Range', $p->formatted_description);
    }

    public function it_uses_kind_name_for_not_motor_vehicle()
    {
        $p = Purchase::factory()
            ->boatTrailered()
            ->withApplication()
            ->create();

        $this->assertSame(KindsPurchase::boatTrailered()->value, $p->formatted_description);
    }

    /** @test */
    public function it_sets_required_loan_amount_correctly_when_purchase_cash_deposit_is_updated()
    {
        $purchase = Purchase::factory()
            ->motorVehicle()
            ->withApplication()
            ->create([
                'purchase_price' => 80000,
                'cash_deposit' => 10000,
                'trade_in_amount' => 15000,
                'payout_amount' => 2000,
                'required_loan_amount' => 57000,
            ]);

        $purchase->application->loan()->create();

        $updatePurchase = $purchase->update([
            'cash_deposit' => 25000,
        ]);

        $updatedPurchase = $purchase->fresh();
        $calculatedAmount = ($updatedPurchase->purchase_price + $updatedPurchase->payout_amount) - ($updatedPurchase->cash_deposit + $updatedPurchase->trade_in_amount);

        $this->assertSame($calculatedAmount, $purchase->required_loan_amount);
        $this->assertSame(42000.0, $purchase->required_loan_amount);
    }

    /** @test */
    public function it_recalculates_actual_required_loan_amount_if_purchase_required_loan_amount_is_updated()
    {
        $purchase = Purchase::factory()
            ->motorVehicle()
            ->withApplication()
            ->create([
                'purchase_price' => 80000,
                'cash_deposit' => 10000,
                'trade_in_amount' => 15000,
                'payout_amount' => 2000,
                'required_loan_amount' => 57000,
            ]);

        $purchase->application->loan()->create([
            'actual_required_loan_amount' => 57000,
        ]);

        $purchase->update(['required_loan_amount' => 45000]);

        $this->assertSame(45000.0, $purchase->application->loan->fresh()->actual_required_loan_amount);
    }
}
