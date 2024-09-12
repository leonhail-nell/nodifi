<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Values\LoanType;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('generates formatted description for motor vehicles', function () {
    $p = Purchase::factory()
        ->motorVehicle()
        ->withApplication()
        ->create(['year_of_manufacture' => '2023', 'make' => 'Tesla', 'model' => '3', 'variant' => 'Long Range']);

    $this->assertSame('2023 Tesla 3 Long Range', $p->formatted_description);
});

it('uses kind name for not motor vehicle', function () {
    $p = Purchase::factory()
        ->boatTrailered()
        ->withApplication()
        ->create();

    expect($p->formatted_description)->toBe('Purchase Leisure Goods Boat (Trailered)');
});

it('sets required loan amount correctly when purchase cash deposit is updated', function () {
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

    $purchase->update([
        'cash_deposit' => 25000,
    ]);

    $updatedPurchase = $purchase->fresh();
    $calculatedAmount = ($updatedPurchase->purchase_price + $updatedPurchase->payout_amount) - ($updatedPurchase->cash_deposit + $updatedPurchase->trade_in_amount);

    $this->assertSame($calculatedAmount, $purchase->required_loan_amount);
    $this->assertSame(42000.0, $purchase->required_loan_amount);
});

it('recalculates actual required loan amount if purchase required loan amount is updated', function () {
    $application = Application::factory()->withLoan()->create();

    $purchase = Purchase::factory()
        ->motorVehicle()
        ->withApplication($application)
        ->create([
            'purchase_price' => 100000,
            'cash_deposit' => 10000,
            'trade_in_amount' => 15000,
            'payout_amount' => 2000,
            'required_loan_amount' => 0,
        ]);

    expect($purchase->required_loan_amount)->toBe(77000.00);

    $purchase->update(['purchase_price' => 50000]);

    expect($purchase->refresh()->required_loan_amount)->toBe(27000.00);

    $this->assertSame(27000.0, $application->loan->refresh()->actual_required_loan_amount);

    Purchase::factory()
        ->motorVehicle()
        ->withApplication($application)
        ->create([
            'purchase_price' => 100000,
            'cash_deposit' => 0,
            'trade_in_amount' => 0,
            'payout_amount' => 0,
        ]);

    $this->assertSame(127000.0, $application->loan->refresh()->actual_required_loan_amount);
});

it('will not recalculate the actual required loan amount if the loan is unsecured', function () {
    $application = Application::factory()->withLoan([
        'loan_type' => LoanType::unsecured()->value,
        'actual_required_loan_amount' => 10000,
    ])->create();

    $purchase = Purchase::factory()
        ->motorVehicle()
        ->withApplication($application)
        ->create([
            'purchase_price' => 100000,
            'cash_deposit' => 10000,
            'trade_in_amount' => 15000,
            'payout_amount' => 2000,
            'required_loan_amount' => 100,
        ]);

    expect($purchase->required_loan_amount)
        ->toBe(77000.00);

    $purchase->update(['purchase_price' => 50000]);

    expect($purchase->refresh()->required_loan_amount)
        ->toBe(27000.00);

    expect($application->loan->refresh()->actual_required_loan_amount)
        ->toBe(10000.00);

    Purchase::factory()
        ->motorVehicle()
        ->withApplication($application)
        ->create([
            'purchase_price' => 100000,
            'cash_deposit' => 0,
            'trade_in_amount' => 0,
            'payout_amount' => 0,
        ]);

    expect($application->loan->refresh()->actual_required_loan_amount)
        ->toBe(10000.00);
});
