<?php

declare(strict_types=1);

use App\Enums\Applications\ApplicationList;
use App\Enums\Applications\ListProduct;
use App\Enums\Applications\ProductType;
use App\Enums\LenderSlug;
use App\Http\Controllers\Api\Application\GetApplicationsController;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\User;
use Carbon\Carbon;
use Illuminate\Testing\TestResponse;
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
            ->statusStage->toBe('Draft • Active')
            ->requiredLoanAmount->value->toBe('0.00')
            ->owner->id->toBe($this->actor->id)
            ->owner->name->toBe($this->actor->name)
            ->owner->email->toBe($this->actor->email)
            ->lender->toBeNull()
            ->isCoPilot->toBeFalse()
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

    it('can filter archived applications', function () {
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

        getJson(
            uri: route('api.v2.applications.index', [
                'archived' => true,
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('meta.total'))
                ->toBe(5)
            );
    });

    it('can combine archived filter with other filters', function () {
        $this->actor = $this->resolveActor('group_app_manager');

        Application::factory()
            ->count(2)
            ->withLoan([
                'product_type' => ProductType::ConsumerLoan,
            ])
            ->draft()
            ->create([
                'archived_at' => now(),
                'owner_user_id' => $this->actor->id,
            ]);

        Application::factory()
            ->count(3)
            ->withLoan([
                'product_type' => ProductType::ChattelMortgageSSA,
            ])
            ->draft()
            ->create([
                'archived_at' => now(),
                'owner_user_id' => $this->actor->id,
            ]);

        Application::factory()
            ->count(2)
            ->withLoan([
                'product_type' => ProductType::ConsumerLoan,
            ])
            ->draft()
            ->create([
                'owner_user_id' => $this->actor->id,
            ]);

        getJson(
            uri: route('api.v2.applications.index', [
                'archived' => true,
                'product' => [ListProduct::ConsumerLoan->value],
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json('meta.total'))
                ->toBe(4)
            );
    });

    it('validates archived parameter', function () {
        $this->actor = $this->resolveActor('user');

        getJson(
            uri: route('api.v2.applications.index', [
                'archived' => 'invalid-boolean',
            ]),
            headers: $this->authenticateAsActor(),
        )
            ->assertUnprocessable()
            ->assertValidationFields('archived');
    });
});
