<?php

declare(strict_types=1);

use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds\Purchase as PurchaseKind;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Money\Money;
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

    expect($p->formatted_description)->toBe('2019 BOAT MAKER REALLY GOOD BOAT X3000');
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

it('identifies policy kinds', function (
    PurchaseKind $kind,
    bool $expected,
) {
    $purchase = Purchase::factory()->create([
        'kind_id' => $kind->value,
    ]);

    expect($purchase->isPolicy())->toBe($expected);
})->with([
    'Motor Vehicle' => [fn () => PurchaseKind::motorVehicle(), false],
    'Insurance' => [fn () => PurchaseKind::insurance(), true],
    'Warranty' => [fn () => PurchaseKind::warranty(), true],
]);

it('identifies assets kinds', function (
    PurchaseKind $kind,
    bool $expected,
) {
    $purchase = Purchase::factory()->create([
        'kind_id' => $kind->value,
    ]);

    expect($purchase->isAsset())->toBe($expected);
})->with([
    'Motor Vehicle' => [fn () => PurchaseKind::motorVehicle(), true],
    'Insurance' => [fn () => PurchaseKind::insurance(), false],
    'Warranty' => [fn () => PurchaseKind::warranty(), false],
]);

it('calculates actual required loan amount when purchases are created', function () {
    $application = Application::factory()->withLoan()->create();

    Purchase::factory()->insurance()->createMany([
        [
            'purchase_price' => 5000,
            'is_financed' => true,
            'application_id' => $application->id,
        ],
        [
            'purchase_price' => 4000,
            'is_financed' => true,
            'application_id' => $application->id,
        ],
        [
            'purchase_price' => 12000,
            'is_financed' => false,
            'application_id' => $application->id,
        ],
        [
            'purchase_price' => 1000,
            'is_financed' => false,
            'application_id' => $application->id,
        ],
    ]);

    expect($application->loan->fresh()->actual_required_loan_amount)->toBe(9000.00);
});

it('recalculates actual required loan amount when adding a new financed purchase', function () {
    $application = Application::factory()->withLoan()->create();

    Purchase::factory()
        ->motorVehicle()
        ->withApplication($application)
        ->create([
            'purchase_price' => 100000,
            'cash_deposit' => 10000,
            'trade_in_amount' => 15000,
            'payout_amount' => 2000,
            'required_loan_amount' => 0,
        ]);

    expect($application->loan->fresh()->actual_required_loan_amount)->toBe(77000.00);

    Purchase::factory()
        ->insurance()
        ->withApplication($application)
        ->create([
            'purchase_price' => 5000,
            'is_financed' => true,
        ]);

    expect($application->loan->fresh()->actual_required_loan_amount)->toBe(82000.00);
});

it('recalculates actual required loan amount when is_financed value is updated', function (
    bool $isFinanced,
    float $expected,
) {
    $application = Application::factory()->withLoan()->create();

    Purchase::factory()
        ->motorVehicle()
        ->withApplication($application)
        ->create([
            'purchase_price' => 100000,
            'cash_deposit' => 10000,
            'trade_in_amount' => 15000,
            'payout_amount' => 2000,
            'required_loan_amount' => 0,
        ]);

    expect($application->loan->fresh()->actual_required_loan_amount)->toBe(77000.00);

    $purchase = Purchase::factory()
        ->insurance()
        ->withApplication($application)
        ->create([
            'purchase_price' => 5000,
            'is_financed' => true,
        ]);

    expect($application->loan->fresh()->actual_required_loan_amount)->toBe(82000.00);

    $purchase->update(['is_financed' => $isFinanced]);

    expect($application->loan->fresh()->actual_required_loan_amount)->toBe($expected);
})->with([
    'Financed Purchase' => [true, 82000.00],
    'Non-financed Purchase' => [false, 77000.00],
]);

