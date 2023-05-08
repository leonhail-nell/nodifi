<?php

namespace Tests\Feature\Api\Contracts\Services;

use GuzzleHttp\Psr7\Response;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\MocksGuzzle;
use Tests\TenantedTestCase;

class AbnLookupServiceTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MocksGuzzle;

    /** @test */
    public function it_can_run_the_abn_lookup_service_with_schema_assertion(): void
    {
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
    }
}
