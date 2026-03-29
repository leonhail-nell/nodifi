<?php

declare(strict_types=1);

use App\Enablement\Http\Controllers\UpdateSecurityController;
use App\Enums\Purchases\ValuationMethod;
use App\Enums\Purchases\VendorType;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\BodyType;
use App\Nodifi\Enum\FuelType;
use App\Nodifi\Enum\Kinds\Purchase as PurchaseKind;
use App\Nodifi\Enum\Transmission;
use App\Nodifi\Enum\Values\Condition;
use App\Nodifi\Enum\Values\State;

use Illuminate\Testing\TestResponse;

use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class)
    ->group('Enablement');

beforeEach(function () {
    $this->application = Application::factory()->create([
        'owner_user_id' => $this->resolveActor('user')->id,
    ]);

    $this->application->purchases()->save(
        $this->purchase = Purchase::factory()->motorVehicle()
            ->withAddress()->create()
    );

    $this->data = [
        'kindId' => '9-2',
        'vendorDetails' => [
            'isVendorFound' => true,
            'type' => VendorType::Dealer->value,
            'business' => 'Car Dealer',
            'name' => 'Vendor Inc',
            'phone' => '0419845874',
            'email' => 'vendor@test.com',
        ],
        'securityDetails' => [
            'condition' => Condition::new()->value,
            'nvic' => 'NBHYU123',
            'yearOfManufacture' => '2016',
            'make' => 'Nissan',
            'model' => 'Terra',
            'variant' => '2.5L 4x2 VE AT',
        ],
        'priceDetails' => [
            'purchasePrice' => 55000,
            'cashDeposit' => 1000,
            'tradeInAmount' => 1000,
            'tradeInDescription' => 'test trade in',
            'payoutAmount' => 500.75,
            'payoutTo' => 'Nissan Inc',
        ],
        'additionalDetails' => [
            'vin' => 'ZFAEFA261RX123456',
            'hin' => '12345',
            'engineNumber' => 'B123',
            'registrationNumber' => 'ABC678',
            'registrationState' => State::australianCapitalTerritory()->value,
            'buildDate' => '2021-12-30',
            'complianceDate' => '2021-12-14',
            'colour' => 'red',
            'bodyType' => BodyType::Sedan->value,
            'transmission' => Transmission::Automatic->value,
            'odometer' => '50',
            'hours' => '8',
            'fuelType' => FuelType::Diesel->value,
        ],
    ];
});

