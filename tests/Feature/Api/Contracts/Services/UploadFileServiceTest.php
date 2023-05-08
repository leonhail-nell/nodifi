<?php

namespace Tests\Feature\Api\Contracts\Services;

use App\Models\Application\Application;
use Illuminate\Http\UploadedFile;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

class UploadFileServiceTest extends TenantedTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_can_upload_files_to_application(): void
    {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->create();

        $this
            ->postJson(route('run-service', 'upload'), [
                'application' => $application->guid,
                'prefix' => 'morris',
                'files' => [
                    UploadedFile::fake()->create('sample.pdf'),
                    UploadedFile::fake()->image('sample.png'),
                    UploadedFile::fake()->image('sample.jpeg'),
                    UploadedFile::fake()->image('sample.jpg'),
                ],
            ])
            ->assertOk()
            ->assertJsonSchema('schemas/services/upload-file.json');
    }
}
