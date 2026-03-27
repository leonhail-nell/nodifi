<?php

declare(strict_types=1);

use App\Crm\Deals\Enum\DealRole;
use App\Enums\Applications\ProductType;
use App\Enums\Leads\Source;
use App\Enums\LenderSlug;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lender;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\Models\Crm\RelatedContact;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\Values\AustralianPhoneNumber;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->broker = $this->resolveActor('user');

    $this->broker->groups()->attach($brokerGroup);
    $this->broker->defaultGroup()->associate($brokerGroup);

    // Create an Individual that is a sole trader
    $this->individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->asSoleTrader()
        ->create([
            'first_name' => 'John',
            'middle_name' => 'King',
            'last_name' => 'Smith',
            'preferred_name' => 'Jonny',
            'phone' => AustralianPhoneNumber::make('04 4578 6315'),
            'email' => 'john.smith@example.test',
            'residential_address_id' => Address::factory()->create([
                'street_number' => '123',
                'street_name' => 'Test',
                'street_type' => 'Street',
                'suburb' => 'Adelaide',
                'state' => 'South Australia',
                'postcode' => '5000',
            ])->id,
            'abn' => '11111111111',
            'business_name' => 'Test Business',
            'legal_entity_name' => 'Test Business Pty Ltd',
            'date_of_birth' => Date::create(2000, 1, 1),
            'abn_registration_date' => Date::create(2000, 7, 23),
            'gst_registration_date' => Date::create(2010, 11, 4),
            'primary_business_location_id' => Address::factory()->create([
                'street_number' => '456',
                'street_name' => 'Test',
                'street_type' => 'Street',
                'suburb' => 'Adelaide',
                'state' => 'South Australia',
                'postcode' => '5000',
            ])->id,
        ]);

    // Individual as applicant - $40,123.45 - should be not be included in status because it's not closed - won
    // but should be listed as an application, but not a loan.
    $this->app1 = tap(Application::factory()
        ->owned($this->broker)
        ->withApplicantCreatedFromIndividual($this->individual)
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

            $app->forceFill([
                'status' => ApplicationStatus::submitted(),
                'settlement_date' => Date::create(2000),
                'updated_at' => now()->addYear(),
            ])->save();
        });

    // Unrelated application - not included as not related to this individual
    $this->app2 = Application::factory()
        ->owned($this->broker)
        ->withPrimaryIndividualApplicant()
        ->create();

    // Another application in Draft where the individual is an applicant -
    // $69,651.77 - not included because this is in Draft
    $this->app3 = tap(Application::factory()
        ->owned($this->broker)
        ->withApplicantCreatedFromIndividual($this->individual)
        ->withPurchases([
            'year_of_manufacture' => 2025,
            'make' => 'Ford',
            'model' => 'Ranger',
            'variant' => 'Raptor',
            'purchase_price' => 101_123,
            'cash_deposit' => 0,
            'trade_in_amount' => 32_584.23,
            'payout_amount' => 0,
        ])
        ->create(),
        function (Application $app) {
            $app->loan->update([
                'actual_lender_id' => Lender::where('slug', LenderSlug::Pepper->value)->value('id'),
            ]);

            $app->update([
                'status' => ApplicationStatus::draft(),
            ]);
        });

    // A commercial application where the individual is a director -
    // $452,189.70 - not included because they are not an applicant
    $this->app4 = tap(Application::factory()
        ->owned($this->broker)
        ->withCompanyApplicant(['business_legal_name' => 'Some Business'])
        ->withPurchases([
            'year_of_manufacture' => 2024,
            'make' => 'Tesla',
            'model' => 'Model 3',
            'variant' => 'X',
            'purchase_price' => 561_123.36,
            'cash_deposit' => 150_000,
            'trade_in_amount' => 0,
            'payout_amount' => 37_854.12,
        ])
        ->create(),
        function (Application $app) {
            $app->loan->update([
                'actual_lender_id' => Lender::where('slug', LenderSlug::Capital->value)->value('id'),
                'actual_ppsr_fee' => 6,
                'ppsr_fee_financed' => false,
                'actual_broker_fee' => 2222.22,
                'actual_bank_fees' => 990,
                'actual_risk_fee' => 0,
            ]);

            $app->update([
                'status' => ApplicationStatus::closedWon(),
                'description' => 'Tesla purchase for fleet',
            ]);

            $director = Person::factory()
                ->fromIndividual($this->individual)
                ->create();

            $app->people()->save($director);

            AddApplicationPart::make($app)
                ->add($director)
                ->to($app->primaryBusiness())
                ->as(Kinds\Part::director())
                ->save();
        });

    // Another Individual as applicant - $35,060.45 - should be included in total
    $this->app5 = tap(Application::factory()
        ->owned($this->broker)
        ->withApplicantCreatedFromIndividual($this->individual)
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

    $this->travel(1)->second();

    // A commercial application where the individual is a related contact (Accountant)
    $this->app6 = tap(Application::factory()
        ->owned($this->broker)
        ->withCompanyApplicant(['business_legal_name' => 'Another Business'])
        ->withPurchases([
            'year_of_manufacture' => 2024,
            'make' => 'Test',
            'model' => 'Loan',
            'variant' => 'X',
            'purchase_price' => 10000,
            'cash_deposit' => 0,
            'trade_in_amount' => 0,
            'payout_amount' => 0,
        ])
        ->create(),
        function (Application $app) {
            $app->loan->update([
                'actual_lender_id' => Lender::where('slug', LenderSlug::Pepper->value)->value('id'),
                'description' => 'Test Loan',
            ]);

            $app->update([
                'status' => ApplicationStatus::submitted(),
                'description' => 'Related contact deal',
            ]);

            RelatedContact::create([
                'application_id' => $app->id,
                'individual_id' => $this->individual->id,
                'roles' => [DealRole::Accountant],
            ]);
        });
});

