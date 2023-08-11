<?php

namespace Tests\Feature\Api\Contracts\Services;

use App\Models\Application\Application;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

class UploadFileServiceTest extends TenantedTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));

        Storage::fake();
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

        Storage::assertExists("{$application->file_path}/morris_sample.pdf");
        Storage::assertExists("{$application->file_path}/morris_sample.png");
        Storage::assertExists("{$application->file_path}/morris_sample.jpeg");
        Storage::assertExists("{$application->file_path}/morris_sample.jpg");
    }

    /** @test */
    public function it_prevents_uploading_files_that_user_cannot_access()
    {
        Passport::actingAs($this->resolveActor('user'));

        /** @var \App\Models\Application\Application */
        $application = Application::factory()->owned()->create();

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
            ->assertForbidden();

        Storage::assertMissing("{$application->file_path}/morris_sample.pdf");
        Storage::assertMissing("{$application->file_path}/morris_sample.png");
        Storage::assertMissing("{$application->file_path}/morris_sample.jpeg");
        Storage::assertMissing("{$application->file_path}/morris_sample.jpg");
    }

    /** @test */
    public function it_should_validate_file_size_upload_up_to_20MB(): void
    {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->create();

        $this
            ->postJson(route('run-service', 'upload'), [
                'application' => $application->guid,
                'prefix' => 'money3',
                'files' => [
                    UploadedFile::fake()->create('sample.pdf', 20000),
                ],
            ])
            ->assertOk()
            ->assertJsonSchema('schemas/services/upload-file.json');

        Storage::assertExists("{$application->file_path}/money3_sample.pdf");
    }

    /** @test */
    public function it_returns_error_for_file_more_than_20MB(): void
    {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->create();

        $this
            ->postJson(route('run-service', 'upload'), [
                'application' => $application->guid,
                'prefix' => 'money3',
                'files' => [
                    UploadedFile::fake()->create('sample.pdf', 21000),
                ],
            ])
            ->assertStatus(422)
            ->assertJsonStructure([
                'errors' => ['files'],
            ]);
    }
}
