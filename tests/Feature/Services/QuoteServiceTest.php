<?php

namespace Tests\Feature\Services;

use App\Events\Services\TriggeredService;
use GuzzleHttp\Psr7\Response;
use Illuminate\Support\Facades\Event;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\MocksGuzzle;
use Tests\TenantedTestCase;

/**
 * @group Services
 */
class QuoteServiceTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MocksGuzzle;

    /** @test */
    public function it_can_run_the_quote_service(): void
    {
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
    }

    /** @test */
    public function it_doesnt_return_lenders_not_specified_in_list(): void
    {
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
    }

    /** @test */
    public function it_returns_specified_lenders_in_list(): void
    {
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
    }

    /** @test */
    public function it_returns_all_lenders_when_no_restrictions(): void
    {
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
    }
}
