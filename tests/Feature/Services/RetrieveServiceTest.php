<?php

namespace Tests\Feature\Services;

use App\Models\Application\Application;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

/**
 * @group Services
 */
class RetrieveServiceTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake();
    }

    /** @test */
    public function should_require_authorization_when_running_retrieve_service(): void
    {
        $this
            ->postJson(route('run-service', 'upload'), [])
            ->assertUnauthorized();
    }

    /** @test */
    public function should_require_data_payload_when_running_retrieve_service(): void
    {
        $this
            ->postJson(route('run-service', 'retrieve'), [], $this->authenticateAs($this->resolveActor('user')))
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    /** @test */
    public function should_be_able_to_retrieve_files_from_application_guid(): void
    {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->create();

        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('morris_sample.txt'), 'morris_sample.txt');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('morris_sample.json'), 'morris_sample.json');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('morris_sample.docx'), 'morris_sample.docx');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('morris_sample.pdf'), 'morris_sample.pdf');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->image('morris_sample.png'), 'morris_sample.png');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->image('morris_sample.jpeg'), 'morris_sample.jpeg');
        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->image('morris_sample.jpg'), 'morris_sample.jpg');

        $this
            ->postJson(
                route('run-service', 'retrieve'),
                [
                    'application' => $application->guid,
                    'prefix' => 'morris',
                ],
                $this->authenticateAs($this->resolveActor('user'))
            )
            ->assertJsonFragment([
                'files' => [
                    'morris_sample.txt',
                    'morris_sample.json',
                    'morris_sample.docx',
                    'morris_sample.pdf',
                    'morris_sample.png',
                    'morris_sample.jpeg',
                    'morris_sample.jpg',
                ],
            ])
            ->assertOk();
    }

    /** @test */
    public function should_not_be_able_to_include_files_inside_a_folder_when_retriving_files_from_application_guid(): void
    {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->create();

        Storage::putFileAs("files/{$application->guid}", UploadedFile::fake()->create('morris_sample.txt'), 'morris_sample.txt');
        Storage::putFileAs("files/{$application->guid}/PDF", UploadedFile::fake()->create('morris_sample_generated_pdf.pdf'), 'morris_sample_generated_pdf.pdf');

        $this
            ->postJson(
                route('run-service', 'retrieve'),
                [
                    'application' => $application->guid,
                    'prefix' => 'morris',
                ],
                $this->authenticateAs($this->resolveActor('user'))
            )
            ->assertJsonFragment([
                'files' => [
                    'morris_sample.txt',
                ],
            ])
            ->assertJsonMissing([
                'files' => [
                    'morris_sample_generated_pdf.pdf',
                ],
            ])
            ->assertOk();
    }

    /** @test */
    public function should_require_valid_application_when_running_retrieve_service(): void
    {
        $this
            ->postJson(route('run-service', 'retrieve'), ['application' => 'a-random-invalid-application'], $this->authenticateAs($this->resolveActor('user')))
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['application']);
    }

    /** @test */
    public function should_require_valid_prefix_when_running_retrieve_service(): void
    {
        $this
            ->postJson(route('run-service', 'retrieve'), ['prefix' => null], $this->authenticateAs($this->resolveActor('user')))
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['prefix']);
    }
}
