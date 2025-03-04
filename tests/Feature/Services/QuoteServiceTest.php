<?php

declare(strict_types=1);

use App\Events\Services\TriggeredService;
use GuzzleHttp\Psr7\Response;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Lottery;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\MocksGuzzle;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    AuthenticatesApiUsers::class,
    MocksGuzzle::class,
)->group('Services', 'Quotes');

it('can run the quote service', function () {
    Lottery::alwaysWin();

    config(['features.quotes.fetch_from_lightning' => true]);

    Event::fake(TriggeredService::class);

    $this->mockGuzzle([
        new Response(200, [], json_encode(['data' => ['token' => 'thisisthetoken']])),
        new Response(200, [], json_encode([
            'id' => 1,
            'type' => 'quotes',
            'attributes' => [
                'lenders' => [],
                'output' => [
                    'status' => 'ok',
                ],
            ],
        ])),
    ]);

    $this
        ->post(route('run-quote'), [
            'some' => 'data',
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk()
        ->assertJsonFragment([
            'attributes' => [
                'output' => [
                    'lenders' => [],
                    'output' => [
                        'status' => 'ok',
                    ],
                ],
            ],
        ]);

    Event::assertDispatched(TriggeredService::class, function (TriggeredService $event) {
        return $event->eventName === 'run.quote';
    });

    Lottery::determineResultsNormally();
});

it('doesnt return lenders not specified in list', function () {
    Lottery::alwaysWin();

    config(['features.quotes.fetch_from_lightning' => true]);

    Event::fake(TriggeredService::class);

    $path = base_path('tests/fixtures/lightning-response-run-quote-consumer-individual.json');

    $this->mockGuzzle([
        new Response(200, [], json_encode(['data' => ['token' => 'thisisthetoken']])),
        new Response(200, [], json_encode(json_decode(file_get_contents($path)))),
    ]);

    $this->resolveActor('admin')->userSetting->update([
        'restrict_to_lightning_lenders' => ['nod-asset-angle'],
    ]);

    $response = $this
        ->post(route('run-quote'), [
            'some' => 'data',
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    $this->assertEmpty($response['data']['attributes']['output']['lenders']);

    Event::assertDispatched(TriggeredService::class, function (TriggeredService $event) {
        return $event->eventName === 'run.quote';
    });

    Lottery::determineResultsNormally();
});

it('returns specified lenders in list', function () {
    Lottery::alwaysWin();

    config(['features.quotes.fetch_from_lightning' => true]);

    Event::fake(TriggeredService::class);

    $path = base_path('tests/fixtures/lightning-response-run-quote-consumer-individual.json');

    $this->mockGuzzle([
        new Response(200, [], json_encode(['data' => ['token' => 'thisisthetoken']])),
        new Response(200, [], json_encode(json_decode(file_get_contents($path)))),
    ]);

    $this->resolveActor('admin')->userSetting->update([
        'restrict_to_lightning_lenders' => ['nod-personal-wisr'],
    ]);

    $response = $this
        ->post(route('run-quote'), [
            'some' => 'data',
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    $this->assertNotEmpty($response['data']['attributes']['output']['lenders']);

    Event::assertDispatched(TriggeredService::class, function (TriggeredService $event) {
        return $event->eventName === 'run.quote';
    });

    Lottery::determineResultsNormally();
});

it('returns all lenders when no restrictions', function () {
    Lottery::alwaysWin();

    config(['features.quotes.fetch_from_lightning' => true]);

    Event::fake(TriggeredService::class);

    $path = base_path('tests/fixtures/lightning-response-run-quote-consumer-individual.json');

    $this->mockGuzzle([
        new Response(200, [], json_encode(['data' => ['token' => 'thisisthetoken']])),
        new Response(200, [], json_encode(json_decode(file_get_contents($path)))),
    ]);

    $response = $this
        ->post(route('run-quote'), [
            'some' => 'data',
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    $this->assertNotEmpty($response['data']['attributes']['output']['lenders']);

    Event::assertDispatched(TriggeredService::class, function (TriggeredService $event) {
        return $event->eventName === 'run.quote';
    });

    Lottery::determineResultsNormally();
});
