<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds;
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
            'year_of_manufacture' => '2022',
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
            'vendor_contact_name' => 'Mr. Foo',
            'vendor_name' => 'Foo Used Cars',
            'vendor_phone' => '0400 000 000',
            'vendor_email' => 'foo@cars.com',
            'hin' => '234',
            'engine_number' => '345',
            'registration_number' => '456',
            'build_date' => '2022-06-01',
            'compliance_date' => '2023-02-28',
            'colour' => 'Yellow',
            'body_type' => 'Hatchback',
            'transmission' => 'Auto',
            'odometer' => 12123,
            'fuel_type' => 'Petrol',
            'nvic' => '567',
        ]),
    );

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.enablement.securities', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            [
                'id' => '123',
                'kind' => (string) Kinds\Purchase::motorVehicle(),
                'displayName' => '2022 Toyota Yaris Hybrid',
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
                'vendorName' => 'Foo Used Cars',
                'vendorContactName' => 'Mr. Foo',
                'vendorPhone' => '0400 000 000',
                'vendorEmail' => 'foo@cars.com',
                'vendorAddress' => '262 Marion Road, Netley, South Australia, Australia, 5037',
                'hin' => '234',
                'engineNumber' => '345',
                'registrationNumber' => '456',
                'buildDate' => '2022-06-01',
                'complianceDate' => '2023-02-28',
                'colour' => 'Yellow',
                'bodyType' => 'Hatchback',
                'transmission' => 'Auto',
                'odometer' => 12123,
                'fuelType' => 'Petrol',
                'nvic' => '567',
            ],
        ]);
});

it('returns the correct data for null values', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $purchase = $application->purchases()->save(
        Purchase::factory()->create([
            'id' => '123',
            'kind_id' => (string) Kinds\Purchase::motorVehicle(),
            'year_of_manufacture' => null,
            'make' => null,
            'model' => null,
            'variant' => null,
            'purchase_price' => null,
            'cash_deposit' => null,
            'trade_in_amount' => null,
            'required_loan_amount' => null,
            'trade_in_description' => null,
            'payout_amount' => null,
            'payout_to' => null,
            'vendor_contact_name' => '',
            'vendor_name' => null,
            'vendor_phone' => null,
            'vendor_email' => null,
            'hin' => null,
            'engine_number' => null,
            'registration_number' => null,
            'build_date' => null,
            'compliance_date' => null,
            'colour' => null,
            'body_type' => null,
            'transmission' => null,
            'odometer' => null,
            'fuel_type' => null,
            'nvic' => null,
        ]),
    );

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.enablement.securities', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            [
                'id' => '123',
                'kind' => (string) Kinds\Purchase::motorVehicle(),
                'displayName' => '',
                'purchasePrice' => null,
                'loanAmount' => [
                    'value' => '0.00',
                    'currency' => '$0.00',
                ],
                'cashDeposit' => null,
                'tradeInAmount' => null,
                'tradeInDescription' => '',
                'payoutAmount' => null,
                'payoutTo' => '',
                'vendorName' => '',
                'vendorContactName' => '',
                'vendorPhone' => '',
                'vendorEmail' => '',
                'vendorAddress' => '',
                'hin' => '',
                'engineNumber' => '',
                'registrationNumber' => '',
                'buildDate' => null,
                'complianceDate' => null,
                'colour' => '',
                'bodyType' => '',
                'transmission' => '',
                'odometer' => 0,
                'fuelType' => '',
                'nvic' => '',
            ],
        ]);
});
