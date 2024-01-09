<?php

declare(strict_types=1);

use App\Events\Services\TriggeredService;
use App\Http\Controllers\SalesforceDataController;
use App\Jobs\Salesforce\FlowCompleted;
use App\Jobs\Salesforce\Nectar\FlowCompleted as NectarFlowCompleted;
use App\Mail\SendMail;
use App\Models\Application\Application;
use App\Models\Application\Assister;
use App\Models\Application\AssisterSubmission;
use App\Models\Application\Calculation;
use App\Models\Application\Lead;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Services\MappingService;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Fakes\Nodifi\Salesforce\FakeMappingService;
use Tests\Fakes\Nodifi\Salesforce\FakeSalesforceController;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Services');

it('can submit an application to an assister', function () {
    $this->app->bind(MappingService::class, fn ($app, $data) => new FakeMappingService($data));
    $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

    Event::fake(TriggeredService::class);

    $application = Application::factory()->withFlowStatuses()->consumerIndividual()->create();

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'flow' => $application->flowStatuses->first()->flow->slug,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    expect($application->assisterSubmissions()->active()->count())->toEqual(1);

    Event::assertDispatched(TriggeredService::class, function (TriggeredService $e) use ($application) {
        return $e->eventName === 'run.assisterSubmit'
            && $e->application->is($application);
    });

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

it('disallows submitting to assister with non existing assister slug', function () {
    Bus::fake(FlowCompleted::class);
    Event::fake([TriggeredService::class]);

    $application = Application::factory()->withFlowStatuses()->targetAssister()->create();

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'assister' => 'test-hub',
                'flow' => $application->flowStatuses->first()->flow->slug,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(422);

    Event::assertNotDispatched(TriggeredService::class);
    Bus::assertNotDispatched(FlowCompleted::class);
});

it('disallows submitting to assister with non existing application', function () {
    Bus::fake(FlowCompleted::class);
    Event::fake(TriggeredService::class);

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => 'xxxxxx-xxxx-xxxx',
                'flow' => 'flow-test',
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(422);

    Event::assertNotDispatched(TriggeredService::class);
    Bus::assertNotDispatched(FlowCompleted::class);
});

it('disallows submitting to assister with existing active assister submission', function () {
    Bus::fake(FlowCompleted::class);
    Event::fake(TriggeredService::class);

    $application = Application::factory()->withFlowStatuses()->targetAssister()->create();

    AssisterSubmission::factory()->active()->create([
        'assister_id' => Assister::where('slug', 'nodifi-referral-hub')->value('id'),
    ])->application()->associate($application)->save();

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'flow' => $application->flowStatuses->first()->flow->slug,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(422);

    expect($application->assisterSubmissions()->active()->count())->toEqual(1);

    Event::assertNotDispatched(TriggeredService::class);
    Bus::assertNotDispatched(FlowCompleted::class);
});

it('disallows submitting to assister for b2c invite flows when not from tick n flick', function () {
    Bus::fake(FlowCompleted::class);
    Event::fake(TriggeredService::class);

    $application = Application::factory()->withFlowStatusesInviteFlowTag()->create();

    // dd($application->leads->first());
    // dd($application->flowStatuses->first()->flow->tags->first()->toArray());
    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'flow' => $application->flowStatuses->first()->flow->slug,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(422);

    Event::assertNotDispatched(TriggeredService::class);
    Bus::assertNotDispatched(FlowCompleted::class);
});

it('allows submitting to assister for b2c invite flows when is from tick n flick', function () {
    Bus::fake(FlowCompleted::class);
    Event::fake(TriggeredService::class);

    $application = Application::factory()->withFlowStatusesInviteFlowTag()->withTickNFlick()->create();

    // dd($application->leads->first());
    // dd($application->flowStatuses->first()->flow->tags->first()->toArray());
    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'flow' => $application->flowStatuses->first()->flow->slug,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(200);

    Event::assertDispatched(TriggeredService::class);
    Bus::assertDispatched(FlowCompleted::class);
});

it('does create a new assister submission', function () {
    Bus::fake(FlowCompleted::class);
    Event::fake(TriggeredService::class);

    $application = Application::factory()->withFlowStatuses()->targetAssister()->create();

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'flow' => $application->flowStatuses->first()->flow->slug,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    expect($application->assisterSubmissions()->active()->count())->toEqual(1);

    Event::assertDispatched(TriggeredService::class, function (TriggeredService $e) use ($application) {
        return $e->eventName === 'run.assisterSubmit'
            && $e->application->is($application);
    });

    Bus::assertDispatched(FlowCompleted::class, function (FlowCompleted $job) use ($application) {
        return $job->application->is($application)
            && $job->application->status->isDraft()
            && $job->application->stage->isSubmittingToTarget();
    });
});

it('will update status and stage while service is running', function () {
    Bus::fake(FlowCompleted::class);
    Event::fake(TriggeredService::class);

    $application = Application::factory()->withFlowStatuses()->targetAssister()->create();

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'flow' => $application->flowStatuses->first()->flow->slug,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(200);

    expect($application->where('stage', ApplicationStage::submittingToTarget())->exists())->toBeTrue();

    Event::assertDispatched(TriggeredService::class, function (TriggeredService $e) use ($application) {
        return $e->eventName === 'run.assisterSubmit'
            && $e->application->is($application);
    });

    Bus::assertDispatched(FlowCompleted::class, function (FlowCompleted $job) use ($application) {
        return $job->application->id === $application->id
            && $job->application->status->isDraft()
            && $job->application->stage->isSubmittingToTarget();
    });
});

it('disallows submitting to assister if guest user', function () {
    Bus::fake(FlowCompleted::class);
    Event::fake(TriggeredService::class);

    $application = Application::factory()->withFlowStatuses()->targetAssister()->owned()->create();

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'flow' => $application->flowStatuses->first()->flow->slug,
            ],
        ], $this->authenticateAsGuest())
        ->assertForbidden();

    Event::assertNotDispatched(TriggeredService::class);
    Bus::assertNotDispatched(FlowCompleted::class);
});

