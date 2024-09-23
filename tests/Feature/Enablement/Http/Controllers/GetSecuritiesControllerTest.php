<?php

declare(strict_types=1);

use App\Enums\Purchases\VendorType;
use App\Models\Application\Application;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\BodyType;
use App\Nodifi\Enum\FuelType;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Transmission;
use App\Nodifi\Enum\Values\Condition;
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
            'year_of_manufacture' => 2022,
            'vin' => 'LRWYHCEK4MCR00103',
            'make' => 'Toyota',
            'model' => 'Yaris',
            'variant' => 'Hybrid',
            'serial_number' => '5029608744913',
        ]),
    );

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.enablement.securities.index', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            [
                'id' => '123',
                'kind' => [
                    'id' => '9-2',
                    'name' => 'Motor Vehicle',
                ],
                'parentKindId' => '9-1',
                'displayName' => '2022 Toyota Yaris Hybrid',
                'condition' => Condition::used()->value,
                'purchasePrice' => [
                    'value' => '1111.11',
                ],
                'loanAmount' => [
                    'value' => '888.89',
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
                'vendorKnown' => true,
                'vendorType' => VendorType::Dealer->value,
                'vendorBusiness' => 'This is a business',
                'vendorName' => 'Foo Used Cars',
                'vendorContactName' => 'Mr. Foo',
                'vendorPhone' => '0400 000 000',
                'vendorEmail' => 'foo@cars.com',
                'vendorAddress' => '262 Marion Road, Netley, South Australia, Australia, 5037',
                'hin' => '234',
                'hours' => 4,
                'engineNumber' => '345',
                'registrationNumber' => '456',
                'buildDate' => '2022-06-01',
                'complianceDate' => '2023-02-28',
                'colour' => 'Yellow',
                'bodyType' => BodyType::Hatch->value,
                'transmission' => Transmission::Automatic->value,
                'odometer' => 12123,
                'fuelType' => FuelType::Diesel->value,
                'nvic' => '567',
                'yearOfManufacture' => 2022,
                'vin' => 'LRWYHCEK4MCR00103',
                'make' => 'Toyota',
                'model' => 'Yaris',
                'variant' => 'Hybrid',
                'serialNumber' => '5029608744913',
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

    getJson(route('api.v2.applications.enablement.securities.index', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            [
                'id' => $purchase->id,
                'kind' => [
                    'id' => '9-2',
                    'name' => 'Motor Vehicle',
                ],
                'parentKindId' => '9-1',
                'displayName' => 'Motor Vehicle',
                'condition' => null,
                'purchasePrice' => null,
                'loanAmount' => [
                    'value' => '0.00',
                ],
                'cashDeposit' => null,
                'tradeInAmount' => null,
                'tradeInDescription' => '',
                'payoutAmount' => null,
                'payoutTo' => '',
                'vendorKnown' => false,
                'vendorType' => null,
                'vendorBusiness' => '',
                'vendorName' => '',
                'vendorContactName' => '',
                'vendorPhone' => '',
                'vendorEmail' => '',
                'vendorAddress' => '',
                'hin' => '',
                'hours' => null,
                'engineNumber' => '',
                'registrationNumber' => '',
                'registrationState' => null,
                'buildDate' => null,
                'complianceDate' => null,
                'colour' => '',
                'bodyType' => null,
                'transmission' => null,
                'odometer' => 0,
                'fuelType' => null,
                'nvic' => '',
                'yearOfManufacture' => null,
                'vin' => '',
                'make' => '',
                'model' => '',
                'variant' => '',
                'serialNumber' => '',
            ],
        ]);
});
