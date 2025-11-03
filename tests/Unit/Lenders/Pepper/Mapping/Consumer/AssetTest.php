<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Pepper\Mapping\Consumer;

use App\Enums\Applications\ProductType;
use App\Enums\FinancialMethod;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Asset;
use App\Lenders\Integrations\Pepper\Enum\AssetClass;
use App\Lenders\Integrations\Pepper\Enum\Colour;
use App\Lenders\Integrations\Pepper\Enum\Consumer\AdditionalAsset;
use App\Lenders\Integrations\Pepper\Enum\Consumer\AssetCategory;
use App\Lenders\Integrations\Pepper\Enum\Consumer\AssetType;
use App\Lenders\Integrations\Pepper\Enum\SubType;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Pepper', 'Lenders-PepperConsumer');

it('correctly maps purchase registration state', function (
    ?string $registrationState,
    ?string $expected,
) {
    $purchase = Purchase::factory()->motorVehicle()
        ->for(Application::factory()->targetAssister()->has(Loan::factory([
            'actual_balloon' => '2500',
            'actual_term_months' => '60',
            'quoted_balloon' => '1500',
            'quoted_term_months' => '60',
        ])))
        ->create([
            'description' => 'This is test description',
            'registration_state' => $registrationState,
        ]);

    $asset = Asset::fromModel($purchase)->toArray();

    if ($registrationState) {
        $this->assertSame($expected, $asset['registrationState']);
    } else {
        $this->assertArrayNotHasKey('registrationState', $asset);
    }
})->with('registrationStateProvider');

it('returns purchase details', function () {
    $purchase = Purchase::factory()->motorVehicle()
        ->for(Application::factory()->targetAssister()->has(Loan::factory([
            'actual_balloon' => '2500',
            'actual_term_months' => '60',
            'quoted_balloon' => '1500',
            'quoted_term_months' => '60',
            'requested_balloon' => '500',
        ])))
        ->create([
            'description' => 'This is test description',
        ]);

    $asset = Asset::fromModel($purchase)->toArray();

    $this->assertArrayHasKey('make', $asset);
    $this->assertArrayHasKey('model', $asset);
    $this->assertArrayHasKey('variant', $asset);
});

it('maps a trailer as an additional asset for a boat', function () {
    $purchase = Purchase::factory()->create([
        'kind_id' => Kinds\Purchase::boatTrailered(),
        'condition' => Values\Condition::new(),
    ]);

    $additional = Purchase::factory()->create([
        'kind_id' => Kinds\Purchase::lightTrailer(),
        'condition' => Values\Condition::new(),
    ]);

    $application = Application::factory()->withLoan()->create();

    $application->purchases()->saveMany([
        $purchase,
        $additional,
        Purchase::factory()->motorVehicle()->create(),
    ]);

    expect(Asset::fromModel($purchase->refresh()))
        ->additionalAsset->toBe(AdditionalAsset::trailer())
        ->additionalAssetDetails->toHaveCount(1)
        ->additionalAssetDetails->{0}->subType->toBe(SubType::trailer());
});

it('maps a trailer and engine as an additional asset for a boat', function () {
    $purchase = Purchase::factory()->create([
        'kind_id' => Kinds\Purchase::boatTrailered(),
        'condition' => Values\Condition::new(),
    ]);

    $additional = Purchase::factory()->create([
        'kind_id' => Kinds\Purchase::lightTrailer(),
        'condition' => Values\Condition::new(),
    ]);

    $additional2 = Purchase::factory()->create([
        'kind_id' => Kinds\Purchase::marineEngine(),
        'condition' => Values\Condition::new(),
    ]);

    $application = Application::factory()->withLoan()->create();

    $application->purchases()->saveMany([
        $purchase,
        $additional,
        $additional2,
        Purchase::factory()->motorVehicle()->create(),
    ]);

    expect(Asset::fromModel($purchase->refresh()))
        ->additionalAsset->toBe(AdditionalAsset::trailerAndOutboardEngine())
        ->additionalAssetDetails->toHaveCount(2)
        ->additionalAssetDetails->{0}->subType->toBe(SubType::trailer())
        ->additionalAssetDetails->{1}->subType->toBe(SubType::outboardEngine());
});

it('maps an engine as an additional asset for a boat', function () {
    $purchase = Purchase::factory()->create([
        'kind_id' => Kinds\Purchase::boatTrailered(),
        'condition' => Values\Condition::new(),
    ]);

    $additional = Purchase::factory()->create([
        'kind_id' => Kinds\Purchase::marineEngine(),
        'condition' => Values\Condition::new(),
    ]);

    $application = Application::factory()->withLoan()->create();

    $application->purchases()->saveMany([
        $purchase,
        $additional,
        Purchase::factory()->motorVehicle()->create(),
    ]);

    expect(Asset::fromModel($purchase->refresh()))
        ->additionalAsset->toBe(AdditionalAsset::outboardEngine())
        ->additionalAssetDetails->toHaveCount(1)
        ->additionalAssetDetails->{0}->subType->toBe(SubType::outboardEngine());
});

