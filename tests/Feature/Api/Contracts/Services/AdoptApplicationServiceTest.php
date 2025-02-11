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
    MocksGuzzle::class
)->group('Services');

it('can run adopt application service with schema assertion', function () {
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
        ->assertJsonSchema('schemas/services/adopt-application.json');

    expect($application->fresh()->owner->is($user))->toBeTrue();

    Event::assertDispatched(
        TriggeredService::class, fn (TriggeredService $event) => $event->eventName === 'run.adopt'
    );

    Event::assertDispatched(Adopted::class, function (Adopted $event) use ($application, $user) {
        return $event->application->is($application)
            && $event->user->is($user)
            && $event->eventName === 'applications.adopted';
    });
});