describe(UpdateSecurityController::class, function () {
    it('authenticates the endpoint', function () {
        patchJson(route(
            name: 'api.v2.applications.enablement.securities.update',
            parameters: [
                'application' => Application::factory()->create()->guid,
                'purchase' => Purchase::factory()->create()->id,
            ]
        ))->assertUnauthorized();
    });

    it('will update security record successfully', function () {
        patchJson(
            uri: route(
                name: 'api.v2.applications.enablement.securities.update',
                parameters: [
                    'application' => $this->application->guid,
                    'purchase' => $this->purchase->id,
                ]
            ),
            data: $this->data,
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertOk()
            ->tap(
                fn (TestResponse $response) => expect($response->json())
                    ->id->toBe($this->purchase->id)
                    ->kind->toBe('9-2')
                    ->vendorDetails->not->toBeEmpty()
                    ->securityDetails->not->toBeEmpty()
                    ->priceDetails->not->toBeEmpty()
                    ->additionalDetails->not->toBeEmpty()
            );
    });

    it('updates existing address of the vendor', function () {
        expect($this->purchase->address)->not->toBeNull();
        $this->data['vendorDetails']['address'] = [
            'streetNumber' => '4',
            'streetName' => 'Hunstman',
            'streetType' => 'CTR',
            'suburb' => 'Pyrmont',
            'postcode' => '2011',
            'state' => State::newSouthWales()->value,
        ];

        patchJson(
            uri: route(
                name: 'api.v2.applications.enablement.securities.update',
                parameters: [
                    'application' => $this->application->guid,
                    'purchase' => $this->purchase->id,
                ]
            ),
            data: $this->data,
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertOk()
            ->tap(
                fn (TestResponse $response) => expect($response->json())
                    ->id->toBe($this->purchase->id)
                    ->vendorDetails->address->fullAddress->toBe('4 Hunstman CTR, Pyrmont, New South Wales, 2011')
            );
    });

    it('creates a new address record if vendor has no existing address', function () {
        $this->purchase->address()->delete();
        expect($this->purchase->fresh()->address)->toBeNull();

        $this->data['vendorDetails']['address'] = [
            'streetNumber' => '4',
            'streetName' => 'Hunstman',
            'streetType' => 'CTR',
            'suburb' => 'Pyrmont',
            'postcode' => '2011',
            'state' => State::newSouthWales()->value,
        ];

        patchJson(
            uri: route(
                name: 'api.v2.applications.enablement.securities.update',
                parameters: [
                    'application' => $this->application->guid,
                    'purchase' => $this->purchase->id,
                ]
            ),
            data: $this->data,
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertOk()
            ->tap(
                fn (TestResponse $response) => expect($response->json())
                    ->id->toBe($this->purchase->id)
                    ->vendorDetails->address->fullAddress->toBe('4 Hunstman CTR, Pyrmont, New South Wales, 2011')
            );
    });

    it('validates numeric request values', function () {
        patchJson(
            uri: route(
                name: 'api.v2.applications.enablement.securities.update',
                parameters: [
                    'application' => $this->application->guid,
                    'purchase' => $this->purchase->id,
                ]
            ),
            data: array_merge($this->data, [
                'priceDetails' => [
                    'purchasePrice' => 'this is a string',
                    'cashDeposit' => true,
                    'tradeInAmount' => 5000,
                    'payoutAmount' => 'payout amount',
                ],
            ]),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertUnprocessable()
            ->assertValidationFields(
                'priceDetails.purchasePrice',
                'priceDetails.cashDeposit',
                'priceDetails.payoutAmount',
            );
    });

    it('updates security record with given null values', function () {
        $this->purchase->address()->delete();
        expect($this->purchase->fresh()->address)->toBeNull();

        patchJson(
            uri: route(
                name: 'api.v2.applications.enablement.securities.update',
                parameters: [
                    'application' => $this->application->guid,
                    'purchase' => $this->purchase->id,
                ]
            ),
            data: [
                'kindId' => '9-2',
                'vendorDetails' => [
                    'isVendorFound' => false,
                    'type' => null,
                    'business' => null,
                    'name' => null,
                    'phone' => null,
                    'email' => null,
                    'address' => null,
                ],
                'securityDetails' => [
                    'condition' => null,
                    'nvic' => null,
                    'yearOfManufacture' => null,
                    'make' => null,
                    'model' => null,
                    'variant' => null,
                ],
                'priceDetails' => [
                    'purchasePrice' => null,
                    'cashDeposit' => null,
                    'tradeInAmount' => null,
                    'tradeInDescription' => null,
                    'payoutAmount' => null,
                    'payoutTo' => null,
                ],
                'additionalDetails' => [
                    'vin' => null,
                    'hin' => null,
                    'engineNumber' => null,
                    'registrationNumber' => null,
                    'registrationState' => null,
                    'buildDate' => null,
                    'complianceDate' => null,
                    'colour' => null,
                    'bodyType' => null,
                    'transmission' => null,
                    'odometer' => null,
                    'hours' => null,
                    'fuelType' => null,
                ],
            ],
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->toMatchArray([
                        'id' => $this->purchase->id,
                        'kind' => '9-2',
                        'vendorDetails' => [
                            'isVendorFound' => false,
                            'type' => null,
                            'business' => null,
                            'name' => '',
                            'phone' => '',
                            'email' => '',
                            'address' => null,
                        ],
                        'securityDetails' => [
                            'condition' => null,
                            'nvic' => '',
                            'yearOfManufacture' => null,
                            'make' => '',
                            'model' => '',
                            'variant' => '',
                        ],
                        'priceDetails' => [
                            'purchasePrice' => null,
                            'cashDeposit' => null,
                            'tradeInAmount' => null,
                            'tradeInDescription' => '',
                            'payoutAmount' => null,
                            'payoutTo' => '',
                            'stampDuty' => null,
                            'gst' => null,
                        ],
                        'additionalDetails' => [
                            'vin' => '',
                            'serialNumber' => '',
                            'hin' => '',
                            'engineNumber' => '',
                            'registrationNumber' => '',
                            'registrationState' => '',
                            'buildDate' => null,
                            'complianceDate' => null,
                            'colour' => '',
                            'bodyType' => '',
                            'transmission' => '',
                            'odometer' => '',
                            'hours' => '',
                            'fuelType' => '',
                            'nvic' => '',
                            'valuerName' => '',
                            'valuationMethod' => null,
                            'valuationDate' => null,
                            'valuationAmount' => null,
                            'propertyAddress' => null,
                        ],
                    ]);
            });
    });

    it('handles max string lengths', function () {
        actingAs($this->application->owner);

        patchJson(
            uri: route(
                name: 'api.v2.applications.enablement.securities.update',
                parameters: [
                    'application' => $this->application->guid,
                    'purchase' => $this->purchase->id,
                ]
            ),
            data: [
                'additionalDetails' => [
                    'nvic' => str_repeat('1', 21),
                    'serialNumber' => str_repeat('1', 51),
                    'engineNumber' => str_repeat('1', 256),
                    'registrationNumber' => str_repeat('1', 21),
                    'colour' => str_repeat('1', 101),
                ],
            ],
        )
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'additionalDetails.nvic',
                'additionalDetails.serialNumber',
                'additionalDetails.engineNumber',
                'additionalDetails.registrationNumber',
                'additionalDetails.colour',
            ]);
    });

    it('updates real estate fields on a commercial investment purchase', function () {
        $this->purchase->update([
            'kind_id' => PurchaseKind::commercialInvestment()->value,
            'purchase_price' => 500000,
            'stamp_duty' => 20000,
            'gst' => 45454.55,
        ]);

        patchJson(
            uri: route(
                name: 'api.v2.applications.enablement.securities.update',
                parameters: [
                    'application' => $this->application->guid,
                    'purchase' => $this->purchase->id,
                ]
            ),
            data: [
                'kindId' => PurchaseKind::commercialInvestment()->value,
                'priceDetails' => [
                    'stampDuty' => '25000',
                    'gst' => '50000',
                ],
                'valuation' => [
                    'valuerName' => 'Updated Valuers',
                    'valuationMethod' => ValuationMethod::ContractOfSale->value,
                    'valuationDate' => '2025-08-20',
                    'valuationAmount' => '510000',
                ],
            ],
            headers: $this->authenticateAs($this->resolveActor('user')),
        )
            ->assertOk();

        expect($this->purchase->fresh())
            ->stamp_duty->toBe('25000.00')
            ->gst_on_property->toBe('50000.00')
            ->valuer_name->toBe('Updated Valuers')
            ->valuation_method->toBe(ValuationMethod::ContractOfSale)
            ->valuation_date->toDateString()->toBe('2025-08-20')
            ->valuation_amount->toBe('510000.00');
    });

    it('updates the property address on an existing purchase', function () {
        $this->purchase->update([
            'kind_id' => PurchaseKind::commercialInvestment()->value,
        ]);

        $address = Address::factory()->create([
            'street_number' => '1',
            'street_name' => 'Old',
            'street_type' => 'Street',
            'suburb' => 'Brisbane',
            'state' => 'QLD',
            'postcode' => '4000',
            'country' => 'Australia',
        ]);

        $this->purchase->propertyAddress()->associate($address)->save();

        $addressCount = Address::count();

        patchJson(
            uri: route(
                name: 'api.v2.applications.enablement.securities.update',
                parameters: [
                    'application' => $this->application->guid,
                    'purchase' => $this->purchase->id,
                ]
            ),
            data: [
                'kindId' => PurchaseKind::commercialInvestment()->value,
                'propertyAddress' => [
                    'streetNumber' => '99',
                    'streetName' => 'New',
                    'streetType' => 'Avenue',
                    'suburb' => 'Perth',
                    'state' => 'Western Australia',
                    'postcode' => '6000',
                    'country' => 'Australia',
                ],
            ],
            headers: $this->authenticateAs($this->resolveActor('user')),
        )
            ->assertOk();

        expect(Address::count())->toBe($addressCount);

        expect($this->purchase->fresh()->propertyAddress)
            ->street_number->toBe('99')
            ->suburb->toBe('Perth');
    });
});
