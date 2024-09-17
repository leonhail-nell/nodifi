<?php

declare(strict_types=1);

use App\Enums\Purchases\VendorType;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\BodyType;
use App\Nodifi\Enum\FuelType;
use App\Nodifi\Enum\Transmission;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MakesJsonApiRequests::class,
);

beforeEach(function () {
    Passport::actingAs($this->resolveActor('admin'));
});

it('can create a purchase resource', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();

    $this
        ->withResourceType('purchases')
        ->doCreate([
            'type' => 'purchases',
            'attributes' => [
                'purchase_known' => 'Yes',
                'purchase_price' => 686.0,
                'cash_deposit' => 26073.63,
                'trade_in_amount' => 1183165.64,
                'trade_in_description' => 'Aut porro aut optio inventore suscipit quas.',
                'payout_amount' => 214599307.26,
                'payout_to' => 'some',
                'required_loan_amount' => 856.2775881,
                'description' => 'Dolores fugiat quo quisquam neque.',
                'condition' => 'New',
                'year_of_manufacture' => '1987',
                'make' => 'Ford',
                'make_code' => 'FOR',
                'model' => 'Focus',
                'model_code' => 'A',
                'variant' => 'Sport',
                'variant_code' => 'Code',
                'vin' => 'commodi',
                'hin' => 'assumenda',
                'serial_number' => '5570239261497',
                'engine_number' => '86473811',
                'registration_number' => '0799410417637',
                'registration_state' => 'Northern Territory',
                'nvic' => '05062621',
                'transmission' => Transmission::Automatic->value,
                'fuel_type' => FuelType::Diesel->value,
                'body_type' => BodyType::Sedan->value,
                'colour' => 'green',
                'odometer' => 7,
                'hours' => 2,
                'vendor_known' => 'No',
                'vendor_name' => 'libero',
                'vendor_phone' => '+17162001788',
                'build_date' => '2022-11-22',
                'compliance_date' => '2022-11-22',
            ],
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
                'kind' => [
                    'data' => [
                        'type' => 'kinds',
                        'id' => '13-18',
                    ],
                ],
            ],
        ])
        ->assertStatus(201)
        ->assertJsonSchema('schemas/purchase.show.json');
});

it('can update purchase resource', function () {
    $purchase = Purchase::factory()->withApplication()->create();
    $purchase->application->loan()->save(
        Loan::factory()->make()
    );

    $this
        ->withResourceType('purchases')
        ->doUpdate([
            'type' => 'purchases',
            'id' => (string) $purchase->getKey(),
            'attributes' => [
                'purchase_known' => 'Yes',
                'purchase_price' => 686.0,
                'cash_deposit' => 26073.63,
                'trade_in_amount' => 1183165.64,
                'trade_in_description' => 'Aut porro aut optio inventore suscipit quas.',
                'payout_amount' => 214599307.26,
                'payout_to' => 'some',
                'required_loan_amount' => 856.2775881,
                'description' => 'Dolores fugiat quo quisquam neque.',
                'condition' => 'New',
                'year_of_manufacture' => '1987',
                'make' => 'Ford',
                'make_code' => 'FOR',
                'model' => 'Focus',
                'model_code' => 'A',
                'variant' => 'Sport',
                'variant_code' => 'Code',
                'vin' => 'commodi',
                'hin' => 'assumenda',
                'serial_number' => '5570239261497',
                'engine_number' => '86473811',
                'registration_number' => '0799410417637',
                'registration_state' => 'Northern Territory',
                'nvic' => '05062621',
                'transmission' => Transmission::Automatic->value,
                'fuel_type' => FuelType::Diesel->value,
                'body_type' => BodyType::Sedan->value,
                'colour' => 'green',
                'odometer' => 7,
                'hours' => 2,
                'vendor_known' => 'No',
                'vendor_name' => 'libero',
                'vendor_phone' => '+17162001788',
                'build_date' => '2022-11-22',
                'compliance_date' => '2022-11-22',
                'vendor_type' => VendorType::Dealer->value,
                'vendor_business' => 'Car Dealer',
            ],
            'relationships' => [
                'kind' => [
                    'data' => [
                        'type' => 'kinds',
                        'id' => '13-18',
                    ],
                ],
            ],
        ])
        ->assertOk()
        ->assertJsonSchema('schemas/purchase.show.json');
});

it('can delete any purchase', function () {
    $purchase = Purchase::factory()->withApplication()->create();

    $this
        ->withResourceType('purchases')
        ->doDelete($purchase->getKey())
        ->assertStatus(204);
});

it('will check the valid purchase known enum values', function (?string $purchaseKnown, int $status) {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();
    $this
        ->withResourceType('purchases')
        ->doCreate([
            'type' => 'purchases',
            'attributes' => [
                'purchase-known' => $purchaseKnown,
            ],
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
            ],
        ])
        ->assertStatus($status);
})->with('purchaseKnownDataProvider');

it('will check the valid condition enum values', function (?string $condition, int $status) {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();

    $this
        ->withResourceType('purchases')
        ->doCreate([
            'type' => 'purchases',
            'attributes' => [
                'condition' => $condition,
            ],
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
            ],
        ])
        ->assertStatus($status);
})->with('conditionDataProvider');

it('will check the valid registration state enum values', function (?string $registrationState, int $status) {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();
    $this
        ->withResourceType('purchases')
        ->doCreate([
            'type' => 'purchases',
            'attributes' => [
                'registration-state' => $registrationState,
            ],
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
            ],
        ])
        ->assertStatus($status);
})->with('registrationStateDataProvider');

dataset('purchaseKnownDataProvider', function () {
    return [
        'Yes' => ['Yes', 201],
        'No' => ['No', 201],
        'Invalid' => ['Invalid', 422],
        'Null' => [null, 201],
    ];
});

dataset('conditionDataProvider', function () {
    return [
        'New' => ['New', 201],
        'Demo' => ['Demo', 201],
        'Used' => ['Used', 201],
        'Invalid' => ['Invalid', 422],
        'Null' => [null, 201],
    ];
});

dataset('registrationStateDataProvider', function () {
    return [
        'Australian Capital Territory' => ['Australian Capital Territory', 201],
        'New South Wales' => ['New South Wales', 201],
        'Northern Territory' => ['Northern Territory', 201],
        'Queensland' => ['Queensland', 201],
        'South Australia' => ['South Australia', 201],
        'Tasmania' => ['Tasmania', 201],
        'Victoria' => ['Victoria', 201],
        'Western Australia' => ['Western Australia', 201],
        'Outside Australia' => ['Outside Australia', 201],
        'Invalid' => ['Invalid', 422],
        'Null' => [null, 201],
    ];
});
