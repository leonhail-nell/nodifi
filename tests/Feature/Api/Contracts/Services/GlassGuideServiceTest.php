<?php

namespace Tests\Feature\Api\Contracts\Services;

use GuzzleHttp\Psr7\Response;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\MocksGuzzle;
use Tests\TenantedTestCase;

class GlassGuideServiceTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MocksGuzzle;

    /** @test */
    public function it_can_run_the_glasses_guide_service_with_schema_assertion(): void
    {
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
    }
}