it('will not update status and stage if applications target is not set', function () {
    Bus::fake(FlowCompleted::class);
    Event::fake(TriggeredService::class);

    $application = Application::factory()->withFlowStatuses()->create();

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->id,
                'flow' => $application->flowStatuses->first()->flow->slug,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(422);

    expect($application->where([
        'status' => ApplicationStatus::draft(),
        'stage' => ApplicationStage::submittingToTarget(),
    ])->exists())->toBeFalse();

    Event::assertNotDispatched(TriggeredService::class);
    Bus::assertNotDispatched(FlowCompleted::class);
});

it('disallows submitting to assister with non related flow', function () {
    Bus::fake(FlowCompleted::class);
    Event::fake(TriggeredService::class);

    $application = Application::factory()->withFlowStatuses()->targetAssister()->create();

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'assister' => 'nodifi-referral-hub',
                'flow' => 'test-flow',
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(422);

    Event::assertNotDispatched(TriggeredService::class);
    Bus::assertNotDispatched(FlowCompleted::class);
});

it('requires a flow to submit the assister', function () {
    Bus::fake(FlowCompleted::class);
    Event::fake(TriggeredService::class);

    $application = Application::factory()->withFlowStatuses()->targetAssister()->create();

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(422);

    Event::assertNotDispatched(TriggeredService::class);
    Bus::assertNotDispatched(FlowCompleted::class);
});

it('requires an application to submit the assister', function () {
    Bus::fake(FlowCompleted::class);
    Event::fake(TriggeredService::class);

    $application = Application::factory()->withFlowStatuses()->targetAssister()->create();

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'flow' => $application->flowStatuses->first()->flow->slug,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(422);

    Event::assertNotDispatched(TriggeredService::class);
    Bus::assertNotDispatched(FlowCompleted::class);
});

