<?php

declare(strict_types=1);

use App\Enablement\Http\Controllers\SubmitCoPilotController;
use App\Enums\Crm;
use App\Events\Services\TriggeredService;
use App\Http\Controllers\SalesforceDataController;
use App\Models\Application\Application;
use App\Models\Application\AssisterSubmission;
use App\Models\Application\Income;
use App\Models\Application\Occupancy;
use App\Models\Application\ReferralHub;
use App\Models\Flex\Flow;
use App\Models\Flex\Layout;
use App\Models\Flex\Step;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Services\MappingService;
use App\NodifiCRM\Jobs\PushApplicationToNodifiCrm;
use App\NodifiCRM\Jobs\SyncReferredByApplication;
use App\User;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Queue;
use Laravel\Passport\Passport;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Concerns\MocksGuzzle;
use Tests\Fakes\Nodifi\Salesforce\FakeMappingService;
use Tests\Fakes\Nodifi\Salesforce\FakeSalesforceController;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class, MocksGuzzle::class);

describe(SubmitCoPilotController::class, function () {
    beforeEach(function () {
        $this->referralHub = ReferralHub::factory()
            ->supportsCoPilots()
            ->create([
                'trigger_assister_submission' => true,
            ]);

        $this->referralHubOwner = User::factory()
            ->groupAppManager()
            ->create([
                'default_group_id' => $this->referralHub->group_id,
            ]);
    });

    it('prevents access for an unauthenticated user', function () {
        $application = Application::factory()
            ->coPilotApplication()
            ->create();

        postJson(route('api.v2.applications.enablement.submit-copilot', [
            'application' => $application->guid,
        ]))->assertUnauthorized();
    });

    it('prevents the user if they are unable to submit co-pilots', function () {
        $application = Application::factory()
            ->for($this->referralHub, 'referredTo')
            ->for($user = $this->resolveActor('user'), 'referredBy')
            ->for($this->referralHub->group)
            ->for($this->referralHubOwner, 'owner')
            ->consumerIndividual()
            ->withCompanyLead([
                'form' => Form::afxCoPilot()->value,
            ])
            ->create([
                'owner_user_id' => $user->id,
            ]);

        Passport::actingAs($user);

        postJson(route('api.v2.applications.enablement.submit-copilot', [
            'application' => $application->guid,
        ]))->assertForbidden();
    });

    it('will reject the submission for an Existing Tick n Flick Referral', function () {
        $application = Application::factory()
            ->for($this->referralHub, 'referredTo')
            ->for($user = $this->resolveActor('user'), 'referredBy')
            ->for($this->referralHub->group)
            ->for($this->referralHubOwner, 'owner')
            ->withReferral()
            ->create([
                'owner_user_id' => $user->id,
            ]);

        $user->defaultGroup->settings->canSubmitCoPilot = true;
        $user->defaultGroup->save();
        Passport::actingAs($user);

        postJson(route('api.v2.applications.enablement.submit-copilot', [
            'application' => $application->guid,
        ]))
            ->assertUnprocessable()
            ->assertValidationFields('application');
    });

    it('will throw a validation exception if application missing key information for the mapping service to process', function (Application $application, array $expectedValidationErrors) {
        $user = $this->resolveActor('admin');
        $user->defaultGroup->settings->canSubmitCoPilot = true;
        $user->defaultGroup->save();

        Passport::actingAs($user->refresh());

        postJson(route('api.v2.applications.enablement.submit-copilot', [
            'application' => $application->guid,
        ]))
            ->assertUnprocessable()
            ->assertValidationFields(...$expectedValidationErrors);
    })->with([
        'Empty Application' => [
            fn () => Application::factory()->create(),
            [
                'applicantType',
                'missingIncomeOnBusinessOrApplicant',
            ],
        ],
        'Primary applicant missing information' => [
            fn () => Application::factory()
                ->commercialIndividual()
                ->afterCreating(function (Application $application) {
                    $application->primaryApplicant()->update([
                        'first_name' => null,
                        'last_name' => null,
                        'email' => null,
                        'mobile_phone' => null,
                    ]);

                    $application->incomes()->save(
                        Income::factory()
                            ->currentPaygEmployment()
                            ->hasAttached($application->primaryApplicant())
                            ->make()
                    );
                })
                ->create(),
            [
                'primaryApplicant.email',
                'primaryApplicant.first_name',
                'primaryApplicant.last_name',
                'primaryApplicant.mobile_phone',
            ],
        ],
        'Primary business missing information' => [
            fn () => Application::factory()
                ->commercialEntity()
                ->afterCreating(function (Application $application) {
                    $application->primaryBusiness()->update([
                        'business_legal_name' => null,
                    ]);
                })
                ->create(),
            [
                'primaryBusinessLegalName',
            ],
        ],
        'Current occupancy missing situation data' => [
            fn () => Application::factory()
                ->commercialIndividual()
                ->afterCreating(function (Application $application) {
                    Occupancy::factory()
                        ->for($application)
                        ->for($application->primaryApplicant())
                        ->current()
                        ->create([
                            'residential_situation' => null,
                        ]);
                    Occupancy::factory()
                        ->for($application)
                        ->for($application->primaryApplicant())
                        ->current()
                        ->create([
                            'residential_situation' => null,
                        ]);
                    Occupancy::factory()
                        ->for($application)
                        ->for($application->primaryApplicant())
                        ->current()
                        ->create();

                    $application->incomes()->save(
                        Income::factory()
                            ->currentPaygEmployment()
                            ->hasAttached($application->primaryApplicant())
                            ->make()
                    );
                })
                ->create(),
            [
                'missingResidentialSituationOnOccupancy',
            ],
        ], 'Missing a current income on Business application' => [
            fn () => Application::factory()
                ->commercialIndividual()
                ->create(),
            [
                'missingIncomeOnBusinessOrApplicant',
            ],
        ]]);

    it('will throw a validation exception if submission not a valid commercial b2b flow', function () {
        $application = Application::factory()
            ->for($this->referralHub, 'referredTo')
            ->for($user = $this->resolveActor('user'), 'referredBy')
            ->for($this->referralHub->group)
            ->for($this->referralHubOwner, 'owner')
            ->consumerIndividual()
            ->withCompanyLead([
                'form' => Form::afxCoPilot()->value,
            ])
            ->create([
                'owner_user_id' => $user->id,
            ]);

        $user->defaultGroup->settings->canSubmitCoPilot = true;
        $user->defaultGroup->save();

        Passport::actingAs($user->refresh());

        postJson(route('api.v2.applications.enablement.submit-copilot', [
            'application' => $application->guid,
        ]))
            ->assertUnprocessable()
            ->assertValidationFields('application');
    });

    it('will submit a valid co-pilot referral to an assister lender hub', function () {
        $this->app->bind(MappingService::class, fn ($app, $data) => new FakeMappingService($data));
        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        Event::fake(TriggeredService::class);

        $application = Application::factory()
            ->coPilotApplication($this->referralHub)
            ->create([
                'owner_user_id' => ($user = $this->resolveActor('user'))->id,
            ]);

        $user->defaultGroup->settings->canSubmitCoPilot = true;
        $user->defaultGroup->save();
        Passport::actingAs($user->refresh());

        $flow = Flow::factory()->create([
            'slug' => config('nodifi-api-service-init-data.flow_group.b2b-commercial-asset.default'),
        ]);
        $status = $application->flowStatuses()->create();
        $status->flow()->associate($flow)->save();

        $layout = Layout::factory()->create();
        collect(['First', 'Second', 'Third', 'Fourth', 'Fifth'])
            ->map(fn (string $name, int $key): Step => Step::make([
                'name' => $name,
                'index' => $key + 1,
            ]))
            ->each(function (Step $step) use ($layout, $flow) {
                $step->flow()->associate($flow);
                $step->layout()->associate($layout);
                $step->save();
            });
        $flow->update([
            'config' => Flow::configuration($flow->id),
        ]);

        postJson(route('api.v2.applications.enablement.submit-copilot', [
            'application' => $application->guid,
        ]))->assertCreated();

        Event::assertDispatched(TriggeredService::class);
        expect($application->assisterSubmissions()->active()->count())->toEqual(1);

        tap($application->assisterSubmissions()->active()->first(), function (AssisterSubmission $assisterSubmission) {
            expect($assisterSubmission->external_reference)->toBe('fake-sf-Lead-id-'.$assisterSubmission->application->id);
            expect($assisterSubmission->external_data)->toEqualCanonicalizing([
                'sf-lead' => 'fake-sf-Lead-id-'.$assisterSubmission->application->id,
                'sf-application-number' => 'fake-enquiry-number',
                'sf-frontend-submission' => 'fake-sf-Frontend_Submission__c-id-'.$assisterSubmission->application->id,
            ]);
        });

        tap($application->fresh(), function (Application $application) {
            expect($application->submitted_to_assister_date->toDateString())->toEqual(now()->format('Y-m-d'));
            EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
            EnumAssertions::assertSameEnum(ApplicationStatus::review(), $application->status);
            EnumAssertions::assertSameEnum(ApplicationStage::applicationReview(), $application->stage);
        });
    });

    it('will just update the application status and locked flag if resubmitting a co-pilot referral', function () {
        $this->app->bind(MappingService::class, fn ($app, $data) => new FakeMappingService($data));
        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        Event::fake(TriggeredService::class);

        $application = Application::factory()
            ->coPilotApplication()
            ->withActiveAssisterSubmissions()
            ->create([
                'owner_user_id' => ($user = $this->resolveActor('user'))->id,
            ]);

        $user->defaultGroup->settings->canSubmitCoPilot = true;
        $user->defaultGroup->save();
        Passport::actingAs($user->refresh());

        postJson(route('api.v2.applications.enablement.submit-copilot', [
            'application' => $application->guid,
        ]))->assertCreated();

        expect($application->refresh())
            ->assisterSubmissions()->active()->count()->toEqual(1)
            ->status->toEqual(ApplicationStatus::review())
            ->stage->toEqual(ApplicationStage::applicationReview())
            ->locked->toEqual(1);

        Event::assertNotDispatched(TriggeredService::class);
    });

    it('will successfully send to NodifiCRM and realign group/ownership on the application to suit the standard opp ownership change', function () {
        Queue::fake(PushApplicationToNodifiCrm::class);

        $hub = ReferralHub::supportsCoPilot()
            ->first();

        $hub->update([
            'trigger_assister_submission' => false,
        ]);

        $hubOwner = User::factory()
            ->groupAppManager()
            ->hasAttached($hub->group)
            ->create([
                'default_group_id' => $hub->group_id,
            ]);

        $application = Application::factory()
            ->commercialEntity()
            ->create([
                'owner_user_id' => ($user = $this->resolveActor('user'))->id,
            ]);

        $user->defaultGroup->settings->canSubmitCoPilot = true;
        $user->defaultGroup->save();
        Passport::actingAs($user->refresh());

        postJson(route('api.v2.applications.enablement.submit-copilot', [
            'application' => $application->guid,
        ]))
            ->assertCreated()
            ->tap(fn () => expect($application->refresh())
                ->group_id->toEqual($hub->group_id)
                ->owner_user_id->toEqual($hubOwner->id));

        Queue::assertPushed(PushApplicationToNodifiCrm::class);
    });

    it('will successfully send to NodifiCRM and update the an existing opportunity if the referrer uses NodifiCRM', function () {
        Queue::fake([
            PushApplicationToNodifiCrm::class,
            SyncReferredByApplication::class,
        ]);

        $hub = ReferralHub::supportsCoPilot()
            ->first();

        $hub->update([
            'trigger_assister_submission' => false,
        ]);

        $hubOwner = User::factory()
            ->groupAppManager()
            ->hasAttached($hub->group)
            ->create([
                'default_group_id' => $hub->group_id,
            ]);

        $application = Application::factory()
            ->commercialEntity()
            ->create([
                'owner_user_id' => ($user = $this->resolveActor('user'))->id,
            ]);

        $user->defaultGroup->crm = Crm::NodifiCRM;
        $user->defaultGroup->settings->canSubmitCoPilot = true;
        $user->defaultGroup->save();
        Passport::actingAs($user->refresh());

        postJson(route('api.v2.applications.enablement.submit-copilot', [
            'application' => $application->guid,
        ]))
            ->assertCreated()
            ->tap(fn () => expect($application->refresh())
                ->group_id->toEqual($hub->group_id)
                ->owner_user_id->toEqual($hubOwner->id));

        Queue::assertPushed(SyncReferredByApplication::class);
        Queue::assertPushed(PushApplicationToNodifiCrm::class);
    });

    it('allows submission of a co-pilot application if created via the original lead process', function () {
        $this->app->bind(MappingService::class, fn ($app, $data) => new FakeMappingService($data));
        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        Event::fake(TriggeredService::class);

        $application = Application::factory()
            ->coPilotApplication()
            ->create([
                'owner_user_id' => ($user = $this->resolveActor('user'))->id,
            ]);

        $user->defaultGroup->settings->canSubmitCoPilot = true;
        $user->defaultGroup->save();
        Passport::actingAs($user->refresh());

        $flow = Flow::factory()->create([
            'slug' => config('nodifi-api-service-init-data.flow_group.b2b-commercial-asset.default'),
        ]);
        $status = $application->flowStatuses()->create();
        $status->flow()->associate($flow)->save();

        $layout = Layout::factory()->create();
        collect(['First', 'Second', 'Third', 'Fourth', 'Fifth'])
            ->map(fn (string $name, int $key): Step => Step::make([
                'name' => $name,
                'index' => $key + 1,
            ]))
            ->each(function (Step $step) use ($layout, $flow) {
                $step->flow()->associate($flow);
                $step->layout()->associate($layout);
                $step->save();
            });
        $flow->update([
            'config' => Flow::configuration($flow->id),
        ]);

        postJson(route('api.v2.applications.enablement.submit-copilot', [
            'application' => $application->guid,
        ]))->assertCreated();

        expect($application->refresh())
            ->assisterSubmissions()->active()->count()->toEqual(1)
            ->status->toEqual(ApplicationStatus::review())
            ->stage->toEqual(ApplicationStage::applicationReview())
            ->locked->toEqual(1);

        Event::assertDispatched(TriggeredService::class);
    });
});
