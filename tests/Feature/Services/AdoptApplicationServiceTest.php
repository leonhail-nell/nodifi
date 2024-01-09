<?php

declare(strict_types=1);

use App\Events\Application\Adopted;
use App\Events\Services\TriggeredService;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Event;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\MocksGuzzle;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    AuthenticatesApiUsers::class,
    MocksGuzzle::class,
)->group('Services');

it('can adopt an ownerless application', function () {
    Event::fake([TriggeredService::class, Adopted::class]);

    $user = $this->b2cUser();

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->guest()->create();

    $this
        ->postJson(route('run-service', 'adopt'), [
            'data' => [
                'application-guid' => $application->guid,
            ],
        ], $this->authenticateAs($user))
        ->assertOk()
        ->assertJsonFragment([
            'application-id' => $application->id,
            'application-guid' => $application->guid,
        ]);

    expect($application->fresh()->owner->is($user))->toBeTrue();

    Event::assertDispatched(
        TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.adopt'
    );

    Event::assertDispatched(Adopted::class, function (Adopted $e) use ($application, $user) {
        return $e->application->is($application)
            && $e->user->is($user)
            && $e->eventName === $application::EVENTS['adopted'];
    });
});

it('disallows b2b users from adopting application services', function () {
    Event::fake(TriggeredService::class);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->guest()->create();

    $this
        ->postJson(route('run-service', 'adopt'), [
            'data' => [
                'application-guid' => $application->guid,
            ],
        ], $this->authenticateAs($this->resolveActor('group_app_manager')))
        ->assertJsonFragment([
            'message' => 'B2B users cannot adopt applications.',
        ])
        ->assertForbidden();

    expect($application->fresh()->owner)->toBeNull();

    Event::assertNotDispatched(TriggeredService::class);
});

it('cannot adopt an owned application', function () {
    Event::fake(TriggeredService::class);

    $user = $this->b2cUser();

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->create();

    $owner = $application->owner;

    $this
        ->postJson(route('run-service', 'adopt'), [
            'data' => [
                'application-guid' => $application->guid,
            ],
        ], $this->authenticateAs($user))
        ->assertJsonFragment([
            'message' => 'Cannot adopt. Application already has an owner.',
        ])
        ->assertStatus(422);

    tap($application->refresh(), function (Application $application) use ($user, $owner) {
        expect($application->owner->is($user))->toBeFalse();
        expect($application->owner->is($owner))->toBeTrue();
    });

    Event::assertNotDispatched(TriggeredService::class);
});

it('requires a valid application guid', function () {
    Event::fake(TriggeredService::class);

    $this
        ->postJson(route('run-service', 'adopt'), [
            'data' => [
                'application-guid' => 'this-is-not-a-guid',
            ],
        ], $this->authenticateAs($this->b2cUser()))
        ->assertJsonValidationErrors('application-guid');

    Event::assertNotDispatched(TriggeredService::class);
});

it('disallows guest access to adopt applications', function () {
    Event::fake(TriggeredService::class);

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->guest()->create();

    $this
        ->postJson(route('run-service', 'adopt'), [
            'data' => [
                'application-guid' => $application->guid,
            ],
        ], $this->authenticateAsGuest())
        ->assertForbidden();

    Event::assertNotDispatched(TriggeredService::class);
});
