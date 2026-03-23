<?php

declare(strict_types=1);

use App\Crm\Deals\Enum\DealRole;
use App\Enums\Applications\ProductType;
use App\Enums\LenderSlug;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Group;
use App\Models\Application\Lender;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Models\Crm\RelatedContact;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\Nodifi\Support\AddCrmPart\AddCrmPart;
use App\Values\AustralianPhoneNumber;
use Illuminate\Support\Facades\Date;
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

    // Create an Organisation
    $this->organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'legal_name' => 'Test Organisation Pty Ltd',
            'business_name' => 'Test Organisation',
            'phone' => AustralianPhoneNumber::make('04 4578 6315'),
            'abn' => '11111111111',
            'abn_registration_date' => Date::create(2000, 7, 23),
            'gst_registration_date' => Date::create(2010, 11, 4),
            'business_background' => '<p>html</p>',
            'primary_business_location_id' => Address::factory()->create([
                'street_number' => '456',
                'street_name' => 'Test',
                'street_type' => 'Street',
                'suburb' => 'Adelaide',
                'state' => 'South Australia',
                'postcode' => '5000',
            ])->id,
        ]);

    // Organisation as applicant - $40,123.45 - should be not be included in status because it's not closed - won
    // but should be listed as an application, but not a loan.
    $this->app1 = tap(Application::factory()
        ->owned($this->broker)
        ->withApplicantCreatedFromOrganisation($this->organisation)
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
                'product_type' => ProductType::ChattelMortgageSSA,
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

    // Unrelated application - not included as not related to this organisation
    $this->app2 = Application::factory()
        ->owned($this->broker)
        ->withPrimaryIndividualApplicant()
        ->create();

    $this->travel(1)->second();

    // Another application in Draft where the organisation is an applicant -
    // $69,651.77 - not included because this is in Draft
    $this->app3 = tap(Application::factory()
        ->owned($this->broker)
        ->withApplicantCreatedFromOrganisation($this->organisation)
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
                'product_type' => ProductType::ChattelMortgageSSA,
                'actual_lender_id' => Lender::where('slug', LenderSlug::Pepper->value)->value('id'),
            ]);

            $app->update([
                'status' => ApplicationStatus::draft(),
            ]);
        });

    // A commercial application where the organisation is in the role tree
    // $452,189.70 - not included because they are not an applicant
    $this->app4 = tap(Application::factory()
        ->owned($this->broker)
        ->withCompanyApplicant(['business_legal_name' => 'Some Other Business'])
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
                'product_type' => ProductType::ChattelMortgageSSA,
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

            $owner = Business::factory()
                ->create([
                    'organisation_id' => $this->organisation->id,
                ]);

            $app->businesses()->save($owner);

            AddApplicationPart::make($app)
                ->add($owner)
                ->to($app->primaryBusiness())
                ->as(Kinds\Part::beneficialOwner())
                ->save();

            RelatedContact::create([
                'application_id' => $app->id,
                'organisation_id' => $this->organisation->id,
                'roles' => [DealRole::Accountant],
            ]);
        });

    $this->travel(1)->second();

    // Another Organisation as applicant - $35,060.45 - should be included in total
    $this->app5 = tap(Application::factory()
        ->owned($this->broker)
        ->withApplicantCreatedFromOrganisation($this->organisation)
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
                'product_type' => ProductType::ChattelMortgageSSA,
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

    // Add an individual to the organisation as a key contact.
    $this->individual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'Key',
            'middle_name' => 'Primary',
            'last_name' => 'Contact',
            'phone' => new AustralianPhoneNumber('0411111111'),
            'email' => 'key-primary-contact@nodifi.test',
        ]);

    AddCrmPart::make($brokerGroup)
        ->add($this->individual)
        ->to($this->organisation)
        ->as(Kinds\Part::keyContact())
        ->withPriority(1)
        ->save();

    // Add an individual to the organisation as a key contact that is not primary
    $this->individual2 = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'first_name' => 'Key',
            'middle_name' => '',
            'last_name' => 'Contact',
            'phone' => new AustralianPhoneNumber('0422222222'),
            'email' => 'key-contact@nodifi.test',
        ]);

    AddCrmPart::make($brokerGroup)
        ->add($this->individual2)
        ->to($this->organisation)
        ->as(Kinds\Part::keyContact())
        ->save();

    $this->travel(1)->second();
    // Application where organisation is a related contact
    $this->app6 = tap(Application::factory()
        ->owned($this->broker)
        ->withPrimaryIndividualApplicant()
        ->create([
            'name' => 'Related Contact Applicant',
        ]),
        function (Application $app) {
            RelatedContact::create([
                'application_id' => $app->id,
                'organisation_id' => $this->organisation->id,
                'roles' => [DealRole::Accountant],
            ]);

            $app->update([
                'status' => ApplicationStatus::submitted(),
                'description' => 'Related contact deal',
            ]);
        });
});