it('will update the status and stage if submission is failed', function () {
    $this->app->bind(MappingService::class, fn ($app, $data) => new FakeMappingService($data));
    $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(false));

    Event::fake(TriggeredService::class);

    $application = Application::factory()->withFlowStatuses()->targetAssister()->consumerIndividual()->create();

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'flow' => $application->flowStatuses->first()->flow->slug,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    Event::assertDispatched(
        TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.assisterSubmit'
    );

    expect($application->assisterSubmissions()->active()->doesntExist())->toBeTrue();

    tap($application->fresh(), function (Application $application) {
        EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
        EnumAssertions::assertSameEnum(ApplicationStatus::draft(), $application->status);
        EnumAssertions::assertSameEnum(ApplicationStage::submissionToTargetFailed(), $application->stage);
    });
});

it('will create file note if marketing flow', function () {
    $this->app->bind(MappingService::class, fn ($app, $data) => new FakeMappingService($data));
    $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

    Event::fake(TriggeredService::class);

    $application = Application::factory()->targetAssister()->withFlowStatusesMarketingFlow()->consumerIndividual()->create();

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'flow' => $application->flowStatuses->first()->flow->slug,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    Event::assertDispatched(TriggeredService::class, function (TriggeredService $e) use ($application) {
        return $e->eventName === 'run.assisterSubmit'
            && $e->application->is($application);
    });

    expect($application->assisterSubmissions()->active()->count())->toEqual(1);

    tap($application->assisterSubmissions()->active()->first(), function (AssisterSubmission $assisterSubmission) {
        expect($assisterSubmission->external_reference)->toBe('fake-sf-Lead-id-'.$assisterSubmission->application->id);
        expect(data_get($assisterSubmission->external_data, 'sf-file-note'))->toBe('fake-sf-File_Note__c-id-'.$assisterSubmission->application->id);
    });

    tap($application->fresh(), function (Application $application) {
        expect($application->submitted_to_assister_date->toDateString())->toEqual(now()->format('Y-m-d'));
        EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
        EnumAssertions::assertSameEnum(ApplicationStatus::review(), $application->status);
        EnumAssertions::assertSameEnum(ApplicationStage::applicationReview(), $application->stage);
    });
});

it('will create frontend submission if lead is created', function () {
    $this->app->bind(MappingService::class, fn ($app, $data) => new FakeMappingService($data));
    $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

    Event::fake(TriggeredService::class);

    $application = Application::factory()->targetAssister()->withFlowStatusesMarketingFlow()->consumerIndividual()->create();

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'flow' => $application->flowStatuses->first()->flow->slug,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    Event::assertDispatched(TriggeredService::class, function (TriggeredService $e) use ($application) {
        return $e->eventName === 'run.assisterSubmit'
            && $e->application->is($application);
    });

    expect($application->assisterSubmissions()->active()->count())->toEqual(1);

    tap($application->assisterSubmissions()->active()->first(), function (AssisterSubmission $assisterSubmission) {
        expect($assisterSubmission->external_reference)->toBe('fake-sf-Lead-id-'.$assisterSubmission->application->id);
        expect(data_get($assisterSubmission->external_data, 'sf-frontend-submission'))->toBe('fake-sf-Frontend_Submission__c-id-'.$assisterSubmission->application->id);
    });

    tap($application->fresh(), function (Application $application) {
        expect($application->submitted_to_assister_date->toDateString())->toEqual(now()->format('Y-m-d'));
        EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
        EnumAssertions::assertSameEnum(ApplicationStatus::review(), $application->status);
        EnumAssertions::assertSameEnum(ApplicationStage::applicationReview(), $application->stage);
    });
});

it('will update target to assister', function () {
    Bus::fake(FlowCompleted::class);
    Event::fake(TriggeredService::class);

    $application = Application::factory()->withFlowStatuses()->create([
        'target' => ApplicationTarget::lender(),
    ]);

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'flow' => $application->flowStatuses->first()->flow->slug,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    tap($application->fresh(), function (Application $application) {
        EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
    });

    Event::assertDispatched(TriggeredService::class, function (TriggeredService $e) use ($application) {
        return $e->eventName === 'run.assisterSubmit'
            && $e->application->is($application);
    });

    Bus::assertDispatched(FlowCompleted::class, function (FlowCompleted $job) use ($application) {
        return $job->application->is($application)
            && $job->application->status->isDraft()
            && $job->application->stage->isSubmittingToTarget();
    });
});

