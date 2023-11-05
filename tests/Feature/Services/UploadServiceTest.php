<?php

namespace Tests\Feature\Services;

use App\Models\Application\Application;
use Closure;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

/**
 * @group Services
 */
class UploadServiceTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake();
    }

    /** @test */
    public function should_require_authorization_when_running_upload_service(): void
    {
        $this
            ->postJson(route('run-service', 'upload'), [])
            ->assertUnauthorized();
    }

    /** @test */
    public function should_require_data_payload_when_running_upload_service(): void
    {
        $this
            ->postJson(route('run-service', 'upload'), [], $this->authenticateAs($this->resolveActor('user')))
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    /** @test */
    public function should_be_able_to_upload_files_to_application_guid(): void
    {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->create();

        $this
            ->postJson(
                route('run-service', 'upload'),
                [
                    'application' => $application->guid,
                    'prefix' => 'morris',
                    'files' => [
                        UploadedFile::fake()->create('sample.pdf'),
                        UploadedFile::fake()->image('sample.png'),
                        UploadedFile::fake()->image('sample.jpeg'),
                        UploadedFile::fake()->image('sample.jpg'),
                    ],
                ],
                $this->authenticateAs($this->resolveActor('user'))
            )
            ->assertJsonFragment([
                'files' => [
                    'morris_sample.pdf',
                    'morris_sample.png',
                    'morris_sample.jpeg',
                    'morris_sample.jpg',
                ],
            ])
            ->assertOk();

        Storage::assertExists("{$application->file_path}/morris_sample.pdf");
        Storage::assertExists("{$application->file_path}/morris_sample.png");
        Storage::assertExists("{$application->file_path}/morris_sample.jpeg");
        Storage::assertExists("{$application->file_path}/morris_sample.jpg");
    }

    /** @test */
    public function should_require_valid_application_when_running_upload_service(): void
    {
        $this
            ->postJson(route('run-service', 'upload'), ['application' => 'a-random-invalid-application'], $this->authenticateAs($this->resolveActor('user')))
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['application']);
    }

    /** @test */
    public function should_require_valid_files_when_running_upload_service(): void
    {
        $this
            ->postJson(route('run-service', 'upload'), ['files' => ['a-random-invalid-file']], $this->authenticateAs($this->resolveActor('user')))
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['files.0']);
    }

    /** @test */
    public function should_require_valid_prefix_when_running_upload_service(): void
    {
        $this
            ->postJson(route('run-service', 'upload'), ['prefix' => null], $this->authenticateAs($this->resolveActor('user')))
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['prefix']);
    }

    /** @test */
    public function should_validate_max_file_size_when_running_upload_service(): void
    {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->create();

        $this
            ->postJson(
                route('run-service', 'upload'),
                [
                    'application' => $application->guid,
                    'prefix' => 'morris',
                    'files' => [
                        UploadedFile::fake()->create('sample.pdf', 48 * 1024 * 1024),
                    ],
                ],
                $this->authenticateAs($this->resolveActor('user'))
            )
            ->assertJsonValidationErrors('files');
    }

    /**
     * @test
     *
     * @dataProvider validFileCustomMimeTypeDataProvider
     */
    public function should_allow_valid_mimetype_when_running_upload_service(Closure $createFile): void
    {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->create();

        $this
            ->postJson(
                route('run-service', 'upload'),
                [
                    'application' => $application->guid,
                    'prefix' => 'morris',
                    'files' => [
                        $createFile(),
                    ],
                ],
                $this->authenticateAs($this->resolveActor('user'))
            )
            ->assertOk();
    }

    /**
     * @test
     *
     * @dataProvider invalidFileCustomMimeTypeDataProvider
     */
    public function should_not_allow_invalid_mimetype_when_running_upload_service(Closure $createFile): void
    {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->create();

        $this
            ->postJson(
                route('run-service', 'upload'),
                [
                    'application' => $application->guid,
                    'prefix' => 'morris',
                    'files' => [
                        $createFile(),
                    ],
                ],
                $this->authenticateAs($this->resolveActor('user'))
            )
            ->assertJsonValidationErrors(['files.0']);
    }

    public function validFileCustomMimeTypeDataProvider(): iterable
    {
        yield 'application/pdf' => [fn () => UploadedFile::fake()->create('sample.pdf')];
        yield 'image/png' => [fn () => UploadedFile::fake()->image('image.png')];
        yield 'image/jpeg jpeg' => [fn () => UploadedFile::fake()->image('image.jpeg')];
        yield 'image/jpeg jpg' => [fn () => UploadedFile::fake()->image('image.jpg')];
        yield 'application/xml xml' => [fn () => UploadedFile::fake()->create('sample.xml')];
    }

    public function invalidFileCustomMimeTypeDataProvider(): iterable
    {
        yield 'application/x-msdownload exe' => [fn () => UploadedFile::fake()->create('sample.exe')];
        yield 'application/x-msdownload dll' => [fn () => UploadedFile::fake()->create('sample.dll')];
        yield 'application/x-msdownload com' => [fn () => UploadedFile::fake()->create('sample.com')];
        yield 'image/gif' => [fn () => UploadedFile::fake()->image('image.gif')];
        yield 'video/mp4 mp4' => [fn () => UploadedFile::fake()->create('image.mp4')];
        yield 'video/quicktime mov' => [fn () => UploadedFile::fake()->create('image.mov')];
        yield 'audio/mpeg mp3' => [fn () => UploadedFile::fake()->create('image.mp3')];
    }
}
