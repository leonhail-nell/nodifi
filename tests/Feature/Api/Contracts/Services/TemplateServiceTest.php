<?php

namespace Tests\Feature\Api\Contracts\Services;

use App\Box\Jobs\CreateFoldersForApplication;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
use Tests\Concerns\MocksForrest;
use Tests\TenantedTestCase;

class TemplateServiceTest extends TenantedTestCase
{
    use MocksForrest;

    protected function setUp(): void
    {
        parent::setUp();

        Bus::fake([
            CreateFoldersForApplication::class,
        ]);

        Storage::fake();
        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_can_run_template_service_with_schema_assertion(): void
    {
        $this
            ->postJson('api/v1/applications?run-template=consumer-individual&include=loan',
                [
                    'data' => [
                        'type' => 'applications',
                        'attributes' => [
                            'finance-for-business-purposes' => 'No',
                        ],
                        'relationships' => [
                            'owner' => [
                                'data' => [
                                    'type' => 'users',
                                    'id' => '8',
                                ],
                            ],
                            'group' => [
                                'data' => [
                                    'type' => 'groups',
                                    'id' => '1',
                                ],
                            ],
                        ],
                    ],
                ],
                $this->authenticateAs($this->resolveActor('user'))
            )
            ->assertStatus(201)
            ->assertJsonSchema('schemas/services/template.json');
    }
}