it('will push to sf if application is b2c and has related tick n flick', function () {
    $this->app->bind(MappingService::class, fn ($app, $data) => new FakeMappingService($data));
    $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

    Event::fake(TriggeredService::class);

    $application = Application::factory()->targetAssister()->withFlowStatusesInviteFlowTag()->consumerIndividual()->create();

    $application->leads()->save(
        Lead::factory()->tickNFlick()->make()
    );

    AssisterSubmission::factory()->active()->create([
        'assister_id' => Assister::where('slug', 'nodifi-referral-hub')->value('id'),
    ])->application()->associate($application)->save();

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'flow' => $application->flowStatuses->first()->flow->slug,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    expect($application->assisterSubmissions()->active()->count())->toEqual(1);

    Event::assertDispatched(TriggeredService::class, function (TriggeredService $e) use ($application) {
        return $e->eventName === 'run.assisterSubmit'
            && $e->application->is($application);
    });

    tap($application->assisterSubmissions()->active()->first(), function (AssisterSubmission $assisterSubmission) {
        expect($assisterSubmission->external_reference)->toBe('fake-sf-Lead-id-'.$assisterSubmission->application->id);
        expect(data_get($assisterSubmission->external_data, 'sf-lead'))->toBe('fake-sf-Lead-id-'.$assisterSubmission->application->id);
        expect(data_get($assisterSubmission->external_data, 'sf-application-number'))->toBe('fake-enquiry-number');
    });

    tap($application->fresh(), function (Application $application) {
        expect($application->submitted_to_assister_date->toDateString())->toEqual(now()->format('Y-m-d'));
        EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
        EnumAssertions::assertSameEnum(ApplicationStatus::review(), $application->status);
        EnumAssertions::assertSameEnum(ApplicationStage::applicationReview(), $application->stage);
    });
});

it('will not push to sf if application is b2c and has related scenario', function () {
    Bus::fake(FlowCompleted::class);
    Event::fake(TriggeredService::class);

    $application = Application::factory()->targetAssister()->withFlowStatusesInviteFlowTag()->consumerIndividual()->create();

    $application->leads()->save(
        Lead::factory()->scenario()->make()
    );

    AssisterSubmission::factory()->active()->create([
        'assister_id' => Assister::where('slug', 'nodifi-referral-hub')->value('id'),
    ])->application()->associate($application)->save();

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'flow' => $application->flowStatuses->first()->flow->slug,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(422);

    expect($application->assisterSubmissions()->active()->count())->toEqual(1);

    Bus::assertNotDispatched(FlowCompleted::class);

    tap($application->fresh(), function (Application $application) {
        EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
        EnumAssertions::assertSameEnum(ApplicationStatus::draft(), $application->status);
        EnumAssertions::assertSameEnum(ApplicationStage::active(), $application->stage);
    });
});

it('will not push to sf if application is b2c and no related lead', function () {
    Bus::fake(FlowCompleted::class);
    Event::fake(TriggeredService::class);

    $application = Application::factory()->targetAssister()->withFlowStatusesInviteFlowTag()->consumerIndividual()->create();

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'flow' => $application->flowStatuses->first()->flow->slug,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(422);

    expect($application->assisterSubmissions()->active()->doesntExist())->toBeTrue();

    Bus::assertNotDispatched(FlowCompleted::class);

    tap($application->fresh(), function (Application $application) {
        EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
        EnumAssertions::assertSameEnum(ApplicationStatus::draft(), $application->status);
        EnumAssertions::assertSameEnum(ApplicationStage::active(), $application->stage);
    });
});

