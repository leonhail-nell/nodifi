<?php

declare(strict_types=1);

use App\Models\Application\Application;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Services');

beforeEach(function () {
    Passport::actingAs($this->resolveActor('admin'));

    Storage::fake();
});

it('can upload files to application', function () {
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
});

it('prevents uploading files that user cannot access', function () {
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
});

it('should validate file size upload up to 20 mb', function () {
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
});

it('returns error for file more than 20 mb', function () {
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
});