it('recalculates actual required loan amount when removing existing financed purchases', function () {
    $application = Application::factory()->withLoan()->create();

    Purchase::factory()
        ->motorVehicle()
        ->withApplication($application)
        ->create([
            'purchase_price' => 100000,
            'cash_deposit' => 10000,
            'trade_in_amount' => 15000,
            'payout_amount' => 2000,
            'required_loan_amount' => 0,
        ]);

    $insurance = Purchase::factory()
        ->insurance()
        ->withApplication($application)
        ->create([
            'purchase_price' => 5000,
            'is_financed' => true,
        ]);

    $warranty = Purchase::factory()
        ->warranty()
        ->withApplication($application)
        ->create([
            'purchase_price' => 3000,
            'is_financed' => true,
        ]);

    expect($application->loan->fresh()->actual_required_loan_amount)->toBe(85000.00);

    $insurance->delete();
    $warranty->delete();

    expect($application->loan->fresh()->actual_required_loan_amount)->toBe(77000.00);
});

it('ensures non-financed purchases are not included in actual required loan amount', function () {
    $application = Application::factory()->withLoan()->create();

    Purchase::factory()->insurance()->createMany([
        [
            'purchase_price' => 5000,
            'is_financed' => false,
            'application_id' => $application->id,
        ],
        [
            'purchase_price' => 4000,
            'is_financed' => false,
            'application_id' => $application->id,
        ],
    ]);

    expect($application->loan->fresh()->actual_required_loan_amount)->toBe(0.0);
});

it('updates required loan amount dependent fields', function () {
    $application = Application::factory()
        ->amortisation(
            regularRepayment: Money::make(1_000.00)
        )
        ->create();

    expect($application->loan->regular_repayment->toFloat())->toBe(1_000.00);

    $application->purchases->first->update(['purchase_price' => 50000]);

    expect($application->loan->refresh()->regular_repayment->toFloat())->toBe(933.67);
});

it('does not override dependent fields if they are adjusted', function () {
    $application = Application::factory()
        ->amortisation(
            regularRepayment: Money::make(1_000.00),
            isRegularRepaymentAdjusted: true,
        )
        ->create();

    expect($application->loan->regular_repayment->toFloat())->toBe(1_000.00);

    $application->purchases->first->update(['purchase_price' => 50000]);

    expect($application->loan->refresh()->regular_repayment->toFloat())->toBe(1_000.0);
});

it('returns metadata for the purchase', function (?PurchaseKind $kind, array $attributes, array $expected) {
    $purchase = Purchase::factory()
        ->create([
            'kind_id' => $kind?->value,
            ...$attributes,
        ]);

    expect($purchase->metadata->toArray())->toEqualCanonicalizing($expected);
})->with([
    'generic motor vehicle' => [
        fn () => PurchaseKind::motorVehicle(),
        [
            'vin' => 'SOMEVIN',
            'registration_number' => 'REGO_NUMBER',
        ],
        [
            'VIN' => 'SOMEVIN',
            'Registration Number' => 'REGO_NUMBER',
        ],
    ],
    'empty if no kind' => [
        null,
        [],
        [],
    ],
    'removes null values' => [
        fn () => PurchaseKind::motorVehicle(),
        [
            'vin' => null,
            'registration_number' => 'REGO_NUMBER',
        ],
        [
            'Registration Number' => 'REGO_NUMBER',
        ],
    ],
    'removes empty values' => [
        fn () => PurchaseKind::motorVehicle(),
        [
            'vin' => '',
            'registration_number' => 'REGO_NUMBER',
        ],
        [
            'Registration Number' => 'REGO_NUMBER',
        ],
    ],
]);

it('uses property address as formatted description for real estate purchases', function () {
    $address = Address::factory()->business()->create();

    $purchase = Purchase::factory()
        ->commercialInvestment()
        ->withApplication()
        ->withPropertyAddress($address)
        ->create();

    expect($purchase->formatted_description)->toBe($address->fullAddress());
});

it('falls back to kind label when real estate purchase has no property address', function () {
    $purchase = Purchase::factory()
        ->commercialInvestment()
        ->withApplication()
        ->create();

    expect($purchase->formatted_description)->toBe('Commercial Investment');
});