it('returns the application description when one is saved', function () {
    $this->app1->update(['description' => 'Custom deal description']);

    actingAs($this->broker);

    getJson(
        uri: route('api.v2.individuals.home', [
            'individual' => $this->individual->id,
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('applications.0', fn (AssertableJson $json) => $json
                ->where('description', 'Custom deal description')
                ->etc()
            )
            ->etc()
        );
});

it('can get individual data', function () {
    actingAs($this->broker);

    getJson(
        uri: route('api.v2.individuals.home', [
            'individual' => $this->individual->id,
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('id')
            ->where('isArchived', false)
            ->where('isSoleTrader', true)
            ->where('firstName', 'John')
            ->where('lastName', 'Smith')
            ->where('middleName', 'King')
            ->where('dateOfBirth', '2000-01-01')
            ->where('preferredName', 'Jonny')
            ->where('name', 'John (Jonny) King Smith')
            ->where('phone', '0445 786 315')
            ->where('email', 'john.smith@example.test')
            ->where('state', 'South Australia')
            ->where('address', '123 Test Street, Adelaide, South Australia, 5000')
            ->where('abn', '11111111111')
            ->where('tradingName', 'Test Business')
            ->where('originalLeadSource', Source::NotRecorded->value)
            ->where('abnStartDate', '2000-07-23')
            ->where('gstRegisteredDate', '2010-11-04')
            ->where('businessAddress', '456 Test Street, Adelaide, South Australia, 5000')
            ->where('numberOfEnquiries', 3)
            ->has('totalLending', fn (AssertableJson $json) => $json
                ->where('value', '35060.45')
                ->where('currency', '$35,060.45')
            )
            ->has('totalCommission', fn (AssertableJson $json) => $json
                ->where('value', '1399.99')
                ->where('currency', '$1,399.99')
            )
            ->where('activeLoans', 1)
            ->where('applicationsCount', 2)
            ->has('applications.0', fn (AssertableJson $json) => $json
                ->has('id')
                ->has('guid')
                ->has('enquiryReference')
                ->where('description', '$38,000 2023 Nissan Leaf 2')
                ->where('assignedTo', 'testing.user')
                ->where('status', ApplicationStatus::submitted()->value)
                ->where('lender', 'Westpac')
                ->has('lastUpdated')
                ->where('productType', ProductType::ConsumerLoan->value)
            )
            ->has('applications.1', fn (AssertableJson $json) => $json
                ->has('id')
                ->has('guid')
                ->has('enquiryReference')
                ->where('description', '$68,538.77 2025 Ford Ranger Raptor')
                ->where('assignedTo', 'testing.user')
                ->where('status', ApplicationStatus::draft()->value)
                ->where('lender', 'Pepper')
                ->has('lastUpdated')
                ->where('productType', ProductType::ConsumerLoan->value)
            )
            ->has('loans.0', fn (AssertableJson $json) => $json
                ->has('id')
                ->has('applicationGuid')
                ->where('description', '$33,070.45 2022 John Deere Tractor Green')
                ->where('assignedTo', 'testing.user')
                ->where('productType', ProductType::ConsumerLoan->value)
                ->where('lender', 'Money3')
                ->where('startDate', '2024-07-01T00:00:00+09:30')
                ->where('maturityDate', '2029-07-01T00:00:00+09:30')
            )
            ->where('relatedApplicationsCount', 2)
            ->has('relatedApplications.0', fn (AssertableJson $json) => $json
                ->has('id')
                ->has('applicationGuid')
                ->has('enquiryReference')
                ->where('roles', [DealRole::Accountant->value])
                ->where('applicant', 'Another Business')
                ->where('description', 'Related contact deal')
                ->where('status', ApplicationStatus::submitted()->value)
                ->where('lender', 'Pepper')
                ->has('lastUpdated')
            )
            ->has('relatedApplications.1', fn (AssertableJson $json) => $json
                ->has('id')
                ->has('applicationGuid')
                ->has('enquiryReference')
                ->where('roles', ['Director'])
                ->where('applicant', 'Some Business')
                ->where('description', 'Tesla purchase for fleet')
                ->where('status', ApplicationStatus::closedWon()->value)
                ->where('lender', 'Capital')
                ->has('lastUpdated')
            )
        );
});

it('returns related applications in the correct order', function () {
    $this->travel(1)->second();

    $this->app6->update([
        'notes' => 'update app6 to be the most recent',
    ]);

    actingAs($this->broker);

    getJson(
        uri: route('api.v2.individuals.home', [
            'individual' => $this->individual->id,
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            // Related applications sorted by lastUpdated (updated_at) DESC
            ->where('relatedApplications.0.description', 'Related contact deal')
            ->where('relatedApplications.1.description', 'Tesla purchase for fleet')
            ->etc()
        );
});

it('limits the applications to 5 items and returns the total count', function () {
    // Create 4 more applications (total will be 6: app1, app3 + 4 new)
    Application::factory()
        ->count(4)
        ->owned($this->broker)
        ->withApplicantCreatedFromIndividual($this->individual)
        ->create([
            'status' => ApplicationStatus::submitted(),
        ]);

    actingAs($this->broker);

    getJson(
        uri: route('api.v2.individuals.home', [
            'individual' => $this->individual->id,
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('applications', 5)
            ->where('applicationsCount', 6)
            ->etc()
        );
});

it('returns applications and loans in the correct order', function () {
    // Add another loan to test loan sorting (maturity date ascending)
    $app7 = tap(Application::factory()
        ->owned($this->broker)
        ->withApplicantCreatedFromIndividual($this->individual)
        ->create(), function (Application $app) {
            $app->loan->update([
                'actual_lender_id' => Lender::where('slug', LenderSlug::Plenti->value)->value('id'),
            ]);
            $app->update([
                'status' => ApplicationStatus::closedWon(),
                'settlement_date' => Date::create(2023, 01, 01),
            ]);
        });

    $this->travel(1)->second();

    $this->app3->forceFill([
        'notes' => 'update app3 to be the most recent',
        'updated_at' => now()->addYears(2),
    ])->save();

    actingAs($this->broker);

    getJson(
        uri: route('api.v2.individuals.home', [
            'individual' => $this->individual->id,
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            // Applications sorted by updated_at DESC
            ->where('applications.0.description', '$68,538.77 2025 Ford Ranger Raptor')
            ->where('applications.1.description', '$38,000 2023 Nissan Leaf 2')

            // Loans sorted by maturity_date ASC
            ->where('loans.0.applicationGuid', $app7->guid)
            ->where('loans.1.applicationGuid', $this->app5->guid)
            ->etc()
        );
});
