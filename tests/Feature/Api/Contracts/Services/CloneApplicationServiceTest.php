<?php

namespace Tests\Feature\Api\Contracts\Services;

use App\Models\Application\Application;
use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

class CloneApplicationServiceTest extends TenantedTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake();
        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_can_clone_an_application(): void
    {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->consumerIndividual()->create();

        $this
            ->postJson(
                route('run-service', 'clone'),
                [
                    'data' => [
                        'source-application-id' => $application->getKey(),
                    ],
                ],
            )
            ->assertOk()
            ->assertJsonSchema('schemas/services/clone-application.json');
    }
}
