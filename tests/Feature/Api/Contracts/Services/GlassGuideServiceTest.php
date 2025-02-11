<?php

declare(strict_types=1);

use GuzzleHttp\Psr7\Response;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\MocksGuzzle;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    AuthenticatesApiUsers::class,
    MocksGuzzle::class,
)->group('Services');

it('can run the glasses guide service with schema assertion', function () {
    $this->mockGuzzle([
        new Response(200, [], json_encode(['data' => ['token' => 'thisisthetoken']])),
        new Response(200, [], json_encode([
            'input' => [
                'end-point' => 'GetKilometerAdjustment',
                'params' => [
                    'actual-km' => '8900',
                    'average-km' => 19000,
                    'model-type-code' => 'A',
                    'nvic' => '04FW20',
                ],
            ],
        ])),
    ]);

    $this
        ->post(route('run-glasses-guide'), [], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk()
        ->assertJsonSchema('schemas/services/glass-guide.json');
});
