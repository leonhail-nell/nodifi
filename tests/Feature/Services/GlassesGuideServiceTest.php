<?php

declare(strict_types=1);

use App\Events\Services\TriggeredService;
use GuzzleHttp\Psr7\Response;
use Illuminate\Support\Facades\Event;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\MocksGuzzle;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    AuthenticatesApiUsers::class,
    MocksGuzzle::class,
)->group('Services');

it('can run the glasses guide service', function () {
    Event::fake(TriggeredService::class);

    $this->mockGuzzle([
        new Response(200, [], json_encode(['data' => ['token' => 'thisisthetoken']])),
        new Response(200, [], json_encode(['status' => 'ok'])),
    ]);

    $this
        ->post(route('run-glasses-guide'), [
            'data' => [
                'type' => 'glasses-guides',
                'attributes' => [
                    'input' => [
                        'end-point' => 'something',
                        'params' => [],
                    ],
                ],
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk()
        ->assertJsonFragment([
            'attributes' => [
                'output' => [
                    'status' => 'ok',
                ],
            ],
        ]);

    Event::assertDispatched(TriggeredService::class, function (TriggeredService $event) {
        return $event->eventName === 'run.glassesGuide';
    });
});
