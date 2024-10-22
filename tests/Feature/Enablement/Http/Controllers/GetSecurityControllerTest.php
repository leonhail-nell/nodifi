<?php

declare(strict_types=1);

use App\Enums\AuState;
use App\Enums\Purchases\VendorType;
use App\Models\Application\Application;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\BodyType;
use App\Nodifi\Enum\FuelType;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Transmission;

use App\Nodifi\Enum\Values\Condition;
use App\Nodifi\Enum\Values\State;
use Laravel\Passport\Passport;

use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

it('returns the correct data in the correct format', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $purchase = $application->purchases()->save(
        Purchase::factory()->withAddress()->create([
            'id' => '123',
            'kind_id' => (string) Kinds\Purchase::motorVehicle(),
            'make' => 'Toyota',
            'model' => 'Yaris',
            'variant' => 'Hybrid',
            'purchase_price' => '1111.11',
            'cash_deposit' => '333.33',
            'trade_in_amount' => '444.44',
            'required_loan_amount' => '555.55',
            'trade_in_description' => 'A car.',
            'payout_amount' => '555.55',
            'payout_to' => 'Mr. Bank',
            'vendor_known' => 1,
            'vendor_contact_name' => 'Mr. Foo',
            'vendor_name' => 'Foo Used Cars',
            'vendor_phone' => '0400 000 000',
            'vendor_email' => 'foo@cars.com',
            'vendor_type' => VendorType::Dealer->value,
            'vendor_business' => 'This is a business',
            'hin' => '234',
            'engine_number' => '345',
            'registration_number' => '456',
            'build_date' => '2022-06-01',
            'compliance_date' => '2023-02-28',
            'colour' => 'Yellow',
            'body_type' => BodyType::Hatch->value,
            'transmission' => Transmission::Automatic->value,
            'odometer' => 12123,
            'fuel_type' => FuelType::Diesel->value,
            'condition' => Condition::used()->value,
            'nvic' => '567',
            'hours' => 4,
            'year_of_manufacture' => '2022',
            'vin' => 'LRWYHCEK4MCR00103',
            'make' => 'Toyota',
            'model' => 'Yaris',
            'variant' => 'Hybrid',
            'serial_number' => '5029608744913',
            'registration_state' => AuState::ACT->value,
        ]),
    );

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.enablement.securities.show', [
        'application' => $application->guid,
        'purchase' => $purchase->id,
    ]))
        ->assertOk()
        ->assertJson([
            'id' => $purchase->id,
            'kind' => '9-2',
            'vendorDetails' => [
                'isVendorFound' => true,
                'type' => VendorType::Dealer->value,
                'business' => 'This is a business',
                'name' => 'Foo Used Cars',
                'contactName' => 'Mr. Foo',
                'phone' => '0400 000 000',
                'email' => 'foo@cars.com',
                'address' => [
                    'id' => $purchase->address->id,
                    'streetNumber' => '262',
                    'streetName' => 'Marion',
                    'streetType' => 'Road',
                    'suburb' => 'Netley',
                    'postcode' => '5037',
                    'state' => 'South Australia',
                    'country' => 'Australia',
                    'fullAddress' => '262 Marion Road, Netley, South Australia, Australia, 5037',
                    'addressLine1' => '262 Marion Road',
                ],
            ],
            'securityDetails' => [
                'condition' => Condition::used()->value,
                'nvic' => '567',
                'yearOfManufacture' => 2022,
                'make' => 'Toyota',
                'model' => 'Yaris',
                'variant' => 'Hybrid',
            ],
            'priceDetails' => [
                'purchasePrice' => [
                    'value' => '1111.11',
                ],
                'cashDeposit' => [
                    'value' => '333.33',
                ],
                'tradeInAmount' => [
                    'value' => '444.44',
                ],
                'tradeInDescription' => 'A car.',
                'payoutAmount' => [
                    'value' => '555.55',
                ],
                'payoutTo' => 'Mr. Bank',
            ],
            'additionalDetails' => [
                'vin' => 'LRWYHCEK4MCR00103',
                'serialNumber' => '5029608744913',
                'hin' => '234',
                'engineNumber' => '345',
                'registrationNumber' => '456',
                'registrationState' => State::australianCapitalTerritory()->value,
                'buildDate' => '2022-06-01',
                'complianceDate' => '2023-02-28',
                'colour' => 'Yellow',
                'bodyType' => BodyType::Hatch->value,
                'transmission' => Transmission::Automatic->value,
                'odometer' => '12123',
                'hours' => '4',
                'fuelType' => 'Diesel',
            ],
        ]);
});

it('returns the correct data for null values', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $purchase = $application->purchases()->save(
        Purchase::factory()->null()->create()
    );

    $purchase->update([
        'application_id' => $application->id,
        'kind_id' => Kinds\Purchase::motorVehicle()->value,
        'vendor_contact_name' => '',
    ]);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.enablement.securities.show', [
        'application' => $application->guid,
        'purchase' => $purchase->id,
    ]))
        ->assertOk()
        ->assertJson([
            'id' => $purchase->id,
            'kind' => '9-2',
            'vendorDetails' => [
                'isVendorFound' => false,
                'type' => null,
                'business' => '',
                'name' => '',
                'contactName' => '',
                'phone' => '',
                'email' => '',
                'address' => null,
            ],
            'securityDetails' => [
                'condition' => null,
                'nvic' => '',
                'yearOfManufacture' => '',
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
            ],
        ]);
});