it('maps a trailer for a jetski', function () {
    $purchase = Purchase::factory()->create([
        'kind_id' => Kinds\Purchase::jetski(),
        'condition' => Values\Condition::new(),
    ]);

    $additional = Purchase::factory()->create([
        'kind_id' => Kinds\Purchase::lightTrailer(),
        'condition' => Values\Condition::new(),
    ]);

    $additional2 = Purchase::factory()->create([
        'kind_id' => Kinds\Purchase::marineEngine(),
        'condition' => Values\Condition::new(),
    ]);

    $application = Application::factory()->withLoan()->create();

    $application->purchases()->saveMany([
        $purchase,
        $additional,
        $additional2,
        Purchase::factory()->motorVehicle()->create(),
    ]);

    expect(Asset::fromModel($purchase->refresh()))
        ->additionalAsset->toBe(AdditionalAsset::trailer())
        ->additionalAssetDetails->toHaveCount(1)
        ->additionalAssetDetails->{0}->subType->toBe(SubType::trailer());
});

it('maps no additional assets for a motor vehicle', function () {
    $purchase = Purchase::factory()->create([
        'kind_id' => Kinds\Purchase::motorVehicle(),
        'condition' => Values\Condition::new(),
    ]);

    $additional = Purchase::factory()->create([
        'kind_id' => Kinds\Purchase::lightTrailer(),
        'condition' => Values\Condition::new(),
    ]);

    $additional2 = Purchase::factory()->create([
        'kind_id' => Kinds\Purchase::marineEngine(),
        'condition' => Values\Condition::new(),
    ]);

    $application = Application::factory()->withLoan()->create();

    $application->purchases()->saveMany([
        $purchase,
        $additional,
        $additional2,
        Purchase::factory()->agriculturalMachinery()->create(),
    ]);

    expect(Asset::fromModel($purchase->refresh()))
        ->additionalAsset->toBe(AdditionalAsset::none())
        ->additionalAssetDetails->toHaveCount(0);
});

it('resolves fields from a purchase', function () {
    $purchase = Purchase::factory()->create([
        'kind_id' => Kinds\Purchase::motorVehicle(),
        'condition' => Values\Condition::new(),
        'purchase_price' => 10_000,
        'payout_amount' => 1_000.50,
        'cash_deposit' => 500.25,
        'trade_in_amount' => 500.25,
        'colour' => 'red',
        'compliance_date' => '2025-02-02',
        'description' => 'My asset.',
        'year_of_manufacture' => 2025,
        'make' => 'Toyota',
        'model' => 'Camry',
        'variant' => 'Hybrid',
        'engine_number' => '111',
        'nvic' => '222',
        'odometer' => 1_234,
        'registration_number' => '333',
        'vin' => '444',
        'hin' => '555',
        'serial_number' => '666',
        'hours' => 5678,
    ]);

    $application = Application::factory()->withLoan()->create();

    $application->loan->forceFill([
        'product_type' => ProductType::ConsumerLoan,
        'balloon_method' => FinancialMethod::Percentage,
        'balloon_percentage' => 10.0,
        'actual_ppsr_fee' => 250,
        'ppsr_fee_financed' => true,
        'actual_risk_fee' => 250,
        'risk_fee_financed' => true,
        'actual_broker_fee' => 250,
        'origination_fee_financed' => true,
        'actual_bank_fees' => 250,
        'bank_fees_financed' => true,
        'actual_other_bank_fees' => 250,
        'other_bank_fees_financed' => false,
    ])->save();

    $application->purchases()->save($purchase);

    expect(Asset::fromModel($purchase->refresh()))
        ->assetCost->toFloat()->toBe(10_000.0)
        ->balloonAmount->toFloat()->toBe(1_100.0)
        ->bikeType->toBeNull()
        ->category->toBe(AssetCategory::motorvehicle())
        ->class->toBe(AssetClass::new())
        ->colour->toBe(Colour::Red->value)
        ->complianceDate->format('Y-m-d')->toBe('2025-02-02')
        ->deposit->toFloat()->toBe(500.25)
        ->description->toBe('2025 Toyota Camry Hybrid')
        ->engineNumber->toBe('111')
        ->nvic->toBe('222')
        ->odometer->toBe(1_234)
        ->registrationNumber->toBe('333')
        ->tradeIn->payoutAmount->toFloat()->toBe(1000.5)
        ->tradeIn->value->toFloat()->toBe(500.25)
        ->type->toBe(AssetType::motorvehicle())
        ->vin->toBe('444')
        ->hin->toBe('555')
        ->yearOfManufacture->toBe(2025)
        ->make->toBe('Toyota')
        ->model->toBe('Camry')
        ->variant->toBe('Hybrid')
        ->serialNumber->toBe('666')
        ->hours->toBe(5678);
});

dataset('registrationStateProvider', function () {
    yield 'Valid State' => [
        'South Australia',
        'SA',
    ];

    yield 'Null State' => [
        null,
        null,
    ];
});
