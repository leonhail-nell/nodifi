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
}
