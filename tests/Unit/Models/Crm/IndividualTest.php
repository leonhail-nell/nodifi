<?php

declare(strict_types=1);

use App\Crm\Enums\IntroducerAgreementType;
use App\Enums\Leads\Source;
use App\Enums\LenderSlug;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lead;
use App\Models\Application\Lender;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\Nodifi\Support\AddCrmPart\AddCrmPart;
use App\User;
use App\Values\AustralianPhoneNumber;
use Tests\TenantedTestCase;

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

    // Individual as applicant - $40,123.45 - should be included in total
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

            $app->update([
                'status' => ApplicationStatus::closedWon(),
                'settlement_date' => Date::create(2000),
            ]);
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

            $app->update(['status' => ApplicationStatus::closedWon()]);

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
});

it('formats names', function (Individual $individual, string $expected): void {
    expect($individual->display_name)->toBe($expected);
})->with([
    'first + last' => [
        fn () => Individual::factory()->make(['first_name' => 'John', 'last_name' => 'Doe', 'middle_name' => null]),
        'John Doe',
    ],
    'middle name' => [
        fn () => Individual::factory()->make(['first_name' => 'John', 'last_name' => 'Doe', 'middle_name' => 'Thomas']),
        'John Thomas Doe',
    ],
    'preferred name' => [
        fn () => Individual::factory()->make(['first_name' => 'John', 'last_name' => 'Doe', 'middle_name' => 'Thomas', 'preferred_name' => 'Tommy']),
        'John (Tommy) Thomas Doe',
    ],
    'preferred but no middle' => [
        fn () => Individual::factory()->make(['first_name' => 'John', 'last_name' => 'Doe', 'preferred_name' => 'Tommy', 'middle_name' => null]),
        'John (Tommy) Doe',
    ],
]);

it('can find applications that this individual is associated with', function () {
    expect($this->individual->applicationsAsApplicant())
        ->toHaveCount(3)
        ->pluck('id')->toArray()->toBe([$this->app1->id, $this->app3->id, $this->app5->id]);
});

it('can count number of enquiries', function () {
    expect($this->individual->numberOfEnquiries())->toBe(3);
});

it('can calculate a total lending amount', function () {
    expect($this->individual->totalLending()->toFloat())->toBe(75_183.90);
});

it('can calculate a total commission', function () {
    expect($this->individual->totalCommission()->toFloat())->toBe(3_523.44);
});

it('can count number of active loans by settlement and maturity dates', function () {
    Date::setTestNow(Date::create(2025));

    expect($this->individual->activeLoans())->toBe(1);
});

it('can locate related applications', function () {
    expect($this->individual->peopleOnRelatedApplications())
        ->toHaveCount(1)
        ->pluck('application.id')->toArray()->toBe([$this->app4->id]);
});

it('can archive an individual', function () {
    $this->individual->archive();

    expect($this->individual->is_archived)->toBeTrue();
});

it('can unarchive an individual', function () {
    $this->individual->update([
        'archived_at' => Date::now(),
    ]);

    $this->individual->unarchive();

    expect($this->individual->is_archived)->toBeFalse();
});

it('does not overwrite an existing archived timestamp', function () {
    Date::setTestNow(Date::create(2025));

    $this->individual->update([
        'archived_at' => Date::create(2024, 7, 14),
    ]);

    $this->individual->archive();

    expect($this->individual)
        ->is_archived->toBeTrue()
        ->archived_at->toEqual(Date::create(2024, 7, 14));
});

it('can toggle marketing consent', function (bool $initial, bool $expected) {
    $this->individual->update(['marketing_consent' => $initial]);

    $this->individual->toggleMarketingConsent();

    expect($this->individual->marketing_consent)->toBe($expected);
})->with([
    'false to true' => [false, true],
    'true to false' => [true, false],
]);

it('can toggle staying in touch', function (bool $initial, bool $expected) {
    $this->individual->update(['staying_in_touch' => $initial]);

    $this->individual->toggleStayingInTouch();

    expect($this->individual->staying_in_touch)->toBe($expected);
})->with([
    'false to true' => [false, true],
    'true to false' => [true, false],
]);

it('is not an introducer when the agreement type is "None".', function () {
    $individual = Individual::factory()
        ->ownedByBrokerGroup()
        ->create([
            'is_sole_trader' => true,
            'introducer_agreement_type' => IntroducerAgreementType::None,
        ]);

    expect($individual)
        ->introducer_agreement_type->toBe(IntroducerAgreementType::None)
        ->sole_trader_introducer_group->toBeNull()
        ->isIntroducer()->toBeFalse();
});

