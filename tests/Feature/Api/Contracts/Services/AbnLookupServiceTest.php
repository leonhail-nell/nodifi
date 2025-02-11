<?php

use GuzzleHttp\Psr7\Response;

use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\MocksGuzzle;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    AuthenticatesApiUsers::class,
    MocksGuzzle::class,
)->group('Services');

it('can run the abn lookup service with schema assertion', function () {
    $this->mockGuzzle([
        new Response(200, [], json_encode(['data' => ['token' => 'thisisthetoken']])),
        new Response(200, [], json_encode([
            'input' => [
                'end-point' => 'searchByABN',
                'abn' => 19619419028,
            ],
        ])),
    ]);

    $this
        ->post(route('run-abn-lookup'), [], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk()
        ->assertJsonSchema('schemas/services/abn-lookup.json');
});
