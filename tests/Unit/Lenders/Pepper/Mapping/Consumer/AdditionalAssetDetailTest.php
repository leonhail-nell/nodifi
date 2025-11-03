<?php

declare(strict_types=1);

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Assets\AdditionalAssetDetail;
use App\Lenders\Integrations\Pepper\Enum\AssetClass;
use App\Lenders\Integrations\Pepper\Enum\State;
use App\Lenders\Integrations\Pepper\Enum\SubType;
use App\Models\Application\Application;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('resolves the additional asset details from purchase', function () {
    $purchase = Purchase::factory()->create([
        'kind_id' => Kinds\Purchase::lightTrailer(),
        'condition' => Values\Condition::new(),
        'make' => 'Trailer make.',
        'model' => 'Trailer model.',
        'year_of_manufacture' => 2025,
        'vin' => '111',
        'registration_number' => '222',
        'engine_number' => '333',
        'serial_number' => '444',
        'registration_state' => Values\State::westernAustralia(),
        'variant' => null,
    ]);

    expect(AdditionalAssetDetail::fromModel($purchase))
        ->subType->toBe(SubType::trailer())
        ->class->toBe(AssetClass::new())
        ->rbKey->toBeNull()
        ->make->toBe('Trailer make.')
        ->model->toBe('Trailer model.')
        ->yearOfManufacture->toBe(2025)
        ->vin->toBe('111')
        ->registrationNumber->toBe('222')
        ->engineNumber->toBe('333')
        ->serialNumber->toBe('444')
        ->registrationState->toBe(State::WA())
        ->description->toBe('2025 Trailer make. Trailer model.');
});

it('resolves the class', function (string $condition, string $saleType, string $expected) {
    $purchase = Purchase::factory()->create([
        'kind_id' => Kinds\Purchase::lightTrailer(),
        'condition' => Values\Condition::tryFromNull($condition),
    ]);

    $application = Application::factory()->withLoan([
        'sale_type' => Values\SaleType::tryFromNull($saleType),
    ])->create();

    $application->purchases()->save($purchase);

    expect(AdditionalAssetDetail::fromModel($purchase->refresh()))
        ->class->toBe(AssetClass::from($expected));
})->with([
    'private sales are "used"' => [
        'Used',
        'Private Sale',
        'Used',
    ],
    'private sales are always "used" even if the condition is new' => [
        'New',
        'Private Sale',
        'Used',
    ],
    'used condition is "used"' => [
        'Used',
        'Dealer',
        'Used',
    ],
    'new condition is "new"' => [
        'New',
        'Dealer',
        'New',
    ],
]);

it('resolves the sub-type', function (Kinds\Purchase $kind, string $expected) {
    $purchase = Purchase::factory()->create([
        'kind_id' => $kind,
        'condition' => Values\Condition::new(),
    ]);

    expect(AdditionalAssetDetail::fromModel($purchase->refresh()))
        ->subType->toBe(SubType::from($expected));
})->with([
    'trailer' => [
        fn () => Kinds\Purchase::lightTrailer(),
        'Trailer',
    ],
    'engine' => [
        fn () => Kinds\Purchase::marineEngine(),
        'Outboard Engine',
    ],
]);
