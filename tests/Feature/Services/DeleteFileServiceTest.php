<?php

namespace Tests\Feature\Services;

use App\Models\Application\Application;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

class DeleteFileServiceTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake();
    }

    /** @test */
    public function should_require_authorization_when_running_delete_file_service(): void
    {
        $this
            ->postJson(route('run-service', 'delete-file'), [])
            ->assertUnauthorized();
    }

    /** @test */
    public function should_require_data_payload_when_running_delete_file_service(): void
    {
        $this
            ->postJson(route('run-service', 'delete-file'), [], $this->authenticateAs($this->resolveActor('user')))
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    /** @test */
    public function should_require_valid_application_when_running_delete_file_service(): void
    {
        $this
            ->postJson(route('run-service', 'delete-file'), ['application' => 'a-random-invalid-application'], $this->authenticateAs($this->resolveActor('user')))
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['application']);
    }

    /** @test */
    public function should_require_valid_file_when_running_delete_file_service(): void
    {
        $this
            ->postJson(route('run-service', 'delete-file'), ['file' => null], $this->authenticateAs($this->resolveActor('user')))
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['file']);
    }

    /** @test */
    public function should_be_able_to_delete_file_from_application(): void
    {
        $application = Application::factory()->create();

        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('morris_sample.txt'), 'morris_sample.txt');

        $this
            ->postJson(
                route('run-service', 'delete-file'),
                [
                    'application' => $application->guid,
                    'file' => 'morris_sample.txt',
                ],
                $this->authenticateAs($this->resolveActor('user'))
            )
            ->assertOk();

        Storage::assertMissing("files/{$application->guid}/morris_sample.txt");
    }

    /** @test */
    public function should_not_be_able_to_delete_non_existing_file_from_application(): void
    {
        $application = Application::factory()->create();

        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('morris_sample.txt'), 'morris_sample_existing.txt');

        $this
            ->postJson(
                route('run-service', 'delete-file'),
                [
                    'application' => $application->guid,
                    'file' => 'morris_sample.txt',
                ],
                $this->authenticateAs($this->resolveActor('user'))
            )
            ->assertOk();

        Storage::assertExists("files/{$application->guid}/morris_sample_existing.txt");
    }
}
