<?php

declare(strict_types=1);

use App\Enablement\Http\Controllers\CreateSecurityController;
use App\Enums\Purchases\VendorType;
use App\Models\Application\Application;
use App\Nodifi\Enum\BodyType;
use App\Nodifi\Enum\FuelType;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Transmission;
use App\Nodifi\Enum\Values\Condition;
use App\Nodifi\Enum\Values\State;
use Illuminate\Testing\TestResponse;

use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('Enablement');

beforeEach(function () {
    $this->application = Application::factory()->create([
        'owner_user_id' => $this->resolveActor('user')->id,
    ]);

    $this->data = [
        'kindId' => Kinds\Purchase::motorVehicle()->value,
        'vendorDetails' => [
            'isVendorFound' => true,
            'type' => VendorType::Dealer->value,
            'business' => 'Car Dealer',
            'name' => 'Vendor Inc',
            'contactName' => 'Julian Reyes',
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
            'vin' => 'test vin',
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

describe(CreateSecurityController::class, function () {
    it('authenticates the endpoint', function () {
        postJson(route(
            name: 'api.v2.applications.enablement.securities.store',
            parameters: [
                'application' => Application::factory()->create()->guid,
            ]
        ))->assertUnauthorized();
    });

    it('will create security record successfully', function () {
        postJson(
            uri: route(
                name: 'api.v2.applications.enablement.securities.store',
                parameters: [
                    'application' => $this->application->guid,
                ]
            ),
            data: $this->data,
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertCreated()
            ->tap(
                fn (TestResponse $response) => expect($response->json())
                    ->id->not->toBeNull()
                    ->kind->toBe('9-2')
                    ->vendorDetails->not->toBeEmpty()
                    ->securityDetails->not->toBeEmpty()
                    ->priceDetails->not->toBeEmpty()
                    ->additionalDetails->not->toBeEmpty()
            );
    });

    it('creates address of the vendor', function () {
        $this->data['vendorDetails']['address'] = [
            'streetNumber' => '4',
            'streetName' => 'Hunstman',
            'streetType' => 'CTR',
            'suburb' => 'Pyrmont',
            'postcode' => '2011',
            'state' => State::newSouthWales()->value,
        ];

        postJson(
            uri: route(
                name: 'api.v2.applications.enablement.securities.store',
                parameters: [
                    'application' => $this->application->guid,
                ]
            ),
            data: $this->data,
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertCreated()
            ->tap(
                fn (TestResponse $response) => expect($response->json())
                    ->id->not->toBeNull()
                    ->vendorDetails->address->fullAddress->toBe('4 Hunstman CTR, Pyrmont, New South Wales, 2011')
            );
    });

    it('creates a new address record if vendor has no existing address', function () {
        expect($this->application->purchases->first()?->address)->toBeNull();

        $this->data['vendorDetails']['address'] = [
            'streetNumber' => '4',
            'streetName' => 'Hunstman',
            'streetType' => 'CTR',
            'suburb' => 'Pyrmont',
            'postcode' => '2011',
            'state' => State::newSouthWales()->value,
        ];

        postJson(
            uri: route(
                name: 'api.v2.applications.enablement.securities.store',
                parameters: [
                    'application' => $this->application->guid,
                ]
            ),
            data: $this->data,
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertCreated()
            ->tap(
                fn (TestResponse $response) => expect($response->json())
                    ->id->not->toBeNull()
                    ->vendorDetails->address->fullAddress->toBe('4 Hunstman CTR, Pyrmont, New South Wales, 2011')
            );
    });

    it('validates numeric request values', function () {
        postJson(
            uri: route(
                name: 'api.v2.applications.enablement.securities.store',
                parameters: [
                    'application' => $this->application->guid,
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

    it('creates a security record with given null values', function () {
        postJson(
            uri: route(
                name: 'api.v2.applications.enablement.securities.store',
                parameters: [
                    'application' => $this->application->guid,
                ]
            ),
            data: [
                'kindId' => Kinds\Purchase::motorVehicle()->value,
                'vendorDetails' => null,
                'securityDetails' => null,
                'priceDetails' => null,
                'additionalDetails' => null,
            ],
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertCreated()
            ->tap(function (TestResponse $response) {
                expect($dto = $response->json())
                    ->toMatchArray([
                        'id' => $dto['id'],
                        'kind' => '9-2',
                        'vendorDetails' => [
                            'isVendorFound' => false,
                            'type' => null,
                            'business' => null,
                            'name' => '',
                            'contactName' => '',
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
                        ],
                    ]);
            });
    });
});