it('can get organisation data', function () {
    actingAs($this->broker);

    getJson(
        uri: route('api.v2.organisations.home', [
            'organisation' => $this->organisation->id,
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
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
            ->where('phone', '0445 786 315')
            ->where('address', '456 Test Street, Adelaide, South Australia, 5000')
            ->where('abnRegistrationDate', '2000-07-23')
            ->where('gstRegistrationDate', '2010-11-04')
            ->where('businessBackground', '<p>html</p>')
            ->has('keyContacts.0', fn (AssertableJson $json) => $json
                ->has('id')
                ->where('isPrimary', true)
                ->where('name', 'Key Primary Contact')
                ->where('phone', '0411 111 111')
                ->where('email', 'key-primary-contact@nodifi.test')
            )
            ->has('keyContacts.1', fn (AssertableJson $json) => $json
                ->has('id')
                ->where('isPrimary', false)
                ->where('name', 'Key Contact')
                ->where('phone', '0422 222 222')
                ->where('email', 'key-contact@nodifi.test')
            )
            ->has('applications.0', fn (AssertableJson $json) => $json
                ->has('id')
                ->has('guid')
                ->has('enquiryReference')
                ->where('description', '$68,538.77 2025 Ford Ranger Raptor')
                ->where('assignedTo', 'testing.user')
                ->where('status', ApplicationStatus::draft()->value)
                ->where('lender', 'Pepper')
                ->has('lastUpdated')
                ->where('productType', ProductType::ChattelMortgageSSA->value)
            )
            ->where('applicationsCount', 2)
            ->has('applications.1', fn (AssertableJson $json) => $json
                ->has('id')
                ->has('guid')
                ->has('enquiryReference')
                ->where('description', '$38,000 2023 Nissan Leaf 2')
                ->where('assignedTo', 'testing.user')
                ->where('status', ApplicationStatus::submitted()->value)
                ->where('lender', 'Westpac')
                ->has('lastUpdated')
                ->where('productType', ProductType::ChattelMortgageSSA->value)
            )
            ->has('loans.0', fn (AssertableJson $json) => $json
                ->has('id')
                ->has('applicationGuid')
                ->where('description', '$33,070.45 2022 John Deere Tractor Green')
                ->where('assignedTo', 'testing.user')
                ->where('productType', ProductType::ChattelMortgageSSA->value)
                ->where('lender', 'Money3')
                ->where('startDate', '2024-07-01T00:00:00+00:00')
                ->where('maturityDate', '2029-07-01T00:00:00+00:00')
            )
            ->where('relatedApplicationsCount', 2)
            ->has('relatedApplications.0', fn (AssertableJson $json) => $json
                ->has('id')
                ->has('applicationGuid')
                ->has('enquiryReference')
                ->where('roles', [DealRole::Accountant->value])
                ->where('applicant', $this->app6->name)
                ->where('description', 'Related contact deal')
                ->where('status', ApplicationStatus::submitted()->value)
                ->where('lender', $this->app6->loan->lender_name)
                ->has('lastUpdated')
            )
            ->has('relatedApplications.1', fn (AssertableJson $json) => $json
                ->has('id')
                ->has('applicationGuid')
                ->has('enquiryReference')
                ->where('roles', ['Beneficial Owner', 'Accountant'])
                ->where('applicant', 'Some Other Business')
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
        uri: route('api.v2.organisations.home', [
            'organisation' => $this->organisation->id,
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

it('returns applications and loans in the correct order', function () {
    // Add another loan to test loan sorting (maturity date ascending)
    $app7 = tap(Application::factory()
        ->owned($this->broker)
        ->withApplicantCreatedFromOrganisation($this->organisation)
        ->create(), function (Application $app) {
            $app->loan->update([
                'actual_lender_id' => Lender::where('slug', LenderSlug::Plenti->value)->value('id'),
            ]);
            $app->update([
                'status' => ApplicationStatus::closedWon(),
                'settlement_date' => Date::create(2025, 01, 01),
            ]);
        });

    $this->travel(1)->second();

    $this->app3->update([
        'notes' => 'update app3 to be the most recent',
    ]);

    actingAs($this->broker);

    getJson(
        uri: route('api.v2.organisations.home', [
            'organisation' => $this->organisation->id,
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            // Applications sorted by updated_at DESC
            ->where('applications.0.description', '$68,538.77 2025 Ford Ranger Raptor')
            ->where('applications.1.description', '$38,000 2023 Nissan Leaf 2')

            // Loans sorted by maturity_date ASC
            ->where('loans.0.applicationGuid', $this->app5->guid)
            ->where('loans.1.applicationGuid', $app7->guid)
            ->etc()
        );
});
