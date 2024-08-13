<?php

declare(strict_types=1);

use App\Models\Application\Application;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    AuthenticatesApiUsers::class,
)->group('Services');

beforeEach(function () {
    Storage::fake();
});

test('should require authorization when running upload service', function () {
    $this
        ->postJson(route('run-service', 'upload'), [])
        ->assertUnauthorized();
});

test('should require data payload when running upload service', function () {
    $this
        ->postJson(route('run-service', 'upload'), [], $this->authenticateAs($this->resolveActor('user')))
        ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);
});

test('should be able to upload files to application guid', function () {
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
});

test('should require valid application when running upload service', function () {
    $this
        ->postJson(route('run-service', 'upload'), ['application' => 'a-random-invalid-application'], $this->authenticateAs($this->resolveActor('user')))
        ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
        ->assertJsonValidationErrors(['application']);
});

test('should require valid files when running upload service', function () {
    $this
        ->postJson(route('run-service', 'upload'), ['files' => ['a-random-invalid-file']], $this->authenticateAs($this->resolveActor('user')))
        ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
        ->assertJsonValidationErrors(['files.0']);
});

test('should require valid prefix when running upload service', function () {
    $this
        ->postJson(route('run-service', 'upload'), ['prefix' => null], $this->authenticateAs($this->resolveActor('user')))
        ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
        ->assertJsonValidationErrors(['prefix']);
});

test('should validate max file size when running upload service', function () {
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
});

test('should allow valid mimetype when running upload service', function (Closure $createFile) {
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
})->with('validFileCustomMimeTypeDataProvider');

test('should not allow invalid mimetype when running upload service', function (Closure $createFile) {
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
})->with('invalidFileCustomMimeTypeDataProvider');

dataset('validFileCustomMimeTypeDataProvider', function () {
    yield 'application/pdf' => [fn () => UploadedFile::fake()->create('sample.pdf')];

    yield 'image/png' => [fn () => UploadedFile::fake()->image('image.png')];

    yield 'image/jpeg jpeg' => [fn () => UploadedFile::fake()->image('image.jpeg')];

    yield 'image/jpeg jpg' => [fn () => UploadedFile::fake()->image('image.jpg')];

    yield 'application/xml xml' => [fn () => UploadedFile::fake()->create('sample.xml')];
});

dataset('invalidFileCustomMimeTypeDataProvider', function () {
    yield 'application/x-msdownload exe' => [fn () => UploadedFile::fake()->create('sample.exe')];

    yield 'application/x-msdownload dll' => [fn () => UploadedFile::fake()->create('sample.dll')];

    yield 'application/x-msdownload com' => [fn () => UploadedFile::fake()->create('sample.com')];

    yield 'image/gif' => [fn () => UploadedFile::fake()->image('image.gif')];

    yield 'video/mp4 mp4' => [fn () => UploadedFile::fake()->create('image.mp4')];

    yield 'video/quicktime mov' => [fn () => UploadedFile::fake()->create('image.mov')];

    yield 'audio/mpeg mp3' => [fn () => UploadedFile::fake()->create('image.mp3')];
});
