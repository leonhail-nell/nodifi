<?php

namespace Tests\Feature\Api\Contracts\Services;

use App\Models\Application\Application;
use FlexSeeder;
use FlowSeeder;
use FlowStepStatusSeeder;
use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class InitStatusServiceTest extends TenantedTestCase
{
    protected array $seeders = [
        FlexSeeder::class,
        FlowSeeder::class,
        FlowStepStatusSeeder::class,
    ];

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake();
        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_can_run_init_status_service_with_schema_assertion()
    {
        $application = Application::latest()->first();
        $application->group()->associate(FactoryHelpers::factory('groups')->create())->save();

        $this
            ->patchJson(route('api:v1:applications.update', [
                'record' => $application,
                'run-init-statuses' => [
                    'flow' => 'phpunit-test-1',
                ],
                'include' => 'flow-statuses',
            ]), [
                'data' => [
                    'type' => 'applications',
                    'id' => (string) $application->id,
                ],
            ], $this->authenticateAs($this->resolveActor('user')))
            ->assertOk()
            ->assertJsonSchema('schemas/services/init-status.json');
    }
}