it('is an AFX referrer when it is a sole trader linked to an AFX referrer group.', function () {
    $group = Group::factory()
        ->afx()
        ->create([
            'active' => true,
        ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup()
        ->create([
            'is_sole_trader' => true,
            'introducer_agreement_type' => IntroducerAgreementType::PrivatePaid,
        ]);

    $user = User::factory()->active()->create([
        'default_group_id' => $group->id,
    ]);

    $individual->introducerUsers()->attach($user);

    expect($individual->refresh())
        ->introducer_agreement_type->toBe(IntroducerAgreementType::AFX)
        ->sole_trader_introducer_group->id->toBe($group->id)
        ->isIntroducer()->toBeTrue();
});

it('is an introducer sole treader when it is linked to an active introducer group.', function () {
    $group = Group::factory()
        ->introducer()
        ->create([
            'active' => true,
        ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup()
        ->create([
            'is_sole_trader' => true,
            'introducer_agreement_type' => IntroducerAgreementType::PrivatePaid,
        ]);

    $user = User::factory()->active()->create([
        'default_group_id' => $group->id,
    ]);

    $individual->introducerUsers()->attach($user);

    expect($individual->refresh())
        ->introducer_agreement_type->toBe(IntroducerAgreementType::PrivatePaid)
        ->sole_trader_introducer_group->id->toBe($group->id)
        ->isIntroducer()->toBeTrue();
});

it('returns the lead source from the oldest application where the individual is an applicant', function () {
    // app1 is the oldest (created first in beforeEach), give it a specific source
    Lead::factory()->create([
        'application_id' => $this->app1->id,
        'source' => Source::WebformContact,
    ]);

    // app3 is newer, give it a different source
    Lead::factory()->create([
        'application_id' => $this->app3->id,
        'source' => Source::PaidGoogle,
    ]);

    expect($this->individual->original_lead_source)->toBe(Source::WebformContact);
});

it('returns not recorded for original lead source when the individual has no applications as applicant', function () {
    $individual = Individual::factory()
        ->ownedByBrokerGroup()
        ->create();

    expect($individual->original_lead_source)->toBe(Source::NotRecorded);
});

it('returns not recorded for original lead source when the oldest application has no lead', function () {
    // No leads created for any applications
    expect($this->individual->original_lead_source)->toBe(Source::NotRecorded);
});

it('returns organisations where the individual is a key contact', function () {
    $brokerGroup = $this->individual->owningBrokerGroup;

    $orgA = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->company()
        ->create([
            'legal_name' => 'Acme Corp Pty Ltd',
            'abn' => '99999999999',
            'acn' => '999999999',
        ]);

    $orgB = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->trust()
        ->create([
            'legal_name' => 'Smith Family Trust',
            'abn' => '88888888888',
        ]);

    AddCrmPart::make($brokerGroup)
        ->add($this->individual)
        ->to($orgA)
        ->as(Kinds\Part::keyContact())
        ->save();

    AddCrmPart::make($brokerGroup)
        ->add($this->individual)
        ->to($orgB)
        ->as(Kinds\Part::keyContact())
        ->save();

    expect($this->individual->keyContactOf())
        ->toHaveCount(2)
        ->pluck('id')->toContain($orgA->id, $orgB->id);
});

it('returns an empty collection when the individual is not a key contact of any organisation', function () {
    expect($this->individual->keyContactOf())
        ->toBeEmpty();
});

it('does not include organisations where the individual has a non-key-contact role', function () {
    $brokerGroup = $this->individual->owningBrokerGroup;

    $org = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->company()
        ->create();

    AddCrmPart::make($brokerGroup)
        ->add($this->individual)
        ->to($org)
        ->as(Kinds\Part::director())
        ->save();

    expect($this->individual->keyContactOf())
        ->toBeEmpty();
});

it('returns unique organisations even when the individual has multiple key contact parts for the same organisation', function () {
    $brokerGroup = $this->individual->owningBrokerGroup;

    $org = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->company()
        ->create();

    AddCrmPart::make($brokerGroup)
        ->add($this->individual)
        ->to($org)
        ->as(Kinds\Part::keyContact())
        ->save();

    AddCrmPart::make($brokerGroup)
        ->add($this->individual)
        ->to($org)
        ->as(Kinds\Part::keyContact())
        ->withPriority(1)
        ->save();

    expect($this->individual->keyContactOf())
        ->toHaveCount(1)
        ->first()->id->toBe($org->id);
});

it('is an introducer user when it is linked to an active introducer group.', function () {
    $group = Group::factory()
        ->introducer()
        ->create([
            'active' => true,
        ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup()
        ->create([
            'is_sole_trader' => false,
            'introducer_agreement_type' => IntroducerAgreementType::PrivatePaid,
        ]);

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup()
        ->hasIntroducerGroup($group)
        ->create([
            'introducer_group_id' => $group->id,
            'introducer_agreement_type' => IntroducerAgreementType::PrivatePaid,
        ]);

    $user = User::factory()->active()->create([
        'default_group_id' => $group->id,
    ]);

    $individual->introducerUsers()->attach($user);

    expect($individual->refresh())
        ->introducer_agreement_type->toBe(IntroducerAgreementType::PrivatePaid)
        ->sole_trader_introducer_group->toBeNull()
        ->isIntroducer()->toBeTrue();
});