it('will push to sf if application is b2b and expanded scenario', function () {
    $this->app->bind(MappingService::class, fn ($app, $data) => new FakeMappingService($data));
    $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

    Event::fake(TriggeredService::class);

    $application = Application::factory()->targetAssister()->withFlowStatuses()->consumerIndividual()->create();

    $application->leads()->save(
        Lead::factory()->scenario()->make()
    );

    AssisterSubmission::factory()->active()->create([
        'assister_id' => Assister::where('slug', 'nodifi-referral-hub')->value('id'),
        'external_data' => [
            'sf-case' => 'test-case-id',
        ],
    ])->application()->associate($application)->save();

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'flow' => $application->flowStatuses->first()->flow->slug,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    expect($application->assisterSubmissions()->active()->count())->toEqual(1);

    Event::assertDispatched(TriggeredService::class, function (TriggeredService $e) use ($application) {
        return $e->eventName === 'run.assisterSubmit'
            && $e->application->is($application);
    });

    tap($application->assisterSubmissions()->active()->first(), function (AssisterSubmission $assisterSubmission) {
        expect($assisterSubmission->external_reference)->toBe('fake-sf-Lead-id-'.$assisterSubmission->application->id);
        expect($assisterSubmission->external_data)->toEqualCanonicalizing([
            'sf-case' => 'test-case-id',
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

it('will return 200 status if the payload has set target only equals to 1', function () {
    Bus::fake(FlowCompleted::class);
    Event::fake([TriggeredService::class]);

    $application = Application::factory()->consumerIndividual()->create();

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'set-target-only' => 1,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(200);

    Bus::assertNotDispatched(FlowCompleted::class);
});

it('will return 422 status if the payload has set target only but the value is not equals to 1', function ($setTargetOnly) {
    Bus::fake(FlowCompleted::class);
    Event::fake([TriggeredService::class]);

    $application = Application::factory()->consumerIndividual()->create();

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'set-target-only' => $setTargetOnly,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(422);

    Bus::assertNotDispatched(FlowCompleted::class);
})->with('invalidSetTargetOnlyProvider');

it('can submit an application to an assister and ignore the set target only value', function () {
    $this->app->bind(MappingService::class, fn ($app, $data) => new FakeMappingService($data));
    $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

    Event::fake(TriggeredService::class);

    $application = Application::factory()->withFlowStatuses()->consumerIndividual()->create();

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'assister' => 'nodifi-referral-hub',
                'flow' => $application->flowStatuses->first()->flow->slug,
                'set-target-only' => 0,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    expect($application->assisterSubmissions()->active()->count())->toEqual(1);

    Event::assertDispatched(TriggeredService::class, function (TriggeredService $e) use ($application) {
        return $e->eventName === 'run.assisterSubmit'
            && $e->application->is($application);
    });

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

it('cannot set application target via set target only argument without authorisation', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->targetLender()->withFlowStatuses()->consumerIndividual()->create();

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'set-target-only' => 1,
            ],
        ], $this->authenticateAsGuest())
        ->assertForbidden();

    EnumAssertions::assertSameEnum($application->fresh()->target, ApplicationTarget::lender());
});

dataset('invalidSetTargetOnlyProvider', function () {
    return [
        'Zero' => [0],
        'Two' => [2],
        'Null' => [null],
        'String' => ['Not one'],
    ];
});

it('can submit an application with flow group', function () {
    $this->app->bind(MappingService::class, fn ($app, $data) => new FakeMappingService($data));
    $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

    Event::fake(TriggeredService::class);

    $application = Application::factory()->withFlowStatuses()->consumerIndividual()->create();

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'assister' => 'nodifi-referral-hub',
                'flow' => substr($application->flowStatuses->first()->flow->slug, 0, 1),
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    expect($application->assisterSubmissions()->active()->count())->toEqual(1);

    Event::assertDispatched(TriggeredService::class, function (TriggeredService $e) use ($application) {
        return $e->eventName === 'run.assisterSubmit'
            && $e->application->is($application);
    });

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

it('disallows submitting to assister with a non default assister hub', function () {
    config(['tenants.nodifitestingtenant.assisters.default' => 'nodifi-referral-hub']);

    Event::fake(TriggeredService::class);

    $application = Application::factory()->withFlowStatuses()->create();

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'assister' => 'nectar-referral-hub',
                'flow' => $application->flowStatuses->first()->flow->slug,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(422);

    Event::assertNotDispatched(TriggeredService::class);
});

it('allows submitting to assister with a default assister hub', function () {
    config(['tenants.nodifitestingtenant.assisters.default' => 'nectar-referral-hub']);

    Bus::fake(FlowCompleted::class);
    Event::fake(TriggeredService::class);

    $application = Application::factory()->withFlowStatuses()->consumerIndividual()->create();

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'assister' => 'nectar-referral-hub',
                'flow' => $application->flowStatuses->first()->flow->slug,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(200);

    Event::assertDispatched(TriggeredService::class);
});

it('dispatches the correct job of assister', function (string $config, $jobClass) {
    config(['tenants.nodifitestingtenant.assisters.default' => $config]);

    Bus::fake($jobClass);
    Event::fake(TriggeredService::class);

    $application = Application::factory()->withFlowStatuses()->create();

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'flow' => $application->flowStatuses->first()->flow->slug,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(200);

    Event::assertDispatched(TriggeredService::class);
    Bus::assertDispatched($jobClass);
})->with('assisterProvider');

dataset('assisterProvider', function () {
    return [
        'Nectar' => ['nectar-referral-hub', NectarFlowCompleted::class],
        'Nodifi' => ['nodifi-referral-hub', FlowCompleted::class],
    ];
});

it('can create opportunity record in salesforce if assister is nectar', function () {
    config(['tenants.nodifitestingtenant.assisters.default' => 'nectar-referral-hub']);

    $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

    Event::fake(TriggeredService::class);

    $application = Application::factory()->withFlowStatuses()->consumerIndividual()->create();

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'flow' => $application->flowStatuses->first()->flow->slug,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    expect($application->assisterSubmissions()->active()->count())->toEqual(1);

    Event::assertDispatched(TriggeredService::class, function (TriggeredService $e) use ($application) {
        return $e->eventName === 'run.assisterSubmit'
            && $e->application->is($application);
    });

    tap($application->assisterSubmissions()->active()->first(), function (AssisterSubmission $assisterSubmission) {
        expect($assisterSubmission->external_reference)->toBe('fake-sf-Opportunity-id');
        expect($assisterSubmission->external_data)->toEqualCanonicalizing([
            'sf-opportunity' => 'fake-sf-Opportunity-id',
            'sf-application-number' => 'fake-opp-number',
        ]);
    });

    tap($application->fresh(), function (Application $application) {
        expect($application->submitted_to_assister_date->toDateString())->toEqual(now()->format('Y-m-d'));
        EnumAssertions::assertSameEnum(ApplicationTarget::assister(), $application->target);
        EnumAssertions::assertSameEnum(ApplicationStatus::review(), $application->status);
        EnumAssertions::assertSameEnum(ApplicationStage::applicationReview(), $application->stage);
    });
});

it('will catch error and send email before sending data to salesforce', function () {
    $this->app->bind(MappingService::class, fn ($app, $data) => new FakeMappingService(false));
    $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(false));

    Mail::fake();
    Event::fake(TriggeredService::class);

    $application = Application::factory()->withFlowStatusesInviteFlowTag()->withTickNFlick()->create();

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'flow' => $application->flowStatuses->first()->flow->slug,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    Event::assertDispatched(TriggeredService::class);
    Mail::assertSent(SendMail::class);
});

it('will create two different lead for same applicant', function () {
    $this->app->bind(MappingService::class, fn ($app, $data) => new FakeMappingService($data));
    $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

    $application = Application::factory()->withFlowStatuses()->consumerIndividual()->create();

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application->guid,
                'flow' => $application->flowStatuses->first()->flow->slug,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    expect($application->assisterSubmissions()->active()->count())->toEqual(1);

    $application2 = Application::factory()->withFlowStatuses()->consumerIndividual()->create();
    $application2->loan->update(['requested_required_loan_amount' => 45000]);

    $this->app->bind(MappingService::class, fn ($app, $data) => new FakeMappingService($data));
    $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true, false, $application2->loan->requested_required_loan_amount));

    $this
        ->postJson(route('run-service', 'assister-submit'), [
            'data' => [
                'application' => $application2->guid,
                'flow' => $application2->flowStatuses->first()->flow->slug,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    expect($application2->assisterSubmissions()->active()->count())->toEqual(1);

    expect(Calculation::where('application_name', $application->calculation->application_name)->count())->toEqual(2);
    $this->assertNotEquals($application->assisterSubmissions()->active()->first()->external_reference, $application2->assisterSubmissions()->active()->first()->external_reference);
});
