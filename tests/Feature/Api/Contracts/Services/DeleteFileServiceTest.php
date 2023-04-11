<?php

namespace Tests\Feature\Api\Contracts\Services;

use App\Models\Application\Application;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

class DeleteFileServiceTest extends TenantedTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));

        Storage::fake();
    }

    /** @test */
    public function it_can_delete_a_file_from_application(): void
    {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->create();

        Storage::putFileAs($application->file_path, UploadedFile::fake()->create('sample.txt'), 'sample.txt');

        $this
            ->postJson(
                route('run-service', 'delete-file'),
                [
                    'application' => $application->guid,
                    'file' => 'sample.txt',
                ],
                $this->authenticateAs($this->resolveActor('user'))
            )
            ->assertOk()
            ->assertJsonSchema('schemas/services/delete-file.json');

        Storage::assertMissing("{$application->file_path}/sample.txt");
    }

    /** @test */
    public function it_cannot_delete_files_for_an_inaccessible_application()
    {
        Passport::actingAs($this->resolveActor('user'));

        /** @var \App\Models\Application\Application */
        $application = Application::factory()->owned()->create();

        Storage::putFileAs($application->file_path, UploadedFile::fake()->create('sample.txt'), 'sample.txt');

        $this
            ->postJson(
                route('run-service', 'delete-file'),
                [
                    'application' => $application->guid,
                    'file' => 'sample.txt',
                ],
                $this->authenticateAs($this->resolveActor('user'))
            )
            ->assertForbidden();

        Storage::assertExists("{$application->file_path}/sample.txt");
    }
}
