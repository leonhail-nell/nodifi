<?php

declare(strict_types=1);

use App\Enablement\Http\Controllers\SubmitCoPilotController;
use App\Enums\Crm;
use App\Events\Services\TriggeredService;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\Form;
use App\NodifiCRM\Jobs\PushApplicationToNodifiCrm;
use App\NodifiCRM\Jobs\SyncReferredByApplication;
use App\User;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Queue;
use Laravel\Passport\Passport;
use Tests\Concerns\MocksGuzzle;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class, MocksGuzzle::class);

describe(SubmitCoPilotController::class, function () {
    beforeEach(function () {
        $this->referralHub = ReferralHub::factory()
            ->supportsCoPilots()
            ->create();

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
            ->assertJsonValidationErrors('application');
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
            ->assertJsonValidationErrors($expectedValidationErrors);
    })->with([
        'Empty Application' => [
            fn () => Application::factory()->withLoan()->create([
                'group_id' => $this->resolveActor('admin')->default_group_id,
                'owner_user_id' => $this->resolveActor('admin')->id,
            ]),
            [
                'applicantType',
                'personExists',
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
                ->create([
                    'group_id' => $this->resolveActor('admin')->default_group_id,
                    'owner_user_id' => $this->resolveActor('admin')->id,
                ]),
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
                ->create([
                    'group_id' => $this->resolveActor('admin')->default_group_id,
                    'owner_user_id' => $this->resolveActor('admin')->id,
                ]),
            [
                'primaryBusinessLegalName',
            ],
        ],
        'Business application with no people on the part tree' => [
            fn () => Application::factory()
                ->withCommercialApplicant(Kinds\Business::company())
                ->create([
                    'group_id' => $this->resolveActor('admin')->default_group_id,
                    'owner_user_id' => $this->resolveActor('admin')->id,
                ]),
            [
                'personExists',
            ],
        ],
    ]);

    it('will just update the application status and locked flag if resubmitting a co-pilot referral', function () {
        Event::fake(TriggeredService::class);

        $application = Application::factory()
            ->coPilotApplication()
            ->withActiveAssisterSubmissions()
            ->create([
                'group_id' => ($user = $this->resolveActor('user'))->default_group_id,
                'owner_user_id' => $user->id,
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

        $hubOwner = User::factory()
            ->groupAppManager()
            ->hasAttached($hub->group)
            ->create([
                'default_group_id' => $hub->group_id,
            ]);

        $application = Application::factory()
            ->commercialEntity()
            ->create([
                'group_id' => ($user = $this->resolveActor('user'))->default_group_id,
                'owner_user_id' => $user->id,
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

        $hubOwner = User::factory()
            ->groupAppManager()
            ->hasAttached($hub->group)
            ->create([
                'default_group_id' => $hub->group_id,
            ]);

        $application = Application::factory()
            ->commercialEntity()
            ->create([
                'group_id' => ($user = $this->resolveActor('user'))->default_group_id,
                'owner_user_id' => $user->id,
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
        Queue::fake([
            PushApplicationToNodifiCrm::class,
        ]);
        $hub = ReferralHub::supportsCoPilot()
            ->first();

        User::factory()
            ->groupAppManager()
            ->hasAttached($hub->group)
            ->create([
                'default_group_id' => $hub->group_id,
            ]);

        $application = Application::factory()
            ->coPilotApplication($hub)
            ->create([
                'group_id' => ($user = $this->resolveActor('user'))->default_group_id,
                'owner_user_id' => $user->id,
            ]);

        $user->defaultGroup->settings->canSubmitCoPilot = true;
        $user->defaultGroup->save();
        Passport::actingAs($user->refresh());

        postJson(route('api.v2.applications.enablement.submit-copilot', [
            'application' => $application->guid,
        ]))->assertCreated();

        expect($application->refresh())
            ->status->toEqual(ApplicationStatus::review())
            ->stage->toEqual(ApplicationStage::applicationReview())
            ->locked->toEqual(1);

        Queue::assertPushed(PushApplicationToNodifiCrm::class);
    });

    it('prevent an admin being able to submit a co-pilot application on behalf of the referrer', function () {
        Queue::fake([
            PushApplicationToNodifiCrm::class,
        ]);

        $admin = $this->resolveActor('admin');
        $admin->defaultGroup->settings->canSubmitCoPilot = true;
        $admin->defaultGroup->save();
        Passport::actingAs($admin);

        $hub = ReferralHub::supportsCoPilot()
            ->first();

        User::factory()
            ->groupAppManager()
            ->hasAttached($hub->group)
            ->create([
                'default_group_id' => $hub->group_id,
            ]);

        $application = Application::factory()
            ->commercialEntity()
            ->for(User::factory()->active()->create(), 'owner')
            ->create();

        postJson(route('api.v2.applications.enablement.submit-copilot', [
            'application' => $application->guid,
        ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('application');

        Queue::assertNotPushed(PushApplicationToNodifiCrm::class);
    });
});
