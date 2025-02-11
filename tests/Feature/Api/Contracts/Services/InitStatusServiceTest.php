<?php

namespace Tests\Feature\Api\Contracts\Services;

use App\Models\Application\Application;
use App\Models\Application\Group;
use Database\Seeders\Flex\V1\FlexSeeder;
use Database\Seeders\Flex\V1\Flows\FlowSeeder;
use Database\Seeders\Flex\V1\Local\FlowStepStatusSeeder;
use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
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

    #[Test]
    public function it_can_run_init_status_service_with_schema_assertion(): void
    {
        $application = Application::latest()->first();
        $application->group()->associate(Group::factory()->create())->save();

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
