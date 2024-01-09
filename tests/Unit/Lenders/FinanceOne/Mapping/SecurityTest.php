<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Security;
use App\Lenders\Integrations\FinanceOne\Enum\WaterCraftType;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds\Purchase as PurchaseKind;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-FinanceOne', 'Lenders-FinanceOne-Mapping');

it('correctly maps security', function () {
    expect(
        Security::fromPurchase($this->application->purchases->first())->toArray()
    )->toMatchSnapshot();
});

it('sends motor vehicles', function () {
    $purchase = Purchase::factory()->make([
        'kind_id' => (string) PurchaseKind::motorVehicle(),
        'body_type' => 'lightTruck',
    ]);

    expect(Security::fromPurchase($purchase)->motorVehicles)->not->toBeEmpty();
});

it('sends motor bikes', function () {
    $purchase = Purchase::factory()->make([
        'kind_id' => (string) PurchaseKind::motorbikeRoadRegistered(),
        'year' => 2020,
        'odometer' => 500,
        'payout_amount' => 20000,
    ]);

    expect(Security::fromPurchase($purchase)->motorbikes)->not->toBeEmpty();
});

it('sends recreational assets', function () {
    $purchase = Purchase::factory()->make([
        'kind_id' => (string) PurchaseKind::caravan(),
    ]);

    expect(Security::fromPurchase($purchase)->recreationalAssets)->not->toBeEmpty();
});

it('sends watercraft', function () {
    $purchase = Purchase::factory()->make([
        'kind_id' => (string) PurchaseKind::jetski(),
        'lender' => [
            'financeOne' => [
                'watercraftType' => WaterCraftType::leisure(),
            ],
        ],
        'year' => 2020,
    ]);

    expect(Security::fromPurchase($purchase)->watercraft)->not->toBeEmpty();
});

it('sends other goods', function () {
    $purchase = Purchase::factory()->make([
        'kind_id' => (string) PurchaseKind::solarEquipment(),
    ]);

    expect(Security::fromPurchase($purchase)->otherGoods)->not->toBeEmpty();
});
