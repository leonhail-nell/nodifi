<?php

namespace Tests\Feature\Api\Contracts\Services;

use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

class InitPageServiceTest extends TenantedTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake();
        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_can_get_init_page_service_details(): void
    {
        $this
            ->postJson(route('run-service', 'init-page'), [
                'data' => [
                    'type' => 'init-page',
                ],
            ], $this->authenticateAs($this->resolveActor('user')))
            ->assertOk()
            ->assertJsonSchema('schemas/services/init-page.json');
    }
}
