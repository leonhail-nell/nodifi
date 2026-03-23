<?php

declare(strict_types=1);

use App\Enums\Applications\ProductType;
use App\Enums\LenderSlug;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lender;
use App\Models\Crm as Models;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $broker = $this->resolveActor('user');

    $broker->groups()->attach($brokerGroup);
    $broker->defaultGroup()->associate($brokerGroup);

    actingAs($broker);

    $individual1 = Models\Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $individual2 = Models\Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    // Individual1 as applicant - $40,123.45 - should be not be included in status because it's not closed - won
    // but should be listed as an application, but not a loan.
    $this->app1 = tap(Application::factory()
        ->owned($broker)
        ->withApplicantCreatedFromIndividual($individual1)
        ->withPurchases([
            'year_of_manufacture' => 2023,
            'make' => 'Nissan',
            'model' => 'Leaf',
            'variant' => '2',
            'purchase_price' => 48_000,
            'cash_deposit' => 10_000,
            'trade_in_amount' => 0,
            'payout_amount' => 0,
        ])
        ->create(),
        function (Application $app) {
            $app->loan->update([
                'actual_lender_id' => Lender::where('slug', LenderSlug::Westpac->value)->value('id'),
                'actual_broker_commission_inc_gst' => 0,
                'actual_broker_fee' => 2_123.45,
                'actual_lender_rebate' => 0,
                'actual_bank_fees' => 0,
            ]);

            $app->update([
                'status' => ApplicationStatus::submitted(),
                'settlement_date' => Date::create(2000),
            ]);
        });

    // Individual1 as applicant - $35,060.45 - should be included in total
    $this->app2 = tap(Application::factory()
        ->owned($broker)
        ->withApplicantCreatedFromIndividual($individual1)
        ->withPurchases([
            'year_of_manufacture' => 2022,
            'make' => 'John Deere',
            'model' => 'Tractor',
            'variant' => 'Green',
            'purchase_price' => 87_452.45,
            'cash_deposit' => 0,
            'trade_in_amount' => 54_382,
            'payout_amount' => 0,
        ])
        ->create(),
        function (Application $app) {
            $app->loan->update([
                'actual_lender_id' => Lender::where('slug', LenderSlug::Money3->value)->value('id'),
                'actual_broker_commission_inc_gst' => 0,
                'actual_broker_fee' => 1_000.00,
                'actual_lender_rebate' => 399.99,
                'actual_bank_fees' => 990,
            ]);

            $app->update([
                'status' => ApplicationStatus::closedWon(),
                'settlement_date' => Date::create(2024, 07, 01),
            ]);
        });

    $this->app3 = tap(Application::factory()
        ->owned($broker)
        ->withApplicantCreatedFromIndividual($individual2)
        ->withPurchases([
            'year_of_manufacture' => 2014,
            'make' => 'Toyota',
            'model' => 'Landcruiser',
            'variant' => '2',
            'purchase_price' => 56_123,
            'cash_deposit' => 7_452,
            'trade_in_amount' => 1_200,
            'payout_amount' => 0,
        ])
        ->create(),
        function (Application $app) {
            $app->loan->update([
                'actual_lender_id' => Lender::where('slug', LenderSlug::Westpac->value)->value('id'),
                'actual_broker_commission_inc_gst' => 0,
                'actual_broker_fee' => 1_234.56,
                'actual_lender_rebate' => 0,
                'actual_bank_fees' => 0,
            ]);

            $app->update([
                'status' => ApplicationStatus::submitted(),
                'settlement_date' => Date::create(2000),
            ]);
        });

    // $17,044.58
    $this->app4 = tap(Application::factory()
        ->owned($broker)
        ->withApplicantCreatedFromIndividual($individual2)
        ->withPurchases([
            'year_of_manufacture' => 2013,
            'make' => 'Yamaha',
            'model' => 'Seafarer',
            'variant' => 'White',
            'purchase_price' => 25_786.45,
            'cash_deposit' => 0,
            'trade_in_amount' => 10_731.87,
            'payout_amount' => 0,
        ])
        ->create(),
        function (Application $app) {
            $app->loan->update([
                'actual_lender_id' => Lender::where('slug', LenderSlug::Money3->value)->value('id'),
                'actual_broker_commission_inc_gst' => 0,
                'actual_broker_fee' => 1_000.00,
                'actual_lender_rebate' => 399.99,
                'actual_bank_fees' => 990,
            ]);

            $app->update([
                'status' => ApplicationStatus::closedWon(),
                'settlement_date' => Date::create(2024, 07, 01),
            ]);
        });

    $this->collection = Models\Collection::factory()
        ->ownedBy($broker)
        ->ownedByBrokerGroup($brokerGroup)
        ->hasIndividual($individual1)
        ->hasIndividual($individual2)
        ->create([
            'name' => 'Some Group',
            'summary' => 'Some summary',
        ]);
});

it('gets information about the collection', function () {
    getJson(uri: route('api.v2.groups.show', [
        'collection' => $this->collection->id,
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->where('id', $this->collection->id)
            ->has('owner', fn (AssertableJson $json) => $json
                ->where('id', $this->collection->owner->id)
                ->where('name', 'testing.user')
                ->where('firstName', null)
                ->where('lastName', null)
            )
            ->where('name', 'Some Group')
            ->where('overview', 'Some summary')
            ->where('numberOfEnquiries', 4)
            ->where('totalLending.value', '52105.03')
            ->where('totalCommission.value', '2799.98')
            ->where('activeLoans', 2)
            ->has('applications', fn (AssertableJson $json) => $json
                ->has(0, fn (AssertableJson $json) => $json
                    ->where('id', $this->app1->guid)
                    ->where('description', '$38,000 2023 Nissan Leaf 2')
                    ->where('assignedTo', 'testing.user')
                    ->where('status', ApplicationStatus::submitted()->value)
                    ->where('lender', 'Westpac')
                    ->has('lastUpdated')
                    ->where('productType', ProductType::ConsumerLoan->value)
                )
                ->has(1, fn (AssertableJson $json) => $json
                    ->where('id', $this->app3->guid)
                    ->where('description', '$47,471 2014 Toyota Landcruiser 2')
                    ->where('assignedTo', 'testing.user')
                    ->where('status', ApplicationStatus::submitted()->value)
                    ->where('lender', 'Westpac')
                    ->has('lastUpdated')
                    ->where('productType', ProductType::ConsumerLoan->value)
                )
            )
            ->has('loans', fn (AssertableJson $json) => $json
                ->has(0, fn (AssertableJson $json) => $json
                    ->where('id', $this->app2->guid)
                    ->where('description', '$33,070.45 2022 John Deere Tractor Green')
                    ->where('assignedTo', 'testing.user')
                    ->where('productType', ProductType::ConsumerLoan->value)
                    ->where('lender', 'Money3')
                    ->where('startDate', '2024-07-01T00:00:00+09:30')
                    ->where('maturityDate', '2029-07-01T00:00:00+09:30')
                )
                ->has(1, fn (AssertableJson $json) => $json
                    ->where('id', $this->app4->guid)
                    ->where('description', '$15,054.58 2013 Yamaha Seafarer White')
                    ->where('assignedTo', 'testing.user')
                    ->where('productType', ProductType::ConsumerLoan->value)
                    ->where('lender', 'Money3')
                    ->where('startDate', '2024-07-01T00:00:00+09:30')
                    ->where('maturityDate', '2029-07-01T00:00:00+09:30')
                )
            )
        );
});
