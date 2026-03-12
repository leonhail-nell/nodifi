<?php

declare(strict_types=1);

use App\Crm\Enums\ListViewOption;
use App\Enums\Applications\ApplicationList;
use App\Enums\Applications\ListProduct;
use App\Enums\Applications\ProductType;
use App\Enums\LenderSlug;
use App\Http\Controllers\Api\Application\GetApplicationsController;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Date;
use Illuminate\Testing\Fluent\AssertableJson;
use Illuminate\Testing\TestResponse;
use Spatie\Activitylog\Models\Activity;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)->group('ApplicationFiltering');

describe(GetApplicationsController::class, function () {
    it('authorises the endpoint', function () {
        getJson(
            uri: route('api.v2.applications.index'),
        )->assertUnauthorized();
    });

    it('returns data', function () {
        $this->actor = $this->resolveActor('user');

        Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
        ]);

        $response = getJson(
            uri: route('api.v2.applications.index', [
                'type' => ApplicationList::Drafts->value,
            ]),
            headers: $this->authenticateAsActor(),
        )->assertOk();

        expect($response->json())
            ->meta->total->toBe(1);
    });

    it('returns data structure to suit applications table', function () {
        $this->actor = $this->resolveActor('user');

        $application = Application::factory()
            ->withPrimaryIndividualApplicant([
                'first_name' => 'Test',
                'last_name' => 'User',
            ])
            ->draft()
            ->create([
                'guid' => 'test-guid',
                'owner_user_id' => $this->actor->id,
                'created_at' => '2025-11-27 17:15:00',
            ]);

        $application->loan?->forceFill([
            'actual_lender_id' => Lender::create([
                'slug' => 'test-lender',
                'name' => 'Test Lender',
            ])->id,
        ])->save();

        Application::factory()
            ->withLoan()
            ->commercialLending()
            ->create([
                'id' => '12345678910',
                'guid' => 'test-guid2',
                'owner_user_id' => $this->actor->id,
                'created_at' => '2025-11-27 17:15:02',
            ]);

        $response = getJson(
            uri: route('api.v2.applications.index'),
            headers: $this->authenticateAsActor(),
        )->assertOk();

        expect($response->json('data.0'))
            ->guid->toBe('test-guid2')
            ->name->toBe('Application 12345678910')
            ->product->toBe(ListProduct::Commercial->value)
            ->statusStage->toBe('New • New')
            ->requiredLoanAmount->value->toBe('0.00')
            ->owner->id->toBe($this->actor->id)
            ->owner->name->toBe($this->actor->name)
            ->owner->email->toBe($this->actor->email)
            ->lender->toBeNull()
            ->isCoPilot->toBeFalse()
            ->latestNote->toBeNull()
            ->numberOfAttempts->toBeNull()
            ->enquiryAmount->value->toBe('0.00')
            ->leadPurpose->toBeNull()
            ->totalCommissionExGst->value->toBe('0.00')
            ->settlementDate->toBeNull()
            ->state->toBeNull()
            ->and($response->json('data.1'))
            ->guid->toBe('test-guid')
            ->name->toBe('Test User')
            ->product->toBe(ListProduct::ConsumerLoan->value)
            ->statusStage->toBe('Draft • Active')
            ->requiredLoanAmount->value->toBe('35000.00')
            ->owner->id->toBe($this->actor->id)
            ->owner->name->toBe($this->actor->name)
            ->owner->email->toBe($this->actor->email)
            ->lender->slug->toBe('test-lender')
            ->isCoPilot->toBeFalse();
    });

    it('returns the new deal index fields when populated', function () {
        $this->actor = $this->resolveActor('user');

        $application = Application::factory()
            ->withPrimaryIndividualApplicant([
                'first_name' => 'Test',
                'last_name' => 'User',
            ])
            ->draft()
            ->create([
                'owner_user_id' => $this->actor->id,
                'settlement_date' => '2025-12-01',
            ]);

        // Set up loan with commission fields
        $application->loan?->forceFill([
            'actual_broker_fee' => 110.00,
            'actual_lender_rebate' => 220.00,
            'actual_broker_commission_inc_gst' => 330.00,
        ])->save();

        // Create a lead with purpose, contact attempts and enquiry amount
        $application->leads()->create([
            'purpose' => \App\Enums\Leads\Purpose::MotorVehicle,
            'contact_attempts' => 3,
            'purchase_1_purchase_price' => 50000.00,
        ]);

        // Create a broker note (non-scratchpad)
        $application->brokerNotes()->create([
            'subject' => 'Test Note',
            'content' => 'Note content',
            'is_scratchpad' => false,
            'created_by_id' => $this->actor->id,
        ]);

        // Create a scratchpad note (should be excluded)
        $application->brokerNotes()->create([
            'subject' => 'Scratchpad',
            'content' => 'Should not appear',
            'is_scratchpad' => true,
            'created_by_id' => $this->actor->id,
        ]);

        // Set up address with state on primary applicant
        $primaryApplicant = $application->primaryApplicant();
        $address = \App\Models\Application\Address::factory()->create([
            'state' => 'New South Wales',
        ]);
        $occupancy = $primaryApplicant->occupancies()->create([
            'occupancy_situation' => \App\Models\Application\Occupancy::OCCUPANCY_CURRENT,
        ]);
        $occupancy->address()->associate($address);
        $occupancy->save();

        $response = getJson(
            uri: route('api.v2.applications.index'),
            headers: $this->authenticateAsActor(),
        )->assertOk();

        expect($response->json('data.0'))
            ->latestNote->heading->toBe('Test Note')
            ->latestNote->body->not->toBeNull()
            ->latestNote->author->toBe($this->actor->name)
            ->numberOfAttempts->toBe(3)
            ->enquiryAmount->value->toBe('50000.00')
            ->leadPurpose->toBe(\App\Enums\Leads\Purpose::MotorVehicle->value)
            ->totalCommissionExGst->value->toBe('600.00')
            ->settlementDate->not->toBeNull()
            ->state->toBe('NSW');
    });

    it('validates the request filters', function () {
        $this->actor = $this->resolveActor('user');

        Application::factory()
            ->withPrimaryIndividualApplicant([
                'first_name' => 'Test',
                'last_name' => 'User',
            ])
            ->draft()
            ->create();

        getJson(
            uri: route('api.v2.applications.index', [
                'type' => ApplicationList::Drafts->value,
                'ownerUserFilter' => ['fake-id', 'fake-id2'],
                'product' => ['InvalidProductType'],
                'statuses' => ['InvalidStatus'],
                'lenders' => [Lender::where('slug', LenderSlug::Plenti)->value('id'), 'InvalidLender2'],
                'requiredLoanAmountMin' => 3000,
                'requiredLoanAmountMax' => 2000,
                'dateFrom' => Carbon::now()->addDays(1)->format('Y-m-d'),
                'dateTo' => Carbon::now()->addDays(7)->format('Y-m-d'),
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertUnprocessable()
            ->assertValidationFields(
                'ownerUserFilter',
                'lenders',
                'product',
                'statuses',
                'requiredLoanAmountMax',
                'dateFrom',
                'dateTo',
            );
    });

    it('will filter for different owner users if passed in', function () {
        $this->actor = $this->resolveActor('group_app_manager');

        Application::factory()
            ->withPrimaryIndividualApplicant([
                'first_name' => 'Test',
                'last_name' => 'User',
            ])
            ->draft()
            ->create([
                'owner_user_id' => $this->actor->id,
            ]);

        Application::factory()
            ->withPrimaryIndividualApplicant([
                'first_name' => 'Test2',
                'last_name' => 'User2',
            ])
            ->draft()
            ->create([
                'owner_user_id' => $this->resolveActor('user')->id,
            ]);

        Application::factory()
            ->withPrimaryIndividualApplicant([
                'first_name' => 'Test3',
                'last_name' => 'User3',
            ])
            ->draft()
            ->create([
                'owner_user_id' => $this->actor->id,
            ]);

        getJson(
            uri: route('api.v2.applications.index', [
                'ownerUserFilter' => [$this->resolveActor('user')->id],
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('data.0'))
                ->name->toBe('Test2 User2')
                ->product->toBe(ListProduct::ConsumerLoan->value)
                ->isCoPilot->toBeFalse()
                ->and($response->json('meta.total'))
                ->toBe(1)
            );
    });

    it('will filter not allow an un-accessible user to be passed in', function () {
        $this->actor = $this->resolveActor('group_app_manager');

        Application::factory()
            ->withPrimaryIndividualApplicant([
                'first_name' => 'Test',
                'last_name' => 'User',
            ])
            ->draft()
            ->create([
                'owner_user_id' => $this->actor->id,
            ]);

        Application::factory()
            ->withPrimaryIndividualApplicant([
                'first_name' => 'Test2',
                'last_name' => 'User2',
            ])
            ->draft()
            ->create([
                'owner_user_id' => $otherUserId = User::factory()->active()->create()->id,
            ]);

        Application::factory()
            ->withPrimaryIndividualApplicant([
                'first_name' => 'Test3',
                'last_name' => 'User3',
            ])
            ->draft()
            ->create([
                'owner_user_id' => $this->actor->id,
            ]);

        getJson(
            uri: route('api.v2.applications.index', [
                'ownerUserFilter' => [$this->resolveActor('user')->id, $otherUserId],
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertUnprocessable()
            ->assertValidationFields('ownerUserFilter');
    });

    it('will filter for different lenders if passed in', function () {
        $this->actor = $this->resolveActor('group_app_manager');

        Application::factory()
            ->withLoanSelectedLenderPepperConsumer()
            ->create([
                'owner_user_id' => $this->actor->id,
            ]);

        Application::factory()
            ->withLoanSelectedLenderPepperConsumer()
            ->create([
                'owner_user_id' => $this->actor->id,
            ]);

        Application::factory()
            ->withLoanSelectedLenderPlenti()
            ->create([
                'owner_user_id' => $this->actor->id,
            ]);

        getJson(
            uri: route('api.v2.applications.index', [
                'lenders' => [Lender::where('slug', LenderSlug::Plenti)->value('id')],
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('data.0'))
                ->lender->slug->toBe(LenderSlug::Plenti->value)
                ->isCoPilot->toBeFalse()
                ->and($response->json('meta.total'))
                ->toBe(1)
            );
    });

    it('will filter for different product types if passed in', function () {
        $this->actor = $this->resolveActor('group_app_manager');

        Application::factory()
            ->withLoan(
                [
                    'product_type' => ProductType::ConsumerLoan,
                ]
            )
            ->create([
                'owner_user_id' => $this->actor->id,
                'created_at' => '2027-06-22 9:00:00',
            ]);

        Application::factory()
            ->withLoan(
                [
                    'product_type' => ProductType::InsurancePremiumFunding,
                ]
            )
            ->create([
                'owner_user_id' => $this->resolveActor('user')->id,
                'created_at' => '2027-06-21 9:00:00',
            ]);

        Application::factory()
            ->withLoan(
                [
                    'product_type' => ProductType::ChattelMortgageSSA,
                ]
            )
            ->create([
                'owner_user_id' => $this->actor->id,
                'created_at' => '2027-06-20 9:00:00',
            ]);

        getJson(
            uri: route('api.v2.applications.index', [
                'product' => [ListProduct::ChattelMortgageSSA->value, ListProduct::ConsumerLoan->value],
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('data.0'))
                ->product->toBe(ListProduct::ConsumerLoan->value)
                ->and($response->json('data.1'))
                ->product->toBe(ListProduct::ChattelMortgageSSA->value)
                ->and($response->json('meta.total'))
                ->toBe(2)
            );
    });

    it('will force dates to use server timezone when receiving dateFrom -> dateTo filters', function () {
        $this->actor = $this->resolveActor('group_app_manager');

        $originalTz = config('app.timezone');

        date_default_timezone_set('Australia/Adelaide');
        config(['app.timezone' => 'Australia/Adelaide']);
        Date::setTestNow('2027-06-25 14:31:00');

        Application::factory()->withLoan()->draft()->create([
            'created_at' => '2027-06-22 9:00:00',
            'owner_user_id' => $this->actor->id,
        ]);

        Application::factory()->withLoan()->draft()->create([
            'created_at' => '2027-06-23 9:00:00',
            'owner_user_id' => $this->actor->id,
        ]);

        Application::factory()->withLoan()->draft()->create([
            'created_at' => '2027-06-25 10:00:00',
            'owner_user_id' => $this->actor->id,
        ]);

        getJson(
            uri: route('api.v2.applications.index', [
                'dateFrom' => '2027-06-23',
                'dateTo' => '2027-06-25',
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('meta.total'))
                ->toBe(2)
            );

        date_default_timezone_set($originalTz);
        config(['app.timezone' => $originalTz]);
    });

    it('excludes archived applications', function () {
        $this->actor = $this->resolveActor('group_app_manager');

        Application::factory()
            ->count(3)
            ->withLoan()
            ->draft()
            ->create([
                'archived_at' => now(),
                'owner_user_id' => $this->actor->id,
            ]);

        Application::factory()
            ->count(2)
            ->withLoan()
            ->draft()
            ->create([
                'owner_user_id' => $this->actor->id,
            ]);

        getJson(
            uri: route('api.v2.applications.index'),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('meta.total'))
                ->toBe(2)
            );
    });

    it('sorts by name ascending', function () {
        $this->actor = $this->resolveActor('user');

        Application::factory()
            ->withPrimaryIndividualApplicant([
                'first_name' => 'Bravo',
                'last_name' => 'User',
            ])
            ->withLoan()
            ->draft()
            ->create([
                'owner_user_id' => $this->actor->id,
                'guid' => 'bravo-app',
            ]);

        Application::factory()
            ->withPrimaryIndividualApplicant([
                'first_name' => 'Alpha',
                'last_name' => 'User',
            ])
            ->withLoan()
            ->draft()
            ->create([
                'owner_user_id' => $this->actor->id,
                'guid' => 'alpha-app',
            ]);

        getJson(
            uri: route('api.v2.applications.index', [
                'sort' => 'name',
                'order' => 1,
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 2)
                ->where('data.0.guid', 'alpha-app')
                ->where('data.1.guid', 'bravo-app')
                ->etc()
            );
    });

    it('sorts by name descending', function () {
        $this->actor = $this->resolveActor('user');

        Application::factory()
            ->withPrimaryIndividualApplicant([
                'first_name' => 'Alpha',
                'last_name' => 'User',
            ])
            ->withLoan()
            ->draft()
            ->create([
                'owner_user_id' => $this->actor->id,
                'guid' => 'alpha-app',
            ]);

        Application::factory()
            ->withPrimaryIndividualApplicant([
                'first_name' => 'Bravo',
                'last_name' => 'User',
            ])
            ->withLoan()
            ->draft()
            ->create([
                'owner_user_id' => $this->actor->id,
                'guid' => 'bravo-app',
            ]);

        getJson(
            uri: route('api.v2.applications.index', [
                'sort' => 'name',
                'order' => 0,
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 2)
                ->where('data.0.guid', 'bravo-app')
                ->where('data.1.guid', 'alpha-app')
                ->etc()
            );
    });

    it('sorts by created_at ascending', function () {
        $this->actor = $this->resolveActor('user');

        Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'created_at' => '2025-06-02 10:00:00',
            'guid' => 'newer-app',
        ]);

        Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'created_at' => '2025-06-01 10:00:00',
            'guid' => 'older-app',
        ]);

        getJson(
            uri: route('api.v2.applications.index', [
                'sort' => 'created_at',
                'order' => 1,
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 2)
                ->where('data.0.guid', 'older-app')
                ->where('data.1.guid', 'newer-app')
                ->etc()
            );
    });

    it('sorts by created_at descending', function () {
        $this->actor = $this->resolveActor('user');

        Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'created_at' => '2025-06-01 10:00:00',
            'guid' => 'older-app',
        ]);

        Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'created_at' => '2025-06-02 10:00:00',
            'guid' => 'newer-app',
        ]);

        getJson(
            uri: route('api.v2.applications.index', [
                'sort' => 'created_at',
                'order' => 0,
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 2)
                ->where('data.0.guid', 'newer-app')
                ->where('data.1.guid', 'older-app')
                ->etc()
            );
    });

    it('sorts by updated_at ascending', function () {
        $this->actor = $this->resolveActor('user');

        Date::setTestNow('2025-06-10 10:00:00');

        Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'guid' => 'later-updated',
        ]);

        Date::setTestNow('2025-06-05 10:00:00');

        Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'guid' => 'earlier-updated',
        ]);

        Date::setTestNow();

        getJson(
            uri: route('api.v2.applications.index', [
                'sort' => 'updated_at',
                'order' => 1,
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 2)
                ->where('data.0.guid', 'earlier-updated')
                ->where('data.1.guid', 'later-updated')
                ->etc()
            );
    });

    it('sorts by updated_at descending', function () {
        $this->actor = $this->resolveActor('user');

        Date::setTestNow('2025-06-05 10:00:00');

        Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'guid' => 'earlier-updated',
        ]);

        Date::setTestNow('2025-06-10 10:00:00');

        Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'guid' => 'later-updated',
        ]);

        Date::setTestNow();

        getJson(
            uri: route('api.v2.applications.index', [
                'sort' => 'updated_at',
                'order' => 0,
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 2)
                ->where('data.0.guid', 'later-updated')
                ->where('data.1.guid', 'earlier-updated')
                ->etc()
            );
    });

    it('defaults to created_at descending when no sort param', function () {
        $this->actor = $this->resolveActor('user');

        Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'created_at' => '2025-06-01 10:00:00',
            'guid' => 'older-app',
        ]);

        Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'created_at' => '2025-06-02 10:00:00',
            'guid' => 'newer-app',
        ]);

        getJson(
            uri: route('api.v2.applications.index'),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 2)
                ->where('data.0.guid', 'newer-app')
                ->where('data.1.guid', 'older-app')
                ->etc()
            );
    });

    it('rejects invalid sort fields', function () {
        $this->actor = $this->resolveActor('user');

        getJson(
            uri: route('api.v2.applications.index', [
                'sort' => 'invalid_field',
                'order' => 1,
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertUnprocessable();
    });

    it('requires order when sort is provided', function () {
        $this->actor = $this->resolveActor('user');

        getJson(
            uri: route('api.v2.applications.index', [
                'sort' => 'name',
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertUnprocessable();
    });

    it('sorts recently viewed applications when explicit sort is provided', function () {
        $this->actor = $this->resolveActor('user');

        $group = \App\Models\Application\Group::factory()->newcrm()->create();
        $this->actor->groups()->attach($group);
        $this->actor->defaultGroup()->associate($group);
        $this->actor->save();

        $olderApp = Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'created_at' => '2025-06-01 10:00:00',
            'guid' => 'older-app',
        ]);

        $newerApp = Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'created_at' => '2025-06-02 10:00:00',
            'guid' => 'newer-app',
        ]);

        // Record viewing activity: view older app more recently
        Activity::create([
            'event' => 'viewed',
            'causer_type' => $this->actor->getMorphClass(),
            'causer_id' => $this->actor->id,
            'subject_type' => (new Application())->getMorphClass(),
            'subject_id' => $newerApp->id,
            'created_at' => now()->subHours(2),
            'log_name' => 'default',
            'description' => '',
        ]);

        Activity::create([
            'event' => 'viewed',
            'causer_type' => $this->actor->getMorphClass(),
            'causer_id' => $this->actor->id,
            'subject_type' => (new Application())->getMorphClass(),
            'subject_id' => $olderApp->id,
            'created_at' => now()->subHour(),
            'log_name' => 'default',
            'description' => '',
        ]);

        // With explicit sort, should override FIELD() ordering
        getJson(
            uri: route('api.v2.applications.index', [
                'view' => ListViewOption::RecentlyViewed->value,
                'sort' => 'created_at',
                'order' => 1,
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 2)
                ->where('data.0.guid', 'older-app')
                ->where('data.1.guid', 'newer-app')
                ->etc()
            );
    });

    it('sorts by settlement_date ascending', function () {
        $this->actor = $this->resolveActor('user');

        Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'settlement_date' => '2025-12-01',
            'guid' => 'later-settlement',
        ]);

        Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'settlement_date' => '2025-06-01',
            'guid' => 'earlier-settlement',
        ]);

        getJson(
            uri: route('api.v2.applications.index', [
                'sort' => 'settlement_date',
                'order' => 1,
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 2)
                ->where('data.0.guid', 'earlier-settlement')
                ->where('data.1.guid', 'later-settlement')
                ->etc()
            );
    });

    it('sorts by settlement_date descending', function () {
        $this->actor = $this->resolveActor('user');

        Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'settlement_date' => '2025-06-01',
            'guid' => 'earlier-settlement',
        ]);

        Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'settlement_date' => '2025-12-01',
            'guid' => 'later-settlement',
        ]);

        getJson(
            uri: route('api.v2.applications.index', [
                'sort' => 'settlement_date',
                'order' => 0,
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 2)
                ->where('data.0.guid', 'later-settlement')
                ->where('data.1.guid', 'earlier-settlement')
                ->etc()
            );
    });

    it('sorts by enquiry_amount ascending', function () {
        $this->actor = $this->resolveActor('user');

        $app1 = Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'guid' => 'higher-amount',
        ]);
        $app1->loan?->forceFill(['lead_loan_amount' => 100000.00])->save();

        $app2 = Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'guid' => 'lower-amount',
        ]);
        $app2->loan?->forceFill(['lead_loan_amount' => 25000.00])->save();

        getJson(
            uri: route('api.v2.applications.index', [
                'sort' => 'enquiry_amount',
                'order' => 1,
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 2)
                ->where('data.0.guid', 'lower-amount')
                ->where('data.1.guid', 'higher-amount')
                ->etc()
            );
    });

    it('sorts by enquiry_amount descending', function () {
        $this->actor = $this->resolveActor('user');

        $app1 = Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'guid' => 'lower-amount',
        ]);
        $app1->loan?->forceFill(['lead_loan_amount' => 25000.00])->save();

        $app2 = Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'guid' => 'higher-amount',
        ]);
        $app2->loan?->forceFill(['lead_loan_amount' => 100000.00])->save();

        getJson(
            uri: route('api.v2.applications.index', [
                'sort' => 'enquiry_amount',
                'order' => 0,
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 2)
                ->where('data.0.guid', 'higher-amount')
                ->where('data.1.guid', 'lower-amount')
                ->etc()
            );
    });

    it('sorts by number_of_attempts ascending', function () {
        $this->actor = $this->resolveActor('user');

        $app1 = Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'guid' => 'more-attempts',
        ]);
        $app1->leads()->create(['contact_attempts' => 10]);

        $app2 = Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'guid' => 'fewer-attempts',
        ]);
        $app2->leads()->create(['contact_attempts' => 2]);

        getJson(
            uri: route('api.v2.applications.index', [
                'sort' => 'number_of_attempts',
                'order' => 1,
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 2)
                ->where('data.0.guid', 'fewer-attempts')
                ->where('data.1.guid', 'more-attempts')
                ->etc()
            );
    });

    it('sorts by number_of_attempts descending', function () {
        $this->actor = $this->resolveActor('user');

        $app1 = Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'guid' => 'fewer-attempts',
        ]);
        $app1->leads()->create(['contact_attempts' => 2]);

        $app2 = Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'guid' => 'more-attempts',
        ]);
        $app2->leads()->create(['contact_attempts' => 10]);

        getJson(
            uri: route('api.v2.applications.index', [
                'sort' => 'number_of_attempts',
                'order' => 0,
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 2)
                ->where('data.0.guid', 'more-attempts')
                ->where('data.1.guid', 'fewer-attempts')
                ->etc()
            );
    });

    it('sorts by lead_purpose ascending', function () {
        $this->actor = $this->resolveActor('user');

        $app1 = Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'guid' => 'unsecured-app',
        ]);
        $app1->leads()->create(['purpose' => \App\Enums\Leads\Purpose::Unsecured]);

        $app2 = Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'guid' => 'caravan-app',
        ]);
        $app2->leads()->create(['purpose' => \App\Enums\Leads\Purpose::Caravan]);

        getJson(
            uri: route('api.v2.applications.index', [
                'sort' => 'lead_purpose',
                'order' => 1,
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 2)
                ->where('data.0.guid', 'caravan-app')
                ->where('data.1.guid', 'unsecured-app')
                ->etc()
            );
    });

    it('sorts by lead_purpose descending', function () {
        $this->actor = $this->resolveActor('user');

        $app1 = Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'guid' => 'caravan-app',
        ]);
        $app1->leads()->create(['purpose' => \App\Enums\Leads\Purpose::Caravan]);

        $app2 = Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'guid' => 'unsecured-app',
        ]);
        $app2->leads()->create(['purpose' => \App\Enums\Leads\Purpose::Unsecured]);

        getJson(
            uri: route('api.v2.applications.index', [
                'sort' => 'lead_purpose',
                'order' => 0,
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 2)
                ->where('data.0.guid', 'unsecured-app')
                ->where('data.1.guid', 'caravan-app')
                ->etc()
            );
    });

    it('sorts by total_commission_ex_gst ascending', function () {
        $this->actor = $this->resolveActor('user');

        $app1 = Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'guid' => 'higher-commission',
        ]);
        $app1->loan?->forceFill([
            'actual_broker_fee' => 220.00,
            'actual_lender_rebate' => 440.00,
            'actual_broker_commission_inc_gst' => 660.00,
        ])->save();

        $app2 = Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'guid' => 'lower-commission',
        ]);
        $app2->loan?->forceFill([
            'actual_broker_fee' => 110.00,
            'actual_lender_rebate' => 220.00,
            'actual_broker_commission_inc_gst' => 330.00,
        ])->save();

        getJson(
            uri: route('api.v2.applications.index', [
                'sort' => 'total_commission_ex_gst',
                'order' => 1,
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 2)
                ->where('data.0.guid', 'lower-commission')
                ->where('data.1.guid', 'higher-commission')
                ->etc()
            );
    });

    it('sorts by total_commission_ex_gst descending', function () {
        $this->actor = $this->resolveActor('user');

        $app1 = Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'guid' => 'lower-commission',
        ]);
        $app1->loan?->forceFill([
            'actual_broker_fee' => 110.00,
            'actual_lender_rebate' => 220.00,
            'actual_broker_commission_inc_gst' => 330.00,
        ])->save();

        $app2 = Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'guid' => 'higher-commission',
        ]);
        $app2->loan?->forceFill([
            'actual_broker_fee' => 220.00,
            'actual_lender_rebate' => 440.00,
            'actual_broker_commission_inc_gst' => 660.00,
        ])->save();

        getJson(
            uri: route('api.v2.applications.index', [
                'sort' => 'total_commission_ex_gst',
                'order' => 0,
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 2)
                ->where('data.0.guid', 'higher-commission')
                ->where('data.1.guid', 'lower-commission')
                ->etc()
            );
    });

    it('sorts by status ascending', function () {
        $this->actor = $this->resolveActor('user');

        Application::factory()->withLoan()->create([
            'owner_user_id' => $this->actor->id,
            'guid' => 'new-app',
        ]);

        Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'guid' => 'draft-app',
        ]);

        getJson(
            uri: route('api.v2.applications.index', [
                'sort' => 'status',
                'order' => 1,
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 2)
                ->where('data.0.guid', 'draft-app')
                ->where('data.1.guid', 'new-app')
                ->etc()
            );
    });

    it('sorts by status descending', function () {
        $this->actor = $this->resolveActor('user');

        Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'guid' => 'draft-app',
        ]);

        Application::factory()->withLoan()->create([
            'owner_user_id' => $this->actor->id,
            'guid' => 'new-app',
        ]);

        getJson(
            uri: route('api.v2.applications.index', [
                'sort' => 'status',
                'order' => 0,
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 2)
                ->where('data.0.guid', 'new-app')
                ->where('data.1.guid', 'draft-app')
                ->etc()
            );
    });

    it('sorts by lender ascending', function () {
        $this->actor = $this->resolveActor('user');

        $app1 = Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'guid' => 'beta-lender-app',
        ]);
        $app1->loan?->forceFill([
            'actual_lender_id' => Lender::create(['slug' => 'beta-lender', 'name' => 'Beta Lender'])->id,
        ])->save();

        $app2 = Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'guid' => 'alpha-lender-app',
        ]);
        $app2->loan?->forceFill([
            'actual_lender_id' => Lender::create(['slug' => 'alpha-lender', 'name' => 'Alpha Lender'])->id,
        ])->save();

        getJson(
            uri: route('api.v2.applications.index', [
                'sort' => 'lender',
                'order' => 1,
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 2)
                ->where('data.0.guid', 'alpha-lender-app')
                ->where('data.1.guid', 'beta-lender-app')
                ->etc()
            );
    });

    it('sorts by lender descending', function () {
        $this->actor = $this->resolveActor('user');

        $app1 = Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'guid' => 'alpha-lender-app',
        ]);
        $app1->loan?->forceFill([
            'actual_lender_id' => Lender::create(['slug' => 'alpha-lender', 'name' => 'Alpha Lender'])->id,
        ])->save();

        $app2 = Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'guid' => 'beta-lender-app',
        ]);
        $app2->loan?->forceFill([
            'actual_lender_id' => Lender::create(['slug' => 'beta-lender', 'name' => 'Beta Lender'])->id,
        ])->save();

        getJson(
            uri: route('api.v2.applications.index', [
                'sort' => 'lender',
                'order' => 0,
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 2)
                ->where('data.0.guid', 'beta-lender-app')
                ->where('data.1.guid', 'alpha-lender-app')
                ->etc()
            );
    });

    it('sorts by required_loan_amount ascending', function () {
        $this->actor = $this->resolveActor('user');

        $app1 = Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'guid' => 'higher-amount',
        ]);
        $app1->loan?->forceFill(['actual_required_loan_amount' => 100000.00])->save();

        $app2 = Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'guid' => 'lower-amount',
        ]);
        $app2->loan?->forceFill(['actual_required_loan_amount' => 25000.00])->save();

        getJson(
            uri: route('api.v2.applications.index', [
                'sort' => 'required_loan_amount',
                'order' => 1,
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 2)
                ->where('data.0.guid', 'lower-amount')
                ->where('data.1.guid', 'higher-amount')
                ->etc()
            );
    });

    it('sorts by required_loan_amount descending', function () {
        $this->actor = $this->resolveActor('user');

        $app1 = Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'guid' => 'lower-amount',
        ]);
        $app1->loan?->forceFill(['actual_required_loan_amount' => 25000.00])->save();

        $app2 = Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'guid' => 'higher-amount',
        ]);
        $app2->loan?->forceFill(['actual_required_loan_amount' => 100000.00])->save();

        getJson(
            uri: route('api.v2.applications.index', [
                'sort' => 'required_loan_amount',
                'order' => 0,
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 2)
                ->where('data.0.guid', 'higher-amount')
                ->where('data.1.guid', 'lower-amount')
                ->etc()
            );
    });

    it('sorts by owner ascending', function () {
        $this->actor = $this->resolveActor('group_app_manager');

        $ownerAlpha = User::factory()->active()->create([
            'first_name' => 'Alpha',
            'last_name' => 'Owner',
        ]);
        $this->actor->defaultGroup->users()->attach($ownerAlpha);

        $ownerBeta = User::factory()->active()->create([
            'first_name' => 'Beta',
            'last_name' => 'Owner',
        ]);
        $this->actor->defaultGroup->users()->attach($ownerBeta);

        Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $ownerBeta->id,
            'guid' => 'beta-owner-app',
        ]);

        Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $ownerAlpha->id,
            'guid' => 'alpha-owner-app',
        ]);

        getJson(
            uri: route('api.v2.applications.index', [
                'sort' => 'owner',
                'order' => 1,
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 2)
                ->where('data.0.guid', 'alpha-owner-app')
                ->where('data.1.guid', 'beta-owner-app')
                ->etc()
            );
    });

    it('sorts by owner descending', function () {
        $this->actor = $this->resolveActor('group_app_manager');

        $ownerAlpha = User::factory()->active()->create([
            'first_name' => 'Alpha',
            'last_name' => 'Owner',
        ]);
        $this->actor->defaultGroup->users()->attach($ownerAlpha);

        $ownerBeta = User::factory()->active()->create([
            'first_name' => 'Beta',
            'last_name' => 'Owner',
        ]);
        $this->actor->defaultGroup->users()->attach($ownerBeta);

        Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $ownerAlpha->id,
            'guid' => 'alpha-owner-app',
        ]);

        Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $ownerBeta->id,
            'guid' => 'beta-owner-app',
        ]);

        getJson(
            uri: route('api.v2.applications.index', [
                'sort' => 'owner',
                'order' => 0,
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 2)
                ->where('data.0.guid', 'beta-owner-app')
                ->where('data.1.guid', 'alpha-owner-app')
                ->etc()
            );
    });

    it('preserves FIELD ordering for recently viewed when no sort param', function () {
        $this->actor = $this->resolveActor('user');

        $group = \App\Models\Application\Group::factory()->newcrm()->create();
        $this->actor->groups()->attach($group);
        $this->actor->defaultGroup()->associate($group);
        $this->actor->save();

        $olderApp = Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'created_at' => '2025-06-01 10:00:00',
            'guid' => 'older-app',
        ]);

        $newerApp = Application::factory()->withLoan()->draft()->create([
            'owner_user_id' => $this->actor->id,
            'created_at' => '2025-06-02 10:00:00',
            'guid' => 'newer-app',
        ]);

        // Record viewing activity: view older app most recently
        Activity::create([
            'event' => 'viewed',
            'causer_type' => $this->actor->getMorphClass(),
            'causer_id' => $this->actor->id,
            'subject_type' => (new Application())->getMorphClass(),
            'subject_id' => $newerApp->id,
            'created_at' => now()->subHours(2),
            'log_name' => 'default',
            'description' => '',
        ]);

        Activity::create([
            'event' => 'viewed',
            'causer_type' => $this->actor->getMorphClass(),
            'causer_id' => $this->actor->id,
            'subject_type' => (new Application())->getMorphClass(),
            'subject_id' => $olderApp->id,
            'created_at' => now()->subHour(),
            'log_name' => 'default',
            'description' => '',
        ]);

        // Without sort param, should use FIELD() ordering (most recently viewed first)
        getJson(
            uri: route('api.v2.applications.index', [
                'view' => ListViewOption::RecentlyViewed->value,
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 2)
                ->where('data.0.guid', 'older-app')
                ->where('data.1.guid', 'newer-app')
                ->etc()
            );
    });
});
